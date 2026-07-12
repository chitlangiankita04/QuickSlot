<?php
session_start();
include "../dp.php"; //

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

// Sidebar/Navbar counts logic
$count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings");
$total_bookings = mysqli_fetch_assoc($count_res)['total'] ?? 0;
$pending_res = mysqli_query($conn, "SELECT COUNT(*) as total_p FROM bookings WHERE status='Pending'");
$total_pending = mysqli_fetch_assoc($pending_res)['total_p'] ?? 0;
$client_res = mysqli_query($conn, "SELECT COUNT(*) as total_c FROM users");
$total_clients = mysqli_fetch_assoc($client_res)['total_c'] ?? 0;

// Simple PHP Update (Bina AJAX ke, taki 100% chale)
if(isset($_POST['update_pass_btn'])) {
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];
    $admin_name = $_SESSION['admin_name']; // Admin name se check kar rahe hain

    $check = mysqli_query($conn, "SELECT password FROM admin WHERE username='$admin_name'");
    $row = mysqli_fetch_assoc($check);

    if($row['password'] == $current_pass) {
        mysqli_query($conn, "UPDATE admin SET password='$new_pass' WHERE username='$admin_name'");
        echo "<script>alert('Password Changed Successfully! ✅'); window.location.href='change_password.php';</script>";
    } else {
        echo "<script>alert('Wrong Password ❌');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password | QuickSlot</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .settings-container { display: flex; justify-content: center; align-items: center; padding: 40px; min-height: 80vh; }
        .settings-card { background: white; padding: 30px; border-radius: 20px; width: 500px; border-top: 10px solid #a5b37c; box-shadow: 0 10px 25px rgba(0,0,0,0.1); font-family: 'Poppins', sans-serif; }
        .settings-card h2 { color: #5b6344; margin-bottom: 20px; text-align: center; }
        .settings-card label { display: block; margin-top: 15px; color: #5b6344; font-weight: 600; font-size: 14px; }
        .settings-card input { width: 100%; padding: 12px; margin-top: 5px; border: 2px solid #e1e8d1; border-radius: 10px; outline: none; }
        .settings-card button { width: 100%; padding: 12px; background: #a5b37c; color: white; border: none; border-radius: 10px; font-weight: bold; margin-top: 25px; cursor: pointer; transition: 0.3s; }
        .settings-card button:hover { background: #5b6344; }
    </style>
</head>
<body>
    <div class="container-scroller">
        <?php include "navbar.php"; ?>
        <div class="container-fluid page-body-wrapper">
            <?php include "sidebar.php"; ?>
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="settings-container">
                        <div class="settings-card">
                            <h2>Change Password</h2>
                            <form method="POST">
                                <label>Current Password</label>
                                <input type="password" name="current_pass" placeholder="Current Password" required>
                                
                                <label>New Password</label>
                                <input type="password" name="new_pass" placeholder="New Password" required>
                                
                                <button type="submit" name="update_pass_btn">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
</body>
</html>