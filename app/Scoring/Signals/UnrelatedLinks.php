<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\SuspectMail;

/**
 * Weak on its own: plenty of honest mails link elsewhere, so it only tips the scale
 * together with another signal.
 */
final class UnrelatedLinks implements Signal
{
    public function key(): string
    {
        return 'unrelated_links';
    }

    public function weight(): int
    {
        return 1;
    }

    public function detect(SuspectMail $mail): ?string
    {
        $sender = $mail->senderDomain();
        $unrelated = $mail->unrelatedLinkDomains();

        if ($sender === '' || $unrelated === []) {
            return null;
        }

        $list = implode(', ', array_slice($unrelated, 0, 3));

        return "Knapper og links i mailen fører til et andet sted ({$list}) end der, hvor afsenderen hører til ({$sender}).";
    }
}
