<?php

// Session starten, falls noch keine aktiv ist
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session löschen
$_SESSION = [];
session_destroy();

// Zurück zur Startseite
header("Location: index.php");

exit();
?>
