<?php

declare(strict_types=1);

namespace App\Scoring\UnsafeSites;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Asks Google Web Risk about one host. Only the host name leaves the server, never the
 * rest of the link: a path or a query can hold the citizen's address or a personal code.
 * Nothing is cached, so every warning rests on an answer that is seconds old.
 */
final readonly class WebRiskLookup implements UnsafeSiteLookup
{
    private const ENDPOINT = 'https://webrisk.googleapis.com/v1/uris:search';

    // Sites that trick people and sites that spread harmful programs. Google's extended
    // list is left out: it has more false alarms, and one hit is enough to say fraud.
    private const THREAT_TYPES = ['SOCIAL_ENGINEERING', 'MALWARE'];

    public function __construct(
        private Http $http,
        private string $key,
        private int $timeout,
    ) {}

    public function isListed(string $host): ?bool
    {
        // Hostile input: only a plain host name may be put into a request.
        if (preg_match('/^[a-z0-9-]+(\.[a-z0-9-]+)+$/', $host) !== 1) {
            return null;
        }

        // Built by hand: Google wants threatTypes repeated, not as threatTypes[0].
        $query = implode('&', [
            ...array_map(static fn (string $type): string => 'threatTypes='.$type, self::THREAT_TYPES),
            'uri='.rawurlencode('https://'.$host.'/'),
        ]);

        try {
            // The key goes in a header, so it can never end up in a logged address.
            $response = $this->http
                ->timeout($this->timeout)
                ->acceptJson()
                ->withHeaders(['X-Goog-Api-Key' => $this->key])
                ->get(self::ENDPOINT.'?'.$query);
        } catch (ConnectionException) {
            return $this->noAnswer('connection');
        } catch (Throwable) {
            return $this->noAnswer('error');
        }

        if (! $response->successful()) {
            return $this->noAnswer('http_'.$response->status());
        }

        $answer = $response->json();

        if (! is_array($answer)) {
            return $this->noAnswer('unreadable');
        }

        // No match is an empty object. A match names the lists the site is on.
        return is_array($answer['threat']['threatTypes'] ?? null) && $answer['threat']['threatTypes'] !== [];
    }

    /** The log gets the cause and nothing from the mail, not even the host name. */
    private function noAnswer(string $cause): null
    {
        Log::warning('Unsafe site lookup unavailable', ['cause' => $cause]);

        return null;
    }
}
