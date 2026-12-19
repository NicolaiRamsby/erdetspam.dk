<x-ui.layout title="Test en mail (kun lokalt)" description="Lokal testside">
    <section class="mx-auto max-w-3xl px-5 pb-10 pt-8 sm:px-8 sm:pt-14">
        <h1 class="text-display font-bold">Test en mail</h1>
        <p class="mt-5 max-w-read text-lead">
            Indsæt en mail, som den ser ud, når den er videresendt. Så ser du, hvad vi finder i den, og det svar, vi ville sende.
        </p>

        <x-ui.callout class="mt-8" icon="lock" title="Siden findes kun lokalt">
            Intet gemmes, og ingen mail sendes.
        </x-ui.callout>

        @include('preview.partials.form', ['input' => $input])
    </section>

    @if ($assessment)
        @include('preview.partials.result', ['assessment' => $assessment])
    @endif
</x-ui.layout>
