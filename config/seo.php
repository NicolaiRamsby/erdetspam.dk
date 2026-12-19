<?php

declare(strict_types=1);

return [

    // Route names of every page the public can open. The sitemap is built from this list,
    // and tests/Feature/SeoTest.php fails when a public page is missing from it.
    'pages' => [
        'home',
        'forward',
        'forward.gmail',
        'forward.outlook',
        'forward.iphone',
        'forward.mac',
        'scams',
        'scams.package',
        'scams.tax',
        'scams.mitid',
        'scams.bill',
        'scams.bank',
        'scams.extortion',
        'help',
        'questions',
        'privacy',
    ],

    // Shown when a link to the site is shared. Made from /preview/share-image, see docs/design.md.
    'share_image' => [
        'path' => 'share.png',
        'width' => 1200,
        'height' => 630,
        'alt' => 'erdetspam.dk: Er du i tvivl om en mail?',
    ],

];
