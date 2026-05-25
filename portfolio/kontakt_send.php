<?php
//DB verbindung herstellen
require_once 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kontakt.php');
    exit();
}

//Formulardaten lesn
//trim um unbeabsichtigt leerzeichen zu löschen
$name = ($_POST['name'] ?? '');
$email = ($_POST['email'] ?? '');
$nachricht = ($_POST['nachricht'] ?? '');

//Pflichtfelder müssen ausgefüllt sein
if ($name === '' || $email === '' || $nachricht === '') {
    header('Location: kontakt.php');
    exit();
}

//prüft E-Mail Format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: kontakt.php');
    exit();
}

//Nachricht in DB speichern
$stmt = $conn->prepare('INSERT INTO contact_requests (name, email, message) VALUES (?, ?, ?)');
//gegen SQL-Injection
if ($stmt) {
    $stmt->bind_param('sss', $name, $email, $nachricht);
    $stmt->execute();
    $stmt->close();
}

//Nach senden erfolgt Weiterleitung
header('Location: kontakt.php?sent=1');
exit();


