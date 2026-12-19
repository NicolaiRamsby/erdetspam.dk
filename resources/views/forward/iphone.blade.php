<x-forward.page
    program="iphone"
    description="Se trin for trin, hvordan du videresender en mail i appen Mail på din iPhone eller iPad, så du kan få tjekket en mail, du er i tvivl om."
    intro="Her er trinnene til appen Mail på iPhone og iPad."
>
    <x-ui.section id="iphone" title="På iPhone">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Tryk ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title="Tryk på den buede pil, der peger mod venstre" />
            <x-ui.step number="3" title='Tryk på "Videresend"' />
            <x-ui.step number="4" title='Tryk på "Inkluder ikke", hvis telefonen spørger'>
                Den spørger kun, hvis der er filer med i mailen.
            </x-ui.step>
            <x-ui.step number="5" title="Skriv adressen som modtager">
                Skriv {{ config('erdetspam.inbox_address') }}.
            </x-ui.step>
            <x-ui.step number="6" title="Tryk på den blå knap med en pil">
                Pilen peger op. Så får du svar på mail.
            </x-ui.step>
        </ol>
    </x-ui.section>

    <x-ui.section id="ipad" title="På iPad">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Tryk ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title="Tryk på den buede pil, der peger mod højre" />
            <x-ui.step number="3" title='Tryk på "Inkluder ikke", hvis din iPad spørger'>
                Den spørger kun, hvis der er filer med i mailen.
            </x-ui.step>
            <x-ui.step number="4" title="Skriv adressen som modtager">
                Skriv {{ config('erdetspam.inbox_address') }}.
            </x-ui.step>
            <x-ui.step number="5" title="Send mailen">
                Så får du svar på mail.
            </x-ui.step>
        </ol>
    </x-ui.section>
</x-forward.page>
