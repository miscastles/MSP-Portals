<?php
// === Secure DB Connection ===
require_once __DIR__ . '/../../../../DB/connection.php';

session_start(); // Ensure session is active

// Fetch user details for activity logging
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

// Expect merchant_id as numeric identifier from POST data
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("Invalid or missing merchant ID.");
}
$generatedId = (int)$_POST['id'];

// CITAS details
$document_no         = isset($_POST['document_no']) ? $_POST['document_no'] : '';
$employee_name       = isset($_POST['employee_name']) ? $_POST['employee_name'] : '';
$employee_mobile     = isset($_POST['employee_mobile']) ? $_POST['employee_mobile'] : '';
$employee_designation = isset($_POST['employee_designation']) ? $_POST['employee_designation'] : '';
$employee_email      = isset($_POST['employee_email']) ? $_POST['employee_email'] : '';
$terminal_model      = isset($_POST['terminal_model']) ? $_POST['terminal_model'] : '';
$terminal_quantity   = isset($_POST['terminal_quantity']) ? $_POST['terminal_quantity'] : '';
$months              = isset($_POST['months']) ? $_POST['months'] : '';
$monthly_rental      = isset($_POST['monthly_rental']) ? $_POST['monthly_rental'] : '';

$date_submitted = isset($_POST['date_submitted']) ? trim($_POST['date_submitted']) : '';

if (empty($date_submitted)) {
    $date_submitted = '0000-00-00';
} else {
    $timestamp = strtotime($date_submitted);
    $date_submitted = ($timestamp !== false) ? date('Y-m-d', $timestamp) : '0000-00-00';
}

// $merchant_status      = "COMPLETE";
$signature_document      = isset($_POST['signature_document']) ? $_POST['signature_document'] : '';
// $advrentalpayment      = isset($_POST['advrentalpayment']) ? $_POST['advrentalpayment'] : '';
// $other_scheme_amount     = isset($_POST['other_scheme_amount']) ? $_POST['other_scheme_amount'] : '';
$ada_type           = isset($_POST['ada_type']) ? $_POST['ada_type'] : '';

if (!empty($_POST['other_scheme']) && $_POST['other_scheme'] != 0) {
    $other_scheme_amount = $_POST['other_scheme'];
}

elseif (!empty($_POST['advrentalpayment']) && $_POST['advrentalpayment'] != 0) {
    $advrentalpayment = $_POST['advrentalpayment'];
}

// 3️⃣ ONLY compute if still empty or zero
if (empty($advrentalpayment) || $advrentalpayment == 0) {

    // Convert to numbers
    $months_num = is_numeric($months) ? (float)$months : 0;
    $monthly_rental_num = is_numeric($monthly_rental) ? (float)$monthly_rental : 0;

    // Adjust months
    if ($months == 12) {
        $months_num -= 2;
    } elseif ($months == 24) {
        $months_num -= 4;
    }

    // ✅ This will NOT run if advrentalpayment is already set
    $advrentalpayment1 = $months_num * $monthly_rental_num;
    $advrentalpayment  = $terminal_quantity * $advrentalpayment1;
}

// Business details
$business_name           = isset($_POST['business_name']) ? $_POST['business_name'] : '';
$dba_name                = isset($_POST['dba_name']) ? $_POST['dba_name'] : '';
$business_address        = isset($_POST['business_address']) ? $_POST['business_address'] : '';
$business_barangay       = isset($_POST['business_barangay']) ? $_POST['business_barangay'] : '';
$business_city           = isset($_POST['business_city']) ? $_POST['business_city'] : '';
$business_province       = isset($_POST['business_province']) ? $_POST['business_province'] : '';
$fullbusinessaddress = $business_address . ', ' . $business_barangay . ', ' . $business_city . ', ' . $business_province;
$mailing_address         = isset($_POST['mailing_address']) ? $_POST['mailing_address'] : '';
$business_zip_code       = isset($_POST['business_zip_code']) ? $_POST['business_zip_code'] : '';
$tin_id                  = isset($_POST['tin_id']) ? $_POST['tin_id'] : '';
$date_of_reg             = isset($_POST['date_of_reg']) ? $_POST['date_of_reg'] : '';
$country                 = isset($_POST['country']) ? $_POST['country'] : '';
$business_phone          = isset($_POST['business_phone']) ? $_POST['business_phone'] : '';
$business_email          = isset($_POST['business_email']) ? $_POST['business_email'] : '';
$form_of_business        = isset($_POST['form_of_business']) ? $_POST['form_of_business'] : '';
$with_beneficial         = isset($_POST['with_beneficial']) ? $_POST['with_beneficial'] : '';
$business_designation    = isset($_POST['business_designation']) ? $_POST['business_designation'] : '';
$products_services       = isset($_POST['products_services']) ? $_POST['products_services'] : '';
$mdr_mastercard_domestic = isset($_POST['mdr_mastercard_domestic']) ? $_POST['mdr_mastercard_domestic'] : '';
$mdr_mastercard_internat = isset($_POST['mdr_mastercard_international']) ? $_POST['mdr_mastercard_international'] : '';
$mdr_amex                = isset($_POST['mdr_amex']) ? $_POST['mdr_amex'] : '';
$mdr_bancnet             = isset($_POST['mdr_bancnet']) ? $_POST['mdr_bancnet'] : '';
$mdr_instapay_qrph       = isset($_POST['mdr_instapay_qrph']) ? $_POST['mdr_instapay_qrph'] : '';
$mdr_unionpay            = isset($_POST['mdr_unionpay']) ? $_POST['mdr_unionpay'] : '';
$mdr_wechat              = isset($_POST['mdr_wechat']) ? $_POST['mdr_wechat'] : '';
$mdr_alipay              = isset($_POST['mdr_alipay']) ? $_POST['mdr_alipay'] : '';
$mdr_mastercard_domestic_b = isset($_POST['mdr_mastercard_domestic_b']) ? $_POST['mdr_mastercard_domestic_b'] : '';
$mdr_mastercard_internat_b = isset($_POST['mdr_mastercard_international_b']) ? $_POST['mdr_mastercard_international_b'] : '';
$mdr_amex_b                = isset($_POST['mdr_amex_b']) ? $_POST['mdr_amex_b'] : '';
$mdr_bancnet_b             = isset($_POST['mdr_bancnet_b']) ? $_POST['mdr_bancnet_b'] : '';
$mdr_instapay_qrph_b       = isset($_POST['mdr_instapay_qrph_b']) ? $_POST['mdr_instapay_qrph_b'] : '';
$mdr_unionpay_b            = isset($_POST['mdr_unionpay_b']) ? $_POST['mdr_unionpay_b'] : '';
$mdr_wechat_b              = isset($_POST['mdr_wechat_b']) ? $_POST['mdr_wechat_b'] : '';
$mdr_alipay_b              = isset($_POST['mdr_alipay_b']) ? $_POST['mdr_alipay_b'] : '';
$chequeaddress_b           = isset($_POST['chequeaddress_b']) ? $_POST['chequeaddress_b'] : '';
$chequezipcode_b           = isset($_POST['chequezipcode_b']) ? $_POST['chequezipcode_b'] : '';
$chequeaddress           = isset($_POST['chequeaddress']) ? $_POST['chequeaddress'] : '';
$chequezipcode           = isset($_POST['chequezipcode']) ? $_POST['chequezipcode'] : '';

// Merchant details
$merchant_first_name       = isset($_POST['merchant_first_name']) ? $_POST['merchant_first_name'] : '';
$merchant_middle_name      = isset($_POST['merchant_middle_name']) ? $_POST['merchant_middle_name'] : '';
$merchant_last_name        = isset($_POST['merchant_last_name']) ? $_POST['merchant_last_name'] : '';

// Get only the first letter of the middle name and append a period (if it exists)
$middle_initial = $merchant_middle_name ? strtoupper($merchant_middle_name[0]) . '.' : '';

// Construct fullname in the format: Last M. First
$merchantfullname = trim("$merchant_last_name $middle_initial $merchant_first_name");

$merchant_dob              = isset($_POST['merchant_dob']) ? $_POST['merchant_dob'] : '';
$merchant_pob              = isset($_POST['merchant_pob']) ? $_POST['merchant_pob'] : '';
$merchant_nationality      = isset($_POST['merchant_nationality']) ? $_POST['merchant_nationality'] : '';
$merchant_address          = isset($_POST['merchant_address']) ? $_POST['merchant_address'] : '';
$merchant_barangay         = isset($_POST['merchant_barangay']) ? $_POST['merchant_barangay'] : '';
$merchant_city             = isset($_POST['merchant_city']) ? $_POST['merchant_city'] : '';
$merchant_zip_code         = isset($_POST['merchant_zip_code']) ? $_POST['merchant_zip_code'] : '';
$fullmerchantaddress = $merchant_address . ', ' . $merchant_barangay . ', ' . $merchant_city . ', ' . $merchant_zip_code;
$merchant_phone            = isset($_POST['merchant_phone']) ? $_POST['merchant_phone'] : '';
$merchant_phone1            = isset($_POST['merchant_phone1']) ? $_POST['merchant_phone1'] : '';
$merch_designation         = isset($_POST['merch_designation']) ? $_POST['merch_designation'] : '';
$source_of_funds           = isset($_POST['source_of_funds']) ? $_POST['source_of_funds'] : '';
$merchant_email            = isset($_POST['merchant_email']) ? $_POST['merchant_email'] : '';
$industry                  = !empty($_POST['specific_industry_type']) ? $_POST['specific_industry_type'] : (isset($_POST['industry']) ? $_POST['industry'] : '');
$title                     = isset($_POST['title']) ? $_POST['title'] : '';
$bank_name                 = isset($_POST['bank_name']) ? $_POST['bank_name'] : '';
$account_no                = isset($_POST['account_no']) ? $_POST['account_no'] : '';
$other_account_no          = isset($_POST['other_account_no']) ? $_POST['other_account_no'] : '';

//function for format no.
function formatAccountNumber($input)
{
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

$formatted_account_no = formatAccountNumber($account_no);
$formatted_other_account_no = formatAccountNumber($other_account_no);
$finalformatno = $formatted_account_no ?: $formatted_other_account_no;

$id_type                   = isset($_POST['id_type']) ? $_POST['id_type'] : '';
$id_no                     = isset($_POST['id_no']) ? $_POST['id_no'] : '';
$employed_merchant         = isset($_POST['employed_merchant']) ? $_POST['employed_merchant'] : '';
$nature_of_work            = isset($_POST['nature_of_work']) ? $_POST['nature_of_work'] : '';
$employer_name             = isset($_POST['employer_name']) ? $_POST['employer_name'] : '';
$outside_affiliation       = isset($_POST['outside_affiliation']) ? $_POST['outside_affiliation'] : '';
$tin_sss_gsis              = isset($_POST['tin_sss_gsis']) ? $_POST['tin_sss_gsis'] : '';
$contact_person            = isset($_POST['contact_person']) ? $_POST['contact_person'] : '';
$contact_person_no         = isset($_POST['contact_person_no']) ? $_POST['contact_person_no'] : '';
$contact_person_email      = isset($_POST['contact_person_email']) ? $_POST['contact_person_email'] : '';
$source_of_wealth          = isset($_POST['source_of_wealth']) ? $_POST['source_of_wealth'] : '';
$size_of_business          = isset($_POST['size_of_business']) ? $_POST['size_of_business'] : '';
$types_of_product          = isset($_POST['types_of_product']) ? $_POST['types_of_product'] : '';
$us_person                 = isset($_POST['us_person']) ? $_POST['us_person'] : '';
$expected_frequency        = isset($_POST['expected_frequency']) ? $_POST['expected_frequency'] : '';
$average_amount            = isset($_POST['average_amount']) ? $_POST['average_amount'] : '';
$purpose_of_account        = isset($_POST['purpose_of_account']) ? $_POST['purpose_of_account'] : '';
$modes_of_depositing       = isset($_POST['modes_of_depositing']) ? $_POST['modes_of_depositing'] : '';
$mode_of_delivery          = isset($_POST['mode_of_delivery']) ? $_POST['mode_of_delivery'] : '';
$secondary_license         = isset($_POST['secondary_license']) ? $_POST['secondary_license'] : '';
$public_position_related   = isset($_POST['public_position_related']) ? $_POST['public_position_related'] : '';
$family_position_related   = isset($_POST['family_position_related']) ? $_POST['family_position_related'] : '';
$pep_position_related      = isset($_POST['pep_position_related']) ? $_POST['pep_position_related'] : '';
$branch_referral           = isset($_POST['branch_referral']) ? $_POST['branch_referral'] : '';
$request_type              = isset($_POST['request_type']) ? $_POST['request_type'] : '';
$payment_grouping          = isset($_POST['payment_grouping']) ? $_POST['payment_grouping'] : '';
$pos_plan                  = isset($_POST['pos_plan']) ? $_POST['pos_plan'] : '';
$installment_rates         = isset($_POST['installment_rates']) ? $_POST['installment_rates'] : '';

//Signatory details - changed from array syntax to regular field names
$signatory_full_name            = isset($_POST['signatory_full_name']) ? $_POST['signatory_full_name'] : '';
$signatory_dob                  = isset($_POST['signatory_dob']) ? $_POST['signatory_dob'] : '';
$signatory_pob                  = isset($_POST['signatory_pob']) ? $_POST['signatory_pob'] : '';
$signatory_nationality          = isset($_POST['signatory_nationality']) ? $_POST['signatory_nationality'] : '';
$signatory_designation          = isset($_POST['signatory_designation']) ? $_POST['signatory_designation'] : '';
$signatory_address              = isset($_POST['signatory_address']) ? $_POST['signatory_address'] : '';
$signatory_tin_sss_gsis         = isset($_POST['signatory_tin_sss_gsis']) ? $_POST['signatory_tin_sss_gsis'] : '';
$signatory_phone                = isset($_POST['signatory_phone']) ? $_POST['signatory_phone'] : '';
$signatory_email                = isset($_POST['signatory_email']) ? $_POST['signatory_email'] : '';
$signatory_industry             = isset($_POST['signatory_industry']) ? $_POST['signatory_industry'] : '';
$signatory_employed             = isset($_POST['signatory_employed']) ? $_POST['signatory_employed'] : '';
$signatory_nature_of_work       = isset($_POST['signatory_nature_of_work']) ? $_POST['signatory_nature_of_work'] : '';
$signatory_employer_name        = isset($_POST['signatory_employer_name']) ? $_POST['signatory_employer_name'] : '';
$signatory_affiliation          = isset($_POST['signatory_affiliation']) ? $_POST['signatory_affiliation'] : '';

$signatory1_full_name            = isset($_POST['signatory1full_name']) ? $_POST['signatory1full_name'] : '';
$signatory1_dob                  = isset($_POST['signatory1dob']) ? $_POST['signatory1dob'] : '';
$signatory1_pob                  = isset($_POST['signatory1pob']) ? $_POST['signatory1pob'] : '';
$signatory1_nationality          = isset($_POST['signatory1nationality']) ? $_POST['signatory1nationality'] : '';
$signatory1_designation          = isset($_POST['signatory1designation']) ? $_POST['signatory1designation'] : '';
$signatory1_address              = isset($_POST['signatory1address']) ? $_POST['signatory1address'] : '';
$signatory1_tin_sss_gsis         = isset($_POST['signatory1tin_sss_gsis']) ? $_POST['signatory1tin_sss_gsis'] : '';
$signatory1_phone                = isset($_POST['signatory1phone']) ? $_POST['signatory1phone'] : '';
$signatory1_email                = isset($_POST['signatory1email']) ? $_POST['signatory1email'] : '';
$signatory1_industry             = isset($_POST['signatory1industry']) ? $_POST['signatory1industry'] : '';
$signatory1_employed             = isset($_POST['signatory1employed']) ? $_POST['signatory1employed'] : '';
$signatory1_nature_of_work       = isset($_POST['signatory1nature_of_work']) ? $_POST['signatory1nature_of_work'] : '';
$signatory1_employer_name        = isset($_POST['signatory1employer_name']) ? $_POST['signatory1employer_name'] : '';
$signatory1_affiliation          = isset($_POST['signatory1affiliation']) ? $_POST['signatory1affiliation'] : '';

//Managing Officer details - changed from array syntax to regular field names
$managing_full_name          = isset($_POST['managing_full_name']) ? $_POST['managing_full_name'] : '';
$managing_dob                = isset($_POST['managing_dob']) ? $_POST['managing_dob'] : '';
$managing_pob                = isset($_POST['managing_pob']) ? $_POST['managing_pob'] : '';
$managing_nationality        = isset($_POST['managing_nationality']) ? $_POST['managing_nationality'] : '';
$managing_designation        = isset($_POST['managing_designation']) ? $_POST['managing_designation'] : '';
$managing_address            = isset($_POST['managing_address']) ? $_POST['managing_address'] : '';
$managing_tin_sss_gsis       = isset($_POST['managing_tin_sss_gsis']) ? $_POST['managing_tin_sss_gsis'] : '';
$managing_phone              = isset($_POST['managing_phone']) ? $_POST['managing_phone'] : '';
$managing_employed           = isset($_POST['managing_employed']) ? $_POST['managing_employed'] : '';
$managing_nature_of_business = isset($_POST['managing_nature_of_business']) ? $_POST['managing_nature_of_business'] : '';
$managing_nature_of_work     = isset($_POST['managing_nature_of_work']) ? $_POST['managing_nature_of_work'] : '';
$managing_employer_name      = isset($_POST['managing_employer_name']) ? $_POST['managing_employer_name'] : '';
$managing_affiliation        = isset($_POST['managing_affiliation']) ? $_POST['managing_affiliation'] : '';
$managing_source_of_funds    = isset($_POST['managing_source_of_funds']) ? $_POST['managing_source_of_funds'] : '';

$managing1_full_name          = isset($_POST['managing1full_name']) ? $_POST['managing1full_name'] : '';
$managing1_dob                = isset($_POST['managing1dob']) ? $_POST['managing1dob'] : '';
$managing1_pob                = isset($_POST['managing1pob']) ? $_POST['managing1pob'] : '';
$managing1_nationality        = isset($_POST['managing1nationality']) ? $_POST['managing1nationality'] : '';
$managing1_designation        = isset($_POST['managing1designation']) ? $_POST['managing1designation'] : '';
$managing1_address            = isset($_POST['managing1address']) ? $_POST['managing1address'] : '';
$managing1_tin_sss_gsis       = isset($_POST['managing1tin_sss_gsis']) ? $_POST['managing1tin_sss_gsis'] : '';
$managing1_phone              = isset($_POST['managing1phone']) ? $_POST['managing1phone'] : '';
$managing1_employed           = isset($_POST['managing1employed']) ? $_POST['managing1employed'] : '';
$managing1_nature_of_business = isset($_POST['managing1nature_of_business']) ? $_POST['managing1nature_of_business'] : '';
$managing1_nature_of_work     = isset($_POST['managing1nature_of_work']) ? $_POST['managing1nature_of_work'] : '';
$managing1_employer_name      = isset($_POST['managing1employer_name']) ? $_POST['managing1employer_name'] : '';
$managing1_affiliation        = isset($_POST['managing1affiliation']) ? $_POST['managing1affiliation'] : '';
$managing1_source_of_funds    = isset($_POST['managing1source_of_funds']) ? $_POST['managing1source_of_funds'] : '';

//Secretary details
$secretary_full_name    = isset($_POST['secretary_full_name']) ? $_POST['secretary_full_name'] : '';
$secretary_age          = isset($_POST['secretary_age']) ? $_POST['secretary_age'] : '';
$secretary_nationality  = isset($_POST['secretary_nationality']) ? $_POST['secretary_nationality'] : '';
$secretary_address      = isset($_POST['secretary_address']) ? $_POST['secretary_address'] : '';

//SPA details
$spa_full_name = isset($_POST['spa_full_name']) ? $_POST['spa_full_name'] : '';
$spa_id        = isset($_POST['spa_id']) ? $_POST['spa_id'] : '';
$spa_id_no     = isset($_POST['spa_id_no']) ? $_POST['spa_id_no'] : '';

// === Insert CITAS details into 'citas' table ===
$citasInsertQuery = "UPDATE citas SET 
    docNo = ?, 
    casemployee = ?, 
    casmobile = ?, 
    casdesig = ?, 
    casemail = ?, 
    terminalmodel = ?, 
    termqty = ?, 
    monthly = ?, 
    monthlyterminal = ?,
    advrentalpayment = ?,
    other_scheme_amount = ?,
    datesub = ?,
    -- merchant_status = ?,
    doc_signature = ?,
    mcc_ada = ?
    WHERE citas_id = ?";

$stmt = $mysqli->prepare($citasInsertQuery);
if (!$stmt) {
    die("Prepare failed for CITAS details: " . $mysqli->error);
}

$stmt->bind_param(
    "sssssssdddsssis",
    $document_no,
    $employee_name,
    $employee_mobile,
    $employee_designation,
    $employee_email,
    $terminal_model,
    $terminal_quantity,
    $months,
    $monthly_rental,
    $advrentalpayment,
    $other_scheme_amount,
    $date_submitted,
    //$merchant_status,
    $signature_document,
    $ada_type,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for CITAS details: " . $stmt->error);
}

$stmt->close();

// === Insert Business details in 'business' table ===
$businessInsertQuery = "UPDATE business SET 
    businessname = ?, 
    dbaname = ?, 
    businessaddress = ?, 
    businessbarangay = ?, 
    businesscity = ?, 
    businessprovince = ?,
    businesszipcode = ?,
    mailaddress = ?, 
    fullbusinessaddress = ?, 
    businesstaxid = ?, 
    regisdate = ?, 
    businesscountry = ?, 
    businessNo = ?,  
    businessemail = ?, 
    formofbusiness = ?, 
    beneficial = ?, 
    products = ?,
    mdr_mastercard_domestic = ?,
    mdr_mastercard_internat = ?,
    mdr_amex = ?,
    mdr_bancnet = ?,
    mdr_instapay_qrph = ?,
    mdr_unionpay = ?,
    mdr_wechat = ?,
    mdr_alipay = ?,
    mdr_mastercard_domestic_b = ?,
    mdr_mastercard_internat_b = ?,
    mdr_amex_b = ?,
    mdr_bancnet_b = ?,
    mdr_instapay_qrph_b = ?,
    mdr_unionpay_b = ?,
    mdr_wechat_b = ?,
    mdr_alipay_b = ?,
    chequeaddress = ?,
    chequezipcode = ?
    WHERE business_id = ?";

$stmt = $mysqli->prepare($businessInsertQuery);
if (!$stmt) {
    die("Prepare failed for Business details: " . $mysqli->error);
}

$stmt->bind_param(
    "sssssssssssssssssddddddddddddddddssi",
    $business_name,
    $dba_name,
    $business_address,
    $business_barangay,
    $business_city,
    $business_province,
    $business_zip_code,
    $mailing_address,
    $fullbusinessaddress,
    $tin_id,
    $date_of_reg,
    $country,
    $business_phone,
    $business_email,
    $form_of_business,
    $with_beneficial,
    $products_services,
    $mdr_mastercard_domestic,
    $mdr_mastercard_internat,
    $mdr_amex,
    $mdr_bancnet,
    $mdr_instapay_qrph,
    $mdr_unionpay,
    $mdr_wechat,
    $mdr_alipay,
    $mdr_mastercard_domestic_b,
    $mdr_mastercard_internat_b,
    $mdr_amex_b,
    $mdr_bancnet_b,
    $mdr_instapay_qrph_b,
    $mdr_unionpay_b,
    $mdr_wechat_b,
    $mdr_alipay_b,
    $chequeaddress,
    $chequezipcode,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for Business details: " . $stmt->error);
}

$stmt->close();

// === Insert Merchant details in 'merchant1' table === 
$merchant1UpdateQuery = "UPDATE merchant1 SET  
    merchfname = ?,
    merchmname = ?,
    merchlname = ?,
    merchfullname = ?,
    merchdob = ?,
    merchpob = ?,
    merchnationality = ?,
    merchaddress = ?,
    merchbarangay = ?,
    merchcity = ?,
    merchant_zip_code = ?,
    fullmerchantaddress = ?,
    merchNo = ?,
    merchNo1 = ?,
    merchdesig = ?,
    sourceoffunds = ?,
    merchemail = ?,
    merchindustry = ?,
    merchtitle = ?,
    merchbankname = ?,
    merchaccNo = ?,
    merchaccNo1 = ?,
    merchidtype = ?,
    merchidNo = ?,
    merchemployedstat = ?
    WHERE merchant1_id = ?";

$stmt = $mysqli->prepare($merchant1UpdateQuery);
if (!$stmt) {
    die("Prepare failed for Merchant1 details: " . $mysqli->error);
}

$stmt->bind_param(
    "ssssssssssssssssssssssssss",
    $merchant_first_name,
    $merchant_middle_name,
    $merchant_last_name,
    $merchantfullname,
    $merchant_dob,
    $merchant_pob,
    $merchant_nationality,
    $merchant_address,
    $merchant_barangay,
    $merchant_city,
    $merchant_zip_code,
    $fullmerchantaddress,
    $merchant_phone,
    $merchant_phone1,
    $merch_designation,
    $source_of_funds,
    $merchant_email,
    $industry,
    $title,
    $bank_name,
    $account_no,
    $other_account_no,
    $id_type,
    $id_no,
    $employed_merchant,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for Merchant details: " . $stmt->error);
}

$stmt->close();

// === Insert Merchant2 details in 'merchant2' table === 
$merchantInsertQuery = "UPDATE merchant2 SET  
    natureofwork = ?,
    employername = ?,
    outsideaffiliate = ?,
    tinsssgsis = ?,
    contactperson = ?,
    contactpersonNo = ?,
    contactpersonemail = ?,
    sourceofwealth = ?,
    sizeofbusiness = ?,
    typesofproduct = ?,
    USperson = ?,
    expectedfrequency = ?,
    averageamount = ?,
    purposeofacc = ?,
    modesofdeposit = ?,
    modeofdelivery = ?,
    secondarylicense = ?,
    publiclist = ?,
    familylist = ?,
    PEPlist = ?,
    branchref = ?,
    reqtype = ?,
    paymentgroup = ?,
    POS = ?,
    installmentrates = ?
    WHERE merchant2_id = ?";

$stmt = $mysqli->prepare($merchantInsertQuery);
if (!$stmt) {
    die("Prepare failed for Merchant2 details: " . $mysqli->error);
}

$stmt->bind_param(
    "ssssssssssssssssssssssssss",
    $nature_of_work,
    $employer_name,
    $outside_affiliation,
    $tin_sss_gsis,
    $contact_person,
    $contact_person_no,
    $contact_person_email,
    $source_of_wealth,
    $size_of_business,
    $types_of_product,
    $us_person,
    $expected_frequency,
    $average_amount,
    $purpose_of_account,
    $modes_of_depositing,
    $mode_of_delivery,
    $secondary_license,
    $public_position_related,
    $family_position_related,
    $pep_position_related,
    $branch_referral,
    $request_type,
    $payment_grouping,
    $pos_plan,
    $installment_rates,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for Merchant2 details: " . $stmt->error);
}

$stmt->close();

// === Insert Signatories details in 'signatories' table === 
$merchantInsertQuery = "UPDATE signatories SET
    sig1fullname = ?, 
    sig1dob = ?, 
    sig1placeofbirth = ?, 
    sig1nationality = ?, 
    sig1desig = ?, 
    sig1address = ?, 
    sig1sss = ?, 
    sig1No = ?, 
    sig1email = ?, 
    sig1industry = ?, 
    sig1employedstat = ?, 
    sig1natureofwork = ?, 
    sig1employername = ?, 
    sig1outsideaffiliate = ?,
    sig2fullname = ?, 
    sig2dob = ?, 
    sig2placeofbirth = ?, 
    sig2nationality = ?, 
    sig2desig = ?, 
    sig2address = ?, 
    sig2sss = ?, 
    sig2No = ?, 
    sig2email = ?, 
    sig2industry = ?, 
    sig2employedstat = ?, 
    sig2natureofwork = ?, 
    sig2employername = ?, 
    sig2outsideaffiliate = ?
    WHERE signatory_id = ?";

$stmt = $mysqli->prepare($merchantInsertQuery);
if (!$stmt) {
    die("Prepare failed for Signatories details: " . $mysqli->error);
}

$stmt->bind_param(
    "sssssssssssssssssssssssssssss",
    $signatory_full_name,
    $signatory_dob,
    $signatory_pob,
    $signatory_nationality,
    $signatory_designation,
    $signatory_address,
    $signatory_tin_sss_gsis,
    $signatory_phone,
    $signatory_email,
    $signatory_industry,
    $signatory_employed,
    $signatory_nature_of_work,
    $signatory_employer_name,
    $signatory_affiliation,
    $signatory1_full_name,
    $signatory1_dob,
    $signatory1_pob,
    $signatory1_nationality,
    $signatory1_designation,
    $signatory1_address,
    $signatory1_tin_sss_gsis,
    $signatory1_phone,
    $signatory1_email,
    $signatory1_industry,
    $signatory1_employed,
    $signatory1_nature_of_work,
    $signatory1_employer_name,
    $signatory1_affiliation,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for Signatories details: " . $stmt->error);
}

$stmt->close();

// === Insert Managing Officer details in 'managing_officer' table === 
$merchantInsertQuery = "UPDATE managing_officer SET
    man1fullname = ?,
    man1dob = ?,
    man1placeofbirth = ?,
    man1nationality = ?,
    man1desig = ?,
    man1address = ?,
    man1sss = ?,
    man1No = ?,
    man1employedstat = ?,
    man1natureofbusiness = ?,
    man1natureofwork = ?,
    man1employername = ?,
    man1outsideaffiliate = ?,
    man1sourceoffunds = ?,
    man2fullname = ?,
    man2dob = ?,
    man2placeofbirth = ?,
    man2nationality = ?,
    man2desig = ?,
    man2address = ?,
    man2sss = ?,
    man2No = ?,
    man2employedstat = ?,
    man2natureofbusiness = ?,
    man2natureofwork = ?,
    man2employername = ?,
    man2outsideaffiliate = ?,
    man2sourceoffunds = ?
    WHERE manager_id = ?";

$stmt = $mysqli->prepare($merchantInsertQuery);
if (!$stmt) {
    die("Prepare failed for Managing Officer details: " . $mysqli->error);
}

$stmt->bind_param(
    "sssssssssssssssssssssssssssss",
    $managing_full_name,
    $managing_dob,
    $managing_pob,
    $managing_nationality,
    $managing_designation,
    $managing_address,
    $managing_tin_sss_gsis,
    $managing_phone,
    $managing_employed,
    $managing_nature_of_business,
    $managing_nature_of_work,
    $managing_employer_name,
    $managing_affiliation,
    $managing_source_of_funds,
    $managing1_full_name,
    $managing1_dob,
    $managing1_pob,
    $managing1_nationality,
    $managing1_designation,
    $managing1_address,
    $managing1_tin_sss_gsis,
    $managing1_phone,
    $managing1_employed,
    $managing1_nature_of_business,
    $managing1_nature_of_work,
    $managing1_employer_name,
    $managing1_affiliation,
    $managing1_source_of_funds,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for Managing Officer details: " . $stmt->error);
}

$stmt->close();

// === Insert Secretary details in 'secretary' table === 
$merchantInsertQuery = "UPDATE secretary SET
    secname = ?,
    secage = ?,
    secnationality = ?,
    secaddress = ?
    WHERE sec_id = ?";

$stmt = $mysqli->prepare($merchantInsertQuery);
if (!$stmt) {
    die("Prepare failed for Secretary details: " . $mysqli->error);
}

$stmt->bind_param(
    "sssss",
    $secretary_full_name,
    $secretary_age,
    $secretary_nationality,
    $secretary_address,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for Secretary details: " . $stmt->error);
}

$stmt->close();

// === Insert SPA details in 'spa' table === 
$merchantInsertQuery = "UPDATE spa SET
    spaname = ?,
    spaID = ?,
    spaIDno = ?
    WHERE spa_id = ?";

$stmt = $mysqli->prepare($merchantInsertQuery);
if (!$stmt) {
    die("Prepare failed for SPA details: " . $mysqli->error);
}

$stmt->bind_param(
    "ssss",
    $spa_full_name,
    $spa_id,
    $spa_id_no,
    $generatedId
);

if (!$stmt->execute()) {
    die("Execute failed for SPA details: " . $stmt->error);
}

$stmt->close();

// // === Map All Form Fields ===
// $data = [
//     'document_no' => $_POST['document_no'] ?? '',
//     'employee_name' => $_POST['employee_name'] ?? '',
//     'employee_mobile' => $_POST['employee_mobile'] ?? '',
//     'employee_designation' => $_POST['employee_designation'] ?? '',
//     'employee_email' => $_POST['employee_email'] ?? '',
//     'terminal_model' => $_POST['terminal_model'] ?? '',
//     'terminal_quantity' => $_POST['terminal_quantity'] ?? '',
//     'months' => $_POST['months'] ?? '',
//     'monthly_rental' => $_POST['monthly_rental'] ?? '',
//     'advrentalpayment' => $advrentalpayment,
//     'date_submitted' => $_POST['date_submitted'] ?? '',
//     'business_name' => $_POST['business_name'] ?? '',
//     'dba_name' => $_POST['dba_name'] ?? '',
//     'business_address' => $_POST['business_address'] ?? '',
//     'business_barangay' => $_POST['business_barangay'] ?? '',
//     'business_city' => $_POST['business_city'] ?? '',
//     'business_province' => $_POST['business_province'] ?? '',
//     'mailing_address' => $_POST['mailing_address'] ?? '',
//     'business_zip_code' => $_POST['business_zip_code'] ?? '',
//     'fullbusinessaddress' => $fullbusinessaddress,
//     'tin_id' => $_POST['tin_id'] ?? '',
//     'date_of_reg' => $_POST['date_of_reg'] ?? '',
//     'country' => $_POST['country'] ?? '',
//     'business_phone' => $_POST['business_phone'] ?? '',
//     'business_email' => $_POST['business_email'] ?? '',
//     'form_of_business' => $_POST['form_of_business'] ?? '',
//     'with_beneficial' => $_POST['with_beneficial'] ?? '',
//     'products_services' => $_POST['products_services'] ?? '',
//     'chequeaddress' => $_POST['chequeaddress'] ?? '',
//     'chequezipcode' => $_POST['chequezipcode'] ?? '',
//     'source_of_funds' => $_POST['source_of_funds'] ?? '',
//     'merchant_first_name' => $_POST['merchant_first_name'] ?? '',
//     'merchant_middle_name' => $_POST['merchant_middle_name'] ?? '',
//     'merchant_last_name' => $_POST['merchant_last_name'] ?? '',
//     'merchfullname' => $merchantfullname,
//     'merchant_dob' => $_POST['merchant_dob'] ?? '',
//     'merchant_pob' => $_POST['merchant_pob'] ?? '',
//     'merchant_nationality' => $_POST['merchant_nationality'] ?? '',
//     'merchant_address' => $_POST['merchant_address'] ?? '',
//     'merchant_barangay' => $_POST['merchant_barangay'] ?? '',
//     'merchant_city' => $_POST['merchant_city'] ?? '',
//     'merchant_zip_code' => $_POST['merchant_zip_code'] ?? '',
//     'fullmerchantaddress' => $fullmerchantaddress,
//     'merchant_phone' => $_POST['merchant_phone'] ?? '',
//     'merchant_phone1' => $_POST['merchant_phone1'] ?? '',
//     'merch_designation' => $_POST['merch_designation'] ?? '',
//     'merchant_email' => $_POST['merchant_email'] ?? '',
//     'industry' => $_POST['industry'] ?? '',
//     'title' => $_POST['title'] ?? '',
//     'bank_name' => $_POST['bank_name'] ?? '',
//     'account_no' => $_POST['account_no'] ?? '',
//     'other_account_no' => $_POST['other_account_no'] ?? '',
//     'finalformatno' => $finalformatno,
//     'id_type' => $_POST['id_type'] ?? '',
//     'id_no' => $_POST['id_no'] ?? '',
//     'employed_merchant' => $_POST['employed_merchant'] ?? '',
//     'nature_of_work' => $_POST['nature_of_work'] ?? '',
//     'employer_name' => $_POST['employer_name'] ?? '',
//     'outside_affiliation' => $_POST['outside_affiliation'] ?? '',
//     'tin_sss_gsis' => $_POST['tin_sss_gsis'] ?? '',
//     'contact_person' => $_POST['contact_person'] ?? '',
//     'contact_person_no' => $_POST['contact_person_no'] ?? '',
//     'contact_person_email' => $_POST['contact_person_email'] ?? '',
//     'mdr' => $_POST['mdr'] ?? '',
//     'source_of_wealth' => $_POST['source_of_wealth'] ?? '',
//     'size_of_business' => $_POST['size_of_business'] ?? '',
//     'types_of_product' => $_POST['types_of_product'] ?? '',
//     'us_person' => $_POST['us_person'] ?? '',
//     'expected_frequency' => $_POST['expected_frequency'] ?? '',
//     'average_amount' => $_POST['average_amount'] ?? '',
//     'purpose_of_account' => $_POST['purpose_of_account'] ?? '',
//     'modes_of_depositing' => $_POST['modes_of_depositing'] ?? '',
//     'mode_of_delivery' => $_POST['mode_of_delivery'] ?? '',
//     'secondary_license' => $_POST['secondary_license'] ?? '',
//     'public_position_related' => $_POST['public_position_related'] ?? '',
//     'family_position_related' => $_POST['family_position_related'] ?? '',
//     'pep_position_related' => $_POST['pep_position_related'] ?? '',
//     'branch_referral' => $_POST['branch_referral'] ?? '',
//     'request_type' => $_POST['request_type'] ?? '',
//     'payment_grouping' => $_POST['payment_grouping'] ?? '',
//     'pos_plan' => $_POST['pos_plan'] ?? '',
//     'installment_rates' => $_POST['installment_rates'] ?? '',

//     // Changed from array syntax to regular field names
//     'signatory_full_name' => $_POST['signatory_full_name'] ?? '',
//     'signatory_dob' => $_POST['signatory_dob'] ?? '',
//     'signatory_pob' => $_POST['signatory_pob'] ?? '',
//     'signatory_nationality' => $_POST['signatory_nationality'] ?? '',
//     'signatory_designation' => $_POST['signatory_designation'] ?? '',
//     'signatory_address' => $_POST['signatory_address'] ?? '',
//     'signatory_tin_sss_gsis' => $_POST['signatory_tin_sss_gsis'] ?? '',
//     'signatory_phone' => $_POST['signatory_phone'] ?? '',
//     'signatory_email' => $_POST['signatory_email'] ?? '',
//     'signatory_industry' => $_POST['signatory_industry'] ?? '',
//     'signatory_employed' => $_POST['signatory_employed'] ?? '',
//     'signatory_nature_of_work' => $_POST['signatory_nature_of_work'] ?? '',
//     'signatory_employer_name' => $_POST['signatory_employer_name'] ?? '',
//     'signatory_affiliation' => $_POST['signatory_affiliation'] ?? '',

//     // Signatory 1
//     'signatory1_full_name' => $_POST['signatory1full_name'] ?? '',
//     'signatory1_dob' => $_POST['signatory1dob'] ?? '',
//     'signatory1_pob' => $_POST['signatory1pob'] ?? '',
//     'signatory1_nationality' => $_POST['signatory1nationality'] ?? '',
//     'signatory1_designation' => $_POST['signatory1designation'] ?? '',
//     'signatory1_address' => $_POST['signatory1address'] ?? '',
//     'signatory1_tin_sss_gsis' => $_POST['signatory1tin_sss_gsis'] ?? '',
//     'signatory1_phone' => $_POST['signatory1phone'] ?? '',
//     'signatory1_email' => $_POST['signatory1email'] ?? '',
//     'signatory1_industry' => $_POST['signatory1industry'] ?? '',
//     'signatory1_employed' => $_POST['signatory1employed'] ?? '',
//     'signatory1_nature_of_work' => $_POST['signatory1nature_of_work'] ?? '',
//     'signatory1_employer_name' => $_POST['signatory1employer_name'] ?? '',
//     'signatory1_affiliation' => $_POST['signatory1affiliation'] ?? '',

//     // Managing Officer
//     'managing_full_name' => $_POST['managing_full_name'] ?? '',
//     'managing_dob' => $_POST['managing_dob'] ?? '',
//     'managing_pob' => $_POST['managing_pob'] ?? '',
//     'managing_nationality' => $_POST['managing_nationality'] ?? '',
//     'managing_designation' => $_POST['managing_designation'] ?? '',
//     'managing_address' => $_POST['managing_address'] ?? '',
//     'managing_tin_sss_gsis' => $_POST['managing_tin_sss_gsis'] ?? '',
//     'managing_phone' => $_POST['managing_phone'] ?? '',
//     'managing_employed' => $_POST['managing_employed'] ?? '',
//     'managing_nature_of_business' => $_POST['managing_nature_of_business'] ?? '',
//     'managing_nature_of_work' => $_POST['managing_nature_of_work'] ?? '',
//     'managing_employer_name' => $_POST['managing_employer_name'] ?? '',
//     'managing_affiliation' => $_POST['managing_affiliation'] ?? '',
//     'managing_source_of_funds' => $_POST['managing_source_of_funds'] ?? '',

//     // Managing Officer 1
//     'managing1_full_name' => $_POST['managing1full_name'] ?? '',
//     'managing1_dob' => $_POST['managing1dob'] ?? '',
//     'managing1_pob' => $_POST['managing1pob'] ?? '',
//     'managing1_nationality' => $_POST['managing1nationality'] ?? '',
//     'managing1_designation' => $_POST['managing1designation'] ?? '',
//     'managing1_address' => $_POST['managing1address'] ?? '',
//     'managing1_tin_sss_gsis' => $_POST['managing1tin_sss_gsis'] ?? '',
//     'managing1_phone' => $_POST['managing1phone'] ?? '',
//     'managing1_employed' => $_POST['managing1employed'] ?? '',
//     'managing1_nature_of_business' => $_POST['managing1nature_of_business'] ?? '',
//     'managing1_nature_of_work' => $_POST['managing1nature_of_work'] ?? '',
//     'managing1_employer_name' => $_POST['managing1employer_name'] ?? '',
//     'managing1_affiliation' => $_POST['managing1affiliation'] ?? '',
//     'managing1_source_of_funds' => $_POST['managing1source_of_funds'] ?? '',

//     'secretary_full_name' => $_POST['secretary_full_name'] ?? '',
//     'secretary_age' => $_POST['secretary_age'] ?? '',
//     'secretary_nationality' => $_POST['secretary_nationality'] ?? '',
//     'secretary_address' => $_POST['secretary_address'] ?? '',
//     'spa_full_name' => $_POST['spa_full_name'] ?? '',
//     'spa_id' => $_POST['spa_id'] ?? '',
//     'spa_id_no' => $_POST['spa_id_no'] ?? '',

//     'signature_document' => $_POST['signature_document'] ?? '',
// ];

// // === Save to JSON ===
// $jsonDir = 'C:\Docgen'; //New path C:\Docgen //old C:\\xampp\\htdocs\\MSP Web\\kaiadmin-lite-1.2.0\\kaiadmin-lite-1.2.0\\forms\\docxtemplate
// if (!is_dir($jsonDir)) {
//     mkdir($jsonDir, 0777, true); // Create the directory if it doesn't exist
// }

// $jsonPath = $jsonDir . '\\data.json';
// file_put_contents($jsonPath, json_encode($data, JSON_PRETTY_PRINT));

// === Log Activity History ===
date_default_timezone_set('Asia/Manila');
$currentDate = date('Y-m-d H:i:s');
$activity = "User $userName ($userRole) generate the document merchant details: $dba_name.";

$stmt_log = $mysqli->prepare("INSERT INTO activity_history (login_id, name, role, activity, date_time) VALUES (?, ?, ?, ?, ?)");
if (!$stmt_log) {
    die("Prepare failed for activity logging: " . $mysqli->error);
}

$stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);

if (!$stmt_log->execute()) {
    die("Execute failed for activity logging: " . $stmt_log->error);
}

$stmt_log->close();

// === Done ===
// Get the user's role from session (assuming it's stored in $_SESSION['role'])
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Determine redirect path based on role
if ($role === 'sales') {
    $redirectPath = '/msp/msp/msp/tables/sales/sales-merchant-table.php';
} elseif ($role === 'admin_sales') {
    $redirectPath = '/msp/msp/msp/tables/adminsales/adminsales-merchant-table.php';
} else {
    // Optional: default fallback
    $redirectPath = '/msp/msp/msp/tables/sales/sales-merchant-table.php';
}

// Output a minimal valid HTML page with SweetAlert2 and redirect script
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
        text: "Successfully updated the Merchant in database!",
        confirmButtonText: "OK"
    }).then(() => {
        window.location.href = "' . $redirectPath . '";
    });
</script>
</body>
</html>';
exit();
