<x-scam.page
    type="package"
    description="Har du fået en mail om, at din pakke er sat i bero, eller at du skal betale et lille beløb? Se, hvordan den falske pakkemail ser ud, og hvad du skal gøre."
    claim="Mailen siger, at din pakke ikke kan leveres, før du har bekræftet din adresse eller betalt et lille beløb. Den ligner en mail fra PostNord eller et andet pakkefirma."
>
    <x-slot:example>
        <x-ui.mail-example from="PostNord Levering" address="besked@pakke-levering.example" subject="Din pakke kunne ikke leveres" action="Bekræft adresse">
            <p>Kære kunde.</p>
            <p>Din pakke er sat i bero, fordi der mangler et husnummer.</p>
            <p>
                Bekræft din adresse, og betal <x-ui.mark number="2">19 kr.</x-ui.mark>
                <x-ui.mark number="3">inden 24 timer</x-ui.mark>. Ellers sendes pakken retur.
            </p>
        </x-ui.mail-example>
    </x-slot:example>

    <x-slot:signs>
        <x-ui.step number="1" tone="fraud" title="Adressen passer ikke til navnet">
            Navnet siger PostNord, men adressen efter @ er en helt anden.
        </x-ui.step>
        <x-ui.step number="2" tone="fraud" title="Beløbet er lille">
            Så taster du dit kort uden at tænke over det. Det er kortoplysningerne, de vil have.
        </x-ui.step>
        <x-ui.step number="3" tone="fraud" title="Du skal skynde dig">
            Fristen er kort, så du ikke når at tænke dig om eller spørge nogen.
        </x-ui.step>
    </x-slot:signs>

    <x-slot:lookup>
        Venter du en pakke? Find den selv i firmaets app eller på deres hjemmeside. Brug ikke linket i mailen.
    </x-slot:lookup>

    <x-slot:official>
        <p>
            PostNords mails om pakker kommer fra postnord.dk, postdanmark.dk eller postnord.com.
            Siger en mail, at den er fra PostNord, og står der noget andet, er den falsk.
            Står der det rigtige, kan den stadig være falsk.
        </p>
        <p><x-ui.link :href="config('scams.types.package.official')">Læs PostNords råd om falske beskeder</x-ui.link></p>
    </x-slot:official>
</x-scam.page>
