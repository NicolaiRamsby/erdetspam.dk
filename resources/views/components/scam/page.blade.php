@props([
    'type',
    'description',
    'claim',
    'officialTitle' => 'Det siger de selv',
    'afterTitle' => 'Har du allerede trykket?',
])

@php
    $scam = config("scams.types.$type");
    $inboxAddress = config('erdetspam.inbox_address');
@endphp

{{--
    One page about one kind of scam mail. Every page has the same six parts in the same
    order, so a reader who has seen one knows where to look on the next.
--}}
<x-ui.layout :title="$scam['title'].' | erdetspam.dk'" :description="$description">
    <section class="mx-auto max-w-3xl px-5 pb-6 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">{{ $scam['title'] }}</h1>

        <p class="mt-5 max-w-read text-lead">{{ $claim }}</p>
    </section>

    <section class="mx-auto max-w-3xl px-5 py-8 sm:px-8">
        {{ $example }}
    </section>

    <x-ui.section id="tegn" title="Sådan kender du den">
        <ol class="space-y-8">
            {{ $signs }}
        </ol>
    </x-ui.section>

    <x-ui.section id="goer" title="Sådan gør du">
        <ol class="space-y-8">
            @isset($steps)
                {{ $steps }}
            @else
                <x-ui.step number="1" title="Tryk ikke på linket">
                    Åbn heller ikke vedhæftede filer.
                </x-ui.step>
                <x-ui.step number="2" title="Videresend mailen til os">
                    Send den til {{ $inboxAddress }}, så svarer vi, om den ligner svindel.
                </x-ui.step>
                <x-ui.step number="3" title="Slå sagen op selv">
                    {{ $lookup }}
                </x-ui.step>
            @endisset
        </ol>
    </x-ui.section>

    <x-ui.section id="kilde" :title="$officialTitle">
        <div class="max-w-read space-y-5">
            {{ $official }}
        </div>
    </x-ui.section>

    <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <x-ui.callout icon="phone" :title="$afterTitle">
            {{ $after ?? 'Tag det roligt.' }}
            <x-ui.link :href="route('help')">Se, hvem du skal ringe til</x-ui.link>.
        </x-ui.callout>

        <p class="mt-10"><x-ui.link :href="route('scams')">Se de andre svindelmails</x-ui.link></p>
    </section>
</x-ui.layout>
