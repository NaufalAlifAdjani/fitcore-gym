<x-trainer-layout title="Kartu Digital Trainer - FitCore PT Portal">
    <div class="mx-auto max-w-2xl space-y-6">
        <!-- 1. Editorial Page Title -->
        <div class="text-center space-y-2">
            <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight">
                Kartu Digital Personal Trainer
            </h1>
            <p class="text-xs sm:text-sm text-[#565A66] font-inter font-medium max-w-md mx-auto">
                Tunjukkan QR Code berikut kepada staf resepsionis FitCore untuk verifikasi kehadiran check-in harian Anda.
            </p>
        </div>

        <!-- 2. SIGNATURE FITCORE ATHLETIC PASS CARD (Mengacu UI Kartu Member) -->
        <div class="relative overflow-hidden rounded-[28px] border border-white/20 bg-cover bg-center p-6 sm:p-8 text-white shadow-[0_20px_50px_rgba(235,80,0,0.24)]"
             style="background-image: url('{{ asset('images/membership-card/background.jpg') }}');">
            <div class="absolute inset-0 bg-gradient-to-br from-black/45 via-black/25 to-black/55 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.15),transparent_65%)] pointer-events-none"></div>

            <div class="relative z-10 flex flex-col justify-between space-y-6">
                <!-- Card Top Header -->
                <div class="flex items-center justify-between border-b border-white/20 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-white/95 p-1.5 shadow-md flex items-center justify-center backdrop-blur-md shrink-0">
                            <img src="{{ asset('images/logo/logo-icon.png') }}" alt="FitCore" class="h-full w-full object-contain">
                        </div>
                        <div>
                            <p class="font-poppins text-sm font-extrabold tracking-wider text-white drop-shadow-sm">
                                FITCORE <span class="text-orange-200">ATHLETIC</span>
                            </p>
                            <p class="text-[9px] font-bold uppercase tracking-[0.2em] text-white/80">
                                Trainer Identity Pass
                            </p>
                        </div>
                    </div>

                    @if ($isActive)
                        <span class="inline-flex items-center rounded-full bg-emerald-500/90 text-white border border-emerald-400/50 px-3 py-1 font-inter text-[11px] font-bold shadow-md backdrop-blur-md">
                            AKTIF
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-rose-500/90 text-white border border-rose-400/50 px-3 py-1 font-inter text-[11px] font-bold shadow-md backdrop-blur-md">
                            NONAKTIF
                        </span>
                    @endif
                </div>

                <!-- Trainer Info & Dynamic QR Display -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 py-2">
                    <!-- Left Details -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-14 w-14 rounded-2xl object-cover border-2 border-white/60 shadow-md shrink-0">
                            @else
                                <div class="h-14 w-14 rounded-2xl bg-white/20 backdrop-blur-md border border-white/40 flex items-center justify-center text-white font-poppins font-bold text-lg shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-white/75 font-inter">Nama Trainer</p>
                                <h2 class="font-poppins text-xl sm:text-2xl font-bold text-white tracking-tight mt-0.5 drop-shadow-sm">
                                    {{ $user->name }}
                                </h2>
                                <p class="font-mono text-xs font-bold text-orange-200 mt-0.5 tracking-wider drop-shadow-sm tabular-nums">
                                    ID: {{ $trainerCode }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div class="space-y-0.5">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-white/75 font-inter">Spesialisasi</p>
                                <p class="font-inter text-sm font-bold text-white drop-shadow-sm">
                                    {{ $profile?->specialization ?? 'Certified Fitness Trainer' }}
                                </p>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-white/75 font-inter">Jadwal Shift</p>
                                <p class="font-inter text-sm font-bold text-orange-200 drop-shadow-sm">
                                    {{ $shiftInfo['periods_label'] ?? ucfirst((string) ($user->shift ?? 'pagi')) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Dynamic QR Container -->
                    <div class="flex flex-col items-center shrink-0 mx-auto sm:mx-0"
                         id="trainer-dynamic-qr-wrapper"
                         data-generate-url="{{ $qrGenerateUrl }}"
                         data-svg-url="{{ $qrSvgUrl }}">
                        <div class="relative rounded-2xl bg-white p-3 shadow-xl border border-white/60 w-36 h-36 flex items-center justify-center">
                            <div id="trainer-qr-loading" class="flex flex-col items-center justify-center w-full h-full">
                                <svg class="w-8 h-8 text-[#FF5722] animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                </svg>
                            </div>
                            <img id="trainer-qr-image" src="" alt="QR Code Check-in Trainer" class="hidden w-full h-full object-contain" />
                            <div id="trainer-qr-error" class="hidden flex flex-col items-center justify-center text-center w-full h-full gap-1.5">
                                <span class="text-[10px] font-semibold text-slate-500 font-inter">Gagal memuat QR</span>
                                <span class="text-[10px] text-slate-400">Mencoba ulang…</span>
                            </div>
                        </div>

                        <span class="mt-2 text-[10px] font-bold tracking-wider text-white uppercase flex items-center gap-1.5 font-inter drop-shadow-sm">
                            <svg class="w-3.5 h-3.5 text-orange-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            </svg>
                            Scan untuk Check-in
                        </span>

                        <span id="trainer-qr-countdown" class="mt-0.5 text-[10px] font-inter text-orange-200/90 font-semibold hidden tabular-nums">
                            Perbarui dalam <span id="trainer-qr-countdown-sec">30</span>s
                        </span>
                    </div>
                </div>

                <!-- Card Bottom Footer -->
                <div class="border-t border-white/20 pt-4 flex items-center justify-between text-[11px] text-white/85 font-inter">
                    <span class="font-medium">FitCore Athletic</span>
                    <span class="font-mono text-[10px] tracking-widest text-white/70 uppercase">CONFIDENTIAL PASS</span>
                </div>
            </div>
        </div>

        <!-- 3. Unified 3-Column Hairline Status & Attendance Strip -->
        <div class="grid grid-cols-1 divide-y divide-[#E5E7EB] overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="p-4 flex flex-col justify-between">
                <span class="font-inter text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Presensi Hari Ini</span>
                <p class="mt-1 font-poppins text-sm font-extrabold {{ $todayCheckedIn ? 'text-emerald-600' : 'text-[#FF5722]' }}">
                    {{ $todayCheckedIn ? 'Sudah Check-in' : 'Belum Check-in' }}
                </p>
            </div>
            <div class="p-4 flex flex-col justify-between">
                <span class="font-inter text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Kehadiran Bulan Ini</span>
                <p class="mt-1 font-poppins text-sm font-extrabold text-[#16151A] tabular-nums">{{ $monthlyCheckInCount }}x check-in</p>
            </div>
            <div class="p-4 flex flex-col justify-between">
                <span class="font-inter text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Status Akun</span>
                <p class="mt-1 font-poppins text-sm font-extrabold {{ $isActive ? 'text-[#16151A]' : 'text-rose-600' }}">
                    {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                </p>
            </div>
        </div>

        <!-- 4. Attendance History Table -->
        <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm">
            <div class="border-b border-[#E5E7EB] px-6 py-4">
                <h2 class="font-poppins text-base font-bold text-[#16151A]">Riwayat Check-in Saya</h2>
                <p class="mt-0.5 text-xs text-[#565A66]">10 catatan kehadiran terakhir yang tercatat melalui Scanner Check-in.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-xs">
                    <thead class="bg-[#FAFAFA] font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                        <tr>
                            <th class="px-6 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Waktu Check-in</th>
                            <th class="px-5 py-3.5">Metode</th>
                            <th class="px-5 py-3.5">Diverifikasi Oleh</th>
                            <th class="px-6 py-3.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F2F4] bg-white">
                        @forelse ($recentCheckIns as $checkIn)
                            <tr class="transition hover:bg-[#FAFAFA]">
                                <td class="px-6 py-4 font-semibold text-[#16151A] tabular-nums">
                                    {{ $checkIn->check_in_date?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </td>
                                <td class="px-5 py-4 font-mono font-semibold text-[#16151A] tabular-nums">
                                    {{ $checkIn->checked_in_at?->format('H:i') ?? '-' }} WIB
                                </td>
                                <td class="px-5 py-4 text-[#565A66]">
                                    {{ $checkIn->method === 'qr_code' ? 'QR Code Dinamis' : 'Input Manual' }}
                                </td>
                                <td class="px-5 py-4 text-[#565A66]">
                                    {{ $checkIn->checkedBy?->name ?? 'Admin' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 font-bold text-emerald-700">
                                        Tercatat
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-xs font-medium text-[#565A66]">
                                    Belum ada riwayat check-in yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    (function () {
        const wrapper      = document.getElementById('trainer-dynamic-qr-wrapper');
        const qrImage      = document.getElementById('trainer-qr-image');
        const qrLoading    = document.getElementById('trainer-qr-loading');
        const qrError      = document.getElementById('trainer-qr-error');
        const countdownEl  = document.getElementById('trainer-qr-countdown');
        const countdownSec = document.getElementById('trainer-qr-countdown-sec');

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
                console.error('Trainer QR generate error:', err);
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
</x-trainer-layout>
