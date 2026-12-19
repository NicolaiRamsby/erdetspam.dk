<?php

use App\Reply\Defang;

it('makes web and mail addresses unclickable but still readable', function () {
    $defanged = Defang::text('Se https://snyd.example/betal eller skriv til hjælp@snyd.example. Farvel.');

    expect($defanged)->not->toContain('https://')
        ->and($defanged)->not->toContain('snyd.example')
        ->and($defanged)->not->toContain('@snyd')
        ->and(str_replace("\u{200B}", '', $defanged))->toBe('Se snyd.example/betal eller skriv til hjælp@snyd.example. Farvel.');
});
