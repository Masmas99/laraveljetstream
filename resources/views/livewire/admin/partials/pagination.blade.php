@if ($paginator->hasPages())
    <div class="flex flex-col gap-4 border-t border-gray-100 px-6 py-4 lg:flex-row lg:items-center lg:justify-between">
        <p class="text-sm text-gray-500">
            Menampilkan
            <span class="font-medium text-gray-900">{{ number_format($paginator->firstItem() ?? 0, 0, ',', '.') }}</span>
            sampai
            <span class="font-medium text-gray-900">{{ number_format($paginator->lastItem() ?? 0, 0, ',', '.') }}</span>
            dari
            <span class="font-medium text-gray-900">{{ number_format($paginator->total(), 0, ',', '.') }}</span>
            data
        </p>

        <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center gap-1">
            @php
                $pageName = $paginator->getPageName();
                $buttonClass = 'inline-flex h-9 items-center justify-center rounded-lg border border-gray-200 bg-white px-3 text-sm font-medium text-gray-600 transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-40';
                $numberClass = 'inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg border border-gray-200 bg-white px-2 text-sm font-medium text-gray-600 transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-40';
                $disabledClass = 'inline-flex h-9 cursor-default items-center justify-center rounded-lg border border-gray-200 bg-white px-3 text-sm font-medium text-gray-400 opacity-40';
                $disabledNumberClass = 'inline-flex h-9 min-w-[2.25rem] cursor-default items-center justify-center rounded-lg border border-gray-200 bg-white px-2 text-sm font-medium text-gray-400 opacity-40';
            @endphp

            {{-- First page --}}
            @if ($paginator->onFirstPage())
                <span class="{{ $disabledClass }}" aria-disabled="true" aria-label="Halaman pertama">
                    <span class="sm:hidden" aria-hidden="true">&laquo;</span>
                    <span class="hidden sm:inline">Pertama</span>
                </span>
            @else
                <button type="button"
                        wire:click="gotoPage(1, '{{ $pageName }}')"
                        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        wire:loading.attr="disabled"
                        class="{{ $buttonClass }}"
                        aria-label="Halaman pertama">
                    <span class="sm:hidden" aria-hidden="true">&laquo;</span>
                    <span class="hidden sm:inline">Pertama</span>
                </button>
            @endif

            {{-- Previous page --}}
            @if ($paginator->onFirstPage())
                <span class="{{ $disabledNumberClass }}" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </span>
            @else
                <button type="button"
                        wire:click="previousPage('{{ $pageName }}')"
                        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        wire:loading.attr="disabled"
                        class="{{ $numberClass }}"
                        aria-label="Halaman sebelumnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-9 min-w-[2.25rem] items-center justify-center px-2 text-sm text-gray-400" aria-disabled="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <span wire:key="paginator-{{ $pageName }}-page-{{ $page }}">
                            @if ($page == $paginator->currentPage())
                                <span class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg border border-gray-900 bg-gray-900 px-2 text-sm font-semibold text-white" aria-current="page">
                                    {{ $page }}
                                </span>
                            @else
                                <button type="button"
                                        wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                                        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                                        wire:loading.attr="disabled"
                                        class="{{ $numberClass }}"
                                        aria-label="Ke halaman {{ $page }}">
                                    {{ $page }}
                                </button>
                            @endif
                        </span>
                    @endforeach
                @endif
            @endforeach

            {{-- Next page --}}
            @if ($paginator->hasMorePages())
                <button type="button"
                        wire:click="nextPage('{{ $pageName }}')"
                        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        wire:loading.attr="disabled"
                        class="{{ $numberClass }}"
                        aria-label="Halaman berikutnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            @else
                <span class="{{ $disabledNumberClass }}" aria-disabled="true" aria-label="Halaman berikutnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif

            {{-- Last page --}}
            @if ($paginator->currentPage() >= $paginator->lastPage())
                <span class="{{ $disabledClass }}" aria-disabled="true" aria-label="Halaman terakhir">
                    <span class="hidden sm:inline">Terakhir</span>
                    <span class="sm:hidden" aria-hidden="true">&raquo;</span>
                </span>
            @else
                <button type="button"
                        wire:click="gotoPage({{ $paginator->lastPage() }}, '{{ $pageName }}')"
                        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        wire:loading.attr="disabled"
                        class="{{ $buttonClass }}"
                        aria-label="Halaman terakhir">
                    <span class="hidden sm:inline">Terakhir</span>
                    <span class="sm:hidden" aria-hidden="true">&raquo;</span>
                </button>
            @endif
        </nav>
    </div>
@endif
