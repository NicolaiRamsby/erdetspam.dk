<x-forward.page
    program="mac"
    description="Se trin for trin, hvordan du videresender en mail i programmet Mail på en Mac, så du kan få tjekket en mail, du er i tvivl om."
    intro="Her er trinnene til programmet Mail på en Mac-computer."
>
    <x-ui.section id="mac" title="Sådan gør du">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Klik på mailen, du er i tvivl om">
                Klik ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title="Før musen op over den øverste del af mailen">
                Så kommer der knapper frem.
            </x-ui.step>
            <x-ui.step number="3" title="Klik på den buede pil, der peger mod højre">
                Den hedder "Videresend".
            </x-ui.step>
            <x-ui.step number="4" title="Skriv adressen som modtager">
                Skriv {{ config('erdetspam.inbox_address') }}.
            </x-ui.step>
            <x-ui.step number="5" title="Klik på knappen Send">
                Så får du svar på mail.
            </x-ui.step>
        </ol>
    </x-ui.section>
</x-forward.page>
