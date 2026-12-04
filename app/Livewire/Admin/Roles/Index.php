<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    public function mount(): void
    {
        abort_unless(auth()->user()?->can('roles.view'), 403);
    }

    public function delete(int $roleId): void
    {
        abort_unless(auth()->user()?->can('roles.delete'), 403);

        $role = Role::findOrFail($roleId);

        if ($role->name === 'super-admin') {
            $this->dispatch('notify', message: 'Role super-admin tidak dapat dihapus.', type: 'error');

            return;
        }

        $role->delete();

        $this->dispatch('notify', message: 'Role berhasil dihapus.', type: 'success');
    }

    public function render()
    {
        $roles = Role::query()
            ->withCount('permissions')
            ->orderBy('name')
            ->get();

        return view('livewire.admin.roles.index', [
            'roles' => $roles,
        ]);
    }
}
