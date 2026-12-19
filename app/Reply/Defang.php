<?php

declare(strict_types=1);

namespace App\Reply;

use Illuminate\Support\Str;

/**
 * Mail programs turn anything that looks like a web or mail address into a clickable
 * link. Our answer quotes addresses from the suspicious mail, and it must never hand
 * the reader a working link to them.
 */
final class Defang
{
    private const ZERO_WIDTH_SPACE = "\u{200B}";

    private const NUMBER_REMOVED = '(nummer fjernet)';

    /**
     * A line quoted from the suspicious mail, such as its subject. The scammer wrote it, and it
     * stands next to our advice to call the bank: a phone number in it would be read as ours.
     */
    public static function quote(string $text, int $limit): string
    {
        $text = (string) preg_replace('/[+(]{0,2}\p{Nd}(?:[\s.\-\/()]{0,2}\p{Nd}){5,}/u', self::NUMBER_REMOVED, $text);

        return self::text(Str::limit(trim($text), $limit, '…'));
    }

    public static function text(string $text): string
    {
        $text = (string) preg_replace('/https?:\/\//iu', '', $text);
        $text = (string) preg_replace('/(?<=[\p{L}\p{N}])\.(?=[\p{L}\p{N}])/u', self::ZERO_WIDTH_SPACE.'.', $text);

        return str_replace('@', '@'.self::ZERO_WIDTH_SPACE, $text);
    }
}
