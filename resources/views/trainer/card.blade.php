<x-app-layout>
    <div class="min-h-screen bg-[#F6F6F7] px-4 py-8 text-[#16151A] sm:px-6 lg:px-10">
        <div class="mx-auto max-w-4xl space-y-8">
            <!-- Page Title -->
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="font-poppins text-2xl font-extrabold tracking-tight text-[#16151A] sm:text-3xl">
                        Kartu Digital Personal Trainer
                    </h1>
                    <p class="mt-1 font-inter text-sm text-[#565A66]">
                        Tunjukkan QR Code dinamis berikut kepada Admin / Owner di meja resepsionis untuk mencatat kehadiran check-in Anda.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold {{ $todayCheckedIn ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">
                    <span class="h-2 w-2 rounded-full {{ $todayCheckedIn ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    <span>{{ $todayCheckedIn ? 'Sudah Check-in Hari Ini' : 'Belum Check-in Hari Ini' }}</span>
                </div>
            </div>

            <!-- Trainer Digital Card -->
            <div class="relative overflow-hidden rounded-[28px] border border-white/15 bg-gradient-to-br from-[#16151A] via-[#26232D] to-[#FF5722]/90 p-6 text-white shadow-[0_20px_50px_rgba(22,21,26,0.28)] sm:p-8">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#FF5722]/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-amber-400/20 blur-3xl"></div>

                <div class="relative z-10 flex flex-col justify-between space-y-6">
                    <!-- Top Header -->
                    <div class="flex items-center justify-between border-b border-white/15 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/95 p-1.5 shadow-md">
                                <img src="{{ asset('images/logo/logo-icon.png') }}" alt="FitCore" class="h-full w-full object-contain">
                            </div>
                            <div>
                                <p class="font-poppins text-sm font-extrabold tracking-wider text-white">
                                    FITCORE <span class="text-orange-300">ATHLETIC</span>
                                </p>
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/75">
                                    Official Personal Trainer Pass
                                </p>
                            </div>
                        </div>

                        @if ($isActive)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/50 bg-emerald-500/90 px-3 py-1 text-[11px] font-bold text-white shadow-md">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-white"></span>
                                AKTIF
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-400/50 bg-rose-500/90 px-3 py-1 text-[11px] font-bold text-white shadow-md">
                                <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                NONAKTIF
                            </span>
                        @endif
                    </div>

                    <!-- Trainer Info & QR Code -->
                    <div class="flex flex-col justify-between gap-6 py-2 sm:flex-row sm:items-center">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3.5">
                                @if ($user->avatar_url)
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-16 w-16 shrink-0 rounded-2xl border-2 border-white/50 object-cover shadow-md">
                                @else
                                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/30 bg-white/15 font-poppins text-lg font-bold text-white backdrop-blur-md">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/70">Personal Trainer</p>
                                    <h2 class="mt-0.5 font-poppins text-xl font-bold tracking-tight text-white sm:text-2xl">
                                        {{ $user->name }}
                                    </h2>
                                    <p class="mt-0.5 font-mono text-xs font-bold tracking-wider text-orange-200">
                                        ID: {{ $trainerCode }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 pt-1 sm:grid-cols-2">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/65">Spesialisasi</p>
                                    <p class="mt-0.5 text-sm font-semibold text-white">
                                        {{ $profile?->specialization ?? 'Certified Fitness Trainer' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/65">Shift Kerja</p>
                                    <p class="mt-0.5 text-sm font-semibold text-orange-200">
                                        {{ $shiftInfo['periods_label'] ?? ucfirst((string) ($user->shift ?? 'pagi')) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic QR Container -->
                        <div
                            class="mx-auto flex shrink-0 flex-col items-center sm:mx-0"
                            id="trainer-dynamic-qr-wrapper"
                            data-generate-url="{{ $qrGenerateUrl }}"
                            data-svg-url="{{ $qrSvgUrl }}"
                        >
                            <div class="relative flex h-40 w-40 items-center justify-center rounded-2xl border border-white/60 bg-white p-3 shadow-xl transition duration-300 hover:scale-105">
                                <div id="trainer-qr-loading" class="flex h-full w-full flex-col items-center justify-center">
                                    <svg class="h-8 w-8 animate-spin text-orange-500" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                    </svg>
                                </div>
                                <img id="trainer-qr-image" src="" alt="QR Code Check-in Trainer" class="hidden h-full w-full object-contain" />
                                <div id="trainer-qr-error" class="hidden flex h-full w-full flex-col items-center justify-center text-center">
                                    <span class="text-xs font-bold text-rose-500">Gagal memuat QR</span>
                                    <span class="mt-1 text-[10px] text-slate-400">Mencoba ulang…</span>
                                </div>
                            </div>
                            <div id="trainer-qr-countdown" class="mt-2.5 hidden items-center gap-1.5 rounded-full bg-black/35 px-3 py-1 text-[11px] font-semibold text-white/90 backdrop-blur-md">
                                <span>Refresh otomatis dalam</span>
                                <span id="trainer-qr-countdown-sec" class="font-mono font-bold text-orange-300">30</span>
                                <span>detik</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Summary & History -->
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                <div class="mb-5 flex flex-col gap-2 border-b border-[#E5E7EB] pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-poppins text-lg font-bold text-[#16151A]">Riwayat Check-in Saya</h2>
                        <p class="text-xs text-[#565A66]">10 catatan kehadiran terakhir yang tercatat melalui Scanner Check-in.</p>
                    </div>
                    <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-orange-50 px-3.5 py-2 text-xs font-bold text-[#FF5722]">
                        <span>Kehadiran Bulan Ini:</span>
                        <span class="font-poppins text-sm">{{ $monthlyCheckInCount }}x</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-xs">
                        <thead class="bg-[#F9FAFB] font-bold uppercase tracking-wider text-[#565A66]">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Waktu Check-in</th>
                                <th class="px-4 py-3">Metode</th>
                                <th class="px-4 py-3">Diverifikasi Oleh</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB] bg-white">
                            @forelse ($recentCheckIns as $checkIn)
                                <tr class="hover:bg-[#F9FAFB]">
                                    <td class="px-4 py-3 font-semibold text-[#16151A]">
                                        {{ $checkIn->check_in_date?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono font-semibold text-[#565A66]">
                                        {{ $checkIn->checked_in_at?->format('H:i') ?? '-' }} WIB
                                    </td>
                                    <td class="px-4 py-3 text-[#565A66]">
                                        {{ $checkIn->method === 'qr_code' ? 'QR Code Dinamis' : 'Input Manual' }}
                                    </td>
                                    <td class="px-4 py-3 text-[#565A66]">
                                        {{ $checkIn->checkedBy?->name ?? 'Admin' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 font-bold text-emerald-700">
                                            Tercatat
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-[#565A66]">
                                        Belum ada riwayat check-in yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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
</x-app-layout>
