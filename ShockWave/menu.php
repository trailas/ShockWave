<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en"
  class="layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-skin="default"
  data-bs-theme="light"
  data-assets-path="../assets/"
  data-template="ShockWave">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>ShockWave</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- ICONS -->
  <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

  <!-- Vuexy Core CSS -->
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />

  <!-- Extra Vendor CSS -->
  <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

  <!-- Helpers -->
  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/vendor/js/template-customizer.js"></script>
  <script src="../assets/js/config.js"></script>
  
  <style>
      /* Improve menu text visibility */
    .menu .menu-link {
      color: #2b2b2b !important;     /* darker text */
      font-weight: 500 !important;   /* stronger font weight */
      font-size: 15px !important;    /* slightly larger */
      letter-spacing: 0.2px;         /* subtle spacing for readability */
    }
    
    /* Improve icons visibility */
    .menu .menu-icon {
      color: #3a3a3a !important;     /* darker icon color */
      font-size: 20px !important;
    }
    
    /* Section titles (small text) — ShockWave Purple */
    .menu-header-text {
      color: #6A5DF6 !important;   /* the purple you want */
      font-weight: 700;
      font-size: 13px !important;
      letter-spacing: 0.8px;
      text-transform: uppercase;
    }

    
    /* Hover effect (subtle + clean) */
    .menu .menu-link:hover {
      background: rgba(0, 0, 0, 0.05);
      border-radius: 8px;
      color: #000 !important;
    }
   </style>
</head>

<body>

<!-- ===================== MENU START ===================== -->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <div class="app-brand demo">

    <!-- Logo + Title -->
    <a href="shockwave-landing.php" class="app-brand-link">
      <span class="app-brand-logo demo">
        <i class="ti tabler-alert-triangle" style="font-size:32px;color:#7367f0;"></i>
      </span>
      <span class="app-brand-text demo menu-text fw-bold ms-2">ShockWave</span>
    </a>

    <!-- STATUS ICON (USER ICON + DOT) -->
    <?php if (isset($_SESSION['user_id'])): ?>
      <!-- Logged in -->
      <div class="ms-auto me-2 position-relative" style="width:26px; height:26px;">
        <i class="ti tabler-user" style="font-size:26px; color:#4b4b4b;"></i>
        <span class="position-absolute bg-success rounded-circle"
              style="width:10px;height:10px;bottom:0;right:0;border:2px solid #fff;"></span>
      </div>
    <?php else: ?>
      <!-- Logged out -->
      <div class="ms-auto me-2 position-relative" style="width:26px; height:26px;">
        <i class="ti tabler-user" style="font-size:26px; color:#4b4b4b;"></i>
        <span class="position-absolute bg-danger rounded-circle"
              style="width:10px;height:10px;bottom:0;right:0;border:2px solid #fff;"></span>
      </div>
    <?php endif; ?>

    <!-- Toggle -->
    <a href="#" class="layout-menu-toggle menu-link">
      <i class="ti tabler-x d-block d-xl-none"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">

    <!-- Disaster Map -->

    <li class="menu-item">
      <a class="menu-link" href="map_disasters.php">
        <i class="menu-icon ti tabler-world"></i>
        <div>Disaster Map</div>
      </a>
    </li>

    <!-- Emergency Section -->
    <li class="menu-header small"><span class="menu-header-text">EMERGENCY</span></li>

     <li class="menu-item">
        <a class="menu-link" href="app_emergency_dispatch.php">
          <i class="menu-icon ti tabler-alarm"></i>
          <div>Send Emergency Request</div>
        </a>
      </li>

    <!-- Community Help -->
    <li class="menu-header small"><span class="menu-header-text">COMMUNITY HELP</span></li>
    <li class="menu-item">
        <a class="menu-link" href="app_help_network.php">
          <i class="menu-icon ti tabler-send"></i>
          <div>Help Request</div>
        </a>
    </li>

    <!-- Resources -->
    <li class="menu-header small"><span class="menu-header-text">RESOURCES</span></li>
    
    <li class="menu-item">
      <a class="menu-link" href="app_resource_management.php">
        <i class="menu-icon ti tabler-square-plus"></i>
        <div>Add Resource</div>
      </a>
    </li>

    <!-- Live Updates -->
    <li class="menu-header small"><span class="menu-header-text">LIVE UPDATES</span></li>
    
      <li class="menu-item">
      <a class="menu-link" href="insurance_analytics.php">
        <i class="menu-icon ti tabler-broadcast"></i>
        <div>Area Analytics</div>
      </a>
    </li>
    
    <!-- Admin -->
    <li class="menu-header small"><span class="menu-header-text">ADMIN PANEL</span></li>

    <li class="menu-item">
      <a class="menu-link" href="app_autority_dashboard.php">
        <i class="menu-icon ti tabler-shield"></i>
        <div>Authority Dashboard</div>
      </a>
    </li>

    <!-- ACCOUNT SECTION -->
    <?php if (isset($_SESSION['user_id'])): ?>

      <li class="menu-header small"><span class="menu-header-text">ACCOUNT</span></li>

      <li class="menu-item">
        <a class="menu-link" href="logout.php">
          <i class="menu-icon ti tabler-logout"></i>
          <div>Logout</div>
        </a>
      </li>

    <?php else: ?>

      <li class="menu-header small"><span class="menu-header-text">ACCOUNT</span></li>

      <li class="menu-item">
        <a class="menu-link" href="auth_login.php">
          <i class="menu-icon ti tabler-login"></i>
          <div>Log In</div>
        </a>
      </li>

      <li class="menu-item">
        <a class="menu-link" href="auth_register.php">
          <i class="menu-icon ti tabler-user-plus"></i>
          <div>Sign Up</div>
        </a>
      </li>

    <?php endif; ?>

  </ul>

</aside>

<!-- ===================== MENU END ===================== -->

<!-- Vuexy JS -->
<script src="../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../assets/vendor/libs/popper/popper.js"></script>
<script src="../assets/vendor/js/bootstrap.js"></script>
<script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../assets/vendor/js/menu.js"></script>
<script src="../assets/js/main.js"></script>

</body>
</html>
