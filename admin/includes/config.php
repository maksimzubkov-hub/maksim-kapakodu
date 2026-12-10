<?php
// Administraatori ala kasutab sama andmebaasiühendust nagu avalik osa
require_once __DIR__ . '/../../includes/config.php';

// Sisselogimata kasutaja suunatakse sisselogimise lehele
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['kasutaja'])) {
    header("Location: ../login.php");
    exit;
}
