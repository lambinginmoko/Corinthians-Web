<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_invited_agent_can_request_password_reset(): void
    {
        $this->artisan('migrate');

        // Create an invited agent
        $agent = User::factory()->create([
            'email' => 'agent@example.com',
            'role' => 'agent',
            'password' => Hash::make('oldpassword'),
        ]);

        $response = $this->post(route('admin.forgot-password'), [
            'email' => 'agent@example.com'
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        // Check that a password reset token was created
        $this->assertDatabaseHas('password_resets', [
            'email' => 'agent@example.com'
        ]);
    }

    public function test_non_existent_email_shows_generic_message(): void
    {
        $this->artisan('migrate');

        $response = $this->post(route('admin.forgot-password'), [
            'email' => 'nonexistent@example.com'
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'If this email exists in our system, a password reset link has been sent.');

        // Check that no password reset token was created
        $this->assertDatabaseMissing('password_resets', [
            'email' => 'nonexistent@example.com'
        ]);
    }

    public function test_agent_can_reset_password_with_valid_token(): void
    {
        $this->artisan('migrate');

        // Create an invited agent
        $agent = User::factory()->create([
            'email' => 'agent@example.com',
            'role' => 'agent',
            'password' => Hash::make('oldpassword'),
        ]);

        // Create a password reset token
        $token = 'test-reset-token-123';
        DB::table('password_resets')->insert([
            'email' => 'agent@example.com',
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        $response = $this->post(route('admin.reset-password'), [
            'email' => 'agent@example.com',
            'token' => $token,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('success');

        // Check that password was updated
        $agent->refresh();
        $this->assertTrue(Hash::check('newpassword123', $agent->password));

        // Check that reset token was deleted
        $this->assertDatabaseMissing('password_resets', [
            'email' => 'agent@example.com'
        ]);
    }

    public function test_expired_reset_token_fails(): void
    {
        $this->artisan('migrate');

        // Create an invited agent
        $agent = User::factory()->create([
            'email' => 'agent@example.com',
            'role' => 'agent',
        ]);

        // Create an expired password reset token (older than 60 minutes)
        $token = 'test-reset-token-123';
        DB::table('password_resets')->insert([
            'email' => 'agent@example.com',
            'token' => Hash::make($token),
            'created_at' => now()->subHours(2), // 2 hours ago
        ]);

        $response = $this->post(route('admin.reset-password'), [
            'email' => 'agent@example.com',
            'token' => $token,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['email' => 'Invalid or expired reset link.']);

        // Check that password was NOT updated
        $agent->refresh();
        $this->assertFalse(Hash::check('newpassword123', $agent->password));
    }

    public function test_invalid_reset_token_fails(): void
    {
        $this->artisan('migrate');

        // Create an invited agent
        $agent = User::factory()->create([
            'email' => 'agent@example.com',
            'role' => 'agent',
        ]);

        // Create a password reset token
        $validToken = 'test-reset-token-123';
        $invalidToken = 'invalid-token-456';
        DB::table('password_resets')->insert([
            'email' => 'agent@example.com',
            'token' => Hash::make($validToken),
            'created_at' => now(),
        ]);

        $response = $this->post(route('admin.reset-password'), [
            'email' => 'agent@example.com',
            'token' => $invalidToken,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['email' => 'Invalid or expired reset link.']);

        // Check that password was NOT updated
        $agent->refresh();
        $this->assertFalse(Hash::check('newpassword123', $agent->password));
    }

    public function test_already_used_reset_token_fails(): void
    {
        $this->artisan('migrate');

        // Create an invited agent
        $agent = User::factory()->create([
            'email' => 'agent@example.com',
            'role' => 'agent',
        ]);

        // Create a password reset token
        $token = 'test-reset-token-123';
        DB::table('password_resets')->insert([
            'email' => 'agent@example.com',
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        // Use the token once
        $this->post(route('admin.reset-password'), [
            'email' => 'agent@example.com',
            'token' => $token,
            'password' => 'firstpassword123',
            'password_confirmation' => 'firstpassword123',
        ]);

        // Try to use the same token again
        $response = $this->post(route('admin.reset-password'), [
            'email' => 'agent@example.com',
            'token' => $token,
            'password' => 'secondpassword123',
            'password_confirmation' => 'secondpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['email' => 'Invalid or expired reset link.']);
    }

    public function test_password_reset_requires_confirmation(): void
    {
        $this->artisan('migrate');

        // Create an invited agent
        $agent = User::factory()->create([
            'email' => 'agent@example.com',
            'role' => 'agent',
        ]);

        // Create a password reset token
        $token = 'test-reset-token-123';
        DB::table('password_resets')->insert([
            'email' => 'agent@example.com',
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        $response = $this->post(route('admin.reset-password'), [
            'email' => 'agent@example.com',
            'token' => $token,
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword123', // Mismatch
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['password']);

        // Check that password was NOT updated
        $agent->refresh();
        $this->assertFalse(Hash::check('newpassword123', $agent->password));
    }
}
