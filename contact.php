<?php
session_start();

if (!isset($_SESSION['UserLogged']) || $_SESSION['UserLogged'] != true) {
    header('location: login/login.php');
    exit();
}

try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    if (isset($_POST['sendContact'])) {
        $adminId = $_POST['adminId'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];
        $senderId = $_SESSION['UserId'];

        $admin = getUser($pdo, $adminId);
        
        if ($admin) {
            insertContactMessage($pdo, $senderId, $adminId, $subject, $message);
            $contactSuccess = 'Your message has been sent to ' . htmlspecialchars($admin['name'], ENT_QUOTES, 'UTF-8') . '!';
        } else {
            $contactError = 'Selected admin not found.';
        }
    }

    $admins = allAdmins($pdo);
    $title = 'Contact Admin';

    ob_start();
    include 'templates/contact.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>
