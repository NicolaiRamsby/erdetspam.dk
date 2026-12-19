@php
    $colors = config('design.colors');
    $tones = config('design.tones');
@endphp

<x-guide.section id="farver" title="Farver" intro="Grøn er vores egen farve. Den står for ro og hjælp og bruges til det, man kan trykke på.">
    <ul class="space-y-7">
        @foreach ($colors as $token => $color)
            <x-guide.swatch
                :hex="$color['hex']"
                :name="$color['name']"
                :token="$token"
                :role="$color['role']"
                :against="$colors[$color['on']]['hex']"
                :against-name="mb_strtolower($colors[$color['on']]['name'])"
                :text="$color['text'] ?? true"
            />
        @endforeach
    </ul>

    <div>
        <h3 class="text-subtitle font-bold">Svarenes farver</h3>
        <p class="mt-2 max-w-read">
            De fire svar har hver sin farve, sit ikon og sine ord. "Ingen tegn på svindel" er med vilje grå og ikke grøn. Grøn ville sige "den er sikker", og det lover vi aldrig.
        </p>

        <ul class="mt-6 space-y-6">
            @foreach ($tones as $tone => $design)
                <li class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-6">
                    <span class="sm:w-80"><x-ui.badge :tone="$tone" /></span>
                    <span class="text-note">
                        Tekst <strong>{{ $design['ink'] }}</strong> på <strong>{{ $design['wash'] }}</strong>,
                        kontrast <strong>{{ number_format(\App\Design\Contrast::ratio($design['ink'], $design['wash']), 1, ',', '') }}:1</strong>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</x-guide.section>
