<x-ui.layout
    title="Er det spam? Få tjekket en mail, du er i tvivl om"
    description="Har du fået en mail, du er i tvivl om? Videresend den til os, så svarer vi dig på mail, om den ligner svindel. Det er gratis."
    :menu="false"
>
    <section class="mx-auto max-w-3xl px-5 pb-10 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">Er du i tvivl om en mail?</h1>

        <p class="mt-5 max-w-read text-lead">
            Send den videre til os. Så svarer vi dig på mail, om den ligner svindel.
        </p>

        <x-ui.address class="mt-10" :address="$inboxAddress" />

        <p class="mt-6 font-bold">Det er gratis. Du skal ikke oprette dig eller installere noget.</p>

        <p class="mt-6 max-w-read">
            <span class="block">Har du allerede trykket på et link?</span>
            <x-ui.link :href="route('help')">Se, hvem du skal ringe til</x-ui.link>
        </p>
    </section>

    <x-ui.section id="saadan" title="Sådan gør du">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Klik ikke på links eller knapper i den, og åbn ikke vedhæftede filer.
            </x-ui.step>
            <x-ui.step number="2" title='Tryk på "Videresend"'>
                Skriv {{ $inboxAddress }} som modtager, og tryk på "Send".
                <x-ui.link :href="route('forward')">Se, hvordan du gør i dit mailprogram</x-ui.link>.
            </x-ui.step>
            <x-ui.step number="3" title="Du får svar på mail">
                Vi skriver, hvad vi har fundet, og hvad du skal gøre nu.
            </x-ui.step>
        </ol>
    </x-ui.section>

    <x-ui.section id="svar" title="Det kan vi svare" intro="Du får ét af fire svar. Vi skriver altid, hvorfor.">
        <ul class="grid gap-5 sm:grid-cols-2">
            <x-ui.verdict-card tone="fraud">
                Vi har fundet tydelige tegn på, at nogen prøver at snyde dig.
            </x-ui.verdict-card>
            <x-ui.verdict-card tone="caution">
                Vi har fundet noget, som svindlere ofte gør. Mailen kan godt være ægte.
            </x-ui.verdict-card>
            <x-ui.verdict-card tone="marketing">
                Mailen ser ud til at være reklame eller et nyhedsbrev.
            </x-ui.verdict-card>
            <x-ui.verdict-card tone="no_signs">
                Vi fandt ingen tegn på svindel. Det betyder ikke, at mailen med sikkerhed er ægte.
            </x-ui.verdict-card>
        </ul>
    </x-ui.section>

    <x-ui.section id="godt-at-vide" title="Godt at vide">
        <x-ui.callout icon="lock" title="Vi beder dig aldrig om kodeord">
            Hverken her eller i vores svar. Det gælder også kortoplysninger og MitID.
        </x-ui.callout>

        <ul class="mt-10 space-y-8">
            <x-ui.fact icon="users" title="Vi kan tage fejl">
                Svaret er en hjælp, ikke en garanti. Er du i tvivl, så spørg en, du stoler på.
            </x-ui.fact>
            <x-ui.fact icon="search" title="Vi læser kun teksten">
                Vi klikker ikke på links og åbner ikke vedhæftede filer.
            </x-ui.fact>
            <x-ui.fact icon="trash" title="Vi gemmer ikke din mail">
                Den bliver slettet, når du har fået svar.
                <x-ui.link :href="route('privacy')">Læs, hvordan vi passer på din mail</x-ui.link>.
            </x-ui.fact>
        </ul>
    </x-ui.section>
</x-ui.layout>
