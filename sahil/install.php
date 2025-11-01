<?php
// install.php — run once to create DB/tables and default admin
// After success: delete this file for security.

$host = 'localhost';
$user = 'root';
$pass = ''; // change if needed
$dbname = 'ngo_db';

$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_error) { die("Conn failed: ".$mysqli->connect_error); }

$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
$mysqli->query($sql) or die($mysqli->error);

$mysqli->select_db($dbname);

// Create tables
$tables = [];

// admins
$tables[] = "CREATE TABLE IF NOT EXISTS admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

// programs
$tables[] = "CREATE TABLE IF NOT EXISTS programs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(150) NOT NULL,
 description TEXT,
 date DATE NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

// volunteers
$tables[] = "CREATE TABLE IF NOT EXISTS volunteers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(120) NOT NULL,
 phone VARCHAR(40),
 role VARCHAR(80),
 motivation TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

// contacts
$tables[] = "CREATE TABLE IF NOT EXISTS contacts (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120),
 email VARCHAR(120),
 subject VARCHAR(200),
 message TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

foreach ($tables as $t) {
    if (!$mysqli->query($t)) { die("Table error: ".$mysqli->error); }
}

// Create default admin if not exists
$username = 'admin';
$password_plain = 'admin123';
$hashed = password_hash($password_plain, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("SELECT id FROM admins WHERE username=?");
$stmt->bind_param('s',$username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $ins = $mysqli->prepare("INSERT INTO admins (username,password) VALUES (?,?)");
    $ins->bind_param('ss',$username,$hashed);
    $ins->execute();
    echo "Admin user created — Username: admin  Password: admin123<br>";
} else {
    echo "Admin user already exists.<br>";
}
$stmt->close();

echo "Install complete. PLEASE DELETE install.php for security.";
$mysqli->close();
?>