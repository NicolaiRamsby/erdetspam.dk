<?php

declare(strict_types=1);

namespace App\Inbound;

/**
 * The words mail programs put in front of the sender, the subject and the other header
 * lines of a forwarded mail, in the languages they ship in. Lowercase. The lists follow
 * the examples collected in crisp-oss/email-forward-parser (MIT).
 */
final class ForwardLabels
{
    public const FROM = [
        'from', 'fra', 'från', 'von', 'de', 'od', 'lähettäjä', 'šalje', 'feladó', 'da', 'van',
        'expeditorul', 'отправитель', 'kimden', 'від кого', 'saatja', 'de la', 'gönderen', 'от',
        'від', 'mittente', 'nadawca', '送信元',
    ];

    public const SUBJECT = [
        'subject', 'emne', 'ämne', 'betreff', 'předmět', 'asunto', 'aihe', 'objet', 'predmet',
        'tárgy', 'oggetto', 'onderwerp', 'temat', 'assunto', 'subiectul', 'subiect', 'тема', 'konu',
        'sujet', 'naslov', '件名',
    ];

    private const RECIPIENT = [
        'to', 'til', 'till', 'an', 'komu', 'para', 'vastaanottaja', 'à', 'prima', 'címzett', 'a',
        'aan', 'do', 'destinatarul', 'кому', 'pre', 'kime', 'pour', 'adresat', 'către', '送信先',
        'cc', 'kopi', 'kopia', 'kopie', 'kopie (cc)', 'kopio', 'másolat', 'másolatot kap', 'dw',
        'копия', 'копія', 'bilgi', 'kópia', 'copie à',
        'reply-to', 'svar til', 'svara till', 'antwort an', 'antwoord aan', 'odgovori na',
        'odpověď na', 'vastaus', 'répondre à', 'válaszcím', 'rispondi a', 'odpowiedź-do',
        'responder a', 'răspuns către', 'ответ-кому', 'odpovedať-pre', 'yanıt adresi',
        'кому відповісти',
    ];

    private const DATE = [
        'date', 'dato', 'datum', 'sent', 'sendt', 'skickat', 'gesendet', 'envoyé', 'fecha',
        'päivämäärä', 'päiväys', 'dátum', 'data', 'dată', 'дата', 'tarih', 'enviado', 'lähetetty',
        'elküldve', 'inviato', 'verzonden', 'wysłano', 'trimis', 'отправлено', 'odoslané',
        'gönderilen', 'відправлено', '日付',
    ];

    /** @return list<string> */
    public static function all(): array
    {
        return [...self::FROM, ...self::SUBJECT, ...self::RECIPIENT, ...self::DATE];
    }

    public static function isFrom(string $label): bool
    {
        return in_array(mb_strtolower($label), self::FROM, true);
    }

    public static function isSubject(string $label): bool
    {
        return in_array(mb_strtolower($label), self::SUBJECT, true);
    }

    /**
     * The labels as alternatives for a regular expression.
     *
     * @param  list<string>  $labels
     */
    public static function alternation(array $labels, bool $capitalised = false): string
    {
        // Longest first, so "de la" is tried before "de".
        usort($labels, static fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));

        return implode('|', array_map(
            static fn (string $label): string => preg_quote(
                $capitalised ? mb_strtoupper(mb_substr($label, 0, 1)).mb_substr($label, 1) : $label,
                '/',
            ),
            $labels,
        ));
    }
}
