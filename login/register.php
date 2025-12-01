<?php
// Registration page + handler
include '../includes/DatabaseConnection.php';

$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = '';
    if (isset($_POST['name'])) {
        $name = trim($_POST['name']);
    }
    $email = '';
    if (isset($_POST['email'])) {
        $email = trim($_POST['email']);
    }
    $password = '';
    if (isset($_POST['password'])) {
        $password = trim($_POST['password']);
    }

    if ($name == '' || $email == '' || $password == '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        // Check for duplicate email
        $checkSql = 'SELECT COUNT(*) FROM user WHERE email = :email';
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([':email' => $email]);
        $emailExists = $checkStmt->fetchColumn();
        if ($emailExists) {
          $errors[] = 'An account with this email already exists.';
        }
        if (!$emailExists) {
          try {
            // Hash password for security
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            // Insert user with admin_check = 0
            $sql = 'INSERT INTO user (name, email, password, admin_check) VALUES (:name, :email, :password, 0)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hashedPassword]);
            $success = true;
          } catch (PDOException $e) {
            // handle DB errors
            $errors[] = 'Database error: ' . $e->getMessage();
          }
        }
    }
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register</title>
  <link href="../questions.css" rel="stylesheet">
</head>
<body>
  <header><h1>Greenwich's Question Forum</h1></header>
  <nav>
      <ul>
          <li><a href="../index.php">Home</a></li>
          <li><a href="../questions.php">Questions List</a></li>
          <li><a href="login.php">Login</a></li>
      </ul>
  </nav>
  <main>
    <div style="max-width:420px; margin: 2rem auto;">
      <div class="login-card">
        <h2>Create an account</h2>

        <?php if ($success): ?>
          <p class="login-note">Registration successful. You can now <a href="login.php">log in</a>.</p>
        <?php else: ?>

          <?php if (!empty($errors)): ?>
            <div class="errors">
              <ul>
                <?php foreach ($errors as $err): ?>
                  <li><?=htmlspecialchars($err, ENT_QUOTES, 'UTF-8')?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" action="">
            <div class="login-field">
              <label for="name">Full name</label>
              <input type="text" id="name" name="name" value="<?php if (isset($_POST['name'])) { echo htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8'); } ?>" required>
            </div>
            <div class="login-field">
              <label for="email">Email</label>
              <input type="text" id="email" name="email" value="<?php if (isset($_POST['email'])) { echo htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8'); } ?>" required>
            </div>
            <div class="login-field">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" required>
            </div>
            <div class="login-actions">
              <input type="submit" value="Register">
              <a href="../index.php" class="btn-cancel">Cancel</a>
            </div>
          </form>
          <p style="margin-top: 1rem; text-align: center; font-size: 0.9rem; color: #666;">
            Already have an account? <a href="login.php" style="color: #003366; font-weight: 600; text-decoration: none;">Login here</a>
          </p>
        <?php endif; ?>
      </div>
    </div>
  </main>
  <footer>&copy; GQF 2025</footer>
</body>
</html>
