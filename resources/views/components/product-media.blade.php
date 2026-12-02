@props([
    'path' => null,
    'shape' => 'circle',
    'alt' => '',
    'width' => null,
    'height' => null,
    'size' => 'card',
    'lazy' => true,
])

@php
    $shape = in_array($shape, ['circle', 'square', 'portrait', 'landscape', 'auto'], true) ? $shape : 'circle';
    $size = $size === 'large' ? 'large' : 'card';

    $container = [
        'card' => [
            'circle' => 'h-40 w-40 rounded-full ring-8 ring-white shadow-xl shadow-emerald-900/20',
            'square' => 'h-44 w-44 rounded-2xl ring-1 ring-emerald-900/10 shadow-lg shadow-emerald-900/10',
            'portrait' => 'h-52 w-40 rounded-2xl ring-1 ring-emerald-900/10 shadow-lg shadow-emerald-900/10',
            'landscape' => 'h-40 w-56 rounded-2xl ring-1 ring-emerald-900/10 shadow-lg shadow-emerald-900/10',
            'auto' => 'h-44 w-full max-w-56 rounded-2xl bg-white ring-1 ring-emerald-900/10',
        ],
        'large' => [
            'circle' => 'h-64 w-64 rounded-full ring-8 ring-white shadow-2xl shadow-emerald-900/20 md:h-80 md:w-80',
            'square' => 'h-64 w-64 rounded-3xl ring-1 ring-emerald-900/10 shadow-xl md:h-80 md:w-80',
            'portrait' => 'h-[26rem] w-72 max-w-full rounded-3xl ring-1 ring-emerald-900/10 shadow-xl md:h-[30rem] md:w-80',
            'landscape' => 'h-64 w-full max-w-2xl rounded-3xl ring-1 ring-emerald-900/10 shadow-xl md:h-80',
            'auto' => 'max-h-[26rem] w-full max-w-2xl rounded-3xl bg-white ring-1 ring-emerald-900/10 md:max-h-[30rem]',
        ],
    ][$size][$shape];

    $imageClass = $shape === 'auto' ? 'object-contain p-3' : 'object-cover';
    $isFallback = blank($path);
    $src = media_url($path, 'assets/legacy/real-logo.webp');
    $imgWidth = $width ?: ($isFallback ? 1200 : 800);
    $imgHeight = $height ?: ($isFallback ? 846 : 800);
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden bg-white {$container}"]) }}>
    <img src="{{ $src }}" alt="{{ $alt }}" width="{{ $imgWidth }}" height="{{ $imgHeight }}"
         loading="{{ $lazy ? 'lazy' : 'eager' }}" decoding="async"
         class="h-full w-full {{ $imageClass }}">
</div>
