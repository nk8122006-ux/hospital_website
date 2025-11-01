 <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Page</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f5f5f5;
        }
        fieldset {
            width: 300px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }
        input, select, button {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background-color: royalblue;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: navy;
        }
        .result {
            width: 300px;
            margin: 30px auto;
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }
    </style>
</head>
<body>

<form action="" method="post">
    <fieldset>
        <legend>Personal Details</legend>

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Mobile</label>
        <input type="number" name="mobile" required>

        <label>Gender</label><br>
        <input type="radio" name="gender" value="male"> Male
        <input type="radio" name="gender" value="female"> Female<br><br>

        <label>Course</label>
        <select name="courses" required>
            <option value="">--Select Course--</option>
            <option value="HTML">HTML</option>
            <option value="CSS">CSS</option>
            <option value="Python">Python</option>
        </select>

        <label>City</label>
        <select name="city" required>
            <option value="">--Select City--</option>
            <option value="Lucknow">Lucknow</option>
            <option value="Delhi">Delhi</option>
            <option value="Kanpur">Kanpur</option>
        </select>

        <button type="submit">Show Data</button>
    </fieldset>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["name"];
    $b = $_POST["email"];
    $c = $_POST["password"];
    $d = $_POST["mobile"];
    $e = $_POST["gender"];
    $f = $_POST["courses"];
    $g = $_POST["city"];

    // echo "<div class='result'>";
    // echo "<h3>Entered Details:</h3>";
    echo "Name: $a <br>";
    echo "Email: $b <br>";
    echo "Password: $c <br>";
    echo "Mobile: $d <br>";
    echo "Gender: $e <br>";
    echo "Course: $f <br>";
    echo "City: $g <br>";
    echo "</div>";
}
?>
</body>
</html>
