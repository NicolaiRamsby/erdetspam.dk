<?php

declare(strict_types=1);

namespace Tests\Support;

/**
 * Made-up mails in the shape each mail program gives a forward. Real mails never go
 * into this public repository.
 */
final class Forwards
{
    public const SCAM_BODY = <<<'TEXT'
        Kære kunde

        Din pakke kunne ikke leveres. Du skal betale et gebyr på 19 kr. inden for 24 timer, ellers bliver pakken sendt retur.

        Betal her: https://pakke-besked.example/betal
        TEXT;

    public static function gmail(string $body = self::SCAM_BODY): string
    {
        return <<<TEXT
            Hej, er den her ægte?

            ---------- Forwarded message ---------
            From: PostNord <levering@pakke-besked.example>
            Date: Thu, Dec 17, 2026 at 9:14 AM
            Subject: Din pakke venter på dig
            To: <anna@example.com>


            {$body}
            TEXT;
    }

    public static function outlookDanish(string $body = self::SCAM_BODY): string
    {
        return <<<TEXT
            Fra: PostNord <levering@pakke-besked.example>
            Sendt: 17. december 2026 09:14
            Til: Anna Jensen <anna@example.com>
            Emne: Din pakke venter på dig

            {$body}
            TEXT;
    }

    public static function appleMailDanish(string $body = self::SCAM_BODY): string
    {
        return <<<TEXT
            Start på videresendt besked:

            Fra: PostNord <levering@pakke-besked.example>
            Emne: Din pakke venter på dig
            Dato: 17. december 2026 kl. 09.14.22 CET
            Til: anna@example.com

            {$body}
            TEXT;
    }

    public static function appleMailSwedish(string $body = self::SCAM_BODY): string
    {
        return <<<TEXT
            Vidarebefordrat mejl:

            Från: PostNord <levering@pakke-besked.example>
            Ämne: Din pakke venter på dig
            Datum: 17 december 2026 09:14:22 CET
            Till: anna@example.com

            {$body}
            TEXT;
    }

    /** Thunderbird puts the subject before the sender and a tab after each label. */
    public static function thunderbirdGerman(string $body = self::SCAM_BODY): string
    {
        return <<<TEXT
            -------- Weitergeleitete Nachricht --------
            Betreff: \tDin pakke venter på dig
            Datum: \tThu, 17 Dec 2026 09:14:22 +0100
            Von: \tPostNord <levering@pakke-besked.example>
            An: \tanna@example.com
            Kopie (CC): \tBo Jensen <bo@example.com>


            {$body}
            TEXT;
    }

    /** Older Outlook leaves a single line about the sender and indents the mail. */
    public static function outlook2019Danish(string $body = self::SCAM_BODY): string
    {
        $indented = implode("\n", array_map(
            static fn (string $line): string => $line === '' ? '' : '    '.$line,
            explode("\n", $body),
        ));

        return "Er den ægte?\n\n\u{FEFF}D. 17/12/2026 09.14 skrev \"PostNord\" <levering@pakke-besked.example>:\n\n".$indented;
    }

    /** Yahoo Mail puts the separator and every header on one line. */
    public static function yahooDanish(string $body = self::SCAM_BODY): string
    {
        return '   ----- Videresendt meddelelse ----- Fra: PostNord <levering@pakke-besked.example>'
            .'Til: "anna@example.com" <anna@example.com>Sendt: torsdag den 17. december 2026 09.14.22 CET'
            ."Emne: Din pakke venter på dig\n ".$body;
    }

    public static function quoted(string $body = self::SCAM_BODY): string
    {
        $lines = array_map(
            static fn (string $line): string => '> '.$line,
            explode("\n", "From: PostNord <levering@pakke-besked.example>\nDate: 17 Dec 2026 09:14\nSubject: Din pakke venter på dig\nTo: anna@example.com\n\n".$body),
        );

        return "Begin forwarded message:\n\n".implode("\n", $lines);
    }
}
