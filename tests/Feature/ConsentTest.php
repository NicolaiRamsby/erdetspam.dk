<?php

beforeEach(fn () => $this->withoutVite());

function countVisits(): void
{
    config(['erdetspam.analytics.id' => 'G-TEST1234']);
}

it('asks nothing and counts nothing while no measurement id is set', function () {
    foreach (config('seo.pages') as $page) {
        $this->get(route($page))
            ->assertOk()
            ->assertDontSee('data-consent', false)
            ->assertDontSee('googletagmanager', false);
    }
});

it('asks on every public page once a measurement id is set', function () {
    countVisits();

    foreach (config('seo.pages') as $page) {
        $this->get(route($page))
            ->assertOk()
            ->assertSee('data-analytics-id="G-TEST1234"', false)
            ->assertSee('Må vi tælle dit besøg?')
            ->assertSee('Skift dit valg om cookies');
    }
});

it('fetches nothing from Google and sets no cookie before the reader has answered', function () {
    countVisits();

    foreach (config('seo.pages') as $page) {
        $response = $this->get(route($page))->assertOk();

        // The tag is only ever added by the script, after a yes.
        expect($response->getContent())->not->toContain('googletagmanager')
            ->and($response->headers->getCookies())->toBe([], $page);
    }
});

it('keeps the question out of the way until the script shows it', function () {
    countVisits();

    $html = $this->get('/')->getContent();

    expect($html)->toMatch('/<section[^>]*data-consent[^>]*\shidden\b/s')
        ->and($html)->toMatch('/<div[^>]*data-consent-footer[^>]*\shidden\b/s');
});

it('makes it as easy to say no as to say yes', function () {
    countVisits();

    preg_match_all('/<button[^>]*data-consent-answer="(yes|no)"[^>]*>/s', $this->get('/')->getContent(), $buttons, PREG_SET_ORDER);

    $look = fn (string $tag): string => preg_match('/class="([^"]*)"/', $tag, $class) === 1 ? $class[1] : '';

    expect($buttons)->toHaveCount(2)
        ->and(array_column($buttons, 1))->toBe(['yes', 'no'])
        ->and($look($buttons[0][0]))->not->toBe('')
        ->and($look($buttons[0][0]))->toBe($look($buttons[1][0]));
});

it('says in the question who gets to know what, and that the answer can be changed', function () {
    countVisits();

    $this->get('/')
        ->assertSeeInOrder(['Må vi tælle dit besøg?', 'Google Analytics', 'cookie', 'hvilke sider du læser', 'ændre dit valg'])
        ->assertSee('href="'.route('privacy').'#hjemmesiden"', false);
});

it('ignores a measurement id that is not one', function (string $id, string $expected) {
    putenv("GOOGLE_ANALYTICS_ID={$id}");
    $_ENV['GOOGLE_ANALYTICS_ID'] = $_SERVER['GOOGLE_ANALYTICS_ID'] = $id;

    try {
        expect((require config_path('erdetspam.php'))['analytics']['id'])->toBe($expected);
    } finally {
        putenv('GOOGLE_ANALYTICS_ID=');
        $_ENV['GOOGLE_ANALYTICS_ID'] = $_SERVER['GOOGLE_ANALYTICS_ID'] = '';
    }
})->with([
    'a real one' => ['G-AB12CD34EF', 'G-AB12CD34EF'],
    'empty' => ['', ''],
    'an old kind' => ['UA-12345-1', ''],
    'markup' => ['G-"><script>', ''],
]);
