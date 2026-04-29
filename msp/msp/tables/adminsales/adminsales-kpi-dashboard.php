<?php require '../../../../DB/roleaccess/adminsales_access.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Merchant Table</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="../../assets/img/castles_logo1.png" type="image/x-icon" />

  <!-- Fonts and icons -->
  <script src="../../assets/js/plugin/webfont/webfont.min.js"></script>
  <script src="/msp/scripts/apiController.js"></script>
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
      active: function () {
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

  <style>
    .kpi-card {
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
      margin-bottom: 20px;
    }

    .kpi-card:hover {
      transform: translateY(-5px);
    }

    .kpi-header {
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      padding: 15px;
      color: black;
      font-weight: bold;
    }

    .kpi-body {
      padding: 20px;
      background: white;
      border-bottom-left-radius: 10px;
      border-bottom-right-radius: 10px;
    }

    .value-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .kpi-value {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 0;
    }

    .target-container {
      text-align: right;
    }

    .target-container small {
      display: block;
      font-size: 12px;
      color: #6c757d;
    }

    .target-container .target-value {
      font-size: 24px;
      font-weight: bold;
      margin-top: 4px;
    }

    .card-incomplete .kpi-header {
      background-color: #ffc107;
    }

    .card-onboarded .kpi-header {
      background-color: #c44dff;
    }

    .card-completed .kpi-header {
      background-color: #17a2b8;
    }

    .card-approved .kpi-header {
      background-color: #28a745;
    }

    .card-declined .kpi-header {
      background-color: #dc3545;
    }

    .employee-card {
      margin-bottom: 30px;
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      overflow: hidden;
    }

    .employee-header {
      background-color: #343a40;
      color: white;
      padding: 15px;
      font-weight: bold;
      font-size: 18px;
    }

    .month-selector {
      margin-bottom: 20px;
      background: white;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .loading-spinner {
      display: none;
      text-align: center;
      padding: 20px;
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
          <a href="../../adminsalesdashboard.php" class="logo">
            <img src="../../assets/img/castles_logo1.png" alt="navbar brand" class="navbar-brand" height="120" />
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
              <a href="adminsales-kpi-dashboard.php">
                <i class="fas fa-users"></i>
                <p>Sales KPI</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="adminsales-merchant-table.php">
                <i class="fas fa-table"></i>
                <p>Merchant Status Table</p>
              </a>
            </li>
            <!--
            <li class="nav-item">
              <a href="documentgenerator.php">
                <i class="fas fa-pen-square"></i>
                <p>Document Generator</p>
              </a>
            </li>
            -->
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
              <img src="../../assets/img/castles_logo1.png" alt="navbar brand" class="navbar-brand" height="120" />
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
                    <img src="../../assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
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
        <div class="page-inner">
          <div class="page-header">
            <h4 class="page-title">Merchant KPI Dashboard</h4>
            <div class="ml-md-auto">
              <ul class="breadcrumbs">
                <li class="nav-home">
                  <a href="../../adminsalesdashboard.php">
                    <i class="flaticon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                  <a href="#">KPIs</a>
                </li>
              </ul>
            </div>
          </div>

          <!-- Month Selector -->
          <div class="row month-selector">
            <div class="col-md-12">
              <div class="form-group row">
                <label for="month" class="col-sm-2 col-form-label">Select Month:</label>
                <div class="col-sm-4">
                  <select class="form-control" id="month">
                    <?php
                    $months = [
                      1 => 'January',
                      2 => 'February',
                      3 => 'March',
                      4 => 'April',
                      5 => 'May',
                      6 => 'June',
                      7 => 'July',
                      8 => 'August',
                      9 => 'September',
                      10 => 'October',
                      11 => 'November',
                      12 => 'December'
                    ];
                    $currentMonth = date('n');
                    foreach ($months as $num => $name) {
                      $selected = ($num == $currentMonth) ? 'selected' : '';
                      echo "<option value=\"$num\" $selected>$name</option>";
                    }
                    ?>
                  </select>
                </div>
                <div class="col-sm-4">
                  <select class="form-control" id="year">
                    <?php
                    $currentYear = date('Y');
                    for ($y = $currentYear - 2; $y <= $currentYear + 2; $y++) {
                      $selected = ($y == $currentYear) ? 'selected' : '';
                      echo "<option value=\"$y\" $selected>$y</option>";
                    }
                    ?>
                  </select>
                </div>

                <!-- MSO -->
                <div class="col-auto d-flex align-items-center" style="min-width: 220px;">
                  <label for="mso-list" class="mb-0 mr-2">MSO:</label>
                  <select class="form-control w-100" id="select-mso">
                    <option value="">Loading...</option>
                  </select>
                </div>

              </div>
            </div>
          </div>

          <!-- Loading Spinner -->
          <div id="loading-spinner" class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Loading...</span>
            </div>
            <p>Loading KPI data...</p>
          </div>

          <!-- KPI Cards Container -->
          <div id="kpi-container"></div>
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

  <script>
    $(document).ready(function () {
      // Load initial data
      loadKpiData();

      // Automatically load data when month or year changes
      $('#month, #year, #select-mso').change(function () {
        loadKpiData();
      });

      function loadKpiData() {
        const month = $('#month').val();
        const year = $('#year').val();
        const mso = $('#select-mso').val();

        console.log("--loadKpiData--");
        console.log("month=", month);
        console.log("year=", year);
        console.log("mso=", mso);

        // Show loading spinner
        $('#loading-spinner').show();
        $('#kpi-container').empty();

        // Fetch data from server
        $.ajax({
          url: 'kpi-process.php',
          type: 'GET',
          dataType: 'json',
          data: {
            month: month,
            year: year,
            'select-mso': mso
          },
          success: function (response) {
            $('#loading-spinner').hide();

            // --- DUMP DEBUG INFO ---
            if (response.debug) {
                console.log("--DEBUG INFO--");
                console.log("SQL:", response.debug.sql);
                console.log("Bind types:", response.debug.types);
                console.log("Params:", response.debug.params);
            }

            if (response.success) {
              if (response.data.length > 0) {
                renderKpiCards(response.data, response.month, response.year);
              } else {
                $('#kpi-container').html(
                  '<div class="col-md-12">' +
                  '<div class="alert alert-warning">No KPI data found for selected period.</div>' +
                  '</div>'
                );
              }
            } else {
              showError(response.message || 'Unknown error occurred');
            }
          },
          error: function (xhr, status, error) {
            $('#loading-spinner').hide();
            showError('Server error: ' + error);
          }
        });
      }

      async function renderKpiCards(data, month, year) {
          let html = '';
          const monthNames = ["January", "February", "March", "April", "May", "June",
                              "July", "August", "September", "October", "November", "December"];

          const statusCards = [
              { type: 'incomplete', label: 'INCOMPLETE/COMPLIANCE/RETURNED', color: 'warning' },
              { type: 'onboarded', label: 'ONBOARDED', color: 'info' },
              { type: 'completed', label: 'COMPLETED DOCS', color: 'secondary' },
              { type: 'approved', label: 'APPROVED', color: 'primary' },
              { type: 'active', label: 'ACTIVE - INSTALLED', color: 'success' },
              { type: 'declined', label: 'DECLINED', color: 'danger' }
          ];

          // --- KPI SUMMARY ---
          let detail_info = {};
          try {
              const response = await handleViewAdvanceDetail("View", "KPI Summary", `${month}|${year}`);
              console.log("FULL RESPONSE:", response);

              detail_info = response?.[0] || {}; // ✅ safe extraction
              console.log("detail_info =", detail_info);

              html += `<div class="col-md-12 employee-card mb-3">
                <div class="employee-header text-white p-3" style="background-color: #000;">
                    SUMMARY (${monthNames[month-1]} ${year})
                </div>
                <div class="row p-3">`;

              statusCards.forEach(function(card) {
                  html += `<div class="col">
                              <div class="kpi-card card-${card.type}">
                                  <div class="kpi-header" style="background-color: #000; color: #fff;">
                                      ${card.label}
                                  </div>
                                  <div class="kpi-body">
                                      <div class="value-container">
                                          <div class="kpi-value">${detail_info[card.type] ?? 0}</div>
                                      </div>
                                  </div>
                              </div>
                          </div>`;
              });

              html += `</div></div>`;

                  } catch (error) {
                      console.error("Error loading KPI Summary:", error);
                  }

          // --- PER EMPLOYEE CARDS (optional) ---
          data.forEach(function(employeeData) {
              const employee = employeeData.employee;
              const counts = employeeData.counts;

              html += `<div class="col-md-12 employee-card mb-4">
                          <div class="employee-header">${employee}</div>
                          <div class="row p-3">`;

              statusCards.forEach(function(card) {
                  let additionalContent = '';
                  if (card.type === '') {
                      additionalContent = `<div class="target-container">
                                              <small>Target</small>
                                              <div class="target-value">50</div>
                                          </div>`;
                  }

                  html += `<div class="col">
                              <div class="kpi-card card-${card.type}">
                                  <div class="kpi-header bg-${card.color}">
                                      ${card.label}
                                  </div>
                                  <div class="kpi-body">
                                      <div class="value-container">
                                          <div class="kpi-value">${counts[card.type] ?? 0}</div>
                                          ${additionalContent}
                                      </div>
                                  </div>
                              </div>
                          </div>`;
              });

              html += `</div></div>`;
          });

          $('#kpi-container').html(html);
      }

      function calculatePercentage(counts, type) {
        const total = counts.incomplete + counts.completed + counts.approved + counts.declined;
        return total > 0 ? Math.round((counts[type] / total) * 100) : 0;
      }

      function getStatusDescription(type) {
        const descriptions = {
          'incomplete': 'Tasks not yet completed',
          'onboarded': 'Tasks onboarded by mso',
          'completed': 'Tasks completed but not reviewed',
          'approved': 'Tasks approved by supervisor',
          'declined': 'Tasks declined by supervisor'
        };
        return descriptions[type] || '';
      }

      function showError(message) {
        $('#kpi-container').html(
          '<div class="col-md-12">' +
          '<div class="alert alert-danger">' + message + '</div>' +
          '</div>'
        );
      }
    });

    window.addEventListener("storage", function (event) {
      if (event.key === "logged_out") {
        // Logout detected from another tab
        alert("You have been logged out from another tab.");
        window.location.href = "/msp/Login/Login/dist/pages/login-v1.php";
      }
    });

    // Call MSO list population
    document.addEventListener("DOMContentLoaded", function() {
        populateMSOList();
    });

  </script>
  
  <script>
      // Populate dropdowns
      async function populateMSOList() {
        console.log('--populateMSOList--');

        const select = document.getElementById('select-mso');

        try {
            const response = await handleViewAdvanceDetail("View", "MSO List", "");

            select.innerHTML = '<option value="">-- Select --</option>';

            response.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.fullname;     
                opt.textContent = item.fullname; 
                select.appendChild(opt);
            });

        } catch (error) {
            console.error("Error loading MSO list:", error);
            select.innerHTML = '<option value="">Failed to load</option>';
        }
    }
  </script>

</body>

</html>