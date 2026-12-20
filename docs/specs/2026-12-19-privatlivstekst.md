# Privatlivstekst og dataansvar

Status: Implementeret

Dato: 19/12-2026. Godkendt af Nicolai samme dag. Begrundelserne står i [ADR 0009](../adr/0009-dataansvar-og-retsgrundlag.md) og [ADR 0010](../adr/0010-ingen-cookies-paa-offentlige-sider.md).

## Hvorfor

Borgeren sender os en mail, som indeholder deres egen adresse og ofte andres oplysninger. Siden skal fortælle, hvem der står bag, hvad der sker med mailen, og hvor længe noget gemmes, før adressen deles, og før en partner kan anbefale tjenesten.

## Hvad der sker med oplysningerne

Kortlagt 19/12-2026 i koden, i Mailguns API (kun læsning) og i Forges API (kun læsning).

| Hvor | Hvad | Hvor længe |
|---|---|---|
| Mailgun (EU) | Modtager mailen og sender den videre til os. Ruten gemmer den ikke (`forward` + `stop`), og domænets opbevaring af indhold står til 0 dage. | Indhold: gemmes ikke. Log med afsender, modtager og emne: 1 til 30 dage efter abonnement. |
| Cloudflare | Mailen passerer Cloudflare på vej fra Mailgun til vores server, fordi sitet ligger bag Cloudflare. | Gemmes ikke, så vidt vi ved. Ikke bekræftet. |
| Køen (`jobs`) | Hele mailen, krypteret, mens den venter. En mail, vi ikke vil svare på, lægges ikke i køen. Beskeden om dagsgrænsen venter her med afsenderens adresse, krypteret. | Sekunder til minutter. |
| Fejlede jobs (`failed_jobs`) | Hele mailen, krypteret, hvis behandlingen fejler tre gange. | Ryddes hver time for alt over 12 timer, altså højst 13 timer. |
| Cache | En kode lavet af afsenderens adresse og en kode lavet af domænet efter @ (HMAC, kan ikke regnes tilbage) til grænserne pr. adresse og pr. domæne. Et tal for hele tjenesten uden noget om afsenderen. Mailguns engangsnøgle som kode. | 1 døgn. |
| Cache | Domænenavne fra de mistænkelige mails og deres oprettelsesdato. | 30 dage. |
| Domæneregistre (RDAP) | Får kun domænenavnet at se. | Uden for vores kontrol. |
| `checks` | Udfald, score og navnene på de tegn, der slog ud. Intet indhold, ingen adresser. | Uden grænse. |
| Loggen | Kun årsagen, når vi ikke svarer. Aldrig hvem. | 14 dage (én fil pr. dag). |
| Svarmailen | Sendes til borgeren via Mailgun. Citerer emne og afsender fra den mistænkelige mail. | Hos Mailgun som ovenfor. |
| Hjemmesiden | Sætter ingen cookies og gemmer intet om den besøgende. Siden har hverken login eller formularer. | Gemmes ikke. |
| Serveren | Ligger hos DigitalOcean i Frankfurt. Webserverens adgangslog er slået fra for sitet. Fejlloggen kan indeholde en besøgendes IP-adresse, når noget går galt. | Fejlloggen: ikke undersøgt. |

Nightwatch er ikke installeret i koden og modtager intet. Siden henter ingen skrifter eller scripts fra andre.

## Beslutninger

1. **Dataansvarlig er Deveo ApS**, CVR-nr. 38994778, med postadressen fra CVR-registret. Henvendelser går til `kontakt@erdetspam.dk`, som appen sender videre til Nicolais postkasse ([ADR 0020](../adr/0020-kontaktmails-sendes-videre-af-appen.md)). Den private adresse står ikke i repoet. Postadressen står ikke på siden endnu, se "Ikke afklaret".
2. **Retsgrundlaget er legitim interesse** (artikel 6, stk. 1, litra f) for både borgerens og andres oplysninger: at kunne give det svar, borgeren beder om, og at beskytte tjenesten mod misbrug. Samtykke er fravalgt, fordi det ikke kan indhentes fra dem, der er nævnt i mailen, og fordi en samtykkeboks er en hindring for målgruppen. Dem, der er nævnt i en videresendt mail, får ikke besked hver for sig (artikel 14, stk. 5, litra b). Teksten på siden er oplysningen.
3. **Offentlige sider sætter ingen cookies.** Session og cookies er slået fra for de offentlige sider. Så er der intet cookiebanner, og ingen IP-adresser i databasen. De rækker, der lå i `sessions` fra før, slettes af en migration. De lokale sider under `/preview` beholder deres formular.
4. **En fejlet mail slettes inden for et døgn.** Oprydningen køres hver time og fjerner alt over 12 timer.
5. **Loggen gemmes i 14 dage** (`LOG_STACK=daily`, som også er standard, når indstillingen mangler).
6. **Teksten lover "op til 30 dage" om Mailguns log.** Det holder uanset abonnement, og Mailguns egne sider er ikke enige om tallet (1 døgn på de små abonnementer, 30 dage på deres GDPR-side).
7. **Teksten får sin egen side, `/privatliv`.** Sidefoden linker til den, og forsiden får ét punkt under "Godt at vide": "Vi gemmer ikke din mail", med link. Svarmailen ændres ikke (ADR 0008: ingen links, og den må ikke blive længere).
8. **Statistikken beholdes uden tidsgrænse.** Den indeholder ingen personoplysninger.

## Hvad der er bygget

1. Siden `/privatliv` (`resources/views/privacy.blade.php`), skrevet ind i `config/seo.php`, så den er i sitemappet. Selskabets navn og CVR-nummer og kontaktadressen står i `config/erdetspam.php`.
2. Link i sidefoden og punktet "Vi gemmer ikke din mail" på forsiden. Links i løbende tekst har fået deres egen komponent, `x-ui.link`.
3. Offentlige sider uden session og cookies: de fem dele, der sætter cookies og starter en session, er taget ud af gruppen `web` i `bootstrap/app.php` og ligger i gruppen `stateful`, som kun de lokale sider under `/preview` bruger.
4. Oprydning af fejlede jobs hver time (`routes/console.php`), og `daily` som standard for loggen.
5. Test i `tests/Feature/PrivacyPageTest.php`: siden nævner selskabet, kontaktadressen og de tre firmaer, ingen offentlig side sætter en cookie, og en fejlet mail er væk inden for et døgn.

## Teksten på siden

> # Sådan passer vi på din mail
>
> Vi læser den mail, du sender, for at kunne svare dig. Når du har fået svar, sletter vi den. Vi bruger ikke din adresse til andet, og vi giver ikke dine oplysninger videre.
>
> ## Hvad sker der med mailen?
>
> 1. Du videresender en mail til tjek@erdetspam.dk.
> 2. Et program læser teksten og ser efter tegn på svindel. Ingen mennesker læser din mail.
> 3. Du får et svar på mail.
> 4. Mailen bliver slettet hos os, når svaret er sendt. Det sker som regel inden for få minutter.
>
> Står der noget om andre mennesker i mailen, bliver det behandlet på samme måde og slettet sammen med mailen.
>
> ## Hvad gemmer vi?
>
> - Vi gemmer ikke din mail og ikke din mailadresse.
> - Vi tæller, hvor mange mails vi har tjekket, og hvad svaret blev. Tallene kan ikke føres tilbage til dig.
> - Vi holder i et døgn øje med, hvor mange mails der kommer fra samme adresse, så tjenesten ikke bliver misbrugt. Vi gemmer ikke adressen, kun en kode, som ikke kan laves om til adressen igen.
> - Kan vi ikke svare med det samme, bliver mailen slettet senest et døgn efter.
>
> ## Hjemmesiden
>
> Hjemmesiden bruger ingen cookies og holder ikke øje med, hvad du trykker på.
>
> Som på alle hjemmesider ser vores server din IP-adresse, når du besøger siden. Det er det nummer, din internetforbindelse har. Vi gemmer den ikke, medmindre der sker en fejl på siden.
>
> ## Hvem hjælper os?
>
> Vi bruger tre firmaer til at drive tjenesten. De må kun bruge oplysningerne til at løse opgaven for os.
>
> - **Mailgun** modtager din mail og sender vores svar. De gemmer ikke mailens indhold. De gemmer en liste over afsender, modtager og emne i op til 30 dage.
> - **DigitalOcean** driver den server i Tyskland, hvor programmet kører.
> - **Cloudflare** beskytter hjemmesiden og den forbindelse, din mail kommer ind ad.
>
> Din mail bliver behandlet i EU. Firmaerne er amerikansk ejede og har forpligtet sig til at følge EU's regler, hvis oplysninger kommer uden for EU.
>
> ## Dine rettigheder
>
> Du kan altid skrive til os og spørge, hvad vi har om dig, eller bede os slette det. Fordi vi sletter mailen, når du har fået svar, har vi som regel ingenting. Er du utilfreds, kan du klage til Datatilsynet på datatilsynet.dk.
>
> ## Hvem står bag?
>
> erdetspam.dk drives af Deveo ApS, CVR-nr. 38994778. Skriv til kontakt@erdetspam.dk.
>
> Vi behandler oplysningerne, fordi det er nødvendigt for at give dig det svar, du beder om, og for at beskytte tjenesten mod misbrug (databeskyttelsesforordningens artikel 6, stk. 1, litra f).

## Hvad Nicolai gør

1. Intet for `kontakt@erdetspam.dk`: ruten i Mailgun dækker begge adresser, og appen sender kontaktmails videre (ADR 0020).
2. Sætter `LOG_STACK=daily` på serveren, hvor indstillingen står til `single`.
3. Gemmer en kopi af databehandleraftalerne. Mailguns (Sinch, version 8) og DigitalOceans er en del af vilkårene. Cloudflares er en del af hovedaftalen, men siden siger ikke klart, om den skal accepteres særskilt. Forges kunne ikke findes.
4. Skriver behandlingen ind i Deveos fortegnelse (artikel 30). Udkast kan laves ud fra tabellen ovenfor.

## Ikke afklaret

- **Følsomme oplysninger.** En videresendt mail kan indeholde hvad som helst, også CPR-numre og helbredsoplysninger. Vi beder ikke om dem, bruger dem ikke og sletter mailen med det samme, men legitim interesse alene dækker dem ikke. Forslag: teksten nævner det ikke, og en jurist ser på netop det punkt, før en partner anbefaler tjenesten.
- **Postadressen.** Adressen i CVR-registret er en privatadresse. Den står ikke på siden, før Nicolai har sagt til. Navn, CVR-nummer og kontaktadresse står der.
- **Hvor længe webserverens fejllog og Cloudflare gemmer IP-adresser**, og om Cloudflare gemmer noget af en mail, der passerer. Kræver et opslag på serveren og i Cloudflares vilkår.
- **Om der tages backup af databasen**, og hvor længe den gemmes. En backup kan indeholde en krypteret mail fra køen.
- **Hvad Mailgun gør, hvis vores server ikke svarer.** De prøver formentlig igen i en periode og har så mailen liggende så længe.
- **Om Forge er databehandler.** Forge har adgang til serveren, men modtager ingen mails.

## Uden for denne spec

AI-vurdering og besøgstal får hver deres afsnit i teksten, når de bygges. Begge sender oplysninger til en ny modtager, og besøgstal kan kræve samtykke.
