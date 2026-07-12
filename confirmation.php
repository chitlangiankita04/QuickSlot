<?php
session_start();

// agar user login nahi hai
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// booking details GET se aa rahi hain
$service = $_GET['service'] ?? '';
$date    = $_GET['date'] ?? '';
$time    = $_GET['time'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmed | QuickSlot</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            text-align:center;
        }
        .box{
            background:white;
            width:400px;
            margin:100px auto;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px #ccc;
        }
        a{
            display:inline-block;
            margin-top:15px;
            padding:10px 20px;
            background:#28a745;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>✅ Appointment Confirmed</h2>

    <p><b>Service:</b> <?php echo $service; ?></p>
    <p><b>Date:</b> <?php echo $date; ?></p>
    <p><b>Time:</b> <?php echo $time; ?></p>

    <a href="services.php">Book Another Slot</a><br><br>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>