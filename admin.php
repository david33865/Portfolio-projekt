<?php
//DB Verbindung aufbauen
session_start();
include 'db.php';
//falls nicht eingeloggt zurück zu Login Seite
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
// Prüfen ob Formular abgesendet wurde
if (isset($_POST['speichern'])) {
    // Formulardaten holen
    $titel = $_POST['titel'];
    $inhalt = $_POST['inhalt'];
    // SQL-Befehl zum Speichern
    $sql = "INSERT INTO posts (titel, inhalt)
            VALUES ('$titel', '$inhalt')";
    // SQL ausführen
    $conn->query($sql);
    // Erfolgsmeldung
    echo "Beitrag gespeichert!";
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Backend</title>
    <meta name="author" content="David Danninger">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <section>
        <h1>Backend</h1>
        <p>
            Hier können neue Blogbeiträge erstellt werden.
        </p>
        <form method="POST">

            <input type="text"
                name="titel"
                placeholder="Titel">

            <textarea name="inhalt"
                placeholder="Inhalt"></textarea>

            <button type="submit"
                name="speichern">Speichern</button>
        </form>
    </section>
    <?php include 'footer.php'; ?>
</body>
</html>