<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\Domain;
use App\Scoring\SuspectMail;

/**
 * The display name claims a well-known brand, but the address belongs to someone else,
 * or a button borrows the brand's name and leads somewhere else.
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

    /** @return list<string> */
    public static function names(): array
    {
        return array_keys(self::BRANDS);
    }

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

        foreach (self::BRANDS as $brand => $rule) {
            if ($sender !== '' && preg_match($rule['pattern'], $name) === 1 && ! in_array($sender, $rule['domains'], true)) {
                return "Afsenderen kalder sig {$brand}, men adressen tilhører ikke {$brand}.";
            }
        }

        $elsewhere = $mail->unrelatedLinkDomains();

        foreach ($mail->links as $link) {
            $host = Domain::registrable($link['host']);

            if (! in_array($host, $elsewhere, true)) {
                continue;
            }

            foreach (self::BRANDS as $brand => $rule) {
                if (preg_match($rule['pattern'], mb_strtolower($link['text'])) === 1 && ! in_array($host, $rule['domains'], true)) {
                    return "En knap i mailen bruger navnet {$brand}, men fører ikke til {$brand}.";
                }
            }
        }

        return null;
    }
}
