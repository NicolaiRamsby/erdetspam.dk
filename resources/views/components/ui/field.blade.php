@props(['label', 'name', 'hint' => null, 'multiline' => false, 'value' => null])

@php
    $control = 'mt-2 block w-full rounded-field border-2 border-line bg-white px-5 py-3 text-body text-ink focus-visible:border-brand focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-ink';
    $describedBy = trim(($hint ? "$name-hint " : '').($errors->has($name) ? "$name-error" : ''));
@endphp

<div>
    <label for="{{ $name }}" class="block scroll-mt-6 text-body font-bold">{{ $label }}</label>

    @if ($hint)
        <p id="{{ $name }}-hint" class="text-note">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-1 flex items-start gap-2 text-body font-bold text-fraud-ink">
            <x-ui.icon name="alert-triangle" class="mt-1 size-6" />
            <span>{{ $message }}</span>
        </p>
    @enderror

    @if ($multiline)
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @error($name) aria-invalid="true" @enderror
            {{ $attributes->merge(['rows' => 6])->class($control) }}
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @error($name) aria-invalid="true" @enderror
            {{ $attributes->merge(['type' => 'text'])->class("$control min-h-14") }}
        >
    @endif
</div>
