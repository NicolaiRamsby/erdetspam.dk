<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\SuspectMail;

/**
 * Urgency alone is normal in marketing ("final day"). It only counts when the mail
 * also asks for money, personal details or threatens the reader's account.
 */
final class PressureWithDemand implements Signal
{
    private const PRESSURE = [
        '/inden for (de næste )?\S+ (dage|timer|døgn)/u',
        '/tidsfrist|bortfalder|hurtigst muligt|handling påkrævet|advarsel|for at undgå|sidste (chance|påmindelse|varsel)|risikerer at|straks|omgående/u',
        '/within \d+ (days|hours)|action required|immediately|urgent|to avoid|final notice|did not go through|will be (suspended|closed|deleted|terminated)/u',
        '/keep your [\w ]{0,30}(active|running)/u',
    ];

    private const DEMAND = [
        '/\bbetal\w*|gebyr\w*|faktura\w*|skyldige beløb/u',
        '/udbetal\w*|tilbagebetaling\w*|refusion\w*|refund/u',
        '/bekræft\w*|(dine|din) (oplysninger|data|kortoplysninger)|opdater dine/u',
        '/payment method|card details|billing (information|details)|outstanding (balance|invoice)/u',
        '/verify your|confirm your (identity|account|details|information)/u',
        '/(lager|konto|postkasse|abonnement)\w*.{0,40}(fyldt|spærret|lukket|suspenderet)/u',
    ];

    public function key(): string
    {
        return 'pressure_with_demand';
    }

    public function weight(): int
    {
        return 2;
    }

    public function detect(SuspectMail $mail): ?string
    {
        $haystack = $mail->haystack();
        $pressure = $this->firstMatch(self::PRESSURE, $haystack);
        $demand = $this->firstMatch(self::DEMAND, $haystack);

        if ($pressure === null || $demand === null) {
            return null;
        }

        return "Mailen presser dig til at handle hurtigt (den skriver \"{$pressure}\") og beder samtidig om penge eller oplysninger (den skriver \"{$demand}\"). Det gør svindlere, fordi du ikke skal nå at tænke dig om.";
    }

    /** @param list<string> $patterns */
    private function firstMatch(array $patterns, string $haystack): ?string
    {
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $haystack, $match) === 1) {
                return $match[0];
            }
        }

        return null;
    }
}
