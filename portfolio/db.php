<?php
//DB Verbindung herstellen
$conn = new mysqli("localhost", "root", "", "portfolio");

// Prüfen ob Verbindung funktioniert
if ($conn->connect_error) {

    die("Verbindung fehlgeschlagen");
}
?>