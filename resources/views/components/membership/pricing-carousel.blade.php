@props([
    'packages',
    'currentActive' => null,
    'isMobile' => false,
    'showHeader' => true,
    'titlePrimary' => 'Pilihan Paket',
    'titleHighlight' => 'Membership FitCore',
    'headingTag' => 'h2',
    'footnote' => '*Masa aktif dimulai sejak pembayaran terverifikasi oleh admin.',
    'rounded' => false,
])

@php
    $resolvedHeadingTag = in_array($headingTag, ['h1', 'h2'], true) ? $headingTag : 'h2';
@endphp

<section
    @class([
        'relative overflow-hidden bg-white text-[#16151A] border-[#E5E7EB]',
        'rounded-2xl border px-3.5 py-6 shadow-xs' => $isMobile || $rounded,
        'border-b py-14 sm:py-16 px-4 sm:px-6 lg:px-8' => ! $isMobile && ! $rounded,
    ])
>
    <div class="relative mx-auto max-w-6xl">
        @if ($showHeader)
            <div @class(['text-center', 'mb-5' => $isMobile, 'mb-10 sm:mb-12' => ! $isMobile])>
                <{{ $resolvedHeadingTag }} @class([
                    'font-poppins font-extrabold tracking-tight leading-[1.15] text-[#16151A]',
                    'text-2xl' => $isMobile,
                    'text-3xl sm:text-4xl lg:text-[42px]' => ! $isMobile && $resolvedHeadingTag === 'h1',
                    'text-3xl sm:text-4xl' => ! $isMobile && $resolvedHeadingTag === 'h2',
                ])>
                    <span>{{ $titlePrimary }}</span>
                    <span class="text-[#FF5722]"> {{ $titleHighlight }}</span>
                </{{ $resolvedHeadingTag }}>
            </div>
        @endif

        @if ($slot->isNotEmpty())
            <div class="mb-6">
                {{ $slot }}
            </div>
        @endif

        @if ($packages->isEmpty())
            <div class="mx-auto max-w-md rounded-2xl bg-[#F6F6F7] border border-[#E5E7EB] p-8 text-center">
                <p class="font-poppins text-base font-bold text-[#16151A]">Belum ada paket membership aktif</p>
                <p class="mt-1.5 text-xs text-[#565A66]">Silakan hubungi administrator gym untuk informasi paket terbaru.</p>
            </div>
        @else
            <!-- Carousel Wrapper -->
            <div
                x-data="{
                    canScrollLeft: false,
                    canScrollRight: false,
                    isOverflowing: false,
                    updateScrollState() {
                        const el = this.$refs.track;
                        if (!el) return;
                        this.isOverflowing = el.scrollWidth > el.clientWidth + 4;
                        this.canScrollLeft = el.scrollLeft > 4;
                        this.canScrollRight = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
                    },
                    scrollTrack(direction) {
                        const el = this.$refs.track;
                        if (!el) return;
                        const step = Math.min(340, Math.max(260, el.clientWidth * 0.75));
                        el.scrollBy({ left: direction * step, behavior: 'smooth' });
                    }
                }"
                x-init="$nextTick(() => updateScrollState())"
                @resize.window.debounce.100ms="updateScrollState()"
                class="relative"
            >
                <!-- Left Navigation Arrow -->
                <button
                    type="button"
                    x-show="isOverflowing"
                    x-cloak
                    @click="scrollTrack(-1)"
                    :disabled="!canScrollLeft"
                    aria-label="Paket sebelumnya"
                    class="hidden sm:flex absolute -left-2 lg:-left-5 top-1/2 -translate-y-1/2 z-20 h-10 w-10 items-center justify-center rounded-xl bg-white text-[#16151A] shadow-lg transition hover:bg-[#FF5722] hover:text-white disabled:opacity-35 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:text-[#16151A]"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <!-- Horizontal Card Track -->
                <div
                    x-ref="track"
                    @scroll.debounce.50ms="updateScrollState()"
                    :class="isOverflowing ? 'justify-start' : 'sm:justify-center'"
                    @class([
                        'flex overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar py-2',
                        'gap-3.5 px-0.5' => $isMobile,
                        'gap-5 px-1 sm:px-8' => ! $isMobile,
                    ])
                >
                    @foreach ($packages as $package)
                        @php
                            $durationDays = max(1, (int) ($package->duration_days ?? $package->duration_in_days ?? 30));
                            $hasPromo = $package->promo_price !== null && $package->promo_price > 0 && $package->promo_price < $package->price;
                            $effectivePrice = $hasPromo ? (int) $package->promo_price : (int) $package->price;
                            $discountPercent = $hasPromo && $package->price > 0
                                ? (int) round((($package->price - $effectivePrice) / $package->price) * 100)
                                : 0;

                            $months = $durationDays >= 28 ? max(1, (int) round($durationDays / 30)) : 0;
                            $monthlyPrice = $months > 0 ? (int) round($effectivePrice / $months) : null;

                            $isFeatured = str_contains(strtoupper($package->badge ?? ''), 'BEST')
                                || str_contains(strtoupper($package->badge ?? ''), 'POPULAR')
                                || str_contains(strtoupper($package->badge ?? ''), 'POPULER')
                                || ($loop->count === 3 && $loop->iteration === 2);

                            $badgeText = $package->badge ?: ($isFeatured ? 'Pilihan Populer' : null);

                            $checkoutUrl = $isMobile
                                ? route('mobile.member.packages.checkout', $package->id)
                                : route('member.membership.checkout', $package->id);

                            $loginUrl = $isMobile
                                ? route('mobile.login', ['redirect' => $checkoutUrl])
                                : route('login', ['redirect' => $checkoutUrl]);

                            $isDowngrade = (bool) ($package->is_downgrade ?? false);
                            $isCurrentTier = (bool) ($package->is_current_tier ?? false);
                            $isUpgrade = (bool) ($package->is_upgrade ?? false);
                        @endphp

                        <article @class([
                            'shrink-0 snap-center bg-white text-[#16151A] rounded-2xl flex flex-col justify-between transition duration-200 hover:-translate-y-1',
                            'w-[260px] p-4 shadow-sm' => $isMobile,
                            'w-[280px] sm:w-[300px] lg:w-[310px] p-6 shadow-[0_8px_24px_rgba(22,21,26,0.06)]' => ! $isMobile,
                            'ring-2 ring-[#FF5722]' => $isFeatured,
                            'border border-[#E5E7EB]' => ! $isFeatured,
                        ])>
                            <!-- Top Block: Name, Badge, Monthly Rate, Highlight Pill -->
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h3 @class([
                                        'font-poppins font-extrabold text-[#16151A] leading-snug',
                                        'text-base' => $isMobile,
                                        'text-lg sm:text-[19px]' => ! $isMobile,
                                    ])>
                                        {{ $package->name }}
                                    </h3>

                                    @if ($badgeText)
                                        <span class="shrink-0 rounded-md bg-orange-50 border border-orange-200/80 px-2 py-0.5 text-[10px] font-bold text-[#FF5722] whitespace-nowrap">
                                            {{ $badgeText }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Harga per bulan / durasi -->
                                <p class="mt-1 text-xs sm:text-[13px] font-medium text-[#565A66]">
                                    @if ($monthlyPrice !== null)
                                        Rp{{ number_format($monthlyPrice, 0, ',', '.') }} <span class="text-[#565A66]/80">/bulan</span>
                                    @else
                                        Masa aktif {{ $durationDays }} hari
                                    @endif
                                </p>

                                <!-- Info Pill (Tier & Durasi) -->
                                <div class="mt-3.5 inline-flex items-center gap-1.5 rounded-full bg-[#F6F6F7] border border-[#E5E7EB] px-3 py-1 text-[11px] text-[#565A66]">
                                    <span>{{ $package->tier ?? $package->type ?? 'Membership' }}</span>
                                    <span class="text-[#16151A] font-semibold">&bull; {{ $durationDays }} Hari</span>
                                </div>

                                @if ($package->description)
                                    <p class="mt-3 text-xs text-[#565A66] leading-relaxed line-clamp-2">
                                        {{ $package->description }}
                                    </p>
                                @endif

                                @php
                                    $packageFacilities = is_array($package->facilities) ? array_filter($package->facilities) : [];
                                @endphp
                                @if (! empty($packageFacilities) || ($package->pt_session_count ?? 0) > 0)
                                    <ul class="mt-3.5 space-y-1.5 text-xs text-[#565A66]">
                                        @if (($package->pt_session_count ?? 0) > 0)
                                            <li class="flex items-start gap-2 font-semibold text-[#16151A]">
                                                <span class="text-[#FF5722] font-black shrink-0">&check;</span>
                                                <span>Termasuk {{ $package->pt_session_count }} Sesi Personal Trainer</span>
                                            </li>
                                        @endif
                                        @foreach (array_slice($packageFacilities, 0, 4) as $facility)
                                            <li class="flex items-start gap-2">
                                                <span class="text-[#FF5722] font-black shrink-0">&check;</span>
                                                <span>{{ $facility }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <!-- Bottom Block: Divider, Total Price, Discount Badge, CTA -->
                            <div class="mt-5 pt-4 border-t border-[#E5E7EB]">
                                <div class="min-h-[46px] flex flex-col justify-end">
                                    @if ($hasPromo)
                                        <span class="text-xs font-medium text-[#565A66]/70 line-through">
                                            Rp{{ number_format($package->price, 0, ',', '.') }}
                                        </span>
                                    @endif

                                    <div class="mt-0.5 flex items-center justify-between gap-2 flex-wrap">
                                        <span @class([
                                            'font-poppins font-extrabold tracking-tight text-[#16151A]',
                                            'text-lg' => $isMobile,
                                            'text-xl' => ! $isMobile,
                                        ])>
                                            Rp{{ number_format($effectivePrice, 0, ',', '.') }}
                                        </span>

                                        @if ($hasPromo && $discountPercent > 0)
                                            <span class="rounded-md bg-orange-50 border border-orange-200/70 px-2 py-0.5 text-[10px] font-bold text-[#FF5722]">
                                                Diskon {{ $discountPercent }}%
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Context-Aware CTA Button -->
                                <div class="mt-4">
                                    @auth
                                        @if (auth()->user()->role !== 'member')
                                            <span class="block w-full rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] py-2.5 px-3 text-center text-xs font-bold text-[#565A66] cursor-default">
                                                Khusus Akun Member
                                            </span>
                                        @elseif (! auth()->user()->isProfileComplete())
                                            <a
                                                href="{{ $checkoutUrl }}"
                                                class="block w-full rounded-xl bg-[#FF5722] py-2.5 px-3 text-center text-xs font-bold text-white shadow-sm shadow-orange-500/25 transition hover:bg-[#E64A19] active:scale-[0.98]"
                                            >
                                                Lengkapi Profil &amp; Beli
                                            </a>
                                        @elseif ($isDowngrade)
                                            <button
                                                type="button"
                                                disabled
                                                class="block w-full rounded-xl bg-gray-100 border border-gray-300 py-2.5 px-3 text-center text-[11px] font-bold text-gray-400 cursor-not-allowed select-none truncate"
                                            >
                                                Tier Lebih Rendah (Aktif: {{ $currentActive?->package?->tier ?? 'Aktif' }})
                                            </button>
                                            @if ($currentActive?->end_date)
                                                <p class="mt-1.5 text-center text-[10px] font-medium text-[#565A66] leading-tight">
                                                    Tersedia setelah {{ \Carbon\Carbon::parse($currentActive->end_date)->locale('id')->translatedFormat('d M Y') }}
                                                </p>
                                            @endif
                                        @elseif ($isCurrentTier)
                                            <a
                                                href="{{ $checkoutUrl }}"
                                                class="block w-full rounded-xl bg-emerald-600 py-2.5 px-3 text-center text-xs font-bold text-white shadow-sm shadow-emerald-600/25 transition hover:bg-emerald-700 active:scale-[0.98]"
                                            >
                                                Perpanjang Masa Aktif
                                            </a>
                                        @elseif ($isUpgrade)
                                            <a
                                                href="{{ $checkoutUrl }}"
                                                class="block w-full rounded-xl bg-gradient-to-r from-[#FF5722] to-[#FF8A00] py-2.5 px-3 text-center text-xs font-bold text-white shadow-sm shadow-orange-500/25 transition hover:from-[#E64A19] hover:to-[#F57C00] active:scale-[0.98]"
                                            >
                                                Upgrade ke Tier Ini
                                            </a>
                                        @else
                                            <a
                                                href="{{ $checkoutUrl }}"
                                                class="block w-full rounded-xl bg-[#FF5722] py-2.5 px-3 text-center text-xs font-bold text-white shadow-sm shadow-orange-500/25 transition hover:bg-[#E64A19] active:scale-[0.98]"
                                            >
                                                Pilih Paket
                                            </a>
                                        @endif
                                    @else
                                        <a
                                            href="{{ $loginUrl }}"
                                            class="block w-full rounded-xl py-2.5 px-3 text-center text-xs font-bold transition active:scale-[0.98] {{ $isFeatured ? 'bg-[#FF5722] text-white shadow-sm shadow-orange-500/25 hover:bg-[#E64A19]' : 'bg-[#F6F6F7] text-[#16151A] border border-[#E5E7EB] hover:bg-[#FF5722] hover:text-white hover:border-[#FF5722]' }}"
                                        >
                                            Pilih Paket
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Right Navigation Arrow -->
                <button
                    type="button"
                    x-show="isOverflowing"
                    x-cloak
                    @click="scrollTrack(1)"
                    :disabled="!canScrollRight"
                    aria-label="Paket berikutnya"
                    class="hidden sm:flex absolute -right-2 lg:-right-5 top-1/2 -translate-y-1/2 z-20 h-10 w-10 items-center justify-center rounded-xl bg-white text-[#16151A] shadow-lg transition hover:bg-[#FF5722] hover:text-white disabled:opacity-35 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:text-[#16151A]"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        @endif

        @if ($footnote)
            <p @class([
                'text-center italic text-[#565A66]',
                'mt-4 text-[11px]' => $isMobile,
                'mt-7 text-xs' => ! $isMobile,
            ])>
                {{ $footnote }}
            </p>
        @endif
    </div>
</section>
