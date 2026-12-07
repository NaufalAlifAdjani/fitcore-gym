@props([
    'isMobile' => false,
    'title' => 'Fasilitas & Keunggulan Studio',
])

@php
    $benefitTabs = [
        'fasilitas' => [
            'label' => 'Fasilitas',
            'items' => [
                [
                    'title' => 'Akses Gym 24/7',
                    'desc' => 'Latihan lebih fleksibel kapan saja selama membership aktif.',
                    'badge' => '24 Jam',
                    'icon' => 'clock',
                ],
                [
                    'title' => 'Loker Harian & Ruang Bilas',
                    'desc' => 'Kamar mandi air panas, ruang ganti bersih, dan loker harian untuk member.',
                    'badge' => null,
                    'icon' => 'lock',
                ],
                [
                    'title' => 'Area Stretching & Pendinginan',
                    'desc' => 'Ruang matras peregangan dan foam roller untuk pemanasan serta pemulihan otot.',
                    'badge' => null,
                    'icon' => 'sparkles',
                ],
                [
                    'title' => 'QR Pass Digital',
                    'desc' => 'Check-in instan tanpa kartu fisik melalui QR dinamis di portal member.',
                    'badge' => 'Aplikasi',
                    'icon' => 'qr',
                ],
                [
                    'title' => 'Area Tunggu Nyaman',
                    'desc' => 'Ruang tunggu ber-AC untuk bersiap sebelum dan sesudah sesi latihan.',
                    'badge' => null,
                    'icon' => 'drop',
                ],
                [
                    'title' => 'Wi-Fi Studio & Area Parkir',
                    'desc' => 'Koneksi Wi-Fi studio dan akses parkir untuk kenyamanan kunjungan harian.',
                    'badge' => null,
                    'icon' => 'wifi',
                ],
            ],
        ],
        'alat_gym' => [
            'label' => 'Alat Gym',
            'items' => [
                [
                    'title' => 'Free Weights & Olympic Plates',
                    'desc' => 'Barbell, bumper plates, dan dumbbell dengan pilihan beban lengkap.',
                    'badge' => null,
                    'icon' => 'dumbbell',
                ],
                [
                    'title' => 'Plate-Loaded & Mesin Beban',
                    'desc' => 'Mesin beban untuk melatih otot tubuh atas maupun bawah secara terukur.',
                    'badge' => null,
                    'icon' => 'cog',
                ],
                [
                    'title' => 'Zona Kardio',
                    'desc' => 'Treadmill dan sepeda statis untuk pemanasan serta latihan daya tahan jantung.',
                    'badge' => null,
                    'icon' => 'heart',
                ],
                [
                    'title' => 'Area Latihan Fungsional',
                    'desc' => 'Ruang latihan terbuka untuk mobilitas, latihan core, dan gerakan bebas.',
                    'badge' => null,
                    'icon' => 'bolt',
                ],
                [
                    'title' => 'Cable & Smith Machine',
                    'desc' => 'Station cable crossover dan Smith machine untuk variasi gerakan terkontrol.',
                    'badge' => null,
                    'icon' => 'sliders',
                ],
                [
                    'title' => 'Perawatan & Kalibrasi Rutin',
                    'desc' => 'Seluruh alat dicek berkala demi keamanan dan kenyamanan latihan Anda.',
                    'badge' => 'Terjaga',
                    'icon' => 'shield',
                ],
            ],
        ],
        'sertifikasi_pt' => [
            'label' => 'Sertifikasi PT',
            'items' => [
                [
                    'title' => 'Pelatih Tersertifikasi',
                    'desc' => 'Pendampingan oleh pelatih FitCore dengan fokus teknik angkat beban yang tepat dan aman.',
                    'badge' => 'Resmi',
                    'icon' => 'badge',
                ],
                [
                    'title' => 'Program Terstruktur',
                    'desc' => 'Rencana latihan bertahap sesuai target kebugaran, hipertrofi, atau kekuatan.',
                    'badge' => null,
                    'icon' => 'clipboard',
                ],
                [
                    'title' => 'Koreksi Teknik & Keamanan',
                    'desc' => 'Pendampingan form latihan langsung selama sesi untuk meminimalkan risiko cedera.',
                    'badge' => null,
                    'icon' => 'shield',
                ],
                [
                    'title' => 'Jadwal Latihan Fleksibel',
                    'desc' => 'Pilih slot waktu latihan dari pagi hingga malam sesuai jadwal pelatih Anda.',
                    'badge' => null,
                    'icon' => 'chart',
                ],
                [
                    'title' => 'Tracking Kuota & Riwayat',
                    'desc' => 'Pantau sisa kuota sesi PT serta catatan pertemuan langsung di portal member.',
                    'badge' => 'Aplikasi',
                    'icon' => 'sparkles',
                ],
                [
                    'title' => 'Booking Sesi Online',
                    'desc' => 'Atur dan kelola jadwal sesi personal trainer secara online dari smartphone.',
                    'badge' => 'Aplikasi',
                    'icon' => 'calendar',
                ],
            ],
        ],
    ];
@endphp

<section @class([
    'bg-[#F6F6F7]',
    'py-2' => $isMobile,
    'py-14 sm:py-16 px-4 sm:px-6 lg:px-8' => ! $isMobile,
])>
    <div class="mx-auto max-w-6xl">
        <!-- Section Title -->
        <h2 @class([
            'font-poppins font-extrabold text-center text-[#16151A] tracking-tight',
            'text-lg mb-3.5' => $isMobile,
            'text-2xl sm:text-3xl lg:text-4xl mb-8' => ! $isMobile,
        ])>
            {{ $title }}
        </h2>

        <!-- Outer Light Card Container -->
        <div
            x-data="{ activeTab: 'fasilitas' }"
            @class([
                'bg-white shadow-[0_6px_20px_rgba(22,21,26,0.04)] border border-[#E5E7EB]',
                'rounded-2xl p-3.5' => $isMobile,
                'rounded-3xl p-5 sm:p-7 lg:p-8' => ! $isMobile,
            ])
        >
            <!-- Centered 3-Tab Switcher -->
            <div @class([
                'flex items-center justify-center',
                'mb-4' => $isMobile,
                'mb-6' => ! $isMobile,
            ])>
                <div class="inline-flex items-center justify-center gap-1 sm:gap-1.5 flex-wrap bg-[#F6F6F7] border border-[#E5E7EB] p-1 rounded-2xl" role="tablist" aria-label="Kategori Keunggulan Gym">
                    @foreach ($benefitTabs as $tabKey => $tabData)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="activeTab === '{{ $tabKey }}'"
                            @click="activeTab = '{{ $tabKey }}'"
                            :class="activeTab === '{{ $tabKey }}'
                                ? 'bg-[#FF5722] text-white shadow-xs'
                                : 'text-[#565A66] hover:text-[#16151A] hover:bg-white'"
                            @class([
                                'font-poppins font-bold rounded-xl transition cursor-pointer',
                                'px-3 py-1.5 text-[11px]' => $isMobile,
                                'px-4 sm:px-5 py-2 text-xs sm:text-sm' => ! $isMobile,
                            ])
                        >
                            {{ $tabData['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Inner White Bordered Grid -->
            <div class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden shadow-xs">
                @foreach ($benefitTabs as $tabKey => $tabData)
                    <div
                        x-show="activeTab === '{{ $tabKey }}'"
                        @if ($tabKey !== 'fasilitas') x-cloak @endif
                        role="tabpanel"
                        @class([
                            'grid gap-px bg-[#E5E7EB]',
                            'grid-cols-1 sm:grid-cols-2' => $isMobile,
                            'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3' => ! $isMobile,
                        ])
                    >
                        @foreach ($tabData['items'] as $item)
                            <div @class([
                                'bg-white flex flex-col justify-start transition hover:bg-[#FAFAFB]',
                                'p-4' => $isMobile,
                                'p-5 sm:p-6' => ! $isMobile,
                            ])>
                                <!-- Icon + Optional Pill Badge -->
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-[#FF5722]">
                                        @switch($item['icon'])
                                            @case('clock')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                @break
                                            @case('lock')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                                @break
                                            @case('sparkles')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                                                @break
                                            @case('qr')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h3m3 0h-3m0 0v3m0-3v-3" /></svg>
                                                @break
                                            @case('drop')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.25C12 3.25 6 10.1 6 14.5a6 6 0 0012 0C18 10.1 12 3.25 12 3.25z" /></svg>
                                                @break
                                            @case('wifi')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" /></svg>
                                                @break
                                            @case('dumbbell')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 6.5h11M6.5 17.5h11M4 9.5h16M4 14.5h16M8.5 4.5v15M15.5 4.5v15" /></svg>
                                                @break
                                            @case('cog')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                @break
                                            @case('heart')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                                @break
                                            @case('bolt')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                                @break
                                            @case('sliders')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>
                                                @break
                                            @case('shield')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                                @break
                                            @case('badge')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                                                @break
                                            @case('clipboard')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                                                @break
                                            @case('chart')
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                                @break
                                            @default
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        @endswitch
                                    </div>

                                    @if ($item['badge'])
                                        <span class="rounded-md bg-orange-50 border border-orange-200/70 px-2 py-0.5 text-[10px] font-bold text-[#FF5722]">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </div>

                                <h3 @class([
                                    'font-poppins font-bold text-[#16151A] leading-snug',
                                    'text-xs' => $isMobile,
                                    'text-sm' => ! $isMobile,
                                ])>
                                    {{ $item['title'] }}
                                </h3>
                                <p @class([
                                    'mt-1.5 text-[#565A66] leading-relaxed',
                                    'text-[11px]' => $isMobile,
                                    'text-xs' => ! $isMobile,
                                ])>
                                    {{ $item['desc'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <!-- Footnote -->
            <p class="mt-3.5 text-[11px] italic text-[#565A66]">
                <span class="text-[#FF5722] font-semibold">*</span> Fasilitas mengikuti ketentuan paket membership dan jam operasional studio.
            </p>
        </div>
    </div>
</section>
