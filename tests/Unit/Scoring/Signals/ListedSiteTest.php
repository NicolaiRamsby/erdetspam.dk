<?php

use App\Scoring\Scorer;
use App\Scoring\Signals\ListedSite;
use App\Scoring\Signals\UnrelatedLinks;
use App\Scoring\SuspectMail;
use App\Scoring\UnsafeSites\LookupBudget;
use App\Scoring\UnsafeSites\LookupTrace;
use App\Scoring\Verdict;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\Facades\Log;
use Tests\Support\FixedUnsafeSites;

function listedSite(FixedUnsafeSites $list, ?LookupTrace $trace = null, int $perDay = 100): ListedSite
{
    return new ListedSite(
        $list,
        new LookupBudget(app(RateLimiter::class), app('cache.store'), $perDay),
        $trace ?? new LookupTrace,
    );
}

/** @param list<string> $hosts */
function mailLinkingTo(array $hosts, string $from = 'bente@haveforeningen.example'): SuspectMail
{
    return SuspectMail::fromArray([
        'subject' => 'Billeder fra sommerfesten',
        'from_name' => 'Bente Hansen',
        'from_email' => $from,
        'links' => array_map(static fn (string $host): array => ['text' => 'Se billederne', 'host' => $host], $hosts),
        'text' => 'Hej Anna. Tak for sidst. Her er billederne fra sommerfesten.',
    ]);
}

it('is enough on its own to call the mail fraud', function () {
    $list = new FixedUnsafeSites(['haveforeningen.example' => true]);

    $result = (new Scorer([listedSite($list)]))->score(mailLinkingTo(['haveforeningen.example']));

    expect($result->verdict)->toBe(Verdict::Fraud)
        ->and($result->score)->toBe(3)
        ->and($result->reasons)->toBe([
            'listed_site' => 'Mailen linker til en hjemmeside, der står på en liste over usikre hjemmesider.',
        ]);
});

it('does not name the site in the sentence, so no mail program can turn it into a link', function () {
    $list = new FixedUnsafeSites(['billeder-fra-festen.example' => true]);

    expect(listedSite($list)->detect(mailLinkingTo(['billeder-fra-festen.example'])))
        ->not->toContain('billeder-fra-festen');
});

it('comes first among the reasons', function () {
    $list = new FixedUnsafeSites(['billeder-fra-festen.example' => true]);

    $result = (new Scorer([listedSite($list), new UnrelatedLinks]))->score(mailLinkingTo(['billeder-fra-festen.example']));

    expect($result->signalKeys())->toBe(['listed_site', 'unrelated_links']);
});

it('gives no sign for a site that is not on the list', function () {
    $list = new FixedUnsafeSites;

    expect(listedSite($list)->detect(mailLinkingTo(['haveforeningen.example'])))->toBeNull()
        ->and($list->asked)->toBe(['haveforeningen.example']);
});

it('gives no sign when the list does not answer', function () {
    $list = new FixedUnsafeSites(['haveforeningen.example' => null]);

    expect(listedSite($list)->detect(mailLinkingTo(['haveforeningen.example'])))->toBeNull();
});

it('asks about the whole host name, each one once, and stops at the first that is listed', function () {
    $list = new FixedUnsafeSites(['login.pakke-besked.example' => true]);

    listedSite($list)->detect(mailLinkingTo([
        'www.haveforeningen.example',
        'www.haveforeningen.example',
        'login.pakke-besked.example',
        'billeder-fra-festen.example',
    ]));

    // Sites outside the sender's own domain come first.
    expect($list->asked)->toBe(['login.pakke-besked.example']);
});

it('asks about four sites at most, those outside the sender\'s own domain first', function () {
    $list = new FixedUnsafeSites;

    listedSite($list)->detect(mailLinkingTo([
        'www.haveforeningen.example',
        'a.example',
        'b.example',
        'c.example',
        'd.example',
        'e.example',
    ]));

    expect($list->asked)->toBe(['a.example', 'b.example', 'c.example', 'd.example']);
});

it('does not ask about the mail platforms newsletters are sent through', function () {
    $list = new FixedUnsafeSites;

    listedSite($list)->detect(mailLinkingTo(['track.list-manage.com', 'haveforeningen.example']));

    expect($list->asked)->toBe(['haveforeningen.example']);
});

it('asks nobody about a mail without links', function () {
    $list = new FixedUnsafeSites;

    expect(listedSite($list)->detect(mailLinkingTo([])))->toBeNull()
        ->and($list->asked)->toBe([]);
});

it('stops asking when the lookups of the day are used up', function () {
    Log::spy();
    $list = new FixedUnsafeSites(['c.example' => true]);
    $trace = new LookupTrace;

    $reason = listedSite($list, $trace, perDay: 2)->detect(mailLinkingTo(['a.example', 'b.example', 'c.example']));

    expect($reason)->toBeNull()
        ->and($list->asked)->toBe(['a.example', 'b.example'])
        ->and($trace->answers())->toBe([
            'a.example' => LookupTrace::NOT_LISTED,
            'b.example' => LookupTrace::NOT_LISTED,
            'c.example' => LookupTrace::OVER_LIMIT,
        ]);
});

it('keeps what the list answered for the mail at hand only', function () {
    $trace = new LookupTrace;
    $signal = listedSite(new FixedUnsafeSites(['a.example' => true, 'b.example' => null]), $trace);

    $signal->detect(mailLinkingTo(['a.example']));
    expect($trace->answers())->toBe(['a.example' => LookupTrace::LISTED]);

    $signal->detect(mailLinkingTo(['b.example']));
    expect($trace->answers())->toBe(['b.example' => LookupTrace::NO_ANSWER]);
});
