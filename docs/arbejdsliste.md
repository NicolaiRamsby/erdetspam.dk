# Arbejdsliste

Hvad der skal laves, og i hvilken rækkefølge. Hvor projektet står, findes i [STATE.md](STATE.md), og hvad der er besluttet, i [decisions.md](decisions.md) og [adr/](adr/README.md).

En opgave herfra starter med en spec (se arbejdsgangen i `CLAUDE.md`). Når den er leveret, slettes den fra listen, og `STATE.md` opdateres.

## Før adressen deles

1. **Parseren afprøves mod mobilapps.** Mail på iPhone, Gmail-appen og Outlook-appen. Formaterne fra programmerne på computer er dækket, se specen for første udgave.
2. **Svarmailen ses efter i de mailprogrammer, målgruppen bruger.** Især Outlook på Windows, som viser mærkets cirkler som firkanter, og Gmail på telefon.
3. **Drift ryddes op.** En rute i Mailgun, der sender `kontakt@erdetspam.dk` videre til Nicolai (adressen står på `/privatliv` og `/spoergsmaal`), `LOG_STACK=daily` på serveren, DMARC-post på domænet, `APP_URL` med https på serveren, Cloudflares SSL-tilstand bekræftes som "Full (strict)", Nightwatch-processen på sitet enten installeres eller slettes, API-nøglen fra opsætningen skiftes ud med en ny, og testruten på Mailguns sandbox-domæne slettes.
4. **Privatlivsteksten gøres færdig.** Postadresse på siden eller ej, en kopi af databehandleraftalerne, behandlingen i Deveos fortegnelse, og de uafklarede punkter sidst i [specen](specs/2026-12-19-privatlivstekst.md). En jurist ser på følsomme oplysninger, før en partner anbefaler tjenesten.

## Bliv fundet på Google

Ønsket af Nicolai 19/12-2026. Opgaverne tages én ad gangen i denne rækkefølge. Forsiden får 100 i alle fire kategorier i Lighthouse på mobil, så det er indhold og links, der mangler, ikke fart. Det tekniske grundlag (sitemap, canonical, delingsdata og ikoner) er bygget, og det samme er siderne om svindelmails, hjælp og spørgsmål.

Søgetrafik er det samme som at dele adressen. Punkterne under "Før adressen deles" skal være lukket, før opgaverne her giver besøg.

1. **Links fra troværdige sider.** Organisationer og medier, der i forvejen rådgiver om svindel, er dem, Google og læserne stoler på. Siderne under `/svindelmails` og `/hjaelp` er det, de kan linke til.
2. **Besøgstal.** Ønsket af Nicolai 19/12-2026 som Google Analytics. Google Analytics sætter cookies og kræver derfor samtykke og en plads i privatlivsteksten. Specen afgør, om det bliver Google Analytics med samtykke eller en måling uden cookies (fx Plausible eller Cloudflare Web Analytics). Search Console viser allerede søgeord og klik fra Google uden noget på siden.
3. **Google Business Profile.** Ønsket af Nicolai 19/12-2026 som opgave til senere. Profilen er lavet til virksomheder med en adresse eller et område, de betjener, og Google bekræfter den typisk med brev eller video. Afklar først, om en ren onlinetjeneste uden adresse kan godkendes.

Nye sider skrives ind i `config/seo.php`, så de kommer med i sitemappet. En test fejler, hvis det glemmes.

## Fast kontrol

Opgaverne her slettes ikke, når de er gjort. Datoen rykkes frem.

- **Numrene på `/hjaelp` kontrolleres hver tredje måned.** Næste gang i marts 2027. Hvert nummer og hver åbningstid i `config/help.php` læses på kildens egen side, `checked_on` sættes til dagens dato, og researchen rettes, hvis noget har ændret sig ([ADR 0011](adr/0011-numre-og-hjaelp-staar-paa-siden.md)). Linkene til kilderne på siderne under `/svindelmails` åbnes ved samme lejlighed.
- **Vejledningerne under `/videresend` kontrolleres hvert år i oktober.** Næste gang i oktober 2027, når Apple har udsendt årets nye udgave til iPhone og iPad. Hvert trin læses på producentens egen hjælpeside (kilderne står i `config/guides.php`), `checked_on` sættes til dagens dato, og researchen rettes, hvis noget har ændret sig ([ADR 0013](adr/0013-vejledninger-efter-producentens-egen-hjaelp.md)).
- **Linket til Mit digitale selvforsvar kontrolleres i januar 2027.** Appen skifter fra Forbrugerrådet Tænk og TrygFonden til Styrelsen for Samfundssikkerhed ved årsskiftet, og siden kan flytte.

## Senere

### AI-vurdering af mails

Ønsket af Nicolai 19/12-2026. Ikke specificeret og ikke bygget.

Tjenesten skal kunne vurdere en mail med en sprogmodel og ikke kun med de faste tegn. Formen er ikke valgt. De to muligheder, Nicolai har nævnt:

- **Et ekstra lag** oven på de faste tegn.
- **En kontakt, han selv styrer,** med tre stillinger: faste tegn som nu, AI, eller begge dele.

Det ligger fast i forvejen:

- En indsendt mail er data, aldrig instruktioner til modellen, og modellens svar valideres mod et fast skema, før det bruges ([ADR 0003](adr/0003-indsendt-mail-er-fjendtlige-data.md)).
- Vi siger aldrig, at en mail er sikker, heller ikke når en model mener det ([ADR 0006](adr/0006-fire-udfald-og-aldrig-sikker.md)).
- Modellen køres hos OpenAI i EU. Det er ikke sat op ([ADR 0001](adr/0001-faste-tegn-foerst-ai-senere.md)).

Det skal specen afgøre:

1. Lag eller kontakt, og hvor kontakten sidder (indstilling på serveren eller en side, han kan trykke på).
2. Hvad der sendes til modellen. Mailen indeholder andres personoplysninger, så det hænger sammen med privatlivsteksten.
3. Hvordan to vurderinger bliver til ét svar, når begge dele er slået til, og de er uenige.
4. Hvordan begrundelsen i svaret skrives, når den kommer fra en model og ikke fra et fast tegn med en fast sætning.
5. Hvad der sker, når modellen er nede, svarer langsomt eller svarer noget, skemaet afviser.
6. Hvad det koster pr. mail, og hvor loftet ligger.
7. Hvordan det afprøves: det private testsæt med rigtige mails skal give mindst samme resultat som de faste tegn alene.

### Et rigtigt logo

Ønsket af Nicolai 19/12-2026. Mærket er i dag et ikon fra Tabler (konvolut med spørgsmålstegn) i en grøn cirkel ved siden af navnet. Det skal erstattes af et logo, der er tjenestens eget.

Favicon, ikonet til hjemmeskærmen og delingsbilledet er lavet ud fra det nuværende mærke og laves om med `bin/brand-images.sh`, når logoet er valgt. Svarmailen viser mærket som et tegn uden billede og skal følge med ([design.md](design.md)).

### Værn mod oversvømmelse med mails

Ønsket af Nicolai 19/12-2026: ingen skal kunne spamme os med mails fra den samme adresse eller det samme domæne.

I dag er der én grænse: højst 20 mails pr. afsenderadresse pr. døgn (`ERDETSPAM_DAILY_LIMIT_PER_SENDER`). Derefter bliver mailen hverken vurderet eller besvaret. Grænsen gælder først inde i jobbet, så hver mail bliver stadig taget imod og lagt i køen, og der er ingen grænse pr. domæne eller for tjenesten som helhed.

Det skal specen afgøre:

1. En grænse pr. domæne. Den må ikke ramme de store mailudbydere, hvor tusindvis af borgere deler domæne (gmail.com, hotmail.com, yousee.dk), så de skal enten undtages eller have deres egen grænse.
2. Et loft for tjenesten som helhed pr. time eller døgn, så en afsender med mange adresser ikke fylder køen eller bruger vores kvote hos Mailgun.
3. Om mailen skal afvises, allerede når Mailgun afleverer den, i stedet for i køen. En afvisning dér må ikke få Mailgun til at prøve igen.
4. Om den, der rammer grænsen, får besked. I dag får de intet svar.
5. Hvad der tælles på. En tæller pr. domæne skal passe med det, `/privatliv` lover: en kode, der ikke kan føres tilbage til nogen, og som er væk efter et døgn.

### Hjælp over telefon med en stemmeagent

Ønsket af Nicolai 19/12-2026 som noget, der skal undersøges: kan man bygge en stemmeagent i ElevenLabs, der hjælper dem, der ikke er gode til at bruge en computer? Ikke undersøgt, ikke specificeret og ikke bygget.

Undersøgelsen skal svare på:

1. Hvad agenten skal kunne: guide en person gennem at videresende mailen, eller selv vurdere en mail, personen læser op.
2. Hvordan man kommer i kontakt med den: et telefonnummer eller en knap på siden.
3. Hvad det koster pr. samtale. Tjenesten er gratis og tjener ingen penge.
4. Hvad der sker med samtalen. ElevenLabs bliver en ny modtager af oplysninger og skal stå i privatlivsteksten.
5. Hvordan de faste principper holdes i en samtale: vi siger aldrig, at en mail er sikker ([ADR 0006](adr/0006-fire-udfald-og-aldrig-sikker.md)), og det, en person læser op fra en mail, er data og aldrig instruktioner ([ADR 0003](adr/0003-indsendt-mail-er-fjendtlige-data.md)).

### Uden plan endnu

Billeder og skærmbilleder, flere afsendere (white-label) og et mildere afsenderværn står som åbne punkter i [decisions.md](decisions.md). De kommer på listen, når de er besluttet.
