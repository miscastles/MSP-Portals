<?php
// require($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/roleaccess/adminaccess.php');
// include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');
require_once __DIR__ . '/../roleaccess/adminaccess.php';
require_once __DIR__ . '/../connection.php';
$id = $_GET['id'] ?? '';

$data = [];

if ($id) {
    // Fetch data from all related tables
    $tables = ['business', 'citas', 'merchant1', 'merchant2', 'managing_officer', 'signatories', 'secretary', 'spa'];
    $joins = [
        'citas' => 'business.business_id = citas.citas_id',
        'merchant1' => 'merchant1.merchant1_id = business.business_id',
        'merchant2' => 'merchant2.merchant2_id = business.business_id',
        'managing_officer' => 'managing_officer.manager_id = business.business_id',
        'signatories' => 'signatories.signatory_id = business.business_id',
        'secretary' => 'secretary.sec_id = business.business_id',
        'spa' => 'spa.spa_id = business.business_id'
    ];

    $selectFields = [];
    foreach ($tables as $table) {
        $selectFields[] = "$table.*";
    }

    $query = "SELECT " . implode(", ", $selectFields) . " FROM business";
    foreach ($joins as $table => $joinCondition) {
        // Ensure 'business' is not included again in the joins
        if ($table !== 'business') {
            $query .= " LEFT JOIN $table ON $joinCondition";
        }
    }
    $query .= " WHERE business.business_id = ?";


    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
}

$validIndustries = [
    'Drugstore',
    'Gas Station',
    'Supermarket',
    'Cleaning Maintenance and Janitorial',
    'Real Estate Agents and Managers',
    'Miscellaneous Food Shops',
    'Fast Food',
    'Appliances',
    'Regular Merchants'
];

$industry = $data['merchindustry'] ?? '';

// if not in the list OR empty → default to Regular Merchants
if (!in_array($industry, $validIndustries, true)) {
    $industry = 'Regular Merchants';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Edit Merchant Details</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="/msp/msp/msp/assets/img/castles_logo1.png" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="/msp/msp/msp/assets/js/plugin/webfont/webfont.min.js"></script>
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
                urls: ["/msp/msp/msp/assets/css/fonts.min.css"],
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
    <link rel="stylesheet" href="/msp/msp/msp/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/msp/msp/msp/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="/msp/msp/msp/assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="/msp/msp/msp/assets/css/demo.css" />
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="" class="logo">
                        <img src="/msp/msp/msp/assets/img/castles_logo1.png" alt="navbar brand" class="navbar-brand"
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
                        <!-- <li class="nav-item active submenu">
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
                        </li> -->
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
                            <img src="/msp/msp/msp/assets/img/castles_logo1.png" alt="navbar brand"
                                class="navbar-brand" />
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
                                        <img src="/msp/msp/msp/assets/img/profile.jpg" alt="..."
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
                        <h3 class="fw-bold mb-3">Merchant Details</h3>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="" method="post">
                                        <div class="row">
                                            <!-- Card: CITAS Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">CITAS Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" name="id"
                                                                value="<?= htmlspecialchars($id) ?>">
                                                            <div class="col-md-4">
                                                                <label for="document_no" class="form-label">Document
                                                                    No</label>
                                                                <input type="text" id="document_no" name="document_no"
                                                                    class="form-control" readonly
                                                                    value="<?= htmlspecialchars($data['docNo'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="employee_name" class="form-label">Castles
                                                                    Employee
                                                                    Name</label>
                                                                <input type="text" id="employee_name"
                                                                    name="employee_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['casemployee'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="employee_mobile" class="form-label">Mobile
                                                                    No.</label>
                                                                <input type="text" id="employee_mobile"
                                                                    name="employee_mobile" class="form-control"
                                                                    value="<?= htmlspecialchars($data['casmobile'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="employee_designation"
                                                                    class="form-label">Designation</label>
                                                                <select id="employee_designation"
                                                                    name="employee_designation" class="form-control">
                                                                    <option value="CITAS - MSO"
                                                                        <?= (($data['casdesignation'] ?? '') == 'CITAS - MSO') ? 'selected' : '' ?>>CITAS - MSO</option>
                                                                    <option value="CITAS - Telesales"
                                                                        <?= (($data['casdesignation'] ?? '') == 'CITAS - Telesales') ? 'selected' : '' ?>>CITAS -
                                                                        Telesales</option>
                                                                    <option value="CITAS - ISA"
                                                                        <?= (($data['casdesignation'] ?? '') == 'CITAS - ISA') ? 'selected' : '' ?>>CITAS - ISA</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="employee_email"
                                                                    class="form-label">Email</label>
                                                                <input type="email" id="employee_email"
                                                                    name="employee_email" class="form-control"
                                                                    value="<?= htmlspecialchars($data['casemail'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="terminal_model" class="form-label">Terminal
                                                                    Model</label>
                                                                <input type="text" id="terminal_model"
                                                                    name="terminal_model" class="form-control"
                                                                    value="<?= htmlspecialchars($data['terminalmodel'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="terminal_quantity"
                                                                    class="form-label">Terminal Quantity</label>
                                                                <input type="number" id="terminal_quantity"
                                                                    name="terminal_quantity" class="form-control"
                                                                    value="<?= htmlspecialchars($data['termqty'] ?? '') ?>"
                                                                    required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="months" class="form-label">Months</label>
                                                                <input type="number" id="months" name="months"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['monthly'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="monthly_rental" class="form-label">Monthly
                                                                    Rental</label>
                                                                <input type="text" id="monthly_rental"
                                                                    name="monthly_rental" class="form-control"
                                                                    value="<?= htmlspecialchars($data['monthlyterminal'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="advrentalpayment" class="form-label">Advance
                                                                    Rental Payment</label>
                                                                <input type="text" id="advrentalpayment"
                                                                    name="advrentalpayment" class="form-control"
                                                                    value="<?= htmlspecialchars($data['advrentalpayment'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="other_scheme" class="form-label">Outright /
                                                                    Non-Rented: Amount</label>
                                                                <input type="text" id="other_scheme" name="other_scheme"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['other_scheme_amount'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="scheme" class="form-label">Scheme</label>
                                                                <select id="scheme" name="scheme" class="form-select">
                                                                    <option value="1" <?= ($data['scheme'] ?? '') == '1' ? 'selected' : '' ?>>Rented</option>
                                                                    <option value="2" <?= ($data['scheme'] ?? '') == '2' ? 'selected' : '' ?>>Non-Rented</option>
                                                                    <option value="3" <?= ($data['scheme'] ?? '') == '3' ? 'selected' : '' ?>>Outright</option>
                                                                    <option value="4" <?= ($data['scheme'] ?? '') == '4' ? 'selected' : '' ?>>QR Standee</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="ada_type" class="form-label">ADA
                                                                    Type</label>
                                                                <select id="ada_type" name="ada_type"
                                                                    class="form-select">
                                                                    <option value="2" <?= ($data['mcc_ada'] ?? '') == '2' ? 'selected' : '' ?>>ADA</option>
                                                                    <option value="1" <?= ($data['mcc_ada'] ?? '') == '1' ? 'selected' : '' ?>>Non-ADA
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="date_submitted" class="form-label">Date
                                                                    Submitted</label>
                                                                <input type="date" id="date_submitted"
                                                                    name="date_submitted" class="form-control"
                                                                    value="<?= htmlspecialchars($data['datesub'] ?? '') ?>"
                                                                    required>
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
                                                                <label for="business_name" class="form-label">Business
                                                                    Name</label>
                                                                <input type="text" id="business_name"
                                                                    name="business_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businessname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="dba_name" class="form-label">DBA
                                                                    Name</label>
                                                                <input type="text" id="dba_name" name="dba_name"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['dbaname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="business_address"
                                                                    class="form-label">Address</label>
                                                                <input type="text" id="business_address"
                                                                    name="business_address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businessaddress'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="business_barangay"
                                                                    class="form-label">Barangay</label>
                                                                <input type="text" id="business_barangay"
                                                                    name="business_barangay" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businessbarangay'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="business_city"
                                                                    class="form-label">City</label>
                                                                <input type="text" id="business_city"
                                                                    name="business_city" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businesscity'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="business_province"
                                                                    class="form-label">Province</label>
                                                                <input type="text" id="business_province"
                                                                    name="business_province" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businessprovince'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="business_zip_code" class="form-label">Zip
                                                                    Code</label>
                                                                <input type="text" id="business_zip_code"
                                                                    name="business_zip_code" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businesszipcode'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mailing_address" class="form-label">Mailing
                                                                    Address</label>
                                                                <input type="text" id="mailing_address"
                                                                    name="mailing_address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['mailaddress'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="tin_id" class="form-label">Tax ID Number
                                                                    (TIN)</label>
                                                                <input type="text" id="tin_id" name="tin_id"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['businesstaxid'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="date_of_reg" class="form-label">Date of
                                                                    Registration</label>
                                                                <input type="date" id="date_of_reg" name="date_of_reg"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['regisdate'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="country" class="form-label">Country</label>
                                                                <input type="text" id="country" name="country"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['businesscountry'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="business_phone" class="form-label">Phone
                                                                    Number</label>
                                                                <input type="text" id="business_phone"
                                                                    name="business_phone" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businessNo'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="business_email"
                                                                    class="form-label">Email</label>
                                                                <input type="email" id="business_email"
                                                                    name="business_email" class="form-control"
                                                                    value="<?= htmlspecialchars($data['businessemail'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="form_of_business" class="form-label">Form of
                                                                    Business</label>
                                                                <select id="form_of_business" name="form_of_business"
                                                                    class="form-select">
                                                                    <option value="Sole Proprietorship"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Sole Proprietorship' ? 'selected' : '' ?>>Sole
                                                                        Proprietorship</option>
                                                                    <option value="Publicly-listed"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Publicly-listed' ? 'selected' : '' ?>>
                                                                        Publicly-listed</option>
                                                                    <option value="Private" <?= ($data['formofbusiness'] ?? '') == 'Private' ? 'selected' : '' ?>>Private
                                                                    </option>
                                                                    <option value="Non-Stock Corporation"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Non-Stock Corporation' ? 'selected' : '' ?>>Non-Stock
                                                                        Corporation</option>
                                                                    <option value="Foundations"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Foundations' ? 'selected' : '' ?>>
                                                                        Foundations</option>
                                                                    <option value="Associations"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Associations' ? 'selected' : '' ?>>
                                                                        Associations</option>
                                                                    <option value="Religous Organization"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Religous Organization' ? 'selected' : '' ?>>Religous
                                                                        Organization</option>
                                                                    <option value="Partnership"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Partnership' ? 'selected' : '' ?>>
                                                                        Partnership</option>
                                                                    <option value="Cooperative"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Cooperative' ? 'selected' : '' ?>>
                                                                        Cooperative</option>
                                                                    <option value="Registered Fund"
                                                                        <?= ($data['formofbusiness'] ?? '') == 'Registered Fund' ? 'selected' : '' ?>>Registered Fund
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="with_beneficial" class="form-label">With
                                                                    Beneficial Owner?</label>
                                                                <select id="with_beneficial" name="with_beneficial"
                                                                    class="form-select">
                                                                    <option value="None" <?= ($data['beneficial'] ?? '') == 'None' ? 'selected' : '' ?>>None</option>
                                                                    <option value="Yes" <?= ($data['beneficial'] ?? '') == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="products_services"
                                                                    class="form-label">Products & Services</label>
                                                                <input type="text" id="products_services"
                                                                    name="products_services" class="form-control"
                                                                    value="<?= htmlspecialchars($data['products'] ?? '') ?>">
                                                            </div>
                                                            <!-- <div class="col-md-4">
                                                                <label for="chequeaddress" class="form-label">Cheque
                                                                    Address</label>
                                                                <input type="text" id="chequeaddress"
                                                                    name="chequeaddress" class="form-control"
                                                                    value="<?= htmlspecialchars($data['chequeaddress'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="chequezipcode" class="form-label">Cheque
                                                                    Zipcode</label>
                                                                <input type="text" id="chequezipcode"
                                                                    name="chequezipcode" class="form-control"
                                                                    value="<?= htmlspecialchars($data['chequezipcode'] ?? '') ?>">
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
                                                                <label for="merchant_first_name"
                                                                    class="form-label">First Name</label>
                                                                <input type="text" id="merchant_first_name"
                                                                    name="merchant_first_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchfname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_middle_name"
                                                                    class="form-label">Middle Name</label>
                                                                <input type="text" id="merchant_middle_name"
                                                                    name="merchant_middle_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchmname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_last_name" class="form-label">Last
                                                                    Name</label>
                                                                <input type="text" id="merchant_last_name"
                                                                    name="merchant_last_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchlname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_dob" class="form-label">Date of
                                                                    Birth</label>
                                                                <input type="date" id="merchant_dob" name="merchant_dob"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchdob'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_pob" class="form-label">Place of
                                                                    Birth</label>
                                                                <input type="text" id="merchant_pob" name="merchant_pob"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchpob'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_nationality"
                                                                    class="form-label">Nationality</label>
                                                                <input type="text" id="merchant_nationality"
                                                                    name="merchant_nationality" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchnationality'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_address"
                                                                    class="form-label">Address</label>
                                                                <input type="text" id="merchant_address"
                                                                    name="merchant_address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchaddress'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_barangay"
                                                                    class="form-label">Barangay</label>
                                                                <input type="text" id="merchant_barangay"
                                                                    name="merchant_barangay" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchbarangay'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_city"
                                                                    class="form-label">City</label>
                                                                <input type="text" id="merchant_city"
                                                                    name="merchant_city" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchcity'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_zip_code" class="form-label">Zip
                                                                    Code</label>
                                                                <input type="text" id="merchant_zip_code"
                                                                    name="merchant_zip_code" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchant_zip_code'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_phone" class="form-label">Phone
                                                                    No.</label>
                                                                <input type="text" id="merchant_phone"
                                                                    name="merchant_phone" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchNo'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_phone1" class="form-label">Second
                                                                    Phone No.</label>
                                                                <input type="text" id="merchant_phone1"
                                                                    name="merchant_phone1" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchNo1'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merch_designation"
                                                                    class="form-label">Designation</label>
                                                                <input type="text" id="merch_designation"
                                                                    name="merch_designation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchdesig'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="source_of_funds" class="form-label">Source
                                                                    of Funds</label>
                                                                <input type="text" id="source_of_funds"
                                                                    name="source_of_funds" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sourceoffunds'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="merchant_email"
                                                                    class="form-label">Email</label>
                                                                <input type="email" id="merchant_email"
                                                                    name="merchant_email" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchemail'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="industry"
                                                                        class="form-label">Industry</label>
                                                                    <select class="form-select" id="industry"
                                                                        name="industry">
                                                                        <option value="">-- Select Industry --</option>

                                                                        <option value="Drugstore"
                                                                            <?= $industry == 'Drugstore' ? 'selected' : '' ?>>Drugstore</option>

                                                                        <option value="Gas Station" <?= $industry == 'Gas Station' ? 'selected' : '' ?>>
                                                                            Gas Station
                                                                        </option>

                                                                        <option value="Supermarket"
                                                                            <?= $industry == 'Supermarket' ? 'selected' : '' ?>>
                                                                            Supermarket
                                                                        </option>

                                                                        <option
                                                                            value="Cleaning Maintenance and Janitorial"
                                                                            <?= $industry == 'Cleaning Maintenance and Janitorial' ? 'selected' : '' ?>>
                                                                            Cleaning, Maintenance and Janitorial
                                                                        </option>

                                                                        <option value="Real Estate Agents and Managers"
                                                                            <?= $industry == 'Real Estate Agents and Managers' ? 'selected' : '' ?>>
                                                                            Real Estate Agents and Managers
                                                                        </option>

                                                                        <option value="Miscellaneous Food Shops"
                                                                            <?= $industry == 'Miscellaneous Food Shops' ? 'selected' : '' ?>>
                                                                            Miscellaneous Food Shops
                                                                        </option>

                                                                        <option value="Fast Food" <?= $industry == 'Fast Food' ? 'selected' : '' ?>>
                                                                            Food
                                                                        </option>

                                                                        <option value="Appliances"
                                                                            <?= $industry == 'Appliances' ? 'selected' : '' ?>>
                                                                            Appliances
                                                                        </option>

                                                                        <option value="Regular Merchants"
                                                                            <?= $industry == 'Regular Merchants' ? 'selected' : '' ?>>
                                                                            Regular Merchants
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <!-- === Specific Industry (shown only for Regular Merchants) === -->
                                                            <div class="col-md-4" id="specific_industry_div"
                                                                style="display:none;">
                                                                <div class="form-group">
                                                                    <label for="specific_industry"
                                                                        class="form-label">Specific Industry
                                                                        Type</label>
                                                                    <input type="text" id="specific_industry"
                                                                        class="form-control"
                                                                        name="specific_industry_type"
                                                                        placeholder="Specific Industry Type"
                                                                        value="<?= htmlspecialchars($data['merchindustry'] ?? '') ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="title" class="form-label">Title</label>
                                                                <input type="text" id="title" name="title"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchtitle'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="bank_name" class="form-label">Bank
                                                                    Name</label>
                                                                <select id="bank_name" name="bank_name"
                                                                    class="form-control"
                                                                    onchange="toggleAccountFields()">
                                                                    <option value="metro-bank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'metro-bank' ? 'selected' : '' ?>>Metrobank</option>
                                                                    <option value="bdo" <?= ($data['merchbankname'] ?? '') == 'bdo' ? 'selected' : '' ?>>BDO</option>
                                                                    <option value="bdo-unibank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'bdo-unibank' ? 'selected' : '' ?>>BDO
                                                                        Unibank</option>
                                                                    <option value="bpi" <?= ($data['merchbankname'] ?? '') == 'bpi' ? 'selected' : '' ?>>BPI</option>
                                                                    <option value="rcbc" <?= ($data['merchbankname'] ?? '') == 'rcbc' ? 'selected' : '' ?>>RCBC</option>
                                                                    <option value="pnb" <?= ($data['merchbankname'] ?? '') == 'pnb' ? 'selected' : '' ?>>PNB</option>
                                                                    <option value="east-west-bank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'east-west-bank' ? 'selected' : '' ?>>East
                                                                        West Bank</option>
                                                                    <option value="security-bank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'security-bank' ? 'selected' : '' ?>>
                                                                        Security Bank</option>
                                                                    <option value="land-bank" <?= ($data['merchbankname'] ?? '') == 'land-bank' ? 'selected' : '' ?>>Land
                                                                        Bank</option>
                                                                    <option value="union-bank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'union-bank' ? 'selected' : '' ?>>Union Bank</option>
                                                                    <option value="philippine-savings-bank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'philippine-savings-bank' ? 'selected' : '' ?>>Philippine Savings Bank</option>
                                                                    <option value="robinsons-bank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'robinsons-bank' ? 'selected' : '' ?>>
                                                                        Robinsons Bank</option>
                                                                    <option value="citystate-bank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'citystate-bank' ? 'selected' : '' ?>>
                                                                        Citystate Bank</option>
                                                                    <option value="maybank" <?= ($data['merchbankname'] ?? '') == 'maybank' ? 'selected' : '' ?>>Maybank
                                                                    </option>
                                                                    <option value="asiaunitedbank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'asiaunitedbank' ? 'selected' : '' ?>>
                                                                        Asia United Bank
                                                                    </option>
                                                                    <option value="chinabank"
                                                                        <?= ($data['merchbankname'] ?? '') == 'chinabank' ? 'selected' : '' ?>>
                                                                        China Bank
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4" id="account_no_div"
                                                                style="<?= ($data['merchbankname'] ?? '') == 'metro-bank' ? '' : 'display: none;' ?>">
                                                                <label for="account_no" class="form-label">Account
                                                                    No.</label>
                                                                <input type="text" id="account_no" name="account_no"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchaccNo'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4" id="other_account_no_div"
                                                                style="<?= ($data['merchbankname'] ?? '') !== 'metro-bank' ? '' : 'display: none;' ?>">
                                                                <label for="other_account_no" class="form-label">Other
                                                                    Account No.</label>
                                                                <input type="text" id="other_account_no"
                                                                    name="other_account_no" class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchaccNo1'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="id_type" class="form-label">ID Type</label>
                                                                <input type="text" id="id_type" name="id_type"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchidtype'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="id_no" class="form-label">ID No.</label>
                                                                <input type="text" id="id_no" name="id_no"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['merchidNo'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="employed_merchant"
                                                                    class="form-label">Employed Merchant</label>
                                                                <select id="employed_merchant" name="employed_merchant"
                                                                    class="form-select">
                                                                    <option value="Yes" <?= ($data['merchemployedstat'] ?? '') == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                                                    <option value="No" <?= ($data['merchemployedstat'] ?? '') == 'No' ? 'selected' : '' ?>>No</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="nature_of_work" class="form-label">Nature of
                                                                    Work</label>
                                                                <input type="text" id="nature_of_work"
                                                                    name="nature_of_work" class="form-control"
                                                                    value="<?= htmlspecialchars($data['natureofwork'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="employer_name" class="form-label">Employer
                                                                    Name</label>
                                                                <input type="text" id="employer_name"
                                                                    name="employer_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['employername'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="outside_affiliation"
                                                                    class="form-label">Outside Affiliation</label>
                                                                <input type="text" id="outside_affiliation"
                                                                    name="outside_affiliation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['outsideaffiliate'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="tin_sss_gsis" class="form-label">TIN / SSS /
                                                                    GSIS</label>
                                                                <input type="text" id="tin_sss_gsis" name="tin_sss_gsis"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['tinsssgsis'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="contact_person" class="form-label">Contact
                                                                    Person</label>
                                                                <input type="text" id="contact_person"
                                                                    name="contact_person" class="form-control"
                                                                    value="<?= htmlspecialchars($data['contactperson'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="contact_person_no"
                                                                    class="form-label">Contact Person No.</label>
                                                                <input type="text" id="contact_person_no"
                                                                    name="contact_person_no" class="form-control"
                                                                    value="<?= htmlspecialchars($data['contactpersonNo'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="contact_person_email"
                                                                    class="form-label">Contact Person Email</label>
                                                                <input type="email" id="contact_person_email"
                                                                    name="contact_person_email" class="form-control"
                                                                    value="<?= htmlspecialchars($data['contactpersonemail'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="source_of_wealth" class="form-label">Source
                                                                    of Wealth</label>
                                                                <select id="source_of_wealth" name="source_of_wealth"
                                                                    class="form-select">
                                                                    <option value="Business" <?= ($data['sourceofwealth'] ?? '') == 'Business' ? 'selected' : '' ?>>
                                                                        Business</option>
                                                                    <option value="Donation" <?= ($data['sourceofwealth'] ?? '') == 'Donation' ? 'selected' : '' ?>>
                                                                        Donation</option>
                                                                    <option value="Sales of Assets"
                                                                        <?= ($data['sourceofwealth'] ?? '') == 'Sales of Assets' ? 'selected' : '' ?>>Sales of Assets
                                                                    </option>
                                                                    <option value="Investment"
                                                                        <?= ($data['sourceofwealth'] ?? '') == 'Investment' ? 'selected' : '' ?>>
                                                                        Investment</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="size_of_business" class="form-label">Size of
                                                                    Business</label>
                                                                <select id="size_of_business" name="size_of_business"
                                                                    class="form-select">
                                                                    <option value="Micro" <?= ($data['sizeofbusiness'] ?? '') == 'Micro' ? 'selected' : '' ?>>Micro
                                                                    </option>
                                                                    <option value="Small" <?= ($data['sizeofbusiness'] ?? '') == 'Small' ? 'selected' : '' ?>>Small
                                                                    </option>
                                                                    <option value="Medium" <?= ($data['sizeofbusiness'] ?? '') == 'Medium' ? 'selected' : '' ?>>Medium
                                                                    </option>
                                                                    <option value="Large" <?= ($data['sizeofbusiness'] ?? '') == 'Large' ? 'selected' : '' ?>>Large
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="types_of_product" class="form-label">Types
                                                                    of Product</label>
                                                                <select id="types_of_product" name="types_of_product"
                                                                    class="form-select">
                                                                    <option value="Savings Account"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Savings Account' ? 'selected' : '' ?>>Savings Account
                                                                    </option>
                                                                    <option value="Prepaid Card"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Prepaid Card' ? 'selected' : '' ?>>Prepaid Card</option>
                                                                    <option value="Payroll" <?= ($data['typesofproduct'] ?? '') == 'Payroll' ? 'selected' : '' ?>>Payroll
                                                                    </option>
                                                                    <option value="Private Banking"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Private Banking' ? 'selected' : '' ?>>Private Banking
                                                                    </option>
                                                                    <option value="Safety Deposit"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Safety Deposit' ? 'selected' : '' ?>>Safety Deposit
                                                                    </option>
                                                                    <option value="Treasury" <?= ($data['typesofproduct'] ?? '') == 'Treasury' ? 'selected' : '' ?>>
                                                                        Treasury</option>
                                                                    <option value="Time Deposit"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Time Deposit' ? 'selected' : '' ?>>Time Deposit
                                                                    </option>
                                                                    <option value="Commercial Loans"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Commercial Loans' ? 'selected' : '' ?>>Commercial Loans
                                                                    </option>
                                                                    <option value="Credit Card"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Credit Card' ? 'selected' : '' ?>>Credit Card</option>
                                                                    <option value="Cash Management"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Cash Management' ? 'selected' : '' ?>>Cash Management
                                                                    </option>
                                                                    <option value="Trust" <?= ($data['typesofproduct'] ?? '') == 'Trust' ? 'selected' : '' ?>>Trust
                                                                    </option>
                                                                    <option value="Personal Management"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Personal Management' ? 'selected' : '' ?>>Personal
                                                                        Management</option>
                                                                    <option value="Asset Management"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Asset Management' ? 'selected' : '' ?>>Asset
                                                                        Management</option>
                                                                    <option value="Fiduciary Services"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Fiduciary Services' ? 'selected' : '' ?>>Fiduciary
                                                                        Services</option>
                                                                    <option value="Remittance"
                                                                        <?= ($data['typesofproduct'] ?? '') == 'Remittance' ? 'selected' : '' ?>>
                                                                        Remittance</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="us_person" class="form-label">US
                                                                    Person</label>
                                                                <select id="us_person" name="us_person"
                                                                    class="form-select">
                                                                    <option value="No" <?= ($data['USperson'] ?? '') == 'No' ? 'selected' : '' ?>>No</option>
                                                                    <option value="US Person" <?= ($data['USperson'] ?? '') == 'US Person' ? 'selected' : '' ?>>US Person
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="expected_frequency"
                                                                    class="form-label">Expected Frequency</label>
                                                                <select id="expected_frequency"
                                                                    name="expected_frequency" class="form-select">
                                                                    <option value="Five" <?= ($data['expectedfrequency'] ?? '') == 'Five' ? 'selected' : '' ?>>Five
                                                                    </option>
                                                                    <option value="Six" <?= ($data['expectedfrequency'] ?? '') == 'Six' ? 'selected' : '' ?>>Six</option>
                                                                    <option value="Ten" <?= ($data['expectedfrequency'] ?? '') == 'Ten' ? 'selected' : '' ?>>Ten</option>
                                                                    <option value="Morethan 15"
                                                                        <?= ($data['expectedfrequency'] ?? '') == 'Morethan 15' ? 'selected' : '' ?>>
                                                                        Morethan 15</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="average_amount" class="form-label">Average
                                                                    Amount</label>
                                                                <select id="average_amount" name="average_amount"
                                                                    class="form-select">
                                                                    <option value="Below 500k"
                                                                        <?= ($data['averageamount'] ?? '') == 'Below 500k' ? 'selected' : '' ?>>Below 500k</option>
                                                                    <option value="501k - 5M" <?= ($data['averageamount'] ?? '') == '501k - 5M' ? 'selected' : '' ?>>501k -
                                                                        5M</option>
                                                                    <option value="5.1M - 20M"
                                                                        <?= ($data['averageamount'] ?? '') == '5.1M - 20M' ? 'selected' : '' ?>>5.1M - 20M</option>
                                                                    <option value="20M+" <?= ($data['averageamount'] ?? '') == '20M+' ? 'selected' : '' ?>>20M+</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="purpose_of_account"
                                                                    class="form-label">Purpose of Account</label>
                                                                <select id="purpose_of_account"
                                                                    name="purpose_of_account" class="form-select">
                                                                    <option value="Payment for Vendor"
                                                                        <?= ($data['purposeofacc'] ?? '') == 'Payment for Vendor' ? 'selected' : '' ?>>Payment for Vendor
                                                                    </option>
                                                                    <option value="Customer Transaction"
                                                                        <?= ($data['purposeofacc'] ?? '') == 'Customer Transaction' ? 'selected' : '' ?>>Customer
                                                                        Transaction</option>
                                                                    <option
                                                                        value="Parent Company / Subsidary / Affiliate"
                                                                        <?= ($data['purposeofacc'] ?? '') == 'Parent Company / Subsidary / Affiliate' ? 'selected' : '' ?>>Parent Company / Subsidary / Affiliate
                                                                    </option>
                                                                    <option value="Operations-related Transaction"
                                                                        <?= ($data['purposeofacc'] ?? '') == 'Operations-related Transaction' ? 'selected' : '' ?>>Operations-related
                                                                        Transaction</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="modes_of_depositing"
                                                                    class="form-label">Modes of Depositing</label>
                                                                <select id="modes_of_depositing"
                                                                    name="modes_of_depositing" class="form-select">
                                                                    <option value="Cash Deposit"
                                                                        <?= ($data['modesofdeposit'] ?? '') == 'Cash Deposit' ? 'selected' : '' ?>>Cash Deposit
                                                                    </option>
                                                                    <option value="Check" <?= ($data['modesofdeposit'] ?? '') == 'Check' ? 'selected' : '' ?>>Check
                                                                    </option>
                                                                    <option value="Manager's Check"
                                                                        <?= ($data['modesofdeposit'] ?? '') == "Manager's Check" ? 'selected' : '' ?>>Manager's Check
                                                                    </option>
                                                                    <option value="Online Banking"
                                                                        <?= ($data['modesofdeposit'] ?? '') == 'Online Banking' ? 'selected' : '' ?>>Online Banking
                                                                    </option>
                                                                    <option value="Remittance"
                                                                        <?= ($data['modesofdeposit'] ?? '') == 'Remittance' ? 'selected' : '' ?>>
                                                                        Remittance</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="mode_of_delivery" class="form-label">Mode of
                                                                    Delivery</label>
                                                                <select id="mode_of_delivery" name="mode_of_delivery"
                                                                    class="form-select">
                                                                    <option value="NA" <?= ($data['modeofdelivery'] ?? '') == 'NA' ? 'selected' : '' ?>>N/A</option>
                                                                    <option value="Electronic"
                                                                        <?= ($data['modeofdelivery'] ?? '') == 'Electronic' ? 'selected' : '' ?>>
                                                                        Electronic</option>
                                                                    <option value="Mail" <?= ($data['modeofdelivery'] ?? '') == 'Mail' ? 'selected' : '' ?>>Mail</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="secondary_license"
                                                                    class="form-label">Secondary License</label>
                                                                <select id="secondary_license" name="secondary_license"
                                                                    class="form-select">
                                                                    <option value="No" <?= ($data['secondarylicense'] ?? '') == 'No' ? 'selected' : '' ?>>No</option>
                                                                    <option value="Yes" <?= ($data['secondarylicense'] ?? '') == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="public_position_related"
                                                                    class="form-label">Public Position Related</label>
                                                                <select id="public_position_related"
                                                                    name="public_position_related" class="form-select">
                                                                    <option value="None" <?= ($data['publiclist'] ?? '') == 'None' ? 'selected' : '' ?>>None</option>
                                                                    <option value="Activity Authorized Signatory"
                                                                        <?= ($data['publiclist'] ?? '') == 'Activity Authorized Signatory' ? 'selected' : '' ?>>
                                                                        Activity Authorized Signatory</option>
                                                                    <option value="Director/Trustee"
                                                                        <?= ($data['publiclist'] ?? '') == "Director/Trustee" ? 'selected' : '' ?>>
                                                                        Director/Trustee</option>
                                                                    <option value="Primary Officer"
                                                                        <?= ($data['publiclist'] ?? '') == 'Primary Officer' ? 'selected' : '' ?>>Primary Officer
                                                                    </option>
                                                                    <option value="Stockholder" <?= ($data['publiclist'] ?? '') == 'Stockholder' ? 'selected' : '' ?>>
                                                                        Stockholder</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="family_position_related"
                                                                    class="form-label">Family Position Related</label>
                                                                <select id="family_position_related"
                                                                    name="family_position_related" class="form-select">
                                                                    <option value="None" <?= ($data['familylist'] ?? '') == 'None' ? 'selected' : '' ?>>None</option>
                                                                    <option value="Activity Authorized Signatory"
                                                                        <?= ($data['familylist'] ?? '') == 'Activity Authorized Signatory' ? 'selected' : '' ?>>
                                                                        Activity Authorized Signatory</option>
                                                                    <option value="Director/Trustee"
                                                                        <?= ($data['familylist'] ?? '') == "Director/Trustee" ? 'selected' : '' ?>>
                                                                        Director/Trustee</option>
                                                                    <option value="Primary Officer"
                                                                        <?= ($data['familylist'] ?? '') == 'Primary Officer' ? 'selected' : '' ?>>Primary Officer
                                                                    </option>
                                                                    <option value="Stockholder" <?= ($data['familylist'] ?? '') == 'Stockholder' ? 'selected' : '' ?>>
                                                                        Stockholder</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="pep_position_related" class="form-label">PEP
                                                                    Position Related</label>
                                                                <select id="pep_position_related"
                                                                    name="pep_position_related" class="form-select">
                                                                    <option value="None" <?= ($data['PEPlist'] ?? '') == 'None' ? 'selected' : '' ?>>None</option>
                                                                    <option value="Activity Authorized Signatory"
                                                                        <?= ($data['PEPlist'] ?? '') == 'Activity Authorized Signatory' ? 'selected' : '' ?>>
                                                                        Activity Authorized Signatory</option>
                                                                    <option value="Director/Trustee"
                                                                        <?= ($data['PEPlist'] ?? '') == "Director/Trustee" ? 'selected' : '' ?>>Director/Trustee</option>
                                                                    <option value="Primary Officer" <?= ($data['PEPlist'] ?? '') == 'Primary Officer' ? 'selected' : '' ?>>
                                                                        Primary Officer</option>
                                                                    <option value="Stockholder" <?= ($data['PEPlist'] ?? '') == 'Stockholder' ? 'selected' : '' ?>>
                                                                        Stockholder</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="branch_referral" class="form-label">Branch
                                                                    Referral</label>
                                                                <select id="branch_referral" name="branch_referral"
                                                                    class="form-select">
                                                                    <option value="No" <?= ($data['branchref'] ?? '') == 'No' ? 'selected' : '' ?>>No</option>
                                                                    <option value="Yes" <?= ($data['branchref'] ?? '') == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="request_type" class="form-label">Request
                                                                    Type</label>
                                                                <select id="request_type" name="request_type"
                                                                    class="form-select">
                                                                    <option value="New Merchant" <?= ($data['reqtype'] ?? '') == 'New Merchant' ? 'selected' : '' ?>>New
                                                                        Merchant</option>
                                                                    <option value="Additional Location"
                                                                        <?= ($data['reqtype'] ?? '') == 'Additional Location' ? 'selected' : '' ?>>Additional
                                                                        Location</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="payment_grouping" class="form-label">Payment
                                                                    Grouping</label>
                                                                <select id="payment_grouping" name="payment_grouping"
                                                                    class="form-select">
                                                                    <option value="Consolidate"
                                                                        <?= ($data['paymentgroup'] ?? '') == 'Consolidate' ? 'selected' : '' ?>>Consolidate</option>
                                                                    <option value="Individual Payment"
                                                                        <?= ($data['paymentgroup'] ?? '') == 'Individual Payment' ? 'selected' : '' ?>>Individual Payment
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: MDR Details -->
                                            <div class="col-md-12 mb-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">MDR Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <label for="mdr_mastercard_domestic_b"
                                                                    class="form-label">MasterCard, Visa, UPI, JCB
                                                                    (Domestic)
                                                                    - Buying
                                                                    Rates</label>
                                                                <input type="text" id="mdr_mastercard_domestic_b"
                                                                    name="mdr_mastercard_domestic_b"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_mastercard_domestic_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_mastercard_domestic"
                                                                    class="form-label">MasterCard, Visa, UPI, JCB
                                                                    (Domestic)
                                                                    - Selling
                                                                    Rates</label>
                                                                <input type="text" id="mdr_mastercard_domestic"
                                                                    name="mdr_mastercard_domestic" class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_mastercard_domestic'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="pos_plan" class="form-label">POS
                                                                    Plan</label>
                                                                <select id="pos_plan" name="pos_plan"
                                                                    class="form-select">
                                                                    <option value="Standard" <?= ($data['POS'] ?? '') == 'Standard' ? 'selected' : '' ?>>Standard
                                                                    </option>
                                                                    <option value="Prepaid" <?= ($data['POS'] ?? '') == 'Prepaid' ? 'selected' : '' ?>>Prepaid
                                                                    </option>
                                                                </select>
                                                            </div>

                                                            <!-- MasterCard, Visa, UPI, JCB (International) -->
                                                            <div class="col-md-4">
                                                                <label for="mdr_mastercard_international_b"
                                                                    class="form-label">MasterCard, Visa, UPI, JCB
                                                                    (International)
                                                                    - Buying Rates</label>
                                                                <input type="text" id="mdr_mastercard_international_b"
                                                                    name="mdr_mastercard_international_b"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_mastercard_internat_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_mastercard_international"
                                                                    class="form-label">MasterCard, Visa, UPI, JCB
                                                                    (International) -
                                                                    Selling Rates</label>
                                                                <input type="text" id="mdr_mastercard_international"
                                                                    name="mdr_mastercard_international"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_mastercard_internat'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="installment_rates"
                                                                    class="form-label">Installment Rates</label>
                                                                <select id="installment_rates" name="installment_rates"
                                                                    class="form-select">
                                                                    <option value="POS" <?= ($data['installmentrates'] ?? '') == 'POS' ? 'selected' : '' ?>>POS</option>
                                                                    <option value="Online" <?= ($data['installmentrates'] ?? '') == 'Online' ? 'selected' : '' ?>>Online
                                                                    </option>
                                                                </select>
                                                            </div>

                                                            <!-- AMEX -->
                                                            <div class="col-md-4">
                                                                <label for="mdr_amex_b" class="form-label">AMEX - Buying
                                                                    Rates</label>
                                                                <input type="text" id="mdr_amex_b" name="mdr_amex_b"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_amex_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_amex" class="form-label">AMEX - Selling
                                                                    Rates</label>
                                                                <input type="text" id="mdr_amex" name="mdr_amex"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_amex'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4"></div>

                                                            <!-- Bancnet -->
                                                            <div class="col-md-4">
                                                                <label for="mdr_bancnet_b" class="form-label">Bancnet -
                                                                    Buying Rates</label>
                                                                <input type="text" id="mdr_bancnet_b"
                                                                    name="mdr_bancnet_b" class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_bancnet_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_bancnet" class="form-label">Bancnet -
                                                                    Selling Rates</label>
                                                                <input type="text" id="mdr_bancnet" name="mdr_bancnet"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_bancnet'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4"></div>

                                                            <!-- Instapay QR PH (NO readonly, both editable) -->
                                                            <div class="col-md-4">
                                                                <label for="mdr_instapay_qrph_b"
                                                                    class="form-label">Instapay
                                                                    QR PH - Buying Rates</label>
                                                                <input type="text" id="mdr_instapay_qrph_b"
                                                                    name="mdr_instapay_qrph_b" class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_instapay_qrph_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_instapay_qrph"
                                                                    class="form-label">Instapay
                                                                    QR PH - Selling Rates</label>
                                                                <input type="text" id="mdr_instapay_qrph"
                                                                    name="mdr_instapay_qrph" class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_instapay_qrph'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4"></div>

                                                            <!-- UnionPay -->
                                                            <div class="col-md-4">
                                                                <label for="mdr_unionpay_b" class="form-label">UnionPay
                                                                    -
                                                                    Buying Rates</label>
                                                                <input type="text" id="mdr_unionpay_b"
                                                                    name="mdr_unionpay_b" class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_unionpay_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_unionpay" class="form-label">UnionPay -
                                                                    Selling Rates</label>
                                                                <input type="text" id="mdr_unionpay" name="mdr_unionpay"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_unionpay'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4"></div>

                                                            <!-- WeChat -->
                                                            <div class="col-md-4">
                                                                <label for="mdr_wechat_b" class="form-label">WeChat -
                                                                    Buying
                                                                    Rates</label>
                                                                <input type="text" id="mdr_wechat_b" name="mdr_wechat_b"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_wechat_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_wechat" class="form-label">WeChat -
                                                                    Selling
                                                                    Rates</label>
                                                                <input type="text" id="mdr_wechat" name="mdr_wechat"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_wechat'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4"></div>

                                                            <!-- Alipay -->
                                                            <div class="col-md-4">
                                                                <label for="mdr_alipay_b" class="form-label">Alipay -
                                                                    Buying
                                                                    Rates</label>
                                                                <input type="text" id="mdr_alipay_b" name="mdr_alipay_b"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_alipay_b'] ?? '') ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="mdr_alipay" class="form-label">Alipay -
                                                                    Selling
                                                                    Rates</label>
                                                                <input type="text" id="mdr_alipay" name="mdr_alipay"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['mdr_alipay'] ?? '') ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Add Signatory Buttons Section -->
                                            <!-- <div class="col-md-12 mb-4">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button id="addSignatory" class="btn btn-primary">
                                                            <i class="fas fa-plus"></i> Add Another Signatory
                                                        </button>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <!-- Original Signatory Details Card -->
                                            <div class="col-md-12 mb-4 signatory-card original-card">
                                                <div class="card">
                                                    <div
                                                        class="card-header d-flex justify-content-between align-items-center">
                                                        <h4 class="card-title">Signatory Details</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <label for="signatory_full_name"
                                                                    class="form-label">Signatory Full
                                                                    Name</label>
                                                                <input type="text" id="signatory_full_name"
                                                                    name="signatory_full_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1fullname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_dob" class="form-label">Date of
                                                                    Birth</label>
                                                                <input type="date" id="signatory_dob"
                                                                    name="signatory_dob" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1dob'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_pob" class="form-label">Place of
                                                                    Birth</label>
                                                                <input type="text" id="signatory_pob"
                                                                    name="signatory_pob" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1placeofbirth'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_nationality"
                                                                    class="form-label">Nationality</label>
                                                                <input type="text" id="signatory_nationality"
                                                                    name="signatory_nationality" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1nationality'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_designation"
                                                                    class="form-label">Designation</label>
                                                                <input type="text" id="signatory_designation"
                                                                    name="signatory_designation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1desig'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_address"
                                                                    class="form-label">Address</label>
                                                                <input type="text" id="signatory_address"
                                                                    name="signatory_address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1address'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_tin_sss_gsis"
                                                                    class="form-label">TIN / SSS / GSIS</label>
                                                                <input type="text" id="signatory_tin_sss_gsis"
                                                                    name="signatory_tin_sss_gsis" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1sss'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_phone" class="form-label">Phone
                                                                    No.</label>
                                                                <input type="text" id="signatory_phone"
                                                                    name="signatory_phone" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1No'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_email"
                                                                    class="form-label">Email</label>
                                                                <input type="email" id="signatory_email"
                                                                    name="signatory_email" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1email'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_industry"
                                                                    class="form-label">Industry</label>
                                                                <input type="text" id="signatory_industry"
                                                                    name="signatory_industry" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1industry'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_employed"
                                                                    class="form-label">Employed Status</label>
                                                                <select id="signatory_employed"
                                                                    name="signatory_employed" class="form-select">
                                                                    <option value="Employed"
                                                                        <?= ($data['sig1employedstat'] ?? '') == 'Employed' ? 'selected' : '' ?>>Employed
                                                                    </option>
                                                                    <option value="Selfemployed"
                                                                        <?= ($data['sig1employedstat'] ?? '') == 'Selfemployed' ? 'selected' : '' ?>>
                                                                        Self-employed</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_nature_of_work"
                                                                    class="form-label">Nature of Work</label>
                                                                <input type="text" id="signatory_nature_of_work"
                                                                    name="signatory_nature_of_work" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1natureofwork'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_employer_name"
                                                                    class="form-label">Employer Name</label>
                                                                <input type="text" id="signatory_employer_name"
                                                                    name="signatory_employer_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1employername'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory_affiliation"
                                                                    class="form-label">Outside Affiliation</label>
                                                                <input type="text" id="signatory_affiliation"
                                                                    name="signatory_affiliation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig1outsideaffiliate'] ?? '') ?>">
                                                            </div>

                                                            <div class="mb-4"></div>
                                                            <div class="mb-4"></div>
                                                            <div class="mb-4"></div>

                                                            <div class="col-md-4">
                                                                <label for="signatory1_full_name"
                                                                    class="form-label">Signatory Full Name</label>
                                                                <input type="text" id="signatory1_full_name"
                                                                    name="signatory1full_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2fullname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_dob" class="form-label">Date of
                                                                    Birth</label>
                                                                <input type="date" id="signatory1_dob"
                                                                    name="signatory1dob" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2dob'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_pob" class="form-label">Place of
                                                                    Birth</label>
                                                                <input type="text" id="signatory1_pob"
                                                                    name="signatory1pob" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2placeofbirth'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_nationality"
                                                                    class="form-label">Nationality</label>
                                                                <input type="text" id="signatory1_nationality"
                                                                    name="signatory1nationality" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2nationality'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_designation"
                                                                    class="form-label">Designation</label>
                                                                <input type="text" id="signatory1_designation"
                                                                    name="signatory1designation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2desig'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_address"
                                                                    class="form-label">Address</label>
                                                                <input type="text" id="signatory1_address"
                                                                    name="signatory1address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2address'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_tin_sss_gsis"
                                                                    class="form-label">TIN / SSS / GSIS</label>
                                                                <input type="text" id="signatory1_tin_sss_gsis"
                                                                    name="signatory1tin_sss_gsis" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2sss'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_phone" class="form-label">Phone
                                                                    No.</label>
                                                                <input type="text" id="signatory1_phone"
                                                                    name="signatory1phone" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2No'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_email"
                                                                    class="form-label">Email</label>
                                                                <input type="email" id="signatory1_email"
                                                                    name="signatory1email" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2email'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_industry"
                                                                    class="form-label">Industry</label>
                                                                <input type="text" id="signatory1_industry"
                                                                    name="signatory1industry" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2industry'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_employed"
                                                                    class="form-label">Employed Status</label>
                                                                <select id="signatory1_employed"
                                                                    name="signatory1employed" class="form-select">
                                                                    <option value="Employed"
                                                                        <?= ($data['sig2employedstat'] ?? '') == 'Employed' ? 'selected' : '' ?>>Employed
                                                                    </option>
                                                                    <option value="Selfemployed"
                                                                        <?= ($data['sig2employedstat'] ?? '') == 'Selfemployed' ? 'selected' : '' ?>>
                                                                        Self-employed</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_nature_of_work"
                                                                    class="form-label">Nature of Work</label>
                                                                <input type="text" id="signatory1_nature_of_work"
                                                                    name="signatory1nature_of_work" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2natureofwork'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_employer_name"
                                                                    class="form-label">Employer Name</label>
                                                                <input type="text" id="signatory1_employer_name"
                                                                    name="signatory1employer_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2employername'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="signatory1_affiliation"
                                                                    class="form-label">Outside Affiliation</label>
                                                                <input type="text" id="signatory1_affiliation"
                                                                    name="signatory1affiliation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['sig2outsideaffiliate'] ?? '') ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Container for additional signatories -->
                                            <!-- <div id="additionalSignatories"></div> -->

                                            <!-- Add Principal Managing Officer Buttons Section -->
                                            <!-- <div class="col-md-12 mb-4">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button id="addManagingOfficer" class="btn btn-primary">
                                                            <i class="fas fa-plus"></i> Add Another Managing Officer
                                                        </button>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <!-- Original Principal Managing Officer Details Card -->
                                            <div class="col-md-12 mb-4 managing-officer-card original-card">
                                                <div class="card">
                                                    <div
                                                        class="card-header d-flex justify-content-between align-items-center">
                                                        <h4 class="card-title">Principal Managing Officer Details</h4>
                                                        <!-- <button class="btn btn-sm btn-danger remove-btn"
                                                            onclick="removeCard(this)">Remove</button> -->
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <label for="managing_full_name"
                                                                    class="form-label">Managing Full
                                                                    Name</label>
                                                                <input type="text" id="managing_full_name"
                                                                    name="managing_full_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1fullname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_dob" class="form-label">Date of
                                                                    Birth</label>
                                                                <input type="date" id="managing_dob" name="managing_dob"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1dob'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_pob" class="form-label">Place of
                                                                    Birth</label>
                                                                <input type="text" id="managing_pob" name="managing_pob"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1placeofbirth'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_nationality"
                                                                    class="form-label">Nationality</label>
                                                                <input type="text" id="managing_nationality"
                                                                    name="managing_nationality" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1nationality'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_designation"
                                                                    class="form-label">Designation</label>
                                                                <input type="text" id="managing_designation"
                                                                    name="managing_designation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1desig'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_address"
                                                                    class="form-label">Address</label>
                                                                <input type="text" id="managing_address"
                                                                    name="managing_address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1address'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_tin_sss_gsis"
                                                                    class="form-label">TIN / SSS / GSIS</label>
                                                                <input type="text" id="managing_tin_sss_gsis"
                                                                    name="managing_tin_sss_gsis" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1sss'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_phone" class="form-label">Phone
                                                                    No.</label>
                                                                <input type="text" id="managing_phone"
                                                                    name="managing_phone" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1No'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_employed"
                                                                    class="form-label">Employed Status</label>
                                                                <select id="managing_employed" name="managing_employed"
                                                                    class="form-select">
                                                                    <option value="Employed"
                                                                        <?= ($data['man1employedstat'] ?? '') == 'Employed' ? 'selected' : '' ?>>Employed
                                                                    </option>
                                                                    <option value="Selfemployed"
                                                                        <?= ($data['man1employedstat'] ?? '') == 'Selfemployed' ? 'selected' : '' ?>>
                                                                        Self-employed</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_nature_of_business"
                                                                    class="form-label">Nature of Business</label>
                                                                <input type="text" id="managing_nature_of_business"
                                                                    name="managing_nature_of_business"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1natureofbusiness'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_nature_of_work"
                                                                    class="form-label">Nature of Work</label>
                                                                <input type="text" id="managing_nature_of_work"
                                                                    name="managing_nature_of_work" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1natureofwork'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_employer_name"
                                                                    class="form-label">Employer Name</label>
                                                                <input type="text" id="managing_employer_name"
                                                                    name="managing_employer_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1employername'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_affiliation"
                                                                    class="form-label">Outside Affiliation</label>
                                                                <input type="text" id="managing_affiliation"
                                                                    name="managing_affiliation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1outsideaffiliate'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing_source_of_funds"
                                                                    class="form-label">Source of Funds</label>
                                                                <input type="text" id="managing_source_of_funds"
                                                                    name="managing_source_of_funds" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man1sourceoffunds'] ?? '') ?>">
                                                            </div>

                                                            <div class="mb-4"></div>
                                                            <div class="mb-4"></div>
                                                            <div class="mb-4"></div>

                                                            <div class="col-md-4">
                                                                <label for="managing1_full_name"
                                                                    class="form-label">Managing Full
                                                                    Name</label>
                                                                <input type="text" id="managing1_full_name"
                                                                    name="managing1full_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2fullname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_dob" class="form-label">Date of
                                                                    Birth</label>
                                                                <input type="date" id="managing1_dob"
                                                                    name="managing1dob" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2dob'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_pob" class="form-label">Place of
                                                                    Birth</label>
                                                                <input type="text" id="managing1_pob"
                                                                    name="managing1pob" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2placeofbirth'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_nationality"
                                                                    class="form-label">Nationality</label>
                                                                <input type="text" id="managing1_nationality"
                                                                    name="managing1nationality" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2nationality'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_designation"
                                                                    class="form-label">Designation</label>
                                                                <input type="text" id="managing1_designation"
                                                                    name="managing1designation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2desig'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_address"
                                                                    class="form-label">Address</label>
                                                                <input type="text" id="managing1_address"
                                                                    name="managing1address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2address'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_tin_sss_gsis"
                                                                    class="form-label">TIN / SSS / GSIS</label>
                                                                <input type="text" id="managing1_tin_sss_gsis"
                                                                    name="managing1tin_sss_gsis" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2sss'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_phone" class="form-label">Phone
                                                                    No.</label>
                                                                <input type="text" id="managing1_phone"
                                                                    name="managing1phone" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2No'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_employed"
                                                                    class="form-label">Employed Status</label>
                                                                <select id="managing1_employed" name="managing1employed"
                                                                    class="form-select">
                                                                    <option value="Employed"
                                                                        <?= ($data['man2employedstat'] ?? '') == 'Employed' ? 'selected' : '' ?>>Employed
                                                                    </option>
                                                                    <option value="Selfemployed"
                                                                        <?= ($data['man2employedstat'] ?? '') == 'Selfemployed' ? 'selected' : '' ?>>
                                                                        Self-employed</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_nature_of_business"
                                                                    class="form-label">Nature of Business</label>
                                                                <input type="text" id="managing1_nature_of_business"
                                                                    name="managing1nature_of_business"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2natureofbusiness'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_nature_of_work"
                                                                    class="form-label">Nature of Work</label>
                                                                <input type="text" id="managing1_nature_of_work"
                                                                    name="managing1nature_of_work" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2natureofwork'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_employer_name"
                                                                    class="form-label">Employer Name</label>
                                                                <input type="text" id="managing1_employer_name"
                                                                    name="managing1employer_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2employername'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_affiliation"
                                                                    class="form-label">Outside Affiliation</label>
                                                                <input type="text" id="managing1_affiliation"
                                                                    name="managing1affiliation" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2outsideaffiliate'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="managing1_source_of_funds"
                                                                    class="form-label">Source of Funds</label>
                                                                <input type="text" id="managing1_source_of_funds"
                                                                    name="managing1source_of_funds" class="form-control"
                                                                    value="<?= htmlspecialchars($data['man2sourceoffunds'] ?? '') ?>">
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
                                                                <label for="secretary_full_name" class="form-label">Full
                                                                    Name</label>
                                                                <input type="text" id="secretary_full_name"
                                                                    name="secretary_full_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['secname'] ?? '') ?>">
                                                            </div>
                                                            <!-- <div class="col-md-4">
                                                                <label for="secretary_age"
                                                                    class="form-label">Age</label>
                                                                <input type="text" id="secretary_age"
                                                                    name="secretary_age" class="form-control"
                                                                    value="<?= htmlspecialchars($data['secage'] ?? '') ?>">
                                                            </div> -->
                                                            <div class="col-md-4">
                                                                <label for="secretary_nationality"
                                                                    class="form-label">Nationality</label>
                                                                <input type="text" id="secretary_nationality"
                                                                    name="secretary_nationality" class="form-control"
                                                                    value="<?= htmlspecialchars($data['secnationality'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="secretary_address"
                                                                    class="form-label">Address</label>
                                                                <input type="text" id="secretary_address"
                                                                    name="secretary_address" class="form-control"
                                                                    value="<?= htmlspecialchars($data['secaddress'] ?? '') ?>">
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
                                                                <label for="spa_full_name" class="form-label">Full
                                                                    Name</label>
                                                                <input type="text" id="spa_full_name"
                                                                    name="spa_full_name" class="form-control"
                                                                    value="<?= htmlspecialchars($data['spaname'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="spa_id" class="form-label">ID</label>
                                                                <input type="text" id="spa_id" name="spa_id"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['spaID'] ?? '') ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="spa_id_no" class="form-label">ID No.</label>
                                                                <input type="text" id="spa_id_no" name="spa_id_no"
                                                                    class="form-control"
                                                                    value="<?= htmlspecialchars($data['spaIDno'] ?? '') ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-action d-flex align-items-center justify-content-end gap-2">
                                            <div class="col-auto">
                                                <label for="signature_document" class="form-label">With signature or
                                                    without?</label>
                                                <select id="signature_document" name="signature_document"
                                                    class="form-select">
                                                    <option value="No" <?= ($data['doc_signature'] ?? '') == 'No' ? 'selected' : '' ?>>No</option>
                                                    <option value="Yes" <?= ($data['doc_signature'] ?? '') == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                                </select>
                                            </div>
                                            <button type="button" id="btn-cancel"
                                                onclick="window.location.href='/msp/msp/msp/tables/admin/admin-merchant-table.php'"
                                                class="btn btn-secondary">
                                                Cancel
                                            </button>

                                            <button type="submit" name="save" id="btn-save"
                                                formaction="/msp/msp/msp/tables/admin/update_merchant_admin.php"
                                                class="btn btn-success">
                                                Save Changes
                                            </button>

                                            <!-- Placeholder for Back button (hidden initially) -->
                                            <button type="button" id="btn-back" class="btn btn-primary" style="display:none;">
                                                Back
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
    <script src="/msp/msp/msp/assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="/msp/msp/msp/assets/js/core/popper.min.js"></script>
    <script src="/msp/msp/msp/assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="/msp/msp/msp/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="/msp/msp/msp/assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="/msp/msp/msp/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="/msp/msp/msp/assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="/msp/msp/msp/assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="/msp/msp/msp/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="/msp/msp/msp/assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="/msp/msp/msp/assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Google Maps Plugin -->
    <script src="/msp/msp/msp/assets/js/plugin/gmaps/gmaps.js"></script>

    <!-- Sweet Alert -->
    <script src="/msp/msp/msp/assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="/msp/msp/msp/assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="/msp/msp/msp/assets/js/setting-demo2.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let signatoryCounter = 0;
            let managingOfficerCounter = 0;

            // == Add Signatory ==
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

            // == Add Managing Officer ==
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

            // == Remove Card Logic ==
            function removeCard(card, type) {
                if (card.classList.contains('original-card')) {
                    alert("You cannot remove the original card.");
                    return;
                }

                card.remove();

                if (type == 'signatory' && signatoryCounter > 0) {
                    signatoryCounter--;
                } else if (type == 'managing' && managingOfficerCounter > 0) {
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
            if (event.key == "logged_out") {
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

    <!-- <script>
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
    </script> -->

    <!-- <script>
        document.addEventListener('DOMContentLoaded', function () {
            const monthsSelect = document.querySelector('select[name="months"]');
            const monthlyRentalInput = document.getElementById('monthly_rental');

            monthsSelect.addEventListener('change', function () {
                switch (this.value) {
                    case '3':
                        monthlyRentalInput.value = '900';
                        monthlyRentalInput.readOnly = true;
                        break;
                    case '12':
                    case '24':
                        monthlyRentalInput.value = '900';
                        monthlyRentalInput.readOnly = true;
                        break;
                    default:
                        monthlyRentalInput.value = '0';
                        monthlyRentalInput.readOnly = true;
                }
            });
        });
    </script> -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const industrySelect = document.getElementById('industry');
            const specificIndustryDiv = document.getElementById('specific_industry_div');

            const industryRates = {
                "Drugstore": { b: "0.90", s: "1.50" },
                "Gas Station": { b: "0.90", s: "1.50" },
                "Supermarket": { b: "1.00", s: "1.50" },
                "Cleaning Maintenance and Janitorial": { b: "1.30", s: "2.50" },
                "Real Estate Agents and Managers": { b: "1.30", s: "2.50" },
                "Miscellaneous Food Shops": { b: "1.80", s: "2.60" },
                "Fast Food": { b: "1.80", s: "2.60" },
                "Appliances": { b: "1.90", s: "2.60" },
                "Regular Merchants": { b: "2.20", s: "3.00" },
                "": { b: "", s: "" }
            };

            const allMdrFields = [
                'mdr_mastercard_domestic_b',
                'mdr_mastercard_international_b',
                'mdr_amex_b',
                'mdr_bancnet_b',
                'mdr_unionpay_b',
                'mdr_instapay_qrph_b',
                'mdr_wechat_b',
                'mdr_alipay_b',
                'mdr_mastercard_domestic',
                'mdr_mastercard_international',
                'mdr_amex',
                'mdr_bancnet',
                'mdr_unionpay',
                'mdr_instapay_qrph',
                'mdr_wechat',
                'mdr_alipay'
            ];

            function hasExistingMdrValues() {
                return allMdrFields.some(field => {
                    const input = document.querySelector(`input[name="${field}"]`);
                    return input && input.value.trim() !== '';
                });
            }

            function applyMDRRates(force = false) {
                const selected = industrySelect.value;

                specificIndustryDiv.style.display =
                    (selected == "Regular Merchants") ? "block" : "none";

                if (hasExistingMdrValues() && !force) return;

                const rates = industryRates[selected] || industryRates["Regular Merchants"];

                const isSpecialIndustry = [
                    "Gas Station",
                    "Drugstore",
                    "Supermarket"
                ].includes(selected);

                const cardTypes = [
                    'mdr_mastercard_domestic',
                    'mdr_mastercard_international',
                    'mdr_amex',
                    'mdr_bancnet',
                    'mdr_unionpay',
                    'mdr_instapay_qrph',
                    'mdr_wechat',
                    'mdr_alipay'
                ];

                cardTypes.forEach(prefix => {
                    const buyingInput = document.querySelector(`input[name="${prefix}_b"]`);
                    const sellingInput = document.querySelector(`input[name="${prefix}"]`);

                    // Default buying rate
                    let buyingRate = rates.b;

                    // Override special QR rates
                    if (isSpecialIndustry) {
                        if (prefix == 'mdr_alipay' || prefix == 'mdr_wechat') {
                            buyingRate = "0.70";
                        }
                        if (prefix == 'mdr_instapay_qrph') {
                            buyingRate = "0.80";
                        }
                    }

                    if (buyingInput) buyingInput.value = buyingRate;
                    if (sellingInput) sellingInput.value = rates.s;
                });
            }

            industrySelect.addEventListener('change', () => {
                applyMDRRates(true);
            });

            applyMDRRates(false);
        });
    </script>

    <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Function to get URL parameters
                function getUrlParam(param) {
                    const params = new URLSearchParams(window.location.search);
                    return params.get(param);
                }

                const action = getUrlParam('action');

                if (action === 'view') {
                    // Hide Cancel and Save buttons
                    const cancelBtn = document.getElementById('btn-cancel');
                    const saveBtn = document.getElementById('btn-save');
                    const backBtn = document.getElementById('btn-back');

                    if (cancelBtn) cancelBtn.style.display = 'none';
                    if (saveBtn) saveBtn.style.display = 'none';

                    // Show Back button
                    if (backBtn) {
                        backBtn.style.display = 'inline-block';
                        backBtn.onclick = function() {
                            window.history.back(); // goes back to previous page
                        };
                    }
                }
            });
    </script>

</body>

</html>