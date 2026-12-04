@props(['code', 'title', 'description'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $code }} - {{ $title }} - {{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-50 font-sans antialiased">
        <x-banner />

        @php
            $canViewDashboard = false;

            if (auth()->check()) {
                try {
                    $canViewDashboard = auth()->user()->can('dashboard.view');
                } catch (\Throwable) {
                    $canViewDashboard = false;
                }
            }
        @endphp

        <div class="flex min-h-screen flex-col">
            <header class="flex items-center justify-between px-6 py-6 sm:px-10 lg:px-16">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-4">
                    <x-application-mark class="h-8 w-auto" />
                    <span class="text-sm font-semibold text-gray-900">{{ config('app.name', 'Laravel') }}</span>
                </a>

                @auth
                    <span class="hidden max-w-[16rem] truncate text-sm text-gray-500 sm:block">
                        {{ auth()->user()->email }}
                    </span>
                @endauth
            </header>

            <main class="flex flex-1 items-center px-6 py-12 sm:px-10 lg:px-16">
                <div class="mx-auto grid w-full max-w-5xl items-center gap-10 lg:grid-cols-[minmax(0,auto)_minmax(0,1fr)] lg:gap-16">
                    <div class="relative">
                        <span aria-hidden="true"
                              class="block select-none text-[7rem] font-semibold leading-none tracking-[-0.08em] text-gray-200 sm:text-[10rem] lg:text-[12rem]">
                            {{ $code }}
                        </span>

                        <span aria-hidden="true"
                              class="absolute -right-2 top-1/2 hidden h-16 w-px -translate-y-1/2 bg-gray-200 lg:block"></span>
                    </div>

                    <div class="max-w-md">
                        <p class="text-sm font-medium text-gray-500">Error {{ $code }}</p>

                        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl">
                            {{ $title }}
                        </h1>

                        <p class="mt-4 text-base leading-relaxed text-gray-500">
                            {{ $description }}
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            @auth
                                @if ($canViewDashboard)
                                    <a href="{{ route('dashboard') }}"
                                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
                                        Ke dashboard
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>

                                    <a href="{{ route('profile.show') }}"
                                       class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
                                        Profil
                                    </a>
                                @else
                                    <a href="{{ route('profile.show') }}"
                                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
                                        Ke profil
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                @endif
                            @else
                                <a href="{{ url('/') }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
                                    Ke beranda
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>

                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
                                    Masuk
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </main>

            <footer class="border-t border-gray-200 px-6 py-6 text-xs text-gray-400 sm:px-10 lg:px-16">
                &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}
            </footer>
        </div>
    </body>
</html>
