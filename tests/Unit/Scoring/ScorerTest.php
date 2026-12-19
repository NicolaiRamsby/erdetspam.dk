<?php

use App\Scoring\Scorer;
use App\Scoring\Signals\BrandMismatch;
use App\Scoring\Signals\NewDomain;
use App\Scoring\Signals\PressureWithDemand;
use App\Scoring\Signals\SloppySender;
use App\Scoring\Signals\UnrelatedLinks;
use App\Scoring\SuspectMail;
use App\Scoring\Verdict;
use Tests\Support\FixedDomainAge;

function scorer(array $registeredAt = []): Scorer
{
    return new Scorer([
        new PressureWithDemand,
        new BrandMismatch,
        new UnrelatedLinks,
        new SloppySender,
        new NewDomain(new FixedDomainAge($registeredAt)),
    ]);
}

function suspect(array $overrides = []): SuspectMail
{
    return SuspectMail::fromArray(array_merge([
        'subject' => 'Hej',
        'from_name' => 'Bente Hansen',
        'from_email' => 'bente@haveforeningen.example',
        'links' => [],
        'text' => 'Hej Anna. Tak for sidst. Vi ses til generalforsamlingen på torsdag.',
    ], $overrides));
}

it('calls a fake parcel notice fraud', function () {
    $result = scorer()->score(suspect([
        'subject' => 'Din pakke venter på dig',
        'from_name' => 'PostNord',
        'from_email' => 'levering@pakke-besked.example',
        'links' => [['text' => 'Betal her', 'host' => 'pakke-besked.example']],
        'text' => 'Din pakke kunne ikke leveres. Du skal betale et gebyr inden for 24 timer.',
    ]));

    expect($result->verdict)->toBe(Verdict::Fraud)
        ->and($result->signalKeys())->toBe(['pressure_with_demand', 'brand_mismatch']);
});

it('only asks for caution when a single strong sign is found', function () {
    $result = scorer()->score(suspect([
        'subject' => 'Påmindelse om faktura',
        'from_name' => 'Elselskabet',
        'from_email' => 'kundeservice@elselskabet.example',
        'text' => 'Din faktura er ikke betalt. Betal hurtigst muligt for at undgå et rykkergebyr.',
    ]));

    expect($result->verdict)->toBe(Verdict::Caution)
        ->and($result->score)->toBe(2);
});

it('recognises a newsletter as marketing', function () {
    $result = scorer()->score(suspect([
        'subject' => 'Sidste chance: 20 % på vinterjakker',
        'from_name' => 'Tøjbutikken',
        'from_email' => 'nyheder@toejbutikken.example',
        'links' => [['text' => 'Afmeld nyhedsbrev', 'host' => 'toejbutikken.example']],
        'text' => 'Sidste chance for at spare 20 %. Du modtager denne mail, fordi du er tilmeldt vores nyhedsbrev.',
    ]));

    expect($result->verdict)->toBe(Verdict::Marketing)
        ->and($result->reasons)->toBe([]);
});

it('asks for caution when a single weak sign is found outside advertising', function () {
    $result = scorer()->score(suspect(['from_email' => 'bente.hansen@gmail.com']));

    expect($result->score)->toBe(1)
        ->and($result->verdict)->toBe(Verdict::Caution);
});

it('finds no signs in an ordinary personal mail', function () {
    expect(scorer()->score(suspect())->verdict)->toBe(Verdict::NoSigns);
});

it('does not accuse a brand that writes from its own domain', function () {
    $result = scorer()->score(suspect([
        'from_name' => 'PostNord',
        'from_email' => 'noreply@postnord.dk',
        'text' => 'Din pakke er på vej og bliver leveret i morgen.',
    ]));

    expect($result->signalKeys())->not->toContain('brand_mismatch');
});

it('counts a domain registered days ago as a strong sign', function () {
    $result = scorer(['ny-butik.example' => now()->subDays(6)->toDateString()])->score(suspect([
        'from_name' => 'Ny Butik',
        'from_email' => 'salg@ny-butik.example',
    ]));

    expect($result->verdict)->toBe(Verdict::Caution)
        ->and($result->reasons['new_domain'])->toContain('for kun 6 dage siden');
});

it('ignores the age of an old domain and of a domain the registry does not answer for', function () {
    $result = scorer(['gammel-butik.example' => '2009-03-01'])->score(suspect([
        'from_email' => 'salg@gammel-butik.example',
        'links' => [['text' => 'Se mere', 'host' => 'ukendt.example']],
    ]));

    expect($result->signalKeys())->not->toContain('new_domain');
});

it('still scores a mail whose sender could not be read', function () {
    $result = scorer()->score(suspect([
        'from_name' => '',
        'from_email' => '',
        'links' => [['text' => 'Klik her', 'host' => 'et-eller-andet.example']],
        'text' => 'Din konto er spærret. Bekræft dine oplysninger straks.',
    ]));

    expect($result->verdict)->toBe(Verdict::Caution)
        ->and($result->signalKeys())->toBe(['pressure_with_demand']);
});
