<?php
require_once('includes/config.php');

// Otsing ja filter (GET)
$otsi = trim($_GET['otsi'] ?? '');
$staatus = $_GET['staatus'] ?? '';
if (!in_array($staatus, ['saadaval', 'broneeritud', 'hoolduses'], true)) {
    $staatus = '';
}

$where = " WHERE 1 = 1";
$tyybid = "";
$parameetrid = [];

if ($otsi !== '') {
    $where .= " AND loomad.nimi LIKE ?";
    $tyybid .= "s";
    $parameetrid[] = "%" . $otsi . "%";
}
if ($staatus !== '') {
    $where .= " AND loomad.staatus = ?";
    $tyybid .= "s";
    $parameetrid[] = $staatus;
}

$sql_loomad = "SELECT loomad.*, liigid.nimetus AS liik
               FROM loomad
               JOIN liigid ON loomad.liik_id = liigid.id" . $where . "
               ORDER BY loomad.id DESC";

$stmt = $conn->prepare($sql_loomad);
if (!empty($parameetrid)) {
    $stmt->bind_param($tyybid, ...$parameetrid);
}
$stmt->execute();
$result = $stmt->get_result();

// Teated pärast lisamist, muutmist ja kustutamist
$teade = '';
$teate_tyyp = 'success';
if (isset($_GET['added'])) {
    $teade = 'Loom lisati edukalt.';
} elseif (isset($_GET['updated'])) {
    $teade = 'Looma andmed uuendati.';
} elseif (isset($_GET['deleted'])) {
    $teade = 'Loom kustutati.';
} elseif (isset($_GET['linked'])) {
    $teade = 'Looma ei saa kustutada, sest temaga on seotud kontaktipäringuid.';
    $teate_tyyp = 'warning';
} elseif (isset($_GET['error'])) {
    $teade = 'Midagi läks valesti. Proovi uuesti.';
    $teate_tyyp = 'danger';
}

$lehe_pealkiri = 'Loomad';
require_once('includes/header.php');
?>

<div class="container-xl">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Loomad</h1>
            <p class="text-muted mb-0">Halda varjupaiga loomi: vaata, lisa, muuda või kustuta.</p>
        </div>
        <a href="animal_add.php" class="btn btn-success"><i class="fa-solid fa-plus me-2"></i>Lisa uus loom</a>
    </div>

    <?php if ($teade !== '') { ?>
        <div class="alert alert-<?= $teate_tyyp ?>"><?= e($teade) ?></div>
    <?php } ?>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="animals.php" method="get" class="row g-3 align-items-end">
                <div class="col-lg-6">
                    <label for="otsi" class="form-label fw-semibold">Otsi looma</label>
                    <input type="text" id="otsi" name="otsi" class="form-control" placeholder="Otsi nime järgi..." value="<?= e($otsi) ?>">
                </div>
                <div class="col-lg-3">
                    <label for="staatus" class="form-label fw-semibold">Staatus</label>
                    <select id="staatus" name="staatus" class="form-select">
                        <option value="">Kõik staatused</option>
                        <option value="saadaval"<?= $staatus === 'saadaval' ? ' selected' : '' ?>>Saadaval</option>
                        <option value="broneeritud"<?= $staatus === 'broneeritud' ? ' selected' : '' ?>>Broneeritud</option>
                        <option value="hoolduses"<?= $staatus === 'hoolduses' ? ' selected' : '' ?>>Hoolduses</option>
                    </select>
                </div>
                <div class="col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-fill"><i class="fa-solid fa-filter me-2"></i>Filtreeri</button>
                    <a href="animals.php" class="btn btn-outline-secondary" aria-label="Tühista filtrid"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th>Pilt</th>
                        <th>Nimi</th>
                        <th>Liik</th>
                        <th>Sugu</th>
                        <th>Vanus</th>
                        <th>Staatus</th>
                        <th>Lisatud</th>
                        <th class="text-end">Tegevused</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($loom = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><img src="../assets/images/<?= e($loom['pilt']) ?>" class="rounded admin-pilt" alt="<?= e($loom['nimi']) ?>"></td>
                            <td class="fw-semibold"><?= e($loom['nimi']) ?></td>
                            <td><?= e($loom['liik']) ?></td>
                            <td><?= e(ucfirst($loom['sugu'])) ?></td>
                            <td><?= e($loom['vanus']) ?> a</td>
                            <td><span class="badge <?= staatuse_klass($loom['staatus']) ?>"><?= e(ucfirst($loom['staatus'])) ?></span></td>
                            <td><?= date('d.m.Y', strtotime($loom['lisatud'])) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="../animal.php?id=<?= $loom['id'] ?>" class="btn btn-outline-secondary btn-sm" target="_blank" aria-label="Vaata"><i class="fa-solid fa-eye"></i></a>
                                <a href="animal_edit.php?id=<?= $loom['id'] ?>" class="btn btn-outline-primary btn-sm" aria-label="Muuda"><i class="fa-solid fa-pen"></i></a>
                                <form action="animal_delete.php" method="post" class="d-inline" onsubmit="return confirm('Kas soovid selle looma kustutada?')">
                                    <input type="hidden" name="id" value="<?= $loom['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Kustuta"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            <small class="text-muted">Loomi kokku: <?= $result->num_rows ?></small>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
