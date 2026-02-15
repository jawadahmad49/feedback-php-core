<?php
include ('config/database.php');
$id = $_GET['id'];
$sql = "DELETE FROM feedback where id = $id";
if(mysqli_query($conn,$sql)){
    header("Location:index.php");
    exit;
}else{
    echo "Cant't be deleted!";
}
 ?>