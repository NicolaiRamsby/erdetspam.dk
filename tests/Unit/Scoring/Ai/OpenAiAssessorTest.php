<?php

use App\Scoring\Ai\AiReason;
use App\Scoring\Ai\OpenAiAssessor;
use App\Scoring\SuspectMail;
use App\Scoring\Verdict;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\Support\OpenAiResponses;

const SECRET_PHRASE = 'Overfør 4.500 kr. til konto hos Nordlys Bank';

beforeEach(function () {
    Http::preventStrayRequests();
    config(['erdetspam.ai.key' => 'test-key', 'erdetspam.ai.base_url' => 'https://ai.example/v1']);
});

function scamMail(): SuspectMail
{
    return SuspectMail::fromArray([
        'subject' => 'Din konto bliver lukket',
        'from_name' => 'Nordlys Bank',
        'from_email' => 'sikkerhed@nordlys-kunde.example',
        'links' => [['text' => 'Log ind her', 'host' => 'nordlys-kunde.example']],
        'text' => SECRET_PHRASE.'. Log ind her: https://nordlys-kunde.example/login?kunde=anna.jensen',
    ]);
}

it('asks the model and reads its opinion', function () {
    Http::fake(['ai.example/*' => Http::response(OpenAiResponses::opinion('fraud', ['asks_credentials' => 'password', 'threat']))]);

    $opinion = app(OpenAiAssessor::class)->assess(scamMail());

    expect($opinion?->verdict)->toBe(Verdict::Fraud)
        ->and($opinion->reasonLabels())->toBe(['asks_credentials:password', 'threat'])
        ->and($opinion->inputTokens)->toBe(900)
        ->and($opinion->outputTokens)->toBe(120);
});

it('sends the mail as data in a message of its own, with a fixed shape for the answer', function () {
    Http::fake(['ai.example/*' => Http::response(OpenAiResponses::opinion('fraud', ['threat']))]);

    app(OpenAiAssessor::class)->assess(scamMail());

    Http::assertSent(function (Request $request) {
        $mail = json_decode($request['input'], true);

        return $request->url() === 'https://ai.example/v1/responses'
            && $request->hasHeader('Authorization', 'Bearer test-key')
            && $request['model'] === 'gpt-5.5-2026-04-23'
            && $request['reasoning'] === ['effort' => 'low']
            && $request['store'] === false
            && $request['text']['format']['type'] === 'json_schema'
            && $request['text']['format']['strict'] === true
            && $request['text']['format']['schema']['properties']['verdict']['enum'] === ['fraud', 'caution', 'marketing', 'no_signs']
            && $request['text']['format']['schema']['additionalProperties'] === false
            && $request['text']['format']['schema']['properties']['reasons']['items']['required'] === ['reason', 'detail']
            && $request['text']['format']['schema']['properties']['reasons']['items']['additionalProperties'] === false
            && $request['text']['format']['schema']['properties']['reasons']['items']['properties']['detail']['enum'] === AiReason::allDetails()
            && str_contains($request['instructions'], 'details: password, card_number, mitid')
            && array_keys($mail) === ['subject', 'sender_name', 'sender_address', 'links', 'text']
            && ! str_contains($request['instructions'], 'Nordlys')
            && str_contains($mail['text'], '[link til nordlys-kunde.example]')
            && ! str_contains($request->body(), 'kunde=anna.jensen');
    });
});

it('has no opinion when the model cannot be used', function (mixed $response) {
    Http::fake(['ai.example/*' => $response]);

    expect(app(OpenAiAssessor::class)->assess(scamMail()))->toBeNull();
})->with([
    'a wrong key' => [fn () => Http::response(['error' => ['message' => 'Incorrect API key']], 401)],
    'a rejected request' => [fn () => Http::response(['error' => ['message' => 'Invalid schema']], 400)],
    'a refusal' => [fn () => Http::response(OpenAiResponses::refusal())],
    'an answer cut off by the ceiling' => [fn () => Http::response(OpenAiResponses::cutOff())],
    'text that is not json' => [fn () => Http::response(OpenAiResponses::text('Mailen er sikker.'))],
    'a verdict we do not have' => [fn () => Http::response(OpenAiResponses::opinion('safe'))],
    'a reason we do not have' => [fn () => Http::response(OpenAiResponses::opinion('fraud', ['ring_12345678']))],
    'a detail we do not have' => [fn () => Http::response(OpenAiResponses::opinion('fraud', ['impersonation' => 'Banken, ring 12345678']))],
    'something that is not an answer at all' => [fn () => Http::response('<html>Bad gateway</html>', 200)],
]);

it('tries once more when the model is down, and then gives up', function () {
    Http::fake(['ai.example/*' => Http::response(['error' => ['message' => 'Overloaded']], 503)]);

    expect(app(OpenAiAssessor::class)->assess(scamMail()))->toBeNull();
    Http::assertSentCount(2);
});

it('uses the answer from the second try', function () {
    Http::fake(['ai.example/*' => Http::sequence()
        ->push(['error' => ['message' => 'Overloaded']], 503)
        ->push(OpenAiResponses::opinion('caution', ['odd_request']))]);

    expect(app(OpenAiAssessor::class)->assess(scamMail())?->verdict)->toBe(Verdict::Caution);
    Http::assertSentCount(2);
});

it('does not try again when the request itself is wrong', function () {
    Http::fake(['ai.example/*' => Http::response(['error' => ['message' => 'Incorrect API key']], 401)]);

    app(OpenAiAssessor::class)->assess(scamMail());

    Http::assertSentCount(1);
});

it('has no opinion when the model does not answer in time', function () {
    Http::fake(['ai.example/*' => fn () => throw new ConnectionException('Operation timed out')]);

    expect(app(OpenAiAssessor::class)->assess(scamMail()))->toBeNull();
});

it('asks nobody without a key', function () {
    config(['erdetspam.ai.key' => '']);
    Http::fake();

    expect(app(OpenAiAssessor::class)->assess(scamMail()))->toBeNull();
    Http::assertNothingSent();
});

it('logs why there was no opinion without anything from the mail', function () {
    Log::spy();
    Http::fake(['ai.example/*' => Http::response(OpenAiResponses::text(SECRET_PHRASE))]);

    app(OpenAiAssessor::class)->assess(scamMail());

    Log::shouldHaveReceived('warning')->once()->with('AI assessment unavailable', ['cause' => 'schema']);
});
