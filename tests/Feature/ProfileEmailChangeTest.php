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

    public function test_editing_other_fields_preserves_the_pending_email(): void
    {
        $user = User::factory()->create(['email' => 'active@example.com']);
        $profile = [
            'name' => 'Pelanggan Batik',
            'email' => 'new@example.com',
            'gender' => 'Female',
            'birth_date' => '1990-01-01',
        ];

        $this->actingAs($user, 'sanctum')->putJson('/api/auth/profile', $profile)
            ->assertOk()->assertJsonPath('data.user.pending_email', 'new@example.com');

        EmailOtp::where('user_id', $user->id)->firstOrFail()
            ->update(['otp_hash' => Hash::make('123456')]);

        $this->putJson('/api/auth/profile', array_replace($profile, [
            'name' => 'Nama Diperbarui',
            'email' => 'active@example.com',
        ]))->assertOk()->assertJsonPath('data.user.name', 'Nama Diperbarui');

        $this->postJson('/api/auth/email/verify', ['email' => 'new@example.com', 'otp' => '123456'])
            ->assertOk()->assertJsonPath('data.user.email', 'new@example.com');
    }
}
