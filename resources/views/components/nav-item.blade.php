@props([
    'title',
    'icon',
    'routes'
])

@php
    $isActive = request()->routeIs($routes);
@endphp

<li class="nav-item">
    <a href="{{ route($routes[0]) }}"
       class="nav-link {{ $isActive ? 'active' : '' }}">

        <i class="nav-icon {{ $icon }}"></i>
        <p>{{ $title }}</p>
    </a>
</li>
