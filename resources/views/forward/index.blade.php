<x-ui.layout
    title="Sådan videresender du en mail | erdetspam.dk"
    description="Se trin for trin, hvordan du videresender en mail i Gmail, Outlook og Mail på iPhone, iPad og Mac, så du kan få tjekket en mail, du er i tvivl om."
>
    <section class="mx-auto max-w-3xl px-5 pb-6 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">Sådan videresender du en mail</h1>

        <p class="mt-5 max-w-read text-lead">
            Du sender mailen videre til os, og så får du svar på mail. Vælg det mailprogram, du bruger.
        </p>

        <x-ui.address class="mt-10" :address="$inboxAddress" />
    </section>

    <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <ul class="grid gap-5 sm:grid-cols-2">
            @foreach ($programs as $name => $program)
                <x-ui.nav-card :href="route('forward.'.$name)" :title="$program['name']">
                    {{ $program['summary'] }}
                </x-ui.nav-card>
            @endforeach
        </ul>

        <p class="mt-8 max-w-read">
            Læser du din mail i appen Mail på en iPhone eller iPad, så vælg den. Det gælder også, hvis din adresse ender på gmail.com eller hotmail.com.
        </p>
    </section>

    <x-ui.section id="andet" title="Bruger du et andet program?">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Tryk ikke på links eller filer i den.
            </x-ui.step>
            <x-ui.step number="2" title='Find "Videresend"'>
                Nogle steder er det en pil, der peger mod højre. Andre steder skal du først trykke på tre prikker.
            </x-ui.step>
            <x-ui.step number="3" title="Skriv adressen som modtager">
                Skriv {{ $inboxAddress }}, og tryk på "Send". Så får du svar på mail.
            </x-ui.step>
        </ol>
    </x-ui.section>
</x-ui.layout>
