<?php
// leaderboard.php
session_start();
require_once __DIR__ . '/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// fetch top 10 solves where cheat was NOT used
$stmt = $pdo->query("
  SELECT 
    u.username,
    gs.time_taken_seconds AS t,
    gs.moves_count        AS m
  FROM game_stats gs
  JOIN users u ON u.user_id = gs.user_id
  WHERE gs.win_status   = 1
    AND gs.puzzle_size  = '4x4'
    AND (gs.used_cheat IS NULL OR gs.used_cheat = 0)
  ORDER BY t ASC, m ASC
  LIMIT 10
");
$leaders = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fifteen Puzzle — Leaderboard</title>
  <link rel="stylesheet" href="styles.css?v=1.2">
</head>
<body>

  <div class="navbar">
    <div class="brand">Fifteen Puzzle</div>
    <div class="nav-links">
      <a href="game.php">Game</a>
      <a href="profile.php">Profile</a>
      <a href="leaderboard.php">Leaderboard</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="leaderboard-container">
    <h2>Top 10 Fastest Solves</h2>
    <?php if (empty($leaders)): ?>
      <p class="error">No one has completed a puzzle yet!</p>
    <?php else: ?>
      <table>
        <thead>
          <tr><th>#</th><th>Player</th><th>Time (s)</th><th>Moves</th></tr>
        </thead>
        <tbody>
          <?php foreach ($leaders as $i => $row): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($row['username'], ENT_QUOTES) ?></td>
            <td><?= (int)$row['t'] ?></td>
            <td><?= (int)$row['m'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
    <p style="text-align:center; margin-top:1em;">
      <a href="game.php" class="upload-link">← Back to Game</a>
    </p>
  </div>

  <p style="max-width:600px;margin:20px auto;text-align:right;">
    <a href="https://validator.w3.org/">XHTML Validator</a> |
    <a href="https://jigsaw.w3.org/css-validator/">CSS Validator</a>
  </p>

</body>
</html>
