<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Alerts\MissedReplies;
use App\Alerts\QueueWait;
use App\Mail\MissedRepliesMail;
use App\Mail\OperatorMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Runs every hour and tells the operator when citizens did not get an answer. One mail at
 * most, with everything since the last one, so a provider that is down gives one message
 * and not one per mail.
 */
final class ReportMissedReplies extends Command
{
    protected $signature = 'erdetspam:report-missed';

    protected $description = 'Mail the operator when replies were not sent, mails were refused or the queue stands still';

    public function handle(MissedReplies $missed, QueueWait $queue): int
    {
        $report = $missed->pending();
        $address = OperatorMail::address();

        if ($address === '') {
            // Nobody to tell: forget it, so the numbers never pile up.
            $missed->settle($report);

            return self::SUCCESS;
        }

        $report = $report->withWaiting($queue->stalledMinutes());

        if ($report->isEmpty()) {
            return self::SUCCESS;
        }

        try {
            // Sent directly and not through the queue: the queue may be what stands still.
            Mail::to($address)->send(new MissedRepliesMail($report));
        } catch (Throwable $exception) {
            // The numbers stay, so the next hour tries again.
            report($exception);

            return self::FAILURE;
        }

        $missed->settle($report);

        return self::SUCCESS;
    }
}
