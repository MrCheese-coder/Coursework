<?php
// Check if user is logged in and is an admin
session_start();
if (!isset($_SESSION['UserLogged']) || $_SESSION['UserLogged'] != true || !isset($_SESSION['IsAdmin']) || $_SESSION['IsAdmin'] != 1) {
    header('Location: ../login/login.php');
    exit;
}
?>
