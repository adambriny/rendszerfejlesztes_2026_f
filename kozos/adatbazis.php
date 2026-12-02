<?php
require_once __DIR__ . '/konfig.php';

try {
    $adatbazis = new PDO(
        'mysql:host=' . ADATBAZIS_HOST . ';dbname=' . ADATBAZIS_NEV . ';charset=utf8mb4',
        ADATBAZIS_FELHASZNALO,
        ADATBAZIS_JELSZO
    );
    $adatbazis->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $adatbazis->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $hiba) {
    die('Nem sikerült kapcsolódni az adatbázishoz. Fut a MySQL, és be van importálva a kisallatmenhely.sql?');
}

function kapcsolat()
{
    global $adatbazis;
    return $adatbazis;
}
