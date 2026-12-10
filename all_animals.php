<?php
require_once 'includes/config.php';

// Filtrite väärtused aadressirealt (GET)
$otsi = trim($_GET['otsi'] ?? '');
$liik = filter_input(INPUT_GET, 'liik', FILTER_VALIDATE_INT);
$sugu = $_GET['sugu'] ?? '';
$vanus = $_GET['vanus'] ?? '';

// Liigid valikukasti jaoks
$liigid = $conn->query("SELECT id, nimetus FROM liigid ORDER BY nimetus");

// Üks dünaamiline SQL-päring
$sql = "SELECT loomad.*, liigid.nimetus AS liik
        FROM loomad
        JOIN liigid ON loomad.liik_id = liigid.id
        WHERE 1 = 1";
$tyybid = "";
$parameetrid = [];

if ($otsi !== '') {
    $sql .= " AND loomad.nimi LIKE ?";
    $tyybid .= "s";
    $parameetrid[] = "%" . $otsi . "%";
}

if ($liik) {
    $sql .= " AND loomad.liik_id = ?";
    $tyybid .= "i";
    $parameetrid[] = $liik;
}

if ($sugu === 'isane' || $sugu === 'emane') {
    $sql .= " AND loomad.sugu = ?";
    $tyybid .= "s";
    $parameetrid[] = $sugu;
}

if ($vanus === '1') {
    $sql .= " AND loomad.vanus < 1";
} elseif ($vanus === '2') {
    $sql .= " AND loomad.vanus BETWEEN 1 AND 5";
} elseif ($vanus === '3') {
    $sql .= " AND loomad.vanus > 5";
}

$sql .= " ORDER BY loomad.nimi";

// Prepared statement
$stmt = $conn->prepare($sql);
if (!empty($parameetrid)) {
    $stmt->bind_param($tyybid, ...$parameetrid);
}
$stmt->execute();
$result = $stmt->get_result();

$leivapuru = [['Kõik loomad', null]];
$lehe_pealkiri = 'Kõik loomad';
require_once 'includes/header.php';
?>
<?php require_once 'includes/breadcrumbs.php'; ?>

        <!-- Animals page -->
        <div class="container py-5">
            <div class="text-center mb-5">
                <h1 class="fw-bold">Kõik loomad</h1>
                <p class="text-muted">Tutvu meie hoolealustega ja leia endale uus parim sõber.</p>
            </div>

            <form action="all_animals.php" method="get">
                <div class="row g-3 mb-5">
                    <div class="col-lg-4">
                        <label for="otsi" class="visually-hidden">Otsi nime järgi</label>
                        <input type="text" id="otsi" name="otsi" class="form-control" placeholder="Otsi looma nime järgi..." value="<?= e($otsi) ?>">
                    </div>
                    <div class="col-lg-2">
                        <label for="liik" class="visually-hidden">Liik</label>
                        <select id="liik" name="liik" class="form-select">
                            <option value="">Kõik liigid</option>
                            <?php while ($l = $liigid->fetch_assoc()) { ?>
                                <option value="<?= $l['id'] ?>"<?= $liik == $l['id'] ? ' selected' : '' ?>><?= e($l['nimetus']) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label for="vanus" class="visually-hidden">Vanus</label>
                        <select id="vanus" name="vanus" class="form-select">
                            <option value="">Kõik vanused</option>
                            <option value="1"<?= $vanus === '1' ? ' selected' : '' ?>>Alla 1 aasta</option>
                            <option value="2"<?= $vanus === '2' ? ' selected' : '' ?>>1-5 aastat</option>
                            <option value="3"<?= $vanus === '3' ? ' selected' : '' ?>>Üle 5 aasta</option>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label for="sugu" class="visually-hidden">Sugu</label>
                        <select id="sugu" name="sugu" class="form-select">
                            <option value="">Kõik sood</option>
                            <option value="isane"<?= $sugu === 'isane' ? ' selected' : '' ?>>Isane</option>
                            <option value="emane"<?= $sugu === 'emane' ? ' selected' : '' ?>>Emane</option>
                        </select>
                    </div>
                    <div class="col-lg-2 d-grid">
                        <button class="btn btn-success" type="submit"><i class="fa-solid fa-filter me-1"></i> Filtreeri</button>
                    </div>
                </div>
            </form>

            <?php if ($result->num_rows === 0) { ?>
                <div class="alert alert-warning text-center">Ühtegi looma ei leitud. Proovi teisi otsingutingimusi.</div>
            <?php } else { ?>
                <p class="text-muted">Leitud loomi: <?= $result->num_rows ?></p>
            <?php } ?>

            <div class="row g-4">
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="assets/images/<?= e($row['pilt']) ?>" class="card-img-top kaardi-pilt" alt="<?= e($row['nimi']) ?>">
                            <div class="card-body">
                                <h3 class="h4 fw-bold"><?= e($row['nimi']) ?></h3>
                                <small class="text-muted"><?= e($row['liik']) ?> &bull; <?= e($row['sugu']) ?> &bull; <?= e($row['vanus']) ?> a</small>
                                <p class="mt-3"><?= e($row['luhikirjeldus']) ?></p>
                                <span class="badge <?= staatuse_klass($row['staatus']) ?>"><?= e(ucfirst($row['staatus'])) ?></span>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <a href="animal.php?id=<?= $row['id'] ?>" class="btn btn-outline-success w-100">Vaata lähemalt</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <!-- Animals page end -->

<?php require_once 'includes/footer.php'; ?>
