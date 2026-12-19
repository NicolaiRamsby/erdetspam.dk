@props(['tone', 'size' => 'md'])

@php
    $design = config("design.tones.$tone");

    // Written out in full so Tailwind finds the class names.
    $colors = match ($tone) {
        'fraud' => 'border-fraud-ink bg-fraud-wash text-fraud-ink',
        'caution' => 'border-caution-ink bg-caution-wash text-caution-ink',
        'marketing' => 'border-marketing-ink bg-marketing-wash text-marketing-ink',
        'no_signs' => 'border-nosigns-ink bg-nosigns-wash text-nosigns-ink',
    };

    $shape = match ($size) {
        'lg' => 'gap-3 px-6 py-3 text-subtitle',
        default => 'gap-2.5 px-5 py-2 text-body',
    };
    $glyph = $size === 'lg' ? 'size-8' : 'size-6';
@endphp

{{-- The answer in three ways at once: colour, icon and words. Never colour alone. --}}
<span {{ $attributes->class("inline-flex items-center rounded-full border-2 text-left font-bold leading-snug $colors $shape") }}>
    <x-ui.icon :name="$design['icon']" :class="$glyph" />
    <span>{{ $slot->isEmpty() ? $design['label'] : $slot }}</span>
</span>
