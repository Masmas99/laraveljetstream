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
            <label for="nik" class="block text-sm font-medium text-gray-700">NIK</label>
            <input id="nik"
                   wire:model="nik"
                   type="text"
                   required
                   inputmode="numeric"
                   maxlength="16"
                   pattern="[0-9]{16}"
                   autocomplete="off"
                   placeholder="16 digit angka"
                   class="mt-1.5 block w-full rounded-xl border-gray-300 font-mono text-sm focus:border-gray-900 focus:ring-gray-900">
            <p class="mt-1.5 text-xs text-gray-500">NIK harus terdiri dari 16 digit dan unik.</p>
            <x-input-error for="nik" class="mt-2" />
        </div>
    </div>

    <div>
        <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
        <textarea id="address"
                  wire:model="address"
                  rows="4"
                  required
                  class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900"></textarea>
        <x-input-error for="address" class="mt-2" />
    </div>

    <div class="flex items-center gap-3 border-t border-gray-100 pt-6">
        <button type="submit"
                wire:loading.attr="disabled"
                class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            <span wire:loading.remove wire:target="save">{{ $employee ? 'Simpan perubahan' : 'Tambah karyawan' }}</span>
            <span wire:loading wire:target="save">Menyimpan...</span>
        </button>

        <a href="{{ route('admin.employees.index') }}"
           wire:navigate
           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            Batal
        </a>
    </div>
</form>
