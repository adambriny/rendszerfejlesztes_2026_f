<?php

require_once __DIR__ . '/../kozos/fuggvenyek.php';
admin_kell();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allatId = (int)($_POST['allat_id'] ?? 0);

    $kepLekeres = kapcsolat()->prepare('SELECT kep FROM allatok WHERE id = ?');
    $kepLekeres->execute([$allatId]);
    $kep = $kepLekeres->fetchColumn();

    $torles = kapcsolat()->prepare('DELETE FROM allatok WHERE id = ?');
    $torles->execute([$allatId]);

    if ($torles->rowCount() > 0) {
        kep_torlese($kep ?: null);
        uzenet_beallit('siker', 'Az állat törölve.');
    } else {
        uzenet_beallit('hiba', 'Az állat nem található.');
    }
    atiranyit('admin/allatok.php');
}

$allatok = kapcsolat()->query('SELECT * FROM allatok ORDER BY id DESC')->fetchAll();

$oldalCim = 'Admin – állatok';
require __DIR__ . '/../kozos/fejlec.php';
require __DIR__ . '/_menu.php';
?>
<div class="sor-szet">
    <h1>Állatok kezelése</h1>
    <a class="gomb" href="<?= ALAP_URL ?>/admin/allat_urlap.php">+ Új állat felvétele</a>
</div>

<table class="tabla">
    <thead><tr><th>#</th><th>Kép</th><th>Név</th><th>Faj</th><th>Kor</th><th>Szín</th><th>Állapot</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($allatok as $allat): ?>
        <tr>
            <td><?= $allat['id'] ?></td>
            <td><?php if ($allat['kep']): ?><img class="kis-kep" src="<?= ALAP_URL ?>/feltoltesek/<?= kiir($allat['kep']) ?>" alt=""><?php else: ?><div class="kis-kep nincs-kep">🐾</div><?php endif; ?></td>
            <td><?= kiir($allat['nev']) ?></td>
            <td><?= kiir($allat['faj']) ?></td>
            <td><?= $allat['kor'] . ' éves' ?></td>
            <td><?= kiir($allat['szin']) ?></td>
            <td><span class="cimke cimke-<?= kiir($allat['statusz']) ?>"><?= statusz_felirat($allat['statusz']) ?></span></td>
            <td class="muveletek">
                <a class="gomb gomb-kicsi gomb-ures" href="<?= ALAP_URL ?>/admin/allat_urlap.php?id=<?= $allat['id'] ?>">Szerkesztés</a>
                <form method="post" data-megerosites="Biztosan törlöd <?= kiir($allat['nev']) ?> adatlapját? A hozzá tartozó kérelmek is törlődnek.">
                    <input type="hidden" name="allat_id" value="<?= $allat['id'] ?>">
                    <button class="gomb gomb-kicsi gomb-veszely" type="submit">Törlés</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../kozos/lablec.php'; ?>
