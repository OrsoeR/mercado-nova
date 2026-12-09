<?php

namespace Tests\Feature;

use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pruebas de seguridad de la verificación en dos pasos (OTP).
 */
class OtpSeguridadTest extends TestCase
{
    use RefreshDatabase;

    private function crearOtp(User $usuario, bool $vencido = false): LoginOtp
    {
        return LoginOtp::create([
            'user_id' => $usuario->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => $vencido ? now()->subMinute() : now()->addMinutes(10),
        ]);
    }

    public function test_codigo_otp_incorrecto_no_inicia_sesion(): void
    {
        $usuario = User::factory()->create(['role' => User::ROLE_CLIENTE]);
        $this->crearOtp($usuario);

        $this->withSession(['otp_user_id' => $usuario->id])

            ->post(route('otp.verify'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_codigo_otp_vencido_es_rechazado_y_eliminado(): void
    {
        $usuario = User::factory()->create(['role' => User::ROLE_CLIENTE]);
        $this->crearOtp($usuario, vencido: true);

        $this->withSession(['otp_user_id' => $usuario->id])
            ->post(route('otp.verify'), ['code' => '123456'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseCount('login_otps', 0);
    }

    public function test_no_se_puede_verificar_otp_sin_pasar_por_el_login(): void
    {
        $this->post(route('otp.verify'), ['code' => '123456'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }
}
