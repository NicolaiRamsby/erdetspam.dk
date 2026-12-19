<?php

use Illuminate\Support\Facades\Blade;

function markShape(string $svg): string
{
    preg_match('/<path fill="#FFFFFF" d="([^"]+)"/', $svg, $path);

    return $path[1] ?? '';
}

it('draws the same mark in the page header and in the favicon', function () {
    $component = markShape(Blade::render('<x-ui.logo-mark />'));

    expect($component)->not->toBe('')
        ->and(markShape(file_get_contents(public_path('favicon.svg'))))->toBe($component);
});

it('uses the brand colour from the design config in both', function () {
    $brand = config('design.colors.brand.hex');

    expect(Blade::render('<x-ui.logo-mark />'))->toContain('fill="'.$brand.'"')
        ->and(file_get_contents(public_path('favicon.svg')))->toContain('fill="'.$brand.'"');
});

it('shows the mark next to the name at the top of the front page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(markShape(file_get_contents(public_path('favicon.svg'))), false)
        ->assertSee('erdetspam.dk');
});
