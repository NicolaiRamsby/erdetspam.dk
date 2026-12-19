<?php

use App\Scoring\DomainAge\RdapDomainAgeLookup;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::preventStrayRequests();
});

function bootstrapResponse(): array
{
    return ['services' => [[['com', 'net'], ['https://rdap.registry.example/com/v1/']]]];
}

it('reads the registration date from the registry', function () {
    Http::fake([
        'data.iana.org/*' => Http::response(bootstrapResponse()),
        'rdap.registry.example/com/v1/domain/ny-butik.com' => Http::response(['events' => [
            ['eventAction' => 'last changed', 'eventDate' => '2026-12-15T10:00:00Z'],
            ['eventAction' => 'registration', 'eventDate' => '2026-12-10T08:30:00Z'],
        ]]),
    ]);

    $registeredAt = app(RdapDomainAgeLookup::class)->registeredAt('ny-butik.com');

    expect($registeredAt?->toDateString())->toBe('2026-12-10');
});

it('asks the registry only once per domain', function () {
    Http::fake([
        'data.iana.org/*' => Http::response(bootstrapResponse()),
        'rdap.registry.example/*' => Http::response(['events' => [
            ['eventAction' => 'registration', 'eventDate' => '2020-01-01T00:00:00Z'],
        ]]),
    ]);

    $lookup = app(RdapDomainAgeLookup::class);
    $lookup->registeredAt('butik.com');
    $lookup->registeredAt('butik.com');

    Http::assertSentCount(2); // the bootstrap list and one domain lookup
});

it('gives no answer for a registry without RDAP, such as .dk', function () {
    Http::fake(['data.iana.org/*' => Http::response(bootstrapResponse())]);

    expect(app(RdapDomainAgeLookup::class)->registeredAt('butik.dk'))->toBeNull();
});

it('gives no answer when the registry fails', function () {
    Http::fake([
        'data.iana.org/*' => Http::response(bootstrapResponse()),
        'rdap.registry.example/*' => Http::response('', 500),
    ]);

    expect(app(RdapDomainAgeLookup::class)->registeredAt('butik.com'))->toBeNull();
});

it('never puts anything but a plain hostname into a request', function () {
    Http::fake();

    expect(app(RdapDomainAgeLookup::class)->registeredAt('butik.com/../../admin?x=1'))->toBeNull();

    Http::assertNothingSent();
});
