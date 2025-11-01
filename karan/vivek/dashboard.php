 <?php
session_start();

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "user_system");
if (!$conn) {
    die("❌ Database Connection Failed!");
}

// Agar user login nahi hai to redirect kar do
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #f0f2f5;
        }

        /* Navbar */
        .navbar {
            background: #4a90e2;
            color: white;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .navbar h1 {
            font-size: 22px;
        }

        .navbar a {
            color: white;
            background: #e74c3c;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .navbar a:hover {
            background: #c0392b;
        }

        /* Main Dashboard */
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 28px;
            color: #333;
        }

        .welcome p {
            font-size: 16px;
            color: #666;
        }

        /* Dashboard Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: #f7f9fc;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            transition: 0.3s;
            border: 1px solid #ddd;
        }

        .card:hover {
            background: #eaf1ff;
            transform: translateY(-5px);
        }

        .card h3 {
            color: #4a90e2;
            font-size: 22px;
        }

        .card p {
            color: #555;
            margin-top: 10px;
            font-size: 15px;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>👋 Welcome, <?php echo $_SESSION['user_name']; ?></h1>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>Dashboard Overview</h2>
            <p>Here you can manage your profile, view stats, and more.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>📄 Profile</h3>
                <p>View or edit your personal information.</p>
            </div>
            <div class="card">
                <h3>📊 Statistics</h3>
                <p>See your activity and usage details.</p>
            </div>
            <div class="card">
                <h3>⚙️ Settings</h3>
                <p>Customize your preferences and privacy options.</p>
            </div>
            <div class="card">
                <h3>💬 Messages</h3>
                <p>Check notifications and inbox messages.</p>
            </div>
        </div>
    </div>

    <footer>© 2025 User Dashboard | Designed by Naveen</footer>

</body>
</html>
