<x-app-layout>
    <div class="min-h-screen bg-[#F6F6F7] px-4 py-8 text-[#16151A] sm:px-6 lg:px-10">
        <div class="mx-auto max-w-[1600px] space-y-8">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <nav class="mb-1 flex items-center gap-2 text-xs font-medium text-[#565A66]">
                        <a href="{{ route('admin.dashboard') }}" class="transition hover:text-[#FF5722]">Owner</a>
                        <span>/</span>
                        <span class="font-semibold text-[#16151A]">Log Aktivitas Admin</span>
                    </nav>
                    <h1 class="font-poppins text-3xl font-extrabold tracking-tight text-[#16151A]">
                        Log Aktivitas &amp; Shift Jaga Admin
                    </h1>
                    <p class="mt-1 font-inter text-sm text-[#565A66]">
                        Pantau siapa yang jaga hari ini, rekap verifikasi pembayaran, check-in, dan serah-terima uang kasir Walk-In per petugas.
                    </p>
                </div>

                <a
                    href="{{ route('admin.activity-logs.export', request()->only(['date', 'scope', 'admin_id', 'category', 'search'])) }}"
                    class="inline-flex w-fit items-center justify-center gap-2 rounded-full border border-[#FF5722]/30 bg-white px-5 py-2.5 font-inter text-xs font-bold text-[#FF5722] shadow-xs transition hover:border-[#FF5722] hover:bg-[#FF5722] hover:text-white"
                >
                    <span>Export Log (CSV)</span>
                </a>
            </div>

            <!-- Summary Cards for Selected Date -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Petugas Sedang Jaga</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-emerald-600">{{ number_format($onDutyCount) }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Login aktif pada {{ \Carbon\Carbon::parse($selectedDate)->locale('id')->translatedFormat('d M Y') }}</p>
                </div>
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Total Aktivitas Tercatat</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-[#16151A]">{{ number_format($totalDayLogs) }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Aksi operasional pada tanggal dipilih</p>
                </div>
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Verifikasi Pembayaran</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-indigo-600">{{ number_format($totalDayVerifications) }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Approve / Reject transfer pada tanggal ini</p>
                </div>
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Kas Tunai Walk-In</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-[#FF5722]">Rp {{ number_format($totalDayWalkInCash, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Total uang tunai kasir yang harus disetor</p>
                </div>
            </div>

            <!-- Rekap Harian per Admin (Serah-Terima Shift) -->
            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-xs">
                <div class="flex flex-col gap-2 border-b border-[#E5E7EB] p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-poppins text-lg font-bold text-[#16151A]">
                            Rekap Petugas Jaga ({{ \Carbon\Carbon::parse($selectedDate)->locale('id')->translatedFormat('d F Y') }})
                        </h2>
                        <p class="text-xs text-[#565A66]">Ringkasan kehadiran shift, jumlah layanan, dan rincian kas Walk-In per petugas.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-sm">
                        <thead class="bg-[#F9FAFB] text-xs font-bold uppercase tracking-wider text-[#565A66]">
                            <tr>
                                <th class="px-5 py-3.5">Petugas</th>
                                <th class="px-5 py-3.5">Status Shift / Login</th>
                                <th class="px-5 py-3.5 text-center">Check-in</th>
                                <th class="px-5 py-3.5 text-center">Verifikasi Bayar</th>
                                <th class="px-5 py-3.5">Walk-In (Tunai / Non-Tunai)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB] bg-white">
                            @forelse ($dailySummaries as $row)
                                <tr class="hover:bg-[#F9FAFB]/70">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="font-semibold text-[#16151A]">{{ $row['user']->name }}</span>
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $row['user']->isOwner() ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                                {{ $row['user']->role }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-[#565A66]">{{ $row['user']->email }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-xs">
                                        @if ($row['is_on_duty'])
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                                                Sedang Jaga
                                            </span>
                                        @elseif ($row['first_login'])
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 font-bold text-slate-600">
                                                Selesai Jaga
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-orange-50 px-2.5 py-0.5 font-bold text-[#FF5722]">
                                                Aktif (Sesi Sebelumnya)
                                            </span>
                                        @endif
                                        <p class="mt-1 text-[11px] text-[#565A66]">
                                            Login: <strong>{{ $row['first_login']?->format('H:i') ?? '-' }}</strong>
                                            • Logout: <strong>{{ $row['last_logout']?->format('H:i') ?? '-' }}</strong>
                                        </p>
                                    </td>
                                    <td class="px-5 py-4 text-center font-poppins text-sm font-bold text-[#16151A]">
                                        {{ $row['checkin_count'] }}
                                    </td>
                                    <td class="px-5 py-4 text-center text-xs">
                                        <span class="font-bold text-emerald-600">{{ $row['payment_approved_count'] }} Approve</span>
                                        <span class="mx-1 text-slate-300">|</span>
                                        <span class="font-bold text-rose-600">{{ $row['payment_rejected_count'] }} Reject</span>
                                    </td>
                                    <td class="px-5 py-4 text-xs">
                                        <p class="font-bold text-[#16151A]">
                                            {{ $row['walk_in_count'] }} Tamu • Total Rp {{ number_format($row['walk_in_total'], 0, ',', '.') }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-[#565A66]">
                                            Tunai: <strong class="text-emerald-700">Rp {{ number_format($row['walk_in_cash'], 0, ',', '.') }}</strong>
                                            • QRIS/Transfer: <strong>Rp {{ number_format($row['walk_in_non_cash'], 0, ',', '.') }}</strong>
                                        </p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-[#565A66]">
                                        Belum ada aktivitas petugas yang tercatat pada tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Timeline Aktivitas Lengkap -->
            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-xs">
                <div class="border-b border-[#E5E7EB] p-5">
                    <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
                        <input
                            type="date"
                            name="date"
                            value="{{ $selectedDate }}"
                            class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3.5 py-2 text-xs font-semibold focus:border-[#FF5722] focus:bg-white focus:outline-none"
                        >
                        <select
                            name="scope"
                            class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
                        >
                            <option value="day" @selected(request('scope', 'day') !== 'all')>Hanya Tanggal Dipilih</option>
                            <option value="all" @selected(request('scope') === 'all')>Semua Tanggal (Timeline)</option>
                        </select>
                        <select
                            name="admin_id"
                            class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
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
                            class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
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
                            class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3.5 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
                        >
                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 cursor-pointer rounded-xl bg-[#16151A] px-3 py-2 text-xs font-bold text-white hover:bg-zinc-800">
                                Filter
                            </button>
                            @if (request()->hasAny(['date', 'scope', 'admin_id', 'category', 'search']))
                                <a href="{{ route('admin.activity-logs.index') }}" class="rounded-xl border border-[#E5E7EB] px-3 py-2 text-xs font-semibold text-[#565A66] hover:bg-gray-50">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-xs">
                        <thead class="bg-[#F9FAFB] font-bold uppercase tracking-wider text-[#565A66]">
                            <tr>
                                <th class="px-5 py-3.5">Waktu</th>
                                <th class="px-5 py-3.5">Petugas</th>
                                <th class="px-5 py-3.5">Kategori &amp; Aksi</th>
                                <th class="px-5 py-3.5">Deskripsi Aktivitas</th>
                                <th class="px-5 py-3.5">IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB] bg-white">
                            @forelse ($logs as $log)
                                <tr class="hover:bg-[#F9FAFB]/70">
                                    <td class="whitespace-nowrap px-5 py-3.5 font-mono text-[#565A66]">
                                        <p class="font-bold text-[#16151A]">{{ $log->logged_at?->format('H:i:s') }} WIB</p>
                                        <p class="text-[11px]">{{ $log->activity_date?->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-semibold text-[#16151A]">{{ $log->actor?->name ?? 'Akun Terhapus' }}</p>
                                        <span class="text-[10px] font-bold uppercase text-[#565A66]">{{ $log->actor_role }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        @php
                                            $badgeClass = match ($log->category) {
                                                'auth' => 'bg-slate-100 text-slate-700',
                                                'checkin' => 'bg-blue-50 text-blue-700',
                                                'walk_in' => 'bg-amber-50 text-amber-700',
                                                'payment' => 'bg-emerald-50 text-emerald-700',
                                                'member' => 'bg-purple-50 text-purple-700',
                                                default => 'bg-gray-100 text-gray-700',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $badgeClass }}">
                                            {{ $log->actionLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-sm text-[#16151A]">
                                        {{ $log->description }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 font-mono text-[11px] text-[#565A66]">
                                        {{ $log->ip_address ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-[#565A66]">
                                        Belum ada log aktivitas yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="border-t border-[#E5E7EB] px-5 py-4">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
