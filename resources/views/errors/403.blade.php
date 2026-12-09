<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | FitCore Athletic</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F6F7] font-sans antialiased text-[#16151A] min-h-screen flex items-center justify-center p-4 selection:bg-[#FF5722] selection:text-white">
    <div class="w-full max-w-lg mx-auto text-center">
        <!-- Brand Logo -->
        <div class="mb-7 flex items-center justify-center">
            <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore" class="h-9 w-auto object-contain">
        </div>

        <!-- 403 Card Container -->
        <div class="bg-white border border-[#E5E7EB] border-t-4 border-t-[#FF5722] rounded-2xl p-8 sm:p-10 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-widest text-[#FF5722] mb-2">HTTP 403 &bull; Akses Ditolak</p>
            <h1 class="font-poppins text-xl sm:text-2xl font-extrabold text-[#16151A] tracking-tight leading-snug">
                {{ $exception->getMessage() ?: 'Akses Ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.' }}
            </h1>

            @php
                $berandaUrl = route('dashboard');
                if (auth()->check()) {
                    $userRole = auth()->user()->role;
                    if ($userRole === 'owner') {
                        $berandaUrl = route('admin.dashboard');
                    } elseif ($userRole === 'admin') {
                        $berandaUrl = route('admin.checkin.index');
                    } elseif ($userRole === 'trainer') {
                        $berandaUrl = route('trainer.sessions.index');
                    } elseif ($userRole === 'member') {
                        $berandaUrl = route('member.dashboard');
                    }
                }
            @endphp

            <!-- Action Button -->
            <div class="mt-7 flex items-center justify-center">
                <a href="{{ $berandaUrl }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-full bg-[#FF5722] px-7 py-3 font-inter text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-[#E64A19] transition focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:ring-offset-2 focus:ring-offset-white">
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>

        <p class="mt-6 text-xs text-[#565A66] font-inter">
            &copy; {{ date('Y') }} FitCore Athletic. Hak cipta dilindungi undang-undang.
        </p>
    </div>
</body>
</html>
