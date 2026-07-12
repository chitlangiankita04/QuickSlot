<?php
include "dp.php"; // Path check kar lena

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $check_email = "SELECT * FROM users WHERE email='$email'"; 
    $run_check = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($run_check) > 0) {
        echo "<script>alert('Email Already Registered! ');</script>";
    } else {
        $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')"; 
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registration Successful! ✅'); window.location='user_login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/x-icon" href="69408-removebg-preview.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>QuickSlot Signup</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* --- AAPKA ORIGINAL CSS --- */
*{ margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }
body{ background:#a5b37c; }

.topbar{ display:flex; justify-content:space-between; align-items:center; padding:20px 80px; }
.logo img{ height:150px; }
.top-right{ display:flex; gap:25px; align-items:center; }
.login-btn{ text-decoration:none; padding:8px 18px; border:1px solid #ccc; background:white; border-radius:6px; cursor:pointer; }

.signup-section{ display:flex; justify-content:space-between; align-items:center; padding:60px 120px; }
.left{ width:50%; }
.left h1{ font-size:56px; line-height:1.2; margin-bottom:20px; color:#24324a; }
.left p{ font-size:18px; color:#555; margin-bottom:40px; max-width:500px; }
.left img{ width:420px; }

.card{ width:380px; background:white; padding:30px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.1); text-align:center; }
.card h3{ margin-bottom:20px; }
.google-btn, .email-btn{ width:100%; padding:12px; margin-bottom:10px; border:1px solid #ddd; background:white; border-radius:6px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; font-size:15px; font-weight:500; }
.google-btn img, .email-btn img{ width:20px; }
.login-text{ margin-top:15px; font-size:14px; color:#525f29; }

.input{ width:100%; padding:12px; margin-bottom:10px; border:1px solid #ccc; border-radius:6px; }
.signup-btn{ width:100%; padding:12px; background:#2d6a4f; color:white; border:none; border-radius:6px; cursor:pointer; }

.features{ display:grid; grid-template-columns:repeat(4,1fr); gap:40px; padding:80px 120px; background:#D2DCB6; }
.feature{ text-align:center; }
.feature img{ width:40px; margin-bottom:20px; opacity:0.7; }
.feature h3{ font-size:20px; margin-bottom:10px; color:#24324a; }

.footer{ background:#a5b37c; color:black; display:flex; justify-content:space-between; align-items:center; padding:40px 120px; }
.footer-logo{ font-size:26px; font-weight:700; }
a{ text-decoration:none; }

/* ========================================= */
/* 📱 ASLI RESPONSIVE CODE YAHAN HAI */
/* ========================================= */

@media (max-width: 1024px) {
    .topbar { padding: 20px 40px; }
    .signup-section { padding: 40px; flex-direction: column; text-align: center; gap: 40px; }
    .left { width: 100%; }
    .left h1 { font-size: 42px; }
    .left p { margin: 0 auto 30px; }
    .features { grid-template-columns: repeat(2, 1fr); padding: 40px; }
    .footer { padding: 30px 40px; }
}

@media (max-width: 768px) {
    .topbar { flex-direction: column; gap: 15px; }
    .logo img { height: 100px; }
    .left h1 { font-size: 32px; }
    .card { width: 100%; max-width: 400px; }
    .features { grid-template-columns: 1fr; }
    .footer { flex-direction: column; text-align: center; gap: 20px; }
}

@media (max-width: 480px) {
    .signup-section { padding: 40px 20px; }
    .left h1 { font-size: 28px; }
    .card { padding: 20px; }
}
</style>

</head>

<body>

<header class="topbar">
<div class="logo"><img src="69408-removebg-preview.png"></div>
<div class="top-right">
<a href="tel:+919054564525" style="color:black;">📞 +91 9054564525</a>
<a href="login.html" class="login-btn">Login</a>
</div>
</header>

<section class="signup-section">
<div class="left">
    <h1>Create your own<br>booking</h1>
    <p>Schedule appointments, with free online booking software.</p>
</div>

<div class="card">
    <h3>Get your FREE account</h3>
    <div id="socialLogin">
        <button class="email-btn" onclick="showEmailForm()">
            <img src="https://cdn-icons-png.flaticon.com/512/561/561127.png">
            Continue with email
        </button>
    </div>

    <div id="emailForm" style="display:none;">
        <h3>Create your account</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Full name" class="input" required>
            <input type="email" name="email" placeholder="Email" class="input" required>
            <input type="password" name="password" placeholder="Password" class="input" required>
            <button type="submit" name="register" class="signup-btn">Sign Up</button>
        </form>
    </div>
    <p class="login-text">Already have an account? <a href="login.html">Login</a></p>
</div>
</section>

<section class="features">
    <div class="feature"><img src="https://cdn-icons-png.flaticon.com/512/1828/1828919.png"><h3>Put your stamp on it</h3></div>
    <div class="feature"><img src="https://cdn-icons-png.flaticon.com/512/2991/2991112.png"><h3>Make the world your stage</h3></div>
    <div class="feature"><img src="https://cdn-icons-png.flaticon.com/512/3135/3135679.png"><h3>Take advance payments</h3></div>
    <div class="feature"><img src="https://cdn-icons-png.flaticon.com/512/561/561127.png"><h3>So long, no-shows</h3></div>
</section>

<footer class="footer">
    <div class="footer-logo">QuickSlot</div>
</footer>

<script>
function showEmailForm(){
    document.getElementById("socialLogin").style.display="none";
    document.getElementById("emailForm").style.display="block";
}

// ✅ AAPKA SIGNUP LOGIC (SAFE)
function signupUser(){
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if(name === "" || email === "" || password === ""){
        alert("Please fill all fields ❗");
        return;
    }
    if(!email.includes("@") || !email.includes(".")){
        alert("Enter valid email ❗");
        return;
    }
    if(password.length < 4){
        alert("Password must be at least 4 characters ❗");
        return;
    }

    localStorage.setItem("userName", name);
    localStorage.setItem("userEmail", email);
    localStorage.setItem("userPass", password);
    localStorage.setItem("isLoggedIn", "true");

    alert("Signup Successful ✅");
    window.location.href = "appointment.php";
}
</script>

</body>
</html>