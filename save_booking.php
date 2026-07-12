<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "dp.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $service  = $_POST['service'] ?? '';
    $date     = $_POST['date'] ?? '';
    $location = $_POST['location'] ?? '';
    $time     = $_POST['time'] ?? '';
    $utr      = $_POST['utr'] ?? '';   // 👈 ADD THIS
    $status   = "Pending";

    $sql = "INSERT INTO bookings 
    (client_name, email, phone, service_type, booking_date, location, time, utr, status) 
    VALUES 
    ('$name', '$email', '$phone', '$service', '$date', '$location', '$time', '$utr', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>