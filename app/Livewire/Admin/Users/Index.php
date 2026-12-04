<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url(as: 'search')]
    public string $search = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('users.view'), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(int $userId): void
    {
        abort_unless(auth()->user()?->can('users.delete'), 403);

        $user = User::findOrFail($userId);

        if ($user->is(auth()->user())) {
            $this->dispatch('notify', message: 'Anda tidak dapat menghapus akun sendiri.', type: 'error');

            return;
        }

        if ($user->hasRole('super-admin') && User::role('super-admin')->count() <= 1) {
            $this->dispatch('notify', message: 'Super admin terakhir tidak dapat dihapus.', type: 'error');

            return;
        }

        $user->delete();

        if (User::query()->count() <= ($this->getPage() - 1) * 10) {
            $this->setPage(max(1, $this->getPage() - 1));
        }

        $this->dispatch('notify', message: 'Pengguna berhasil dihapus.', type: 'success');
    }

    public function render()
    {
        $search = trim($this->search);

        $users = User::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.users.index', [
            'users' => $users,
        ]);
    }
}
