<x-member-layout title="Kartu Member Digital - FitCore Athletic" active-nav="card">
    <div class="min-h-screen bg-[#F6F6F7] py-8 sm:py-12 px-4 sm:px-6 lg:px-8 text-[#16151A] font-inter">
        <div class="max-w-xl mx-auto space-y-8">

            <!-- Page Title -->
            <div class="text-center space-y-2">
                <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight">
                    Kartu Member Digital
                </h1>
                <p class="text-xs sm:text-sm text-[#565A66] font-medium max-w-md mx-auto">
                    Tunjukkan QR Code berikut kepada staf resepsionis FitCore untuk verifikasi kehadiran dan akses gym instan.
                </p>
            </div>

            <!-- VIP DIGITAL MEMBERSHIP CARD -->
            <div class="relative overflow-hidden rounded-[28px] border border-white/20 bg-cover bg-center p-6 sm:p-8 text-white shadow-[0_20px_50px_rgba(235,80,0,0.28)]"
                 style="background-image: url('{{ asset('images/membership-card/background.jpg') }}');">
                <!-- Subtle Contrast Overlay to ensure background art shines while text is comfortable to read -->
                <div class="absolute inset-0 bg-gradient-to-br from-black/40 via-black/20 to-black/50 pointer-events-none"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.15),transparent_65%)] pointer-events-none"></div>

                <div class="relative z-10 flex flex-col justify-between space-y-6">
                    <!-- Card Top Header -->
                    <div class="flex items-center justify-between border-b border-white/20 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-white/95 p-1.5 shadow-md flex items-center justify-center backdrop-blur-md shrink-0">
                                <img src="{{ asset('images/logo/logo-icon.png') }}" alt="FitCore" class="h-full w-full object-contain">
                            </div>
                            <div>
                                <p class="font-poppins text-sm font-extrabold tracking-wider text-white drop-shadow-xs">
                                    FITCORE <span class="text-orange-200">ATHLETIC</span>
                                </p>
                                <p class="text-[9px] font-bold uppercase tracking-[0.2em] text-white/80">
                                    Member Identity Pass
                                </p>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        @if($activeMembership)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/90 text-white border border-emerald-400/50 px-3 py-1 font-inter text-[11px] font-bold shadow-md backdrop-blur-md">
                                AKTIF
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/90 text-white border border-rose-400/50 px-3 py-1 font-inter text-[11px] font-bold shadow-md backdrop-blur-md">
                                NONAKTIF
                            </span>
                        @endif
                    </div>

                    <!-- Member Info & QR Code Display -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 py-2">
                        <!-- Left Details -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                @if($user->avatar_url)
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-14 w-14 rounded-2xl object-cover border-2 border-white/60 shadow-md shrink-0">
                                @else
                                    <div class="h-14 w-14 rounded-2xl bg-white/20 backdrop-blur-md border border-white/40 flex items-center justify-center text-white font-poppins font-bold text-lg shrink-0">
                                        {{ strtoupper(\Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->map(fn($p) => \Illuminate\Support\Str::substr($p, 0, 1))->take(2)->implode('') ?: 'MB') }}
                                    </div>
                                @endif
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/75 font-inter">Nama Member</p>
                                    <h2 class="font-poppins text-xl sm:text-2xl font-bold text-white tracking-tight mt-0.5 drop-shadow-sm">
                                        {{ $user->name }}
                                    </h2>
                                    @if($profile && $profile->member_code)
                                        <p class="font-mono text-xs font-bold text-orange-200 mt-0.5 tracking-wider drop-shadow-xs">
                                            ID: {{ $profile->member_code }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="space-y-1">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-white/75 font-inter">Paket Keanggotaan</p>
                                @if($activeMembership)
                                    <p class="font-inter text-sm font-bold text-white drop-shadow-xs">
                                        {{ $activeMembership->package->name ?? 'Membership FitCore' }}
                                    </p>
                                    <p class="font-inter text-xs text-white/85">
                                        Berlaku s/d <span class="text-orange-200 font-bold">{{ \Carbon\Carbon::parse($maxEndDate ?? $activeMembership->end_date)->locale('id')->translatedFormat('d M Y') }}</span>
                                    </p>
                                @else
                                    <p class="font-inter text-sm font-semibold text-rose-200">
                                        Tidak ada membership aktif
                                    </p>
                                    <p class="font-inter text-xs text-white/75">
                                        Silakan berlangganan paket untuk check-in.
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Right: Dynamic QR Container -->
                        <div class="flex flex-col items-center shrink-0 mx-auto sm:mx-0"
                             id="dynamic-qr-wrapper"
                             data-generate-url="{{ $qrGenerateUrl }}"
                             data-svg-url="{{ $qrSvgUrl }}">

                            <!-- QR Image Box -->
                            <div class="relative rounded-2xl bg-white p-3 shadow-xl border border-white/60 w-36 h-36 flex items-center justify-center transition duration-300 hover:scale-105">
                                <!-- Loading state -->
                                <div id="qr-loading" class="flex flex-col items-center justify-center w-full h-full">
                                    <svg class="w-8 h-8 text-orange-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                    </svg>
                                </div>
                                <!-- QR SVG rendered here -->
                                <img id="qr-image"
                                     src=""
                                     alt="QR Code Check-in"
                                     class="hidden w-full h-full object-contain" />
                                <!-- Error state -->
                                <div id="qr-error" class="hidden flex flex-col items-center justify-center text-center w-full h-full gap-1.5">
                                    <svg class="w-6 h-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <span class="text-[10px] font-medium text-slate-500 font-inter">Gagal memuat QR</span>
                                    <button type="button" id="qr-retry-btn" class="rounded-full bg-[#FF5722] px-2.5 py-0.5 text-[10px] font-bold text-white hover:bg-[#E64A19] transition cursor-pointer">
                                        Muat Ulang
                                    </button>
                                </div>
                            </div>

                            <!-- Countdown & label -->
                            <span class="mt-2 text-[10px] font-bold tracking-wider text-white uppercase flex items-center gap-1.5 font-inter drop-shadow-sm">
                                <svg class="w-3.5 h-3.5 text-orange-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                </svg>
                                Scan untuk Check-in
                            </span>
                            <!-- Countdown timer -->
                            <span id="qr-countdown" class="mt-0.5 text-[10px] font-inter text-orange-200/80 font-semibold hidden">
                                Perbarui dalam <span id="qr-countdown-sec">{{ $qrTtl ?? 30 }}</span>s
                            </span>
                        </div>
                    </div>

                    <!-- Card Bottom Footer -->
                    <div class="border-t border-white/20 pt-4 flex items-center justify-between text-[11px] text-white/85 font-inter">
                        <span class="flex items-center gap-1.5 font-medium">
                            FitCore Athletic
                        </span>
                        <span class="font-mono text-[10px] tracking-widest text-white/70 uppercase">
                            CONFIDENTIAL PASS
                        </span>
                    </div>
                </div>
            </div>

            <!-- Petunjuk Penggunaan -->
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-[#FF5722]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4M12 8h.01" />
                        </svg>
                    </span>
                    <h3 class="font-poppins text-sm font-bold text-[#16151A]">
                        Panduan Check-In Gym
                    </h3>
                </div>

                <ol class="space-y-3 text-xs text-[#565A66] font-inter">
                    <li class="flex items-start gap-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[10px] font-bold text-[#FF5722]">1</span>
                        <span>Buka halaman ini melalui smartphone Anda saat tiba di lokasi gym FitCore.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[10px] font-bold text-[#FF5722]">2</span>
                        <span>Tunjukkan layar QR Code ini kepada staf resepsionis dengan tingkat kecerahan layar maksimal.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[10px] font-bold text-[#FF5722]">3</span>
                        <span>QR Code akan otomatis diperbarui setiap {{ $qrTtl ?? 30 }} detik untuk menjaga keamanan akses.</span>
                    </li>
                </ol>

                @if(!$user->hasProfilePhoto())
                    <div class="mt-4 rounded-xl border border-amber-300 bg-amber-50 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 font-inter">
                        <div class="flex items-start gap-2.5">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-200 text-amber-800">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-amber-900">
                                    Foto Profil Belum Dilengkapi
                                </p>
                                <p class="text-[11px] text-amber-800 mt-0.5">
                                    Admin gym memerlukan foto profil Anda untuk verifikasi identitas saat check-in. Anda wajib mengunggah foto profil agar dapat check-in.
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="shrink-0 rounded-full bg-[#FF5722] hover:bg-[#E64A19] px-4 py-2 text-xs font-bold text-white transition shadow-xs text-center">
                            Unggah Foto
                        </a>
                    </div>
                @endif

                @if(!$activeMembership)
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3.5 flex items-center justify-between gap-3 font-inter">
                        <p class="text-xs text-rose-800 font-medium">
                            Membership Anda sedang tidak aktif. Perbarui paket untuk mulai check-in.
                        </p>
                        <a href="{{ route('member.membership.packages') }}" class="shrink-0 rounded-full bg-[#FF5722] hover:bg-[#E64A19] px-4 py-1.5 text-xs font-bold text-white transition shadow-xs">
                            Beli Paket
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
    (function () {
        const wrapper     = document.getElementById('dynamic-qr-wrapper');
        const qrImage     = document.getElementById('qr-image');
        const qrLoading   = document.getElementById('qr-loading');
        const qrError     = document.getElementById('qr-error');
        const countdownEl = document.getElementById('qr-countdown');
        const countdownSec = document.getElementById('qr-countdown-sec');

        if (!wrapper) return;

        const GENERATE_URL = wrapper.dataset.generateUrl;
        const SVG_URL      = wrapper.dataset.svgUrl;
        const TTL          = {{ (int) ($qrTtl ?? 30) }}; // seconds

        let countdownTimer = null;
        let refreshTimer   = null;

        // ── Show / hide helpers ──────────────────────────────────────────────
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

        // ── Countdown ────────────────────────────────────────────────────────
        function startCountdown(seconds) {
            clearInterval(countdownTimer);
            let remaining = seconds;
            countdownSec.textContent = remaining;

            countdownTimer = setInterval(() => {
                remaining -= 1;
                countdownSec.textContent = remaining;
                if (remaining <= 0) {
                    clearInterval(countdownTimer);
                }
            }, 1000);
        }

        // ── Generate & display a fresh QR ───────────────────────────────────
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
                // Retry after 5 s on network error
                refreshTimer = setTimeout(refreshQr, 5000);
                return;
            }

            const svgUrl = `${SVG_URL}?token=${encodeURIComponent(tokenData.token)}&_=${Date.now()}`;
            showQr(svgUrl);

            const ttl = tokenData.ttl ?? TTL;
            startCountdown(ttl);

            // Schedule the next auto-refresh just before the token expires
            refreshTimer = setTimeout(refreshQr, ttl * 1000);
        }

        // ── Visibility: regenerate when user switches back to the tab ────────
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                refreshQr();
            }
        });

        document.getElementById('qr-retry-btn')?.addEventListener('click', refreshQr);

        // ── Kick off on page load ────────────────────────────────────────────
        refreshQr();
    })();
    </script>
    @endpush
</x-member-layout>
