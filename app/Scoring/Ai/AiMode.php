<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use App\Scoring\Verdict;

/** When the language model is asked for a second opinion. The fixed signs always run. */
enum AiMode: string
{
    case Off = 'off';
    case Doubt = 'doubt';
    case Always = 'always';

    /** An unknown setting must never switch the model on by accident. */
    public static function fromSetting(mixed $setting): self
    {
        return is_string($setting) ? (self::tryFrom(strtolower(trim($setting))) ?? self::Off) : self::Off;
    }

    /** The model can only make an answer stricter, so a mail already called fraud is beyond doubt. */
    public function wantsOpinionOn(Verdict $fixed): bool
    {
        return match ($this) {
            self::Off => false,
            self::Doubt => $fixed !== Verdict::Fraud,
            self::Always => true,
        };
    }
}
