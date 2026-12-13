{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Mobile Katalog Paket Membership Publik
| FILE         : resources/views/mobile/landing/packages.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php
| AKSES ROUTE  : /m/packages-info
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

<x-layouts.mobile-guest title="Katalog Paket - FitCore Mobile" active-tab="packages">

    <div class="px-4 py-5 space-y-5">

        <!-- 1. SECTION ATAS: MEMBERSHIP PRICING CAROUSEL (MOBILE) -->
        <x-membership.pricing-carousel
            :packages="$packages"
            :is-mobile="true"
            heading-tag="h1"
            title-primary="Pilihan Paket"
            title-highlight="Membership FitCore"
            footnote="*Masa aktif dimulai sejak pembayaran terverifikasi oleh admin."
        />

        <!-- 2. SECTION BAWAH: FASILITAS & KEUNGGULAN STUDIO -->
        <x-membership.gym-benefits :is-mobile="true" />

        <!-- 3. BANNER NAVIGASI LANJUTAN KE SESI PT & WHATSAPP -->
        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] space-y-3">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#16151A] block">Butuh Pendampingan Personal Trainer?</span>
                <p class="text-[11px] text-[#565A66] leading-relaxed">
                    Cek pilihan paket sesi privat 1-on-1 bersama pelatih FitCore atau hubungi admin studio via WhatsApp.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ route('mobile.landing.pt-pricing') }}" class="text-xs font-bold text-[#FF5722]">
                    Lihat Harga Sesi PT &rarr;
                </a>
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" class="px-3.5 py-1.5 rounded-full bg-emerald-600 text-white text-[11px] font-bold">
                    WhatsApp Studio
                </a>
            </div>
        </div>

    </div>

</x-layouts.mobile-guest>
