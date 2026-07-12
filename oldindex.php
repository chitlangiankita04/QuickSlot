<?php
session_start();
include 'dp.php'; // Tera database connection jura gaya!
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickSlot | Photography Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #050a05; /* Dark Greenish Black */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            color: white;
        }

        /* Green Glow Effect */
        body::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: #2ecc71; /* Emerald Green */
            filter: blur(150px);
            opacity: 0.2;
            z-index: -1;
        }

        .box {
            background: #0d1a0d; /* Darker Green Box */
            width: 400px;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #2ecc71; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h2 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #2ecc71; /* Pure Green Text */
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        p {
            font-size: 13px;
            color: #aeb6bf;
            margin-bottom: 30px;
        }

        a {
            display: block;
            margin: 15px 0;
            padding: 12px;
            text-decoration: none;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 5px;
            transition: 0.3s;
        }

        /* Main Green Button */
        .btn-register {
            background: #2ecc71;
            color: #050a05;
        }

        .btn-register:hover {
            background: #27ae60;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.4);
        }

        /* Outline Green Button */
        .btn-login {
            color: #2ecc71;
            border: 1px solid #2ecc71;
        }

        .btn-login:hover {
            background: rgba(46, 204, 113, 0.1);
            transform: translateY(-3px);
        }

        .system-status {
            margin-top: 25px;
            font-size: 10px;
            color: #2ecc71;
            opacity: 0.6;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>QuickSlot</h2>
    <p>Professional Photography Booking</p>

    <a href="register.php" class="btn-register">User Registration</a>
    <a href="admin/login.php" class="btn-login">Admin Access</a>

    <div class="system-status">• DATABASE CONNECTED</div>
</div>

</body>
</html>