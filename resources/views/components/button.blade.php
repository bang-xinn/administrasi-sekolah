@props(['variant' => 'primary', 'type' => 'button', 'href' => null])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 min-h-[44px] font-medium rounded-lg text-sm px-4 py-2.5 transition-colors duration-200 cursor-pointer disabled:cursor-not-allowed disabled:border-ash disabled:bg-paper disabled:text-ink-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-electric focus-visible:ring-offset-1';
    $variantClasses = match ($variant) {
        'outline' => 'bg-canvas border border-ash text-ink-900 hover:bg-paper',
        'danger' => 'bg-red-600 border border-red-600 text-black hover:bg-red-700',
        default => 'bg-btn-primary-bg border border-btn-primary-border text-btn-primary-text hover:bg-btn-primary-hover',
    };
    $classes = "{$baseClasses} {$variantClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
