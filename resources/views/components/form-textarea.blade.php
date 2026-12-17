@props([
    'name',
    'label' => null,
    'value' => null,
    'rows' => 4,
])

@php
    $resolvedValue = old($name, $value);
@endphp

<div class="mb-4">
    @if ($label)
        <label for="{{ $name }}" class="block mb-1.5 text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20'
        ]) }}
    >{{ $resolvedValue }}</textarea>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>