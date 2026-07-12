<?php
session_start();
include "../dp.php"; // Database connection

// Security: Check ki admin logged in hai ya nahi
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

// Sidebar aur Navbar ke liye counts nikalna zaroori hai
$count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings");
$total_bookings = mysqli_fetch_assoc($count_res)['total'];

$pending_res = mysqli_query($conn, "SELECT COUNT(*) as total_p FROM bookings WHERE status='Pending'");
$total_pending = mysqli_fetch_assoc($pending_res)['total_p'];

$client_res = mysqli_query($conn, "SELECT COUNT(*) as total_c FROM users");
$total_clients = mysqli_fetch_assoc($client_res)['total_c'];
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <style>
      h3.page-title { color: white !important; font-weight: 200;  text-align:center; }
      
      </style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Customer Inquiries | QuickSlot</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/favicon.ico" />
  </head>
  <body>
    <div class="container-scroller">
      
      <?php include "navbar.php"; ?>
      
      <div class="container-fluid page-body-wrapper">
        
        <?php include "sidebar.php"; ?>

        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Customer Inquiries </h3>
            </div>
            
            <div class="row">
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Recent Inquiries</h4>
                    <div class="table-responsive">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // Database se inquiries nikalne ke liye
                          $res = mysqli_query($conn, "SELECT * FROM inquiries ORDER BY id DESC");
                          if(mysqli_num_rows($res) > 0){
                              while($row = mysqli_fetch_assoc($res)) {
                          ?>
                          <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['message']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                          </tr>
                          <?php 
                              }
                          } else {
                              echo "<tr><td colspan='4' class='text-center'>No inquiry as of now!</td></tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>
        </div>
    </div>
    
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/hoverable-collapse.js"></script>
    <script src="assets/js/misc.js"></script>
  </body>
</html>