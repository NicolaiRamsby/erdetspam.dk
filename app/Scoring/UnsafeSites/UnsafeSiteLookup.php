<?php

declare(strict_types=1);

namespace App\Scoring\UnsafeSites;

interface UnsafeSiteLookup
{
    /**
     * Is this host on a list of unsafe sites? Null when we could not find out, which
     * must be treated as "no sign": a failed lookup never accuses anyone.
     */
    public function isListed(string $host): ?bool;
}
