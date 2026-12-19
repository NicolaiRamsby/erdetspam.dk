<?php

declare(strict_types=1);

namespace App\Scoring\DomainAge;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Http\Client\Factory as Http;
use Throwable;

/**
 * Asks the registry itself when a domain was registered. Only the domain name leaves
 * the server, and never to the domain's own host. Registries without RDAP (such as
 * .dk, .se and .de) simply give no answer.
 */
final class RdapDomainAgeLookup implements DomainAgeLookup
{
    private const BOOTSTRAP_URL = 'https://data.iana.org/rdap/dns.json';

    private const TIMEOUT_SECONDS = 3;

    public function __construct(
        private readonly Http $http,
        private readonly Cache $cache,
    ) {}

    public function registeredAt(string $registrableDomain): ?CarbonImmutable
    {
        // Hostile input: only plain hostnames may be put into a request URL.
        if (preg_match('/^[a-z0-9-]+(\.[a-z0-9-]+)+$/', $registrableDomain) !== 1) {
            return null;
        }

        $cacheKey = 'rdap:registered:'.$registrableDomain;
        $cached = $this->cache->get($cacheKey);

        if ($cached !== null) {
            return $cached === '' ? null : CarbonImmutable::parse($cached);
        }

        $registeredAt = $this->lookup($registrableDomain);

        // A registration date never changes; a miss may be a temporary outage.
        $this->cache->put($cacheKey, $registeredAt?->toIso8601String() ?? '', $registeredAt ? now()->addDays(30) : now()->addHour());

        return $registeredAt;
    }

    private function lookup(string $domain): ?CarbonImmutable
    {
        $tld = substr((string) strrchr($domain, '.'), 1);
        $baseUrl = $this->registryUrls()[$tld] ?? null;

        if ($baseUrl === null) {
            return null;
        }

        try {
            $response = $this->http
                ->timeout(self::TIMEOUT_SECONDS)
                ->acceptJson()
                ->get(rtrim($baseUrl, '/').'/domain/'.$domain);

            if (! $response->successful()) {
                return null;
            }

            foreach ((array) $response->json('events', []) as $event) {
                if (($event['eventAction'] ?? null) === 'registration' && is_string($event['eventDate'] ?? null)) {
                    return CarbonImmutable::parse($event['eventDate']);
                }
            }
        } catch (Throwable) {
            // A failed lookup must never block the answer to the citizen.
        }

        return null;
    }

    /** @return array<string, string> TLD => RDAP base URL, from IANA's bootstrap registry. */
    private function registryUrls(): array
    {
        $cached = $this->cache->get('rdap:bootstrap');

        if (is_array($cached)) {
            return $cached;
        }

        $urls = [];

        try {
            $services = (array) $this->http->timeout(self::TIMEOUT_SECONDS)->get(self::BOOTSTRAP_URL)->json('services', []);

            foreach ($services as [$tlds, $baseUrls]) {
                foreach ($tlds as $tld) {
                    $urls[$tld] = $baseUrls[0];
                }
            }
        } catch (Throwable) {
            return [];
        }

        if ($urls !== []) {
            $this->cache->put('rdap:bootstrap', $urls, now()->addDays(7));
        }

        return $urls;
    }
}
