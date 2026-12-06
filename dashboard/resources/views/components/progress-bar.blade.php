@props([
    'current' => 0,
    'total' => 0,
])

@php
    $progress = $total > 0
        ? round($current / $total * 100, 1)
        : 0;

    $width = min(100, max(0, $progress));
@endphp

<div {{ $attributes }}>
    {{-- プログレスバー --}}
    <div class="h-1 overflow-hidden rounded-full bg-gray-300">
        <div
            class="h-full rounded-full bg-main"
            style="width: {{ $width }}%"
        ></div>
    </div>
</div>