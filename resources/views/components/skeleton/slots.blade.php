@props([
    'mobile' => false,
])

@php
    $periods = [
        ['label' => 'Sesi Pagi (06:00 - 11:00)', 'count' => 6],
        ['label' => 'Sesi Siang & Sore (12:00 - 16:00)', 'count' => 5],
        ['label' => 'Sesi Malam (17:00 - 21:00)', 'count' => 5],
    ];
@endphp

<div {{ $attributes->merge(['class' => $mobile ? 'space-y-4' : 'space-y-6']) }} aria-hidden="true">
    @foreach ($periods as $period)
        <div class="{{ $mobile ? 'space-y-2' : 'space-y-3' }}">
            <div class="flex items-center justify-between">
                <x-skeleton.line width="w-40" height="{{ $mobile ? 'h-2.5' : 'h-3' }}" />
            </div>

            <div class="{{ $mobile ? 'grid grid-cols-2 gap-2' : 'grid grid-cols-2 sm:grid-cols-4 gap-3' }}">
                @for ($i = 0; $i < $period['count']; $i++)
                    <div class="{{ $mobile ? 'h-[46px] p-2.5' : 'h-[62px] p-3.5' }} flex flex-col items-center justify-center rounded-2xl border border-[#E5E7EB] bg-[#F9FAFB] animate-pulse">
                        <div class="{{ $mobile ? 'h-3.5 w-12' : 'h-4 w-14' }} rounded-full bg-[#E5E7EB]"></div>
                        @if ($i % 3 === 1)
                            <div class="mt-1 h-2 w-8 rounded-full bg-[#E5E7EB]/70"></div>
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    @endforeach
</div>

