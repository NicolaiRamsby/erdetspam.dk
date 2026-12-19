<?php

declare(strict_types=1);

/*
 * The brand palette. The same hex values live as CSS tokens in resources/css/app.css
 * (tests/Unit/Design/PaletteTest.php keeps the two in step) and are used inline in the
 * reply mail, where a stylesheet cannot reach.
 */
return [
    // 'on' names the colour this one is normally paired with; the design guide shows that contrast.
    'colors' => [
        'page' => ['hex' => '#F3F8F5', 'name' => 'Dug', 'role' => 'Sidens baggrund. Lys, men ikke kridhvid, så den ikke blænder.', 'on' => 'ink'],
        'ink' => ['hex' => '#17332C', 'name' => 'Gran', 'role' => 'Al tekst.', 'on' => 'page'],
        'brand' => ['hex' => '#1E5B4F', 'name' => 'Mos', 'role' => 'Knapper, links og ikoner. Det, man kan trykke på.', 'on' => 'white'],
        'brand-deep' => ['hex' => '#164439', 'name' => 'Dyb mos', 'role' => 'Knappen, når musen er over den.', 'on' => 'white'],
        'brand-wash' => ['hex' => '#CFE7DD', 'name' => 'Salvie', 'role' => 'Rolig flade bag ikoner og gode råd.', 'on' => 'ink'],
        'line' => ['hex' => '#5F877A', 'name' => 'Siv', 'role' => 'Kanten om felter, man kan skrive i.', 'on' => 'white', 'text' => false],
        'line-soft' => ['hex' => '#C9DDD4', 'name' => 'Lys siv', 'role' => 'Den tynde kant om hvide kort.', 'on' => 'page', 'text' => false],
        'white' => ['hex' => '#FFFFFF', 'name' => 'Hvid', 'role' => 'Kort, felter og tekst på grønne knapper.', 'on' => 'ink'],
    ],

    /*
     * One tone per answer. Colour never stands alone: every tone has an icon and words.
     * "No signs" is deliberately not green, because green reads as "safe" and we never promise that.
     * 'glyph' stands in for the icon in the reply mail, which carries no images. All four are
     * plain Arial characters, so no mail program swaps them for an emoji.
     */
    'tones' => [
        'fraud' => ['token' => 'fraud', 'label' => 'Det ligner svindel', 'icon' => 'alert-octagon', 'glyph' => '×', 'ink' => '#8C1D18', 'wash' => '#FDECEA'],
        'caution' => ['token' => 'caution', 'label' => 'Vær forsigtig', 'icon' => 'alert-triangle', 'glyph' => '!', 'ink' => '#6B3F00', 'wash' => '#FFF1D6'],
        'marketing' => ['token' => 'marketing', 'label' => 'Det ligner reklame', 'icon' => 'speakerphone', 'glyph' => 'i', 'ink' => '#1D4770', 'wash' => '#E2ECF7'],
        'no_signs' => ['token' => 'nosigns', 'label' => 'Ingen tegn på svindel', 'icon' => 'search', 'glyph' => '–', 'ink' => '#3A4743', 'wash' => '#E6ECE9'],
    ],
];
