<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use App\Scoring\Signals\BrandMismatch;

/**
 * The only reasons the model may give. It picks keys from this list, and the citizen reads
 * our sentence for the key: text written by the model never reaches the answer, because a
 * mail could steer it into carrying a phone number or a request.
 *
 * A reason can carry one detail, also picked from a fixed list, so the sentence can say what
 * this mail does ("asks for your card number") and still be ours word for word.
 */
enum AiReason: string
{
    case Impersonation = 'impersonation';
    case AsksCredentials = 'asks_credentials';
    case AsksPayment = 'asks_payment';
    case TooGood = 'too_good';
    case Threat = 'threat';
    case OddRequest = 'odd_request';
    case Mismatch = 'mismatch';

    public const NO_DETAIL = 'none';

    // Names the model may point to without us knowing their domains. The fixed sign has its own list.
    private const OTHER_SENDERS = ['Digital Post', 'borger.dk', 'Politiet', 'GLS', 'DAO', 'Bring', 'Spotify'];

    /** One short sentence for a reader with no IT knowledge, with the detail in it when we have one. */
    public function sentence(?string $detail = null): string
    {
        return $this->details()[$detail ?? self::NO_DETAIL] ?? $this->general();
    }

    /**
     * The details the model may attach to this reason, each with the sentence the citizen reads.
     *
     * @return array<string, string>
     */
    public function details(): array
    {
        return match ($this) {
            self::Impersonation => array_reduce(
                [...BrandMismatch::names(), ...self::OTHER_SENDERS],
                static fn (array $sentences, string $name): array => $sentences + [
                    $name => "Mailen giver sig ud for at komme fra {$name}, men noget tyder på, at den ikke gør det.",
                ],
                [],
            ),
            self::AsksCredentials => [
                'password' => 'Mailen vil have dig til at oplyse din adgangskode.',
                'card_number' => 'Mailen vil have dig til at oplyse dit kortnummer.',
                'mitid' => 'Mailen vil have dig til at godkende noget med MitID.',
                'cpr_number' => 'Mailen vil have dig til at oplyse dit CPR-nummer.',
                'one_time_code' => 'Mailen vil have dig til at oplyse en kode, du får tilsendt.',
                'login_through_link' => 'Mailen vil have dig til at logge ind gennem et link i mailen.',
            ],
            self::AsksPayment => [
                'parcel_fee' => 'Mailen vil have dig til at betale et gebyr for en pakke.',
                'unknown_invoice' => 'Mailen vil have dig til at betale en regning, du ikke kender til.',
                'subscription_renewal' => 'Mailen vil have dig til at betale for at beholde et abonnement.',
                'fine_tax_or_customs' => 'Mailen vil have dig til at betale en bøde, en afgift eller told.',
                'fee_before_payout' => 'Mailen vil have dig til at betale et beløb, før du kan få penge udbetalt.',
                'money_for_someone' => 'Mailen beder dig lægge penge ud eller overføre penge for en anden.',
            ],
            self::TooGood => [
                'prize' => 'Mailen lover dig en præmie, du ikke har bedt om.',
                'refund' => 'Mailen lover dig penge tilbage, du ikke har bedt om.',
                'inheritance_or_large_sum' => 'Mailen lover dig en arv eller en stor sum penge fra en, du ikke kender.',
                'gift_or_gift_card' => 'Mailen lover dig en gave eller et gavekort, du ikke har bedt om.',
                'investment_profit' => 'Mailen lover dig en stor fortjeneste på en investering.',
            ],
            self::Threat => [
                'account_closed' => 'Mailen truer med, at din konto bliver lukket eller spærret, hvis du ikke gør noget nu.',
                'data_deleted' => 'Mailen truer med, at dine billeder, filer eller mails bliver slettet, hvis du ikke gør noget nu.',
                'fee_or_debt_collection' => 'Mailen truer med gebyr, inkasso eller en bøde, hvis du ikke gør noget nu.',
                'parcel_returned' => 'Mailen truer med, at en pakke bliver sendt tilbage, hvis du ikke gør noget nu.',
                'police_or_court' => 'Mailen truer med politi eller retssag, hvis du ikke gør noget nu.',
                'exposure' => 'Mailen truer med at afsløre noget om dig, hvis du ikke betaler.',
            ],
            self::OddRequest => [
                'gift_cards' => 'Mailen beder dig købe gavekort og sende koderne.',
                'secrecy' => 'Mailen beder dig holde det hemmeligt for andre.',
                'other_channel' => 'Mailen beder dig skrive videre på et andet nummer eller i en anden app.',
                'remote_access' => 'Mailen beder dig installere et program eller give en anden adgang til din computer.',
                'call_a_number' => 'Mailen beder dig ringe til et telefonnummer, der står i mailen.',
            ],
            self::Mismatch => [],
        };
    }

    /**
     * Every detail of every reason, plus "none": the one list the model's answer is held against.
     *
     * @return list<string>
     */
    public static function allDetails(): array
    {
        $details = [self::NO_DETAIL];

        foreach (self::cases() as $reason) {
            $details = [...$details, ...array_map(strval(...), array_keys($reason->details()))];
        }

        return array_values(array_unique($details));
    }

    private function general(): string
    {
        return match ($this) {
            self::Impersonation => 'Mailen giver sig ud for at komme fra et firma eller en myndighed, men noget tyder på, at den ikke gør det.',
            self::AsksCredentials => 'Mailen vil have dig til at logge ind eller oplyse kode, kortnummer eller MitID.',
            self::AsksPayment => 'Mailen vil have dig til at betale for noget, du ikke har bestilt eller kender til.',
            self::TooGood => 'Mailen lover penge, en præmie eller en gave, du ikke har bedt om.',
            self::Threat => 'Mailen truer med, at noget bliver lukket, slettet eller dyrere, hvis du ikke gør noget nu.',
            self::OddRequest => 'Mailen beder om noget usædvanligt, for eksempel gavekort, hemmeligholdelse eller at du skifter til en anden måde at skrive på.',
            self::Mismatch => 'Det, mailen siger, passer ikke med, hvem den kommer fra, eller hvor dens links fører hen.',
        };
    }

    /** What the key means, as the model is told. */
    public function meaning(): string
    {
        return match ($this) {
            self::Impersonation => 'the email poses as a company or an authority, and the sender address or the links show it is not them',
            self::AsksCredentials => 'the email wants the reader to log in or give a password, card number, one-time code or MitID approval',
            self::AsksPayment => 'the email wants payment for something the reader has not ordered or cannot know about',
            self::TooGood => 'the email promises money, a prize, a refund or a gift the reader has not asked for',
            self::Threat => 'the email threatens that something is closed, deleted, blocked or made more expensive unless the reader acts now',
            self::OddRequest => 'the email asks for something unusual, such as gift cards, secrecy or moving the conversation to another channel',
            self::Mismatch => 'what the email claims does not fit who it is from or where its links lead',
        };
    }

    /**
     * Fixed signs whose sentence already tells the reader the same thing.
     *
     * @return list<string>
     */
    public function saidBy(): array
    {
        return match ($this) {
            self::Impersonation => ['brand_mismatch'],
            self::AsksCredentials, self::AsksPayment, self::Threat => ['pressure_with_demand'],
            self::Mismatch => ['brand_mismatch', 'unrelated_links'],
            self::TooGood, self::OddRequest => [],
        };
    }
}
