@php
    $pairs = [
        ['do' => 'Slet mailen.', 'dont' => 'Det anbefales at foretage sletning af den pågældende e-mail.', 'why' => 'Korte sætninger og hverdagsord. Sig, hvad man skal gøre.'],
        ['do' => 'Vi har fundet tydelige tegn på, at nogen prøver at snyde dig.', 'dont' => 'ADVARSEL! Phishing-forsøg opdaget!', 'why' => 'Rolig stemme. Ingen udråbstegn, ingen store bogstaver og ingen fagord.'],
        ['do' => 'Vi fandt ingen tegn på svindel. Det betyder ikke, at mailen med sikkerhed er ægte.', 'dont' => 'Mailen er sikker.', 'why' => 'Vi lover aldrig, at en mail er sikker. Vi kan ikke se alt.'],
        ['do' => 'Ring til din bank med det samme. De kan spærre dit kort.', 'dont' => 'Du kan have mistet alle dine penge.', 'why' => 'Vi skræmmer ikke. Vi siger, hvad man kan gøre nu.'],
    ];
@endphp

<x-guide.section id="sprog" title="Sprog" intro="Vi skriver, som en god nabo ville sige det over hækken. Vi siger du, og vi siger vi om os selv.">
    <ul class="space-y-6">
        @foreach ($pairs as $pair)
            <x-ui.card as="li">
                <p class="font-bold">{{ $pair['why'] }}</p>
                <dl class="mt-4 space-y-3">
                    <div class="flex gap-3">
                        <dt class="flex shrink-0 items-center gap-2 font-bold text-brand sm:w-32"><x-ui.icon name="check" class="size-6" />Sådan</dt>
                        <dd>{{ $pair['do'] }}</dd>
                    </div>
                    <div class="flex gap-3">
                        <dt class="shrink-0 font-bold sm:w-32">Ikke sådan</dt>
                        <dd>{{ $pair['dont'] }}</dd>
                    </div>
                </dl>
            </x-ui.card>
        @endforeach
    </ul>
</x-guide.section>
