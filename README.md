# Megyék és városok – kliens

Laravel (Blade, sima HTML + CSS) webes kliens a `megyek_REST_API` projekthez. Nincs saját adatbázisa: minden adatot a REST API-tól kér le HTTP-n (Laravel `Http` kliens), a Sanctum tokent a sessionben tárolja.

## Funkciók

A tananyag (Laravel REST API kliens) felépítését követi.

- **Városok:** lista, keresés névre (`needle`), részletező oldal, létrehozás, szerkesztés, törlés
- **Megyék:** lista összlakossággal és címerrel, keresés (`needle`), részletező oldal a megye városaival, létrehozás, szerkesztés, törlés
- **Bejelentkezés / kijelentkezés:** az olvasás publikus, az adatmódosító műveletekhez bejelentkezés kell (a token a sessionben, `api_token` kulccsal)
- Hibánál és sikeres műveletnél flash üzenet (`error` / `success`)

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

- `config/services.php` + `.env` (`API_URL`): az API címe
- `app/Providers/AppServiceProvider.php`: `Http::api()` makró (alapcím + `Accept: application/json`)
- `app/Http/Controllers/`: `AuthController`, `CityController`, `CountyController` (`Http::api()` hívások, `getCities` / `getCity` / `getCounties` / `getCounty` segédfüggvények)
- `app/Http/Middleware/RequireApiToken.php`: az adatmódosító útvonalak csak bejelentkezve érhetők el
- `resources/views/`: Blade nézetek, `public/css/app.css`: stílus
