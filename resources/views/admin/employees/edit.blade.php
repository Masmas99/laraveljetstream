<x-admin-layout title="Edit karyawan">
    <div class="max-w-3xl">
        <a href="{{ route('admin.employees.index') }}"
           wire:navigate
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke karyawan
        </a>

        <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-900">Edit karyawan</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui data karyawan {{ $employee->name }}.</p>

        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6">
            <livewire:admin.employees.form :employee="$employee" />
        </div>
    </div>
</x-admin-layout>
