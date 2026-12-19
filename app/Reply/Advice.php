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
 * answer reads the same on the site and in the mail. The preheader is the line a mail program
 * shows next to the subject: the first thing to do, so it helps before the mail is opened.
 */
final readonly class Advice
{
    public const UNREADABLE = 'unreadable';

    public const DAILY_LIMIT = 'daily_limit';

    private const MUST_DO = 'Det skal du gøre nu';

    // Advertising and "no signs" call for nothing urgent, and a command there would worry the reader.
    private const MAY_DO = 'Det kan du gøre';

    /**
     * @param  list<string>  $steps
     */
    public function __construct(
        public string $outcome,
        public string $headline,
        public string $summary,
        public array $steps,
        public ?string $ifAlreadyActed,
        public string $preheader,
        public string $stepsHeading = self::MUST_DO,
    ) {}

    /** Only a real assessment may be presented as a verdict or carry the "we can be wrong" caveat. */
    public function isVerdict(): bool
    {
        return ! in_array($this->outcome, [self::UNREADABLE, self::DAILY_LIMIT], true);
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
                ifAlreadyActed: 'Har du skrevet kodeord eller kortoplysninger, eller godkendt noget med MitID? Ring selv til din bank med det samme. De kan spærre dit kort.',
                preheader: 'Klik ikke på noget i mailen, og svar ikke på den. Her står, hvad du skal gøre nu.',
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
                ifAlreadyActed: 'Har du skrevet kodeord eller kortoplysninger, eller godkendt noget med MitID? Ring selv til din bank, og fortæl, hvad der er sket.',
                preheader: 'Klik ikke på noget i mailen. Kontakt selv firmaet på et nummer, du kender i forvejen.',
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
                preheader: 'Giv aldrig kodeord, kortoplysninger eller MitID, fordi en mail beder om det.',
                stepsHeading: self::MAY_DO,
            ),
            Verdict::NoSigns => new self(
                outcome: $verdict->value,
                headline: 'Ingen tegn på svindel',
                summary: 'Vi har ikke fundet nogen af de tegn på svindel, vi kigger efter. Det betyder ikke, at mailen med sikkerhed er ægte.',
                steps: [
                    'Beder mailen om penge, kodeord eller MitID? Så gå selv ind på firmaets hjemmeside i stedet for at klikke.',
                    'Kender du afsenderen, og ventede du mailen? Det er godt, men ingen garanti.',
                    'Er du i tvivl, så spørg en, du stoler på.',
                ],
                ifAlreadyActed: null,
                preheader: 'Mailen kan stadig være falsk. Her står, hvad du selv kan tjekke, før du klikker på noget.',
                stepsHeading: self::MAY_DO,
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
            preheader: 'Videresend mailen til os en gang til. Her står, hvordan du gør, trin for trin.',
        );
    }

    /** Sent once when a sender passes their daily limit. The advice about the mail itself still holds. */
    public static function dailyLimit(int $limit): self
    {
        return new self(
            outcome: self::DAILY_LIMIT,
            headline: 'Vi svarer igen i morgen',
            summary: "Vi har tjekket {$limit} mails for dig i dag.",
            steps: [
                'Tryk ikke på links i mailen, og svar ikke på den.',
                'Send mailen til os én gang til i morgen. Så får du svar.',
            ],
            ifAlreadyActed: null,
            preheader: 'Tryk ikke på links i mailen. Send den til os én gang til i morgen, så får du svar.',
            stepsHeading: 'Sådan gør du',
        );
    }
}
