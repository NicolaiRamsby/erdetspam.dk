<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Inbound\InboundMail;
use App\Inbound\SenderGate;
use App\Models\Check;
use App\Reply\Assessor;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Scores one received mail and answers the person who sent it. The payload holds a
 * private mail, so it is encrypted while it waits in the queue.
 */
final class ProcessInboundMail implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(private readonly InboundMail $mail) {}

    public function handle(SenderGate $gate, Assessor $assessor): void
    {
        $decision = $gate->check($this->mail);

        if ($decision !== SenderGate::ALLOWED) {
            // Never log who wrote: only why we stayed silent.
            Log::info('Inbound mail not answered', ['reason' => $decision]);

            return;
        }

        if ($this->senderIsOverDailyLimit()) {
            Log::info('Inbound mail not answered', ['reason' => 'rate_limited']);

            return;
        }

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
        $this->record($assessment->outcome, $assessment->score(), $assessment->signalKeys());
    }

    private function senderIsOverDailyLimit(): bool
    {
        // Keyed hash, so the cache never holds a mail address.
        $key = 'replies:'.hash_hmac('sha256', $this->mail->fromEmail, (string) config('app.key'));

        if (RateLimiter::tooManyAttempts($key, (int) config('erdetspam.daily_limit_per_sender'))) {
            return true;
        }

        RateLimiter::hit($key, 86400);

        return false;
    }

    /**
     * Anonymous statistics only: no content and no addresses.
     *
     * @param  list<string>  $signals
     */
    private function record(string $outcome, int $score, array $signals): void
    {
        try {
            Check::create(['outcome' => $outcome, 'score' => $score, 'signals' => $signals]);
        } catch (Throwable $exception) {
            // The citizen already has their answer; failing here would send it again on retry.
            report($exception);
        }
    }
}
