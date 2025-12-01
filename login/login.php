<?php
session_start();
// If already logged in as user, redirect to homepage
if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] === true) {
    header('Location: index.php'); exit;
}

$fail = isset($_GET['fail']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login</title>
  <link href="../questions.css" rel="stylesheet">
</head>
<body class="login-page">
  <div class="login-card">
    <h2>Login</h2>
    <?php if ($fail): ?>
      <div class="errors"><ul><li>Invalid credentials. Please try again.</li></ul></div>
    <?php endif; ?>
    <form method="post" action="login_validate.php">
      <div class="login-field">
        <label for="identifier">Email</label>
        <input type="text" id="identifier" name="identifier" required>
      </div>
      <div class="login-field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="login-actions">
        <input type="submit" value="Sign in">
        <a href="../index.php" class="btn-cancel">Cancel</a>
      </div>
    </form>
    <p style="margin-top: 1rem; text-align: center; font-size: 0.9rem; color: #666;">
      Don't have an account? <a href="register.php" style="color: #003366; font-weight: 600; text-decoration: none;">Register here</a>
    </p>
  </div>
</body>
</html>