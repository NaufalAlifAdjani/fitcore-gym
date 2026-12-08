{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : MEMBER
| MODUL        : Kartu Member Digital & QR Check-in (Fitur #4)
| FILE         : resources/views/mobile/member/card.blade.php
| LAYOUT       : layouts/mobile-app.blade.php
| AKSES ROUTE  : /m/card atau /member/card (name: mobile.member.card)
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

<x-layouts.mobile-app title="Kartu Member Digital - FitCore Athletic" active-tab="card">
    <div class="space-y-6">

        <!-- 1. Header Informasi Singkat -->
        <div class="text-center space-y-2">
            <h1 class="font-poppins text-2xl font-extrabold text-[#16151A] tracking-tight">
                Kartu Akses Gym
            </h1>
            <p class="text-xs text-[#565A66] font-medium max-w-xs mx-auto leading-relaxed">
                Tunjukkan QR Code Kartu Member Digital berikut kepada staf resepsionis FitCore untuk verifikasi kehadiran dan akses gym instan.
            </p>
        </div>

        <!-- 2. VIP DIGITAL MEMBERSHIP CARD (100% Identik Visual Web Desktop) -->
        <div class="relative overflow-hidden rounded-[24px] border border-white/20 bg-cover bg-center p-5 text-white shadow-[0_20px_50px_rgba(235,80,0,0.28)]"
             style="background-image: url('{{ asset('images/membership-card/background.jpg') }}');">
            <!-- Subtle Contrast Overlay to ensure background art shines while text is comfortable to read -->
            <div class="absolute inset-0 bg-gradient-to-br from-black/40 via-black/20 to-black/50 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.15),transparent_65%)] pointer-events-none"></div>

            <div class="relative z-10 flex flex-col justify-between space-y-5">
                <!-- Card Top Header -->
                <div class="flex items-center justify-between border-b border-white/20 pb-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="h-9 w-9 rounded-xl bg-white/95 p-1.5 shadow-md flex items-center justify-center backdrop-blur-md shrink-0">
                            <img src="{{ asset('images/logo/logo-icon.png') }}" alt="FitCore" class="h-full w-full object-contain">
                        </div>
                        <div>
                            <p class="font-poppins text-xs font-extrabold tracking-wider text-white drop-shadow-xs">
                                FITCORE <span class="text-orange-200">ATHLETIC</span>
                            </p>
                            <p class="text-[8px] font-bold uppercase tracking-[0.2em] text-white/80">
                                Member Identity Pass
                            </p>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    @if($activeMembership)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/90 text-white border border-emerald-400/50 px-2.5 py-0.5 font-inter text-[10px] font-bold shadow-md backdrop-blur-md">
                            AKTIF
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/90 text-white border border-rose-400/50 px-2.5 py-0.5 font-inter text-[10px] font-bold shadow-md backdrop-blur-md">
                            NONAKTIF
                        </span>
                    @endif
                </div>

                <!-- Member Info Section -->
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-12 w-12 rounded-2xl object-cover border-2 border-white/60 shadow-md shrink-0">
                        @else
                            <div class="h-12 w-12 rounded-2xl bg-white/20 backdrop-blur-md border border-white/40 flex items-center justify-center text-white font-poppins font-bold text-base shrink-0">
                                {{ strtoupper(\Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->map(fn($p) => \Illuminate\Support\Str::substr($p, 0, 1))->take(2)->implode('') ?: 'MB') }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-widest text-white/75 font-inter">Nama Member</p>
                            <h2 class="font-poppins text-lg font-bold text-white tracking-tight mt-0.5 drop-shadow-sm truncate">
                                {{ $user->name }}
                            </h2>
                            @if($profile && $profile->member_code)
                                <p class="font-mono text-xs font-bold text-orange-200 mt-0.5 tracking-wider drop-shadow-xs">
                                    ID: {{ $profile->member_code }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-0.5">
                        <p class="text-[9px] font-bold uppercase tracking-widest text-white/75 font-inter">Paket Keanggotaan</p>
                        @if($activeMembership)
                            <p class="font-inter text-xs font-bold text-white drop-shadow-xs">
                                {{ $activeMembership->package->name ?? 'Membership FitCore' }}
                            </p>
                            <p class="font-inter text-[11px] text-white/85">
                                Berlaku s/d <span class="text-orange-200 font-bold">{{ \Carbon\Carbon::parse($maxEndDate ?? $activeMembership->end_date)->locale('id')->translatedFormat('d M Y') }}</span>
                            </p>
                        @else
                            <p class="font-inter text-xs font-semibold text-rose-200">
                                Tidak ada membership aktif
                            </p>
                            <p class="font-inter text-[11px] text-white/75">
                                Silakan berlangganan paket untuk check-in.
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Center Large Dynamic QR Container -->
                <div class="flex flex-col items-center justify-center pt-1"
                     id="dynamic-qr-wrapper-mobile"
                     data-generate-url="{{ $qrGenerateUrl }}"
                     data-svg-url="{{ $qrSvgUrl }}">
                    <!-- QR Box with Pulse Ring -->
                    <div class="relative">
                        <!-- Subtle Pulsing Live Ring in Blaze Orange -->
                        <div class="absolute -inset-2 rounded-2xl bg-gradient-to-r from-[#FF5722] to-[#FFB703] opacity-40 blur-xs animate-pulse"></div>

                        <!-- White Card Container for High-Contrast QR Scanning -->
                        <div class="relative rounded-2xl bg-white p-3 shadow-xl border border-white/60 w-44 h-44 flex items-center justify-center transition duration-300">
                            <!-- Loading state -->
                            <div id="qr-loading-mobile" class="w-full h-full flex flex-col items-center justify-center text-gray-400 gap-2">
                                <svg class="w-10 h-10 text-orange-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                </svg>
                                <span class="text-[10px] font-semibold text-slate-500 font-inter">Memuat QR Pass...</span>
                            </div>
                            <!-- QR image -->
                            <img id="qr-image-mobile" src="" alt="QR Code Check-in"
                                 class="hidden w-full h-full object-contain" />
                            <!-- Error state -->
                            <div id="qr-error-mobile" class="hidden w-full h-full flex flex-col items-center justify-center text-gray-400 gap-1.5 text-center">
                                <svg class="w-7 h-7 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <span class="text-[10px] font-semibold text-slate-500 font-inter">Gagal memuat QR</span>
                                <button type="button" id="qr-retry-btn-mobile" class="rounded-full bg-[#FF5722] px-3 py-1 text-[10px] font-bold text-white hover:bg-[#E64A19] transition cursor-pointer">
                                    Muat Ulang
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Label Scan -->
                    <span class="mt-2.5 text-[10px] font-bold tracking-wider text-white uppercase flex items-center gap-1.5 font-inter drop-shadow-sm">
                        <svg class="w-3.5 h-3.5 text-orange-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        </svg>
                        Scan untuk Check-in
                    </span>

                    <!-- Countdown -->
                    <div id="qr-countdown-mobile" class="hidden text-center mt-1 text-[10px] font-inter text-orange-200/90 font-semibold drop-shadow-xs">
                        Perbarui dalam <span id="qr-countdown-sec-mobile">{{ $qrTtl ?? 30 }}</span>s
                    </div>
                </div>

                <!-- Card Bottom Footer -->
                <div class="border-t border-white/20 pt-3 flex items-center justify-between text-[10px] text-white/85 font-inter">
                    <span class="flex items-center gap-1.5 font-medium">
                        FitCore Athletic
                    </span>
                    <span class="font-mono text-[9px] tracking-widest text-white/70 uppercase">
                        CONFIDENTIAL PASS
                    </span>
                </div>
            </div>
        </div>

        <!-- 3. Panduan Check-In Gym (Identik dengan Web Desktop) -->
        <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-3.5">
            <div class="flex items-center gap-2.5">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-orange-50 text-[#FF5722] border border-orange-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4M12 8h.01" />
                    </svg>
                </span>
                <h3 class="font-poppins text-xs sm:text-sm font-bold text-[#16151A]">
                    Panduan Check-In Gym
                </h3>
            </div>

            <ol class="space-y-2.5 text-xs text-[#565A66] font-inter">
                <li class="flex items-start gap-2.5">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-[10px] font-bold text-[#FF5722]">1</span>
                    <span>Buka halaman ini melalui smartphone Anda saat tiba di lokasi gym FitCore.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-[10px] font-bold text-[#FF5722]">2</span>
                    <span>Tunjukkan layar QR Code ini kepada staf resepsionis dengan tingkat kecerahan layar maksimal.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-[10px] font-bold text-[#FF5722]">3</span>
                    <span>QR Code akan otomatis diperbarui setiap {{ $qrTtl ?? 30 }} detik untuk menjaga keamanan akses.</span>
                </li>
            </ol>

            @if(!$user->hasProfilePhoto())
                <div class="mt-3 rounded-xl border border-amber-300 bg-amber-50 p-3.5 flex items-center justify-between gap-3 font-inter">
                    <div class="flex items-start gap-2 min-w-0">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-200 text-amber-800 mt-0.5">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold text-amber-900">Foto Profil Belum Dilengkapi</p>
                            <p class="text-[11px] text-amber-800 leading-snug mt-0.5">Anda wajib mengunggah foto profil untuk verifikasi identitas saat check-in.</p>
                        </div>
                    </div>
                    <a href="{{ route('mobile.member.profile.index') }}" class="shrink-0 rounded-full bg-[#FF5722] hover:bg-[#E64A19] px-3.5 py-1.5 text-[11px] font-bold text-white transition shadow-xs whitespace-nowrap">
                        Unggah Foto
                    </a>
                </div>
            @endif

            @if(!$activeMembership)
                <div class="mt-3 rounded-xl border border-rose-200 bg-rose-50 p-3 flex items-center justify-between gap-2.5 font-inter">
                    <p class="text-[11px] text-rose-800 font-medium">
                        Membership nonaktif. Perbarui paket untuk mulai check-in.
                    </p>
                    <a href="{{ route('mobile.member.packages') }}" class="shrink-0 rounded-full bg-[#FF5722] hover:bg-[#E64A19] px-3.5 py-1 text-xs font-bold text-white transition shadow-xs">
                        Beli Paket
                    </a>
                </div>
            @endif
        </div>

    </div>

    @push('scripts')
    <script>
    (function () {
        const wrapper      = document.getElementById('dynamic-qr-wrapper-mobile');
        const qrImage      = document.getElementById('qr-image-mobile');
        const qrLoading    = document.getElementById('qr-loading-mobile');
        const qrError      = document.getElementById('qr-error-mobile');
        const countdownEl  = document.getElementById('qr-countdown-mobile');
        const countdownSec = document.getElementById('qr-countdown-sec-mobile');

        if (!wrapper) return;

        const GENERATE_URL = wrapper.dataset.generateUrl;
        const SVG_URL      = wrapper.dataset.svgUrl;
        const TTL          = {{ (int) ($qrTtl ?? 30) }};

        let countdownTimer = null;
        let refreshTimer   = null;

        function showLoading() {
            qrLoading.classList.remove('hidden');
            qrImage.classList.add('hidden');
            qrError.classList.add('hidden');
            countdownEl.classList.add('hidden');
        }

        function showQr(svgUrl) {
            qrImage.src = svgUrl;
            qrImage.classList.remove('hidden');
            qrLoading.classList.add('hidden');
            qrError.classList.add('hidden');
            countdownEl.classList.remove('hidden');
        }

        function showError() {
            qrError.classList.remove('hidden');
            qrLoading.classList.add('hidden');
            qrImage.classList.add('hidden');
            countdownEl.classList.add('hidden');
        }

        function startCountdown(seconds) {
            clearInterval(countdownTimer);
            let remaining = seconds;
            countdownSec.textContent = remaining;
            countdownTimer = setInterval(() => {
                remaining -= 1;
                countdownSec.textContent = remaining;
                if (remaining <= 0) clearInterval(countdownTimer);
            }, 1000);
        }

        async function refreshQr() {
            clearTimeout(refreshTimer);
            clearInterval(countdownTimer);
            showLoading();

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            let tokenData;
            try {
                const res = await fetch(GENERATE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                if (!res.ok) throw new Error('generate failed');
                tokenData = await res.json();
            } catch (err) {
                console.error('QR generate error:', err);
                showError();
                refreshTimer = setTimeout(refreshQr, 5000);
                return;
            }

            const svgUrl = `${SVG_URL}?token=${encodeURIComponent(tokenData.token)}&_=${Date.now()}`;
            showQr(svgUrl);

            const ttl = tokenData.ttl ?? TTL;
            startCountdown(ttl);
            refreshTimer = setTimeout(refreshQr, ttl * 1000);
        }

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') refreshQr();
        });

        document.getElementById('qr-retry-btn-mobile')?.addEventListener('click', refreshQr);

        refreshQr();
    })();
    </script>
    @endpush
</x-layouts.mobile-app>
