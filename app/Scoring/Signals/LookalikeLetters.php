<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\SuspectMail;

/**
 * A word that mixes Latin letters with Cyrillic or Greek ones that look the same.
 * Nobody types that by accident: it is done to slip a brand name past filters and
 * word lists, ours included. Short runs of letters are left out because units mix scripts.
 */
final class LookalikeLetters implements Signal
{
    private const MIXED_WORD = '/(?=\p{L}*\p{Latin})(?=\p{L}*[\p{Cyrillic}\p{Greek}])\p{L}{4,}/u';

    public function key(): string
    {
        return 'lookalike_letters';
    }

    public function weight(): int
    {
        return 2;
    }

    public function detect(SuspectMail $mail): ?string
    {
        $linkTexts = implode(' ', array_column($mail->links, 'text'));

        if (preg_match(self::MIXED_WORD, $mail->fromName.' '.$mail->subject.' '.$linkTexts.' '.$mail->text) !== 1) {
            return null;
        }

        return 'Nogle bogstaver i mailen er byttet ud med tegn fra et andet alfabet, som ligner de rigtige. Det gør man for at snyde.';
    }
}
