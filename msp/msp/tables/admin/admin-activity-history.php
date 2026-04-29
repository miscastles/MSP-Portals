<?php require '../../../../DB/roleaccess/adminaccess.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Merchant Table</title>
  <meta
    content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
    name="viewport" />
  <link
    rel="icon"
    href="../../assets/img/castles_logo1.png"
    type="image/x-icon" />

  <!-- Fonts and icons -->
  <script src="../../assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: {
        families: ["Public Sans:300,400,500,600,700"]
      },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["../../assets/css/fonts.min.css"],
      },
      active: function() {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../../assets/css/plugins.min.css" />
  <link rel="stylesheet" href="../../assets/css/kaiadmin.min.css" />

  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link rel="stylesheet" href="../../assets/css/demo.css" />
</head>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
          <a href="../../adminsalesdashboard.php" class="logo">
            <img
              src="../../assets/img/castles_logo1.png"
              alt="navbar brand"
              class="navbar-brand"
              height="120" />
          </a>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="gg-menu-right"></i>
            </button>
            <button class="btn btn-toggle sidenav-toggler">
              <i class="gg-menu-left"></i>
            </button>
          </div>
          <button class="topbar-toggler more">
            <i class="gg-more-vertical-alt"></i>
          </button>
        </div>
        <!-- End Logo Header -->
      </div>
      <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
          <ul class="nav nav-secondary">
            <li class="nav-item ">
              <a href="../../adminsalesdashboard.php">
                <i class="fas fa-home"></i>
                <p>MSP Dashboard</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="admin-merchant-table.php">
                <i class="fas fa-user-friends"></i>
                <p>Merchants</p>
              </a>
            </li>

            <li class="nav-item active">
              <a href="admin-activity-history.php">
                <i class="fas fa-history"></i>
                <p>Activity History</p>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <!-- End Sidebar -->

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="../../adminsalesdashboard.php" class="logo">
              <img
                src="../../assets/img/castles_logo1.png"
                alt="navbar brand"
                class="navbar-brand"
                height="120" />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav
          class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
          <div class="container-fluid">

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">

              <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic"
                  data-bs-toggle="dropdown"
                  href="#"
                  aria-expanded="false">
                  <div class="avatar-sm">
                    <img src="../../assets/img/profile.jpg"
                      alt="..."
                      class="avatar-img rounded-circle" />
                  </div>
                  
                  <?php
                      $fullname = $_SESSION['fullname'] ?? null;
                      $role = $_SESSION['role'] ?? null;

                      $roleMap = [
                          'finance' => 'FINANCE PORTAL',
                          'admin' => 'ADMIN PORTAL',
                          'admin_sales' => 'SALES MANAGER PORTAL',
                          'sales' => 'SALES PORTAL'
                      ];

                      $portal = $roleMap[$role] ?? 'USER PORTAL';
                  ?>

                  <div>
                      <!-- PORTAL NAME (Top) -->
                      <div class="fw-bold">
                          <?= htmlspecialchars($portal); ?>
                      </div>

                      <!-- GREETING (Below) -->
                      <div class="profile-username">
                          <span class="op-7">Hi,</span>
                          <span class="fw-bold">
                              <?= $fullname ? htmlspecialchars($fullname) : 'No data'; ?>
                          </span>
                      </div>

                  </div>
                  
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                  <div class="dropdown-user-scroll scrollbar-outer">
                    <li>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/msp/DB/login/logout.php">Logout</a>
                    </li>
                  </div>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>

      <div class="container">
        <div class="row mb-3">
          <div class="col-md-6">
            <h2>Activity History</h2>
          </div>
          <div class="col-md-6 text-end">
            <div class="input-group">
              <input type="text" id="search-input" class="form-control" placeholder="Search activities...">
              <button class="btn btn-outline-secondary" type="button" id="search-button">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>
        </div>
        <table class="table table-bordered" id="activity-history-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Role</th>
              <th>Activity</th>
              <th>Date & Time</th>
            </tr>
          </thead>
          <tbody>
            <!-- Data will be injected here by JavaScript -->
          </tbody>
        </table>
      </div>

      <footer class="footer">
        <div class="container-fluid d-flex justify-content-between">
          <nav class="pull-left">
            <ul class="nav">
              <li class="nav-item">
                <a class="nav-link" href="">
                  Castles
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#"> Help </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#"> Licenses </a>
              </li>
            </ul>
          </nav>
          <div class="copyright">
            2025, made with by
            <a href="">POS Backend Solutions</a>
          </div>
          <div>
            Distributed by
            <a target="_blank" href="">Castles</a>.
          </div>
        </div>
      </footer>
    </div>
  </div>
  <!--   Core JS Files   -->
  <script src="../../assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="../../assets/js/core/popper.min.js"></script>
  <script src="../../assets/js/core/bootstrap.min.js"></script>

  <!-- jQuery Scrollbar -->
  <script src="../../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

  <!-- Kaiadmin JS -->
  <script src="../../assets/js/kaiadmin.min.js"></script>
  <!-- Kaiadmin DEMO methods, don't include it in your project! -->
  <script src="../../assets/js/setting-demo2.js"></script>

  <script src="activity_history.js"></script>

</body>

</html>