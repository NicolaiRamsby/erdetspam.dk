# 0010: Ingen cookies på offentlige sider

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-privatlivstekst.md](../specs/2026-12-19-privatlivstekst.md).

Status: Erstattet af [0021](0021-besoegstal-med-google-analytics-efter-et-ja.md) 20/12-2026. Serveren sætter stadig ingen cookies, men Google Analytics gør det efter et ja.

## Kontekst

Rammeværket starter som standard en session for hver besøgende. Forsiden satte derfor to cookies og gemte den besøgendes IP-adresse og browser i databasen, selv om siden hverken har login eller formularer.

## Beslutning

- De offentlige sider starter ingen session og sætter ingen cookies.
- De fem dele af rammeværket, der gør det, er taget ud af gruppen `web` og ligger i gruppen `stateful` (`bootstrap/app.php`). Kun de lokale sider under `/preview` bruger den, fordi testsiden har en formular.
- De rækker, der lå i `sessions` fra før, slettes af en migration.

## Hvorfor

- Uden cookies er der intet cookiebanner. Et banner er endnu en ting at tage stilling til for en læser, der i forvejen er usikker, og det ligner de pop op-vinduer, vi lærer folk at være forsigtige med.
- Privatlivsteksten kan sige "ingen cookies" uden forbehold.
- Ingen IP-adresser i databasen betyder, at der ikke er noget at slette, udlevere eller miste.

## Konsekvenser

- En offentlig side med en formular, et login eller en besked, der skal huskes fra ét sideskift til det næste, skal bruge gruppen `stateful`, og så gælder "ingen cookies" ikke længere for den side. Det kræver en ny beslutning og en rettelse af teksten på `/privatliv`.
- Besøgstal med cookies (fx Google Analytics) kræver samtykke og bryder denne beslutning. Det afgøres i specen for besøgstal.
- `tests/Feature/PrivacyPageTest.php` fejler, hvis en side i sitemappet eller selve sitemappet sætter en cookie.
