<?php

use App\Scoring\UnsafeSites\UnsafeSiteLookup;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    config(['erdetspam.unsafe_sites.key' => 'test-key']);
    Http::preventStrayRequests();
});

function webRiskHit(): array
{
    return ['threat' => ['threatTypes' => ['SOCIAL_ENGINEERING'], 'expireTime' => '2026-12-19T20:00:00.000Z']];
}

/** Google answers a site that is not listed with an empty object. */
function webRiskNoHit()
{
    return Http::response('{}', 200, ['Content-Type' => 'application/json']);
}

it('says a site is listed when the list names a threat', function () {
    Http::fake(['webrisk.googleapis.com/*' => Http::response(webRiskHit())]);

    expect(app(UnsafeSiteLookup::class)->isListed('pakke-besked.example'))->toBeTrue();
});

it('says a site is not listed when the list answers with nothing', function () {
    Http::fake(['webrisk.googleapis.com/*' => webRiskNoHit()]);

    expect(app(UnsafeSiteLookup::class)->isListed('haveforeningen.example'))->toBeFalse();
});

it('asks about the host name only, for sites that trick people and sites that spread harmful programs', function () {
    Http::fake(['webrisk.googleapis.com/*' => webRiskNoHit()]);

    app(UnsafeSiteLookup::class)->isListed('pakke-besked.example');

    Http::assertSent(fn (Request $request) => $request->method() === 'GET'
        && $request->url() === 'https://webrisk.googleapis.com/v1/uris:search?threatTypes=SOCIAL_ENGINEERING&threatTypes=MALWARE&uri=https%3A%2F%2Fpakke-besked.example%2F'
        && $request->body() === '');
});

it('sends the key in a header, never in the address', function () {
    Http::fake(['webrisk.googleapis.com/*' => webRiskNoHit()]);

    app(UnsafeSiteLookup::class)->isListed('pakke-besked.example');

    Http::assertSent(fn (Request $request) => $request->hasHeader('X-Goog-Api-Key', 'test-key')
        && ! str_contains($request->url(), 'test-key'));
});

it('gives no answer when the list fails, and logs the cause without the host name', function (mixed $response, string $cause) {
    Log::spy();
    Http::fake(['webrisk.googleapis.com/*' => $response]);

    expect(app(UnsafeSiteLookup::class)->isListed('pakke-besked.example'))->toBeNull();

    Log::shouldHaveReceived('warning')->once()->with('Unsafe site lookup unavailable', ['cause' => $cause]);
})->with([
    'a wrong key' => [fn () => Http::response(['error' => ['code' => 400]], 400), 'http_400'],
    'too many lookups' => [fn () => Http::response(['error' => ['code' => 429]], 429), 'http_429'],
    'an outage' => [fn () => Http::response('Service Unavailable', 503), 'http_503'],
    'an answer that is not JSON' => [fn () => Http::response('<html>ok</html>', 200), 'unreadable'],
    'no connection or a timeout' => [fn () => fn () => throw new ConnectionException('timed out'), 'connection'],
]);

it('never puts anything but a plain host name into a request', function (string $host) {
    Http::fake();

    expect(app(UnsafeSiteLookup::class)->isListed($host))->toBeNull();

    Http::assertNothingSent();
})->with([
    'pakke-besked.example/betal?id=1',
    'pakke-besked.example&key=other',
    'bruger@pakke-besked.example',
    'localhost',
    '',
]);

it('waits three seconds at most for each lookup', function () {
    expect(config('erdetspam.unsafe_sites.timeout'))->toBe(3);
});
