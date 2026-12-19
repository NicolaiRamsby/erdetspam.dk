# Beskeder til Nicolai: svar, der ikke blev sendt, og gårsdagens tal

Status: Implementeret

Dato: 19/12-2026. Foreslået under bygningen og godkendt af Nicolai som opgave samme dag (punkt 5 under "Før adressen deles" i [arbejdslisten](../arbejdsliste.md)). Nicolai bad samme dag om også at kunne se, at tjenesten bliver brugt: en besked om dagen, hvis nogen har brugt den, med hvor mange mails der fik hvilket svar.

## Hvorfor

En borger, der har videresendt en mail, venter på et svar. Kommer det ikke, står borgeren alene med en mail, der måske er svindel. I dag opdager ingen det: det står kun i loggen på serveren, og den læser ingen af sig selv.

Der er samtidig noget at gøre ved det. En mail, vi tog imod, men ikke fik besvaret, ligger gemt i 12 timer. Bliver fejlen rettet inden da, kan svaret stadig sendes.

Det andet, ingen ser i dag, er det, der går godt. Hver vurdering gemmes i `Check` med sit udfald, men intet læser tallene, så ingen ved, om tjenesten bliver brugt.

## Sådan er det i dag

Kortlagt i koden 19/12-2026.

| Hvad går galt | Hvad sker der | Hvem opdager det |
|---|---|---|
| Svaret kan ikke sendes, eller vurderingen fejler | `ProcessInboundMail` prøver 3 gange med 60 sekunder imellem. Derefter ligger mailen krypteret blandt de fejlede job og slettes efter 12 timer (`routes/console.php`). | Ingen |
| Grænsen for hele tjenesten er nået (200 pr. time, 1.000 pr. døgn) | Mailen tages ikke imod og besvares aldrig. En advarsel i loggen, højst én i timen (`MailgunInboundController`). | Ingen |
| Det program, der tager mails fra køen, kører ikke | Mails bliver taget imod og ligger i køen, til programmet kører igen. | Ingen |

Når vi med vilje er tavse, er det ikke en fejl: en afsender, der ikke er bekræftet, et svar på vores egen mail, og en adresse eller et domæne over sin egen grænse ([ADR 0014](../adr/0014-graenser-ved-modtagelsen.md)).

## Forslag til beslutninger

Ingen af dem er godkendt endnu.

1. **Tre ting giver en besked.**

   | Hændelse | Hvornår |
   |---|---|
   | Et svar blev ikke sendt | Et job har fejlet alle sine forsøg. Gælder både svaret på en mail og beskeden om dagsgrænsen. |
   | Mails blev afvist | Grænsen for hele tjenesten var nået. |
   | Køen står stille | En mail har ventet i køen i mere end 15 minutter. |

   Det, vi med vilje ikke svarer på, giver ingen besked. Det gør det heller ikke, at sprogmodellen eller listen over usikre sider ikke svarer: dér får borgeren stadig sit svar ud fra de faste tegn.

2. **Beskeden er en mail til en adresse, der kun står i `.env`.** Ny indstilling `ERDETSPAM_ALERT_ADDRESS`. Adressen kommer aldrig i repoet, og er den tom, sendes der ingen beskeder. Mailen sendes gennem Mailgun som alt andet.

   Fravalgt i forslaget: Nightwatch ser fejl i koden, men hverken afviste mails eller en kø, der står stille, og det er en tjeneste mere at holde i gang. En besked på telefonen kræver en ny tjeneste og en ny nøgle.

3. **Højst én mail i timen.** Serveren ser efter én gang i timen og samler alt, der er sket siden sidst, i én mail. Er der intet sket, sendes der ingen mail. En fejl kl. 10.05 giver altså en besked kl. 11.00, og der er stadig 11 timer til at få svaret sendt.

   Fravalgt i forslaget: en besked med det samme ved hver fejl. Går Mailgun ned, fejler alle mails på én gang, og så bliver beskederne selv en strøm.

4. **Beskeden siger hvad der gik galt og hvor mange gange, aldrig hvem der skrev.** Den indeholder kun tal, tidsrum og fejlens type. Ingen afsender, intet emne, ingen tekst fra mailen og ikke selve fejlteksten, for en fejltekst fra Mailgun kan indeholde borgerens adresse.

   Udkast:

   Emne: "erdetspam.dk: 3 borgere har ikke fået svar"

   ```
   Siden kl. 10.00:

   3 mails blev taget imod, men svaret blev ikke sendt.
   Fejlens type: ConnectionException.
   Mailene ligger gemt til kl. 22.05. Ret fejlen, og kør
   "php artisan queue:retry all" på serveren, så får de svar.

   14 mails blev afvist, fordi grænsen for hele tjenesten var nået.

   Køen står stille. Den ældste mail har ventet i 42 minutter.
   ```

   Kun de afsnit, der er noget at sige om, kommer med. Mailen har samme udtryk som svaret til borgeren ([design.md](../design.md)) og siger det samme som ren tekst.

5. **Kan beskeden ikke sendes, prøver vi igen næste time.** Tallene nulstilles først, når mailen er sendt. Er det Mailgun, der er nede, kommer beskeden derfor, når Mailgun virker igen, og stadig inden de 12 timer er gået. Beskeden sendes direkte og ikke gennem køen, så den også kommer frem, når det er køen, der står stille.

6. **De 12 timer ændres ikke.** Et fejlet job slettes efter 12 timer, som `/privatliv` lover. Beskeden siger, hvornår mailene er væk.

7. **Én mail om dagen med gårsdagens tal, hvis nogen har brugt tjenesten.** Hver morgen kl. 7.00 dansk tid tæller serveren de mails, der fik svar dagen før, og sender én mail med antallet pr. svar. Fik ingen svar, sendes der ingen mail. Mailen går til samme adresse som beskederne om fejl (`ERDETSPAM_ALERT_ADDRESS`).

   Tallene kommer fra `Check`, som i forvejen gemmes uden indhold og uden afsender ([ADR 0005](../adr/0005-indsendte-mails-gemmes-ikke.md)). En mail tæller med, når borgeren fik et svar. De mails, vi med vilje ikke svarer på, tæller ikke.

   Udkast:

   Emne: "erdetspam.dk: 12 mails tjekket i går"

   ```
   Fredag 18. december fik 12 mails svar.

   Det ligner svindel: 5
   Vær forsigtig: 3
   Det ligner reklame: 2
   Ingen tegn på svindel: 1
   Vi kunne ikke finde mailen: 1

   I alt siden starten: 148.
   ```

   Linjerne er de fire svar og det femte, borgeren får, når vi ikke kan finde en videresendt mail i det, der blev sendt. Et svar, ingen fik, står der med 0.

   Fravalgt i forslaget: en besked, hver gang nogen bruger tjenesten. Den fortæller det samme som dagens tal, men bliver til en strøm, så snart tjenesten bliver brugt, og så bliver beskederne om fejl væk imellem dem.

   Den daglige mail træder i stedet for "Ugentlige tal" på arbejdslisten, som var samme idé med en uge imellem.

## Det ændrer sig ikke

- `/privatliv`: ingen af beskederne indeholder oplysninger om en borger, og der kommer ingen ny modtager. Tællerne er tal uden noget om afsenderen, og gårsdagens tal læses fra det, der i forvejen gemmes.
- Hvad borgeren får: ingen nye mails til borgere og ingen ændring i svarmailen.
- Ligger hele serveren ned, kommer der ingen besked herfra. Det hører til en overvågning uden for serveren og er ikke med her.

## Sådan bygges det

| Hvor | Hvad |
|---|---|
| `app/Alerts/MissedReplies.php` (ny) | Tæller i cachen: fejlede job pr. type af job og fejl, og afviste mails ved grænsen for hele tjenesten. Kun tal. |
| `app/Alerts/MissedReport.php` og `app/Alerts/QueueWait.php` (nye) | Det, der er sket siden sidste besked, og opslaget efter en mail, der har ventet for længe i køen. |
| `app/Providers/AppServiceProvider.php` | Lytter på, at et job har fejlet alle forsøg, og tæller det. Kun klassens navn gemmes, ikke fejlteksten. |
| `app/Http/Controllers/MailgunInboundController.php` | Tæller hver afvisning ved grænsen for hele tjenesten. |
| `app/Console/Commands/ReportMissedReplies.php` (ny) | Kører hver time: læser tællerne, ser efter om en mail har ventet over 15 minutter i køen, sender mailen, hvis der er noget, og nulstiller derefter. |
| `app/Mail/MissedRepliesMail.php` og en tekstvisning (nye) | Beskeden om fejl. |
| `app/Console/Commands/ReportDailyChecks.php` (ny) | Kører hver morgen kl. 7.00 dansk tid: tæller gårsdagens `Check` pr. udfald og alle siden starten, og sender mailen, hvis mindst én fik svar. |
| `app/Stats/DailyChecks.php` (ny) | Tæller gårsdagens `Check` pr. svar, regnet i dansk tid. |
| `app/Mail/DailyChecksMail.php` og en tekstvisning (nye) | Mailen med gårsdagens tal. |
| `app/Mail/OperatorMail.php` (ny) | Adressen og tidszonen, de to mails deler. |
| `routes/console.php` | De to kommandoer sættes til hver time og hver morgen. |
| `config/erdetspam.php`, `.env.example`, `phpunit.xml` | `ERDETSPAM_ALERT_ADDRESS`, tom som standard. |

Opslagene i køen og i `Check` skrives med Laravels forespørgsler og ikke som rå SQL, så de virker på både MySQL og SQLite. Serveren regner i UTC, så "i går" regnes ud i dansk tid og oversættes, før der tælles.

## Tests

- Et job, der fejler alle forsøg, tælles, og kommandoen sender én mail med antallet og fejlens type.
- Mailen indeholder hverken afsenderens adresse, emnet, teksten fra mailen eller fejlteksten, også når fejlteksten indeholder en adresse.
- En afvisning ved grænsen for hele tjenesten tælles. De andre afvisninger tælles ikke.
- En mail, der har ventet over 15 minutter i køen, giver afsnittet om, at køen står stille. En mail, der har ventet kortere, gør ikke.
- Er der intet sket, sendes der ingen mail.
- Fejler afsendelsen af beskeden, står tallene der stadig næste time.
- Uden `ERDETSPAM_ALERT_ADDRESS` sendes der ingen mail, hverken om fejl eller med gårsdagens tal.
- Gårsdagens tal: mailen viser antallet pr. svar og antallet siden starten, og et svar, ingen fik, står med 0.
- Gårsdagens tal: fik ingen svar i går, sendes der ingen mail.
- Gårsdagens tal: en mail besvaret kl. 23.30 dansk tid tæller med i den dag og ikke i den næste.

## Det skal Nicolai selv gøre

1. Lægge `ERDETSPAM_ALERT_ADDRESS` i `.env` i Forge med den adresse, beskederne skal til.
2. Se efter i Forge, at den faste opgave (`schedule:run` hvert minut) kører på sitet. Uden den kommer der hverken beskeder eller tal, og de fejlede job bliver heller ikke slettet.
