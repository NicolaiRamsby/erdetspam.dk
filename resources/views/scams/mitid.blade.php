<x-scam.page
    type="mitid"
    description="Har du fået en mail om, at dit MitID udløber eller bliver spærret? Se, hvordan den falske mail om MitID ser ud, og hvad du skal gøre."
    claim="Mailen siger, at dit MitID udløber eller bliver spærret, hvis du ikke trykker på et link og logger ind."
>
    <x-slot:example>
        <x-ui.mail-example from="MitID Support" address="service@mitid-fornyelse.example" subject="Dit MitID udløber i dag" action="Forny MitID">
            <p>Kære bruger.</p>
            <p>Dit MitID skal fornyes <x-ui.mark number="2">i dag</x-ui.mark>. Ellers bliver det spærret.</p>
            <p>Tryk på knappen, og <x-ui.mark number="3">log ind med dit bruger-ID og din kode</x-ui.mark>.</p>
        </x-ui.mail-example>
    </x-slot:example>

    <x-slot:signs>
        <x-ui.step number="1" tone="fraud" title="Adressen passer ikke til navnet">
            Navnet siger MitID, men adressen efter @ er en helt anden.
        </x-ui.step>
        <x-ui.step number="2" tone="fraud" title="Du skal skynde dig">
            Fristen er kort, så du ikke når at tænke dig om eller spørge nogen.
        </x-ui.step>
        <x-ui.step number="3" tone="fraud" title="Du skal give dit bruger-ID eller dine koder">
            Linket fører til en side, der ligner den rigtige. Det, du skriver der, havner hos svindlerne.
        </x-ui.step>
    </x-slot:signs>

    <x-slot:lookup>
        Er du i tvivl om dit MitID? Åbn selv MitID-appen, eller gå selv ind på mitid.dk.
    </x-slot:lookup>

    <x-slot:official>
        <p>
            MitID skriver, at ingen myndigheder eller rigtige virksomheder beder om dine MitID-oplysninger, uden at du selv har henvendt dig.
            Del aldrig dine koder med nogen. Heller ikke med en, der siger, at de er fra banken eller fra MitID.
        </p>
        <p><x-ui.link :href="config('scams.types.mitid.official')">Læs MitID's råd om svindel</x-ui.link></p>
    </x-slot:official>

    <x-slot:after>
        Har du givet dit bruger-ID eller dine koder, så ring til MitID Support med det samme.
    </x-slot:after>
</x-scam.page>
