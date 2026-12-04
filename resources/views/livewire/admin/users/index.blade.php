<div>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Pengguna</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola akun dan peran pengguna aplikasi.</p>
        </div>

        @can('users.create')
            <a href="{{ route('admin.users.create') }}"
               wire:navigate
               class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 sm:self-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah pengguna
            </a>
        @endcan
    </div>

    <div class="mt-6 flex flex-col gap-2 sm:flex-row">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
            </svg>
            <input type="search"
                   wire:model.live.debounce.300ms="search"
                   autocomplete="off"
                   placeholder="Cari nama atau email"
                   aria-label="Cari pengguna"
                   class="block w-full rounded-xl border-gray-300 py-2.5 pl-10 text-sm focus:border-gray-900 focus:ring-gray-900">

            <span wire:loading wire:target="search" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z" />
                </svg>
            </span>
        </div>

        @if ($search !== '')
            <button type="button"
                    wire:click="$set('search', '')"
                    class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900">
                Reset
            </button>
        @endif
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th scope="col" class="px-6 py-3.5 font-medium">Nama</th>
                        <th scope="col" class="px-6 py-3.5 font-medium">Peran</th>
                        <th scope="col" class="px-6 py-3.5 font-medium">Bergabung</th>
                        <th scope="col" class="px-6 py-3.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        <tr wire:key="user-{{ $user->id }}" class="transition hover:bg-gray-50/60">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="mt-0.5 text-gray-500">{{ $user->email }}</div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse ($user->roles as $role)
                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400">Tanpa peran</span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-4">
                                    @can('users.update')
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           wire:navigate
                                           class="font-medium text-gray-700 underline-offset-4 transition hover:text-gray-900 hover:underline">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('users.delete')
                                        <button type="button"
                                                x-data
                                                @click="window.confirmAction({
                                                    title: 'Hapus pengguna?',
                                                    text: @js('Pengguna '.$user->name.' akan dihapus permanen.'),
                                                }).then((confirmed) => confirmed && $wire.delete({{ $user->id }}))"
                                                class="font-medium text-red-600 underline-offset-4 transition hover:text-red-700 hover:underline">
                                            Hapus
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $search !== '' ? 'Pengguna tidak ditemukan.' : 'Belum ada pengguna.' }}
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $search !== '' ? 'Coba kata kunci lain.' : 'Tambahkan pengguna pertama untuk memulai.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-gray-100 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
