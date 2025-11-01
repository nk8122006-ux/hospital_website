<?php
session_start();

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "user_system");
if (!$conn) {
    die("❌ Database Connection Failed!");
}

// Login Process
if (isset($_POST['login'])) {

    // Get form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query check
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    // If user found
    if (mysqli_num_rows($result) > 0) {

        $data = mysqli_fetch_assoc($result);
        $_SESSION['user_name'] = $data['name'];

        echo "<script>
                alert('✅ Login Successful!');
                window.location='dashboard.php';
              </script>";

    } else {
        echo "<script>alert('❌ Invalid Email or Password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <style>
        body {font-family: Arial; text-align: center; margin-top: 50px;}
        input {padding: 8px; margin: 6px; width: 250px;}
        button {padding: 8px 20px;}
    </style>
</head>
<body>
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required><br>
        <input type="password" name="password" placeholder="Enter Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="signup.php">Signup here</a></p>
</body>
</html>