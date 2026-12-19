<?php

declare(strict_types=1);

namespace App\Scoring\UnsafeSites;

use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\Log;

/** Our own ceiling on lookups, so a flood of mails cannot take us past what the list gives for free. */
final readonly class LookupBudget
{
    private const DAY = 86400;

    public function __construct(
        private RateLimiter $limiter,
        private Cache $cache,
        private int $perDay,
    ) {}

    /** False when today's lookups are used up. The mail is then judged on the other signs. */
    public function spend(): bool
    {
        if ($this->limiter->tooManyAttempts('unsafe-sites:day', $this->perDay)) {
            if ($this->cache->add('unsafe-sites:limit-warned', true, self::DAY)) {
                Log::warning('Unsafe site lookup daily limit reached', ['limit' => $this->perDay]);
            }

            return false;
        }

        $this->limiter->hit('unsafe-sites:day', self::DAY);

        return true;
    }
}
