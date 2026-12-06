<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginOtpMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Verifica las credenciales y solicita el segundo factor OTP.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        // Validar las credenciales sin iniciar la sesión autenticada.
        if (!Auth::validate($credentials)) {
            Log::channel('autenticacion')->warning(
                'Intento de inicio de sesión fallido',
                [
                    'email' => $credentials['email'],
                    'ip' => $request->ip(),
                    'fecha' => now()->toDateTimeString(),
                ]
            );

            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña son incorrectos.',
            ]);
        }

        // Recuperar al usuario validado.
        $user = Auth::getProvider()->retrieveByCredentials([
            'email' => $credentials['email'],
        ]);

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'No se pudo identificar al usuario.',
            ]);
        }

        // Eliminar códigos anteriores del usuario.
        $user->loginOtps()->delete();

        // Generar código OTP de seis dígitos.
        $code = (string) random_int(100000, 999999);

        // Guardar únicamente el hash del código.
        $user->loginOtps()->create([
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
        ]);

        // Guardar temporalmente el usuario pendiente de verificación.
        $request->session()->put('otp_user_id', $user->id);
        $request->session()->put(
            'otp_remember',
            $request->boolean('remember')
        );

        // Enviar código al correo del usuario.
        try {
            Mail::to($user->email)->send(
                new LoginOtpMail($code, $user->name)
            );
        } catch (\Throwable $e) {
            // Eliminar el OTP si el correo no pudo enviarse.
            $user->loginOtps()->delete();

            $request->session()->forget([
                'otp_user_id',
                'otp_remember',
            ]);

            Log::channel('autenticacion')->error(
                'Error al enviar correo OTP',
                [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                    'fecha' => now()->toDateTimeString(),
                ]
            );

            throw ValidationException::withMessages([
                'email' => 'No fue posible enviar el código de verificación. Intenta nuevamente.',
            ]);
        }

        Log::channel('autenticacion')->info(
            'Credenciales correctas, verificación OTP enviada',
            [
                'user_id' => $user->id,
                'email' => $user->email,
                'rol' => $user->role,
                'ip' => $request->ip(),
                'fecha' => now()->toDateTimeString(),
            ]
        );

        return redirect()
            ->route('otp.show')
            ->with('success', 'Te enviamos un código de verificación a tu correo.');
    }

    /**
     * Cierra la sesión del usuario.
     */
    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            Log::channel('autenticacion')->info(
                'Cierre de sesión',
                [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'rol' => $user->role,
                    'ip' => $request->ip(),
                    'fecha' => now()->toDateTimeString(),
                ]
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Cerraste sesión correctamente.');
    }
}
