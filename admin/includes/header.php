<?php
// Alustame sessiooni ja kontrollime, kas kasutaja on sisse loginud
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['kasutaja'])) {
    header("Location: ../login.php");
    exit;
}

$praegune_leht = basename($_SERVER['PHP_SELF']);
if ($praegune_leht === 'animal_edit.php') {
    $praegune_leht = 'animals.php';
}
$lehe_pealkiri = $lehe_pealkiri ?? 'Administraator';
$admin_menuu = [
    ['Avaleht', 'index.php', 'fa-solid fa-house'],
    ['Loomad', 'animals.php', 'fa-solid fa-paw'],
    ['Lisa loom', 'animal_add.php', 'fa-solid fa-plus'],
];
?>
<!doctype html>
<html lang="et">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($lehe_pealkiri) ?> | Administraator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <!-- Admin nav -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php"><img src="../assets/images/logo_big.svg" alt="Maksim Käpakodu" height="50"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu"
                aria-controls="adminMenu" aria-expanded="false" aria-label="Ava menüü"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="adminMenu">
                <ul class="navbar-nav me-auto">
                    <?php foreach ($admin_menuu as $punkt) { ?>
                        <?php $aktiivne = ($punkt[1] === $praegune_leht); ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $aktiivne ? ' active' : '' ?>" href="<?= $punkt[1] ?>"><i class="<?= $punkt[2] ?> me-1"></i> <?= $punkt[0] ?></a>
                        </li>
                    <?php } ?>
                    <li class="nav-item"><a class="nav-link" href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Vaata veebilehte</a></li>
                </ul>
                <span class="navbar-text me-3"><i class="fa-solid fa-user-shield text-success me-1"></i> Tere, <?= e($_SESSION['kasutaja']['nimi']) ?>!</span>
                <a href="logout.php" class="btn btn-outline-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logi välja</a>
            </div>
        </div>
    </nav>
    <!-- Admin nav end -->

    <main>
