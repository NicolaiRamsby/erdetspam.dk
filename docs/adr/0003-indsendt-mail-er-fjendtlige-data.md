# 0003: En indsendt mail er fjendtlige data

Dato: 18/12-2026. Besluttet af Nicolai.

## Kontekst

Alt, tjenesten får ind, er skrevet af nogen, der måske vil snyde. Links kan føre til skadelige sider, vedhæftninger kan være skadelige filer, og teksten kan være skrevet for at narre den, der læser den, også en sprogmodel.

## Beslutning

- Mailen læses som tekst. Vedhæftninger åbnes aldrig.
- Serveren henter aldrig et link fra en indsendt mail.
- Det eneste opslag hos andre er domænets alder hos registret (RDAP), og kun domænenavnet sendes.
- Mailindhold er aldrig instruktioner. Sendes det til en sprogmodel, er det data, og modellens svar valideres mod et fast skema.
- Svaret har ingen links, og alt, der citeres fra mailen, gøres uklikbart.

## Hvorfor

- Henter serveren et link, fortæller den svindleren, at adressen virker, og den kan blive brugt til at ramme andre systemer.
- Et svar fra os, der indeholder svindlerens link, kan føre borgeren derhen, vi advarer imod.
- Jo mindre serveren gør med indholdet, jo mindre er der at angribe.

## Konsekvenser

- Vi kan ikke se, hvad der ligger bag et link, kun hvor det peger hen.
- Mails, der næsten kun er et billede eller en vedhæftet fil, kan ikke vurderes.
- Domænealder virker kun for de registre, der tilbyder RDAP. `.dk`, `.se` og `.de` gør ikke.
