@props(['number', 'title', 'tone' => 'brand'])

@php
    // Red only when the number points at a sign in a made-up scam mail, see x-ui.mark.
    $circle = match ($tone) {
        'fraud' => 'bg-fraud-ink',
        default => 'bg-brand',
    };
@endphp

<li class="flex gap-5">
    <span class="flex size-14 shrink-0 items-center justify-center rounded-full {{ $circle }} text-subtitle font-bold text-white" aria-hidden="true">{{ $number }}</span>
    <div class="pt-2">
        <h3 class="text-subtitle font-bold">{{ $title }}</h3>
        @if ($slot->isNotEmpty())
            <p class="mt-1 max-w-read">{{ $slot }}</p>
        @endif
    </div>
</li>
