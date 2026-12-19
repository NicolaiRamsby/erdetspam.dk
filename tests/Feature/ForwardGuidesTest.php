<?php

declare(strict_types=1);
use Illuminate\Support\Carbon;

beforeEach(fn () => $this->withoutVite());

// Datasets are read before the app has started, so the programs stand here by name.
// The first test fails if this list and config/guides.php drift apart.
dataset('programs', ['gmail', 'outlook', 'iphone', 'mac']);

dataset('forward pages', ['forward', 'forward.gmail', 'forward.outlook', 'forward.iphone', 'forward.mac']);

it('tests every program in config/guides.php', function () {
    expect(array_keys(config('guides.programs')))->toBe(['gmail', 'outlook', 'iphone', 'mac']);
});

it('answers without setting a cookie', function (string $route) {
    $response = $this->get(route($route));

    $response->assertOk();
    expect($response->headers->getCookies())->toBe([]);
})->with('forward pages');

it('has one heading and shows the address with the copy button', function (string $route) {
    $html = $this->get(route($route))->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and(substr_count($html, 'data-copy-address'))->toBe(1);

    $this->get(route($route))->assertSee(config('erdetspam.inbox_address'));
})->with('forward pages');

it('lists every guide in the sitemap', function (string $route) {
    $this->get('/sitemap.xml')->assertSee('<loc>'.route($route).'</loc>', false);
})->with('forward pages');

it('marks "Tjek en mail" in the menu', function (string $route) {
    $html = $this->get(route($route))->getContent();

    expect(substr_count($html, 'aria-current="page"'))->toBe(1)
        ->and($html)->toMatch('/<a href="'.preg_quote(route('home'), '/').'"[^>]*aria-current="page"/');
})->with('forward pages');

it('links from the overview to every program', function () {
    $response = $this->get(route('forward'));

    foreach (config('guides.programs') as $name => $program) {
        $response->assertSee('href="'.route('forward.'.$name).'"', false)
            ->assertSee($program['name'])
            ->assertSee($program['summary']);
    }
});

it('gives every program numbered steps that start at the mail and end at the answer', function (string $name) {
    $html = $this->get(route('forward.'.$name))->getContent();

    preg_match_all('/<ol\b.*?<\/ol>/s', $html, $lists);

    expect($lists[0])->not->toBeEmpty();

    foreach ($lists[0] as $list) {
        $steps = substr_count($list, '<li');

        expect($steps)->toBeGreaterThanOrEqual(3)->toBeLessThanOrEqual(6)
            ->and($list)->toContain('mailen, du er i tvivl om')
            ->and($list)->toContain('Så får du svar på mail')
            ->and($list)->toContain(config('erdetspam.inbox_address'));
    }
})->with('programs');

it('shows the day each guide was checked and goes back to the overview', function (string $name) {
    $checked = Carbon::parse(config("guides.programs.$name.checked_on"))
        ->locale('da')->isoFormat('D. MMMM YYYY');

    $this->get(route('forward.'.$name))
        ->assertSee('Vejledningen er kontrolleret den '.$checked.'.')
        ->assertSee('href="'.route('forward').'"', false);
})->with('programs');

it('keeps a source and a check date for every program', function () {
    foreach (config('guides.programs') as $name => $program) {
        expect($program['sources'])->not->toBeEmpty()
            ->and($program['checked_on'])->toMatch('/^\d{4}-\d{2}-\d{2}$/')
            ->and(view()->exists('forward.'.$name))->toBeTrue();

        foreach ($program['sources'] as $source) {
            expect($source)->toStartWith('https://support.');
        }
    }
});

it('never mentions forwarding as an attachment or uses trade words', function (string $route) {
    $text = mb_strtolower(strip_tags($this->get(route($route))->getContent()));

    foreach (['vedhæftet fil', 'browser', 'webmail', 'klient'] as $word) {
        expect($text)->not->toContain($word);
    }
})->with('forward pages');

it('links to the overview from the front page and from the questions', function (string $route) {
    $html = $this->get(route($route))->getContent();

    expect(substr_count($html, 'href="'.route('forward').'"'))->toBe(1);
})->with(['home', 'questions']);
