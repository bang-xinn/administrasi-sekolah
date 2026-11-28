@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-ink-900']) }}>
    {{ $value ?? $slot }}
</label>
