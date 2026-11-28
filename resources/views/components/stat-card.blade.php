@props(['label', 'value', 'subtext' => null])

<div {{ $attributes->merge(['class' => 'bg-canvas border border-ash rounded-xl p-4 flex flex-col justify-between']) }}>
    <div class="min-w-0">
        <p class="text-sm font-medium text-ink-600">{{ $label }}</p>
        <p class="text-3xl font-medium leading-none tracking-tight text-ink-900 mt-2.5">{{ $value }}</p>
    </div>

    @if ($subtext)
        <p class="text-xs text-ink-500 mt-4 pt-3 border-t border-ash">{{ $subtext }}</p>
    @endif
</div>
