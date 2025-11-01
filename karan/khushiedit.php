<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background: #f3f4f6;
      padding: 40px;
    }

    form {
      width: 400px;
      margin: auto;
      background: #fff;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
    }

    h2 {
      text-align: center;
      color: #2563eb;
      margin-bottom: 20px;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      width: 100%;
      padding: 10px;
      background: #2563eb;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #1d4ed8;
    }
  </style>
</head>
<body>

<?php
$conn = mysqli_connect("localhost", "root", "", "khushidb");

// Step 1: Get data of selected user
$id = $_GET['myid'];
$sel = "SELECT * FROM khushi WHERE id = '$id'";
$r = mysqli_query($conn, $sel);
$row = mysqli_fetch_array($r, MYSQLI_BOTH);
?>

<h2>Edit User Data</h2>

<form method="post">
  <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
  <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
  <input type="tel" name="mobile" value="<?php echo $row['mobile']; ?>" required>
  <button type="submit" name="update">Update</button>
</form>

<?php
 
if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];

  $upd = "UPDATE khushi SET name='$name', email='$email', mobile='$mobile' WHERE id='$id'";

  if (mysqli_query($conn, $upd)) {
    echo "<script>alert('✅ Data updated successfully');window.location='khushitable.php';</script>";
  } else {
    echo "❌ Update failed: " . mysqli_error($conn);
  }
}
?>
</body>
</html>
