<?php

use App\Alerts\MissedReport;
use App\Mail\ContactMail;
use App\Mail\DailyChecksMail;
use App\Mail\MissedRepliesMail;
use App\Mail\OperatorMail;
use App\Mail\ReplyMail;
use App\Reply\Advice;
use App\Reply\Assessor;
use App\Scoring\Signals\ListedSite;
use App\Scoring\UnsafeSites\LookupTrace;
use App\Scoring\Verdict;
use App\Stats\DailyChecks;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

// Local only: shows each reply mail in the browser with made-up content, for working on wording and design.
// Add ?listed=1 to see the answer when a linked site is on the list of unsafe sites.
Route::get('/preview/mail/{outcome}', function (Request $request, string $outcome) {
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

    $listed = $verdict === Verdict::Fraud && $request->boolean('listed');

    return new ReplyMail(
        Advice::forVerdict($verdict),
        null,
        $listed ? [ListedSite::SENTENCE, ...$reasons] : $reasons,
        'Din pakke venter på dig',
        'PostNord (levering@pakke-besked.example)',
        $listed ? ListedSite::SOURCE_NOTE : null,
    );
})->name('preview.mail');

// Local only: the mails to the operator, with made-up numbers and a made-up mail to the contact address.
Route::get('/preview/operator/{mail}', function (string $mail) {
    $now = CarbonImmutable::now();

    return match ($mail) {
        'missed' => new MissedRepliesMail(new MissedReport(
            replies: 3,
            refused: 14,
            errors: ['ConnectionException'],
            since: $now->subMinutes(55),
            firstFailure: $now->subMinutes(55),
            waitingMinutes: 42,
        )),
        'refused' => new MissedRepliesMail(new MissedReport(refused: 14, since: $now->subMinutes(20))),
        'daily' => new DailyChecksMail(DailyChecks::of(
            CarbonImmutable::now(OperatorMail::TIMEZONE)->subDay()->startOfDay(),
            ['fraud' => 5, 'caution' => 3, 'marketing' => 2, 'no_signs' => 1, 'unreadable' => 1],
            148,
        )),
        'contact' => new ContactMail(
            'anna.jensen@example.com',
            'Hvad gemmer I om mig?',
            "Hej\n\nJeg sendte en mail til jer i går og vil gerne vide, hvad I har gemt om mig.\n\nJeg læste om det på https://erdetspam.dk/privatliv, men blev ikke helt klog på det.\n\nVenlig hilsen\nAnna Jensen",
        ),
        default => abort(404),
    };
})->name('preview.operator');

// Local only: paste a forwarded mail and see what we find in it and the answer we would send.
// Nothing is stored and no mail is sent.
Route::view('/preview/test', 'preview.test', ['input' => null, 'assessment' => null, 'lookups' => []])->name('preview.test');

Route::post('/preview/test', function (Request $request, Assessor $assessor, LookupTrace $trace) {
    $input = $request->validate([
        'subject' => ['nullable', 'string', 'max:500'],
        'plain' => ['required', 'string', 'max:200000'],
        'html' => ['nullable', 'string', 'max:500000'],
    ], ['plain.required' => 'Indsæt mailens tekst, før du trykker på knappen.']);

    return view('preview.test', [
        'input' => $input,
        'assessment' => $assessor->assess($input['subject'] ?? '', $input['plain'], $input['html'] ?? null),
        'lookups' => $trace->answers(),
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
