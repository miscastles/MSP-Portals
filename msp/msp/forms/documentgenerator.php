<?php 
require '../../../DB/roleaccess/salesaccess.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Document Generator</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="../assets/img/castles_logo1.png" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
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
                urls: ["../assets/css/fonts.min.css"],
            },
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <style>
        .remove-btn {
            margin-left: 10px;
        }
    </style>

    <!-- CSS Files -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="../assets/css/demo.css" />
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="documentgenerator.php" class="logo">
                        <img src="../assets/img/castles_logo1.png" alt="navbar brand" class="navbar-brand"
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
                        <li class="nav-item active submenu">
                            <a href="documentgenerator.php">
                                <i class="fas fa-pen-square"></i>
                                <p>Document Generator</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../tables/sales/sales-merchant-table.php">
                                <i class="fas fa-table"></i>
                                <p>Merchant Status Table</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../tables/sales/sales-kpi-dashboard.php">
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
                        <a href="../index.html" class="logo">
                            <img src="../assets/img/castles_logo1.png" alt="navbar brand" class="navbar-brand" />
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
                        <nav
                            class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                        </nav>

                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">

                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                                    aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="../assets/img/profile.jpg" alt="..."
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
                        <h3 class="fw-bold mb-3">Merchant Onboarding Portal</h3>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="generate.php" method="post">
                                        <div class="row">
                                            <!-- Card: CITAS Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">CITAS Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="document_no">Document No:</label>
                                                                    <input type="text" id="document_no"
                                                                        name="document_no" readonly
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="employee_name"
                                                                        class="form-label">Castles Employee Name</label>
                                                                    <input type="text" id="employee_name"
                                                                        name="employee_name" class="form-control"
                                                                        placeholder="Castles Employee Name" readonly
                                                                        value="<?php
                                                                        if (isset($_SESSION['fullname'])) {
                                                                            echo htmlspecialchars($_SESSION['fullname']);
                                                                        } else {
                                                                            echo "";
                                                                        }
                                                                        ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Mobile No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="employee_mobile" placeholder="Mobile No." value="<?php
                                                                        if (isset($_SESSION['contactNo'])) {
                                                                            echo htmlspecialchars($_SESSION['contactNo']);
                                                                        } else {
                                                                            echo "";
                                                                        }
                                                                        ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label
                                                                        for="employee_designation">Designation</label>
                                                                    <select class="form-control"
                                                                        name="employee_designation"
                                                                        id="employee_designation">
                                                                        <option value="CITAS - MSO">CITAS - MSO</option>
                                                                        <option value="CITAS - Telesales">CITAS -
                                                                            Telesales</option>
                                                                        <option value="CITAS - ISA">CITAS - ISA</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Email</label>
                                                                    <input type="email" class="form-control"
                                                                        name="employee_email" placeholder="Email" value="<?php
                                                                        if (isset($_SESSION['email'])) {
                                                                            echo htmlspecialchars($_SESSION['email']);
                                                                        } else {
                                                                            echo "";
                                                                        }
                                                                        ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Terminal Model</label>
                                                                    <input type="text" class="form-control"
                                                                        name="terminal_model"
                                                                        placeholder="Terminal Model">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Terminal Quantity</label>
                                                                    <input type="number" class="form-control"
                                                                        name="terminal_quantity"
                                                                        placeholder="Terminal Quantity" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Months</label>
                                                                    <select class="form-control" name="months">
                                                                        <option value="" disabled selected>Select
                                                                        </option>
                                                                        <option value="3">3</option>
                                                                        <option value="6">6</option>
                                                                        <option value="12">12 - (2 months free)</option>
                                                                        <option value="24">24 - (4 months free)</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Monthly Terminal Rental</label>
                                                                    <input type="text" id="monthly_rental"
                                                                        class="form-control" name="monthly_rental"
                                                                        >
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Outright / Non-Rented: Amount</label>
                                                                    <input type="text" class="form-control"
                                                                        name="other_scheme" placeholder="Amount to Pay">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Scheme Type</label>
                                                                    <select class="form-control" name="scheme">
                                                                        <option value="1">Rented</option>
                                                                        <option value="2">Non-Rented</option>
                                                                        <option value="3">Outright</option>
                                                                        <option value="4">QR Standee</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>ADA Type</label>
                                                                    <select class="form-control" name="ada_type">
                                                                        <option value="2">ADA</option>
                                                                        <option value="1">Non-ADA</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Date Submitted</label>
                                                                    <input type="date" class="form-control"
                                                                        name="date_submitted"
                                                                        id="date_submitted"
                                                                        placeholder="Date Submitted">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: Business Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">Business Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Business Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="business_name"
                                                                        placeholder="Business Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>DBA Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="dba_name" placeholder="DBA Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Business Address</label>
                                                                    <input type="text" class="form-control"
                                                                        name="business_address"
                                                                        placeholder="Business Address">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Business Barangay</label>
                                                                    <input type="text" class="form-control"
                                                                        name="business_barangay"
                                                                        placeholder="Business Barangay">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Business City</label>
                                                                    <input type="text" class="form-control"
                                                                        name="business_city"
                                                                        placeholder="Business City">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Business Province</label>
                                                                    <input type="text" class="form-control"
                                                                        name="business_province"
                                                                        placeholder="Business Province">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <div
                                                                        class="d-flex align-items-center justify-content-between">
                                                                        <label>Mailing Address</label>
                                                                        <div class="form-check">
                                                                            <input type="checkbox"
                                                                                class="form-check-input"
                                                                                id="sameAsBusinessAddress">
                                                                            <label class="form-check-label"
                                                                                for="sameAsBusinessAddress">Same as
                                                                                Business Address</label>
                                                                        </div>
                                                                    </div>
                                                                    <input type="text" class="form-control"
                                                                        name="mailing_address"
                                                                        placeholder="Mailing Address">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Zip Code</label>
                                                                    <input type="text" class="form-control"
                                                                        name="business_zip_code" placeholder="Zip Code">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>TIN ID</label>
                                                                    <input type="text" class="form-control"
                                                                        name="tin_id" placeholder="TIN ID">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Date of Registration</label>
                                                                    <input type="date" class="form-control"
                                                                        name="date_of_reg" placeholder="Date of Reg">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Country</label>
                                                                    <input type="text" class="form-control"
                                                                        name="country" placeholder="Country">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Business Phone No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="business_phone"
                                                                        placeholder="Business Phone No.">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Business Email</label>
                                                                    <input type="email" class="form-control"
                                                                        name="business_email"
                                                                        placeholder="Business Email">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Form of Business</label>
                                                                    <select class="form-control"
                                                                        name="form_of_business">
                                                                        <option value="Sole Proprietorship">Sole
                                                                            Proprietorship</option>
                                                                        <option value="Stock Corporation">Stock
                                                                            Corporation </option>
                                                                        <option value="Publicly-listed">Publicly-listed
                                                                        </option>
                                                                        <option value="Private">Private</option>
                                                                        <option value="Non-Stock Corporation">Non-Stock
                                                                            Corporation </option>
                                                                        <option value="Foundations">Foundations</option>
                                                                        <option value="Associations">Associations
                                                                        </option>
                                                                        <option value="Religous Organization">Religous
                                                                            Organization</option>
                                                                        <option value="Partnership">Partnership</option>
                                                                        <option value="Cooperative">Cooperative</option>
                                                                        <option value="Registered Fund">Registered Fund
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>With Beneficial</label>
                                                                    <select class="form-control" name="with_beneficial">
                                                                        <option value="None">None</option>
                                                                        <option value="Yes">Yes</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Product / Services</label>
                                                                    <input type="text" class="form-control"
                                                                        name="products_services"
                                                                        placeholder="Product / Services">
                                                                </div>
                                                            </div>
                                                            <!-- <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Cheque Address</label>
                                                                    <input type="text" class="form-control"
                                                                        name="chequeaddress"
                                                                        placeholder="Cheque Address">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Cheque Zip Code</label>
                                                                    <input type="text" class="form-control"
                                                                        name="chequezipcode"
                                                                        placeholder="Cheque Zip Code">
                                                                </div>
                                                            </div> -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: Merchant Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">Merchant Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merchant First Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_first_name"
                                                                        placeholder="Merchant First Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merchant Middle Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_middle_name"
                                                                        placeholder="Merchant Middle Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merchant Last Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_last_name"
                                                                        placeholder="Merchant Last Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Date of Birth</label>
                                                                    <input type="date" class="form-control"
                                                                        name="merchant_dob" placeholder="Date of Birth">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Place of Birth</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_pob"
                                                                        placeholder="Place of Birth">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Nationality</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_nationality"
                                                                        placeholder="Nationality">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merchant Address</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_address"
                                                                        placeholder="Merchant Address">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merchant Barangay</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_barangay"
                                                                        placeholder="Merchant Barangay">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merchant City</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_city"
                                                                        placeholder="Merchant City">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Zip Code</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_zip_code" placeholder="Zip Code">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merch Phone No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_phone"
                                                                        placeholder="Merch Phone No.">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Another Merch Phone No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merchant_phone1"
                                                                        placeholder="Merch Phone No.">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merch Designation</label>
                                                                    <input type="text" class="form-control"
                                                                        name="merch_designation"
                                                                        placeholder="Designation">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Source of Funds</label>
                                                                    <input type="text" class="form-control"
                                                                        name="source_of_funds"
                                                                        placeholder="Source of Funds">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Merchant Email</label>
                                                                    <input type="email" class="form-control"
                                                                        name="merchant_email"
                                                                        placeholder="Merchant Email">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Industry</label>
                                                                    <select class="form-control" name="industry">
                                                                        <option value="">-- Select Industry --</option>
                                                                        <option value="Drugstore">Drugstore</option>
                                                                        <option value="Gas Station">Gas Station</option>
                                                                        <option value="Supermarket">Supermarket</option>
                                                                        <option
                                                                            value="Cleaning Maintenance and Janitorial">
                                                                            Cleaning, Maintenance and Janitorial
                                                                        </option>
                                                                        <option value="Real Estate Agents and Managers">
                                                                            Real Estate Agents and Managers</option>
                                                                        <option value="Miscellaneous Food Shops">
                                                                            Miscellaneous Food Shops</option>
                                                                        <option value="Fast Food">Food</option>
                                                                        <option value="Appliances">Appliances</option>
                                                                        <option value="Regular Merchants">Regular
                                                                            Merchants</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" id="specific_industry_div"
                                                                style="display: none;">
                                                                <div class="form-group">
                                                                    <label>Specific Industry Type</label>
                                                                    <input type="text" class="form-control"
                                                                        name="specific_industry"
                                                                        placeholder="Specific Industry Type">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Title</label>
                                                                    <input type="text" class="form-control" name="title"
                                                                        placeholder="Title">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Bank Name</label>
                                                                    <select class="form-control" name="bank_name" id="bank_name">
                                                                        <option value="">Loading...</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <!-- Account No. (for Metro Bank only) -->
                                                            <div class="col-md-4" id="account_no_div">
                                                                <div class="form-group">
                                                                    <label>Account No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="account_no" placeholder="Account No.">
                                                                </div>
                                                            </div>

                                                            <!-- Other Account No. (for other banks) -->
                                                            <div class="col-md-4" id="other_account_no_div"
                                                                style="display: none;">
                                                                <div class="form-group">
                                                                    <label>Other Account No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="other_account_no"
                                                                        placeholder="Other Account No.">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>ID Type</label>
                                                                    <input type="text" class="form-control"
                                                                        name="id_type" placeholder="ID Type">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>ID No.</label>
                                                                    <input type="text" class="form-control" name="id_no"
                                                                        placeholder="ID No.">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Employed or Not?</label>
                                                                    <select class="form-control"
                                                                        name="employed_merchant" id="employed_merchant">
                                                                        <option value="Yes">Employed</option>
                                                                        <option value="No">Self-Employed</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Nature of Work</label>
                                                                    <input type="text" class="form-control"
                                                                        name="nature_of_work"
                                                                        placeholder="Nature of Work">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Name of Employer</label>
                                                                    <input type="text" class="form-control"
                                                                        name="employer_name"
                                                                        placeholder="Name of Employer">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Outside Affiliation</label>
                                                                    <input type="text" class="form-control"
                                                                        name="outside_affiliation"
                                                                        placeholder="Outside Affiliation">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>(TIN, SSS or GSIS)</label>
                                                                    <input type="text" class="form-control"
                                                                        name="tin_sss_gsis"
                                                                        placeholder="(TIN, SSS or GSIS)">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Contact Person</label>
                                                                    <input type="text" class="form-control"
                                                                        name="contact_person"
                                                                        placeholder="Contact Person">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Contact Person No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="contact_person_no"
                                                                        placeholder="Contact Person No.">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Contact Person Email</label>
                                                                    <input type="email" class="form-control"
                                                                        name="contact_person_email"
                                                                        placeholder="Contact Person Email">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Source of Wealth</label>
                                                                    <select class="form-control"
                                                                        name="source_of_wealth">
                                                                        <option value="Business">Business</option>
                                                                        <option value="Donation">Donation</option>
                                                                        <option value="Sales of Assets">Sales of Assets
                                                                        </option>
                                                                        <option value="Investment">Investment</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Size of Business</label>
                                                                    <select class="form-control"
                                                                        name="size_of_business">
                                                                        <option value="Micro">Micro</option>
                                                                        <option value="Small">Small</option>
                                                                        <option value="Medium">Medium</option>
                                                                        <option value="Large">Large</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Types of products and services to be availed
                                                                        from the bank</label>
                                                                    <select class="form-control"
                                                                        name="types_of_product">
                                                                        <option value="Savings Account">Savings Account
                                                                        </option>
                                                                        <option value="Prepaid Card">Prepaid Card
                                                                        </option>
                                                                        <option value="Payroll">Payroll</option>
                                                                        <option value="Private Banking">Private Banking
                                                                        </option>
                                                                        <option value="Safety Deposit">Safety Deposit
                                                                        </option>
                                                                        <option value="Treasury">Treasury</option>
                                                                        <option value="Time Deposit">Time Deposit
                                                                        </option>
                                                                        <option value="Commercial Loans">Commercial
                                                                            Loans</option>
                                                                        <option value="Credit Card">Credit Card</option>
                                                                        <option value="Cash Management">Cash Management
                                                                        </option>
                                                                        <option value="Trust">Trust</option>
                                                                        <option value="Personal Management">Personal
                                                                            Management</option>
                                                                        <option value="Asset Management">Asset
                                                                            Management</option>
                                                                        <option value="Fiduciary Services">Fiduciary
                                                                            Services</option>
                                                                        <option value="Remittance">Remittance</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>US Person</label>
                                                                    <select class="form-control" name="us_person">
                                                                        <option value="No">No</option>
                                                                        <option value="US Person">US Person</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Expected Frequency</label>
                                                                    <select class="form-control"
                                                                        name="expected_frequency">
                                                                        <option value="Five">Five</option>
                                                                        <option value="Six">Six</option>
                                                                        <option value="Ten">Ten</option>
                                                                        <option value="Morethan 15">Morethan 15</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Average Amount</label>
                                                                    <select class="form-control" name="average_amount">
                                                                        <option value="Below 500k">Below 500k</option>
                                                                        <option value="501k - 5M">501k - 5M</option>
                                                                        <option value="5.1M - 20M">5.1M - 20M</option>
                                                                        <option value="20M+">20M+</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Purpose of Account of Account Opening</label>
                                                                    <select class="form-control"
                                                                        name="purpose_of_account">
                                                                        <option value="Payment for Vendor">Payment for
                                                                            Vendor</option>
                                                                        <option value="Customer Transaction">Customer
                                                                            Transaction</option>
                                                                        <option
                                                                            value="Parent Company / Subsidary / Affiliate">
                                                                            Parent Company / Subsidary / Affiliate
                                                                        </option>
                                                                        <option value="Operations-related Transaction">
                                                                            Operations-related Transaction</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Modes of Depositing Funds</label>
                                                                    <select class="form-control"
                                                                        name="modes_of_depositing">
                                                                        <option value="Cash Deposit">Cash Deposit
                                                                        </option>
                                                                        <option value="Check">Check</option>
                                                                        <option value="Manager's Check">Manager's Check
                                                                        </option>
                                                                        <option value="Online Banking">Online Banking
                                                                        </option>
                                                                        <option value="Remittance">Remittance</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Mode of Delivery for Monthly Bank
                                                                        Statement</label>
                                                                    <select class="form-control"
                                                                        name="mode_of_delivery">
                                                                        <option value="NA">N/A</option>
                                                                        <option value="Electronic">Electronic</option>
                                                                        <option value="Mail">Mail</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Secondary License</label>
                                                                    <select class="form-control"
                                                                        name="secondary_license">
                                                                        <option value="No">No</option>
                                                                        <option value="Yes">Yes</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Public Position Related</label>
                                                                    <select class="form-control"
                                                                        name="public_position_related">
                                                                        <option value="None">None</option>
                                                                        <option value="Activity Authorized Signatory">
                                                                            Activity Authorized Signatory</option>
                                                                        <option value="Director/Trustee">
                                                                            Director/Trustee</option>
                                                                        <option value="Primary Officer">Primary Officer
                                                                        </option>
                                                                        <option value="Stockholder">Stockholder</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Family Position Related</label>
                                                                    <select class="form-control"
                                                                        name="family_position_related">
                                                                        <option value="None">None</option>
                                                                        <option value="Activity Authorized Signatory">
                                                                            Activity Authorized Signatory</option>
                                                                        <option value="Director/Trustee">
                                                                            Director/Trustee</option>
                                                                        <option value="Primary Officer">Primary Officer
                                                                        </option>
                                                                        <option value="Stockholder">Stockholder</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>PEP Position Related</label>
                                                                    <select class="form-control"
                                                                        name="pep_position_related">
                                                                        <option value="None">None</option>
                                                                        <option value="Activity Authorized Signatory">
                                                                            Activity Authorized Signatory</option>
                                                                        <option value="Director/Trustee">
                                                                            Director/Trustee</option>
                                                                        <option value="Primary Officer">Primary Officer
                                                                        </option>
                                                                        <option value="Stockholder">Stockholder</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Branch Referral</label>
                                                                    <select class="form-control" name="branch_referral">
                                                                        <option value="No">No</option>
                                                                        <option value="Yes">Yes</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Request Type</label>
                                                                    <select class="form-control" name="request_type">
                                                                        <option value="New Merchant">New Merchant
                                                                        </option>
                                                                        <option value="Additional Location">Additional
                                                                            Location</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Payment Grouping</label>
                                                                    <select class="form-control"
                                                                        name="payment_grouping">
                                                                        <option value="Consolidate">Consolidate</option>
                                                                        <option value="Individual Payment">Individual
                                                                            Payment</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: MDR Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="card-header">
                                                            <h4 class="card-title">MDR Details</h4>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>MasterCard, Visa, UPI, JCB (Domestic) - Buying
                                                                    Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_mastercard_domestic_b"
                                                                    placeholder="MasterCard, Visa, UPI, JCB" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>MasterCard, Visa, UPI, JCB (Domestic) - Selling
                                                                    Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_mastercard_domestic"
                                                                    placeholder="MasterCard, Visa, UPI, JCB">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>POS Plan</label>
                                                                <select class="form-control" name="pos_plan">
                                                                    <option value="Standard">Standard</option>
                                                                    <option value="Prepaid">Prepaid</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>MasterCard, Visa, UPI, JCB (International) -
                                                                    Buying Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_mastercard_international_b"
                                                                    placeholder="MasterCard, Visa, UPI, JCB" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>MasterCard, Visa, UPI, JCB (International) -
                                                                    Selling Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_mastercard_international"
                                                                    placeholder="MasterCard, Visa, UPI, JCB">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Installment Rate</label>
                                                                <select class="form-control" name="installment_rates">
                                                                    <option value="POS">POS</option>
                                                                    <option value="Online">Online</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>AMEX - Buying Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_amex_b" placeholder="AMEX" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>AMEX - Selling Rate</label>
                                                                <input type="text" class="form-control" name="mdr_amex"
                                                                    placeholder="AMEX">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Bancnet - Buying Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_bancnet_b" placeholder="Bancnet" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Bancnet - Selling Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_bancnet" placeholder="Bancnet">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Instapay QR PH - Buying Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_instapay_qrph_b"
                                                                    placeholder="Instapay QR PH" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Instapay QR PH - Selling Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_instapay_qrph"
                                                                    placeholder="Instapay QR PH">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>UnionPay - Buying Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_unionpay_b" placeholder="UnionPay"
                                                                    readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>UnionPay - Selling Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_unionpay" placeholder="UnionPay">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>WeChat - Buying Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_wechat_b" placeholder="WeChat" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>WeChat - Selling Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_wechat" placeholder="WeChat">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label></label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Alipay - Buying Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_alipay_b" placeholder="Alipay" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Alipay - Selling Rate</label>
                                                                <input type="text" class="form-control"
                                                                    name="mdr_alipay" placeholder="Alipay">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Add Signatory Buttons Section -->
                                            <div class="col-md-12 mb-4">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button id="addSignatory" class="btn btn-primary">
                                                            <i class="fas fa-plus"></i> Add Another Signatory
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Original Signatory Details Card -->
                                            <div class="col-md-12 mb-4 signatory-card original-card">
                                                <div class="card">
                                                    <div
                                                        class="card-header d-flex justify-content-between align-items-center">
                                                        <h4 class="card-title">Signatory Details - *(If same with Merchant Details do not input details)</h4>
                                                        <button type="button" class="btn btn-sm btn-danger remove-btn"
                                                            onclick="removeCard(this)">Remove</button>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Signatory Full Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_full_name"
                                                                        placeholder="Signatory Full Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Date of Birth</label>
                                                                    <input type="date" class="form-control"
                                                                        name="signatory_dob"
                                                                        placeholder="Date of Birth">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Place of Birth</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_pob"
                                                                        placeholder="Place of Birth">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Nationality</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_nationality"
                                                                        placeholder="Nationality">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Designation</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_designation"
                                                                        placeholder="Designation">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Signatory Full Address</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_address"
                                                                        placeholder="Signatory Full Address">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>(TIN, SSS or GSIS)</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_tin_sss_gsis"
                                                                        placeholder="(TIN, SSS or GSIS)">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Signatory Phone No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_phone"
                                                                        placeholder="Signatory Phone No.">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Signatory Email</label>
                                                                    <input type="email" class="form-control"
                                                                        name="signatory_email"
                                                                        placeholder="Signatory Email">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Industry</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_industry"
                                                                        placeholder="Industry">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Employed or Self-employed?</label>
                                                                    <select class="form-control"
                                                                        name="signatory_employed"
                                                                        id="signatory_employed">
                                                                        <option value="Employed">Employed</option>
                                                                        <option value="Selfemployed">Self-Employed
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Nature of Work</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_nature_of_work"
                                                                        placeholder="Nature of Work">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Name of Employer</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_employer_name"
                                                                        placeholder="Name of Employer">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Outside Affiliation</label>
                                                                    <input type="text" class="form-control"
                                                                        name="signatory_affiliation"
                                                                        placeholder="Outside Affiliation">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Container for additional signatories -->
                                            <div id="additionalSignatories"></div>

                                            <!-- Add Principal Managing Officer Buttons Section -->
                                            <div class="col-md-12 mb-4">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button id="addManagingOfficer" class="btn btn-primary">
                                                            <i class="fas fa-plus"></i> Add Another Managing Officer
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Original Principal Managing Officer Details Card -->
                                            <div class="col-md-12 mb-4 managing-officer-card original-card">
                                                <div class="card">
                                                    <div
                                                        class="card-header d-flex justify-content-between align-items-center">
                                                        <h4 class="card-title">Principal Managing Officer Details</h4>
                                                        <button class="btn btn-sm btn-danger remove-btn"
                                                            onclick="removeCard(this)">Remove</button>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Managing Full Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_full_name"
                                                                        placeholder="Managing Full Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Date of Birth</label>
                                                                    <input type="date" class="form-control"
                                                                        name="managing_dob" placeholder="Date of Birth">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Place of Birth</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_pob"
                                                                        placeholder="Place of Birth">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Nationality</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_nationality"
                                                                        placeholder="Nationality">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Designation</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_designation"
                                                                        placeholder="Designation">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Managing Full Address</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_address"
                                                                        placeholder="Managing Full Address">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>(TIN, SSS or GSIS)</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_tin_sss_gsis"
                                                                        placeholder="(TIN, SSS or GSIS)">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Signatory Phone No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_phone"
                                                                        placeholder="Signatory Phone No.">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Employed or Self-employed?</label>
                                                                    <select class="form-control"
                                                                        name="managing_employed" id="managing_employed">
                                                                        <option value="Employed">Employed</option>
                                                                        <option value="Selfemployed">Self-Employed
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Nature of Business</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_nature_of_business"
                                                                        placeholder="Nature of Business">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Nature of Work</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_nature_of_work"
                                                                        placeholder="Nature of Work">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Name of Employer</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_employer_name"
                                                                        placeholder="Name of Employer">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Outside Affiliation</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_affiliation"
                                                                        placeholder="Outside Affiliation">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Source of Funds</label>
                                                                    <input type="text" class="form-control"
                                                                        name="managing_source_of_funds"
                                                                        placeholder="Source of Funds">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Container for additional managing officers -->
                                            <div id="additionalManagingOfficers"></div>

                                            <!-- Card: Secretary Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">Secretary Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Secretary Full Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="secretary_full_name"
                                                                        placeholder="Secretary Full Name">
                                                                </div>
                                                            </div>
                                                            <!-- <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Secretary Citizen</label>
                                                                    <input type="text" class="form-control"
                                                                        name="secretary_age"
                                                                        placeholder="Secretary Age">
                                                                </div>
                                                            </div> -->
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Secretary Nationality</label>
                                                                    <input type="text" class="form-control"
                                                                        name="secretary_nationality"
                                                                        placeholder="Secretary Nationality">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Secretary Full Address</label>
                                                                    <input type="text" class="form-control"
                                                                        name="secretary_address"
                                                                        placeholder="Secretary Full Address">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: SPA Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">SPA Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>SPA Full Name</label>
                                                                    <input type="text" class="form-control"
                                                                        name="spa_full_name"
                                                                        placeholder="SPA Full Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>SPA ID</label>
                                                                    <input type="text" class="form-control"
                                                                        name="spa_id" placeholder="SPA ID">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>SPA ID No.</label>
                                                                    <input type="text" class="form-control"
                                                                        name="spa_id_no" placeholder="SPA ID No.">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-action d-flex align-items-center justify-content-end gap-2">
                                            <div class="col-auto">
                                                <label class="form-label mb-0 me-0">With signature or without?</label>
                                                <select class="form-select" name="signature_document" required>
                                                    <option value="" disabled selected>Select</option>
                                                    <option value="No">No</option>
                                                    <option value="Yes">Yes</option>
                                                </select>
                                            </div>

                                            <button type="submit" name="save" formaction="savetodatabase.php"
                                                class="btn btn-primary">
                                                Draft
                                            </button>

                                            <button type="submit" class="btn btn-success">
                                                Submit
                                            </button>
                                        </div>
                                    </form>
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
    <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="../assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="../assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="../assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="../assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="../assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="../assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="../assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Google Maps Plugin -->
    <script src="../assets/js/plugin/gmaps/gmaps.js"></script>

    <!-- Sweet Alert -->
    <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="../assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="../assets/js/setting-demo2.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let signatoryCounter = 0;
            let managingOfficerCounter = 0;

            // === Add Signatory ===
            document.getElementById('addSignatory').addEventListener('click', function (e) {
                e.preventDefault();

                if (signatoryCounter >= 1) {
                    alert("You can only add up to 1 additional signatory.");
                    return;
                }

                const originalCard = document.querySelector('.signatory-card.original-card');
                const newCard = originalCard.cloneNode(true);
                signatoryCounter++;

                newCard.classList.remove('original-card');
                newCard.id = `signatory-card-${signatoryCounter}`;

                const inputs = newCard.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.value = '';

                    if (input.name && input.name.startsWith('signatory_')) {
                        input.name = `signatory${signatoryCounter}_` + input.name.replace('signatory_', '');
                    }

                    if (input.id) {
                        input.id = input.id + '_' + signatoryCounter;
                    }
                });

                // Update the remove button
                const removeBtn = newCard.querySelector('.remove-btn');
                removeBtn.onclick = function () {
                    removeCard(newCard, 'signatory');
                };

                document.getElementById('additionalSignatories').appendChild(newCard);
            });

            // === Add Managing Officer ===
            document.getElementById('addManagingOfficer').addEventListener('click', function (e) {
                e.preventDefault();

                if (managingOfficerCounter >= 1) {
                    alert("You can only add 1 additional Principal Managing Officer.");
                    return;
                }

                const originalCard = document.querySelector('.managing-officer-card.original-card');
                const newCard = originalCard.cloneNode(true);
                managingOfficerCounter++;

                newCard.classList.remove('original-card');
                newCard.id = `managing-officer-card-${managingOfficerCounter}`;

                const inputs = newCard.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.value = '';

                    if (input.name && input.name.startsWith('managing_')) {
                        input.name = `managing${managingOfficerCounter}_` + input.name.replace('managing_', '');
                    }

                    if (input.id) {
                        input.id = input.id + '_' + managingOfficerCounter;
                    }
                });

                // Update the remove button
                const removeBtn = newCard.querySelector('.remove-btn');
                removeBtn.onclick = function () {
                    removeCard(newCard, 'managing');
                };

                document.getElementById('additionalManagingOfficers').appendChild(newCard);
            });

            // === Remove Card Logic ===
            function removeCard(card, type) {
                if (card.classList.contains('original-card')) {
                    alert("You cannot remove the original card.");
                    return;
                }

                card.remove();

                if (type === 'signatory' && signatoryCounter > 0) {
                    signatoryCounter--;
                } else if (type === 'managing' && managingOfficerCounter > 0) {
                    managingOfficerCounter--;
                }
            }

            // Prevent form submission for all remove buttons
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                });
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

    <script>
        document.getElementById("bank_name").addEventListener("change", function () {
    var selectedBank = this.value;
    var accountDiv = document.getElementById("account_no_div");
    var otherAccountDiv = document.getElementById("other_account_no_div");

    // Clear both account number fields when bank changes
    document.getElementById("account_no").value = "";
    document.getElementById("other_account_no").value = "";

    if (selectedBank === "metro-bank") {
        accountDiv.style.display = "block";
        otherAccountDiv.style.display = "none";
    } else {
        accountDiv.style.display = "none";
        otherAccountDiv.style.display = "block";
    }
});
    </script>

    <script>
        document.getElementById('sameAsBusinessAddress').addEventListener('change', function () {
            const mailingAddress = document.querySelector('input[name="mailing_address"]');
            const businessAddress = document.querySelector('input[name="business_address"]').value;
            const businessBarangay = document.querySelector('input[name="business_barangay"]').value;
            const businessCity = document.querySelector('input[name="business_city"]').value;
            const businessProvince = document.querySelector('input[name="business_province"]').value;

            if (this.checked) {
                // Combine all business address components into one string for the mailing address
                const fullAddress = `${businessAddress}, ${businessBarangay}, ${businessCity}, ${businessProvince}`;
                mailingAddress.value = fullAddress;
            } else {
                mailingAddress.value = '';
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            fetch("/msp/DB/fetch_data/get_last_id.php")
                .then(response => response.json())
                .then(data => {
                    if (data.next_id !== undefined) {
                        document.getElementById("document_no").value = data.next_id;
                    } else {
                        console.error("Invalid response format.");
                    }
                })
                .catch(error => {
                    console.error("Error fetching document ID:", error);
                });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const monthsSelect = document.querySelector('select[name="months"]');
            const monthlyRentalInput = document.getElementById('monthly_rental');

            monthsSelect.addEventListener('change', function () {
                switch (this.value) {
                    case '3':
                    case '6':
                        monthlyRentalInput.value = '900';
                        monthlyRentalInput.readOnly = false;
                        break;
                    case '12':
                    case '24':
                        monthlyRentalInput.value = '900';
                        monthlyRentalInput.readOnly = false;
                        break;
                    default:
                        monthlyRentalInput.value = '0';
                        monthlyRentalInput.readOnly = false;
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const industrySelect = document.querySelector('select[name="industry"]');
            const specificIndustryDiv = document.getElementById('specific_industry_div');
            const specificIndustryInput = document.querySelector('input[name="specific_industry"]');

            // Define MDR rates per industry
            const industryRates = {
                "Drugstore": {
                    mdr_mastercard_domestic_b: "0.90",
                    mdr_mastercard_domestic: "1.50",
                    mdr_mastercard_international_b: "0.90",
                    mdr_mastercard_international: "1.50",
                    mdr_amex_b: "0.90",
                    mdr_amex: "1.50",
                    mdr_bancnet_b: "0.90",
                    mdr_bancnet: "1.50",
                    mdr_instapay_qrph_b: "0.80",
                    mdr_instapay_qrph: "1.50",
                    mdr_unionpay_b: "0.80",
                    mdr_unionpay: "1.50",
                    mdr_wechat_b: "0.70",
                    mdr_wechat: "1.50",
                    mdr_alipay_b: "0.70",
                    mdr_alipay: "1.50"
                },
                "Gas Station": {
                    mdr_mastercard_domestic_b: "0.90",
                    mdr_mastercard_domestic: "1.50",
                    mdr_mastercard_international_b: "0.90",
                    mdr_mastercard_international: "1.50",
                    mdr_amex_b: "0.90",
                    mdr_amex: "1.50",
                    mdr_bancnet_b: "0.90",
                    mdr_bancnet: "1.50",
                    mdr_instapay_qrph_b: "0.80",
                    mdr_instapay_qrph: "1.50",
                    mdr_unionpay_b: "0.80",
                    mdr_unionpay: "1.50",
                    mdr_wechat_b: "0.70",
                    mdr_wechat: "1.50",
                    mdr_alipay_b: "0.70",
                    mdr_alipay: "1.50"
                },
                "Supermarket": {
                    mdr_mastercard_domestic_b: "1.00",
                    mdr_mastercard_domestic: "1.50",
                    mdr_mastercard_international_b: "1.00",
                    mdr_mastercard_international: "1.50",
                    mdr_amex_b: "1.00",
                    mdr_amex: "1.50",
                    mdr_bancnet_b: "1.00",
                    mdr_bancnet: "1.50",
                    mdr_instapay_qrph_b: "0.80",
                    mdr_instapay_qrph: "1.50",
                    mdr_unionpay_b: "0.80",
                    mdr_unionpay: "1.50",
                    mdr_wechat_b: "0.70",
                    mdr_wechat: "1.50",
                    mdr_alipay_b: "0.70",
                    mdr_alipay: "1.50"
                },
                "Cleaning Maintenance and Janitorial": {
                    mdr_mastercard_domestic_b: "1.30",
                    mdr_mastercard_domestic: "2.50",
                    mdr_mastercard_international_b: "1.30",
                    mdr_mastercard_international: "2.50",
                    mdr_amex_b: "1.30",
                    mdr_amex: "2.50",
                    mdr_bancnet_b: "1.30",
                    mdr_bancnet: "2.50",
                    mdr_instapay_qrph_b: "1.30",
                    mdr_instapay_qrph: "2.50",
                    mdr_unionpay_b: "1.30",
                    mdr_unionpay: "2.50",
                    mdr_wechat_b: "1.30",
                    mdr_wechat: "2.50",
                    mdr_alipay_b: "1.30",
                    mdr_alipay: "2.50"
                },
                "Real Estate Agents and Managers": {
                    mdr_mastercard_domestic_b: "1.30",
                    mdr_mastercard_domestic: "2.50",
                    mdr_mastercard_international_b: "1.30",
                    mdr_mastercard_international: "2.50",
                    mdr_amex_b: "1.30",
                    mdr_amex: "2.50",
                    mdr_bancnet_b: "1.30",
                    mdr_bancnet: "2.50",
                    mdr_instapay_qrph_b: "1.30",
                    mdr_instapay_qrph: "2.50",
                    mdr_unionpay_b: "1.30",
                    mdr_unionpay: "2.50",
                    mdr_wechat_b: "1.30",
                    mdr_wechat: "2.50",
                    mdr_alipay_b: "1.30",
                    mdr_alipay: "2.50"
                },
                "Miscellaneous Food Shops": {
                    mdr_mastercard_domestic_b: "1.80",
                    mdr_mastercard_domestic: "2.60",
                    mdr_mastercard_international_b: "1.80",
                    mdr_mastercard_international: "2.60",
                    mdr_amex_b: "1.80",
                    mdr_amex: "2.60",
                    mdr_bancnet_b: "1.80",
                    mdr_bancnet: "2.60",
                    mdr_instapay_qrph_b: "1.80",
                    mdr_instapay_qrph: "2.60",
                    mdr_unionpay_b: "1.80",
                    mdr_unionpay: "2.60",
                    mdr_wechat_b: "1.80",
                    mdr_wechat: "2.60",
                    mdr_alipay_b: "1.80",
                    mdr_alipay: "2.60"
                },
                "Food": {
                    mdr_mastercard_domestic_b: "1.80",
                    mdr_mastercard_domestic: "2.60",
                    mdr_mastercard_international_b: "1.80",
                    mdr_mastercard_international: "2.60",
                    mdr_amex_b: "1.80",
                    mdr_amex: "2.60",
                    mdr_bancnet_b: "1.80",
                    mdr_bancnet: "2.60",
                    mdr_instapay_qrph_b: "1.80",
                    mdr_instapay_qrph: "2.60",
                    mdr_unionpay_b: "1.80",
                    mdr_unionpay: "2.60",
                    mdr_wechat_b: "1.80",
                    mdr_wechat: "2.60",
                    mdr_alipay_b: "1.80",
                    mdr_alipay: "2.60"
                },
                "Appliances": {
                    mdr_mastercard_domestic_b: "1.90",
                    mdr_mastercard_domestic: "2.60",
                    mdr_mastercard_international_b: "1.90",
                    mdr_mastercard_international: "2.60",
                    mdr_amex_b: "1.90",
                    mdr_amex: "2.60",
                    mdr_bancnet_b: "1.90",
                    mdr_bancnet: "2.60",
                    mdr_instapay_qrph_b: "1.90",
                    mdr_instapay_qrph: "2.60",
                    mdr_unionpay_b: "1.90",
                    mdr_unionpay: "2.60",
                    mdr_wechat_b: "1.90",
                    mdr_wechat: "2.60",
                    mdr_alipay_b: "1.90",
                    mdr_alipay: "2.60"
                }
            };

            // Default high rates (for Regular Merchants or unspecified)
            const defaultRates = {
                mdr_mastercard_domestic_b: "2.20",
                mdr_mastercard_domestic: "3.00",
                mdr_mastercard_international_b: "2.20",
                mdr_mastercard_international: "3.00",
                mdr_amex_b: "2.20",
                mdr_amex: "3.00",
                mdr_bancnet_b: "2.20",
                mdr_bancnet: "3.00",
                mdr_instapay_qrph_b: "1.00",
                mdr_instapay_qrph: "3.00",
                mdr_unionpay_b: "2.20",
                mdr_unionpay: "3.00",
                mdr_wechat_b: "1.00",
                mdr_wechat: "3.00",
                mdr_alipay_b: "1.00",
                mdr_alipay: "3.00"
            };

            function applyMDRRates(rates) {
                Object.keys(rates).forEach(field => {
                    const input = document.querySelector(`input[name="${field}"]`);
                    if (input) {
                        input.value = rates[field];
                    }
                });
            }

            function updateIndustry() {
                const selected = industrySelect.value;

                // Show specific industry field only for Regular Merchants
                if (selected === "Regular Merchants") {
                    specificIndustryDiv.style.display = "block";
                    applyMDRRates(defaultRates); // Regular merchants = high rates
                } else {
                    specificIndustryDiv.style.display = "none";
                    specificIndustryInput.value = "";

                    if (industryRates[selected]) {
                        applyMDRRates(industryRates[selected]);
                    } else {
                        applyMDRRates(defaultRates);
                    }
                }
            }

            // Trigger on industry change
            industrySelect.addEventListener("change", updateIndustry);

            // Also trigger on specific industry input (optional: force high rate if typed)
            specificIndustryInput.addEventListener("input", function () {
                if (industrySelect.value === "Regular Merchants" && this.value.trim() !== "") {
                    applyMDRRates(defaultRates);
                }
            });

            // Initialize on page load
            updateIndustry();
        });

        // Call Bank Payment Type Listt population
        document.addEventListener("DOMContentLoaded", function() {
            populateBankPaymentList();
        });

    </script>

    <script>
      // Populate dropdowns
      async function populateBankPaymentList() {
        console.log('--populateBankPaymentList--');

        const select = document.getElementById('bank_name');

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

  <!-- default Date Submitted to current date -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
        const date_submitted = document.getElementById('date_submitted');
        if (date_submitted) {
            const today = new Date().toISOString().split('T')[0];
            date_submitted.value = today;
        }
    });
</script>

</body>

</html>