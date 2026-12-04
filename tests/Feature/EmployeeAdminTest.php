<?php

namespace Tests\Feature;

use App\Livewire\Admin\Employees\Form as EmployeeForm;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class EmployeeAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_super_admin_can_open_employee_pages(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $employee = Employee::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/employees')
            ->assertOk()
            ->assertSee('Karyawan')
            ->assertSee('wire:navigate', false)
            ->assertSee('employees-table', false)
            ->assertSee('employeesTable', false);

        $this->actingAs($admin)
            ->get('/admin/employees/create')
            ->assertOk()
            ->assertSee('wire:submit="save"', false);

        $this->actingAs($admin)
            ->get("/admin/employees/{$employee->id}/edit")
            ->assertOk()
            ->assertSee($employee->name);
    }

    public function test_user_without_employee_permission_is_forbidden(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/employees')->assertForbidden();
        $this->actingAs($user)->get('/admin/employees/data')->assertForbidden();
        $this->actingAs($user)->get('/admin/employees/create')->assertForbidden();
    }

    public function test_employee_data_endpoint_can_search_by_name_nik_and_address(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Employee::factory()->create([
            'name' => 'Siti Aminah',
            'nik' => '3171010170000001',
            'address' => 'Jl. Melati No. 10, Jakarta Selatan',
        ]);

        Employee::factory()->create([
            'name' => 'Budi Santoso',
            'nik' => '3171010170000002',
            'address' => 'Jl. Kenanga No. 20, Bandung',
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.employees.data', [
                'draw' => 1,
                'start' => 0,
                'length' => 20,
                'search' => ['value' => 'Siti'],
            ]))
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Siti Aminah');

        $this->actingAs($admin)
            ->getJson(route('admin.employees.data', [
                'search' => ['value' => '3171010170000002'],
            ]))
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.name', 'Budi Santoso');

        $this->actingAs($admin)
            ->getJson(route('admin.employees.data', [
                'search' => ['value' => 'Melati'],
            ]))
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.name', 'Siti Aminah');

        $this->actingAs($admin)
            ->getJson(route('admin.employees.data', [
                'search' => ['value' => 'tidak-ada-karyawan-ini'],
            ]))
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 0)
            ->assertJsonCount(0, 'data');
    }

    public function test_employee_data_endpoint_supports_server_side_pagination(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        foreach (range(1, 25) as $index) {
            Employee::factory()->create([
                'name' => 'Karyawan '.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'nik' => '3171010170'.str_pad((string) $index, 6, '0', STR_PAD_LEFT),
            ]);
        }

        $this->actingAs($admin)
            ->getJson(route('admin.employees.data', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
            ]))
            ->assertOk()
            ->assertJsonPath('recordsTotal', 25)
            ->assertJsonPath('recordsFiltered', 25)
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('data.0.name', 'Karyawan 25');

        $this->actingAs($admin)
            ->getJson(route('admin.employees.data', [
                'draw' => 3,
                'start' => 20,
                'length' => 10,
            ]))
            ->assertOk()
            ->assertJsonPath('recordsTotal', 25)
            ->assertJsonPath('recordsFiltered', 25)
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.name', 'Karyawan 05');

        $this->actingAs($admin)
            ->getJson(route('admin.employees.data', [
                'draw' => 2,
                'start' => 0,
                'length' => 10,
                'order' => [['column' => 0, 'dir' => 'asc']],
            ]))
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Karyawan 01');
    }

    public function test_employee_can_be_deleted_via_ajax(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $employee = Employee::factory()->create();

        $this->actingAs($admin)
            ->deleteJson("/admin/employees/{$employee->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Karyawan berhasil dihapus.');

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_employee_form_creates_and_updates_employee(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(EmployeeForm::class)
            ->set('name', 'Karyawan Baru')
            ->set('nik', '3171010170009999')
            ->set('address', 'Jl. Baru No. 1, Jakarta')
            ->call('save')
            ->assertRedirect(route('admin.employees.index'));

        $employee = Employee::where('nik', '3171010170009999')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(EmployeeForm::class, ['employee' => $employee])
            ->assertSet('name', 'Karyawan Baru')
            ->set('name', 'Karyawan Diperbarui')
            ->call('save')
            ->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'Karyawan Diperbarui',
        ]);
    }

    public function test_super_admin_can_manage_employees_via_http(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)->post('/admin/employees', [
            'name' => 'Karyawan HTTP',
            'nik' => '3171010170008888',
            'address' => 'Jl. HTTP No. 8, Jakarta',
        ])->assertRedirect('/admin/employees');

        $employee = Employee::where('nik', '3171010170008888')->firstOrFail();

        $this->actingAs($admin)->put("/admin/employees/{$employee->id}", [
            'name' => 'Karyawan HTTP Diperbarui',
            'nik' => '3171010170008888',
            'address' => 'Jl. HTTP No. 9, Jakarta',
        ])->assertRedirect('/admin/employees');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'Karyawan HTTP Diperbarui',
            'address' => 'Jl. HTTP No. 9, Jakarta',
        ]);

        $this->actingAs($admin)->delete("/admin/employees/{$employee->id}")
            ->assertRedirect('/admin/employees');

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_employee_nik_must_be_unique_and_sixteen_digits(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Employee::factory()->create(['nik' => '3171010170001234']);

        Livewire::actingAs($admin)
            ->test(EmployeeForm::class)
            ->set('name', 'Karyawan Duplikat')
            ->set('nik', '123')
            ->set('address', 'Jl. Contoh No. 1')
            ->call('save')
            ->assertHasErrors('nik');

        Livewire::actingAs($admin)
            ->test(EmployeeForm::class)
            ->set('name', 'Karyawan Duplikat')
            ->set('nik', '3171010170001234')
            ->set('address', 'Jl. Contoh No. 1')
            ->call('save')
            ->assertHasErrors('nik');
    }

    public function test_employee_table_has_search_indexes(): void
    {
        $this->assertTrue(Schema::hasIndex('employees', ['name']));
        $this->assertTrue(Schema::hasIndex('employees', ['nik'], 'unique'));
        $this->assertTrue(Schema::hasIndex('employees', ['address']));
    }

    public function test_seed_employees_command_creates_unique_valid_niks(): void
    {
        $this->artisan('employees:seed', [
            'count' => 25,
            '--fresh' => true,
        ])->assertSuccessful();

        $this->assertDatabaseCount('employees', 25);

        $niks = Employee::query()->pluck('nik');

        $this->assertCount(25, $niks->unique());
        $this->assertTrue($niks->every(fn (string $nik) => strlen($nik) === 16 && ctype_digit($nik)));
    }
}
