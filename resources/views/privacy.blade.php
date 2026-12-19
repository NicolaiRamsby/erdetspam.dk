<x-ui.layout
    title="Sådan passer vi på din mail | erdetspam.dk"
    description="Vi læser den mail, du sender, for at kunne svare dig. Når du har fået svar, sletter vi den. Læs, hvad vi gemmer, og hvem der står bag."
>
    <section class="mx-auto max-w-3xl px-5 pb-10 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">Sådan passer vi på din mail</h1>

        <p class="mt-5 max-w-read text-lead">
            Vi læser den mail, du sender, for at kunne svare dig. Når du har fået svar, sletter vi den.
        </p>

        <p class="mt-6 max-w-read font-bold">
            Vi bruger ikke din adresse til andet, og vi giver ikke dine oplysninger videre.
        </p>
    </section>

    <x-ui.section id="mailen" title="Hvad sker der med mailen?">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Du videresender en mail">
                Du sender den til {{ $inboxAddress }}.
            </x-ui.step>
            <x-ui.step number="2" title="Et program læser teksten">
                Det ser efter tegn på svindel. Ingen mennesker læser din mail.
            </x-ui.step>
            <x-ui.step number="3" title="Du får svar på mail">
                Vi sender svaret til den adresse, du skrev fra.
            </x-ui.step>
            <x-ui.step number="4" title="Vi sletter mailen">
                Det sker, når svaret er sendt. Som regel inden for få minutter.
            </x-ui.step>
        </ol>

        <p class="mt-10 max-w-read">
            Står der noget om andre mennesker i mailen, bliver det behandlet på samme måde og slettet sammen med mailen.
        </p>
    </x-ui.section>

    <x-ui.section id="gemmer" title="Hvad gemmer vi?">
        <ul class="space-y-8">
            <x-ui.fact icon="trash" title="Ikke din mail og ikke din adresse">
                Begge dele er væk hos os, når du har fået svar. Kan vi ikke svare med det samme, bliver mailen slettet senest et døgn efter.
            </x-ui.fact>
            <x-ui.fact icon="search" title="Tal, der ikke kan føres tilbage til dig">
                Vi tæller, hvor mange mails vi har tjekket, og hvad svaret blev.
            </x-ui.fact>
            <x-ui.fact icon="lock" title="Koder i et døgn">
                Vi tæller, hvor mange mails der kommer fra samme adresse, og hvor mange der kommer fra adresser med det samme navn efter @. Så kan tjenesten ikke blive misbrugt.
                Vi gemmer ikke adressen, kun koder, som ikke kan laves om til adressen igen.
            </x-ui.fact>
        </ul>
    </x-ui.section>

    <x-ui.section id="hjemmesiden" title="Hjemmesiden">
        <p class="max-w-read">
            Hjemmesiden bruger ingen cookies og holder ikke øje med, hvad du trykker på.
        </p>

        <p class="mt-6 max-w-read">
            Som på alle hjemmesider ser vores server din IP-adresse, når du besøger siden.
            Det er det nummer, din internetforbindelse har. Vi gemmer den ikke, medmindre der sker en fejl på siden.
        </p>
    </x-ui.section>

    <x-ui.section
        id="hjaelpere"
        title="Hvem hjælper os?"
        intro="Vi bruger tre firmaer til at drive tjenesten. De må kun bruge oplysningerne til at løse opgaven for os."
    >
        <ul class="space-y-6">
            <li>
                <h3 class="text-subtitle font-bold">Mailgun</h3>
                <p class="mt-1 max-w-read">
                    Modtager din mail og sender vores svar. De gemmer ikke mailens indhold.
                    De gemmer en liste over afsender, modtager og emne i op til 30 dage.
                </p>
            </li>
            <li>
                <h3 class="text-subtitle font-bold">DigitalOcean</h3>
                <p class="mt-1 max-w-read">Driver den server i Tyskland, hvor programmet kører.</p>
            </li>
            <li>
                <h3 class="text-subtitle font-bold">Cloudflare</h3>
                <p class="mt-1 max-w-read">Beskytter hjemmesiden og den forbindelse, din mail kommer ind ad.</p>
            </li>
        </ul>

        <p class="mt-10 max-w-read">
            Din mail bliver behandlet i EU. Firmaerne er amerikansk ejede og har forpligtet sig til
            at følge EU's regler, hvis oplysninger kommer uden for EU.
        </p>

        @if (config('erdetspam.unsafe_sites.enabled'))
            {{-- Shown only while we actually ask: the page says what happens, not what could happen.
                 After the lines about the three firms above, which are not written about Google. --}}
            <h3 class="mt-10 text-subtitle font-bold">Google</h3>
            <p class="mt-1 max-w-read">
                Vi spørger Google, om de hjemmesider, mailen linker til, står på deres liste over usikre sider.
                Google får kun hjemmesidens navn, for eksempel eksempel.dk.
                De får ikke mailen, ikke din adresse og ikke resten af linket.
            </p>
        @endif
    </x-ui.section>

    <x-ui.section id="rettigheder" title="Dine rettigheder">
        <p class="max-w-read">
            Du kan altid skrive til os og spørge, hvad vi har om dig, eller bede os slette det.
            Fordi vi sletter mailen, når du har fået svar, har vi som regel ingenting.
        </p>

        <p class="mt-6 max-w-read">
            Er du utilfreds, kan du klage til Datatilsynet på
            <x-ui.link href="https://www.datatilsynet.dk">datatilsynet.dk</x-ui.link>.
        </p>
    </x-ui.section>

    <x-ui.section id="bag" title="Hvem står bag?">
        <p class="max-w-read">
            erdetspam.dk drives af {{ $operator['name'] }}, CVR-nr. {{ $operator['cvr'] }}@isset($operator['address']), {{ $operator['address'] }}@endisset.
            Skriv til <x-ui.link :href="'mailto:'.$contactAddress">{{ $contactAddress }}</x-ui.link>.
        </p>

        <p class="mt-6 max-w-read text-note">
            Vi behandler oplysningerne, fordi det er nødvendigt for at give dig det svar, du beder om,
            og for at beskytte tjenesten mod misbrug (databeskyttelsesforordningens artikel 6, stk. 1, litra f).
        </p>
    </x-ui.section>
</x-ui.layout>
