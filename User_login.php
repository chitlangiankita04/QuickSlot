<?php
session_start();
include "dp.php"; // Path check kar lena agar admin folder ke andar ho toh ../dp.php

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Users table se data match karna
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Session set karna
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $row['id'];      
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['user_email'] = $row['email']; 
        
        header("Location: index.php"); 
        exit();
    } else {
        echo "<script>alert('Wrong Email or Password! ❌');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="69408-removebg-preview.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - QuickSlot</title>

<style>
/* --- BASE CSS (ORIGINAL) --- */
*{ margin:0; padding:0; box-sizing:border-box; font-family: Arial, Helvetica, sans-serif; }
body{ background:#a5b37c; overflow-x: hidden; }

.header{ display:flex; justify-content:space-between; align-items:center; padding:25px 60px; }
.logo img{ height:150px; }
.signup{ font-size:14px; }
.signup a{ color:#2d6cdf; text-decoration:none; }

.container{ display:flex; justify-content:center; padding: 20px; }
.login-card{ width:420px; background:white; padding:40px; border-radius:10px; box-shadow:0 6px 20px rgba(0,0,0,0.08); text-align:center; }
.login-card h2{ margin-bottom:25px; font-weight:500; }

input{ width:100%; border:none; border-bottom:1px solid #dcdcdc; padding:12px 5px; margin-bottom:20px; font-size:15px; outline: none; }
.login-btn{ width:100%; background:#a5b37c; color:white; border:none; padding:14px; border-radius:6px; font-size:16px; cursor:pointer; margin-top:10px; transition: 0.3s; }
.login-btn:hover{ background:#163c2e; }

.forgot{ display:block; margin-top:18px; color:#2d6cdf; font-size:14px; text-decoration:none; }
.terms{ margin-top:18px; font-size:12px; color:#666; line-height: 1.5; }
.terms a{ color:#2d6cdf; text-decoration:none; }

/* ========================================= */
/* 📱 RESPONSIVE SETTINGS (NO LOGIC CHANGE) */
/* ========================================= */

@media (max-width: 768px) {
    .header { padding: 20px; flex-direction: column; gap: 10px; text-align: center; }
    .logo img { height: 100px; }
    .login-card { width: 100%; padding: 30px 20px; }
}

@media (max-width: 480px) {
    .login-card h2 { font-size: 22px; }
    .signup { font-size: 13px; }
    .login-btn { padding: 12px; font-size: 15px; }
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">
        <img src="69408-removebg-preview.png">
    </div>
    <div class="signup">
        Don't have an account? <a href="User_Registeration.php">Sign up</a>
    </div>
</div>

<div class="container">
    <div class="login-card">
        <h2>Login</h2>

        <form method="POST">
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <button type="submit" name="login" class="login-btn">Login</button>
        </form>

        <a class="forgot" href="forgot.html">Forgotten your password?</a>

        <p class="terms">
            By logging in, you agree to our 
            <a href="#">Terms of Use</a> & <a href="#">Privacy Policy</a>
        </p>
    </div>
</div>

<script>
// NOTE: JavaScript loginUser() function yahan redundant hai kyunki aap PHP use kar rahe ho, 
// par maine aapka purana logic waisa hi choda hai niche.
function loginUser(){
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if(email === "" || password === ""){
        alert("Please enter email and password ❗");
        return;
    }
    // LocalStorage validation code...
}
</script>

</body>
</html>