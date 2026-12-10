<?php

$host = "localhost";
$user = "kapakodu_app";
$pw = "Kapakodu2026";
$db = "kapakodu";

$conn = new mysqli($host, $user, $pw, $db);

if ($conn->connect_error) {
    die("Ühenduse loomine ebaõnnestus: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
date_default_timezone_set("Europe/Tallinn");

// Muudab teksti HTML-is turvaliseks (kaitse XSS-i vastu)
function e($tekst)
{
    return htmlspecialchars((string) $tekst, ENT_QUOTES, 'UTF-8');
}

// Looma staatuse märgi värv
function staatuse_klass($staatus)
{
    if ($staatus === 'saadaval') {
        return 'bg-success';
    }
    if ($staatus === 'broneeritud') {
        return 'bg-warning text-dark';
    }
    return 'bg-secondary';
}
