<?php
require_once __DIR__ . '/../kozos/fuggvenyek.php';
admin_kell();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kerelemId = (int)($_POST['kerelem_id'] ?? 0);
    $dontes    = $_POST['dontes'] ?? '';

    $lekerdezes = kapcsolat()->prepare("SELECT * FROM allat_felvetel_kerelmek WHERE id = ? AND statusz = 'fuggoben'");
    $lekerdezes->execute([$kerelemId]);
    $kerelem = $lekerdezes->fetch();

    if (!$kerelem || !in_array($dontes, ['elfogadva', 'elutasitva'], true)) {
        uzenet_beallit('hiba', 'A bejelentés már el van bírálva, vagy nem létezik.');
    } else {
        $kapcsolat = kapcsolat();
        try {
            if ($dontes === 'elfogadva') {
                $kapcsolat->prepare(
                    "INSERT INTO allatok (nev, faj, kor, szin, leiras, kep, statusz)
                     VALUES (?, ?, ?, ?, ?, ?, 'gazdat_keres')"
                )->execute([
                    $kerelem['allat_nev'], $kerelem['faj'], $kerelem['kor'],
                    $kerelem['szin'], $kerelem['leiras'], $kerelem['kep'],
                ]);
                $ujAllatId = (int)$kapcsolat->lastInsertId();

                $kapcsolat->prepare(
                    "UPDATE allat_felvetel_kerelmek SET statusz = 'elfogadva', elbiralva = NOW(), allat_id = ? WHERE id = ?"
                )->execute([$ujAllatId, $kerelemId]);
            } else {
                $kapcsolat->prepare(
                    "UPDATE allat_felvetel_kerelmek SET statusz = 'elutasitva', elbiralva = NOW() WHERE id = ?"
                )->execute([$kerelemId]);
            }

            if ($dontes === 'elutasitva') kep_torlese($kerelem['kep']);
            uzenet_beallit('siker', $dontes === 'elfogadva'
                ? 'Bejelentés elfogadva, az állat felkerült az oldalra.'
                : 'Bejelentés elutasítva.');
        } catch (Exception $kivetel) {
            uzenet_beallit('hiba', 'Hiba történt, a módosítás nem mentődött.');
        }
    }
    atiranyit('admin/felvetel_kerelmek.php');
}

$lekerdezesSzoveg = 'SELECT k.*, f.nev AS felhasznalo_nev, f.email
        FROM allat_felvetel_kerelmek k JOIN felhasznalok f ON f.id = k.felhasznalo_id';
$lekerdezesSzoveg .= " WHERE k.statusz = 'fuggoben' ORDER BY k.letrehozva DESC";
$lekerdezes = kapcsolat()->query($lekerdezesSzoveg);
$kerelmek = $lekerdezes->fetchAll();

$oldalCim = 'Admin – állatbejelentések';
require __DIR__ . '/../kozos/fejlec.php';
require __DIR__ . '/_menu.php';
?>
<h1>Állatbejelentések</h1>

<?php if (!$kerelmek): ?>
    <div class="ures">Nincs függő bejelentés.</div>
<?php endif; ?>

<?php foreach ($kerelmek as $kerelem): ?>
    <article class="doboz felvetel-kartya">
        <?php if ($kerelem['kep']): ?><img class="kozepes-kep" src="<?= ALAP_URL ?>/feltoltesek/<?= kiir($kerelem['kep']) ?>" alt=""><?php else: ?><div class="kozepes-kep nincs-kep">🐾</div><?php endif; ?>
        <div>
            <div class="sor-szet">
                <h3><?= kiir($kerelem['allat_nev']) ?> <span class="halvany">(<?= kiir($kerelem['faj']) ?>)</span></h3>
                <span class="cimke cimke-<?= kiir($kerelem['statusz']) ?>"><?= statusz_felirat($kerelem['statusz']) ?></span>
            </div>
            <p class="halvany">
                Bejelentő: <?= kiir($kerelem['felhasznalo_nev']) ?> (<?= kiir($kerelem['email']) ?>) ·
                <?= kiir(date('Y.m.d. H:i', strtotime($kerelem['letrehozva']))) ?>
            </p>
            <p><strong>Kor:</strong> <?= $kerelem['kor'] . ' éves' ?> · <strong>Szín:</strong> <?= kiir($kerelem['szin']) ?></p>
            <p><?= nl2br(kiir($kerelem['leiras'])) ?></p>
            <?php if ($kerelem['megjegyzes']): ?>
                <p class="halvany">Megjegyzés: <?= nl2br(kiir($kerelem['megjegyzes'])) ?></p>
            <?php endif; ?>

            <?php if ($kerelem['statusz'] === 'fuggoben'): ?>
                <div class="muveletek">
                    <form method="post" data-megerosites="Elfogadod? Az állat felkerül az oldalra.">
                        <input type="hidden" name="kerelem_id" value="<?= $kerelem['id'] ?>">
                        <input type="hidden" name="dontes" value="elfogadva">
                        <button class="gomb gomb-kicsi" type="submit">✔ Elfogadás</button>
                    </form>
                    <form method="post" data-megerosites="Biztosan elutasítod?">
                        <input type="hidden" name="kerelem_id" value="<?= $kerelem['id'] ?>">
                        <input type="hidden" name="dontes" value="elutasitva">
                        <button class="gomb gomb-kicsi gomb-veszely" type="submit">✖ Elutasítás</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/../kozos/lablec.php'; ?>
