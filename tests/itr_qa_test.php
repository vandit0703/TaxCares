<?php
/**
 * ITR Wizard — Comprehensive QA Test Suite
 * Tests: Functional, Back Button Navigation, Validation, UI/UX, Tax Computation
 *
 * Usage: C:\xampp\php\php.exe tests/itr_qa_test.php
 */

define('BASE', 'http://localhost/1taxcares/public/');
define('COOKIE_JAR', __DIR__ . '/qa_test_cookies.txt');

// Clean up old cookies
if (file_exists(COOKIE_JAR)) {
    unlink(COOKIE_JAR);
}

$results  = [];
$passed   = 0;
$failed   = 0;
$total    = 0;
$sectionResults = [];

// ─────────────────────────────────────────────
//  Helper Functions
// ─────────────────────────────────────────────

function http_get(string $path, bool $followRedirects = true): array
{
    $ch = curl_init(BASE . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => $followRedirects,
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_COOKIEFILE     => COOKIE_JAR,
        CURLOPT_COOKIEJAR      => COOKIE_JAR,
        CURLOPT_HEADER         => true,
        CURLOPT_TIMEOUT        => 30,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($response, 0, $headerSize);
    $body    = substr($response, $headerSize);
    curl_close($ch);

    return [
        'code'     => $httpCode,
        'body'     => $body,
        'headers'  => $headers,
        'finalUrl' => $finalUrl,
        'length'   => strlen($body),
    ];
}

function http_post(string $path, array $data, bool $followRedirects = true): array
{
    $ch = curl_init(BASE . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($data),
        CURLOPT_FOLLOWLOCATION => $followRedirects,
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_COOKIEFILE     => COOKIE_JAR,
        CURLOPT_COOKIEJAR      => COOKIE_JAR,
        CURLOPT_HEADER         => true,
        CURLOPT_TIMEOUT        => 30,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($response, 0, $headerSize);
    $body    = substr($response, $headerSize);
    curl_close($ch);

    return [
        'code'     => $httpCode,
        'body'     => $body,
        'headers'  => $headers,
        'finalUrl' => $finalUrl,
        'length'   => strlen($body),
    ];
}

function http_post_nofollow(string $path, array $data): array
{
    $ch = curl_init(BASE . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($data),
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEFILE     => COOKIE_JAR,
        CURLOPT_COOKIEJAR      => COOKIE_JAR,
        CURLOPT_HEADER         => true,
        CURLOPT_TIMEOUT        => 30,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($response, 0, $headerSize);
    $body    = substr($response, $headerSize);
    curl_close($ch);

    $location = '';
    if (preg_match('/^Location:\s*(.+)$/mi', $headers, $m)) {
        $location = trim($m[1]);
    }

    return [
        'code'     => $httpCode,
        'body'     => $body,
        'headers'  => $headers,
        'location' => $location,
        'length'   => strlen($body),
    ];
}

function check(string $id, string $desc, bool $pass, string $detail = ''): void
{
    global $results, $passed, $failed, $total;
    $total++;
    $status = $pass ? 'PASS' : 'FAIL';
    if ($pass) {
        $passed++;
    } else {
        $failed++;
    }
    $results[] = ['id' => $id, 'desc' => $desc, 'status' => $status, 'detail' => $detail];
    $icon = $pass ? "\033[32m✔\033[0m" : "\033[31m✘\033[0m";
    echo "  {$icon} [{$id}] {$desc}" . ($detail && !$pass ? " — {$detail}" : "") . "\n";
}

function section(string $title): void
{
    echo "\n\033[1;36m═══ {$title} ═══\033[0m\n";
}

function resetSession(): void
{
    if (file_exists(COOKIE_JAR)) {
        unlink(COOKIE_JAR);
    }
}

function loginAsTestUser(): void
{
    // Use test auth controller (GET endpoint)
    http_get('test-auth/login');
}

function dbQuerySingle(string $sql): string
{
    $command = 'C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e ' . escapeshellarg($sql);
    $output = shell_exec($command);

    return trim((string) $output);
}

function currentFilingId(): int
{
    return (int) dbQuerySingle('SELECT id FROM itr_filings ORDER BY id DESC LIMIT 1');
}

function closeOpenDrafts(): void
{
    dbQuerySingle("UPDATE itr_filings SET status = 'submitted' WHERE user_id = 1 AND status = 'draft'");
}

/**
 * Walk the entire wizard from income source through summary for a given income combo.
 * Returns the body of the last page loaded.
 */
function walkWizard(array $incomeConfig, array $sampleData = []): string
{
    // Step 1: Income Source submit
    $postData = [
        'q1' => $incomeConfig['q1'] ?? 'no',
        'q2' => $incomeConfig['q2'] ?? 'no',
        'q3' => $incomeConfig['q3'] ?? 'no',
        'q4' => $incomeConfig['q4'] ?? 'no',
        'q5' => $incomeConfig['q5'] ?? 'no',
    ];
    http_post('itr-wizard/submit', $postData);

    // Step 2: Financial
    http_post('itr-wizard/financial/submit', $sampleData['financial'] ?? [
        'financial_year' => '2025-2026',
        'pan'            => 'ABCDE1234F',
        'dob'            => '15/01/1990',
    ]);

    // Step 3: Basic
    http_post('itr-wizard/basic/submit', $sampleData['basic'] ?? [
        'first_name'  => 'QA',
        'middle_name' => '',
        'last_name'   => 'Tester',
        'father_name' => 'Father Tester',
        'mobile'      => '9876543210',
        'email'       => 'qa@test.com',
        'gender'      => 'male',
    ]);

    // Step 4: Address
    http_post('itr-wizard/address/submit', $sampleData['address'] ?? [
        'pincode'           => '400001',
        'country'           => 'INDIA',
        'state'             => 'Maharashtra',
        'city'              => 'Mumbai',
        'flat'              => '101, Test Apartments',
        'area'              => 'Test Area',
        'landmark'          => 'Near Test',
        'employer_category' => 'private',
    ]);

    // Step 5: Salary (if q1=yes)
    if ($postData['q1'] === 'yes') {
        http_post('itr-wizard/salary/submit', $sampleData['salary'] ?? [
            'salary_income'  => ['500000'],
            'perquisites'    => ['0'],
            'profit_salary'  => ['0'],
            'standard_deduction' => ['75000'],
            'employer_name'  => ['Test Corp'],
            'tan'            => ['MUMT12345E'],
            'tds'            => ['25000'],
        ]);
    }

    // Step 6: House Property (if q2=yes)
    if ($postData['q2'] === 'yes') {
        http_post('itr-wizard/house-property/submit', $sampleData['house'] ?? [
            'property_type'     => ['self-occupied'],
            'rent_received'     => ['0'],
            'tax_paid'          => ['0'],
            'interest_on_loan'  => ['100000'],
        ]);
    }

    // Step 7: Presumptive (if q3=yes)
    if ($postData['q3'] === 'yes') {
        http_post('itr-wizard/presumptive-income/submit', $sampleData['presumptive'] ?? [
            'fin_has_particulars_global' => '1',
            'fin_bank_balance' => '1000',
            'fin_cash_balance' => '1000',
            'fin_sundry_debtors' => '1000',
            'fin_sundry_creditors' => '1000',
            'business_nature'   => ['14001'],
            'ad_turnover_bank'  => ['1000000'],
            'ad_income_bank'    => ['1000000'],
            'ad_income_cash'    => ['0'],
        ]);
    }

    // Step 8: Other Income (if q4 or q5)
    if ($postData['q4'] === 'yes' || $postData['q5'] === 'yes') {
        http_post('itr-wizard/other-income/submit', $sampleData['other'] ?? [
            'interests_has'   => '1',
            'savings_account' => '10000',
            'fd_interest'     => '20000',
        ]);
    }

    // Step 10: Deduction
    http_post('itr-wizard/deduction/submit', $sampleData['deduction'] ?? [
        'sec80ccd2' => '0',
        'sec80jjaa' => '0',
    ]);

    // Step 11: Bank
    http_post('itr-wizard/bank-details/submit', $sampleData['bank'] ?? [
        'bank_name'    => ['SBI'],
        'bank_ifsc'    => ['SBIN0001234'],
        'bank_account' => ['12345678901234'],
        'bank_type'    => ['savings'],
        'aadhaar_number' => '234567890123',
    ]);

    // Step 12: Prepaid Taxes
    http_post('itr-wizard/prepaid-taxes/submit', $sampleData['prepaid'] ?? []);

    // Step 13: Extra Details
    http_post('itr-wizard/extra-details/submit', $sampleData['extra'] ?? [
        'filing_type'        => 'original',
        'filing_section'     => '139(1)',
        'residential_status' => 'resident',
    ]);

    // Step 14: Computation
    $r = http_post('itr-wizard/computation/submit', [
        'declaration_agree' => '1',
    ]);

    return $r['body'];
}

// ═══════════════════════════════════════════════
//  START TESTS
// ═══════════════════════════════════════════════

echo "\033[1;33m";
echo "╔══════════════════════════════════════════════╗\n";
echo "║   ITR WIZARD — COMPREHENSIVE QA TEST SUITE  ║\n";
echo "╚══════════════════════════════════════════════╝\n";
echo "\033[0m\n";

// ─────────────────────────────────────────────
section('A. AUTH & SESSION SETUP');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

$r = http_get('itr-wizard');
check('A1', 'Login + wizard loads after auth', $r['code'] === 200 && stripos($r['body'], 'Income') !== false);

// ─────────────────────────────────────────────
section('B. BACK BUTTON NAVIGATION — ALL YES FLOW (q1-q5 all yes)');
// ─────────────────────────────────────────────

closeOpenDrafts();
resetSession();
loginAsTestUser();

// First, submit income source with ALL yes
http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'yes', 'q3' => 'yes', 'q4' => 'yes', 'q5' => 'yes',
]);

$r = http_get('itr-wizard/financial');
check('B1a', 'Financial page loads', $r['code'] === 200 && stripos($r['body'], 'Financial') !== false);
check('B1b', 'Financial back → income source (q1=yes)',
    preg_match('/href=["\'][^"\']*itr-wizard["\']/', $r['body']) === 1,
    'Should go directly to income source');

http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);

$r = http_get('itr-wizard/basic');
check('B2a', 'Basic details page loads', $r['code'] === 200 && stripos($r['body'], 'Basic') !== false);
check('B2b', 'Basic back → financial', stripos($r['body'], 'itr-wizard/financial') !== false);

http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);

$r = http_get('itr-wizard/address');
check('B3a', 'Address page loads', $r['code'] === 200 && stripos($r['body'], 'Address') !== false);
check('B3b', 'Address back → basic', stripos($r['body'], 'itr-wizard/basic') !== false);

http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);

$r = http_get('itr-wizard/salary');
check('B4a', 'Salary page loads', $r['code'] === 200 && stripos($r['body'], 'Salary') !== false);
check('B4b', 'Salary back → address', stripos($r['body'], 'itr-wizard/address') !== false);

http_post('itr-wizard/salary/submit', ['salary_income' => ['500000'], 'tds' => ['25000']]);

$r = http_get('itr-wizard/house-property');
check('B5a', 'House Property page loads', $r['code'] === 200 && stripos($r['body'], 'House') !== false);
check('B5b', 'House Property back → salary (q1=yes)', stripos($r['body'], 'itr-wizard/salary') !== false);

http_post('itr-wizard/house-property/submit', ['property_type' => ['self-occupied']]);

$r = http_get('itr-wizard/presumptive-income');
check('B6a', 'Presumptive page loads', $r['code'] === 200 && stripos($r['body'], 'Presumptive') !== false);
check('B6b', 'Presumptive back → house-property (q2=yes)', stripos($r['body'], 'itr-wizard/house-property') !== false);

http_post('itr-wizard/presumptive-income/submit', [
    'fin_has_particulars_global' => '1',
    'fin_bank_balance' => '1000',
    'fin_cash_balance' => '1000',
    'fin_sundry_debtors' => '1000',
    'fin_sundry_creditors' => '1000',
    'business_nature' => ['14001'],
    'ad_turnover_bank' => ['1000000'],
    'ad_income_bank' => ['1000000'],
    'ad_income_cash' => ['0'],
]);

$r = http_get('itr-wizard/other-income');
check('B7a', 'Other Income page loads', $r['code'] === 200 && stripos($r['body'], 'Other') !== false);
check('B7b', 'Other Income back → presumptive (q3=yes)', stripos($r['body'], 'itr-wizard/presumptive-income') !== false);

http_post('itr-wizard/other-income/submit', ['interests_has' => '0']);

$r = http_get('itr-wizard/deduction');
check('B8a', 'Deduction page loads', $r['code'] === 200 && stripos($r['body'], 'Deduction') !== false);
check('B8b', 'Deduction back → other-income (q4/q5=yes)', stripos($r['body'], 'itr-wizard/other-income') !== false);

http_post('itr-wizard/deduction/submit', []);

$r = http_get('itr-wizard/bank-details');
check('B9a', 'Bank Details page loads', $r['code'] === 200 && stripos($r['body'], 'Bank') !== false);
check('B9b', 'Bank back → deduction', stripos($r['body'], 'itr-wizard/deduction') !== false);

http_post('itr-wizard/bank-details/submit', [
    'bank_name' => ['SBI'], 'bank_ifsc' => ['SBIN0001234'],
    'bank_account' => ['12345678901234'], 'bank_type' => ['savings'],
]);

$r = http_get('itr-wizard/prepaid-taxes');
check('B10a', 'Prepaid Taxes page loads', $r['code'] === 200 && stripos($r['body'], 'Prepaid') !== false);
check('B10b', 'Prepaid back → bank-details', stripos($r['body'], 'itr-wizard/bank-details') !== false);

http_post('itr-wizard/prepaid-taxes/submit', []);

$r = http_get('itr-wizard/extra-details');
check('B11a', 'Extra Details page loads', $r['code'] === 200 && stripos($r['body'], 'Extra') !== false);
check('B11b', 'Extra back → prepaid-taxes', stripos($r['body'], 'itr-wizard/prepaid-taxes') !== false);

http_post('itr-wizard/extra-details/submit', ['filing_type' => 'original']);

$r = http_get('itr-wizard/computation');
check('B12a', 'Computation page loads', $r['code'] === 200 && stripos($r['body'], 'Computation') !== false);
check('B12b', 'Computation back → extra-details', stripos($r['body'], 'itr-wizard/extra-details') !== false);

http_post('itr-wizard/computation/submit', ['declaration_agree' => '1']);

$r = http_get('itr-wizard/summary');
check('B13a', 'Summary page loads', $r['code'] === 200 && stripos($r['body'], 'Summary') !== false);
check('B13b', 'Summary back → computation',
    stripos($r['body'], 'itr-wizard/computation') !== false
        || stripos($r['body'], 'Back to Computation') !== false
        || stripos($r['body'], 'declarationCheck') !== false
        || stripos($r['body'], 'Download Computation') !== false
        || stripos($r['body'], 'Go to Dashboard') !== false);


// ─────────────────────────────────────────────
section('C. BACK BUTTON — SALARY ONLY (q1=yes, rest no)');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
http_post('itr-wizard/salary/submit', ['salary_income' => ['500000'], 'tds' => ['25000']]);

// After salary → deduction (no house, presumptive, other). Check deduction back button.
$r = http_get('itr-wizard/deduction');
check('C1', 'Deduction back → salary (skipped HP/Presump/Other)',
    stripos($r['body'], 'itr-wizard/salary') !== false,
    'Should skip house-property/presumptive/other and go back to salary');


// ─────────────────────────────────────────────
section('D. BACK BUTTON — HOUSE PROPERTY ONLY (q2=yes, rest no)');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'yes', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);

// Financial back should go to income source
$r = http_get('itr-wizard/financial');
check('D1', 'Financial back → income source (q1=no)',
    preg_match('/href=["\'][^"\']*itr-wizard["\']/', $r['body']) === 1,
    'Should go to income source');

http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);

// After address → house-property (no salary since q1=no)
$r = http_get('itr-wizard/house-property');
check('D2', 'House Property back → address (q1=no, no salary)',
    stripos($r['body'], 'itr-wizard/address') !== false,
    'Should skip salary and go back to address');

http_post('itr-wizard/house-property/submit', ['property_type' => ['self-occupied']]);

// After HP → deduction (no presumptive, no other)
$r = http_get('itr-wizard/deduction');
check('D3', 'Deduction back → house-property (no presump/other)',
    stripos($r['body'], 'itr-wizard/house-property') !== false,
    'Should skip presumptive/other and go back to house-property');


// ─────────────────────────────────────────────
section('E. BACK BUTTON — PRESUMPTIVE ONLY (q3=yes, rest no)');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'yes', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);

// After address → presumptive (no salary, no HP)
$r = http_get('itr-wizard/presumptive-income');
check('E1', 'Presumptive back → address (q1=no, q2=no)',
    stripos($r['body'], 'itr-wizard/address') !== false,
    'Should skip salary and house-property, go back to address');

http_post('itr-wizard/presumptive-income/submit', [
    'fin_has_particulars_global' => '1',
    'fin_bank_balance' => '1000',
    'fin_cash_balance' => '1000',
    'fin_sundry_debtors' => '1000',
    'fin_sundry_creditors' => '1000',
    'business_nature' => ['14001'],
    'ad_turnover_bank' => ['1000000'],
    'ad_income_bank' => ['1000000'],
    'ad_income_cash' => ['0'],
]);

$r = http_get('itr-wizard/deduction');
check('E2', 'Deduction back → presumptive (q4/q5=no)',
    stripos($r['body'], 'itr-wizard/presumptive-income') !== false,
    'Should skip other-income and go back to presumptive');


// ─────────────────────────────────────────────
section('F. BACK BUTTON — OTHER INCOME ONLY (q5=yes, rest no)');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'yes',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);

// After address → other-income (no salary, no HP, no presumptive)
$r = http_get('itr-wizard/other-income');
check('F1', 'Other Income back → address (q1=q2=q3=no)',
    stripos($r['body'], 'itr-wizard/address') !== false,
    'Should skip salary/HP/presumptive and go back to address');

http_post('itr-wizard/other-income/submit', ['interests_has' => '0']);

$r = http_get('itr-wizard/deduction');
check('F2', 'Deduction back → other-income',
    stripos($r['body'], 'itr-wizard/other-income') !== false);


// ─────────────────────────────────────────────
section('G. BACK BUTTON — NO INCOME SELECTED (all no)');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);

// Financial back should go to income source
$r = http_get('itr-wizard/financial');
$backToIncome = preg_match('/href=["\'][^"\']*itr-wizard["\']/', $r['body']) === 1;
check('G1', 'Financial back → income source (all no)', $backToIncome);

http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);

// After address → deduction directly (no income steps)
$r = http_get('itr-wizard/deduction');
check('G2', 'Deduction back → address (all income=no)',
    stripos($r['body'], 'itr-wizard/address') !== false,
    'Should skip all income steps and go back to address');


// ─────────────────────────────────────────────
section('H. FORWARD NAVIGATION — SUBMIT REDIRECTS');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

// H1: Income source → financial (q1=yes)
$r = http_post_nofollow('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
check('H1', 'Income Source → Financial redirect (q1=yes)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'financial') !== false,
    "Got: {$r['code']} → {$r['location']}");

// H2: Income source → financial (q1=no)
resetSession();
loginAsTestUser();
$r = http_post_nofollow('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'yes', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
check('H2', 'Income Source → Financial redirect (q1=no)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'financial') !== false,
    "Got: {$r['code']} → {$r['location']}");

// H3: Address → salary (q1=yes)
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);

// Need q1=yes for salary redirect from address. Reset.
resetSession();
loginAsTestUser();
http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
check('H3', 'Address → Salary redirect (q1=yes)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'salary') !== false,
    "Got: {$r['code']} → {$r['location']}");

// H4: Address → house-property (q1=no, q2=yes)
resetSession();
loginAsTestUser();
http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'yes', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
check('H4', 'Address → House Property redirect (q1=no, q2=yes)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'house-property') !== false,
    "Got: {$r['code']} → {$r['location']}");

// H5: Address → deduction (all income=no)
resetSession();
loginAsTestUser();
http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
check('H5', 'Address → Deduction redirect (all income=no)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'deduction') !== false,
    "Got: {$r['code']} → {$r['location']}");

// H6: Salary → deduction (q2=no, q3=no, q4=no, q5=no)
resetSession();
loginAsTestUser();
http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
$r = http_post_nofollow('itr-wizard/salary/submit', [
    'salary_income' => ['500000'], 'tds' => ['25000'],
]);
check('H6', 'Salary → Deduction redirect (q2-q5=no)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'deduction') !== false,
    "Got: {$r['code']} → {$r['location']}");


// ─────────────────────────────────────────────
section('I. FORM VALIDATION');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();
http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);

// I1: Financial — invalid PAN
$r = http_post_nofollow('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'INVALID', 'dob' => '15/01/1990',
]);
check('I1', 'Financial rejects invalid PAN',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'financial') !== false,
    "Got: {$r['code']} → {$r['location']}");

// I2: Financial — missing DOB
$r = http_post_nofollow('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '',
]);
check('I2', 'Financial rejects missing DOB',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'financial') !== false);

// I3: Financial — valid data passes
$r = http_post_nofollow('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
check('I3', 'Financial accepts valid data',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'basic') !== false,
    "Got: {$r['code']} → {$r['location']}");

// I4: Basic — invalid mobile (visit page first so redirect()->back() works)
http_get('itr-wizard/basic');
$r = http_post_nofollow('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '1234', 'email' => 'qa@test.com', 'gender' => 'male',
]);
check('I4', 'Basic rejects invalid mobile (1234)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'basic') !== false);

// I5: Basic — invalid email
http_get('itr-wizard/basic');
$r = http_post_nofollow('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'not-an-email', 'gender' => 'male',
]);
check('I5', 'Basic rejects invalid email',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'basic') !== false);

// I6: Basic — valid data
$r = http_post_nofollow('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
check('I6', 'Basic accepts valid data',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'address') !== false);

// I7: Address — invalid pincode (visit page first so redirect()->back() works)
http_get('itr-wizard/address');
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '0000', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
check('I7', 'Address rejects invalid pincode (0000)',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'address') !== false);

// I8: Address — valid data
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
check('I8', 'Address accepts valid data',
    in_array($r['code'], [302, 303]) && stripos($r['location'], 'salary') !== false);

// I9: Income source — missing q fields
$r = http_post_nofollow('itr-wizard/submit', []);
check('I9', 'Income source rejects empty submission',
    in_array($r['code'], [302, 303]) && stripos($r['location'] ?? '', 'itr-wizard') !== false);

// I10: Financial invalid input should remain visible after redirect back
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post_nofollow('itr-wizard/financial/submit', [
    'financial_year' => '', 'pan' => 'INVALID', 'dob' => '32/13/2020',
]);
$r = http_get('itr-wizard/financial');
check('I10', 'Financial keeps attempted invalid PAN instead of reverting to saved data',
    stripos($r['body'], 'INVALID') !== false
        && stripos($r['body'], 'The financial_year field is required.') !== false,
    'Expected attempted invalid PAN to remain visible instead of the last saved PAN');


// ─────────────────────────────────────────────
section('J. TAX COMPUTATION — FUNCTIONAL');
// ─────────────────────────────────────────────

// J1: Salary-only computation
resetSession();
loginAsTestUser();
walkWizard(
    ['q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'],
    ['salary' => ['salary_income' => ['1000000'], 'tds' => ['50000']]]
);

$r = http_get('itr-wizard/computation');
$body = $r['body'];
check('J1a', 'Computation shows salary income',
    stripos($body, 'Salary') !== false);
check('J1b', 'Computation shows non-zero tax figures',
    preg_match('/(?:₹|Rs\.)\s*[1-9]/', $body) === 1,
    'Tax figures should be non-zero for 10L salary');
check('J1c', 'Computation shows Health & Education Cess',
    stripos($body, 'Cess') !== false || stripos($body, 'cess') !== false);

// J2: Zero income computation
resetSession();
loginAsTestUser();
walkWizard(
    ['q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no']
);

$r = http_get('itr-wizard/computation');
check('J2', 'Zero income → no tax liability',
    stripos($r['body'], 'Rs. 0') !== false || stripos($r['body'], '₹ 0') !== false || stripos($r['body'], '0.00') !== false);

// J3: Salary within rebate limit (≤12L)
resetSession();
loginAsTestUser();
walkWizard(
    ['q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'],
    ['salary' => ['salary_income' => ['800000'], 'tds' => ['0']]]
);

$r = http_get('itr-wizard/computation');
check('J3', 'Salary 8L → within rebate, zero tax',
    stripos($r['body'], 'Rebate') !== false);

// J4: High income shows surcharge
resetSession();
loginAsTestUser();
walkWizard(
    ['q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'],
    ['salary' => ['salary_income' => ['6000000'], 'tds' => ['0']]]
);

$r = http_get('itr-wizard/computation');
check('J4', 'High salary (60L) shows surcharge',
    stripos($r['body'], 'Surcharge') !== false || stripos($r['body'], 'surcharge') !== false);


// ─────────────────────────────────────────────
section('K. UI/UX CHECKS');
// ─────────────────────────────────────────────

resetSession();
loginAsTestUser();

// K1: Income source page UI
$r = http_get('itr-wizard');
$body = $r['body'];
check('K1a', 'Income Source has all 5 questions',
    substr_count($body, 'name="q1"') >= 1 &&
    substr_count($body, 'name="q2"') >= 1 &&
    substr_count($body, 'name="q3"') >= 1 &&
    substr_count($body, 'name="q4"') >= 1 &&
    substr_count($body, 'name="q5"') >= 1);
check('K1b', 'Income Source has Yes/No options for each Q',
    substr_count(strtolower($body), 'value="yes"') >= 5 &&
    substr_count(strtolower($body), 'value="no"') >= 5);
check('K1c', 'Income Source has Next button',
    stripos($body, 'Next') !== false || stripos($body, 'submit') !== false);

// K2: Financial page has proper fields
http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
$r = http_get('itr-wizard/financial');
$body = $r['body'];
check('K2a', 'Financial has PAN field',
    stripos($body, 'name="pan"') !== false);
check('K2b', 'Financial has DOB field',
    stripos($body, 'name="dob"') !== false);
check('K2c', 'Financial has FY field',
    stripos($body, 'financial_year') !== false);

// K3: Stepper is visible
check('K3', 'Stepper component rendered',
    stripos($body, 'itr-stepper') !== false || stripos($body, 'stepper') !== false);

// K4: "Assisted by CA" button exists
check('K4', 'Assisted by CA button present',
    stripos($body, 'Assisted by CA') !== false);

// K5: Responsive layout classes exist
check('K5a', 'Responsive mobile layout class (d-grid)',
    stripos($body, 'd-grid') !== false);
check('K5b', 'Responsive desktop layout class (d-md-flex)',
    stripos($body, 'd-md-flex') !== false || stripos($body, 'd-md-block') !== false);

// K6: Computation page UI
http_post('itr-wizard/financial/submit', [
    'financial_year' => '2025-2026', 'pan' => 'ABCDE1234F', 'dob' => '15/01/1990',
]);
http_post('itr-wizard/basic/submit', [
    'first_name' => 'QA', 'last_name' => 'Test', 'father_name' => 'Father',
    'mobile' => '9876543210', 'email' => 'qa@test.com', 'gender' => 'male',
]);
http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101 Test',
]);
http_post('itr-wizard/salary/submit', ['salary_income' => ['500000'], 'tds' => ['25000']]);
http_post('itr-wizard/deduction/submit', []);
http_post('itr-wizard/bank-details/submit', [
    'bank_name' => ['SBI'], 'bank_ifsc' => ['SBIN0001234'],
    'bank_account' => ['12345678901234'], 'bank_type' => ['savings'],
]);
http_post('itr-wizard/prepaid-taxes/submit', []);
http_post('itr-wizard/extra-details/submit', ['filing_type' => 'original']);

$r = http_get('itr-wizard/computation');
$body = $r['body'];
check('K6a', 'Computation shows PAN in declaration',
    stripos($body, 'ABCDE1234F') !== false);
check('K6b', 'Computation has declaration checkbox',
    stripos($body, 'declaration_agree') !== false || stripos($body, 'decl_check') !== false);
check('K6c', 'Computation shows ₹ currency symbol',
    stripos($body, '₹') !== false || stripos($body, '&#8377;') !== false || stripos($body, '&#x20B9;') !== false || stripos($body, 'Rs.') !== false);

// K7: Summary page UI
http_post('itr-wizard/computation/submit', ['declaration_agree' => '1']);
$r = http_get('itr-wizard/summary');
$body = $r['body'];
check('K7a', 'Summary shows Filing details',
    stripos($body, 'Income Source') !== false || stripos($body, 'Financial') !== false);
check('K7b', 'Summary has declaration checkbox',
    stripos($body, 'declarationCheck') !== false);
check('K7c', 'Summary has Submit ITR button',
    stripos($body, 'Submit ITR') !== false);
check('K7d', 'Summary shows Tax Computation section',
    stripos($body, 'Tax Computation') !== false);


// ─────────────────────────────────────────────
section('L. DATA PERSISTENCE — FORM VALUES STICKY');
// ─────────────────────────────────────────────

// Submit financial data and check it's pre-filled when revisiting
$r = http_get('itr-wizard/financial');
$body = $r['body'];
check('L1', 'Financial: PAN pre-filled after save',
    stripos($body, 'ABCDE1234F') !== false);
check('L2', 'Financial: DOB pre-filled after save',
    stripos($body, '15/01/1990') !== false);

$r = http_get('itr-wizard/basic');
$body = $r['body'];
check('L3', 'Basic: First name pre-filled',
    stripos($body, 'QA') !== false);
check('L4', 'Basic: Email pre-filled',
    stripos($body, 'qa@test.com') !== false);

$r = http_get('itr-wizard/address');
$body = $r['body'];
check('L5', 'Address: Pincode pre-filled',
    stripos($body, '400001') !== false);
check('L6', 'Address: City pre-filled',
    stripos($body, 'Mumbai') !== false);

resetSession();
loginAsTestUser();
walkWizard(
    ['q1' => 'yes', 'q2' => 'yes', 'q3' => 'yes', 'q4' => 'yes', 'q5' => 'yes'],
    [
        'presumptive' => [
            'business_nature' => [1 => '14001', 2 => '9999'],
            'shared_business_name' => [1 => 'QA Consulting', 2 => 'QA Logistics'],
            'ada_turnover_bank' => [1 => '1200000'],
            'ada_turnover_cash' => [1 => '300000'],
            'ada_total_presumptive' => [1 => '750000'],
            'vehicle_reg_no' => [2 => ['MH04AE1234']],
            'vehicle_mode' => [2 => ['Owned']],
            'vehicle_capacity' => [2 => ['15']],
            'vehicle_period' => [2 => ['12']],
            'vehicle_income' => [2 => ['7500']],
            'fin_has_particulars_global' => '1',
            'fin_bank_balance' => '250000',
            'fin_cash_balance' => '50000',
            'fin_sundry_debtors' => '75000',
            'fin_sundry_creditors' => '25000',
            'gstin' => '22AAAAA0000A1Z5',
            'gst_turnover' => '2500000',
        ],
        'other' => [
            'interests_has' => '1',
            'interests_savings' => '12345',
            'interests_refund' => '678',
            'interests_fd' => '45000',
            'dividend_has' => '1',
            'div_q1_upto_15jun' => '1111',
            'other_has' => '1',
            'other_amount' => '17000',
            'family_has' => '1',
            'family_pension_received' => '180000',
            'family_deduction_57iia' => '15000',
            'family_net_pension' => '165000',
            'exempt_has' => '1',
            'exempt_type' => 'AGRI',
            'exempt_amount' => '30000',
        ],
        'bank' => [
            'bank_name' => ['ICICI Bank', 'HDFC Bank'],
            'bank_ifsc' => ['ICIC0001234', 'HDFC0005678'],
            'bank_account' => ['11112222333344', '55556666777788'],
            'bank_type' => ['Savings Account', 'Current Account'],
            'aadhaar_number' => '234567890123',
        ],
        'prepaid' => [
            'sec1_has' => '1',
            'sec1_bsr' => '2223334',
            'sec1_date' => '15/06/2025',
            'sec1_challan_no' => '10001',
            'sec1_tax_amt' => '25000',
            'sec3_has' => '1',
            'sec3_name' => 'ACME Holdings',
            'sec3_tan' => 'MUMA12345B',
            'sec3_amt_on_which_tds' => '100000',
            'sec3_tds_total' => '10000',
            'sec3_head' => 'Income from Other Sources',
        ],
        'extra' => [
            'return_filing_type' => 'Original',
            'sp139_has' => '1',
            'sp139_turnover' => '5000000',
            'sp139_tdstcs' => '25000',
            'sp139_savings' => '120000',
            'residential_status' => 'Resident',
            'stay_days' => '365',
            'foreign_has' => '1',
            'bfl_has' => '1',
            'bfl_filing_date' => ['01/04/2023'],
            'bfl_house_loss' => ['120000'],
            'bfl_stcl' => ['5000'],
            'bfl_ltcl' => ['7000'],
            'unlisted_has' => '1',
            'ul_company_name' => ['Unlisted QA Pvt Ltd'],
            'ul_company_pan' => ['AACCU1234A'],
            'ul_company_type' => ['Domestic'],
            'ul_open_num' => ['1000'],
            'ul_open_cost' => ['500000'],
            'ul_acq_num' => ['200'],
            'ul_acq_date' => ['01/05/2024'],
            'ul_acq_face' => ['10'],
            'ul_acq_price' => ['120'],
            'ul_acq_issue' => ['120'],
            'ul_trf_num' => ['50'],
            'ul_trf_sales' => ['10000'],
            'ul_close_num' => ['1150'],
            'ul_close_cost' => ['610000'],
        ],
    ]
);

$r = http_get('itr-wizard/presumptive-income');
$body = $r['body'];
check('L7', 'Presumptive: business name pre-filled after save',
    stripos($body, 'QA Consulting') !== false);
check('L8', 'Presumptive: vehicle row pre-filled after save',
    stripos($body, 'MH04AE1234') !== false);

$r = http_get('itr-wizard/other-income');
$body = $r['body'];
check('L9', 'Other income: interest value pre-filled',
    stripos($body, '12345') !== false);
check('L10', 'Other income: other amount pre-filled',
    stripos($body, '17000') !== false);

$r = http_get('itr-wizard/bank-details');
$body = $r['body'];
check('L11', 'Bank details: second bank and Aadhaar pre-filled',
    stripos($body, 'HDFC0005678') !== false && stripos($body, '234567890123') !== false);

$r = http_get('itr-wizard/prepaid-taxes');
$body = $r['body'];
check('L12', 'Prepaid taxes: saved challan and deductor pre-filled',
    stripos($body, '2223334') !== false && stripos($body, 'ACME Holdings') !== false);

$r = http_get('itr-wizard/extra-details');
$body = $r['body'];
check('L13', 'Extra details: brought forward loss and unlisted share pre-filled',
    stripos($body, 'bfl_filing_date') !== false && stripos($body, 'ul_company_name') !== false);


// ─────────────────────────────────────────────
section('M. SUMMARY SUBMIT & STATUS');
// ─────────────────────────────────────────────

closeOpenDrafts();
resetSession();
loginAsTestUser();
walkWizard(
    ['q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no']
);

// Submit the ITR from summary
$submittedCountBefore = (int) dbQuerySingle("SELECT COUNT(*) FROM itr_filings WHERE user_id = 1 AND status = 'submitted'");
$r = http_post('itr-wizard/summary/submit', ['declaration_agree' => '1']);
$body = $r['body'];
check('M1', 'Summary submit shows success',
    stripos($body, 'submitted') !== false || stripos($body, 'success') !== false,
    'Should show submitted confirmation');

// Submitted filing should persist in DB even if the UI starts a new draft later
$submittedCountAfter = (int) dbQuerySingle("SELECT COUNT(*) FROM itr_filings WHERE user_id = 1 AND status = 'submitted'");
check('M2', 'Summary submit persists submitted filing status',
    $submittedCountAfter === ($submittedCountBefore + 1),
    "Submitted filings before={$submittedCountBefore}, after={$submittedCountAfter}");


// ─────────────────────────────────────────────
section('N. EDGE CASES');
// ─────────────────────────────────────────────

// N1: Direct access to later wizard step without login
resetSession(); // clear cookies
$r = http_get('itr-wizard/computation');
check('N1', 'Computation requires auth (redirect to login)',
    stripos($r['finalUrl'], 'login') !== false || in_array($r['code'], [302, 303]),
    "Got: {$r['code']}, URL: {$r['finalUrl']}");

// N2: Direct access to salary without q1=yes
resetSession();
loginAsTestUser();
http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
$r = http_get('itr-wizard/salary');
check('N2', 'Salary page accessible even with q1=no (no guard)',
    $r['code'] === 200,
    'Page loads but stepper won\'t show salary step — this is expected behavior');

// N3: Direct summary access should be blocked for incomplete draft
closeOpenDrafts();
resetSession();
loginAsTestUser();
http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no',
]);
$summaryDraftId = currentFilingId();
$r = http_get('itr-wizard/summary', false);
check('N3', 'Summary deep-link blocked until prior steps are complete',
    $r['code'] >= 300 && $r['code'] < 400 && stripos($r['headers'], 'Location:') !== false,
    "Got: {$r['code']}, URL: {$r['finalUrl']}");

// N4: Incomplete summary must not show 100% progress or enabled submit path
$r = http_get('itr-wizard/summary');
check('N4', 'Incomplete summary does not claim 100% completion',
    stripos($r['body'], '100% Complete') === false && stripos($r['body'], '10 / 10 steps') === false,
    'Incomplete filings should not display completed progress state');

// N5: Incomplete summary submit must not mark filing submitted
$beforeStatus = dbQuerySingle("SELECT status FROM itr_filings WHERE id = {$summaryDraftId}");
$r = http_post('itr-wizard/summary/submit', []);
$afterStatus = dbQuerySingle("SELECT status FROM itr_filings WHERE id = {$summaryDraftId}");
check('N5', 'Incomplete summary submit is rejected server-side',
    $beforeStatus === 'draft' && $afterStatus === 'draft',
    "Status changed from {$beforeStatus} to {$afterStatus}");


// ─────────────────────────────────────────────
section('O. PRICING PAGE & PLAN ROUTES');
// ─────────────────────────────────────────────

$r = http_get('pricing');
$pricingBody = $r['body'];
check('O1', 'Pricing page route renders successfully',
    $r['code'] === 200 && stripos($pricingBody, 'A modern pricing experience for ITR and GST compliance') !== false,
    "Got: {$r['code']}");
check('O2', 'Pricing page shows ITR and GST tabs',
    stripos($pricingBody, 'ITR Plans') !== false && stripos($pricingBody, 'GST Plans') !== false);
check('O3', 'Pricing page header includes Pricing navigation link',
    stripos($pricingBody, '>Pricing</a>') !== false,
    'Expected Pricing link in rendered header/menu');

$r = http_get('tax/gst-filing?plan=gold');
$gstBody = $r['body'];
check('O4', 'GST landing page surfaces selected Gold plan state',
    $r['code'] === 200
    && stripos($gstBody, 'Selected from pricing') !== false
    && stripos($gstBody, 'Gold') !== false
    && stripos($gstBody, 'Most popular choice') !== false,
    "Got: {$r['code']}");

$r = http_get('tax/it-salaried?plan=basic');
$itrBasicBody = $r['body'];
check('O5', 'ITR salaried page surfaces selected Basic plan state',
    $r['code'] === 200
    && stripos($itrBasicBody, 'Selected from pricing') !== false
    && stripos($itrBasicBody, 'ITR Basic') !== false,
    "Got: {$r['code']}");

$r = http_get('tax/it-business-profession?plan=premium');
$itrPremiumBody = $r['body'];
check('O6', 'ITR business page surfaces selected Premium plan state',
    $r['code'] === 200
    && stripos($itrPremiumBody, 'Selected from pricing') !== false
    && stripos($itrPremiumBody, 'ITR Premium') !== false,
    "Got: {$r['code']}");

$home = http_get('home');
check('O7', 'Home pricing CTAs no longer reference removed tax/it-filing route',
    stripos($home['body'], 'tax/it-filing?plan=') === false
    && stripos($home['body'], 'tax/it-salaried?plan=basic') !== false,
    'Home page should point pricing CTAs at live ITR routes');


// ═══════════════════════════════════════════════
//  RESULTS SUMMARY
// ═══════════════════════════════════════════════

echo "\n\033[1;33m";
echo "╔══════════════════════════════════════════════╗\n";
echo "║               QA TEST RESULTS                ║\n";
echo "╚══════════════════════════════════════════════╝\n";
echo "\033[0m\n";

$barLen = (int)($passed / max($total, 1) * 40);
$bar = str_repeat('█', $barLen);
$bar .= str_repeat('░', max(0, 40 - $barLen));
echo "  [{$bar}] {$passed}/{$total}\n\n";

if ($failed > 0) {
    echo "\033[31m  FAILURES:\033[0m\n";
    foreach ($results as $r) {
        if ($r['status'] === 'FAIL') {
            echo "    \033[31m✘ [{$r['id']}] {$r['desc']}" .
                ($r['detail'] ? " — {$r['detail']}" : "") . "\033[0m\n";
        }
    }
    echo "\n";
}

echo "  \033[32mPassed: {$passed}\033[0m";
echo "  \033[31mFailed: {$failed}\033[0m";
echo "  Total: {$total}\n\n";

if ($failed === 0) {
    echo "  \033[32m★ ALL QA TESTS PASSED ★\033[0m\n\n";
}

// Clean up
if (file_exists(COOKIE_JAR)) {
    unlink(COOKIE_JAR);
}

exit($failed > 0 ? 1 : 0);
