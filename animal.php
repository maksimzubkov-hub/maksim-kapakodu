<?php
require_once 'includes/config.php';

// Kontrollime, kas ID on olemas ja on kehtiv täisarv
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === null || $id === false) {
    header("Location: index.php");
    exit;
}

// Looma andmed koos liigi ja tõu nimetusega
$sql = "SELECT loomad.*, liigid.nimetus AS liik, toud.nimetus AS toug
        FROM loomad
        JOIN liigid ON loomad.liik_id = liigid.id
        JOIN toud ON loomad.toug_id = toud.id
        WHERE loomad.id = ?";

// Ettevalmistatud päring (Prepared Statement)
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Päringu ettevalmistamine ebaõnnestus: " . $conn->error);
}

$stmt->bind_param("i", $id);
if ($stmt->execute() === false) {
    die("Päringu täitmine ebaõnnestus: " . $stmt->error);
}

$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: index.php");
    exit;
}

$row = $result->fetch_assoc();
$stmt->close();

?>
<!doctype html>
<html lang="et">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Looma andmed | Maksim Käpakodu</title>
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
                    <li class="breadcrumb-item"><a href="all_animals.php" class="text-decoration-none">Kõik loomad</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($row['nimi']) ?></li>
                </ol>
            </nav>
        </div>

        <!-- Animal details -->
        <div class="container py-4">
            <div class="card shadow-sm border-0">
                <div class="row g-0">
                    <div class="col-lg-5">
                        <img src="assets/images/<?= e($row['pilt']) ?>" class="looma-pilt rounded-start" alt="<?= e($row['nimi']) ?>">
                    </div>
                    <div class="col-lg-7">
                        <div class="card-body p-4">
                            <h1 class="fw-bold"><?= e($row['nimi']) ?></h1>
                            <p class="text-muted fs-5"><?= e($row['liik']) ?> &bull; <?= e($row['sugu']) ?> &bull; <?= e($row['vanus']) ?> a</p>
                            <span class="badge <?= staatuse_klass($row['staatus']) ?> mb-3"><?= e(ucfirst($row['staatus'])) ?></span>
                            <p><strong><?= e($row['luhikirjeldus']) ?></strong></p>
                            <p><?= nl2br(e($row['kirjeldus'])) ?></p>

                            <table class="table table-sm mt-4">
                                <tbody>
                                    <tr><th scope="row">Tõug</th><td><?= e($row['toug']) ?></td></tr>
                                    <tr><th scope="row">Sünnikuupäev</th><td><?= $row['sunnikuupaev'] ? date('d.m.Y', strtotime($row['sunnikuupaev'])) : '-' ?></td></tr>
                                    <tr><th scope="row">Suurus</th><td><?= e($row['suurus']) ?></td></tr>
                                    <tr><th scope="row">Värvus</th><td><?= e($row['varvus']) ?></td></tr>
                                    <tr><th scope="row">Asukoht</th><td><?= e($row['asukoht']) ?></td></tr>
                                    <tr><th scope="row">Steriliseeritud</th><td><?= $row['steriliseeritud'] == 1 ? 'Jah' : 'Ei' ?></td></tr>
                                    <tr><th scope="row">Kiibistatud</th><td><?= $row['kiibistatud'] == 1 ? 'Jah' : 'Ei' ?></td></tr>
                                    <tr><th scope="row">Varjupaigas alates</th><td><?= date('d.m.Y', strtotime($row['lisatud'])) ?></td></tr>
                                </tbody>
                            </table>

                            <div class="d-flex gap-2 mt-4">
                                <a href="contact.php?loom=<?= $row['id'] ?>" class="btn btn-success"><i class="fa-regular fa-envelope me-2"></i>Avalda huvi</a>
                                <a href="all_animals.php" class="btn btn-outline-success"><i class="fa-solid fa-arrow-left me-2"></i>Tagasi loomade juurde</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Animal details end -->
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
