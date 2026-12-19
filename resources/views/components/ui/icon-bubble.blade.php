@props(['icon', 'size' => 'md'])

@php
    $bubble = match ($size) {
        'lg' => 'size-20',
        default => 'size-14',
    };
    $glyph = match ($size) {
        'lg' => 'size-10',
        default => 'size-7',
    };
@endphp

<span {{ $attributes->class("flex $bubble shrink-0 items-center justify-center rounded-full bg-brand-wash text-brand") }}>
    <x-ui.icon :name="$icon" :class="$glyph" />
</span>
