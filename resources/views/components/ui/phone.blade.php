@props(['contact', 'label' => true])

@php
    // Numbers are never written in a page: they come from config/help.php, where the source stands.
    $entry = config("help.contacts.$contact");
@endphp

<div {{ $attributes }}>
    @if ($label)
        <p class="font-bold">{{ $entry['label'] }}</p>
    @endif

    <x-ui.button variant="secondary" icon="phone" :href="'tel:'.$entry['tel']" @class(['mt-2' => $label])>Ring {{ $entry['phone'] }}</x-ui.button>

    <p class="mt-3 max-w-read text-note">
        @if ($entry['hours'])
            {{ $entry['hours'] }}
        @endif
        <x-ui.link :href="$entry['source_url']">Se nummeret hos {{ $entry['source_name'] }}</x-ui.link>.
    </p>
</div>
