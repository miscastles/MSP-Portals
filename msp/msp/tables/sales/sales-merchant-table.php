<?php require '../../../../DB/roleaccess/salesaccess.php'; ?>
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
          <a href="../../forms/documentgenerator.php" class="logo">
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
            <li class="nav-item">
              <a href="../../forms/documentgenerator.php">
                <i class="fas fa-pen-square"></i>
                <p>Document Generator</p>
              </a>
            </li>
            <li class="nav-item active submenu">
              <a href="sales-merchant-table.php">
                <i class="fas fa-table"></i>
                <p>Merchant Status Table</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="sales-kpi-dashboard.php">
                <i class="fas fa-users"></i>
                <p>KPI Table</p>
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
            <a href="../../forms/documentgenerator.php" class="logo">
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
              <select id="entriesSelect" class="form-select form-select-sm w-auto">
                <!-- 
                <option value="100" selected>Show 100</option>
                <option value="10">Show 10</option>
                <option value="20">Show 20</option>
                <option value="30">Show 30</option>
                <option value="50">Show 50</option>
                -->
                <option value="10">Show 10</option>
              </select>
              <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search...">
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
                  <th class="align-middle">Terminal Model</th>
                  <th class="align-middle">Terminal Quantity</th>
                  <th class="align-middle">Months Paid</th>
                  <th class="align-middle">Monthly Rental</th>
                  <th class="align-middle">Advanced Rental Payment</th>
                  <th class="align-middle">Submitted By</th>
                  <th class="align-middle">Date Completed</th>
                  <th class="align-middle">Date Approved</th>
                  <th class="align-middle">Date Installed</th>
                  <th class="align-middle">Date Returned</th>
                  <th class="align-middle">Scheme</th>
                  <th class="align-middle">
                    <select id="statusFilter" style="min-width: 25px; white-space: nowrap;">
                      <option value="">ALL STATUS</option>
                      <option value="ACTIVE">ACTIVE</option>
                      <option value="PBI">PBI</option>
                      <option value="PUI">PUI</option>
                      <option value="APPROVED">APPROVED</option>
                      <option value="SUBMITTED">SUBMITTED</option>
                      <option value="ONBOARDED">ONBOARDED</option>
                      <option value="COMPLETED">COMPLETED</option>
                      <option value="DRAFT">DRAFT</option>
                      <option value="INCOMPLETE">INCOMPLETE</option>
                      <option value="RETURNED">RETURNED</option>
                      <option value="DECLINED">DECLINED</option>
                    </select>
                  </th>
                  <th class="align-middle">Action</th>
                  <th class="align-middle">Remarks</th>
                </tr>
              </thead>
              <tbody id="merchant-data">
                <!-- Data will load here -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Edit Modal -->
      <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
          <div class="modal-content" style="font-size: 1.1rem;">
            <div class="modal-header">
              <h5 class="modal-title" style="font-size: 1.5rem;">Edit Merchant Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
              <div class="modal-body" id="editModalBody" style="max-height: 130vh; overflow-y: auto;">
                <!-- Form content will be loaded via AJAX -->
                <div class="text-center">
                  <div class="spinner-border" role="status"></div>
                  <p>Loading form...</p>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success" style="font-size: 1.1rem;">Save Changes</button>
                <button type="button" class="btn btn-secondary" style="font-size: 1.1rem;"
                  data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Add Branch Modal -->
      <div class="modal fade" id="addbranchModal" tabindex="-1" aria-labelledby="addbranchModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
          <div class="modal-content" style="font-size: 1.1rem;">
            <div class="modal-header">
              <h5 class="modal-title" style="font-size: 1.5rem;">Additional Branch/Outlet</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addbranchForm" method="POST">
              <div class="modal-body" id="addbranchModalBody" style="max-height: 130vh; overflow-y: auto;">
                <!-- Form content will be loaded via AJAX -->
                <div class="text-center">
                  <div class="spinner-border" role="status"></div>
                  <p>Loading form...</p>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success" style="font-size: 1.1rem;">Add</button>
                <button type="button" class="btn btn-secondary" style="font-size: 1.1rem;"
                  data-bs-dismiss="modal">Cancel</button>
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

      console.log("search="+search);
      console.log("limit="+limit);
      console.log("search="+status);

      // display spinner
      document.getElementById('merchant-data').innerHTML = '<tr><td colspan="19" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>';
      
      fetch(`sales-fetch-merchant.php?search=${encodeURIComponent(search)}&page=${currentPage}&limit=${limit}&status=${encodeURIComponent(status)}`)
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

      setTimeout(() => {
        loadMerchants();
      }, 100);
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
    function openEditModal(merchantId, action) {
      // Redirect to edit_merchant.php with the merchantId as a URL parameter      
      let url = '/msp/DB/fetch_data/edit_merchant.php?id=' + merchantId;

      // Add optional parameter if provided
      if (action) {
        url += '&action=' + encodeURIComponent(action);
      }

      window.location.href = url;

    }

    function openaddbranchModal(merchantId) {
      // Redirect to add_branch.php with the merchantId as a URL parameter
      window.location.href = '/msp/DB/fetch_data/add_branch.php?id=' + merchantId;
    }
  </script>

  <script>
    function fetchDashboardTotals() {
      fetch("/msp/DB/fetch_data/fetch_merchant_count_sales.php")
        .then(response => response.json())
        .then(data => {
          if (data.success && data.data && data.data.totals) {
            const totals = data.data.totals;

            document.getElementById("totals-display").innerText =
              `On Boarded - ${totals.onboarded} || ` +
              `Completed - ${totals.completed} || ` +
              `Submitted - ${totals.submitted} || ` +
              `Returned - ${totals.returned} || ` +
              `Approved - ${totals.approved} || ` +
              `PBI - ${totals.pbi} || ` +
              `PUI - ${totals.pui}`;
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

  <script>
    // Check for success parameter and reload
    document.addEventListener('DOMContentLoaded', function () {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.has('success') && urlParams.get('success') === 'PULL OUT') {
        // Remove the parameter from URL without refreshing
        window.history.replaceState({}, document.title, window.location.pathname);

        // Reload the merchant data
        loadMerchants();

        // Optional: Show a success message
        alert('Merchant status updated to PULL OUT successfully!');
      }
    });

    // Check for success parameter and reload
    document.addEventListener('DOMContentLoaded', function () {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.has('success') && urlParams.get('success') === 'PULLED OUT') {
        // Remove the parameter from URL without refreshing
        window.history.replaceState({}, document.title, window.location.pathname);

        // Reload the merchant data
        loadMerchants();

        // Optional: Show a success message
        alert('Merchant status updated to PULLED OUT successfully!');
      }
    });
  </script>

  <script>
    // Global variables to track current remarks
    let currentRemarksData = null;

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

    // Function to remove remarks
    // function removeRemarks() {
    //   if (!currentRemarksData && !document.getElementById('remarks_citas_id').value) {
    //     alert('No remarks selected for removal');
    //     return;
    //   }

    //   const citasId = currentRemarksData ? currentRemarksData.citas_id : document.getElementById('remarks_citas_id').value;

    //   if (!confirm('Are you sure you want to remove these remarks?')) {
    //     return;
    //   }

    //   const formData = new FormData();
    //   formData.append('citas_id', citasId);
    //   formData.append('action', 'remove');

    //   fetch('update_remarks.php', {
    //     method: 'POST',
    //     body: formData
    //   })
    //     .then(response => response.json())
    //     .then(data => {
    //       if (data.success) {
    //         alert('Remarks removed successfully!');

    //         // Close any open modals
    //         const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewRemarksModal'));
    //         if (viewModal) viewModal.hide();

    //         const addModal = bootstrap.Modal.getInstance(document.getElementById('addRemarksModal'));
    //         if (addModal) addModal.hide();

    //         // Refresh the table
    //         loadMerchants();
    //       } else {
    //         alert('Error: ' + (data.message || 'Failed to remove remarks'));
    //       }
    //     })
    //     .catch(error => {
    //       console.error('Error:', error);
    //       alert('Failed to remove remarks. Please try again.');
    //     });
    // }

    // Handle add/edit remarks form submission
    document.getElementById('addRemarksForm').addEventListener('submit', function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const submitButton = this.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;

      // Show loading spinner
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
      submitButton.disabled = true;

      fetch('/msp/msp/msp/tables/admin/update_remarks.php', {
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

    function confirmDelete(merchantId, event) {
      const confirmation = confirm("Are you sure you want to delete this merchant?");

      if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('delete_status.php?merchant_id=' + merchantId)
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
                alert('Merchant status updated to DELETED successfully!');
              } else {
                alert('Error: ' + (result.data.message || 'Unknown error'));
                event.target.innerHTML = originalText;
                event.target.disabled = false;
              }
            } else if (result.text) {
              // Handle non-JSON response (legacy behavior)
              if (result.ok) {
                loadMerchants();
                alert('Merchant status updated to DELETED successfully!');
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
</body>

</html>