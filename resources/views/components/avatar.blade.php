@props(['color' => null, 'size' => 64, 'label' => null])
@php
    // Die Farbe landet in einem style-Attribut, deshalb hier noch einmal prüfen.
    $fill = is_string($color) && preg_match('/\A#[0-9a-fA-F]{6}\z/', $color) ? $color : \App\Models\User::DEFAULT_AVATAR_COLOR;
@endphp
<svg {{ $attributes->class('avatar') }} width="{{ (int) $size }}" height="{{ (int) $size }}" viewBox="0 0 16 16"
     shape-rendering="crispEdges" style="--avatar: {{ $fill }}"
     @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    <g fill="#1b1437">
        <rect x="3" y="0" width="3" height="3"/><rect x="10" y="0" width="3" height="3"/>
        <rect x="4" y="2" width="8" height="2"/><rect x="3" y="3" width="10" height="2"/>
        <rect x="2" y="4" width="12" height="9"/><rect x="3" y="13" width="10" height="1"/>
        <rect x="3" y="14" width="4" height="2"/><rect x="9" y="14" width="4" height="2"/>
    </g>
    <g fill="var(--avatar)">
        <rect x="4" y="1" width="1" height="2"/><rect x="11" y="1" width="1" height="2"/>
        <rect x="5" y="3" width="6" height="1"/><rect x="4" y="4" width="8" height="1"/>
        <rect x="3" y="5" width="10" height="8"/>
        <rect x="4" y="13" width="2" height="2"/><rect x="10" y="13" width="2" height="2"/>
    </g>
    <g fill="#fff" opacity=".35"><rect x="4" y="5" width="3" height="1"/><rect x="6" y="10" width="4" height="2"/></g>
    <g fill="#1b1437" opacity=".18"><rect x="12" y="6" width="1" height="7"/><rect x="4" y="12" width="8" height="1"/></g>
    <g fill="#fff"><rect x="5" y="6" width="2" height="3"/><rect x="9" y="6" width="2" height="3"/></g>
    <g fill="#1b1437"><rect x="6" y="7" width="1" height="2"/><rect x="10" y="7" width="1" height="2"/><rect x="7" y="10" width="2" height="1"/></g>
</svg>
