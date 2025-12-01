<?php
session_start();
include '../includes/DatabaseConnection.php';

if (!isset($_POST['identifier']) || !isset($_POST['password'])) {
    header('Location: login.php?fail=1'); exit;
}

$email = trim($_POST['identifier']);
$password = trim($_POST['password']);

try {
    // Query by email only
    $sql = 'SELECT * FROM user WHERE email = :email LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: login.php?fail=1'); exit;
    }

    // Verify hashed password
    if (!password_verify($password, $user['password'])) {
        header('Location: login.php?fail=1'); exit;
    }

    // Set user session
    $_SESSION['UserLogged'] = true;
    $_SESSION['UserId'] = $user['userid'];
    $_SESSION['UserName'] = $user['name'];
    $_SESSION['IsAdmin'] = $user['admin_check'];

    // Redirect to admin area if user is admin, otherwise to home
    if ($user['admin_check']) {
        header('Location: ../admin/questions.php'); exit;
    }
    if (!$user['admin_check']) {
        header('Location: ../index.php'); exit;
    }

} catch (PDOException $e) {
    header('Location: login.php?fail=1'); exit;
}
