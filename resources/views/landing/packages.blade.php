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

<x-layouts.public title="Katalog Paket Membership - FitCore Athletic" active-tab="packages">

    <!-- 1. SECTION ATAS: MEMBERSHIP PRICING CAROUSEL -->
    <x-membership.pricing-carousel
        :packages="$packages"
        title-primary="All You Can Fit with"
        title-highlight="One Membership"
        footnote="*Harga sudah termasuk pajak & akses penuh seluruh fasilitas FitCore"
    />

    <!-- 2. SECTION BAWAH: OUR GYM BENEFITS (STATIS: FASILITAS, ALAT GYM, SERTIFIKASI PT) -->
    <x-membership.gym-benefits />

</x-layouts.public>
