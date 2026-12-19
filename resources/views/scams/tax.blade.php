<x-scam.page
    type="tax"
    description="Har du fået en mail om, at du har penge til gode i skat? Se, hvordan den falske mail fra Skattestyrelsen ser ud, og hvad du skal gøre."
    claim="Mailen siger, at du har penge til gode i skat, og at du skal trykke på et link for at få dem."
>
    <x-slot:example>
        <x-ui.mail-example from="Skattestyrelsen" address="besked@skat-udbetaling.example" subject="Du har penge til gode" action="Få dine penge">
            <p>Kære skatteyder.</p>
            <p>Vi har gennemgået din årsopgørelse. Du har <x-ui.mark number="2">3.482,50 kr.</x-ui.mark> til gode.</p>
            <p>
                <x-ui.mark number="3">Bekræft din bankkonto</x-ui.mark>
                <x-ui.mark number="4">inden 48 timer</x-ui.mark>, så udbetaler vi pengene.
            </p>
        </x-ui.mail-example>
    </x-slot:example>

    <x-slot:signs>
        <x-ui.step number="1" tone="fraud" title="Adressen passer ikke til navnet">
            Navnet siger Skattestyrelsen, men adressen efter @ er en helt anden.
        </x-ui.step>
        <x-ui.step number="2" tone="fraud" title="Der står et beløb">
            Skattestyrelsen skriver aldrig beløb i mails og sms'er.
        </x-ui.step>
        <x-ui.step number="3" tone="fraud" title="Du skal oplyse din konto eller dit kort">
            Skattestyrelsen beder ikke om konto- eller kortoplysninger i mails og sms'er.
        </x-ui.step>
        <x-ui.step number="4" tone="fraud" title="Du skal skynde dig">
            Fristen er kort, så du ikke når at tænke dig om eller spørge nogen.
        </x-ui.step>
    </x-slot:signs>

    <x-slot:lookup>
        Vil du vide, om du har penge til gode? Gå selv ind på skat.dk, og log ind der.
    </x-slot:lookup>

    <x-slot:official>
        <p>
            Skattestyrelsen skriver aldrig beløb i mails og sms'er og beder ikke om dine konto- eller kortoplysninger.
            Har du penge til gode, kommer de af sig selv på din NemKonto.
        </p>
        <p><x-ui.link :href="config('scams.types.tax.official')">Se Skattestyrelsens eksempler på falske mails</x-ui.link></p>
    </x-slot:official>
</x-scam.page>
