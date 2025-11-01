<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <form action="" method="post"> 
    Enter your name <br>
    <input type="text" name="name"><br>
    Enter your Email <br>
    <input type="email" name="email"><br>
    Enter your Mobile <br>
    <input type="tel" name="mobile"><br>
    <!-- Enter Your Picture <br>
    <input type="file" name="pic"><br>
    Enter your Cv <br>
    <input type="file" name="cv"><br> -->
    <button>Save</button>
    </form>
    <?php
    $a=$_POST["name"];
    $b=$_POST["email"];
    $c=$_POST["mobile"];
    // $d=$_POST["pic"];
    // $e=$_POST["cv"];
    //  echo "Name:$a <br>";
    //   echo "Email: $b <br>";
    //    echo "mobile: $c <br>";
    //     echo "picture: $d <br>";
    //      echo "cv: $e<br>";
         $conn=mysqli_connect("localhost","root","","khushidb");
         $ins="insert into khushi(name,email,mobile) value('$a','$b','$c')";
         if(mysqli_query($conn,$ins))
         {
          echo "data save successfully";
         }
         else{
            echo "data is not save successfully";
         }
    ?>
</body>
</html>