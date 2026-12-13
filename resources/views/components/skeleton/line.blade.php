@props([
    'width' => 'w-full',
    'height' => 'h-3.5',
    'rounded' => 'rounded-full',
])

<div {{ $attributes->merge(['class' => "animate-pulse bg-[#E5E7EB]/85 {$width} {$height} {$rounded}"]) }} aria-hidden="true"></div>

