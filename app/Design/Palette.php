<?php

declare(strict_types=1);

namespace App\Design;

/**
 * Reads the brand colours from config/design.php. The reply mail needs them as hex values,
 * because mail programs ignore stylesheets.
 */
final class Palette
{
    public static function hex(string $token): string
    {
        return (string) config("design.colors.$token.hex");
    }

    /**
     * @return array{ink: string, wash: string, label: string, icon: string, glyph: string}
     */
    public static function tone(string $outcome): array
    {
        return config("design.tones.$outcome");
    }
}
