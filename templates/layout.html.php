<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title></title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="questions.css" rel="stylesheet">
        <title><?=$title?></title>
    </head>
    <body>
        <header><h1>Greenwich's Question Forum</h1></header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="questions.php">Questions List</a></li>
                <li><a href="contact.php">Contact Admin</a></li>
                <?php if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true): ?>
                    <?php if (isset($_SESSION['IsAdmin']) && $_SESSION['IsAdmin'] == true): ?>
                        <li><a href="admin/questions.php">Admin Site</a></li>
                    <?php endif; ?>
                    <li><span style="color: #666; margin: 0 10px;"><a href="profile.php" style="color: #666; text-decoration: none;">Welcome, <?=htmlspecialchars($_SESSION['UserName'], ENT_QUOTES, 'UTF-8')?></a></span></li>
                    <li><a href="login/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login/login.php">Login / Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <main>
            <?=$output?>
        </main>
        <footer>&copy; GQF 2025</footer>
    </body>
</html>