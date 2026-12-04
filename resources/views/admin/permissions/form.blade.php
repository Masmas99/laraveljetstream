<form method="POST"
      action="{{ isset($permission) ? route('admin.permissions.update', $permission) : route('admin.permissions.store') }}"
      class="space-y-6">
    @csrf

    @isset($permission)
        @method('PUT')
    @endisset

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama permission</label>
        <input id="name"
               name="name"
               type="text"
               value="{{ old('name', $permission->name ?? '') }}"
               required
               class="mt-1.5 block w-full rounded-xl border-gray-300 font-mono text-sm focus:border-gray-900 focus:ring-gray-900">
        <p class="mt-1.5 text-xs text-gray-500">Gunakan format resource.action, contoh: products.view.</p>
        <x-input-error for="name" class="mt-2" />
    </div>

    <div class="flex items-center gap-3 border-t border-gray-100 pt-6">
        <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
            {{ isset($permission) ? 'Simpan perubahan' : 'Tambah permission' }}
        </button>

        <a href="{{ route('admin.permissions.index') }}"
           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            Batal
        </a>
    </div>
</form>
