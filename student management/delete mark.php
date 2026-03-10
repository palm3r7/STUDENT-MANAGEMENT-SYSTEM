<?php
include 'connection.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "DELETE FROM marks WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: dashboard.php");
    } else {
        echo "Error deleting record";
    }
}
?>