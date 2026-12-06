# Konferencijų sistema · SD2

Arnas Aleksas Sidorovičius · PIT-23-I-NT

Laravel 12 konferencijų registracijos sistema. Duomenys saugomi SQLite duomenų bazėje.

## Paleidimas

Reikia PHP 8.2 ar naujesnio su PDO SQLite plėtiniu ir Composer. Projekto aplanke pirmą kartą vykdykite:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Naršyklėje atverkite http://127.0.0.1:8000. Terminalą su serveriu palikite atidarytą.
Jei projektas jau paruoštas, pakanka `php artisan serve`. Esamų `.env` ir duomenų bazės failų neperrašykite.

CSS ir JS jau yra `public` aplanke, todėl paleidimui Node.js nereikia. Pakeitus stilių ar JavaScript šaltinius: `npm ci --legacy-peer-deps`, tada `npm run build`.

## Demonstracinės paskyros

| Vaidmuo | El. paštas |
| --- | --- |
| Administratorius | admin@example.com |
| Darbuotojas | employee@example.com |
| Klientas | client@example.com |

Visų trijų demonstracinių paskyrų slaptažodis: `Slaptazodis123!`. Šios paskyros skirtos vietiniam darbo pristatymui.
Naują kliento paskyrą galima sukurti registracijos puslapyje.

## Funkcijos

- Klientas mato būsimas konferencijas ir gali į jas registruotis. Pakartotinė registracija nedubliuojama.
- Darbuotojas peržiūri visas konferencijas ir jų dalyvius. Duomenų keisti negali.
- Administratorius kuria ir redaguoja konferencijas, šalina dar neprasidėjusias konferencijas, redaguoja naudotojų vardus ir pavardes.
- Puslapių ir veiksmų prieiga tikrinama pagal prisijungusio naudotojo vaidmenį. Tekstai laikomi `lang/lt`.

Seeder sukuria tris paskyras ir tris konferencijas. Pradinės datos skaičiuojamos pirmą kartą kuriant įrašus. Pakartotinė `php artisan db:seed` komanda esamų konferencijų datų nekeičia. Laikas vertinamas pagal Europe/Vilnius.

## Patikra

```powershell
php artisan test
php artisan route:list --except-vendor -v
```

Testai naudoja atskirą SQLite duomenų bazę atmintyje ir nekeičia demonstracinių duomenų. Tikrinamas prisijungimas, paskyrų registracija, vaidmenų teisės, konferencijų valdymas ir dalyvių registracijos.

Jei Windows praneša apie užrakintą failą `storage/framework/views`, sustabdykite serverį, paleiskite `php artisan view:clear` ir vėl `php artisan serve`. Projektą patogiau išarchyvuoti į aplanką, kurio nesinchronizuoja OneDrive.

SD2 saugomas šakoje `sd2`, SD1 – `main`. Pradinė SD1 versija taip pat pasiekiama commit'u `69366b3`.
