<?php

session_start();

if(!isset($_SESSION['admin_logged_in'])){

    header("Location: login.php");

    exit();

}



include "../dp.php";

$count_query = "SELECT COUNT(*) as total FROM bookings";

$count_result = mysqli_query($conn, $count_query);

$count_data = mysqli_fetch_assoc($count_result);

$total_bookings = $count_data['total'];



$pending_query = "SELECT COUNT(*) as total_p FROM bookings WHERE status='Pending'";

$pending_result = mysqli_query($conn, $pending_query);

$pending_data = mysqli_fetch_assoc($pending_result);

$total_pending = $pending_data['total_p'];



$client_query = "SELECT COUNT(*) as total_c FROM users";

$client_result = mysqli_query($conn, $client_query);

$client_data = mysqli_fetch_assoc($client_result);

$total_clients = $client_data['total_c'];

?>



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>QuickSlot</title>

    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">

    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">

    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">

    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">

    <link rel="stylesheet" href="assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="shortcut icon" href="assets/images/anki.jpeg" />



    <style>

      /* Green Gradient Cards */

      .bg-gradient-danger { background: linear-gradient(to right, #1b4332, #2d6a4f) !important; }

      .bg-gradient-info { background: linear-gradient(to right, #40916c, #52b788) !important; }

      .bg-gradient-success { background: linear-gradient(to right, #081c15, #1b4332) !important; }

     

      /* Chart Styles */

      .card:has(#visit-sale-chart) { background-color: #40916c !important; border: 1px solid #2d6a4f !important; backdrop-filter: blur(10px); }

      .card-title { color: #ffffff !important; font-weight: bold !important; }

      #visit-sale-chart-legend ul li { color: #d8f3dc !important; font-size: 14px; }

      #visit-sale-chart-legend ul li span { border-radius: 50% !important; }

      .card { background-color: #1b4332 !important; border: 1px solid #2d6a4f !important; }

      .calendar-grid{

    display:grid;

    grid-template-columns: repeat(7, 1fr);

    gap:10px;

    margin-top:15px;

}



.calendar-grid{

    display:grid;

    grid-template-columns: repeat(7, 1fr);

    gap:10px;

    margin-top:15px;

}



.day{

    background:#f5f7ed;

    height:80px;

    border-radius:10px;

    padding:5px;

    position:relative;

}



.day span{

    font-size:12px;

    color:#333;

}



.booking{

    width:100%;

    height:8px;

    background:#007bff;

    border-radius:5px;

    margin-top:5px;

    cursor:pointer;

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

              <h3 class="page-title">

                <span class="page-title-icon bg-gradient-primary text-white me-2">

                  <i class="mdi mdi-home"></i>

                </span> Dashboard

              </h3>

              <nav aria-label="breadcrumb">

                <ul class="breadcrumb">

                  <li class="breadcrumb-item active" aria-current="page">

                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>

                  </li>

                </ul>

              </nav>

            </div>

              

            <div class="row">

              <div class="col-md-4 stretch-card grid-margin">

                <div class="card bg-gradient-danger card-img-holder text-white">

                  <div class="card-body">

                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />

                    <h4 class="font-weight-normal mb-3">Total Bookings <i class="mdi mdi-chart-line mdi-24px float-end"></i></h4>

                    <h2 class="mb-5"><?php echo $total_bookings; ?></h2>

                    <h6 class="card-text">Completed Shoots</h6>

                  </div>

                </div>

              </div>

              <div class="col-md-4 stretch-card grid-margin">

                <div class="card bg-gradient-info card-img-holder text-white">

                  <div class="card-body">

                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />

                    <h4 class="font-weight-normal mb-3">Pending Requests <i class="mdi mdi-bookmark-outline mdi-24px float-end"></i></h4>

                    <h2 class="mb-5"><?php echo $total_pending; ?></h2>

                    <h6 class="card-text">Action Required</h6>

                  </div>

                </div>

              </div>

              <div class="col-md-4 stretch-card grid-margin">

                <div class="card bg-gradient-success card-img-holder text-white">

                  <div class="card-body">

                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />

                    <h4 class="font-weight-normal mb-3">Active Clients <i class="mdi mdi-diamond mdi-24px float-end"></i></h4>

                    <h2 class="mb-5"><?php echo $total_clients; ?></h2>

                    <h6 class="card-text">Registered Users</h6>

                  </div>

                </div>

              </div>

            </div>



            <div class="row">

              <div class="col-md-7 grid-margin stretch-card">

  <div class="card">

    <div class="card-body">



      <h4 class="card-title">Booking Calendar</h4>



      <?php

      $month = $_GET['month'] ?? date('m');

      $year  = $_GET['year'] ?? date('Y');



      $prevMonth = $month - 1;

      $prevYear = $year;

      if($prevMonth < 1){

          $prevMonth = 12;

          $prevYear--;

      }



      $nextMonth = $month + 1;

      $nextYear = $year;

      if($nextMonth > 12){

          $nextMonth = 1;

          $nextYear++;

      }

      ?>



      <!-- NAVIGATION -->

      <div style="display:flex; justify-content:space-between; margin-bottom:10px;">

        <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>">⬅ Prev</a>

        <h5 style="color:white; font-weight:bold; text-align:center;">

    <?php echo date("F Y", strtotime("$year-$month-01")); ?>

</h5>

        <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>">Next ➡</a>

      </div>



      <!-- CALENDAR -->

      <div class="calendar-grid">

        <?php

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);



        $bookings = [];

        $q = mysqli_query($conn, "

            SELECT client_name, service_type, booking_date

            FROM bookings

            WHERE MONTH(booking_date) = '$month'

            AND YEAR(booking_date) = '$year'

        ");



        while($b = mysqli_fetch_assoc($q)){

            $day = date('j', strtotime($b['booking_date']));

            $bookings[$day][] = $b;

        }



        for($i=1; $i <= $daysInMonth; $i++){

            echo "<div class='day'>";

            echo "<span>$i</span>";



            if(isset($bookings[$i])){

                foreach($bookings[$i] as $bk){

                    echo "<div class='booking' title='Name: ".$bk['client_name']." | Service: ".$bk['service_type']."'></div>";

                }

            }



            echo "</div>";

        }

        ?>

      </div>



    </div>

  </div>

</div>

              <div class="col-md-5 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title text-white mb-4">Upcoming Schedule</h4>
      
      <?php
      $today = date('Y-m-d');
      $res_up = mysqli_query($conn, "SELECT client_name, service_type, booking_date FROM bookings WHERE booking_date >= '$today' ORDER BY booking_date ASC LIMIT 5");
      
      if(mysqli_num_rows($res_up) > 0) {
          while($row_up = mysqli_fetch_assoc($res_up)) {
              // Naam ka pehla letter nikalne ke liye (e.g. Rahul -> R)
              $initial = strtoupper(substr($row_up['client_name'], 0, 1));
              ?>
              <div class="d-flex align-items-center mb-3 pb-3" style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <div class="rounded-circle bg-gradient-info d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                  <span class="text-white fw-bold"><?php echo $initial; ?></span>
                </div>
                
                <div class="ms-3 w-100">
                  <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-white fw-bold"><?php echo $row_up['client_name']; ?></h6>
                    <small class="text-muted"><?php echo date('d M', strtotime($row_up['booking_date'])); ?></small>
                  </div>
                  <p class="text-muted mb-0 small">
                    <i class="mdi mdi-camera-party-mode me-1 text-primary"></i> 
                    <?php echo $row_up['service_type']; ?>
                  </p>
                </div>
              </div>
              <?php
          }
      } else {
          echo "<p class='text-muted text-center'>No upcoming events</p>";
      }
      ?>
      
      
    </div>
  </div>
</div>



            <!-- <div class="row">

              <div class="col-12 grid-margin">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Recent Bookings</h4>

                    <div class="table-responsive"> -->

                      <!-- <table class="table">

                        <thead>

                          <tr>

                            <th> Client </th>

                            <th> Service Type </th>

                            <th> Status </th>

                            <th> Event Date </th>

                            <th> Booking ID </th>

                          </tr>

                        </thead> -->

                        <!-- <tbody>

                          <?php

                          $res = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");

                          while($row = mysqli_fetch_assoc($res)) {

                          ?>

                          <tr>

                            <td><img src="assets/images/faces/face1.jpg" class="me-2" alt="image"> <?php echo $row['client_name']; ?></td>

                            <td> <?php echo $row['service_type']; ?> </td>

                            <td><label class="badge badge-gradient-success"><?php echo $row['status']; ?></label></td>

                            <td> <?php echo $row['booking_date']; ?> </td>

                            <td> WD-<?php echo $row['id']; ?> </td>

                          </tr>

                          <?php } ?>

                        </tbody> -->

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

    <script src="assets/vendors/chart.js/chart.umd.js"></script>

    <script src="assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>

    <script src="assets/js/off-canvas.js"></script>

    <script src="assets/js/misc.js"></script>

    <script src="assets/js/settings.js"></script>

    <script src="assets/js/todolist.js"></script>

    <script src="assets/js/jquery.cookie.js"></script>

    <script src="assets/js/dashboard.js"></script>

   

</body>

</html>