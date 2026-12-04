<form wire:submit="save" class="space-y-6">
    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
            <input id="name"
                   wire:model="name"
                   type="text"
                   required
                   autocomplete="name"
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
            <x-input-error for="name" class="mt-2" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email"
                   wire:model="email"
                   type="email"
                   required
                   autocomplete="email"
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
            <x-input-error for="email" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Kata sandi</label>
            <input id="password"
                   wire:model="password"
                   type="password"
                   autocomplete="new-password"
                   @if (! $user) required @endif
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
            <p class="mt-1.5 text-xs text-gray-500">
                {{ $user ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.' }}
            </p>
            <x-input-error for="password" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Ulangi kata sandi</label>
            <input id="password_confirmation"
                   wire:model="password_confirmation"
                   type="password"
                   autocomplete="new-password"
                   @if (! $user) required @endif
                   class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
        </div>
    </div>

    <div>
        <p class="text-sm font-medium text-gray-700">Peran</p>
        <p class="mt-1 text-sm text-gray-500">Pilih satu atau lebih peran untuk pengguna ini.</p>

        <div class="mt-3 grid gap-2 sm:grid-cols-2">
            @forelse ($availableRoles as $role)
                <label class="flex items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 transition hover:bg-gray-50">
                    <input type="checkbox"
                           wire:model="roles"
                           value="{{ $role->name }}"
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
                wire:loading.attr="disabled"
                class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            <span wire:loading.remove wire:target="save">{{ $user ? 'Simpan perubahan' : 'Tambah pengguna' }}</span>
            <span wire:loading wire:target="save">Menyimpan...</span>
        </button>

        <a href="{{ route('admin.users.index') }}"
           wire:navigate
           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            Batal
        </a>
    </div>
</form>
