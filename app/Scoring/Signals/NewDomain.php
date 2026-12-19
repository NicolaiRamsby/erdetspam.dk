<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\DomainAge\DomainAgeLookup;
use App\Scoring\SuspectMail;

/**
 * Scam sites rarely live long, so the domains behind them are usually days old.
 */
final class NewDomain implements Signal
{
    private const MAX_AGE_DAYS = 30;

    // Each lookup can cost a few seconds; the citizen is waiting for an answer.
    private const MAX_LOOKUPS = 4;

    public function __construct(private readonly DomainAgeLookup $lookup) {}

    public function key(): string
    {
        return 'new_domain';
    }

    public function weight(): int
    {
        return 2;
    }

    public function detect(SuspectMail $mail): ?string
    {
        $domains = array_slice(
            array_values(array_unique(array_filter([$mail->senderDomain(), ...$mail->unrelatedLinkDomains()]))),
            0,
            self::MAX_LOOKUPS,
        );

        foreach ($domains as $domain) {
            $registeredAt = $this->lookup->registeredAt($domain);

            if ($registeredAt === null || $registeredAt->isFuture()) {
                continue;
            }

            $days = (int) $registeredAt->diffInDays(now());

            if ($days <= self::MAX_AGE_DAYS) {
                $age = $days <= 1 ? 'inden for det seneste døgn' : "for kun {$days} dage siden";

                return "Hjemmesiden {$domain}, som mailen bruger, blev oprettet {$age}. Svindlere opretter ofte en ny hjemmeside til hver svindelmail.";
            }
        }

        return null;
    }
}
