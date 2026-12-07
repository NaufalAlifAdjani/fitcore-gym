<div class="relative overflow-hidden p-8 sm:p-12 lg:p-16 flex flex-col justify-between min-h-full border-b lg:border-b-0 lg:border-r border-[#E5E7EB]"
     style="background: linear-gradient(145deg, #FFFDFB 0%, #FFF5EE 52%, #FFE9DB 100%);">

    <!-- Konten Teks Headline Dinamis -->
    <div class="relative z-10 max-w-xl">
        @if(request()->routeIs('admin.login'))
            <!-- Headline Khusus Admin -->
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-orange-200 text-[11px] font-bold uppercase tracking-wider text-[#FF5722] mb-4">
                Portal Administrator
            </span>
            <h1 class="font-poppins text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#16151A] leading-[1.15] tracking-tight">
                Sistem Kontrol<br>
                &amp; Manajemen<br>
                Operasional
            </h1>
            <p class="mt-5 text-[#565A66] text-sm sm:text-base leading-relaxed max-w-md font-normal">
                Panel resmi administrator FITCORE GYM untuk pengelolaan keanggotaan, verifikasi pembayaran, penjadwalan trainer, dan laporan operasional studio.
            </p>
        @else
            <!-- Headline Default Member/Trainer -->
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-orange-200 text-[11px] font-bold uppercase tracking-wider text-[#FF5722] mb-4">
                FitCore Athletic SCBD
            </span>
            <h1 class="font-poppins text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#16151A] leading-[1.15] tracking-tight">
                Akses Studio<br>
                &amp; Sesi Latihan<br>
                Terjadwal
            </h1>
            <p class="mt-5 text-[#565A66] text-sm sm:text-base leading-relaxed max-w-md font-normal">
                Akses studio 24/7 dengan check-in QR Pass digital, booking sesi Personal Trainer, dan riwayat latihan terpadu dalam satu akun.
            </p>
        @endif
    </div>

    <!-- Stats Cards Row Dinamis -->
    <div class="relative z-10 grid grid-cols-3 gap-3 sm:gap-4 max-w-lg mt-12 pt-8">
        @if(request()->routeIs('admin.login'))
            <!-- Card Khusus Admin -->
            <x-stat-card number="v2.4" label="VERSI" sublabel="SISTEM" />
            <x-stat-card number="24/7" badge="AKTIF" label="SERVER" highlight="ONLINE" :is-featured="true" />
            <x-stat-card number="RBAC" label="AKSES" sublabel="ADMIN" />
        @else
            <!-- Card Default Member/Trainer -->
            <x-stat-card number="24/7" label="AKSES" sublabel="STUDIO" />
            <x-stat-card number="SCBD" badge="STUDIO UTAMA" label="FITCORE" highlight="JAKARTA" :is-featured="true" />
            <x-stat-card number="QR" label="PRESENSI" sublabel="DIGITAL" />
        @endif
    </div>
</div>
