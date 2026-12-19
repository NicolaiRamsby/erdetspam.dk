<x-ui.layout
    title="Spørgsmål og svar | erdetspam.dk"
    description="Hvad koster det, hvem står bag, og kan du stole på svaret? Her er svar på det, mange spørger om, når de vil have tjekket en mail."
>
    <section class="mx-auto max-w-3xl px-5 pb-6 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">Spørgsmål og svar</h1>

        <p class="mt-5 max-w-read text-lead">
            Her er svar på det, mange spørger om.
        </p>
    </section>

    <section class="mx-auto max-w-3xl space-y-10 px-5 py-10 sm:px-8">
        <x-ui.question title="Hvad koster det?">
            Ingenting. Tjenesten er gratis og uden reklamer.
        </x-ui.question>

        <x-ui.question title="Hvem står bag?">
            {{ $operator['name'] }}, et lille dansk softwarefirma.
            <x-ui.link :href="route('privacy')">Læs mere under "Sådan passer vi på din mail"</x-ui.link>.
        </x-ui.question>

        <x-ui.question title="Hvad sker der med min mail?">
            Et program læser teksten, og du får svar. Bagefter sletter vi mailen.
            <x-ui.link :href="route('privacy')">Læs, hvordan vi passer på din mail</x-ui.link>.
        </x-ui.question>

        <x-ui.question title="Hvordan videresender jeg en mail?">
            Åbn mailen, tryk på "Videresend", skriv {{ $inboxAddress }} som modtager, og tryk på "Send".
            <x-ui.link :href="route('forward')">Se, hvordan du gør i dit mailprogram</x-ui.link>.
        </x-ui.question>

        <x-ui.question title="Hvor hurtigt får jeg svar?">
            Som regel inden for få minutter.
        </x-ui.question>

        <x-ui.question title="Jeg har ikke fået svar. Hvad gør jeg?">
            Kig i mappen med uønsket post. Er svaret ikke kommet efter en time, så send mailen igen.
            Hjælper det ikke, så skriv til <x-ui.link :href="'mailto:'.$contactAddress">{{ $contactAddress }}</x-ui.link>.
        </x-ui.question>

        <x-ui.question title="Kan jeg stole på svaret?">
            Svaret er en vurdering ud fra de tegn, vi kender. Er du stadig i tvivl, så ring til firmaet eller myndigheden på et nummer, du selv finder. Svar ikke på mailen.
        </x-ui.question>

        <x-ui.question title='Svaret siger "ingen tegn på svindel". Er mailen så sikker?'>
            Nej. Det betyder, at vi ikke fandt noget. Beder mailen om penge, koder eller oplysninger, så ring først til firmaet eller myndigheden på et nummer, du selv finder.
        </x-ui.question>

        <x-ui.question title="Hvad er forskellen på spam og svindel?">
            Spam er reklame, du ikke har bedt om. Den vil sælge dig noget. Svindel vil snyde dig for penge eller oplysninger.
        </x-ui.question>

        <x-ui.question title="Skal jeg anmelde en svindelmail?">
            Har du ikke trykket på noget, er det nok at slette den. Har du mistet penge, så se
            <x-ui.link :href="route('help')">"Har du klikket?"</x-ui.link>.
        </x-ui.question>

        <x-ui.question title="Jeg har allerede klikket. Hvad gør jeg?">
            Tag det roligt. <x-ui.link :href="route('help')">Se, hvem du skal ringe til</x-ui.link>.
        </x-ui.question>
    </section>
</x-ui.layout>
