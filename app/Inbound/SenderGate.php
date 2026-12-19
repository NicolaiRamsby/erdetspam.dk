<?php

declare(strict_types=1);

namespace App\Inbound;

use App\Scoring\Domain;

/**
 * Decides whether we may answer the person who sent us a mail. Without this the
 * service could be used to send our reply to a third party through a forged sender,
 * or be pulled into a loop with another auto-responder.
 */
final class SenderGate
{
    public const ALLOWED = 'allowed';

    public const NO_ADDRESS = 'no_address';

    public const AUTOMATED = 'automated';

    public const UNAUTHENTICATED = 'unauthenticated';

    public function __construct(
        private readonly string $ownDomain,
        private readonly bool $requireAuthentication,
    ) {}

    public function check(InboundMail $mail): string
    {
        if ($mail->fromEmail === '') {
            return self::NO_ADDRESS;
        }

        if ($this->isAutomated($mail)) {
            return self::AUTOMATED;
        }

        if ($this->requireAuthentication && ! $this->isAuthenticated($mail)) {
            return self::UNAUTHENTICATED;
        }

        return self::ALLOWED;
    }

    private function isAutomated(InboundMail $mail): bool
    {
        $localPart = strstr($mail->fromEmail, '@', true);
        $autoSubmitted = mb_strtolower((string) $mail->header('Auto-Submitted'));

        return Domain::registrable(substr((string) strrchr($mail->fromEmail, '@'), 1)) === $this->ownDomain
            || preg_match('/^(mailer-daemon|postmaster|no-?reply|do-?not-?reply|bounces?)\b/i', (string) $localPart) === 1
            || ($autoSubmitted !== '' && $autoSubmitted !== 'no')
            || in_array(mb_strtolower((string) $mail->header('Precedence')), ['bulk', 'list', 'junk'], true)
            || $mail->header('List-Id') !== null
            || $mail->header('X-Autoreply') !== null;
    }

    /**
     * The visible From address must be backed by SPF or DKIM for the same domain.
     * Mailgun adds its verdicts as headers when the domain's spam filter is set to
     * "mark with MIME headers".
     */
    private function isAuthenticated(InboundMail $mail): bool
    {
        $fromDomain = Domain::registrable(substr((string) strrchr($mail->fromEmail, '@'), 1));

        if (strcasecmp((string) $mail->header('X-Mailgun-Spf'), 'Pass') === 0 && $mail->envelopeSender !== '') {
            $envelopeDomain = Domain::registrable(substr((string) strrchr($mail->envelopeSender, '@'), 1));

            if ($envelopeDomain === $fromDomain) {
                return true;
            }
        }

        if (strcasecmp((string) $mail->header('X-Mailgun-Dkim-Check-Result'), 'Pass') !== 0) {
            return false;
        }

        foreach ($mail->headerValues('Dkim-Signature') as $signature) {
            if (preg_match('/(?:^|;)\s*d=([^;\s]+)/i', $signature, $match) === 1
                && Domain::registrable($match[1]) === $fromDomain) {
                return true;
            }
        }

        return false;
    }
}
