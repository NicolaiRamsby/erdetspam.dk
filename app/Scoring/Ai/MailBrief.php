<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use App\Scoring\SuspectMail;

/**
 * The part of a mail that leaves the server for the model: what the fixed signs also read,
 * and no more of it than an assessment needs. Never whole link addresses (they can carry
 * personal codes), and never the citizen's own address or note.
 */
final class MailBrief
{
    private const TEXT_LIMIT = 4000;

    private const LINK_LIMIT = 30;

    private const NUMBER_REMOVED = '[tal fjernet]';

    private const URL = '~\b(?:https?://|www\.)[^\s<>"\')\]]+~iu';

    /**
     * @return array{subject: string, sender_name: string, sender_address: string, links: list<array{text: string, host: string}>, text: string}
     */
    public static function of(SuspectMail $mail): array
    {
        $links = [];

        foreach ($mail->links as $link) {
            $entry = [
                'text' => self::clip(self::redact($link['text']), 80),
                'host' => self::clip(mb_strtolower($link['host']), 100),
            ];

            $links[$entry['text'].'|'.$entry['host']] = $entry;
        }

        return [
            'subject' => self::clip(self::redact($mail->subject), 200),
            'sender_name' => self::clip($mail->fromName, 100),
            'sender_address' => self::clip($mail->fromEmail, 150),
            'links' => array_slice(array_values($links), 0, self::LINK_LIMIT),
            'text' => self::clip(self::redact($mail->text), self::TEXT_LIMIT),
        ];
    }

    /**
     * A link is cut down to where it leads: the rest of the address can carry a code that
     * points at the citizen. Civil registration and card numbers say nothing about fraud, and
     * the name before the @ in an address in the text is often the citizen's own. The domain
     * stays: it is a sign.
     */
    private static function redact(string $text): string
    {
        $text = (string) preg_replace_callback(self::URL, static function (array $match): string {
            $address = str_starts_with(mb_strtolower($match[0]), 'www.') ? 'http://'.$match[0] : $match[0];
            $host = parse_url($address, PHP_URL_HOST);

            return is_string($host) && $host !== '' ? '[link til '.mb_strtolower($host).']' : '[link]';
        }, $text);
        $text = (string) preg_replace('/(?<!\d)\d{6}[- ]?\d{4}(?!\d)/u', self::NUMBER_REMOVED, $text);
        $text = (string) preg_replace('/(?<!\d)\d(?:[ -]?\d){12,18}(?!\d)/u', self::NUMBER_REMOVED, $text);

        return (string) preg_replace('/[\p{L}\p{N}._%+-]+@((?:[\p{L}\p{N}-]+\.)+\p{L}{2,})/u', '[adresse]@$1', $text);
    }

    private static function clip(string $text, int $limit): string
    {
        return mb_substr(trim($text), 0, $limit);
    }
}
