# Konferencijų sistema – SD1

Arnas Aleksas Sidorovičius, PIT-23-I-NT

Svetainių kūrimo technologijų pirmas savarankiškas darbas. Projektas sukurtas naudojant Laravel 12.

## Sistemos funkcijos

- Klientas gali peržiūrėti būsimas konferencijas ir į jas užsiregistruoti.
- Darbuotojas mato visas konferencijas ir užsiregistravusių dalyvių sąrašus.
- Administratorius gali kurti, redaguoti ir trinti konferencijas bei redaguoti naudotojų duomenis.
- Jau įvykusių konferencijų trinti negalima.
- Formų duomenys tikrinami serveryje, o klaidos parodomos prie laukų.

Šiame etape nėra prisijungimo ir duomenų bazės. Naudojami demonstraciniai duomenys, o pakeitimai saugomi serverio sesijoje. Kitoje naršyklės sesijoje šie pakeitimai nebus matomi.

## Naudotos technologijos

- Laravel 12 ir PHP
- Blade šablonai
- Bootstrap – puslapių stiliui
- flatpickr – datos pasirinkimui
- NPM ir Laravel Mix – CSS ir JavaScript failams surinkti

## Paleidimas

Reikalingas PHP 8.2 ar naujesnis, suderinamas su projekto priklausomybėmis, ir Composer.

Pirmą kartą paleidžiant projektą, `conferences` aplanke vykdomos komandos:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Naršyklėje atidaromas terminale parodytas adresas, dažniausiai:
http://127.0.0.1:8000

Jei projektas jau paruoštas, pakanka `php artisan serve`.

Duomenų bazės migracijų vykdyti nereikia. Surinkti CSS ir JavaScript failai yra `public` aplanke.

Pakeitus stilius ar JavaScript kodą, failai surenkami iš naujo:

```powershell
npm ci --legacy-peer-deps
npm run build
```

## Patikra

Maršrutų sąrašas:

```powershell
php artisan route:list --except-vendor
```

Automatiniai testai:

```powershell
php artisan test
```
