{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Permintaan Reset Kata Sandi (Forgot Password Mobile)
| FILE         : resources/views/mobile/guest/forgot-password.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php (:isAuth="true")
| AKSES ROUTE  : /m/forgot-password (auto-redirect dari /forgot-password pada perangkat mobile)
|--------------------------------------------------------------------------
--}}

<x-layouts.mobile-guest title="Lupa Kata Sandi - FitCore Athletic" :isAuth="true">
    <div class="w-full flex flex-col justify-center">

        <!-- Tautan Kembali ke Beranda Mobile -->
        <div class="mb-4">
            <a href="{{ route('mobile.landing.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#565A66] hover:text-[#FF5722] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <!-- 1. Header & Brand Identity -->
        <div class="flex flex-col items-center text-center mb-6">
            <a href="{{ route('mobile.landing.index') }}" class="inline-flex items-center justify-center mb-4">
                <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore Athletic" class="h-8 w-auto object-contain">
            </a>

            <h1 class="text-2xl sm:text-3xl font-black font-poppins text-gray-950 leading-tight tracking-tight">
                Lupa Kata Sandi<br>
                FITCORE GYM
            </h1>
            <p class="mt-1.5 text-xs text-[#565A66] font-medium font-sans max-w-xs leading-relaxed">
                Masukkan alamat email akun Anda, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.
            </p>
        </div>

        <!-- 2. Form Card Container (Light Mode & Blaze Orange) -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-[0_4px_12px_rgba(0,0,0,0.06)] border border-[#E5E7EB]">

            <!-- Flash Message Session Status -->
            <x-auth-session-status class="mb-5" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Email Akun -->
                <x-auth-input
                    label="Email Akun"
                    badge="Akun Terdaftar"
                    icon="at"
                    type="email"
                    name="email"
                    :value="old('email')"
                    placeholder="nama@email.com"
                    required
                    autofocus />

                <!-- Submit Button -->
                <x-primary-button>
                    Kirim Tautan Reset Password
                </x-primary-button>

                <!-- Link Balik ke Halaman Login Mobile -->
                <div class="text-center text-xs text-gray-600 pt-2">
                    <span>Ingat kata sandi akun Anda? <a href="{{ route('mobile.login') }}" class="text-[#FF5722] font-bold hover:underline">Masuk di sini</a></span>
                </div>
            </form>
        </div>

    </div>
</x-layouts.mobile-guest>

