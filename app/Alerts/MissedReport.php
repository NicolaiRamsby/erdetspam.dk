<?php

declare(strict_types=1);

namespace App\Alerts;

use Carbon\CarbonImmutable;

/**
 * What went wrong since the last report, as numbers and class names only.
 */
final readonly class MissedReport
{
    /**
     * @param  int  $replies  Mails we took in but never answered.
     * @param  int  $notices  "We answer again tomorrow" notices that were never sent.
     * @param  int  $contacts  Mails to the contact address that were never passed on.
     * @param  int  $other  Any other job that used up its tries.
     * @param  int  $refused  Mails turned away at the limit for the whole service.
     * @param  list<string>  $errors  Class names of the exceptions, never their messages.
     * @param  CarbonImmutable|null  $since  When the first of these things happened.
     * @param  CarbonImmutable|null  $firstFailure  When the oldest unanswered mail failed.
     * @param  int|null  $waitingMinutes  How long the oldest job has waited, when the queue stands still.
     */
    public function __construct(
        public int $replies = 0,
        public int $notices = 0,
        public int $contacts = 0,
        public int $other = 0,
        public int $refused = 0,
        public array $errors = [],
        public ?CarbonImmutable $since = null,
        public ?CarbonImmutable $firstFailure = null,
        public ?int $waitingMinutes = null,
    ) {}

    public function withWaiting(?int $minutes): self
    {
        return new self(
            $this->replies, $this->notices, $this->contacts, $this->other, $this->refused,
            $this->errors, $this->since, $this->firstFailure, $minutes,
        );
    }

    public function failures(): int
    {
        return $this->replies + $this->notices + $this->contacts + $this->other;
    }

    public function isEmpty(): bool
    {
        return $this->failures() === 0 && $this->refused === 0 && $this->waitingMinutes === null;
    }

    /** When the oldest unanswered mail is deleted, and with it the chance to answer it. */
    public function keptUntil(): ?CarbonImmutable
    {
        return $this->firstFailure?->addHours(MissedReplies::KEPT_HOURS);
    }
}
