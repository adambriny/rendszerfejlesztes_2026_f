# Fejlesztői útmutató - Mancs Menhely

## 1. A projektről
   A projekt egy PHP alapú weboldal, amely célja a regisztrált felhasználók könnyebben örökbefogadhassanak kisállatokat. Emellett a MySql-t használja adatbázishoz, amely eltárolja a felhasználói, a kisállatok és az örökbefogadások státuszának adatait.

## 2. Adatbázis beállítása
   A projekt adatbázis beállításához győződjön meg róla, hogy ezek az előfeltételek megvannak:
    
  ### 1. A Git felületén letölti és kinyissa a rendszerfejlesztes_2026_f-main-t:
  - Code -> Download zip -> Az összes kibontása
  
  ### 2. Töltse le az XAMPP-et, ha még nincs meg: 
  - [apachefriends.org](https://www.apachefriends.org/download.html)

  ### 3. A rendszerfejlesztes_2026_f-main mappát tegye bele az XAMPP htdocs-ba:
  - A letöltött rendszerfejlesztes_2026_f-main mappát másolja ki
  - Menjen bele az XAMPP htdocs mappájába `(C:\xampp\htdocs\)`
  - Illessze bele a rendszerfejlesztes_2026_f-main mappát

  ### 4. Indítsa el az XAMPP-ot:
  - Indítás után nyomja meg a "Start" gombot az Apache-hoz 
  - Nyomja meg a "Start" gombot a MySql-hez
  - Nyomja meg az "Admin" gombot a MySql-nél
  - Ha minden rendben, akkor a [phpMyAdmin felületét](http://localhost/phpmyadmin)-t fogja látni

  ### 5. Adatbázis importálása:
  - A phpMyAdmin felületén keresse meg az "importálás" gombot és kattintson rá
  - Válassza ki a kisallatmenhely.sql fájlt az XAMPP htdocs helyéröl `(C:\xampp\htdocs\rendszerfejlesztes_2026_f-main\rendszerfejlesztes_2026_f-main\database)`
  - Az adatbázist importálja az "importálás" gombbal

  ### 6. A weboldal megnyitása:
  - Nyissa meg a http://localhost/ + mappa név (pl. [http://localhost/kisall ](http://localhost/kisallatmenhely/))

## Teszt belépések
| Szerep | E-mail | Jelszó |
|---|---|---|
| Admin | admin@kisallatmenhely.hu | Admin123! |
| Felhasználó | teszt@kisallatmenhely.hu | Teszt123! |
| Felhasználó | anna@kisallatmenhely.hu | Teszt123! |

## Mappaszerkezet
- `index.php`, `allatok.php`, `allat.php` – főoldal, állatlista, adatlap + örökbefogadási kérelem
- `regisztracio.php`, `belepes.php`, `kilepes.php` – felhasználókezelés
- `uj_allat.php` – állat bejelentése (felvételi kérelem), `kerelmeim.php` – saját kérelmek
- `admin/` – admin felület (állatok, kérelmek elbírálása, felhasználók)
- `kozos/` – közös részek (konfiguráció, adatbázis, függvények, fejléc, lábléc)
- `eroforrasok/` – CSS és JavaScript
- `feltoltesek/` – feltöltött képek
- `adatbazis/kisallatmenhely.sql` – adatbázis szerkezet + tesztadatok
