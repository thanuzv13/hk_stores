<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test registration form display and submission.
     */
    public function test_user_can_register_successfully(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);

        $response = $this->post('/register', [
            'name' => 'Bhakta John',
            'email' => 'john@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/songs');
        $this->assertDatabaseHas('users', [
            'email' => 'john@gmail.com',
            'role' => 'user',
        ]);
        $this->assertAuthenticated();
    }

    /**
     * Test login form display and submission.
     */
    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->get('/login');
        $response->assertStatus(200);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/songs');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test login fails with wrong credentials.
     */
    public function test_user_cannot_login_with_incorrect_password(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test user logout.
     */
    public function test_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    /**
     * Test access controls to Admin panel.
     */
    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::create([
            'name' => 'Regular Devotee',
            'email' => 'bhakta@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_approved' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(403);
    }

    public function test_admin_user_can_access_admin_panel(): void
    {
        $admin = User::create([
            'name' => 'Admin Devotee',
            'email' => 'admin@vaishnavasongs.org',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_approved' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Song Management');
    }

    public function test_unapproved_user_is_redirected_to_home(): void
    {
        $user = User::create([
            'name' => 'Unapproved Devotee',
            'email' => 'unapproved@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_approved' => false,
        ]);

        $response = $this->actingAs($user)->get('/songs');
        $response->assertRedirect('/');
        $response->assertSessionHas('info', 'Your account is pending approval by the administrator.');
    }
}
