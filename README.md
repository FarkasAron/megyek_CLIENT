# Megyék és városok – kliens

Laravel (Blade, sima HTML + CSS) webes kliens a `megyek_REST_API` projekthez. Nincs saját adatbázisa: minden adatot a REST API-tól kér le HTTP-n (Laravel `Http` kliens), a Sanctum tokent a sessionben tárolja.

## Funkciók

- **Városok:** lista lapozva, keresés névre, szűrés megyére, oldalankénti elemszám, részletező oldal, létrehozás, szerkesztés, törlés
- **Megyék:** lista összlakossággal és címerrel, keresés, részletező oldal a megye városaival, létrehozás, szerkesztés, törlés
- **Bejelentkezés / kijelentkezés:** az olvasás publikus, az írási műveletekhez (és a hozzájuk tartozó gombokhoz) bejelentkezés kell
- **Hibakezelés:** a szerver validációs hibái (422) a mezők alatt jelennek meg, megye törlése városokkal (409) hibaüzenetet ad, lejárt token (401) esetén újra be kell lépni, ha az API nem érhető el, külön hibaoldal jelenik meg

## Futtatás

1. Indítsd el az API-t (és a MySQL-t): `cd ../megyek_REST_API && php artisan serve` (http://localhost:8000)
2. A kliens:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --port=8001
```

Megnyitás: http://localhost:8001. Teszt felhasználó: `test@example.com` / `password`.

Az API címe a `.env`-ben állítható: `API_URL=http://localhost:8000/api`.

## Felépítés

- `app/Services/MegyekApi.php`: az API-hívások központi helye (token, időtúllépés, 401 és hálózati hibák)
- `app/Http/Controllers/`: `AuthController`, `CityController`, `CountyController`
- `app/Http/Middleware/RequireApiToken.php`: bejelentkezéshez kötött útvonalak
- `resources/views/`: Blade nézetek, `public/css/app.css`: stílus
