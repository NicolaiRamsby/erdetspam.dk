<x-scam.page
    type="bank"
    official-title="Det siger myndighederne og MitID"
    description="Har du fået en mail fra banken om at bekræfte dine oplysninger, eller om penge retur på dit kort? Se, hvordan den falske mail ser ud, og hvad du skal gøre."
    claim="Mailen siger, at du skal bekræfte dine oplysninger, eller at du har fået penge retur på dit kort."
>
    <x-slot:example>
        <x-ui.mail-example from="Din bank" address="sikkerhed@netbank-kontrol.example" subject="Bekræft dine oplysninger" action="Bekræft nu">
            <p>Kære kunde.</p>
            <p><x-ui.mark number="2">Vi har set et forsøg på at bruge dit kort</x-ui.mark>.</p>
            <p><x-ui.mark number="3">Bekræft dine oplysninger med MitID</x-ui.mark>, så dit kort ikke bliver spærret.</p>
        </x-ui.mail-example>
    </x-slot:example>

    <x-slot:signs>
        <x-ui.step number="1" tone="fraud" title="Adressen passer ikke til banken">
            Adressen efter @ er ikke bankens egen.
        </x-ui.step>
        <x-ui.step number="2" tone="fraud" title="Den gør dig bange">
            En besked om, at nogen har brugt dit kort, får de fleste til at handle hurtigt. Det er meningen.
        </x-ui.step>
        <x-ui.step number="3" tone="fraud" title="Du skal godkende med MitID eller skrive kortoplysninger">
            Ingen rigtig bank beder om det i en mail.
        </x-ui.step>
    </x-slot:signs>

    <x-slot:lookup>
        Ring selv til din bank. Find nummeret i din netbank eller på bankens egen hjemmeside.
    </x-slot:lookup>

    <x-slot:official>
        <p>
            Ingen rigtige virksomheder eller myndigheder beder om kortoplysninger, MitID eller adgangskoder i en mail eller sms.
            Det skriver myndighedernes side sikkerdigital.dk.
        </p>
        <p><x-ui.link :href="config('scams.types.bank.official')">Læs rådene på sikkerdigital.dk</x-ui.link></p>
        <p>
            MitID skriver, at du aldrig skal dele dine koder. Heller ikke med en, der siger, at de er fra banken.
        </p>
        <p><x-ui.link :href="config('scams.types.mitid.official')">Læs MitID's råd om svindel</x-ui.link></p>
    </x-slot:official>

    <x-slot:after>
        Har du godkendt noget eller skrevet dine kortoplysninger, så ring til din bank med det samme.
    </x-slot:after>
</x-scam.page>
