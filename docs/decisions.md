# Beslutninger

Kun det, Nicolai har besluttet, står under "Besluttet". Alt andet står åbent, også når der er en anbefaling. Begrundelsen for de beslutninger, der havde et reelt alternativ, står som ADR i [adr/](adr/README.md).

## Besluttet

| Dato | Beslutning |
|---|---|
| 18/12-2026 | Værktøjet er gratis og ikke-kommercielt. Formålet er at hjælpe folk, der ikke har en tech-kyndig at spørge. |
| 18/12-2026 | Indgangen er mail: borgeren videresender den mistænkelige mail til en adresse og får svar på mail. |
| 18/12-2026 | Tjenesten svarer borgeren direkte med en vurdering. Det er forskellen til de rådgivningssider, der findes. |
| 18/12-2026 | Bygges i Laravel. |
| 18/12-2026 | Navn og domæne er erdetspam.dk. |
| 18/12-2026 | Fire udfald i svaret: svindel, vær forsigtig, reklame, ingen tegn fundet. [ADR 0006](adr/0006-fire-udfald-og-aldrig-sikker.md) |
| 18/12-2026 | Faste regler vurderer først. AI bruges kun ved tvivl, via OpenAI i EU. AI er ikke med i første udgave. Kravet om EU er afløst 20/12-2026, se ADR 0022. [ADR 0001](adr/0001-faste-tegn-foerst-ai-senere.md) |
| 18/12-2026 | Indgående mail går gennem Mailgun (EU), ikke egen mailserver. [ADR 0002](adr/0002-mailgun-eu-frem-for-egen-mailserver.md) |
| 18/12-2026 | Første udgave tager kun imod almindeligt videresendte mails. Ikke vedhæftede mails, ikke billeder. |
| 18/12-2026 | Det eneste opslag hos tredjepart er domænets alder via RDAP. Kun domænenavnet sendes. [ADR 0003](adr/0003-indsendt-mail-er-fjendtlige-data.md) |
| 18/12-2026 | Adressen, folk videresender til, er `tjek@erdetspam.dk`. |
| 19/12-2026 | Hosting er en DigitalOcean-server styret med Laravel Forge, med egen systembruger og MySQL. Deploy sker ved git push med en deploy key, der kun gælder dette repo. [ADR 0007](adr/0007-drift-forge-cloudflare-databasekoe.md) |
| 19/12-2026 | Domænets navneservere ligger hos Cloudflare, og trafikken går gennem Cloudflare. |
| 19/12-2026 | Køen ligger i databasen, ikke i Redis med Horizon. |
| 19/12-2026 | Svarmailen har sit eget emne med vurderingen i, mærke og ikon uden billeder, og brødtekst på 18 px. [ADR 0008](adr/0008-svarmailens-form.md) |
| 19/12-2026 | Vi skriver ikke, hvad tjenesten ikke kan (billeder, skærmbilleder, vedhæftede filer), hverken på siden eller i svaret. |
| 19/12-2026 | Deveo ApS er dataansvarlig, og retsgrundlaget er legitim interesse. Teksten står på `/privatliv`. En fejlet mail er væk inden for et døgn, og loggen gemmes i 14 dage. [ADR 0009](adr/0009-dataansvar-og-retsgrundlag.md) |
| 19/12-2026 | Offentlige sider sætter ingen cookies og starter ingen session. Erstattet 20/12-2026, se ADR 0021. [ADR 0010](adr/0010-ingen-cookies-paa-offentlige-sider.md) |
| 19/12-2026 | Siden har tre områder med indhold: `/hjaelp`, `/spoergsmaal` og `/svindelmails` med seks typer. En menu med fire links står øverst og nederst på alle sider. |
| 19/12-2026 | Forsiden har ingen menu øverst og intet afsnit med links til de tre områder. Menuen står i sidefoden, og under adressen står én linje til den, der allerede har trykket på et link. Forsiden har én ting at gøre. |
| 19/12-2026 | Numre og links til hjælp står på siden `/hjaelp`, ikke i svarmailen. Hvert nummer står ét sted i koden med kilde og kontroldato og kontrolleres hver tredje måned. [ADR 0011](adr/0011-numre-og-hjaelp-staar-paa-siden.md) |
| 19/12-2026 | Eksemplerne på svindelmails skriver vi selv: ingen rigtige mails, ingen logoer, intet der kan trykkes på, og adresser der ender på `.example`. [ADR 0012](adr/0012-eksemplerne-skriver-vi-selv.md) |
| 19/12-2026 | AI-vurdering skal bygges senere, som et ekstra lag eller en kontakt Nicolai styrer (faste tegn, AI eller begge dele). Formen er ikke valgt, se [arbejdslisten](arbejdsliste.md). |
| 19/12-2026 | Vejledninger i at videresende står under `/videresend` for Gmail, Outlook, Mail på iPhone og iPad og Mail på Mac. De er tekst uden skærmbilleder, skrevet efter producentens egen hjælp, med kilde og kontroldato i `config/guides.php`, og kontrolleres hvert år i oktober. [ADR 0013](adr/0013-vejledninger-efter-producentens-egen-hjaelp.md) |
| 19/12-2026 | Afsenderværnet og grænserne står ved modtagelsen, før køen. Tre grænser: 20 pr. adresse pr. døgn, 60 pr. domæne pr. døgn (ikke for de store mailudbydere) og 200 pr. time og 1.000 pr. døgn for hele tjenesten. Den, der går over sin egen grænse, får én besked, ellers er vi tavse. [ADR 0014](adr/0014-graenser-ved-modtagelsen.md) |
| 19/12-2026 | Mærket er et spørgsmålstegn i en grøn cirkel, og navnet står som før. [ADR 0015](adr/0015-maerket-er-spoergsmaalstegnet.md) |
| 19/12-2026 | Sprogmodellen (GPT-5.5 med lav ræsonnering hos OpenAI) er et lag oven på de faste tegn med tre stillinger, og den kan kun skærpe en vurdering. Den vælger begrundelser fra en fast liste og skriver aldrig selv til borgeren. Laget bygges mod OpenAI's almindelige adresse nu, og en løsning i EU findes senere. [ADR 0016](adr/0016-sprogmodellen-kan-kun-skaerpe.md) |
| 19/12-2026 | Modellen kan til hver begrundelse vælge én detalje fra en fast liste (hvem mailen giver sig ud for, hvad den beder om, lover eller truer med), og hver detalje har vores egen sætning. Fri tekst fra modellen er fravalgt. [ADR 0017](adr/0017-faste-saetninger-med-huller.md) |
| 19/12-2026 | De hjemmesider, en mail linker til, slås op på Googles liste over usikre sider (Web Risk). Kun hjemmesidens navn sendes, et hit er alene nok til "Det ligner svindel", og svaret får én linje om, at listen kommer fra Google og ikke er fejlfri. Det er det andet opslag hos en tredjepart og en undtagelse fra svarmailens form. Slukket, til nøglen er lagt ind. [ADR 0018](adr/0018-opslag-paa-googles-liste-over-usikre-sider.md) |
| 19/12-2026 | Opslaget bliver ved hjemmesidens navn, også efter at afprøvningen mod Google viste, at en side, der kun står på listen med en bestemt sti, ikke fanges. Det er hoveddomænerne, vi går efter, og Google matcher selv hoveddomænet, når et underdomæne slås op. |
| 19/12-2026 | Nicolai får besked som mail til en adresse, der kun står i `.env`: højst én i timen, når svar ikke blev sendt, mails blev afvist ved grænsen for hele tjenesten, eller køen står stille, og én hver morgen kl. 7.00 med, hvor mange mails der fik hvilket svar dagen før. Beskederne indeholder kun tal, tidsrum og fejlens type. [ADR 0019](adr/0019-beskeder-om-drift-som-mail.md) |
| 19/12-2026 | En mail til `kontakt@erdetspam.dk` sendes videre af appen til samme adresse som beskederne om driften, fordi abonnementet hos Mailgun kun giver én rute. Samme kontrol ved døren som for `tjek@`, kun mailens tekst tages med, og den gemmes ikke. [ADR 0020](adr/0020-kontaktmails-sendes-videre-af-appen.md) |
| 20/12-2026 | Besøg tælles med Google Analytics, og siden spørger om lov med et spørgsmål om cookies. Serveren sætter stadig ingen cookies. [ADR 0021](adr/0021-besoegstal-med-google-analytics-efter-et-ja.md) |
| 20/12-2026 | Sprogmodellen tændes i drift, ved tvivl og mod OpenAI's almindelige adresse, så teksten kan blive behandlet uden for EU. Det står på `/privatliv`. [ADR 0022](adr/0022-sprogmodellen-taendes-uden-for-eu.md) |

## Valgt under bygningen

Claudes valg i første udgave. De gælder, indtil Nicolai ændrer dem.

| Valg | Hvorfor |
|---|---|
| Score 3 giver "svindel", score 2 giver "vær forsigtig". Score 1 giver også "vær forsigtig", medmindre mailen ligner reklame. | To stærke tegn, eller et stærkt og et svagt, skal til før vi siger svindel. Ét stærkt tegn alene rammer også ægte rykkere. Et svar må ikke sige "ingen tegn" og vise et tegn nedenunder. |
| Et mærkenavn på en knap tæller som i afsendernavnet, når knappen fører et andet sted hen. Bogstaver byttet ud med nogle fra et andet alfabet, der ligner, er et stærkt tegn (2 point). | Testen mod 92 mails viste, at svindlere flytter mærket fra afsendernavnet til knappen og skriver navne med bogstaver, vores liste ikke kan genkende. [research/2026-12-19-test-mod-spam-mappen.md](research/2026-12-19-test-mod-spam-mappen.md) |
| Vi svarer kun, når SPF eller DKIM bekræfter afsenderens domæne. Ellers intet svar. | Ellers kan en forfalsket afsender få os til at sende mail til tredjemand. [ADR 0004](adr/0004-svar-kun-til-bekraeftet-afsender.md) |
| Vi svarer aldrig automatisk mail (autosvar, lister, bounces, vores eget domæne). | Forhindrer at to autosvar sender til hinanden i ring. |
| Indsendte mails gemmes ikke. Jobbet i køen er krypteret, og kun udfald, score og tegn gemmes. | Mailen indeholder andres personoplysninger. [ADR 0005](adr/0005-indsendte-mails-gemmes-ikke.md) |
| Svaret har ingen links, og alt citeret fra den mistænkelige mail gøres uklikbart. | Vores svar må aldrig kunne føre nogen ind på svindlerens side. |
| Ugyldig signatur fra Mailgun giver 403, ikke 406. | Mailgun prøver igen ved 403, så en forkert nøgle hos os ikke koster mails. |
| Designet er "den hjælpsomme nabo": grønt, rundt og roligt, se [design.md](design.md). | Skal være let, forståeligt og trygt, og må ikke ligne en myndighed, som svindlere efterligner. |
| "Ingen tegn på svindel" vises i grå, ikke grøn. | Grøn læses som "sikker", og det lover vi aldrig. |
| Tegnene i de opdigtede eksempler er markeret med rød, og de samme røde tal går igen i forklaringen under eksemplet. | Rød betyder svindel i svarene, og eksemplet viser en svindelmail. Det er den eneste brug af en svarfarve uden for et svar. |
| Siderne om svindelmails skriver kun det om en afsender, som afsenderen selv eller en myndighed skriver, med link til stedet. Ingen tal og ingen "de fleste". | Et forkert "det gør de aldrig" kan få nogen til at stole på en falsk mail eller mistro en ægte. |
| Siden om afpresningsmails har sine egne tre trin (betal ikke, svar ikke, slet mailen) i stedet for "videresend den til os". | Svaret er det samme hver gang, og læseren skal ikke vente på en vurdering. |
| Vejledningerne under `/videresend` er bygget uden det, producenterne ikke selv skriver: hvor svarpilen sidder på en iPhone, hvad der står ved pilen og på send-knappen på en iPad, og hvor "Videresend" sidder i Outlook på computeren. Afsnittet om Outlook-appen gælder telefonen, fordi Microsofts side kun beskriver den dér. | En forkert placering sender læseren på jagt efter en knap, der ikke er der. Oplysningerne kommer med, når de er set i programmerne. [ADR 0013](adr/0013-vejledninger-efter-producentens-egen-hjaelp.md) |
| Første trin i vejledningerne siger "Tryk ikke på links eller filer i den", ikke specens "Tryk ikke på noget i den". Pilene hedder "den buede pil". | Næste trin beder læseren trykke på en knap i mailen, og "pilen" alene kan forveksles med en anden pil på skærmen. |
| Oversigten på `/videresend` siger, at den, der læser mail i appen Mail på en iPhone eller iPad, skal vælge den, også med en adresse hos Gmail eller Hotmail. Om programmet Mail i Windows står der, at Microsoft har lukket det og henviser til Outlook. | Læseren kender sin adresse bedre end sit program, og Microsoft skriver ikke, at Mail har skiftet navn. |
| Beskeden ved dagsgrænsen har emnet "Vores svar: Vi svarer igen i morgen" og står i svarmailens form: en linje om, hvor mange mails vi har tjekket, og to trin (tryk ikke på links, send mailen igen i morgen). Specen skrev "Svar fra erdetspam.dk:" foran emnet og teksten som ét afsnit. | Alle vores mails begynder med "Vores svar:" ([ADR 0008](adr/0008-svarmailens-form.md)), og skabelonen viser det, man skal gøre, som trin. Rådet om links står først, fordi det gælder nu. |
| Til modellen bliver en linkadresse i teksten til `[link til domænet]`, og navnet før @ i en mailadresse i emnet eller teksten til `[adresse]`. Specen nævnte kun hele linkadresser i listen over links. | En videresendt mail har ofte borgerens egen adresse eller en personlig kode i teksten. Domænet er det, der er et tegn. |
| Modellen bliver ikke spurgt om mails, vi ikke kan læse, og kaldet tæller først mod dagens loft, når modellen faktisk spørges. Et kald, der fejler, tæller med. | Loftet skal holde regningen nede, også når modellen er nede og hvert kald prøves to gange. |
| Begrundelsen om listen over usikre sider står først i svaret, og nøglen til Google sendes i en header, ikke i adressen. Har mailen flere end fire steder at slå op, kommer dem uden for afsenderens eget domæne først. | Svaret viser højst fire begrundelser, og den stærkeste må ikke være den, der skæres væk. En nøgle i adressen kan ende i en log. Svindelsiden ligger sjældent på det domæne, mailen siger, den kommer fra. |
| Afsnittet om Googles liste, afsnittet om besøgstal og linjen om OpenAI på `/privatliv` vises kun, mens de er tændt. Løftet om behandling i EU nævner de tre firmaer, det gælder for. | Siden skal sige det, der sker, hverken mere eller mindre. OpenAI og Google Analytics har hver deres egen sætning om behandling uden for EU. |
| Googles script hentes først efter et ja. De to svar, "Ja tak" og "Nej tak", er ens knapper uden grøn, svaret huskes i et år i den besøgendes browser, og "Skift dit valg om cookies" står nederst på alle sider. Annoncer og Google signals er slået fra i koden. | Ingen oplysninger må nå Google før et ja, og det må ikke være lettere at sige ja end nej. Et nej huskes lige så længe som et ja, så ingen bliver spurgt igen og igen. [ADR 0021](adr/0021-besoegstal-med-google-analytics-efter-et-ja.md) |
| Indledningen på `/privatliv` siger, at oplysningerne kun går til de firmaer, der hjælper os, og at de står på siden. Før stod der, at adressen ikke gives til andre. | Med OpenAI og Google Analytics er listen længere, og sætningen skal holde, uanset hvad der er tændt. |
| Listen over mailudbydere uden domænegrænse er Gmail, Microsofts adresser (hotmail, outlook, live, msn), Apple (icloud, me, mac), Yahoo, Proton og de danske yousee.dk, mail.dk, tele.dk, tdcadsl.dk, stofanet.dk, privat.dk, webspeed.dk, jubii.dk, ofir.dk og sol.dk. | Det er de steder, vi ved, at mange private deler domæne. Listen står i `config/erdetspam.php` og udvides, når loggen viser en udbyder, der rammer domænegrænsen. |
| En besked om dagsgrænsen, der ikke blev sendt, står på sin egen linje i beskeden til Nicolai og tæller ikke som en borger uden svar. Er der gået mere end 12 timer siden den første fejl, siger beskeden, at de ældste mails er væk, i stedet for et klokkeslæt. | Borgeren, der ramte sin dagsgrænse, mangler ikke en vurdering, og "queue:retry all" skal ikke love et svar, der ikke kan sendes længere. |
| Er `ERDETSPAM_ALERT_ADDRESS` tom, glemmes tællerne hver time. Et job, en worker tog og aldrig blev færdig med, tæller som ventende fra det tidspunkt, det blev taget. "I alt siden starten" i den daglige mail tæller til og med i går. | Tal, ingen får at se, skal ikke hobe sig op. En worker, der hænger, er også en kø, der står stille. Tallet skal passe med den dag, mailen handler om. |
| I en mail, der sendes videre fra kontaktadressen, er links og adresser i emnet og teksten gjort uklikbare, og teksten skæres af efter 20.000 tegn. Har mailen kun HTML, læses teksten ud af den. Afsenderen står som adresse uden navn. | En fremmed har skrevet teksten, og den kommer i vores eget design. Et link i den må ikke ligne noget, vi har sendt. |
| En mail sendes kun videre, når kontaktadressen er den eneste modtager. Står `tjek@` der også, bliver den vurderet. | Specen siger, at alt andet vurderes som før, og den, der skriver til begge, har videresendt en mistænkelig mail. |
| En mail til kontaktadressen, der ikke blev sendt videre, står på sin egen linje i timebeskeden og ikke under "andet job". Den, der går over sin dagsgrænse med en mail til kontaktadressen, får ikke beskeden om, at vi svarer igen i morgen. | En henvendelse, der gik tabt, skal kunne ses. Beskeden om dagsgrænsen handler om mails, vi tjekker, og kontaktmails får intet automatisk svar. |

## Retning, ikke besluttet

- Organisationer med mange medlemmer i målgruppen skal måske kunne tilbyde tjenesten som deres egen (white-label) oven på samme motor. Afgør, om løsningen skal bygges til flere afsendere fra start.

## Åbent

1. **Ordlyden i svarene** skal afprøves på ikke-tekniske læsere.
2. **Er afsenderværnet for strengt?** Borgere hos små mailudbydere uden SPF og DKIM får intet svar og ingen forklaring.
3. **En løsning i EU for sprogmodellen.** Modellen kører mod OpenAI's almindelige adresse, så teksten kan blive behandlet uden for EU ([ADR 0022](adr/0022-sprogmodellen-taendes-uden-for-eu.md)). OpenAI i EU kræver, at OpenAI åbner for det på kontoen, og Azure i EU er ikke undersøgt til bunds. Se [arbejdslisten](arbejdsliste.md).
4. **Billeder og skærmbilleder.** Mange svindelmails er næsten kun billeder.
5. **Følsomme oplysninger og resten af GDPR.** En videresendt mail kan indeholde helbredsoplysninger og CPR-numre, og legitim interesse alene dækker dem ikke. En jurist skal se på det, før en partner anbefaler tjenesten. Det og de øvrige uafklarede punkter (postadressen på siden, fejllog, backup, Mailguns genforsøg) står sidst i [specen for privatlivsteksten](specs/2026-12-19-privatlivstekst.md).
6. **Flere afsendere (white-label).** Se "Retning".
