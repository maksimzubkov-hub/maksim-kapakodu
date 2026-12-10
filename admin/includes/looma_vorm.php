<?php
// Looma lisamise ja muutmise vorm (kasutavad animal_add.php ja animal_edit.php)
?>
        <div class="container-xl">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 fw-bold mb-1"><?= e($vormi_pealkiri) ?></h1>
                    <p class="text-muted mb-0">Täida looma andmed ja vajuta Salvesta.</p>
                </div>
                <a href="animals.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Tagasi</a>
            </div>

            <?php if (!empty($vead)) { ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($vead as $viga) { ?>
                            <li><?= e($viga) ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <form action="<?= e($vormi_action) ?>" method="post" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body p-4">
                                <h2 class="h5 fw-bold mb-4">Looma põhiandmed</h2>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nimi" class="form-label fw-semibold">Nimi</label>
                                        <input type="text" name="nimi" id="nimi" class="form-control" maxlength="100" placeholder="Sisesta looma nimi" value="<?= e($nimi) ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="liik_id" class="form-label fw-semibold">Liik</label>
                                        <select name="liik_id" id="liik_id" class="form-select" required>
                                        <option value="">Vali liik</option>
                                        <?php foreach ($liigid as $liik) { ?>
                                            <option value="<?= $liik['id'] ?>"<?= (string)$liik_id === (string)$liik['id'] ? ' selected' : '' ?>><?= e($liik['nimetus']) ?></option>
                                        <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="toug_id" class="form-label fw-semibold">Tõug</label>
                                        <select name="toug_id" id="toug_id" class="form-select" required>
                                        <option value="">Vali tõug</option>
                                        <?php foreach ($toud_liigiti as $liigi_nimi => $toud) { ?>
                                            <optgroup label="<?= e($liigi_nimi) ?>">
                                                <?php foreach ($toud as $toug) { ?>
                                                    <option value="<?= $toug['id'] ?>"<?= (string)$toug_id === (string)$toug['id'] ? ' selected' : '' ?>><?= e($toug['nimetus']) ?></option>
                                                <?php } ?>
                                            </optgroup>
                                        <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="sugu" class="form-label fw-semibold">Sugu</label>
                                        <select name="sugu" id="sugu" class="form-select" required>
                                            <option value="">Vali sugu</option>
                                            <option value="isane"<?= $sugu === 'isane' ? ' selected' : '' ?>>Isane</option>
                                            <option value="emane"<?= $sugu === 'emane' ? ' selected' : '' ?>>Emane</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="vanus" class="form-label fw-semibold">Vanus (aastat)</label>
                                        <input type="number" name="vanus" id="vanus" class="form-control" min="0" max="40" value="<?= e($vanus) ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="sunnikuupaev" class="form-label fw-semibold">Sünnikuupäev</label>
                                        <input type="date" name="sunnikuupaev" id="sunnikuupaev" class="form-control" value="<?= e($sunnikuupaev) ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="suurus" class="form-label fw-semibold">Suurus</label>
                                        <select name="suurus" id="suurus" class="form-select" required>
                                            <option value="">Vali suurus</option>
                                            <option value="väike"<?= $suurus === 'väike' ? ' selected' : '' ?>>Väike</option>
                                            <option value="keskmine"<?= $suurus === 'keskmine' ? ' selected' : '' ?>>Keskmine</option>
                                            <option value="suur"<?= $suurus === 'suur' ? ' selected' : '' ?>>Suur</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="varvus" class="form-label fw-semibold">Värvus</label>
                                        <input type="text" name="varvus" id="varvus" class="form-control" maxlength="100" value="<?= e($varvus) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="asukoht" class="form-label fw-semibold">Asukoht</label>
                                        <input type="text" name="asukoht" id="asukoht" class="form-control" maxlength="100" value="<?= e($asukoht) ?>" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <h2 class="h5 fw-bold mb-4">Kirjeldus</h2>
                                <div class="mb-3">
                                    <label for="luhikirjeldus" class="form-label fw-semibold">Lühikirjeldus</label>
                                    <input type="text" name="luhikirjeldus" id="luhikirjeldus" class="form-control" maxlength="255" value="<?= e($luhikirjeldus) ?>" required>
                                </div>
                                <div>
                                    <label for="kirjeldus" class="form-label fw-semibold">Kirjeldus</label>
                                    <textarea name="kirjeldus" id="kirjeldus" class="form-control" rows="7" required><?= e($kirjeldus) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body p-4">
                                <h2 class="h5 fw-bold mb-4">Staatus</h2>
                                <label for="staatus" class="form-label fw-semibold">Staatus</label>
                                <select name="staatus" id="staatus" class="form-select mb-3" required>
                                    <option value="">Vali staatus</option>
                                    <option value="saadaval"<?= $staatus === 'saadaval' ? ' selected' : '' ?>>Saadaval</option>
                                    <option value="broneeritud"<?= $staatus === 'broneeritud' ? ' selected' : '' ?>>Broneeritud</option>
                                    <option value="hoolduses"<?= $staatus === 'hoolduses' ? ' selected' : '' ?>>Hoolduses</option>
                                </select>
                                <div class="form-check">
                                    <input type="checkbox" name="steriliseeritud" id="steriliseeritud" class="form-check-input" value="1"<?= $steriliseeritud ? ' checked' : '' ?>>
                                    <label for="steriliseeritud" class="form-check-label">Steriliseeritud</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="kiibistatud" id="kiibistatud" class="form-check-input" value="1"<?= $kiibistatud ? ' checked' : '' ?>>
                                    <label for="kiibistatud" class="form-check-label">Kiibistatud</label>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body p-4">
                                <h2 class="h5 fw-bold mb-4">Pilt</h2>
                            <?php if (!empty($praegune_pilt)) { ?>
                                <img src="../assets/images/<?= e($praegune_pilt) ?>" class="img-fluid rounded mb-3" alt="<?= e($nimi) ?>">
                                <p class="small text-muted">Uue pildi valimisel asendatakse praegune pilt.</p>
                            <?php } ?>
                                <label for="pilt" class="form-label fw-semibold">Vali pilt (jpg, png, webp)</label>
                                <input type="file" name="pilt" id="pilt" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk me-2"></i><?= e($nupu_tekst) ?></button>
                            <a href="animals.php" class="btn btn-outline-secondary">Tühista</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
