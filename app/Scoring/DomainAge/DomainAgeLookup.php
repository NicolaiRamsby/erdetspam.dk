<?php

declare(strict_types=1);

namespace App\Scoring\DomainAge;

use Carbon\CarbonImmutable;

interface DomainAgeLookup
{
    /** Null when the registry does not publish the date or the lookup failed. */
    public function registeredAt(string $registrableDomain): ?CarbonImmutable;
}
