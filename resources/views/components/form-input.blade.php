@props([
    'label',
    'name',
    'value' => null,
    'type' => 'text',
])

@php
    $inputId = $attributes->get('id', $name);
@endphp

<div class="space-y-1.5">
    <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    <input
        {{ $attributes->merge([
            'id' => $inputId,
            'name' => $name,
            'type' => $type,
            'value' => $type === 'password' ? null : old($name, $value),
            'class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none',
        ]) }}
    >
    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
