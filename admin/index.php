<?php
require_once('includes/config.php');

// Loomi kokku
$sql_loomad = "SELECT COUNT(*) AS kokku FROM loomad";
$loomad_kokku = $conn->query($sql_loomad)->fetch_assoc()['kokku'];

// Kodu ootavad (saadaval)
$sql_saadaval = "SELECT COUNT(*) AS kokku FROM loomad WHERE staatus = 'saadaval'";
$saadaval_kokku = $conn->query($sql_saadaval)->fetch_assoc()['kokku'];

// Broneeritud
$sql_broneeritud = "SELECT COUNT(*) AS kokku FROM loomad WHERE staatus = 'broneeritud'";
$broneeritud_kokku = $conn->query($sql_broneeritud)->fetch_assoc()['kokku'];

// Uued sõnumid
$sql_sonumid = "SELECT COUNT(*) AS kokku FROM paringud WHERE staatus = 'uus'";
$uued_sonumid_kokku = $conn->query($sql_sonumid)->fetch_assoc()['kokku'];

// Viimati lisatud loomad
$sql_viimased_loomad = "
    SELECT loomad.id, loomad.nimi, loomad.vanus, loomad.staatus, liigid.nimetus AS liik
    FROM loomad
    LEFT JOIN liigid ON loomad.liik_id = liigid.id
    ORDER BY loomad.id DESC
    LIMIT 5
";
$result_viimased_loomad = $conn->query($sql_viimased_loomad);

// Viimased sõnumid
$sql_viimased_sonumid = "
    SELECT paringud.nimi, paringud.teema, paringud.staatus, paringud.lisatud, loomad.nimi AS loom
    FROM paringud
    LEFT JOIN loomad ON paringud.loom_id = loomad.id
    ORDER BY paringud.id DESC
    LIMIT 5
";
$result_viimased_sonumid = $conn->query($sql_viimased_sonumid);

$sonumi_varv = ['uus' => 'bg-primary', 'menetluses' => 'bg-warning text-dark', 'lopetatud' => 'bg-success'];

$lehe_pealkiri = 'Avaleht';
require_once('includes/header.php');
?>

<div class="container py-4">
    <h1 class="fw-bold mb-2">Tere, <?= e($_SESSION['kasutaja']['nimi']) ?>!</h1>
    <p class="text-muted mb-5">Ülevaade varjupaiga tegevusest.</p>

    <!-- Stat -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="fa-solid fa-paw fa-3x text-success mb-3"></i>
                    <h2 class="fw-bold"><?= $loomad_kokku ?></h2>
                    <p class="mb-0">Looma kokku</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="fa-solid fa-house fa-3x text-success mb-3"></i>
                    <h2 class="fw-bold"><?= $saadaval_kokku ?></h2>
                    <p class="mb-0">Kodu ootab</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="fa-regular fa-heart fa-3x text-success mb-3"></i>
                    <h2 class="fw-bold"><?= $broneeritud_kokku ?></h2>
                    <p class="mb-0">Broneeritud</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="fa-regular fa-envelope fa-3x text-success mb-3"></i>
                    <h2 class="fw-bold"><?= $uued_sonumid_kokku ?></h2>
                    <p class="mb-0">Uusi sõnumeid</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Stat end -->

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white"><h2 class="h4 mb-0">Viimati lisatud loomad</h2></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Nimi</th><th>Liik</th><th>Vanus</th><th>Staatus</th></tr></thead>
                        <tbody>
                            <?php while ($loom = $result_viimased_loomad->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= e($loom['nimi']) ?></td>
                                    <td><?= e($loom['liik']) ?></td>
                                    <td><?= e($loom['vanus']) ?> a</td>
                                    <td><span class="badge <?= staatuse_klass($loom['staatus']) ?>"><?= e(ucfirst($loom['staatus'])) ?></span></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white"><h2 class="h4 mb-0">Viimased sõnumid</h2></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Nimi</th><th>Teema</th><th>Loom</th><th>Staatus</th></tr></thead>
                        <tbody>
                            <?php while ($sonum = $result_viimased_sonumid->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= e($sonum['nimi']) ?></td>
                                    <td><?= e($sonum['teema']) ?></td>
                                    <td><?= e($sonum['loom'] ?? '-') ?></td>
                                    <td><span class="badge <?= $sonumi_varv[$sonum['staatus']] ?? 'bg-secondary' ?>"><?= e(ucfirst($sonum['staatus'])) ?></span></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
