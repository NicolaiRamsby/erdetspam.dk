# Vejledninger pr. mailprogram

Status: Implementeret

Dato: 19/12-2026. Dækker opgaven "Vejledninger pr. mailprogram" fra [arbejdslisten](../arbejdsliste.md). Kilderne står i [researchen](../research/2026-12-19-videresend-pr-mailprogram.md).

## Hvorfor

Hele tjenesten står og falder med, at læseren kan videresende en mail. I dag står der kun "Tryk på Videresend" på forsiden, og knappen ser forskellig ud fra program til program: i Gmail står den nederst i mailen, på en iPhone ligger den bag en pil, og i Outlook-appen ligger den bag tre prikker. Den, der ikke finder knappen, kommer aldrig i gang. Siderne skal også kunne findes af dem, der søger på, hvordan man videresender en mail på deres telefon eller i deres program.

## Beslutninger

Nicolai godkendte alle fem 19/12-2026.

1. **Fire vejledninger i første omgang:** Gmail, Outlook (også Hotmail og Live), Mail på iPhone og iPad, og Mail på Mac. Det er de programmer, hvor producenten selv har en dansk vejledning, vi kan skrive ud fra. YouSee Webmail, Norlys' webmail, Jubii og Samsung Email har ingen, og dem kan vi kun skrive om ved at se programmet selv. De kommer til, når vi har set dem. Indtil da dækkes de af et afsnit til alle andre programmer.
2. **En oversigt og en side pr. program:**
   - `/videresend`: oversigt med adressen, et link pr. program og de almindelige trin til alle andre programmer.
   - `/videresend/gmail`, `/videresend/outlook`, `/videresend/iphone`, `/videresend/mac`.

   Samme opbygning som `/svindelmails`. Læseren vælger sit program og ser kun sine egne trin, og hver side kan findes for sig.
3. **Tekst alene, ingen skærmbilleder.** Knapperne beskrives med ord: hvad der står på dem, hvor de sidder, og hvordan de ser ud. Skærmbilleder skal tages i hvert program på hver enhed, på dansk, og tages om, hver gang et program skifter udseende. Et forældet billede skader mere end ingen billeder.
4. **Vi skriver kun det, producenten selv skriver.** Hvad en knap hedder, og hvor den sidder, står kun på siden, hvis det er læst på producentens egen hjælpeside eller set i programmet. Hver side har sin kilde og en kontroldato i koden, og siden viser datoen, som på `/hjaelp`. Kontrollen gentages hvert år i oktober, når Apple har udsendt årets nye udgave til iPhone og iPad.
5. **På iPhone og iPad beder vi læseren vælge "Inkluder ikke"**, når telefonen spørger, om mailens filer skal med. Vi læser kun teksten, og vi vil have så lidt som muligt ([ADR 0005](../adr/0005-indsendte-mails-gemmes-ikke.md)).

## Regler for teksten

- Alt skrives for en læser uden fagord. "Mailprogram" og "app" bruges, "klient", "browser" og "webmail" gør ikke. Gmail på computeren hedder "På computeren".
- Ét trin gør én ting. Højst seks trin pr. vejledning.
- Hver vejledning begynder med "Åbn mailen, du er i tvivl om. Tryk ikke på noget i den." og slutter med, at svaret kommer på mail.
- Adressen står på hver side med knappen "Kopiér adressen", så den kan sættes ind uden at blive skrevet af.
- Vi skriver "tryk" om telefon og tablet og "klik" om computer.
- Vi viser altid den almindelige videresendelse. "Videresend som vedhæftet fil" nævnes ikke. I Outlook skriver vi "Videresend én mail ad gangen", fordi flere mails på én gang bliver sendt som filer.
- Vi skriver ikke, hvad tjenesten ikke kan.
- Kun det, researchen har mærket "Ja" eller "Én gang", må stå på en side. Det, der er mærket "Nej", skal ses i programmet først.

## Siden `/videresend`

Titel: "Sådan videresender du en mail"

Indledning: "Du sender mailen videre til os, og så får du svar på mail. Vælg det mailprogram, du bruger."

Derefter adressen med "Kopiér adressen", og fire links:

| Link | Linje under linket |
|---|---|
| Gmail | På computeren og i Gmail-appen på telefon og tablet. |
| Outlook, Hotmail og Live | På computeren og i Outlook-appen. |
| Mail på iPhone og iPad | Appen Mail på din iPhone eller iPad. |
| Mail på Mac | Programmet Mail på en Mac-computer. |

Til sidst afsnittet "Bruger du et andet program?":

1. Åbn mailen, du er i tvivl om. Tryk ikke på noget i den.
2. Find "Videresend". Nogle steder er det en pil, der peger mod højre. Andre steder skal du først trykke på tre prikker.
3. Skriv tjek@erdetspam.dk som modtager, og tryk på "Send".

## Siderne pr. program

Hver side har en overskrift, adressen, og et afsnit med nummererede trin for hver enhed. Det, der står i kantet parentes, er ikke læst hos producenten. Siderne er bygget uden de oplysninger.

### `/videresend/gmail`: "Sådan videresender du en mail i Gmail"

På computeren:

1. Åbn mailen, du er i tvivl om. Klik ikke på noget i den.
2. Klik på "Videresend". Knappen står nederst i mailen.
3. Skriv tjek@erdetspam.dk som modtager.
4. Klik på "Send".

På telefon og tablet, i Gmail-appen: de samme fire trin med "tryk".

Under begge: "Kan du ikke se 'Videresend'? Tryk på de tre prikker øverst i mailen, og vælg 'Videresend'."

### `/videresend/iphone`: "Sådan videresender du en mail på iPhone og iPad"

På iPhone:

1. Åbn mailen, du er i tvivl om. Tryk ikke på noget i den.
2. Tryk på pilen, der peger mod venstre. [Hvor pilen sidder på skærmen.]
3. Tryk på "Videresend".
4. Spørger telefonen, om mailens filer skal med, så tryk på "Inkluder ikke".
5. Skriv tjek@erdetspam.dk som modtager.
6. Tryk på den blå pil for at sende.

På iPad: som på iPhone, men trin 2 og 3 er ét trin: "Tryk på pilen, der peger mod højre." [Om der står "Videresend" eller "Frem" ved pilen. Apples håndbog bruger begge ord.]

### `/videresend/mac`: "Sådan videresender du en mail på en Mac"

1. Klik på mailen, du er i tvivl om. Klik ikke på noget inde i den.
2. Før musen op over den øverste del af mailen. Så kommer der knapper frem.
3. Klik på pilen, der peger mod højre. Den hedder "Videresend".
4. Skriv tjek@erdetspam.dk som modtager.
5. Klik på knappen Send.

### `/videresend/outlook`: "Sådan videresender du en mail i Outlook"

Her er producentens egen hjælp dårligst: Microsofts danske sider er maskinoversatte og uenige med hinanden, og for det nye Outlook til Windows findes der ingen vejledning. Det eneste sikre er ordene "Videresend", "Send" og "Til". Udkastet holder sig til dem.

På computeren:

1. Åbn mailen, du er i tvivl om. Klik ikke på noget i den.
2. Klik på "Videresend". [Hvor knappen sidder, og hvordan den ser ud, i Outlook på nettet og i det nye Outlook.]
3. Skriv tjek@erdetspam.dk i feltet "Til".
4. Klik på "Send".

Under trinnene: "Videresend én mail ad gangen."

På telefon og tablet, i Outlook-appen:

1. Åbn mailen, du er i tvivl om. Tryk ikke på noget i den.
2. Tryk på de tre prikker øverst til højre i mailen.
3. Tryk på "Videresend". [Om appen stadig ser sådan ud.]
4. Skriv tjek@erdetspam.dk i feltet "Til".
5. Tryk på "Send".

Siden nævner, at Hotmail og Live bruger Outlook, og at programmet "Mail" i Windows nu hedder Outlook.

## Det, der skal bygges

1. `config/guides.php` med et punkt pr. program: adresse, titel, linjen til oversigten, kilde og kontroldato. Siderne og testene læser derfra.
2. En komponent til en programside, bygget af de komponenter, der findes: trin, adresse, afsnit og link. Ingen ny farve og ingen ny grundkomponent.
3. Fem ruter med hver sit navn, skrevet ind i `config/seo.php`. Hver side får egen titel og beskrivelse.
4. Menuen får ikke et femte punkt. På de nye sider er "Tjek en mail" markeret, fordi de hører til det at tjekke en mail.
5. To links til oversigten: under trin 2 på forsiden ("Se, hvordan du gør i dit mailprogram") og i svaret på "Hvordan videresender jeg en mail?" på `/spoergsmaal`.
6. Tests: hver side svarer og sætter ingen cookies, står i sitemappet, viser adressen og har nummererede trin, og forsiden og `/spoergsmaal` linker til oversigten.
7. Docs: opgaven slettes fra arbejdslisten begge steder, den årlige kontrol skrives under "Fast kontrol", og `docs/STATE.md`, `docs/decisions.md` og kodeoversigten i `CLAUDE.md` følger med. Beslutning 3 og 4 får en ADR, når specen er godkendt.
8. Ingen strukturerede data.

## Ikke afklaret

- **Det, der står i kantet parentes.** Fem ting skal ses i programmerne: hvor svarpilen sidder på en iPhone, hvad der står ved pilen på en iPad, hvor "Videresend" sidder i Outlook på nettet og i det nye Outlook, og om Outlook-appen stadig har "Videresend" bag de tre prikker. Siderne er bygget uden placeringerne og ordet ved pilen på en iPad, og Outlook-appens trin står, som Microsoft beskriver dem. Send-knappen på en iPad er heller ikke læst hos Apple og er udeladt. Oplysningerne kommer med, når de er set i programmerne.
- **Parseren er ikke afprøvet mod mobilapps.** Vejledningerne sender flere fra telefonen, og dem, der sender fra et program, parseren ikke kan læse, får svaret "Vi kunne ikke finde mailen". Afprøvningen står som punkt 1 under "Før adressen deles" i arbejdslisten, og den samme omgang kan afklare de fem ting ovenfor.
- **Hvilke programmer vores læsere bruger.** Der findes ingen danske tal. Når tjenesten har kørt et stykke tid, viser de indsendte mails, hvilke programmer der mangler en vejledning.
- **Om YouSee og Norlys skal med.** Det kræver, at nogen med en konto viser os skærmen.

## Uden for specen

Skærmbilleder og video, vejledninger til YouSee Webmail, Norlys' webmail, Jubii, Samsung Email, Thunderbird og Yahoo Mail, afprøvningen af parseren mod mobilapps, og ændringer i svarmailen: svaret "Vi kunne ikke finde mailen" beholder sine tre trin og får ingen link ([ADR 0008](../adr/0008-svarmailens-form.md)).
