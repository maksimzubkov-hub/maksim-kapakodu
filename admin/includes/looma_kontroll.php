<?php
// Loeb looma vormi andmed ja kontrollib neid.
// Seda faili kasutavad animal_add.php ja animal_edit.php

$nimi = trim($_POST['nimi'] ?? '');
$liik_id = filter_input(INPUT_POST, 'liik_id', FILTER_VALIDATE_INT);
$toug_id = filter_input(INPUT_POST, 'toug_id', FILTER_VALIDATE_INT);
$sugu = $_POST['sugu'] ?? '';
$vanus = filter_input(INPUT_POST, 'vanus', FILTER_VALIDATE_INT);
$sunnikuupaev = trim($_POST['sunnikuupaev'] ?? '');
$suurus = $_POST['suurus'] ?? '';
$varvus = trim($_POST['varvus'] ?? '');
$asukoht = trim($_POST['asukoht'] ?? '');
$staatus = $_POST['staatus'] ?? '';
$luhikirjeldus = trim($_POST['luhikirjeldus'] ?? '');
$kirjeldus = trim($_POST['kirjeldus'] ?? '');
$steriliseeritud = isset($_POST['steriliseeritud']) ? 1 : 0;
$kiibistatud = isset($_POST['kiibistatud']) ? 1 : 0;
$pilt = $_FILES['pilt'] ?? null;
$pildi_laiend = '';

if ($nimi === '') {
    $vead[] = 'Sisesta looma nimi.';
}
if (!$liik_id) {
    $vead[] = 'Vali looma liik.';
}
if (!$toug_id) {
    $vead[] = 'Vali looma tõug.';
}
if (!in_array($sugu, ['isane', 'emane'], true)) {
    $vead[] = 'Vali looma sugu.';
}
if ($vanus === false || $vanus === null || $vanus < 0) {
    $vead[] = 'Vanus peab olema täisarv (0 või suurem).';
}
if ($sunnikuupaev !== '') {
    $kuupaev = DateTime::createFromFormat('Y-m-d', $sunnikuupaev);
    if (!$kuupaev || $kuupaev->format('Y-m-d') !== $sunnikuupaev) {
        $vead[] = 'Sünnikuupäev on vigane.';
    }
}
if (!in_array($suurus, ['väike', 'keskmine', 'suur'], true)) {
    $vead[] = 'Vali looma suurus.';
}
if (!in_array($staatus, ['saadaval', 'broneeritud', 'hoolduses'], true)) {
    $vead[] = 'Vali looma staatus.';
}
if ($varvus === '') {
    $vead[] = 'Sisesta looma värvus.';
}
if ($asukoht === '') {
    $vead[] = 'Sisesta looma asukoht.';
}
if ($luhikirjeldus === '') {
    $vead[] = 'Sisesta lühikirjeldus.';
}
if ($kirjeldus === '') {
    $vead[] = 'Sisesta kirjeldus.';
}

// Tõug peab kuuluma valitud liigile
if ($liik_id && $toug_id) {
    $stmt_toug = $conn->prepare("SELECT id FROM toud WHERE id = ? AND liik_id = ?");
    $stmt_toug->bind_param("ii", $toug_id, $liik_id);
    $stmt_toug->execute();
    if ($stmt_toug->get_result()->num_rows === 0) {
        $vead[] = 'Valitud tõug ei kuulu valitud liigile.';
    }
    $stmt_toug->close();
}

// Pildi kontroll (pilt ei ole kohustuslik)
if ($pilt && $pilt['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($pilt['error'] === UPLOAD_ERR_INI_SIZE || $pilt['error'] === UPLOAD_ERR_FORM_SIZE) {
        $vead[] = 'Pilt on liiga suur.';
    } elseif ($pilt['error'] !== UPLOAD_ERR_OK) {
        $vead[] = 'Pildi üleslaadimine ebaõnnestus.';
    } else {
        $pildi_laiend = strtolower(pathinfo($pilt['name'], PATHINFO_EXTENSION));
        if (!in_array($pildi_laiend, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $vead[] = 'Lubatud on ainult jpg, png ja webp pildid.';
        } elseif ($pilt['size'] > 5 * 1024 * 1024) {
            $vead[] = 'Pilt võib olla kuni 5 MB.';
        } elseif (getimagesize($pilt['tmp_name']) === false) {
            $vead[] = 'Valitud fail ei ole pilt.';
        }
    }
}

// Salvestab pildi kausta assets/images unikaalse nimega
function salvesta_pilt($pilt, $laiend)
{
    $uus_nimi = time() . '_' . bin2hex(random_bytes(4)) . '.' . $laiend;
    $asukoht = __DIR__ . '/../../assets/images/' . $uus_nimi;

    if (move_uploaded_file($pilt['tmp_name'], $asukoht)) {
        return $uus_nimi;
    }
    return false;
}
