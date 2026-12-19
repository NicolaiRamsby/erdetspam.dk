# 0011: Numre og hjælp står på siden, ikke i svarmailen

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-indholdssider.md](../specs/2026-12-19-indholdssider.md).

## Kontekst

Den, der allerede har klikket på et link eller skrevet sine oplysninger, fik kun rådet "ring selv til din bank". Spørgsmålet, om svaret skulle henvise til konkrete hjælpetjenester, stod åbent i [decisions.md](../decisions.md). Svarmailen har ingen links og ingen telefonnumre ([ADR 0008](0008-svarmailens-form.md)), og et forkert nummer i en mail kan ikke rettes, når den er sendt.

## Beslutning

- Numre og links til hjælp står på siden `/hjaelp`. Svarmailen ændres ikke.
- Hvert nummer står ét sted i koden, `config/help.php`, sammen med åbningstid, kilde og datoen for seneste kontrol. Siden læser derfra og viser datoen.
- Ved hvert nummer står et link til det sted, hvor nummeret er hentet, så læseren selv kan se det hos afsenderen.
- Kun oplysninger, vi selv har læst på organisationens egen side, kommer med. Kilderne står i [researchen](../research/2026-12-19-svindeltyper-og-hjaelp.md).
- Numrene kontrolleres hver tredje måned. Kontrollen har en fast plads i [arbejdslisten](../arbejdsliste.md).

## Hvorfor

- En side kan rettes samme dag, et nummer skifter. En mail, der ligger i en indbakke, kan ikke.
- Svarmailen skal være kort, og den, der ikke har klikket, har ikke brug for numrene.
- Vi lærer folk ikke at stole på et nummer i en mail. Så sender vi ikke selv et.
- Ét sted i koden betyder, at en kontrol er én fil, og at en test kan holde siden og listen i trit.

## Konsekvenser

- Svarmailen siger stadig kun "ring selv". Vejen til numrene går over forsiden og menuen.
- Kontrollen er håndarbejde hver tredje måned. Springes den over, viser siden en gammel dato.
- `tests/Feature/ContentPagesTest.php` fejler, hvis et nummer skrives direkte i teksten på `/hjaelp` i stedet for i `config/help.php`.
- Et nyt nummer kræver en kilde, vi har læst, og en linje i researchen.
