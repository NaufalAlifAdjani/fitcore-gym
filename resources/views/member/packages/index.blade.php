<x-member-layout title="Pilih Paket Keanggotaan - FitCore Athletic" active-nav="packages">
    <!-- 1. SECTION ATAS: MEMBERSHIP PRICING CAROUSEL -->
    <x-membership.pricing-carousel
        :packages="$packages"
        :current-active="$currentActive"
        title-primary="All You Can Fit with"
        title-highlight="One Membership"
        footnote="*Harga sudah termasuk pajak & akses penuh seluruh fasilitas FitCore"
    >
        @if (session('success'))
            <x-alert type="success" class="max-w-3xl mx-auto">
                {{ session('success') }}
            </x-alert>
        @endif

        @if (session('error'))
            <x-alert type="danger" class="max-w-3xl mx-auto">
                {{ session('error') }}
            </x-alert>
        @endif
    </x-membership.pricing-carousel>

    <!-- 2. SECTION BAWAH: OUR GYM BENEFITS (STATIS: FASILITAS, ALAT GYM, SERTIFIKASI PT) -->
    <x-membership.gym-benefits />
</x-member-layout>
