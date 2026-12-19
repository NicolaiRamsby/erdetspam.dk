# 0012: Eksemplerne på svindelmails skriver vi selv

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-indholdssider.md](../specs/2026-12-19-indholdssider.md).

## Kontekst

Siderne under `/svindelmails` skal vise, hvordan en falsk mail ser ud. Rigtige mails må ikke ligge i repoet, som er offentligt, og en side, der viser en svindelmail med logo og link, kan selv blive forvekslet med den.

## Beslutning

- Hvert eksempel er skrevet af os. Ingen rigtige mails og ingen skærmbilleder af dem.
- Ingen logoer og ingen billeder.
- Intet i eksemplet kan trykkes på. Knappen i den falske mail vises som en stiplet ramme med en linje om, hvor den ville føre hen.
- Adresser i eksemplet ender på `.example`, som ingen kan registrere.
- Navnene PostNord, Skattestyrelsen og MitID står i teksten, fordi det er dem, folk søger på.
- Eksemplet er mærket "Eksempel på en falsk mail" og står i en stiplet ramme, så det ikke ligner sidens egen tekst.

## Hvorfor

- En rigtig mail indeholder andres navne, adresser og links, og dem må vi hverken gemme eller vise.
- Et link eller et domæne fra en rigtig svindelmail kan stadig virke. Det må en læser aldrig kunne nå fra vores side.
- Et opdigtet eksempel kan vise netop de tegn, vi forklarer, og ikke andet.
- Uden logoer efterligner vi ikke nogen, og siden kan ikke bruges som skabelon.

## Konsekvenser

- Eksemplerne ligner ikke en bestemt mail, læseren har fået. Teksten under dem skal derfor forklare tegnene, ikke ordlyden.
- De røde tal i eksemplet er den eneste brug af rød uden for de fire svar, se [design.md](../design.md).
- `tests/Feature/ContentPagesTest.php` fejler, hvis et eksempel får et link, en knap eller et billede, eller en adresse, der ikke ender på `.example`.
- En ny type svindelmail får et nyt opdigtet eksempel efter samme regler.
