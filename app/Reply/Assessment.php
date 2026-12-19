<?php

declare(strict_types=1);

namespace App\Reply;

use App\Mail\ReplyMail;
use App\Scoring\Ai\Consultation;
use App\Scoring\Result;
use App\Scoring\SuspectMail;

/**
 * The outcome of checking one received mail: the answer to send, if any, and what led to it.
 * The result is what the fixed signs found; the outcome is the answer after the model's opinion.
 */
final readonly class Assessment
{
    public const REPLY_TO_US = 'reply_to_us';

    public function __construct(
        public ?ReplyMail $reply,
        public string $outcome,
        public ?SuspectMail $suspect = null,
        public ?Result $result = null,
        public ?Consultation $consultation = null,
    ) {}

    public function score(): int
    {
        return $this->result->score ?? 0;
    }

    /**
     * Only the fixed signs. What the model added is kept apart, so the two can be told from each other.
     *
     * @return list<string>
     */
    public function signalKeys(): array
    {
        return $this->result?->signalKeys() ?? [];
    }

    public function aiAsked(): bool
    {
        return $this->consultation->asked ?? false;
    }

    public function aiOutcome(): ?string
    {
        return $this->consultation?->opinion?->verdict->value;
    }

    /** @return list<string>|null */
    public function aiSignalKeys(): ?array
    {
        return $this->consultation?->opinion?->reasonKeys();
    }
}
