<form wire:submit="save" class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama role</label>
        <input id="name"
               wire:model="name"
               type="text"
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
                @php
                    $groupLabel = \App\Support\PermissionFeature::label($group);
                    $groupDescription = \App\Support\PermissionFeature::description($group);
                @endphp

                <fieldset class="rounded-2xl border border-gray-200 p-4">
                    <legend class="px-1">
                        <span class="text-sm font-medium text-gray-900">{{ $groupLabel }}</span>
                        <span class="ml-2 rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600">
                            {{ $items->count() }} aksi
                        </span>
                    </legend>

                    <p class="mt-1 text-xs leading-relaxed text-gray-500">{{ $groupDescription }}</p>

                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($items as $permission)
                            @php($action = \Illuminate\Support\Str::after($permission->name, '.'))

                            <label class="flex items-start gap-3 rounded-lg px-2 py-1.5 transition hover:bg-gray-50">
                                <input type="checkbox"
                                       wire:model="permissions"
                                       value="{{ $permission->name }}"
                                       class="mt-0.5 rounded border-gray-300 text-gray-900 focus:ring-gray-900">
                                <span class="min-w-0">
                                    <span class="block text-sm text-gray-700">{{ \App\Support\PermissionFeature::actionLabel($action) }}</span>
                                    <span class="block font-mono text-[11px] text-gray-400">{{ $permission->name }}</span>
                                </span>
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
                wire:loading.attr="disabled"
                class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            <span wire:loading.remove wire:target="save">{{ $role ? 'Simpan perubahan' : 'Tambah role' }}</span>
            <span wire:loading wire:target="save">Menyimpan...</span>
        </button>

        <a href="{{ route('admin.roles.index') }}"
           wire:navigate
           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            Batal
        </a>
    </div>
</form>
