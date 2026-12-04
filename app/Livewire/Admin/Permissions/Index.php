<?php

namespace App\Livewire\Admin\Permissions;

use App\Support\PermissionFeature;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

class Index extends Component
{
    #[Url(as: 'search')]
    public string $search = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('permissions.view'), 403);
    }

    public function delete(int $permissionId): void
    {
        abort_unless(auth()->user()?->can('permissions.delete'), 403);

        Permission::findOrFail($permissionId)->delete();

        $this->dispatch('notify', message: 'Permission berhasil dihapus.', type: 'success');
    }

    public function render()
    {
        $permissions = Permission::query()
            ->withCount('roles')
            ->get()
            ->sortBy(fn (Permission $permission) => PermissionFeature::permissionSortKey($permission->name))
            ->values();

        $groups = $permissions
            ->groupBy(fn (Permission $permission) => Str::before($permission->name, '.'))
            ->sortKeysUsing(fn (string $first, string $second) => PermissionFeature::compare($first, $second));

        $search = trim($this->search);

        if ($search !== '') {
            $needle = mb_strtolower($search);

            $groups = $groups->filter(function ($items, $feature) use ($needle) {
                $actions = $items
                    ->map(fn (Permission $permission) => PermissionFeature::actionLabel(Str::after($permission->name, '.')))
                    ->implode(' ');

                $haystack = mb_strtolower(implode(' ', [
                    $feature,
                    PermissionFeature::label($feature),
                    PermissionFeature::description($feature),
                    $items->pluck('name')->implode(' '),
                    $actions,
                ]));

                return str_contains($haystack, $needle);
            });
        }

        return view('livewire.admin.permissions.index', [
            'groups' => $groups,
            'permissions' => $permissions,
            'visibleCount' => $groups->count(),
        ]);
    }
}
