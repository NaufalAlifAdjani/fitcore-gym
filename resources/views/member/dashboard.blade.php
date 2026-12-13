<x-member-layout title="Beranda Member - FitCore Athletic" active-nav="beranda">
    <div class="min-h-screen bg-[#F6F6F7] text-[#16151A] py-8 sm:py-10 px-4 sm:px-6 lg:px-8 font-inter">
        <div class="mx-auto max-w-6xl space-y-8">

            <!-- 1. Header Sambutan -->
            <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between border-b border-[#E5E7EB] pb-5">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Member Portal &middot; FitCore Athletic</p>
                    <h1 class="font-poppins font-extrabold text-3xl sm:text-4xl text-[#16151A] tracking-tight leading-tight mt-0.5">
                        {{ $user->name }}
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ route('member.membership.packages') }}"
                       class="px-4 py-2 rounded-full border border-[#E5E7EB] bg-white hover:border-[#FF5722] hover:text-[#FF5722] text-xs font-bold text-[#16151A] transition shadow-sm">
                        Paket Membership
                    </a>
                    <a href="{{ route('pt-sessions.create') }}"
                       class="px-5 py-2 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold transition shadow-sm">
                        Booking Sesi PT
                    </a>
                </div>
            </header>

            <!-- 2. VIP QR Pass Hero + Unified Member Metrics -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Anchor Card: VIP Digital QR Pass -->
                <a href="{{ route('member.card') }}"
                   class="lg:col-span-5 relative overflow-hidden rounded-2xl p-6 text-white shadow-md flex flex-col justify-between group bg-cover bg-center border border-[#16151A]"
                   style="background-image: url('{{ asset('images/membership-card/background.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#16151A]/95 via-[#16151A]/80 to-[#16151A]/90"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-orange-400">Check-in Studio</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ isset($activeMembership) && $activeMembership ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-white/10 text-zinc-300 border border-white/20' }}">
                            {{ isset($activeMembership) && $activeMembership ? 'Akses Aktif' : 'Belum Aktif' }}
                        </span>
                    </div>

                    <div class="relative z-10 my-5">
                        <h2 class="font-poppins font-extrabold text-xl text-white tracking-tight">
                            Kartu Member Digital
                        </h2>
                        <p class="text-xs text-zinc-300 mt-1 leading-relaxed">
                            Tunjukkan QR Code dinamis saat check-in di resepsionis studio.
                        </p>
                    </div>

                    <div class="relative z-10 flex items-center justify-between pt-3 border-t border-white/15">
                        <span class="inline-flex items-center gap-2 text-xs font-bold text-white group-hover:text-orange-300 transition">
                            Buka Kartu Digital
                        </span>
                        <span class="w-8 h-8 rounded-full bg-[#FF5722] flex items-center justify-center text-white group-hover:translate-x-1 transition-transform">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </div>
                </a>

                <!-- Unified Tabular Membership & PT Strip -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E5E7EB] shadow-sm grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 divide-[#E5E7EB] overflow-hidden">
                    <!-- Status Membership -->
                    <div class="p-6 flex flex-col justify-between sm:border-r sm:border-b border-[#E5E7EB]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Status Member</span>
                            @if (isset($activeMembership) && $activeMembership)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            @else
                                <a href="{{ route('member.membership.packages') }}" class="text-xs font-bold text-[#FF5722] hover:underline">Pilih Paket</a>
                            @endif
                        </div>
                        <div class="mt-3">
                            <div class="font-poppins font-extrabold text-xl text-[#16151A] leading-snug">
                                {{ $activeMembership->package->name ?? 'Non-Aktif' }}
                            </div>
                            <p class="mt-1 text-xs tabular-nums {{ isset($activeMembership) && $activeMembership ? 'text-emerald-600 font-medium' : 'text-[#565A66]' }}">
                                @if (isset($activeMembership) && $activeMembership && isset($maxEndDate) && $maxEndDate)
                                    Sisa {{ max(0, (int) now('Asia/Jakarta')->startOfDay()->diffInDays(\Carbon\Carbon::parse($maxEndDate)->startOfDay(), false) + 1) }} hari (s/d {{ \Carbon\Carbon::parse($maxEndDate)->locale('id')->translatedFormat('d M Y') }})
                                @elseif (isset($activeMembership) && $activeMembership && $activeMembership->end_date)
                                    Sisa {{ max(0, (int) now('Asia/Jakarta')->startOfDay()->diffInDays(\Carbon\Carbon::parse($activeMembership->end_date)->startOfDay(), false) + 1) }} hari
                                @else
                                    Silakan pilih paket membership.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Sisa Kuota PT -->
                    <div class="p-6 flex flex-col justify-between sm:border-b border-[#E5E7EB]">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Sisa Kuota Sesi PT</span>
                            <a href="{{ route('member.pt-packages.index') }}" class="text-xs font-bold text-[#FF5722] hover:underline">Beli Paket PT</a>
                        </div>
                        <div class="mt-3">
                            <div class="font-poppins font-extrabold text-3xl text-[#16151A] tabular-nums">
                                {{ $quota->remaining_sessions ?? 0 }} <span class="text-sm font-semibold text-[#565A66]">Sesi</span>
                            </div>
                            <p class="mt-1 text-xs text-[#565A66]">
                                @if (isset($quota) && $quota && $quota->end_date)
                                    Berlaku hingga {{ \Carbon\Carbon::parse($quota->end_date)->locale('id')->translatedFormat('d M Y') }}
                                @else
                                    Belum memiliki kuota sesi PT aktif.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Jadwal Sesi Terdekat (Span 2 Cols) -->
                    <div class="sm:col-span-2 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#FAFAFA]">
                        <div class="min-w-0 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Jadwal Sesi Terdekat</span>
                                @if (isset($upcomingSession) && $upcomingSession)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $upcomingSession->status === \App\Enums\PtSessionStatus::Confirmed ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $upcomingSession->status === \App\Enums\PtSessionStatus::Confirmed ? 'Terkonfirmasi' : 'Menunggu Konfirmasi' }}
                                    </span>
                                @endif
                            </div>

                            @if (isset($upcomingSession) && $upcomingSession)
                                <p class="font-poppins font-bold text-base text-[#16151A] truncate">
                                    {{ $upcomingSession->trainer->name ?? 'Personal Trainer' }}
                                </p>
                                <p class="text-xs text-[#565A66] tabular-nums">
                                    {{ \Carbon\Carbon::parse($upcomingSession->session_date)->locale('id')->translatedFormat('l, d M Y') }} &bull; {{ substr($upcomingSession->start_time, 0, 5) }} - {{ substr($upcomingSession->end_time, 0, 5) }} WIB
                                </p>
                            @else
                                <p class="font-poppins font-bold text-sm text-[#16151A]">Belum Ada Sesi Terjadwal</p>
                                <p class="text-xs text-[#565A66]">
                                    {{ ($quota->remaining_sessions ?? 0) > 0 ? 'Gunakan kuota Anda untuk booking jadwal latihan.' : 'Jadwalkan sesi setelah memiliki kuota PT aktif.' }}
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('pt-sessions.index') }}"
                               class="px-4 py-2 rounded-full border border-[#E5E7EB] bg-white hover:border-[#FF5722] hover:text-[#FF5722] text-xs font-bold text-[#16151A] transition">
                                Jadwal &amp; Sesi PT
                            </a>
                            @if (isset($currentTrainer) && $currentTrainer)
                                <x-whatsapp-contact-button
                                    :user="$currentTrainer"
                                    label="Hubungi PT"
                                    size="sm"
                                    :message="'Halo ' . $currentTrainer->name . ', saya ' . $user->name . ' dari FitCore Athletic. Saya ingin berkoordinasi mengenai jadwal latihan PT.'"
                                />
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Akses Cepat & Fasilitas Studio (Compact Grid) -->
            <div class="bg-white rounded-2xl border border-[#E5E7EB] shadow-sm overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-6 py-4 border-b border-[#E5E7EB]">
                    <h2 class="font-poppins font-bold text-base text-[#16151A]">Fasilitas &amp; Layanan Studio</h2>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Buka 24 Jam Nonstop
                        </span>
                        <a href="{{ route('member.riwayat-transaksi.index') }}" class="text-xs font-bold text-[#FF5722] hover:underline">
                            Riwayat Transaksi &rarr;
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#F1F2F4]">
                    <div class="p-5 space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">01 · Zona Latihan</span>
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">Area Beban &amp; Kardio</h3>
                        <p class="text-xs text-[#565A66] leading-relaxed">Free weights, mesin kekuatan, dan zona kardio yang dirawat berkala.</p>
                    </div>
                    <div class="p-5 space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">02 · Kenyamanan</span>
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">Loker &amp; Ruang Bilas</h3>
                        <p class="text-xs text-[#565A66] leading-relaxed">Loker harian pribadi, ruang ganti bersih, dan shower air panas.</p>
                    </div>
                    <div class="p-5 space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">03 · Coaching</span>
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">Pendampingan PT</h3>
                        <p class="text-xs text-[#565A66] leading-relaxed">Program latihan terukur dan koreksi teknik bersama tim pelatih FitCore.</p>
                    </div>
                    <div class="p-5 space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">04 · Akses Digital</span>
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">QR Pass &amp; Booking</h3>
                        <p class="text-xs text-[#565A66] leading-relaxed">Check-in instan lewat QR digital dan kelola jadwal sesi PT online.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-member-layout>
