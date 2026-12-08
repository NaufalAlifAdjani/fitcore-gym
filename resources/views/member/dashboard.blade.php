<x-member-layout title="Beranda Member - FitCore Athletic" active-nav="beranda">
    <div class="min-h-screen bg-[#F6F6F7] text-[#16151A] py-8 sm:py-10 px-4 sm:px-6 lg:px-8 font-inter">
        <div class="mx-auto max-w-6xl space-y-8">

            <!-- 1. Header Sambutan -->
            <header class="space-y-1.5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#565A66]">Selamat Datang Kembali,</p>
                    <h1 class="font-poppins font-extrabold text-3xl sm:text-4xl text-[#16151A] tracking-tight leading-tight">
                        {{ $user->name }}
                    </h1>
                </div>
                <p class="font-inter text-xs sm:text-sm text-[#565A66] max-w-2xl leading-relaxed">
                    Kelola keanggotaan gym Anda, jadwalkan sesi latihan bersama pelatih FitCore, dan akses kartu QR digital untuk check-in mandiri.
                </p>
            </header>

            <!-- 2. Ringkasan Status Member, Kuota PT & Sesi Terdekat (Sinkron dengan Mobile) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Status Membership -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Status Member</span>
                        <div class="flex items-center gap-2">
                            @if (isset($activeMembership) && $activeMembership)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-[#565A66] border border-[#E5E7EB]">Belum Aktif</span>
                                <a href="{{ route('member.membership.packages') }}" class="text-xs font-bold text-[#FF5722] hover:underline">Pilih Paket</a>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="font-poppins font-extrabold text-xl text-[#16151A] leading-snug">
                            {{ $activeMembership->package->name ?? 'Non-Aktif' }}
                        </div>
                        <p class="mt-1 text-xs {{ isset($activeMembership) && $activeMembership ? 'text-emerald-600 font-medium' : 'text-[#565A66]' }}">
                            @if (isset($activeMembership) && $activeMembership && isset($maxEndDate) && $maxEndDate)
                                Sisa {{ max(0, (int) now('Asia/Jakarta')->startOfDay()->diffInDays(\Carbon\Carbon::parse($maxEndDate)->startOfDay(), false) + 1) }} hari (s/d {{ \Carbon\Carbon::parse($maxEndDate)->translatedFormat('d M Y') }})
                            @elseif (isset($activeMembership) && $activeMembership && $activeMembership->end_date)
                                Sisa {{ max(0, (int) now('Asia/Jakarta')->startOfDay()->diffInDays(\Carbon\Carbon::parse($activeMembership->end_date)->startOfDay(), false) + 1) }} hari
                            @else
                                Silakan pilih paket membership untuk mulai berlatih.
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Sisa Kuota PT -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Sisa Kuota Sesi PT</span>
                        <a href="{{ route('member.pt-packages.index') }}" class="text-xs font-bold text-[#FF5722] hover:underline">Beli Paket PT</a>
                    </div>
                    <div class="mt-3">
                        <div class="font-poppins font-extrabold text-2xl text-[#16151A]">
                            {{ $quota->remaining_sessions ?? 0 }} <span class="text-sm font-semibold text-[#565A66]">Sesi</span>
                        </div>
                        <p class="mt-1 text-xs text-[#565A66]">
                            @if (isset($quota) && $quota && $quota->end_date)
                                Berlaku hingga {{ \Carbon\Carbon::parse($quota->end_date)->translatedFormat('d M Y') }}
                            @else
                                Belum memiliki kuota sesi PT aktif.
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Jadwal Sesi Terdekat -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Jadwal Sesi Terdekat</span>
                        <a href="{{ route('pt-sessions.index') }}" class="text-xs font-bold text-[#FF5722] hover:underline">Lihat Jadwal</a>
                    </div>
                    <div class="mt-3">
                        @if (isset($upcomingSession) && $upcomingSession)
                            <div class="flex items-center justify-between gap-2">
                                <div class="font-poppins font-extrabold text-base text-[#16151A] leading-snug truncate">
                                    {{ $upcomingSession->trainer->name ?? 'Personal Trainer' }}
                                </div>
                                <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $upcomingSession->status === \App\Enums\PtSessionStatus::Confirmed ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $upcomingSession->status === \App\Enums\PtSessionStatus::Confirmed ? 'Terkonfirmasi' : 'Menunggu Konfirmasi' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-[#565A66]">
                                {{ \Carbon\Carbon::parse($upcomingSession->session_date)->translatedFormat('l, d M Y') }} &bull; {{ substr($upcomingSession->start_time, 0, 5) }} - {{ substr($upcomingSession->end_time, 0, 5) }} WIB
                            </p>
                        @else
                            <div class="font-poppins font-bold text-base text-[#16151A]">Belum Ada Sesi Terjadwal</div>
                            <p class="mt-1 text-xs text-[#565A66]">
                                @if (($quota->remaining_sessions ?? 0) > 0)
                                    Gunakan kuota sesi untuk booking jadwal latihan.
                                @else
                                    Jadwalkan sesi setelah memiliki kuota PT aktif.
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 3. Navigasi Aksi Cepat (3 Card Grid) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: Kartu Member Digital -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col justify-between hover:border-[#FF5722]/40 transition space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#FF5722] border border-orange-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </div>
                        <h3 class="font-poppins font-bold text-lg text-[#16151A]">Kartu Member Digital</h3>
                        <p class="text-xs text-[#565A66] leading-relaxed">
                            Tunjukkan QR Code dinamis Anda kepada staf resepsionis untuk akses check-in studio secara cepat.
                        </p>
                    </div>
                    <a href="{{ route('member.card') }}" class="block w-full py-2.5 rounded-full text-center text-xs font-bold bg-[#FF5722] text-white hover:bg-[#E64A19] transition shadow-md shadow-orange-500/20 cursor-pointer">
                        Buka Kartu Digital
                    </a>
                </div>

                <!-- Card 2: Paket Membership -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col justify-between hover:border-[#FF5722]/40 transition space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#FF5722] border border-orange-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="font-poppins font-bold text-lg text-[#16151A]">Paket Membership</h3>
                        <p class="text-xs text-[#565A66] leading-relaxed">
                            Pilih atau perpanjang paket keanggotaan gym Anda sesuai kebutuhan durasi latihan.
                        </p>
                    </div>
                    <a href="{{ route('member.membership.packages') }}" class="block w-full py-2.5 rounded-full text-center text-xs font-bold border-2 border-[#FF5722] text-[#FF5722] hover:bg-[#FF5722] hover:text-white transition shadow-xs cursor-pointer">
                        Lihat Katalog Paket
                    </a>
                </div>

                <!-- Card 3: Personal Trainer -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col justify-between hover:border-[#FF5722]/40 transition space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#FF5722] border border-orange-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-poppins font-bold text-lg text-[#16151A]">Sesi Personal Trainer</h3>
                        <p class="text-xs text-[#565A66] leading-relaxed">
                            Jadwalkan sesi latihan privat 1-on-1 bersama pelatih FitCore sesuai slot yang tersedia.
                        </p>
                    </div>
                    <div class="space-y-2.5">
                        <a href="{{ route('pt-sessions.index') }}" class="block w-full py-2.5 rounded-full text-center text-xs font-bold border-2 border-[#FF5722] text-[#FF5722] hover:bg-[#FF5722] hover:text-white transition shadow-xs cursor-pointer">
                            Jadwal &amp; Sesi PT
                        </a>
                        @if (isset($currentTrainer) && $currentTrainer)
                            <x-whatsapp-contact-button
                                :user="$currentTrainer"
                                label="Hubungi PT"
                                size="full"
                                :message="'Halo ' . $currentTrainer->name . ', saya ' . $user->name . ' dari FitCore Athletic. Saya ingin berkoordinasi mengenai jadwal latihan PT.'"
                            />
                        @endif
                    </div>
                </div>
            </div>

            <!-- 4. Panel Ringkasan Informasi Fasilitas -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E5E7EB] pb-5">
                    <div>
                        <h2 class="font-poppins font-extrabold text-xl text-[#16151A]">Fasilitas &amp; Layanan Studio</h2>
                        <p class="text-xs text-[#565A66] mt-1 leading-relaxed">Informasi fasilitas dan layanan member di FitCore Athletic.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 self-start sm:self-auto">
                        Gym Buka 24 Jam Nonstop
                    </span>
                </div>

                <!-- 4 Poin Fasilitas Faktual -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#FF5722] border border-orange-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-poppins font-bold text-sm text-[#16151A]">Area Beban &amp; Kardio</h4>
                            <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">Free weights, mesin latihan kekuatan, dan zona kardio yang dirawat berkala.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#FF5722] border border-orange-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-poppins font-bold text-sm text-[#16151A]">Loker &amp; Ruang Bilas</h4>
                            <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">Loker harian pribadi, ruang ganti bersih, dan shower air panas setelah berlatih.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#FF5722] border border-orange-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-poppins font-bold text-sm text-[#16151A]">Pendampingan Personal Trainer</h4>
                            <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">Program latihan terukur dan koreksi teknik bersama tim pelatih FitCore.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#FF5722] border border-orange-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-poppins font-bold text-sm text-[#16151A]">QR Pass &amp; Booking Online</h4>
                            <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">Check-in studio instan lewat QR digital serta kelola jadwal sesi PT secara online.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-member-layout>
