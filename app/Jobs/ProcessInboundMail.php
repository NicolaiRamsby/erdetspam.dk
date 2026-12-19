<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Inbound\InboundMail;
use App\Models\Check;
use App\Reply\Assessment;
use App\Reply\Assessor;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Scores one received mail and answers the person who sent it. Whether we may answer at
 * all is settled before the mail is queued. The payload holds a private mail, so it is
 * encrypted while it waits in the queue.
 */
final class ProcessInboundMail implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    // Two tries against the language model can take 40 seconds on top of the rest. Stays under
    // the queue's retry_after (90), so a slow job is never handed to a second worker.
    public int $timeout = 80;

    public function __construct(private readonly InboundMail $mail) {}

    public function handle(Assessor $assessor): void
    {
        $assessment = $assessor->assess(
            $this->mail->subject,
            $this->mail->plain,
            $this->mail->html,
            $this->mail->header('Message-Id'),
        );

        if ($assessment->reply === null) {
            Log::info('Inbound mail not answered', ['reason' => $assessment->outcome]);

            return;
        }

        Mail::to($this->mail->fromEmail)->send($assessment->reply);
        $this->record($assessment);
    }

    /** Anonymous statistics only: no content and no addresses. */
    private function record(Assessment $assessment): void
    {
        try {
            Check::create([
                'outcome' => $assessment->outcome,
                'score' => $assessment->score(),
                'signals' => $assessment->signalKeys(),
                'ai_asked' => $assessment->aiAsked(),
                'ai_outcome' => $assessment->aiOutcome(),
                'ai_signals' => $assessment->aiSignalKeys(),
            ]);
        } catch (Throwable $exception) {
            // The citizen already has their answer; failing here would send it again on retry.
            report($exception);
        }
    }
}
