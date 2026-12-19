<?php

declare(strict_types=1);

namespace App\Scoring\UnsafeSites;

/**
 * What the list answered for the mail being checked right now. Kept in memory only,
 * for the local test page: nothing here is stored or logged.
 */
final class LookupTrace
{
    public const LISTED = 'listed';

    public const NOT_LISTED = 'not_listed';

    public const NO_ANSWER = 'no_answer';

    public const OVER_LIMIT = 'over_limit';

    /** @var array<string, string> Host => answer. */
    private array $answers = [];

    public function start(): void
    {
        $this->answers = [];
    }

    public function record(string $host, string $answer): void
    {
        $this->answers[$host] = $answer;
    }

    /** @return array<string, string> */
    public function answers(): array
    {
        return $this->answers;
    }
}
