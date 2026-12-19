<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\ReplyMail;
use App\Reply\Advice;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Tells a sender who has reached their daily limit that we answer again tomorrow. Without it
 * the silence looks like a broken service. The payload holds a mail address, so it is encrypted.
 */
final class SendDailyLimitNotice implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        private readonly string $to,
        private readonly ?string $inboundMessageId,
        private readonly int $limit,
    ) {}

    public function handle(): void
    {
        Mail::to($this->to)->send(new ReplyMail(Advice::dailyLimit($this->limit), $this->inboundMessageId));
    }
}
