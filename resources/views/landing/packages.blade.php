{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Web Desktop UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Katalog Paket Membership Publik
| FILE         : resources/views/landing/packages.blade.php
| LAYOUT       : layouts/public.blade.php
| AKSES ROUTE  : /packages
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

@php
    $studioPhone = \App\Models\Setting::get('gym_phone', '+62 811-9988-771');
    $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
@endphp

<x-layouts.public title="Katalog Paket Membership - FitCore Athletic" active-tab="packages">

    <!-- 1. SECTION ATAS: MEMBERSHIP PRICING CAROUSEL -->
    <x-membership.pricing-carousel
        :packages="$packages"
        heading-tag="h1"
        title-primary="Pilihan Paket"
        title-highlight="Membership FitCore"
        footnote="*Masa aktif dimulai sejak pembayaran terverifikasi oleh admin. Tidak ada biaya tersembunyi di luar harga paket."
    />

    <!-- 2. SECTION BAWAH: FASILITAS & KEUNGGULAN STUDIO -->
    <x-membership.gym-benefits />

    <!-- 3. BANNER NAVIGASI LANJUTAN KE SESI PT & WHATSAPP -->
    <section class="bg-[#F6F6F7] pb-14 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-6xl bg-white rounded-2xl p-6 sm:p-8 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-1">
                <h3 class="font-poppins font-extrabold text-lg sm:text-xl text-[#16151A]">Ingin Tambah Pendampingan Personal Trainer?</h3>
                <p class="text-xs sm:text-sm text-[#565A66]">
                    Member aktif dapat menambahkan paket sesi privat 1-on-1 bersama tim pelatih FitCore sesuai kebutuhan latihan.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('landing.pt-pricing') }}" class="px-5 py-2.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold transition shadow-xs">
                    Lihat Harga Sesi PT
                </a>
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" class="px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </section>

</x-layouts.public>
