# 0009: Dataansvar og retsgrundlag

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-privatlivstekst.md](../specs/2026-12-19-privatlivstekst.md).

## Kontekst

En videresendt mail indeholder borgerens egen adresse og ofte oplysninger om andre: den, mailen udgiver sig for at være fra, og dem, der er nævnt i den. Siden sagde ikke, hvem der står bag, hvad der sker med mailen, eller hvor længe noget gemmes. Uden det kan adressen ikke deles, og en partner kan ikke anbefale tjenesten.

## Beslutning

- Dataansvarlig er Deveo ApS, CVR-nr. 38994778. Henvendelser går til `kontakt@erdetspam.dk`.
- Retsgrundlaget er legitim interesse (databeskyttelsesforordningens artikel 6, stk. 1, litra f): at give det svar, borgeren beder om, og at beskytte tjenesten mod misbrug. Det gælder både borgerens og andres oplysninger.
- Dem, der er nævnt i en videresendt mail, får ikke besked hver for sig (artikel 14, stk. 5, litra b). Teksten på `/privatliv` er oplysningen.
- En mail, der ikke kan behandles, er væk inden for et døgn: fejlede jobs ryddes hver time for alt over 12 timer.
- Loggen gemmes i 14 dage. Den indeholder kun årsagen, når vi ikke svarer, aldrig hvem.
- Teksten lover "op til 30 dage" om Mailguns liste over afsender, modtager og emne.
- Tallene over udfald, score og tegn gemmes uden tidsgrænse. De indeholder ingen personoplysninger.
- Teksten har sin egen side, `/privatliv`, med link fra sidefoden og fra forsiden. Svarmailen ændres ikke.

## Hvorfor

- Et selskab som dataansvarlig giver læseren og en partner en adresse at holde fast i, og det holder Nicolais private mailadresse ude af siden og repoet.
- Samtykke kan ikke indhentes fra dem, der er nævnt i mailen, og en samtykkeboks er en hindring for netop den målgruppe, tjenesten er til for. Borgeren sender selv mailen for at få et svar, og vi bruger den ikke til andet.
- At finde og skrive til dem, der er nævnt i en mail, ville kræve, at vi gemte og læste mailen. Det er det modsatte af [ADR 0005](0005-indsendte-mails-gemmes-ikke.md).
- "Vi sletter mailen" skal også gælde, når noget går galt. Før kunne en fejlet mail ligge krypteret i op til to døgn.
- Mailguns egne sider er ikke enige om, hvor længe listen gemmes (1 døgn på de små abonnementer, 30 dage på deres side om GDPR). 30 dage holder uanset abonnement.
- Svarmailen har ingen links og må ikke blive længere ([ADR 0008](0008-svarmailens-form.md)).

## Konsekvenser

- Deveo ApS skal have behandlingen i sin fortegnelse (artikel 30) og en kopi af databehandleraftalerne med Mailgun, DigitalOcean og Cloudflare.
- Legitim interesse alene dækker ikke følsomme oplysninger som helbred og CPR-numre, som en videresendt mail kan indeholde. Vi beder ikke om dem, bruger dem ikke og sletter mailen med det samme, men en jurist skal se på det punkt, før en partner anbefaler tjenesten.
- Teksten skal følge med, hver gang oplysninger får en ny modtager. AI-vurdering og besøgstal får hver deres afsnit, når de bygges.
- `tests/Feature/PrivacyPageTest.php` fejler, hvis oprydningen af fejlede jobs ikke længere holder løftet om et døgn.
