@props([
    'type' => 'table',
    'rows' => 6,
    'cols' => 5,
    'showHeader' => true,
])

<div {{ $attributes->merge(['class' => 'relative']) }} data-skeleton-results="{{ $type }}">
    <div data-skeleton-content>
        {{ $slot }}
    </div>

    <div data-skeleton-placeholder class="hidden" aria-hidden="true">
        @if ($type === 'mobile-list')
            <div class="space-y-3">
                @for ($i = 0; $i < (int) $rows; $i++)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4 shadow-sm space-y-3">
                        <div class="flex items-start justify-between gap-2.5">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="h-10 w-10 shrink-0 animate-pulse rounded-full bg-[#E5E7EB]/85"></div>
                                <div class="space-y-1.5 flex-1">
                                    <x-skeleton.line width="w-36" height="h-4" />
                                    <x-skeleton.line width="w-24" height="h-3" />
                                </div>
                            </div>
                            <x-skeleton.line width="w-20" height="h-6" />
                        </div>
                        <div class="space-y-1.5 pt-1">
                            <div class="flex justify-between">
                                <x-skeleton.line width="w-24" height="h-2.5" />
                                <x-skeleton.line width="w-16" height="h-2.5" />
                            </div>
                            <div class="h-1.5 w-full animate-pulse rounded-full bg-[#E5E7EB]/80"></div>
                        </div>
                    </div>
                @endfor
            </div>
        @elseif ($type === 'mobile-divided')
            <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm divide-y divide-[#F1F2F4]">
                @for ($i = 0; $i < (int) $rows; $i++)
                    <div class="flex items-center justify-between gap-3 p-4">
                        <div class="space-y-1.5 flex-1">
                            <x-skeleton.line width="w-32" height="h-3.5" />
                            <x-skeleton.line width="w-40" height="h-2.5" />
                        </div>
                        <div class="space-y-1 text-right">
                            <x-skeleton.line width="w-20" height="h-4" class="ml-auto" />
                            <x-skeleton.line width="w-14" height="h-2.5" class="ml-auto" />
                        </div>
                    </div>
                @endfor
            </div>
        @elseif ($type === 'cards')
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                @for ($i = 0; $i < (int) $rows; $i++)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <x-skeleton.line width="w-28" height="h-5" rounded="rounded-lg" />
                            <x-skeleton.line width="w-16" height="h-6" />
                        </div>
                        <x-skeleton.line width="w-40" height="h-7" rounded="rounded-lg" />
                        <div class="space-y-2 pt-2">
                            <x-skeleton.line width="w-full" height="h-3" />
                            <x-skeleton.line width="w-5/6" height="h-3" />
                        </div>
                        <div class="border-t border-[#F1F2F4] pt-3 flex justify-between">
                            <x-skeleton.line width="w-24" height="h-8" />
                            <x-skeleton.line width="w-24" height="h-8" />
                        </div>
                    </div>
                @endfor
            </div>
        @else
            <x-skeleton.table :rows="$rows" :cols="$cols" :show-header="$showHeader" />
        @endif
    </div>
</div>

