<?php

namespace Tests\Feature;

use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileEmailChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_active_address_changes_only_after_verification(): void
    {
        $user = User::factory()->create(['email' => 'old@example.com']);
        $newEmail = 'new@example.com';
        $this->actingAs($user, 'sanctum')->putJson('/api/auth/profile', [
            'name' => 'Pelanggan Batik',
            'email' => $newEmail,
            'gender' => 'Female',
            'birth_date' => '1990-01-01',
        ])->assertOk()
            ->assertJsonPath('data.user.email', 'old@example.com')
            ->assertJsonPath('data.user.pending_email', $newEmail);

        $otp = EmailOtp::where('user_id', $user->id)->firstOrFail();
        $otp->update(['otp_hash' => Hash::make('123456')]);
        $this->postJson('/api/auth/email/verify', ['email' => $newEmail, 'otp' => '123456'])
            ->assertOk()
            ->assertJsonPath('data.user.email', $newEmail)
            ->assertJsonPath('data.user.pending_email', null);
    }
}
