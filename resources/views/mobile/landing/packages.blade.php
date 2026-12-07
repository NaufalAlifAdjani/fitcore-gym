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

<x-layouts.mobile-guest title="Katalog Paket - FitCore Mobile" active-tab="packages">

    <div class="px-4 py-5 space-y-5">

        <!-- 1. SECTION ATAS: MEMBERSHIP PRICING CAROUSEL (MOBILE) -->
        <x-membership.pricing-carousel
            :packages="$packages"
            :is-mobile="true"
            title-primary="All You Can Fit with"
            title-highlight="One Membership"
            footnote="*Harga sudah termasuk pajak & akses penuh fasilitas FitCore"
        />

        <!-- 2. SECTION BAWAH: OUR GYM BENEFITS (STATIS: FASILITAS, ALAT GYM, SERTIFIKASI PT) -->
        <x-membership.gym-benefits :is-mobile="true" />

    </div>

</x-layouts.mobile-guest>
