<?php

use App\Mail\ReplyMail;
use App\Models\Check;
use App\Scoring\DomainAge\DomainAgeLookup;
use App\Scoring\Signals\ListedSite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tests\Support\FixedDomainAge;

uses(RefreshDatabase::class);

const LISTED_SITE_SIGNING_KEY = 'test-signing-key';

beforeEach(function () {
    config([
        'services.mailgun.webhook_signing_key' => LISTED_SITE_SIGNING_KEY,
        'erdetspam.unsafe_sites.enabled' => true,
        'erdetspam.unsafe_sites.key' => 'test-key',
    ]);
    $this->app->instance(DomainAgeLookup::class, new FixedDomainAge);
    Http::preventStrayRequests();
    Mail::fake();
});

/** A mail none of the other signs react to: a friendly note with a link to the sender's own site. */
function mailWithLink(string $link = 'https://billeder.haveforeningen.example/album?id=anna-jensen-4471'): array
{
    $timestamp = (string) time();
    $token = bin2hex(random_bytes(25));

    return [
        'timestamp' => $timestamp,
        'token' => $token,
        'signature' => hash_hmac('sha256', $timestamp.$token, LISTED_SITE_SIGNING_KEY),
        'recipient' => 'tjek@erdetspam.dk',
        'sender' => 'anna@example.com',
        'from' => 'Anna Jensen <anna@example.com>',
        'subject' => 'Fwd: Billeder fra sommerfesten',
        'body-plain' => <<<TEXT
            Er den her ægte?

            ---------- Forwarded message ---------
            From: Bente Hansen <bente@haveforeningen.example>
            Date: Thu, Dec 17, 2026 at 9:14 AM
            Subject: Billeder fra sommerfesten
            To: <anna@example.com>


            Hej Anna. Tak for sidst. Her er billederne fra sommerfesten: {$link}
            TEXT,
        'message-headers' => json_encode([
            ['Message-Id', '<abc123@mail.example.com>'],
            ['X-Mailgun-Spf', 'Pass'],
            ['X-Mailgun-Dkim-Check-Result', 'Pass'],
        ]),
    ];
}

function listSays(bool $listed): void
{
    Http::fake(['webrisk.googleapis.com/*' => $listed
        ? Http::response(['threat' => ['threatTypes' => ['SOCIAL_ENGINEERING'], 'expireTime' => '2026-12-19T20:00:00.000Z']])
        : Http::response('{}', 200, ['Content-Type' => 'application/json'])]);
}

it('calls a mail fraud when it links to a site on the list, and says where the list comes from', function () {
    listSays(true);

    $this->post('/api/mailgun/inbound', mailWithLink())->assertOk();

    Mail::assertSent(ReplyMail::class, function (ReplyMail $reply) {
        $html = $reply->render();
        $text = view('mail.reply-text', $reply->buildViewData())->render();

        return $reply->hasSubject('Vores svar: Det ligner svindel')
            && $reply->reasons === ['Mailen linker til en hjemmeside, der står på en liste over usikre hjemmesider.']
            && str_contains($html, 'Listen kommer fra Google. Den er ikke fejlfri: en side kan mangle på listen, og en side kan stå der ved en fejl.')
            && str_contains($text, 'Listen kommer fra Google. Den er ikke fejlfri')
            // The answer still has no links, and the site is not named in our own words.
            && ! str_contains($html, '<a ')
            && ! str_contains($html, 'billeder.haveforeningen');
    });
    expect(Check::sole()->only(['outcome', 'score', 'signals']))
        ->toBe(['outcome' => 'fraud', 'score' => 3, 'signals' => ['listed_site']]);
});

it('lets only the name of the site leave us', function () {
    listSays(false);

    $this->post('/api/mailgun/inbound', mailWithLink())->assertOk();

    Http::assertSentCount(1);
    Http::assertSent(function (Request $request) {
        $sent = urldecode($request->url()).' '.$request->body();

        return str_contains($sent, 'uri=https://billeder.haveforeningen.example/')
            && ! str_contains($sent, 'album')
            && ! str_contains($sent, 'anna-jensen-4471')
            && ! str_contains($sent, 'anna@example.com')
            && ! str_contains($sent, 'bente@')
            && ! str_contains($sent, 'sommerfesten');
    });
});

it('says nothing about the list when the site is not on it', function () {
    listSays(false);

    $this->post('/api/mailgun/inbound', mailWithLink())->assertOk();

    Mail::assertSent(ReplyMail::class, fn (ReplyMail $reply) => $reply->hasSubject('Vores svar: Ingen tegn på svindel')
        && $reply->sourceNote === null
        && ! str_contains($reply->render(), 'Google'));
    expect(Check::sole()->signals)->toBe([]);
});

it('answers on the other signs alone when the list fails', function (mixed $response, string $cause) {
    Log::spy();
    Http::fake(['webrisk.googleapis.com/*' => $response]);

    $this->post('/api/mailgun/inbound', mailWithLink())->assertOk();

    Mail::assertSent(ReplyMail::class, fn (ReplyMail $reply) => $reply->hasSubject('Vores svar: Ingen tegn på svindel'));
    Log::shouldHaveReceived('warning')->once()->with('Unsafe site lookup unavailable', ['cause' => $cause]);
})->with([
    'an outage' => [fn () => Http::response('Service Unavailable', 503), 'http_503'],
    'a timeout' => [fn () => fn () => throw new ConnectionException('timed out'), 'connection'],
]);

it('asks nobody while the lookup is switched off', function () {
    config(['erdetspam.unsafe_sites.enabled' => false]);
    Http::fake();

    $this->post('/api/mailgun/inbound', mailWithLink())->assertOk();

    Http::assertNothingSent();
    Mail::assertSent(ReplyMail::class, fn (ReplyMail $reply) => $reply->hasSubject('Vores svar: Ingen tegn på svindel'));
});

it('stops asking when the lookups of the day are used up, and warns once', function () {
    config(['erdetspam.unsafe_sites.daily_limit' => 2]);
    Log::spy();
    listSays(true);

    foreach (range(1, 4) as $ignored) {
        $this->post('/api/mailgun/inbound', mailWithLink())->assertOk();
    }

    Http::assertSentCount(2);
    Mail::assertSentCount(4);
    expect(Check::where('outcome', 'fraud')->count())->toBe(2)
        ->and(Check::where('outcome', 'no_signs')->count())->toBe(2);
    Log::shouldHaveReceived('warning')->once()->with('Unsafe site lookup daily limit reached', ['limit' => 2]);
});

it('is on only when the switch says on and a key is in place', function (?string $switch, ?string $key, bool $enabled) {
    $before = [$_ENV['ERDETSPAM_UNSAFE_SITES'] ?? null, $_ENV['GOOGLE_WEB_RISK_KEY'] ?? null, $_SERVER['ERDETSPAM_UNSAFE_SITES'] ?? null, $_SERVER['GOOGLE_WEB_RISK_KEY'] ?? null];
    $_ENV['ERDETSPAM_UNSAFE_SITES'] = $_SERVER['ERDETSPAM_UNSAFE_SITES'] = $switch;
    $_ENV['GOOGLE_WEB_RISK_KEY'] = $_SERVER['GOOGLE_WEB_RISK_KEY'] = $key;

    try {
        expect((require config_path('erdetspam.php'))['unsafe_sites']['enabled'])->toBe($enabled);
    } finally {
        [$_ENV['ERDETSPAM_UNSAFE_SITES'], $_ENV['GOOGLE_WEB_RISK_KEY'], $_SERVER['ERDETSPAM_UNSAFE_SITES'], $_SERVER['GOOGLE_WEB_RISK_KEY']] = $before;
    }
})->with([
    'on with a key' => ['on', 'a-key', true],
    'written with capitals' => [' On ', 'a-key', true],
    'on without a key' => ['on', '', false],
    'off with a key' => ['off', 'a-key', false],
    'a typo' => ['yes', 'a-key', false],
    'true is not on' => ['true', 'a-key', false],
]);

it('names Google on the privacy page while we ask, and only then', function () {
    $this->withoutVite();

    $this->get('/privatliv')
        ->assertOk()
        ->assertSeeInOrder(['Cloudflare', 'bliver din mail behandlet i EU', 'Google', 'Google får kun hjemmesidens navn', 'De får ikke mailen, ikke din adresse og ikke resten af linket.']);

    config(['erdetspam.unsafe_sites.enabled' => false]);

    $this->get('/privatliv')->assertOk()->assertDontSee('Google');
});

it('keeps the note about the source with the sentence it belongs to', function () {
    expect(ListedSite::SOURCE_NOTE)->toContain('Google')->toContain('ikke fejlfri')
        ->and(ListedSite::SENTENCE)->toContain('usikre')->not->toContain('svindel');
});
