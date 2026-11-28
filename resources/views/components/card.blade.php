@props(['title' => null, 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'bg-canvas border border-ash rounded-xl p-4 sm:p-5']) }}>
    @if ($title || $subtitle || isset($actions))
        <div class="mb-4 flex items-start justify-between gap-4">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="text-base font-semibold text-ink-900">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="text-sm text-ink-600 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="shrink-0">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    {{ $slot }}
</div>
