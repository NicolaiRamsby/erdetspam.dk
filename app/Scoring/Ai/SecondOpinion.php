<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use App\Scoring\SuspectMail;
use App\Scoring\Verdict;

/** Decides whether a mail goes to the model at all: the setting first, then today's ceiling. */
final readonly class SecondOpinion
{
    public function __construct(
        private AiMode $mode,
        private AiAssessor $assessor,
        private AiBudget $budget,
    ) {}

    public function on(SuspectMail $mail, Verdict $fixed): Consultation
    {
        if (! $this->mode->wantsOpinionOn($fixed) || ! $this->budget->spend()) {
            return new Consultation;
        }

        return new Consultation(true, $this->assessor->assess($mail));
    }
}
