# Mails til kontaktadressen sendes videre til Nicolai

Status: Implementeret

Dato: 19/12-2026. En del af punktet "Drift ryddes op" i [arbejdslisten](../arbejdsliste.md). Nicolai bad om, at `kontakt@erdetspam.dk` bliver viderestillet til hans egen postkasse.

## Hvorfor

`/privatliv` og `/spoergsmaal` beder folk skrive til `kontakt@erdetspam.dk`. I dag ender en mail til den adresse ingen steder: Mailgun har ingen rute for den.

Det oplagte, en rute i Mailgun, der sender adressen videre, kan ikke lade sig gøre. Abonnementet giver én rute, og den bruges af `tjek@erdetspam.dk`. Et forsøg på at oprette en rute mere blev afvist.

## Sådan er det i dag

Kortlagt i koden 19/12-2026.

- Ruten i Mailgun matcher kun `tjek@erdetspam.dk` og sender mailen til `/api/mailgun/inbound`.
- `MailgunInboundController` ser ikke på, hvilken adresse mailen var sendt til. Alt, der kommer ind, bliver vurderet og besvaret som en mistænkelig mail.
- Driftsbeskederne sendes til adressen i `ERDETSPAM_ALERT_ADDRESS`, som er Nicolais postkasse. Den private adresse står ikke i repoet.

## Beslutninger

Godkendt af Nicolai 19/12-2026. Begrundelsen står i [ADR 0020](../adr/0020-kontaktmails-sendes-videre-af-appen.md).

1. **Den ene rute dækker begge adresser.** Ruten i Mailgun udvides til at matche `tjek@` og `kontakt@` og peger stadig kun på appen.
2. **Appen ser på modtageren.** En mail til kontaktadressen (`erdetspam.contact_address`) sendes videre. Alt andet vurderes som i dag.
3. **Den sendes til samme adresse som driftsbeskederne** (`ERDETSPAM_ALERT_ADDRESS`). Ingen ny indstilling. Er adressen tom, sendes intet.
4. **Videresendelsen er en ny mail i samme skabelon som driftsbeskederne:** hvem der skrev, emnet og mailens tekst. "Svar" i mailprogrammet går til den, der skrev (Reply-To). Kun tekstudgaven tages med, ikke mailens HTML og ingen vedhæftede filer.
5. **Samme kontrol ved døren som for `tjek@`.** En afsender, der ikke er bekræftet, automatiske mails og en afsender over sin grænse sendes ikke videre. Ellers ville spam til kontaktadressen blive sendt ud fra vores domæne og skade de svar, tjenesten sender. Prisen er, at en ægte henvendelse fra et dårligt opsat mailsystem kan gå tabt.
6. **Mailen gemmes ikke.** Den ligger krypteret i køen, til den er sendt, og slettes derefter. Fejler afsendelsen tre gange, slettes den inden for 12 timer, og timebeskeden om fejlede job fortæller det. Loggen siger aldrig, hvem der skrev.
7. **Kontaktmails tælles ikke med** i de daglige tal over vurderinger, og de får intet automatisk svar.

## Rækkefølge i drift

Koden skal være ude, før ruten udvides. Ellers får en, der skriver til kontaktadressen, en vurdering af sin egen mail.

## Ikke med

- Hvad `/privatliv` skal sige om en mail til kontaktadressen. Det hører til punktet om at gøre privatlivsteksten færdig.
- Et større abonnement hos Mailgun eller en anden kontaktadresse. Begge er fravalgt, se ADR 0020.

## Sådan afprøves det

- Pest: en mail til kontaktadressen bliver sendt videre med Reply-To og får ingen vurdering, en mail til `tjek@` behandles som før, en ubekræftet afsender sendes ikke videre, og en tom adresse sender intet.
- I drift: en mail til `kontakt@erdetspam.dk` lander i Nicolais postkasse, og en mail til `tjek@` får stadig sit svar.
