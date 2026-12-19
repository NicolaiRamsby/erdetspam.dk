<?php

use App\Mail\DailyChecksMail;
use App\Models\Check;
use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['erdetspam.alert_address' => 'drift@example.com']);
    Mail::fake();

    // Saturday 19 December at 7.00 Danish time, when the schedule runs it.
    $this->travelTo(CarbonImmutable::parse('2026-12-19 07:00:00', 'Europe/Copenhagen'));
});

/** One answered mail, at a Danish time of day. */
function answered(string $outcome, string $danishTime): void
{
    Check::forceCreate([
        'outcome' => $outcome,
        'score' => 0,
        'signals' => [],
        'created_at' => CarbonImmutable::parse($danishTime, 'Europe/Copenhagen')->utc(),
    ]);
}

/** The plain text part of the mail that was sent. */
function sentNumbers(): string
{
    return sentNumbersParts()[1];
}

/** What the HTML part shows the reader: the tags are gone and the whitespace is one space. */
function sentNumbersAsRead(): string
{
    return trim((string) preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(sentNumbersParts()[0]))));
}

/**
 * @return array{string, string} The HTML part and the plain text part.
 */
function sentNumbersParts(): array
{
    $parts = ['', ''];

    Mail::assertSent(DailyChecksMail::class, function (DailyChecksMail $mail) use (&$parts) {
        $parts = (fn () => $this->renderForAssertions())->call($mail);

        return $mail->hasTo('drift@example.com');
    });

    return $parts;
}

it('mails how many mails got which answer yesterday, and how many in all', function () {
    answered('fraud', '2026-12-10 12:00');
    answered('fraud', '2026-12-18 09:00');
    answered('fraud', '2026-12-18 10:00');
    answered('marketing', '2026-12-18 11:00');
    answered('unreadable', '2026-12-18 12:00');

    $this->artisan('erdetspam:report-checks')->assertSuccessful();

    Mail::assertSentCount(1);
    Mail::assertSent(DailyChecksMail::class, fn (DailyChecksMail $mail) => $mail->hasSubject('erdetspam.dk: 4 mails tjekket i går'));

    expect(sentNumbers())
        ->toContain('Fredag 18. december fik 4 mails svar.')
        ->toContain('Det ligner svindel: 2')
        ->toContain('Vær forsigtig: 0')
        ->toContain('Det ligner reklame: 1')
        ->toContain('Ingen tegn på svindel: 0')
        ->toContain('Vi kunne ikke finde mailen: 1')
        ->toContain('I alt siden starten: 5.');

    expect(sentNumbersAsRead())
        ->toContain('4 mails tjekket i går Fredag 18. december')
        ->toContain('× Det ligner svindel 2 ! Vær forsigtig 0 i Det ligner reklame 1 – Ingen tegn på svindel 0 ? Vi kunne ikke finde mailen 1')
        ->toContain('I alt siden starten 5');
});

it('counts a day as a Danish day', function () {
    answered('caution', '2026-12-18 00:30');
    answered('caution', '2026-12-18 23:30');
    answered('fraud', '2026-12-17 23:30');
    answered('fraud', '2026-12-19 00:30');

    $this->artisan('erdetspam:report-checks')->assertSuccessful();

    expect(sentNumbers())
        ->toContain('fik 2 mails svar.')
        ->toContain('Vær forsigtig: 2')
        ->toContain('Det ligner svindel: 0')
        // Today's mail is not part of yesterday's total either.
        ->toContain('I alt siden starten: 3.');
});

it('says one mail in the singular', function () {
    answered('no_signs', '2026-12-18 15:00');

    $this->artisan('erdetspam:report-checks')->assertSuccessful();

    Mail::assertSent(DailyChecksMail::class, fn (DailyChecksMail $mail) => $mail->hasSubject('erdetspam.dk: 1 mail tjekket i går'));
    expect(sentNumbers())->toContain('fik 1 mail svar.');
});

it('sends nothing on a day nobody used the service', function () {
    answered('fraud', '2026-12-17 12:00');

    $this->artisan('erdetspam:report-checks')->assertSuccessful();

    Mail::assertNothingSent();
});

it('sends nothing when no address is set', function () {
    config(['erdetspam.alert_address' => '']);
    answered('fraud', '2026-12-18 12:00');

    $this->artisan('erdetspam:report-checks')->assertSuccessful();

    Mail::assertNothingSent();
});

it('runs every morning at 7 Danish time, and looks for missed replies every hour', function () {
    $events = collect(app(Schedule::class)->events());

    $daily = $events->first(fn ($event) => str_contains($event->command, 'erdetspam:report-checks'));
    $hourly = $events->first(fn ($event) => str_contains($event->command, 'erdetspam:report-missed'));

    expect($daily->expression)->toBe('0 7 * * *')
        ->and((string) $daily->timezone)->toBe('Europe/Copenhagen')
        ->and($hourly->expression)->toBe('0 * * * *');
});
