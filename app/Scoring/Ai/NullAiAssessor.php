<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use App\Scoring\SuspectMail;

/** Stands in when the model is switched off: nothing leaves the server. */
final readonly class NullAiAssessor implements AiAssessor
{
    public function assess(SuspectMail $mail): ?AiOpinion
    {
        return null;
    }
}
