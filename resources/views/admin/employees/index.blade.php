<x-admin-layout title="Karyawan">
    <div
        x-data="employeesTable({
            dataUrl: @js(route('admin.employees.data')),
            deleteUrl: @js(route('admin.employees.destroy', ['employee' => '__ID__'])),
            canUpdate: @js(auth()->user()->can('employees.update')),
            canDelete: @js(auth()->user()->can('employees.delete')),
        })"
    >
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Karyawan</h1>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Kelola data karyawan. Pencarian mencakup nama, NIK, dan alamat.
                </p>
            </div>

            @can('employees.create')
                <a href="{{ route('admin.employees.create') }}"
                   wire:navigate
                   class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 sm:self-auto">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah karyawan
                </a>
            @endcan
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-600">
                <span class="h-1.5 w-1.5 rounded-full bg-gray-900"></span>
                {{ number_format($totalEmployees, 0, ',', '.') }} karyawan
            </span>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="employees-datatable p-4 sm:p-6">
                <table x-ref="table" id="employees-table" class="w-full min-w-[720px]">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">NIK</th>
                            <th scope="col">Alamat</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
