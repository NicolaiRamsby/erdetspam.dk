# 0005: Indsendte mails gemmes ikke

Dato: 18/12-2026. Valgt under bygningen, gælder indtil Nicolai ændrer det.

## Kontekst

En videresendt mail indeholder borgerens egne oplysninger og ofte også andres. Tjenesten har ikke brug for mailen, når svaret er sendt.

## Beslutning

Mailen ligger kun i køen, mens den venter på at blive vurderet, og jobbet er krypteret. Bagefter gemmes kun udfald, score og hvilke tegn der slog ud. Ingen tekst, intet emne og ingen adresser.

## Hvorfor

- Det, vi ikke har, kan ikke lække og skal ikke slettes, udleveres eller forklares.
- Tallene er nok til at se, hvordan tjenesten bruges, og om tegnene rammer.

## Konsekvenser

- En forkert vurdering kan ikke undersøges bagefter, medmindre borgeren sender mailen igen.
- Rigtige mails til test ligger kun lokalt i `tests/fixtures/private/`, som ikke er i git.
- Mailgun gemmer sin egen kopi i en periode. Det er ikke afklaret, hvor længe.
