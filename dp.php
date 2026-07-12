<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "quickslot-"; // Ye tere phpMyAdmin wala naam hai

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
