{{--
ROLE: MEMBER
MODUL: Katalog Pembelian Paket Personal Trainer Mobile
VIEW: mobile.member.pt-packages.index
TEMA: LIGHT THEME (#F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
--}}

<x-layouts.mobile-app title="Beli Paket PT - FitCore Athletic" active-tab="packages">
    <div class="space-y-4 pb-8">

        <!-- 1. Header Banner (Clean Light Theme) -->
        <div class="bg-white border border-[#E5E7EB] rounded-2xl p-4 shadow-[0_4px_12px_rgba(0,0,0,0.04)] relative overflow-hidden">
            <div class="relative z-10">
                <h1 class="font-poppins text-lg font-black text-[#16151A] tracking-tight">
                    Pilih Paket <span class="text-[#FF5722]">Personal Trainer</span>
                </h1>
                <p class="text-xs text-[#565A66] mt-1 leading-relaxed">
                    Makin banyak sesi yang diambil, makin hemat harga per sesinya. Masa aktif paket PT maksimal sesuai sisa masa aktif membership Anda.
                </p>
            </div>
            <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-[#FF5722]/5 blur-xl pointer-events-none"></div>
        </div>

        <!-- 2. Tab Switcher (Paket Gym vs Sesi PT) -->
        <div class="grid grid-cols-2 p-1 bg-white border border-[#E5E7EB] rounded-2xl shadow-xs">
            <a href="{{ route('mobile.member.packages') }}" class="flex items-center justify-center py-2.5 px-2 text-center text-xs font-bold leading-tight rounded-xl text-[#565A66] hover:text-[#FF5722] transition">
                Paket Gym
            </a>
            <a href="{{ route('mobile.member.pt-packages.index') }}" class="flex items-center justify-center py-2.5 px-2 text-center text-xs font-bold leading-tight rounded-xl bg-[#FF5722] text-white shadow-sm shadow-[#FF5722]/25 transition">
                Sesi PT
            </a>
        </div>

        <!-- Smart Renewal Banner: Pelatih Anda Saat Ini -->
        @if(isset($currentTrainer) && $currentTrainer)
            @php
                $coachFirstName = explode(' ', trim(str_replace('Coach ', '', $currentTrainer->name)))[0];
                $cPhotoCurrent = file_exists(public_path("images/trainers/coach-" . strtolower($coachFirstName) . ".jpg"))
                    ? asset("images/trainers/coach-" . strtolower($coachFirstName) . ".jpg")
                    : ($currentTrainer->trainerProfile?->photo_path ? asset('storage/'.$currentTrainer->trainerProfile->photo_path) : ($currentTrainer->avatar_url ?? null));
            @endphp
            <div class="p-3.5 bg-gradient-to-r from-orange-50 to-amber-50 border border-orange-200 rounded-2xl shadow-xs space-y-2.5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl overflow-hidden bg-[#2C2828] border-2 border-[#FF5722] shrink-0 shadow-2xs">
                        @if($cPhotoCurrent)
                            <img src="{{ $cPhotoCurrent }}" class="w-full h-full object-cover" alt="{{ $currentTrainer->name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-white font-black text-xs bg-[#FF5722]">
                                {{ substr($coachFirstName, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="inline-block text-[9px] font-black uppercase tracking-wider bg-[#FF5722] text-white px-2 py-0.5 rounded-full">
                            Pelatih Anda
                        </span>
                        <h3 class="font-extrabold text-xs text-[#16151A] truncate mt-0.5">{{ $currentTrainer->name }}</h3>
                        <p class="text-[10px] text-[#565A66] truncate">Lanjut sesi baru bersama Coach {{ $coachFirstName }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Alert Kuota Sesi Masih > 2 Sesi (Solusi A) -->
        @if(isset($isQuotaThresholdBlocked) && $isQuotaThresholdBlocked)
            <div class="bg-amber-50 border border-amber-200 text-[#16151A] p-4 rounded-2xl space-y-2 shadow-xs">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h4 class="font-extrabold text-xs text-[#16151A]">Sisa Kuota Masih Tersedia ({{ $activeRemainingSessions }} Sesi)</h4>
                        <p class="text-[11px] text-[#565A66] mt-0.5 leading-relaxed">
                            Pembelian paket PT baru dapat dilakukan saat sisa kuota aktif Anda maksimal <strong>2 sesi</strong>. Silakan gunakan sisa sesi terlebih dahulu.
                        </p>
                    </div>
                </div>
                <a href="{{ route('mobile.member.pt-sessions.index') }}" class="block w-full py-2 bg-[#16151A] hover:bg-[#FF5722] text-white text-center font-bold text-xs rounded-xl shadow-xs transition">
                    Lihat Jadwal Latihan
                </a>
            </div>
        @endif

        <!-- 3. Alert Status Membership -->
        @if(! $activeMembership)
            <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-2xl text-xs text-amber-900 space-y-2.5 shadow-xs">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div class="space-y-0.5">
                        <p class="font-bold text-[#16151A]">Membership Belum Aktif</p>
                        <p class="text-[11px] text-[#565A66] leading-relaxed">
                            Anda wajib memiliki membership aktif terlebih dahulu untuk membeli paket sesi PT.
                        </p>
                    </div>
                </div>
                <a href="{{ route('mobile.member.packages') }}" class="block w-full py-2.5 bg-[#FF5722] text-white text-center font-bold text-xs rounded-xl shadow-xs hover:bg-[#E64A19] transition">
                    Beli Membership Sekarang
                </a>
            </div>
        @elseif(isset($packages) && $packages->isEmpty() && empty($isQuotaThresholdBlocked))
            <div class="bg-amber-50 border border-amber-200 text-[#16151A] p-4 rounded-2xl space-y-2.5 shadow-xs">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h4 class="font-extrabold text-xs text-[#16151A]">Sisa Masa Aktif Tidak Mencukupi</h4>
                        <p class="text-[11px] text-[#565A66] mt-0.5 leading-relaxed">
                            Sisa masa aktif membership Anda ({{ $remainingDays }} hari{{ $effectiveEndDate ? ', s.d. '.$effectiveEndDate->translatedFormat('d M Y') : '' }}) kurang dari masa aktif paket PT yang tersedia. Perpanjang atau upgrade membership terlebih dahulu.
                        </p>
                    </div>
                </div>
                <a href="{{ route('mobile.member.packages') }}" class="block w-full py-2.5 bg-[#FF5722] text-white text-center font-bold text-xs rounded-xl shadow-xs hover:bg-[#E64A19] transition">
                    Perpanjang Membership
                </a>
            </div>
        @else
            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-[11px] text-emerald-900 space-y-1 shadow-xs">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="font-bold truncate">Membership Aktif: {{ $activeMembership->package->name ?? 'Member' }}</span>
                    </div>
                    <span class="font-extrabold text-emerald-800 shrink-0">Sisa {{ $remainingDays }} Hari</span>
                </div>
                <div class="flex items-center justify-between text-[10px] text-emerald-800/80 pl-4">
                    <span>{{ $effectiveEndDate ? 'Berlaku s.d. '.$effectiveEndDate->translatedFormat('d M Y') : '' }}</span>
                    <a href="{{ route('mobile.member.packages') }}" class="font-bold text-[#FF5722] hover:underline">Perpanjang</a>
                </div>
            </div>
        @endif

        <!-- 4. Flash Messages -->
        @if (session('success'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs text-emerald-800 flex items-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-3 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-800 flex items-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- 5. Daftar Paket PT -->
        @if(isset($allPackages) && $allPackages->isNotEmpty())
            <div class="grid grid-cols-2 gap-3 gap-y-5 pt-3 w-full">
                @foreach($allPackages as $pkg)
                    @php
                        $sessions = (int) ($pkg->pt_session_count ?? 1);
                        $validityDays = max(1, (int) $pkg->validity_days);
                        $price = (float) $pkg->price;
                        $originalPrice = round($price * 1.25);
                        $perSession = round($price / max(1, $sessions));
                        $isPopular = ($sessions === 16);
                        $status = $packageStatuses[$pkg->id] ?? ['eligible' => false, 'reason_type' => null, 'reason' => null];
                        $isEligible = (bool) ($status['eligible'] ?? false);
                        $reasonType = $status['reason_type'] ?? null;
                        $userQuota = isset($myQuotas) ? $myQuotas->where('status', 'active')->where('remaining_sessions', '>', 0)->firstWhere('pt_package_id', $pkg->id) : null;
                    @endphp

                    <div class="rounded-2xl p-3.5 pt-4 border flex flex-col justify-between relative {{ ! $isEligible ? 'bg-gray-50/90 border-gray-200 opacity-90' : ($isPopular ? 'bg-white border-2 border-[#FF5722] shadow-[0_8px_24px_rgba(255,87,34,0.14)]' : 'bg-white border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)]') }}">

                        {{-- Floating Badge Status (Tanpa overflow-hidden agar tidak terpotong) --}}
                        @if(! $isEligible)
                            <div class="absolute -top-2.5 right-2.5 bg-gray-800 text-white text-[9px] font-bold tracking-wider uppercase px-2.5 py-0.5 rounded-full shadow-xs inline-flex items-center gap-1 whitespace-nowrap">
                                <svg class="w-2.5 h-2.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>Terkunci</span>
                            </div>
                        @elseif($isPopular)
                            <div class="absolute -top-2.5 right-2.5 bg-gradient-to-r from-[#FF5722] to-[#FFB703] text-white text-[9px] font-black tracking-wider uppercase px-2.5 py-0.5 rounded-full shadow-sm shadow-[#FF5722]/30 inline-flex items-center gap-1 whitespace-nowrap">
                                <span>🔥</span>
                                <span>Paling Populer</span>
                            </div>
                        @endif

                        <div>
                            {{-- Jumlah Sesi --}}
                            <div class="flex items-baseline mt-1">
                                <span class="text-3xl font-black font-poppins tracking-tight {{ $isEligible ? 'text-[#FF5722]' : 'text-gray-400' }}">
                                    {{ $sessions }}
                                </span>
                                <span class="text-sm font-bold ml-1 {{ $isEligible ? 'text-[#FF5722]' : 'text-gray-400' }}">
                                    Sesi
                                </span>
                            </div>
                                </span>
                                <span class="text-sm font-bold ml-1 {{ $isEligible ? 'text-[#FF5722]' : 'text-gray-400' }}">
                                    Sesi
                                </span>
                            </div>

                            {{-- Nama Paket, Masa Aktif & Quota Sisa --}}
                            <div class="mt-1 space-y-1.5">
                                <span class="text-[11px] font-bold text-[#16151A] uppercase tracking-wide block leading-snug break-words">
                                    {{ $pkg->name }}
                                </span>
                                <span class="inline-block text-[10px] font-bold {{ $isEligible ? 'text-orange-700 bg-orange-50 border-orange-200' : 'text-amber-800 bg-amber-50 border-amber-200' }} border px-2 py-0.5 rounded-full">
                                    Masa Aktif: {{ $validityDays }} Hari
                                </span>
                                @if($userQuota)
                                    <span class="inline-block text-[9px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                        ✓ Sisa {{ $userQuota->remaining_sessions }} Sesi
                                    </span>
                                @endif
                            </div>

                            {{-- Total Harga & Coret --}}
                            <div class="mt-3 pt-2.5 border-t border-[#E5E7EB]">
                                <div class="text-xs font-black text-[#16151A]">
                                    Rp {{ number_format($price, 0, ',', '.') }}
                                </div>
                                <div class="text-[10px] text-[#565A66]/60 line-through">
                                    Rp {{ number_format($originalPrice, 0, ',', '.') }}
                                </div>
                            </div>

                            {{-- Harga Per Sesi --}}
                            <div class="mt-2 p-2 bg-[#F6F6F7] rounded-xl border border-[#E5E7EB]/80 text-center">
                                <span class="text-xs font-black text-[#16151A] block">
                                    Rp {{ number_format($perSession, 0, ',', '.') }}
                                </span>
                                <span class="text-[9px] text-[#565A66] font-medium block">
                                    / Sesi
                                </span>
                            </div>
                        </div>

                        {{-- Tombol Pilih Trainer & Checkout / Status Terkunci --}}
                        <div class="mt-3 pt-2.5 border-t border-[#E5E7EB]/60">
                            @if($isEligible)
                                @if(isset($currentTrainer) && $currentTrainer)
                                    <a href="{{ route('mobile.member.pt-packages.checkout', ['package_id' => $pkg->id, 'trainer_id' => $currentTrainer->id]) }}"
                                       class="w-full py-2.5 px-2 rounded-xl text-center font-bold text-xs leading-snug block transition active:scale-95 shadow-xs bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-[#FF5722]/20">
                                        Lanjut dengan {{ $currentTrainer->name }} &rarr;
                                    </a>
                                    <a href="{{ route('mobile.member.pt-packages.select-trainer', ['package_id' => $pkg->id, 'sessions' => $sessions]) }}"
                                       class="mt-1.5 text-center block text-[10px] font-bold text-[#565A66] hover:text-[#FF5722] transition">
                                        atau ganti pelatih
                                    </a>
                                @else
                                    <a href="{{ route('mobile.member.pt-packages.select-trainer', ['package_id' => $pkg->id, 'sessions' => $sessions]) }}"
                                       class="w-full py-2.5 px-2.5 rounded-xl text-center font-bold text-xs leading-snug block transition active:scale-95 shadow-xs {{ $isPopular ? 'bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-[#FF5722]/20' : 'bg-[#16151A] hover:bg-[#FF5722] text-white' }}">
                                        {{ $userQuota ? 'Beli Sesi Tambahan' : ($isPopular ? 'Paket Terpilih' : 'Pilih Paket') }}
                                    </a>
                                @endif
                            @elseif($reasonType === 'quota_threshold')
                                <div class="space-y-2">
                                    <p class="text-[10px] text-amber-800 bg-amber-50 border border-amber-200 rounded-xl p-2 leading-snug font-medium">
                                        Sisa kuota aktif masih {{ $activeRemainingSessions }} sesi (maksimal 2 sesi).
                                    </p>
                                    <button type="button" disabled
                                            class="w-full py-2.5 px-2 rounded-xl text-center font-bold text-[11px] leading-snug bg-gray-200 text-gray-500 cursor-not-allowed">
                                        Sisa Kuota Masih {{ $activeRemainingSessions }} Sesi
                                    </button>
                                    <a href="{{ route('mobile.member.pt-sessions.index') }}"
                                       class="block text-center text-[10px] font-bold text-[#FF5722] hover:underline leading-snug">
                                        Lihat Jadwal Latihan &rarr;
                                    </a>
                                </div>
                            @else
                                <div class="space-y-2">
                                    <p class="text-[10px] text-amber-800 bg-amber-50 border border-amber-200 rounded-xl p-2 leading-snug font-medium">
                                        @if(! $activeMembership)
                                            Wajib memiliki membership aktif untuk membeli paket ini.
                                        @else
                                            Masa aktif paket ({{ $validityDays }} hari) melebihi sisa membership Anda ({{ $remainingDays }} hari).
                                        @endif
                                    </p>
                                    <button type="button" disabled
                                            class="w-full py-2.5 px-2 rounded-xl text-center font-bold text-[11px] leading-snug bg-gray-200 text-gray-500 cursor-not-allowed">
                                        Terkunci • Perpanjang Membership
                                    </button>
                                    <a href="{{ route('mobile.member.packages') }}"
                                       class="block text-center text-[10px] font-bold text-[#FF5722] hover:underline leading-snug">
                                        {{ ! $activeMembership ? 'Beli Membership' : 'Perpanjang / Upgrade Membership' }} &rarr;
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-[#E5E7EB] rounded-2xl p-6 text-center shadow-xs space-y-2.5">
                <p class="text-xs font-bold text-[#16151A]">Belum ada paket sesi PT yang tersedia saat ini.</p>
                <a href="{{ route('mobile.member.packages') }}" class="inline-block py-2 px-4 bg-[#FF5722] text-white font-bold text-xs rounded-xl hover:bg-[#E64A19] transition">
                    Lihat Paket Membership
                </a>
            </div>
        @endif

        <!-- 6. Info Garansi & Layanan -->
        <div class="p-4 bg-white border border-[#E5E7EB] rounded-2xl shadow-xs space-y-2 text-center">
            <span class="text-xs font-bold text-[#16151A] block">Keunggulan Sesi Personal Trainer</span>
            <p class="text-[11px] text-[#565A66] leading-relaxed">
                Seluruh pelatih FitCore tersertifikasi internasional (NASM, CSCS). Program latihan dipersonalisasi sesuai postur, biomekanika, dan target kekuatan Anda.
            </p>
        </div>

    </div>
</x-layouts.mobile-app>
