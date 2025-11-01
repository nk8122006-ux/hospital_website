 <?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
require 'db_connect.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: view_volunteers.php"); exit; }
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = $_POST['name']; $email = $_POST['email']; $phone = $_POST['phone']; $role = $_POST['role']; $mot = $_POST['motivation'];
    $stmt = $conn->prepare("UPDATE volunteers SET name=?,email=?,phone=?,role=?,motivation=? WHERE id=?");
    $stmt->bind_param('sssssi',$name,$email,$phone,$role,$mot,$id);
    if ($stmt->execute()) { header("Location: view_volunteers.php"); exit; } else { $msg='Update failed'; }
    $stmt->close();
}
$stmt = $conn->prepare("SELECT * FROM volunteers WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Volunteer</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <h2>Edit Volunteer</h2>
  <?php if($msg): ?><div class="msg-error"><?php echo $msg; ?></div><?php endif; ?>
  <form method="post" class="card">
    <label>Name</label><input name="name" value="<?php echo htmlspecialchars($res['name']); ?>" required>
    <label>Email</label><input name="email" value="<?php echo htmlspecialchars($res['email']); ?>" required>
    <label>Phone</label><input name="phone" value="<?php echo htmlspecialchars($res['phone']); ?>">
    <label>Role</label><input name="role" value="<?php echo htmlspecialchars($res['role']); ?>">
    <label>Motivation</label><textarea name="motivation" rows="4"><?php echo htmlspecialchars($res['motivation']); ?></textarea>
    <div style="margin-top:10px"><button class="btn-primary">Update</button></div>
  </form>
  <p><a href="view_volunteers.php">Back</a></p>
</div></body></html>