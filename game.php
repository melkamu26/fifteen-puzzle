<?php
// game.php
session_start();
require_once __DIR__ . '/db.php';

// 1) Redirect if not logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 2) Get & cache username
if (!empty($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    $stmt = $pdo->prepare("SELECT username FROM users WHERE user_id = ?");
    $stmt->execute([ $_SESSION['user_id'] ]);
    $username = $stmt->fetchColumn();
    $_SESSION['username'] = $username;
}
$username = htmlspecialchars($username, ENT_QUOTES);

// 3) Fetch personal best for 4×4 (excluding cheated games)
$stmt = $pdo->prepare("
    SELECT 
      MIN(time_taken_seconds) AS best_time,
      MIN(moves_count)        AS best_moves
    FROM game_stats
    WHERE user_id     = ?
      AND puzzle_size = '4x4'
      AND win_status  = 1
      AND used_cheat  = 0
");
$stmt->execute([ $_SESSION['user_id'] ]);
$best = $stmt->fetch();
$bestTime  = $best['best_time']  !== null ? (int)$best['best_time']  : null;
$bestMoves = $best['best_moves'] !== null ? (int)$best['best_moves'] : null;

// 4) Load background options (4 global + your uploads)
$stmt = $pdo->prepare("
    SELECT image_name, image_url
      FROM background_images
     WHERE (is_active = 1 AND uploaded_by_user_id IS NULL)
        OR uploaded_by_user_id = ?
     ORDER BY image_name
");
$stmt->execute([ $_SESSION['user_id'] ]);
$bgs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5) Fetch top 10 leaderboard (no cheats)
$leaders = $pdo->query("
    SELECT u.username, gs.time_taken_seconds AS t, gs.moves_count AS m
      FROM game_stats gs
      JOIN users u ON u.user_id = gs.user_id
     WHERE gs.win_status  = 1
       AND gs.puzzle_size = '4x4'
       AND (gs.used_cheat IS NULL OR gs.used_cheat = 0)
     ORDER BY t ASC, m ASC
     LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fifteen Puzzle</title>
  <link rel="stylesheet" href="styles.css?v=1.6">
  <script defer src="fifteen.js?v=1.6"></script>
</head>
<body>

  <div class="game-container">

    <!-- Navbar -->
    <div class="navbar">
      <div class="brand">Welcome, <?= $username ?>!</div>
      <div class="nav-links">
        <a href="game.php">Game</a>
        <a href="profile.php">Profile</a>
        <a href="leaderboard.php">Leaderboard</a>
        <a href="logout.php">Logout</a>
      </div>
    </div>

    <!-- Stats & Top Controls -->
    <div id="stats">
      <div class="stat">
        <span class="label">Moves</span>
        <span id="moveCount" class="value">0</span>
      </div>
      <div class="stat">
        <span class="label">Best</span>
        <span class="value">
          <?php if ($bestTime !== null): ?>
            <?= $bestTime ?>s / <?= $bestMoves ?> moves
          <?php else: ?>
            You haven’t completed a puzzle yet
          <?php endif; ?>
        </span>
      </div>
      <div class="stat">
        <span class="label">Time</span>
        <span id="timer" class="value">0s</span>
      </div>
    </div>

    <div id="top-controls">
      <button id="shufflebutton">Shuffle &amp; Start</button>
      <button id="pausebutton" disabled>Pause</button>
      <button id="restartbutton" disabled>Restart</button>
    </div>

    <!-- Puzzle Board -->
    <div id="puzzlearea"></div>

    <!-- Bottom Controls -->
    <div id="bottom-controls">
      <button id="cheatbutton" disabled>Cheat</button>
      <label for="bgSelect">Background
        <select id="bgSelect">
          <?php foreach ($bgs as $bg): ?>
            <option value="<?= htmlspecialchars($bg['image_url'], ENT_QUOTES) ?>">
              <?= htmlspecialchars($bg['image_name'], ENT_QUOTES) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <a href="upload_background.php" class="upload-link">Upload Background</a>
    </div>

    <!-- Win Message & Audio -->
    <div id="winMessage"></div>
    <audio id="bgMusic" src="adrenaline.mp3" loop></audio>

    <!-- Win Overlay -->
    <div id="winOverlay" class="hidden">
      <div class="overlay-content">
        <p id="overlayMsg"></p>
        <button id="playAgainBtn">Play Again</button>
        <button id="profileBtn">Your Profile</button>
        <button id="leaderboardBtn">Leaderboard</button>
        <button id="logoutBtn">Logout</button>
      </div>
    </div>

    <!-- Leaderboard Panel -->
    <div class="leaderboard-container">
      <h2>Top 10 Fastest Solves</h2>
      <?php if (empty($leaders)): ?>
        <p class="error">No completed games yet.</p>
      <?php else: ?>
        <table>
          <tr><th>#</th><th>Player</th><th>Time (s)</th><th>Moves</th></tr>
          <?php foreach ($leaders as $i => $row): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= htmlspecialchars($row['username'], ENT_QUOTES) ?></td>
              <td><?= (int)$row['t'] ?></td>
              <td><?= (int)$row['m'] ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div>

    <!-- Footer -->
    <p style="max-width:600px;margin:20px auto;text-align:right;">
      <a href="https://validator.w3.org/">XHTML Validator</a> |
      <a href="https://jigsaw.w3.org/css-validator/">CSS Validator</a>
    </p>

  </div><!-- /.game-container -->
</body>
</html>
