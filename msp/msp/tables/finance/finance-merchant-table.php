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
  <!-- Add this to your HTML head section -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
      font-size: 1.1rem;
      /* Larger font for headers */
    }

    /* Table cells */
    #merchantTable td {
      /* font-size: 1.3rem; */
      /* Larger font for table content */
    }

    /* Modal content */
    .modal-body {
      font-size: 1.3rem;
    }

    /* Form controls */
    .form-control,
    .form-select {
      font-size: 1.3rem;
    }

    /* Headers */
    h3,
    h5 {
      font-size: 1.5rem;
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
      max-height: 1050px;
      /* Adjust as needed */
      overflow-y: auto;
    }
  </style>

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
            <li class="nav-item active submenu">
              <a href="finance-merchant-table.php">
                <i class="fas fa-table"></i>
                <p>Billing</p>
              </a>
            </li>
            <li class="nav-item">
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

              <button id="btnOpenInvoiceModal"
                class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 text-nowrap">
                <i class="bi bi-envelope-arrow-up"></i> Invoice Merchants
              </button>

              <button id="btnGenFailedEmailReport"
                class="btn btn-secondary btn-sm d-inline-flex align-items-center gap-1 text-nowrap">
                <i class="bi bi-envelope-arrow-up"></i> Bounced Emails
              </button>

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
            <table id="merchantTable" class="table table-bordered table-striped text-center"
              style="table-layout: auto;">
              <thead class="table-dark">
                <tr>
                  <th>ID</th>
                  <th>TID</th>
                  <th>MID</th>
                  <th style="min-width: 150px; white-space: nowrap;">Registered Name</th>
                  <th style="min-width: 150px; white-space: nowrap;">Merchant Name (DBA)</th>
                  <th>Terminal Model</th>
                  <th>Monthly Rental</th>
                  <th style="min-width: 125px; white-space: nowrap;">Due Date</th>
                  <th>Month(s) OVERDUE</th>
                  <th>Date Installed</th>
                  <th class="align-middle">
                    <select id="statusFilter" style="min-width: 25px; white-space: nowrap;">
                      <option value="">ALL STATUS</option>
                      <option value="PBI">PBI</option>
                      <option value="PUI">PUI</option>
                      <option value="ACTIVE">ACTIVE</option>
                      <option value="DUE">DUE</option>
                      <option value="OVERDUE">OVERDUE</option>
                      <!--<option value="WAIVED">WAIVED</option>-->
                    </select>
                  </th>
                  <!-- <th>Amount to Pay</th> -->
                  <th>Payment Status</th>
                  <th>Installation Status</th>
                  <th>Scheme</th>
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
        <div class="modal-dialog">
          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
              <h5 class="modal-title" id="billingModalLabel">Create Billing</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="billingForm" method="post">
              <div class="modal-body">
                <input type="hidden" name="citas_id" id="billing_merchant_id">

                <div class="mb-3">
                  <label for="start_date" class="form-label">Select Date</label>
                  <input type="date" class="form-control" name="start_date" id="start_date" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Terminal Model</label>
                  <input type="text" class="form-control" name="terminal_model" id="terminal_mdl">
                </div>

                <div class="mb-3">
                  <label class="form-label">Terminal Quantity</label>
                  <input type="text" class="form-control" name="terminal_quantity" id="terminal_qty">
                </div>

                <div class="mb-3">
                  <label class="form-label">Monthly Rental Amount</label>
                  <input type="text" class="form-control" name="monthly_rental" id="monthly_amount">
                </div>

                <div class="mb-3">
                  <label class="form-label">Rental Months</label>
                  <input type="text" class="form-control" name="months" id="rental_months">
                </div>

                <div class="mb-3">
                  <label class="form-label">Amount to Pay</label>
                  <input type="text" class="form-control" name="advance_rental_payment" id="advance_payment" readonly>
                </div>

                <div class="mb-3">
                  <label class="form-label text-muted">Note</label>
                  <p class="form-control-plaintext text-muted">
                    Billing period will begin after the advance months are consumed.
                  </p>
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

      <!-- Invoice Merchants Modal -->
      <div class="modal fade" id="invoiceMerchantsModal" tabindex="-1" aria-labelledby="invoiceModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" style="max-width: 1600px; max-height: 1400px;">
          <div class="modal-content shadow-lg border-0 rounded-4 h-100">
            <div class="modal-header bg-primary text-white rounded-top-4">
              <h2 class="modal-title" id="invoiceModalLabel">Merchants to Invoice</h2>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>

            <div class="modal-body overflow-hidden" style="height: calc(100% - 120px);">
              <div class="mb-3">
                <strong>These merchants are eligible for invoicing (DUE / OVERDUE):</strong>
                <medium class="text-muted ms-4">(All merchants shown below will be invoiced when you click Send)
                </medium>
              </div>

              <div class="table-responsive h-100" style="max-height: none; height: calc(100% - 40px);">
                <table class="table table-hover table-bordered table-sm">
                  <thead class="table-dark sticky-top">
                    <tr>
                      <th>TID</th>
                      <th>Merchant Name (DBA)</th>
                      <th>Monthly Rental</th>
                      <th>Due Date</th>
                    </tr>
                  </thead>
                  <tbody id="invoiceMerchantList">
                    <!-- Populated by JavaScript -->
                  </tbody>
                </table>
              </div>
            </div>

            <div class="modal-footer">
              <span class="me-auto fw-bold fs-4">Total Count: </span>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button id="btnExportMerchantList" class="btn btn-success">
                <i class="bi bi-send-fill"></i> Export
              </button>
            </div>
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

      fetch(`finance-fetch-merchant.php?search=${encodeURIComponent(search)}&page=${currentPage}&limit=${limit}&status=${encodeURIComponent(status)}`)
        .then(res => {
          if (!res.ok) throw new Error('Network response was not ok');
          return res.text();
        })
        .then(html => {
          document.getElementById('merchant-data').innerHTML = html;

          // Add event listeners to pagination buttons
          document.querySelectorAll('.pagination-btn').forEach(btn => {
            btn.addEventListener('click', function (e) {
              e.preventDefault();
              currentPage = parseInt(this.dataset.page);
              loadMerchants();
            });
          });
        })
        .catch(err => {
          console.error('Error:', err);
          document.getElementById('merchant-data').innerHTML = '<tr><td colspan="19" class="text-center py-4 text-danger">Error loading data</td></tr>';
        })
        .finally(() => {
          loading = false;
        });
    }

    // Add event listener for live filtering
    document.getElementById('statusFilter').addEventListener('change', () => {
      currentPage = 1; // Reset to first page when changing filters
      loadMerchants();
    });

    // Initialize with default limit of 100
    document.addEventListener('DOMContentLoaded', function () {
      document.getElementById('entriesSelect').value = '10'; // Set default to 100
      loadMerchants();
    });

    document.getElementById('searchInput').addEventListener('input', () => {
      currentPage = 1;
      loadMerchants();
    });

    document.getElementById('entriesSelect').addEventListener('change', () => {
      currentPage = 1;
      loadMerchants();
    });
  </script>

  <script>
    function openBillingModal(citasId) {
      document.getElementById('billing_merchant_id').value = citasId;

      // Fetch merchant data including start_billing_date
      fetch('finance-billing-creation.php', {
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
          if (!res.ok) {
            throw new Error('Network response was not ok');
          }
          return res.json();
        })
        .then(data => {
          if (data.error) {
            alert(data.error);
            return;
          }

          // Set form values
          document.getElementById('terminal_mdl').value = data.terminalmodel || '';
          document.getElementById('terminal_qty').value = data.termqty || '';
          document.getElementById('advance_payment').value = data.advrentalpayment || '';
          document.getElementById('monthly_amount').value = data.monthlyterminal || '';
          document.getElementById('rental_months').value = data.monthly || '';

          // Clear ONLY the date field (instead of setting it to today)
          document.getElementById('start_date').value = '';
        })
        .catch(err => {
          console.error('Error:', err);
          alert('Error loading merchant data. Please check console for details.');
        });

      const modal = new bootstrap.Modal(document.getElementById('billingModal'));
      modal.show();
    }

    // Function to calculate and update advance payment
    function calculateAdvancePayment() {
      const monthlyAmount = parseFloat(document.getElementById('monthly_amount').value) || 0;
      const rentalMonths = parseFloat(document.getElementById('rental_months').value) || 0;

      const advancePayment = monthlyAmount * rentalMonths;
      document.getElementById('advance_payment').value = advancePayment.toFixed(2);
    }

    // Add event listeners for live calculations
    document.getElementById('monthly_amount').addEventListener('input', calculateAdvancePayment);
    document.getElementById('rental_months').addEventListener('input', calculateAdvancePayment);

    // Billing form submission
    document.getElementById('billingForm').addEventListener('submit', function (e) {
      e.preventDefault();

      const form = e.target;
      const formData = new FormData(form);

      fetch('finance-billing-creation.php', {
        method: 'POST',
        body: formData
      })
        .then(res => res.text())
        .then(data => {
          alert(data);
          const modal = bootstrap.Modal.getInstance(document.getElementById('billingModal'));
          modal.hide();
          form.reset();
          loadMerchants(); // Refresh the table
        })
        .catch(err => {
          console.error('Error:', err);
          alert('Failed to create billing.');
        });
    });
  </script>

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

    // Open Invoice Modal & Load merchants
    document.getElementById('btnOpenInvoiceModal').addEventListener('click', function () {
      loadInvoiceCandidates();
      const modal = new bootstrap.Modal(document.getElementById('invoiceMerchantsModal'), { backdrop: false });
      modal.show();
    });

    // Load merchants eligible for invoicing
    function loadInvoiceCandidates() {
      // Adjust the endpoint/parameters according to your backend
      // Recommended: only DUE + OVERDUE merchants
      fetch('display_invoice.php')
        .then(res => res.text())
        .then(html => {
          // Set the table content
          document.getElementById('invoiceMerchantList').innerHTML = html;

          // Extract and display the total count
          const totalCountElement = document.querySelector('#invoiceMerchantList #total-count');
          if (totalCountElement) {
            const totalCount = totalCountElement.getAttribute('data-total');
            // Update the total count in the modal footer
            document.querySelector('.modal-footer .fw-bold.fs-4').textContent = `Total Count: ${totalCount}`;
          } else {
            document.querySelector('.modal-footer .fw-bold.fs-4').textContent = 'Total Count: 0';
          }
        })
        .catch(err => {
          console.error(err);
          document.getElementById('invoiceMerchantList').innerHTML =
            '<tr><td colspan="8" class="text-center text-danger py-4">Error loading merchants</td></tr>';
          document.querySelector('.modal-footer .fw-bold.fs-4').textContent = 'Total Count: 0';
        });
    }

    // Export to Excel function
    document.getElementById('btnExportMerchantList').addEventListener('click', function () {
      exportToExcel();
    });

    function exportToExcel() {
      // Get all merchant rows from the table
      const rows = document.querySelectorAll('#invoiceMerchantList tr');

      if (rows.length === 0) {
        alert('No merchants to export!');
        return;
      }

      // Create data array for Excel
      const data = [];

      // Add headers (2 columns instead of 3)
      data.push(['Merchant TID - Name (DBA)', 'Monthly Rental', 'Due Date']);

      // Add merchant data
      rows.forEach(row => {
        // Skip the hidden count div if it appears as a row
        if (row.querySelector('#total-count')) return;

        const cells = row.querySelectorAll('td');
        if (cells.length >= 4) {
          // Combine TID and merchant name
          const merchantInfo = cells[0].textContent.trim() + ' - ' + cells[1].textContent.trim();

          const rowData = [
            merchantInfo,  // Combined field
            cells[2].textContent.trim(),
            cells[3].textContent.trim()
          ];
          data.push(rowData);
        }
      });

      // Create worksheet
      const ws = XLSX.utils.aoa_to_sheet(data);

      // Auto-size columns
      const colWidths = [
        { wch: 40 },  // Merchant TID - Name (wider)
        { wch: 15 },  // Monthly Rental
        { wch: 12 }   // Due Date
      ];
      ws['!cols'] = colWidths;

      // Style the header row
      if (ws['!ref']) {
        const range = XLSX.utils.decode_range(ws['!ref']);
        for (let C = range.s.c; C <= range.e.c; ++C) {
          const address = XLSX.utils.encode_cell({ r: 0, c: C });
          if (!ws[address]) continue;
          ws[address].s = {
            font: { bold: true },
            fill: { fgColor: { rgb: "D3D3D3" } }
          };
        }
      }

      // Create workbook
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "Merchants");

      // Generate filename with current date
      const date = new Date().toISOString().split('T')[0];
      const filename = `Merchant_INVOICE_List_${date}.xlsx`;

      // Export the file
      XLSX.writeFile(wb, filename);
    }

    // Send Invoices to ALL displayed merchants
    // document.getElementById('btnSendInvoices').addEventListener('click', function () {
    //   if (!confirm('Send invoices to ALL merchants shown in this list?')) {
    //     return;
    //   }

    //   // Collect all merchant IDs from the table rows
    //   const rows = document.querySelectorAll('#invoiceMerchantList tr');
    //   const merchantIds = [];

    //   rows.forEach(row => {
    //     // Assuming your row has data-id="..." or the ID is in the first cell
    //     const idCell = row.cells[0]; // ID column
    //     if (idCell) {
    //       const id = idCell.textContent.trim();
    //       if (id && !isNaN(id)) {
    //         merchantIds.push(id);
    //       }
    //     }
    //   });

    //   if (merchantIds.length === 0) {
    //     alert('No merchants found to invoice.');
    //     return;
    //   }

    //   // Send to backend
    //   fetch('generate_invoice.php', {
    //     method: 'POST',
    //     headers: { 'Content-Type': 'application/json' },
    //     body: JSON.stringify({ merchants: merchantIds })
    //   })
    //     .then(res => res.json())
    //     .then(data => {
    //       if (data.success) {
    //         alert(`Invoices sent successfully to ${data.sent_count || merchantIds.length} merchant(s)`);
    //         bootstrap.Modal.getInstance(document.getElementById('invoiceMerchantsModal')).hide();
    //         loadMerchants(); // refresh main table if needed
    //       } else {
    //         alert('Error: ' + (data.message || 'Unknown error'));
    //       }
    //     })
    //     .catch(err => {
    //       console.error(err);
    //       alert('Failed to send invoices. Please try again.');
    //     });
    // });
  </script>

  <script>
    document.getElementById('btnGenFailedEmailReport').addEventListener('click', function () {
      window.location.href = '/msp/DB/fetch_data/get_email_report.php';
    });
  </script>

</body>

</html>