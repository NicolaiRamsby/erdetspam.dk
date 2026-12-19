<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home', ['inboxAddress' => config('erdetspam.inbox_address')])->name('home');

Route::view('/privatliv', 'privacy', [
    'inboxAddress' => config('erdetspam.inbox_address'),
    'contactAddress' => config('erdetspam.contact_address'),
    'operator' => config('erdetspam.operator'),
])->name('privacy');

Route::get('/sitemap.xml', fn () => response()
    ->view('sitemap', ['pages' => config('seo.pages')])
    ->header('Content-Type', 'application/xml'))->name('sitemap');

if (app()->isLocal()) {
    // The preview pages have a form, so they keep the session the public pages do without.
    Route::middleware('stateful')->group(__DIR__.'/preview.php');
}
