<?php

namespace Tests\Feature;

use App\Livewire\Admin\Permissions\Form as PermissionForm;
use App\Livewire\Admin\Permissions\Index as PermissionIndex;
use App\Livewire\Admin\Roles\Form as RoleForm;
use App\Livewire\Admin\Roles\Index as RoleIndex;
use App\Livewire\Admin\Users\Form as UserForm;
use App\Livewire\Admin\Users\Index as UserIndex;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminSpaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_pages_use_spa_navigation_and_livewire_forms(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('wire:navigate', false)
            ->assertSee('wire:model.live.debounce.300ms="search"', false);

        $this->actingAs($admin)
            ->get('/admin/users/create')
            ->assertOk()
            ->assertSee('wire:submit="save"', false);
    }

    public function test_user_index_can_search_without_reloading(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $target = User::factory()->create([
            'name' => 'Target User',
            'email' => 'target@example.com',
        ]);

        Livewire::actingAs($admin)
            ->test(UserIndex::class)
            ->set('search', 'Target')
            ->assertSee('Target User')
            ->assertDontSee('admin@example.com')
            ->set('search', '')
            ->assertSee('admin@example.com');

        $this->assertTrue($target->exists);
    }

    public function test_user_index_can_delete_another_user(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $target = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(UserIndex::class)
            ->call('delete', $target->id)
            ->assertDispatched('notify');

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_user_index_guards_own_account_and_last_super_admin(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(UserIndex::class)
            ->call('delete', $admin->id)
            ->assertDispatched('notify');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_user_form_creates_user_with_role(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(UserForm::class)
            ->set('name', 'Operator Baru')
            ->set('email', 'operator.baru@example.com')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->set('roles', ['user'])
            ->call('save')
            ->assertRedirect(route('admin.users.index'));

        $operator = User::where('email', 'operator.baru@example.com')->firstOrFail();

        $this->assertTrue($operator->hasRole('user'));
    }

    public function test_user_form_updates_user(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $target = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
        ]);
        $target->assignRole('user');

        Livewire::actingAs($admin)
            ->test(UserForm::class, ['user' => $target])
            ->assertSet('name', 'Nama Lama')
            ->set('name', 'Nama Baru')
            ->call('save')
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Nama Baru',
        ]);
    }

    public function test_role_form_creates_role_with_permissions(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(RoleForm::class)
            ->set('name', 'editor')
            ->set('permissions', ['users.view', 'users.update'])
            ->call('save')
            ->assertRedirect(route('admin.roles.index'));

        $role = Role::findByName('editor', 'web');

        $this->assertTrue($role->hasPermissionTo('users.view'));
        $this->assertTrue($role->hasPermissionTo('users.update'));
    }

    public function test_role_index_keeps_super_admin_role(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $superAdmin = Role::findByName('super-admin', 'web');

        Livewire::actingAs($admin)
            ->test(RoleIndex::class)
            ->call('delete', $superAdmin->id)
            ->assertDispatched('notify');

        $this->assertDatabaseHas('roles', ['id' => $superAdmin->id]);
    }

    public function test_permission_index_filters_menus(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(PermissionIndex::class)
            ->set('search', 'pengguna')
            ->assertSee('users.view')
            ->assertDontSee('roles.view')
            ->set('search', 'karyawan')
            ->assertSee('employees.view')
            ->assertDontSee('users.view')
            ->set('search', 'tidak-ada-menu-ini')
            ->assertSee('Menu tidak ditemukan');
    }

    public function test_permission_form_creates_permission(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(PermissionForm::class)
            ->set('name', 'reports.view')
            ->call('save')
            ->assertRedirect(route('admin.permissions.index'));

        $this->assertDatabaseHas('permissions', ['name' => 'reports.view']);
    }

    public function test_permission_index_can_delete_permission(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $permission = Permission::findByName('permissions.delete', 'web');

        Livewire::actingAs($admin)
            ->test(PermissionIndex::class)
            ->call('delete', $permission->id)
            ->assertDispatched('notify');

        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
    }
}
