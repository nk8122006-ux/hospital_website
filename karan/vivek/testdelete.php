 <?php
$conn = mysqli_connect("localhost","root","","testdb");

if(isset($_REQUEST["myid"]) && !empty($_REQUEST["myid"])) {
    $id = $_REQUEST["myid"];
    $del = "DELETE FROM test WHERE id=$id";

    if(mysqli_query($conn, $del)){
        header("location:testshow.php");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Error: ID missing in URL!";
}
?>
