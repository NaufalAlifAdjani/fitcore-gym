<x-trainer-layout title="Kartu Digital Trainer - FitCore PT Portal">
    <div class="space-y-6">
        <!-- 1. Editorial Header (Tanpa Floating Pill Slop) -->
        <div class="border-b border-[#E5E7EB] pb-5">
            <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold tracking-tight text-[#16151A]">
                Kartu Digital Personal Trainer
            </h1>
            <p class="mt-1 font-inter text-xs sm:text-sm text-[#565A66]">
                Tunjukkan QR Code dinamis berikut kepada Admin atau Owner di meja resepsionis untuk mencatat kehadiran check-in Anda.
            </p>
        </div>

        <!-- 2. Unified 3-Column Hairline Status & Attendance Strip -->
        <div class="grid grid-cols-1 divide-y divide-[#E5E7EB] overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="p-5 flex flex-col justify-between">
                <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                    Presensi Hari Ini
                </span>
                <div class="mt-1.5">
                    @if ($todayCheckedIn)
                        <p class="font-poppins text-lg font-extrabold text-emerald-600">Sudah Check-in</p>
                        <p class="mt-0.5 text-xs text-[#565A66]">Kehadiran hari ini telah tercatat</p>
                    @else
                        <p class="font-poppins text-lg font-extrabold text-[#FF5722]">Belum Check-in</p>
                        <p class="mt-0.5 text-xs text-[#565A66]">Scan QR di meja resepsionis</p>
                    @endif
                </div>
            </div>

            <div class="p-5 flex flex-col justify-between">
                <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                    Kehadiran Bulan Ini
                </span>
                <div class="mt-1.5 flex items-baseline gap-1.5 tabular-nums">
                    <span class="font-poppins text-2xl font-extrabold text-[#16151A]">{{ $monthlyCheckInCount }}x</span>
                    <span class="text-xs font-medium text-[#565A66]">kali check-in</span>
                </div>
            </div>

            <div class="p-5 flex flex-col justify-between">
                <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                    Status Akun Trainer
                </span>
                <div class="mt-1.5">
                    <p class="font-poppins text-lg font-extrabold {{ $isActive ? 'text-[#16151A]' : 'text-rose-600' }}">
                        {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                    </p>
                    <p class="mt-0.5 text-xs text-[#565A66]">
                        Shift {{ $shiftInfo['periods_label'] ?? ucfirst((string) ($user->shift ?? 'pagi')) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- 3. Trainer Pass & Dynamic QR Card (Clean FitCore Light Editorial) -->
        <div class="rounded-2xl border border-[#E5E7EB] border-t-4 border-t-[#FF5722] bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col justify-between gap-8 md:flex-row md:items-center">
                <!-- Left: Identity & Credentials -->
                <div class="flex-1 space-y-6">
                    <div class="flex items-center gap-4">
                        @if ($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                class="h-16 w-16 shrink-0 rounded-full border border-[#E5E7EB] object-cover">
                        @else
                            <div
                                class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-orange-200 bg-orange-50 font-poppins text-lg font-extrabold text-[#FF5722]">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                                Personal Trainer Pass
                            </p>
                            <h2 class="mt-0.5 truncate font-poppins text-xl font-extrabold tracking-tight text-[#16151A] sm:text-2xl">
                                {{ $user->name }}
                            </h2>
                            <p class="mt-0.5 font-mono text-xs font-bold tracking-wider text-[#FF5722] tabular-nums">
                                {{ $trainerCode }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-[#E5E7EB] pt-5 sm:grid-cols-2">
                        <div>
                            <p class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                                Spesialisasi
                            </p>
                            <p class="mt-1 font-inter text-sm font-semibold text-[#16151A]">
                                {{ $profile?->specialization ?? 'Certified Fitness Trainer' }}
                            </p>
                        </div>
                        <div>
                            <p class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                                Jadwal Shift
                            </p>
                            <p class="mt-1 font-inter text-sm font-semibold text-[#16151A]">
                                {{ $shiftInfo['periods_label'] ?? ucfirst((string) ($user->shift ?? 'pagi')) }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right: Dynamic QR Frame -->
                <div
                    class="mx-auto flex shrink-0 flex-col items-center rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] p-5 md:mx-0"
                    id="trainer-dynamic-qr-wrapper"
                    data-generate-url="{{ $qrGenerateUrl }}"
                    data-svg-url="{{ $qrSvgUrl }}"
                >
                    <div class="relative flex h-44 w-44 items-center justify-center rounded-xl border border-[#E5E7EB] bg-white p-3 shadow-sm">
                        <div id="trainer-qr-loading" class="flex h-full w-full flex-col items-center justify-center">
                            <svg class="h-8 w-8 animate-spin text-[#FF5722]" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </div>
                        <img id="trainer-qr-image" src="" alt="QR Code Check-in Trainer" class="hidden h-full w-full object-contain" />
                        <div id="trainer-qr-error" class="hidden flex h-full w-full flex-col items-center justify-center text-center">
                            <span class="text-xs font-bold text-rose-600">Gagal memuat QR</span>
                            <span class="mt-1 text-[10px] text-[#565A66]">Mencoba ulang…</span>
                        </div>
                    </div>

                    <div id="trainer-qr-countdown" class="mt-3 hidden items-center gap-1 text-[11px] font-medium text-[#565A66] tabular-nums">
                        <span>Perbarui otomatis dalam</span>
                        <span id="trainer-qr-countdown-sec" class="font-mono font-bold text-[#FF5722]">30</span>
                        <span>detik</span>
                    </div>
                </div>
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
</x-trainer-layout>
