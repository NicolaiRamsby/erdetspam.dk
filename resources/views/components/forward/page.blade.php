@props(['program', 'description', 'intro'])

@php
    $guide = config("guides.programs.$program");
    $inboxAddress = config('erdetspam.inbox_address');
    $checked = \Illuminate\Support\Carbon::parse($guide['checked_on'])->locale('da')->isoFormat('D. MMMM YYYY');
@endphp

{{--
    One page about forwarding a mail in one mail program. Every page has the same parts in
    the same order: the address, the numbered steps for each device, and the way back.
    The steps come from the maker's own help pages only, see docs/adr/0013.
--}}
<x-ui.layout :title="$guide['title'].' | erdetspam.dk'" :description="$description">
    <section class="mx-auto max-w-3xl px-5 pb-6 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">{{ $guide['title'] }}</h1>

        <p class="mt-5 max-w-read text-lead">{{ $intro }}</p>

        <x-ui.address class="mt-10" :address="$inboxAddress" />
    </section>

    {{ $slot }}

    <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <p class="max-w-read text-note">Vejledningen er kontrolleret den {{ $checked }}.</p>

        <p class="mt-8"><x-ui.link :href="route('forward')">Se de andre mailprogrammer</x-ui.link></p>
    </section>
</x-ui.layout>
