<?php

use Illuminate\Support\Facades\Http;

it('refuses to send the private test mails anywhere outside a developer machine', function () {
    config(['erdetspam.ai.key' => 'test-key']);
    Http::fake();

    $this->artisan('erdetspam:ai-trial')->assertFailed();

    Http::assertNothingSent();
});
