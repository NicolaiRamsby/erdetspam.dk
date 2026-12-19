<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\SuspectMail;

interface Signal
{
    /** Stable identifier, stored in the anonymous statistics. */
    public function key(): string;

    public function weight(): int;

    /**
     * Returns a reason when the signal fires, otherwise null. The reason is shown to
     * the citizen: one short sentence in plain Danish, no jargon and no quotes from the mail.
     */
    public function detect(SuspectMail $mail): ?string;
}
