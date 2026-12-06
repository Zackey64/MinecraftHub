@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'optionValue' => 'id',
    'optionLabel' => 'name',
    'placeholder' => null,
])

@php
    $selected = old($name, $value ?? request($name));

    if ($selected instanceof \BackedEnum) {
        $selected = $selected->value;
    }
@endphp

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm text-gray-600">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full px-3 py-1 rounded-lg border border-gray-300 text-base'
        ]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $option)
            @php
                if ($option instanceof \BackedEnum) {
                    $key = $option->value;
                    $text = $option->name;
                } elseif (is_scalar($option)) {
                    $key = $option;
                    $text = $option;
                } else {
                    $key = data_get($option, $optionValue);
                    $text = data_get($option, $optionLabel);
                }
            @endphp

            <option
                value="{{ $key }}"
                @selected((string) $selected === (string) $key)
            >
                {{ $text }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror
</div>