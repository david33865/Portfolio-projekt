<?php
//falls nicht bereits eine Session gestartet wurde
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <h1>Mein Portfolio</h1>
</header>

<nav>
    <a href="index.php">Startseite</a>
    <a href="blog.php">Blog</a>
    <a href="download.php">Download</a>
    <a href="kontakt.php">Kontakt</a>

<?php if(isset($_SESSION['user'])): ?>
    <a href="admin.php">Backend</a>
    <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a>
<?php endif; ?>

</nav>