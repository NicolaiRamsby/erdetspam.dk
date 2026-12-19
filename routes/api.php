<?php

use App\Http\Controllers\MailgunInboundController;
use Illuminate\Support\Facades\Route;

// Stateless on purpose: no session and no CSRF token. The Mailgun signature is the authentication.
Route::post('/mailgun/inbound', MailgunInboundController::class)->name('mailgun.inbound');
