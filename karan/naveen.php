<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SBI Bank Account Form</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #eef3f8;
        margin: 0;
        padding: 0;
    }
    h1 {
        text-align: center;
        color: #003366;
        margin-top: 20px;
    }
    form {
        background: #fff;
        width: 500px;
        margin: 30px auto;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    fieldset {
        border: 2px solid #003366;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }
    legend {
        font-weight: bold;
        color: #003366;
    }
    label {
        display: block;
        font-weight: bold;
        margin-top: 10px;
    }
    input, select, textarea {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        width: 100%;
        padding: 10px;
        margin-top: 15px;
        background-color: #003366;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background-color: #0055aa;
    }
    .result {
        width: 500px;
        margin: 30px auto;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px gray;
    }
    .result img {
        display: block;
        margin: 10px auto;
        border-radius: 10px;
        border: 2px solid #003366;
        width: 150px;
        height: 150px;
        object-fit: cover;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #003366;
        color: white;
    }
</style>
</head>
<body>

<h1>🧾 SBI Bank Account Opening Form</h1>

<form method="post" enctype="multipart/form-data">
    <fieldset>
        <legend>Personal Information</legend>
        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female
        <input type="radio" name="gender" value="Other"> Other

        <label>Upload Photo</label>
        <input type="file" name="photo" accept="image/*" required>
    </fieldset>

    <fieldset>
        <legend>Contact Information</legend>
        <label>Mobile Number</label>
        <input type="tel" name="mobile" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Address</label>
        <textarea name="address" rows="3" required></textarea>

        <label>City</label>
        <select name="city" required>
            <option value="">--Select City--</option>
            <option value="Lucknow">Lucknow</option>
            <option value="Delhi">Delhi</option>
            <option value="Kanpur">Kanpur</option>
            <option value="Mumbai">Mumbai</option>
        </select>
    </fieldset>

    <fieldset>
        <legend>Account Details</legend>
        <label>Account Type</label>
        <select name="account_type" required>
            <option value="">--Select Account Type--</option>
            <option value="Savings Account">Savings Account</option>
            <option value="Current Account">Current Account</option>
            <option value="Salary Account">Salary Account</option>
        </select>

        <label>Branch Name</label>
        <input type="text" name="branch" placeholder="e.g. Hazratganj Branch" required>

        <label>ID Proof Type</label>
        <select name="idproof" required>
            <option value="">--Select ID Proof--</option>
            <option value="Aadhaar Card">Aadhaar Card</option>
            <option value="PAN Card">PAN Card</option>
            <option value="Voter ID">Voter ID</option>
            <option value="Passport">Passport</option>
        </select>

        <label>ID Proof Number</label>
        <input type="text" name="idnumber" required>
    </fieldset>

    <button type="submit" name="submit">Submit Form</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $fullname = $_POST["fullname"];
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $account_type = $_POST["account_type"];
    $branch = $_POST["branch"];
    $idproof = $_POST["idproof"];
    $idnumber = $_POST["idnumber"];

    // 📸 Image Upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_name = $_FILES['photo']['name'];
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $upload_dir = "uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $photo_path = $upload_dir . basename($photo_name);
        move_uploaded_file($photo_tmp, $photo_path);
    }

    echo "<div class='result'>";
    echo "<h2>✅ SBI Form Submitted Successfully!</h2>";
    echo "<img src='$photo_path' alt='Uploaded Photo'>";
    echo "<table>
            <tr><th>Field</th><th>Details</th></tr>
            <tr><td>Full Name</td><td>$fullname</td></tr>
            <tr><td>Date of Birth</td><td>$dob</td></tr>
            <tr><td>Gender</td><td>$gender</td></tr>
            <tr><td>Mobile</td><td>$mobile</td></tr>
            <tr><td>Email</td><td>$email</td></tr>
            <tr><td>Address</td><td>$address</td></tr>
            <tr><td>City</td><td>$city</td></tr>
            <tr><td>Account Type</td><td>$account_type</td></tr>
            <tr><td>Branch</td><td>$branch</td></tr>
            <tr><td>ID Proof</td><td>$idproof</td></tr>
            <tr><td>ID Number</td><td>$idnumber</td></tr>
          </table>";
    echo "</div>";
}
?>

</body>
</html>
