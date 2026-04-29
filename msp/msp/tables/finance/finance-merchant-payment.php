<?php require '../../../../DB/roleaccess/financeaccess.php'; ?>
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
      max-height: 990px;
      /* Adjust as needed */
      overflow-y: auto;
    }

    .modal-content {
      border-radius: 1rem;
      overflow: hidden;
    }

    .modal-header {
      border-bottom: none;
      padding: 1.5rem;
    }

    .modal-body {
      padding: 1.5rem;
    }

    .modal-footer {
      border-top: none;
      padding: 1.5rem;
    }

    .form-label {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .form-control,
    .form-select {
      border-radius: 0.5rem;
      padding: 0.75rem;
    }

    .form-text {
      font-size: 0.875rem;
    }

    .column-divider {
      border-right: 1px solid #e9ecef;
    }

    @media (max-width: 768px) {
      .column-divider {
        border-right: none;
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
      }
    }
  </style>

  <!-- CSS Files -->
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../../assets/css/plugins.min.css" />
  <link rel="stylesheet" href="../../assets/css/kaiadmin.min.css" />

  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link rel="stylesheet" href="../../assets/css/demo.css" />
  <link rel="stylesheet" href="../../assets/css/table.css" />
</head>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
          <a href="../../finance-dashboard2.php" class="logo">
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
            <!--
            <li class="nav-item ">
              <a href="../../finance-dashboard1.php">
                <i class="fas fa-chart-line"></i>
                <p>Revenue</p>
              </a>
            </li>
            -->
            <li class="nav-item ">
              <a href="../../finance-dashboard2.php">
                <i class="fas fa-chart-bar"></i>
                <p>Collection</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="finance-merchant-table.php">
                <i class="fas fa-table"></i>
                <p>Billing</p>
              </a>
            </li>
            <li class="nav-item active submenu">
              <a href="finance-merchant-payment.php">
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
            <a href="../../finance-dashboard1.php" class="logo">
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
            <h3 class="fw-bold fs-2">List of Merchants</h3>
            <h5 id="totals-display" class="fw-bold"></h5>
            <div class="d-flex gap-2 align-items-center">

              <button type="button" onclick="openUploadPaymentModal()"
                class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 text-nowrap">
                <i class="bi bi-gear-fill"></i> Upload Payment
              </button>

              <select id="entriesSelect" class="form-select form-select-sm w-auto fs-5" >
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
            <table id="merchantTable" class="table table-bordered table-striped text-center"
              style="table-layout: auto;">
              <thead class="table-dark">
                <tr>
                  <th>ID</th>
                  <th>TID</th>
                  <th>MID</th>
                  <th>Merchant Name (DBA)</th>
                  <th>Terminal Model</th>
                  <th>Monthly Rental</th>
                  <th>Amount to Pay</th>
                  <th>Date Installed</th>
                  <th style="min-width: 125px; white-space: nowrap;">Due Date</th>
                  <th style="min-width: 125px; white-space: nowrap;">Rental End</th>
                  <th>Month(s) OVERDUE</th>
                  <th class="align-middle">
                    <select id="statusFilter" style="min-width: 25px; white-space: nowrap;">
                      <option value="">ALL STATUS</option>
                      <option value="ACTIVE">ACTIVE</option>
                      <option value="PBI">PBI</option>
                      <option value="PUI">PUI</option>
                      <option value="DUE">DUE</option>
                      <option value="OVERDUE">OVERDUE</option>
                    </select>
                  </th>
                  <th>Payment Status</th>
                  <th>Installation Status</th>
                  <th>Scheme</th>
                  <th>Payment History</th>
                  <th style="min-width: 50px; white-space: nowrap;">Action</th>
                </tr>
              </thead>
              <tbody id="merchant-data">
                <!-- Data will load here -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Billing Modal -->
      <div class="modal fade" id="billingModal" tabindex="-1" aria-labelledby="billingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title" id="billingModalLabel">Payment</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="billingForm" method="post" enctype="multipart/form-data">
              <div class="modal-body">
                <input type="hidden" name="citas_id" id="billing_merchant_id">

                <div class="row">
                  <!-- Left Column -->
                  <div class="col-md-6 pe-md-3 column-divider">
                    <div class="mb-3">
                      <label for="start_date" class="form-label fs-4">Select Paid Date</label>
                      <input type="date" class="form-control" name="start_date" id="start_date" required>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fs-4">Terminal Model</label>
                      <input type="text" class="form-control" name="terminal_model" id="terminal_mdl" readonly>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fs-4">Terminal Quantity</label>
                      <input type="text" class="form-control" name="terminal_quantity" id="terminal_qty" readonly>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fs-4">Monthly Rental Amount</label>
                      <input type="text" class="form-control" name="monthly_rental" id="monthly_amount">
                    </div>

                    <!-- Bank Type Dropdown -->
                    <div class="mb-3">
                      <label for="bank_name" class="form-label fs-4">Bank Type</label>
                      <select class="form-select" name="bank_name" id="bank_name" required>
                        <option value="">Loading...</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="reference_no" class="form-label fs-4">Reference No.</label>
                      <input type="text" class="form-control" name="reference_no" id="reference_no"
                        placeholder="Enter reference number" required>
                    </div>

                    <div class="mb-3">
                      <label class="form-label text-muted">Note</label>
                      <p class="form-control-plaintext text-muted">
                        Billing period will begin after the advance months are consumed.
                      </p>
                    </div>
                  </div>

                  <!-- Right Column -->
                  <div class="col-md-6 ps-md-3">
                    <!-- Date Range Inputs -->
                    <div class="mb-3">
                      <label for="range_start" class="form-label fs-4">Start Date</label>
                      <input type="date" class="form-control" name="range_start" id="range_start" required>
                    </div>

                    <div class="mb-3">
                      <label for="range_end" class="form-label fs-4">End Date</label>
                      <input type="date" class="form-control" name="range_end" id="range_end" required>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fs-4">Amount to Pay</label>
                      <input type="number" class="form-control" name="advance_rental_payment" id="advance_payment">
                    </div>

                    <!-- File Upload Field -->
                    <div class="mb-3">
                      <label for="payment_proof" class="form-label fs-4">Payment Proof</label>
                      <input type="file" class="form-control" name="payment_proof" id="payment_proof"
                        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                      <div class="form-text fs-6">Accepted formats: JPG, PNG, PDF, DOC (Max 5MB)</div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Paid</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Revoke Modal -->
      <div class="modal fade" id="revokeModal" tabindex="-1" aria-labelledby="revokeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-primary text-dark rounded-top-4">
              <h4 class="modal-title fs-1" id="revokeModalLabel">Return Merchant</h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="revokeForm" method="post">
              <div class="modal-body fs-5"> <!-- larger body text -->
                <input type="hidden" name="citas_id" id="revoke_merchant_id">

                <div class="mb-3">
                  <label for="monthly_rental_amount" class="form-label fs-2">Monthly Rental Amount:</label>
                  <input type="number" class="form-control fs-3" name="monthly_rental_amount" id="monthly_rental_amount"
                    placeholder="Enter monthly rental amount" required>
                </div>


                <div class="mb-3">
                  <label for="revoke_note" class="form-label fs-2">Note</label>
                  <textarea class="form-control fs-3" name="revoke_note" id="revoke_note" rows="4"
                    placeholder="Add Note"></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary text-white btn-lg">Confirm Revoke</button>
                <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Paid Modal -->
      <div class="modal fade" id="paidModal" tabindex="-1" aria-labelledby="paidModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
              <h5 class="modal-title" id="paidModalLabel">Confirm Payment Details</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <form id="paidForm" method="post" enctype="multipart/form-data">
              <div class="modal-body">
                <input type="hidden" name="citas_id" id="paid_merchant_id">

                <div class="mb-3">
                  <label for="payment_date" class="form-label">Payment Date</label>
                  <input type="date" class="form-control" name="payment_date" id="payment_date" required>
                </div>

                <div class="mb-3">
                  <label for="amount_paid" class="form-label">Amount Paid</label>
                  <input type="number" step="0.01" min="0" class="form-control" name="amount_paid" id="amount_paid"
                    placeholder="Enter amount" required>
                  <div class="invalid-feedback">Please enter a valid amount (e.g., 100.50).</div>
                </div>

                <!-- Bank Type Dropdown with Philippine Banks + GCash + QR PH -->
                <div class="mb-3">
                  <label for="bank_type" class="form-label">Bank Type</label>
                  <select class="form-select" name="bank_type" id="bank_type" required>                    
                    <option value="">Loading...</option>
                  </select>
                </div>

                <!-- Reference No. Field -->
                <div class="mb-3">
                  <label for="reference_no" class="form-label">Reference No.</label>
                  <input type="text" class="form-control" name="reference_no" id="reference_number"
                    placeholder="Enter reference number" required>
                  <div class="invalid-feedback">Reference number is required.</div>
                </div>

                <!-- File Upload Field -->
                <div class="mb-3">
                  <label for="payment_proof" class="form-label">Payment Proof (Optional)</label>
                  <input type="file" class="form-control" name="payment_proof" id="payment_proof"
                    accept=".jpg,.jpeg,.png,.pdf">
                  <div class="form-text">Accepted formats: JPG, PNG, PDF (Max 5MB)</div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Paid</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Payment History Modal -->
      <div class="modal fade" id="payment_history" tabindex="-1" aria-labelledby="payment_historyLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white py-3">
              <h4 class="modal-title fs-1" id="payment_historyLabel">Payment History</h4>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
              <!-- Payment Details in Table Format -->
              <div class="row mb-4">
                <div class="col-12">
                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Bank Type</th>
                        <th>Reference No.</th>
                        <th>Proof of Payment</th>
                      </tr>
                    </thead>
                    <tbody id="payment-history-body">
                      <!-- Rows will be dynamically inserted here -->
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="modal-footer py-3">
              <button type="button" class="btn btn-secondary btn-lg px-4 fs-3" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Upload Payment Modal -->
      <div class="modal fade" id="uploadPaymentModal" tabindex="-1" aria-labelledby="uploadPaymentModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-sm">
          <div class="modal-content shadow border-0 rounded-4">

            <!-- Header -->
            <div class="modal-header bg-primary text-white rounded-top-4 py-2">
              <h6 class="modal-title" id="uploadPaymentModalLabel">Upload Payment</h6>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Form -->
            <form action="upload_payment.php" method="POST" enctype="multipart/form-data">

              <!-- Body -->
              <div class="modal-body py-3">

                <label for="payment_excel" class="form-label fw-semibold mb-1">
                  Select Excel File
                </label>

                <input type="file" class="form-control form-control-sm" name="payment_excel" id="payment_excel"
                  accept=".xls,.xlsx" required>

                <small class="text-muted">
                  Accepted file types: .xls, .xlsx
                </small>

              </div>

              <!-- Footer -->
              <div class="modal-footer py-2">
                <button type="submit" name="upload_payment" class="btn btn-primary btn-sm">
                  Upload
                </button>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                  Cancel
                </button>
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

  <script src="fetch-payment1.js"></script>

  <script src="upload_payment.js"></script>

  <script>
    function fetchDashboardTotals() {
      fetch("/msp/DB/fetch_data/fetch_merchant_count.php")
        .then(response => response.json())
        .then(data => {
          if (data.success && data.data && data.data.totals) {
            const totals = data.data.totals;

            document.getElementById("totals-display").innerText =
              `Active - ${totals.active} || ` +
              `PBI - ${totals.pbi} || ` +
              `PUI - ${totals.pui} || ` +
              `Due - ${totals.due} || ` +
              `Overdue - ${totals.overdue}`;

          }
        })
        .catch(error => {
          console.error("Error fetching dashboard data:", error);
        });
    }
    
    // Fetch on page load
    document.addEventListener("DOMContentLoaded", fetchDashboardTotals);

    // Optional auto-refresh every 60s
    setInterval(fetchDashboardTotals, 60000);

  </script>
 
  <!-- default Payment Date to current date -->
<script>
    const paidModal = document.getElementById('paidModal');

    paidModal.addEventListener('shown.bs.modal', function () {
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('payment_date').value = today;

      populateBankPaymentList();
    });

</script>

<script>
      // Populate dropdowns
      async function populateBankPaymentList() {
        console.log('--populateBankPaymentList--');

        const select = document.getElementById('bank_type');

        try {
            const response = await handleViewAdvanceDetail("View", "Bank Payment Type List", "");

            select.innerHTML = '<option value="">-- Select --</option>';

            response.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.code;     
                opt.textContent = item.description; 
                select.appendChild(opt);
            });

        } catch (error) {
            console.error("Error loading Bank Payment Type list:", error);
            select.innerHTML = '<option value="">Failed to load</option>';
        }
    }
  </script>

</body>

</html>