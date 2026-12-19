<?php

use App\Alerts\MissedReplies;
use App\Inbound\InboundMail;
use App\Jobs\ProcessInboundMail;
use App\Jobs\SendDailyLimitNotice;
use App\Mail\MissedRepliesMail;
use App\Reply\Assessor;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

uses(RefreshDatabase::class);

const OPERATOR = 'drift@example.com';

beforeEach(function () {
    config(['erdetspam.alert_address' => OPERATOR]);
    Mail::fake();

    // 10.05 Danish time.
    $this->travelTo(CarbonImmutable::parse('2026-12-19 09:05:00', 'UTC'));
});

/** A citizen's mail fails every try, with the citizen's address in the error text as a mail provider writes it. */
function failOneReply(): void
{
    app()->bind(Assessor::class, fn () => throw new TransportException('Unable to send to anna@example.com'));

    $mail = InboundMail::fromMailgun([
        'from' => 'Anna Jensen <anna@example.com>',
        'sender' => 'anna@example.com',
        'subject' => 'Fwd: Din pakke venter på dig',
        'body-plain' => 'Hemmelig tekst fra mailen',
    ]);

    try {
        ProcessInboundMail::dispatch($mail);
    } catch (TransportException) {
        // The sync queue used in tests hands the error back after it has marked the job as failed.
    }
}

function queueAJobThatHasWaited(int $minutes): void
{
    config(['queue.default' => 'database']);
    $since = now()->subMinutes($minutes)->getTimestamp();

    DB::table('jobs')->insert([
        'queue' => 'default', 'payload' => '{}', 'attempts' => 0,
        'reserved_at' => null, 'available_at' => $since, 'created_at' => $since,
    ]);
}

/** The plain text part of the report that was sent. */
function sentReport(): string
{
    return sentReportParts()[1];
}

/** What the HTML part shows the reader: the tags are gone and the whitespace is one space. */
function sentReportAsRead(): string
{
    return trim((string) preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(sentReportParts()[0]))));
}

/**
 * @return array{string, string} The HTML part and the plain text part.
 */
function sentReportParts(): array
{
    $parts = ['', ''];

    Mail::assertSent(MissedRepliesMail::class, function (MissedRepliesMail $mail) use (&$parts) {
        $parts = (fn () => $this->renderForAssertions())->call($mail);

        return $mail->hasTo(OPERATOR);
    });

    return $parts;
}

it('tells the operator how many citizens got no answer, what kind of error it was and how long there is to fix it', function () {
    failOneReply();
    failOneReply();

    $this->travel(55)->minutes();
    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertSentCount(1);
    Mail::assertSent(MissedRepliesMail::class, fn (MissedRepliesMail $mail) => $mail->hasSubject('erdetspam.dk: 2 borgere har ikke fået svar'));

    expect(sentReport())
        ->toContain('Siden kl. 10.05:')
        ->toContain("2 mails blev taget imod, men svaret blev ikke sendt.\nFejlens type: TransportException.\nMailene ligger gemt til kl. 22.05.")
        ->toContain('queue:retry all');

    expect(sentReportAsRead())
        ->toContain('2 borgere har ikke fået svar Siden kl. 10.05')
        ->toContain('2 mails blev taget imod, men svaret blev ikke sendt. Fejlens type: TransportException.')
        ->toContain('Mailene ligger gemt til kl. 22.05. Ret fejlen, og kør php artisan queue:retry all på serveren, så får de svar.');
});

it('never says who wrote, what the mail said or what the error text was', function () {
    failOneReply();

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    expect(implode("\n", sentReportParts()))
        ->not->toContain('anna')
        ->not->toContain('example.com')
        ->not->toContain('Din pakke')
        ->not->toContain('Hemmelig tekst')
        ->not->toContain('Unable to send');
});

it('reports once, and is silent again until something new happens', function () {
    failOneReply();

    $this->artisan('erdetspam:report-missed')->assertSuccessful();
    $this->travel(1)->hours();
    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertSentCount(1);
});

it('sends nothing when nothing went wrong', function () {
    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertNothingSent();
});

it('tells about a notice that was never sent without calling it an unanswered mail', function () {
    app(MissedReplies::class)->failed(SendDailyLimitNotice::class, new TransportException('x'));

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    expect(sentReport())
        ->toContain('1 besked om dagsgrænsen blev ikke sendt.')
        ->toContain('Fejlens type: TransportException.')
        ->not->toContain('taget imod');
});

it('tells how many mails were refused at the limit for the whole service', function () {
    foreach (range(1, 14) as $refusal) {
        app(MissedReplies::class)->refused();
    }

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertSent(MissedRepliesMail::class, fn (MissedRepliesMail $mail) => $mail->hasSubject('erdetspam.dk: 14 mails blev afvist'));
    expect(sentReport())->toContain('14 mails blev afvist, fordi grænsen for hele tjenesten var nået.');
});

it('tells when a mail has waited in the queue for more than 15 minutes', function () {
    queueAJobThatHasWaited(42);

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertSent(MissedRepliesMail::class, fn (MissedRepliesMail $mail) => $mail->hasSubject('erdetspam.dk: køen står stille'));
    expect(sentReport())
        ->toContain('Køen står stille. Den ældste mail har ventet i 42 minutter.')
        ->not->toContain('Siden kl.');
});

it('counts a job a worker took and never finished as waiting', function () {
    queueAJobThatHasWaited(30);
    DB::table('jobs')->update(['reserved_at' => now()->subMinutes(25)->getTimestamp(), 'available_at' => now()->getTimestamp()]);

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    expect(sentReport())->toContain('ventet i 25 minutter');
});

it('does not call a queue slow when the oldest mail has waited a few minutes', function () {
    queueAJobThatHasWaited(10);

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertNothingSent();
});

it('keeps the numbers for the next hour when the report cannot be sent', function () {
    failOneReply();
    Mail::shouldReceive('to->send')->once()->andThrow(new TransportException('Mail provider is down'));

    $this->artisan('erdetspam:report-missed')->assertFailed();

    expect(app(MissedReplies::class)->pending()->replies)->toBe(1);

    // The mail provider is back: put a working mailer in place of the one that threw.
    app()->forgetInstance('mail.manager');
    Mail::clearResolvedInstance('mail.manager');
    Mail::fake();
    $this->travel(1)->hours();
    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    expect(sentReport())->toContain('1 mail blev taget imod, men svaret blev ikke sendt.');
    expect(app(MissedReplies::class)->pending()->isEmpty())->toBeTrue();
});

it('keeps what was counted while the report was on its way', function () {
    $missed = app(MissedReplies::class);
    $missed->refused();
    $reported = $missed->pending();
    $missed->refused();

    $missed->settle($reported);

    expect($missed->pending()->refused)->toBe(1);
});

it('says the oldest mails are gone when the report comes too late to save them', function () {
    failOneReply();

    $this->travel(13)->hours();
    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    expect(sentReport())
        ->toContain('de ældste er væk')
        ->not->toContain('gemt til kl.');
});

it('sends nothing and forgets the numbers when no address is set', function () {
    config(['erdetspam.alert_address' => '']);
    failOneReply();
    queueAJobThatHasWaited(42);

    $this->artisan('erdetspam:report-missed')->assertSuccessful();

    Mail::assertNothingSent();
    expect(app(MissedReplies::class)->pending()->failures())->toBe(0);
});
