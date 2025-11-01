 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Admission Form</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f3f4f6;
      padding: 40px;
    }

    .container {
      width: 500px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2563eb;
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 5px;
      color: #333;
    }

    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 15px;
    }

    button {
      width: 100%;
      background-color: #2563eb;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #1d4ed8;
    }

    .success {
      text-align: center;
      color: green;
      margin-top: 15px;
    }

    .error {
      text-align: center;
      color: red;
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>🎓 College Admission Form</h2>
    <form action="" method="post">
      <label>Full Name</label>
      <input type="text" name="name" required>

      <label>Email Address</label>
      <input type="email" name="email" required>

      <label>Mobile Number</label>
      <input type="tel" name="mobile" required>

      <label>Gender</label>
      <select name="gender" required>
        <option value="">-- Select Gender --</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
      </select>

      <label>Date of Birth</label>
      <input type="date" name="dob" required>

      <label>Course Applied For</label>
      <select name="course" required>
        <option value="">-- Select Course --</option>
        <option>BCA</option>
        <option>B.Tech</option>
        <option>B.Sc</option>
        <option>BBA</option>
        <option>BA</option>
      </select>

      <label>Address</label>
      <textarea name="address" rows="3" required></textarea>

      <button type="submit" name="submit">Submit Application</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $mobile = $_POST['mobile'];
      $gender = $_POST['gender'];
      $dob = $_POST['dob'];
      $course = $_POST['course'];
      $address = $_POST['address'];

      $conn = mysqli_connect("localhost", "root", "", "khushidb");

      if (!$conn) {
        die("<p class='error'>Database connection failed!</p>");
      }

      $ins = "INSERT INTO admission (name, email, mobile, gender, dob, course, address) 
              VALUES ('$name', '$email', '$mobile', '$gender', '$dob', '$course', '$address')";

      if (mysqli_query($conn, $ins)) {
        echo "<p class='success'>✅ Application Submitted Successfully!</p>";
      } else {
        echo "<p class='error'>❌ Error: " . mysqli_error($conn) . "</p>";
      }
    }
    ?>
  </div>
</body>
</html>
