<x-admin-layout title="Dashboard">
    @php
        $user = auth()->user();

        $initials = collect(preg_split('/\s+/', trim($user->name)))
            ->filter()
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        $twoFactorEnabled = ! is_null($user->two_factor_secret);

        $hour = (int) now()->format('G');
        $greeting = $hour < 11
            ? 'Selamat pagi'
            : ($hour < 15
                ? 'Selamat siang'
                : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
    @endphp

    <div class="mx-auto max-w-6xl">
        {{-- Sapaan --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-900 text-sm font-semibold text-white">
                    @if ($user->profile_photo_path)
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                    @else
                        {{ $initials }}
                    @endif
                </div>

                <div>
                    <p class="text-sm text-gray-500">{{ $greeting }}, {{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
                    <h1 class="text-2xl font-semibold tracking-tight text-gray-900">{{ $user->name }}</h1>
                    <p class="mt-0.5 text-sm text-gray-500">{{ $user->email }}</p>
                </div>
            </div>

            <a href="{{ route('profile.show') }}"
               wire:navigate
               class="inline-flex items-center justify-center gap-2 self-start rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 sm:self-auto">
                <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Z" />
                </svg>
                Edit profil
            </a>
        </div>

        {{-- Ringkasan akun --}}
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Status akun</p>
                <div class="mt-3 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <span class="text-lg font-semibold text-gray-900">Aktif</span>
                </div>
                <p class="mt-1 text-sm text-gray-500">Akun dapat digunakan.</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Verifikasi dua faktor</p>
                <div class="mt-3">
                    @if ($twoFactorEnabled)
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-sm font-medium text-emerald-700">Aktif</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-sm font-medium text-amber-700">Nonaktif</span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-gray-500">Lapisan keamanan tambahan.</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Anggota sejak</p>
                <p class="mt-3 text-lg font-semibold text-gray-900">{{ $user->created_at->locale('id')->translatedFormat('F Y') }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $user->created_at->locale('id')->translatedFormat('j F Y') }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-5">
            {{-- Keamanan akun --}}
            <section class="rounded-2xl border border-gray-200 bg-white lg:col-span-3">
                <div class="border-b border-gray-100 px-6 py-5">
                    <h2 class="text-base font-semibold text-gray-900">Keamanan akun</h2>
                    <p class="mt-1 text-sm text-gray-500">Kelola akses dan perlindungan akun Anda.</p>
                </div>

                <div class="divide-y divide-gray-100 px-6">
                    <div class="flex items-center justify-between gap-4 py-4">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Autentikasi dua faktor</p>
                            <p class="mt-0.5 text-sm text-gray-500">Gunakan aplikasi authenticator saat masuk.</p>
                        </div>
                        <span class="shrink-0 text-sm {{ $twoFactorEnabled ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $twoFactorEnabled ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-4">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Kata sandi</p>
                            <p class="mt-0.5 text-sm text-gray-500">Perbarui kata sandi bila diperlukan.</p>
                        </div>
                        <a href="{{ route('profile.show') }}" wire:navigate class="shrink-0 text-sm font-medium text-gray-900 underline-offset-4 hover:underline">Ubah</a>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-4">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Sesi browser</p>
                            <p class="mt-0.5 text-sm text-gray-500">Keluar dari perangkat yang tidak dikenal.</p>
                        </div>
                        <a href="{{ route('profile.show') }}" wire:navigate class="shrink-0 text-sm font-medium text-gray-900 underline-offset-4 hover:underline">Kelola</a>
                    </div>
                </div>
            </section>

            {{-- Aksi cepat --}}
            <section class="rounded-2xl border border-gray-200 bg-white lg:col-span-2">
                <div class="border-b border-gray-100 px-6 py-5">
                    <h2 class="text-base font-semibold text-gray-900">Aksi cepat</h2>
                    <p class="mt-1 text-sm text-gray-500">Tujuan yang sering Anda butuhkan.</p>
                </div>

                <div class="p-2">
                    @can('employees.view')
                        <a href="{{ route('admin.employees.index') }}"
                           wire:navigate
                           class="flex items-center justify-between gap-3 rounded-xl px-4 py-3 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900">
                            <span class="flex items-center gap-3 text-sm font-medium text-gray-900">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                                </svg>
                                Data karyawan
                            </span>
                            <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    @endcan

                    <a href="{{ route('profile.show') }}"
                       wire:navigate
                       class="flex items-center justify-between gap-3 rounded-xl px-4 py-3 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900">
                        <span class="flex items-center gap-3 text-sm font-medium text-gray-900">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            Informasi profil
                        </span>
                        <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>

                    <a href="{{ route('profile.show') }}"
                       wire:navigate
                       class="flex items-center justify-between gap-3 rounded-xl px-4 py-3 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900">
                        <span class="flex items-center gap-3 text-sm font-medium text-gray-900">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                            Pengaturan keamanan
                        </span>
                        <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-center justify-between gap-3 rounded-xl px-4 py-3 text-left transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900">
                            <span class="flex items-center gap-3 text-sm font-medium text-gray-900">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                </svg>
                                Keluar
                            </span>
                            <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</x-admin-layout>
