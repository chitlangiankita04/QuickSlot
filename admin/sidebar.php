<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-profile">
      <a href="#" class="nav-link">
        <div class="nav-profile-image">
          <img src="assets/images/faces/<?php echo $_SESSION['admin_image']; ?>" alt="profile" />
          <span class="login-status online"></span>
        </div>
        <div class="nav-profile-text d-flex flex-column">
          <span class="font-weight-bold mb-2"><?php echo $_SESSION['admin_name']; ?></span>
        </div>
        <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="dashboard.php">
        <span class="menu-title" style="color:#a5b37c">Dashboard</span>
        <i class="mdi mdi-home menu-icon"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
        <span class="menu-title" style="color:#a5b37c">Clients</span>
        <i class="menu-arrow"></i>
        <i class="mdi mdi-crosshairs-gps menu-icon"></i>
      </a>
      <div class="collapse" id="ui-basic">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link" href="view_users.php">View All Clients</a>
          </li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#icons" aria-expanded="false" aria-controls="icons">
        <span class="menu-title" style="color:#a5b37c">Bookings</span>
        <i class="mdi mdi-contacts menu-icon"></i>
      </a>
      <div class="collapse" id="icons">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link" href="all_bookings.php">All Bookings</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pending_booking.php">Pending Approval</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="confirmed_shoots.php">Confirmed Shoots</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="cancelled_bookings.php">Cancelled/Rejected</a>
          </li>
        </ul>
      </div>
    </li>
    <!-- <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#forms" aria-expanded="false" aria-controls="forms">
        <span class="menu-title" style="color:#a5b37c">Services</span>
        <i class="mdi mdi-format-list-bulleted menu-icon"></i>
      </a>
      <div class="collapse" id="forms">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="#">Wedding</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Portrait</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Fashion</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Editorial</a></li>
        </ul>
      </div>
    </li> -->
    <li class="nav-item">
      <a class="nav-link" href="inquiries.php" style="color:#a5b37c;">
        <span class="menu-title">Inquiries</span>
        <i class="mdi mdi-message-text menu-icon"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#settings-nav" style="color:#a5b37c;" aria-expanded="false">
        <span class="menu-title">Settings</span>
        <i class="mdi mdi-settings menu-icon"></i>
      </a>
      <div class="collapse" id="settings-nav">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="general_setting.php">General Settings</a></li>
          <li class="nav-item"> <a class="nav-link" href="change_password.php">Change Password</a></li>
          <li class="nav-item"> <a class="nav-link" href="view_profile.php">Personal Details</a></li>          


        </ul>
      </div>
    </li>
    <!-- <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
        <span class="menu-title" style="color:#a5b37c">User Pages</span>
        <i class="menu-arrow"></i>
        <i class="mdi mdi-lock menu-icon"></i>
      </a>
      <div class="collapse" id="auth">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="blank.php"> Blank Page </a></li>
          <li class="nav-item"> <a class="nav-link" href="login.php"> Login </a></li>
          <li class="nav-item"> <a class="nav-link" href="register.php"> Register </a></li>
        </ul>
      </div>
    </li> -->
  </ul>
</nav>