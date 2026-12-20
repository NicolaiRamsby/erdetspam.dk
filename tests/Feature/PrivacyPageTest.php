<?php

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;

beforeEach(fn () => $this->withoutVite());

it('says who answers for the service and how to reach them', function () {
    config(['erdetspam.contact_address' => 'kontakt@erdetspam.dk']);

    $this->get('/privatliv')
        ->assertOk()
        ->assertSee('Sådan passer vi på din mail')
        ->assertSee('Deveo ApS')
        ->assertSee('CVR-nr. 38994778')
        ->assertSee('href="mailto:kontakt@erdetspam.dk"', false)
        ->assertSee('datatilsynet.dk');
});

it('leaves no space between a link and the full stop after it', function () {
    expect($this->get('/privatliv')->getContent())->toContain('datatilsynet.dk</a>.');
});

it('names everyone who handles the mail on our behalf', function () {
    $this->get('/privatliv')
        ->assertOk()
        ->assertSeeInOrder(['Mailgun', 'DigitalOcean', 'Cloudflare']);
});

it('can be found from the front page and from the foot of every page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Vi gemmer ikke din mail')
        ->assertSee('Læs, hvordan vi passer på din mail');

    $link = '<a href="'.route('privacy').'"';

    expect(substr_count($this->get('/')->getContent(), $link))->toBe(2)
        ->and(substr_count($this->get('/privatliv')->getContent(), $link))->toBe(1);
});

it('sends no cookies from the server on the public pages', function () {
    foreach ([...config('seo.pages'), 'sitemap'] as $page) {
        $response = $this->get(route($page))->assertOk();

        expect($response->headers->getCookies())->toBe([], $page);
    }
});

it('says the page uses no cookies only while no visits are counted', function () {
    $this->get('/privatliv')
        ->assertSee('Hjemmesiden bruger ingen cookies')
        ->assertDontSee('Google Analytics');

    config(['erdetspam.analytics.id' => 'G-TEST1234']);

    $this->get('/privatliv')
        ->assertDontSee('Hjemmesiden bruger ingen cookies')
        ->assertSeeInOrder(['Google Analytics', '_ga og _ga_TEST1234', 'op til to år', 'Hvis du siger nej', 'Skift dit valg om cookies'])
        ->assertSee('artikel 6, stk. 1, litra a');
});

it('names the language model only while it is switched on', function () {
    $this->get('/privatliv')
        ->assertDontSee('OpenAI')
        ->assertSee('Ingen mennesker læser din mail');

    config(['erdetspam.ai.mode' => 'doubt']);

    $this->get('/privatliv')
        ->assertSeeInOrder(['kunstig intelligens hos firmaet OpenAI', 'Ingen hos os læser din mail'])
        ->assertSeeInOrder(['Mailgun', 'DigitalOcean', 'Cloudflare', 'OpenAI', 'Din egen adresse sender vi ikke med', 'op til 30 dage', 'uden for EU'])
        ->assertDontSee('Ingen mennesker læser din mail');
});

it('promises treatment in the EU only for the firms it holds for', function () {
    config(['erdetspam.ai.mode' => 'always']);

    $this->get('/privatliv')
        ->assertDontSee('Din mail bliver behandlet i EU')
        ->assertSee('Hos Mailgun, DigitalOcean og Cloudflare bliver din mail behandlet i EU');
});

it('removes a failed mail within the day the page promises', function () {
    $prune = collect(app(Schedule::class)->events())
        ->first(fn (Event $event) => str_contains((string) $event->command, 'queue:prune-failed'));

    expect($prune)->not->toBeNull();

    preg_match('/--hours=(\d+)/', (string) $prune->command, $hours);

    // Kept for at most the hours given, plus the wait for the next run.
    expect($prune->expression)->toBe('0 * * * *')
        ->and((int) $hours[1] + 1)->toBeLessThanOrEqual(24);
});
