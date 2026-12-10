<?php
require_once __DIR__ . '/config.php';

// Aktiivse lehe nimi menüü esiletõstmiseks
$currentPage = basename($_SERVER['PHP_SELF']);
if ($currentPage === 'animal.php') {
    $currentPage = 'all_animals.php';
}

// Peamenüü andmebaasist
$sql_menu = "SELECT * FROM menu WHERE aktiivne = 1 ORDER BY jarjekord";
$result_menu = $conn->query($sql_menu);

$lehe_pealkiri = $lehe_pealkiri ?? 'Avaleht';
?>
<!doctype html>
<html lang="et">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($lehe_pealkiri) ?> | Maksim Käpakodu</title>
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
                        <?php while ($punkt = $result_menu->fetch_assoc()) { ?>
                            <?php $aktiivne = ($punkt['url'] === $currentPage); ?>
                            <li class="nav-item">
                                <a class="nav-link<?= $aktiivne ? ' active' : '' ?>"<?= $aktiivne ? ' aria-current="page"' : '' ?> href="<?= e($punkt['url']) ?>">
                                    <i class="fa-solid fa-<?= e($punkt['ikoon']) ?> me-1"></i><strong><?= e($punkt['nimetus']) ?></strong>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                    <a href="login.php" class="btn btn-outline-success me-2"><i class="fa-regular fa-user me-1"></i> Logi sisse</a>
                    <a href="contact.php" class="btn btn-success">Anneta <i class="fa-solid fa-heart-circle-check"></i></a>
                </div>
            </div>
        </nav>
    </header>
    <!-- Header section end -->

    <main>
