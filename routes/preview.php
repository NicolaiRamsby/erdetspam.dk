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
        return new ReplyMail(Advice::unreadable((string) config('erdetspam.inbox_address')), null);
    }

    if ($outcome === 'daily-limit') {
        return new ReplyMail(Advice::dailyLimit((int) config('erdetspam.daily_limit_per_sender')), null);
    }

    $verdict = Verdict::tryFrom($outcome) ?? abort(404);

    $reasons = match ($verdict) {
        Verdict::Fraud => [
            'Afsenderen kalder sig PostNord, men adressen tilhører ikke PostNord.',
            'Mailen presser dig til at handle hurtigt og beder samtidig om penge eller oplysninger.',
        ],
        Verdict::Caution => [
            'Mailen presser dig til at handle hurtigt og beder samtidig om penge eller oplysninger.',
        ],
        default => [],
    };

    return new ReplyMail(
        Advice::forVerdict($verdict),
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

// Local only: the picture shown when a link to the site is shared. docs/design.md says how it becomes public/share.png.
Route::view('/preview/share-image', 'preview.share-image')->name('preview.share-image');

// Local only: the design guide. Colours, type, components and tone of voice in one place.
Route::get('/preview/design', function () {
    // Shared, not passed to the view: components read the error bag from shared data.
    View::share('errors', (new ViewErrorBag)->put('default', new MessageBag([
        'demo_text' => 'Indsæt mailens tekst, før du trykker på knappen.',
    ])));

    return view('preview.design');
})->name('preview.design');
