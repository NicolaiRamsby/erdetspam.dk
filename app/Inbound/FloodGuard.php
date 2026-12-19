<?php

declare(strict_types=1);

namespace App\Inbound;

use App\Scoring\Domain;
use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\Cache\Repository as Cache;

/**
 * Keeps one address, one domain or a crowd of them from filling the queue and spending
 * our sending quota. Asked before a mail is queued, and only about senders SenderGate has
 * verified, so a forged sender cannot use up someone else's allowance.
 */
final class FloodGuard
{
    public const ALLOWED = 'allowed';

    public const SENDER_LIMITED = 'sender_limited';

    public const DOMAIN_LIMITED = 'domain_limited';

    public const SERVICE_LIMITED = 'service_limited';

    private const DAY = 86400;

    private const HOUR = 3600;

    /**
     * @param  list<string>  $sharedDomains  Mail providers where thousands of citizens share one domain.
     */
    public function __construct(
        private readonly RateLimiter $limiter,
        private readonly Cache $cache,
        private readonly string $secret,
        private readonly int $perSender,
        private readonly int $perDomain,
        private readonly int $perHour,
        private readonly int $perDay,
        private readonly array $sharedDomains,
    ) {}

    /** A mail only counts when it passes every limit, so one limit never eats into another. */
    public function admit(string $fromEmail): string
    {
        $domain = Domain::registrable(substr((string) strrchr($fromEmail, '@'), 1));
        $senderKey = $this->key('sender', $fromEmail);
        $domainKey = in_array($domain, $this->sharedDomains, true) ? null : $this->key('domain', $domain);

        if ($this->limiter->tooManyAttempts($senderKey, $this->perSender)) {
            return self::SENDER_LIMITED;
        }

        if ($domainKey !== null && $this->limiter->tooManyAttempts($domainKey, $this->perDomain)) {
            return self::DOMAIN_LIMITED;
        }

        if ($this->limiter->tooManyAttempts('intake:hour', $this->perHour)
            || $this->limiter->tooManyAttempts('intake:day', $this->perDay)) {
            return self::SERVICE_LIMITED;
        }

        $this->limiter->hit($senderKey, self::DAY);
        $this->limiter->hit('intake:hour', self::HOUR);
        $this->limiter->hit('intake:day', self::DAY);

        if ($domainKey !== null) {
            $this->limiter->hit($domainKey, self::DAY);
        }

        return self::ALLOWED;
    }

    /** True once a day per sender: they are told about their limit a single time, then we stay silent. */
    public function owesNotice(string $fromEmail): bool
    {
        return $this->cache->add($this->key('notice', $fromEmail), true, self::DAY);
    }

    /** True once an hour, so a flood leaves one line in the log and not one per mail. */
    public function owesWarning(): bool
    {
        return $this->cache->add('intake:warned', true, self::HOUR);
    }

    public function perSender(): int
    {
        return $this->perSender;
    }

    /** Keyed hash, so the cache never holds a mail address or a domain. */
    private function key(string $kind, string $value): string
    {
        return "intake:{$kind}:".hash_hmac('sha256', $value, $this->secret);
    }
}
