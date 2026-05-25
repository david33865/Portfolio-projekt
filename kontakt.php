<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kontakt</title>
    <meta name="author" content="David Danninger">
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<header>
    <h1>Kontakt</h1>
</header>

<nav>
    <a href="index.php">Startseite</a>
    <a href="blog.php">Blog</a>
    <a href="download.php">Download</a>
    <a href="kontakt.php">Kontakt</a>
</nav>

<section>
    <h2>Kontaktdaten</h2>

    <p>Email: david@test.com</p>
    <p>Instagram: @davidtest</p>
    <p>Facebook: David</p>

    <h2>Kontaktformular</h2>

    <form name="kontaktForm" method="POST" action="kontakt_send.php" onsubmit="return validateForm()">
        <input type="text" name="name" placeholder="Name">
        <input type="email" name="email" placeholder="E-Mail">
        <textarea name="nachricht" placeholder="Nachricht"></textarea>

        <button type="submit">Senden</button>
    </form>

    <?php 
    //wenn KOntakt Formular abgeschickt wird
    if (isset($_GET['sent']) && $_GET['sent'] === '1'): ?>
        <p style="color: green;">Vielen Dank! Deine Nachricht wurde gesendet.</p>
    <?php endif; ?>
</section>

</body>
</html>
