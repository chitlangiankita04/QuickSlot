<?php
// Database connection file ko yahan link kar lo
include "../dp.php"; 

// --- Logic 1: Messages (Email Icon) ---
$msg_query = "SELECT * FROM inquiries ORDER BY id DESC LIMIT 4";
$msg_result = mysqli_query($conn, $msg_query);
$count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM inquiries");
$count_data = mysqli_fetch_assoc($count_res);
$total_msgs = $count_data['total'];

// --- Logic 2: Upcoming Bookings (Bell Icon Notification) ---
$today = date('Y-m-d');
$upcoming_limit = date('Y-m-d', strtotime('+3 days')); // Agle 3 din ki limits

// Maan lijiye table ka naam 'bookings' hai aur date column 'booking_date'
$booking_notif_query = "SELECT * FROM bookings WHERE booking_date BETWEEN '$today' AND '$upcoming_limit' ORDER BY booking_date ASC";
$booking_notif_res = mysqli_query($conn, $booking_notif_query);
$upcoming_count = mysqli_num_rows($booking_notif_res);
?>

<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
  <div class="navbar-brand-wrapper d-flex align-items-center justify-content-center">
    <a class="navbar-brand brand-logo" href="dashboard.php">
      <h2 style="margin:0; font-weight:bold;">Quick<span style="color: #a5b37c;">Slot</span></h2>
    </a>
    <a class="navbar-brand brand-logo-mini" href="dashboard.php">
      <h2 style="margin:0; font-weight:bold;">QS</h2>
    </a>
  </div>
  
  <div class="navbar-menu-wrapper d-flex align-items-stretch">
    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
      <span class="mdi mdi-menu" style="color:#a5b37c"></span>
    </button>
    
    <div class="search-field d-none d-md-block">
      <form class="d-flex align-items-center h-100" action="#">
        <div class="input-group">
          <div class="input-group-prepend bg-transparent">
            <i class="input-group-text border-0 mdi mdi-magnify" style="color:#a5b37c"></i>
          </div>
          <input type="text" class="form-control bg-transparent border-0" placeholder="Search projects" style="color:#a5b37c">
        </div>
      </form>
    </div>

    <ul class="navbar-nav navbar-nav-right">
      <li class="nav-item d-none d-lg-block full-screen-link">
        <a class="nav-link">
          <i class="mdi mdi-fullscreen" id="fullscreen-button" style="color:#a5b37c"></i>
        </a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link count-indicator dropdown-toggle" id="messageDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="mdi mdi-email-outline" style="color:#a5b37c"></i>
          <?php if($total_msgs > 0) { ?>
            <span class="count-symbol bg-warning"></span>
          <?php } ?>
        </a>
        
        <div class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="messageDropdown">
          <h6 class="p-3 mb-0">Messages</h6>
          <div class="dropdown-divider"></div>
          
          <?php 
          if(mysqli_num_rows($msg_result) > 0) {
            while($msg = mysqli_fetch_assoc($msg_result)) { 
          ?>
            <a class="dropdown-item preview-item" href="view_msgs.php">
              <!-- <div class="preview-thumbnail">
                <img src="assets/images/faces/face4.jpg" alt="image" class="profile-pic">
              </div> -->
              <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                <h6 class="preview-subject ellipsis mb-1 font-weight-normal">
                  <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                </h6>
                <p class="text-gray mb-0" style="font-size: 11px;"> 
                  <?php echo substr(htmlspecialchars($msg['message']), 0, 30); ?>... 
                </p>
                <small class="text-muted"><?php echo date('h:i A', strtotime($msg['created_at'])); ?></small>
              </div>
            </a>
            <div class="dropdown-divider"></div>
          <?php 
            }
          } else {
            echo "<p class='p-3 mb-0 text-center text-muted'>No messages found</p>";
          }
          ?>
          <a href="view_msgs.php" style="text-decoration:none;">
            <h6 class="p-3 mb-0 text-center" style="color:#a5b37c; cursor:pointer;">See all messages</h6>
          </a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
          <i class="mdi mdi-bell-outline" style="color:#a5b37c"></i>
          <?php if($upcoming_count > 0) { ?>
            <span class="count-symbol bg-danger"></span>
          <?php } ?>
        </a>
        <div class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
          <h6 class="p-3 mb-0">Upcoming Bookings</h6>
          <div class="dropdown-divider"></div>
          
          <?php 
          if($upcoming_count > 0) {
            while($b_notif = mysqli_fetch_assoc($booking_notif_res)) { 
                $b_date = $b_notif['booking_date'];
                $display_date = ($b_date == $today) ? "TODAY" : date('d M Y', strtotime($b_date));
          ?>
            <a class="dropdown-item preview-item">
              <div class="preview-thumbnail">
                <div class="preview-icon bg-success">
                  <i class="mdi mdi-calendar" style="color: white;"></i>
                </div>
              </div>
              <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                <h6 class="preview-subject font-weight-normal mb-1">Shoot: <?php echo htmlspecialchars($b_notif['client_name']); ?></h6>
                <p class="text-gray ellipsis mb-0" style="font-size: 11px;"> Event on: <?php echo $display_date; ?> </p>
              </div>
            </a>
            <div class="dropdown-divider"></div>
          <?php 
            }
          } else {
            echo "<p class='p-3 mb-0 text-center text-muted'>No bookings in next 3 days</p>";
          }
          ?>
          
          <!-- <a href="view_bookings.php" style="text-decoration:none;">
            <h6 class="p-3 mb-0 text-center" style="color:#a5b37c; cursor:pointer;">View All Bookings</h6>
          </a> -->
        </div>
      </li>

      <li class="nav-item nav-logout d-none d-lg-block">
        <a class="nav-link" href="logout.php">
          <i class="mdi mdi-power" style="color:#a5b37c"></i>
        </a>
      </li>

      <li class="nav-item nav-settings d-none d-lg-block">
        <a class="nav-link" href="#">
          <i class="mdi mdi-format-line-spacing" style="color:#a5b37c"></i>
        </a>
      </li>
    </ul>
    
    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
      <span class="mdi mdi-menu"></span>
    </button>
  </div>
</nav>