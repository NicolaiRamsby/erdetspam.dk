<?php

declare(strict_types=1);

namespace App\Reply;

use App\Scoring\Verdict;

/**
 * What we tell the citizen. Written for a reader with no IT knowledge: short sentences,
 * no jargon, and always a clear "do this now". Never states that a mail is safe.
 * A step is one short thing to do: a worried reader remembers two or three, not a paragraph.
 *
 * The headline of a verdict is the same words as its badge in config/design.php, so the
 * answer reads the same on the site and in the mail.
 */
final readonly class Advice
{
    public const UNREADABLE = 'unreadable';

    /**
     * @param  list<string>  $steps
     */
    public function __construct(
        public string $outcome,
        public string $headline,
        public string $summary,
        public array $steps,
        public ?string $ifAlreadyActed,
    ) {}

    /** Only a real assessment may be presented as a verdict or carry the "we can be wrong" caveat. */
    public function isVerdict(): bool
    {
        return $this->outcome !== self::UNREADABLE;
    }

    /** One line under the answer: who sent it, and the two things a reader must be able to rely on. */
    public function footnote(): string
    {
        return $this->isVerdict()
            ? 'Automatisk svar fra erdetspam.dk. Vi kan tage fejl, og vi beder dig aldrig om kodeord, kortoplysninger eller MitID.'
            : 'Automatisk svar fra erdetspam.dk. Vi beder dig aldrig om kodeord, kortoplysninger eller MitID.';
    }

    public static function forVerdict(Verdict $verdict): self
    {
        return match ($verdict) {
            Verdict::Fraud => new self(
                outcome: $verdict->value,
                headline: 'Det ligner svindel',
                summary: 'Vi har fundet tydelige tegn på, at nogen prøver at snyde dig med den mail, du sendte til os.',
                steps: [
                    'Klik ikke på noget i mailen, og åbn ikke vedhæftede filer.',
                    'Svar ikke på mailen.',
                    'Slet mailen.',
                ],
                ifAlreadyActed: 'Har du allerede klikket på et link eller skrevet dine oplysninger? Ring til din bank med det samme. De kan spærre dit kort.',
            ),
            Verdict::Caution => new self(
                outcome: $verdict->value,
                headline: 'Vær forsigtig',
                summary: 'Vi har fundet noget i mailen, som svindlere ofte gør. Mailen kan godt være ægte, men det kan vi ikke afgøre.',
                steps: [
                    'Klik ikke på links eller knapper i mailen.',
                    'Kontakt selv firmaet på et telefonnummer eller en hjemmeside, du kender i forvejen.',
                    'Er du i tvivl, så spørg en, du stoler på.',
                ],
                ifAlreadyActed: 'Har du allerede klikket på et link eller skrevet dine oplysninger? Ring til din bank, og fortæl, hvad der er sket.',
            ),
            Verdict::Marketing => new self(
                outcome: $verdict->value,
                headline: 'Det ligner reklame',
                summary: 'Vi har ikke fundet tegn på svindel. Mailen ser ud til at være reklame eller et nyhedsbrev.',
                steps: [
                    'Du kan slette mailen, hvis du ikke vil have den.',
                    'Vil du slippe for flere, så markér den som spam i dit mailprogram.',
                    'Giv aldrig kodeord, kortoplysninger eller MitID, fordi en mail beder om det.',
                ],
                ifAlreadyActed: null,
            ),
            Verdict::NoSigns => new self(
                outcome: $verdict->value,
                headline: 'Ingen tegn fundet',
                summary: 'Vi har ikke fundet nogen af de tegn på svindel, vi kigger efter. Det betyder ikke, at mailen med sikkerhed er ægte.',
                steps: [
                    'Kender du afsenderen, og ventede du mailen? Så er den sandsynligvis i orden.',
                    'Beder mailen om penge, kodeord eller MitID? Så gå selv ind på firmaets hjemmeside i stedet for at klikke.',
                    'Er du i tvivl, så spørg en, du stoler på.',
                ],
                ifAlreadyActed: null,
            ),
        };
    }

    public static function unreadable(string $inboxAddress): self
    {
        return new self(
            outcome: self::UNREADABLE,
            headline: 'Vi kunne ikke finde mailen',
            summary: 'Tak for din mail. Vi kunne ikke finde en videresendt mail i det, du sendte til os.',
            steps: [
                'Åbn den mail, du er i tvivl om.',
                'Tryk på "Videresend". Nogle steder er det en pil, der peger mod højre.',
                "Skriv {$inboxAddress} som modtager, og tryk på \"Send\".",
            ],
            ifAlreadyActed: null,
        );
    }
}
