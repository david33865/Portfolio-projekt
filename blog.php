<?php
//DB Verbindung aufbauen
include 'db.php';

?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <title>Blog</title>
    <meta name="author" content="David Danninger">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<section>
    <h1>Meine Projekte</h1>
    <p>
        Hier werden meine Arbeiten und Projekte angezeigt.
    </p>
<?php
// SQL-Abfrage um bestehende Blogs zu laden
$sql = "SELECT * FROM posts ORDER BY erstellt_am DESC";
// SQL ausführen
$result = $conn->query($sql);
// Beiträge anzeigen
while($row = $result->fetch_assoc()) {

    // Titel anzeigen
    echo "<h2>" . $row['titel'] . "</h2>";

    // Inhalt anzeigen
    echo "<p>" . $row['inhalt'] . "</p>";

    // Linie zwischen Beiträgen
    echo "<hr>";
}
?>
</section>
<?php include 'footer.php'; ?>
</body>
</html>