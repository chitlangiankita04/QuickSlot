<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

include "../dp.php"; 

/** * SQL Query jo dono table se data fetch karegi.
 * Note: Bookings table mein 'email' aur 'phone' columns hone zaroori hain.
 */
$sql = "SELECT name, email, phone FROM users 
        UNION 
        SELECT client_name AS name, email, phone FROM bookings 
        ORDER BY name ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>QuickSlot | Client List</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/anki.jpeg" />

    <style>
        /* Tera Custom Theme CSS */
        .content-wrapper {
            background-color: #a5b37c !important; /* Sage Green Background */
        }

        .table-container {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            border-top: 10px solid #d2dcb6; /* Pale Tea Green Accent */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        h2.page-title {
            color: white !important;
            font-weight: 200;
            margin-bottom: 20px;
            text-align: center;
            display: block;
            width: 100%;
        }

        .custom-table th {
            color: #a5b37c !important;
            text-transform: uppercase;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            border-bottom: 2px solid #f0f3e8;
            padding: 15px !important;
        }

        .custom-table td {
            color: #5b6344; /* Darker Green for Text */
            font-size: 15px;
            vertical-align: middle;
            padding: 15px !important;
        }

        .custom-table tr:hover {
            background: #f9fbf2;
            transition: 0.2s;
        }

        /* Back Button Style */
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            color: white !important;
            background-color: #5b6344; /* Darker accent button */
            border-radius: 10px;
            text-decoration: none;
            transition: 0.4s;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #1b4332;
            transform: translateY(-2px);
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
                    <div class="page-header">
                        <h2 class="page-title">Client Directory</h2>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="table-container">
                                <div class="table-responsive">
                                    <table class="table custom-table">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email Address</th>
                                                <th>Phone Number</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($result && mysqli_num_rows($result) > 0) {
                                                while($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";
                                                    echo "<td><strong>" . htmlspecialchars($row['name']) . "</strong></td>";
                                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='3' style='text-align:center; padding: 20px;'>Abhi tak koi clients ya bookings nahi mili.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- <a href='dashboard.php' class="back-btn">
                                <i class="mdi mdi-arrow-left"></i> Back to Dashboard
                            </a> -->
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