<?php

use App\Alerts\MissedReplies;
use App\Jobs\ProcessInboundMail;
use App\Jobs\SendDailyLimitNotice;
use App\Mail\ReplyMail;
use App\Models\Check;
use App\Scoring\DomainAge\DomainAgeLookup;
use Illuminate\Cache\ArrayStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\Support\FixedDomainAge;
use Tests\Support\Forwards;

uses(RefreshDatabase::class);

const SIGNING_KEY = 'test-signing-key';

beforeEach(function () {
    config(['services.mailgun.webhook_signing_key' => SIGNING_KEY]);
    $this->app->instance(DomainAgeLookup::class, new FixedDomainAge);
    Mail::fake();
});

/** The fields Mailgun posts for a forward() route, signed like Mailgun signs them. */
function mailgunPost(array $overrides = [], ?array $headers = null): array
{
    $timestamp = (string) time();
    $token = bin2hex(random_bytes(25));

    return array_merge([
        'timestamp' => $timestamp,
        'token' => $token,
        'signature' => hash_hmac('sha256', $timestamp.$token, SIGNING_KEY),
        'recipient' => 'tjek@erdetspam.dk',
        'sender' => 'anna@example.com',
        'from' => 'Anna Jensen <anna@example.com>',
        'subject' => 'Fwd: Din pakke venter på dig',
        'body-plain' => Forwards::gmail(),
        'message-headers' => json_encode($headers ?? [
            ['Message-Id', '<abc123@mail.example.com>'],
            ['X-Mailgun-Spf', 'Pass'],
            ['X-Mailgun-Dkim-Check-Result', 'Pass'],
        ]),
    ], $overrides);
}

it('answers a forwarded scam mail with a fraud verdict', function () {
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    Mail::assertSent(ReplyMail::class, function (ReplyMail $reply) {
        $html = $reply->render();

        return $reply->hasTo('anna@example.com')
            && $reply->hasSubject('Vores svar: Det ligner svindel')
            && str_contains($html, 'Det ligner svindel')
            && str_contains($html, 'Derfor vurderer vi sådan')
            && str_contains($html, 'Ring selv til din bank');
    });
    Mail::assertSentCount(1);
});

it('says what to do before it says which mail and why', function () {
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    Mail::assertSent(ReplyMail::class, function (ReplyMail $reply) {
        $text = view('mail.reply-text', [
            'advice' => $reply->advice,
            'reasons' => $reply->reasons,
            'aboutSubject' => $reply->aboutSubject,
            'aboutSender' => $reply->aboutSender,
            'sourceNote' => $reply->sourceNote,
        ])->render();

        foreach ([$reply->render(), $text] as $body) {
            $todo = mb_strpos($body, 'Det skal du gøre nu');
            $bank = mb_strpos($body, 'Ring selv til din bank');
            $about = mb_strpos($body, 'Mailen, vi har kigget på');
            $why = mb_strpos($body, 'Derfor vurderer vi sådan');

            if (in_array(false, [$todo, $bank, $about, $why], true) || ! ($todo < $bank && $bank < $about && $about < $why)) {
                return false;
            }
        }

        return true;
    });
});

it('answers under its own subject but stays a reply in the headers', function () {
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    Mail::assertSent(ReplyMail::class, function (ReplyMail $reply) {
        // The fake mailer builds no message, so send through a real one that keeps it in memory.
        $message = (new MailManager(app()))->mailer('array')->to('anna@example.com')->send($reply)->getOriginalMessage();

        // The subject of the suspicious mail must not be the first thing the reader sees from us.
        return ! str_contains($message->getSubject(), 'Din pakke')
            && $message->getHeaders()->get('In-Reply-To')->getBodyAsString() === '<abc123@mail.example.com>'
            && $message->getHeaders()->get('References')->getBodyAsString() === '<abc123@mail.example.com>';
    });
});

it('shows the answer as colour, a character and words', function () {
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    $tone = config('design.tones.fraud');

    Mail::assertSent(ReplyMail::class, fn (ReplyMail $reply) => str_contains($reply->render(), '>'.$tone['glyph'].'</td>')
        && str_contains($reply->render(), $tone['ink'])
        && ! str_contains($reply->render(), '<img'));
});

it('never puts a clickable address from the suspicious mail in the answer', function () {
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    Mail::assertSent(ReplyMail::class, function (ReplyMail $reply) {
        $html = $reply->render();

        return ! str_contains($html, '<a ')
            && ! str_contains($html, 'pakke-besked.example')
            && ! str_contains($html, 'http');
    });
});

it('keeps only anonymous statistics', function () {
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    $check = Check::sole();

    expect($check->outcome)->toBe('fraud')
        ->and($check->signals)->toBe(['pressure_with_demand', 'brand_mismatch'])
        ->and(json_encode($check->getAttributes()))->not->toContain('anna')
        ->and(json_encode($check->getAttributes()))->not->toContain('pakke');
});

it('explains how to forward when it cannot find a forwarded mail', function () {
    $this->post('/api/mailgun/inbound', mailgunPost(['subject' => 'Hjælp', 'body-plain' => 'Er den her mail ægte?']))->assertOk();

    Mail::assertSent(ReplyMail::class, fn (ReplyMail $reply) => str_contains($reply->render(), 'Vi kunne ikke finde mailen')
        && str_contains($reply->render(), 'Videresend')
        && ! str_contains($reply->render(), 'Vores vurdering'));
    expect(Check::sole()->outcome)->toBe('unreadable');
});

function quotedAnswerFromUs(): string
{
    return "Tak for hjælpen!\n\nFra: erdetspam.dk <tjek@erdetspam.dk>\nSendt: 17. december 2026 09:20\n"
        ."Til: Anna Jensen <anna@example.com>\nEmne: Vores svar: Det ligner svindel\n\nDet ligner svindel. Klik ikke på noget i mailen.";
}

it('stays silent when someone replies to its answer', function () {
    $this->post('/api/mailgun/inbound', mailgunPost(['subject' => 'SV: Vores svar: Det ligner svindel', 'body-plain' => quotedAnswerFromUs()]))->assertOk();

    Mail::assertNothingSent();
    expect(Check::count())->toBe(0);
});

it('does not assess a forwarded mail that claims to be its own answer', function () {
    $this->post('/api/mailgun/inbound', mailgunPost(['subject' => 'VS: Vores svar: Det ligner svindel', 'body-plain' => quotedAnswerFromUs()]))->assertOk();

    Mail::assertSent(ReplyMail::class, fn (ReplyMail $answer) => str_contains($answer->render(), 'Vi kunne ikke finde mailen')
        && ! str_contains($answer->render(), 'Vores vurdering'));
    expect(Check::sole()->outcome)->toBe('unreadable');
});

it('never repeats a phone number from the suspicious mail', function () {
    $forward = str_replace('Din pakke venter på dig', 'Ring 70 20 30 40 nu og spær dit kort', Forwards::gmail());

    $this->post('/api/mailgun/inbound', mailgunPost(['body-plain' => $forward]))->assertOk();

    Mail::assertSent(ReplyMail::class, fn (ReplyMail $reply) => str_contains($reply->render(), 'Ring (nummer fjernet) nu')
        && ! str_contains($reply->render(), '70 20'));
});

it('shows the first thing to do next to the subject in the inbox', function () {
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    Mail::assertSent(ReplyMail::class, function (ReplyMail $reply) {
        $body = mb_substr($reply->render(), (int) mb_strpos($reply->render(), '<body'));

        return str_starts_with(trim(strip_tags($body)), 'Klik ikke på noget i mailen');
    });
});

it('stays silent when the sender cannot be verified', function () {
    $this->post('/api/mailgun/inbound', mailgunPost(headers: [['X-Mailgun-Spf', 'Fail']]))->assertOk();

    Mail::assertNothingSent();
    expect(Check::count())->toBe(0);
});

it('stays silent towards automatic mail, so it cannot end in a loop', function () {
    $this->post('/api/mailgun/inbound', mailgunPost(headers: [
        ['X-Mailgun-Spf', 'Pass'],
        ['Auto-Submitted', 'auto-replied'],
    ]))->assertOk();

    Mail::assertNothingSent();
});

it('never queues a mail it will not answer', function (array $headers) {
    Queue::fake();

    $this->post('/api/mailgun/inbound', mailgunPost(headers: $headers))->assertOk();

    Queue::assertNothingPushed();
})->with([
    'an unverified sender' => [[['X-Mailgun-Spf', 'Fail']]],
    'automatic mail' => [[['X-Mailgun-Spf', 'Pass'], ['Auto-Submitted', 'auto-replied']]],
]);

/** A signed post from one sender, verified by SPF like the default one. */
function mailgunPostFrom(string $address): array
{
    return mailgunPost(['from' => $address, 'sender' => $address]);
}

it('stops queueing a sender who is over the daily limit and tells them once', function () {
    Queue::fake();
    config(['erdetspam.daily_limit_per_sender' => 2]);

    foreach (range(1, 4) as $attempt) {
        $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();
    }

    Queue::assertPushed(ProcessInboundMail::class, 2);
    Queue::assertPushed(SendDailyLimitNotice::class, 1);
});

it('tells a sender over the daily limit that we answer again tomorrow', function () {
    config(['erdetspam.daily_limit_per_sender' => 1]);

    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();
    $this->post('/api/mailgun/inbound', mailgunPost())->assertOk();

    Mail::assertSentCount(2);
    Mail::assertSent(ReplyMail::class, fn (ReplyMail $notice) => $notice->hasTo('anna@example.com')
        && $notice->hasSubject('Vores svar: Vi svarer igen i morgen')
        && str_contains($notice->render(), 'Vi har tjekket 1 mails for dig i dag.')
        && str_contains($notice->render(), 'Tryk ikke på links i mailen')
        && ! str_contains($notice->render(), 'Vores vurdering')
        && ! str_contains($notice->render(), '<a '));
    expect(Check::count())->toBe(1);
});

it('stops queueing a domain with many addresses, without a notice', function () {
    Queue::fake();
    config(['erdetspam.daily_limit_per_domain' => 3]);

    foreach (range(1, 5) as $number) {
        $this->post('/api/mailgun/inbound', mailgunPostFrom("person{$number}@firma.example"))->assertOk();
    }

    Queue::assertPushed(ProcessInboundMail::class, 3);
    Queue::assertNotPushed(SendDailyLimitNotice::class);
});

it('has no domain limit for the mail providers many citizens share', function () {
    Queue::fake();
    config(['erdetspam.daily_limit_per_domain' => 3]);

    foreach (range(1, 5) as $number) {
        $this->post('/api/mailgun/inbound', mailgunPostFrom("person{$number}@gmail.com"))->assertOk();
    }

    Queue::assertPushed(ProcessInboundMail::class, 5);
});

it('takes in no more mail when the whole service is at its limit, and warns once', function (string $limit) {
    Queue::fake();
    Log::spy();
    config([$limit => 2]);

    foreach (range(1, 5) as $number) {
        $this->post('/api/mailgun/inbound', mailgunPostFrom("person{$number}@gmail.com"))->assertOk();
    }

    Queue::assertPushed(ProcessInboundMail::class, 2);
    Queue::assertNotPushed(SendDailyLimitNotice::class);
    Log::shouldHaveReceived('warning')->once();
})->with([
    'per hour' => ['erdetspam.hourly_limit'],
    'per day' => ['erdetspam.daily_limit'],
]);

it('counts every mail refused at the service limit for the operator, and no other refusal', function () {
    Queue::fake();
    config(['erdetspam.hourly_limit' => 2, 'erdetspam.daily_limit_per_sender' => 1]);

    // The second from Anna is her own limit; three of the four others hit the limit for the whole service.
    $this->post('/api/mailgun/inbound', mailgunPostFrom('anna@gmail.com'))->assertOk();
    $this->post('/api/mailgun/inbound', mailgunPostFrom('anna@gmail.com'))->assertOk();

    foreach (range(1, 4) as $number) {
        $this->post('/api/mailgun/inbound', mailgunPostFrom("person{$number}@gmail.com"))->assertOk();
    }

    expect(app(MissedReplies::class)->pending()->refused)->toBe(3);
});

it('does not count a refused mail against the other limits', function () {
    Queue::fake();
    config(['erdetspam.daily_limit_per_sender' => 2, 'erdetspam.daily_limit_per_domain' => 3]);

    // Two of these four are refused by the sender limit. If they counted, the domain would be full.
    foreach (range(1, 4) as $attempt) {
        $this->post('/api/mailgun/inbound', mailgunPostFrom('anna@firma.example'))->assertOk();
    }

    $this->post('/api/mailgun/inbound', mailgunPostFrom('bo@firma.example'))->assertOk();
    $this->post('/api/mailgun/inbound', mailgunPostFrom('cecilie@firma.example'))->assertOk();

    Queue::assertPushed(ProcessInboundMail::class, 3);
});

it('counts on codes, so the cache never holds an address or a domain', function () {
    Queue::fake();
    config(['erdetspam.daily_limit_per_sender' => 1]);

    $this->post('/api/mailgun/inbound', mailgunPostFrom('anna@firma.example'))->assertOk();
    $this->post('/api/mailgun/inbound', mailgunPostFrom('anna@firma.example'))->assertOk();

    $stored = (new ReflectionProperty(ArrayStore::class, 'storage'))->getValue(Cache::getStore());

    expect($stored)->not->toBeEmpty()
        ->and(json_encode($stored))->not->toContain('anna')
        ->and(json_encode($stored))->not->toContain('firma');
});

it('rejects a request that Mailgun did not sign', function (array $overrides) {
    Queue::fake();

    $this->post('/api/mailgun/inbound', mailgunPost($overrides))->assertForbidden();

    Queue::assertNothingPushed();
})->with([
    'a wrong signature' => [['signature' => str_repeat('a', 64)]],
    'no signature' => [['signature' => '']],
    'a signature older than a day' => [fn () => [
        'timestamp' => (string) (time() - 90000),
        'token' => 'old-token',
        'signature' => hash_hmac('sha256', (time() - 90000).'old-token', SIGNING_KEY),
    ]],
]);

it('handles a delivery only once, even if it is posted again', function () {
    Queue::fake();
    $post = mailgunPost();

    $this->post('/api/mailgun/inbound', $post)->assertOk();
    $this->post('/api/mailgun/inbound', $post)->assertOk();

    Queue::assertPushed(ProcessInboundMail::class, 1);
});

it('asks Mailgun to try again later while the signing key is not configured', function () {
    config(['services.mailgun.webhook_signing_key' => '']);

    $this->post('/api/mailgun/inbound', mailgunPost())->assertStatus(503);
});
