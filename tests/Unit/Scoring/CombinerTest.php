<?php

use App\Scoring\Ai\AiOpinion;
use App\Scoring\Ai\AiReason;
use App\Scoring\Combiner;
use App\Scoring\Result;
use App\Scoring\Verdict;

function fixedResult(Verdict $verdict, array $reasons = [], int $score = 0): Result
{
    return new Result($verdict, $score, $reasons);
}

it('lets the stricter of the two answers win', function (Verdict $fixed, Verdict $model, Verdict $answer) {
    $reasons = $model->accuses() ? [AiReason::TooGood] : [];

    expect(Combiner::combine(fixedResult($fixed), new AiOpinion($model, $reasons))->verdict)->toBe($answer);
})->with([
    [Verdict::NoSigns, Verdict::Caution, Verdict::Caution],
    [Verdict::NoSigns, Verdict::Fraud, Verdict::Fraud],
    [Verdict::Marketing, Verdict::Fraud, Verdict::Fraud],
    [Verdict::Caution, Verdict::Fraud, Verdict::Fraud],
    [Verdict::Fraud, Verdict::Caution, Verdict::Fraud],
    [Verdict::Fraud, Verdict::NoSigns, Verdict::Fraud],
    [Verdict::Caution, Verdict::NoSigns, Verdict::Caution],
    [Verdict::Caution, Verdict::Marketing, Verdict::Caution],
    [Verdict::Marketing, Verdict::NoSigns, Verdict::Marketing],
    [Verdict::NoSigns, Verdict::Marketing, Verdict::NoSigns],
]);

it('answers with the fixed signs alone when the model gave nothing', function () {
    $fixed = fixedResult(Verdict::Caution, ['sloppy_sender' => 'Afsenderen ser sjusket ud.'], 1);

    expect(Combiner::combine($fixed, null))->toBe($fixed);
});

it('puts the fixed reasons first and the sentences of the model after them', function () {
    $fixed = fixedResult(Verdict::Caution, ['unrelated_links' => 'Links fører et andet sted hen.'], 1);

    $answer = Combiner::combine($fixed, new AiOpinion(Verdict::Fraud, [AiReason::TooGood, AiReason::OddRequest]));

    expect($answer->reasons)->toBe([
        'unrelated_links' => 'Links fører et andet sted hen.',
        'too_good' => AiReason::TooGood->sentence(),
        'odd_request' => AiReason::OddRequest->sentence(),
    ])->and($answer->score)->toBe(1);
});

it('does not say the same thing twice', function () {
    $fixed = fixedResult(Verdict::Fraud, [
        'pressure_with_demand' => 'Mailen presser dig.',
        'brand_mismatch' => 'Afsenderen kalder sig PostNord.',
    ], 4);

    $answer = Combiner::combine($fixed, new AiOpinion(Verdict::Fraud, [
        AiReason::Impersonation, AiReason::AsksPayment, AiReason::Threat,
    ]));

    expect(array_keys($answer->reasons))->toBe(['pressure_with_demand', 'brand_mismatch']);
});

it('uses the sentence with the detail the model picked', function () {
    $answer = Combiner::combine(fixedResult(Verdict::NoSigns), new AiOpinion(
        Verdict::Fraud,
        [AiReason::Impersonation, AiReason::OddRequest],
        details: ['impersonation' => 'MitID', 'odd_request' => 'gift_cards'],
    ));

    expect($answer->reasons)->toBe([
        'impersonation' => 'Mailen giver sig ud for at komme fra MitID, men noget tyder på, at den ikke gør det.',
        'odd_request' => 'Mailen beder dig købe gavekort og sende koderne.',
    ]);
});

it('never gives more than four reasons', function () {
    $fixed = fixedResult(Verdict::Fraud, [
        'lookalike_letters' => 'a', 'sloppy_sender' => 'b', 'new_domain' => 'c',
    ], 4);

    $answer = Combiner::combine($fixed, new AiOpinion(Verdict::Fraud, [
        AiReason::TooGood, AiReason::OddRequest, AiReason::Threat,
    ]));

    expect(array_keys($answer->reasons))->toBe(['lookalike_letters', 'sloppy_sender', 'new_domain', 'too_good']);
});
