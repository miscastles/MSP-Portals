<?php require '../../DB/roleaccess/financeaccess.php'; ?>
<?php require '../../includes/utils.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
  <meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Expires" content="0" />
  <title>Finance Dashboard </title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="assets/img/castles_logo1.png" type="image/x-icon" />

  <!-- Fonts and icons -->
  <script src="assets/js/plugin/webfont/webfont.min.js"></script>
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
        urls: ["assets/css/fonts.min.css"],
      },
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/plugins.min.css" />
  <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

  <!-- CSS Just for demo purpose, don't include it in your project -->
  <!-- <link rel="stylesheet" href="assets/css/demo.css" /> -->

  <style>
    body {
      zoom: 95%;
      /*font-size: 1.2rem;*/
      /* Increased base font size */
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
          <a href="finance-dashboard2.php" class="logo">
            <img src="assets/img/castles_logo1.png" alt="navbar brand" class="navbar-brand" height="120" />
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
            <li class="nav-item active">
              <a href="finance-dashboard2.php">
                <i class="fas fa-chart-bar"></i>
                <p>Collection</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="tables/finance/finance-merchant-table.php">
                <i class="fas fa-table"></i>
                <p>Billing</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="tables/finance/finance-merchant-payment.php">
                <i class="fas fa-hand-holding-usd"></i>
                <p>Payment</p>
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
            <a href="" class="logo">
              <img src="assets/img/castles_logo1.png" alt="navbar brand" class="navbar-brand" height="120" />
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
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
          <div class="container-fluid">
            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
              <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                  <div class="avatar-sm">
                    <img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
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
        <div class="page-inner">
          <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
              <h1 class="fw-bold mb-3">Collection Dashboard</h1>
              <div class="d-flex gap-2 align-items-center mb-3">
                <label for="filterMonth" class="form-label mb-0">Month:</label>
                <select id="filterMonth" class="form-select">
                  <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>>
                      <?= date('F', mktime(0, 0, 0, $m, 10)) ?>
                    </option>
                  <?php endfor; ?>
                </select>

                <label for="filterYear" class="form-label mb-0">Year:</label>
                <select id="filterYear" class="form-select">
                  <?php for ($y = date('Y'); $y >= 2024; $y--): ?>
                    <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>>
                      <?= $y ?>
                    </option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row">
                    <div class="numbers text-center">
                      <p class="card-category fw-bold text-primary fs-5 mb-1">TOTAL RECEIVABLES</p>
                      <h4 class="card-title" id="totalReceivables">0</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Row Card No Padding -->
          <div class="row row-card-no-pd">
            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body d-flex justify-content-center align-items-center text-center"
                  style="height: 100%;">
                  <div>
                    <p class="card-category fw-bold text-primary fs-5 mb-1">CURRENT</p>
                    <h4 class="card-title" id="currentAmount">0</h4>
                    <p class="card-category" style="visibility: hidden;">Padding</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-md-3 col-lg-2">
              <div class="card card-stats card-round">
                <div class="card-body d-flex justify-content-center align-items-center text-center"
                  style="height: 100%;">
                  <div class="numbers">
                    <p class="card-category fw-bold text-warning fs-5">OVERDUE</p>
                    <h4 class="card-title" id="overdue15_30DaysAmount">0</h4>
                    <p class="card-category">15 - 30 Days</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-md-3 col-lg-2">
              <div class="card card-stats card-round h-100">
                <div class="card-body d-flex justify-content-center align-items-center text-center h-100">
                  <div class="numbers">
                    <p class="card-category" style="visibility: hidden;">Padding</p>
                    <h4 class="card-title" id="overdue31_60DaysAmount">0</h4>
                    <p class="card-category">31 - 60 Days</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-md-3 col-lg-2">
              <div class="card card-stats card-round h-100">
                <div class="card-body d-flex justify-content-center align-items-center text-center h-100">
                  <div class="numbers">
                    <p class="card-category" style="visibility: hidden;">Padding</p>
                    <h4 class="card-title" id="overdue61_90DaysAmount">0</h4>
                    <p class="card-category">61 - 90 Days</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body d-flex justify-content-center align-items-center text-center"
                  style="height: 100%;">
                  <div>
                    <p class="card-category fw-bold text-primary fs-5 mb-1 invisible">45_DAYS</p>
                    <h4 class="card-title" id="overdueAbove90DaysAmount">0</h4>
                    <p class="card-category">Above 90 Days</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-8">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">Sales and Receipts</div>
                </div>
                <div class="card-body">
                  <div class="chart-container">
                    <canvas id="barChart"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row">
                    <div class="numbers text-center">
                      <p class="card-category fw-bold text-primary fs-5 mb-1">TOTAL SALES</p>
                      <h4 class="card-title" id="totalSales1">0</h4>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row">
                    <div class="numbers text-center">
                      <p class="card-category fw-bold text-success fs-5 mb-1">TOTAL RECEIPTS</p>
                      <h4 class="card-title" id="totalReceipts1">0</h4>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row">
                    <div class="numbers text-center">
                      <p class="card-category fw-bold text-danger fs-5 mb-1">TOTAL EXPENSES</p>
                      <h4 class="card-title" id="totalExpenses">0</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Compact Notes - Larger Text, No CSS Classes -->
            <div style="margin-top:4px; font-size:14px; color:#666;">
              <em> <strong>*Billing: Installation Date | Collection: Advance Rental (excl. PUI)</strong></em>
            </div>

            <!-- After TOTAL EXPENSES -->
            <div class="card mt-4">
              <div class="card-header">
                <div class="d-flex align-items-center gap-5">
                  <div class="card-title">Billing Collection Summary</div>
                  <div class="d-flex gap-2 align-items-center">
                    <label for="summaryFilterYear" class="form-label mb-0">Year:</label>
                    <select id="summaryFilterYear" class="form-select">
                      <?php for ($y = date('Y'); $y >= 2024; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>>
                          <?= $y ?>
                        </option>
                      <?php endfor; ?>
                    </select>
                  </div>
                  <div style="position: absolute; top: 10px; right: 10px;">
                    <div class="d-flex gap-2 align-items-center">
                      <label for="exportMonth" class="form-label mb-0">Month:</label>
                      <select id="exportMonth" class="form-select form-select-sm" style="width: 120px;">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                          <option value="<?= $m ?>" <?= $m == 1 ? 'selected' : '' ?>>
                            <?= date('F', mktime(0, 0, 0, $m, 10)) ?>
                          </option>
                        <?php endfor; ?>
                      </select>
                      <select id="exportYear" class="form-select form-select-sm" style="width: 100px;">
                        <?php for ($y = date('Y'); $y >= 2024; $y--): ?>
                          <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>>
                            <?= $y ?>
                          </option>
                        <?php endfor; ?>
                      </select>
                      <button id="exportButton" class="btn btn-primary btn-sm">
                        <i class="bi bi-download"></i> Export
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <!-- Total of Merchant Billing Table -->
                <div class="table-responsive mb-4">
                  <h5 class="mb-3 fw-bold">Total count of Installed Merchants</h5>
                  <table class="table table-bordered text-center align-middle">
                    <thead class="table-primary">
                      <tr>
                        <th></th>
                        <th>January</th>
                        <th>February</th>
                        <th>March</th>
                        <th>April</th>
                        <th>May</th>
                        <th>June</th>
                        <th>July</th>
                        <th>August</th>
                        <th>September</th>
                        <th>October</th>
                        <th>November</th>
                        <th>December</th>
                        <th>Total</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="fw-bold">
                        <td>Total</td>
                        <td id="tb_total_january">0</td>
                        <td id="tb_total_february">0</td>
                        <td id="tb_total_march">0</td>
                        <td id="tb_total_april">0</td>
                        <td id="tb_total_may">0</td>
                        <td id="tb_total_june">0</td>
                        <td id="tb_total_july">0</td>
                        <td id="tb_total_august">0</td>
                        <td id="tb_total_september">0</td>
                        <td id="tb_total_october">0</td>
                        <td id="tb_total_november">0</td>
                        <td id="tb_total_december">0</td>
                        <td id="total_installed_merchants_per_year">0</td>
                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="exportTotalCountMerchants()">
                            Export
                          </button>
                        </td>
                      </tr>
                      <tr>
                        <td>Current Merchants</td>
                        <td id="tb_january">0</td>
                        <td id="tb_february">0</td>
                        <td id="tb_march">0</td>
                        <td id="tb_april">0</td>
                        <td id="tb_may">0</td>
                        <td id="tb_june">0</td>
                        <td id="tb_july">0</td>
                        <td id="tb_august">0</td>
                        <td id="tb_september">0</td>
                        <td id="tb_october">0</td>
                        <td id="tb_november">0</td>
                        <td id="tb_december">0</td>
                        <td id="total_past_merchants_per_year">0</td>
                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="exportTotalCountMerchants()">
                            Export
                          </button>
                        </td>
                      </tr>
                      <tr>
                        <td>New Merchants*</td>
                        <td id="tb_new_merchants_january">0</td>
                        <td id="tb_new_merchants_february">0</td>
                        <td id="tb_new_merchants_march">0</td>
                        <td id="tb_new_merchants_april">0</td>
                        <td id="tb_new_merchants_may">0</td>
                        <td id="tb_new_merchants_june">0</td>
                        <td id="tb_new_merchants_july">0</td>
                        <td id="tb_new_merchants_august">0</td>
                        <td id="tb_new_merchants_september">0</td>
                        <td id="tb_new_merchants_october">0</td>
                        <td id="tb_new_merchants_november">0</td>
                        <td id="tb_new_merchants_december">0</td>
                        <td id="total_new_merchants_per_year">0</td>
                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="exportTotalCountMerchants()">
                            Export
                          </button>
                        </td>
                      </tr>
                      <tr>
                        <td>Non-ADA</td>
                        <td id="tb_non-ada_january">0</td>
                        <td id="tb_non-ada_february">0</td>
                        <td id="tb_non-ada_march">0</td>
                        <td id="tb_non-ada_april">0</td>
                        <td id="tb_non-ada_may">0</td>
                        <td id="tb_non-ada_june">0</td>
                        <td id="tb_non-ada_july">0</td>
                        <td id="tb_non-ada_august">0</td>
                        <td id="tb_non-ada_september">0</td>
                        <td id="tb_non-ada_october">0</td>
                        <td id="tb_non-ada_november">0</td>
                        <td id="tb_non-ada_december">0</td>
                        <td id="total_non_ada_per_year">0</td>
                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="exportTotalCountMerchants()">
                            Export
                          </button>
                        </td>
                      </tr>
                      <tr>
                        <td>ADA</td>
                        <td id="tb_ada_january">0</td>
                        <td id="tb_ada_february">0</td>
                        <td id="tb_ada_march">0</td>
                        <td id="tb_ada_april">0</td>
                        <td id="tb_ada_may">0</td>
                        <td id="tb_ada_june">0</td>
                        <td id="tb_ada_july">0</td>
                        <td id="tb_ada_august">0</td>
                        <td id="tb_ada_september">0</td>
                        <td id="tb_ada_october">0</td>
                        <td id="tb_ada_november">0</td>
                        <td id="tb_ada_december">0</td>
                        <td id="total_ada_per_year">0</td>
                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="exportTotalCountMerchants()">
                            Export
                          </button>
                        </td>
                      </tr>
                      <tr class="fw-bold">
                        <td><a href="javascript:void(0)" onclick="scrollToNonRented()" class="text-primary ms-2">See
                            Others</a></td>
                        <td id="note_sum_january">0</td>
                        <td id="note_sum_february">0</td>
                        <td id="note_sum_march">0</td>
                        <td id="note_sum_april">0</td>
                        <td id="note_sum_may">0</td>
                        <td id="note_sum_june">0</td>
                        <td id="note_sum_july">0</td>
                        <td id="note_sum_august">0</td>
                        <td id="note_sum_september">0</td>
                        <td id="note_sum_october">0</td>
                        <td id="note_sum_november">0</td>
                        <td id="note_sum_december">0</td>
                        <td id="total_others_per_year">0</td>                        
                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="exportTotalCountMerchants()">
                            Export
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Total Amount of Billing Table -->
                <div class="table-responsive mb-4">
                  <h5 class="mb-3 fw-bold">Total Amount of Billing*</h5>
                  <table class="table table-bordered text-center align-middle">
                    <thead class="table-primary">
                      <tr>
                        <th></th>
                        <th>January</th>
                        <th>February</th>
                        <th>March</th>
                        <th>April</th>
                        <th>May</th>
                        <th>June</th>
                        <th>July</th>
                        <th>August</th>
                        <th>September</th>
                        <th>October</th>
                        <th>November</th>
                        <th>December</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="fw-bold">
                        <td>Total Bill Count</td>
                        <td id="tab_count_january">0</td>
                        <td id="tab_count_february">0</td>
                        <td id="tab_count_march">0</td>
                        <td id="tab_count_april">0</td>
                        <td id="tab_count_may">0</td>
                        <td id="tab_count_june">0</td>
                        <td id="tab_count_july">0</td>
                        <td id="tab_count_august">0</td>
                        <td id="tab_count_september">0</td>
                        <td id="tab_count_october">0</td>
                        <td id="tab_count_november">0</td>
                        <td id="tab_count_december">0</td>
                      </tr>
                      <tr class="fw-bold">
                        <td>Total Bill Amount</td>
                        <td id="tab_january">0</td>
                        <td id="tab_february">0</td>
                        <td id="tab_march">0</td>
                        <td id="tab_april">0</td>
                        <td id="tab_may">0</td>
                        <td id="tab_june">0</td>
                        <td id="tab_july">0</td>
                        <td id="tab_august">0</td>
                        <td id="tab_september">0</td>
                        <td id="tab_october">0</td>
                        <td id="tab_november">0</td>
                        <td id="tab_december">0</td>
                      </tr>
                      <tr>
                        <td>New Merchants*</td>
                        <td id="tab_new_merchants_january">0</td>
                        <td id="tab_new_merchants_february">0</td>
                        <td id="tab_new_merchants_march">0</td>
                        <td id="tab_new_merchants_april">0</td>
                        <td id="tab_new_merchants_may">0</td>
                        <td id="tab_new_merchants_june">0</td>
                        <td id="tab_new_merchants_july">0</td>
                        <td id="tab_new_merchants_august">0</td>
                        <td id="tab_new_merchants_september">0</td>
                        <td id="tab_new_merchants_october">0</td>
                        <td id="tab_new_merchants_november">0</td>
                        <td id="tab_new_merchants_december">0</td>
                      </tr>
                      <tr>
                        <td>Non-ADA</td>
                        <td id="tab_non-ada_january">0</td>
                        <td id="tab_non-ada_february">0</td>
                        <td id="tab_non-ada_march">0</td>
                        <td id="tab_non-ada_april">0</td>
                        <td id="tab_non-ada_may">0</td>
                        <td id="tab_non-ada_june">0</td>
                        <td id="tab_non-ada_july">0</td>
                        <td id="tab_non-ada_august">0</td>
                        <td id="tab_non-ada_september">0</td>
                        <td id="tab_non-ada_october">0</td>
                        <td id="tab_non-ada_november">0</td>
                        <td id="tab_non-ada_december">0</td>
                      </tr>
                      <tr>
                        <td>ADA</td>
                        <td id="tab_ada_january">0</td>
                        <td id="tab_ada_february">0</td>
                        <td id="tab_ada_march">0</td>
                        <td id="tab_ada_april">0</td>
                        <td id="tab_ada_may">0</td>
                        <td id="tab_ada_june">0</td>
                        <td id="tab_ada_july">0</td>
                        <td id="tab_ada_august">0</td>
                        <td id="tab_ada_september">0</td>
                        <td id="tab_ada_october">0</td>
                        <td id="tab_ada_november">0</td>
                        <td id="tab_ada_december">0</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Total Amount Collected Table -->
                <div class="table-responsive mb-4">
                  <h5 class="mb-3 fw-bold">Total Billing Amount Collected**</h5>
                  <table class="table table-bordered text-center align-middle">
                    <thead class="table-primary">
                      <tr>
                        <th></th>
                        <th>January</th>
                        <th>February</th>
                        <th>March</th>
                        <th>April</th>
                        <th>May</th>
                        <th>June</th>
                        <th>July</th>
                        <th>August</th>
                        <th>September</th>
                        <th>October</th>
                        <th>November</th>
                        <th>December</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="fw-bold">
                        <td>Total Amount</td>
                        <td id="tac_january">0</td>
                        <td id="tac_february">0</td>
                        <td id="tac_march">0</td>
                        <td id="tac_april">0</td>
                        <td id="tac_may">0</td>
                        <td id="tac_june">0</td>
                        <td id="tac_july">0</td>
                        <td id="tac_august">0</td>
                        <td id="tac_september">0</td>
                        <td id="tac_october">0</td>
                        <td id="tac_november">0</td>
                        <td id="tac_december">0</td>
                      </tr>
                      <tr>
                        <td>New Merchants*</td>
                        <td id="tac_new_merchants_january">0</td>
                        <td id="tac_new_merchants_february">0</td>
                        <td id="tac_new_merchants_march">0</td>
                        <td id="tac_new_merchants_april">0</td>
                        <td id="tac_new_merchants_may">0</td>
                        <td id="tac_new_merchants_june">0</td>
                        <td id="tac_new_merchants_july">0</td>
                        <td id="tac_new_merchants_august">0</td>
                        <td id="tac_new_merchants_september">0</td>
                        <td id="tac_new_merchants_october">0</td>
                        <td id="tac_new_merchants_november">0</td>
                        <td id="tac_new_merchants_december">0</td>
                      </tr>
                      <tr>
                        <td>Non-ADA</td>
                        <td id="tac_non-ada_january">0</td>
                        <td id="tac_non-ada_february">0</td>
                        <td id="tac_non-ada_march">0</td>
                        <td id="tac_non-ada_april">0</td>
                        <td id="tac_non-ada_may">0</td>
                        <td id="tac_non-ada_june">0</td>
                        <td id="tac_non-ada_july">0</td>
                        <td id="tac_non-ada_august">0</td>
                        <td id="tac_non-ada_september">0</td>
                        <td id="tac_non-ada_october">0</td>
                        <td id="tac_non-ada_november">0</td>
                        <td id="tac_non-ada_december">0</td>
                      </tr>
                      <tr>
                        <td>ADA</td>
                        <td id="tac_ada_january">0</td>
                        <td id="tac_ada_february">0</td>
                        <td id="tac_ada_march">0</td>
                        <td id="tac_ada_april">0</td>
                        <td id="tac_ada_may">0</td>
                        <td id="tac_ada_june">0</td>
                        <td id="tac_ada_july">0</td>
                        <td id="tac_ada_august">0</td>
                        <td id="tac_ada_september">0</td>
                        <td id="tac_ada_october">0</td>
                        <td id="tac_ada_november">0</td>
                        <td id="tac_ada_december">0</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Summary Table -->
                <div class="table-responsive">
                  <h5 class="mb-3 fw-bold">Summary</h5>
                  <table class="table table-bordered text-center align-middle">
                    <thead class="table-primary">
                      <tr>
                        <th></th>
                        <th>January</th>
                        <th>February</th>
                        <th>March</th>
                        <th>April</th>
                        <th>May</th>
                        <th>June</th>
                        <th>July</th>
                        <th>August</th>
                        <th>September</th>
                        <th>October</th>
                        <th>November</th>
                        <th>December</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="table-secondary fw-bold">
                        <td>Total Billing Amount</td>
                        <td id="tba_january">0</td>
                        <td id="tba_february">0</td>
                        <td id="tba_march">0</td>
                        <td id="tba_april">0</td>
                        <td id="tba_may">0</td>
                        <td id="tba_june">0</td>
                        <td id="tba_july">0</td>
                        <td id="tba_august">0</td>
                        <td id="tba_september">0</td>
                        <td id="tba_october">0</td>
                        <td id="tba_november">0</td>
                        <td id="tba_december">0</td>
                      </tr>
                      <tr class="table-secondary fw-bold">
                        <td>Total Collection Amount</td>
                        <td id="tca_january">0</td>
                        <td id="tca_february">0</td>
                        <td id="tca_march">0</td>
                        <td id="tca_april">0</td>
                        <td id="tca_may">0</td>
                        <td id="tca_june">0</td>
                        <td id="tca_july">0</td>
                        <td id="tca_august">0</td>
                        <td id="tca_september">0</td>
                        <td id="tca_october">0</td>
                        <td id="tca_november">0</td>
                        <td id="tca_december">0</td>
                      </tr>
                      <tr class="table-secondary fw-bold text-danger">
                        <td>Monthly Account Receivables</td>
                        <td id="ar_january">0</td>
                        <td id="ar_february">0</td>
                        <td id="ar_march">0</td>
                        <td id="ar_april">0</td>
                        <td id="ar_may">0</td>
                        <td id="ar_june">0</td>
                        <td id="ar_july">0</td>
                        <td id="ar_august">0</td>
                        <td id="ar_september">0</td>
                        <td id="ar_october">0</td>
                        <td id="ar_november">0</td>
                        <td id="ar_december">0</td>
                      </tr>
                      <tr class="table-secondary fw-bold text-danger">
                        <td>Total Account Receivables</td>
                        <td id="tar_january">0</td>
                        <td id="tar_february">0</td>
                        <td id="tar_march">0</td>
                        <td id="tar_april">0</td>
                        <td id="tar_may">0</td>
                        <td id="tar_june">0</td>
                        <td id="tar_july">0</td>
                        <td id="tar_august">0</td>
                        <td id="tar_september">0</td>
                        <td id="tar_october">0</td>
                        <td id="tar_november">0</td>
                        <td id="tar_december">0</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Non-Rented Collection Section -->
            <div class="card mt-3" id="nonRentedCollection">
              <div class="card-body">
                <h5 class="fw-bold">Non-Rented Count & Collection</h5>
                <div class="table-responsive">
                  <table class="table table-bordered text-center align-middle" id="billingNotesTable">
                    <thead class="table-primary">
                      <tr>
                        <th></th>
                        <th>January</th>
                        <th>February</th>
                        <th>March</th>
                        <th>April</th>
                        <th>May</th>
                        <th>June</th>
                        <th>July</th>
                        <th>August</th>
                        <th>September</th>
                        <th>October</th>
                        <th>November</th>
                        <th>December</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Waived Billing Count</td>
                        <td id="note1_count_january">0</td>
                        <td id="note1_count_february">0</td>
                        <td id="note1_count_march">0</td>
                        <td id="note1_count_april">0</td>
                        <td id="note1_count_may">0</td>
                        <td id="note1_count_june">0</td>
                        <td id="note1_count_july">0</td>
                        <td id="note1_count_august">0</td>
                        <td id="note1_count_september">0</td>
                        <td id="note1_count_october">0</td>
                        <td id="note1_count_november">0</td>
                        <td id="note1_count_december">0</td>
                      </tr>
                      <!-- <tr>
                        <td>Waived Billing Amount</td>
                        <td id="note1_amount_january">0</td>
                        <td id="note1_amount_february">0</td>
                        <td id="note1_amount_march">0</td>
                        <td id="note1_amount_april">0</td>
                        <td id="note1_amount_may">0</td>
                        <td id="note1_amount_june">0</td>
                        <td id="note1_amount_july">0</td>
                        <td id="note1_amount_august">0</td>
                        <td id="note1_amount_september">0</td>
                        <td id="note1_amount_october">0</td>
                        <td id="note1_amount_november">0</td>
                        <td id="note1_amount_december">0</td>
                      </tr> -->
                      <tr class="table-secondary">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>Outright Count</td>
                        <td id="note2_count_january">0</td>
                        <td id="note2_count_february">0</td>
                        <td id="note2_count_march">0</td>
                        <td id="note2_count_april">0</td>
                        <td id="note2_count_may">0</td>
                        <td id="note2_count_june">0</td>
                        <td id="note2_count_july">0</td>
                        <td id="note2_count_august">0</td>
                        <td id="note2_count_september">0</td>
                        <td id="note2_count_october">0</td>
                        <td id="note2_count_november">0</td>
                        <td id="note2_count_december">0</td>
                      </tr>
                      <tr>
                        <td>Outright Amount</td>
                        <td id="note2_amount_january">0</td>
                        <td id="note2_amount_february">0</td>
                        <td id="note2_amount_march">0</td>
                        <td id="note2_amount_april">0</td>
                        <td id="note2_amount_may">0</td>
                        <td id="note2_amount_june">0</td>
                        <td id="note2_amount_july">0</td>
                        <td id="note2_amount_august">0</td>
                        <td id="note2_amount_september">0</td>
                        <td id="note2_amount_october">0</td>
                        <td id="note2_amount_november">0</td>
                        <td id="note2_amount_december">0</td>
                      </tr>
                      <tr class="table-secondary">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>QR Standee Count</td>
                        <td id="note3_count_january">0</td>
                        <td id="note3_count_february">0</td>
                        <td id="note3_count_march">0</td>
                        <td id="note3_count_april">0</td>
                        <td id="note3_count_may">0</td>
                        <td id="note3_count_june">0</td>
                        <td id="note3_count_july">0</td>
                        <td id="note3_count_august">0</td>
                        <td id="note3_count_september">0</td>
                        <td id="note3_count_october">0</td>
                        <td id="note3_count_november">0</td>
                        <td id="note3_count_december">0</td>
                      </tr>
                      <tr>
                        <td>QR Standee Amount</td>
                        <td id="note3_amount_january">0</td>
                        <td id="note3_amount_february">0</td>
                        <td id="note3_amount_march">0</td>
                        <td id="note3_amount_april">0</td>
                        <td id="note3_amount_may">0</td>
                        <td id="note3_amount_june">0</td>
                        <td id="note3_amount_july">0</td>
                        <td id="note3_amount_august">0</td>
                        <td id="note3_amount_september">0</td>
                        <td id="note3_amount_october">0</td>
                        <td id="note3_amount_november">0</td>
                        <td id="note3_amount_december">0</td>
                      </tr>
                      <tr class="fw-bold table-secondary text-danger">
                        <td>Total Amount Collected</td>
                        <td id="notes_amount_january">0</td>
                        <td id="notes_amount_february">0</td>
                        <td id="notes_amount_march">0</td>
                        <td id="notes_amount_april">0</td>
                        <td id="notes_amount_may">0</td>
                        <td id="notes_amount_june">0</td>
                        <td id="notes_amount_july">0</td>
                        <td id="notes_amount_august">0</td>
                        <td id="notes_amount_september">0</td>
                        <td id="notes_amount_october">0</td>
                        <td id="notes_amount_november">0</td>
                        <td id="notes_amount_december">0</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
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
  <!-- Core JS Files -->
  <script src="assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>

  <!-- jQuery Scrollbar -->
  <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

  <!-- Chart JS -->
  <script src="assets/js/plugin/chart.js/chart.min.js"></script>

  <!-- jQuery Sparkline -->
  <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

  <!-- Chart Circle -->
  <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

  <!-- Datatables -->
  <script src="assets/js/plugin/datatables/datatables.min.js"></script>

  <!-- Bootstrap Notify -->
  <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

  <!-- jQuery Vector Maps -->
  <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
  <script src="assets/js/plugin/jsvectormap/world.js"></script>

  <!-- Sweet Alert -->
  <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

  <!-- Kaiadmin JS -->
  <script src="assets/js/kaiadmin.min.js"></script>

  <!-- Kaiadmin DEMO methods, don't include it in your project! -->
  <script src="assets/js/demo.js"></script>
  <script>
    // Global variable for the chart
    let myBarChart;

    // Function to format currency
    function formatCurrency(amount) {
      return amount.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }

    // Function to scroll to Non-Rented Collection section
    function scrollToNonRented() {
      const nonRentedSection = document.getElementById('nonRentedCollection');
      if (nonRentedSection) {
        nonRentedSection.scrollIntoView({ behavior: 'smooth' });
      }
    }

    // Function to update or create the bar chart
    function updateBarChart(salesData, receiptsData, selectedYear) {
      const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
      const monthYearLabels = months.map(month => `${month} ${selectedYear}`);

      const barChartCtx = document.getElementById("barChart").getContext("2d");

      // If chart already exists → just update data & title
      if (myBarChart) {
        myBarChart.data.labels = monthYearLabels;
        myBarChart.data.datasets[0].data = salesData;
        myBarChart.data.datasets[1].data = receiptsData;

        // Update title
        myBarChart.options.plugins.title.text = `Monthly Financial Report - ${selectedYear}`;

        myBarChart.update();
      }
      // First time → create chart
      else {
        myBarChart = new Chart(barChartCtx, {
          type: "bar",
          data: {
            labels: monthYearLabels,
            datasets: [
              {
                label: "Sales",
                backgroundColor: "rgb(23, 125, 255)",
                borderColor: "rgb(23, 125, 255)",
                data: salesData,
              },
              {
                label: "Receipts",
                backgroundColor: "rgb(0, 200, 83)",
                borderColor: "rgb(0, 200, 83)",
                data: receiptsData,
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              title: {
                display: true,
                text: `Monthly Financial Report - ${selectedYear}`,
                font: { size: 18 }
              }
            },
            scales: {
              y: { beginAtZero: true },
              x: {
                stacked: false,
                barPercentage: 0.6,
                categoryPercentage: 0.5,
                ticks: { autoSkip: false }
              }
            }
          }
        });
      }
    }

    // Main function to fetch and update dashboard data
    /*
    function updateDashboardData() {
      const selectedMonth = $('#filterMonth').val();
      const selectedYear = $('#filterYear').val();

      $.ajax({
        url: '/msp/DB/fetch_data/get_finance_collection_data.php',
        type: 'GET',
        data: {
          month: selectedMonth,
          year: selectedYear
        },
        dataType: 'json',
        success: function (data) {
          // Update card values
          $('#totalReceivables').text(formatCurrency(data.totalReceivables));
          $('#currentAmount').text(formatCurrency(data.currentAmount));
          $('#overdue15_30DaysAmount').text(formatCurrency(data.overdue15_30DaysAmount));
          $('#overdue31_60DaysAmount').text(formatCurrency(data.overdue31_60DaysAmount));
          $('#overdue61_90DaysAmount').text(formatCurrency(data.overdue61_90DaysAmount));
          $('#overdueAbove90DaysAmount').text(formatCurrency(data.overdueAbove90DaysAmount));

          $('#totalSales').text(formatCurrency(data.totalSales));
          $('#totalSales1').text(formatCurrency(data.totalSales1));
          $('#totalReceipts').text(formatCurrency(data.totalReceipts));
          $('#totalReceipts1').text(formatCurrency(data.totalReceipts1));
          $('#totalExpenses').text(formatCurrency(data.totalExpenses));

          // Update the chart with new year and data
          updateBarChart(
            data.barChartData?.sales || Array(12).fill(0),
            data.barChartData?.receipts || Array(12).fill(0),
            selectedYear
          );
        },
        error: function (xhr, status, error) {
          console.error("Error fetching dashboard data:", error);
        }
      });
    }
    */

    // Main function to fetch and update dashboard data
    function updateDashboardData() {
      const selectedMonth = $('#filterMonth').val();
      const selectedYear = $('#filterYear').val();

      $.ajax({
        url: '/msp/DB/fetch_data/get_finance_collection_data.php',
        type: 'GET',
        data: {
          month: selectedMonth,
          year: selectedYear
        },
        dataType: 'json',
        success: function (data) {
          // Update card values
          $('#totalReceivables').text(formatCurrency(data.totalReceivables));
          $('#currentAmount').text(formatCurrency(data.currentAmount));
          $('#overdue15_30DaysAmount').text(formatCurrency(data.overdue15_30DaysAmount));
          $('#overdue31_60DaysAmount').text(formatCurrency(data.overdue31_60DaysAmount));
          $('#overdue61_90DaysAmount').text(formatCurrency(data.overdue61_90DaysAmount));
          $('#overdueAbove90DaysAmount').text(formatCurrency(data.overdueAbove90DaysAmount));

          $('#totalSales').text(formatCurrency(data.totalSales));
          $('#totalSales1').text(formatCurrency(data.totalSales1));
          $('#totalReceipts').text(formatCurrency(data.totalReceipts));
          $('#totalReceipts1').text(formatCurrency(data.totalReceipts1));
          $('#totalExpenses').text(formatCurrency(data.totalExpenses));

          // Update the chart with new year and data
          updateBarChart(
            data.barChartData?.sales || Array(12).fill(0),
            data.barChartData?.receipts || Array(12).fill(0),
            selectedYear
          );
        },
        error: function (xhr, status, error) {
          console.error("Error fetching dashboard data:", error);
        }
      });
    }

    // Function to fetch and update Billing Collection Summary
    const monthNames = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];

    function updateBillingSummary(year) {
      $.ajax({
        url: '/msp/DB/fetch_data/get_billing_collection_summary.php',
        type: 'GET',
        data: { year: year },
        dataType: 'json',
        success: function (data) {

          // Debug: log the entire response
          console.log('AJAX response:', data);
          
          // Update Non-Rented Collection table
          for (let m = 1; m <= 12; m++) {
            const n = data.notes[m];
            const monthKey = monthNames[m - 1];

            // Update individual note COUNTS (Waived Billing, Outright, QR Standee)
            $('#note1_count_' + monthKey).text(n.note1_count || 0);
            $('#note2_count_' + monthKey).text(n.note2_count || 0);
            $('#note3_count_' + monthKey).text(n.note3_count || 0);
            $('#note_sum_' + monthKey).text(n.sum_of_notes || 0);

            // Update individual note AMOUNTS (Waived Billing, Outright, QR Standee)
            $('#note1_amount_' + monthKey).text(formatCurrency(n.note1_amount || 0));
            $('#note2_amount_' + monthKey).text(formatCurrency(n.note2_amount || 0));
            $('#note3_amount_' + monthKey).text(formatCurrency(n.note3_amount || 0));

            // Update Total Amount Collected row
            $('#notes_amount_' + monthKey).text(formatCurrency(n.total_non_rented_collected || 0));
          }

          // Update other tables (unchanged from original)
          for (let m = 1; m <= 12; m++) {
            const mo = data.summary[m];
            const monthKey = monthNames[m - 1];
            $('#tb_total_' + monthKey).text(mo.installed_merchants);
            $('#tb_' + monthKey).text(mo.past_merchants);
            $('#tb_new_merchants_' + monthKey).text(mo.new_merchants);
            $('#tb_non-ada_' + monthKey).text(mo.non_ada);
            $('#tb_ada_' + monthKey).text(mo.ada);
          }

          for (let m = 1; m <= 12; m++) {
            const mo = data.summary[m];
            const monthKey = monthNames[m - 1];
            $('#tab_count_' + monthKey).text(mo.total_billing_count);
            $('#tab_' + monthKey).text(formatCurrency(mo.total_billing_amount));
            $('#tab_new_merchants_' + monthKey).text(formatCurrency(mo.new_merchants_billing_amount));
            $('#tab_non-ada_' + monthKey).text(formatCurrency(mo.non_ada_billing_amount));
            $('#tab_ada_' + monthKey).text(formatCurrency(mo.ada_billing_amount));
          }

          for (let m = 1; m <= 12; m++) {
            const mo = data.summary[m];
            const monthKey = monthNames[m - 1];
            $('#tac_' + monthKey).text(formatCurrency(mo.total_collected_amount));
            $('#tac_new_merchants_' + monthKey).text(formatCurrency(mo.new_merchants_collected_amount));
            $('#tac_non-ada_' + monthKey).text(formatCurrency(mo.non_ada_collected_amount));
            $('#tac_ada_' + monthKey).text(formatCurrency(mo.ada_collected_amount));
          }

          for (let m = 1; m <= 12; m++) {
            const mo = data.summary[m];
            const monthKey = monthNames[m - 1];
            $('#tba_' + monthKey).text(formatCurrency(mo.total_billing_amount));
            $('#tca_' + monthKey).text(formatCurrency(mo.total_collected_amount));
            $('#ar_' + monthKey).text(formatCurrency(mo.monthly_ar));
            $('#tar_' + monthKey).text(formatCurrency(mo.total_ar));
          }

          // Update # of Merchant column for notes (total across year)
          for (let t = 1; t <= 3; t++) { // Adjusted to 3 since HTML has only note1, note2, note3
            $('#note' + t + '_merchants').text(data.note_merchants[t]);
          }

          // -------------------------          
          //console.log(JSON.stringify(data.summary[1], null, 2));

            if (data.summary[year]) {

            let backend = data.summary[year];
            const computed = computeYearTotals(data.summary);

            // check mismatch for ALL fields
            const isMismatch =
                backend.total_installed_merchants_per_year !== computed.total_installed_merchants_per_year ||
                backend.total_past_merchants_per_year !== computed.total_past_merchants_per_year ||
                backend.total_new_merchants_per_year !== computed.total_new_merchants_per_year ||
                backend.total_non_ada_per_year !== computed.total_non_ada_per_year ||
                backend.total_ada_per_year !== computed.total_ada_per_year;

            const summary = isMismatch ? computed : backend;

            if (isMismatch) {
                console.warn("Mismatch detected. Using computed totals.", {
                    backend,
                    computed
                });
            }

            // update UI including Others
            $('#total_installed_merchants_per_year').text(summary.total_installed_merchants_per_year ?? 0);
            $('#total_past_merchants_per_year').text(summary.total_past_merchants_per_year ?? 0);
            $('#total_new_merchants_per_year').text(summary.total_new_merchants_per_year ?? 0);
            $('#total_non_ada_per_year').text(summary.total_non_ada_per_year ?? 0);
            $('#total_ada_per_year').text(summary.total_ada_per_year ?? 0);
            $('#total_others_per_year').text(summary.total_others_per_year ?? 0);

            } else {

            // 🔥 fallback if no yearly data at all
            const summary = computeYearTotals(data.summary);

            $('#total_installed_merchants_per_year').text(summary.total_installed_merchants_per_year ?? 0);
            $('#total_past_merchants_per_year').text(summary.total_past_merchants_per_year ?? 0);
            $('#total_new_merchants_per_year').text(summary.total_new_merchants_per_year ?? 0);
            $('#total_non_ada_per_year').text(summary.total_non_ada_per_year ?? 0);
            $('#total_ada_per_year').text(summary.total_ada_per_year ?? 0);
            $('#total_others_per_year').text(summary.total_others_per_year ?? 0);
            }
            
            // -------------------------

          /*
          if (data.summary[year]) {
            $('#total_installed_merchants_per_year').text(data.summary[year].total_installed_merchants_per_year || 0);
            $('#total_past_merchants_per_year').text(data.summary[year].total_past_merchants_per_year || 0);
            $('#total_new_merchants_per_year').text(data.summary[year].total_new_merchants_per_year || 0);
            $('#total_non_ada_per_year').text(data.summary[year]['total_non_ada_per_year'] || 0);
            $('#total_ada_per_year').text(data.summary[year].total_ada_per_year || 0);
          } else {
            $('#total_installed_merchants_per_year').text(0);
            $('#total_past_merchants_per_year').text(0);
            $('#total_new_merchants_per_year').text(0);
            $('#total_non_ada_per_year').text(0);
            $('#total_ada_per_year').text(0);
          }
          */
        },
        error: function (xhr, status, error) {
          console.error('Error fetching billing summary data:', error);
        }
      });
    }

    $(document).ready(function () {
      const currentYear = new Date().getFullYear();
      const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
      ];
      const monthYearLabels = months.map(month => `${month} ${currentYear}`);

      const barChart = document.getElementById("barChart").getContext("2d");

      myBarChart = new Chart(barChart, {
        type: "bar",
        data: {
          labels: monthYearLabels,
          datasets: [{
            label: "Sales",
            backgroundColor: "rgb(23, 125, 255)",
            borderColor: "rgb(23, 125, 255)",
            data: Array(12).fill(0),
          },
          {
            label: "Receipts",
            backgroundColor: "rgb(0, 200, 83)",
            borderColor: "rgb(0, 200, 83)",
            data: Array(12).fill(0),
          }
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            title: {
              display: true,
              text: `Monthly Financial Report - ${currentYear}`,
              font: {
                size: 18
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true
            },
            x: {
              stacked: false,
              barPercentage: 0.6,
              categoryPercentage: 0.5,
              ticks: {
                autoSkip: false
              }
            }
          }
        },
      });

      // Load initial dashboard and billing summary data
      updateDashboardData();
      updateBillingSummary($('#summaryFilterYear').val());

      // Refresh dashboard data every 5 seconds
      setInterval(updateDashboardData, 5000);

      // Reload on filter change
      $('#filterMonth, #filterYear').on('change', function () {
        updateDashboardData();
      });

      // Reload billing summary on summary year filter change
      $('#summaryFilterYear').on('change', function () {
        updateBillingSummary($(this).val());
      });

      $('#exportButton').on('click', function () {
        const selectedMonth = $('#exportMonth').val();
        const selectedYear = $('#exportYear').val();

        // Create a hidden form to submit the export request
        const form = document.createElement('form');
        form.method = 'GET';
        form.action = '/msp/DB/fetch_data/generate_report_billing.php';
        form.target = '_blank'; // Open in new tab

        // Add month parameter
        const monthInput = document.createElement('input');
        monthInput.type = 'hidden';
        monthInput.name = 'month';
        monthInput.value = selectedMonth;
        form.appendChild(monthInput);

        // Add year parameter
        const yearInput = document.createElement('input');
        yearInput.type = 'hidden';
        yearInput.name = 'year';
        yearInput.value = selectedYear;
        form.appendChild(yearInput);

        // Add timestamp to prevent caching
        const timestampInput = document.createElement('input');
        timestampInput.type = 'hidden';
        timestampInput.name = 't';
        timestampInput.value = Date.now();
        form.appendChild(timestampInput);

        // Submit the form
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
      });

      // Cross-tab logout detection
      window.addEventListener("storage", function (event) {
        if (event.key === "logged_out") {
          alert("You have been logged out from another tab.");
          window.location.href = "/msp/Login/Login/dist/pages/login-v1.php";
        }
      });
    });
  </script>

  <script>

    function exportTotalCountMerchants() {
        alert("Export functionality is under maintenance.");
    }

    
    function computeYearTotals(summary) {
    let total = {
        total_installed_merchants_per_year: 0,
        total_past_merchants_per_year: 0,
        total_new_merchants_per_year: 0,
        total_non_ada_per_year: 0,
        total_ada_per_year: 0,
        total_others_per_year: 0
    };

    for (let i = 1; i <= 12; i++) {
        const m = summary[i];
        if (!m) continue;

        total.total_installed_merchants_per_year += m.installed_merchants || 0;
        total.total_past_merchants_per_year += m.past_merchants || 0;
        total.total_new_merchants_per_year += m.new_merchants || 0;

        // correct fields for counts
        total.total_non_ada_per_year += m.non_ada || 0;
        total.total_ada_per_year += m.ada || 0;

        // compute Others from billing
        const others =
            (m.total_billing_count || 0) -
            ((m.non_ada_merchants_bill || 0) + (m.ada_merchants_bill || 0));
        total.total_others_per_year += others;

        total.total_others_per_year = 0;
    }

    return total;
}

</script>

</body>

</html>