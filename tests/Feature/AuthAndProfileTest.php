<?php

namespace Tests\Feature;

use App\Models\AgentConversation;
use App\Models\Plan;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/profile')->assertRedirect(route('login'));
        $this->getJson('/api/tasks')->assertUnauthorized();
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $this->get('/register')->assertOk();

        $response = $this->post('/register', [
            'name' => 'Nguyễn Văn A',
            'email' => 'UserA@Example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Nguyễn Văn A',
            'email' => 'usera@example.com',
        ]);
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_password(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'email' => 'taken@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different123',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->get('/login')->assertOk();

        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get('/')->assertOk()->assertSee($user->name);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_can_view_and_update_profile_information(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'password' => Hash::make('oldpass123'),
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Old Name')
            ->assertSee('old@example.com');

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => 'New Name',
                'email' => 'new@example.com',
            ])
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertTrue(Hash::check('oldpass123', $user->password));
    }

    public function test_profile_password_change_requires_valid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('current123'),
        ]);

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'wrong123',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('current123', $user->fresh()->password));

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'current123',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_api_endpoints_are_scoped_to_authenticated_user(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $taskB = Task::create([
            'user_id' => $userB->id,
            'title' => 'User B Task',
            'status' => 'todo',
            'priority' => 'medium',
        ]);

        $planB = Plan::create([
            'user_id' => $userB->id,
            'title' => 'User B Plan',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'status' => 'active',
        ]);

        $convB = AgentConversation::create([
            'user_id' => $userB->id,
            'title' => 'User B Conv',
        ]);

        $this->actingAs($userA)->getJson('/api/dashboard')
            ->assertOk()
            ->assertJson(['total' => 0]);

        $this->actingAs($userA)->patchJson("/api/tasks/{$taskB->id}/complete")
            ->assertNotFound();

        $this->actingAs($userA)->getJson("/api/plans/{$planB->id}")
            ->assertNotFound();

        $this->actingAs($userA)->getJson("/api/agent/conversations/{$convB->id}")
            ->assertNotFound();
    }
}
