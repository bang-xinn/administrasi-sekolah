@props(['name', 'label' => null, 'required' => false, 'id' => null])

@php
    $inputId = $id ?? $name;
@endphp

<div class="w-full">
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-ink-900 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-600">*</span>
            @endif
        </label>
    @endif
    <select
        name="{{ $name }}"
        id="{{ $inputId }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'field-control']) }}
    >
        {{ $slot }}
    </select>
    @error($name)
        <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p>
    @enderror
</div>
