<x-app-layout>
    <div
        x-data="{
            showAddModal: {{ $errors->any() && old('_form_type') === 'create' ? 'true' : 'false' }},
            showEditModal: {{ $errors->any() && old('_form_type') === 'edit' ? 'true' : 'false' }},
            showDeleteModal: false,
            selectedAdmin: null,
            editForm: {
                name: @js(old('name', '')),
                email: @js(old('email', '')),
                phone: @js(old('phone', '')),
                status: @js(old('status', 'active')),
                password: '',
                update_url: @js(old('_update_url', ''))
            },
            openEdit(admin) {
                this.selectedAdmin = admin;
                this.editForm = {
                    name: admin.name || '',
                    email: admin.email || '',
                    phone: admin.phone || '',
                    status: admin.status || 'active',
                    password: '',
                    update_url: admin.update_url || ''
                };
                this.showEditModal = true;
            },
            openDelete(admin) {
                this.selectedAdmin = admin;
                this.showDeleteModal = true;
            }
        }"
        x-on:keydown.escape.window="showAddModal = false; showEditModal = false; showDeleteModal = false"
        class="min-h-screen bg-[#F6F6F7] px-4 py-8 text-[#16151A] sm:px-6 lg:px-10"
    >
        <div class="mx-auto max-w-[1600px] space-y-6">
            <!-- 1. Editorial Header -->
            <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold tracking-tight text-[#16151A]">
                        Manajemen Akun Admin
                    </h1>
                    <p class="mt-1 font-inter text-sm text-[#565A66]">
                        Tambah, kelola, dan atur status akses akun Admin operasional (Check-in, Walk-In, Verifikasi Pembayaran, &amp; Member).
                    </p>
                </div>

                <button
                    type="button"
                    @click="showAddModal = true"
                    class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#FF5722] px-5 py-2.5 font-inter text-xs font-bold text-white shadow-sm transition hover:bg-[#E64A19]"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Admin Baru</span>
                </button>
            </div>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <!-- 2. Separated Metric Cards (3 Columns) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Total Akun Admin</span>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#565A66]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 font-poppins text-3xl font-extrabold text-[#16151A] tabular-nums">{{ number_format($totalAdmins) }}</div>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Staf operasional terdaftar
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Admin Aktif</span>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 font-poppins text-3xl font-extrabold text-[#16151A] tabular-nums">{{ number_format($activeAdmins) }}</div>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Memiliki akses login
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm transition hover:border-[#D1D5DB] hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Admin Nonaktif</span>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#565A66]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 font-poppins text-3xl font-extrabold text-[#16151A] tabular-nums">{{ number_format($inactiveAdmins) }}</div>
                    </div>
                    <div class="mt-4 border-t border-[#F1F2F4] pt-2.5 text-[11px] font-medium text-[#565A66]">
                        Akses ditangguhkan
                    </div>
                </div>
            </div>

            <!-- 3. Filter & Table Card -->
            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm">
                <div class="border-b border-[#E5E7EB] px-6 py-4">
                    <form method="GET" action="{{ route('admin.admins.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="relative flex-1 max-w-md">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#565A66]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari nama, email, atau nomor HP admin..."
                                class="w-full rounded-full border border-[#E5E7EB] bg-[#F6F6F7] py-2 pl-10 pr-4 text-xs font-medium text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition"
                            >
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select
                                name="status"
                                onchange="this.form.submit()"
                                class="rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none cursor-pointer"
                            >
                                <option value="">Semua Status</option>
                                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                            </select>
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full bg-[#16151A] px-5 py-2 text-xs font-bold text-white transition hover:bg-black"
                            >
                                Filter
                            </button>
                            @if (request()->hasAny(['search', 'status']))
                                <a
                                    href="{{ route('admin.admins.index') }}"
                                    class="rounded-full border border-[#E5E7EB] bg-white px-4 py-2 text-xs font-semibold text-[#565A66] transition hover:bg-gray-50 hover:text-[#16151A]"
                                >
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-left text-sm">
                        <thead class="bg-[#FAFAFA] text-[11px] font-bold uppercase tracking-wider text-[#565A66] font-inter">
                            <tr>
                                <th class="px-6 py-3.5">Nama Admin</th>
                                <th class="px-6 py-3.5">Kontak</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Dibuat Pada</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F2F4] bg-white">
                            @forelse ($admins as $admin)
                                <tr class="transition hover:bg-[#FAFAFA]">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-50 border border-orange-200 font-poppins text-xs font-bold uppercase text-[#FF5722]">
                                                {{ \Illuminate\Support\Str::of($admin->name)->explode(' ')->map(fn ($p) => \Illuminate\Support\Str::substr($p, 0, 1))->take(2)->implode('') }}
                                            </div>
                                            <div>
                                                <p class="font-poppins font-bold text-sm text-[#16151A]">{{ $admin->name }}</p>
                                                <p class="text-xs text-[#565A66]">{{ $admin->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-xs font-medium text-[#565A66] tabular-nums">
                                        {{ $admin->phone ?: '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($admin->status === 'active')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-0.5 text-[11px] font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 border border-rose-200 px-3 py-0.5 text-[11px] font-bold text-rose-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs text-[#565A66] tabular-nums">
                                        {{ $admin->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <button
                                                type="button"
                                                @click="openEdit(@js([
                                                    'id' => $admin->id,
                                                    'name' => $admin->name,
                                                    'email' => $admin->email,
                                                    'phone' => $admin->phone,
                                                    'status' => $admin->status,
                                                    'update_url' => route('admin.admins.update', $admin),
                                                ]))"
                                                class="cursor-pointer rounded-full border border-[#E5E7EB] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#16151A] transition hover:border-[#FF5722] hover:text-[#FF5722]"
                                            >
                                                Edit
                                            </button>

                                            <form method="POST" action="{{ route('admin.admins.toggle-status', $admin) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="cursor-pointer rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $admin->status === 'active' ? 'border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}"
                                                >
                                                    {{ $admin->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                @click="openDelete(@js([
                                                    'id' => $admin->id,
                                                    'name' => $admin->name,
                                                    'email' => $admin->email,
                                                    'delete_url' => route('admin.admins.destroy', $admin),
                                                ]))"
                                                class="cursor-pointer rounded-full border border-rose-200 bg-rose-50 px-3.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-xs font-medium text-[#565A66]">
                                        Belum ada akun admin yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($admins->hasPages())
                    <div class="border-t border-[#E5E7EB] px-6 py-4">
                        {{ $admins->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Modal Tambah Admin -->
        <div x-cloak x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-[#16151A]/50 p-4 backdrop-blur-sm">
            <div @click.outside="showAddModal = false" class="w-full max-w-lg rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-2xl">
                <div class="mb-5 flex items-center justify-between border-b border-[#E5E7EB] pb-3.5">
                    <h2 class="font-poppins text-lg font-extrabold text-[#16151A]">Tambah Akun Admin Baru</h2>
                    <button type="button" @click="showAddModal = false" aria-label="Tutup modal" class="cursor-pointer rounded-full p-1.5 text-[#565A66] hover:bg-gray-100 hover:text-[#16151A] transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if ($errors->any() && old('_form_type') === 'create')
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.admins.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_form_type" value="create">

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('_form_type') === 'create' ? old('name') : '' }}" required class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Email *</label>
                        <input type="email" name="email" value="{{ old('_form_type') === 'create' ? old('email') : '' }}" required class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('_form_type') === 'create' ? old('phone') : '' }}" placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Password *</label>
                        <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E5E7EB]">
                        <button type="button" @click="showAddModal = false" class="cursor-pointer rounded-full border border-[#E5E7EB] bg-white px-5 py-2.5 text-xs font-bold text-[#565A66] hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="cursor-pointer rounded-full bg-[#FF5722] px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#E64A19] transition">
                            Simpan Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Admin -->
        <div x-cloak x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-[#16151A]/50 p-4 backdrop-blur-sm">
            <div @click.outside="showEditModal = false" class="w-full max-w-lg rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-2xl">
                <div class="mb-5 flex items-center justify-between border-b border-[#E5E7EB] pb-3.5">
                    <h2 class="font-poppins text-lg font-extrabold text-[#16151A]">Edit Akun Admin</h2>
                    <button type="button" @click="showEditModal = false" aria-label="Tutup modal" class="cursor-pointer rounded-full p-1.5 text-[#565A66] hover:bg-gray-100 hover:text-[#16151A] transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if ($errors->any() && old('_form_type') === 'edit')
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" :action="editForm.update_url" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form_type" value="edit">
                    <input type="hidden" name="_update_url" :value="editForm.update_url">

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Nama Lengkap *</label>
                        <input type="text" name="name" x-model="editForm.name" required class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Email *</label>
                        <input type="email" name="email" x-model="editForm.email" required class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone" x-model="editForm.phone" class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Status Akun *</label>
                        <select name="status" x-model="editForm.status" class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#16151A]">Password Baru (Opsional)</label>
                        <input type="password" name="password" x-model="editForm.password" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-2.5 text-sm text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition">
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E5E7EB]">
                        <button type="button" @click="showEditModal = false" class="cursor-pointer rounded-full border border-[#E5E7EB] bg-white px-5 py-2.5 text-xs font-bold text-[#565A66] hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="cursor-pointer rounded-full bg-[#FF5722] px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#E64A19] transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Hapus Admin -->
        <div x-cloak x-show="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-[#16151A]/50 p-4 backdrop-blur-sm">
            <div @click.outside="showDeleteModal = false" class="w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-2xl">
                <h2 class="font-poppins text-lg font-extrabold text-[#16151A]">Hapus Akun Admin?</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#565A66]">
                    Anda akan menghapus akun admin <span class="font-bold text-[#16151A]" x-text="selectedAdmin?.name"></span> (<span x-text="selectedAdmin?.email"></span>). Tindakan ini tidak dapat dibatalkan.
                </p>
                <form method="POST" :action="selectedAdmin?.delete_url" class="mt-6 flex items-center justify-end gap-2.5">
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
    </div>
</x-app-layout>
