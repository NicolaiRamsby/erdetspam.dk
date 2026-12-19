<?php

declare(strict_types=1);

/*
 * Phone numbers and links to others who help. Every number stands here once, with the page
 * it was read on. /hjaelp and the scam pages read from this file, and so does the test.
 * When a number has been checked again on its source, move 'checked_on' forward.
 */
return [

    // The day every number below was last read on its source. Shown on /hjaelp.
    'checked_on' => '2026-12-19',

    'contacts' => [
        'card_dankort' => [
            'label' => 'Dankort og Visa/Dankort',
            'phone' => '44 89 29 29',
            'tel' => '+4544892929',
            'hours' => 'Åbent hele døgnet.',
            'source_name' => 'nets.eu',
            'source_url' => 'https://www.nets.eu/dk-da/kontakt/Pages/Kortspærring.aspx',
        ],
        'card_mastercard' => [
            'label' => 'Mastercard og Visa',
            'phone' => '44 89 27 50',
            'tel' => '+4544892750',
            'hours' => 'Åbent hele døgnet.',
            'source_name' => 'nets.eu',
            'source_url' => 'https://www.nets.eu/dk-da/kontakt/Pages/Kortspærring.aspx',
        ],
        'mitid_support' => [
            'label' => 'MitID Support',
            'phone' => '33 98 00 10',
            'tel' => '+4533980010',
            'hours' => 'Åbent hverdage 8 til 20 og weekender og helligdage 10 til 16.',
            'source_name' => 'mitid.dk',
            'source_url' => 'https://www.mitid.dk/hjaelp/mitid-support/',
        ],
        // The same number as the hotline: outside MitID Support's hours it only blocks a MitID.
        'mitid_block' => [
            'label' => 'Når MitID Support har lukket',
            'phone' => '33 37 00 37',
            'tel' => '+4533370037',
            'hours' => 'Så bliver dit MitID spærret.',
            'source_name' => 'mitid.dk',
            'source_url' => 'https://www.mitid.dk/hjaelp/mitid-support/',
        ],
        'cyberhotline' => [
            'label' => 'Cyberhotline for digital sikkerhed',
            'phone' => '33 37 00 37',
            'tel' => '+4533370037',
            'hours' => 'Åbent hverdage 8 til 20 og weekender og helligdage 10 til 16.',
            'source_name' => 'sikkerdigital.dk',
            'source_url' => 'https://www.sikkerdigital.dk/cyberhotline',
        ],
        'police' => [
            'label' => 'Politiet',
            'phone' => '114',
            'tel' => '114',
            'hours' => null,
            'source_name' => 'politi.dk',
            'source_url' => 'https://politi.dk/digital-kriminalitet/anmeld-oekonomisk-svindel-paa-nettet-og-digital-kriminalitet',
        ],
        'victim_support' => [
            'label' => 'Offerrådgivningen',
            'phone' => '116 006',
            'tel' => '116006',
            'hours' => 'Åbent hele døgnet.',
            'source_name' => 'offerraadgivning.dk',
            'source_url' => 'https://offerraadgivning.dk/',
        ],
    ],

    'links' => [
        'police_report' => 'https://politi.dk/digital-kriminalitet/anmeld-oekonomisk-svindel-paa-nettet-og-digital-kriminalitet',
        'aeldre_sagen_it' => 'https://www.aeldresagen.dk/viden-og-raadgivning/hverdagsliv/godt-i-gang-med-it/faa-hjaelp/it-hjaelp',
        'mit_digitale_selvforsvar' => 'https://taenk.dk/om-os/mit-digitale-selvforsvar',
    ],

];
