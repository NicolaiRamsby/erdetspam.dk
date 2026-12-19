# 0013: Vejledninger skrives efter producentens egen hjælp, uden skærmbilleder

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-vejledninger-pr-mailprogram.md](../specs/2026-12-19-vejledninger-pr-mailprogram.md).

## Kontekst

Siderne under `/videresend` fortæller, hvordan man videresender en mail i sit eget mailprogram. Knappen hedder og sidder forskelligt fra program til program, og programmerne skifter udseende flere gange om året. Vi har ikke selv alle programmerne på alle enheder. Alternativerne var skærmbilleder af hvert program, eller at skrive ud fra, hvad vi husker og tror.

## Beslutning

- Vejledningerne er tekst alene. Knapperne beskrives med ord: hvad der står på dem, hvor de sidder, og hvordan de ser ud.
- Hvad en knap hedder, hvordan den ser ud, og hvor den sidder, står kun på en side, hvis det er læst på producentens egen hjælpeside eller set i programmet. Kilderne står i [researchen](../research/2026-12-19-videresend-pr-mailprogram.md). Det, ingen kilde bærer, udelades, også når trinnet bliver mindre præcist af det.
- Hvert program står ét sted i koden, `config/guides.php`, med sine kilder og datoen for seneste kontrol. Siden viser datoen.
- Vejledningerne kontrolleres hvert år i oktober, når Apple har udsendt årets nye udgave til iPhone og iPad. Kontrollen har en fast plads i [arbejdslisten](../arbejdsliste.md).
- Et program uden en vejledning fra producenten får først sin egen side, når vi har set programmet. Indtil da dækkes det af de almindelige trin på `/videresend`.

## Hvorfor

- Et skærmbillede skal tages i hvert program på hver enhed, på dansk, og tages om, hver gang programmet skifter udseende. Et forældet billede viser en knap, der ikke findes, og så står læseren værre end uden billede.
- En forkert anvisning rammer hårdest hos den, der har sværest ved at finde knappen selv. Hellere et trin, der siger mindre, end et, der sender læseren det forkerte sted hen.
- Tekst kan læses op af en skærmlæser og forstørres uden at blive uskarp.
- Ét sted i koden betyder, at en kontrol er én fil, og at en test kan holde siderne og listen i trit.

## Konsekvenser

- Nogle trin siger kun, hvad knappen hedder, og ikke hvor den sidder. Det gælder især Outlook, hvor producentens danske hjælp er maskinoversat og uenig med sig selv.
- Kontrollen er håndarbejde en gang om året. Springes den over, viser siderne en gammel dato.
- Et nyt program kræver en kilde, vi har læst, og en linje i researchen.
- Skærmbilleder og video er ikke udelukket for altid, men de kræver en ny beslutning.
