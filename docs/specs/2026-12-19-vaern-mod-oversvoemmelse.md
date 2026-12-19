# Værn mod oversvømmelse med mails

Status: Implementeret

Dato: 19/12-2026. Ønsket af Nicolai samme dag: ingen skal kunne spamme os med mails fra den samme adresse eller det samme domæne.

## Hvorfor

Hver mail, vi svarer på, koster et svar hos Mailgun og en plads i køen. Før var der én grænse: 20 mails pr. afsenderadresse pr. døgn. Den gjaldt først inde i jobbet, så hver mail blev taget imod, krypteret og lagt i køen, før vi opdagede, at vi ikke ville svare på den. Der var ingen grænse for et domæne med mange adresser og ingen for tjenesten som helhed. Den, der ejede et domæne, kunne altså lave tusind adresser og få tusind gange tyve svar om dagen.

## Sådan var det før

Kortlagt i koden 19/12-2026, før værnet blev bygget.

| Trin | Hvor | Hvad der sker |
|---|---|---|
| 1 | `MailgunInboundController` | Underskriften kontrolleres, og en mail, vi har fået før, tages ikke imod igen. Alt andet lægges i køen. |
| 2 | `ProcessInboundMail` | `SenderGate` afgør, om afsenderen er bekræftet af SPF eller DKIM. Ellers intet svar. |
| 3 | `ProcessInboundMail` | Dagsgrænsen på 20 pr. adresse. Ellers intet svar og ingen besked. |
| 4 | `ProcessInboundMail` | Mailen vurderes og besvares. |

## Beslutninger

Nicolai godkendte alle seks 19/12-2026. Begrundelsen står i [ADR 0014](../adr/0014-graenser-ved-modtagelsen.md).

1. **Afsenderen kontrolleres, allerede når Mailgun afleverer mailen.** `SenderGate` og alle grænser flyttes fra jobbet til modtagelsen. En mail, vi ikke vil svare på, bliver aldrig lagt i køen og aldrig gemt. Vi svarer Mailgun 200 hver gang, så Mailgun ikke prøver igen. Kontrollen læser kun mailens hoveder og henter intet udefra, så modtagelsen er stadig hurtig.

   Fordi afsenderen bekræftes før tællingen, kan en forfalsket afsender ikke bruge en andens grænse op.

2. **Tre grænser, kontrolleret i denne rækkefølge:**

   | Grænse | Tal | Gælder |
   |---|---|---|
   | Pr. adresse | 20 pr. døgn (som i dag) | Alle |
   | Pr. domæne | 60 pr. døgn | Alle domæner undtagen de store mailudbydere |
   | Hele tjenesten | 200 pr. time og 1.000 pr. døgn | Alle |

   En mail tæller kun med, hvis den slipper igennem alle tre. Alle tal kan ændres i `.env`.

3. **De store mailudbydere har ingen domænegrænse.** gmail.com, hotmail.com, yousee.dk og de andre steder, hvor mange borgere deler domæne, står på en liste i `config/erdetspam.php`. For dem gælder grænsen pr. adresse og grænsen for hele tjenesten. En udbyder, der mangler på listen, får grænsen på 60 pr. døgn, til den er skrevet ind.

4. **Den, der rammer sin egen grænse, får én besked.** Første gang en adresse går over de 20 på et døgn, sender vi én kort mail. Derefter er vi tavse resten af døgnet. Der sendes ingen besked ved domænegrænsen og grænsen for hele tjenesten, for dér ville beskeden selv blive en strøm af mails.

   Udkast til beskeden, i samme form som svarmailen ([ADR 0008](../adr/0008-svarmailens-form.md)):

   Emne: "Svar fra erdetspam.dk: Vi svarer igen i morgen"

   "Vi har tjekket 20 mails for dig i dag. Send mailen én gang til i morgen, så får du svar. Indtil da: tryk ikke på links i mailen, og svar ikke på den."

5. **Vi tæller på koder, ikke på adresser.** Domænet tælles på samme måde som adressen: en kode, der ikke kan regnes tilbage, og som er væk efter et døgn. Hele tjenesten tælles med et tal uden noget om afsenderen. `/privatliv` dækker både adressen og det, der står efter @.

6. **Når grænsen for hele tjenesten er nået, tager vi ikke imod flere mails, før timen eller døgnet er gået.** Mailen bliver ikke gemt og ikke besvaret senere. Det skrives i loggen som en advarsel, højst én gang i timen.

## Sådan er det bygget

| Hvor | Hvad |
|---|---|
| `app/Inbound/FloodGuard.php` | De tre tællere og de to "kun én gang"-mærker (besked pr. adresse pr. døgn, advarsel i loggen pr. time). |
| `app/Http/Controllers/MailgunInboundController.php` | Kalder `SenderGate` og derefter `FloodGuard`, før mailen lægges i køen. Svarer 200 ved afvisning og skriver kun årsagen i loggen, aldrig hvem. |
| `app/Jobs/ProcessInboundMail.php` | Vurderer og svarer. Ingen kontrol af afsender eller grænser. |
| `app/Jobs/SendDailyLimitNotice.php` + `Advice::dailyLimit()` | Beskeden ved adressegrænsen, i svarmailens skabelon og gennem køen. Kan ses lokalt på `/preview/mail/daily-limit`. |
| `config/erdetspam.php` | Tallene og listen over mailudbydere uden domænegrænse. |

Beskeden afviger to steder fra udkastet i punkt 4: emnet begynder med "Vores svar:" som vores andre mails, og teksten står som en linje og to trin. Begge valg står i [decisions.md](../decisions.md) under "Valgt under bygningen".

## Det, der skulle bygges

1. En klasse, der holder de tre tællere og svarer på, om en mail må komme ind. Tællerne ligger i cachen som i dag.
2. `MailgunInboundController` kalder `SenderGate` og tællerne, før mailen lægges i køen. `ProcessInboundMail` vurderer og svarer kun.
3. Listen over store mailudbydere og de nye tal i `config/erdetspam.php` og `.env.example`.
4. Beskeden fra punkt 4 som en mail i samme skabelon som svarmailen, sendt gennem køen.
5. Teksten på `/privatliv` og tabellen i [specen for privatlivsteksten](2026-12-19-privatlivstekst.md) følger med.
6. En ADR om, at grænserne står ved modtagelsen, og at kun adressegrænsen giver en besked.

## Tests

- En mail fra en ubekræftet afsender lægges ikke i køen, og Mailgun får 200.
- Mail nummer 21 fra samme adresse lægges ikke i køen, og der sendes præcis én besked, også ved mail nummer 22.
- Mail nummer 61 fra et domæne med mange adresser lægges ikke i køen. Fra gmail.com gør den.
- Når grænsen for hele tjenesten er nået, lægges intet i køen, og advarslen skrives én gang.
- En mail, der bliver afvist af én grænse, tæller ikke med i de andre.
- Cachen indeholder hverken en adresse eller et domænenavn fra tællerne.

## Ikke med

- Besked til Nicolai, når grænsen for hele tjenesten er nået. Det står kun i loggen.
- Regler i Cloudflare eller hos Mailgun. Værnet ligger i vores egen kode.
- Et mildere afsenderværn for udbydere uden SPF og DKIM. Det står som åbent punkt i [decisions.md](../decisions.md).
