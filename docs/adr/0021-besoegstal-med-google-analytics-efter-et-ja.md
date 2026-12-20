# 0021: Besøg tælles med Google Analytics, og kun efter et ja

Dato: 20/12-2026. Besluttet af Nicolai: Google Analytics med et spørgsmål om cookies. Hvordan spørgsmålet er bygget, er valgt under bygningen og gælder, indtil han ændrer det. Spec: [2026-12-20-besoegstal-og-sprogmodel.md](../specs/2026-12-20-besoegstal-og-sprogmodel.md). Erstatter [ADR 0010](0010-ingen-cookies-paa-offentlige-sider.md).

## Kontekst

Vi kan ikke se, hvor mange der bruger siden, eller hvilke sider de læser. ADR 0010 fravalgte cookies, fordi et spørgsmål om cookies er endnu en ting at tage stilling til for en læser, der i forvejen er usikker, og ligner de pop op-vinduer, vi lærer folk at være forsigtige med. Den sagde også, at besøgstal med cookies ville bryde beslutningen.

Alternativerne var måling uden cookies (fx Plausible eller Cloudflare Web Analytics), som ikke kræver et spørgsmål, og at nøjes med Search Console.

Google Analytics gemmer to cookies i browseren, og reglerne om cookies kræver et ja, før de sættes. Det skal være lige så let at sige nej som ja, og et ja skal kunne trækkes tilbage lige så let, som det blev givet.

## Beslutning

- Besøg tælles med Google Analytics 4. Måle-id'et står i `GOOGLE_ANALYTICS_ID`. Uden det er der hverken spørgsmål eller tælling.
- Siden spørger "Må vi tælle dit besøg?" med to ens knapper, "Ja tak" og "Nej tak". Spørgsmålet ligger nederst i vinduet, og hele siden kan bruges uden at svare.
- Intet hentes fra Google, og ingen cookie sættes, før der er svaret ja. Googles script lægges først ind på siden efter et ja.
- Svaret huskes i den besøgendes egen browser i et år, ja og nej lige længe.
- Nederst på alle sider står, hvad der er svaret, og "Skift dit valg om cookies". Et skift til nej sletter Googles cookies med det samme.
- Annoncer, tilpasning af annoncer og Google signals er slået fra i koden.
- Serveren sætter stadig ingen cookies og starter ingen session på offentlige sider. Den del af ADR 0010 gælder videre: gruppen `stateful` i `bootstrap/app.php` bruges kun af `/preview`.

## Hvorfor

- Nicolai har valgt Google Analytics frem for en måling uden cookies. Resten følger af det valg og af reglerne om cookies.
- Scriptet hentes først efter et ja, fordi den besøgendes IP-adresse ellers når Google, før nogen har sagt ja til noget.
- De to knapper er ens og uden grøn, fordi en grøn "Ja tak" ville skubbe folk mod ja, og fordi siden højst har én grøn knap pr. skærmbillede.
- Svaret gemmes i browseren og ikke i en cookie fra serveren. Så holder serveren sig helt fri af cookies, og at huske et svar på spørgsmålet kræver ikke selv et ja.
- Et nej huskes lige så længe som et ja. Ellers bliver den, der siger nej, spurgt igen og igen.

## Konsekvenser

- "Ingen cookies" gælder ikke længere uden forbehold. `/privatliv` siger det kun, mens besøg ikke tælles.
- Siden har fået et spørgsmål, som ADR 0010 ville undgå. På en telefon fylder det godt en tredjedel af skærmen ved første besøg.
- Tallene bliver for lave: den, der siger nej eller ikke svarer, tælles ikke.
- Google er en ny modtager og et amerikansk firma. Det står på `/privatliv`, og behandlingen skal ind i Deveos fortegnelse.
- I Google Analytics skal datadeling med Googles andre produkter og Google signals være slået fra. Koden slår dem også fra, men indstillingen i Google er den, der gælder for kontoen.
- Ændres teksten i spørgsmålet eller det, der tælles, gemmes nye skærmbilleder i `docs/samtykke/`, og de, der har svaret, skal spørges igen (nøglen i `resources/js/consent.js` skifter navn).
- `tests/Feature/ConsentTest.php` fejler, hvis serveren selv sender Googles script eller en cookie, eller hvis de to knapper ikke længere er ens.
