@php
    $selectedPermissions = old('permissions', isset($role) ? $role->permissions->pluck('name')->all() : []);
    $groupedPermissions = $permissions->groupBy(fn ($permission) => \Illuminate\Support\Str::before($permission->name, '.'));
@endphp

<form method="POST"
      action="{{ isset($role) ? route('admin.roles.update', $role) : route('admin.roles.store') }}"
      class="space-y-6">
    @csrf

    @isset($role)
        @method('PUT')
    @endisset

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama role</label>
        <input id="name"
               name="name"
               type="text"
               value="{{ old('name', $role->name ?? '') }}"
               required
               class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
        <p class="mt-1.5 text-xs text-gray-500">Contoh: admin, editor, operator.</p>
        <x-input-error for="name" class="mt-2" />
    </div>

    <div>
        <p class="text-sm font-medium text-gray-700">Permission</p>
        <p class="mt-1 text-sm text-gray-500">Pilih akses yang dimiliki role ini.</p>

        <div class="mt-3 space-y-3">
            @forelse ($groupedPermissions as $group => $items)
                <fieldset class="rounded-xl border border-gray-200 p-4">
                    <legend class="px-1 text-sm font-medium text-gray-900">{{ ucfirst($group) }}</legend>

                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($items as $permission)
                            <label class="flex items-center gap-3 rounded-lg px-2 py-1.5 transition hover:bg-gray-50">
                                <input type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}"
                                       @checked(in_array($permission->name, $selectedPermissions, true))
                                       class="rounded border-gray-300 text-gray-900 focus:ring-gray-900">
                                <span class="text-sm text-gray-700">{{ \Illuminate\Support\Str::after($permission->name, '.') }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @empty
                <p class="text-sm text-gray-500">Belum ada permission yang tersedia.</p>
            @endforelse
        </div>

        <x-input-error for="permissions" class="mt-2" />
    </div>

    <div class="flex items-center gap-3 border-t border-gray-100 pt-6">
        <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
            {{ isset($role) ? 'Simpan perubahan' : 'Tambah role' }}
        </button>

        <a href="{{ route('admin.roles.index') }}"
           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            Batal
        </a>
    </div>
</form>
