<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try {
    if (isset($_POST['banuserid'])) {
        $userToBan = getUser($pdo, $_POST['banuserid']);
        if ($userToBan['admin_check'] == 0) {
            deleteUser($pdo, $_POST['banuserid']);
            $banSuccess = true;
        }
    }

    $users = allUsers($pdo);
    $title = 'Manage Users';

    ob_start();
    include '../templates/admin_users.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>
