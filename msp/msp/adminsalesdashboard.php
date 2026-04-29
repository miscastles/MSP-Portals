<?php require '../../DB/roleaccess/adminaccess.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Castles MSP</title>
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
    <link rel="stylesheet" href="assets/css/demo.css" />

    <!-- Custom CSS to set font color to black -->
    <style>
        .page-inner h1.fw-bold.mb-3,
        .card-pricing h1,
        .card .card-title,
        .specification-list .name-specification,
        .specification-list .status-specification {
            color: #000000 !important;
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
                    <a href="adminsalesdashboard.php" class="logo">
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
                            <a href="adminsalesdashboard.php">
                                <i class="fas fa-home"></i>
                                <p>MSP Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="tables/admin/admin-merchant-table.php">
                                <i class="fas fa-user-friends"></i>
                                <p>Merchants</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="tables/admin/admin-activity-history.php">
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
                        <a href="adminsalesdashboard.php" class="logo">
                            <img src="assets/img/kaiadmin/castles_logo1.png" alt="navbar brand" class="navbar-brand"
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
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                                    aria-expanded="false">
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
                            <h1 class="fw-bold mb-3">MSP Dashboard</h1>
                        </div>
                        <div class="ms-md-3">
                            <select id="yearFilter" class="form-select">
                                <option value="">Select Year</option>
                                <!-- Years will be populated dynamically -->
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <!-- Total Completed Merchants Card -->
                        <div class="col">
                            <div class="card card-pricing card-pricing-focus card-secondary">
                                <div class="card-header">
                                    <h1 class="2">Completed Merchant Details</h1>
                                    <div class="card-price">
                                        <span class="price" id="completed-count">Loading...</span>
                                        <div class="text-muted small mt-1" id="completed-trend">
                                            <i class="fas fa-sync-alt fa-spin"></i> Updating...
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <ul class="specification-list" id="completed-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>See Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Total Submitted Merchants Card -->
                        <div class="col">
                            <div class="card card-pricing card-pricing-focus card-primary">
                                <div class="card-header">
                                    <h1 class="2">Submitted to Metrobank</h1>
                                    <div class="card-price">
                                        <span class="price" id="submitted-count">Loading...</span>
                                        <div class="text-muted small mt-1" id="submitted-trend">
                                            <i class="fas fa-sync-alt fa-spin"></i> Updating...
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <ul class="specification-list" id="submitted-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>See Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Total Approved Merchants Card -->
                        <div class="col">
                            <div class="card card-pricing card-pricing-focus card-success">
                                <div class="card-header">
                                    <h1 class="2">Approved by Metrobank</h1>
                                    <div class="card-price">
                                        <span class="price" id="approved-count">Loading...</span>
                                        <div class="text-muted small mt-1" id="approved-trend">
                                            <i class="fas fa-sync-alt fa-spin"></i> Updating...
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <ul class="specification-list" id="approved-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>See Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Total Returned Merchants Card -->
                        <div class="col">
                            <div class="card card-pricing card-pricing-focus card-warning">
                                <div class="card-header">
                                    <h1 class="2">Returned by Metrobank</h1>
                                    <div class="card-price">
                                        <span class="price" id="returned-count">Loading...</span>
                                        <div class="text-muted small mt-1" id="returned-trend">
                                            <i class="fas fa-sync-alt fa-spin"></i> Updating...
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <ul class="specification-list" id="returned-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>See Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Total Declined Merchants Card -->
                        <div class="col">
                            <div class="card card-pricing card-pricing-focus card-danger">
                                <div class="card-header">
                                    <h1 class="2">Declined by Metrobank</h1>
                                    <div class="card-price">
                                        <span class="price" id="declined-count">Loading...</span>
                                        <div class="text-muted small mt-1" id="declined-trend">
                                            <i class="fas fa-sync-alt fa-spin"></i> Updating...
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <ul class="specification-list" id="declined-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>See Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Merchant Status Distribution</div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="pieChart" style="width: 50%; height: 50%"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Monthly Merchant Activity</div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="barChart"></canvas>
                                    </div>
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
    <!--   Core JS Files   -->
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

    <!-- Sweet Alert -->
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <!--<script src="assets/js/setting-demo.js"></script>-->
    <script src="assets/js/demo.js"></script>
    <script>
        // Initialize charts
        let pieChart, barChart;
        let lastData = {};

        // Function to populate year filter
        function populateYearFilter() {
            const yearSelect = document.getElementById('yearFilter');
            const currentYear = new Date().getFullYear();
            const startYear = currentYear - 5; // Show last 5 years
            for (let year = currentYear; year >= startYear; year--) {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                yearSelect.appendChild(option);
            }
            // Set current year as default
            yearSelect.value = currentYear;
        }

        // Function to fetch dashboard data
        function fetchDashboardData(year = '') {
            // Show loading indicators
            document.querySelectorAll('.fa-sync-alt').forEach(icon => {
                icon.classList.add('fa-spin');
            });

            // Make AJAX request to your PHP endpoint with year parameter
            const url = year ? `/msp/DB/fetch_data/fetch_dashboard_data.php?year=${year}` : '/msp/DB/fetch_data/fetch_dashboard_data.php';
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateDashboard(data.data);
                        lastData = data.data;
                    } else {
                        console.error('Error fetching data:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                })
                .finally(() => {
                    // Remove loading indicators
                    document.querySelectorAll('.fa-sync-alt').forEach(icon => {
                        icon.classList.remove('fa-spin');
                    });
                });
        }

        // Function to update the dashboard with new data
        function updateDashboard(data) {
            // Update counters
            document.getElementById('submitted-count').textContent = data.totals.submitted;
            document.getElementById('approved-count').textContent = data.totals.approved;
            document.getElementById('completed-count').textContent = data.totals.completed;
            document.getElementById('returned-count').textContent = data.totals.returned;
            document.getElementById('declined-count').textContent = data.totals.declined;

            // Update trends
            updateTrend('submitted', data.totals.submitted, lastData.totals?.submitted);
            updateTrend('approved', data.totals.approved, lastData.totals?.approved);
            updateTrend('completed', data.totals.completed, lastData.totals?.completed);
            updateTrend('returned', data.totals.returned, lastData.totals?.returned);
            updateTrend('declined', data.totals.declined, lastData.totals?.declined);

            // Update monthly data
            updateMonthlyData('submitted', data.monthly.submitted);
            updateMonthlyData('approved', data.monthly.approved);
            updateMonthlyData('completed', data.monthly.completed);
            updateMonthlyData('returned', data.monthly.returned);
            updateMonthlyData('declined', data.monthly.declined);

            // Update charts
            updateCharts(data);
        }

        // Function to update trend indicators
        function updateTrend(type, current, previous) {
            const trendElement = document.getElementById(`${type}-trend`);

            if (!previous) {
                trendElement.innerHTML = '<span class="text-muted"></span>';
                return;
            }

            const diff = current - previous;
            let icon, text, colorClass;

            if (diff > 0) {
                icon = '<i class="fas fa-arrow-up text-success"></i>';
                text = `+${diff} since last update`;
            } else if (diff < 0) {
                icon = '<i class="fas fa-arrow-down text-danger"></i>';
                text = `${diff} since last update`;
            } else {
                icon = '<i class="fas fa-equals text-muted"></i>';
                text = `No change since last update`;
            }

            trendElement.innerHTML = `${icon} ${text}`;
        }

        // Function to update monthly data lists
        function updateMonthlyData(type, monthlyData) {
            const months = ['January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
            const listElement = document.getElementById(`${type}-monthly`);
            let html = '';

            monthlyData.forEach((count, index) => {
                html += `
                    <li>
                        <span class="name-specification">${months[index]}</span>
                        <span class="status-specification">${count}</span>
                    </li>
                `;
            });

            listElement.innerHTML = html;
        }

        // Function to update charts
        function updateCharts(data) {
            // Update pie chart if it exists
            if (pieChart) {
                pieChart.data.datasets[0].data = [
                    data.totals.completed,
                    data.totals.submitted,
                    data.totals.approved,
                    data.totals.declined,
                    data.totals.returned
                ];
                pieChart.update();
            } else {
                // Initialize pie chart
                const pieCtx = document.getElementById('pieChart').getContext('2d');
                pieChart = new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Completed', 'Submitted', 'Approved', 'Declined', 'Returned'],
                        datasets: [{
                            data: [
                                data.totals.completed,
                                data.totals.submitted,
                                data.totals.approved,
                                data.totals.declined,
                                data.totals.returned
                            ],
                            backgroundColor: [
                                'rgba(89, 0, 255, 0.7)',
                                'rgba(0, 102, 255, 0.7)',
                                'rgba(0, 255, 21, 0.7)',
                                'rgba(220, 53, 69, 0.7)',
                                'rgba(255, 193, 7, 0.7)'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            // Update bar chart if it exists
            if (barChart) {
                barChart.data.datasets[0].data = data.monthly.submitted;
                barChart.data.datasets[1].data = data.monthly.approved;
                barChart.update();
            } else {
                // Initialize bar chart
                const barCtx = document.getElementById('barChart').getContext('2d');
                barChart = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Submitted',
                            data: data.monthly.submitted,
                            backgroundColor: 'rgba(23, 125, 255, 0.7)'
                        },
                        {
                            label: 'Approved',
                            data: data.monthly.approved,
                            backgroundColor: 'rgba(40, 167, 69, 0.7)'
                        },
                        {
                            label: 'Returned',
                            data: data.monthly.returned,
                            backgroundColor: 'rgba(255, 193, 7, 0.7)'
                        }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        }

        // Initialize the dashboard when the page loads
        document.addEventListener('DOMContentLoaded', function () {
            // Populate year filter
            populateYearFilter();

            // Fetch initial data
            fetchDashboardData();

            // Set up auto-refresh (every 5 seconds)
            let refreshInterval = setInterval(() => fetchDashboardData(document.getElementById('yearFilter').value), 5000);

            // Add event listener for year filter change
            document.getElementById('yearFilter').addEventListener('change', function () {
                // Clear existing interval
                clearInterval(refreshInterval);
                // Fetch data for selected year
                fetchDashboardData(this.value);
                // Restart auto-refresh with selected year
                refreshInterval = setInterval(() => fetchDashboardData(this.value), 5000);
            });
        });
    </script>

    <script>
        window.addEventListener("storage", function (event) {
            if (event.key === "logged_out") {
                // Logout detected from another tab
                alert("You have been logged out from another tab.");
                window.location.href = "/msp/Login/Login/dist/pages/login-v1.php";
            }
        });
    </script>

</body>

</html>