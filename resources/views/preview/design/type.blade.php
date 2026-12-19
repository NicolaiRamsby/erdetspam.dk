@php
    $roles = [
        ['class' => 'text-display font-bold', 'token' => 'text-display', 'use' => 'Sidens overskrift. 38 til 56 px.', 'sample' => 'Er du i tvivl om en mail?'],
        ['class' => 'text-title font-bold', 'token' => 'text-title', 'use' => 'Overskrift på et afsnit. 28 til 36 px.', 'sample' => 'Sådan gør du'],
        ['class' => 'text-subtitle font-bold', 'token' => 'text-subtitle', 'use' => 'Overskrift på et trin eller et kort. 24 px.', 'sample' => 'Tryk på "Videresend"'],
        ['class' => 'text-lead', 'token' => 'text-lead', 'use' => 'Den første, forklarende sætning. 22 px.', 'sample' => 'Send den til os, så kigger vi på den sammen med dig.'],
        ['class' => 'text-body', 'token' => 'text-body', 'use' => 'Al almindelig tekst. 20 px.', 'sample' => 'Vi skriver, hvad vi har fundet, og hvad du skal gøre nu.'],
        ['class' => 'text-note', 'token' => 'text-note', 'use' => 'Korte hjælpetekster. 18 px, og aldrig mindre.', 'sample' => 'Det er gratis. Du skal ikke oprette dig.'],
    ];
@endphp

<x-guide.section id="skrift" title="Skrift" intro="Vi bruger én skrift, Atkinson Hyperlegible. Den er tegnet til mennesker, der ser dårligt, så bogstaver som I, l og 1 ikke kan forveksles.">
    <ul class="space-y-7">
        @foreach ($roles as $role)
            <li>
                <p class="{{ $role['class'] }}">{{ $role['sample'] }}</p>
                <p class="mt-1 text-note"><code class="font-mono">{{ $role['token'] }}</code> {{ $role['use'] }}</p>
            </li>
        @endforeach
    </ul>

    <x-ui.card>
        <h3 class="text-subtitle font-bold">Regler for tekst</h3>
        <ul class="mt-4 list-disc space-y-2 pl-6">
            <li>Teksten står altid til venstre. Aldrig centreret og aldrig med lige højrekant.</li>
            <li>Det vigtige står med <strong>fed</strong>. Vi bruger ikke kursiv og ikke HELE ORD MED STORT.</li>
            <li>Al tekst har samme mørke farve. Ingen grå tekst.</li>
            <li>En linje er højst cirka 65 tegn lang.</li>
        </ul>
    </x-ui.card>
</x-guide.section>
