<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
require 'db_connect.php';
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <header style="display:flex;justify-content:space-between;align-items:center">
    <h2>Admin Dashboard</h2>
    <div>
      <span class="muted">Logged in as <?php echo htmlspecialchars($_SESSION['admin_user']); ?></span>
      <a href="admin_logout.php" style="margin-left:12px">Logout</a>
    </div>
  </header>

  <div style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap">
    <a class="card" href="view_programs.php">Manage Programs</a>
    <a class="card" href="view_volunteers.php">Manage Volunteers</a>
  </div>

  <p style="margin-top:14px"><a href="index.php">View public site</a></p>
</div>
</body></html>