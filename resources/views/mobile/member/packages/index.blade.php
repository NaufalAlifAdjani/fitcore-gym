{{--
ROLE: MEMBER
MODUL: Katalog Paket Membership Mobile
VIEW: mobile.member.packages.index
TEMA: FitCore Light + Dark Hero Accent (#16151A, #F6F6F7, #FF5722)
--}}

<x-layouts.mobile-app title="Pilih Paket Keanggotaan - FitCore Athletic" active-tab="packages">
    <div class="space-y-4">

        <!-- Tab Switcher (Paket Gym vs Sesi PT) -->
        <div class="grid grid-cols-2 p-1 bg-white border border-[#E5E7EB] rounded-2xl shadow-xs">
            <a href="{{ route('mobile.member.packages') }}" class="flex items-center justify-center py-2.5 px-2 text-center text-xs font-bold leading-tight rounded-xl bg-[#FF5722] text-white shadow-sm shadow-[#FF5722]/25 transition">
                Paket Gym
            </a>
            <a href="{{ route('mobile.member.pt-packages.index') }}" class="flex items-center justify-center py-2.5 px-2 text-center text-xs font-bold leading-tight rounded-xl text-[#565A66] hover:text-[#FF5722] transition">
                Sesi PT
            </a>
        </div>

        <!-- Alert Notifikasi -->
        @if (session('success'))
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs text-emerald-800 flex items-start gap-2.5 shadow-xs">
                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-800 flex items-start gap-2.5 shadow-xs">
                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- 1. SECTION ATAS: MEMBERSHIP PRICING CAROUSEL (MOBILE) -->
        <x-membership.pricing-carousel
            :packages="$packages"
            :current-active="$currentActive ?? null"
            :is-mobile="true"
            heading-tag="h1"
            title-primary="Pilihan Paket"
            title-highlight="Membership FitCore"
            footnote="*Masa aktif dimulai sejak pembayaran terverifikasi oleh admin. Tidak ada biaya tersembunyi di luar harga paket."
        />

        <!-- 2. SECTION BAWAH: OUR GYM BENEFITS (STATIS: FASILITAS, ALAT GYM, SERTIFIKASI PT) -->
        <x-membership.gym-benefits :is-mobile="true" />

        <!-- 3. Bantuan & CS Front Desk -->
        @php
            $studioPhone = (string) \App\Models\Setting::get('gym_phone', '+62 811-9988-771');
            $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
            if (str_starts_with($waDigits, '0')) {
                $waDigits = '62'.substr($waDigits, 1);
            }
        @endphp
        <div class="p-4 bg-white border border-[#E5E7EB] rounded-2xl flex items-center justify-between shadow-[0_4px_12px_rgba(0,0,0,0.04)]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-[#16151A] font-poppins">Butuh Bantuan?</h4>
                    <p class="text-[10px] text-[#565A66]">Hubungi Customer Service FitCore</p>
                </div>
            </div>
            <a href="https://wa.me/{{ $waDigits }}?text=Halo%20FitCore%2C%20saya%20ingin%20tanya%20mengenai%20paket%20membership"
               target="_blank"
               rel="noopener noreferrer"
               class="px-3 py-1.5 rounded-full text-[10px] font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition shadow-xs">
                WhatsApp
            </a>
        </div>

    </div>
</x-layouts.mobile-app>
