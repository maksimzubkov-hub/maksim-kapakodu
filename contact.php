<?php
require_once 'includes/config.php';

$vead = [];
$nimi = '';
$email = '';
$teema = '';
$sonum = '';
$teemad = ['Looma adopteerimine', 'Vabatahtlik töö', 'Annetamine', 'Üldine küsimus'];

// Kui kasutaja tuli looma lehelt, on aadressireal looma ID
$loom_id = filter_input(INPUT_GET, 'loom', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Loeme vormi andmed
    $nimi = trim($_POST['nimi'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $teema = trim($_POST['teema'] ?? '');
    $sonum = trim($_POST['sonum'] ?? '');
    $loom_id = filter_input(INPUT_POST, 'loom_id', FILTER_VALIDATE_INT);

    // Kontrollime andmeid
    if ($nimi === '') {
        $vead[] = 'Sisesta oma nimi.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $vead[] = 'Sisesta korrektne e-posti aadress.';
    }
    if (!in_array($teema, $teemad, true)) {
        $vead[] = 'Vali sõnumi teema.';
    }
    if (strlen($sonum) < 10) {
        $vead[] = 'Sõnum peab olema vähemalt 10 tähemärki pikk.';
    }
}

// Kas loom on olemas? Kui ei ole, siis päringut loomaga ei seota.
$looma_nimi = '';
if ($loom_id) {
    $stmt = $conn->prepare("SELECT nimi FROM loomad WHERE id = ?");
    $stmt->bind_param("i", $loom_id);
    $stmt->execute();
    $loom = $stmt->get_result()->fetch_assoc();
    if ($loom) {
        $looma_nimi = $loom['nimi'];
    } else {
        $loom_id = null;
    }
    $stmt->close();
}
if (!$loom_id) {
    $loom_id = null;
}

// Salvestame sõnumi ettevalmistatud päringuga
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($vead)) {
    $sql = "INSERT INTO paringud (loom_id, nimi, email, teema, sonum, staatus)
            VALUES (?, ?, ?, ?, ?, 'uus')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $loom_id, $nimi, $email, $teema, $sonum);

    if ($stmt->execute()) {
        header("Location: contact.php?saadetud=1");
        exit;
    }
    $vead[] = 'Sõnumi salvestamine ebaõnnestus. Proovi uuesti.';
    $stmt->close();
}

// Looma lehelt tulles valime teemaks adopteerimise
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $looma_nimi !== '') {
    $teema = 'Looma adopteerimine';
}

$leivapuru = [['Kontakt', null]];
$lehe_pealkiri = 'Kontakt';
require_once 'includes/header.php';
?>
<?php require_once 'includes/breadcrumbs.php'; ?>

        <!-- Contact -->
        <div class="container py-5">
            <div class="mb-5">
                <h1 class="fw-bold display-4">Kontakt</h1>
                <p class="fs-5 text-muted">Võta meiega ühendust - vastame hea meelega kõikidele küsimustele.</p>
            </div>

            <div class="row g-4">
            <!-- Contact information -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h2 class="fw-bold mb-4">Meie kontaktandmed</h2>
                        <div class="d-flex mb-4">
                            <i class="fa-solid fa-location-dot text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">Aadress</h3>
                                <p class="mb-0">Varjupaiga tee 1<br>Viljandi 71001</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa-solid fa-phone text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">Telefon</h3>
                                <p class="mb-0">+372 5555 1234</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa-regular fa-envelope text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">E-post</h3>
                                <p class="mb-0">info@kapakodu.ee</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa-regular fa-clock text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">Lahtiolekuajad</h3>
                                <p class="mb-0">E-P 10:00-18:00</p>
                            </div>
                        </div>
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-share-nodes text-success me-2"></i>Jälgi meid</h3>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-decoration-none" aria-label="Facebook"><i class="fa-brands fa-facebook fa-3x text-primary"></i></a>
                            <a href="#" class="text-decoration-none" aria-label="Instagram"><i class="fa-brands fa-instagram fa-3x text-danger"></i></a>
                            <a href="#" class="text-decoration-none" aria-label="YouTube"><i class="fa-brands fa-youtube fa-3x text-danger"></i></a>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Contact form -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h2 class="fw-bold mb-4">Kirjuta meile</h2>

                            <?php if (!empty($vead)) { ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        <?php foreach ($vead as $viga) { ?>
                                            <li><?= e($viga) ?></li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            <?php } ?>

                            <?php if (isset($_GET['saadetud'])) { ?>
                                <div class="alert alert-success">Sõnum saadeti edukalt. Võtame sinuga peagi ühendust!</div>
                            <?php } ?>

                            <?php if ($looma_nimi !== '') { ?>
                                <div class="alert alert-info">Päring looma <strong><?= e($looma_nimi) ?></strong> kohta.</div>
                            <?php } ?>

                            <form action="contact.php" method="post">
                                <input type="hidden" name="loom_id" value="<?= e($loom_id) ?>">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nimi" class="form-label fw-semibold">Sinu nimi</label>
                                        <input type="text" id="nimi" name="nimi" class="form-control" maxlength="100" placeholder="Sinu nimi" value="<?= e($nimi) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold">E-post</label>
                                        <input type="email" id="email" name="email" class="form-control" maxlength="100" placeholder="Sinu e-post" value="<?= e($email) ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="teema" class="form-label fw-semibold">Teema</label>
                                    <select id="teema" name="teema" class="form-select" required>
                                        <option value="">Vali teema</option>
                                        <?php foreach ($teemad as $t) { ?>
                                            <option<?= $teema === $t ? ' selected' : '' ?>><?= e($t) ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="sonum" class="form-label fw-semibold">Sõnum</label>
                                    <textarea id="sonum" name="sonum" class="form-control" rows="5" minlength="10" placeholder="Kirjuta oma sõnum siia..." required><?= e($sonum) ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-success px-4"><i class="fa-regular fa-paper-plane me-2"></i>Saada sõnum</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact end -->

<?php require_once 'includes/footer.php'; ?>
