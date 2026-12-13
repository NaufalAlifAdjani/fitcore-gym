@props([
    'mode' => 'calendar',
    'view' => 'month',
])

<div {{ $attributes->merge(['class' => 'space-y-4']) }} aria-hidden="true">
    @if ($mode === 'tasks')
        <!-- Skeleton: Daftar Sesi (Tasks Mode) Desktop 2-col / Mobile 1-col -->
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-1.5">
                <x-skeleton.line width="w-40" height="h-5" rounded="rounded-lg" />
                <x-skeleton.line width="w-64" height="h-3" />
            </div>
            <div class="flex items-center gap-2 overflow-hidden">
                @for ($p = 0; $p < 4; $p++)
                    <x-skeleton.line width="w-24" height="h-8" />
                @endfor
            </div>
        </div>

        @for ($g = 0; $g < 2; $g++)
            <div class="space-y-3">
                <div class="flex items-center justify-between border-b border-[#F1F2F4] pb-2">
                    <x-skeleton.line width="w-32" height="h-4" />
                    <x-skeleton.line width="w-16" height="h-5" />
                </div>

                <div class="grid grid-cols-1 gap-3.5 md:grid-cols-2">
                    @for ($i = 0; $i < 2; $i++)
                        <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 flex-1">
                                    <div class="h-10 w-10 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                                    <div class="space-y-1.5 flex-1">
                                        <x-skeleton.line width="w-36" height="h-4" />
                                        <x-skeleton.line width="w-44" height="h-3" />
                                    </div>
                                </div>
                                <x-skeleton.line width="w-20" height="h-5" />
                            </div>
                            <div class="grid grid-cols-2 gap-2 border-t border-[#F1F2F4] pt-2.5">
                                <x-skeleton.line width="w-full" height="h-8" />
                                <x-skeleton.line width="w-full" height="h-8" />
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        @endfor
    @elseif ($view === 'day')
        <!-- Skeleton: Harian -->
        <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white">
            <div class="flex items-center justify-between border-b border-[#E5E7EB] bg-[#FAFAFA] px-5 py-3.5">
                <x-skeleton.line width="w-44" height="h-4" />
                <x-skeleton.line width="w-16" height="h-5" />
            </div>
            <div class="divide-y divide-[#F1F2F4]">
                @for ($i = 0; $i < 4; $i++)
                    <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="flex items-center gap-3.5 flex-1">
                            <div class="w-14 shrink-0 border-r border-[#E5E7EB] pr-3 space-y-1.5">
                                <x-skeleton.line width="w-10" height="h-4" />
                                <x-skeleton.line width="w-10" height="h-3" />
                            </div>
                            <div class="h-10 w-10 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                            <div class="space-y-1.5 flex-1">
                                <x-skeleton.line width="w-40" height="h-4" />
                                <x-skeleton.line width="w-32" height="h-3" />
                            </div>
                        </div>
                        <x-skeleton.line width="w-28" height="h-7" />
                    </div>
                @endfor
            </div>
        </div>
    @else
        <!-- Skeleton: Kalender (Desktop Grid + Mobile Compact Touch Calendar) -->
        <!-- Mobile Compact Calendar Skeleton (< md) -->
        <div class="md:hidden space-y-4">
            <div class="rounded-2xl border border-[#E5E7EB] bg-[#FAFAFA] p-3 space-y-2">
                <div class="grid grid-cols-7 gap-1 border-b border-[#E5E7EB] pb-2">
                    @for ($d = 0; $d < 7; $d++)
                        <x-skeleton.line width="w-6" height="h-2.5" class="mx-auto" />
                    @endfor
                </div>
                <div class="grid grid-cols-7 gap-1">
                    @for ($cell = 0; $cell < 35; $cell++)
                        <div class="h-11 animate-pulse rounded-xl bg-white border border-[#F1F2F4] flex flex-col items-center justify-center gap-1">
                            <div class="h-3 w-4 rounded bg-[#E5E7EB]/85"></div>
                            <div class="h-1.5 w-3 rounded-full bg-[#E5E7EB]/70"></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white">
                <div class="flex items-center justify-between border-b border-[#E5E7EB] bg-[#FAFAFA] px-4 py-3">
                    <x-skeleton.line width="w-36" height="h-4" />
                    <x-skeleton.line width="w-14" height="h-5" />
                </div>
                <div class="divide-y divide-[#F1F2F4]">
                    @for ($i = 0; $i < 2; $i++)
                        <div class="flex items-center justify-between gap-3 p-3.5">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-12 space-y-1 border-r border-[#E5E7EB] pr-2">
                                    <x-skeleton.line width="w-8" height="h-3" />
                                    <x-skeleton.line width="w-8" height="h-2.5" />
                                </div>
                                <div class="space-y-1.5 flex-1">
                                    <x-skeleton.line width="w-28" height="h-3.5" />
                                    <x-skeleton.line width="w-24" height="h-2.5" />
                                </div>
                            </div>
                            <x-skeleton.line width="w-16" height="h-5" />
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Desktop Full Calendar Grid Skeleton (>= md) -->
        <div class="hidden md:block space-y-4">
            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white">
                <div class="grid grid-cols-7 border-b border-[#E5E7EB] bg-[#FAFAFA] py-2.5">
                    @for ($d = 0; $d < 7; $d++)
                        <x-skeleton.line width="w-8" height="h-3" class="mx-auto" />
                    @endfor
                </div>
                <div class="grid grid-cols-7 divide-x divide-[#E5E7EB]">
                    @php
                        $cellsCount = $view === 'week' ? 7 : 35;
                    @endphp
                    @for ($cell = 0; $cell < $cellsCount; $cell++)
                        <div class="{{ $view === 'week' ? 'min-h-[240px]' : 'min-h-[115px]' }} border-b border-[#E5E7EB] p-2.5 flex flex-col gap-2">
                            <div class="mx-auto h-5 w-6 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                            @if ($cell % 3 === 0 || $view === 'week')
                                <div class="h-5 w-full animate-pulse rounded bg-[#E5E7EB]/75"></div>
                            @endif
                            @if ($cell % 5 === 0 || ($view === 'week' && $cell % 2 === 0))
                                <div class="h-5 w-4/5 animate-pulse rounded bg-[#E5E7EB]/60"></div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    @endif
</div>

