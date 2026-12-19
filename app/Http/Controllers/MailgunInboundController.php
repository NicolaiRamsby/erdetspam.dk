<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Inbound\InboundMail;
use App\Inbound\MailgunSignature;
use App\Jobs\ProcessInboundMail;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Receives mail from a Mailgun route. Mailgun retries on every status except 200 and
 * 406, so the answer is kept fast and the real work happens in a queued job.
 */
final class MailgunInboundController extends Controller
{
    public function __invoke(Request $request, MailgunSignature $signature, Cache $cache): Response
    {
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

        ProcessInboundMail::dispatch(InboundMail::fromMailgun($request->only([
            'from', 'sender', 'subject', 'body-plain', 'body-html', 'message-headers',
        ])));

        // Remembered only after the job is safely queued, so a retry after a failure here is still accepted.
        $cache->put($replayKey, true, now()->addDay());

        return response('OK', 200);
    }
}
