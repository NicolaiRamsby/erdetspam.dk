<?php

use App\Inbound\InboundMail;
use App\Inbound\SenderGate;

function inbound(array $headers = [], string $from = 'anna@example.com', string $sender = 'anna@example.com'): InboundMail
{
    return new InboundMail($from, $sender, 'Fwd: Hej', 'tekst', null, $headers);
}

function gate(bool $requireAuthentication = true): SenderGate
{
    return new SenderGate('erdetspam.dk', $requireAuthentication);
}

it('answers a sender backed by SPF for the same domain', function () {
    expect(gate()->check(inbound([['X-Mailgun-Spf', 'Pass']])))->toBe(SenderGate::ALLOWED);
});

it('answers a sender backed by a DKIM signature for the same domain', function () {
    $mail = inbound([
        ['X-Mailgun-Spf', 'Neutral'],
        ['X-Mailgun-Dkim-Check-Result', 'Pass'],
        ['Dkim-Signature', 'v=1; a=rsa-sha256; c=relaxed/relaxed; d=mail.example.com; s=sel; bh=abc; b=def'],
    ], sender: 'bounce@mailer.other.example');

    expect(gate()->check($mail))->toBe(SenderGate::ALLOWED);
});

it('stays silent when nothing backs the visible sender', function (array $headers, string $sender) {
    expect(gate()->check(inbound($headers, sender: $sender)))->toBe(SenderGate::UNAUTHENTICATED);
})->with([
    'no verdicts at all' => [[], 'anna@example.com'],
    'SPF failed' => [[['X-Mailgun-Spf', 'Fail']], 'anna@example.com'],
    'SPF passed for another domain' => [[['X-Mailgun-Spf', 'Pass']], 'x@attacker.example'],
    'DKIM passed for another domain' => [[
        ['X-Mailgun-Dkim-Check-Result', 'Pass'],
        ['Dkim-Signature', 'v=1; d=attacker.example; s=sel; b=def'],
    ], 'x@attacker.example'],
]);

it('never answers automatic mail', function (array $headers, string $from) {
    expect(gate(false)->check(inbound($headers, $from)))->toBe(SenderGate::AUTOMATED);
})->with([
    'an auto-reply' => [[['Auto-Submitted', 'auto-replied']], 'anna@example.com'],
    'a mailing list' => [[['List-Id', '<liste.example.com>']], 'anna@example.com'],
    'bulk mail' => [[['Precedence', 'bulk']], 'anna@example.com'],
    'a bounce' => [[], 'MAILER-DAEMON@example.com'],
    'a no-reply address' => [[], 'no-reply@example.com'],
    'our own domain' => [[], 'tjek@erdetspam.dk'],
]);

it('treats "Auto-Submitted: no" as a person', function () {
    expect(gate(false)->check(inbound([['Auto-Submitted', 'no']])))->toBe(SenderGate::ALLOWED);
});

it('stays silent when there is no sender address', function () {
    expect(gate(false)->check(inbound(from: '')))->toBe(SenderGate::NO_ADDRESS);
});
