# 0001: Faste tegn vurderer først, AI kommer senere

Dato: 18/12-2026, udvidet 19/12-2026. Besluttet af Nicolai.

## Kontekst

En mail kan vurderes med faste tegn (afsenderen udgiver sig for et kendt firma, mailen presser og kræver penge, domænet er helt nyt) eller af en sprogmodel. En model fanger mere, men mailen er skrevet af en, der vil snyde, og den indeholder andres personoplysninger.

## Beslutning

Første udgave vurderer kun med faste tegn. AI er ikke med.

AI-vurdering bygges senere. Udgangspunktet 18/12 var AI ved tvivl, via OpenAI i EU. 19/12 blev det åbnet, at det kan blive et ekstra lag eller en kontakt, Nicolai styrer (faste tegn, AI eller begge dele). Formen vælges i en spec, se [arbejdslisten](../arbejdsliste.md).

## Hvorfor

- Faste tegn kan forklares. Hvert tegn har en sætning, borgeren forstår, og den står i svaret.
- I testen mod rigtige mails fangede de faste tegn alle 6 svindelmails og beskyldte ingen af de 13 ægte.
- Intet mailindhold forlader serveren, så privatlivsspørgsmålet er mindre, mens det ikke er afklaret.
- Faste tegn kan ikke overtales af teksten i en mail. Det kan en model.

## Konsekvenser

- Svindel, der ikke ligner de kendte mønstre, ender som "Ingen tegn på svindel".
- Mails, der næsten kun er et billede, kan ikke vurderes.
- Når AI bygges, gælder [ADR 0003](0003-indsendt-mail-er-fjendtlige-data.md) og [ADR 0006](0006-fire-udfald-og-aldrig-sikker.md) stadig.
