<?php

use Illuminate\Support\Carbon;

beforeEach(fn () => $this->withoutVite());

dataset('content pages', [
    'help',
    'questions',
    'scams',
    'scams.package',
    'scams.tax',
    'scams.mitid',
    'scams.bill',
    'scams.bank',
    'scams.extortion',
]);

dataset('scam types', ['package', 'tax', 'mitid', 'bill', 'bank', 'extortion']);

/** The made-up mail on a scam page, cut out of the page. */
function mailExample(string $html): string
{
    preg_match('/<figure\b.*?<\/figure>/s', $html, $match);

    return $match[0] ?? '';
}

it('shows the page with one heading, its own title and no cookies', function (string $page) {
    $response = $this->get(route($page))->assertOk();
    $html = $response->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($response->headers->getCookies())->toBe([]);

    preg_match('/<title>(.*?)<\/title>/s', $html, $title);
    preg_match('/<meta name="description" content="(.*?)">/s', $html, $description);

    expect($title[1])->toEndWith('| erdetspam.dk')
        ->and(mb_strlen(html_entity_decode($description[1])))->toBeGreaterThan(70);
})->with('content pages');

it('gives every page its own title and description', function () {
    $pages = collect(config('seo.pages'))->map(function (string $page) {
        $html = $this->get(route($page))->getContent();
        preg_match('/<title>(.*?)<\/title>/s', $html, $title);
        preg_match('/<meta name="description" content="(.*?)">/s', $html, $description);

        return ['title' => $title[1], 'description' => $description[1]];
    });

    expect($pages->pluck('title')->unique())->toHaveCount($pages->count())
        ->and($pages->pluck('description')->unique())->toHaveCount($pages->count());
});

it('has the menu on every public page, with the page you are on marked', function (string $page) {
    $html = $this->get(route($page))->assertOk()->getContent();

    foreach (['home', 'scams', 'help', 'questions'] as $target) {
        // Once at the top and once at the foot.
        expect(substr_count($html, '<a href="'.route($target).'"'))->toBeGreaterThanOrEqual(2);
    }

    expect(substr_count($html, 'aria-current="page"'))->toBe(1);
})->with('content pages');

it('lists every kind of scam mail on the overview', function () {
    $response = $this->get(route('scams'))->assertOk();

    foreach (config('scams.types') as $name => $type) {
        $response->assertSee('<a href="'.route('scams.'.$name).'"', false)
            ->assertSee($type['title'])
            ->assertSee($type['summary']);
    }
});

it('has a page for every kind of scam mail in the list', function () {
    expect(array_keys(config('scams.types')))->toBe(['package', 'tax', 'mitid', 'bill', 'bank', 'extortion']);
});

it('shows a made-up mail that cannot be pressed', function (string $type) {
    $example = mailExample($this->get(route('scams.'.$type))->assertOk()->getContent());

    expect($example)->not->toBe('')
        ->toContain('Eksempel på en falsk mail')
        ->not->toContain('<a ')
        ->not->toContain('href=')
        ->not->toContain('<button')
        ->not->toContain('<img')
        ->and(strip_tags($example))->not->toContain('http')->not->toContain('www.');
})->with('scam types');

it('only uses addresses that can never belong to anyone', function (string $type) {
    $example = mailExample($this->get(route('scams.'.$type))->getContent());

    preg_match_all('/[\w.+-]+@[\w.-]+\.\w+/', strip_tags($example), $addresses);

    expect($addresses[0])->not->toBeEmpty();

    foreach ($addresses[0] as $address) {
        expect($address)->toEndWith('.example');
    }
})->with('scam types');

it('numbers the signs in the mail and explains each of them under it', function (string $type) {
    $html = $this->get(route('scams.'.$type))->getContent();

    preg_match_all('/<span class="sr-only">Tegn <\/span>(\d+)/', mailExample($html), $marks);
    preg_match_all('/bg-fraud-ink text-subtitle[^>]*>(\d+)</', $html, $explained);

    $marked = array_map('intval', array_unique($marks[1]));
    sort($marked);

    expect($marked)->not->toBeEmpty()
        ->toBe(array_map('intval', $explained[1]));
})->with('scam types');

it('sends the reader on to help and to the sender they pretend to be', function (string $type) {
    $this->get(route('scams.'.$type))
        ->assertOk()
        ->assertSee('<a href="'.config("scams.types.$type.official").'"', false)
        ->assertSee('Sådan kender du den')
        ->assertSee('Sådan gør du');
})->with('scam types');

it('shows the phone numbers from the list, each with the page it was read on', function () {
    $response = $this->get(route('help'))->assertOk();

    foreach (config('help.contacts') as $contact) {
        $response->assertSee('href="tel:'.$contact['tel'].'"', false)
            ->assertSee('Ring '.$contact['phone'])
            ->assertSee('<a href="'.$contact['source_url'].'"', false);
    }
});

it('has no phone number on the help page that is not in the list', function () {
    $html = $this->get(route('help'))->getContent();

    preg_match_all('/href="tel:([^"]+)"/', $html, $links);

    expect(array_values(array_unique($links[1])))
        ->toEqualCanonicalizing(array_values(array_unique(array_column(config('help.contacts'), 'tel'))));

    // A number written straight into the page would not follow the list when it is checked.
    $text = strip_tags(preg_replace('/<a\b[^>]*href="tel:.*?<\/a>/s', '', $html));

    foreach (config('help.contacts') as $contact) {
        expect($text)->not->toContain($contact['phone']);
    }
});

it('says when the numbers were last checked', function () {
    $checked = Carbon::parse(config('help.checked_on'))->locale('da')->isoFormat('D. MMMM YYYY');

    expect($checked)->toMatch('/^\d{1,2}\. [a-zæøå]+ \d{4}$/');

    $this->get(route('help'))->assertSee('Numrene er kontrolleret den '.$checked.'.');
});

it('only links to others over a safe connection', function () {
    $urls = [
        ...array_column(config('help.contacts'), 'source_url'),
        ...array_values(config('help.links')),
        ...array_column(config('scams.types'), 'official'),
    ];

    foreach ($urls as $url) {
        expect($url)->toStartWith('https://');
    }
});

it('answers the questions in plain sight and sends on to help and privacy', function () {
    $this->get(route('questions'))
        ->assertOk()
        ->assertSee('Hvad koster det?')
        ->assertSee(config('erdetspam.inbox_address'))
        ->assertSee('<a href="'.route('help').'"', false)
        ->assertSee('<a href="'.route('privacy').'"', false)
        ->assertSee('href="mailto:'.config('erdetspam.contact_address').'"', false)
        ->assertDontSee('<details', false);
});

it('keeps the front page to one thing, with the menu only at its foot', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    [$top] = explode('<main', $html, 2);

    expect($top)->not->toContain('<nav')
        ->and($html)->not->toContain('aria-current="page"');

    foreach (['scams', 'questions'] as $target) {
        expect(substr_count($html, '<a href="'.route($target).'"'))->toBe(1);
    }

    // The one who has already pressed a link is sent on from the top of the page too.
    expect(substr_count($html, '<a href="'.route('help').'"'))->toBe(2);
});
