<?php
require_once('includes/config.php');

$vead = [];

// Vormi algväärtused
$nimi = $sugu = $suurus = $varvus = $asukoht = $luhikirjeldus = $kirjeldus = $sunnikuupaev = '';
$liik_id = $toug_id = $vanus = '';
$staatus = 'saadaval';
$steriliseeritud = 0;
$kiibistatud = 0;
$praegune_pilt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Loe ja kontrolli vormi andmed
    require 'includes/looma_kontroll.php';

    // Laadi pilt üles
    $pildi_nimi = 'default.png';
    if (empty($vead) && $pildi_laiend !== '') {
        $pildi_nimi = salvesta_pilt($pilt, $pildi_laiend);
        if ($pildi_nimi === false) {
            $vead[] = 'Pildi salvestamine ebaõnnestus.';
        }
    }

    // Lisa loom ettevalmistatud päringuga
    if (empty($vead)) {
        $tootaja_id = $_SESSION['kasutaja']['id']; // sisseloginud töötaja
        $sunnikuupaev_db = $sunnikuupaev === '' ? null : $sunnikuupaev;

        $sql = "INSERT INTO loomad (liik_id, toug_id, tootaja_id, nimi, sugu, vanus, sunnikuupaev, suurus, varvus,
                                    asukoht, luhikirjeldus, kirjeldus, pilt, staatus, steriliseeritud, kiibistatud, lisatud)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiississssssssii", $liik_id, $toug_id, $tootaja_id, $nimi, $sugu, $vanus, $sunnikuupaev_db,
            $suurus, $varvus, $asukoht, $luhikirjeldus, $kirjeldus, $pildi_nimi, $staatus, $steriliseeritud, $kiibistatud);
        $stmt->execute();

        header('Location: animals.php?added=1');
        exit;
    }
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

$vormi_action = 'animal_add.php';
$vormi_pealkiri = 'Lisa uus loom';
$nupu_tekst = 'Salvesta';

$lehe_pealkiri = 'Lisa loom';
require_once('includes/header.php');
require 'includes/looma_vorm.php';
require_once('includes/footer.php');
