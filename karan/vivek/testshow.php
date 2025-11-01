 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Show Page</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th> 
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
        <?php
        $conn = mysqli_connect("localhost","root","","testdb");
        $sel = "SELECT * FROM test";
        $r = mysqli_query($conn, $sel);
        while ($fetch = mysqli_fetch_array($r, MYSQLI_BOTH)) {
        ?>
        <tr>
            <td><?php echo $fetch['id']; ?></td>
            <td><?php echo $fetch['name']; ?></td>
            <td><?php echo $fetch['email']; ?></td>
            <td><?php echo $fetch['password']; ?></td>
            <td>
                <a href="testdelete.php?myid=<?php echo $fetch['id']; ?>"><button>Delete</button></a>
                <a href="testedit.php?myid=<?php echo $fetch['id']; ?>"><button>Edit</button></a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>
