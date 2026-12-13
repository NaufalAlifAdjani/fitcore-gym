@props([
    'variant' => 'payment',
])

@if ($variant === 'member')
    <div {{ $attributes->merge(['class' => 'space-y-5']) }} aria-hidden="true">
        <div class="rounded-2xl border border-[#E5E7EB] bg-[#FAFAFA] p-4 space-y-3">
            <x-skeleton.line width="w-36" height="h-3" />
            <div class="space-y-2.5 pt-1">
                <div class="flex justify-between gap-4">
                    <x-skeleton.line width="w-24" height="h-3" />
                    <x-skeleton.line width="w-28" height="h-3.5" />
                </div>
                <div class="flex justify-between gap-4">
                    <x-skeleton.line width="w-28" height="h-3" />
                    <x-skeleton.line width="w-24" height="h-3" />
                </div>
                <div class="flex justify-between gap-4">
                    <x-skeleton.line width="w-28" height="h-3" />
                    <x-skeleton.line width="w-24" height="h-3.5" />
                </div>
            </div>
            <div class="pt-2 space-y-1.5">
                <div class="flex justify-between">
                    <x-skeleton.line width="w-28" height="h-2.5" />
                    <x-skeleton.line width="w-20" height="h-2.5" />
                </div>
                <div class="h-1.5 w-full animate-pulse rounded-full bg-[#E5E7EB]"></div>
            </div>
            <div class="h-9 w-full animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
        </div>

        <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 space-y-3">
            <x-skeleton.line width="w-40" height="h-3" />
            @for ($i = 0; $i < 3; $i++)
                <div class="flex items-center justify-between rounded-xl bg-[#FAFAFA] px-3 py-2.5">
                    <x-skeleton.line width="w-32" height="h-3" />
                    <x-skeleton.line width="w-16" height="h-3" />
                </div>
            @endfor
        </div>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'grid gap-7 p-5 sm:p-7 lg:grid-cols-[1.05fr_0.95fr]']) }} aria-hidden="true">
        <div class="space-y-5">
            <div class="flex items-center justify-between">
                <x-skeleton.line width="w-28" height="h-4" />
                <x-skeleton.line width="w-28" height="h-3" />
            </div>

            <div class="h-72 w-full animate-pulse rounded-2xl border border-[#E5E7EB] bg-[#F6F6F7]"></div>

            <div class="grid grid-cols-3 divide-x divide-[#E5E7EB] rounded-2xl border border-[#E5E7EB] bg-[#FAFAFA] overflow-hidden">
                @for ($i = 0; $i < 3; $i++)
                    <div class="p-3.5 space-y-2">
                        <x-skeleton.line width="w-20" height="h-2.5" />
                        <x-skeleton.line width="w-24" height="h-3.5" />
                    </div>
                @endfor
            </div>
        </div>

        <div class="space-y-5">
            <div class="rounded-2xl border border-[#E5E7EB] p-5 space-y-4">
                <x-skeleton.line width="w-28" height="h-4" />
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                    <div class="space-y-2 flex-1">
                        <x-skeleton.line width="w-36" height="h-3.5" />
                        <x-skeleton.line width="w-44" height="h-3" />
                        <x-skeleton.line width="w-24" height="h-2.5" />
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#E5E7EB] p-5 space-y-3.5">
                <x-skeleton.line width="w-28" height="h-4" />
                @for ($i = 0; $i < 4; $i++)
                    <div class="flex items-center justify-between gap-4">
                        <x-skeleton.line width="w-24" height="h-3" />
                        <x-skeleton.line width="w-28" height="h-3.5" />
                    </div>
                @endfor
            </div>
        </div>
    </div>
@endif

