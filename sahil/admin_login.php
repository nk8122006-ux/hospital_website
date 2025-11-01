<?php
session_start();
require 'db_connect.php';
$msg='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id,password FROM admins WHERE username=? LIMIT 1");
    $stmt->bind_param('s',$u);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows===1) {
        $stmt->bind_result($id,$hash);
        $stmt->fetch();
        if (password_verify($p,$hash)) {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_user'] = $u;
            header("Location: admin_dashboard.php");
            exit;
        } else { $msg = "Invalid credentials."; }
    } else { $msg = "Invalid credentials."; }
    $stmt->close();
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <h2>Admin Login</h2>
  <?php if($msg): ?><div class="msg-error"><?php echo $msg; ?></div><?php endif; ?>
  <form method="post" class="card">
    <label>Username</label>
    <input name="username" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <div style="margin-top:10px">
      <button class="btn-primary" type="submit">Login</button>
    </div>
  </form>
  <p style="margin-top:10px"><a href="index.php">Back to site</a></p>
</div>
</body></html>