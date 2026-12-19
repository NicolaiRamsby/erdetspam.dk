@php
    $icons = [
        'mail-question' => 'Vores mærke: en mail, man er i tvivl om',
        'mail-forward' => 'Videresend',
        'copy' => 'Kopiér',
        'check' => 'Det lykkedes',
        'alert-octagon' => 'Svar: det ligner svindel',
        'alert-triangle' => 'Svar: vær forsigtig. Også fejl i et felt',
        'speakerphone' => 'Svar: det ligner reklame',
        'search' => 'Svar: ingen tegn fundet',
        'help-circle' => 'Vi kunne ikke læse mailen',
        'lock' => 'Kodeord og MitID',
        'phone' => 'Ring til nogen, der kan hjælpe',
        'device-mobile' => 'En app på telefonen',
        'users' => 'Spørg en, du stoler på',
        'trash' => 'Slet mailen',
        'arrow-forward-up' => 'Pilen i mailprogrammet',
    ];
@endphp

<x-guide.section id="ikoner" title="Ikoner" intro="Enkle stregtegninger med runde ender. Et ikon står aldrig alene: der er altid ord ved siden af.">
    <ul class="grid gap-5 sm:grid-cols-2">
        @foreach ($icons as $icon => $meaning)
            <li class="flex items-center gap-4">
                <x-ui.icon-bubble :icon="$icon" />
                <span>
                    <span class="block">{{ $meaning }}</span>
                    <code class="font-mono text-note">{{ $icon }}</code>
                </span>
            </li>
        @endforeach
    </ul>
</x-guide.section>
