@props(['variant' => 'neutral'])

@php
    $classes = match ($variant) {
        'accent' => 'sb-badge sb-badge-accent',
        'success' => 'sb-badge sb-badge-success',
        'warning' => 'sb-badge sb-badge-warning',
        'danger' => 'sb-badge sb-badge-danger',
        default => 'sb-badge sb-badge-neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</span>
