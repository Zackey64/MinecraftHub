@props([
    'route',
    'icon',
    'label',
])

@php
    $active = request()->routeIs(
        str_replace('.index', '.*', $route)
    );
@endphp

<a
    href="{{ Route::has($route) ? route($route) : '#' }}"
    @class([
        'flex-1 flex flex-col items-center gap-1',
        'transition-colors',
        'text-main font-bold' => $active,
        'text-gray-600 hover:text-main' => !$active,
    ])
>
    <i data-lucide="{{ $icon }}" class="size-6"></i>

    <span class="text-xs">
        {{ $label }}
    </span>
</a>