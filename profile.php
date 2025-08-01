<?php
// profile.php
session_start();
require_once __DIR__ . '/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// get/cached username
if (!empty($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    $stmt = $pdo->prepare("SELECT username FROM users WHERE user_id = ?");
    $stmt->execute([ $_SESSION['user_id'] ]);
    $username = $stmt->fetchColumn();
    $_SESSION['username'] = $username;
}
$username = htmlspecialchars($username, ENT_QUOTES);
// fetch account info
$stmt = $pdo->prepare("
  SELECT email, registration_date, last_login
    FROM users
   WHERE user_id = ?
");
$stmt->execute([ $_SESSION['user_id'] ]);
$userInfo = $stmt->fetch();
// 4) Fetch personal best by puzzle size, excluding cheated games
$stmt = $pdo->prepare("
    SELECT puzzle_size,
           MIN(time_taken_seconds) AS best_time,
           MIN(moves_count)        AS best_moves
      FROM game_stats
     WHERE user_id     = ?
       AND win_status  = 1
       AND (used_cheat IS NULL OR used_cheat = 0)
     GROUP BY puzzle_size
     ORDER BY puzzle_size
");

$stmt->execute([ $_SESSION['user_id'] ]);
$bests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Profile – Fifteen Puzzle</title>
  <!-- bump the version here -->
  <link rel="stylesheet" href="styles.css?v=1.3">
</head>
<body>

  <div class="navbar">…</div>

  <!-- use the new panel class here -->
  <div class="profile-container">
    <h2>Your Profile</h2>

    <p><strong>Username:</strong> <?= $username ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($userInfo['email'], ENT_QUOTES) ?></p>
    <p><strong>Registered:</strong>
      <?= date('F j, Y, g:ia', strtotime($userInfo['registration_date'])) ?>
    </p>
    <p><strong>Last login:</strong>
      <?= $userInfo['last_login']
         ? date('F j, Y, g:ia', strtotime($userInfo['last_login']))
         : '—' ?>
    </p>

    <h3>Your Personal Bests</h3>
    <?php if (count($bests)): ?>
      <table>
        <tr>
          <th>Puzzle Size</th>
          <th>Best Time (s)</th>
          <th>Fewest Moves</th>
        </tr>
        <?php foreach ($bests as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['puzzle_size'], ENT_QUOTES) ?></td>
            <td><?= (int)$row['best_time'] ?></td>
            <td><?= (int)$row['best_moves'] ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p>You haven’t completed any puzzles yet.</p>
    <?php endif; ?>

    <p style="text-align:center; margin-top:1em;">
      <a href="game.php" class="upload-link">← Back to Game</a>
    </p>
  </div>

  <p style="max-width:600px; margin:20px auto; text-align:right;">
    <a href="https://validator.w3.org/">XHTML Validator</a> |
    <a href="https://jigsaw.w3.org/css-validator/">CSS Validator</a>
  </p>

</body>
</html>
