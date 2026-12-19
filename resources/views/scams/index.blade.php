<x-ui.layout
    title="Svindelmails, du skal kende | erdetspam.dk"
    description="Se, hvordan falske mails om pakker, skat, MitID, regninger og banken ser ud, og hvad du skal gøre, hvis du får en."
>
    <section class="mx-auto max-w-3xl px-5 pb-6 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">Svindelmails, du skal kende</h1>

        <p class="mt-5 max-w-read text-lead">
            Svindlere sender de samme slags mails igen og igen. Her kan du se, hvordan de ser ud, og hvad du skal gøre.
        </p>
    </section>

    <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <ul class="grid gap-5 sm:grid-cols-2">
            @foreach ($types as $name => $type)
                <x-ui.nav-card :href="route('scams.'.$name)" :title="$type['title']">
                    {{ $type['summary'] }}
                </x-ui.nav-card>
            @endforeach
        </ul>

        <x-ui.callout class="mt-12" icon="mail-forward" title="Har du selv fået en mail, du er i tvivl om?">
            Videresend den til os, så svarer vi, om den ligner svindel.
            <x-ui.link :href="route('home')">Se, hvordan du gør</x-ui.link>.
        </x-ui.callout>
    </section>
</x-ui.layout>
