<?php

declare(strict_types=1);

namespace App\Scoring;

/**
 * No case promises that a mail is safe: the absence of signs is not proof.
 */
enum Verdict: string
{
    case Fraud = 'fraud';
    case Caution = 'caution';
    case Marketing = 'marketing';
    case NoSigns = 'no_signs';

    /** True for the two answers that tell the reader to watch out. */
    public function accuses(): bool
    {
        return $this === self::Fraud || $this === self::Caution;
    }

    /** The stricter of two answers wins when two assessments are put together. */
    public function strictest(self $other): self
    {
        return $other->strictness() > $this->strictness() ? $other : $this;
    }

    private function strictness(): int
    {
        return match ($this) {
            self::NoSigns => 0,
            self::Marketing => 1,
            self::Caution => 2,
            self::Fraud => 3,
        };
    }
}
