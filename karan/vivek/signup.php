<?php
// Start
// -----------------------------------------
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "user_system";

// Database Connection
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("❌ Database Connection Failed!");
}
// -----------------------------------------

// Signup Process
if (isset($_POST['signup'])) {

    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check email already exists or not
    $check = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('⚠ This email is already registered!');</script>";
    } else {
        // Insert data
        $insert = "INSERT INTO users (name, email, password)
                   VALUES ('$name', '$email', '$password')";
        if (mysqli_query($conn, $insert)) {
            echo "<script>alert('✅ Signup Successful!');
                  window.location='login.php';
                  </script>";
        } else {
            echo "<script>alert('❌ Something went wrong!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>
    <style>
        body {font-family: Arial; text-align: center; margin-top: 50px;}
        input {padding: 8px; margin: 6px; width: 250px;}
        button {padding: 8px 20px;}
    </style>
</head>
<body>
    <h2>Create Account</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Enter Full Name" required><br>
        <input type="email" name="email" placeholder="Enter Email" required><br>
        <input type="password" name="password" placeholder="Enter Password" required><br>
        <button type="submit" name="signup">Signup</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>