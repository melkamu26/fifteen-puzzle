<?php
// upload_background.php
session_start();
require_once __DIR__ . '/db.php';

// redirect if not logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$msg   = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['bgfile']) && $_FILES['bgfile']['error'] === UPLOAD_ERR_OK) {
        // MIME check
        $finfo   = new finfo(FILEINFO_MIME_TYPE);
        $mime    = $finfo->file($_FILES['bgfile']['tmp_name']);
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif'];
        if (!isset($allowed[$mime])) {
            $error = 'Only JPG, PNG or GIF files are allowed.';
        } else {
            $ext       = $allowed[$mime];
            $basename  = bin2hex(random_bytes(8));
            $filename  = "bg_{$basename}.{$ext}";
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $target = $uploadDir . $filename;

            if (!move_uploaded_file($_FILES['bgfile']['tmp_name'], $target)) {
                $error = 'Failed to move the uploaded file.';
            } else {
                // Insert into DB (user's own upload)
                $url = 'uploads/' . $filename;
                $stmt = $pdo->prepare("
                    INSERT INTO background_images
                      (image_name, image_url, is_active, uploaded_by_user_id)
                    VALUES
                      (?,           ?,         0,         ?)
                ");
                $stmt->execute([
                    $_FILES['bgfile']['name'],
                    $url,
                    $_SESSION['user_id']
                ]);
                $msg = 'Upload successful! You can now select it in the game.';
            }
        }
    } else {
        $error = 'Please choose an image to upload.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Background – Fifteen Puzzle</title>
  <link rel="stylesheet" href="styles.css?v=1.5">
</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
    <div class="brand">Fifteen Puzzle</div>
    <div class="nav-links">
      <a href="game.php">Game</a>
      <a href="profile.php">Profile</a>
      <a href="leaderboard.php">Leaderboard</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <!-- Upload Form -->
  <div class="container form-container">
    <h2>Upload Your Background</h2>

    <?php if ($msg): ?>
      <p style="color:green; text-align:center;"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label for="bgfile">Choose an image (JPG, PNG, GIF):</label>
      <input type="file" id="bgfile" name="bgfile" accept="image/*" required>
      <button type="submit">Upload</button>
    </form>

<p style="text-align:center; margin-top:1em;">
  <a href="game.php"
     class="upload-link"
     style="color: #000; text-decoration: underline;"
  >← Back to Game</a>
</p>

  </div>

  <!-- Footer validators -->
  <p style="max-width:600px; margin:20px auto; text-align:right; position:relative; z-index:1;">
    <a href="https://validator.w3.org/">XHTML Validator</a> |
    <a href="https://jigsaw.w3.org/css-validator/">CSS Validator</a>
  </p>
</body>
</html>
