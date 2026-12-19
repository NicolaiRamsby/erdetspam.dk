# Opslag på en liste over usikre hjemmesider

Status: Implementeret

Dato: 19/12-2026. Ønsket af Nicolai samme dag: et link kan gå til en side, der ser dansk og almindelig ud, og alligevel stå på en offentlig liste over svindelsider. Findes sådan en liste, skal vi slå op på den.

## Hvorfor

De faste tegn ser på, hvad mailen selv viser: afsender, ordlyd, og om links peger et andet sted hen end afsenderen. Det eneste, vi slår op udefra, er domænets alder. En svindelside på et gammelt domæne med et pænt navn giver derfor ingen tegn i dag.

En liste over kendte usikre sider er et andet slags tegn. Den siger ikke "det ligner", men "andre har allerede set denne side blive brugt til svindel". Et hit er næsten entydigt.

Listerne er bagud på helt nye sider. Der hjælper domænets alder, så de to tegn dækker hver sin ende.

## Det har vi læst

Læst 19/12-2026. Der er ingen offentlig dansk liste: Spillemyndigheden blokerer kun ulovlige spilsider, og Punktum dk udgiver rapporter, ikke en liste.

| Liste | Pris og vilkår | Det sender vi | Krav til det, borgeren ser |
|---|---|---|---|
| Google Web Risk, enkeltopslag | Gratis op til 100.000 opslag om måneden, derefter 0,50 dollar pr. 1.000. Må bruges kommercielt. Kræver et Google Cloud-projekt med betaling slået til. | Adressen i klar tekst, én pr. opslag | Kilden skal fremgå, og der skal stå, at listen ikke er fejlfri. Ingen fast ordlyd. |
| Google Safe Browsing (den liste, Chrome advarer ud fra) | Gratis. Kun til brug, der ikke er salg eller giver indtægt. | Kun de første 4 byte af en kode for adressen | Linjen "Advisory provided by Google" på engelsk med et link, og samme forbehold om fejl. |
| URLhaus (abuse.ch) | Gratis med nøgle for ikke-kommercielle. | Adressen eller værtsnavnet | Ikke læst. Dækker mest sider, der spreder skadelige filer. |
| PhishTank | Gratis data, men oprettelse af nye brugere ser ud til at være lukket. | | |

Kilder: [Web Risk, pris](https://cloud.google.com/web-risk/pricing), [Web Risk, enkeltopslag](https://docs.cloud.google.com/web-risk/docs/lookup-api), [Google Clouds vilkår for de enkelte tjenester, afsnittet Web Risk](https://cloud.google.com/terms/service-terms), [Safe Browsing, tilladt brug](https://developers.google.com/safe-browsing/reference/Appropriate.Usage), [Safe Browsing, vilkår](https://developers.google.com/safe-browsing/terms), [Safe Browsing uden lokal database](https://developers.google.com/safe-browsing/reference/No.Storage.Real.Time.Mode), [URLhaus](https://urlhaus.abuse.ch/api/).

Begge Googles lister kræver, at en advarsel bygger på et svar, der ikke er udløbet. Vi slår op, mens mailen vurderes, og gemmer ikke svaret, så det krav er opfyldt af sig selv.

Ikke læst: hvad Google gemmer om et enkeltopslag hos Web Risk, og hvor i verden det behandles. Web Risk står ikke på Google Clouds liste over tjenester med valgfrit behandlingssted.

## Forslag

### 1. Vi slår op hos Google Web Risk

Web Risk frem for Safe Browsing, selv om Safe Browsing er gratis uden loft og ikke får adressen at se:

- Safe Browsing kræver en engelsk linje med et link i advarslen. Svarmailen har ingen links ([ADR 0008](../adr/0008-svarmailens-form.md)), og et link i en mail, hvis råd er "tryk ikke på links", modarbejder rådet.
- Safe Browsing må kun bruges uden indtægt. Det spærrer for, at en organisation en dag betaler for at tilbyde tjenesten til sine medlemmer.
- 100.000 gratis opslag om måneden rækker: grænsen for hele tjenesten er 1.000 mails i døgnet ([ADR 0014](../adr/0014-graenser-ved-modtagelsen.md)).

### 2. Vi sender kun hjemmesidens navn

For hvert link sendes kun værtsnavnet, som `https://eksempel.dk/`. Resten af adressen sendes aldrig, for den kan rumme borgerens mailadresse eller en personlig kode. Parseren gemmer i forvejen kun værtsnavnet.

- Alle steder, mailen linker til, slås op, undtagen de kendte udsendelsesplatforme. Højst fire opslag pr. mail, som ved domænets alder.
- Afsenderens adresse, emnet og mailens tekst sendes aldrig.

Konsekvens: står kun én underside af et ellers almindeligt websted på listen, finder vi den ikke. Vi finder de sider, hvor hele værtsnavnet er listet, og det er det normale for en svindelside på eget domæne.

### 3. Et hit er nok til "Det ligner svindel"

Tegnet får vægt 3, så det alene giver det strengeste udfald. Vi spørger om to slags: sider, der narrer folk (`SOCIAL_ENGINEERING`), og sider, der spreder skadelige programmer (`MALWARE`). Googles udvidede liste med flere fejl tages ikke med.

### 4. Sætningen i svaret, og en linje om kilden

Begrundelsen, i samme form som de andre:

> Mailen linker til en hjemmeside, der står på en liste over usikre hjemmesider.

Hjemmesidens navn står ikke i sætningen. Et mailprogram kan gøre et navn til et link, og så havde vi selv sendt borgeren et link til siden.

Google kræver, at kilden fremgår, og at der står, at listen ikke er fejlfri. Derfor får svaret én linje mere under begrundelserne, kun når dette tegn har slået ud:

> Listen kommer fra Google. Den er ikke fejlfri: en side kan mangle på listen, og en side kan stå der ved en fejl.

Det går imod ADR 0008 på to punkter: svaret nævner et firma ved navn, hvor ADR 0008 holder navngivne tjenester ude, og det bliver to sætninger længere. Undtagelsen gælder kun denne linje og kun de mails, hvor tegnet slår ud. Uden linjen må vi ikke bruge listen.

### 5. Fejl gør svaret hverken langsommere eller forkert

- Hvert opslag får højst 3 sekunder. Et opslag, der fejler, giver intet tegn, og mailen vurderes på resten.
- En fejl skrives i loggen uden hjemmesidens navn.
- Vi gemmer ikke svar fra listen. Hver mail slås op på ny.
- Et dagsloft på 3.000 opslag holder os under de gratis 100.000 om måneden. Er loftet nået, slår vi ikke op resten af døgnet. Tallet kan ændres i `.env`.

### 6. Tegnet er slukket, til nøglen er lagt ind

`ERDETSPAM_UNSAFE_SITES=off` er standard, som ved sprogmodellen. Uden nøgle sker der ingen opslag. `/preview/test` viser, om der blev slået op, og hvad listen svarede.

### 7. `/privatliv` rettes i samme ændring

Under dem, der får oplysninger:

> **Google.** Vi spørger Google, om de hjemmesider, mailen linker til, står på deres liste over usikre sider. Google får kun hjemmesidens navn, for eksempel eksempel.dk. De får ikke mailen, ikke din adresse og ikke resten af linket.

Fortegnelsen får Google med. Den ligger hos Deveo og ikke i repoet, så punktet står i [arbejdslisten](../arbejdsliste.md) sammen med resten af privatlivsteksten.

### 8. Beslutningen skrives som ADR 0018

Opslaget er det andet hos en tredjepart efter domænets alder, og det er en undtagelse fra svarmailens form. ADR 0018 beskriver begge dele og henviser til [ADR 0003](../adr/0003-indsendt-mail-er-fjendtlige-data.md) og ADR 0008.

## Sådan er det bygget

| Hvor | Hvad |
|---|---|
| `app/Scoring/UnsafeSites/UnsafeSiteLookup.php` | Kontrakt: er dette værtsnavn listet. Svaret er ja, nej eller ved ikke. |
| `app/Scoring/UnsafeSites/WebRiskLookup.php` | Kalder `GET https://webrisk.googleapis.com/v1/uris:search` med Laravels HTTP-klient. Et tomt svar betyder ikke listet. Alt andet end et læsbart svar betyder ved ikke. |
| `app/Scoring/UnsafeSites/LookupBudget.php` | Dagsloftet, som `AiBudget`. Én advarsel i loggen pr. døgn, når det er nået. |
| `app/Scoring/UnsafeSites/LookupTrace.php` | Husker, hvad listen svarede for den mail, der vurderes nu, så `/preview/test` kan vise det. Intet gemmes. |
| `app/Scoring/Signals/ListedSite.php` | Tegnet med nøglen `listed_site` og vægt 3, sætningen og linjen om kilden. |
| `app/Reply/Assessor.php`, `app/Mail/ReplyMail.php` og svarmailens skabeloner | Linjen om kilden står under begrundelserne i både HTML- og tekstudgaven, når `listed_site` er blandt dem. |
| `resources/views/privacy.blade.php` | Afsnittet om Google. |
| `config/erdetspam.php` (`unsafe_sites`) | Kontakten, nøglen, dagsloftet og de 3 sekunder. |

Sprogmodellen får ikke svaret fra listen at se. De to lag vurderer hver for sig, og det strengeste udfald vinder ([ADR 0016](../adr/0016-sprogmodellen-kan-kun-skaerpe.md)).

Det, specen ikke afgjorde, står i [decisions.md](../decisions.md) under "Valgt under bygningen":

- Tegnet står først blandt begrundelserne.
- Nøglen sendes i en header, ikke i adressen.
- Har mailen flere end fire steder at slå op, kommer dem uden for afsenderens eget domæne først.
- Afsnittet om Google på `/privatliv` vises kun, mens opslaget er tændt, og står under linjerne om de tre firmaer.

## Tests

- `tests/Unit/Scoring/UnsafeSites/WebRiskLookupTest.php`: hit, intet hit, forkert nøgle, for mange opslag, nedbrud, et svar der ikke kan læses, ingen forbindelse, og at kun et rent værtsnavn kan komme i en forespørgsel.
- `tests/Unit/Scoring/Signals/ListedSiteTest.php`: vægten, sætningen, rækkefølgen, de fire opslag, udsendelsesplatforme, dagsloftet.
- `tests/Feature/ListedSiteTest.php`: hele vejen fra Mailgun til svar: svindel og kildelinje ved et hit, at kun hjemmesidens navn forlader os, fejl, slukket, loft, kontakten og `/privatliv`.

Et rigtigt opslag hos Google er ikke afprøvet: det kræver nøglen. Afprøvet mod Google er kun, at en forkert nøgle giver "ved ikke" og en linje i loggen uden hjemmesidens navn.

## Det skal Nicolai selv gøre

1. Oprette et projekt i Google Cloud med betaling slået til og slå Web Risk API til.
2. Oprette en API-nøgle, der kun må bruges til Web Risk API.
3. Lægge nøglen i `.env` lokalt og i Forge som `GOOGLE_WEB_RISK_KEY`, og sætte `ERDETSPAM_UNSAFE_SITES=on`. Uden begge dele sker der ingen opslag.
4. Skrive opslaget ind i Deveos fortegnelse, og se efter, hvad Google gemmer om et opslag, og hvor det behandles. Det er ikke læst.

## Ikke med

- Opslag af hele adressen med Safe Browsings kodede opslag. Det ville finde listede undersider uden at vise Google adressen, men kræver den engelske linje med link.
- Flere lister ved siden af Googles.
- At følge et link for at se, hvor det ender. Vi henter aldrig et link fra en mail (ADR 0003).
