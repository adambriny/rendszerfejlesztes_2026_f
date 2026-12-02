<?php
require_once __DIR__ . '/adatbazis.php';

session_start();

function kiir($szoveg)
{
    return htmlspecialchars((string)$szoveg, ENT_QUOTES, 'UTF-8');
}

function atiranyit($oldal)
{
    header('Location: ' . ALAP_URL . '/' . $oldal);
    exit;
}

function uzenet_beallit($tipus, $szoveg)
{
    $_SESSION['uzenetek'][] = ['tipus' => $tipus, 'szoveg' => $szoveg];
}

function uzenetek_lekerese()
{
    $uzenetek = $_SESSION['uzenetek'] ?? [];
    unset($_SESSION['uzenetek']);
    return $uzenetek;
}

function bejelentkezett_felhasznalo()
{
    if (empty($_SESSION['felhasznalo_id'])) {
        return null;
    }
    $lekerdezes = kapcsolat()->prepare('SELECT id, nev, email, telefon, szerep FROM felhasznalok WHERE id = ?');
    $lekerdezes->execute([$_SESSION['felhasznalo_id']]);
    $felhasznalo = $lekerdezes->fetch();
    if (!$felhasznalo) {
        return null;
    }
    return $felhasznalo;
}

function admin_e()
{
    $felhasznalo = bejelentkezett_felhasznalo();
    if ($felhasznalo != null && $felhasznalo['szerep'] == 'admin') {
        return true;
    }
    return false;
}

function belepes_kell()
{
    if (bejelentkezett_felhasznalo() == null) {
        uzenet_beallit('hiba', 'Ehhez az oldalhoz be kell jelentkezned.');
        atiranyit('belepes.php');
    }
}

function admin_kell()
{
    belepes_kell();
    if (!admin_e()) {
        http_response_code(403);
        die('Nincs jogosultságod az oldal megtekintéséhez.');
    }
}

function statusz_felirat($statusz)
{
    $feliratok = [
        'gazdat_keres'  => 'Gazdit keres',
        'orokbefogadva' => 'Örökbefogadva',
        'fuggoben'      => 'Elbírálás alatt',
        'elfogadva'     => 'Elfogadva',
        'elutasitva'    => 'Elutasítva',
        'visszavonva'   => 'Visszavonva',
    ];
    return $feliratok[$statusz] ?? $statusz;
}

function kep_mentese($mezoNev)
{
    if (!isset($_FILES[$mezoNev]) || $_FILES[$mezoNev]['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }
    $fajl = $_FILES[$mezoNev];

    if ($fajl['error'] != UPLOAD_ERR_OK) {
        throw new Exception('A képfeltöltés nem sikerült.');
    }
    if ($fajl['size'] > 2 * 1024 * 1024) {
        throw new Exception('A kép legfeljebb 2 MB lehet.');
    }

    $kiterjesztes = strtolower(pathinfo($fajl['name'], PATHINFO_EXTENSION));
    if (!in_array($kiterjesztes, ['jpg', 'jpeg', 'png', 'webp'])) {
        throw new Exception('Csak JPG, PNG vagy WEBP kép tölthető fel.');
    }

    $ujNev = uniqid() . '.' . $kiterjesztes;
    if (!move_uploaded_file($fajl['tmp_name'], FELTOLTES_MAPPA . $ujNev)) {
        throw new Exception('A kép mentése nem sikerült.');
    }
    return $ujNev;
}

function kep_torlese($fajlnev)
{
    if ($fajlnev && is_file(FELTOLTES_MAPPA . $fajlnev)) {
        unlink(FELTOLTES_MAPPA . $fajlnev);
    }
}
