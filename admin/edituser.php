<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try {
    if (isset($_POST['admin_check'])) {
        $userid = $_POST['userid'];
        $adminCheck = $_POST['admin_check'];
        updateUserAdminCheck($pdo, $userid, $adminCheck);
        header('location: users.php');
    }
    if (!isset($_POST['admin_check'])) {
        $user = getUser($pdo, $_GET['userid']);
        $title = 'Edit user permissions';

        ob_start();
        include '../templates/edituser.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>
