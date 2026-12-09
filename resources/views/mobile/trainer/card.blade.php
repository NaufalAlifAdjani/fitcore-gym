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
    <div class="space-y-4">

        <!-- 1. Editorial Header -->
        <header class="border-b border-[#E5E7EB] pb-3.5">
            <h1 class="font-poppins font-extrabold text-2xl text-[#16151A] tracking-tight leading-tight">
                Kartu Digital Trainer
            </h1>
            <p class="font-inter text-xs text-[#565A66] mt-0.5 leading-relaxed">
                Tunjukkan QR Code dinamis berikut kepada Admin atau Owner di resepsionis untuk mencatat kehadiran.
            </p>
        </header>

        <!-- 2. Unified 3-Column Hairline Status & Attendance Strip -->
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

        <!-- 3. Trainer Pass & Dynamic QR Card -->
        <div class="rounded-2xl border border-[#E5E7EB] border-t-4 border-t-[#FF5722] bg-white p-5 shadow-sm space-y-5">
            <!-- Identity Header -->
            <div class="flex items-center gap-3.5">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                         class="h-14 w-14 shrink-0 rounded-full border border-[#E5E7EB] object-cover">
                @else
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-orange-200 bg-orange-50 font-poppins text-base font-extrabold text-[#FF5722]">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif

                <div class="min-w-0 flex-1">
                    <p class="font-inter text-[10px] font-bold uppercase tracking-wider text-[#565A66]">
                        Personal Trainer Pass
                    </p>
                    <h2 class="mt-0.5 truncate font-poppins text-lg font-extrabold tracking-tight text-[#16151A]">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-0.5 font-mono text-xs font-bold tracking-wider text-[#FF5722] tabular-nums">
                        {{ $trainerCode }}
                    </p>
                </div>
            </div>

            <!-- Metadata Row -->
            <div class="grid grid-cols-2 divide-x divide-[#E5E7EB] border-y border-[#E5E7EB] py-3 text-xs">
                <div class="pr-3">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Spesialisasi</span>
                    <span class="mt-0.5 block font-semibold text-[#16151A] truncate">
                        {{ $profile?->specialization ?? 'Certified Fitness Trainer' }}
                    </span>
                </div>
                <div class="pl-3">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Jadwal Shift</span>
                    <span class="mt-0.5 block font-semibold text-[#16151A] truncate">
                        {{ $shiftInfo['periods_label'] ?? ucfirst((string) ($user->shift ?? 'pagi')) }}
                    </span>
                </div>
            </div>

            <!-- Centered Dynamic QR Frame -->
            <div class="flex flex-col items-center rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] p-5"
                 id="trainer-mobile-dynamic-qr-wrapper"
                 data-generate-url="{{ $qrGenerateUrl }}"
                 data-svg-url="{{ $qrSvgUrl }}">
                <div class="relative flex h-48 w-48 items-center justify-center rounded-xl border border-[#E5E7EB] bg-white p-3 shadow-sm">
                    <div id="trainer-mobile-qr-loading" class="flex h-full w-full flex-col items-center justify-center gap-2">
                        <svg class="h-8 w-8 animate-spin text-[#FF5722]" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                        <span class="text-[10px] font-medium text-[#565A66]">Memuat QR…</span>
                    </div>
                    <img id="trainer-mobile-qr-image" src="" alt="QR Code Check-in Trainer" class="hidden h-full w-full object-contain" />
                    <div id="trainer-mobile-qr-error" class="hidden flex h-full w-full flex-col items-center justify-center text-center">
                        <span class="text-xs font-bold text-rose-600">Gagal memuat QR</span>
                        <span class="mt-1 text-[10px] text-[#565A66]">Mencoba ulang…</span>
                    </div>
                </div>

                <div id="trainer-mobile-qr-countdown" class="mt-3 hidden items-center gap-1 text-[11px] font-medium text-[#565A66] tabular-nums">
                    <span>Perbarui otomatis dalam</span>
                    <span id="trainer-mobile-qr-countdown-sec" class="font-mono font-bold text-[#FF5722]">30</span>
                    <span>detik</span>
                </div>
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
            countdownEl.classList.remove('inline-flex');
        }

        function showQr(svgUrl) {
            qrImage.src = svgUrl;
            qrImage.classList.remove('hidden');
            qrLoading.classList.add('hidden');
            qrError.classList.add('hidden');
            countdownEl.classList.remove('hidden');
            countdownEl.classList.add('inline-flex');
        }

        function showError() {
            qrError.classList.remove('hidden');
            qrLoading.classList.add('hidden');
            qrImage.classList.add('hidden');
            countdownEl.classList.add('hidden');
            countdownEl.classList.remove('inline-flex');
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

