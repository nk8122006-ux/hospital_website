 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Data Table</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f3f4f6;
      padding: 40px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    th {
      background-color: #2563eb;
      color: white;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 12px;
    }

    td {
      padding: 10px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    tr:hover {
      background-color: #f1f5f9;
    }

    button {
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    .edit-btn { background-color: #16a34a; }
    .edit-btn:hover { background-color: #15803d; }

    .delete-btn { background-color: #dc2626; }
    .delete-btn:hover { background-color: #b91c1c; }

    @media (max-width: 768px) {
      table {
        width: 100%;
        font-size: 14px;
      }
    }
  </style>
</head>

<body>
  <h2>📋 User Data Table</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Mobile</th>
      <th>Action</th>
    </tr>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "khushidb");
    $sel = "SELECT * FROM khushi";
    $r = mysqli_query($conn, $sel);

    while ($row = mysqli_fetch_array($r, MYSQLI_BOTH)) {
    ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['mobile']; ?></td>
        <td>
          <a href="khushiedit.php?myid=<?php echo $row['id']; ?>">
            <button class="edit-btn">Edit</button>
          </a>
          <a href="khushidelete.php?myid=<?php echo $row['id']; ?>">
            <button class="delete-btn">Delete</button>
          </a>
        </td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>
