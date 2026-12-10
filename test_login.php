<?php
// AJUTINE testfail: töötaja otsimine e-posti järgi ja parooli kontroll

require_once 'includes/config.php';

$email = 'maksim@kapakodu.ee';
$sisestatud_parool = 'Kapakodu123';

$stmt = $conn->prepare("SELECT id, nimi, email, parool, roll FROM tootajad WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$tootaja = $result->fetch_assoc();

echo "<pre>";
print_r($tootaja);
echo "</pre>";

if ($tootaja && password_verify($sisestatud_parool, $tootaja['parool'])) {
    echo "Kasutaja andmed on õiged.";
} else {
    echo "Vale e-posti aadress või parool.";
}
