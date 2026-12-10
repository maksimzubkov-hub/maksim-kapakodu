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

?>
<!doctype html>
<html lang="et">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kõik loomad | Maksim Käpakodu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Header section -->
    <header class="container">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php"><img src="assets/images/logo_big.svg" alt="Maksim Käpakodu" width="140"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#peamenuu"
                    aria-controls="peamenuu" aria-expanded="false" aria-label="Ava menüü">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="peamenuu">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa-solid fa-house me-1"></i><strong>Avaleht</strong></a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="all_animals.php"><i class="fa-solid fa-paw me-1"></i><strong>Kõik loomad</strong></a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php"><i class="fa-solid fa-envelope me-1"></i><strong>Kontakt</strong></a></li>
                    </ul>
                    <a href="login.php" class="btn btn-outline-success me-2"><i class="fa-regular fa-user me-1"></i> Logi sisse</a>
                    <a href="contact.php" class="btn btn-success">Anneta <i class="fa-solid fa-heart-circle-check"></i></a>
                </div>
            </div>
        </nav>
    </header>
    <!-- Header section end -->

    <main>
        <div class="container">
            <nav aria-label="breadcrumb" class="mt-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Avaleht</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kõik loomad</li>
                </ol>
            </nav>
        </div>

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
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top mt-5">
        <div class="container py-5">
            <div class="row gy-4">
                <div class="col-lg-3">
                    <img src="assets/images/logo_big.svg" alt="Maksim Käpakodu" height="50">
                    <p class="mt-3">Aitame koduta ja hätta sattunud loomi ning leiame neile armastavad kodud.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="btn btn-outline-secondary rounded-circle" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-secondary rounded-circle" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="contact.php" class="btn btn-outline-secondary rounded-circle" aria-label="E-post"><i class="fa-regular fa-envelope"></i></a>
                    </div>
                </div>

                <div class="col-lg-3">
                    <h2 class="h5 fw-bold mb-3">Kiirlingid</h2>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-decoration-none text-dark">Avaleht</a></li>
                        <li class="mb-2"><a href="all_animals.php" class="text-decoration-none text-dark">Kõik loomad</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-decoration-none text-dark">Kontakt</a></li>
                        <li><a href="login.php" class="text-decoration-none text-dark">Logi sisse</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h2 class="h5 fw-bold mb-3">Kontakt</h2>
                    <p><i class="fa-solid fa-location-dot me-2"></i>Varjupaiga tee 1, Viljandi 71001</p>
                    <p><i class="fa-solid fa-phone me-2"></i>+372 5555 1234</p>
                    <p><i class="fa-regular fa-envelope me-2"></i>info@kapakodu.ee</p>
                    <p><i class="fa-regular fa-clock me-2"></i>E-P 10:00-18:00</p>
                </div>

                <div class="col-lg-3">
                    <h2 class="h5 fw-bold mb-3">Toeta meid</h2>
                    <p>Sinu annetus aitab meil pakkuda loomadele paremat elu.</p>
                    <a href="contact.php" class="btn btn-success px-4">Anneta</a>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small>&copy; 2026 Maksim Käpakodu. Kõik õigused kaitstud.</small>
                <div>
                    <a href="#" class="text-decoration-none text-muted me-3">Küpsiste eelistused</a>
                    <a href="#" class="text-decoration-none text-muted">Privaatsuspoliitika</a>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
