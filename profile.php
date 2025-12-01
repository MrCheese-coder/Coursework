<?php
session_start();

if (!isset($_SESSION['UserLogged']) || $_SESSION['UserLogged'] != true) {
    header('location: login/login.php');
    exit();
}

include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

try {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == 'updateProfile') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            updateUserProfile($pdo, $_SESSION['UserId'], $name, $email);
            $_SESSION['UserName'] = $name;
            $profileSuccess = 'Profile updated successfully!';
        }
        
        if ($action == 'updatePassword') {
            $currentPassword = $_POST['currentPassword'];
            $newPassword = $_POST['newPassword'];
            $confirmPassword = $_POST['confirmPassword'];

            $user = getUser($pdo, $_SESSION['UserId']);
            if (password_verify($currentPassword, $user['password'])) {
                if ($newPassword == $confirmPassword) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    updateUserPassword($pdo, $_SESSION['UserId'], $hashedPassword);
                    $passwordSuccess = 'Password updated successfully!';
                } else {
                    $passwordError = 'New passwords do not match.';
                }
            } else {
                $passwordError = 'Current password is incorrect.';
            }
        }
        
        if ($action == 'deleteAccount') {
            if (isset($_POST['confirmDelete'])) {
                deleteUser($pdo, $_SESSION['UserId']);
                session_destroy();
                header('location: index.php');
                exit();
            } else {
                $deleteError = 'Please confirm deletion.';
            }
        }
    }

    $user = getUser($pdo, $_SESSION['UserId']);
    $title = 'My Profile';

    ob_start();
    include 'templates/profile.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>
