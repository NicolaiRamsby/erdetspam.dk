<?php

declare(strict_types=1);

namespace App\Inbound;

/**
 * Mailgun signs every webhook with HMAC-SHA256 over timestamp + token, using the
 * account's webhook signing key (not the API key).
 */
final class MailgunSignature
{
    // Mailgun keeps retrying a failed delivery for about 8 hours.
    private const MAX_AGE_SECONDS = 86400;

    public function __construct(private readonly string $signingKey) {}

    public function isConfigured(): bool
    {
        return $this->signingKey !== '';
    }

    public function isValid(string $timestamp, string $token, string $signature): bool
    {
        if (! $this->isConfigured() || $token === '' || ! ctype_digit($timestamp)) {
            return false;
        }

        if (abs(time() - (int) $timestamp) > self::MAX_AGE_SECONDS) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $timestamp.$token, $this->signingKey), $signature);
    }
}
