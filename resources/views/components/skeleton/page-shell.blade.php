@props([
    'layout' => 'admin',
])

@if ($layout === 'admin')
    <!-- ==================== ADMIN / OWNER DESKTOP SKELETONS ==================== -->
    <div {{ $attributes->merge(['class' => 'min-h-screen bg-[#F6F6F7] px-4 py-8 text-[#16151A] sm:px-6 lg:px-10']) }} aria-hidden="true">

        <!-- 1. Admin Dashboard (5 KPI + Charts + Tables) -->
        <div data-skeleton-variant="admin-dashboard" class="hidden mx-auto max-w-[1600px] space-y-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-2">
                    <x-skeleton.line width="w-72" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-96" height="h-4" />
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-skeleton.line width="w-80" height="h-11" rounded="rounded-2xl" />
                    <x-skeleton.line width="w-40" height="h-11" rounded="rounded-2xl" />
                </div>
            </div>

            <x-skeleton.kpi-grid :cols="5" />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-7 rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <x-skeleton.line width="w-48" height="h-5" rounded="rounded-lg" />
                        <x-skeleton.line width="w-24" height="h-5" />
                    </div>
                    <div class="h-64 w-full animate-pulse rounded-xl bg-[#F6F6F7]"></div>
                </div>
                <div class="lg:col-span-5 rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-4">
                    <x-skeleton.line width="w-44" height="h-5" rounded="rounded-lg" />
                    <div class="h-64 w-full animate-pulse rounded-xl bg-[#F6F6F7]"></div>
                </div>
            </div>

            <x-skeleton.table :rows="4" :cols="5" />
        </div>

        <!-- 2. Scanner Check-in (max-w-4xl Centered Scanner Panel) -->
        <div data-skeleton-variant="admin-checkin" class="hidden mx-auto max-w-4xl space-y-6">
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="space-y-2 flex-1">
                    <x-skeleton.line width="w-80" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-96" height="h-4" />
                </div>
                <x-skeleton.line width="w-44" height="h-10" />
            </div>

            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 sm:p-8 shadow-sm space-y-6">
                <div class="rounded-2xl border border-[#E5E7EB] bg-[#FAFAFA] p-5 space-y-3">
                    <x-skeleton.line width="w-56" height="h-3.5" />
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <x-skeleton.line width="w-full" height="h-10" rounded="rounded-xl" class="flex-1" />
                        <x-skeleton.line width="w-28" height="h-10" rounded="rounded-xl" />
                    </div>
                    <x-skeleton.line width="w-3/4" height="h-3" />
                </div>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E5E7EB] pb-6">
                    <x-skeleton.line width="w-80" height="h-10" rounded="rounded-xl" />
                    <x-skeleton.line width="w-36" height="h-10" />
                </div>
                <div class="h-64 w-full animate-pulse rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7]"></div>
            </div>
        </div>

        <!-- 3. Tamu Harian / Walk-In (4 KPI + Form Left + Table Right) -->
        <div data-skeleton-variant="admin-walkin" class="hidden mx-auto max-w-[1600px] space-y-6">
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="space-y-2">
                    <x-skeleton.line width="w-72" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-96" height="h-4" />
                </div>
                <div class="flex gap-2.5">
                    <x-skeleton.line width="w-40" height="h-10" />
                    <x-skeleton.line width="w-36" height="h-10" />
                </div>
            </div>

            <x-skeleton.kpi-grid :cols="4" />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
                <div class="lg:col-span-4 rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-4">
                    <x-skeleton.line width="w-44" height="h-5" rounded="rounded-lg" />
                    @for ($f = 0; $f < 4; $f++)
                        <div class="space-y-1.5">
                            <x-skeleton.line width="w-28" height="h-3" />
                            <x-skeleton.line width="w-full" height="h-10" rounded="rounded-xl" />
                        </div>
                    @endfor
                    <x-skeleton.line width="w-full" height="h-11" />
                </div>
                <div class="lg:col-span-8">
                    <x-skeleton.table :rows="6" :cols="5" />
                </div>
            </div>
        </div>

        <!-- 4. Verifikasi Pembayaran (Header + Filter Bar + Table, Tanpa KPI) -->
        <div data-skeleton-variant="admin-payments" class="hidden mx-auto max-w-[1600px] space-y-6">
            <div class="border-b border-[#E5E7EB] pb-5 space-y-2">
                <x-skeleton.line width="w-64" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-96" height="h-4" />
            </div>

            <div class="rounded-[16px] bg-white p-6 shadow-sm flex flex-col gap-4 md:flex-row md:items-center">
                <x-skeleton.line width="w-full" height="h-10" class="flex-1" />
                <x-skeleton.line width="w-48" height="h-10" />
                <x-skeleton.line width="w-28" height="h-10" />
            </div>

            <x-skeleton.table :rows="7" :cols="6" />
        </div>

        <!-- 5. Paket Membership & Paket Sesi PT (Header + Search/Add + Tabs & Table Card) -->
        <div data-skeleton-variant="admin-packages" class="hidden mx-auto max-w-[1600px] space-y-6">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                <div class="space-y-2">
                    <x-skeleton.line width="w-80" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-96" height="h-4" />
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <x-skeleton.line width="w-56" height="h-10" />
                    <x-skeleton.line width="w-40" height="h-10" />
                    <x-skeleton.line width="w-36" height="h-10" />
                </div>
            </div>

            <div class="rounded-[16px] bg-white shadow-sm overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E5E7EB] px-6 py-4">
                    <div class="flex gap-2">
                        @for ($t = 0; $t < 4; $t++)
                            <x-skeleton.line width="w-24" height="h-8" />
                        @endfor
                    </div>
                    <x-skeleton.line width="w-32" height="h-4" />
                </div>
                <x-skeleton.table :rows="6" :cols="6" :show-header="false" class="border-0 shadow-none rounded-none" />
            </div>
        </div>

        <!-- 6. Pengaturan Sistem & Operasional (max-w-6xl Header + 3 Tabs + Form Card) -->
        <div data-skeleton-variant="admin-settings" class="hidden mx-auto max-w-6xl space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <x-skeleton.line width="w-80" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-96" height="h-4" />
                </div>
                <div class="flex gap-1 rounded-2xl bg-gray-200/70 p-1">
                    <x-skeleton.line width="w-28" height="h-9" rounded="rounded-xl" />
                    <x-skeleton.line width="w-28" height="h-9" rounded="rounded-xl" />
                    <x-skeleton.line width="w-28" height="h-9" rounded="rounded-xl" />
                </div>
            </div>

            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 sm:p-8 shadow-sm space-y-6">
                <x-skeleton.line width="w-56" height="h-6" rounded="rounded-lg" />
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="space-y-2">
                            <x-skeleton.line width="w-36" height="h-3.5" />
                            <x-skeleton.line width="w-full" height="h-11" rounded="rounded-xl" />
                        </div>
                    @endfor
                </div>
                <div class="flex justify-end border-t border-[#E5E7EB] pt-5">
                    <x-skeleton.line width="w-40" height="h-10" />
                </div>
            </div>
        </div>

        <!-- 7. Manajemen Admin (3 KPI + Filter + Table) -->
        <div data-skeleton-variant="admin-table-kpi3" class="hidden mx-auto max-w-[1600px] space-y-6">
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="space-y-2">
                    <x-skeleton.line width="w-64" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-96" height="h-4" />
                </div>
                <x-skeleton.line width="w-40" height="h-10" />
            </div>

            <x-skeleton.kpi-grid :cols="3" />
            <x-skeleton.table :rows="6" :cols="5" />
        </div>

        <!-- 8. Default Admin Table + 4 KPI (Manajemen Member, Trainer, Log Aktivitas) -->
        <div data-skeleton-variant="admin-table-kpi" data-skeleton-default class="hidden mx-auto max-w-[1600px] space-y-6">
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="space-y-2">
                    <x-skeleton.line width="w-72" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-96" height="h-4" />
                </div>
                <div class="flex items-center gap-2.5">
                    <x-skeleton.line width="w-56" height="h-10" />
                    <x-skeleton.line width="w-36" height="h-10" />
                </div>
            </div>

            <x-skeleton.kpi-grid :cols="4" />

            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2">
                    <x-skeleton.line width="w-24" height="h-8" />
                    <x-skeleton.line width="w-24" height="h-8" />
                    <x-skeleton.line width="w-24" height="h-8" />
                </div>
                <x-skeleton.line width="w-48" height="h-9" />
            </div>

            <x-skeleton.table :rows="6" :cols="6" />
        </div>
    </div>

@elseif ($layout === 'trainer')
    <!-- ==================== TRAINER DESKTOP SKELETONS ==================== -->
    <div {{ $attributes->merge(['class' => 'w-full']) }} aria-hidden="true">

        <!-- 1. Trainer Dashboard (Header + Asymmetric lg:col-5 & lg:col-7 Grid + Lists) -->
        <div data-skeleton-variant="trainer-dashboard" class="hidden space-y-6">
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 sm:flex-row sm:items-end sm:justify-between">
                <x-skeleton.line width="w-56" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-36" height="h-10" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-5 rounded-2xl border border-[#E5E7EB] border-t-4 border-t-[#E5E7EB] bg-white p-6 shadow-sm space-y-5">
                    <div class="flex items-start justify-between">
                        <div class="space-y-2">
                            <x-skeleton.line width="w-24" height="h-3" />
                            <x-skeleton.line width="w-32" height="h-9" rounded="rounded-lg" />
                        </div>
                        <x-skeleton.line width="w-28" height="h-7" />
                    </div>
                    <div class="rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] p-4 space-y-2">
                        <x-skeleton.line width="w-28" height="h-2.5" />
                        <x-skeleton.line width="w-44" height="h-4" />
                        <x-skeleton.line width="w-36" height="h-3" />
                    </div>
                </div>

                <div class="lg:col-span-7 rounded-2xl border border-[#E5E7EB] bg-white shadow-sm grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 divide-[#E5E7EB] overflow-hidden">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="p-5 sm:p-6 space-y-3 {{ $i % 2 === 0 ? 'sm:border-r' : '' }} {{ $i < 2 ? 'sm:border-b' : '' }} border-[#E5E7EB]">
                            <x-skeleton.line width="w-28" height="h-3" />
                            <x-skeleton.line width="w-36" height="h-8" rounded="rounded-lg" />
                            <x-skeleton.line width="w-32" height="h-3" />
                        </div>
                    @endfor
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7">
                    <x-skeleton.table :rows="4" :cols="3" />
                </div>
                <div class="lg:col-span-5">
                    <x-skeleton.table :rows="4" :cols="2" />
                </div>
            </div>
        </div>

        <!-- 2. Jadwal Sesi Trainer (Header + Calendar Card) -->
        <div data-skeleton-variant="trainer-sessions" class="hidden space-y-5">
            <div class="flex flex-col gap-2 border-b border-[#E5E7EB] pb-4 sm:flex-row sm:items-end sm:justify-between">
                <x-skeleton.line width="w-72" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-64" height="h-3.5" />
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 sm:p-6 shadow-sm space-y-5">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3.5 pb-4 border-b border-[#E5E7EB]">
                    <div class="flex items-center gap-2">
                        <x-skeleton.line width="w-20" height="h-8" />
                        <x-skeleton.line width="w-8" height="h-8" />
                        <x-skeleton.line width="w-8" height="h-8" />
                        <x-skeleton.line width="w-36" height="h-6" rounded="rounded-lg" />
                    </div>
                    <div class="flex items-center gap-2">
                        <x-skeleton.line width="w-24" height="h-8" />
                        <x-skeleton.line width="w-44" height="h-9" />
                    </div>
                </div>
                <x-skeleton.calendar mode="calendar" view="month" />
            </div>
        </div>

        <!-- 3. Klien Saya (Header + 3-col Hairline Strip + Filter + Table) -->
        <div data-skeleton-variant="trainer-clients" class="hidden space-y-6">
            <div class="border-b border-[#E5E7EB] pb-4 space-y-2">
                <x-skeleton.line width="w-56" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-80" height="h-4" />
            </div>
            <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#E5E7EB]">
                @for ($i = 0; $i < 3; $i++)
                    <div class="p-5 space-y-2.5">
                        <x-skeleton.line width="w-24" height="h-3" />
                        <x-skeleton.line width="w-20" height="h-8" rounded="rounded-lg" />
                    </div>
                @endfor
            </div>
            <div class="rounded-2xl bg-white p-4 border border-[#E5E7EB] shadow-sm flex flex-wrap items-center justify-between gap-3">
                <x-skeleton.line width="w-72" height="h-9" />
                <div class="flex gap-2">
                    <x-skeleton.line width="w-24" height="h-8" />
                    <x-skeleton.line width="w-24" height="h-8" />
                    <x-skeleton.line width="w-24" height="h-8" />
                </div>
            </div>
            <x-skeleton.table :rows="5" :cols="5" />
        </div>

        <!-- 4. Pendapatan / Komisi (Header + 4-col Hairline Strip + Table) -->
        <div data-skeleton-variant="trainer-commissions" class="hidden space-y-6">
            <div class="border-b border-[#E5E7EB] pb-4 space-y-2">
                <x-skeleton.line width="w-72" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-80" height="h-4" />
            </div>
            <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-[#E5E7EB]">
                @for ($i = 0; $i < 4; $i++)
                    <div class="p-5 space-y-2.5">
                        <x-skeleton.line width="w-28" height="h-3" />
                        <x-skeleton.line width="w-32" height="h-7" rounded="rounded-lg" />
                    </div>
                @endfor
            </div>
            <x-skeleton.table :rows="5" :cols="5" />
        </div>

        <!-- 5. Kartu Digital Trainer (max-w-4xl Pass Card + 3-col Strip + Attendance Table) -->
        <div data-skeleton-variant="digital-card" data-skeleton-default class="hidden mx-auto max-w-4xl space-y-6">
            <div class="flex items-end justify-between border-b border-[#E5E7EB] pb-4">
                <div class="space-y-2">
                    <x-skeleton.line width="w-56" height="h-8" rounded="rounded-lg" />
                    <x-skeleton.line width="w-72" height="h-4" />
                </div>
                <x-skeleton.line width="w-28" height="h-8" />
            </div>

            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="space-y-4 flex-1 w-full">
                    <div class="flex items-center gap-3.5">
                        <div class="h-14 w-14 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                        <div class="space-y-2">
                            <x-skeleton.line width="w-40" height="h-5" rounded="rounded-lg" />
                            <x-skeleton.line width="w-28" height="h-3" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <x-skeleton.line width="w-32" height="h-4" />
                        <x-skeleton.line width="w-32" height="h-4" />
                    </div>
                </div>
                <div class="w-36 h-36 shrink-0 rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] p-3">
                    <x-skeleton.qr-box :mobile="false" />
                </div>
            </div>

            <div class="grid grid-cols-1 divide-y divide-[#E5E7EB] rounded-2xl border border-[#E5E7EB] bg-white sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                @for ($i = 0; $i < 3; $i++)
                    <div class="p-4 space-y-2">
                        <x-skeleton.line width="w-24" height="h-2.5" />
                        <x-skeleton.line width="w-28" height="h-4" />
                    </div>
                @endfor
            </div>

            <x-skeleton.table :rows="4" :cols="4" />
        </div>
    </div>

@elseif (in_array($layout, ['member', 'public'], true))
    <!-- ==================== MEMBER & PUBLIC DESKTOP SKELETONS ==================== -->
    <div {{ $attributes->merge(['class' => 'w-full']) }} aria-hidden="true">

        <!-- 1. Member Dashboard (max-w-6xl Header + 12-col QR Hero + Strip + Services) -->
        <div data-skeleton-variant="member-dashboard" class="hidden mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="space-y-2">
                    <x-skeleton.line width="w-48" height="h-3" />
                    <x-skeleton.line width="w-64" height="h-9" rounded="rounded-lg" />
                </div>
                <div class="flex gap-2.5">
                    <x-skeleton.line width="w-36" height="h-9" />
                    <x-skeleton.line width="w-36" height="h-9" />
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-5 rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm flex flex-col justify-between space-y-6">
                    <div class="flex justify-between">
                        <x-skeleton.line width="w-28" height="h-3" />
                        <x-skeleton.line width="w-20" height="h-5" />
                    </div>
                    <div class="space-y-2">
                        <x-skeleton.line width="w-48" height="h-6" rounded="rounded-lg" />
                        <x-skeleton.line width="w-64" height="h-3.5" />
                    </div>
                    <div class="border-t border-[#F1F2F4] pt-3 flex items-center justify-between">
                        <x-skeleton.line width="w-32" height="h-3.5" />
                        <div class="h-8 w-8 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E5E7EB] shadow-sm grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 divide-[#E5E7EB] overflow-hidden">
                    <div class="p-6 space-y-3 sm:border-r sm:border-b border-[#E5E7EB]">
                        <x-skeleton.line width="w-28" height="h-3" />
                        <x-skeleton.line width="w-36" height="h-6" rounded="rounded-lg" />
                        <x-skeleton.line width="w-40" height="h-3" />
                    </div>
                    <div class="p-6 space-y-3 sm:border-b border-[#E5E7EB]">
                        <x-skeleton.line width="w-32" height="h-3" />
                        <x-skeleton.line width="w-24" height="h-8" rounded="rounded-lg" />
                        <x-skeleton.line width="w-36" height="h-3" />
                    </div>
                    <div class="sm:col-span-2 p-6 bg-[#FAFAFA] flex items-center justify-between">
                        <div class="space-y-2">
                            <x-skeleton.line width="w-36" height="h-3" />
                            <x-skeleton.line width="w-56" height="h-4" />
                        </div>
                        <x-skeleton.line width="w-28" height="h-8" />
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Member PT Sessions Index (Hero Card + Calendar) -->
        <div data-skeleton-variant="member-sessions" class="hidden max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8 space-y-8">
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-8 sm:p-10 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="space-y-4 max-w-xl flex-1">
                    <x-skeleton.line width="w-72" height="h-10" rounded="rounded-xl" />
                    <x-skeleton.line width="w-80" height="h-4" />
                    <div class="pt-2 space-y-2">
                        <x-skeleton.line width="w-40" height="h-3" />
                        <div class="h-2.5 w-full animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                    </div>
                </div>
                <div class="flex flex-col sm:items-end gap-5">
                    <div class="flex gap-3">
                        @for ($i = 0; $i < 3; $i++)
                            <div class="w-24 h-20 rounded-2xl border border-[#E5E7EB] bg-white p-3 space-y-2">
                                <x-skeleton.line width="w-10" height="h-7" class="mx-auto" />
                                <x-skeleton.line width="w-16" height="h-2.5" class="mx-auto" />
                            </div>
                        @endfor
                    </div>
                    <x-skeleton.line width="w-48" height="h-11" />
                </div>
            </div>

            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-4 sm:p-6 shadow-sm space-y-4">
                <x-skeleton.calendar mode="calendar" view="month" />
            </div>
        </div>

        <!-- 3. PT Session Booking / Reschedule (8-col Calendar+Slots + 4-col Summary) -->
        <div data-skeleton-variant="pt-booking" class="hidden max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 sm:p-8 shadow-sm space-y-2">
                <x-skeleton.line width="w-80" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-96" height="h-4" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-8 space-y-6">
                    <div class="rounded-3xl border border-[#E5E7EB] bg-white p-6 shadow-sm">
                        <x-skeleton.calendar mode="calendar" view="month" />
                    </div>
                    <div class="rounded-3xl border border-[#E5E7EB] bg-white p-6 shadow-sm">
                        <x-skeleton.slots :mobile="false" />
                    </div>
                </div>
                <div class="lg:col-span-4 rounded-3xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-4">
                    <x-skeleton.line width="w-40" height="h-5" rounded="rounded-lg" />
                    @for ($s = 0; $s < 4; $s++)
                        <div class="space-y-1.5">
                            <x-skeleton.line width="w-24" height="h-2.5" />
                            <x-skeleton.line width="w-36" height="h-3.5" />
                        </div>
                    @endfor
                    <x-skeleton.line width="w-full" height="h-11" />
                </div>
            </div>
        </div>

        <!-- 4. Digital Card Member (max-w-4xl Pass + Instructions) -->
        <div data-skeleton-variant="digital-card" class="hidden max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="space-y-4 flex-1 w-full">
                    <div class="flex items-center gap-3.5">
                        <div class="h-14 w-14 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                        <div class="space-y-2">
                            <x-skeleton.line width="w-44" height="h-5" rounded="rounded-lg" />
                            <x-skeleton.line width="w-28" height="h-3" />
                        </div>
                    </div>
                    <x-skeleton.line width="w-56" height="h-4" />
                </div>
                <div class="w-36 h-36 shrink-0 rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] p-3">
                    <x-skeleton.qr-box :mobile="false" />
                </div>
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-3">
                <x-skeleton.line width="w-48" height="h-5" rounded="rounded-lg" />
                <x-skeleton.line width="w-full" height="h-3.5" />
                <x-skeleton.line width="w-5/6" height="h-3.5" />
            </div>
        </div>

        <!-- 5. Riwayat Transaksi Member -->
        <div data-skeleton-variant="member-history" class="hidden mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
            <div class="space-y-2">
                <x-skeleton.line width="w-64" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-96" height="h-4" />
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm flex flex-wrap items-center justify-between gap-3">
                <x-skeleton.line width="w-72" height="h-10" />
                <div class="flex gap-2">
                    <x-skeleton.line width="w-28" height="h-10" />
                    <x-skeleton.line width="w-28" height="h-10" />
                </div>
            </div>
            <x-skeleton.table :rows="5" :cols="5" />
        </div>

        <!-- 6. Default Member / Public Cards Grid (Paket Membership, PT, Trainers, Landing) -->
        <div data-skeleton-variant="cards-grid" data-skeleton-default class="hidden mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-6 sm:p-8 shadow-sm space-y-3">
                <x-skeleton.line width="w-72" height="h-8" rounded="rounded-lg" />
                <x-skeleton.line width="w-96" height="h-4" />
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                @for ($i = 0; $i < 3; $i++)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-4">
                        <x-skeleton.line width="w-32" height="h-5" rounded="rounded-lg" />
                        <x-skeleton.line width="w-40" height="h-7" rounded="rounded-lg" />
                        <div class="space-y-2 pt-2">
                            <x-skeleton.line width="w-full" height="h-3" />
                            <x-skeleton.line width="w-5/6" height="h-3" />
                            <x-skeleton.line width="w-4/6" height="h-3" />
                        </div>
                        <x-skeleton.line width="w-full" height="h-10" class="mt-2" />
                    </div>
                @endfor
            </div>
        </div>
    </div>

@elseif ($layout === 'mobile-trainer')
    <!-- ==================== MOBILE TRAINER SKELETONS ==================== -->
    <div {{ $attributes->merge(['class' => 'w-full']) }} aria-hidden="true">

        <!-- 1. Mobile Trainer Dashboard -->
        <div data-skeleton-variant="mobile-trainer-dashboard" class="hidden space-y-5">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <x-skeleton.line width="w-28" height="h-3" />
                    <x-skeleton.line width="w-16" height="h-5" />
                </div>
                <x-skeleton.line width="w-44" height="h-7" rounded="rounded-lg" />
            </div>

            <div class="rounded-2xl bg-white border border-[#E5E7EB] border-t-4 border-t-[#E5E7EB] shadow-sm p-4 space-y-3.5">
                <div class="flex items-start justify-between">
                    <div class="space-y-1.5">
                        <x-skeleton.line width="w-20" height="h-2.5" />
                        <x-skeleton.line width="w-24" height="h-8" rounded="rounded-lg" />
                    </div>
                    <div class="space-y-1.5 text-right">
                        <x-skeleton.line width="w-20" height="h-2.5" class="ml-auto" />
                        <x-skeleton.line width="w-10" height="h-7" rounded="rounded-lg" class="ml-auto" />
                    </div>
                </div>
                <div class="rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] p-3 space-y-1.5">
                    <x-skeleton.line width="w-24" height="h-2.5" />
                    <x-skeleton.line width="w-36" height="h-3.5" />
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-2 divide-x divide-[#E5E7EB] overflow-hidden">
                @for ($i = 0; $i < 2; $i++)
                    <div class="p-4 space-y-2">
                        <x-skeleton.line width="w-24" height="h-2.5" />
                        <x-skeleton.line width="w-28" height="h-5" rounded="rounded-lg" />
                        <x-skeleton.line width="w-20" height="h-2.5" />
                    </div>
                @endfor
            </div>

            <div class="space-y-3">
                <x-skeleton.line width="w-36" height="h-3.5" />
                @for ($i = 0; $i < 2; $i++)
                    <div class="p-4 rounded-2xl bg-white border border-[#E5E7EB] shadow-sm space-y-3">
                        <div class="flex justify-between">
                            <x-skeleton.line width="w-32" height="h-3.5" />
                            <x-skeleton.line width="w-20" height="h-3.5" />
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <x-skeleton.line width="w-full" height="h-8" />
                            <x-skeleton.line width="w-full" height="h-8" />
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- 2. Mobile Trainer Sessions -->
        <div data-skeleton-variant="mobile-trainer-sessions" class="hidden space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3 space-y-1.5">
                <x-skeleton.line width="w-56" height="h-6" rounded="rounded-lg" />
                <x-skeleton.line width="w-64" height="h-3" />
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#E5E7EB]">
                    <x-skeleton.line width="w-32" height="h-6" />
                    <x-skeleton.line width="w-28" height="h-7" />
                </div>
                <x-skeleton.calendar mode="calendar" view="month" />
            </div>
        </div>

        <!-- 3. Mobile Trainer Card -->
        <div data-skeleton-variant="mobile-card" class="hidden space-y-4">
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-5 shadow-sm space-y-5">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                    <div class="space-y-1.5 flex-1">
                        <x-skeleton.line width="w-36" height="h-4" />
                        <x-skeleton.line width="w-24" height="h-2.5" />
                    </div>
                </div>
                <div class="mx-auto w-44 h-44 rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] p-3">
                    <x-skeleton.qr-box :mobile="true" />
                </div>
                <div class="border-t border-[#F1F2F4] pt-3 flex justify-between">
                    <x-skeleton.line width="w-24" height="h-2.5" />
                    <x-skeleton.line width="w-24" height="h-2.5" />
                </div>
            </div>
            <div class="grid grid-cols-3 divide-x divide-[#E5E7EB] rounded-2xl border border-[#E5E7EB] bg-white">
                @for ($i = 0; $i < 3; $i++)
                    <div class="p-3.5 space-y-1.5 text-center">
                        <x-skeleton.line width="w-12" height="h-2.5" class="mx-auto" />
                        <x-skeleton.line width="w-16" height="h-4" class="mx-auto" />
                    </div>
                @endfor
            </div>
        </div>

        <!-- 4. Mobile Trainer Clients -->
        <div data-skeleton-variant="mobile-trainer-clients" data-skeleton-default class="hidden space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3 space-y-1.5">
                <x-skeleton.line width="w-48" height="h-6" rounded="rounded-lg" />
                <x-skeleton.line width="w-60" height="h-3" />
            </div>
            <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-3 divide-x divide-[#E5E7EB] text-center">
                @for ($i = 0; $i < 3; $i++)
                    <div class="p-3 space-y-1.5">
                        <x-skeleton.line width="w-12" height="h-2.5" class="mx-auto" />
                        <x-skeleton.line width="w-10" height="h-6" rounded="rounded-lg" class="mx-auto" />
                        <x-skeleton.line width="w-14" height="h-2.5" class="mx-auto" />
                    </div>
                @endfor
            </div>
            <x-skeleton.line width="w-full" height="h-9" />
            <div class="flex gap-1.5">
                <x-skeleton.line width="w-20" height="h-7" />
                <x-skeleton.line width="w-24" height="h-7" />
                <x-skeleton.line width="w-24" height="h-7" />
            </div>
            <div class="space-y-3">
                @for ($i = 0; $i < 3; $i++)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-3">
                        <div class="flex items-start justify-between gap-2.5">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="h-10 w-10 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                                <div class="space-y-1.5 flex-1">
                                    <x-skeleton.line width="w-36" height="h-4" />
                                    <x-skeleton.line width="w-24" height="h-3" />
                                </div>
                            </div>
                            <x-skeleton.line width="w-16" height="h-6" />
                        </div>
                        <div class="h-1.5 w-full animate-pulse rounded-full bg-[#E5E7EB]/80"></div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- 5. Mobile Trainer Commissions -->
        <div data-skeleton-variant="mobile-trainer-commissions" class="hidden space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3.5 space-y-1.5">
                <x-skeleton.line width="w-48" height="h-6" rounded="rounded-lg" />
                <x-skeleton.line width="w-64" height="h-3" />
            </div>
            <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-2 divide-y divide-[#E5E7EB] overflow-hidden">
                @for ($i = 0; $i < 4; $i++)
                    <div class="p-4 space-y-2 {{ $i % 2 === 0 ? 'border-r border-[#E5E7EB]' : '' }}">
                        <x-skeleton.line width="w-20" height="h-2.5" />
                        <x-skeleton.line width="w-24" height="h-5" rounded="rounded-lg" />
                        <x-skeleton.line width="w-16" height="h-2.5" />
                    </div>
                @endfor
            </div>
            <div class="rounded-2xl bg-white p-3 border border-[#E5E7EB] flex gap-2">
                <x-skeleton.line width="w-full" height="h-8" class="flex-1" />
                <x-skeleton.line width="w-16" height="h-8" />
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white shadow-sm divide-y divide-[#F1F2F4]">
                @for ($i = 0; $i < 3; $i++)
                    <div class="p-4 flex items-center justify-between">
                        <div class="space-y-1.5">
                            <x-skeleton.line width="w-28" height="h-3.5" />
                            <x-skeleton.line width="w-36" height="h-2.5" />
                        </div>
                        <x-skeleton.line width="w-20" height="h-4" />
                    </div>
                @endfor
            </div>
        </div>

        <!-- 6. Mobile Profile -->
        <div data-skeleton-variant="mobile-profile" class="hidden space-y-4">
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm flex items-center gap-3.5">
                <div class="h-14 w-14 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                <div class="space-y-2 flex-1">
                    <x-skeleton.line width="w-36" height="h-4" />
                    <x-skeleton.line width="w-44" height="h-3" />
                </div>
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-3">
                @for ($i = 0; $i < 4; $i++)
                    <x-skeleton.line width="w-full" height="h-10" rounded="rounded-xl" />
                @endfor
            </div>
        </div>
    </div>

@else
    <!-- ==================== MOBILE MEMBER & GUEST SKELETONS ==================== -->
    <div {{ $attributes->merge(['class' => 'w-full']) }} aria-hidden="true">

        <!-- 1. Mobile Member Dashboard -->
        <div data-skeleton-variant="mobile-member-dashboard" class="hidden space-y-5">
            <div class="space-y-2">
                <x-skeleton.line width="w-32" height="h-3" />
                <x-skeleton.line width="w-48" height="h-7" rounded="rounded-lg" />
                <x-skeleton.line width="w-full" height="h-3" />
            </div>

            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 shrink-0 animate-pulse rounded-xl bg-[#E5E7EB]/85"></div>
                    <div class="space-y-1.5">
                        <x-skeleton.line width="w-24" height="h-2.5" />
                        <x-skeleton.line width="w-40" height="h-4" />
                    </div>
                </div>
                <div class="h-8 w-8 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
            </div>

            <x-skeleton.kpi-grid :cols="2" :mobile="true" />

            <div class="space-y-3">
                <x-skeleton.line width="w-36" height="h-3.5" />
                @for ($i = 0; $i < 3; $i++)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 flex-1">
                            <div class="h-10 w-10 shrink-0 animate-pulse rounded-xl bg-[#E5E7EB]/85"></div>
                            <div class="space-y-1.5 flex-1">
                                <x-skeleton.line width="w-36" height="h-4" />
                                <x-skeleton.line width="w-44" height="h-3" />
                            </div>
                        </div>
                        <x-skeleton.line width="w-16" height="h-7" />
                    </div>
                @endfor
            </div>
        </div>

        <!-- 2. Mobile Digital Card -->
        <div data-skeleton-variant="mobile-card" class="hidden space-y-4">
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-5 shadow-sm space-y-5">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                    <div class="space-y-1.5 flex-1">
                        <x-skeleton.line width="w-40" height="h-4" />
                        <x-skeleton.line width="w-24" height="h-2.5" />
                    </div>
                </div>
                <div class="mx-auto w-44 h-44 rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7] p-3">
                    <x-skeleton.qr-box :mobile="true" />
                </div>
                <div class="border-t border-[#F1F2F4] pt-3 flex justify-between">
                    <x-skeleton.line width="w-24" height="h-2.5" />
                    <x-skeleton.line width="w-24" height="h-2.5" />
                </div>
            </div>
        </div>

        <!-- 3. Mobile Member PT Sessions Index -->
        <div data-skeleton-variant="mobile-member-sessions" class="hidden space-y-4">
            <div class="space-y-1.5">
                <x-skeleton.line width="w-44" height="h-7" rounded="rounded-lg" />
                <x-skeleton.line width="w-full" height="h-3" />
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-3">
                <x-skeleton.line width="w-24" height="h-2.5" />
                <x-skeleton.line width="w-36" height="h-7" rounded="rounded-lg" />
                <div class="h-2 w-full animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
            </div>
            <x-skeleton.line width="w-full" height="h-12" rounded="rounded-2xl" />
            <x-skeleton.kpi-grid :cols="3" :mobile="true" />
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-4 shadow-sm">
                <x-skeleton.calendar mode="calendar" view="month" />
            </div>
        </div>

        <!-- 4. Mobile PT Booking / Reschedule -->
        <div data-skeleton-variant="mobile-pt-booking" class="hidden space-y-4">
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm flex items-center gap-3">
                <div class="h-11 w-11 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                <div class="space-y-1.5 flex-1">
                    <x-skeleton.line width="w-36" height="h-4" />
                    <x-skeleton.line width="w-28" height="h-3" />
                </div>
            </div>
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-4 shadow-sm">
                <x-skeleton.calendar mode="calendar" view="month" />
            </div>
            <div class="rounded-3xl border border-[#E5E7EB] bg-white p-4 shadow-sm">
                <x-skeleton.slots :mobile="true" />
            </div>
        </div>

        <!-- 5. Mobile Riwayat Transaksi -->
        <div data-skeleton-variant="mobile-member-history" class="hidden space-y-4">
            <div class="space-y-1.5">
                <x-skeleton.line width="w-48" height="h-7" rounded="rounded-lg" />
                <x-skeleton.line width="w-64" height="h-3" />
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-3.5 shadow-sm space-y-3">
                <x-skeleton.line width="w-full" height="h-9" />
                <div class="flex gap-2">
                    <x-skeleton.line width="w-1/2" height="h-8" />
                    <x-skeleton.line width="w-1/2" height="h-8" />
                </div>
            </div>
            <div class="space-y-3">
                @for ($i = 0; $i < 3; $i++)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-2.5">
                        <div class="flex justify-between">
                            <x-skeleton.line width="w-28" height="h-3" />
                            <x-skeleton.line width="w-20" height="h-5" />
                        </div>
                        <x-skeleton.line width="w-44" height="h-4" />
                        <div class="border-t border-[#F1F2F4] pt-2 flex justify-between">
                            <x-skeleton.line width="w-24" height="h-3.5" />
                            <x-skeleton.line width="w-16" height="h-3.5" />
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- 6. Mobile Profile -->
        <div data-skeleton-variant="mobile-profile" class="hidden space-y-4">
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm flex items-center gap-3.5">
                <div class="h-14 w-14 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                <div class="space-y-2 flex-1">
                    <x-skeleton.line width="w-36" height="h-4" />
                    <x-skeleton.line width="w-44" height="h-3" />
                </div>
            </div>
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-3">
                @for ($i = 0; $i < 4; $i++)
                    <x-skeleton.line width="w-full" height="h-10" rounded="rounded-xl" />
                @endfor
            </div>
        </div>

        <!-- 7. Default Mobile Cards (Paket Membership, Paket PT, Landing) -->
        <div data-skeleton-variant="mobile-cards" data-skeleton-default class="hidden space-y-4">
            <div class="space-y-1.5">
                <x-skeleton.line width="w-48" height="h-7" rounded="rounded-lg" />
                <x-skeleton.line width="w-64" height="h-3" />
            </div>
            @for ($i = 0; $i < 3; $i++)
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <x-skeleton.line width="w-32" height="h-5" rounded="rounded-lg" />
                        <x-skeleton.line width="w-16" height="h-5" />
                    </div>
                    <x-skeleton.line width="w-40" height="h-6" rounded="rounded-lg" />
                    <x-skeleton.line width="w-full" height="h-3" />
                    <x-skeleton.line width="w-full" height="h-10" />
                </div>
            @endfor
        </div>
    </div>
@endif
