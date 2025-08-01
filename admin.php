<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    exit('Access denied');
}
require_once __DIR__ . '/db.php';

// e.g. list all users
$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>
<!DOCTYPE html><html><body>
<h1>Admin Dashboard</h1>
<h2>All Users</h2>
<table border="1">
  <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Reg Date</th><th>Action</th></tr>
  <?php foreach($users as $u): ?>
  <tr>
    <td><?=$u['user_id']?></td>
    <td><?=htmlspecialchars($u['username'])?></td>
    <td><?=htmlspecialchars($u['email'])?></td>
    <td><?=$u['role']?></td>
    <td><?=$u['registration_date']?></td>
    <td>
      <!-- e.g. forms to edit or deactivate -->
      <a href="edit_user.php?id=<?=$u['user_id']?>">Edit</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</body></html>
