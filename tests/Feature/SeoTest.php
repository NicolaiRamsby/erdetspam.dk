<?php

use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

beforeEach(fn () => $this->withoutVite());

it('lists every public page in the sitemap', function () {
    $response = $this->get('/sitemap.xml')->assertOk();

    expect($response->headers->get('Content-Type'))->toStartWith('application/xml');

    $locations = array_map('strval', simplexml_load_string($response->getContent())->xpath('//*[local-name()="loc"]'));

    expect($locations)->toBe(array_map(fn (string $page) => route($page), config('seo.pages')));
});

it('has every public page in the list the sitemap is built from', function () {
    // A page without a route name ends up as null here and fails the test, which is the point.
    $pages = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route) => in_array('GET', $route->methods(), true))
        ->filter(fn (RoutingRoute $route) => in_array('web', $route->gatherMiddleware(), true))
        ->reject(fn (RoutingRoute $route) => $route->parameterNames() !== [] || $route->uri() === 'sitemap.xml')
        ->map(fn (RoutingRoute $route) => $route->getName())
        ->values()
        ->all();

    expect($pages)->not->toBeEmpty()
        ->and(array_diff($pages, config('seo.pages')))->toBe([]);
});

it('points search engines to the sitemap', function () {
    expect(file_get_contents(public_path('robots.txt')))
        ->toContain('Sitemap: https://erdetspam.dk/sitemap.xml')
        ->not->toContain('Disallow: /');
});

it('tells which address is the right one, without parameters', function () {
    $this->get('/?fbclid=abc')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/').'">', false);
});

it('describes the page for when a link to it is shared', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<meta property="og:title" content="Er det spam? Få tjekket en mail, du er i tvivl om">', false)
        ->assertSee('<meta property="og:url" content="'.url('/').'">', false)
        ->assertSee('<meta property="og:image" content="'.url('share.png').'">', false)
        ->assertSee('<meta property="og:locale" content="da_DK">', false);
});

it('has the picture and the icons the page points to', function (string $file) {
    expect(filesize(public_path($file)))->toBeGreaterThan(0);
})->with(['share.png', 'favicon.ico', 'favicon.svg', 'apple-touch-icon.png']);

it('gives the shared picture the size the page promises', function () {
    [$width, $height] = getimagesize(public_path(config('seo.share_image.path')));

    expect([$width, $height])->toBe([config('seo.share_image.width'), config('seo.share_image.height')]);
});
