<x-app-layout>
    <div class="min-h-screen bg-[#F6F6F7] px-4 py-8 text-[#16151A] sm:px-6 lg:px-10">
        <div class="mx-auto max-w-[1600px] space-y-6">
            <!-- 1. Editorial Header -->
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold tracking-tight text-[#16151A]">
                        Log Aktivitas &amp; Shift Jaga Admin
                    </h1>
                    <p class="mt-1 font-inter text-sm text-[#565A66]">
                        Pantau kehadiran shift jaga, rekap verifikasi pembayaran, check-in, dan serah-terima kasir Walk-In per petugas.
                    </p>
                </div>

                <a
                    href="{{ route('admin.activity-logs.export', request()->only(['date', 'scope', 'admin_id', 'category', 'search'])) }}"
                    class="inline-flex w-fit shrink-0 items-center justify-center gap-2 rounded-full border border-[#E5E7EB] bg-white px-5 py-2.5 font-inter text-xs font-bold text-[#16151A] shadow-sm transition hover:border-[#FF5722] hover:text-[#FF5722]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>Export Log (CSV)</span>
                </a>
            </div>

            <!-- 2. Separated Metric Cards (4 Columns) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Petugas Sedang Jaga</span>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 font-poppins text-3xl font-extrabold text-[#16151A] tabular-nums">{{ number_format($onDutyCount) }}</div>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        {{ \Carbon\Carbon::parse($selectedDate)->locale('id')->translatedFormat('d M Y') }}
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Total Aktivitas Tercatat</span>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#565A66]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 font-poppins text-3xl font-extrabold text-[#16151A] tabular-nums">{{ number_format($totalDayLogs) }}</div>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Log aksi operasional
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Verifikasi Pembayaran</span>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#565A66]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 font-poppins text-3xl font-extrabold text-[#16151A] tabular-nums">{{ number_format($totalDayVerifications) }}</div>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Approve & reject transaksi
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Kas Tunai Walk-In</span>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#FF5722]/20 bg-[#FF5722]/10 text-[#FF5722]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tabular-nums">
                            Rp {{ number_format($totalDayWalkInCash, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Setoran tunai tanggal dipilih
                    </div>
                </div>
            </div>

            <!-- 3. Rekap Harian per Admin (Serah-Terima Shift) -->
            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-[#E5E7EB] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-poppins text-base font-bold text-[#16151A]">
                            Rekap Petugas Jaga ({{ \Carbon\Carbon::parse($selectedDate)->locale('id')->translatedFormat('d F Y') }})
                        </h2>
                        <p class="mt-0.5 text-xs text-[#565A66]">Ringkasan kehadiran shift, jumlah layanan, dan rincian kas Walk-In per petugas.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-sm">
                        <thead class="bg-[#FAFAFA] text-[11px] font-bold uppercase tracking-wider text-[#565A66] font-inter">
                            <tr>
                                <th class="px-6 py-3.5">Petugas</th>
                                <th class="px-6 py-3.5">Status Shift / Login</th>
                                <th class="px-6 py-3.5 text-center">Check-in</th>
                                <th class="px-6 py-3.5 text-center">Verifikasi Bayar</th>
                                <th class="px-6 py-3.5">Walk-In (Tunai / Non-Tunai)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F2F4] bg-white">
                            @forelse ($dailySummaries as $row)
                                <tr class="transition hover:bg-[#FAFAFA]">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-poppins font-bold text-sm text-[#16151A]">{{ $row['user']->name }}</span>
                                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase border {{ $row['user']->isOwner() ? 'bg-orange-50 text-[#FF5722] border-orange-200' : 'bg-[#F6F6F7] text-[#565A66] border-[#E5E7EB]' }}">
                                                {{ $row['user']->role }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-[#565A66] mt-0.5">{{ $row['user']->email }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        @if ($row['is_on_duty'])
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Sedang Jaga
                                            </span>
                                        @elseif ($row['first_login'])
                                            <span class="inline-flex rounded-full bg-gray-100 border border-[#E5E7EB] px-2.5 py-0.5 text-[11px] font-bold text-[#565A66]">
                                                Selesai Jaga
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-orange-50 border border-orange-200 px-2.5 py-0.5 text-[11px] font-bold text-[#FF5722]">
                                                Aktif (Sesi Sebelumnya)
                                            </span>
                                        @endif
                                        <p class="mt-1.5 text-[11px] text-[#565A66] tabular-nums">
                                            Login: <strong class="text-[#16151A]">{{ $row['first_login']?->timezone('Asia/Jakarta')->format('H:i') ?? '-' }}</strong>
                                            &bull; Logout: <strong class="text-[#16151A]">{{ $row['last_logout']?->timezone('Asia/Jakarta')->format('H:i') ?? '-' }}</strong>
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-center font-poppins text-sm font-bold text-[#16151A] tabular-nums">
                                        {{ $row['checkin_count'] }}
                                    </td>
                                    <td class="px-6 py-4 text-center text-xs tabular-nums">
                                        <span class="font-bold text-emerald-600">{{ $row['payment_approved_count'] }} Approve</span>
                                        <span class="mx-1 text-[#E5E7EB]">|</span>
                                        <span class="font-bold text-rose-600">{{ $row['payment_rejected_count'] }} Reject</span>
                                    </td>
                                    <td class="px-6 py-4 text-xs tabular-nums">
                                        <p class="font-bold text-[#16151A]">
                                            {{ $row['walk_in_count'] }} Tamu &bull; Total Rp {{ number_format($row['walk_in_total'], 0, ',', '.') }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-[#565A66]">
                                            Tunai: <strong class="text-emerald-700">Rp {{ number_format($row['walk_in_cash'], 0, ',', '.') }}</strong>
                                            &bull; QRIS/Transfer: <strong class="text-[#16151A]">Rp {{ number_format($row['walk_in_non_cash'], 0, ',', '.') }}</strong>
                                        </p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-xs font-medium text-[#565A66]">
                                        Belum ada aktivitas petugas yang tercatat pada tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 4. Timeline Aktivitas Lengkap -->
            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm">
                <div class="border-b border-[#E5E7EB] px-6 py-4">
                    <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-6">
                        <input
                            type="date"
                            name="date"
                            value="{{ $selectedDate }}"
                            class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none tabular-nums"
                        >
                        <select
                            name="scope"
                            onchange="this.form.submit()"
                            class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none cursor-pointer"
                        >
                            <option value="day" @selected(request('scope', 'day') !== 'all')>Hanya Tanggal Dipilih</option>
                            <option value="all" @selected(request('scope') === 'all')>Semua Tanggal (Timeline)</option>
                        </select>
                        <select
                            name="admin_id"
                            onchange="this.form.submit()"
                            class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none cursor-pointer"
                        >
                            <option value="">Semua Petugas</option>
                            @foreach ($staffUsers as $staff)
                                <option value="{{ $staff->id }}" @selected((string) request('admin_id') === (string) $staff->id)>
                                    {{ $staff->name }} ({{ ucfirst($staff->role) }})
                                </option>
                            @endforeach
                        </select>
                        <select
                            name="category"
                            onchange="this.form.submit()"
                            class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none cursor-pointer"
                        >
                            <option value="">Semua Kategori</option>
                            <option value="auth" @selected(request('category') === 'auth')>Shift / Login</option>
                            <option value="checkin" @selected(request('category') === 'checkin')>Check-in</option>
                            <option value="walk_in" @selected(request('category') === 'walk_in')>Walk-In</option>
                            <option value="payment" @selected(request('category') === 'payment')>Verifikasi Bayar</option>
                            <option value="member" @selected(request('category') === 'member')>Manajemen Member</option>
                        </select>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari deskripsi / nama..."
                            class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-medium text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none"
                        >
                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 cursor-pointer rounded-full bg-[#16151A] px-4 py-2 text-xs font-bold text-white hover:bg-black transition">
                                Filter
                            </button>
                            @if (request()->hasAny(['date', 'scope', 'admin_id', 'category', 'search']))
                                <a href="{{ route('admin.activity-logs.index') }}" class="rounded-full border border-[#E5E7EB] bg-white px-4 py-2 text-xs font-semibold text-[#565A66] hover:bg-gray-50 transition">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <x-skeleton.results-zone type="table" :rows="6" :cols="5" :show-header="false">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-xs">
                        <thead class="bg-[#FAFAFA] text-[11px] font-bold uppercase tracking-wider text-[#565A66] font-inter">
                            <tr>
                                <th class="px-6 py-3.5">Waktu</th>
                                <th class="px-6 py-3.5">Petugas</th>
                                <th class="px-6 py-3.5">Kategori &amp; Aksi</th>
                                <th class="px-6 py-3.5">Deskripsi Aktivitas</th>
                                <th class="px-6 py-3.5">IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F2F4] bg-white">
                            @forelse ($logs as $log)
                                <tr class="transition hover:bg-[#FAFAFA]">
                                    <td class="whitespace-nowrap px-6 py-3.5 font-mono text-[#565A66] tabular-nums">
                                        <p class="font-bold text-[#16151A]">{{ $log->logged_at?->timezone('Asia/Jakarta')->format('H:i:s') }} WIB</p>
                                        <p class="text-[11px]">{{ $log->activity_date?->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <p class="font-semibold text-[#16151A]">{{ $log->actor?->name ?? 'Akun Terhapus' }}</p>
                                        <span class="text-[10px] font-bold uppercase text-[#565A66]">{{ $log->actor_role }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3.5">
                                        @php
                                            $badgeClass = match ($log->category) {
                                                'auth' => 'bg-gray-100 text-[#565A66] border-gray-200',
                                                'checkin' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'walk_in' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                'payment' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'member' => 'bg-orange-50 text-[#FF5722] border-orange-200',
                                                default => 'bg-gray-100 text-gray-700 border-gray-200',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $badgeClass }}">
                                            {{ $log->actionLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-sm text-[#16151A]">
                                        {{ $log->description }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3.5 font-mono text-[11px] text-[#565A66]">
                                        {{ $log->ip_address ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-xs font-medium text-[#565A66]">
                                        Belum ada log aktivitas yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="border-t border-[#E5E7EB] px-6 py-4">
                        {{ $logs->links() }}
                    </div>
                @endif
                </x-skeleton.results-zone>
            </div>
        </div>
    </div>
</x-app-layout>
