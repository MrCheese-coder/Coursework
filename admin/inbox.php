<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try {
    if (isset($_POST['markRead'])) {
        $messageId = $_POST['messageId'];
        markMessageAsRead($pdo, $messageId);
    }

    $messages = getAdminMessages($pdo, $_SESSION['UserId']);
    $unreadCount = getUnreadMessageCount($pdo, $_SESSION['UserId']);
    $title = 'Inbox';

    ob_start();
    include '../templates/admin_inbox.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>
