{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Mobile Tentang Kami & Informasi Studio Publik
| FILE         : resources/views/mobile/landing/about.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php
| AKSES ROUTE  : /m/about
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

@php
    $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
@endphp

<x-layouts.mobile-guest title="Tentang Kami - FitCore Mobile" active-tab="about">

    <div class="px-4 py-5 space-y-5">

        <!-- 1. Header & Foto Studio Bersih -->
        <div class="space-y-3">
            <div class="space-y-1">
                <h1 class="font-poppins font-extrabold text-2xl tracking-tight text-[#16151A]">Tentang FitCore</h1>
                <p class="text-xs text-[#565A66] leading-relaxed">
                    Studio latihan kekuatan di SCBD dengan akses 24/7, presensi QR Pass, dan booking sesi Personal Trainer digital.
                </p>
            </div>

            <div class="aspect-[16/9] rounded-2xl overflow-hidden border border-[#E5E7EB] bg-white">
                <img
                    src="{{ asset('images/membership-card/background.jpg') }}"
                    alt="Studio {{ $studioName }}"
                    class="w-full h-full object-cover"
                >
            </div>

            <div class="grid grid-cols-3 gap-2.5 text-center">
                <div class="bg-white rounded-xl p-3 border border-[#E5E7EB]">
                    <div class="font-poppins font-extrabold text-base text-[#16151A]">{{ $membershipPackagesCount }}</div>
                    <div class="text-[10px] text-[#565A66]">Paket Gym</div>
                </div>
                <div class="bg-white rounded-xl p-3 border border-[#E5E7EB]">
                    <div class="font-poppins font-extrabold text-base text-[#FF5722]">{{ $ptPackagesCount }}</div>
                    <div class="text-[10px] text-[#565A66]">Paket PT</div>
                </div>
                <div class="bg-white rounded-xl p-3 border border-[#E5E7EB]">
                    <div class="font-poppins font-extrabold text-base text-[#16151A]">{{ $trainersCount }}</div>
                    <div class="text-[10px] text-[#565A66]">Pelatih</div>
                </div>
            </div>
        </div>

        <!-- 2. Visi & Misi -->
        <div class="bg-white rounded-2xl p-5 border border-[#E5E7EB] space-y-4">
            <div class="pl-3 border-l-2 border-[#FF5722]">
                <h2 class="font-poppins font-bold text-sm text-[#16151A]">Visi Kami</h2>
                <p class="text-xs text-[#565A66] mt-1 leading-relaxed">
                    Menghadirkan pengalaman gym yang tertib, transparan, dan terukur — dari pendaftaran hingga jadwal latihan harian.
                </p>
            </div>

            <div class="pl-3 border-l-2 border-[#E5E7EB]">
                <h2 class="font-poppins font-bold text-sm text-[#16151A]">Misi Kami</h2>
                <p class="text-xs text-[#565A66] mt-1 leading-relaxed">
                    Menyediakan studio 24 jam yang terawat serta sistem booking sesi Personal Trainer yang praktis dari web maupun mobile.
                </p>
            </div>
        </div>

        <!-- 3. Fasilitas Studio -->
        <div class="bg-white rounded-2xl p-5 border border-[#E5E7EB] space-y-3">
            <h2 class="font-poppins font-bold text-sm text-[#16151A] uppercase tracking-wider">Fasilitas &amp; Layanan</h2>
            <ul class="divide-y divide-[#E5E7EB] text-xs text-[#16151A]">
                <li class="py-2.5">
                    <span class="font-semibold block">Free Weights &amp; Mesin Beban</span>
                    <span class="text-[#565A66]">Barbell, dumbbell, power rack, dan mesin latihan kekuatan.</span>
                </li>
                <li class="py-2.5">
                    <span class="font-semibold block">Zona Kardio &amp; Functional</span>
                    <span class="text-[#565A66]">Treadmill, sepeda statis, dan area latihan fungsional.</span>
                </li>
                <li class="py-2.5">
                    <span class="font-semibold block">Loker &amp; Kamar Mandi</span>
                    <span class="text-[#565A66]">Loker harian, ruang ganti, dan shower air panas setelah selesai berlatih.</span>
                </li>
                <li class="py-2.5">
                    <span class="font-semibold block">QR Pass &amp; Booking PT Digital</span>
                    <span class="text-[#565A66]">Presensi QR instan dan atur jadwal sesi PT langsung dari ponsel.</span>
                </li>
            </ul>
        </div>

        <!-- 4. Operasional & Lokasi SCBD -->
        <div class="bg-white rounded-2xl p-5 border border-[#E5E7EB] space-y-3">
            <h3 class="font-poppins font-bold text-sm text-[#16151A] uppercase tracking-wider">Operasional Studio SCBD</h3>
            <dl class="divide-y divide-[#E5E7EB] text-xs">
                <div class="py-2 flex items-center justify-between">
                    <dt class="text-[#565A66]">Akses Member Gym</dt>
                    <dd class="font-bold text-emerald-600">24 Jam Nonstop (24/7)</dd>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <dt class="text-[#565A66]">Sesi Personal Trainer</dt>
                    <dd class="font-bold text-[#16151A]">06:00 – 22:00 WIB</dd>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <dt class="text-[#565A66]">Hari Libur Nasional</dt>
                    <dd class="font-bold text-emerald-600">Tetap Buka 24 Jam</dd>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <dt class="text-[#565A66]">Durasi / Sesi PT</dt>
                    <dd class="font-bold text-[#16151A]">{{ $sessionDuration }} Menit</dd>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <dt class="text-[#565A66]">Minimal Booking PT</dt>
                    <dd class="font-bold text-[#16151A]">{{ $minNoticeHours }} Jam Sebelum Sesi</dd>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <dt class="text-[#565A66]">Batas Reschedule / Batal</dt>
                    <dd class="font-bold text-[#16151A]">{{ $changeDeadlineHours }} Jam Sebelum Sesi</dd>
                </div>
            </dl>

            <div class="pt-2 border-t border-[#E5E7EB] text-[11px] text-[#565A66] space-y-1">
                <p><strong>Alamat:</strong> {{ $studioAddress }}</p>
                <p><strong>WhatsApp:</strong> {{ $studioPhone }}</p>
                <p><strong>Email:</strong> {{ $studioEmail }}</p>
            </div>
        </div>

        <!-- 5. Tombol CTA -->
        <div class="grid grid-cols-2 gap-2.5 pt-1">
            <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer"
               class="py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold text-center shadow-xs transition">
                WhatsApp Studio
            </a>
            <a href="{{ route('mobile.landing.packages') }}"
               class="py-3 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold text-center shadow-xs transition">
                Lihat Paket
            </a>
        </div>

    </div>

</x-layouts.mobile-guest>
