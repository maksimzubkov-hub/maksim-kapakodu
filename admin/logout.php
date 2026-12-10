<?php
session_start();

// Kustutame sessiooni andmed
session_unset();
session_destroy();

header("Location: ../login.php");
exit;
