<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Invite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

class AdminInviteVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_invite_button_and_can_access_invite_routes(): void
    {
        $this->artisan('migrate');

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Invite Agent');

        $this->actingAs($admin)->get(route('admin.invites.index'))->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.invites.store'), ['email' => 'agent1@example.com'])->assertRedirect();
    }

    public function test_agent_cannot_see_invite_button_and_cannot_access_invite_routes(): void
    {
        $this->artisan('migrate');

        $agent = User::factory()->create([
            'role' => 'agent',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->actingAs($agent)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertDontSee('Invite Agent');

        $this->actingAs($agent)->get(route('admin.invites.index'))->assertStatus(403);
        $this->actingAs($agent)->post(route('admin.invites.store'), ['email' => 'agent2@example.com'])->assertStatus(403);
    }

    public function test_admin_can_create_invite(): void
    {
        $this->artisan('migrate');
        Notification::fake();

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.invites.store'), [
            'email' => 'newagent@example.com'
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('invites', [
            'email' => 'newagent@example.com',
            'status' => 'pending',
            'invited_by' => $admin->id,
        ]);

        Notification::assertSentTo(
            new \Illuminate\Notifications\AnonymousNotifiable,
            \App\Notifications\AgentInvite::class
        );
    }

    public function test_agent_can_accept_invite(): void
    {
        $this->artisan('migrate');

        $admin = User::factory()->create(['role' => 'admin']);
        $invite = Invite::create([
            'email' => 'newagent@example.com',
            'token' => 'test-token-123',
            'expires_at' => now()->addDays(7),
            'invited_by' => $admin->id,
        ]);

        $response = $this->get(route('agent.invite.accept', [
            'token' => 'test-token-123',
            'email' => 'newagent@example.com'
        ]));

        $response->assertStatus(200);
        $response->assertSee('Accept Invitation');

        $response = $this->post(route('agent.invite.accept'), [
            'token' => 'test-token-123',
            'email' => 'newagent@example.com',
            'name' => 'New Agent',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'newagent@example.com',
            'name' => 'New Agent',
            'role' => 'agent',
        ]);

        $this->assertDatabaseHas('invites', [
            'email' => 'newagent@example.com',
            'status' => 'accepted',
        ]);
    }
}


