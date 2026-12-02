<?php

$oldalCim = 'Állataink';
require __DIR__ . '/kozos/fejlec.php';

$keresett = trim($_GET['kereses'] ?? '');
$szurtFaj = trim($_GET['faj'] ?? '');

$adatbazis = kapcsolat();

$fajok = $adatbazis->query('SELECT DISTINCT faj FROM allatok ORDER BY faj')->fetchAll(PDO::FETCH_COLUMN);

$feltetelek = [];
$parameterek = [];
if ($keresett !== '') {
    $feltetelek[] = '(nev LIKE ? OR faj LIKE ? OR szin LIKE ? OR leiras LIKE ?)';
    $minta = '%' . $keresett . '%';
    array_push($parameterek, $minta, $minta, $minta, $minta);
}
if ($szurtFaj !== '') {
    $feltetelek[] = 'faj = ?';
    $parameterek[] = $szurtFaj;
}
$lekerdezesSzoveg = 'SELECT * FROM allatok'
     . ($feltetelek ? ' WHERE ' . implode(' AND ', $feltetelek) : '')
     . ' ORDER BY statusz ASC, letrehozva DESC, id DESC';
$lekerdezes = $adatbazis->prepare($lekerdezesSzoveg);
$lekerdezes->execute($parameterek);
$allatok = $lekerdezes->fetchAll();
?>

<h1>Állataink</h1>

<form method="get" class="kereso">
    <input type="text" name="kereses" value="<?= kiir($keresett) ?>" placeholder="Keresés név, szín vagy leírás alapján…">
    <select name="faj">
        <option value="">Minden faj</option>
        <?php foreach ($fajok as $faj): ?>
            <option value="<?= kiir($faj) ?>" <?= $faj === $szurtFaj ? 'selected' : '' ?>><?= kiir($faj) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="gomb">Keresés</button>
    <?php if ($keresett !== '' || $szurtFaj !== ''): ?>
        <a href="<?= ALAP_URL ?>/allatok.php" class="gomb gomb-kicsi">Szűrők törlése</a>
    <?php endif; ?>
</form>

<?php if (!$allatok): ?>
    <div class="ures"><?= ($keresett !== '' || $szurtFaj !== '') ? 'Nincs a keresésnek megfelelő állat.' : 'Még nincs állat az adatbázisban.' ?></div>
<?php else: ?>
    <div class="racs">
        <?php foreach ($allatok as $allat): ?>
            <article class="kartya">
                <a href="<?= ALAP_URL ?>/allat.php?id=<?= $allat['id'] ?>"><?php if ($allat['kep']): ?><img class="allat-kep" src="<?= ALAP_URL ?>/feltoltesek/<?= kiir($allat['kep']) ?>" alt=""><?php else: ?><div class="allat-kep nincs-kep">🐾</div><?php endif; ?></a>
                <div class="kartya-tartalom">
                    <h3><?= kiir($allat['nev']) ?></h3>
                    <p class="halvany">
                        <?= kiir($allat['faj']) ?> · <?= $allat['kor'] . ' éves' ?> · <?= kiir($allat['szin']) ?>
                    </p>
                    <span class="cimke cimke-<?= kiir($allat['statusz']) ?>"><?= statusz_felirat($allat['statusz']) ?></span>
                    <a class="gomb gomb-kicsi" href="<?= ALAP_URL ?>/allat.php?id=<?= $allat['id'] ?>">Részletek</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/kozos/lablec.php'; ?>
