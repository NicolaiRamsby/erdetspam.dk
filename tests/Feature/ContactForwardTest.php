<?php

use App\Jobs\ForwardContactMail;
use App\Jobs\ProcessInboundMail;
use App\Jobs\SendDailyLimitNotice;
use App\Mail\ContactMail;
use App\Mail\MissedRepliesMail;
use App\Mail\ReplyMail;
use App\Models\Check;
use App\Scoring\DomainAge\DomainAgeLookup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\Support\FixedDomainAge;
use Tests\Support\MailgunPost;

uses(RefreshDatabase::class);

const CONTACT_OPERATOR = 'drift@example.com';

beforeEach(function () {
    config([
        'services.mailgun.webhook_signing_key' => MailgunPost::SIGNING_KEY,
        'erdetspam.alert_address' => CONTACT_OPERATOR,
    ]);
    $this->app->instance(DomainAgeLookup::class, new FixedDomainAge);
    Mail::fake();
});

/** A citizen writes to the contact address. */
function contactPost(array $overrides = [], ?array $headers = null): array
{
    return MailgunPost::fields(array_merge([
        'recipient' => 'kontakt@erdetspam.dk',
        'subject' => 'Hvad gemmer I om mig?',
        'body-plain' => "Hej\n\nJeg vil gerne vide, hvad I har gemt om mig.\n\nVenlig hilsen\nAnna",
    ], $overrides), $headers);
}

/**
 * @return array{string, string} The HTML part and the plain text part of the mail that was passed on.
 */
function passedOn(): array
{
    $parts = ['', ''];

    Mail::assertSent(ContactMail::class, function (ContactMail $mail) use (&$parts) {
        $parts = (fn () => $this->renderForAssertions())->call($mail);

        return true;
    });

    return $parts;
}

it('passes a mail to the contact address on to the operator, who can answer the sender directly', function () {
    $this->post('/api/mailgun/inbound', contactPost())->assertOk();

    Mail::assertSentCount(1);
    Mail::assertSent(ContactMail::class, fn (ContactMail $mail) => $mail->hasTo(CONTACT_OPERATOR)
        && $mail->hasReplyTo('anna@example.com')
        && $mail->hasSubject('erdetspam.dk kontakt: Hvad gemmer I om mig?'));

    [$html, $text] = passedOn();

    expect($html)
        ->toContain('Ny besked til kontaktadressen')
        ->toContain('anna@example.com')
        ->toContain('Hvad gemmer I om mig?')
        ->toContain("Hej<br />\n<br />\nJeg vil gerne vide, hvad I har gemt om mig.");

    expect($text)
        ->toContain('Fra: anna@example.com')
        ->toContain('Emne: Hvad gemmer I om mig?')
        ->toContain("Jeg vil gerne vide, hvad I har gemt om mig.\n\nVenlig hilsen\nAnna");
});

it('neither scores a mail to the contact address, counts it nor answers the sender', function () {
    $this->post('/api/mailgun/inbound', contactPost())->assertOk();

    Mail::assertNotSent(ReplyMail::class);
    expect(Check::count())->toBe(0);
});

it('still scores and answers a mail to the inbox', function () {
    $this->post('/api/mailgun/inbound', MailgunPost::fields())->assertOk();

    Mail::assertNotSent(ContactMail::class);
    Mail::assertSent(ReplyMail::class, fn (ReplyMail $reply) => $reply->hasTo('anna@example.com'));
    expect(Check::count())->toBe(1);
});

it('scores a mail unless the contact address is the only recipient', function (string $recipient) {
    Queue::fake();

    $this->post('/api/mailgun/inbound', contactPost(['recipient' => $recipient]))->assertOk();

    Queue::assertPushed(ProcessInboundMail::class, 1);
    Queue::assertNotPushed(ForwardContactMail::class);
})->with([
    'both addresses' => ['tjek@erdetspam.dk, kontakt@erdetspam.dk'],
    'an address that only ends like it' => ['ikkekontakt@erdetspam.dk'],
    'no recipient' => [''],
]);

it('finds the contact address however it is written', function () {
    Queue::fake();

    $this->post('/api/mailgun/inbound', contactPost(['recipient' => 'Kontakt@ErDetSpam.dk']))->assertOk();

    Queue::assertPushed(ForwardContactMail::class, 1);
    Queue::assertNotPushed(ProcessInboundMail::class);
});

it('passes nothing on from a sender who is not verified, and never logs who wrote', function () {
    Queue::fake();
    Log::spy();

    $this->post('/api/mailgun/inbound', contactPost([], [['X-Mailgun-Spf', 'Fail']]))->assertOk();

    Queue::assertNothingPushed();
    Log::shouldHaveReceived('info')->once()->with('Contact mail not passed on', ['reason' => 'unauthenticated']);
});

it('passes nothing on from an automatic mail', function () {
    Queue::fake();

    $this->post('/api/mailgun/inbound', contactPost(['from' => 'no-reply@example.com', 'sender' => 'no-reply@example.com']))->assertOk();

    Queue::assertNothingPushed();
});

it('stops a sender who is over the daily limit, without the notice about checked mails', function () {
    Queue::fake();
    config(['erdetspam.daily_limit_per_sender' => 1]);

    $this->post('/api/mailgun/inbound', contactPost())->assertOk();
    $this->post('/api/mailgun/inbound', contactPost())->assertOk();

    Queue::assertPushed(ForwardContactMail::class, 1);
    Queue::assertNotPushed(SendDailyLimitNotice::class);
});

it('queues nothing when there is nobody to pass the mail on to', function () {
    Queue::fake();
    config(['erdetspam.alert_address' => '']);

    $this->post('/api/mailgun/inbound', contactPost())->assertOk();

    Queue::assertNothingPushed();
});

it('carries the text as text, with nothing in it that can be clicked', function () {
    $this->post('/api/mailgun/inbound', contactPost([
        'subject' => 'Se https://ond.example/nu',
        'body-plain' => 'Log ind på https://ond.example/login <a href="https://ond.example">her</a> eller skriv til bo@ond.example',
    ]))->assertOk();

    [$html, $text] = passedOn();

    expect($html)
        ->not->toContain('https://')
        ->not->toContain('<a ')
        ->not->toContain('ond.example')
        ->toContain('&lt;a href=');

    expect($text)->not->toContain('https://')->not->toContain('ond.example');
});

it('reads the text out of a mail that only has HTML, and leaves the HTML behind', function () {
    $this->post('/api/mailgun/inbound', contactPost([
        'body-plain' => '',
        'body-html' => '<html><head><style>p { color: red; }</style></head><body><p>Hej med jer</p><p>Hilsen Anna</p><script>alert(1)</script></body></html>',
    ]))->assertOk();

    expect(passedOn()[1])
        ->toContain("Hej med jer\nHilsen Anna")
        ->not->toContain('color')
        ->not->toContain('alert');
});

it('cuts a very long mail short and says so', function () {
    $this->post('/api/mailgun/inbound', contactPost(['body-plain' => str_repeat('ord ', 10000)]))->assertOk();

    $text = passedOn()[1];

    expect($text)->toContain('(Teksten er forkortet.)');
    expect(mb_strlen($text))->toBeLessThan(21000);
});

it('says so when the mail has no text at all', function () {
    $this->post('/api/mailgun/inbound', contactPost(['subject' => '', 'body-plain' => '']))->assertOk();

    Mail::assertSent(ContactMail::class, fn (ContactMail $mail) => $mail->hasSubject('erdetspam.dk kontakt: uden emne'));

    expect(passedOn()[1])->toContain('Emne: Uden emne')->toContain('Mailen havde ingen tekst.');
});

it('tells the operator in the hourly report when a mail to the contact address was never passed on', function () {
    Mail::shouldReceive('to')->andThrow(new TransportException('Unable to send to '.CONTACT_OPERATOR));

    try {
        $this->post('/api/mailgun/inbound', contactPost());
    } catch (TransportException) {
        // The sync queue used in tests hands the error back after it has marked the job as failed.
    }

    app()->forgetInstance('mail.manager');
    Mail::clearResolvedInstance('mail.manager');
    Mail::fake();

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertSent(MissedRepliesMail::class, function (MissedRepliesMail $mail) {
        [$html, $text] = (fn () => $this->renderForAssertions())->call($mail);

        return $mail->hasSubject('erdetspam.dk: en besked blev ikke sendt')
            && str_contains($text, '1 mail til kontaktadressen blev ikke sendt videre.')
            && str_contains($html, '1 mail til kontaktadressen blev ikke sendt videre.')
            && ! str_contains($text, 'anna@example.com')
            && ! str_contains($text, CONTACT_OPERATOR);
    });
});
