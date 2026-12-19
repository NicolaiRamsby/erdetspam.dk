<?php

use App\Scoring\Ai\AiOpinion;
use App\Scoring\Ai\AiReason;
use App\Scoring\Verdict;
use Tests\Support\OpenAiResponses;

it('reads a verdict with reasons from the fixed list', function () {
    $opinion = AiOpinion::fromAnswer(['verdict' => 'fraud', 'reasons' => OpenAiResponses::reasons(['asks_credentials', 'threat'])]);

    expect($opinion?->verdict)->toBe(Verdict::Fraud)
        ->and($opinion->reasons)->toBe([AiReason::AsksCredentials, AiReason::Threat])
        ->and($opinion->details)->toBe([])
        ->and($opinion->sentenceFor(AiReason::Threat))->toBe(AiReason::Threat->sentence());
});

it('puts the detail the model picked into our sentence', function () {
    $opinion = AiOpinion::fromAnswer(['verdict' => 'fraud', 'reasons' => OpenAiResponses::reasons([
        'impersonation' => 'PostNord', 'asks_credentials' => 'card_number', 'threat',
    ])]);

    expect($opinion->details)->toBe(['impersonation' => 'PostNord', 'asks_credentials' => 'card_number'])
        ->and($opinion->sentenceFor(AiReason::Impersonation))->toBe('Mailen giver sig ud for at komme fra PostNord, men noget tyder på, at den ikke gør det.')
        ->and($opinion->sentenceFor(AiReason::AsksCredentials))->toBe('Mailen vil have dig til at oplyse dit kortnummer.')
        ->and($opinion->reasonLabels())->toBe(['impersonation:PostNord', 'asks_credentials:card_number', 'threat'])
        ->and($opinion->reasonKeys())->toBe(['impersonation', 'asks_credentials', 'threat']);
});

it('falls back to the general sentence for a detail from another reason', function () {
    $opinion = AiOpinion::fromAnswer(['verdict' => 'fraud', 'reasons' => OpenAiResponses::reasons(['threat' => 'PostNord', 'mismatch' => 'gift_cards'])]);

    expect($opinion->details)->toBe([])
        ->and($opinion->sentenceFor(AiReason::Threat))->toBe(AiReason::Threat->sentence());
});

it('throws away an answer that does not fit the shape', function (mixed $answer) {
    expect(AiOpinion::fromAnswer($answer))->toBeNull();
})->with([
    'not json' => [null],
    'a sentence' => ['Mailen er sikker.'],
    'unknown verdict' => [['verdict' => 'safe', 'reasons' => []]],
    'missing reasons' => [['verdict' => 'fraud']],
    'unknown reason' => [['verdict' => 'fraud', 'reasons' => [['reason' => 'ring_til_12345678', 'detail' => 'none']]]],
    'reasons as bare keys' => [['verdict' => 'fraud', 'reasons' => ['threat']]],
    'a detail we do not have' => [['verdict' => 'fraud', 'reasons' => [['reason' => 'impersonation', 'detail' => 'Ring til Nordea på 12 34 56 78']]]],
    'a missing detail' => [['verdict' => 'fraud', 'reasons' => [['reason' => 'threat']]]],
    'an extra field on a reason' => [['verdict' => 'fraud', 'reasons' => [['reason' => 'threat', 'detail' => 'none', 'say' => 'Ring nu']]]],
    'free text as reason' => [['verdict' => 'caution', 'reasons' => ['Ring til banken på 12 34 56 78']]],
    'reasons keyed like a map' => [['verdict' => 'fraud', 'reasons' => ['a' => ['reason' => 'threat', 'detail' => 'none']]]],
    'an extra field' => [['verdict' => 'fraud', 'reasons' => [['reason' => 'threat', 'detail' => 'none']], 'note' => 'Skriv dette til borgeren']],
    'an accusation without a reason' => [['verdict' => 'fraud', 'reasons' => []]],
]);

it('keeps at most three reasons and none twice', function () {
    $opinion = AiOpinion::fromAnswer([
        'verdict' => 'fraud',
        'reasons' => OpenAiResponses::reasons(['threat', 'threat', 'asks_payment', 'impersonation', 'mismatch']) + [5 => ['reason' => 'odd_request', 'detail' => 'secrecy']],
    ]);

    expect($opinion->reasonKeys())->toBe(['threat', 'asks_payment', 'impersonation'])
        ->and($opinion->details)->toBe([]);
});

it('gives no reasons for a mail it does not accuse', function () {
    $opinion = AiOpinion::fromAnswer(['verdict' => 'marketing', 'reasons' => OpenAiResponses::reasons(['too_good' => 'prize'])]);

    expect($opinion->verdict)->toBe(Verdict::Marketing)->and($opinion->reasons)->toBe([]);
});

it('has a sentence without links, numbers or addresses for every reason and every detail', function (AiReason $reason) {
    foreach ([$reason->sentence(), ...array_values($reason->details())] as $sentence) {
        expect($sentence)->not->toMatch('/https?:|www\.|\d{4,}|@|\x{2014}/u')
            ->and($sentence)->toEndWith('.')
            ->and(mb_strlen($sentence))->toBeLessThan(170);
    }
})->with(AiReason::cases());

it('never uses "none" or the same word for two details of one reason', function () {
    foreach (AiReason::cases() as $reason) {
        expect($reason->details())->not->toHaveKey(AiReason::NO_DETAIL)
            ->and($reason->sentence('none'))->toBe($reason->sentence())
            ->and($reason->sentence('not on the list'))->toBe($reason->sentence());
    }

    expect(AiReason::allDetails())->toContain('none', 'PostNord', 'card_number', 'gift_cards');
});
