# 0020: Mails til kontaktadressen sendes videre af appen

Dato: 19/12-2026. Besluttet af Nicolai. Bygger videre på [ADR 0002](0002-mailgun-eu-frem-for-egen-mailserver.md), [ADR 0005](0005-indsendte-mails-gemmes-ikke.md) og [ADR 0019](0019-beskeder-om-drift-som-mail.md).

## Kontekst

`/privatliv` og `/spoergsmaal` beder folk skrive til `kontakt@erdetspam.dk`, men en mail til den adresse endte ingen steder. Abonnementet hos Mailgun giver én rute, og den bruges af `tjek@erdetspam.dk`.

Alternativerne var et større abonnement hos Mailgun, en anden kontaktadresse på siderne, at lade den ene rute sende en kopi til en postkasse, eller at lade appen sende kontaktmails videre. Specen står i [specs/2026-12-19-kontaktmails-sendes-videre.md](../specs/2026-12-19-kontaktmails-sendes-videre.md).

## Beslutning

- Den ene rute i Mailgun dækker begge adresser og peger kun på appen.
- Appen ser på modtageren. En mail til kontaktadressen sendes videre til samme adresse som beskederne om driften. Alt andet vurderes som før.
- Videresendelsen er en ny mail med afsenderens adresse, emnet og mailens tekst. Svar går til den, der skrev. HTML og vedhæftede filer tages ikke med.
- Kontrollen ved døren er den samme som for `tjek@`: en afsender, der ikke er bekræftet, automatiske mails og en afsender over sin grænse sendes ikke videre.
- Mailen gemmes ikke, tælles ikke med i tallene over vurderinger og får intet automatisk svar.

## Hvorfor

- Et større abonnement koster penge hver måned for én adresse, der sjældent får post.
- En anden adresse på siderne er enten en privat adresse, som så står offentligt, eller en postkasse et nyt sted, der skal holdes øje med.
- En rute, der også sender en kopi til en postkasse, kan ikke skelne mellem de to adresser. Så ville hver mistænkelig mail fra en borger også lande i postkassen, og det bryder løftet om, at indsendte mails ikke gemmes.
- Det, vi sender videre, sendes fra vores domæne. Sender vi spam videre, skader det de svar, tjenesten sender. Derfor samme kontrol som for `tjek@`.

## Konsekvenser

- En ægte henvendelse fra et mailsystem uden SPF eller DKIM går tabt, uden at afsenderen får det at vide.
- Er appen eller køen nede, kommer en kontaktmail ikke frem, før den virker igen. Fejler afsendelsen alle forsøg, slettes mailen efter 12 timer, og beskeden om driften siger, at en mail til kontaktadressen ikke blev sendt videre.
- En mail til kontaktadressen tæller med i afsenderens og tjenestens grænser.
- Koden skal være ude, før ruten udvides. Ellers får den, der skriver til kontaktadressen, en vurdering af sin egen mail.
- `/privatliv` skal sige, hvad der sker med en mail til kontaktadressen. Det hører til arbejdet med at gøre privatlivsteksten færdig.
