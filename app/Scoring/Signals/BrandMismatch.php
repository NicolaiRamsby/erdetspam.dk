<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\SuspectMail;

/**
 * The display name claims a well-known brand, but the address belongs to someone else.
 * The domain lists are not yet verified brand by brand: a missing genuine domain
 * would accuse a real mail, so verify before adding or trusting an entry.
 */
final class BrandMismatch implements Signal
{
    /** @var array<string, array{pattern: string, domains: list<string>}> */
    private const BRANDS = [
        'PostNord' => ['pattern' => '/\bpost ?nord/u', 'domains' => ['postnord.dk', 'postnord.com', 'postnord.se', 'postnord.no']],
        'Skattestyrelsen' => ['pattern' => '/\bskat/u', 'domains' => ['skat.dk', 'sktst.dk', 'skatteforvaltningen.dk']],
        'MitID' => ['pattern' => '/\bmit ?id\b/u', 'domains' => ['mitid.dk']],
        'e-Boks' => ['pattern' => '/\be-?boks\b/u', 'domains' => ['e-boks.dk', 'e-boks.com']],
        'Nets' => ['pattern' => '/\bnets\b/u', 'domains' => ['nets.eu']],
        'MobilePay' => ['pattern' => '/\bmobilepay\b/u', 'domains' => ['mobilepay.dk']],
        'Danske Bank' => ['pattern' => '/\bdanske bank\b/u', 'domains' => ['danskebank.dk', 'danskebank.com']],
        'Nordea' => ['pattern' => '/\bnordea\b/u', 'domains' => ['nordea.dk', 'nordea.com']],
        'DHL' => ['pattern' => '/\bdhl\b/u', 'domains' => ['dhl.com', 'dhl.dk']],
        'Netflix' => ['pattern' => '/\bnetflix\b/u', 'domains' => ['netflix.com']],
        'PayPal' => ['pattern' => '/\bpaypal\b/u', 'domains' => ['paypal.com', 'paypal.dk']],
        'Microsoft' => ['pattern' => '/\bmicrosoft\b/u', 'domains' => ['microsoft.com']],
        'Apple' => ['pattern' => '/\bapple\b/u', 'domains' => ['apple.com']],
    ];

    public function key(): string
    {
        return 'brand_mismatch';
    }

    public function weight(): int
    {
        return 2;
    }

    public function detect(SuspectMail $mail): ?string
    {
        $name = mb_strtolower($mail->fromName);
        $sender = $mail->senderDomain();

        if ($sender === '') {
            return null;
        }

        foreach (self::BRANDS as $brand => $rule) {
            if (preg_match($rule['pattern'], $name) === 1 && ! in_array($sender, $rule['domains'], true)) {
                return "Afsenderen kalder sig \"{$mail->fromName}\", men mailen kommer fra adressen {$mail->fromEmail}. Den adresse tilhører ikke {$brand}.";
            }
        }

        return null;
    }
}
