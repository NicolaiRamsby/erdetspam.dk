<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Scoring\UnsafeSites\UnsafeSiteLookup;

/** Stands in for the list of unsafe sites, so tests never touch the network. */
final class FixedUnsafeSites implements UnsafeSiteLookup
{
    /** @var list<string> */
    public array $asked = [];

    /** @param array<string, bool|null> $answers Host => listed, or null for no answer. Others are not listed. */
    public function __construct(private readonly array $answers = []) {}

    public function isListed(string $host): ?bool
    {
        $this->asked[] = $host;

        return array_key_exists($host, $this->answers) ? $this->answers[$host] : false;
    }
}
