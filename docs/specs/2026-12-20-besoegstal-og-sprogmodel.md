# Besøgstal med Google Analytics, og sprogmodellen tændes

Status: Implementeret

Dato: 20/12-2026. Lukker punktet "Besøgstal" og det meste af "Sprogmodellen tændes" i [arbejdslisten](../arbejdsliste.md). Nicolai bad om at få begge dele bygget direkte, så specen er skrevet sammen med koden.

## Hvorfor

Vi ved ikke, hvor mange der bruger siden, eller hvilke sider de læser. Search Console viser kun søgninger og klik fra Google.

Sprogmodellen er bygget og afprøvet, men har stået slukket, fordi `/privatliv` lovede, at mailen kun går til de firmaer, der står der.

De to hænger sammen i privatlivsteksten: begge giver en ny modtager af oplysninger, og siden er et løfte.

## Sådan var det før

- Offentlige sider satte ingen cookies og hentede intet fra andre end os selv ([ADR 0010](../adr/0010-ingen-cookies-paa-offentlige-sider.md)).
- `ERDETSPAM_AI_MODE` var ikke sat i drift, så modellen blev aldrig spurgt.
- `/privatliv` sagde "ingen cookies" og nævnte hverken Google Analytics eller OpenAI.

## Besluttet af Nicolai

1. **Besøg tælles med Google Analytics, og siden spørger om lov først.** Begrundelsen står i [ADR 0021](../adr/0021-besoegstal-med-google-analytics-efter-et-ja.md).
2. **Sprogmodellen tændes i drift.** Den spørges ved tvivl (`doubt`), som besluttet 18/12-2026, og mod OpenAI's almindelige adresse, som besluttet 19/12-2026. En løsning i EU findes senere. Begrundelsen står i [ADR 0022](../adr/0022-sprogmodellen-taendes-uden-for-eu.md).
3. **Begge dele står på `/privatliv`.**

## Valgt under bygningen

Claudes valg. De gælder, indtil Nicolai ændrer dem.

1. **Intet fra Google hentes før et ja.** Googles script lægges først ind på siden, når den besøgende har trykket "Ja tak". Serveren sætter stadig ingen cookies og starter ingen session.
2. **To ens knapper: "Ja tak" og "Nej tak".** Samme størrelse, samme farve, ingen grøn. Det må ikke være lettere at sige ja end nej.
3. **Spørgsmålet ligger nederst i vinduet og dækker ikke siden.** Hele siden kan bruges uden at svare, og siden får luft nederst, så intet gemmer sig bag spørgsmålet.
4. **Svaret huskes i et år i den besøgendes browser** (`localStorage`), ja og nej lige længe. Derefter spørger vi igen.
5. **"Skift dit valg om cookies" står nederst på alle sider** og viser, hvad der er svaret. Skiftes der til nej, slettes Googles cookies med det samme.
6. **Google får kun det, der skal til for at tælle.** Annoncer, tilpasning af annoncer og Google signals er slået fra i koden.
7. **Måle-id'et står i `GOOGLE_ANALYTICS_ID`.** Uden det er der hverken spørgsmål eller tælling. Alt, der ikke ligner et måle-id, behandles som tomt.
8. **`/privatliv` siger kun det, der er tændt.** Afsnittet om besøgstal, linjen om OpenAI og trin 2 i "Det sker der med din mail" følger indstillingerne, som afsnittet om Googles liste gør det i forvejen.
9. **Indledningen på `/privatliv` lover ikke længere "kun de firmaer, der står her" som en lukket liste**, men at oplysningerne kun går til dem, der hjælper os, og at de står på siden.
10. **Løftet om behandling i EU nævner de tre firmaer, det gælder for** (Mailgun, DigitalOcean og Cloudflare). OpenAI og Google har hver deres egen sætning om behandling uden for EU.

## Hvad der står på siden

- Spørgsmålet: "Må vi tælle dit besøg?", hvem der tæller (Google Analytics), at der gemmes en cookie, hvad vi og Google kan se, at valget kan ændres nederst på siden, og et link til afsnittet på `/privatliv`.
- `/privatliv`, "Hjemmesiden": hvad der sker ved ja (de to cookies ved navn, op til to år, hvad der kan ses, at Google er amerikansk), hvad der sker ved nej, og hvordan man vælger om.
- `/privatliv`, "Hvem hjælper os?": OpenAI, hvornår modellen læser en mail, hvad den får, hvad den ikke får, at teksten ikke bruges til træning og kan gemmes i op til 30 dage mod misbrug, og at den behandles uden for EU.
- `/privatliv`, "Hvem står bag?": at besøget kun tælles efter et ja (samtykke).

## Rækkefølge i drift

Koden med den nye tekst skal være ude, før noget tændes. Ellers læser modellen mails, mens siden lover det modsatte.

1. Koden deployes.
2. `ERDETSPAM_AI_MODE=doubt` og `GOOGLE_ANALYTICS_ID` sættes på serveren.
3. En opdigtet mail sendes til `tjek@`, og loggen viser, at modellen blev spurgt.

## Hvad Nicolai gør

1. Indgår databehandleraftalen med OpenAI (en formular hos OpenAI) og sætter et månedligt budget på projektet.
2. I Google Analytics: datadeling med Googles andre produkter og Google signals slås fra, og opbevaringen sættes til 2 måneder.
3. Skriver de to nye behandlinger ind i Deveos fortegnelse.

## Ikke med

- En løsning i EU for sprogmodellen. Den står i arbejdslisten.
- Måling uden cookies (fx Plausible eller Cloudflare Web Analytics). Fravalgt, se ADR 0021.
- Hændelser ud over sidevisninger, fx tryk på "Kopiér adressen".

## Sådan afprøves det

- Pest (`ConsentTest`, `PrivacyPageTest`): uden måle-id er der intet spørgsmål; med måle-id står spørgsmålet og vejen tilbage på alle sider; serveren sender hverken cookies eller Googles script; de to knapper er ens; `/privatliv` nævner kun Google Analytics og OpenAI, mens de er tændt.
- I browseren på telefon og computer: første besøg viser spørgsmålet og sætter ingen cookies; "Nej tak" henter intet fra Google; "Ja tak" henter scriptet og sætter de to cookies; skift til nej sletter dem igen; svaret huskes ved næste side.
- Skærmbilleder af spørgsmålet gemmes i [docs/samtykke/](../samtykke/), et sæt for hver udgave af teksten, så vi kan vise, hvad folk har sagt ja til.
