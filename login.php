<?php
// login.php
session_start();
require_once __DIR__ . '/db.php';
if (isset($_SESSION['user_id'])) {
    header('Location: game.php');
    exit;
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $pwd      = $_POST['password'] ?? '';

    if ($username === '' || $pwd === '') {
        $error = 'Please fill in both fields.';
    } else {
        $stmt = $pdo->prepare('SELECT user_id, username, password_hash FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($pwd, $user['password_hash'])) {
            $_SESSION['user_id']  = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            session_regenerate_id(true);
            header('Location: game.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login – Fifteen Puzzle</title>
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

  <!-- Centered Login Form -->
<div class="container form-container">
    <h2>Login</h2>
    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
      <label>
        Username
        <input name="username" type="text" required
               value="<?= htmlspecialchars($username) ?>">
      </label>
      <label>
        Password
        <input name="password" type="password" required>
      </label>
      <button type="submit">Log In</button>
    </form>

    <!-- New register prompt -->
    <p style="text-align:center; margin-top:1em; font-size:0.9rem;">
      Don’t have an account?
      <a href="register.php" style="color:#1a2a6c; text-decoration:underline;">
        Register here
      </a>
    </p>
  </div>

</body>
</html>

