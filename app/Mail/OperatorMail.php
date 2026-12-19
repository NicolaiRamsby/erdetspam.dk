<?php

declare(strict_types=1);

namespace App\Mail;

/**
 * What the mails to the operator share. The server counts in UTC; the operator reads Danish time.
 */
final class OperatorMail
{
    public const TIMEZONE = 'Europe/Copenhagen';

    /** Empty means nobody is told anything. */
    public static function address(): string
    {
        return trim((string) config('erdetspam.alert_address'));
    }
}
