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

$leivapuru = [['Kõik loomad', 'all_animals.php'], [$row['nimi'], null]];
$lehe_pealkiri = $row['nimi'];
require_once 'includes/header.php';
?>
<?php require_once 'includes/breadcrumbs.php'; ?>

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

<?php require_once 'includes/footer.php'; ?>
