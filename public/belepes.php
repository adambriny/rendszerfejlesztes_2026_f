<?php
require_once __DIR__ . '/kozos/fuggvenyek.php';
if (bejelentkezett_felhasznalo()) atiranyit('index.php');

$hiba = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email  = trim($_POST['email'] ?? '');
    $jelszo = $_POST['jelszo'] ?? '';

    $lekerdezes = kapcsolat()->prepare('SELECT id, jelszo_hash FROM felhasznalok WHERE email = ?');
    $lekerdezes->execute([$email]);
    $talalat = $lekerdezes->fetch();

    if ($talalat && password_verify($jelszo, $talalat['jelszo_hash'])) {
        $_SESSION['felhasznalo_id'] = (int)$talalat['id'];

        atiranyit('index.php');
    }

    $hiba = 'Hibás e-mail cím vagy jelszó.';
}

$oldalCim = 'Belépés';
require __DIR__ . '/kozos/fejlec.php';
?>
<div class="belepo-doboz">
    <h1>Belépés</h1>
    <?php if ($hiba): ?><div class="uzenet uzenet-hiba"><?= kiir($hiba) ?></div><?php endif; ?>

    <form method="post" class="urlap">
        <label>E-mail <input type="email" name="email" required value="<?= kiir($email) ?>"></label>
        <label>Jelszó <input type="password" name="jelszo" required></label>
        <button class="gomb" type="submit">Belépek</button>
    </form>
    <p class="halvany">Nincs még fiókod? <a href="<?= ALAP_URL ?>/regisztracio.php">Regisztráció</a></p>
</div>
<?php require __DIR__ . '/kozos/lablec.php'; ?>
