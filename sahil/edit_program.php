<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
require 'db_connect.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: view_programs.php"); exit; }
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = $_POST['title']; $desc = $_POST['description']; $date = $_POST['date']?:NULL;
    $stmt = $conn->prepare("UPDATE programs SET title=?,description=?,date=? WHERE id=?");
    $stmt->bind_param('sssi',$title,$desc,$date,$id);
    if ($stmt->execute()) { header("Location: view_programs.php"); exit; } else { $msg='Update failed'; }
    $stmt->close();
}
$stmt = $conn->prepare("SELECT * FROM programs WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Program</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <h2>Edit Program</h2>
  <?php if($msg): ?><div class="msg-error"><?php echo $msg; ?></div><?php endif; ?>
  <form method="post" class="card">
    <label>Title</label><input name="title" value="<?php echo htmlspecialchars($res['title']); ?>" required>
    <label>Description</label><textarea name="description" rows="5"><?php echo htmlspecialchars($res['description']); ?></textarea>
    <label>Date</label><input type="date" name="date" value="<?php echo $res['date']; ?>">
    <div style="margin-top:10px"><button class="btn-primary">Update</button></div>
  </form>
  <p><a href="view_programs.php">Back</a></p>
</div></body></html>