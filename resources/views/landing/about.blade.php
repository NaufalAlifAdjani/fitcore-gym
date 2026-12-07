{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Web Desktop UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Tentang Kami & Informasi Studio Publik
| FILE         : resources/views/landing/about.blade.php
| LAYOUT       : layouts/public.blade.php
| AKSES ROUTE  : /about
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

@php
    $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
@endphp

<x-layouts.public title="Tentang Kami - FitCore Athletic" active-tab="about">

    <div class="py-12 sm:py-16 bg-[#F6F6F7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- 1. PROFIL STUDIO, VISI & MISI (EDITORIAL LAYOUT) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-3">
                        <h1 class="font-poppins font-extrabold text-3xl sm:text-4xl lg:text-[42px] text-[#16151A] tracking-tight leading-[1.15]">
                            Studio Latihan Kekuatan &amp; Pendampingan PT di SCBD
                        </h1>
                        <p class="text-sm sm:text-base text-[#565A66] leading-relaxed">
                            {{ $studioName }} menyediakan akses studio 24 jam dengan sistem presensi QR digital, pilihan paket membership fleksibel, serta sesi latihan privat terjadwal bersama Personal Trainer.
                        </p>
                    </div>

                    <div class="space-y-4 pt-2 border-t border-[#E5E7EB]">
                        <div class="pl-4 border-l-2 border-[#FF5722]">
                            <h2 class="font-poppins font-bold text-base text-[#16151A]">Visi Kami</h2>
                            <p class="mt-1 text-xs sm:text-sm text-[#565A66] leading-relaxed">
                                Menghadirkan pengalaman gym yang tertib, transparan, dan terukur — mulai dari pendaftaran keanggotaan hingga jadwal latihan harian.
                            </p>
                        </div>

                        <div class="pl-4 border-l-2 border-[#E5E7EB]">
                            <h2 class="font-poppins font-bold text-base text-[#16151A]">Misi Kami</h2>
                            <p class="mt-1 text-xs sm:text-sm text-[#565A66] leading-relaxed">
                                Menyediakan fasilitas latihan yang terawat selama 24 jam penuh serta alur booking sesi Personal Trainer yang jelas dan mudah diakses dari web maupun mobile.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-4">
                    <div class="aspect-[16/10] rounded-2xl overflow-hidden border border-[#E5E7EB] bg-white shadow-xs">
                        <img
                            src="{{ asset('images/membership-card/background.jpg') }}"
                            alt="Area Latihan {{ $studioName }}"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                            <div class="font-poppins font-extrabold text-xl text-[#16151A]">{{ $membershipPackagesCount }}</div>
                            <div class="text-xs text-[#565A66] mt-0.5">Paket Membership</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                            <div class="font-poppins font-extrabold text-xl text-[#FF5722]">{{ $ptPackagesCount }}</div>
                            <div class="text-xs text-[#565A66] mt-0.5">Paket Sesi PT</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                            <div class="font-poppins font-extrabold text-xl text-[#16151A]">{{ $trainersCount }}</div>
                            <div class="text-xs text-[#565A66] mt-0.5">Personal Trainer</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. FASILITAS & KETENTUAN OPERASIONAL AKTUAL -->
            <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6 sm:p-8 shadow-xs">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                    <!-- Kiri: Area & Fasilitas Studio -->
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-bold text-[#FF5722] uppercase tracking-wider">Fasilitas &amp; Ekosistem</p>
                            <h2 class="font-poppins font-extrabold text-2xl sm:text-3xl tracking-tight text-[#16151A] mt-1">Yang Tersedia di Studio</h2>
                        </div>

                        <ul class="divide-y divide-[#E5E7EB] text-sm text-[#16151A]">
                            <li class="py-3 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold">Area Free Weights &amp; Mesin Beban</p>
                                    <p class="text-xs text-[#565A66] mt-0.5">Barbell, dumbbell, power rack, dan mesin beban terkalibrasi untuk latihan kekuatan.</p>
                                </div>
                            </li>
                            <li class="py-3 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold">Zona Kardio &amp; Functional</p>
                                    <p class="text-xs text-[#565A66] mt-0.5">Treadmill, sepeda statis, dan ruang latihan fungsional.</p>
                                </div>
                            </li>
                            <li class="py-3 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold">Loker &amp; Kamar Mandi</p>
                                    <p class="text-xs text-[#565A66] mt-0.5">Loker harian, ruang ganti bersih, dan shower air panas setelah selesai latihan.</p>
                                </div>
                            </li>
                            <li class="py-3 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold">Kartu Member QR &amp; Portal Web/Mobile</p>
                                    <p class="text-xs text-[#565A66] mt-0.5">Check-in langsung lewat QR dinamis, pantau masa aktif, dan booking jadwal PT online.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Kanan: Spesifikasi & Aturan Operasional (Dari Setting Sistem) -->
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-bold text-[#FF5722] uppercase tracking-wider">Aturan &amp; Jam Layanan</p>
                            <h2 class="font-poppins font-extrabold text-2xl sm:text-3xl tracking-tight text-[#16151A] mt-1">Operasional Studio</h2>
                        </div>

                        <dl class="divide-y divide-[#E5E7EB] text-xs sm:text-sm bg-[#F6F6F7] rounded-2xl border border-[#E5E7EB] px-5">
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <dt class="text-[#565A66]">Akses Member Gym</dt>
                                <dd class="font-bold text-emerald-600 text-right">24 Jam Nonstop (24/7)</dd>
                            </div>
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <dt class="text-[#565A66]">Jam Layanan Sesi PT</dt>
                                <dd class="font-bold text-[#16151A] text-right">06:00 – 22:00 WIB</dd>
                            </div>
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <dt class="text-[#565A66]">Hari Libur Nasional</dt>
                                <dd class="font-bold text-emerald-600 text-right">Tetap Buka 24 Jam</dd>
                            </div>
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <dt class="text-[#565A66]">Durasi per Sesi PT</dt>
                                <dd class="font-bold text-[#16151A] text-right">{{ $sessionDuration }} Menit</dd>
                            </div>
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <dt class="text-[#565A66]">Minimal Booking Sesi PT</dt>
                                <dd class="font-bold text-[#16151A] text-right">{{ $minNoticeHours }} Jam Sebelum Sesi</dd>
                            </div>
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <dt class="text-[#565A66]">Batas Reschedule / Batal PT</dt>
                                <dd class="font-bold text-[#16151A] text-right">{{ $changeDeadlineHours }} Jam Sebelum Sesi</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- 3. LOKASI & KONTAK STUDIO -->
            <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6 sm:p-8 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-xl">
                    <p class="text-xs font-bold text-[#FF5722] uppercase tracking-wider">Lokasi &amp; Bantuan</p>
                    <h3 class="font-poppins font-extrabold text-xl sm:text-2xl text-[#16151A]">Kunjungi Studio FitCore SCBD</h3>
                    <p class="text-xs sm:text-sm text-[#565A66]">{{ $studioAddress }}</p>
                    <p class="text-xs text-[#565A66]">
                        WhatsApp: <span class="font-semibold text-[#16151A]">{{ $studioPhone }}</span>
                        &bull;
                        Email: <span class="font-semibold text-[#16151A]">{{ $studioEmail }}</span>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer"
                       class="px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
                        Hubungi WhatsApp
                    </a>
                    <a href="{{ route('landing.packages') }}"
                       class="px-6 py-2.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-xs transition">
                        Lihat Paket Membership
                    </a>
                </div>
            </div>

        </div>
    </div>

</x-layouts.public>
