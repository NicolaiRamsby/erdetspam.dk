<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Scoring\DomainAge\DomainAgeLookup;
use Carbon\CarbonImmutable;

/** Stands in for the registry lookup, so tests never touch the network. */
final class FixedDomainAge implements DomainAgeLookup
{
    /** @param array<string, string> $registeredAt Domain => date. */
    public function __construct(private readonly array $registeredAt = []) {}

    public function registeredAt(string $registrableDomain): ?CarbonImmutable
    {
        return isset($this->registeredAt[$registrableDomain])
            ? CarbonImmutable::parse($this->registeredAt[$registrableDomain])
            : null;
    }
}
