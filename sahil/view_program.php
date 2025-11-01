<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
require 'db_connect.php';
$res = $conn->query("SELECT * FROM programs ORDER BY created_at DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Programs</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <h2>Programs <a href="add_program.php" style="margin-left:12px" class="btn-primary">+ Add</a></h2>
  <table class="table">
    <thead><tr><th>ID</th><th>Title</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($r = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
          <td><?php echo $r['date']; ?></td>
          <td>
            <a href="edit_program.php?id=<?php echo $r['id']; ?>">Edit</a> |
            <a href="delete_program.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <p><a href="admin_dashboard.php">Back</a></p>
</div>
</body></html>
