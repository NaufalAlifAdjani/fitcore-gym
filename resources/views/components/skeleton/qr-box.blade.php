@props([
    'mobile' => false,
])

<div {{ $attributes->merge(['class' => 'w-full h-full flex flex-col items-center justify-center gap-2']) }} aria-hidden="true">
    <div class="{{ $mobile ? 'w-28 h-28' : 'w-24 h-24' }} grid grid-cols-3 gap-1.5 p-2 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] animate-pulse">
        <!-- Finder corner 1 -->
        <div class="rounded border-2 border-[#D1D5DB] bg-[#E5E7EB]/80"></div>
        <div class="rounded bg-[#E5E7EB]/60"></div>
        <!-- Finder corner 2 -->
        <div class="rounded border-2 border-[#D1D5DB] bg-[#E5E7EB]/80"></div>

        <div class="rounded bg-[#E5E7EB]/60"></div>
        <div class="rounded bg-[#D1D5DB]/80"></div>
        <div class="rounded bg-[#E5E7EB]/60"></div>

        <!-- Finder corner 3 -->
        <div class="rounded border-2 border-[#D1D5DB] bg-[#E5E7EB]/80"></div>
        <div class="rounded bg-[#E5E7EB]/60"></div>
        <div class="rounded bg-[#E5E7EB]/80"></div>
    </div>
    <span class="text-[10px] font-semibold text-[#565A66] font-inter">Memuat QR Pass...</span>
</div>

