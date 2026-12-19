<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use App\Scoring\SuspectMail;

interface AiAssessor
{
    /** Null whenever the model gave nothing we can use. The fixed signs then answer alone. */
    public function assess(SuspectMail $mail): ?AiOpinion;
}
