@props(['href', 'active' => false])

<a href="{{ $href }}"
   wire:navigate
   @if ($active) aria-current="page" @endif
   @class([
       'group flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition',
       'bg-gray-100 text-gray-900' => $active,
       'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => ! $active,
   ])>
    <span @class([
        'shrink-0',
        'text-gray-900' => $active,
        'text-gray-400 group-hover:text-gray-500' => ! $active,
    ])>
        {{ $icon }}
    </span>
    {{ $slot }}
</a>
