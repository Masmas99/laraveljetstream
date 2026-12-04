@props(['title' => 'Panel admin'])

@php
    $user = auth()->user();

    $initials = collect(preg_split('/\s+/', trim($user->name)))
        ->filter()
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }} - {{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <script>
            (function () {
                try {
                    if (window.localStorage.getItem('admin.sidebar.hidden') === 'true') {
                        document.documentElement.classList.add('admin-sidebar-hidden');
                    }
                } catch (error) {
                    // localStorage may be unavailable; fall back to the visible state.
                }
            })();
        </script>
    </head>
    <body class="font-sans antialiased">
        <x-banner />
        <x-flash-data />

        <a href="#main-content"
           class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-gray-900 focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">
            Lewati ke konten
        </a>

        <div x-data="{
                sidebarOpen: false,
                sidebarHidden: document.documentElement.classList.contains('admin-sidebar-hidden'),
                toggleSidebar() {
                    if (window.matchMedia('(min-width: 1024px)').matches) {
                        this.sidebarOpen = false;
                        this.sidebarHidden = ! this.sidebarHidden;
                        document.documentElement.classList.toggle('admin-sidebar-hidden', this.sidebarHidden);

                        try {
                            window.localStorage.setItem('admin.sidebar.hidden', this.sidebarHidden ? 'true' : 'false');
                        } catch (error) {
                            // Ignore storage failures; the toggle still works for this visit.
                        }

                        return;
                    }

                    this.sidebarOpen = ! this.sidebarOpen;
                },
             }"
             class="min-h-screen bg-gray-50">
            {{-- Overlay (mobile) --}}
            <div x-show="sidebarOpen"
                 x-cloak
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-30 bg-gray-900/40 lg:hidden"></div>

            {{-- Sidebar --}}
            <aside id="admin-sidebar"
                   aria-label="Navigasi utama"
                   class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full border-r border-gray-200 bg-white transition-transform duration-200 ease-out lg:translate-x-0"
                   :style="sidebarOpen ? 'transform: translateX(0)' : ''">
                <x-admin-sidebar />
            </aside>

            <div class="admin-shell lg:pl-64">
                {{-- Top bar --}}
                <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-gray-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
                    <button type="button"
                            @click="toggleSidebar()"
                            :aria-expanded="! sidebarHidden"
                            :title="sidebarHidden ? 'Tampilkan sidebar' : 'Sembunyikan sidebar'"
                            class="hidden rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 lg:inline-flex">
                        <span class="sr-only" x-text="sidebarHidden ? 'Tampilkan sidebar' : 'Sembunyikan sidebar'">Sembunyikan sidebar</span>
                        <svg x-show="! sidebarHidden" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="sidebarHidden" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h7.5m-7.5 5.25h16.5" />
                        </svg>
                    </button>

                    <button type="button"
                            @click="sidebarOpen = true"
                            class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 lg:hidden">
                        <span class="sr-only">Buka menu</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <p class="text-sm font-medium text-gray-500">{{ $title }}</p>

                    <a href="{{ route('profile.show') }}"
                       wire:navigate
                       class="ml-auto flex items-center gap-3 rounded-full border border-gray-200 py-1 pl-1 pr-3 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900">
                        <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full bg-gray-900 text-xs font-semibold text-white">
                            @if ($user->profile_photo_path)
                                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                {{ $initials }}
                            @endif
                        </span>
                        <span class="hidden max-w-[10rem] truncate text-sm font-medium text-gray-700 sm:block">{{ $user->name }}</span>
                    </a>
                </header>

                {{-- Content --}}
                <main id="main-content" class="px-4 py-8 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
