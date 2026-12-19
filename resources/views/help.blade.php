@php
    $checked = \Illuminate\Support\Carbon::parse($checkedOn)->locale('da')->isoFormat('D. MMMM YYYY');

    $situations = [
        'link' => 'Du har kun trykket på et link',
        'kort' => 'Du har skrevet dine kortoplysninger',
        'mitid' => 'Du har godkendt noget med MitID eller givet dine koder',
        'penge' => 'Du har overført penge',
    ];
@endphp

<x-ui.layout
    title="Har du klikket på et link eller givet oplysninger? | erdetspam.dk"
    description="Har du trykket på et link i en falsk mail, givet kortoplysninger eller godkendt med MitID? Se, hvem du skal ringe til, og hvad du skal gøre nu."
>
    <section class="mx-auto max-w-3xl px-5 pb-6 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">Har du klikket på et link eller givet oplysninger?</h1>

        <p class="mt-5 max-w-read text-lead">
            Tag det roligt. Det sker for mange, og der er hjælp at få. Find det, der passer på dig.
        </p>

        <ul class="mt-8 space-y-3">
            @foreach ($situations as $anchor => $situation)
                <li><x-ui.link :href="'#'.$anchor">{{ $situation }}</x-ui.link></li>
            @endforeach
        </ul>
    </section>

    <x-ui.section id="link" :title="$situations['link']">
        <p class="max-w-read">
            Har du hverken skrevet noget, hentet en fil eller godkendt med MitID, behøver der ikke være sket noget.
            Luk siden, og slet mailen. Er du i tvivl, så <x-ui.link href="#tvivl">se, hvem du kan ringe til</x-ui.link>.
        </p>
    </x-ui.section>

    <x-ui.section id="kort" :title="$situations['kort']">
        <p class="max-w-read">
            Ring til din bank med det samme, eller spær kortet i bankens app. Du kan også spærre kortet på telefon hele døgnet.
            Står der Dankort på dit kort, er det det første nummer.
        </p>

        <div class="mt-8 grid gap-8 sm:grid-cols-2">
            <x-ui.phone contact="card_dankort" />
            <x-ui.phone contact="card_mastercard" />
        </div>

        <p class="mt-8 max-w-read">Hold øje med din konto de næste dage.</p>
    </x-ui.section>

    <x-ui.section id="mitid" :title="$situations['mitid']">
        <p class="max-w-read">Ring til MitID Support. Ring også til din bank.</p>

        <div class="mt-8 grid gap-8 sm:grid-cols-2">
            <x-ui.phone contact="mitid_support" />
            <x-ui.phone contact="mitid_block" />
        </div>
    </x-ui.section>

    <x-ui.section id="penge" :title="$situations['penge']">
        <p class="max-w-read">
            Ring til din bank med det samme. Banken kan undersøge, om overførslen kan stoppes.
        </p>

        <p class="mt-5 max-w-read">
            Anmeld det bagefter til politiet.
            <x-ui.link :href="$links['police_report']">Anmeld svindel på politi.dk</x-ui.link>,
            eller ring til politiet.
        </p>

        <x-ui.phone class="mt-8" contact="police" />
    </x-ui.section>

    <x-ui.section id="tvivl" title="Er du i tvivl om, hvad du skal gøre?">
        <p class="max-w-read">
            Ring til Cyberhotline for digital sikkerhed. De rådgiver om svindel på nettet.
        </p>

        <x-ui.phone class="mt-8" contact="cyberhotline" />
    </x-ui.section>

    <x-ui.section id="mere-hjaelp" title="Mere hjælp">
        <ul class="space-y-10">
            <li class="flex gap-5">
                <x-ui.icon-bubble icon="phone" />
                <div class="pt-2">
                    <h3 class="text-subtitle font-bold">Har du brug for at tale med nogen?</h3>
                    <p class="mt-1 max-w-read">Offerrådgivningen har åbent døgnet rundt. Det er gratis, og du kan være anonym.</p>
                    <x-ui.phone class="mt-4" contact="victim_support" :label="false" />
                </div>
            </li>
            <li class="flex gap-5">
                <x-ui.icon-bubble icon="users" />
                <div class="pt-2">
                    <h3 class="text-subtitle font-bold">Hjælp til computer og telefon</h3>
                    <p class="mt-1 max-w-read">
                        Ældre Sagens frivillige hjælper dig der, hvor du bor. Det er gratis, og du behøver ikke være medlem.
                    </p>
                    <p class="mt-3"><x-ui.link :href="$links['aeldre_sagen_it']">Find hjælp hos Ældre Sagen</x-ui.link></p>
                </div>
            </li>
            <li class="flex gap-5">
                <x-ui.icon-bubble icon="device-mobile" />
                <div class="pt-2">
                    <h3 class="text-subtitle font-bold">Få besked om ny svindel</h3>
                    <p class="mt-1 max-w-read">
                        Appen Mit digitale selvforsvar giver besked, når der er ny svindel i omløb. Den er gratis.
                    </p>
                    <p class="mt-3"><x-ui.link :href="$links['mit_digitale_selvforsvar']">Læs om appen Mit digitale selvforsvar</x-ui.link></p>
                </div>
            </li>
        </ul>

        <x-ui.callout class="mt-12" icon="phone" title="Ring altid selv op">
            Brug aldrig et nummer fra en mail, du er i tvivl om.
        </x-ui.callout>

        <p class="mt-8 max-w-read text-note">Numrene er kontrolleret den {{ $checked }}.</p>
    </x-ui.section>
</x-ui.layout>
