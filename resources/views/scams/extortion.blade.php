<x-scam.page
    type="extortion"
    official-title="Det siger myndighederne"
    after-title="Har du allerede betalt?"
    description="Har du fået en mail, hvor nogen påstår at have optagelser af dig og kræver penge? Den er falsk. Se, hvordan den ser ud, og hvad du skal gøre."
    claim="Mailen påstår, at nogen har filmet dig gennem kameraet i din computer, og kræver penge for ikke at dele optagelserne. Det er ikke sandt."
>
    <x-slot:example>
        <x-ui.mail-example from="Ukendt afsender" address="besked@privat-besked.example" subject="Jeg har optagelser af dig" :address-mark="false">
            <p>Jeg har haft adgang til din computer i flere måneder.</p>
            <p>Jeg kender dit kodeord: <x-ui.mark number="1">sommer1987</x-ui.mark>.</p>
            <p>
                <x-ui.mark number="2">Jeg har filmet dig gennem dit kamera</x-ui.mark>.
                Betal 6.000 kr. <x-ui.mark number="3">inden 48 timer</x-ui.mark>. Ellers sender jeg optagelserne til dine venner og din familie.
            </p>
        </x-ui.mail-example>
    </x-slot:example>

    <x-slot:signs>
        <x-ui.step number="1" tone="fraud" title="Et gammelt kodeord, du kender">
            Det er et gammelt kodeord, som er blevet stjålet et sted, hvor du har brugt det. Det viser ikke, at nogen har været inde på din computer.
        </x-ui.step>
        <x-ui.step number="2" tone="fraud" title="Den påstår at have filmet dig">
            Det er ikke sandt. Afsenderen har ingen optagelser.
        </x-ui.step>
        <x-ui.step number="3" tone="fraud" title="Den truer og giver dig en frist">
            Den vil gøre dig bange, så du betaler uden at spørge nogen.
        </x-ui.step>
    </x-slot:signs>

    <x-slot:steps>
        <x-ui.step number="1" title="Betal ikke">
            Truslen er tom.
        </x-ui.step>
        <x-ui.step number="2" title="Svar ikke">
            Tryk heller ikke på links i mailen.
        </x-ui.step>
        <x-ui.step number="3" title="Slet mailen">
            Bruger du stadig kodeordet fra mailen et sted, så skift det.
        </x-ui.step>
    </x-slot:steps>

    <x-slot:official>
        <p>
            Mailen er svindel, og det er ikke sandt, at afsenderen har optagelser af dig.
            Slet mailen, og betal ikke. Det skriver myndighedernes side sikkerdigital.dk.
        </p>
        <p><x-ui.link :href="config('scams.types.extortion.official')">Læs om mailen på sikkerdigital.dk</x-ui.link></p>
    </x-slot:official>

    <x-slot:after>
        Ring til din bank med det samme.
    </x-slot:after>
</x-scam.page>
