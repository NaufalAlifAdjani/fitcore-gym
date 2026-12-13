@props([
    'title' => null,
    'value' => null,
    // Props stat-card ringkas untuk auth-hero
    'number' => null,
    'suffix' => '+',
    'label' => null,
    'sublabel' => null,
    'highlight' => null,
    'badge' => null,
    'isFeatured' => false,
])

@if ($title !== null)
    <x-card {{ $attributes->merge(['class' => 'p-6 transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(0,0,0,0.08)] flex flex-col justify-between']) }}>
        <div class="flex items-center justify-between">
            <span class="font-inter text-xs font-bold uppercase tracking-wider text-[#565A66]">
                {{ $title }}
            </span>
            @if (isset($icon))
                <div class="shrink-0">
                    {{ $icon }}
                </div>
            @endif
        </div>
        <div class="mt-3">
            <div class="font-poppins font-extrabold text-2xl sm:text-3xl tracking-tight text-[#16151A]">
                {{ $value }}
            </div>
        </div>
    </x-card>
@else
    @php
        $isPureInteger = is_int($number) || (is_string($number) && ctype_digit($number));
    @endphp

    <div
        @if ($isPureInteger)
            x-data="{ current: 0, target: {{ (int) $number }} }"
            x-init="
                let step = Math.max(1, Math.floor(target / 30));
                let timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                }, 40);
            "
        @endif
        {{ $attributes->merge([
            'class' => ($isFeatured
                ? 'relative bg-white border-2 border-[#FF5722] shadow-[0_8px_25px_rgba(255,87,34,0.14)]'
                : 'bg-white/95 border border-orange-100 shadow-xs')
                . ' rounded-2xl p-4 text-center flex flex-col items-center justify-center select-none transition-all duration-200 hover:-translate-y-1 hover:border-[#FF5722] group'
        ]) }}
    >
        @if ($badge)
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-[#FF5722] text-white text-[9px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider shadow-xs whitespace-nowrap">
                {{ $badge }}
            </span>
        @endif

        <div class="text-2xl sm:text-3xl font-poppins font-extrabold text-[#16151A] flex items-center justify-center tracking-tight">
            @if ($isPureInteger)
                <span x-text="current">0</span>@if ($suffix)<span class="text-[#FF5722] font-extrabold">{{ $suffix }}</span>@endif
            @else
                <span class="{{ $isFeatured ? 'text-[#FF5722]' : 'text-[#16151A]' }}">{{ $number }}</span>
            @endif
        </div>

        <div class="text-[10px] sm:text-[11px] font-bold text-[#565A66] mt-2 tracking-wider uppercase leading-tight">
            {{ $label }}
            @if ($sublabel)
                <br>{{ $sublabel }}
            @endif
            @if ($highlight)
                <br><span class="text-[#FF5722] font-extrabold">{{ $highlight }}</span>
            @endif
        </div>
    </div>
@endif
