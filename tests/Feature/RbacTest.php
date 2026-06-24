<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_login_screen_renders(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_super_admin_passes_all_permissions(): void
    {
        $u = User::factory()->create();
        $u->assignRole(User::SUPER_ADMIN);
        $this->assertTrue($u->fresh()->hasPermission('anything.random'));
    }

    public function test_student_cannot_access_admin_users(): void
    {
        $u = User::factory()->create();
        $u->assignRole(User::STUDENT);
        $this->actingAs($u)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_access_admin_users(): void
    {
        $u = User::factory()->create();
        $u->assignRole(User::ADMIN);
        $this->actingAs($u)->get('/admin/users')->assertOk();
    }
}
