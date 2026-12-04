<?php

namespace App\Livewire\Admin\Roles;

use App\Support\PermissionFeature;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class Form extends Component
{
    #[Locked]
    public ?Role $role = null;

    public string $name = '';

    public array $permissions = [];

    public function mount(): void
    {
        $role = $this->role;

        abort_unless(auth()->user()?->can($role ? 'roles.update' : 'roles.create'), 403);

        if (! $role) {
            return;
        }

        $role->loadMissing('permissions');

        $this->name = $role->name;
        $this->permissions = $role->permissions->pluck('name')->all();
    }

    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:125',
                Rule::unique('roles', 'name')->ignore($this->role?->id),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can($this->role ? 'roles.update' : 'roles.create'), 403);

        $data = $this->validate();

        if ($this->role?->name === 'super-admin' && $data['name'] !== 'super-admin') {
            $this->addError('name', 'Nama role super-admin tidak dapat diubah.');
            $this->dispatch('notify', message: 'Nama role super-admin tidak dapat diubah.', type: 'error');

            return;
        }

        $permissions = $data['permissions'] ?? [];

        if ($this->role) {
            $this->role->update(['name' => $data['name']]);
            $this->role->syncPermissions($permissions);

            session()->flash('status', 'Role berhasil diperbarui.');
        } else {
            $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
            $role->syncPermissions($permissions);

            session()->flash('status', 'Role berhasil ditambahkan.');
        }

        $this->redirectRoute('admin.roles.index', navigate: true);
    }

    public function render()
    {
        $groupedPermissions = Permission::query()
            ->orderBy('name')
            ->get()
            ->sortBy(fn (Permission $permission) => PermissionFeature::permissionSortKey($permission->name))
            ->groupBy(fn (Permission $permission) => Str::before($permission->name, '.'))
            ->sortKeysUsing(fn (string $first, string $second) => PermissionFeature::compare($first, $second));

        return view('livewire.admin.roles.form', [
            'groupedPermissions' => $groupedPermissions,
        ]);
    }
}
