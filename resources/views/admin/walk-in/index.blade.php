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
        <div class="mx-auto max-w-[1600px] space-y-8">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <nav class="mb-1 flex items-center gap-2 text-xs font-medium text-[#565A66]">
                        <span>{{ auth()->user()->isOwner() ? 'Owner' : 'Admin' }}</span>
                        <span>/</span>
                        <span class="font-semibold text-[#16151A]">Tamu Harian (Walk-In)</span>
                    </nav>
                    <h1 class="font-poppins text-3xl font-extrabold tracking-tight text-[#16151A]">
                        Tamu Harian &amp; Day Pass (Walk-In)
                    </h1>
                    <p class="mt-1 font-inter text-sm text-[#565A66]">
                        Catat pengunjung gym yang datang langsung tanpa membuat akun website, lengkap dengan pembayaran di tempat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('admin.checkin.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-[#E5E7EB] bg-white px-4 py-2.5 font-inter text-xs font-bold text-[#16151A] shadow-xs transition hover:border-[#FF5722] hover:text-[#FF5722]"
                    >
                        <span>Ke Scanner Check-in</span>
                    </a>
                    <a
                        href="{{ route('admin.walk-in.export', request()->only(['search', 'payment_method', 'start_date', 'end_date'])) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-[#FF5722]/30 bg-white px-4 py-2.5 font-inter text-xs font-bold text-[#FF5722] shadow-xs transition hover:border-[#FF5722] hover:bg-[#FF5722] hover:text-white"
                    >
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

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Tamu Hari Ini</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-[#16151A]">{{ number_format($todayCount) }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Kunjungan walk-in hari ini</p>
                </div>
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Pendapatan Hari Ini</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-emerald-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Pembayaran langsung di kasir</p>
                </div>
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Tamu Bulan Ini</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-[#16151A]">{{ number_format($monthCount) }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Total pengunjung harian bulan ini</p>
                </div>
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#565A66]">Pendapatan Bulan Ini</p>
                    <p class="mt-2 font-poppins text-3xl font-extrabold text-[#FF5722]">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-[#565A66]">Tarif default: Rp {{ number_format($defaultPrice, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Main Grid: Quick Entry Form + History Table -->
            <div class="grid grid-cols-1 gap-8 xl:grid-cols-12">
                <!-- Quick Entry Form -->
                <div class="xl:col-span-4">
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                        <div class="mb-5 border-b border-[#E5E7EB] pb-4">
                            <h2 class="font-poppins text-lg font-bold text-[#16151A]">Catat Tamu Harian</h2>
                            <p class="mt-1 text-xs text-[#565A66]">Input cepat pengunjung sekali datang (tanpa akun website).</p>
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
                                    class="w-full rounded-xl border border-[#E5E7EB] px-3.5 py-2.5 text-sm focus:border-[#FF5722] focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20"
                                >
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="phone" class="mb-1 block text-xs font-bold text-[#16151A]">No. HP (Opsional)</label>
                                    <input
                                        id="phone"
                                        type="text"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        placeholder="0812xxxxxxxx"
                                        class="w-full rounded-xl border border-[#E5E7EB] px-3.5 py-2.5 text-sm focus:border-[#FF5722] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="gender" class="mb-1 block text-xs font-bold text-[#16151A]">Jenis Kelamin</label>
                                    <select
                                        id="gender"
                                        name="gender"
                                        class="w-full rounded-xl border border-[#E5E7EB] px-3.5 py-2.5 text-sm focus:border-[#FF5722] focus:outline-none"
                                    >
                                        <option value="">-- Opsional --</option>
                                        <option value="Laki-laki" @selected(old('gender') === 'Laki-laki')>Laki-laki</option>
                                        <option value="Perempuan" @selected(old('gender') === 'Perempuan')>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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
                                        class="w-full rounded-xl border border-[#E5E7EB] px-3.5 py-2.5 text-sm font-semibold focus:border-[#FF5722] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="payment_method" class="mb-1 block text-xs font-bold text-[#16151A]">Metode Bayar *</label>
                                    <select
                                        id="payment_method"
                                        name="payment_method"
                                        required
                                        class="w-full rounded-xl border border-[#E5E7EB] px-3.5 py-2.5 text-sm focus:border-[#FF5722] focus:outline-none"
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
                                    class="w-full rounded-xl border border-[#E5E7EB] px-3.5 py-2.5 text-sm focus:border-[#FF5722] focus:outline-none"
                                >
                            </div>

                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-xl bg-[#FF5722] px-5 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm shadow-[#FF5722]/25 transition hover:bg-[#E64A19]"
                            >
                                Simpan &amp; Check-In Tamu
                            </button>
                        </form>
                    </div>
                </div>

                <!-- History Table -->
                <div class="xl:col-span-8">
                    <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-xs">
                        <div class="border-b border-[#E5E7EB] p-5">
                            <form method="GET" action="{{ route('admin.walk-in.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari nama / struk / HP..."
                                    class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3.5 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
                                >
                                <select
                                    name="payment_method"
                                    class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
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
                                    class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
                                >
                                <input
                                    type="date"
                                    name="end_date"
                                    value="{{ request('end_date') }}"
                                    class="rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] px-3 py-2 text-xs focus:border-[#FF5722] focus:bg-white focus:outline-none"
                                >
                                <div class="flex items-center gap-2">
                                    <button type="submit" class="flex-1 cursor-pointer rounded-xl bg-[#16151A] px-3 py-2 text-xs font-bold text-white hover:bg-zinc-800">
                                        Filter
                                    </button>
                                    @if (request()->hasAny(['search', 'payment_method', 'start_date', 'end_date']))
                                        <a href="{{ route('admin.walk-in.index') }}" class="rounded-xl border border-[#E5E7EB] px-3 py-2 text-xs font-semibold text-[#565A66] hover:bg-gray-50">
                                            Reset
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-sm">
                                <thead class="bg-[#F9FAFB] text-xs font-bold uppercase tracking-wider text-[#565A66]">
                                    <tr>
                                        <th class="px-5 py-3.5">Struk &amp; Waktu</th>
                                        <th class="px-5 py-3.5">Tamu</th>
                                        <th class="px-5 py-3.5">Pembayaran</th>
                                        <th class="px-5 py-3.5">Petugas</th>
                                        @can('delete-walk-in')
                                            <th class="px-5 py-3.5 text-right">Aksi</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E5E7EB] bg-white">
                                    @forelse ($visits as $visit)
                                        <tr class="transition hover:bg-[#F9FAFB]/70">
                                            <td class="px-5 py-4">
                                                <p class="font-mono text-xs font-bold text-[#16151A]">{{ $visit->invoice_code }}</p>
                                                <p class="mt-0.5 text-xs text-[#565A66]">
                                                    {{ $visit->visit_date?->translatedFormat('d M Y') }} • {{ $visit->checked_in_at?->format('H:i') }} WIB
                                                </p>
                                            </td>
                                            <td class="px-5 py-4">
                                                <p class="font-semibold text-[#16151A]">{{ $visit->guest_name }}</p>
                                                <p class="text-xs text-[#565A66]">
                                                    {{ $visit->phone ?: 'Tanpa No. HP' }}
                                                    @if ($visit->gender)
                                                        • {{ $visit->gender }}
                                                    @endif
                                                </p>
                                                @if ($visit->notes)
                                                    <p class="mt-0.5 text-[11px] italic text-[#565A66]">"{{ $visit->notes }}"</p>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4">
                                                <p class="font-bold text-emerald-700">Rp {{ number_format($visit->amount, 0, ',', '.') }}</p>
                                                <span class="mt-1 inline-flex rounded-full bg-orange-50 px-2.5 py-0.5 text-[11px] font-bold text-[#FF5722]">
                                                    {{ $visit->payment_method?->label() ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4 text-xs text-[#565A66]">
                                                {{ $visit->recordedBy?->name ?? 'System' }}
                                            </td>
                                            @can('delete-walk-in')
                                                <td class="px-5 py-4 text-right">
                                                    <button
                                                        type="button"
                                                        @click="openDelete(@js([
                                                            'invoice_code' => $visit->invoice_code,
                                                            'guest_name' => $visit->guest_name,
                                                            'delete_url' => route('admin.walk-in.destroy', $visit),
                                                        ]))"
                                                        class="cursor-pointer rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                                    >
                                                        Hapus
                                                    </button>
                                                </td>
                                            @endcan
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ auth()->user()->can('delete-walk-in') ? 5 : 4 }}" class="px-6 py-12 text-center text-sm text-[#565A66]">
                                                Belum ada catatan tamu harian pada filter ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($visits->hasPages())
                            <div class="border-t border-[#E5E7EB] px-5 py-4">
                                {{ $visits->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @can('delete-walk-in')
            <!-- Modal Konfirmasi Hapus Walk-In -->
            <div x-cloak x-show="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-[#16151A]/50 p-4">
                <div @click.outside="showDeleteModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                    <h2 class="font-poppins text-lg font-bold text-[#16151A]">Hapus Catatan Tamu Harian?</h2>
                    <p class="mt-2 text-sm text-[#565A66]">
                        Anda akan menghapus transaksi <span class="font-mono font-bold text-[#16151A]" x-text="selectedVisit?.invoice_code"></span> atas nama <span class="font-bold text-[#16151A]" x-text="selectedVisit?.guest_name"></span>.
                    </p>
                    <form method="POST" :action="selectedVisit?.delete_url" class="mt-6 flex items-center justify-end gap-3">
                        @csrf
                        @method('DELETE')
                        <button type="button" @click="showDeleteModal = false" class="cursor-pointer rounded-xl border border-[#E5E7EB] px-4 py-2.5 text-xs font-semibold text-[#565A66] hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="cursor-pointer rounded-xl bg-rose-600 px-5 py-2.5 text-xs font-bold text-white hover:bg-rose-700">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    </div>
</x-app-layout>
