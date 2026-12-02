<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OtpVerificationController extends Controller
{
    /**
     * Mostrar el formulario de verificación OTP.
     */
    public function show(): View|RedirectResponse
    {
        if (!session()->has('otp_user_id')) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Debes iniciar sesión para verificar tu identidad.',
                ]);
        }

        return view('auth.verify-otp');
    }

    /**
     * Verificar el código OTP.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Ingresa el código de verificación.',
            'code.digits' => 'El código debe contener exactamente 6 dígitos.',
        ]);

        $userId = session('otp_user_id');

        if (!$userId) {
            return redirect()->route('login')
                ->withErrors([
                    'code' => 'La sesión de verificación expiró. Inicia sesión nuevamente.',
                ]);
        }

        $otp = LoginOtp::where('user_id', $userId)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$otp) {
            session()->forget(['otp_user_id', 'otp_remember']);

            return redirect()->route('login')
                ->withErrors([
                    'code' => 'No se encontró un código de verificación válido.',
                ]);
        }

        // Verificar si el OTP expiró.
        if ($otp->isExpired()) {
            $otp->delete();

            session()->forget(['otp_user_id', 'otp_remember']);

            Log::channel('autenticacion')->warning(
                'Código OTP expirado',
                [
                    'user_id' => $userId,
                    'ip' => $request->ip(),
                    'fecha' => now()->toDateTimeString(),
                ]
            );

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'El código expiró. Inicia sesión nuevamente.',
                ]);
        }

        // Comparar el código ingresado con el hash almacenado.
        if (!Hash::check($request->code, $otp->code_hash)) {
            Log::channel('autenticacion')->warning(
                'Código OTP incorrecto',
                [
                    'user_id' => $userId,
                    'ip' => $request->ip(),
                    'fecha' => now()->toDateTimeString(),
                ]
            );

            return back()->withErrors([
                'code' => 'El código ingresado es incorrecto.',
            ]);
        }

        $user = $otp->user;

        if (!$user) {
            $otp->delete();

            session()->forget(['otp_user_id', 'otp_remember']);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'No se pudo identificar al usuario.',
                ]);
        }

        // Registrar la verificación.
        $otp->update([
            'verified_at' => now(),
        ]);

        // Recuperar la opción recordar sesión.
        $remember = session('otp_remember', false);

        // Iniciar la sesión autenticada.
        Auth::login($user, $remember);

        $request->session()->regenerate();

        // Limpiar datos temporales de OTP.
        session()->forget(['otp_user_id', 'otp_remember']);

        // Eliminar el código después de usarlo.
        $otp->delete();

        Log::channel('autenticacion')->info(
            'Inicio de sesión completado mediante OTP',
            [
                'user_id' => $user->id,
                'email' => $user->email,
                'rol' => $user->role,
                'ip' => $request->ip(),
                'fecha' => now()->toDateTimeString(),
            ]
        );

        return redirect()
            ->route($user->dashboardRoute())
            ->with('success', "Bienvenido, {$user->name}.");
    }
}
