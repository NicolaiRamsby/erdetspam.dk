<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\SuspectMail;

/**
 * Free mail addresses and leftover template placeholders. Spelling mistakes are left out
 * on purpose: they need a dictionary or a language model, not a hand-fed word list.
 */
final class SloppySender implements Signal
{
    private const FREE_MAIL = [
        'gmail.com', 'googlemail.com', 'hotmail.com', 'hotmail.dk', 'outlook.com', 'outlook.dk',
        'live.com', 'live.dk', 'yahoo.com', 'yahoo.dk', 'icloud.com', 'me.com', 'proton.me',
        'protonmail.com', 'gmx.com', 'mail.com',
    ];

    private const TEMPLATE_LEFTOVERS = '/john doe|jane (doe|smith)|lorem ipsum|\(555\) ?\d{3}-\d{4}|example\.com|acme\.com|\{\{.+?\}\}|\[(first ?name|fornavn|navn)\]/u';

    public function key(): string
    {
        return 'sloppy_sender';
    }

    public function weight(): int
    {
        return 1;
    }

    public function detect(SuspectMail $mail): ?string
    {
        $reasons = [];
        $sender = $mail->senderDomain();

        if (in_array($sender, self::FREE_MAIL, true)) {
            $reasons[] = "Mailen er sendt fra en gratis mailadresse ({$sender}). Det gør privatpersoner, men ikke firmaer og myndigheder.";
        }

        if (preg_match(self::TEMPLATE_LEFTOVERS, $mail->haystack(), $match) === 1) {
            $reasons[] = "Mailen indeholder rester af en skabelon (\"{$match[0]}\"). Det tyder på, at den er lavet i en fart.";
        }

        return $reasons === [] ? null : implode(' ', $reasons);
    }
}
