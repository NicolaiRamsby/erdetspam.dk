# 0007: Drift: Forge, Cloudflare og kø i databasen

Dato: 19/12-2026. Besluttet af Nicolai.

## Kontekst

Tjenesten er lille, gratis og drives af én person. Den skal køre et sted, hvor den ikke koster ekstra arbejde, og hvor et hul i den ikke giver adgang til andet.

## Beslutning

- Sitet ligger på en DigitalOcean-server styret med Laravel Forge, som eget site med egen systembruger (website isolation) og egen MySQL-database.
- Deploy sker ved git push. Forge henter koden med en deploy key, der kun gælder dette repo, ikke gennem en GitHub-konto med adgang til alle repos.
- Domænets navneservere ligger hos Cloudflare, og trafikken går gennem Cloudflare til serveren med et Cloudflare origin-certifikat.
- Køen ligger i databasen med én worker. Ikke Redis og Horizon.

## Hvorfor

- Egen systembruger betyder, at koden her ikke kan læse andre sites på serveren, og omvendt.
- En deploy key pr. repo begrænser skaden, hvis serveren bliver kompromitteret.
- Cloudflare skjuler serverens adresse og tager det meste uønskede trafik.
- Mængden er lille. En kø i databasen har ingen ekstra tjeneste, der skal passes, og Horizon kræver Redis.

## Konsekvenser

- Raw SQL skal stadig virke på både MySQL og PostgreSQL.
- Vokser mængden, eller skal køen overvåges, er skiftet til Redis og Horizon en indstilling og en proces, ikke en ombygning.
- Forges egen kontrol af certifikatet kan ikke godkende et origin-certifikat, fordi det kun er gyldigt mellem Cloudflare og serveren.
