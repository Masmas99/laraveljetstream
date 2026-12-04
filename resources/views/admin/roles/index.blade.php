<x-admin-layout title="Roles">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Roles</h1>
            <p class="mt-1 text-sm text-gray-500">Atur kumpulan permission untuk setiap peran.</p>
        </div>

        @can('roles.create')
            <a href="{{ route('admin.roles.create') }}"
               class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 sm:self-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah role
            </a>
        @endcan
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th scope="col" class="px-6 py-3.5 font-medium">Nama</th>
                        <th scope="col" class="px-6 py-3.5 font-medium">Permission</th>
                        <th scope="col" class="px-6 py-3.5 font-medium">Pengguna</th>
                        <th scope="col" class="px-6 py-3.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($roles as $role)
                        <tr class="transition hover:bg-gray-50/60">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-gray-900">{{ $role->name }}</span>

                                    @if ($role->name === 'super-admin')
                                        <span class="inline-flex items-center rounded-full bg-gray-900 px-2.5 py-1 text-xs font-medium text-white">Sistem</span>
                                    @endif
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                {{ $role->permissions_count }} permission
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                {{ $role->users()->count() }} pengguna
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-4">
                                    @can('roles.update')
                                        <a href="{{ route('admin.roles.edit', $role) }}"
                                           class="font-medium text-gray-700 underline-offset-4 transition hover:text-gray-900 hover:underline">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('roles.delete')
                                        @if ($role->name !== 'super-admin')
                                            <form method="POST"
                                                  action="{{ route('admin.roles.destroy', $role) }}"
                                                  data-confirm-title="Hapus role?"
                                                  data-confirm="Role {{ $role->name }} akan dihapus permanen.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="font-medium text-red-600 underline-offset-4 transition hover:text-red-700 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <p class="text-sm font-medium text-gray-900">Belum ada role.</p>
                                <p class="mt-1 text-sm text-gray-500">Tambahkan role pertama untuk mulai mengatur akses.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
