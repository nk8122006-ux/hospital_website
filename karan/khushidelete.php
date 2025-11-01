<?php
$conn = mysqli_connect("localhost","root","","khushidb");
$id=$_REQUEST["myid"];
$del="delete from khushi where id= $id";
if(mysqli_query($conn, $del)){
    header("location:show.php");

}
else{
    echo"data deleted";
}
?> 