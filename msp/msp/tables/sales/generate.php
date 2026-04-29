<?php
// === Secure DB Connection ===
require_once __DIR__ . '/../../../../DB/connection.php';
session_start(); // <-- Make sure session is started

// === Fetch user details for activity logging ===
if (isset($_SESSION['login_id'])) {
    $loginId = $_SESSION['login_id'];

    $stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
    $stmt_user->bind_param("i", $loginId);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $user = $result_user->fetch_assoc();

    if ($user) {
        $userId = $user['login_id'];
        $userName = $user['fullname'];
        $userRole = $user['role'];
    } else {
        throw new Exception("User not found.");
    }
} else {
    throw new Exception("User not logged in.");
}

$id = $_GET['id'] ?? '';
$data = [];
$success = false;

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

    if ($data) {
        // === Derived values ===
        $merchantfullname = trim(($data['merchfname'] ?? '') . ' ' . ($data['merchmname'] ?? '') . ' ' . ($data['merchlname'] ?? ''));
        $fullbusinessaddress = trim(($data['businessaddress'] ?? '') . ', ' . ($data['businessbarangay'] ?? '') . ', ' . ($data['businesscity'] ?? '') . ', ' . ($data['businessprovince'] ?? ''));
        $fullmerchantaddress = trim(($data['merchaddress'] ?? '') . ', ' . ($data['merchbarangay'] ?? '') . ', ' . ($data['merchcity'] ?? ''));
        $advrentalpayment = $data['advrentalpayment'] ?? 0;

        //function for format no.
        function formatAccountNumber($input)
        {
            if (empty($input))
                return '';

            // Split into individual characters
            $digits = str_split($input);

            // Define custom spaces (12 gaps for 13 digits)
            $spaces = [5, 5, 10, 6, 5, 6, 6, 5, 6, 5, 6, 5];

            $formatted = '';
            $count = count($digits);

            for ($i = 0; $i < $count; $i++) {
                $formatted .= $digits[$i];

                // Add space if it's not the last digit
                if ($i < count($spaces)) {
                    $formatted .= str_repeat(' ', $spaces[$i]);
                }
            }

            return $formatted;
        }

        $formatted_account_no = formatAccountNumber($data['merchaccNo'] ?? '');
        $formatted_other_account_no = formatAccountNumber($data['merchaccNo1'] ?? '');
        $finalformatno = !empty($formatted_account_no) ? $formatted_account_no : $formatted_other_account_no;

        // === Transformed JSON Structure ===
        $data = [
            'document_no' => $data['docNo'] ?? '',
            'employee_name' => $data['casemployee'] ?? '',
            'employee_mobile' => $data['casmobile'] ?? '',
            'employee_designation' => $data['casdesig'] ?? '',
            'employee_email' => $data['casemail'] ?? '',
            'terminal_model' => $data['terminalmodel'] ?? '',
            'terminal_quantity' => $data['termqty'] ?? '',
            'months' => $data['monthly'] ?? '',
            'monthly_rental' => $data['monthlyterminal'] ?? '',
            'advrentalpayment' => $data['advrentalpayment'] ?? '',
            'other_scheme' => $data['other_scheme_amount'] ?? '',
            'date_submitted' => $data['datesub'] ?? '',
            'business_name' => $data['businessname'] ?? '',
            'dba_name' => $data['dbaname'] ?? '',
            'business_address' => $data['businessaddress'] ?? '',
            'business_barangay' => $data['businessbarangay'] ?? '',
            'business_city' => $data['businesscity'] ?? '',
            'business_province' => $data['businessprovince'] ?? '',
            'mailing_address' => $data['mailaddress'] ?? '',
            'business_zip_code' => $data['businesszipcode'] ?? '',
            'fullbusinessaddress' => $fullbusinessaddress,
            'tin_id' => $data['businesstaxid'] ?? '',
            'date_of_reg' => $data['regisdate'] ?? '',
            'country' => $data['businesscountry'] ?? '',
            'business_phone' => $data['businessNo'] ?? '',
            'business_email' => $data['businessemail'] ?? '',
            'form_of_business' => $data['formofbusiness'] ?? '',
            'with_beneficial' => $data['beneficial'] ?? '',
            'products_services' => $data['products'] ?? '',
            'chequeaddress' => $data['chequeaddress'] ?? '',
            'chequezipcode' => $data['chequezipcode'] ?? '',
            'source_of_funds' => $data['sourceoffunds'] ?? '',
            'merchant_first_name' => $data['merchfname'] ?? '',
            'merchant_middle_name' => $data['merchmname'] ?? '',
            'merchant_last_name' => $data['merchlname'] ?? '',
            'merchfullname' => $merchantfullname,
            'merchant_dob' => $data['merchdob'] ?? '',
            'merchant_pob' => $data['merchpob'] ?? '',
            'merchant_nationality' => $data['merchnationality'] ?? '',
            'merchant_address' => $data['merchaddress'] ?? '',
            'merchant_barangay' => $data['merchbarangay'] ?? '',
            'merchant_city' => $data['merchcity'] ?? '',
            'merchant_zip_code' => $data['merchant_zip_code'] ?? '',
            'fullmerchantaddress' => $fullmerchantaddress,
            'merchant_phone' => $data['merchNo'] ?? '',
            'merchant_phone1' => $data['merchNo1'] ?? '',
            'merchant_email' => $data['merchemail'] ?? '',
            'industry' => $data['merchindustry'] ?? '',
            'title' => $data['merchtitle'] ?? '',
            'bank_name' => $data['merchbankname'] ?? '',
            'account_no' => $data['merchaccNo'] ?? '',
            'other_account_no' => $data['merchaccNo1'] ?? '',
            'finalformatno' => $finalformatno,
            'id_type' => $data['merchidtype'] ?? '',
            'id_no' => $data['merchidNo'] ?? '',
            'employed_merchant' => $data['merchemployedstat'] ?? '',
            'nature_of_work' => $data['natureofwork'] ?? '',
            'employer_name' => $data['employername'] ?? '',
            'outside_affiliation' => $data['outsideaffiliate'] ?? '',
            'tin_sss_gsis' => $data['tinsssgsis'] ?? '',
            'contact_person' => $data['contactperson'] ?? '',
            'contact_person_no' => $data['contactpersonNo'] ?? '',
            'contact_person_email' => $data['contactpersonemail'] ?? '',
            'mdr_mastercard_domestic' => $data['mdr_mastercard_domestic'] ?? '',
            'mdr_mastercard_internat' => $data['mdr_mastercard_internat'] ?? '',
            'mdr_amex' => $data['mdr_amex'] ?? '',
            'mdr_bancnet' => $data['mdr_bancnet'] ?? '',
            'mdr_instapay_qrph' => $data['mdr_instapay_qrph'] ?? '',
            'mdr_unionpay' => $data['mdr_unionpay'] ?? '',
            'mdr_wechat' => $data['mdr_wechat'] ?? '',
            'mdr_alipay' => $data['mdr_alipay'] ?? '',
            'source_of_wealth' => $data['sourceofwealth'] ?? '',
            'size_of_business' => $data['sizeofbusiness'] ?? '',
            'types_of_product' => $data['typesofproduct'] ?? '',
            'us_person' => $data['USperson'] ?? '',
            'expected_frequency' => $data['expectedfrequency'] ?? '',
            'average_amount' => $data['averageamount'] ?? '',
            'purpose_of_account' => $data['purposeofacc'] ?? '',
            'modes_of_depositing' => $data['modesofdeposit'] ?? '',
            'mode_of_delivery' => $data['modeofdelivery'] ?? '',
            'secondary_license' => $data['secondarylicense'] ?? '',
            'public_position_related' => $data['publiclist'] ?? '',
            'family_position_related' => $data['familylist'] ?? '',
            'pep_position_related' => $data['PEPlist'] ?? '',
            'branch_referral' => $data['branchref'] ?? '',
            'request_type' => $data['reqtype'] ?? '',
            'payment_grouping' => $data['paymentgroup'] ?? '',
            'pos_plan' => $data['POS'] ?? '',
            'installment_rates' => $data['installmentrates'] ?? '',
            'signatory_full_name' => $data['sig1fullname'] ?? '',
            'signatory_dob' => $data['sig1dob'] ?? '',
            'signatory_pob' => $data['sig1placeofbirth'] ?? '',
            'signatory_nationality' => $data['sig1nationality'] ?? '',
            'signatory_designation' => $data['sig1desig'] ?? '',
            'signatory_address' => $data['sig1address'] ?? '',
            'signatory_tin_sss_gsis' => $data['sig1sss'] ?? '',
            'signatory_phone' => $data['sig1No'] ?? '',
            'signatory_email' => $data['sig1email'] ?? '',
            'signatory_industry' => $data['sig1industry'] ?? '',
            'signatory_employed' => $data['sig1employedstat'] ?? '',
            'signatory_nature_of_work' => $data['sig1natureofwork'] ?? '',
            'signatory_employer_name' => $data['sig1employername'] ?? '',
            'signatory_affiliation' => $data['sig1outsideaffiliate'] ?? '',
            'signatory1_full_name' => $data['sig2fullname'] ?? '',
            'signatory1_dob' => $data['sig2dob'] ?? '',
            'signatory1_pob' => $data['sig2placeofbirth'] ?? '',
            'signatory1_nationality' => $data['sig2nationality'] ?? '',
            'signatory1_designation' => $data['sig2desig'] ?? '',
            'signatory1_address' => $data['sig2address'] ?? '',
            'signatory1_tin_sss_gsis' => $data['sig2sss'] ?? '',
            'signatory1_phone' => $data['sig2No'] ?? '',
            'signatory1_email' => $data['sig2email'] ?? '',
            'signatory1_industry' => $data['sig2industry'] ?? '',
            'signatory1_employed' => $data['sig2employedstat'] ?? '',
            'signatory1_nature_of_work' => $data['sig2natureofwork'] ?? '',
            'signatory1_employer_name' => $data['sig2employername'] ?? '',
            'signatory1_affiliation' => $data['sig2outsideaffiliate'] ?? '',
            'managing_full_name' => $data['man1fullname'] ?? '',
            'managing_dob' => $data['man1dob'] ?? '',
            'managing_pob' => $data['man1placeofbirth'] ?? '',
            'managing_nationality' => $data['man1nationality'] ?? '',
            'managing_designation' => $data['man1desig'] ?? '',
            'managing_address' => $data['man1address'] ?? '',
            'managing_tin_sss_gsis' => $data['man1sss'] ?? '',
            'managing_phone' => $data['man1No'] ?? '',
            'managing_employed' => $data['man1employedstat'] ?? '',
            'managing_nature_of_business' => $data['man1natureofbusiness'] ?? '',
            'managing_nature_of_work' => $data['man1natureofwork'] ?? '',
            'managing_employer_name' => $data['man1employername'] ?? '',
            'managing_affiliation' => $data['man1outsideaffiliate'] ?? '',
            'managing_source_of_funds' => $data['man1sourceoffunds'] ?? '',
            'managing1_full_name' => $data['man2fullname'] ?? '',
            'managing1_dob' => $data['man2dob'] ?? '',
            'managing1_pob' => $data['man2placeofbirth'] ?? '',
            'managing1_nationality' => $data['man2nationality'] ?? '',
            'managing1_designation' => $data['man2desig'] ?? '',
            'managing1_address' => $data['man2address'] ?? '',
            'managing1_tin_sss_gsis' => $data['man2sss'] ?? '',
            'managing1_phone' => $data['man2No'] ?? '',
            'managing1_employed' => $data['man2employedstat'] ?? '',
            'managing1_nature_of_business' => $data['man2natureofbusiness'] ?? '',
            'managing1_nature_of_work' => $data['man2natureofwork'] ?? '',
            'managing1_employer_name' => $data['man2employername'] ?? '',
            'managing1_affiliation' => $data['man2outsideaffiliate'] ?? '',
            'managing1_source_of_funds' => $data['man2sourceoffunds'] ?? '',
            'secretary_full_name' => $data['secname'] ?? '',
            'secretary_age' => $data['secage'] ?? '',
            'secretary_nationality' => $data['secnationality'] ?? '',
            'secretary_address' => $data['secaddress'] ?? '',
            'spa_full_name' => $data['spaname'] ?? '',
            'spa_id' => $data['spaID'] ?? '',
            'spa_id_no' => $data['spaIDno'] ?? '',
            'signature_document' => $data['doc_signature'] ?? '',
        ];

        // === Save to JSON ===
        $jsonDir = $_SERVER['DOCUMENT_ROOT'] . '/msp/DocGen';

        if (!is_dir($jsonDir)) {
            mkdir($jsonDir, 0777, true);
        }

        $jsonPath = $jsonDir . '\\data.json';

        if (file_put_contents($jsonPath, json_encode($data, JSON_PRETTY_PRINT))) {

            $exePath = $_SERVER['DOCUMENT_ROOT'] . '/msp/DocGen/docgen.exe';

            if (file_exists($exePath)) {
                // Run exe and wait for it to finish (captures output)
                $output = [];
                $returnCode = 0;

                exec("\"$exePath\"", $output, $returnCode);

                $success = ($returnCode === 0);

            } else {
                echo "File not found: $exePath";
            }
        }

        // === Secure Document Download Logic ===
        $business_name = $data['business_name'] ?? '';
        $base_dir = realpath($_SERVER['DOCUMENT_ROOT'] . '/msp/DocGen/Document_Generated/'); // Ensure real path

        if (!$base_dir || !is_dir($base_dir)) {
            http_response_code(500);
            exit("Error: Invalid base directory.");
        }

        $file = ''; // Initialize file path

        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $business_name);

        if (!empty($safeName)) {

            // Get all files that match the business name
            $files = glob($base_dir . '/*');

            if (!empty($files)) {

                // Sort files by last modified time (newest first)
                usort($files, function($a, $b) {
                    return filemtime($b) - filemtime($a);
                });

                // Pick the latest file
                $file = realpath($files[0]);
            }
        }

        if ($file && file_exists($file)) {
            // Ensure file is inside the allowed directory (security check)
            if (strpos($file, $base_dir) !== 0) {
                http_response_code(403);
                exit("Access denied.");
            }

            // Clear output buffer to prevent corruption
            if (ob_get_length()) {
                ob_end_clean();
            }

            // Detect file extension for correct Content-Type
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $mime = 'application/octet-stream';
            switch ($ext) {
                case 'docx':
                    
                    $mime = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                    break;
                case 'pdf':
                    $mime = 'application/pdf';
                    break;
                case 'doc':
                    $mime = 'application/msword';
                    break;
            }

            // Set headers safely
            header('Content-Description: File Transfer');
            header('Content-Type: ' . $mime);
            header('Content-Disposition: attachment; filename="' . basename($file) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));

            // Disable output compression to prevent broken files
            if (function_exists('apache_setenv')) {
                @apache_setenv('no-gzip', 1);
            }
            @ini_set('zlib.output_compression', 'Off');

            // Safely output file contents
            $chunkSize = 8192; // 8 KB buffer
            $handle = fopen($file, 'rb');
            if ($handle) {
                while (!feof($handle)) {
                    echo fread($handle, $chunkSize);
                    flush();
                }
                fclose($handle);
            }

            // Optional: delete file after sending
            // unlink($file);

            exit;
        } else {
            http_response_code(404);
            echo "No matching document found for business name: " . htmlspecialchars($business_name);
        }


        // === Log Activity History ===
        date_default_timezone_set('Asia/Manila');
        $currentDate = date('Y-m-d H:i:s');
        $activity = "User $userName ($userRole) generate the document merchant details with ID: $id.";

        $stmt_log = $mysqli->prepare("INSERT INTO activity_history (login_id, name, role, activity, date_time) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt_log) {
            die("Prepare failed for activity logging: " . $mysqli->error);
        }

        $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);

        if (!$stmt_log->execute()) {
            die("Execute failed for activity logging: " . $stmt_log->error);
        }

        $stmt_log->close();
    }
}

if ($success) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Success</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
    <script>
        Swal.fire({
            icon: "success",
            title: "Success",
            html: "Successfully created the Document File!<br><br>The file has been saved in <b>C:\\\\Document_Generated</b>",
            confirmButtonText: "OK"
        }).then(() => {
            window.location.href = "/msp/msp/msp/tables/sales/sales-merchant-table.php";
        });
    </script>
    </body>
    </html>';
    exit; // Ensure no further output is sent
}
?>