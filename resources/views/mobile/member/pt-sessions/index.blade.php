{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : MEMBER
| MODUL        : Jadwal & Riwayat Sesi Personal Trainer (Mobile Refactored)
| VIEW         : resources/views/mobile/member/pt-sessions/index.blade.php
| LAYOUT       : layouts.mobile-app
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
| KESELARASAN  : Selaras Hierarki Informasi Website Desktop & Ergonomi Mobile
|--------------------------------------------------------------------------
--}}

@php
    $hasActiveQuota = $quota && $quota->status === 'active' && ! $quota->isExpired() && $quota->remaining_sessions > 0;
    $totalSessions = $quota->total_sessions ?? 0;
    $remainingSessions = $quota->remaining_sessions ?? 0;
    $usedSessions = $quota->used_sessions ?? 0;
    $quotaPercent = $totalSessions > 0 ? round(($remainingSessions / $totalSessions) * 100) : 0;
    $userTrainer = $quota?->trainer ?? auth()->user()?->getCurrentPtTrainer();
    $bookedId = session('booked_session_id') ?? request('booked');
    $bookedSession = $bookedId ? \App\Models\PtSession::with(['trainer.trainerProfile', 'quota'])->find($bookedId) : null;
    $showSuccessModal = session()->has('success') || request()->has('booked');
@endphp

<x-layouts.mobile-app title="Jadwal Sesi PT - FitCore Athletic" active-tab="pt-sessions">
    <div class="space-y-4">

        <!-- 1. Header Halaman (Bersih, Alami, & Tipografi Jelas) -->
        <header class="space-y-1">
            <h1 class="text-2xl font-extrabold font-poppins text-[#16151A] tracking-tight">
                Sesi Latihan PT
            </h1>
            <p class="text-xs text-[#565A66] leading-relaxed">
                Kelola jadwal latihan privat dan pantau sisa kuota sesi personal trainer Anda.
            </p>
        </header>

        <!-- 2. Kartu Saldo Kuota Sesi (Terstruktur, Rapi, & Bernapas Lega) -->
        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-3">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Sisa Kuota Sesi</span>
            </div>

            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="font-poppins font-extrabold text-2xl text-[#16151A]">{{ $remainingSessions }}</span>
                    <span class="text-xs font-semibold text-[#565A66]">/ {{ $totalSessions }} Sesi Tersedia</span>
                </div>

                <!-- Progress bar kuota tipis bernuansa FitCore -->
                <div class="w-full bg-[#F6F6F7] rounded-full h-2 overflow-hidden border border-[#E5E7EB] mt-2">
                    <div class="bg-gradient-to-r from-[#FF5722] to-[#FF8A65] h-full rounded-full transition-all duration-300 shadow-xs"
                         style="width: {{ $quotaPercent }}%"></div>
                </div>
            </div>

            @if (! $hasActiveQuota)
                <!-- Notice Banner untuk Member yang Belum Memiliki Kuota Aktif -->
                <div class="p-3 rounded-xl bg-orange-50/90 border border-orange-200/80 flex items-start gap-2.5 text-xs text-[#565A66]">
                    <svg class="w-4 h-4 text-[#FF5722] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="space-y-0.5">
                        <p class="font-bold text-[#16151A]">Kuota Sesi PT Belum Tersedia</p>
                        <p class="text-[11px] leading-relaxed">
                            Beli paket sesi PT terlebih dahulu agar Anda dapat menjadwalkan sesi latihan privat.
                        </p>
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-between text-[11px] text-[#565A66] pt-2 border-t border-[#E5E7EB]/70">
                <span>
                    @if ($hasActiveQuota && $quota->end_date)
                        Berlaku s/d {{ \Carbon\Carbon::parse($quota->end_date)->locale('id')->translatedFormat('d F Y') }}
                    @elseif ($quota && $quota->isExpired())
                        Berakhir {{ \Carbon\Carbon::parse($quota->end_date)->locale('id')->translatedFormat('d F Y') }}
                    @else
                        Belum ada paket aktif
                    @endif
                </span>
                <span class="font-medium text-[#16151A]">Semua Sesi: {{ $counts['all'] ?? 0 }}</span>
            </div>
        </div>

        <!-- 3. Tombol Utama Booking / Beli Sesi PT (Posisi Tepat di Bawah Kartu Kuota - Ergonomis Mobile) -->
        <div>
            @if ($hasActiveQuota)
                <div class="space-y-2">
                    <a href="{{ route('mobile.member.pt-sessions.create') }}"
                       class="w-full py-3.5 px-4 rounded-2xl bg-[#FF5722] hover:bg-[#E64A19] active:scale-[0.99] text-white font-bold font-poppins text-sm tracking-wide shadow-md shadow-orange-500/20 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                        <span class="text-base leading-none font-bold">+</span>
                        <span>Booking Sesi Baru</span>
                    </a>
                    @if ($remainingSessions <= 3)
                        <a href="{{ route('mobile.member.pt-packages.index') }}"
                           class="w-full py-2.5 px-4 rounded-2xl bg-orange-50 hover:bg-orange-100 text-[#FF5722] border border-orange-200 font-bold text-xs tracking-wide transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Tambah Kuota Sesi</span>
                        </a>
                    @endif
                </div>
            @else
                <div class="space-y-1.5">
                    <a href="{{ route('mobile.member.pt-packages.index') }}"
                       class="w-full py-3.5 px-4 rounded-2xl bg-[#FF5722] hover:bg-[#E64A19] active:scale-[0.99] text-white font-bold font-poppins text-sm tracking-wide shadow-md shadow-orange-500/25 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span>{{ $userTrainer ? 'Perpanjang Sesi Bersama ' . $userTrainer->name : 'Beli Paket Sesi PT' }}</span>
                    </a>
                    <p class="text-[11px] text-center text-[#565A66]">
                        {{ $userTrainer ? 'Tambah kuota sesi untuk melanjutkan program latihan bersama ' . $userTrainer->name . '.' : 'Selesaikan pembelian paket untuk membuka akses booking jadwal latihan.' }}
                    </p>
                </div>
            @endif
        </div>

        <!-- 4. Ringkasan Status Sesi (3 Kolom Bersih, Rapi & Elegan di Bawah Tombol Utama) -->
        <div class="grid grid-cols-3 gap-2.5">
            <div class="bg-white border border-[#E5E7EB] rounded-2xl p-3.5 text-center shadow-[0_4px_12px_rgba(0,0,0,0.04)]">
                <div class="text-2xl font-extrabold font-poppins text-[#16151A]">{{ $counts['pending'] ?? 0 }}</div>
                <div class="text-xs font-semibold text-[#565A66] mt-1">Menunggu</div>
            </div>
            <div class="bg-white border border-[#E5E7EB] rounded-2xl p-3.5 text-center shadow-[0_4px_12px_rgba(0,0,0,0.04)]">
                <div class="text-2xl font-extrabold font-poppins text-[#16151A]">{{ $counts['confirmed'] ?? 0 }}</div>
                <div class="text-xs font-semibold text-[#565A66] mt-1">Terkonfirmasi</div>
            </div>
            <div class="bg-white border border-[#E5E7EB] rounded-2xl p-3.5 text-center shadow-[0_4px_12px_rgba(0,0,0,0.04)]">
                <div class="text-2xl font-extrabold font-poppins text-[#16151A]">{{ $counts['cancelled'] ?? 0 }}</div>
                <div class="text-xs font-semibold text-[#565A66] mt-1">Dibatalkan</div>
            </div>
        </div>

        @if ($userTrainer)
            @php
                $tFirstName = strtolower(explode(' ', trim(str_replace('Coach ', '', $userTrainer->name)))[0]);
                $tPhoto = file_exists(public_path("images/trainers/coach-{$tFirstName}.jpg"))
                    ? asset("images/trainers/coach-{$tFirstName}.jpg")
                    : ($userTrainer->avatar_url ?? null);
            @endphp
            <!-- Kartu PT di Atas Kalender (Hanya Foto, Nama & Tombol Chat) -->
            <div class="bg-white rounded-2xl p-3.5 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    @if ($tPhoto)
                        <img src="{{ $tPhoto }}" alt="{{ $userTrainer->name }}"
                            class="w-10 h-10 rounded-full object-cover border border-[#E5E7EB] shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-full bg-orange-50 text-[#FF5722] border border-orange-200 flex items-center justify-center font-poppins font-bold text-xs shrink-0">
                            {{ strtoupper(substr($userTrainer->name, 0, 2)) }}
                        </div>
                    @endif
                    <p class="text-xs font-bold text-[#16151A] truncate font-poppins">{{ $userTrainer->name }}</p>
                </div>
                <x-whatsapp-contact-button
                    :user="$userTrainer"
                    label="Hubungi PT"
                    size="sm"
                    class="shrink-0"
                    :message="'Halo ' . $userTrainer->name . ', saya ' . auth()->user()->name . ' dari FitCore Athletic. Saya ingin berkoordinasi mengenai jadwal latihan PT.'"
                />
            </div>
        @endif

        <!-- 5. Kalender & Jadwal Sesi Latihan -->
        <div>
            <livewire:member.sessions.index :is-mobile="true" />
        </div>

    </div>

    <!-- Pop-up Modal Booking Berhasil Diajukan -->
    @if ($showSuccessModal)
        <div x-data="{ open: true }" x-show="open" x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">

            <div @click.away="open = false"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="max-w-md w-full bg-white border border-[#E5E7EB] rounded-3xl p-6 relative text-center space-y-4 shadow-2xl overflow-hidden">

                <!-- Ambient Glow -->
                <div class="pointer-events-none absolute -top-24 left-1/2 h-48 w-48 -translate-x-1/2 rounded-full bg-orange-500/10 blur-3xl"></div>

                <!-- Close Button -->
                <button type="button" @click="open = false"
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-gray-100 text-zinc-500 hover:text-zinc-900 flex items-center justify-center font-bold text-sm hover:bg-gray-200 transition-colors cursor-pointer">
                    ✕
                </button>

                <!-- Icon -->
                <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200 text-amber-500 flex items-center justify-center mx-auto shadow-lg shadow-amber-500/15">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <!-- Status Badge -->
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-50 border border-amber-200 text-amber-700">
                        STATUS: MENUNGGU KONFIRMASI PT
                    </span>
                </div>

                <!-- Title & Description -->
                <div>
                    <h3 class="text-xl font-extrabold text-[#16151A] font-poppins tracking-tight">
                        Booking Berhasil <span class="text-[#FF5722]">Diajukan!</span>
                    </h3>
                    <p class="text-xs text-[#565A66] mt-2 leading-relaxed">
                        Permintaan booking sesi privat Anda telah terkirim ke pelatih. Jadwal sesi akan berstatus Terkonfirmasi setelah pelatih menyetujui.
                    </p>
                </div>

                <!-- Booking Summary Card -->
                @if ($bookedSession)
                    <div class="p-3.5 rounded-2xl bg-gray-50 border border-[#E5E7EB] text-left text-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[#565A66]">Pelatih:</span>
                            <span class="font-bold text-[#16151A]">{{ $bookedSession->trainer->name ?? 'Pelatih' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#565A66]">Tanggal Sesi:</span>
                            <span class="font-bold text-[#16151A]">{{ \Carbon\Carbon::parse($bookedSession->session_date)->locale('id')->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#565A66]">Jam Latihan:</span>
                            <span class="font-bold text-[#FF5722]">{{ substr($bookedSession->start_time, 0, 5) }} - {{ substr($bookedSession->end_time, 0, 5) }} WIB</span>
                        </div>
                    </div>
                @endif

                <!-- Action Button -->
                <button type="button" @click="open = false"
                    class="w-full py-3.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] shadow-lg shadow-orange-500/25 text-white font-bold text-xs uppercase tracking-wider transition-colors cursor-pointer">
                    Lihat di Daftar Sesi
                </button>
            </div>
        </div>
    @endif
</x-layouts.mobile-app>
