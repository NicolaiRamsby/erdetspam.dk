<?php

return [

    // The address citizens forward suspicious mails to. Shown on the front page.
    'inbox_address' => env('ERDETSPAM_INBOX_ADDRESS', 'tjek@erdetspam.dk'),

    // Where citizens write about their data. Shown on /privatliv.
    'contact_address' => env('ERDETSPAM_CONTACT_ADDRESS', 'kontakt@erdetspam.dk'),

    // The company that answers for the service (the data controller). Shown on /privatliv.
    'operator' => [
        'name' => 'Deveo ApS',
        'cvr' => '38994778',
    ],

    // Mail claiming to come from our own domain is never answered (loop protection).
    'domain' => env('ERDETSPAM_DOMAIN', 'erdetspam.dk'),

    // Only answer when SPF or DKIM backs the visible sender. Without it the service
    // could be used to send our reply to someone who never wrote to us.
    'require_sender_authentication' => (bool) env('ERDETSPAM_REQUIRE_SENDER_AUTH', true),

    // Answers per sender per day. Above this the mail is dropped without a reply.
    'daily_limit_per_sender' => (int) env('ERDETSPAM_DAILY_LIMIT_PER_SENDER', 20),

];
