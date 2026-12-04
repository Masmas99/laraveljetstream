@php
    $selectedRoles = old('roles', isset($user) ? $user->roles->pluck('name')->all() : []);
@endphp

<form method="POST"
      action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}"
      class="space-y-6">
    @csrf

    @isset($user)
        @method('PUT')
    @endisset

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
            <input id="name"
                   name="name"
                   type="text"
                   value="{{ old('name', $user->name ?? '') }}"
                   required
                   autocomplete="name"
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
            <x-input-error for="name" class="mt-2" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email"
                   name="email"
                   type="email"
                   value="{{ old('email', $user->email ?? '') }}"
                   required
                   autocomplete="email"
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
            <x-input-error for="email" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Kata sandi</label>
            <input id="password"
                   name="password"
                   type="password"
                   autocomplete="new-password"
                   @if (! isset($user)) required @endif
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
            <p class="mt-1.5 text-xs text-gray-500">
                {{ isset($user) ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.' }}
            </p>
            <x-input-error for="password" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Ulangi kata sandi</label>
            <input id="password_confirmation"
                   name="password_confirmation"
                   type="password"
                   autocomplete="new-password"
                   @if (! isset($user)) required @endif
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
        </div>
    </div>

    <div>
        <p class="text-sm font-medium text-gray-700">Peran</p>
        <p class="mt-1 text-sm text-gray-500">Pilih satu atau lebih peran untuk pengguna ini.</p>

        <div class="mt-3 grid gap-2 sm:grid-cols-2">
            @forelse ($roles as $role)
                <label class="flex items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 transition hover:bg-gray-50">
                    <input type="checkbox"
                           name="roles[]"
                           value="{{ $role->name }}"
                           @checked(in_array($role->name, $selectedRoles, true))
                           class="rounded border-gray-300 text-gray-900 focus:ring-gray-900">
                    <span class="text-sm font-medium text-gray-700">{{ $role->name }}</span>
                </label>
            @empty
                <p class="text-sm text-gray-500">Belum ada role yang tersedia.</p>
            @endforelse
        </div>

        <x-input-error for="roles" class="mt-2" />
    </div>

    <div class="flex items-center gap-3 border-t border-gray-100 pt-6">
        <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
            {{ isset($user) ? 'Simpan perubahan' : 'Tambah pengguna' }}
        </button>

        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            Batal
        </a>
    </div>
</form>
