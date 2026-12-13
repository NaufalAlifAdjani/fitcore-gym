@props([
    'rows' => 6,
    'cols' => 5,
    'showHeader' => true,
])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm']) }} aria-hidden="true">
    @if ($showHeader)
        <div class="flex flex-col gap-3 border-b border-[#E5E7EB] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-2">
                <x-skeleton.line width="w-44" height="h-5" rounded="rounded-lg" />
                <x-skeleton.line width="w-64" height="h-3" />
            </div>
            <x-skeleton.line width="w-28" height="h-8" />
        </div>
    @endif

    <div class="border-b border-[#E5E7EB] bg-[#FAFAFA] px-6 py-3.5">
        <div class="grid gap-4" style="grid-template-columns: repeat({{ (int) $cols }}, minmax(0, 1fr));">
            @for ($c = 0; $c < (int) $cols; $c++)
                <x-skeleton.line width="w-20" height="h-3" />
            @endfor
        </div>
    </div>

    <div class="divide-y divide-[#F1F2F4]">
        @for ($r = 0; $r < (int) $rows; $r++)
            <div class="grid items-center gap-4 px-6 py-4" style="grid-template-columns: repeat({{ (int) $cols }}, minmax(0, 1fr));">
                @for ($c = 0; $c < (int) $cols; $c++)
                    @if ($c === 0)
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                            <div class="min-w-0 flex-1 space-y-1.5">
                                <x-skeleton.line width="w-28" height="h-3.5" />
                                <x-skeleton.line width="w-20" height="h-2.5" />
                            </div>
                        </div>
                    @elseif ($c === (int) $cols - 1)
                        <div class="flex justify-end gap-2">
                            <x-skeleton.line width="w-16" height="h-7" />
                        </div>
                    @else
                        <div class="space-y-1.5">
                            <x-skeleton.line width="w-24" height="h-3.5" />
                            @if ($c === 1)
                                <x-skeleton.line width="w-16" height="h-2.5" />
                            @endif
                        </div>
                    @endif
                @endfor
            </div>
        @endfor
    </div>
</div>

