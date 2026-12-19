<x-scam.page
    type="bill"
    official-title="Det siger myndighederne"
    description="Har du fået en mail om, at en betaling fejlede, og at du skal skrive dine kortoplysninger igen? Se, hvordan den falske mail om en regning eller et abonnement ser ud."
    claim="Mailen siger, at en betaling er gået galt, og at du skal skrive dine kortoplysninger igen for at beholde dit abonnement. Den ligner en mail fra et sted, hvor du ser film, fra dit elselskab eller fra dit telefonselskab."
>
    <x-slot:example>
        <x-ui.mail-example from="Kundeservice" address="faktura@streaming-betaling.example" subject="Din betaling blev afvist" action="Opdatér betaling">
            <p>Kære kunde.</p>
            <p>Vi kunne ikke trække betalingen for dit abonnement.</p>
            <p>
                <x-ui.mark number="2">Opdatér dine kortoplysninger</x-ui.mark>
                <x-ui.mark number="3">inden 48 timer</x-ui.mark>. Ellers lukker vi din konto.
            </p>
        </x-ui.mail-example>
    </x-slot:example>

    <x-slot:signs>
        <x-ui.step number="1" tone="fraud" title="Adressen passer ikke til firmaet">
            Adressen efter @ er ikke firmaets egen.
        </x-ui.step>
        <x-ui.step number="2" tone="fraud" title="Du skal skrive dine kortoplysninger">
            Linket fører til en side, der ligner firmaets. Det, du skriver der, havner hos svindlerne.
        </x-ui.step>
        <x-ui.step number="3" tone="fraud" title="Du skal skynde dig">
            Fristen er kort, så du ikke når at tænke dig om eller spørge nogen.
        </x-ui.step>
    </x-slot:signs>

    <x-slot:lookup>
        Er du kunde hos firmaet? Log selv ind på deres hjemmeside eller i deres app, og se, om der mangler en betaling.
    </x-slot:lookup>

    <x-slot:official>
        <p>
            Ingen rigtige virksomheder eller myndigheder beder om kortoplysninger, MitID eller adgangskoder i en mail eller sms.
            Det skriver myndighedernes side sikkerdigital.dk.
        </p>
        <p><x-ui.link :href="config('scams.types.bill.official')">Læs rådene på sikkerdigital.dk</x-ui.link></p>
    </x-slot:official>

    <x-slot:after>
        Har du skrevet dine kortoplysninger, så spær kortet med det samme.
    </x-slot:after>
</x-scam.page>
