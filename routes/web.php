<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home', ['inboxAddress' => config('erdetspam.inbox_address')])->name('home');

if (app()->isLocal()) {
    require __DIR__.'/preview.php';
}
