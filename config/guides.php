<?php

declare(strict_types=1);

/*
 * The mail programs we have a step-by-step guide for. The key is the last part of the
 * route name ("forward.gmail") and of the view ("forward/gmail.blade.php"). The overview
 * on /videresend is built from this list, in this order.
 *
 * 'sources' are the maker's own help pages the steps were written from, and 'checked_on'
 * is the day they were last read. Only what those pages say stands in a guide, see
 * docs/adr/0013 and docs/research. When a guide has been checked again, move its
 * 'checked_on' forward.
 */
return [

    'programs' => [
        'gmail' => [
            'slug' => 'gmail',
            'name' => 'Gmail',
            'title' => 'Sådan videresender du en mail i Gmail',
            'summary' => 'På computeren og i Gmail-appen på telefon og tablet.',
            'checked_on' => '2026-12-19',
            'sources' => [
                'https://support.google.com/mail/answer/15162918?hl=da',
            ],
        ],
        'outlook' => [
            'slug' => 'outlook',
            'name' => 'Outlook, Hotmail og Live',
            'title' => 'Sådan videresender du en mail i Outlook',
            'summary' => 'På computeren og i Outlook-appen. Også hvis du før brugte programmet Mail i Windows.',
            'checked_on' => '2026-12-19',
            'sources' => [
                'https://support.microsoft.com/da-dk/outlook/create-reply-to-or-forward-email-messages-in-outlook-com',
                'https://support.microsoft.com/da-dk/outlook/reply-to-or-forward-an-email-message',
                'https://support.microsoft.com/da-dk/outlook/how-do-i-act-on-individual-messages-within-a-thread-conversation',
                'https://support.microsoft.com/da-dk/outlook/outlook-for-windows-the-future-of-mail-calendar-and-people-on-windows-11',
            ],
        ],
        'iphone' => [
            'slug' => 'iphone',
            'name' => 'Mail på iPhone og iPad',
            'title' => 'Sådan videresender du en mail på iPhone og iPad',
            'summary' => 'Appen Mail på din iPhone eller iPad.',
            'checked_on' => '2026-12-19',
            'sources' => [
                'https://support.apple.com/da-dk/guide/iphone/iph3caef30a/ios',
                'https://support.apple.com/da-dk/guide/ipad/ipad45e27452/ipados',
            ],
        ],
        'mac' => [
            'slug' => 'mac',
            'name' => 'Mail på Mac',
            'title' => 'Sådan videresender du en mail på en Mac',
            'summary' => 'Programmet Mail på en Mac-computer.',
            'checked_on' => '2026-12-19',
            'sources' => [
                'https://support.apple.com/da-dk/guide/mail/mlhlp1010/mac',
            ],
        ],
    ],

];
