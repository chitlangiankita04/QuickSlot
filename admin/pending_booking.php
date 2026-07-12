<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

include "../dp.php"; 

// Sirf Pending status wali bookings fetch hogi
$sql = "SELECT * FROM bookings WHERE status='Pending' ORDER BY id DESC"; 
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>QuickSlot | Pending Approvals</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/anki.jpeg" />

    <style>
        .content-wrapper {
            background-color: #a5b37c !important; /* Sage Green */
        }

        .table-container {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            border-top: 10px solid #d2dcb6; /* Pale Tea Green Accent */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        /* YAHAN TEXT CENTER KIYA HAI */
        h2.page-title {
            color: white !important;
            font-weight: 200;
            margin-bottom: 20px;
            text-align: center; /* Heading Center */
            width: 100%;
        }

        .custom-table th {
            color: #a5b37c !important;
            text-transform: uppercase;
            font-size: 14px;
            font-weight: 600;
            border-bottom: 2px solid #f0f3e8;
            text-align: center; /* Table Headers Center */
        }

        .custom-table td {
            color: #5b6344;
            font-size: 15px;
            vertical-align: middle;
            text-align: center; /* Table Data Center */
        }

        /* TERE STATUS BADGE COLOURS (As per screenshot) */
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .status-pending { 
            background: #fff3cd !important; 
            color: #856404 !important; 
        }

        .custom-table tr:hover {
            background: #f9fbf2;
            transition: 0.2s;
        }
    </style>
</head>
<body>
    <div class="container-scroller">
        <?php include "navbar.php"; ?>

        <div class="container-fluid page-body-wrapper">
            <?php include "sidebar.php"; ?>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header" style="justify-content: center;">
                        <h2 class="page-title">Pending Booking Requests</h2>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="table-container">
                                <div class="table-responsive">
                                    <table class="table custom-table">
                                        <thead>
                                            <tr>
                                                <th>Client Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Service</th>
                                                 <th>Location</th>
                                        <th>Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($result && mysqli_num_rows($result) > 0) {
                                                while($row = mysqli_fetch_assoc($result)) {
                                                    ?>
                                                    <tr>
                                                        <td><strong><?php echo htmlspecialchars($row['client_name']); ?></strong></td>
                                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                                        
                                                        <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                                                         <td><?php echo $row['location']; ?></td>
                                        <td><?php echo $row['booking_date']; ?></td>
                                                        <td>
                                                            <span class="status status-pending">
                                                                <?php echo $row['status']; ?>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>No pending bookings.</td></tr>";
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

    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/misc.js"></script>
</body>
</html>