{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Web Desktop UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Landing Page Publik
| FILE         : resources/views/landing/index.blade.php
| LAYOUT       : layouts/public.blade.php
| AKSES ROUTE  : /
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

<x-layouts.public title="FitCore Athletic - Pusat Kebugaran & Pelatihan Performa Tinggi" active-tab="home">

    <!-- 1. HERO SECTION -->
    <section class="relative bg-white text-[#16151A] py-16 lg:py-24 border-b border-[#E5E7EB]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Kolom Kiri: Teks & CTA -->
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="font-poppins font-black text-4xl sm:text-5xl lg:text-6xl tracking-tight leading-[1.1] text-[#16151A]">
                        TRANSFORMASI TOTAL <br>
                        <span class="text-[#FF5722]">KEKUATAN &amp; PERFORMA</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#565A66] max-w-xl font-normal leading-relaxed">
                        Latihan terstruktur dengan peralatan kekuatan terkalibrasi, pelatih bersertifikasi CSCS &amp; NASM, serta sistem check-in QR dan booking sesi PT digital 24/7.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('landing.packages') }}" class="px-8 py-3.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-sm font-bold shadow-md shadow-orange-500/20 transition hover:-translate-y-0.5 active:translate-y-0">
                            Pilih Paket Membership
                        </a>
                        <a href="{{ route('landing.trainers') }}" class="px-7 py-3.5 rounded-full bg-white hover:bg-[#F6F6F7] border border-[#E5E7EB] text-[#16151A] hover:border-[#FF5722] hover:text-[#FF5722] text-sm font-bold shadow-xs transition">
                            Lihat Pelatih Kami
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Studio Visual Card (Tanpa Fake Telemetry) -->
                <div class="lg:col-span-5">
                    <div class="bg-[#F6F6F7] p-4 rounded-3xl border border-[#E5E7EB] shadow-[0_12px_32px_rgba(0,0,0,0.06)] space-y-4">
                        <div class="relative aspect-[16/10] rounded-2xl overflow-hidden bg-[#F6F6F7]">
                            <img
                                src="{{ asset('images/membership-card/background.jpg') }}"
                                alt="Arena Latihan FitCore SCBD"
                                class="w-full h-full object-cover opacity-90"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-[#16151A]/85 via-[#16151A]/20 to-transparent"></div>
                            <div class="absolute top-3.5 right-3.5">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500 text-white text-[11px] font-bold shadow-sm">
                                    Buka 24 Jam Nonstop
                                </span>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-orange-300">STUDIO UTAMA</span>
                                <h3 class="text-xl font-poppins font-black leading-tight mt-0.5">FitCore SCBD Arena</h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white p-4 rounded-2xl border border-[#E5E7EB]">
                                <span class="text-xl font-poppins font-black text-[#16151A]">{{ $totalTrainers ?? $trainers->count() }} Coach</span>
                                <p class="text-xs text-[#565A66] mt-1">Personal Trainer Aktif</p>
                            </div>
                            <div class="bg-white p-4 rounded-2xl border border-[#E5E7EB]">
                                <span class="text-xl font-poppins font-black text-[#FF5722]">06:00 – 22:00</span>
                                <p class="text-xs text-[#565A66] mt-1">Jam Sesi PT (WIB)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. KEY METRICS STRIP (DATA AKTUAL & FAKTUAL STUDIO) -->
    <section class="bg-[#F6F6F7] border-b border-[#E5E7EB] py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-[#E5E7EB]">
                <div class="pt-4 md:pt-0">
                    <span class="font-poppins font-black text-3xl sm:text-4xl text-[#16151A] tracking-tight">24 / 7</span>
                    <p class="text-xs sm:text-sm font-semibold text-[#565A66] mt-1">Akses Studio Nonstop</p>
                </div>
                <div class="pt-4 md:pt-0">
                    <span class="font-poppins font-black text-3xl sm:text-4xl text-[#FF5722] tracking-tight">{{ $totalTrainers ?? $trainers->count() }}</span>
                    <p class="text-xs sm:text-sm font-semibold text-[#565A66] mt-1">Personal Trainer Aktif</p>
                </div>
                <div class="pt-4 md:pt-0">
                    <span class="font-poppins font-black text-3xl sm:text-4xl text-[#16151A] tracking-tight">{{ ($totalMembershipPackages ?? $packages->count()) + ($totalPtPackages ?? 0) }}</span>
                    <p class="text-xs sm:text-sm font-semibold text-[#565A66] mt-1">Pilihan Paket Gym &amp; PT</p>
                </div>
                <div class="pt-4 md:pt-0">
                    <span class="font-poppins font-black text-3xl sm:text-4xl text-[#16151A] tracking-tight">QR Pass</span>
                    <p class="text-xs sm:text-sm font-semibold text-[#565A66] mt-1">Check-in &amp; Booking Digital</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. KEUNGGULAN FITCORE GYM (GYM FEATURES) -->
    <section class="py-20 bg-[#F6F6F7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold text-[#FF5722] uppercase tracking-widest">KENAPA MEMILIH FITCORE</span>
                <h2 class="font-poppins font-extrabold text-3xl sm:text-4xl text-[#16151A] mt-2">
                    Standar Baru Pusat Kebugaran Atletik
                </h2>
                <p class="text-[#565A66] text-sm sm:text-base mt-3 leading-relaxed">
                    Kami memadukan fasilitas elit, sains pelatihan modern, dan ekosistem digital untuk menjamin hasil optimal bagi setiap member.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] hover:border-[#FF5722]/50 transition duration-200">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <h3 class="font-poppins font-bold text-lg text-[#16151A]">Peralatan Standar Dunia</h3>
                    <p class="text-xs text-[#565A66] mt-2 leading-relaxed">
                        Hammer Strength, Eleiko bar &amp; plates, dan Technogym Pure Strength yang dikalibrasi presisi untuk latihan beban maksimal.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] hover:border-[#FF5722]/50 transition duration-200">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <h3 class="font-poppins font-bold text-lg text-[#16151A]">Trainer Berlisensi</h3>
                    <p class="text-xs text-[#565A66] mt-2 leading-relaxed">
                        Seluruh pelatih kami mengantongi sertifikasi internasional (NASM, CSCS, ACE) dengan program periodisasi terukur.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] hover:border-[#FF5722]/50 transition duration-200">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <h3 class="font-poppins font-bold text-lg text-[#16151A]">Recovery &amp; Sauna</h3>
                    <p class="text-xs text-[#565A66] mt-2 leading-relaxed">
                        Fasilitas pemulihan lengkap: sauna inframerah, ice bath plunge, serta kamar mandi air panas standar bintang lima.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] hover:border-[#FF5722]/50 transition duration-200">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    </div>
                    <h3 class="font-poppins font-bold text-lg text-[#16151A]">Aplikasi Digital Terpadu</h3>
                    <p class="text-xs text-[#565A66] mt-2 leading-relaxed">
                        Check-in instan dengan QR digital, booking jadwal sesi PT langsung dari smartphone, serta riwayat latihan transparan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. FEATURED PACKAGES PREVIEW -->
    <section class="bg-white border-t border-[#E5E7EB]">
        <x-membership.pricing-carousel :packages="$packages" />
        <div class="py-8 bg-white text-center border-b border-[#E5E7EB]">
            <a href="{{ route('landing.packages') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#F6F6F7] hover:bg-[#FF5722] border border-[#E5E7EB] hover:border-[#FF5722] px-6 py-2.5 text-xs sm:text-sm font-bold text-[#16151A] hover:text-white shadow-xs transition">
                Lihat Seluruh Paket &amp; Gym Benefits
            </a>
        </div>
    </section>

    <!-- 5. FEATURED TRAINERS PREVIEW -->
    <section class="py-20 bg-[#F6F6F7] border-t border-[#E5E7EB]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold text-[#FF5722] uppercase tracking-widest">PELATIH BERLISENSI</span>
                    <h2 class="font-poppins font-extrabold text-3xl sm:text-4xl text-[#16151A] mt-2">
                        Bimbingan Profesional dari Para Ahli
                    </h2>
                </div>
                <div class="mt-4 md:mt-0 flex items-center gap-4">
                    <a href="{{ route('landing.pt-pricing') }}" class="text-sm font-bold text-[#565A66] hover:text-[#FF5722] transition">
                        Harga Sesi PT
                    </a>
                    <a href="{{ route('landing.trainers') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#FF5722] hover:text-[#E64A19] transition">
                        Lihat Seluruh Pelatih
                    </a>
                </div>
            </div>

            <x-trainer.carousel :trainers="$trainers" />
        </div>
    </section>

    <!-- 6. FAQ ACCORDION -->
    <section class="py-20 bg-white border-t border-[#E5E7EB]" x-data="{ activeAccordion: 1 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-bold text-[#FF5722] uppercase tracking-widest">TANYA JAWAB UMUM</span>
                <h2 class="font-poppins font-extrabold text-3xl text-[#16151A] mt-2">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="text-xs sm:text-sm text-[#565A66] mt-2">Segala informasi penting sebelum Anda memulai langkah pertama di FitCore.</p>
            </div>

            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] overflow-hidden transition">
                    <button type="button" @click="activeAccordion = activeAccordion === 1 ? null : 1" class="w-full px-6 py-4.5 text-left flex items-center justify-between font-poppins font-bold text-sm text-[#16151A]">
                        <span>Apakah ada biaya pendaftaran awal (joining fee)?</span>
                        <svg class="w-4 h-4 text-[#FF5722] transition-transform duration-200" :class="activeAccordion === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="activeAccordion === 1" class="px-6 pb-5 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/60 pt-3">
                        Tidak ada biaya tersembunyi. Seluruh harga paket yang tertera di FitCore sudah termasuk biaya registrasi akun dan akses penuh ke fasilitas sesuai tingkatan paket yang Anda pilih.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] overflow-hidden transition">
                    <button type="button" @click="activeAccordion = activeAccordion === 2 ? null : 2" class="w-full px-6 py-4.5 text-left flex items-center justify-between font-poppins font-bold text-sm text-[#16151A]">
                        <span>Bagaimana alur pemesanan sesi Personal Trainer (PT)?</span>
                        <svg class="w-4 h-4 text-[#FF5722] transition-transform duration-200" :class="activeAccordion === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="activeAccordion === 2" class="px-6 pb-5 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/60 pt-3">
                        Setelah bergabung menjadi member dan memiliki kuota sesi PT, Anda dapat memilih pelatih di katalog, menentukan jam slot latihan yang tersedia, dan mengajukan booking secara instan melalui aplikasi atau website FitCore.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] overflow-hidden transition">
                    <button type="button" @click="activeAccordion = activeAccordion === 3 ? null : 3" class="w-full px-6 py-4.5 text-left flex items-center justify-between font-poppins font-bold text-sm text-[#16151A]">
                        <span>Apakah fasilitas loker dan shower sudah termasuk dalam membership?</span>
                        <svg class="w-4 h-4 text-[#FF5722] transition-transform duration-200" :class="activeAccordion === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="activeAccordion === 3" class="px-6 pb-5 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/60 pt-3">
                        Ya, seluruh member aktif berhak menggunakan fasilitas loker harian gratis, kamar mandi dengan shower air panas bertekanan tinggi, handuk bersih, serta akses sauna pemulihan setelah berolahraga.
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] overflow-hidden transition">
                    <button type="button" @click="activeAccordion = activeAccordion === 4 ? null : 4" class="w-full px-6 py-4.5 text-left flex items-center justify-between font-poppins font-bold text-sm text-[#16151A]">
                        <span>Apakah pemula yang belum pernah gym sebelumnya bisa bergabung?</span>
                        <svg class="w-4 h-4 text-[#FF5722] transition-transform duration-200" :class="activeAccordion === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="activeAccordion === 4" class="px-6 pb-5 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/60 pt-3">
                        Tentu saja! FitCore sangat menyambut siapapun dari berbagai level kebugaran. Tim instruktur kami siap memandu teknik dasar angkat beban yang aman dan menyusun program yang sesuai dengan tujuan fisik Anda.
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] overflow-hidden transition">
                    <button type="button" @click="activeAccordion = activeAccordion === 5 ? null : 5" class="w-full px-6 py-4.5 text-left flex items-center justify-between font-poppins font-bold text-sm text-[#16151A]">
                        <span>Metode pembayaran apa saja yang diterima?</span>
                        <svg class="w-4 h-4 text-[#FF5722] transition-transform duration-200" :class="activeAccordion === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="activeAccordion === 5" class="px-6 pb-5 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/60 pt-3">
                        Kami menerima pembayaran transfer bank melalui Bank Mandiri, BCA, BNI, dan BRI, serta pembayaran instan melalui QRIS nasional dengan verifikasi bukti transfer yang cepat dan aman.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. BOTTOM CALL TO ACTION BANNER -->
    <section class="py-16 bg-gradient-to-r from-orange-50/70 via-amber-50/40 to-orange-50/70 border-t border-[#E5E7EB] text-[#16151A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-block px-4 py-1 rounded-full bg-white text-[#FF5722] text-xs font-black uppercase tracking-widest border border-orange-200 shadow-xs">
                MULAI HARI INI
            </span>
            <h2 class="font-poppins font-black text-3xl sm:text-5xl tracking-tight text-[#16151A] max-w-2xl mx-auto">
                Siap Mengubah Batasan Diri Anda?
            </h2>
            <p class="text-[#565A66] text-sm sm:text-base max-w-xl mx-auto font-normal">
                Bergabunglah bersama ribuan member lain yang telah membuktikan transformasi kekuatan nyata di FitCore Athletic.
            </p>
            <div class="pt-4 flex items-center justify-center gap-4">
                <a href="{{ route('landing.packages') }}" class="px-8 py-3.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-sm font-bold shadow-lg shadow-orange-500/25 transition transform hover:-translate-y-0.5">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </section>

</x-layouts.public>

