<?php
$oldalCim = 'Főoldal';
require __DIR__ . '/kozos/fejlec.php';

$statisztika = kapcsolat()->query(
    "SELECT
        SUM(statusz = 'gazdat_keres')  AS varakozik,
        SUM(statusz = 'orokbefogadva') AS otthonra_talalt
     FROM allatok"
)->fetch();

$legujabbAllatok = kapcsolat()->query(
    "SELECT * FROM allatok WHERE statusz = 'gazdat_keres' ORDER BY letrehozva DESC, id DESC LIMIT 3"
)->fetchAll();
?>

<section class="bemutatkozas">
    <h1>Üdvözlünk a Mancs Menhelyen!</h1>
    <p>
        Menhelyünk elhagyott és gazdátlan kisállatoknak keres szerető családot. Nálunk kutyák,
        macskák és más kedves kisállatok várják, hogy új otthonra találjanak. Az oldalon
        megnézheted az állatainkat, online örökbefogadási kérelmet adhatsz be, és ha találtál
        egy gazdátlan állatot, azt is bejelentheted nekünk.
    </p>
    <a class="gomb" href="<?= ALAP_URL ?>/allatok.php">Állataink megtekintése</a>
    <?php if (!$felhasznalo): ?>
        <a class="gomb gomb-ures" href="<?= ALAP_URL ?>/regisztracio.php">Regisztráció</a>
    <?php endif; ?>
</section>

<div class="statisztika">
    <div class="stat-doboz"><span><?= (int)$statisztika['varakozik'] ?></span>állat vár gazdára</div>
    <div class="stat-doboz"><span><?= (int)$statisztika['otthonra_talalt'] ?></span>már otthonra talált</div>
</div>

<section class="doboz">
    <h2>Hogyan működik az örökbefogadás?</h2>
    <ol class="lepesek">
        <li><strong>Regisztrálj és jelentkezz be.</strong> Kérelmet csak bejelentkezett felhasználó adhat be.</li>
        <li><strong>Válaszd ki az állatot</strong> az Állataink oldalon, és nyisd meg az adatlapját.</li>
        <li><strong>Töltsd ki az örökbefogadási kérelmet</strong> – írd meg, ki vagy, és miért szeretnél örökbe fogadni.</li>
        <li><strong>Munkatársunk elbírálja a kérelmet.</strong> Az állapotát a Kérelmeim oldalon követheted.</li>
    </ol>
    <p class="halvany">
        Találtál egy gazdátlan állatot, vagy nem tudod tovább tartani a sajátodat?
        <a href="<?= ALAP_URL ?>/uj_allat.php">Jelentsd be nekünk</a> – ha az admin elfogadja, felvesszük az állatot az adatbázisunkba.
    </p>
</section>

<h2>Legújabb gazdát kereső állataink</h2>
<?php if (!$legujabbAllatok): ?>
    <div class="ures">Jelenleg nincs gazdát kereső állat.</div>
<?php else: ?>
    <div class="racs">
        <?php foreach ($legujabbAllatok as $allat): ?>
            <article class="kartya">
                <a href="<?= ALAP_URL ?>/allat.php?id=<?= $allat['id'] ?>"><?php if ($allat['kep']): ?><img class="allat-kep" src="<?= ALAP_URL ?>/feltoltesek/<?= kiir($allat['kep']) ?>" alt=""><?php else: ?><div class="allat-kep nincs-kep">🐾</div><?php endif; ?></a>
                <div class="kartya-tartalom">
                    <h3><?= kiir($allat['nev']) ?></h3>
                    <p class="halvany"><?= kiir($allat['faj']) ?> · <?= $allat['kor'] . ' éves' ?> · <?= kiir($allat['szin']) ?></p>
                    <a class="gomb gomb-kicsi" href="<?= ALAP_URL ?>/allat.php?id=<?= $allat['id'] ?>">Részletek</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/kozos/lablec.php'; ?>
