{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : PERSONAL TRAINER (PT)
| MODUL        : Kartu Digital Trainer & QR Check-in Mobile
| VIEW         : mobile.trainer.card
| LAYOUT       : layouts.mobile-trainer
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
|--------------------------------------------------------------------------
--}}

<x-layouts.mobile-trainer title="Kartu Digital Trainer - FitCore Coach" active="card">
    <div class="space-y-5">

        <!-- 1. Editorial Page Title -->
        <div class="text-center space-y-1.5">
            <h1 class="font-poppins text-2xl font-extrabold text-[#16151A] tracking-tight">
                Kartu Digital Trainer
            </h1>
            <p class="text-xs text-[#565A66] font-inter font-medium max-w-xs mx-auto leading-relaxed">
                Tunjukkan QR Code Kartu Trainer berikut kepada staf resepsionis FitCore untuk verifikasi presensi harian.
            </p>
        </div>

        <!-- 2. SIGNATURE FITCORE ATHLETIC PASS CARD (Mengacu UI Kartu Member Mobile) -->
        <div class="relative overflow-hidden rounded-[24px] border border-white/20 bg-cover bg-center p-5 text-white shadow-[0_20px_50px_rgba(235,80,0,0.24)]"
             style="background-image: url('{{ asset('images/membership-card/background.jpg') }}');">
            <div class="absolute inset-0 bg-gradient-to-br from-black/45 via-black/25 to-black/55 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.15),transparent_65%)] pointer-events-none"></div>

            <div class="relative z-10 flex flex-col justify-between space-y-5">
                <!-- Card Top Header -->
                <div class="flex items-center justify-between border-b border-white/20 pb-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="h-9 w-9 rounded-xl bg-white/95 p-1.5 shadow-md flex items-center justify-center backdrop-blur-md shrink-0">
                            <img src="{{ asset('images/logo/logo-icon.png') }}" alt="FitCore" class="h-full w-full object-contain">
                        </div>
                        <div>
                            <p class="font-poppins text-xs font-extrabold tracking-wider text-white drop-shadow-sm">
                                FITCORE <span class="text-orange-200">ATHLETIC</span>
                            </p>
                            <p class="text-[8px] font-bold uppercase tracking-[0.2em] text-white/80">
                                Trainer Identity Pass
                            </p>
                        </div>
                    </div>

                    @if ($isActive)
                        <span class="inline-flex items-center rounded-full bg-emerald-500/90 text-white border border-emerald-400/50 px-2.5 py-0.5 font-inter text-[10px] font-bold shadow-md backdrop-blur-md">
                            AKTIF
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-rose-500/90 text-white border border-rose-400/50 px-2.5 py-0.5 font-inter text-[10px] font-bold shadow-md backdrop-blur-md">
                            NONAKTIF
                        </span>
                    @endif
                </div>

                <!-- Trainer Info Section -->
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        @if ($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-12 w-12 rounded-2xl object-cover border-2 border-white/60 shadow-md shrink-0">
                        @else
                            <div class="h-12 w-12 rounded-2xl bg-white/20 backdrop-blur-md border border-white/40 flex items-center justify-center text-white font-poppins font-bold text-base shrink-0">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-widest text-white/75 font-inter">Nama Trainer</p>
                            <h2 class="font-poppins text-lg font-bold text-white tracking-tight mt-0.5 drop-shadow-sm truncate">
                                {{ $user->name }}
                            </h2>
                            <p class="font-mono text-xs font-bold text-orange-200 mt-0.5 tracking-wider drop-shadow-sm tabular-nums">
                                ID: {{ $trainerCode }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div class="space-y-0.5 min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-widest text-white/75 font-inter">Spesialisasi</p>
                            <p class="font-inter text-xs font-bold text-white drop-shadow-sm truncate">
                                {{ $profile?->specialization ?? 'Certified Fitness Trainer' }}
                            </p>
                        </div>
                        <div class="space-y-0.5 min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-widest text-white/75 font-inter">Jadwal Shift</p>
                            <p class="font-inter text-xs font-bold text-orange-200 drop-shadow-sm truncate">
                                {{ $shiftInfo['periods_label'] ?? ucfirst((string) ($user->shift ?? 'pagi')) }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Center Large Dynamic QR Container (Tanpa blur-xs glow ring) -->
                <div class="flex flex-col items-center justify-center pt-1"
                     id="trainer-mobile-dynamic-qr-wrapper"
                     data-generate-url="{{ $qrGenerateUrl }}"
                     data-svg-url="{{ $qrSvgUrl }}">
                    <div class="relative rounded-2xl bg-white p-3 shadow-xl border border-white/60 w-44 h-44 flex items-center justify-center">
                        <div id="trainer-mobile-qr-loading" class="w-full h-full flex flex-col items-center justify-center text-gray-400 gap-2">
                            <svg class="w-9 h-9 text-[#FF5722] animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                            <span class="text-[10px] font-semibold text-slate-500 font-inter">Memuat QR Pass...</span>
                        </div>
                        <img id="trainer-mobile-qr-image" src="" alt="QR Code Check-in Trainer" class="hidden w-full h-full object-contain" />
                        <div id="trainer-mobile-qr-error" class="hidden w-full h-full flex flex-col items-center justify-center text-center gap-1">
                            <span class="text-[10px] font-semibold text-slate-500 font-inter">Gagal memuat QR</span>
                            <span class="text-[10px] text-slate-400">Mencoba ulang…</span>
                        </div>
                    </div>

                    <span class="mt-2.5 text-[10px] font-bold tracking-wider text-white uppercase flex items-center gap-1.5 font-inter drop-shadow-sm">
                        <svg class="w-3.5 h-3.5 text-orange-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        </svg>
                        Scan untuk Check-in
                    </span>

                    <div id="trainer-mobile-qr-countdown" class="hidden text-center mt-1 text-[10px] font-inter text-orange-200/90 font-semibold tabular-nums">
                        Perbarui dalam <span id="trainer-mobile-qr-countdown-sec">30</span>s
                    </div>
                </div>

                <!-- Card Bottom Footer -->
                <div class="border-t border-white/20 pt-3 flex items-center justify-between text-[10px] text-white/85 font-inter">
                    <span class="font-medium">FitCore Athletic</span>
                    <span class="font-mono text-[9px] tracking-widest text-white/70 uppercase">CONFIDENTIAL PASS</span>
                </div>
            </div>
        </div>

        <!-- 3. Unified 3-Column Hairline Status & Attendance Strip -->
        <div class="grid grid-cols-3 divide-x divide-[#E5E7EB] overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white text-center shadow-sm">
            <div class="p-3.5">
                <span class="block text-[9px] font-bold uppercase tracking-wider text-[#565A66]">Hari Ini</span>
                @if ($todayCheckedIn)
                    <span class="mt-1 block font-poppins text-xs font-extrabold text-emerald-600">Sudah Check-in</span>
                @else
                    <span class="mt-1 block font-poppins text-xs font-extrabold text-[#FF5722]">Belum Check-in</span>
                @endif
            </div>

            <div class="p-3.5">
                <span class="block text-[9px] font-bold uppercase tracking-wider text-[#565A66]">Bulan Ini</span>
                <span class="mt-1 block font-poppins text-sm font-extrabold text-[#16151A] tabular-nums">{{ $monthlyCheckInCount }}x</span>
            </div>

            <div class="p-3.5">
                <span class="block text-[9px] font-bold uppercase tracking-wider text-[#565A66]">Status Akun</span>
                <span class="mt-1 block font-poppins text-xs font-extrabold {{ $isActive ? 'text-[#16151A]' : 'text-rose-600' }}">
                    {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>

        <!-- 4. Riwayat Check-in Terbaru -->
        <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm">
            <div class="border-b border-[#E5E7EB] px-4 py-3.5">
                <h3 class="font-poppins text-sm font-bold text-[#16151A]">Riwayat Check-in Saya</h3>
                <p class="mt-0.5 text-[11px] text-[#565A66]">10 catatan kehadiran terakhir melalui Scanner Check-in.</p>
            </div>

            <div class="divide-y divide-[#F1F2F4]">
                @forelse ($recentCheckIns as $checkIn)
                    <div class="flex items-center justify-between gap-3 px-4 py-3.5 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#16151A] tabular-nums">
                                {{ $checkIn->check_in_date?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                <span class="font-mono text-[#565A66]">&middot; {{ $checkIn->checked_in_at?->format('H:i') ?? '-' }} WIB</span>
                            </p>
                            <p class="mt-0.5 text-[11px] text-[#565A66] truncate">
                                {{ $checkIn->method === 'qr_code' ? 'QR Code Dinamis' : 'Input Manual' }} &bull; {{ $checkIn->checkedBy?->name ?? 'Admin' }}
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                            Tercatat
                        </span>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-xs font-medium text-[#565A66]">
                        Belum ada riwayat check-in yang tercatat.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
    (function () {
        const wrapper      = document.getElementById('trainer-mobile-dynamic-qr-wrapper');
        const qrImage      = document.getElementById('trainer-mobile-qr-image');
        const qrLoading    = document.getElementById('trainer-mobile-qr-loading');
        const qrError      = document.getElementById('trainer-mobile-qr-error');
        const countdownEl  = document.getElementById('trainer-mobile-qr-countdown');
        const countdownSec = document.getElementById('trainer-mobile-qr-countdown-sec');

        if (!wrapper) return;

        const GENERATE_URL = wrapper.dataset.generateUrl;
        const SVG_URL      = wrapper.dataset.svgUrl;
        const TTL          = 30;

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
                if (remaining <= 0) {
                    clearInterval(countdownTimer);
                }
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
                console.error('Trainer Mobile QR generate error:', err);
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
            if (document.visibilityState === 'visible') {
                refreshQr();
            }
        });

        refreshQr();
    })();
    </script>
    @endpush
</x-layouts.mobile-trainer>
