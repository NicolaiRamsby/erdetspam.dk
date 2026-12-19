<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Inbound\InboundMail;
use App\Mail\ContactMail;
use App\Mail\OperatorMail;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Passes a mail written to the contact address on to the operator. Whether it may be passed on
 * is settled before it is queued. The payload holds a private mail, so it is encrypted while it
 * waits, and nothing of it is kept once it is sent.
 */
final class ForwardContactMail implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(private readonly InboundMail $mail) {}

    public function handle(): void
    {
        $operator = OperatorMail::address();

        if ($operator === '') {
            return;
        }

        Mail::to($operator)->send(ContactMail::fromInbound($this->mail));
    }
}
