# 0004: Vi svarer kun en bekræftet afsender

Dato: 18/12-2026. Valgt under bygningen, gælder indtil Nicolai ændrer det.

## Kontekst

Afsenderen på en mail kan forfalskes. Svarer tjenesten enhver afsender, kan den bruges til at sende mail til folk, der aldrig har skrevet til den, og to autosvar kan sende til hinanden i ring.

## Beslutning

- Vi svarer kun, når SPF eller DKIM bekræfter afsenderens domæne. Ellers intet svar.
- Vi svarer aldrig automatisk mail: autosvar, lister, bounces og vores eget domæne.
- Højst 20 svar pr. afsender pr. døgn.
- Et svar på vores egen svarmail vurderes ikke. Det får vejledningen i at videresende.

## Hvorfor

Princippet er, at vi kun svarer den, der har sendt mailen til os. Bekræftelsen er den eneste måde at vide det på.

## Konsekvenser

- Borgere hos små mailudbydere uden SPF og DKIM får intet svar og ingen forklaring. Det er åbent punkt 3 i [decisions.md](../decisions.md).
- Værnet afhænger af, at Mailgun mærker mailen med resultatet ([ADR 0002](0002-mailgun-eu-frem-for-egen-mailserver.md)).
