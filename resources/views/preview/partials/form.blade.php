@php
    $examples = [
        'Svindel (pakke)' => [
            'subject' => 'Fwd: Din pakke venter på dig',
            'plain' => "Er den her ægte?\n\n---------- Forwarded message ---------\nFrom: PostNord <levering@pakke-besked.example>\nDate: Thu, Dec 17, 2026 at 9:14 AM\nSubject: Din pakke venter på dig\nTo: <anna@example.com>\n\nKære kunde\n\nDin pakke kunne ikke leveres. Du skal betale et gebyr på 19 kr. inden for 24 timer, ellers bliver pakken sendt retur.\n\nBetal her: https://pakke-besked.example/betal",
        ],
        'Rykker (tvivl)' => [
            'subject' => 'VS: Påmindelse om faktura',
            'plain' => "Fra: Elselskabet <kundeservice@elselskabet.example>\nSendt: 17. december 2026 09:14\nTil: Anna Jensen <anna@example.com>\nEmne: Påmindelse om faktura\n\nDin faktura er ikke betalt. Betal hurtigst muligt for at undgå et rykkergebyr.",
        ],
        'Nyhedsbrev' => [
            'subject' => 'Fwd: Sidste chance: 20 % på vinterjakker',
            'plain' => "Start på videresendt besked:\n\nFra: Tøjbutikken <nyheder@toejbutikken.example>\nEmne: Sidste chance: 20 % på vinterjakker\nDato: 17. december 2026 kl. 09.14.22 CET\nTil: anna@example.com\n\nSidste chance for at spare 20 %. Se udvalget på https://toejbutikken.example/vinter\n\nDu modtager denne mail, fordi du er tilmeldt vores nyhedsbrev. Afmeld nyhedsbrev: https://toejbutikken.example/afmeld",
        ],
        'Almindelig mail' => [
            'subject' => 'Fwd: Generalforsamling',
            'plain' => "---------- Forwarded message ---------\nFrom: Bente Hansen <bente@haveforeningen.example>\nDate: Thu, Dec 17, 2026 at 9:14 AM\nSubject: Generalforsamling\nTo: <anna@example.com>\n\nHej Anna. Tak for sidst. Vi ses til generalforsamlingen på torsdag.",
        ],
        'Ikke videresendt' => [
            'subject' => 'Hjælp',
            'plain' => 'Hej. Jeg har fået en mærkelig mail fra PostNord. Er den ægte?',
        ],
    ];
@endphp

<form method="POST" action="{{ route('preview.test') }}#resultat" class="mt-10 space-y-8" data-test-form>
    @csrf

    <div>
        <p class="font-bold">Prøv et eksempel</p>
        <div class="mt-3 flex flex-wrap gap-3">
            @foreach ($examples as $label => $example)
                <x-ui.button variant="secondary" data-example-subject="{{ $example['subject'] }}" data-example-plain="{{ $example['plain'] }}">
                    {{ $label }}
                </x-ui.button>
            @endforeach
        </div>
    </div>

    <x-ui.field
        label="Emne på den mail, du sender til os"
        name="subject"
        :value="$input['subject'] ?? null"
        placeholder="Fwd: Din pakke venter på dig"
    />

    <x-ui.field
        label="Mailens tekst"
        name="plain"
        hint='Videresend mailen til dig selv, og kopiér hele teksten herind, også linjerne med "Fra:" og "Emne:".'
        :value="$input['plain'] ?? null"
        multiline
        rows="14"
        class="font-mono"
    />

    <details>
        <summary class="cursor-pointer rounded-field font-bold focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ink">
            HTML-udgave (valgfri, viser hvor links i virkeligheden peger hen)
        </summary>
        <div class="mt-4">
            <x-ui.field label="Mailens HTML" name="html" :value="$input['html'] ?? null" multiline rows="8" class="font-mono" />
        </div>
    </details>

    <x-ui.button type="submit">Vurdér mailen</x-ui.button>
</form>

<script>
    document.querySelectorAll('[data-example-plain]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('subject').value = button.dataset.exampleSubject;
            document.getElementById('plain').value = button.dataset.examplePlain;
            document.getElementById('html').value = '';
            document.getElementById('plain').focus();
        });
    });

    // A failed check lands at the top of the page: move to the field that needs fixing.
    const invalid = document.querySelector('[data-test-form] [aria-invalid="true"]');
    invalid?.focus({ preventScroll: true });
    invalid?.labels[0]?.scrollIntoView({ block: 'start' });
</script>
