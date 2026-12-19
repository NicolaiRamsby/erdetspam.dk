@props(['variant' => 'primary', 'href' => null, 'icon' => null])

@php
    $look = match ($variant) {
        'secondary' => 'border-2 border-brand bg-white text-brand hover:bg-brand-wash',
        default => 'border-2 border-brand bg-brand text-white hover:border-brand-deep hover:bg-brand-deep',
    };

    // 56px tall: easy to hit with an unsteady hand or a thumb.
    $classes = "inline-flex min-h-14 cursor-pointer items-center justify-center gap-3 rounded-full px-7 py-3 text-body font-bold no-underline $look focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ink disabled:cursor-not-allowed disabled:opacity-60";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" />
        @endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" />
        @endif
        <span data-button-label>{{ $slot }}</span>
    </button>
@endif
