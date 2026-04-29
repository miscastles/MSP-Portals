<?php require '../../DB/roleaccess/financeaccess.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Finance Dashboard</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <link
        rel="icon"
        href="assets/img/castles_logo1.png"
        type="image/x-icon" />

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
            active: function() {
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
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="finance-dashboard1.php" class="logo">
                        <img src="assets/img/castles_logo1.png"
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
                        <li class="nav-item active">
                            <a href="finance-dashboard1.php">
                                <i class="fas fa-chart-line"></i>
                                <p>Revenue</p>
                            </a>
                        </li>
                        <li class="nav-item ">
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
                            <img src="assets/img/kaiadmin/logo_light.svg"
                                alt="navbar brand"
                                class="navbar-brand"
                                height="20" />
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
                                <a class="dropdown-toggle profile-pic"
                                    data-bs-toggle="dropdown"
                                    href="#"
                                    aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="assets/img/profile.jpg"
                                            alt="..."
                                            class="avatar-img rounded-circle" />
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7">Hi,</span>
                                        <span class="fw-bold">Finance</span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <a class="dropdown-item" href="/msp/DB/Login/logout.php">Logout</a>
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
                            <h1 class="fw-bold mb-3">Revenue Dashboard</h1>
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
                                    <?php for ($y = date('Y'); $y >= 2022; $y--): ?>
                                        <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>>
                                            <?= $y ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                        </div>
                    </div>

                    <!-- Finance Summary Cards -->
                    <div class="row">
                        <!-- Total Revenue -->
                        <div class="col-sm-6 col-md-3">
                            <div class="card card-pricing card-pricing-focus card-primary">
                                <div class="card-header">
                                    <h1 class="2">Total Installed Merchants Revenue</h1>

                                    <div style="visibility: hidden;">Spacer</div>
                                    <div style="visibility: hidden;">Spacer</div>

                                    <div class="card-price">
                                        <span class="price" id="total-revenue">Loading...</span>
                                    </div>
                                </div>
                                <div class="card-body" hidden>
                                    <ul class="specification-list" id="monthly-revenue">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>View Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 3 Months Advanced Total Revenue -->
                        <div class="col-sm-6 col-md-3">
                            <div class="card card-pricing card-pricing-focus card-warning">
                                <div class="card-header">
                                    <h1 class="2">3 Months Advanced Total Revenue</h1>

                                    <div style="visibility: hidden;">Spacer</div>
                                    <div style="visibility: hidden;">Spacer</div>

                                    <div class="card-price">
                                        <span class="price" id="3months-total-revenue">Loading...</span>
                                    </div>
                                </div>
                                <div class="card-body" hidden>
                                    <ul class="specification-list" id="3months-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>View Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 12 Months Advanced Total Revenue -->
                        <div class="col-sm-6 col-md-3">
                            <div class="card card-pricing card-pricing-focus card-success">
                                <div class="card-header">
                                    <h1 class="2">12 Months Advanced Total Revenue</h1>

                                    <div style="visibility: hidden;">Spacer</div>
                                    <div style="visibility: hidden;">Spacer</div>

                                    <div class="card-price">
                                        <span class="price" id="12months-total-revenue">Loading...</span>
                                    </div>
                                </div>
                                <div class="card-body" hidden>
                                    <ul class="specification-list" id="12months-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>View Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 24 Months Advanced Total Revenue -->
                        <div class="col-sm-6 col-md-3">
                            <div class="card card-pricing card-pricing-focus card-info">
                                <div class="card-header">
                                    <h1 class="2">24 Months Advanced Total Revenue</h1>

                                    <div style="visibility: hidden;">Spacer</div>
                                    <div style="visibility: hidden;">Spacer</div>

                                    <div class="card-price">
                                        <span class="price" id="24months-total-revenue">Loading...</span>
                                    </div>
                                </div>
                                <div class="card-body" hidden>
                                    <ul class="specification-list" id="24months-monthly">
                                        <!-- Monthly data will be inserted here by JavaScript -->
                                    </ul>
                                </div>
                                <div class="card-footer" hidden>
                                    <button class="btn btn-light w-100">
                                        <b>View Details</b>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 24 Months Advanced Total Revenue -->
                        <div class="row justify-content-around">
                            <div class="col-4">
                                <div class="card card-pricing card-pricing-focus card-secondary">
                                    <div class="card-header">
                                        <h1 class="2">Outright Total Revenue</h1>

                                        <div style="visibility: hidden;">Spacer</div>
                                        <div style="visibility: hidden;">Spacer</div>

                                        <div class="card-price">
                                            <span class="price" id="24months-total-revenue">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="card-body" hidden>
                                        <ul class="specification-list" id="24months-monthly">
                                            <!-- Monthly data will be inserted here by JavaScript -->
                                        </ul>
                                    </div>
                                    <div class="card-footer" hidden>
                                        <button class="btn btn-light w-100">
                                            <b>View Details</b>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="card card-pricing card-pricing-focus card-info">
                                    <div class="card-header">
                                        <h1 class="2">Non-Rented Total Revenue</h1>

                                        <div style="visibility: hidden;">Spacer</div>
                                        <div style="visibility: hidden;">Spacer</div>

                                        <div class="card-price">
                                            <span class="price" id="24months-total-revenue">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="card-body" hidden>
                                        <ul class="specification-list" id="24months-monthly">
                                            <!-- Monthly data will be inserted here by JavaScript -->
                                        </ul>
                                    </div>
                                    <div class="card-footer" hidden>
                                        <button class="btn btn-light w-100">
                                            <b>View Details</b>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row mt-4">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Revenue Trend</div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="revenueChart" style="width: 100%; height: 300px"></canvas>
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

        <!-- End Custom template -->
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetchRevenueData();
        });

        function fetchRevenueData() {
            fetch('/msp/DB/fetch_data/get_revenue_data.php')
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error('Error fetching data:', data.error);
                        return;
                    }

                    // Helper function with comma separators and NO decimals
                    function formatNumber(value, suffix = '') {
                        if (typeof value !== 'number') value = 0;

                        return new Intl.NumberFormat('en-US', {
                            maximumFractionDigits: 0
                        }).format(Math.round(value)) + suffix;
                    }

                    // Update total revenue
                    document.getElementById('total-revenue').textContent = `Php ${formatNumber(data.total_revenue)}`;

                    // Update 3 months advanced total revenue
                    document.getElementById('3months-total-revenue').textContent = `Php ${formatNumber(data.three_months_revenue)}`;

                    // Update 12 months advanced total revenue
                    document.getElementById('12months-total-revenue').textContent = `Php ${formatNumber(data.twelve_months_revenue)}`;

                    // Update 24 months advanced total revenue
                    document.getElementById('24months-total-revenue').textContent = `Php ${formatNumber(data.twentyfour_months_revenue)}`;

                    // Update monthly revenue lists
                    updateMonthlyRevenueList(data.monthly_revenue);

                    // Update chart data
                    updateRevenueChart(data.chart_data.labels, data.chart_data.data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function updateMonthlyRevenueList(monthlyRevenue) {
            const monthlyList = document.getElementById('monthly-revenue');
            const threeMonthsList = document.getElementById('3months-monthly');
            const twelveMonthsList = document.getElementById('12months-monthly');
            const twentyFourMonthsList = document.getElementById('24months-monthly');

            monthlyList.innerHTML = '';
            threeMonthsList.innerHTML = '';
            twelveMonthsList.innerHTML = '';
            twentyFourMonthsList.innerHTML = '';

            const formatWhole = value => new Intl.NumberFormat('en-US', {
                maximumFractionDigits: 0
            }).format(Math.round(value));

            monthlyRevenue.forEach(item => {
                const listItem = document.createElement('li');
                listItem.textContent = `${item.month}: Php ${formatWhole(item.amount)}`;
                monthlyList.appendChild(listItem);
            });

            for (let i = 0; i < Math.min(monthlyRevenue.length, 3); i++) {
                const listItem = document.createElement('li');
                listItem.textContent = `${monthlyRevenue[i].month}: Php ${formatWhole(monthlyRevenue[i].amount)}`;
                threeMonthsList.appendChild(listItem);
            }

            for (let i = 0; i < Math.min(monthlyRevenue.length, 12); i++) {
                const listItem = document.createElement('li');
                listItem.textContent = `${monthlyRevenue[i].month}: Php ${formatWhole(monthlyRevenue[i].amount)}`;
                twelveMonthsList.appendChild(listItem);
            }

            for (let i = 0; i < Math.min(monthlyRevenue.length, 24); i++) {
                const listItem = document.createElement('li');
                listItem.textContent = `${monthlyRevenue[i].month}: Php ${formatWhole(monthlyRevenue[i].amount)}`;
                twentyFourMonthsList.appendChild(listItem);
            }
        }

        function updateRevenueChart(labels, data) {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            const revenueChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Monthly Revenue',
                        data: data.map(v => Math.round(v)), // round input data
                        pointBorderColor: "#FFF",
                        pointBackgroundColor: "#1d7af3",
                        pointBorderWidth: 2,
                        pointHoverRadius: 4,
                        pointHoverBorderWidth: 1,
                        pointRadius: 4,
                        backgroundColor: "#1d7af3",
                        borderWidth: 1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : '';
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const monthSelect = document.getElementById('filterMonth');
            const yearSelect = document.getElementById('filterYear');

            function fetchRevenueData(month, year) {
                fetch(`/msp/DB/fetch_data/get_revenue_data.php?month=${month}&year=${year}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log(data); // For debugging

                        // Update revenue fields (ensure these IDs exist in your HTML)
                        document.getElementById('total-revenue').innerText = data.total_revenue.toLocaleString('en-PH', {
                            style: 'currency',
                            currency: 'PHP'
                        });
                        document.getElementById('3months-total-revenue').innerText = data.three_months_revenue.toLocaleString('en-PH', {
                            style: 'currency',
                            currency: 'PHP'
                        });
                        document.getElementById('12months-total-revenue').innerText = data.twelve_months_revenue.toLocaleString('en-PH', {
                            style: 'currency',
                            currency: 'PHP'
                        });
                        document.getElementById('24months-total-revenue').innerText = data.twentyfour_months_revenue.toLocaleString('en-PH', {
                            style: 'currency',
                            currency: 'PHP'
                        });
                    })
                    .catch(error => console.error('Error fetching revenue:', error));
            }

            function handleFilterChange() {
                const month = monthSelect.value;
                const year = yearSelect.value;
                fetchRevenueData(month, year);
            }

            monthSelect.addEventListener('change', handleFilterChange);
            yearSelect.addEventListener('change', handleFilterChange);

            // Initial load
            handleFilterChange();
        });
    </script>

</body>

</html>