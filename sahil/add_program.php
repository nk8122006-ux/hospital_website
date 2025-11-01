<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
require 'db_connect.php';
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = $_POST['title'] ?? '';
    $desc  = $_POST['description'] ?? '';
    $date  = $_POST['date'] ?: NULL;
    $stmt = $conn->prepare("INSERT INTO programs (title,description,date) VALUES (?,?,?)");
    $stmt->bind_param('sss', $title, $desc, $date);
    if ($stmt->execute()) { header("Location: view_programs.php"); exit; } else { $msg='Error saving'; }
    $stmt->close();
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Program</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <h2>Add Program</h2>
  <?php if($msg): ?><div class="msg-error"><?php echo $msg; ?></div><?php endif; ?>
  <form method="post" class="card">
    <label>Title</label><input name="title" required>
    <label>Description</label><textarea name="description" rows="5"></textarea>
    <label>Date</label><input type="date" name="date">
    <div style="margin-top:10px"><button class="btn-primary">Save</button></div>
  </form>
  <p><a href="view_programs.php">Back</a></p>
</div></body></html>