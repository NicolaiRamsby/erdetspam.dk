<?php

declare(strict_types=1);

namespace App\Reply;

use App\Mail\ReplyMail;
use App\Scoring\Result;
use App\Scoring\SuspectMail;

/** The outcome of checking one received mail: the answer to send, if any, and what led to it. */
final readonly class Assessment
{
    public const REPLY_TO_US = 'reply_to_us';

    public function __construct(
        public ?ReplyMail $reply,
        public string $outcome,
        public ?SuspectMail $suspect = null,
        public ?Result $result = null,
    ) {}

    public function score(): int
    {
        return $this->result->score ?? 0;
    }

    /** @return list<string> */
    public function signalKeys(): array
    {
        return $this->result?->signalKeys() ?? [];
    }
}
