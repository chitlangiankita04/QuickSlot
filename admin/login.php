<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include "../dp.php"; 

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin_logged_in'] = true;
        
        // --- YAHAN DEKH, YE LINE ADD KI HAI ---
        $_SESSION['admin_id'] = $row['id']; 
        // --------------------------------------

        $_SESSION['admin_name'] = $row['username'];
        $_SESSION['admin_image'] = $row['image'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Wrong details!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickSlot Admin Login</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <style>
        body {
            background-color: #d2dcb6; /* Lightest Shade */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
            border-top: 8px solid #a5b37c; /* Darker Sage Green */
        }

        .login-card h2 {
            color: #5b6344; /* Contrast Dark Green */
            margin-bottom: 10px;
            font-size: 24px;
        }

        .login-card p {
            color: #a5b37c;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            color: #5b6344;
            font-weight: 600;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #d2dcb6;
            border-radius: 10px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #a5b37c;
        }

        .login-btn {
            background-color: #a5b37c;
            color: white;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background-color: #5b6344;
            box-shadow: 0 5px 15px rgba(165, 179, 124, 0.4);
        }

        .brand-logo {
            padding-left:50px;
            padding-right:50px;
            width: 180px;
            /* height:100px */
            padding-bottom:100px
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <img src="assets/images/anki-removebg-preview.png" alt="Logo" class="brand-logo">
    <h2>Welcome Back!</h2>
    <p>Please login to your QuickSlot account</p>
    
    <form method="POST" action="">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" required>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" name="login" class="login-btn">Login</button>
    </form>
</div>

</body>
</html>