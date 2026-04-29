<?php require '../../../../DB/roleaccess/adminaccess.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Merchant Table</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="../../assets/img/castles_logo1.png" type="image/x-icon" />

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
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <style>
    .container-zoom {
        transform: scale(80%);
        transform-origin: top left;
        transform-origin: bottom left;
        width: 125%;
        /* height: 20%; */
        height: 35vh;
    }
    /* Make the table header sticky */
    #merchantTable thead th {
      position: sticky;
      top: 0;
      background-color: #212529;
      /* Matches Bootstrap's .table-dark */
      color: white;
      z-index: 10;
      /* Keep it above table body rows */
    }
    /* Table cells */
    #merchantTable td {
      /* font-size: 1.3rem; */
      /* Larger font for table content */
    }
    /* Optional: Make the filter select stay visible */
    #statusFilter {
      background-color: white;
      position: sticky;
      top: 0;
      z-index: 11;
      height: 30px;        /* increase height */
      min-width: 200px;    /* increase width */
      padding: 5px 10px;   /* better spacing */
      font-size: 14px;     /* optional: bigger text */
    }
    /* Optional: fix the table height for scroll */
    .table-responsive {
      max-height: 1225px;
      /* Adjust as needed */
      overflow-y: auto;
    }
  </style>

  <!-- CSS Files -->
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../../assets/css/plugins.min.css" />
  <link rel="stylesheet" href="../../assets/css/kaiadmin.min.css" />
  <link rel="stylesheet" href="../../assets/css/table.css">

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
            <li class="nav-item ">
              <a href="../../adminsalesdashboard.php">
                <i class="fas fa-home"></i>
                <p>MSP Dashboard</p>
              </a>
            </li>

            <li class="nav-item active submenu">
              <a href="admin-merchant-table.php">
                <i class="fas fa-user-friends"></i>
                <p>Merchants</p>
              </a>
            </li>

            <li class="nav-item ">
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

      <div class="container-zoom">
        <div class="page-inner">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold fs-2">List of Merchant</h3>
            <h6 id="totals-display" class="fw-bold"></h6>
            <div class="d-flex gap-2 align-items-center">
              <select id="entriesSelect" class="form-select form-select-sm w-auto fs-5">
                <!-- 
                <option value="100" selected>Show 100</option>
                <option value="50">Show 50</option>
                <option value="30">Show 30</option>
                <option value="20">Show 20</option>
                <option value="10">Show 10</option>
                -->
                <option value="10" selected>Show 10</option>
              </select>

              <input type="text" id="searchInput" class="form-control" style="font-size: 15px; height: 15px;"
                placeholder="Search...">
            </div>
          </div>
          <div class="table-responsive">
            <table id="merchantTable" class="table table-bordered table-striped text-center">
              <thead class="table-dark">
                <tr>
                  <th class="align-middle fixed-column">ID</th>
                  <th class="align-middle">TID</th>
                  <th class="align-middle">MID</th>
                  <th style="min-width: 250px; white-space: nowrap;">Registered Name</th>
                  <th style="min-width: 250px; white-space: nowrap;">Merchant Name (DBA)</th>                  
                  <th class="align-middle">Action</th>
                  <th class="align-middle">
                    <select id="statusFilter" style="min-width: 25px; white-space: nowrap;">
                      <option value="">ALL STATUS</option>
                      <option value="INCOMPLETE">INCOMPLETE</option>
                      <option value="COMPLETED">COMPLETED</option>
                      <option value="SUBMITTED">SUBMITTED</option>
                      <option value="RETURNED">RETURNED</option>
                      <option value="APPROVED">APPROVED</option>
                      <option value="DECLINED">DECLINED</option>
                      <option value="PBI">PBI</option>
                      <option value="PUI">PUI</option>
                      <option value="ACTIVE">ACTIVE</option>
                      <option value="DUE">DUE</option>
                      <option value="OVERDUE">OVERDUE</option>
                      <option value="PULL OUT">PULL OUT</option>
                      <option value="PULLED OUT">PULLED OUT</option>
                    </select>
                  </th>
                  <th class="align-middle">Date Submitted</th>
                  <th class="align-middle">Submitted By</th>
                  <th class="align-middle">Date Submitted to Bank</th>
                  <th class="align-middle">Date Approved</th>
                  <th class="align-middle">Installation Status</th>
                  <th class="align-middle">Date Installed</th>
                  <th class="align-middle">Date Returned / Declined</th>
                  <th class="align-middle">MCC Details</th>
                  <th class="align-middle">Date Reported to OPS</th>
                  <th class="align-middle">Scheme</th>
                  <th class="align-middle">Terminal & Payment Details</th>
                  <!-- <th class="align-middle">Terminal Quantity</th>
                <th class="align-middle">Months Paid</th>
                <th class="align-middle">Monthly Rental</th>
                <th class="align-middle">Advanced Rental Payment</th> -->
                  <th class="align-middle">Payment Status</th>
                  <th style="min-width: 150px; white-space: nowrap;">Remarks</th>
                </tr>
              </thead>
              <tbody id="merchant-data">
                <!-- Data will load here -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Approved Modal -->
      <div class="modal fade" id="approvedModal" tabindex="-1" aria-labelledby="approvedModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">

          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4 position-relative">
              <div class="w-100 text-center">
                <h4 class="modal-title" id="approvedModalLabel" style="font-size: 48px;">Approved Bank Details</h4>
              </div>
              <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3"
                data-bs-dismiss="modal"></button>
            </div>

            <form id="approvedForm" method="post">
              <div class="modal-body" style="font-size: 20px;">
                <input type="hidden" name="citas_id" id="approved_merchant_id">

                <div class="mb-3">
                  <label for="merchant_tid" class="form-label fs-2">Terminal ID (TID)</label>
                  <input type="text" class="form-control" name="merchant_tid" id="merchant_tid"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="merchant_mid" class="form-label fs-2">Merchant ID (MID)</label>
                  <input type="text" class="form-control" name="merchant_mid" id="merchant_mid"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="bank_assigned_id" class="form-label fs-2">Bank Assigned ID</label>
                  <input type="text" class="form-control" name="bank_assigned_id" id="bank_assigned_id"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="merchant_key" class="form-label fs-2">Merchant Key</label>
                  <input type="text" class="form-control" name="merchant_key" id="merchant_key"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="swiftpass_location_id" class="form-label fs-2">Swiftpass Location ID</label>
                  <input type="text" class="form-control" name="swiftpass_location_id" id="swiftpass_location_id"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="location_id_key" class="form-label fs-2">Location ID Key</label>
                  <input type="text" class="form-control" name="location_id_key" id="location_id_key"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="mcc_code" class="form-label fs-2">MCC Code</label>
                  <input type="text" class="form-control" name="mcc_code" id="mcc_code" style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="mcc_description" class="form-label fs-2">MCC Description</label>
                  <input type="text" class="form-control" name="mcc_description" id="mcc_description"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="mcc_category" class="form-label fs-2">MCC Category</label>
                  <input type="text" class="form-control" name="mcc_category" id="mcc_category"
                    style="font-size: 30px;">
                </div>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-success btn-lg" style="font-size: 20px;">Confirm</button>
                <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal"
                  style="font-size: 20px;">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Installation Modal -->
      <div class="modal fade" id="installModal" tabindex="-1" aria-labelledby="installModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4 position-relative">
              <div class="w-100 text-center">
                <h4 class="modal-title" id="installModalLabel" style="font-size: 48px;">Installation Details</h4>
              </div>
              <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3"
                data-bs-dismiss="modal"></button>
            </div>

            <form id="installForm" method="post">
              <div class="modal-body" style="font-size: 20px;">
                <input type="hidden" name="citas_id" id="install_merchant_id">

                <div class="mb-3">
                  <label for="start_date" class="form-label fs-2">Select Installation Date</label>
                  <input type="date" class="form-control" name="start_date" id="start_date" style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="install_merchant_tid" class="form-label fs-2">Terminal ID (TID)</label>
                  <input type="text" class="form-control" name="merchant_tid" id="install_merchant_tid"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="install_merchant_mid" class="form-label fs-2">Merchant ID (MID)</label>
                  <input type="text" class="form-control" name="merchant_mid" id="install_merchant_mid"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="terminal_mdl" class="form-label fs-2">Terminal Model</label>
                  <input type="text" class="form-control" name="terminal_mdl" id="terminal_mdl"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="terminal_qty" class="form-label fs-2">Terminal Quantity</label>
                  <input type="text" class="form-control" name="terminal_qty" id="terminal_qty"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="ada_type" class="form-label fs-2">Non-ADA / ADA</label>
                  <select class="form-select" name="ada_type" id="ada_type" style="font-size: 30px;">
                    <option value="1">Non-ADA</option>
                    <option value="2">ADA</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="monthly_amount" class="form-label fs-2">Monthly Rental Amount</label>
                  <input type="text" class="form-control" name="monthly_amount" id="monthly_amount"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="rental_months" class="form-label fs-2">Rental Months</label>
                  <input type="text" class="form-control" name="rental_months" id="rental_months"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3">
                  <label for="advance_payment" class="form-label fs-2">Amount to Pay</label>
                  <input type="text" class="form-control" name="advance_payment" id="advance_payment"
                    style="font-size: 30px;">
                </div>

                <div class="mb-3 d-none">
                  <label for="merchant_status" class="form-label fs-2"></label>
                  <input type="text" class="form-control" name="merchant_status" id="merchant_status"
                    style="font-size: 30px;">
                </div>
              </div>

              <hr class="my-4">

              <div class="alert alert-info" style="font-size: 25px;">
                <label class="form-label text-muted fs-2">Note</label>
                <p class="mb-0 fs-2">
                  Billing period will begin after the advance months are consumed.
                </p>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-success btn-lg" style="font-size: 20px;">Confirm</button>
                <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal"
                  style="font-size: 20px;">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Decline Modal -->
      <div class="modal fade" id="declineModal" tabindex="-1" aria-labelledby="declineModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
              <h4 class="modal-title fs-1" id="declineModalLabel">Decline Merchant</h4>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <form id="declineForm" method="post">
              <div class="modal-body fs-5"> <!-- larger text inside body -->
                <input type="hidden" name="citas_id" id="decline_merchant_id">

                <div class="mb-3">
                  <label for="decline_reason" class="form-label fs-2">Reason for Decline</label>
                  <select class="form-select fs-5" name="decline_reason" id="decline_reason" required>
                    <option value="">Select a reason</option>
                    <option value="POSITIVE NFIS">POSITIVE NFIS</option>
                    <option value="NOT RECOMMENDED BY FRAUD">NOT RECOMMENDED BY FRAUD</option>
                    <option value="NOT TARGET MERCHANT">NOT TARGET MERCHANT</option>
                    <option value="HIGH RISK MERCHANT">HIGH RISK MERCHANT</option>
                    <option value="INCOMPLETE DOCS">INCOMPLETE DOCS</option>
                    <option value="UNCONTACTED MERCHANT">UNCONTACTED MERCHANT</option>
                    <option value="FAILED OCULAR VERIFICATION">FAILED OCULAR VERIFICATION</option>
                    <option value="OTHERS">OTHERS</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="decline_note" class="form-label fs-2">Note</label>
                  <textarea class="form-control fs-3" name="decline_note" id="decline_note" rows="4"
                    placeholder="Add remarks (optional)..."></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-danger btn-lg">Confirm Decline</button>
                <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Return Modal -->
      <div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-warning text-dark rounded-top-4">
              <h4 class="modal-title fs-1" id="returnModalLabel">Return Merchant</h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="returnForm" method="post">
              <div class="modal-body fs-5"> <!-- larger body text -->
                <input type="hidden" name="citas_id" id="return_merchant_id">

                <div class="mb-3">
                  <label for="return_reason" class="form-label fs-2">Reason for Return</label>
                  <select class="form-select fs-5" name="return_reason" id="return_reason" required>
                    <option value="">Select a reason</option>
                    <option value="MAF (Merchant Agreement Form) - Incomplete Details">MAF (Merchant Agreement Form) -
                      Incomplete Details</option>
                    <option value="CIF (Customer Info Checklist) Incomplete Details">CIF (Customer Info Checklist)
                      Incomplete Details</option>
                    <option value="Supple Form Incomplete Details">Supple Form Incomplete Details</option>
                    <option value="PIF (Payment Instruction Form) Incomplete Details">PIF (Payment Instruction Form)
                      Incomplete Details</option>
                    <option value="Bank Confirmation - Different Acct Name / Acct Number">Bank Confirmation - Different
                      Acct Name / Acct Number</option>
                    <option value="ADA Incomplete Details">ADA Incomplete Details</option>
                    <option value="MOA (Merchant Orientation Agreement) Incomplete Details">MOA (Merchant Orientation
                      Agreement) Incomplete Details</option>
                    <option value="LOO (Letter of Offer) - No Rates Indicated">LOO (Letter of Offer) - No Rates
                      Indicated</option>
                    <option value="MA (Merchant Agreement) Incomplete Details">MA (Merchant Agreement) Incomplete
                      Details</option>
                    <option value="ID Expired / Not Clear">ID Expired / Not Clear</option>
                    <option value="ID Has Different Specimen Signature">ID Has Different Specimen Signature</option>
                    <option value="No GIS / UBO">No GIS / UBO</option>
                    <option value="Business Document Expired">Business Document Expired</option>
                    <option value="COR Not Clear / Incomplete Page">COR Not Clear / Incomplete Page</option>
                    <option value="DTI Certificate Expired">DTI Certificate Expired</option>
                    <option value="Secretary's Certificate Not Notarized">Secretary's Certificate Not Notarized</option>
                    <option value="Others">Others</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="return_note" class="form-label fs-2">Note</label>
                  <textarea class="form-control fs-3" name="return_note" id="return_note" rows="4"
                    placeholder="Add remarks (optional)..."></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-warning text-dark btn-lg">Confirm Return</button>
                <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Edit Modal -->
      <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
          <!-- modal-fullscreen-sm-down = full-screen on XS, custom size on larger -->
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Preview</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editForm" method="POST">
              <div class="modal-body" id="viewModalBody">
                <!-- Form content will be loaded via AJAX -->
                <div class="text-center">
                  <div class="spinner-border" role="status"></div>
                  <p>Loading form...</p>
                </div>
              </div>

              <div class="modal-footer">
                <!-- <button type="submit" class="btn btn-success">Save Changes</button> -->
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Terminal Details Modal -->
      <div class="modal fade" id="terminalDetailsModal" tabindex="-1" aria-labelledby="terminalDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white py-3">
              <h4 class="modal-title fs-1" id="terminalDetailsModalLabel">Terminal & Payment Details</h4>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 fs-2"> <!-- Larger body text -->
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <tbody>
                    <tr class="fs-2">
                      <th class="bg-light w-25 fs-3">Terminal Model</th>
                      <td id="modal-terminal-model" class="fw-bold fs-3"></td>
                    </tr>
                    <tr class="fs-2">
                      <th class="bg-light w-25 fs-3">Terminal Quantity</th>
                      <td id="modal-terminal-qty" class="fw-bold fs-3"></td>
                    </tr>
                    <tr class="fs-2">
                      <th class="bg-light w-25 fs-3">Months Paid</th>
                      <td id="modal-monthly" class="fw-bold fs-3"></td>
                    </tr>
                    <tr class="fs-2">
                      <th class="bg-light w-25 fs-3">Monthly Rental</th>
                      <td id="modal-monthly-terminal" class="fw-bold fs-3"></td>
                    </tr>
                    <tr class="fs-2">
                      <th class="bg-light w-25 fs-3">Advanced Rental Payment</th>
                      <td id="modal-adv-rental" class="fw-bold fs-3"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="modal-footer py-3">
              <button type="button" class="btn btn-secondary btn-lg px-4 fs-3" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- MCC Details Modal -->
      <div class="modal fade" id="mccDetailsModal" tabindex="-1" aria-labelledby="mccDetailsModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title" id="mccDetailsModalLabel">MCC Details</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>

            <form id="mccDetailsForm">
              <div class="modal-body">
                <input type="hidden" id="modal-citas-id" name="citas_id">

                <div class="table-responsive">
                  <table class="table table-bordered table-hover">
                    <tbody>

                      <tr>
                        <th class="bg-light w-25">ADA Type</th>
                        <td>
                          <select id="modal-ada-type" name="mcc_ada" class="form-select">
                            <option value="1">Non-ADA</option>
                            <option value="2">ADA</option>
                          </select>
                        </td>
                      </tr>

                      <tr>
                        <th class="bg-light">Bank Assigned ID</th>
                        <td><input type="text" id="modal-bank-id" name="bank_id" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">Merchant Key</th>
                        <td><input type="text" id="modal-merchant-key" name="merchant_key" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">Swiftpass Location ID</th>
                        <td><input type="text" id="modal-swiftloc-id" name="swift_loc_id" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">Location ID Key</th>
                        <td><input type="text" id="modal-loc-id" name="loc_id_key" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">MCC Code</th>
                        <td><input type="text" id="modal-mcc-code" name="mcc_code" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">MCC Description</th>
                        <td><input type="text" id="modal-mcc-desc" name="mcc_desc" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">MCC Category</th>
                        <td><input type="text" id="modal-mcc-cat" name="mcc_category" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">TID</th>
                        <td><input type="text" id="modal-mcc-tid" name="merchant_tid" class="form-control"></td>
                      </tr>

                      <tr>
                        <th class="bg-light">MID</th>
                        <td><input type="text" id="modal-mcc-mid" name="merchant_mid" class="form-control"></td>
                      </tr>

                    </tbody>
                  </table>
                </div>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Details</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </form>

          </div>
        </div>
      </div>

      <!-- View Remarks Modal -->
      <div class="modal fade" id="viewRemarksModal" tabindex="-1" aria-labelledby="viewRemarksModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
            <div class="modal-header bg-info text-white">
              <h4 class="modal-title fs-2" id="viewRemarksModalLabel">View Remarks</h4>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <div class="modal-body fs-3">
              <div id="remarksContent" class="fs-3" style="white-space: pre-wrap;"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-warning btn-lg fs-5" onclick="editCurrentRemarks()">Edit</button>
              <!-- <button type="button" class="btn btn-danger btn-lg fs-5" onclick="removeRemarks()">Remove</button> -->
              <button type="button" class="btn btn-secondary btn-lg fs-5" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Add/Edit Remarks Modal -->
      <div class="modal fade" id="addRemarksModal" tabindex="-1" aria-labelledby="addRemarksModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white">
              <h4 class="modal-title fs-2" id="addRemarksModalLabel">Add/Edit Remarks</h4>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <form id="addRemarksForm">
              <div class="modal-body fs-4">
                <input type="hidden" name="citas_id" id="remarks_citas_id">
                <input type="hidden" name="action" id="remarks_action" value="add">
                <div class="mb-3">
                  <label for="remarksText" class="form-label fs-3">Remarks</label>
                  <textarea class="form-control fs-3" id="remarksText" name="remarks" rows="6"
                    placeholder="Enter remarks here..."></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-lg fs-5">Save Remarks</button>
                <!-- <button type="button" class="btn btn-danger btn-lg fs-5" onclick="removeRemarks()">Remove
                  Remarks</button> -->
                <button type="button" class="btn btn-secondary btn-lg fs-5" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- OPS Date Modal -->
      <div class="modal fade" id="opsDateModal" tabindex="-1" aria-labelledby="opsDateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
            <div class="modal-header bg-info text-white">
              <h4 class="modal-title fs-2" id="opsDateModalLabel">Set OPS Report Date</h4>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <form id="opsDateForm">
              <div class="modal-body fs-4">
                <input type="hidden" name="citas_id" id="ops_citas_id">
                <div class="mb-3">
                  <label for="ops_date" class="form-label fs-3">Date Reported to OPS</label>
                  <input type="date" class="form-control fs-3" name="date_ops" id="ops_date" required>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-lg fs-5">Save Date</button>
                <button type="button" class="btn btn-secondary btn-lg fs-5" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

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
    let currentPage = 1;

    function loadMerchants() {
      const search = document.getElementById('searchInput').value;
      const limit = document.getElementById('entriesSelect').value;
      const status = document.getElementById('statusFilter').value;

      // display spinner
      document.getElementById('merchant-data').innerHTML = '<tr><td colspan="19" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>';
      
      fetch(`admin-fetch-merchant.php?search=${encodeURIComponent(search)}&page=${currentPage}&limit=${limit}&status=${encodeURIComponent(status)}`)
        .then(res => res.text())
        .then(html => {
          document.getElementById('merchant-data').innerHTML = html;
          document.querySelectorAll('.pagination-btn').forEach(btn => {
            btn.addEventListener('click', function () {
              currentPage = parseInt(this.dataset.page);
              loadMerchants();
            });
          });
        });
    }

    // Add event listener for live filtering
    document.getElementById('statusFilter').addEventListener('change', () => {
      currentPage = 1; // Reset to first page when changing filters
      loadMerchants();
    });

    // Initialize with default limit of 100
    document.addEventListener('DOMContentLoaded', function () {
      document.getElementById('entriesSelect').value = '10';
      loadMerchants();
      fetchDashboardTotals(); // Also call totals here
    });

    // Prevent Enter key from submitting form / refreshing page
    document.getElementById('searchInput').addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();        // Stops form submission
        e.stopPropagation();       // Extra safety
        // Optional: trigger search immediately
        currentPage = 1;
        loadMerchants();
      }
    });

    document.getElementById('entriesSelect').addEventListener('change', () => {
      currentPage = 1;
      loadMerchants();
    });
  </script>

  <script>
    function openApprovedModal(citasId) {
      document.getElementById('approved_merchant_id').value = citasId;

      // Fetch merchant data including start_billing_date
      fetch('approve.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
          citas_id: citasId,
          preview: true
        })
      })
        .then(res => {
          if (!res.ok) throw new Error('Network response was not ok');
          return res.json();
        })
        .then(data => {
          if (data.error) {
            alert(data.error);
            return;
          }

          // Fill inputs
          document.getElementById('merchant_tid').value = data.merchant_tid || '';
          document.getElementById('merchant_mid').value = data.merchant_mid || '';
          document.getElementById('bank_assigned_id').value = data.bank_id || '';
          document.getElementById('merchant_key').value = data.merchant_key || '';
          document.getElementById('swiftpass_location_id').value = data.swift_loc_id || '';
          document.getElementById('location_id_key').value = data.loc_id_key || '';
          document.getElementById('mcc_code').value = data.mcc_code || '';
          document.getElementById('mcc_description').value = data.mcc_desc || '';
          document.getElementById('mcc_category').value = data.mcc_category || '';

        })
        .catch(err => {
          console.error('Error:', err);
          alert('Error loading merchant data. Please check console for details.');
        });

      // Show modal with no backdrop
      const modal = new bootstrap.Modal(document.getElementById('approvedModal'), {
        backdrop: false
      });
      modal.show();
    }

    // Handle install form submission
    document.getElementById('approvedForm').addEventListener('submit', function (event) {
      event.preventDefault();

      const form = event.target;
      const formData = new FormData(form);
      const submitButton = form.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;

      // Show spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
      submitButton.disabled = true;

      fetch('approve.php', {
        method: 'POST',
        body: formData
      })
        .then(async response => {
          // Clone the response to read it multiple times if needed
          const responseClone = response.clone();

          try {
            // First try to parse as JSON
            const data = await response.json();
            return { data, ok: response.ok, status: response.status };
          } catch (e) {
            // If JSON parsing fails, try to read as text
            const text = await responseClone.text();
            return { text, ok: response.ok, status: response.status };
          }
        })
        .then(result => {
          if (result.data) {
            if (result.data.success) {
              alert('Merchant successfully APPROVED!');
              const modal = bootstrap.Modal.getInstance(document.getElementById('approvedModal'));
              modal.hide();
              form.reset();
              loadMerchants(); // refresh table
            } else {
              alert('Error: ' + (result.data.message || result.data.error || 'Unknown error'));
            }
          } else if (result.text) {
            if (result.ok) {
              alert('Merchant successfully APPROVED!');
              const modal = bootstrap.Modal.getInstance(document.getElementById('approvedModal'));
              modal.hide();
              form.reset();
              loadMerchants(); // refresh table
            } else {
              alert('Error: ' + result.text.substring(0, 100));
            }
          }
        })
        .catch(error => {
          alert('Error: ' + error.message);
          console.error('Full error:', error);
        })
        .finally(() => {
          submitButton.innerHTML = originalText;
          submitButton.disabled = false;
        });
    });
  </script>

  <script>
    function openInstallModal(citasId) {
      document.getElementById('install_merchant_id').value = citasId;

      // Fetch merchant data including start_billing_date
      fetch('admin-installed-date.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
          citas_id: citasId,
          preview: true
        })
      })
        .then(res => {
          if (!res.ok) throw new Error('Network response was not ok');
          return res.json();
        })
        .then(data => {
          if (data.error) {
            alert(data.error);
            return;
          }

          // Fill inputs
          document.getElementById('terminal_mdl').value = data.terminalmodel || '';
          document.getElementById('terminal_qty').value = data.termqty || '';
          document.getElementById('advance_payment').value = data.advrentalpayment || '';
          document.getElementById('monthly_amount').value = data.monthlyterminal || '';
          document.getElementById('rental_months').value = data.monthly || '';
          document.getElementById('install_merchant_tid').value = data.merchant_tid || '';
          document.getElementById('install_merchant_mid').value = data.merchant_mid || '';
          document.getElementById('ada_type').value = data.mcc_ada || '';
          document.getElementById('merchant_status').value = data.merchant_status || '';

          // Clear date field
          document.getElementById('start_date').value = '';
        })
        .catch(err => {
          console.error('Error:', err);
          alert('Error loading merchant data. Please check console for details.');
        });

      // Show modal with no backdrop
      const modal = new bootstrap.Modal(document.getElementById('installModal'), {
        backdrop: false
      });
      modal.show();
    }

    // Calculate and update advance payment
    // function calculateAdvancePayment() {
    //   const monthlyAmount = parseFloat(document.getElementById('monthly_amount').value) || 0;
    //   const rentalMonths = parseFloat(document.getElementById('rental_months').value) || 0;
    //   document.getElementById('advance_payment').value = (monthlyAmount * rentalMonths).toFixed(2);
    // }

    // document.getElementById('monthly_amount').addEventListener('input', calculateAdvancePayment);
    // document.getElementById('rental_months').addEventListener('input', calculateAdvancePayment);

    // Handle install form submission
    document.getElementById('installForm').addEventListener('submit', function (event) {
      event.preventDefault();

      const form = event.target;
      const formData = new FormData(form);
      const submitButton = form.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;

      // Show spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
      submitButton.disabled = true;

      fetch('admin-installed-date.php', {
        method: 'POST',
        body: formData
      })
        .then(async response => {
          // Clone the response to read it multiple times if needed
          const responseClone = response.clone();

          try {
            // First try to parse as JSON
            const data = await response.json();
            return { data, ok: response.ok, status: response.status };
          } catch (e) {
            // If JSON parsing fails, try to read as text
            const text = await responseClone.text();
            return { text, ok: response.ok, status: response.status };
          }
        })
        .then(result => {
          if (result.data) {
            if (result.data.success) {
              alert('Installed date successfully saved!');
              const modal = bootstrap.Modal.getInstance(document.getElementById('installModal'));
              modal.hide();
              form.reset();
              loadMerchants(); // refresh table
            } else {
              alert('Error: ' + (result.data.error || 'Unknown error'));
            }
          } else if (result.text) {
            if (result.ok) {
              alert('Installed date successfully saved!');
              const modal = bootstrap.Modal.getInstance(document.getElementById('installModal'));
              modal.hide();
              form.reset();
              loadMerchants(); // refresh table
            } else {
              alert('Error: ' + result.text.substring(0, 100));
            }
          }
        })
        .catch(error => {
          alert('Error: ' + error.message);
          console.error('Full error:', error);
        })
        .finally(() => {
          submitButton.innerHTML = originalText;
          submitButton.disabled = false;
        });
    });
  </script>

  <script>
    // Function to open the return modal and set the merchant ID
    function openReturnModal(citasId) {
      document.getElementById('return_merchant_id').value = citasId;

      // Remove backdrop only
      const returnModal = new bootstrap.Modal(document.getElementById('returnModal'), {
        backdrop: false
      });

      returnModal.show();
    }

    // Handle return form submission
    document.getElementById('returnForm').addEventListener('submit', function (event) {
      event.preventDefault();

      const form = event.target;
      const formData = new FormData(form);
      const submitButton = form.querySelector('button[type="submit"]');
      const merchantId = formData.get('citas_id');

      // Save original button text
      const originalText = submitButton.innerHTML;

      // Show loading spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
      submitButton.disabled = true;

      fetch('return_reason.php', {
        method: 'POST',
        body: formData
      })
        .then(response => {
          return response.json().then(data => {
            return { data: data, ok: response.ok, status: response.status };
          }).catch(() => {
            return response.text().then(text => {
              return { text: text, ok: response.ok, status: response.status };
            });
          });
        })
        .then(result => {
          if (result.data) {
            if (result.data.success) {
              alert('Merchant successfully returned!');

              // Hide modal
              const returnModal = bootstrap.Modal.getInstance(document.getElementById('returnModal'));
              returnModal.hide();
              form.reset();

              // Refresh table with the last search & filter
              loadMerchants();

            } else {
              alert('Error: ' + (result.data.message || 'Unknown error'));
            }
          } else if (result.text) {
            if (result.ok) {
              alert('Merchant successfully returned!');
              const returnModal = bootstrap.Modal.getInstance(document.getElementById('returnModal'));
              returnModal.hide();
              form.reset();

              // Refresh table
              loadMerchants();

            } else {
              alert('Error: ' + result.text.substring(0, 100));
            }
          }
        })
        .catch(error => {
          alert('Error: ' + error.message);
          console.error('Full error:', error);
        })
        .finally(() => {
          // Restore button
          submitButton.innerHTML = originalText;
          submitButton.disabled = false;
        });
    });
  </script>

  <script>
    function openViewModal(merchantId) {
      const modal = new bootstrap.Modal(document.getElementById('viewModal'), {
        backdrop: false
      });
      const body = document.getElementById('viewModalBody');
      body.innerHTML = '<div class="text-center"><div class="spinner-border"></div><p>Loading form...</p></div>';

      fetch('update_merchant_modal_admin.php?id=' + merchantId)
        .then(response => response.text())
        .then(html => {
          body.innerHTML = html;

          // Make sure the form exists
          const form = document.getElementById('editForm');
          if (form) {
            form.addEventListener('submit', function (e) {
              e.preventDefault(); // prevent normal form submit

              const formData = new FormData(form);

              fetch('update_merchant_admin.php', {
                method: 'POST',
                body: formData
              })
                .then(res => res.json())
                .then(data => {
                  if (data.success) {
                    // Close modal
                    modal.hide();

                    // Reload merchants with LAST search + status filter
                    loadMerchants();
                  } else {
                    alert('Update failed: ' + (data.message || 'Unknown error'));
                  }
                })
                .catch(err => {
                  console.error(err);
                  alert('An error occurred while updating.');
                });
            });
          }
        });

      modal.show();
    }

    function openEditModal(merchantId, action) {
      // Redirect to edit_merchant.php with the merchantId as a URL parameter
      let url = '/msp/DB/fetch_data/edit_merchant_admin.php?id=' + merchantId;

      // Add optional parameter if provided
      if (action) {
        url += '&action=' + encodeURIComponent(action);
      }

      window.location.href = url;
    }

  </script>

  <script>
    function fetchDashboardTotals() {
      fetch("/msp/DB/fetch_data/fetch_merchant_count.php")
        .then(response => response.json())
        .then(data => {
          if (data.success && data.data && data.data.totals) {
            const totals = data.data.totals;

            document.getElementById("totals-display").innerText =
              `Completed - ${totals.completed} || ` +
              `Submitted - ${totals.submitted} || ` +
              `Returned - ${totals.returned} || ` +
              `Approved - ${totals.approved} || ` +
              `Declined - ${totals.declined} || ` +
              `PBI - ${totals.pbi} || ` +
              `PUI - ${totals.pui}`;
          }
        })
        .catch(error => {
          console.error("Error fetching dashboard data:", error);
        });
    }

    function showTerminalDetails(citasId) {
      // Fetch MCC details via AJAX
      fetch('get_terminal_details.php?id=' + citasId)
        .then(response => response.json())
        .then(row => {
          // Set the modal content
          document.getElementById('modal-terminal-model').textContent = row.terminalmodel || 'N/A';
          document.getElementById('modal-terminal-qty').textContent = row.termqty || 'N/A';
          document.getElementById('modal-monthly').textContent = row.monthly || 'N/A';
          document.getElementById('modal-monthly-terminal').textContent = row.monthlyterminal || 'N/A';
          document.getElementById('modal-adv-rental').textContent = (row.advrentalpayment == 0 ? row.other_scheme_amount : row.advrentalpayment) || 'N/A';

          // Show the modal
          const modal = new bootstrap.Modal(document.getElementById('terminalDetailsModal'), {
            backdrop: false
          });
          modal.show();
        })
        .catch(error => {
          console.error('Error fetching Terminal details:', error);
          alert('Error loading Terminal details');
        });
    }

    function showmccDetails(citasId) {
      // Store the citasId for the update function
      document.getElementById('modal-citas-id').value = citasId;

      // Fetch MCC details via AJAX
      fetch('get_mcc_details.php?id=' + citasId)
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
          }
          return response.json();
        })
        .then(row => {
          // Set the form values
          document.getElementById('modal-ada-type').value = row.mcc_ada || '1';
          document.getElementById('modal-bank-id').value = row.bank_id || '';
          document.getElementById('modal-merchant-key').value = row.merchant_key || '';
          document.getElementById('modal-swiftloc-id').value = row.swift_loc_id || '';
          document.getElementById('modal-loc-id').value = row.loc_id_key || '';
          document.getElementById('modal-mcc-code').value = row.mcc_code || '';
          document.getElementById('modal-mcc-desc').value = row.mcc_desc || '';
          document.getElementById('modal-mcc-cat').value = row.mcc_category || '';
          document.getElementById('modal-mcc-tid').value = row.merchant_tid || '';
          document.getElementById('modal-mcc-mid').value = row.merchant_mid || '';

          // Show the modal
          const modal = new bootstrap.Modal(document.getElementById('mccDetailsModal'), {
            backdrop: false
          });
          modal.show();
        })
        .catch(error => {
          console.error('Error fetching MCC details:', error);
          showAlert('Error loading MCC details: ' + error.message, 'danger');
        });
    }

    // Add form submit event listener for updating
    document.getElementById('mccDetailsForm').addEventListener('submit', function (e) {
      e.preventDefault();

      // Get the submit button and disable it during processing
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
      submitBtn.disabled = true;

      const formData = new FormData(this);

      // Convert form data to JSON
      const data = {};
      formData.forEach((value, key) => {
        // Keep empty strings as is (they'll be saved to database)
        data[key] = value.trim(); // Add trim() to remove whitespace
      });

      // Log the data being sent (for debugging)
      console.log('Sending update data:', data);

      // Validate required field
      if (!data.citas_id) {
        showAlert('Error: No record ID provided', 'danger');
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        return;
      }

      // Send update request
      fetch('update_mcc_details.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
      })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
          }
          return response.json();
        })
        .then(result => {
          console.log('Update result:', result); // Debug log
          if (result.success) {
            // Show success message with Bootstrap alert
            showAlert(result.message || 'MCC details updated successfully!', 'success');

            // Close modal after 1.5 seconds
            setTimeout(() => {
              const modalEl = document.getElementById('mccDetailsModal');
              const modal = bootstrap.Modal.getInstance(modalEl);
              if (modal) {
                modal.hide();
              }
            }, 1500);

            // Optional: Refresh page data without full reload
            if (typeof refreshTableData === 'function') {
              refreshTableData();
            }
          } else {
            showAlert('Error updating MCC details: ' + (result.message || 'Unknown error'), 'danger');
          }
        })
        .catch(error => {
          console.error('Error updating MCC details:', error);
          showAlert('Error updating MCC details. Please try again.', 'danger');
        })
        .finally(() => {
          // Re-enable submit button
          submitBtn.innerHTML = originalBtnText;
          submitBtn.disabled = false;
        });
    });

    // Helper function for showing alerts
    function showAlert(message, type) {
      // Remove any existing alerts
      const existingAlert = document.querySelector('.alert-dismissible');
      if (existingAlert) {
        existingAlert.remove();
      }

      // Create alert element
      const alertDiv = document.createElement('div');
      alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
      alertDiv.style.zIndex = '9999';
      alertDiv.innerHTML = `
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      `;

      // Add to page
      document.body.appendChild(alertDiv);

      // Auto-remove after 5 seconds
      setTimeout(() => {
        if (alertDiv.parentNode) {
          alertDiv.remove();
        }
      }, 5000);
    }

    // Fetch on page load
    //document.addEventListener("DOMContentLoaded", fetchDashboardTotals);

    // Optional auto-refresh every 60s
    //setInterval(fetchDashboardTotals, 60000);
  </script>

  <script>
    function confirmSubmit(merchantId, event) {
      const confirmation = confirm("Are you sure you want to submit this merchant to metrobank?");

      if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('submit_status.php?merchant_id=' + merchantId)
          .then(response => {
            // First, try to parse as JSON
            return response.json().then(data => {
              return {
                data: data,
                ok: response.ok,
                status: response.status
              };
            }).catch(() => {
              // If JSON parsing fails, return as text
              return response.text().then(text => {
                return {
                  text: text,
                  ok: response.ok,
                  status: response.status
                };
              });
            });
          })
          .then(result => {
            if (result.data) {
              // Handle JSON response
              if (result.data.success) {
                loadMerchants();
                alert('Merchant status updated to SUBMITTED successfully!');
              } else {
                alert('Error: ' + (result.data.message || 'Unknown error'));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            } else if (result.text) {
              // Handle non-JSON response (legacy behavior)
              if (result.ok) {
                loadMerchants();
                alert('Merchant status updated to SUBMITTED successfully!');
              } else {
                alert('Error: ' + result.text.substring(0, 100));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            }
          })
          .catch(error => {
            alert('Error: ' + error.message);
            event.target.innerHTML = originalText;
            event.target.disabled = false;

            // Log the full error for debugging
            console.error('Full error:', error);
          });
      }
    }

    function confirmAprroved(merchantId, event) {
      const confirmation = confirm("Are you sure this merchant approved by Metrobank?");

      if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('approve.php?merchant_id=' + merchantId)
          .then(response => {
            // First, try to parse as JSON
            return response.json().then(data => {
              return {
                data: data,
                ok: response.ok,
                status: response.status
              };
            }).catch(() => {
              // If JSON parsing fails, return as text
              return response.text().then(text => {
                return {
                  text: text,
                  ok: response.ok,
                  status: response.status
                };
              });
            });
          })
          .then(result => {
            if (result.data) {
              // Handle JSON response
              if (result.data.success) {
                loadMerchants();
                alert('Merchant status updated to APPROVED successfully!');
              } else {
                alert('Error: ' + (result.data.message || 'Unknown error'));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            } else if (result.text) {
              // Handle non-JSON response (legacy behavior)
              if (result.ok) {
                loadMerchants();
                alert('Merchant status updated to APPROVED successfully!');
              } else {
                alert('Error: ' + result.text.substring(0, 100));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            }
          })
          .catch(error => {
            alert('Error: ' + error.message);
            event.target.innerHTML = originalText;
            event.target.disabled = false;

            // Log the full error for debugging
            console.error('Full error:', error);
          });
      }
    }

    function confirmPBI(merchantId, event) {
      const confirmation = confirm("Are you sure you want to PBI this merchant?");

      if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('pbi_status.php?merchant_id=' + merchantId)
          .then(response => {
            // First, try to parse as JSON
            return response.json().then(data => {
              return {
                data: data,
                ok: response.ok,
                status: response.status
              };
            }).catch(() => {
              // If JSON parsing fails, return as text
              return response.text().then(text => {
                return {
                  text: text,
                  ok: response.ok,
                  status: response.status
                };
              });
            });
          })
          .then(result => {
            if (result.data) {
              // Handle JSON response
              if (result.data.success) {
                loadMerchants();
                alert('Merchant status updated to PBI successfully!');
              } else {
                alert('Error: ' + (result.data.message || 'Unknown error'));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            } else if (result.text) {
              // Handle non-JSON response (legacy behavior)
              if (result.ok) {
                loadMerchants();
                alert('Merchant status updated to PBI successfully!');
              } else {
                alert('Error: ' + result.text.substring(0, 100));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            }
          })
          .catch(error => {
            alert('Error: ' + error.message);
            event.target.innerHTML = originalText;
            event.target.disabled = false;

            // Log the full error for debugging
            console.error('Full error:', error);
          });
      }
    }

    function confirmPUI(merchantId, event) {
      const confirmation = confirm("Are you sure you want to PUI this merchant?");

      if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('pui_status.php?merchant_id=' + merchantId)
          .then(response => {
            // First, try to parse as JSON
            return response.json().then(data => {
              return {
                data: data,
                ok: response.ok,
                status: response.status
              };
            }).catch(() => {
              // If JSON parsing fails, return as text
              return response.text().then(text => {
                return {
                  text: text,
                  ok: response.ok,
                  status: response.status
                };
              });
            });
          })
          .then(result => {
            if (result.data) {
              // Handle JSON response
              if (result.data.success) {
                loadMerchants();
                alert('Merchant status updated to PUI successfully!');
              } else {
                alert('Error: ' + (result.data.message || 'Unknown error'));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            } else if (result.text) {
              // Handle non-JSON response (legacy behavior)
              if (result.ok) {
                loadMerchants();
                alert('Merchant status updated to PUI successfully!');
              } else {
                alert('Error: ' + result.text.substring(0, 100));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            }
          })
          .catch(error => {
            alert('Error: ' + error.message);
            event.target.innerHTML = originalText;
            event.target.disabled = false;

            // Log the full error for debugging
            console.error('Full error:', error);
          });
      }
    }

    function confirmPullout(merchantId, event) {
      const confirmation = confirm("Are you sure you want to Pullout this merchant?");

      if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('pullout_status.php?merchant_id=' + merchantId)
          .then(response => {
            // First, try to parse as JSON
            return response.json().then(data => {
              return {
                data: data,
                ok: response.ok,
                status: response.status
              };
            }).catch(() => {
              // If JSON parsing fails, return as text
              return response.text().then(text => {
                return {
                  text: text,
                  ok: response.ok,
                  status: response.status
                };
              });
            });
          })
          .then(result => {
            if (result.data) {
              // Handle JSON response
              if (result.data.success) {
                loadMerchants();
                alert('Merchant status updated to Pullout successfully!');
              } else {
                alert('Error: ' + (result.data.message || 'Unknown error'));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            } else if (result.text) {
              // Handle non-JSON response (legacy behavior)
              if (result.ok) {
                loadMerchants();
                alert('Merchant status updated to Pullout successfully!');
              } else {
                alert('Error: ' + result.text.substring(0, 100));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            }
          })
          .catch(error => {
            alert('Error: ' + error.message);
            event.target.innerHTML = originalText;
            event.target.disabled = false;

            // Log the full error for debugging
            console.error('Full error:', error);
          });
      }
    }

    function confirmPulledout(merchantId, event) {
      const confirmation = confirm("Are you sure you want to Pulled out this merchant?");

      if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('pulledout_status.php?merchant_id=' + merchantId)
          .then(response => {
            // First, try to parse as JSON
            return response.json().then(data => {
              return {
                data: data,
                ok: response.ok,
                status: response.status
              };
            }).catch(() => {
              // If JSON parsing fails, return as text
              return response.text().then(text => {
                return {
                  text: text,
                  ok: response.ok,
                  status: response.status
                };
              });
            });
          })
          .then(result => {
            if (result.data) {
              // Handle JSON response
              if (result.data.success) {
                loadMerchants();
                alert('Merchant status updated to Pulled out successfully!');
              } else {
                alert('Error: ' + (result.data.message || 'Unknown error'));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            } else if (result.text) {
              // Handle non-JSON response (legacy behavior)
              if (result.ok) {
                loadMerchants();
                alert('Merchant status updated to Pulled out successfully!');
              } else {
                alert('Error: ' + result.text.substring(0, 100));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            }
          })
          .catch(error => {
            alert('Error: ' + error.message);
            event.target.innerHTML = originalText;
            event.target.disabled = false;

            // Log the full error for debugging
            console.error('Full error:', error);
          });
      }
    }
  </script>

  <script>
    // Function to open the decline modal and set the merchant ID
    function openDeclineModal(citasId) {
      // Set the hidden input value
      document.getElementById('decline_merchant_id').value = citasId;

      // Show the modal using Bootstrap
      const declineModal = new bootstrap.Modal(document.getElementById('declineModal'), {
        backdrop: false
      });

      declineModal.show();
    }

    // Handle form submission
    document.getElementById('declineForm').addEventListener('submit', function (event) {
      event.preventDefault(); // prevent normal form submission

      const form = event.target;
      const formData = new FormData(form);
      const submitButton = form.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;

      // Show loading spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
      submitButton.disabled = true;

      // Send form data via POST
      fetch('decline_reason.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Decline successfully!');
            // Close modal
            const declineModal = bootstrap.Modal.getInstance(document.getElementById('declineModal'));
            declineModal.hide();
            form.reset();

            // Refresh the table with the last search & filter
            loadMerchants();
          } else {
            alert('Error: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('There was an error submitting the decline.');
        })
        .finally(() => {
          // Restore button
          submitButton.innerHTML = originalText;
          submitButton.disabled = false;
        });
    });
  </script>

  <script>
    // Function to open the return modal and set the merchant ID
    function openReturnModal(citasId) {
      document.getElementById('return_merchant_id').value = citasId;

      // Remove backdrop only
      const returnModal = new bootstrap.Modal(document.getElementById('returnModal'), {
        backdrop: false
      });

      returnModal.show();
    }

    // Handle return form submission
    document.getElementById('returnForm').addEventListener('submit', function (event) {
      event.preventDefault();

      const form = event.target;
      const formData = new FormData(form);
      const submitButton = form.querySelector('button[type="submit"]');
      const merchantId = formData.get('citas_id');

      // Save original button text
      const originalText = submitButton.innerHTML;

      // Show loading spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
      submitButton.disabled = true;

      fetch('return_reason.php', {
        method: 'POST',
        body: formData
      })
        .then(response => {
          return response.json().then(data => {
            return { data: data, ok: response.ok, status: response.status };
          }).catch(() => {
            return response.text().then(text => {
              return { text: text, ok: response.ok, status: response.status };
            });
          });
        })
        .then(result => {
          if (result.data) {
            if (result.data.success) {
              alert('Merchant successfully returned!');

              // Hide modal
              const returnModal = bootstrap.Modal.getInstance(document.getElementById('returnModal'));
              returnModal.hide();
              form.reset();

              // Refresh table with the last search & filter
              loadMerchants();

            } else {
              alert('Error: ' + (result.data.message || 'Unknown error'));
            }
          } else if (result.text) {
            if (result.ok) {
              alert('Merchant successfully returned!');
              const returnModal = bootstrap.Modal.getInstance(document.getElementById('returnModal'));
              returnModal.hide();
              form.reset();

              // Refresh table
              loadMerchants();

            } else {
              alert('Error: ' + result.text.substring(0, 100));
            }
          }
        })
        .catch(error => {
          alert('Error: ' + error.message);
          console.error('Full error:', error);
        })
        .finally(() => {
          // Restore button
          submitButton.innerHTML = originalText;
          submitButton.disabled = false;
        });
    });
  </script>

  <script>
    // Global variables to track current remarks
    let currentRemarksData = null;

    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.view-remarks-btn');
      if (!btn) return;

      const citas_id = btn.dataset.citasId;
      const remarks = btn.dataset.remarks;

      currentRemarksData = { citas_id, remarks };

      document.getElementById('remarksContent').textContent = remarks;

      const modalEl = document.getElementById('viewRemarksModal');
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl, { backdrop: false });
      modal.show();
    });

    // Function to view remarks
    function viewRemarks(data) {
      currentRemarksData = data;
      document.getElementById('remarksContent').textContent = data.remarks;
      const modal = new bootstrap.Modal(document.getElementById('viewRemarksModal'), {
        backdrop: false
      });
      modal.show();
    }

    // Function to edit the currently viewed remarks
    function editCurrentRemarks() {
      if (currentRemarksData) {
        // Close the view modal
        const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewRemarksModal'));
        viewModal.hide();

        // Open the edit modal
        openAddRemarksModal(currentRemarksData.citas_id, currentRemarksData.remarks);
      }
    }

    // Function to open add/edit remarks modal
    function openAddRemarksModal(citasId, remarks) {
      document.getElementById('remarks_citas_id').value = citasId;

      if (remarks) {
        document.getElementById('remarksText').value = remarks;
        document.getElementById('remarks_action').value = 'edit';
        document.getElementById('addRemarksModalLabel').textContent = 'Edit Remarks';
      } else {
        document.getElementById('remarksText').value = '';
        document.getElementById('remarks_action').value = 'add';
        document.getElementById('addRemarksModalLabel').textContent = 'Add Remarks';
      }

      const modal = new bootstrap.Modal(document.getElementById('addRemarksModal'), {
        backdrop: false
      });
      modal.show();
    }

    // Handle add/edit remarks form submission
    document.getElementById('addRemarksForm').addEventListener('submit', function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const submitButton = this.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;

      // Show loading spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
      submitButton.disabled = true;

      fetch('update_remarks.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Remarks saved successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('addRemarksModal'));
            modal.hide();

            // Refresh the table
            loadMerchants();
          } else {
            alert('Error: ' + (data.message || 'Failed to save remarks'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Failed to save remarks. Please try again.');
        })
        .finally(() => {
          submitButton.innerHTML = originalText;
          submitButton.disabled = false;
        });
    });
  </script>

  <script>
    // Function to view OPS date
    function viewOpsDate(data) {
      alert('Reported to OPS on: ' + data.date_ops);
    }

    // Function to set OPS date
    function setOpsDate(citasId) {
      // Create a modal or use a prompt for simplicity
      const newDate = prompt('Enter the date when this merchant was reported to OPS (YYYY-MM-DD format):');

      if (newDate) {
        // Validate date format (simple validation)
        if (!/^\d{4}-\d{2}-\d{2}$/.test(newDate)) {
          alert('Please use YYYY-MM-DD format');
          return;
        }

        // Show loading
        const originalButton = event.target;
        const originalText = originalButton.innerHTML;
        originalButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        originalButton.disabled = true;

        // Send the update request
        fetch('update_ops_date.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            citas_id: citasId,
            date_ops: newDate
          })
        })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              alert('Date updated successfully!');
              loadMerchants(); // Refresh the table
            } else {
              alert('Error: ' + (data.message || 'Failed to update date'));
              originalButton.innerHTML = originalText;
              originalButton.disabled = false;
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Failed to update date. Please try again.');
            originalButton.innerHTML = originalText;
            originalButton.disabled = false;
          });
      }
    }

    // Function to set OPS date using modal
    function setOpsDate(citasId) {
      document.getElementById('ops_citas_id').value = citasId;
      document.getElementById('ops_date').value = ''; // Clear previous value

      const modal = new bootstrap.Modal(document.getElementById('opsDateModal'), {
        backdrop: false
      });
      modal.show();
    }

    // Handle OPS date form submission
    document.getElementById('opsDateForm').addEventListener('submit', function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const submitButton = this.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;

      // Show loading spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
      submitButton.disabled = true;

      fetch('update_ops_date.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Date updated successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('opsDateModal'));
            modal.hide();
            loadMerchants(); // Refresh the table
          } else {
            alert('Error: ' + (data.message || 'Failed to update date'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Failed to update date. Please try again.');
        })
        .finally(() => {
          submitButton.innerHTML = originalText;
          submitButton.disabled = false;
        });
    });
  </script>

</body>

</html>