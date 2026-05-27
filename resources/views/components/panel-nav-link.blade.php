@props(['href', 'active' => false])

@php
    $base = 'nav-link rounded-2 ';
    $base .= $active ? 'active bg-primary fw-semibold text-white' : 'text-white-50';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</a>
