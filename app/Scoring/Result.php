<?php

declare(strict_types=1);

namespace App\Scoring;

final readonly class Result
{
    /**
     * @param  array<string, string>  $reasons  Signal key => reason written for a non-technical reader.
     */
    public function __construct(
        public Verdict $verdict,
        public int $score,
        public array $reasons,
    ) {}

    /** @return list<string> */
    public function signalKeys(): array
    {
        return array_keys($this->reasons);
    }
}
