<x-guide.section id="komponenter" title="Komponenter" intro="Byggeklodserne, som forsiden og resten af siden sættes sammen af. Navnet over hver klods er det, man skriver i koden.">
    <x-guide.example name="x-ui.logo" note="Mærket og navnet. Står øverst på alle sider.">
        <x-ui.logo />
    </x-guide.example>

    <x-guide.example name="x-ui.logo-mark" note="Mærket alene: spørgsmålstegnet i den grønne cirkel. Bruges, hvor der ikke er plads til navnet, fx i fanen i browseren.">
        <div class="flex items-end gap-6">
            <x-ui.logo-mark class="size-20" />
            <x-ui.logo-mark class="size-8" />
            <x-ui.logo-mark class="size-4" />
        </div>
    </x-guide.example>

    <x-guide.example name="x-ui.address" note="Det vigtigste på hele siden: adressen og knappen, der kopierer den.">
        <x-ui.address :address="config('erdetspam.inbox_address')" />
    </x-guide.example>

    <x-guide.example name="x-ui.button" note="Den grønne knap er den ene ting, man skal gøre. Den hvide er til alt andet. Der er højst én grøn knap pr. skærmbillede.">
        <div class="flex flex-wrap gap-4">
            <x-ui.button>Vurdér mailen</x-ui.button>
            <x-ui.button icon="mail-forward">Med ikon</x-ui.button>
            <x-ui.button variant="secondary">Mindre vigtig</x-ui.button>
            <x-ui.button disabled>Kan ikke trykkes</x-ui.button>
        </div>
    </x-guide.example>

    <x-guide.example name="x-ui.consent" note="Spørgsmålet om, vi må tælle besøget. Ligger nederst i vinduet, til der er svaret, og flytter ikke på siden. De to svar er ens: det må ikke være lettere at sige ja end nej, så her er der ingen grøn knap.">
        <x-ui.consent preview />
    </x-guide.example>

    <x-guide.example name="x-ui.consent-choice" note="Vejen tilbage til spørgsmålet. Står nederst på alle sider, når besøg bliver talt, og siger, hvad der er svaret.">
        <p>Du har sagt nej til, at vi tæller dit besøg.</p>
        <p><x-ui.link href="#komponenter">Skift dit valg om cookies</x-ui.link></p>
    </x-guide.example>

    <x-guide.example name="x-ui.link" note="Et link midt i en tekst. Altid understreget, så det kan kendes uden farven.">
        <p class="max-w-read">Den bliver slettet, når du har fået svar. <x-ui.link href="#komponenter">Læs, hvordan vi passer på din mail</x-ui.link>.</p>
    </x-guide.example>

    <x-guide.example name="x-ui.badge" note="Svaret som mærkat. I den mail, vi sender, står det med samme farver og ord, men uden ikon. Mailprogrammer viser ikke vores ikoner.">
        <div class="flex flex-wrap gap-3">
            @foreach (array_keys(config('design.tones')) as $tone)
                <x-ui.badge :tone="$tone" />
            @endforeach
        </div>
        <div class="mt-5">
            <x-ui.badge tone="fraud" size="lg" />
        </div>
    </x-guide.example>

    <x-guide.example name="x-ui.step" note="Et trin i en rækkefølge. Bruges kun, når rækkefølgen betyder noget.">
        <ol class="space-y-8">
            <x-ui.step number="1" title="Åbn mailen, du er i tvivl om">
                Klik ikke på links eller knapper i den, og åbn ikke vedhæftede filer.
            </x-ui.step>
            <x-ui.step number="2" title='Tryk på "Videresend"'>
                Skriv {{ config('erdetspam.inbox_address') }} som modtager, og tryk på "Send".
            </x-ui.step>
        </ol>
    </x-guide.example>

    <x-guide.example name="x-ui.fact" note="Noget, der er godt at vide. Bruges, når rækkefølgen er ligegyldig.">
        <ul class="space-y-8">
            <x-ui.fact icon="users" title="Vi kan tage fejl">
                Svaret er en hjælp, ikke en garanti. Er du i tvivl, så spørg en, du stoler på.
            </x-ui.fact>
        </ul>
    </x-guide.example>

    <x-guide.example name="x-ui.step tone=&quot;fraud&quot;" note="Samme trin, men rødt: tallet peger på et tegn i en opdigtet svindelmail. Bruges kun sammen med x-ui.mail-example.">
        <ol class="space-y-8">
            <x-ui.step number="1" tone="fraud" title="Adressen passer ikke til navnet">
                Navnet siger PostNord, men adressen efter @ er en helt anden.
            </x-ui.step>
        </ol>
    </x-guide.example>

    <x-guide.example name="x-ui.verdict-card" note="Forklarer et svar med mærkat og én sætning.">
        <ul class="grid gap-5 sm:grid-cols-2">
            <x-ui.verdict-card tone="fraud">
                Vi har fundet tydelige tegn på, at nogen prøver at snyde dig.
            </x-ui.verdict-card>
            <x-ui.verdict-card tone="no_signs">
                Det betyder ikke, at mailen med sikkerhed er ægte. Vi kan ikke se alt.
            </x-ui.verdict-card>
        </ul>
    </x-guide.example>

    <x-guide.example name="x-ui.callout" note="Et godt råd eller et løfte, der skal stå tydeligt.">
        <x-ui.callout icon="lock" title="Vi beder dig aldrig om kodeord">
            Hverken her eller i vores svar. Det gælder også kortoplysninger og MitID.
        </x-ui.callout>
    </x-guide.example>

    <x-guide.example name="x-ui.card" note="Et hvidt kort til det, der hører sammen.">
        <x-ui.card>
            <div class="flex items-center gap-4">
                <x-ui.icon-bubble icon="users" />
                <p class="text-subtitle font-bold">Spørg en, du stoler på</p>
            </div>
            <p class="mt-4 max-w-read">Er du i tvivl, så vis mailen til en, du kender, før du gør noget.</p>
        </x-ui.card>
    </x-guide.example>

    <x-guide.example name="x-ui.field" note="Et felt, man kan skrive i. En fejl forklares med ord og ikon lige under feltet.">
        <div class="space-y-6">
            <x-ui.field label="Mailens emne" name="demo_subject" hint="Det, der står øverst i mailen." value="Din pakke venter på dig" />
            <x-ui.field label="Mailens tekst" name="demo_text" multiline rows="3" />
        </div>
    </x-guide.example>

    <x-guide.example name="x-ui.nav" note="Menuen. Fire links med ord, øverst og nederst på alle sider. Forsiden har den kun nederst. Siden, man står på, er markeret øverst. To linjer på en telefon.">
        <x-ui.card>
            <x-ui.nav />
        </x-ui.card>
    </x-guide.example>

    <x-guide.example name="x-ui.nav-card" note="En vej videre til en anden side. Hele kortet kan trykkes.">
        <ul class="grid gap-5 sm:grid-cols-2">
            <x-ui.nav-card href="#komponenter" title="Falsk mail om en pakke">
                Din pakke er sat i bero, eller du skal betale et lille beløb for at få den.
            </x-ui.nav-card>
            <x-ui.nav-card href="#komponenter" title="Falsk mail om MitID">
                Dit MitID skal fornyes, ellers bliver det spærret.
            </x-ui.nav-card>
        </ul>
    </x-guide.example>

    <x-guide.example name="x-ui.mail-example og x-ui.mark" note="En svindelmail, vi selv har skrevet. Aldrig en rigtig mail, aldrig et logo, og intet i den kan trykkes. Adresser ender på .example. De røde tal peger på tegnene og går igen i forklaringen under mailen.">
        <x-ui.mail-example from="PostNord Levering" address="besked@pakke-levering.example" subject="Din pakke kunne ikke leveres" action="Bekræft adresse">
            <p>Kære kunde.</p>
            <p>Betal 19 kr. <x-ui.mark number="2">inden 24 timer</x-ui.mark>. Ellers sendes pakken retur.</p>
        </x-ui.mail-example>
    </x-guide.example>

    <x-guide.example name="x-ui.phone" note="Et telefonnummer, man kan trykke på, med åbningstid og et link til stedet, hvor nummeret står. Nummeret skrives aldrig i siden: det hentes fra config/help.php.">
        <x-ui.phone contact="mitid_support" />
    </x-guide.example>

    <x-guide.example name="x-ui.question" note="Et spørgsmål med svaret synligt. Intet foldes ud.">
        <x-ui.question title="Hvad koster det?">
            Ingenting. Tjenesten er gratis og uden reklamer.
        </x-ui.question>
    </x-guide.example>
</x-guide.section>
