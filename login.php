<?php
//session starten
session_start();
//DB Verbindung herstellen
include 'db.php'; 

// Wenn das Login-Formular abgeschickt wurde
if (isset($_POST['login'])) {

    // Benutzerdaten aus dem Formular
    $username = $_POST['username'];
    //Passwort als Hash speichern
    $password = md5($_POST['password']);

    //Nutzer prüfen
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);
    // Wenn Daten gefunden wurde: Session setzen und auf download weiterleiten
    if ($result && $result->num_rows > 0) {
        $_SESSION['user'] = $username;
        header("Location: download.php");
        exit();
    }

    //falls falsche Login Daten
    echo "Falsche Login-Daten";
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="author" content="David Danninger">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section>
    <h1>Login</h1>

    <form method="POST">
        <input type="text" name="username" placeholder="Benutzername">
        <input type="password" name="password" placeholder="Passwort">

        <button type="submit" name="login">Login</button>
    </form>
</section>

</body>
</html>