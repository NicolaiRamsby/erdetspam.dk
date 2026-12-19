<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Alerts\MissedReplies;
use App\Inbound\FloodGuard;
use App\Inbound\InboundMail;
use App\Inbound\MailgunSignature;
use App\Inbound\SenderGate;
use App\Jobs\ProcessInboundMail;
use App\Jobs\SendDailyLimitNotice;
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
 */
final class MailgunInboundController extends Controller
{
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

        $decision = $gate->check($mail);

        if ($decision === SenderGate::ALLOWED) {
            $decision = $guard->admit($mail->fromEmail);
        }

        if ($decision === FloodGuard::ALLOWED) {
            ProcessInboundMail::dispatch($mail);
        } else {
            $this->refuse($decision, $mail, $guard, $missed);
        }

        // Remembered only after the work is safely queued, so a retry after a failure here is still accepted.
        $cache->put($replayKey, true, now()->addDay());

        return response('OK', 200);
    }

    private function refuse(string $reason, InboundMail $mail, FloodGuard $guard, MissedReplies $missed): void
    {
        // Never log who wrote: only why we stayed silent.
        Log::info('Inbound mail not answered', ['reason' => $reason]);

        if ($reason === FloodGuard::SENDER_LIMITED && $guard->owesNotice($mail->fromEmail)) {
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
