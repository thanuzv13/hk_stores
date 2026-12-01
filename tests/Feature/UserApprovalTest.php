<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@vaishnavasongs.org',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_approved' => true,
        ]);

        $this->approvedUser = User::create([
            'name' => 'Approved User',
            'email' => 'approved@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_approved' => true,
        ]);

        $this->unapprovedUser = User::create([
            'name' => 'Unapproved User',
            'email' => 'unapproved@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_approved' => false,
        ]);
    }

    /**
     * Guest cannot access songs library.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/songs');
        $response->assertRedirect('/login');
    }

    /**
     * Unapproved user cannot access songs library.
     */
    public function test_unapproved_user_is_redirected_to_home(): void
    {
        $response = $this->actingAs($this->unapprovedUser)->get('/songs');
        $response->assertRedirect('/');
        $response->assertSessionHas('info', 'Your account is pending approval by the administrator.');
    }

    /**
     * Approved user can access songs library.
     */
    public function test_approved_user_can_access_songs(): void
    {
        $response = $this->actingAs($this->approvedUser)->get('/songs');
        $response->assertStatus(200);
    }

    /**
     * Admin can view users list.
     */
    public function test_admin_can_access_users_management(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');
        $response->assertStatus(200);
        $response->assertSee('VCD User Management');
    }

    /**
     * Regular user cannot view users list.
     */
    public function test_regular_user_cannot_access_users_management(): void
    {
        $response = $this->actingAs($this->approvedUser)->get('/admin/users');
        $response->assertStatus(403);
    }

    /**
     * Admin can approve a pending user.
     */
    public function test_admin_can_approve_user(): void
    {
        $this->assertFalse($this->unapprovedUser->is_approved);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$this->unapprovedUser->id}/approve");

        $response->assertRedirect();
        $this->assertTrue($this->unapprovedUser->fresh()->is_approved);
    }

    /**
     * Admin can revoke approval for a user.
     */
    public function test_admin_can_revoke_user_approval(): void
    {
        $this->assertTrue($this->approvedUser->is_approved);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$this->approvedUser->id}/disapprove");

        $response->assertRedirect();
        $this->assertFalse($this->approvedUser->fresh()->is_approved);
    }
}
