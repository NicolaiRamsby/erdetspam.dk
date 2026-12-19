<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Alerts\MissedReplies;
use App\Inbound\FloodGuard;
use App\Inbound\InboundMail;
use App\Inbound\MailgunSignature;
use App\Inbound\SenderGate;
use App\Jobs\ForwardContactMail;
use App\Jobs\ProcessInboundMail;
use App\Jobs\SendDailyLimitNotice;
use App\Mail\OperatorMail;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

/**
 * Receives mail from a Mailgun route. Mailgun retries on every status except 200 and
 * 406, so the answer is kept fast and the real work happens in a queued job.
 *
 * Whether we will answer is decided here, from the headers alone: a mail we will not answer
 * is never queued and never stored, and it still gets 200 so Mailgun does not send it again.
 *
 * One route carries both addresses. A mail to the contact address is passed on to the operator
 * instead of being scored, after the same checks at the door.
 */
final class MailgunInboundController extends Controller
{
    private const NOBODY_TO_TELL = 'no_operator_address';

    public function __invoke(
        Request $request,
        MailgunSignature $signature,
        SenderGate $gate,
        FloodGuard $guard,
        MissedReplies $missed,
        Cache $cache,
    ): Response {
        if (! $signature->isConfigured()) {
            return response('Webhook signing key is not configured.', 503);
        }

        $token = (string) $request->input('token');

        // 403 rather than 406: with a wrong key in our own setup Mailgun keeps retrying
        // while it is fixed, instead of discarding the citizens' mails.
        if (! $signature->isValid((string) $request->input('timestamp'), $token, (string) $request->input('signature'))) {
            return response('Invalid signature.', 403);
        }

        $replayKey = 'mailgun:token:'.hash('sha256', $token);

        if ($cache->has($replayKey)) {
            return response('Already received.', 200);
        }

        $mail = InboundMail::fromMailgun($request->only([
            'from', 'sender', 'subject', 'body-plain', 'body-html', 'message-headers',
        ]));

        $toContact = $this->isToContact((string) $request->input('recipient'));
        $decision = $gate->check($mail);

        if ($decision === SenderGate::ALLOWED && $toContact && OperatorMail::address() === '') {
            $decision = self::NOBODY_TO_TELL;
        }

        if ($decision === SenderGate::ALLOWED) {
            $decision = $guard->admit($mail->fromEmail);
        }

        match (true) {
            $decision !== FloodGuard::ALLOWED => $this->refuse($decision, $mail, $guard, $missed, $toContact),
            $toContact => ForwardContactMail::dispatch($mail),
            default => ProcessInboundMail::dispatch($mail),
        };

        // Remembered only after the work is safely queued, so a retry after a failure here is still accepted.
        $cache->put($replayKey, true, now()->addDay());

        return response('OK', 200);
    }

    /**
     * Mailgun reports the address the mail was delivered to. Only a mail to the contact address
     * alone is passed on: anything else is scored, as every mail was before.
     */
    private function isToContact(string $recipient): bool
    {
        preg_match_all('/[a-z0-9._%+\-]+@[a-z0-9.\-]+/', mb_strtolower($recipient), $found);

        return $found[0] === [mb_strtolower(trim((string) config('erdetspam.contact_address')))];
    }

    private function refuse(string $reason, InboundMail $mail, FloodGuard $guard, MissedReplies $missed, bool $toContact): void
    {
        // Never log who wrote: only why we stayed silent.
        Log::info($toContact ? 'Contact mail not passed on' : 'Inbound mail not answered', ['reason' => $reason]);

        // The notice is about mails we check. Someone writing to the contact address gets no automatic answer.
        if (! $toContact && $reason === FloodGuard::SENDER_LIMITED && $guard->owesNotice($mail->fromEmail)) {
            SendDailyLimitNotice::dispatch($mail->fromEmail, $mail->header('Message-Id'), $guard->perSender());
        }

        if ($reason === FloodGuard::SERVICE_LIMITED) {
            // The only refusal that is not the sender's own doing, so the operator is told how many.
            $missed->refused();

            if ($guard->owesWarning()) {
                Log::warning('Inbound mail refused: the limit for the whole service is reached');
            }
        }
    }
}
