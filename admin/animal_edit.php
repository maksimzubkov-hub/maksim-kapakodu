<?php
require_once('includes/config.php');

$vead = [];

// Muudetava looma ID aadressiribalt
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: animals.php');
    exit;
}

// Looma olemasolevad andmed
$stmt = $conn->prepare("SELECT * FROM loomad WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$loom = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$loom) {
    header('Location: animals.php');
    exit;
}

$praegune_pilt = $loom['pilt'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Loe ja kontrolli muudetud andmed
    require 'includes/looma_kontroll.php';

    // Uus pilt asendab vana, muidu jääb vana pilt alles
    $pildi_nimi = $praegune_pilt;
    if (empty($vead) && $pildi_laiend !== '') {
        $uus_pilt = salvesta_pilt($pilt, $pildi_laiend);
        if ($uus_pilt === false) {
            $vead[] = 'Pildi salvestamine ebaõnnestus.';
        } else {
            $pildi_nimi = $uus_pilt;
        }
    }

    // Uuenda loom ettevalmistatud päringuga
    if (empty($vead)) {
        $sunnikuupaev_db = $sunnikuupaev === '' ? null : $sunnikuupaev;

        $sql = "UPDATE loomad
                SET liik_id = ?, toug_id = ?, nimi = ?, sugu = ?, vanus = ?, sunnikuupaev = ?, suurus = ?, varvus = ?,
                    asukoht = ?, luhikirjeldus = ?, kirjeldus = ?, pilt = ?, staatus = ?, steriliseeritud = ?, kiibistatud = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iississssssssiii", $liik_id, $toug_id, $nimi, $sugu, $vanus, $sunnikuupaev_db, $suurus, $varvus,
            $asukoht, $luhikirjeldus, $kirjeldus, $pildi_nimi, $staatus, $steriliseeritud, $kiibistatud, $id);
        $stmt->execute();

        header('Location: animals.php?updated=1');
        exit;
    }
} else {
    // Kuva looma olemasolevad andmed vormis
    $nimi = $loom['nimi'];
    $liik_id = $loom['liik_id'];
    $toug_id = $loom['toug_id'];
    $sugu = $loom['sugu'];
    $vanus = $loom['vanus'];
    $sunnikuupaev = $loom['sunnikuupaev'] ?? '';
    $suurus = $loom['suurus'];
    $varvus = $loom['varvus'];
    $asukoht = $loom['asukoht'];
    $staatus = $loom['staatus'];
    $luhikirjeldus = $loom['luhikirjeldus'];
    $kirjeldus = $loom['kirjeldus'];
    $steriliseeritud = $loom['steriliseeritud'];
    $kiibistatud = $loom['kiibistatud'];
}

// Liigid ja tõud valikukastide jaoks
$liigid = $conn->query("SELECT id, nimetus FROM liigid ORDER BY nimetus")->fetch_all(MYSQLI_ASSOC);

$toud_liigiti = [];
$result_toud = $conn->query("SELECT toud.id, toud.nimetus, liigid.nimetus AS liik
                             FROM toud
                             JOIN liigid ON toud.liik_id = liigid.id
                             ORDER BY liigid.nimetus, toud.nimetus");
while ($toug = $result_toud->fetch_assoc()) {
    $toud_liigiti[$toug['liik']][] = $toug;
}

$vormi_action = 'animal_edit.php?id=' . $id;
$vormi_pealkiri = 'Muuda looma: ' . $loom['nimi'];
$nupu_tekst = 'Salvesta muudatused';

$lehe_pealkiri = 'Muuda looma';
require_once('includes/header.php');
require 'includes/looma_vorm.php';
require_once('includes/footer.php');
