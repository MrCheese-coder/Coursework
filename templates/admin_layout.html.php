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
        <link href="../questions.css" rel="stylesheet">
        <title><?=$title?></title>
    </head>
    <body class="admin">
        <header id="admin">
            <h1>Greenwich's Question Forum Admin Area<br/>
            Manage questions, modules and users
        </h1></header>
        <nav>
            <ul>
                <li><a href="questions.php">Questions List</a></li>
                <li><a href="addquestion.php">Add a new question</a></li>
                <li><a href="modules.php">Manage Modules</a></li>
                <li><a href="users.php">Manage Users</a></li>
                <li><a href="inbox.php">Inbox</a></li>
                <li><a href="../index.php">Public Site</a></li>
                <li style="margin-left: auto;"><span style="color: #666; margin: 0 10px;">Welcome, <?=htmlspecialchars($_SESSION['UserName'], ENT_QUOTES, 'UTF-8')?></span></li>
                <li><a href="../login/logout.php">Logout</a></li>
            </ul>
        </nav>
        <main>
            <?=$output?>
        </main>
        <footer>&copy; GQF 2025</footer>
    </body>
</html>