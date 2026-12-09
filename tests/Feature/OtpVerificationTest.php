<?php

namespace Tests\Feature;

use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OtpVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_rechaza_un_codigo_otp_incorrecto(): void
    {
        $user = User::factory()->create();

        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(5),
        ]);

        $response = $this->withSession([
            'otp_user_id' => $user->id,
        ])->post(route('otp.verify'), [
            'code' => '654321',
        ]);

        $response->assertSessionHasErrors('code');

        $this->assertGuest();

        $this->assertDatabaseHas('login_otps', [
            'id' => $otp->id,
            'verified_at' => null,
        ]);
    }

    public function test_rechaza_y_elimina_un_codigo_otp_vencido(): void
    {
        $user = User::factory()->create();

        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->subMinute(),
        ]);

        $response = $this->withSession([
            'otp_user_id' => $user->id,
        ])->post(route('otp.verify'), [
            'code' => '123456',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $response->assertSessionMissing('otp_user_id');

        $this->assertDatabaseMissing('login_otps', [
            'id' => $otp->id,
        ]);

        $this->assertGuest();
    }

    public function test_rechaza_codigos_que_no_tienen_seis_digitos(): void
    {
        $user = User::factory()->create();

        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(5),
        ]);

        $response = $this->withSession([
            'otp_user_id' => $user->id,
        ])->post(route('otp.verify'), [
            'code' => '123',
        ]);

        $response->assertSessionHasErrors('code');

        $this->assertDatabaseHas('login_otps', [
            'id' => $otp->id,
            'verified_at' => null,
        ]);

        $this->assertGuest();
    }
}
