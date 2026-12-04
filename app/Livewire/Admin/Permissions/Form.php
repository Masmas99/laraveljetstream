<?php

namespace App\Livewire\Admin\Permissions;

use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

class Form extends Component
{
    #[Locked]
    public ?Permission $permission = null;

    public string $name = '';

    public function mount(): void
    {
        $permission = $this->permission;

        abort_unless(auth()->user()?->can($permission ? 'permissions.update' : 'permissions.create'), 403);

        $this->name = $permission?->name ?? '';
    }

    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:125',
                Rule::unique('permissions', 'name')->ignore($this->permission?->id),
            ],
        ];
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can($this->permission ? 'permissions.update' : 'permissions.create'), 403);

        $data = $this->validate();

        if ($this->permission) {
            $this->permission->update(['name' => $data['name']]);

            session()->flash('status', 'Permission berhasil diperbarui.');
        } else {
            Permission::create(['name' => $data['name'], 'guard_name' => 'web']);

            session()->flash('status', 'Permission berhasil ditambahkan.');
        }

        $this->redirectRoute('admin.permissions.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.permissions.form');
    }
}
