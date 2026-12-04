<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Form extends Component
{
    #[Locked]
    public ?User $user = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public array $roles = [];

    public function mount(): void
    {
        $user = $this->user;

        abort_unless(auth()->user()?->can($user ? 'users.update' : 'users.create'), 403);

        if (! $user) {
            return;
        }

        $user->loadMissing('roles');

        $this->name = $user->name;
        $this->email = $user->email;
        $this->roles = $user->roles->pluck('name')->all();
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users')->ignore($this->user?->id),
            ],
            'password' => $this->user
                ? ['nullable', 'confirmed', Password::defaults()]
                : ['required', 'confirmed', Password::defaults()],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ];
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can($this->user ? 'users.update' : 'users.create'), 403);

        $data = $this->validate();
        $roles = collect($data['roles'] ?? [])->sort()->values();

        if ($this->user) {
            $currentRoles = $this->user->getRoleNames()->sort()->values();

            if ($this->user->is(auth()->user()) && $roles->all() !== $currentRoles->all()) {
                $this->addError('roles', 'Anda tidak dapat mengubah peran akun sendiri.');
                $this->dispatch('notify', message: 'Peran akun sendiri tidak dapat diubah.', type: 'error');

                return;
            }

            $this->user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            if (filled($data['password'] ?? null)) {
                $this->user->password = $data['password'];
            }

            $this->user->save();
            $this->user->syncRoles($roles->all());

            session()->flash('status', 'Pengguna berhasil diperbarui.');
        } else {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $user->syncRoles($roles->all());

            session()->flash('status', 'Pengguna berhasil ditambahkan.');
        }

        $this->redirectRoute('admin.users.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.users.form', [
            'availableRoles' => Role::orderBy('name')->get(),
        ]);
    }
}
