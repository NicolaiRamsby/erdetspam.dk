<?php

use App\Scoring\Ai\MailBrief;
use App\Scoring\SuspectMail;

function briefOf(array $overrides = []): array
{
    return MailBrief::of(SuspectMail::fromArray(array_merge([
        'subject' => 'Din pakke venter på dig',
        'from_name' => 'PostNord',
        'from_email' => 'levering@pakke-besked.example',
        'links' => [['text' => 'Betal her', 'host' => 'Pakke-Besked.example']],
        'text' => 'Kære kunde. Du skal betale et gebyr på 19 kr.',
    ], $overrides)));
}

it('sends what the fixed signs read and nothing else', function () {
    expect(briefOf())->toBe([
        'subject' => 'Din pakke venter på dig',
        'sender_name' => 'PostNord',
        'sender_address' => 'levering@pakke-besked.example',
        'links' => [['text' => 'Betal her', 'host' => 'pakke-besked.example']],
        'text' => 'Kære kunde. Du skal betale et gebyr på 19 kr.',
    ]);
});

it('cuts a long mail off after 4,000 characters', function () {
    $brief = briefOf(['text' => str_repeat('æ', 9000)]);

    expect(mb_strlen($brief['text']))->toBe(4000);
});

it('removes numbers that look like civil registration or card numbers', function (string $number) {
    $brief = briefOf(['text' => "Dit nummer er {$number}, bekræft det."]);

    expect($brief['text'])->toBe('Dit nummer er [tal fjernet], bekræft det.');
})->with(['010190-1234', '0101901234', '4571 1234 5678 9012', '4571-1234-5678-9012', '4571123456789012']);

it('keeps amounts, dates and phone numbers', function () {
    $text = 'Betal 1.249,00 kr. senest 24.12.2026 eller ring på 70 12 34 56. Ordre 48213.';

    expect(briefOf(['text' => $text])['text'])->toBe($text);
});

it('removes the name before the @ in addresses in the text but keeps the domain', function () {
    $brief = briefOf([
        'subject' => 'Til anna.jensen@example.com',
        'text' => 'Hej anna.jensen@example.com, skriv til support@pakke-besked.example.',
    ]);

    expect($brief['subject'])->toBe('Til [adresse]@example.com')
        ->and($brief['text'])->toBe('Hej [adresse]@example.com, skriv til [adresse]@pakke-besked.example.');
});

it('cuts a link in the text down to where it leads', function () {
    $brief = briefOf(['text' => 'Betal her: https://Pakke-Besked.example/betal?id=anna-4471&k=9. Eller på www.pakke-besked.example/hjaelp'])['text'];

    expect($brief)->toBe('Betal her: [link til pakke-besked.example] Eller på [link til www.pakke-besked.example]');
});

it('sends each link once and no more than thirty', function () {
    $links = [['text' => 'Betal her', 'host' => 'a.example'], ['text' => 'Betal her', 'host' => 'a.example']];

    foreach (range(1, 40) as $number) {
        $links[] = ['text' => "Link {$number}", 'host' => "side{$number}.example"];
    }

    expect(briefOf(['links' => $links])['links'])->toHaveCount(30);
});
