<x-admin-layout title="Edit permission">
    <div class="max-w-2xl">
        <a href="{{ route('admin.permissions.index') }}"
           wire:navigate
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 transition hover:text-gray-900">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke permissions
        </a>

        <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-900">Edit permission</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui nama permission {{ $permission->name }}.</p>

        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6">
            <livewire:admin.permissions.form :permission="$permission" />
        </div>
    </div>
</x-admin-layout>
