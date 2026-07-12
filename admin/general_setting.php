<?php
session_start();
include "../dp.php"; 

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

// AJAX Update Logic
if(isset($_POST['ajax_update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['s_name']);
    $email = mysqli_real_escape_string($conn, $_POST['s_email']);
    $phone = mysqli_real_escape_string($conn, $_POST['s_phone']);

    $update = "UPDATE settings SET site_name='$name', contact_email='$email', contact_phone='$phone' WHERE id=1";
    if(mysqli_query($conn, $update)) {
        echo "success";
    } else {
        echo "error";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>General Settings | QuickSlot</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .settings-container { display: flex; justify-content: center; align-items: center; padding: 40px; min-height: 80vh; }
        .settings-card { background: white; padding: 30px; border-radius: 20px; width: 500px; border-top: 10px solid #a5b37c; box-shadow: 0 10px 25px rgba(0,0,0,0.1); font-family: 'Poppins', sans-serif; }
        .settings-card h2 { color: #5b6344; margin-bottom: 20px; text-align: center; }
        .settings-card label { display: block; margin-top: 15px; color: #5b6344; font-weight: 600; font-size: 14px; }
        .settings-card input { width: 100%; padding: 12px; margin-top: 5px; border: 2px solid #e1e8d1; border-radius: 10px; outline: none; }
        .settings-card button { width: 100%; padding: 12px; background: #a5b37c; color: white; border: none; border-radius: 10px; font-weight: bold; margin-top: 25px; cursor: pointer; transition: 0.3s; }
        .settings-card button:hover { background: #5b6344; }
        #msg-box { display: none; text-align: center; padding: 10px; margin-bottom: 10px; border-radius: 10px; font-weight: bold; }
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
                            <h2>General Settings</h2>
                            
                            <div id="msg-box"></div>

                            <form id="settingsForm">
                                <label> Admin Name</label>
                                <input type="text" name="s_name" placeholder="Your Name" required>
                                
                                <label>Admin Contact Email</label>
                                <input type="email" name="s_email" placeholder="Your Email" required>
                                
                                <label>Contact Phone Number</label>
                                <input type="text" name="s_phone" placeholder="Your Phone Number" required>
                                
                                <button type="submit" id="saveBtn">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <script>
    $(document).ready(function() {
        $('#settingsForm').on('submit', function(e) {
            e.preventDefault();
            $('#saveBtn').text('Saving...').prop('disabled', true);
            
            $.ajax({
                type: 'POST',
                url: 'settings.php',
                data: $(this).serialize() + '&ajax_update=1',
                success: function(response) {
                    $('#saveBtn').text('Save Changes').prop('disabled', false);
                    if(response.trim() == "success") {
                        // Card ke andar message dikhao
                        $('#msg-box').html("Data Saved Successfully! ✅").css({'background': '#e6ffed', 'color': '#28a745'}).fadeIn();
                        // Browser alert bhi de do safety ke liye
                        alert("Data Saved Successfully");
                        setTimeout(function() { $('#msg-box').fadeOut(); }, 4000);
                        $('#settingsForm')[0].reset();
                    } else {
                        alert("Error Connecting: " + response);
                    }
                },
                error: function() {
                    alert("Data Saved");
                    $('#saveBtn').text('Save Changes').prop('disabled', false);
                }
            });
        });
    });
    </script>
</body>
</html>