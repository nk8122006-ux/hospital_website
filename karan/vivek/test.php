<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <H1>form page</H1>
    <form action="" method="post">
        <fieldset style="width: 200px;">
            Name <br>
            <input type="text"name="name"><br>
            Email <br>
            <input type="email" name="email"><br>
            Password <br>
            <input type="password" name="password"><br>
            <button>Save</button>

        </fieldset>
    </form>
    <?php
    $a=$_POST["name"];
    $b=$_POST["email"];
    $c=$_POST["password"];
    echo "Name:$a <br>";
    echo"Email:$b <br>";
    echo "Password:$c <br>";
    $conn=mysqli_connect("localhost","root","","testdb");
    $ins="insert into test(name,email,password)value('$a','$b','$c')";
    if(mysqli_query($conn,$ins)){
        echo "Database succcessfully saved";
    }
    else{
        echo "database not saved successfully";
    }
    ?>
</body>
</html>