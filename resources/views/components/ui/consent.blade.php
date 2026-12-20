@props(['id' => '', 'preview' => false])

@php
    // In the design guide the question stands in the page like any other component. On the site
    // it lies over the foot of the window, so asking does not move what the reader is looking at.
    $frame = $preview
        ? 'rounded-card border-2 border-line-soft bg-white'
        : 'fixed inset-x-0 bottom-0 z-40 max-h-[85vh] overflow-y-auto border-t-4 border-brand bg-white';
    $titleId = $preview ? 'consent-title-preview' : 'consent-title';
@endphp

{{-- Asks before a visit is counted. The two answers look the same, so neither is the easy one,
     and the page can be read and used without answering. Hidden until the script shows it:
     without the script nothing is counted, so there is nothing to ask. --}}
<section
    aria-labelledby="{{ $titleId }}"
    @unless ($preview) data-consent data-analytics-id="{{ $id }}" hidden @endunless
    {{ $attributes->class($frame) }}
>
    <div class="mx-auto max-w-3xl px-5 py-4 sm:px-8 sm:py-5">
        <h2 id="{{ $titleId }}" tabindex="-1" data-consent-title class="text-subtitle font-bold focus:outline-none">Må vi tælle dit besøg?</h2>

        <p class="mt-1 max-w-read text-note">
            Siger du ja, gemmer Google Analytics en lille fil, en cookie, i din browser.
            Så kan vi og Google se, hvilke sider du læser, hvad du læser dem på, og cirka hvor i landet du er.
            Du kan altid ændre dit valg nederst på siden.
            <x-ui.link :href="route('privacy').'#hjemmesiden'">Læs mere om cookies</x-ui.link>.
        </p>

        {{-- Filled in when the reader comes back to change the answer. --}}
        <p data-consent-current hidden class="mt-3 max-w-read text-note font-bold"></p>

        <div class="mt-4 grid max-w-sm grid-cols-2 gap-3">
            <x-ui.button variant="secondary" data-consent-answer="yes">Ja tak</x-ui.button>
            <x-ui.button variant="secondary" data-consent-answer="no">Nej tak</x-ui.button>
        </div>
    </div>
</section>
