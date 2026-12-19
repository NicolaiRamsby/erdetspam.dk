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

        return 'Knapper og links i mailen fører et andet sted hen end til afsenderens egen hjemmeside.';
    }
}
