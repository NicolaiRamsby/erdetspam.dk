# SEO-grundlag i koden

Status: Implementeret

Dato: 19/12-2026. Første punkt under "Bliv fundet på Google" i [arbejdslisten](../arbejdsliste.md).

## Hvorfor

Forsiden er hurtig og læsbar for en søgemaskine, men den fortæller ikke, hvilke sider der findes, hvilken adresse der er den rigtige, eller hvordan et link til siden skal se ud, når det deles. Fanebladet har intet ikon, fordi `favicon.ico` er en tom fil.

Målt 19/12-2026 på erdetspam.dk: Lighthouse på mobil giver 100 i ydelse, tilgængelighed, god praksis og SEO. `/sitemap.xml` svarer 404. Sidens CSS, JavaScript og skrifter har en cachetid på 4 timer.

## Hvad der bygges

1. **Sitemap.** `/sitemap.xml` lister sidens offentlige sider. Listen står ét sted i koden, og en test fejler, hvis en offentlig side mangler i den. `robots.txt` peger på sitemappet.
2. **Canonical.** Hver side siger i `<head>`, hvilken adresse der er dens rigtige, uden parametre.
3. **Delingsdata.** Open Graph-felter (titel, beskrivelse, adresse, sprog, navn og billede), så et link til siden vises med overskrift og billede på Facebook, i Messenger og i en sms.
4. **Delingsbillede.** Ét billede på 1200 x 630 px i sidens egne farver og skrift: mærket, navnet og sætningen "Er du i tvivl om en mail?". Billedet laves af en lokal side under `/preview`, så det kan laves om, når designet ændres.
5. **Favicon.** Mærket (konvolutten med spørgsmålstegn i den grønne cirkel) som SVG, som `favicon.ico` til ældre browsere og som ikon til hjemmeskærmen på en telefon.

Alt lægges i `x-ui.layout`, så nye sider får det med uden at gøre noget.

## Hvad Nicolai gør

6. **Lang cachetid på sidens filer.** Filerne under `/build/` har et fingeraftryk i navnet og kan gemmes i et år. Det er sat i sitets Nginx-opsætning i Forge. De tre sikkerhedsheaders gentages, fordi `add_header` i en `location` fjerner dem, der er sat for hele sitet:

   ```nginx
   location /build/ {
       expires 1y;
       add_header Cache-Control "public, immutable";
       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-XSS-Protection "1; mode=block";
       add_header X-Content-Type-Options "nosniff";
       access_log off;
   }
   ```

7. **Push.** Derefter er domænet verificeret i Google Search Console, og sitemappet er indsendt der.

## Valg

- **Adresserne i sitemap og canonical kommer fra forespørgslen, ikke fra `APP_URL`.** `APP_URL` på serveren er stadig uden https (står under drift på arbejdslisten), og `www` sendes allerede videre til adressen uden `www`.
- **Ingen pakke til sitemap.** Siden har én side, og der kommer en håndfuld mere. En liste og en visning er nok.
- **Ingen strukturerede data (JSON-LD) nu.** De giver først mening sammen med siderne om svindeltyper og spørgsmål og svar.
- **Forsidens tekst og overskrifter ændres ikke.** Titel og beskrivelse er i orden.

## Sådan er det bygget

- `config/seo.php`: listen over offentlige sider og delingsbilledets mål.
- `routes/web.php` + `resources/views/sitemap.blade.php`: `/sitemap.xml`. `public/robots.txt` peger på den.
- `resources/views/components/ui/head-meta.blade.php`: canonical, delingsdata og ikoner. Hentes af `x-ui.layout`.
- `public/favicon.svg`, `favicon.ico`, `apple-touch-icon.png` og `share.png`. Hvordan de laves om, står i [design.md](../design.md).
- `tests/Feature/SeoTest.php`: sitemap, canonical, delingsdata, og at en ny offentlig side står på listen.

Lokalt giver Lighthouse 100 i SEO, tilgængelighed og god praksis med ændringerne.
