<div>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Permissions</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                Daftar akses yang dapat diberikan ke setiap role. Permission dikelompokkan berdasarkan fitur agar lebih mudah diatur.
            </p>
        </div>

        @can('permissions.create')
            <a href="{{ route('admin.permissions.create') }}"
               wire:navigate
               class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 sm:self-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah permission
            </a>
        @endcan
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-600">
            <span class="h-1.5 w-1.5 rounded-full bg-gray-900"></span>
            {{ $groups->count() }} fitur
        </span>

        <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-600">
            {{ $permissions->count() }} permission
        </span>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative w-full max-w-sm">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>

            <input type="search"
                   wire:model.live.debounce.300ms="search"
                   autocomplete="off"
                   placeholder="Cari menu atau permission..."
                   aria-label="Cari menu permission"
                   class="block w-full rounded-xl border-gray-300 py-2.5 pl-10 pr-10 text-sm focus:border-gray-900 focus:ring-gray-900">

            <span wire:loading wire:target="search" class="absolute right-10 top-1/2 -translate-y-1/2 text-gray-400">
                <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z" />
                </svg>
            </span>

            @if ($search !== '')
                <button type="button"
                        wire:click="$set('search', '')"
                        aria-label="Hapus pencarian"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 transition hover:text-gray-900">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif
        </div>

        @if ($search !== '')
            <p class="text-xs text-gray-500">
                <span class="font-medium text-gray-900">{{ $visibleCount }}</span> menu ditemukan
            </p>
        @endif
    </div>

    @if ($permissions->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </span>

            <p class="mt-4 text-sm font-medium text-gray-900">Belum ada permission.</p>
            <p class="mt-1 text-sm text-gray-500">Tambahkan permission pertama untuk mulai mengatur akses per fitur.</p>

            @can('permissions.create')
                <a href="{{ route('admin.permissions.create') }}"
                   wire:navigate
                   class="mt-5 inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
                    Tambah permission
                </a>
            @endcan
        </div>
    @elseif ($groups->isEmpty())
        <div class="mt-4 rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>

            <p class="mt-3 text-sm font-medium text-gray-900">Menu tidak ditemukan.</p>
            <p class="mt-1 text-sm text-gray-500">Coba kata kunci lain atau reset pencarian.</p>

            <button type="button"
                    wire:click="$set('search', '')"
                    class="mt-4 text-sm font-medium text-gray-700 underline-offset-4 transition hover:text-gray-900 hover:underline">
                Reset pencarian
            </button>
        </div>
    @else
        <div class="mt-4 divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-200 bg-white">
            @foreach ($groups as $feature => $items)
                @php
                    $featureLabel = \App\Support\PermissionFeature::label($feature);
                    $featureDescription = \App\Support\PermissionFeature::description($feature);
                    $panelId = 'permission-feature-'.\Illuminate\Support\Str::slug($feature);
                @endphp

                <section wire:key="permission-feature-{{ $feature }}"
                         x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-controls="{{ $panelId }}"
                            class="flex w-full items-center gap-4 px-4 py-4 text-left transition hover:bg-gray-50/60 focus:outline-none focus-visible:bg-gray-50 focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-gray-900 sm:px-5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gray-900 text-sm font-semibold text-white">
                            {{ mb_strtoupper(mb_substr($featureLabel, 0, 1)) }}
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-gray-900">{{ $featureLabel }}</span>
                                <span class="rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600">
                                    {{ $items->count() }} aksi
                                </span>
                            </span>
                            <span class="mt-1 block text-xs leading-relaxed text-gray-500">{{ $featureDescription }}</span>
                        </span>

                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-gray-400">
                            <svg class="h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                    </button>

                    <div id="{{ $panelId }}"
                         x-show="open"
                         x-cloak
                         class="border-t border-gray-100 bg-gray-50/40">
                        <div class="divide-y divide-gray-100">
                            @foreach ($items as $permission)
                                @php
                                    $action = \Illuminate\Support\Str::after($permission->name, '.');
                                    $actionLabel = \App\Support\PermissionFeature::actionLabel($action);
                                @endphp

                                <div wire:key="permission-{{ $permission->id }}" class="flex flex-col gap-3 px-4 py-3.5 sm:flex-row sm:items-center sm:px-5">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-md bg-white px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-gray-500 ring-1 ring-inset ring-gray-200">
                                                {{ $actionLabel }}
                                            </span>
                                            <span class="font-mono text-[13px] font-medium text-gray-900">{{ $permission->name }}</span>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $permission->roles_count }} role menggunakan permission ini
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-3 self-end sm:self-auto">
                                        @can('permissions.update')
                                            <a href="{{ route('admin.permissions.edit', $permission) }}"
                                               wire:navigate
                                               class="text-xs font-medium text-gray-600 underline-offset-4 transition hover:text-gray-900 hover:underline">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('permissions.delete')
                                            <button type="button"
                                                    x-data
                                                    @click="window.confirmAction({
                                                        title: 'Hapus permission?',
                                                        text: @js('Permission '.$permission->name.' akan dihapus permanen.'),
                                                    }).then((confirmed) => confirmed && $wire.delete({{ $permission->id }}))"
                                                    class="text-xs font-medium text-red-600 underline-offset-4 transition hover:text-red-700 hover:underline">
                                                Hapus
                                            </button>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</div>
