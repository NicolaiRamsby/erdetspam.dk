<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Mail\DailyChecksMail;
use App\Mail\OperatorMail;
use App\Stats\DailyChecks;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Runs each morning and mails the operator yesterday's numbers, so it shows whether the
 * service is used. Silent on a day nobody used it.
 */
final class ReportDailyChecks extends Command
{
    protected $signature = 'erdetspam:report-checks';

    protected $description = 'Mail the operator how many mails got which answer yesterday';

    public function handle(): int
    {
        $address = OperatorMail::address();

        if ($address === '') {
            return self::SUCCESS;
        }

        $checks = DailyChecks::yesterday();

        if ($checks->total() === 0) {
            return self::SUCCESS;
        }

        Mail::to($address)->send(new DailyChecksMail($checks));

        return self::SUCCESS;
    }
}
