@props([
    'user' => null,
    'phone' => null,
    'label' => 'Hubungi PT',
    'message' => null,
    'size' => 'sm',
    'variant' => 'soft',
])

@php
    $whatsappUrl = null;

    if ($user instanceof \App\Models\User) {
        $whatsappUrl = $user->getWhatsappUrl($message);
    } elseif ($phone !== null && trim((string) $phone) !== '') {
        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($cleanPhone) {
            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62'.substr($cleanPhone, 1);
            } elseif (str_starts_with($cleanPhone, '8')) {
                $cleanPhone = '62'.$cleanPhone;
            }
            $whatsappUrl = 'https://wa.me/'.$cleanPhone;
            if ($message !== null && trim($message) !== '') {
                $whatsappUrl .= '?text='.rawurlencode($message);
            }
        }
    }

    $sizeClasses = match ($size) {
        'xs' => 'px-2.5 py-1 text-[10px] gap-1',
        'md' => 'px-4 py-2.5 text-xs gap-1.5',
        'hero' => 'px-5 py-3 text-xs gap-2',
        'full' => 'w-full justify-center px-4 py-2.5 text-xs gap-2',
        default => 'px-3 py-1.5 text-xs gap-1.5',
    };

    $iconSizeClasses = match ($size) {
        'xs' => 'w-3 h-3',
        'md', 'hero', 'full' => 'w-4 h-4',
        default => 'w-3.5 h-3.5',
    };

    $variantClasses = match ($variant) {
        'solid' => 'bg-emerald-600 text-white border border-emerald-600 hover:bg-emerald-700 shadow-xs',
        default => 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100',
    };

    $iconColorClasses = $variant === 'solid' ? 'text-white' : 'text-emerald-600';
@endphp

@if ($whatsappUrl)
    <a href="{{ $whatsappUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       {{ $attributes->merge([
           'class' => "inline-flex items-center rounded-full font-bold transition cursor-pointer {$sizeClasses} {$variantClasses}",
       ]) }}>
        <svg class="{{ $iconSizeClasses }} {{ $iconColorClasses }} shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.974.554 1.769.82 2.796.82 3.182 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.766-5.768-5.766zm9.969 5.766c0 5.508-4.462 9.969-9.969 9.969-1.758 0-3.417-.463-4.871-1.272l-5.16 1.353 1.378-5.034c-.9-1.517-1.416-3.292-1.416-5.016 0-5.508 4.462-9.969 9.969-9.969 5.507 0 9.969 4.461 9.969 9.969z" />
        </svg>
        <span>{{ $label }}</span>
    </a>
@endif
