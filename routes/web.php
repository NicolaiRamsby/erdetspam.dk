<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home', ['inboxAddress' => config('erdetspam.inbox_address')])->name('home');

Route::view('/privatliv', 'privacy', [
    'inboxAddress' => config('erdetspam.inbox_address'),
    'contactAddress' => config('erdetspam.contact_address'),
    'operator' => config('erdetspam.operator'),
])->name('privacy');

Route::view('/svindelmails', 'scams.index', ['types' => config('scams.types')])->name('scams');

foreach (config('scams.types') as $name => $type) {
    Route::view('/svindelmails/'.$type['slug'], 'scams.'.$name)->name('scams.'.$name);
}

Route::view('/videresend', 'forward.index', [
    'inboxAddress' => config('erdetspam.inbox_address'),
    'programs' => config('guides.programs'),
])->name('forward');

foreach (config('guides.programs') as $name => $program) {
    Route::view('/videresend/'.$program['slug'], 'forward.'.$name)->name('forward.'.$name);
}

Route::view('/hjaelp', 'help', ['checkedOn' => config('help.checked_on'), 'links' => config('help.links')])->name('help');

Route::view('/spoergsmaal', 'questions', [
    'inboxAddress' => config('erdetspam.inbox_address'),
    'contactAddress' => config('erdetspam.contact_address'),
    'operator' => config('erdetspam.operator'),
])->name('questions');

Route::get('/sitemap.xml', fn () => response()
    ->view('sitemap', ['pages' => config('seo.pages')])
    ->header('Content-Type', 'application/xml'))->name('sitemap');

if (app()->isLocal()) {
    // The preview pages have a form, so they keep the session the public pages do without.
    Route::middleware('stateful')->group(__DIR__.'/preview.php');
}
