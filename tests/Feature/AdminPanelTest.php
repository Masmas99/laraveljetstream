<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_user_without_permission_gets_forbidden(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/employees')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->get('/admin/roles')->assertForbidden();
        $this->actingAs($user)->get('/admin/permissions')->assertForbidden();
    }

    public function test_user_with_dashboard_permission_can_open_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_super_admin_can_open_admin_pages(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $role = Role::findByName('admin', 'web');
        $permission = Permission::findByName('users.view', 'web');

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/employees')->assertOk();
        $this->actingAs($admin)->get('/admin/employees/create')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/users/create')->assertOk();
        $this->actingAs($admin)->get("/admin/users/{$admin->id}/edit")->assertOk();
        $this->actingAs($admin)->get('/admin/roles')->assertOk();
        $this->actingAs($admin)->get('/admin/roles/create')->assertOk();
        $this->actingAs($admin)->get("/admin/roles/{$role->id}/edit")->assertOk();
        $this->actingAs($admin)->get('/admin/permissions')->assertOk();
        $this->actingAs($admin)->get('/admin/permissions/create')->assertOk();
        $this->actingAs($admin)->get("/admin/permissions/{$permission->id}/edit")->assertOk();
    }

    public function test_super_admin_can_manage_users_roles_and_permissions(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Operator',
            'email' => 'operator@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'roles' => ['admin'],
        ])->assertRedirect('/admin/users');

        $operator = User::where('email', 'operator@example.com')->firstOrFail();
        $this->assertTrue($operator->hasRole('admin'));

        $this->actingAs($admin)->put("/admin/users/{$operator->id}", [
            'name' => 'Operator Updated',
            'email' => 'operator@example.com',
            'password' => '',
            'password_confirmation' => '',
            'roles' => ['user'],
        ])->assertRedirect('/admin/users');

        $this->assertTrue($operator->fresh()->hasRole('user'));

        $this->actingAs($admin)->post('/admin/roles', [
            'name' => 'editor',
            'permissions' => ['users.view'],
        ])->assertRedirect('/admin/roles');

        $this->assertTrue(Role::findByName('editor', 'web')->hasPermissionTo('users.view'));

        $this->actingAs($admin)->post('/admin/permissions', [
            'name' => 'reports.view',
        ])->assertRedirect('/admin/permissions');

        $this->assertDatabaseHas('permissions', ['name' => 'reports.view']);

        $this->actingAs($admin)->delete("/admin/users/{$operator->id}")
            ->assertRedirect('/admin/users');

        $this->assertDatabaseMissing('users', ['id' => $operator->id]);
    }

    public function test_super_admin_cannot_delete_own_account(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
