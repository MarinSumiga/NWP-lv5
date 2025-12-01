<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_dashboard()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
    }

    public function test_student_cannot_access_admin_dashboard()
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get('/admin/users');

        $response->assertStatus(403);
    }

    public function test_admin_can_change_user_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($admin)->patch("/admin/users/{$user->id}/role", [
            'role' => 'nastavnik',
        ]);

        $response->assertRedirect();
        $this->assertEquals('nastavnik', $user->fresh()->role);
    }

    public function test_admin_link_visible_to_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertSee('User Management');
    }

    public function test_admin_link_hidden_from_student()
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get('/dashboard');

        $response->assertDontSee('User Management');
    }
}
