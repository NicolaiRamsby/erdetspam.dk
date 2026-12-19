<?php

use App\Inbound\ForwardedMailParser;
use App\Inbound\ForwardLabels;
use Tests\Support\Forwards;

dataset('forwards', [
    'Gmail' => [fn () => Forwards::gmail()],
    'Outlook in Danish' => [fn () => Forwards::outlookDanish()],
    'Apple Mail in Danish' => [fn () => Forwards::appleMailDanish()],
    'Apple Mail in Swedish' => [fn () => Forwards::appleMailSwedish()],
    'Thunderbird in German' => [fn () => Forwards::thunderbirdGerman()],
    'Outlook 2019 in Danish' => [fn () => Forwards::outlook2019Danish()],
    'Yahoo Mail in Danish' => [fn () => Forwards::yahooDanish()],
    'quoted with >' => [fn () => Forwards::quoted()],
]);

it('recovers sender, subject and body from a forward', function (string $plain) {
    $mail = (new ForwardedMailParser)->parse('Fwd: Din pakke venter på dig', $plain, null);

    expect($mail)->not->toBeNull()
        ->and($mail->fromName)->toBe('PostNord')
        ->and($mail->fromEmail)->toBe('levering@pakke-besked.example')
        ->and($mail->subject)->toBe('Din pakke venter på dig')
        ->and($mail->text)->toStartWith('Kære kunde')
        ->and($mail->text)->not->toContain('anna@example.com')
        ->and($mail->linkDomains())->toBe(['pakke-besked.example']);
})->with('forwards');

it('reads link targets from the HTML part without the visible text fooling it', function () {
    $html = '<p>Fra: PostNord &lt;levering@pakke-besked.example&gt;<br>Emne: Din pakke</p>'
        .'<p><a href="https://betaling.snyd.example/login?id=1">https://www.postnord.dk/betal</a></p>'
        .'<p><a href="mailto:x@y.example">Skriv til os</a> <a href="javascript:alert(1)">Klik</a></p>';

    $mail = (new ForwardedMailParser)->parse('VS: Din pakke', Forwards::outlookDanish('Se din pakke.'), $html);

    expect($mail->links)->toBe([['text' => 'https://www.postnord.dk/betal', 'host' => 'betaling.snyd.example']]);
});

it('finds the forward in the HTML part when the plain part is empty', function () {
    $html = '<div>Fra: PostNord &lt;levering@pakke-besked.example&gt;</div><div>Emne: Din pakke</div><div>Betal nu.</div>';

    $mail = (new ForwardedMailParser)->parse('VS: Din pakke', '', $html);

    expect($mail?->fromEmail)->toBe('levering@pakke-besked.example')
        ->and($mail?->subject)->toBe('Din pakke');
});

it('falls back to the subject of the forward itself', function () {
    $plain = "From: Ukendt <x@snyd.example>\nTo: anna@example.com\n\nHej";

    expect((new ForwardedMailParser)->parse('Fwd: FW: Vigtig besked', $plain, null)?->subject)->toBe('Vigtig besked');
});

it('knows the sender and subject words of every language', function (string $from, string $subject) {
    $plain = "{$from}: PostNord <levering@pakke-besked.example>\n{$subject}: Din pakke\n\nBetal nu.";

    $mail = (new ForwardedMailParser)->parse('Fwd: Noget andet', $plain, null);

    expect($mail?->fromEmail)->toBe('levering@pakke-besked.example')
        ->and($mail?->subject)->toBe('Din pakke')
        ->and($mail?->text)->toBe('Betal nu.');
})->with([
    ...array_map(
        static fn (string $from): array => [mb_convert_case($from, MB_CASE_TITLE), 'Subject'],
        ForwardLabels::FROM,
    ),
    ...array_map(
        static fn (string $subject): array => ['From', mb_convert_case($subject, MB_CASE_TITLE)],
        ForwardLabels::SUBJECT,
    ),
]);

it('does not take the quoted mail in a reply for a forward', function () {
    expect((new ForwardedMailParser)->parse('SV: Din pakke venter på dig', Forwards::outlook2019Danish(), null))->toBeNull();
});

it('finds nothing in a mail that is not a forward', function (string $plain) {
    expect((new ForwardedMailParser)->parse('Hej', $plain, null))->toBeNull();
})->with([
    'a question' => ['Hej. Jeg har fået en mærkelig mail fra PostNord. Er den ægte?'],
    'a sentence with "Fra:"' => ["Jeg fik den i går.\nFra: min bank, tror jeg.\nHvad gør jeg?"],
    'empty' => [''],
]);
