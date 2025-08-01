<?php
// register.php
session_start();
require_once __DIR__ . '/db.php';

// Redirect logged‑in users
if (isset($_SESSION['user_id'])) {
    header('Location: game.php');
    exit;
}

$error    = '';
$username = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $pwd      = $_POST['password']      ?? '';
    $pwd2     = $_POST['password2']     ?? '';

    if (!$username || !$email || !$pwd || !$pwd2) {
        $error = 'All fields are required.';
    } elseif ($pwd !== $pwd2) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare('SELECT 1 FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Username or email already taken.';
        } else {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            $pdo->prepare(
              'INSERT INTO users (username, password_hash, email)
               VALUES (?, ?, ?)'
            )->execute([$username, $hash, $email]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register – Fifteen Puzzle</title>
  <link rel="stylesheet" href="styles.css?v=10">
</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
    <div>Fifteen Puzzle</div>
    <div class="nav-links">
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    </div>
  </div>

  <!-- Centered Registration Form -->
  <div class="container">
    <h2>Register</h2>
    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="register.php">
      <label>
        Username
        <input name="username" type="text" required value="<?= htmlspecialchars($username) ?>">
      </label>
      <label>
        Email
        <input name="email" type="email" required value="<?= htmlspecialchars($email) ?>">
      </label>
      <label>
        Password
        <input name="password" type="password" required>
      </label>
      <label>
        Confirm Password
        <input name="password2" type="password" required>
      </label>
      <button type="submit">Register</button>
    </form>

    <!-- Prompt to login -->
    <p style="text-align:center; margin-top:1em; font-size:0.9rem;">
      Already have an account?
      <a href="login.php" style="color:#1a2a6c; text-decoration:underline;">
        Log in here
      </a>.
    </p>
  </div>

</body>
</html>
