<?php

declare(strict_types=1);

/*
 * The scam mails we have a page about. The key is the last part of the route name
 * ("scams.package") and of the view ("scams/package.blade.php"). The overview on
 * /svindelmails is built from this list, in this order.
 *
 * 'official' is where the sender they pretend to be warns about it themselves.
 * Only pages we have read are listed, see docs/research.
 */
return [

    'types' => [
        'package' => [
            'slug' => 'pakke',
            'title' => 'Falsk mail om en pakke',
            'summary' => 'Din pakke er sat i bero, eller du skal betale et lille beløb for at få den.',
            'official' => 'https://www.postnord.dk/kampagne/8-rad-til-sikker-onlinehandel',
        ],
        'tax' => [
            'slug' => 'skat',
            'title' => 'Falsk mail fra Skattestyrelsen',
            'summary' => 'Du har penge til gode i skat og skal trykke på et link for at få dem.',
            'official' => 'https://skat.dk/falskemails',
        ],
        'mitid' => [
            'slug' => 'mitid',
            'title' => 'Falsk mail om MitID',
            'summary' => 'Dit MitID skal fornyes, ellers bliver det spærret.',
            'official' => 'https://www.mitid.dk/sikkerhed/phishing/',
        ],
        'bill' => [
            'slug' => 'regning',
            'title' => 'Falsk mail om en regning eller et abonnement',
            'summary' => 'En betaling er gået galt, og du skal skrive dine kortoplysninger igen.',
            'official' => 'https://www.sikkerdigital.dk/borger/digital-svindel/falske-mails-beskeder-og-opkald',
        ],
        'bank' => [
            'slug' => 'bank',
            'title' => 'Falsk mail fra banken eller om dit betalingskort',
            'summary' => 'Du skal bekræfte dine oplysninger, eller du har fået penge retur.',
            'official' => 'https://www.sikkerdigital.dk/borger/digital-svindel/falske-mails-beskeder-og-opkald',
        ],
        'extortion' => [
            'slug' => 'afpresning',
            'title' => 'Mail, der truer med at dele billeder af dig',
            'summary' => 'Nogen påstår at have optagelser af dig og kræver penge.',
            'official' => 'https://www.sikkerdigital.dk/borger/digital-svindel/svindelmail-om-pornokiggeri',
        ],
    ],

];
