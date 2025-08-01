<?php
// save_stats.php

session_start();
header('Content-Type: application/json');

// 1) Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method Not Allowed']);
    exit;
}

// 2) Must be logged in
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

// 3) Decode & validate JSON payload
$input = json_decode(file_get_contents('php://input'), true);
if (
    !is_array($input) ||
    !isset(
      $input['puzzle_size'],
      $input['time_taken_seconds'],
      $input['moves_count'],
      $input['win_status'],
      $input['used_cheat']
    )
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid payload']);
    exit;
}

// 4) If they cheated, skip saving entirely
if ((int)$input['used_cheat'] === 1) {
    // Acknowledge but do not insert
    echo json_encode([
      'success' => true,
      'skipped' => 'cheated_game_not_recorded'
    ]);
    exit;
}

// 5) Extract fields
$puzzleSize  = $input['puzzle_size'];
$timeSeconds = (int)$input['time_taken_seconds'];
$movesCount  = (int)$input['moves_count'];
$winStatus   = (int)$input['win_status'];
$bgImageId   = isset($input['background_image_id']) 
             ? (int)$input['background_image_id'] 
             : null;

// 6) Insert into DB
require_once __DIR__ . '/db.php';

try {
    $stmt = $pdo->prepare("
        INSERT INTO game_stats
          (user_id, puzzle_size, time_taken_seconds, moves_count, win_status, background_image_id, game_date, used_cheat)
        VALUES
          (:uid, :puz, :time, :moves, :win, :bgid, NOW(), 0)
    ");
    $stmt->execute([
        ':uid'   => $_SESSION['user_id'],
        ':puz'   => $puzzleSize,
        ':time'  => $timeSeconds,
        ':moves' => $movesCount,
        ':win'   => $winStatus,
        ':bgid'  => $bgImageId
    ]);

    echo json_encode([
      'success' => true,
      'stat_id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
      'success' => false,
      'error'   => $e->getMessage()
    ]);
}
