<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home', ['inboxAddress' => config('erdetspam.inbox_address')])->name('home');

Route::get('/sitemap.xml', fn () => response()
    ->view('sitemap', ['pages' => config('seo.pages')])
    ->header('Content-Type', 'application/xml'))->name('sitemap');

if (app()->isLocal()) {
    require __DIR__.'/preview.php';
}
