<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\Log;

/** Our own ceiling on calls to the model, so a flood of mails cannot become a bill. */
final readonly class AiBudget
{
    private const DAY = 86400;

    public function __construct(
        private RateLimiter $limiter,
        private Cache $cache,
        private int $perDay,
    ) {}

    /** False when today's calls are used up. The fixed signs then answer alone. */
    public function spend(): bool
    {
        if ($this->limiter->tooManyAttempts('ai:day', $this->perDay)) {
            if ($this->cache->add('ai:limit-warned', true, self::DAY)) {
                Log::warning('AI daily limit reached', ['limit' => $this->perDay]);
            }

            return false;
        }

        $this->limiter->hit('ai:day', self::DAY);

        return true;
    }
}
