<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}
include "../dp.php"; 


$sql = "SELECT * FROM bookings ORDER BY id DESC"; 
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>QuickSlot | Bookings</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/anki.jpeg" />

    <style>
        .content-wrapper { background-color: #a5b37c !important; }
        .table-container {
            background: #ffffff; border-radius: 20px; padding: 25px;
            border-top: 10px solid #d2dcb6; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); margin-top: 20px;
        }
        h2.page-title { color: white !important; font-weight: 200; margin-bottom: 20px; text-align:center; }
        
        .custom-table th { color: #a5b37c !important; text-transform: uppercase; font-size: 14px; font-weight: 600; border-bottom: 2px solid #f0f3e8; }
        .custom-table td { color: #5b6344; font-size: 15px; vertical-align: middle; }

        /* --- TERE STATUS BADGE COLOURS --- */
        .status {
            padding: 5px 12px; border-radius: 20px; font-size: 12px;
            font-weight: bold; text-transform: uppercase; display: inline-block;
        }
        .status-pending { background: #fff3cd; color: #856404; }   /* Pending: Yellowish */
        .status-confirmed { background: #d4edda; color: #155724; } /* Confirmed: Greenish */
        .status-completed { background: #d1ecf1; color: #0c5460; } /* Completed: Bluish */
        .status-cancelled { background: #f8d7da; color: #721c24; } /* Cancelled: Reddish */
    </style>
</head>
<body>
    <div class="container-scroller">
        <?php include "navbar.php"; ?>
        <div class="container-fluid page-body-wrapper">
            <?php include "sidebar.php"; ?>
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2 class="page-title">Management Dashboard</h2>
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
                                        <th>UTR</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($result)) { 
                                        $s = strtolower($row['status']);
                                        $class = "status-pending"; 
                                        if($s == 'confirmed') $class = "status-confirmed";
                                        if($s == 'completed') $class = "status-completed";
                                        if($s == 'cancelled' || $s == 'rejected') $class = "status-cancelled";
                                    ?>
                                    <tr>
                                        <td><strong><?php echo $row['client_name']; ?></strong></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['phone']; ?></td>
                                        <td><?php echo $row['service_type']; ?></td>
                                        <td><?php echo $row['location']; ?></td>
                                        <td><?php echo $row['booking_date']; ?></td>
                                        <td>
    <?php 
        if(!empty($row['utr'])){
            echo "<b>".$row['utr']."</b>";
        } else {
            echo "<span style='color:red;'>No UTR</span>";
        }
    ?>
</td>
                                        <td><span class="status <?php echo $class; ?>"><?php echo $row['status']; ?></span></td>
                                        <td>
<?php if(strtolower(trim($row['status'])) == 'pending'){ ?>
    
    <a href="confirm_booking.php?id=<?php echo $row['id']; ?>">
        <button style="background:#d4edda;color:#155724;border:none;padding:6px 12px;border-radius:20px;cursor:pointer;">
            <b>CONFIRM</b>
        </button>
    </a>

    <a href="reject_booking.php?id=<?php echo $row['id']; ?>">
        <button style="background:#fff3cd;color:#856404;border:none;padding:6px 12px;border-radius:20px;cursor:pointer;">
           <b>CANCEL</b> 
        </button>
    </a>

<?php } ?>
</td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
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