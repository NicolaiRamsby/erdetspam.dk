<x-forward.page
    program="gmail"
    description="Se trin for trin, hvordan du videresender en mail i Gmail, både på computeren og i Gmail-appen på telefon og tablet."
    intro="Her er trinnene til Gmail på computeren og til Gmail-appen på telefon og tablet."
>
    <x-ui.section id="computer" title="På computeren">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Klik ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title='Klik på "Videresend"'>
                Knappen står nederst i mailen.
            </x-ui.step>
            <x-ui.step number="3" title="Skriv adressen som modtager">
                Skriv {{ config('erdetspam.inbox_address') }}.
            </x-ui.step>
            <x-ui.step number="4" title='Klik på "Send"'>
                Så får du svar på mail.
            </x-ui.step>
        </ol>

        <p class="mt-10 max-w-read">
            Kan du ikke se "Videresend"? Klik på de tre prikker øverst i mailen, og vælg "Videresend".
        </p>
    </x-ui.section>

    <x-ui.section id="app" title="I Gmail-appen på telefon og tablet">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Tryk ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title='Tryk på "Videresend"'>
                Knappen står nederst i mailen.
            </x-ui.step>
            <x-ui.step number="3" title="Skriv adressen som modtager">
                Skriv {{ config('erdetspam.inbox_address') }}.
            </x-ui.step>
            <x-ui.step number="4" title='Tryk på "Send"'>
                Så får du svar på mail.
            </x-ui.step>
        </ol>

        <p class="mt-10 max-w-read">
            Kan du ikke se "Videresend"? Tryk på de tre prikker øverst i mailen, og vælg "Videresend".
        </p>
    </x-ui.section>
</x-forward.page>
