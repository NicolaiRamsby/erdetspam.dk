# 0019: Beskeder om driften kommer som mail, samlet i timen og én gang om dagen

Dato: 19/12-2026. Besluttet af Nicolai. Bygger videre på [ADR 0005](0005-indsendte-mails-gemmes-ikke.md) og [ADR 0014](0014-graenser-ved-modtagelsen.md).

## Kontekst

Et job, der har fejlet alle forsøg, slettes efter 12 timer, og når grænsen for hele tjenesten er nået, stod det kun i loggen. Ingen læser loggen af sig selv, så en borger kunne stå uden svar, uden at nogen opdagede det. Der var heller intet, der viste, om tjenesten bliver brugt.

Alternativerne var Nightwatch, en besked på telefonen og en mail. For hvor ofte: en besked ved hver hændelse eller en samlet. For brugen: en besked hver gang nogen bruger tjenesten, en mail om dagen eller en om ugen. Specen står i [specs/2026-12-19-besked-naar-svar-ikke-blev-sendt.md](../specs/2026-12-19-besked-naar-svar-ikke-blev-sendt.md).

## Beslutning

- Den, der driver tjenesten, får besked som mail til en adresse, der kun står i `.env`. Er den tom, sendes der ingen beskeder.
- Tre ting giver en besked: et job, der har fejlet alle forsøg, mails afvist ved grænsen for hele tjenesten, og en mail, der har ventet i køen i mere end 15 minutter.
- Højst én mail i timen med alt, der er sket siden sidst. Er der intet sket, sendes der ingen.
- Beskeden indeholder kun tal, tidsrum og fejlens type. Aldrig afsender, emne, tekst fra mailen eller selve fejlteksten.
- Beskeden sendes direkte og ikke gennem køen. Tallene nulstilles først, når den er sendt.
- Hver morgen kl. 7.00 dansk tid kommer én mail med, hvor mange mails der fik hvilket svar dagen før. Fik ingen svar, sendes der ingen.

## Hvorfor

- Mail sendes i forvejen, så der kommer ingen ny tjeneste, ingen ny nøgle og ingen ny modtager af oplysninger. Nightwatch ser fejl i koden, men hverken afviste mails eller en kø, der står stille.
- Går mailudbyderen ned, fejler alle mails på én gang. En besked pr. fejl bliver selv en strøm, og en fejl kl. 10.05 giver med én mail i timen stadig 11 timer til at få svaret sendt.
- En fejltekst fra mailudbyderen kan indeholde borgerens adresse. Klassens navn siger, hvad der gik galt, uden at sige hvem det gik ud over.
- Det kan være køen, der står stille, og så kommer en besked i køen aldrig frem.
- En besked ved hver brug fortæller det samme som dagens tal, men drukner beskederne om fejl, så snart tjenesten bliver brugt. En uge er for længe at vente på at se, om nogen bruger den.

## Konsekvenser

- Ligger hele serveren ned, eller kører planlæggeren ikke, kommer der ingen besked. Det kræver en overvågning uden for serveren.
- Er det mailudbyderen, der er nede, kommer beskeden først, når den virker igen.
- Der kan gå op til en time, før en fejl giver en besked.
- Tællerne ligger i cachen. Tømmes den, er tallene væk, men de fejlede job ligger stadig i 12 timer.
- `/privatliv` er uændret: beskederne indeholder intet om en borger, og gårsdagens tal læses fra det, der i forvejen gemmes.
