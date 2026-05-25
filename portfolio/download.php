<?php
session_start();
// Prüfen ob Benutzer eingeloggt ist
if(!isset($_SESSION['user'])) {
    // Falls nicht eingeloggt
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Download</title>
    <meta name="author" content="David Danninger">
    <link rel="stylesheet" href="style.css">

</head>
<body>
<?php include 'header.php'; ?>
<section>
    <h1>Downloads</h1>
    <p>
        Hier befinden sich meine Dokumente.
    </p>

    <a href="uploads/test-Lebenslauf.txt" download>
        Lebenslauf herunterladen
    </a><br>
     <a href="uploads/test-Bewerbung.txt" download>
        Bewerbung herunterladen
    </a>
</section>
<?php include 'footer.php'; ?>
</body>
</html>