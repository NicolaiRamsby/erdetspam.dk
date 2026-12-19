<?php

use App\Mail\ReplyMail;
use App\Reply\Advice;
use App\Reply\Assessor;
use App\Scoring\Verdict;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

// Local only: shows each reply mail in the browser with made-up content, for working on wording and design.
Route::get('/preview/mail/{outcome}', function (string $outcome) {
    if ($outcome === 'unreadable') {
        return new ReplyMail(Advice::unreadable((string) config('erdetspam.inbox_address')), 'Hjælp mig', null);
    }

    $verdict = Verdict::tryFrom($outcome) ?? abort(404);

    $reasons = match ($verdict) {
        Verdict::Fraud => [
            'Afsenderen kalder sig "PostNord", men mailen kommer fra adressen levering@pakke-besked.example. Den adresse tilhører ikke PostNord.',
            'Mailen presser dig til at handle hurtigt (den skriver "inden for 24 timer") og beder samtidig om penge eller oplysninger (den skriver "betal"). Det gør svindlere, fordi du ikke skal nå at tænke dig om.',
        ],
        Verdict::Caution => [
            'Mailen presser dig til at handle hurtigt (den skriver "hurtigst muligt") og beder samtidig om penge eller oplysninger (den skriver "faktura"). Det gør svindlere, fordi du ikke skal nå at tænke dig om.',
        ],
        default => [],
    };

    return new ReplyMail(
        Advice::forVerdict($verdict),
        'Fwd: Din pakke venter på dig',
        null,
        $reasons,
        'Din pakke venter på dig',
        'PostNord (levering@pakke-besked.example)',
    );
})->name('preview.mail');

// Local only: paste a forwarded mail and see what we find in it and the answer we would send.
// Nothing is stored and no mail is sent.
Route::view('/preview/test', 'preview.test', ['input' => null, 'assessment' => null])->name('preview.test');

Route::post('/preview/test', function (Request $request, Assessor $assessor) {
    $input = $request->validate([
        'subject' => ['nullable', 'string', 'max:500'],
        'plain' => ['required', 'string', 'max:200000'],
        'html' => ['nullable', 'string', 'max:500000'],
    ], ['plain.required' => 'Indsæt mailens tekst, før du trykker på knappen.']);

    return view('preview.test', [
        'input' => $input,
        'assessment' => $assessor->assess($input['subject'] ?? '', $input['plain'], $input['html'] ?? null),
    ]);
});

// Local only: the design guide. Colours, type, components and tone of voice in one place.
Route::get('/preview/design', function () {
    // Shared, not passed to the view: components read the error bag from shared data.
    View::share('errors', (new ViewErrorBag)->put('default', new MessageBag([
        'demo_text' => 'Indsæt mailens tekst, før du trykker på knappen.',
    ])));

    return view('preview.design');
})->name('preview.design');
