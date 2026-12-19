<?php

use App\Design\Contrast;
use App\Reply\Advice;
use App\Scoring\Verdict;

it('measures contrast the way WCAG does', function () {
    expect(Contrast::ratio('#000000', '#FFFFFF'))->toEqualWithDelta(21.0, 0.01)
        ->and(Contrast::ratio('#FFFFFF', '#000000'))->toEqualWithDelta(21.0, 0.01)
        ->and(Contrast::ratio('#777777', '#777777'))->toEqualWithDelta(1.0, 0.01);
});

it('keeps the stylesheet in step with the palette the reply mail uses', function () {
    $css = strtolower(file_get_contents(resource_path('css/app.css')));

    foreach (config('design.colors') as $token => $color) {
        if ($token === 'white') {
            continue;
        }

        expect($css)->toContain("--color-{$token}: ".strtolower($color['hex']).';');
    }

    foreach (config('design.tones') as $tone) {
        expect($css)->toContain("--color-{$tone['token']}-ink: ".strtolower($tone['ink']).';')
            ->and($css)->toContain("--color-{$tone['token']}-wash: ".strtolower($tone['wash']).';');
    }
});

it('gives every piece of text strong contrast', function () {
    $colors = config('design.colors');

    foreach ($colors as $token => $color) {
        if (($color['text'] ?? true) === false) {
            continue;
        }

        expect(Contrast::ratio($color['hex'], $colors[$color['on']]['hex']))
            ->toBeGreaterThanOrEqual(Contrast::TEXT_TARGET, "$token on {$color['on']}");
    }

    foreach (config('design.tones') as $name => $tone) {
        expect(Contrast::ratio($tone['ink'], $tone['wash']))
            ->toBeGreaterThanOrEqual(Contrast::TEXT_TARGET, "tone $name");
    }
});

it('uses the same words for an answer on the site and in the reply mail', function () {
    foreach (Verdict::cases() as $verdict) {
        expect(Advice::forVerdict($verdict)->headline)
            ->toBe(config("design.tones.{$verdict->value}.label"));
    }
});

it('gives every answer a character the reply mail can show without an image', function () {
    $glyphs = array_column(config('design.tones'), 'glyph');

    expect($glyphs)->toHaveCount(count(config('design.tones')))
        ->and(array_unique($glyphs))->toHaveCount(count($glyphs));

    foreach ($glyphs as $glyph) {
        // Windows-1252 is what Arial covers everywhere. Outside it a mail program picks its own font or an emoji.
        expect(mb_strlen($glyph))->toBe(1)
            ->and(mb_check_encoding(mb_convert_encoding($glyph, 'Windows-1252', 'UTF-8'), 'Windows-1252'))->toBeTrue()
            ->and(mb_convert_encoding(mb_convert_encoding($glyph, 'Windows-1252', 'UTF-8'), 'UTF-8', 'Windows-1252'))->toBe($glyph);
    }
});
