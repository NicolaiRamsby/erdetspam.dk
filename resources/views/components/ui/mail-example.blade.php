@props(['from', 'address', 'subject', 'addressMark' => 1, 'action' => null])

@php
    // A long address may break after the @ on a narrow screen, never in the middle of a word.
    $breakable = str_replace('@', '@<wbr>', e($address));
@endphp

{{--
    A mail we have written ourselves, to show what a scam looks like. Never a real mail,
    never a logo, and nothing in it can be pressed: there is no link in this component.
--}}
<figure {{ $attributes }}>
    <figcaption>
        <x-ui.badge tone="fraud">Eksempel på en falsk mail</x-ui.badge>
        <p class="mt-3 max-w-read">Vi har selv skrevet mailen. Tallene viser de tegn, du kan kende den på.</p>
    </figcaption>

    <div class="mt-5 rounded-card border-2 border-dashed border-line bg-white p-6 sm:p-8">
        <dl class="space-y-2 border-b-2 border-line-soft pb-5">
            <div>
                <dt class="inline font-bold">Fra:</dt>
                <dd class="inline">
                    {{ $from }},
                    @if ($addressMark)
                        <x-ui.mark :number="$addressMark"><span class="wrap-anywhere">{!! $breakable !!}</span></x-ui.mark>
                    @else
                        <span class="wrap-anywhere">{!! $breakable !!}</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="inline font-bold">Emne:</dt>
                <dd class="inline">{{ $subject }}</dd>
            </div>
        </dl>

        <div class="mt-5 max-w-read space-y-4">
            {{ $slot }}
        </div>

        @if ($action)
            <p class="mt-6">
                <span class="inline-block rounded-full border-2 border-dashed border-line px-6 py-3 font-bold">{{ $action }}</span>
            </p>
            <p class="mt-3 max-w-read text-note">I den falske mail er det her en knap. Den fører til en falsk hjemmeside.</p>
        @endif
    </div>
</figure>
