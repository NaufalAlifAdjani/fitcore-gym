@props([
    'cols' => 4,
    'mobile' => false,
])

@php
    $gridClass = $mobile
        ? ($cols === 3 ? 'grid-cols-3 gap-2.5' : 'grid-cols-2 gap-3')
        : match ((int) $cols) {
            5 => 'grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5',
            3 => 'grid-cols-1 gap-4 sm:grid-cols-3',
            2 => 'grid-cols-1 gap-4 sm:grid-cols-2',
            default => 'grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4',
        };
@endphp

<div {{ $attributes->merge(['class' => "grid {$gridClass}"]) }} aria-hidden="true">
    @for ($i = 0; $i < (int) $cols; $i++)
        @if ($mobile)
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-3.5 shadow-sm space-y-2.5">
                <x-skeleton.line width="w-16" height="h-2.5" />
                <x-skeleton.line width="w-14" height="h-6" rounded="rounded-lg" />
                <x-skeleton.line width="w-20" height="h-2.5" />
            </div>
        @else
            <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <x-skeleton.line width="w-24" height="h-3" />
                        <div class="h-9 w-9 shrink-0 animate-pulse rounded-xl border border-[#E5E7EB] bg-[#F1F2F4]"></div>
                    </div>
                    <x-skeleton.line width="w-28" height="h-8" rounded="rounded-lg" class="mt-3" />
                </div>
                <div class="mt-4 border-t border-[#F1F2F4] pt-2.5">
                    <x-skeleton.line width="w-32" height="h-2.5" />
                </div>
            </div>
        @endif
    @endfor
</div>

