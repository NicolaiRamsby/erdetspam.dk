<?php

declare(strict_types=1);

namespace App\Scoring;

use App\Scoring\Ai\AiOpinion;

/**
 * Puts the fixed signs and the model's opinion together. The model can only make the
 * answer stricter: a mail that talks it into "no signs" still gets what the fixed signs said.
 */
final class Combiner
{
    private const MAX_REASONS = 4;

    public static function combine(Result $fixed, ?AiOpinion $opinion): Result
    {
        if ($opinion === null || ! $opinion->verdict->accuses()) {
            return $fixed;
        }

        $reasons = $fixed->reasons;

        foreach ($opinion->reasons as $reason) {
            // The fixed sign already says it, and says it with the name or the domain in it.
            if (array_intersect($reason->saidBy(), array_keys($fixed->reasons)) === []) {
                $reasons[$reason->value] = $opinion->sentenceFor($reason);
            }
        }

        return new Result(
            $fixed->verdict->strictest($opinion->verdict),
            $fixed->score,
            array_slice($reasons, 0, self::MAX_REASONS, true),
        );
    }
}
