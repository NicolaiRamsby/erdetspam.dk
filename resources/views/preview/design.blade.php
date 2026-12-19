<x-ui.layout title="Designguide (kun lokalt)" description="Farver, skrift, komponenter og sprog for erdetspam.dk">
    <section class="mx-auto max-w-3xl px-5 pb-6 pt-8 sm:px-8 sm:pt-12">
        <div class="flex items-center gap-5">
            <x-ui.icon-bubble icon="mail-question" size="lg" />
            <div>
                <h1 class="text-display font-bold">Designguide</h1>
            </div>
        </div>

        <p class="mt-6 max-w-read text-lead">
            erdetspam.dk skal føles som den hjælpsomme nabo: rolig, venlig og til at forstå. Her står, hvordan siden og vores svar ser ud og lyder.
        </p>

        <nav class="mt-8" aria-label="Indhold">
            <ul class="flex flex-wrap gap-3">
                @foreach (['traad' => 'Den røde tråd', 'farver' => 'Farver', 'skrift' => 'Skrift', 'ikoner' => 'Ikoner', 'komponenter' => 'Komponenter', 'sprog' => 'Sprog'] as $anchor => $label)
                    <li><x-ui.button variant="secondary" :href="'#'.$anchor">{{ $label }}</x-ui.button></li>
                @endforeach
            </ul>
        </nav>
    </section>

    @include('preview.design.principles')
    @include('preview.design.colors')
    @include('preview.design.type')
    @include('preview.design.icons')
    @include('preview.design.components')
    @include('preview.design.voice')
</x-ui.layout>
