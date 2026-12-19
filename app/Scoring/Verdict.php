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
}
