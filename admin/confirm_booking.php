<?php
include "../dp.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "UPDATE bookings SET status='CONFIRMED' WHERE id=$id";

    if(mysqli_query($conn, $sql)){
        header("Location: all_bookings.php");
        exit();
    }
}
?>