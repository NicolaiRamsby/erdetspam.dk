<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

/** Whether the model was asked about a mail, and what came back that we could use. */
final readonly class Consultation
{
    public function __construct(
        public bool $asked = false,
        public ?AiOpinion $opinion = null,
    ) {}
}
