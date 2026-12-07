@props([
    'trainers' => collect(),
    'isMobile' => false,
])

<div
    x-data="{
        canScrollLeft: false,
        canScrollRight: false,
        updateScrollState() {
            const el = this.$refs.track;
            if (!el) return;
            this.canScrollLeft = el.scrollLeft > 4;
            this.canScrollRight = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
        },
        scrollCards(direction) {
            const el = this.$refs.track;
            if (!el) return;
            const amount = Math.max(280, Math.floor(el.clientWidth * 0.8));
            el.scrollBy({ left: direction * amount, behavior: 'smooth' });
        }
    }"
    x-init="$nextTick(() => updateScrollState())"
    @resize.window.debounce.150ms="updateScrollState()"
    class="relative flex items-center"
>
    {{-- Left Arrow Button --}}
    @if ($trainers->count() > 1)
        <button
            type="button"
            @click="scrollCards(-1)"
            x-show="canScrollLeft"
            x-cloak
            aria-label="Geser pelatih ke kiri"
            class="hidden sm:flex absolute -left-2 lg:-left-5 z-20 h-10 w-10 items-center justify-center rounded-xl bg-white text-[#16151A] shadow-lg ring-1 ring-black/10 transition hover:bg-orange-50 hover:text-[#FF5722] active:scale-95"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
    @endif

    {{-- Horizontal Scrollable Track --}}
    <div
        x-ref="track"
        @scroll.passive="updateScrollState()"
        class="flex w-full gap-4 sm:gap-5 overflow-x-auto snap-x snap-mandatory scroll-smooth py-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden {{ $trainers->count() <= 3 && ! $isMobile ? 'lg:justify-center' : '' }}"
    >
        @forelse ($trainers as $trainer)
            @php
                $cFirstName = strtolower(explode(' ', trim(str_replace('Coach ', '', $trainer->name)))[0]);
                $cPhoto = file_exists(public_path("images/trainers/coach-{$cFirstName}.jpg"))
                    ? asset("images/trainers/coach-{$cFirstName}.jpg")
                    : $trainer->avatar_url;
                $experienceYears = (int) ($trainer->trainerProfile?->experience ?? 0);
                $scheduleSummary = $trainer->getWorkingScheduleSummary();
            @endphp

            <article class="snap-center shrink-0 {{ $isMobile ? 'w-[260px]' : 'w-[280px] sm:w-[305px]' }} rounded-2xl overflow-hidden border border-[#E5E7EB] bg-white shadow-[0_4px_14px_rgba(0,0,0,0.06)] hover:shadow-xl hover:-translate-y-1 transition-all duration-200 flex flex-col group">
                {{-- 1. Foto PT --}}
                <div class="w-full aspect-[4/3] bg-[#F6F6F7] relative overflow-hidden flex items-center justify-center">
                    @if ($cPhoto)
                        <img
                            src="{{ $cPhoto }}"
                            alt="{{ $trainer->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            loading="lazy"
                        >
                    @else
                        <div class="w-full h-full bg-gradient-to-b from-[#F6F6F7] to-[#EDEFF2] flex flex-col items-center justify-center text-[#565A66] p-4">
                            <svg class="w-10 h-10 text-[#9CA3AF] mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-xs font-semibold tracking-wider uppercase text-[#565A66]">Foto PT</span>
                        </div>
                    @endif
                </div>

                {{-- 2. Data Pelatih --}}
                <div class="{{ $isMobile ? 'p-4' : 'p-5 sm:p-6' }} bg-white flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-poppins font-extrabold {{ $isMobile ? 'text-base' : 'text-lg' }} text-[#16151A] leading-snug">
                            {{ $trainer->name }}
                        </h3>

                        <div class="mt-1 text-xs font-bold text-[#FF5722] tracking-wide">
                            {{ $trainer->trainerProfile?->specialization ?? 'Strength & Conditioning' }}
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-1.5">
                            @if ($experienceYears > 0)
                                <div class="inline-flex items-center gap-1.5 rounded-lg bg-[#F6F6F7] border border-[#E5E7EB]/80 px-2.5 py-1 text-[11px] font-semibold text-[#565A66]">
                                    <svg class="w-3.5 h-3.5 text-[#FF5722] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $experienceYears }}+ Tahun Pengalaman</span>
                                </div>
                            @endif
                            <span class="inline-flex items-center rounded-lg bg-orange-50 border border-orange-200/70 px-2.5 py-1 text-[11px] font-semibold text-[#FF5722]">
                                {{ $scheduleSummary['periods_label'] }}
                            </span>
                        </div>

                        <p class="mt-3 text-xs text-[#565A66] leading-relaxed {{ $isMobile ? 'line-clamp-2' : 'line-clamp-3' }}">
                            {{ $trainer->trainerProfile?->bio ?? 'Mendampingi program kekuatan, hipertrofi, dan koreksi teknik latihan sesuai kebutuhan member.' }}
                        </p>
                    </div>
                </div>
            </article>
        @empty
            <div class="w-full rounded-2xl bg-white border border-[#E5E7EB] p-8 text-center">
                <p class="font-poppins text-sm font-bold text-[#16151A]">Belum ada data pelatih tersedia</p>
                <p class="mt-1 text-xs text-[#565A66]">Tim Personal Trainer kami akan segera hadir.</p>
            </div>
        @endforelse
    </div>

    {{-- Right Arrow Button --}}
    @if ($trainers->count() > 1)
        <button
            type="button"
            @click="scrollCards(1)"
            x-show="canScrollRight"
            x-cloak
            aria-label="Geser pelatih ke kanan"
            class="hidden sm:flex absolute -right-2 lg:-right-5 z-20 h-10 w-10 items-center justify-center rounded-xl bg-white text-[#16151A] shadow-lg ring-1 ring-black/10 transition hover:bg-orange-50 hover:text-[#FF5722] active:scale-95"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    @endif
</div>
