<?php
session_start();
include "../dp.php"; 
// Agar login nahi hai toh login page par bhej do
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blank Page | QuickSlot</title>
    <style>
        body { background-color: #d2dcb6; font-family: 'Poppins', sans-serif; padding: 40px; }
        .content-box { 
            background: white; 
            padding: 50px; 
            border-radius: 20px; 
            text-align: center; 
            border-top: 10px solid #a5b37c; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
        }
        h1 { color: #5b6344; }
        p { color: #a5b37c; }
    </style>
</head>
<body>
    <div class="content-box">
        <h1>Start Your New Page From Here</h1>
        <p>You can add Tables and forms in this Page</p>
        <br>
        <a href="dashboard.php" style="color: #5b6344; font-weight: bold; text-decoration: none;">← Back to Dashboard</a>
    </div>
</body>
</html>