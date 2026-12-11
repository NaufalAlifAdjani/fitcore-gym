<x-app-layout>
    <div
        x-data="{
            showDeleteModal: false,
            selectedVisit: null,
            openDelete(visit) {
                this.selectedVisit = visit;
                this.showDeleteModal = true;
            }
        }"
        class="min-h-screen bg-[#F6F6F7] px-4 py-8 text-[#16151A] sm:px-6 lg:px-10"
    >
        <div class="mx-auto max-w-[1600px] space-y-6">
            <!-- 1. Editorial Header -->
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold tracking-tight text-[#16151A]">
                        Tamu Harian &amp; Day Pass (Walk-In)
                    </h1>
                    <p class="mt-1 font-inter text-sm text-[#565A66]">
                        Catat pengunjung gym yang datang langsung tanpa membuat akun website, lengkap dengan pembayaran di tempat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a
                        href="{{ route('admin.checkin.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-[#E5E7EB] bg-white px-4 py-2.5 font-inter text-xs font-bold text-[#16151A] shadow-sm transition hover:border-[#FF5722] hover:text-[#FF5722]"
                    >
                        <span>Ke Scanner Check-in</span>
                    </a>
                    <a
                        href="{{ route('admin.walk-in.export', request()->only(['search', 'payment_method', 'start_date', 'end_date'])) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-[#E5E7EB] bg-white px-4 py-2.5 font-inter text-xs font-bold text-[#16151A] shadow-sm transition hover:border-[#FF5722] hover:text-[#FF5722]"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm text-rose-800">
                    <p class="font-bold">Gagal mencatat tamu harian:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 2. Separated Metric Cards (4 Columns) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Tamu Hari Ini</span>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#565A66]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2 tabular-nums">
                        <span class="font-poppins text-3xl font-extrabold text-[#16151A]">{{ number_format($todayCount) }}</span>
                        <span class="text-xs font-medium text-[#565A66]">kunjungan</span>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Presensi walk-in hari ini
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Pendapatan Hari Ini</span>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#FF5722]/20 bg-[#FF5722]/10 text-[#FF5722]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 9v1m9-5a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tabular-nums">
                        Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Pembayaran di kasir hari ini
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Tamu Bulan Ini</span>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#565A66]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2 tabular-nums">
                        <span class="font-poppins text-3xl font-extrabold text-[#16151A]">{{ number_format($monthCount) }}</span>
                        <span class="text-xs font-medium text-[#565A66]">pengunjung</span>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Akumulasi bulan berjalan
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Pendapatan Bulan Ini</span>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#565A66]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tabular-nums">
                        Rp {{ number_format($monthRevenue, 0, ',', '.') }}
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66] tabular-nums">
                        Tarif default: Rp {{ number_format($defaultPrice, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- 3. Main Grid: Quick Entry Form + History Table -->
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-12 items-start">
                <!-- Quick Entry Form -->
                <div class="xl:col-span-4">
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm">
                        <div class="mb-5 border-b border-[#E5E7EB] pb-4">
                            <h2 class="font-poppins text-base font-bold text-[#16151A]">Catat Tamu Harian</h2>
                            <p class="mt-0.5 text-xs text-[#565A66]">Input cepat pengunjung sekali datang (tanpa akun website).</p>
                        </div>

                        <form method="POST" action="{{ route('admin.walk-in.store') }}" class="space-y-4">
                            @csrf

                            <div>
                                <label for="guest_name" class="mb-1 block text-xs font-bold text-[#16151A]">Nama Tamu *</label>
                                <input
                                    id="guest_name"
                                    type="text"
                                    name="guest_name"
                                    value="{{ old('guest_name') }}"
                                    required
                                    placeholder="Contoh: Andi Pratama"
                                    class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition"
                                >
                            </div>

                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div>
                                    <label for="phone" class="mb-1 block text-xs font-bold text-[#16151A]">No. HP (Opsional)</label>
                                    <input
                                        id="phone"
                                        type="text"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        placeholder="0812xxxxxxxx"
                                        class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition"
                                    >
                                </div>
                                <div>
                                    <label for="gender" class="mb-1 block text-xs font-bold text-[#16151A]">Jenis Kelamin</label>
                                    <select
                                        id="gender"
                                        name="gender"
                                        class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition cursor-pointer"
                                    >
                                        <option value="">-- Opsional --</option>
                                        <option value="Laki-laki" @selected(old('gender') === 'Laki-laki')>Laki-laki</option>
                                        <option value="Perempuan" @selected(old('gender') === 'Perempuan')>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div>
                                    <label for="amount" class="mb-1 block text-xs font-bold text-[#16151A]">Nominal (Rp) *</label>
                                    <input
                                        id="amount"
                                        type="number"
                                        name="amount"
                                        min="0"
                                        step="1000"
                                        value="{{ old('amount', $defaultPrice) }}"
                                        required
                                        class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm font-bold text-[#16151A] tabular-nums focus:border-[#FF5722] focus:bg-white focus:outline-none transition"
                                    >
                                </div>
                                <div>
                                    <label for="payment_method" class="mb-1 block text-xs font-bold text-[#16151A]">Metode Bayar *</label>
                                    <select
                                        id="payment_method"
                                        name="payment_method"
                                        required
                                        class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition cursor-pointer"
                                    >
                                        @foreach ($paymentMethods as $method)
                                            <option value="{{ $method->value }}" @selected(old('payment_method', 'cash') === $method->value)>
                                                {{ $method->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="notes" class="mb-1 block text-xs font-bold text-[#16151A]">Catatan (Opsional)</label>
                                <input
                                    id="notes"
                                    type="text"
                                    name="notes"
                                    value="{{ old('notes') }}"
                                    placeholder="Mis. promo teman member, sewa handuk"
                                    class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition"
                                >
                            </div>

                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-full bg-[#FF5722] px-5 py-3 font-poppins text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#E64A19]"
                            >
                                Simpan &amp; Check-In Tamu
                            </button>
                        </form>
                    </div>
                </div>

                <!-- History Table -->
                <div class="xl:col-span-8">
                    <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm">
                        <div class="border-b border-[#E5E7EB] px-6 py-4">
                            <form method="GET" action="{{ route('admin.walk-in.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-5">
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari nama / struk / HP..."
                                    class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-medium text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none"
                                >
                                <select
                                    name="payment_method"
                                    onchange="this.form.submit()"
                                    class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none cursor-pointer"
                                >
                                    <option value="">Semua Metode</option>
                                    @foreach ($paymentMethods as $method)
                                        <option value="{{ $method->value }}" @selected(request('payment_method') === $method->value)>
                                            {{ $method->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <input
                                    type="date"
                                    name="start_date"
                                    value="{{ request('start_date') }}"
                                    class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none tabular-nums"
                                >
                                <input
                                    type="date"
                                    name="end_date"
                                    value="{{ request('end_date') }}"
                                    class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none tabular-nums"
                                >
                                <div class="flex items-center gap-2">
                                    <button type="submit" class="flex-1 cursor-pointer rounded-full bg-[#16151A] px-4 py-2 text-xs font-bold text-white hover:bg-black transition">
                                        Filter
                                    </button>
                                    @if (request()->hasAny(['search', 'payment_method', 'start_date', 'end_date']))
                                        <a href="{{ route('admin.walk-in.index') }}" class="rounded-full border border-[#E5E7EB] bg-white px-4 py-2 text-xs font-semibold text-[#565A66] hover:bg-gray-50 transition">
                                            Reset
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>

                        <x-skeleton.results-zone type="table" :rows="5" :cols="4" :show-header="false">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-sm">
                                <thead class="bg-[#FAFAFA] text-[11px] font-bold uppercase tracking-wider text-[#565A66] font-inter">
                                    <tr>
                                        <th class="px-6 py-3.5">Struk &amp; Waktu</th>
                                        <th class="px-5 py-3.5">Tamu</th>
                                        <th class="px-5 py-3.5">Pembayaran</th>
                                        <th class="px-5 py-3.5">Petugas</th>
                                        @can('delete-walk-in')
                                            <th class="px-6 py-3.5 text-right">Aksi</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F1F2F4] bg-white">
                                    @forelse ($visits as $visit)
                                        <tr class="transition hover:bg-[#FAFAFA]">
                                            <td class="px-6 py-4">
                                                <p class="font-mono text-xs font-bold text-[#16151A]">{{ $visit->invoice_code }}</p>
                                                <p class="mt-0.5 text-xs text-[#565A66] tabular-nums">
                                                    {{ $visit->visit_date?->translatedFormat('d M Y') }} &bull; {{ $visit->checked_in_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                                </p>
                                            </td>
                                            <td class="px-5 py-4">
                                                <p class="font-poppins font-bold text-sm text-[#16151A]">{{ $visit->guest_name }}</p>
                                                <p class="text-xs text-[#565A66] tabular-nums">
                                                    {{ $visit->phone ?: 'Tanpa No. HP' }}
                                                    @if ($visit->gender)
                                                        &bull; {{ $visit->gender }}
                                                    @endif
                                                </p>
                                                @if ($visit->notes)
                                                    <p class="mt-0.5 text-[11px] italic text-[#565A66]">"{{ $visit->notes }}"</p>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4">
                                                <p class="font-poppins font-bold text-sm text-[#16151A] tabular-nums">Rp {{ number_format($visit->amount, 0, ',', '.') }}</p>
                                                <span class="mt-1 inline-flex rounded-full bg-orange-50 border border-orange-200 px-2.5 py-0.5 text-[11px] font-bold text-[#FF5722]">
                                                    {{ $visit->payment_method?->label() ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4 text-xs font-medium text-[#565A66]">
                                                {{ $visit->recordedBy?->name ?? 'System' }}
                                            </td>
                                            @can('delete-walk-in')
                                                <td class="px-6 py-4 text-right">
                                                    <button
                                                        type="button"
                                                        @click="openDelete(@js([
                                                            'invoice_code' => $visit->invoice_code,
                                                            'guest_name' => $visit->guest_name,
                                                            'delete_url' => route('admin.walk-in.destroy', $visit),
                                                        ]))"
                                                        class="cursor-pointer rounded-full border border-rose-200 bg-rose-50 px-3.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                                    >
                                                        Hapus
                                                    </button>
                                                </td>
                                            @endcan
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ auth()->user()->can('delete-walk-in') ? 5 : 4 }}" class="px-6 py-12 text-center text-xs font-medium text-[#565A66]">
                                                Belum ada catatan tamu harian pada filter ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($visits->hasPages())
                            <div class="border-t border-[#E5E7EB] px-6 py-4">
                                {{ $visits->links() }}
                            </div>
                        @endif
                        </x-skeleton.results-zone>
                    </div>
                </div>
            </div>
        </div>

        @can('delete-walk-in')
            <!-- Modal Konfirmasi Hapus Walk-In -->
            <div x-cloak x-show="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-[#16151A]/50 p-4 backdrop-blur-sm">
                <div @click.outside="showDeleteModal = false" class="w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-2xl">
                    <h2 class="font-poppins text-lg font-extrabold text-[#16151A]">Hapus Catatan Tamu Harian?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#565A66]">
                        Anda akan menghapus transaksi <span class="font-mono font-bold text-[#16151A]" x-text="selectedVisit?.invoice_code"></span> atas nama <span class="font-bold text-[#16151A]" x-text="selectedVisit?.guest_name"></span>.
                    </p>
                    <form method="POST" :action="selectedVisit?.delete_url" class="mt-6 flex items-center justify-end gap-2.5">
                        @csrf
                        @method('DELETE')
                        <button type="button" @click="showDeleteModal = false" class="cursor-pointer rounded-full border border-[#E5E7EB] bg-white px-5 py-2.5 text-xs font-bold text-[#565A66] hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="cursor-pointer rounded-full bg-rose-600 px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-rose-700 transition">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    </div>
</x-app-layout>
