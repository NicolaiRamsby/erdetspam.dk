# erdetspam.dk

Gratis værktøj, der hjælper med at vurdere, om en mail er svindel. Man videresender mailen til en adresse og får et svar tilbage med en vurdering og hvad man skal gøre nu.

Ikke-kommercielt, uden reklamer. Bygget i Laravel.

## Kom i gang lokalt

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
php artisan serve
```

På `/preview/test` kan en videresendt mail indsættes som tekst, så man ser hvad der findes i den, og det svar der ville blive sendt. De fem svarmails kan også ses på `/preview/mail/fraud` (også `caution`, `marketing`, `no_signs`, `unreadable`). Designguiden står på `/preview/design`.

```bash
./vendor/bin/pest
```

Status og beslutninger: [docs/STATE.md](docs/STATE.md) og [docs/decisions.md](docs/decisions.md).
