<?php

declare(strict_types=1);

namespace App\Reply;

/**
 * Mail programs turn anything that looks like a web or mail address into a clickable
 * link. Our answer quotes addresses from the suspicious mail, and it must never hand
 * the reader a working link to them.
 */
final class Defang
{
    private const ZERO_WIDTH_SPACE = "\u{200B}";

    public static function text(string $text): string
    {
        $text = (string) preg_replace('/https?:\/\//iu', '', $text);
        $text = (string) preg_replace('/(?<=[\p{L}\p{N}])\.(?=[\p{L}\p{N}])/u', self::ZERO_WIDTH_SPACE.'.', $text);

        return str_replace('@', '@'.self::ZERO_WIDTH_SPACE, $text);
    }
}
