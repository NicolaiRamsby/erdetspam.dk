<?php

use App\Reply\Defang;

it('makes web and mail addresses unclickable but still readable', function () {
    $defanged = Defang::text('Se https://snyd.example/betal eller skriv til hjælp@snyd.example. Farvel.');

    expect($defanged)->not->toContain('https://')
        ->and($defanged)->not->toContain('snyd.example')
        ->and($defanged)->not->toContain('@snyd')
        ->and(str_replace("\u{200B}", '', $defanged))->toBe('Se snyd.example/betal eller skriv til hjælp@snyd.example. Farvel.');
});

it('removes phone numbers from a quoted line, however they are spaced', function (string $number) {
    expect(Defang::quote("Ring {$number} nu", 80))->toBe('Ring (nummer fjernet) nu');
})->with(['70 20 30 40', '70203040', '+45 70 20 30 40', '70-20-30-40', '70.20.30.40', '(70) 20 30 40']);

it('keeps short numbers such as an amount or a year', function () {
    expect(Defang::quote('Betal 499 kr. inden 2027', 80))->toBe('Betal 499 kr. inden 2027');
});

it('cuts a long quoted line short', function () {
    $quoted = Defang::quote(str_repeat('Vigtig besked til dig. ', 10), 80);

    expect(mb_strlen($quoted))->toBeLessThanOrEqual(81)
        ->and($quoted)->toEndWith('…');
});
