<x-forward.page
    program="outlook"
    description="Se trin for trin, hvordan du videresender en mail i Outlook, Hotmail og Live, både på computeren og i Outlook-appen på telefonen."
    intro="Her er trinnene til Outlook på computeren og til Outlook-appen. Har du en Hotmail- eller Live-adresse, bruger du også Outlook."
>
    <x-ui.section id="computer" title="På computeren">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Klik ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title='Klik på "Videresend"' />
            <x-ui.step number="3" title="Skriv adressen som modtager">
                Skriv {{ config('erdetspam.inbox_address') }} i feltet "Til".
            </x-ui.step>
            <x-ui.step number="4" title='Klik på "Send"'>
                Så får du svar på mail.
            </x-ui.step>
        </ol>

        <p class="mt-10 max-w-read">Videresend én mail ad gangen.</p>

        <p class="mt-4 max-w-read">
            Brugte du før programmet Mail i Windows? Microsoft har lukket det og henviser til Outlook.
        </p>
    </x-ui.section>

    <x-ui.section id="app" title="I Outlook-appen på telefonen">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Tryk ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title="Tryk på de tre prikker">
                De står øverst til højre i mailen.
            </x-ui.step>
            <x-ui.step number="3" title='Tryk på "Videresend"' />
            <x-ui.step number="4" title="Skriv adressen som modtager">
                Skriv {{ config('erdetspam.inbox_address') }} i feltet "Til".
            </x-ui.step>
            <x-ui.step number="5" title='Tryk på "Send"'>
                Så får du svar på mail.
            </x-ui.step>
        </ol>
    </x-ui.section>
</x-forward.page>
