<?php

declare(strict_types=1);

namespace Tests\Support;

/**
 * The fields Mailgun posts for a forward() route, signed like Mailgun signs them.
 */
final class MailgunPost
{
    public const SIGNING_KEY = 'test-signing-key';

    /**
     * @param  array<string, mixed>  $overrides
     * @param  list<array{0: string, 1: string}>|null  $headers
     * @return array<string, mixed>
     */
    public static function fields(array $overrides = [], ?array $headers = null): array
    {
        $timestamp = (string) time();
        $token = bin2hex(random_bytes(25));

        return array_merge([
            'timestamp' => $timestamp,
            'token' => $token,
            'signature' => hash_hmac('sha256', $timestamp.$token, self::SIGNING_KEY),
            'recipient' => 'tjek@erdetspam.dk',
            'sender' => 'anna@example.com',
            'from' => 'Anna Jensen <anna@example.com>',
            'subject' => 'Fwd: Din pakke venter på dig',
            'body-plain' => Forwards::gmail(),
            'message-headers' => json_encode($headers ?? [
                ['Message-Id', '<abc123@mail.example.com>'],
                ['X-Mailgun-Spf', 'Pass'],
                ['X-Mailgun-Dkim-Check-Result', 'Pass'],
            ]),
        ], $overrides);
    }
}
