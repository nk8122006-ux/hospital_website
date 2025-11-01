<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
require 'db_connect.php';
$res = $conn->query("SELECT * FROM volunteers ORDER BY created_at DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Volunteers</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <h2>Volunteers</h2>
  <table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($r = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo htmlspecialchars($r['email']); ?></td>
          <td><?php echo htmlspecialchars($r['phone']); ?></td>
          <td><?php echo htmlspecialchars($r['role']); ?></td>
          <td><a href="edit_volunteer.php?id=<?php echo $r['id']; ?>">Edit</a> | <a href="delete_volunteer.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <p><a href="admin_dashboard.php">Back</a></p>
</div>
</body></html>