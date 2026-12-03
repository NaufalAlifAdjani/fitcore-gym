{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Atur Ulang Kata Sandi (Reset Password Mobile)
| FILE         : resources/views/mobile/guest/reset-password.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php (:isAuth="true")
| AKSES ROUTE  : /m/reset-password/{token} (auto-redirect dari /reset-password/{token} pada perangkat mobile)
|--------------------------------------------------------------------------
--}}

<x-layouts.mobile-guest title="Atur Ulang Kata Sandi - FitCore Athletic" :isAuth="true">
    <div class="w-full flex flex-col justify-center">

        <!-- Tautan Kembali ke Halaman Masuk Mobile -->
        <div class="mb-4">
            <a href="{{ route('mobile.login') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#565A66] hover:text-[#FF5722] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Halaman Masuk</span>
            </a>
        </div>

        <!-- 1. Header & Brand Identity -->
        <div class="flex flex-col items-center text-center mb-6">
            <a href="{{ route('mobile.landing.index') }}" class="inline-flex items-center justify-center mb-4">
                <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore Athletic" class="h-8 w-auto object-contain">
            </a>

            <h1 class="text-2xl sm:text-3xl font-black font-poppins text-gray-950 leading-tight tracking-tight">
                Atur Ulang Kata Sandi<br>
                FITCORE GYM
            </h1>
            <p class="mt-1.5 text-xs text-[#565A66] font-medium font-sans max-w-xs leading-relaxed">
                Silakan masukkan kata sandi baru yang aman untuk akun Anda.
            </p>
        </div>

        <!-- 2. Form Card Container (Light Mode & Blaze Orange) -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-[0_4px_12px_rgba(0,0,0,0.06)] border border-[#E5E7EB]">
            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $token ?? $request->route('token') }}">

                <!-- Email Akun -->
                <x-auth-input
                    label="Email Akun"
                    icon="at"
                    type="email"
                    name="email"
                    :value="old('email', $request->email)"
                    placeholder="nama@email.com"
                    required
                    autofocus />

                <!-- Kata Sandi Baru -->
                <x-auth-input
                    label="Kata Sandi Baru"
                    badge="Min. 8 karakter"
                    icon="lock"
                    type="password"
                    name="password"
                    placeholder="Masukkan kata sandi baru"
                    required
                    autocomplete="new-password" />

                <!-- Konfirmasi Kata Sandi Baru -->
                <x-auth-input
                    label="Konfirmasi Kata Sandi Baru"
                    icon="lock"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi baru"
                    required
                    autocomplete="new-password" />

                <!-- Submit Button -->
                <div class="pt-2">
                    <x-primary-button>
                        Perbarui Kata Sandi
                    </x-primary-button>
                </div>

                <!-- Link Balik ke Halaman Login Mobile -->
                <div class="text-center text-xs text-gray-600 pt-2">
                    <span>Ingat kata sandi akun Anda? <a href="{{ route('mobile.login') }}" class="text-[#FF5722] font-bold hover:underline">Masuk di sini</a></span>
                </div>
            </form>
        </div>

    </div>
</x-layouts.mobile-guest>

