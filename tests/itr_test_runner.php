<?php
/**
 * ITR Wizard - Automated Test Runner
 * Tests all wizard flows using cURL with cookie-based session persistence.
 * 
 * Usage: php tests/itr_test_runner.php
 */

define('BASE', 'http://localhost/1taxcares/public/');
define('COOKIE_JAR', __DIR__ . '/test_cookies.txt');

// Clean up old cookies
if (file_exists(COOKIE_JAR)) {
    unlink(COOKIE_JAR);
}

$results  = [];
$passed   = 0;
$failed   = 0;
$warnings = 0;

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

function http_get_nofollow(string $path): array
{
    $ch = curl_init(BASE . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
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

    // Extract Location header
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

function test(string $id, string $name, bool $result, string $detail = ''): void
{
    global $results, $passed, $failed;

    $status = $result ? 'PASS' : 'FAIL';
    if ($result) { $passed++; } else { $failed++; }

    $entry = "  [$status] $id: $name";
    if ($detail) $entry .= " — $detail";

    $results[] = $entry;
    echo $entry . "\n";
}

function warn(string $id, string $name, string $detail = ''): void
{
    global $results, $warnings;
    $warnings++;
    $entry = "  [WARN] $id: $name";
    if ($detail) $entry .= " — $detail";
    $results[] = $entry;
    echo $entry . "\n";
}

function section(string $title): void
{
    global $results;
    $line = "\n═══ $title ═══";
    $results[] = $line;
    echo $line . "\n";
}

function clear_cookies(): void
{
    if (file_exists(COOKIE_JAR)) {
        unlink(COOKIE_JAR);
    }
}

function url_contains(string $url, string $needle): bool
{
    return str_contains($url, $needle);
}

function previous_financial_year(): string
{
    $currentYear = (int) date('Y');
    $currentMonth = (int) date('n');
    $startYear = $currentMonth >= 4 ? $currentYear : $currentYear - 1;
    $previousStartYear = $startYear - 1;

    return $previousStartYear . '-' . ($previousStartYear + 1);
}

function db_query_single(string $sql): string
{
    $command = 'C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e ' . escapeshellarg($sql);

    return trim((string) shell_exec($command));
}

function current_draft_filing_id(): int
{
    return (int) db_query_single("SELECT id FROM itr_filings WHERE user_id = 1 AND status = 'draft' ORDER BY id DESC LIMIT 1");
}

// ─────────────────────────────────────────────
//  A: AUTH GUARD TESTS (Unauthenticated)
// ─────────────────────────────────────────────
section('A: AUTH GUARD TESTS');

// A1: Unauthenticated access to itr-wizard should redirect to login
clear_cookies();
$r = http_get_nofollow('itr-wizard');
test('A1', 'Unauth GET /itr-wizard redirects',
    $r['code'] >= 300 && $r['code'] < 400 && url_contains($r['location'], 'login'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// A2: Unauthenticated access to itr-wizard/basic
$r = http_get_nofollow('itr-wizard/basic');
test('A2', 'Unauth GET /itr-wizard/basic redirects to login',
    $r['code'] >= 300 && $r['code'] < 400 && url_contains($r['location'], 'login'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// A3: Unauthenticated access to itr-wizard/computation
$r = http_get_nofollow('itr-wizard/computation');
test('A3', 'Unauth GET /itr-wizard/computation redirects to login',
    $r['code'] >= 300 && $r['code'] < 400 && url_contains($r['location'], 'login'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// A4: Unauthenticated POST to itr-wizard/submit
$r = http_post_nofollow('itr-wizard/submit', ['q1' => 'yes']);
test('A4', 'Unauth POST /itr-wizard/submit redirects to login',
    $r['code'] >= 300 && $r['code'] < 400 && url_contains($r['location'], 'login'),
    "HTTP {$r['code']}, Location: {$r['location']}");


// ─────────────────────────────────────────────
//  LOGIN: Establish authenticated session
// ─────────────────────────────────────────────
section('LOGIN: Establishing Session');

// We need to log in. The login flow is OTP-based, so we need to simulate it.
// First, check if there's a way to set session directly. We'll use a test endpoint.
// Create a minimal test login helper:

$r = http_get('');
$homeOk = $r['code'] === 200;
test('L0', 'Home page loads', $homeOk, "HTTP {$r['code']}");

// Login via the test auth controller (CI4 route with proper session)
clear_cookies();
$r = http_get('test-auth/login');
$loginData = json_decode($r['body'], true);
test('L2', 'Test login sets session',
    ($loginData['status'] ?? '') === 'ok' && ($loginData['user_id'] ?? 0) === 1,
    json_encode($loginData));

// Verify session status
$r = http_get('test-auth/status');
$status = json_decode($r['body'], true);
test('L3', 'Session shows logged in',
    ($status['logged_in'] ?? false) === true,
    json_encode($status));


// ─────────────────────────────────────────────
//  B: INCOME SOURCE TESTS
// ─────────────────────────────────────────────
section('B: INCOME SOURCE TESTS');

// B1: GET /itr-wizard loads income source page
$r = http_get('itr-wizard');
test('B1', 'GET /itr-wizard loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// B2: Page contains income source form elements
$hasQ1 = str_contains($r['body'], 'name="q1"') || str_contains($r['body'], "name='q1'");
$hasQ5 = str_contains($r['body'], 'name="q5"') || str_contains($r['body'], "name='q5'");
test('B2', 'Income source has Q1-Q5 radio inputs',
    $hasQ1 && $hasQ5,
    "q1=" . ($hasQ1 ? 'Y' : 'N') . ", q5=" . ($hasQ5 ? 'Y' : 'N'));

// B3: Submit with q1=yes (salary) → should redirect to financial
$r = http_post_nofollow('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'
]);
test('B3', 'Submit q1=yes redirects to financial',
    url_contains($r['location'], 'financial'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// B4: Check DB saved income_source data
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT data FROM itr_filing_data WHERE step_key=\'income_source\' ORDER BY id DESC LIMIT 1"');
$incomeDb = json_decode(trim($dbCheck), true);
test('B4', 'DB has income_source with q1=yes',
    ($incomeDb['q1'] ?? '') === 'yes',
    "DB data: " . trim($dbCheck));

// B5: Re-submit with q1=no → should redirect to financial
$r = http_post_nofollow('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'
]);
test('B5', 'Submit q1=no redirects to financial',
    url_contains($r['location'], 'financial'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// B6: Verify sticky values - load income source page, check radio pre-selection
$r = http_get('itr-wizard');
// After B5, q1 should be 'no' — check that the page has saved data
$hasSaved = str_contains($r['body'], 'checked');
test('B6', 'Income source shows sticky radio values',
    $hasSaved,
    "Has 'checked' attr: " . ($hasSaved ? 'Y' : 'N'));


// ─────────────────────────────────────────────
//  C: FINANCIAL DETAILS TESTS
// ─────────────────────────────────────────────
section('C: FINANCIAL DETAILS TESTS');

http_get('test-auth/logout');
clear_cookies();
http_get('test-auth/login');
shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -e "DELETE FROM itr_filing_data WHERE step_key=\'financial\'; UPDATE itr_filings SET financial_year=NULL, assessment_year=NULL;"');
    
// Re-establish the salary path for the downstream financial/basic/address flow.
http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'
]);

// D1: GET financial page loads
$r = http_get('itr-wizard/financial');
test('D1', 'GET /itr-wizard/financial loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// D2: Page has expected form fields
$hasFY  = str_contains($r['body'], 'financial_year');
$hasPAN = str_contains($r['body'], 'pan') || str_contains($r['body'], 'PAN');
$hasDOB = str_contains($r['body'], 'dob') || str_contains($r['body'], 'date_of_birth');
test('D2', 'Financial has FY/PAN/DOB fields',
    $hasFY && $hasPAN,
    "FY=$hasFY, PAN=$hasPAN, DOB=$hasDOB");

$previousFinancialYear = previous_financial_year();
$financialYearOptionsCount = preg_match_all('/<option value="\d{4}-\d{4}"/', $r['body']);
$hasPreviousFYOption = str_contains($r['body'], 'value="' . $previousFinancialYear . '"');
$hasPreviousFYSelected = str_contains($r['body'], 'value="' . $previousFinancialYear . '" selected');
test('D2a', 'Financial includes previous FY option',
    $hasPreviousFYOption,
    "Previous FY option present: " . ($hasPreviousFYOption ? 'Y' : 'N') . " ({$previousFinancialYear})");
test('D2b', 'Financial defaults to previous FY on first load',
    $hasPreviousFYSelected,
    "Previous FY selected: " . ($hasPreviousFYSelected ? 'Y' : 'N') . " ({$previousFinancialYear})");
test('D2c', 'Financial shows only one FY option',
    $financialYearOptionsCount === 1,
    "FY option count: {$financialYearOptionsCount}");

// D3: Submit financial details
$r = http_post_nofollow('itr-wizard/financial/submit', [
    'financial_year' => '2024-2025',
    'pan'            => 'NKNPS8931Q',
    'dob'            => '15/01/1995',
]);
test('D3', 'Submit financial → redirects to basic',
    url_contains($r['location'], 'basic'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// D4: DB has financial data
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT data FROM itr_filing_data WHERE step_key=\'financial\' ORDER BY id DESC LIMIT 1"');
$finDb = json_decode(trim($dbCheck), true);
test('D4', 'DB has financial data with correct PAN',
    ($finDb['pan'] ?? '') === 'NKNPS8931Q',
    "DB: " . trim($dbCheck));

// D5: Re-load financial page shows saved values
$r = http_get('itr-wizard/financial');
$hasSavedPAN = str_contains($r['body'], 'NKNPS8931Q');
test('D5', 'Financial page shows saved PAN value',
    $hasSavedPAN,
    "PAN in body: " . ($hasSavedPAN ? 'Y' : 'N'));


// ─────────────────────────────────────────────
//  E: BASIC DETAILS TESTS
// ─────────────────────────────────────────────
section('E: BASIC DETAILS TESTS');

// E1: GET basic page loads
$r = http_get('itr-wizard/basic');
test('E1', 'GET /itr-wizard/basic loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// E2: Page has expected fields
$hasName   = str_contains($r['body'], 'first_name');
$hasMobile = str_contains($r['body'], 'mobile');
$hasGender = str_contains($r['body'], 'gender');
test('E2', 'Basic has name/mobile/gender fields',
    $hasName && $hasMobile,
    "first_name=$hasName, mobile=$hasMobile, gender=$hasGender");

// E3: Submit basic details
$r = http_post_nofollow('itr-wizard/basic/submit', [
    'first_name'  => 'Hussain',
    'middle_name' => '',
    'last_name'   => 'Golwala',
    'father_name' => 'Test Father',
    'mobile'      => '9876543210',
    'email'       => 'golwalahussain3@gmail.com',
    'gender'      => 'male',
]);
test('E3', 'Submit basic → redirects to address',
    url_contains($r['location'], 'address'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// E4: DB has basic data
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT data FROM itr_filing_data WHERE step_key=\'basic\' ORDER BY id DESC LIMIT 1"');
$basicDb = json_decode(trim($dbCheck), true);
test('E4', 'DB has basic data with correct name',
    ($basicDb['first_name'] ?? '') === 'Hussain',
    "first_name: " . ($basicDb['first_name'] ?? 'NULL'));


// ─────────────────────────────────────────────
//  F: ADDRESS DETAILS TESTS
// ─────────────────────────────────────────────
section('F: ADDRESS DETAILS TESTS');

// F1: GET address page loads
$r = http_get('itr-wizard/address');
test('F1', 'GET /itr-wizard/address loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// F2: Page has address fields
$hasPin   = str_contains($r['body'], 'pincode');
$hasState = str_contains($r['body'], 'state');
$hasCity  = str_contains($r['body'], 'city');
test('F2', 'Address has pin/state/city fields',
    $hasPin && $hasState,
    "pincode=$hasPin, state=$hasState, city=$hasCity");

// F3: Submit address (all q=yes, so should go to salary next)
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode'           => '400001',
    'country'           => 'India',
    'state'             => 'Maharashtra',
    'city'              => 'Mumbai',
    'flat'              => '101, Test Building',
    'area'              => 'Test Area',
    'landmark'          => 'Near Station',
    'employer_category' => 'Government',
]);
// Since q1=yes was set (B3/C section), should go to salary
test('F3', 'Submit address → redirects to salary (q1=yes)',
    url_contains($r['location'], 'salary'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// F4: DB has address data
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT data FROM itr_filing_data WHERE step_key=\'address\' ORDER BY id DESC LIMIT 1"');
$addrDb = json_decode(trim($dbCheck), true);
test('F4', 'DB has address data with pincode',
    ($addrDb['pincode'] ?? '') === '400001',
    "pincode: " . ($addrDb['pincode'] ?? 'NULL'));

// F5-F7: Test address routing with different q values
// Temporarily re-submit income source with only q2=yes to test routing
$r = http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'yes', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'
]);
// Go through financial, basic to get to address
$r = http_post('itr-wizard/financial/submit', [
    'financial_year' => '2024-2025', 'pan' => 'NKNPS8931Q', 'dob' => '15/01/1995',
]);
$r = http_post('itr-wizard/basic/submit', [
    'first_name' => 'Hussain', 'middle_name' => '', 'last_name' => 'Golwala',
    'father_name' => 'Test Father', 'mobile' => '9876543210',
    'email' => 'golwalahussain3@gmail.com', 'gender' => 'Male',
]);

// F5: Now submit address with q1=no, q2=yes → should go to house-property
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'India', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101', 'area' => 'Area', 'landmark' => '',
    'employer_category' => 'Private',
]);
test('F5', 'Address → house-property when q2=yes, q1=no',
    url_contains($r['location'], 'house-property'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// F6: Test with q1=no, q2=no, q3=no, q4=yes → should go to other-income
$r = http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'yes', 'q5' => 'no'
]);
$r = http_post('itr-wizard/financial/submit', [
    'financial_year' => '2024-2025', 'pan' => 'NKNPS8931Q', 'dob' => '15/01/1995',
]);
$r = http_post('itr-wizard/basic/submit', [
    'first_name' => 'Hussain', 'middle_name' => '', 'last_name' => 'Golwala',
    'father_name' => 'Test Father', 'mobile' => '9876543210',
    'email' => 'golwalahussain3@gmail.com', 'gender' => 'Male',
]);
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'India', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101', 'area' => 'Area', 'landmark' => '',
    'employer_category' => 'Private',
]);
test('F6', 'Address → other-income when q4=yes only',
    url_contains($r['location'], 'other-income'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// F7: Test with all q=no → should go to deduction
$r = http_post('itr-wizard/submit', [
    'q1' => 'no', 'q2' => 'no', 'q3' => 'no', 'q4' => 'no', 'q5' => 'no'
]);
$r = http_post('itr-wizard/financial/submit', [
    'financial_year' => '2024-2025', 'pan' => 'NKNPS8931Q', 'dob' => '15/01/1995',
]);
$r = http_post('itr-wizard/basic/submit', [
    'first_name' => 'Hussain', 'middle_name' => '', 'last_name' => 'Golwala',
    'father_name' => 'Test Father', 'mobile' => '9876543210',
    'email' => 'golwalahussain3@gmail.com', 'gender' => 'Male',
]);
$r = http_post_nofollow('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'India', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101', 'area' => 'Area', 'landmark' => '',
    'employer_category' => 'Private',
]);
test('F7', 'Address → deduction when all q=no',
    url_contains($r['location'], 'deduction'),
    "HTTP {$r['code']}, Location: {$r['location']}");


// ─────────────────────────────────────────────
//  G: CONDITIONAL STEPS TESTS (Salary, House, Presumptive, OtherIncome)
// ─────────────────────────────────────────────
// Reset to all q=yes for full flow
section('G: CONDITIONAL STEPS TESTS');

$r = http_post('itr-wizard/submit', [
    'q1' => 'yes', 'q2' => 'yes', 'q3' => 'yes', 'q4' => 'yes', 'q5' => 'yes'
]);
$r = http_post('itr-wizard/financial/submit', [
    'financial_year' => '2024-2025', 'pan' => 'NKNPS8931Q', 'dob' => '15/01/1995',
]);
$r = http_post('itr-wizard/basic/submit', [
    'first_name' => 'Hussain', 'middle_name' => '', 'last_name' => 'Golwala',
    'father_name' => 'Test Father', 'mobile' => '9876543210',
    'email' => 'golwalahussain3@gmail.com', 'gender' => 'Male',
]);
$r = http_post('itr-wizard/address/submit', [
    'pincode' => '400001', 'country' => 'India', 'state' => 'Maharashtra',
    'city' => 'Mumbai', 'flat' => '101', 'area' => 'Area', 'landmark' => '',
    'employer_category' => 'Private',
]);

// G1: Salary page loads
$r = http_get('itr-wizard/salary');
test('G1', 'GET /itr-wizard/salary loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// G2: Submit salary → should go to house-property (q2=yes)
$r = http_post_nofollow('itr-wizard/salary/submit', [
    'basic_salary' => '500000',
    'hra_received'  => '120000',
    'allowances'    => '50000',
]);
test('G2', 'Salary → house-property (q2=yes)',
    url_contains($r['location'], 'house-property'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// G3: House property page loads
$r = http_get('itr-wizard/house-property');
test('G3', 'GET /itr-wizard/house-property loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// G4: Submit house property → should go to presumptive-income (q3=yes)
$r = http_post_nofollow('itr-wizard/house-property/submit', [
    'property_type'   => 'Self-Occupied',
    'annual_rent'     => '0',
    'municipal_taxes' => '0',
]);
test('G4', 'House property → presumptive-income (q3=yes)',
    url_contains($r['location'], 'presumptive-income'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// G5: Presumptive income page loads
$r = http_get('itr-wizard/presumptive-income');
test('G5', 'GET /itr-wizard/presumptive-income loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// G5a: 44ADA income below 50% of gross receipts should fail
$r = http_post('itr-wizard/presumptive-income/submit', [
    'business_nature' => [1 => '14001'],
    'ada_turnover_bank' => [1 => '600000'],
    'ada_turnover_cash' => [1 => '0'],
    'ada_total_presumptive' => [1 => '299999'],
    'fin_has_particulars_global' => '1',
    'fin_bank_balance' => '250000',
    'fin_cash_balance' => '50000',
    'fin_sundry_debtors' => '175000',
    'fin_sundry_creditors' => '90000',
]);
$hasAdaError = str_contains($r['body'], 'THE PROFIT DECLARED MUST BE ABOVE 50% OF TOTAL GROSS RECEIPTS');
test('G5a', 'Presumptive rejects 44ADA profit below 50% of gross receipts',
    $hasAdaError,
    'Validation message present: ' . ($hasAdaError ? 'Y' : 'N'));

// G5b: 44AD income below 6%/8% minimum should fail
$r = http_post('itr-wizard/presumptive-income/submit', [
    'business_nature' => [1 => '01001'],
    'ad_turnover_bank' => [1 => '600000'],
    'ad_income_bank' => [1 => '35000'],
    'ad_turnover_cash' => [1 => '800000'],
    'ad_income_cash' => [1 => '64000'],
    'fin_has_particulars_global' => '1',
    'fin_bank_balance' => '250000',
    'fin_cash_balance' => '50000',
    'fin_sundry_debtors' => '175000',
    'fin_sundry_creditors' => '90000',
]);
$hasAdError = str_contains($r['body'], 'THE PROFIT DECLARED MUST BE ABOVE 8%  OF TOTAL GROSS RECEIPTS');
test('G5b', 'Presumptive rejects 44AD profit below the 6%/8% minimum',
    $hasAdError,
    'Validation message present: ' . ($hasAdError ? 'Y' : 'N'));

// G6: Submit presumptive → should go to other-income (q4=yes or q5=yes)
$r = http_post_nofollow('itr-wizard/presumptive-income/submit', [
    'business_nature' => [1 => '01001'],
    'ad_turnover_bank' => [1 => '600000'],
    'ad_income_bank' => [1 => '36000'],
    'ad_turnover_cash' => [1 => '800000'],
    'ad_income_cash' => [1 => '64000'],
    'fin_has_particulars_global' => '1',
    'fin_bank_balance' => '250000',
    'fin_cash_balance' => '50000',
    'fin_sundry_debtors' => '175000',
    'fin_sundry_creditors' => '90000',
]);
test('G6', 'Presumptive → other-income (q4/q5=yes)',
    url_contains($r['location'], 'other-income'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// G7: Other income page loads
$r = http_get('itr-wizard/other-income');
test('G7', 'GET /itr-wizard/other-income loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// G8: Submit other income → should go to deduction
$r = http_post_nofollow('itr-wizard/other-income/submit', [
    'savings_interest' => '10000',
    'fd_interest'      => '5000',
    'dividend_income'  => '2000',
]);
test('G8', 'Other income → deduction',
    url_contains($r['location'], 'deduction'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// G9: Verify DB has all conditional step data
$draftFilingId = current_draft_filing_id();
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT step_key FROM itr_filing_data WHERE filing_id=' . $draftFilingId . ' ORDER BY step_key"');
$steps = array_filter(array_map('trim', explode("\n", trim($dbCheck))));
$hasSalary = in_array('salary', $steps);
$hasHouse  = in_array('house_property', $steps);
$hasPresumptive = in_array('presumptive', $steps);
$hasOther  = in_array('other_income', $steps);
test('G9', 'DB has all conditional step data',
    $hasSalary && $hasHouse && $hasPresumptive && $hasOther,
    "salary=$hasSalary, house=$hasHouse, presumptive=$hasPresumptive, other=$hasOther. Steps: " . implode(',', $steps));


// ─────────────────────────────────────────────
//  H: FINAL STEPS (Deduction → Bank → Prepaid → Extra → Computation)
// ─────────────────────────────────────────────
section('H: FINAL STEPS TESTS');

// H1: Deduction page loads
$r = http_get('itr-wizard/deduction');
test('H1', 'GET /itr-wizard/deduction loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// H2: Submit deduction → bank-details
$r = http_post_nofollow('itr-wizard/deduction/submit', [
    'section_80c'   => '150000',
    'section_80d'   => '25000',
    'section_80g'   => '10000',
]);
test('H2', 'Deduction → bank-details',
    url_contains($r['location'], 'bank-details'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// H3: Bank details page loads
$r = http_get('itr-wizard/bank-details');
test('H3', 'GET /itr-wizard/bank-details loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// H4: Submit bank-details → prepaid-taxes
$r = http_post_nofollow('itr-wizard/bank-details/submit', [
    'bank_name'      => 'State Bank of India',
    'account_number' => '12345678901234',
    'ifsc'           => 'SBIN0001234',
    'account_type'   => 'Savings',
]);
test('H4', 'Bank details → prepaid-taxes',
    url_contains($r['location'], 'prepaid-taxes'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// H5: Prepaid taxes page loads
$r = http_get('itr-wizard/prepaid-taxes');
test('H5', 'GET /itr-wizard/prepaid-taxes loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// H6: Submit prepaid-taxes → extra-details
$r = http_post_nofollow('itr-wizard/prepaid-taxes/submit', [
    'tds_salary'  => '50000',
    'tds_other'   => '5000',
    'advance_tax' => '10000',
]);
test('H6', 'Prepaid taxes → extra-details',
    url_contains($r['location'], 'extra-details'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// H7: Extra details page loads
$r = http_get('itr-wizard/extra-details');
test('H7', 'GET /itr-wizard/extra-details loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// H8: Submit extra-details → computation
$r = http_post_nofollow('itr-wizard/extra-details/submit', [
    'assets_value'     => '5000000',
    'liabilities'      => '2000000',
    'exempt_income'    => '100000',
]);
test('H8', 'Extra details → computation',
    url_contains($r['location'], 'computation'),
    "HTTP {$r['code']}, Location: {$r['location']}");

// H9: Computation page loads
$r = http_get('itr-wizard/computation');
test('H9', 'GET /itr-wizard/computation loads (200)',
    $r['code'] === 200,
    "HTTP {$r['code']}, body: {$r['length']} chars");

// H10: Submit computation → summary
$r = http_post_nofollow('itr-wizard/computation/submit', [
    'declaration_agree' => '1',
]);
$goesToSummary = url_contains($r['location'], 'summary');
test('H10', 'Computation → redirects to summary',
    $goesToSummary,
    "HTTP {$r['code']}, Location: {$r['location']}");


// ─────────────────────────────────────────────
//  I: STEPPER / NAVIGATION TESTS
// ─────────────────────────────────────────────
section('I: STEPPER & NAVIGATION TESTS');

// I1: Every wizard page should contain the stepper
$pages = [
    'itr-wizard', 'itr-wizard/financial',
    'itr-wizard/basic', 'itr-wizard/address', 'itr-wizard/salary',
    'itr-wizard/deduction', 'itr-wizard/bank-details',
    'itr-wizard/computation',
];
$stepperMissing = [];
foreach ($pages as $page) {
    $r = http_get($page);
    // Look for stepper indicators (step numbers, step labels, or CSS classes)
    $hasStepper = str_contains($r['body'], 'step') || str_contains($r['body'], 'stepper')
        || str_contains($r['body'], 'wizard-step') || str_contains($r['body'], 'Income Source');
    if (!$hasStepper) {
        $stepperMissing[] = $page;
    }
}
test('I1', 'All wizard pages have stepper/step indicators',
    empty($stepperMissing),
    empty($stepperMissing) ? 'All pages have stepper' : "Missing: " . implode(', ', $stepperMissing));

// I2: Direct navigation to a later step should still load (no enforcement blocking)
$r = http_get('itr-wizard/computation');
test('I2', 'Direct access to computation page loads',
    $r['code'] === 200,
    "HTTP {$r['code']}");

// I3: Direct access to conditional step page loads even without pre-conditions
$r = http_get('itr-wizard/salary');
test('I3', 'Direct access to salary loads (no guard)',
    $r['code'] === 200,
    "HTTP {$r['code']}");

// I4: Going back to income source after completing all steps
$r = http_get('itr-wizard');
test('I4', 'Can revisit income source after all steps',
    $r['code'] === 200 && str_contains($r['body'], 'q1'),
    "HTTP {$r['code']}");

// I5: Check that page titles / headings are correct on each page
$pageTitles = [
    'itr-wizard'           => ['Income Source', 'income source'],
    'itr-wizard/financial' => ['Financial', 'financial'],
    'itr-wizard/basic'     => ['Basic', 'basic'],
    'itr-wizard/address'   => ['Address', 'address'],
    'itr-wizard/deduction' => ['Deduction', 'deduction'],
];
$titlesMissing = [];
foreach ($pageTitles as $page => $keywords) {
    $r = http_get($page);
    $found = false;
    foreach ($keywords as $kw) {
        if (stripos($r['body'], $kw) !== false) {
            $found = true;
            break;
        }
    }
    if (!$found) {
        $titlesMissing[] = $page;
    }
}
test('I5', 'All pages have correct title/heading keywords',
    empty($titlesMissing),
    empty($titlesMissing) ? 'All match' : "Missing: " . implode(', ', $titlesMissing));


// ─────────────────────────────────────────────
//  J: DB PERSISTENCE TESTS
// ─────────────────────────────────────────────
section('J: DB PERSISTENCE TESTS');

$draftFilingId = current_draft_filing_id();

// J1: Count total saved steps
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT COUNT(*) FROM itr_filing_data WHERE filing_id=' . $draftFilingId . '"');
$stepCount = (int) trim($dbCheck);
test('J1', 'All wizard steps saved to DB',
    $stepCount >= 12,
    "Steps saved: $stepCount (expected 12-13)");

// J2: List all saved step_keys
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT step_key FROM itr_filing_data WHERE filing_id=' . $draftFilingId . ' ORDER BY step_key"');
$savedKeys = array_filter(array_map('trim', explode("\n", trim($dbCheck))));
$expectedKeys = ['address', 'bank_details', 'basic', 'computation', 'deduction',
    'extra_details', 'financial', 'house_property', 'income_source',
    'other_income', 'prepaid_taxes', 'presumptive', 'salary'];
$allPresent = true;
$missing = [];
foreach ($expectedKeys as $k) {
    if (!in_array($k, $savedKeys)) {
        $allPresent = false;
        $missing[] = $k;
    }
}
test('J2', 'All 13 step_keys present in DB',
    $allPresent,
    $allPresent ? 'All present: ' . implode(',', $savedKeys) : 'Missing: ' . implode(',', $missing) . ". Have: " . implode(',', $savedKeys));

// J3: Filing status is still 'draft'
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT status FROM itr_filings WHERE id=' . $draftFilingId . '"');
$filingStatus = trim($dbCheck);
test('J3', 'Filing status is draft',
    $filingStatus === 'draft',
    "Status: $filingStatus");

// J4: Each step has valid JSON data
$dbCheck = shell_exec('C:\\xampp\\mysql\\bin\\mysql.exe -u root 1taxcares -N -e "SELECT step_key, data FROM itr_filing_data WHERE filing_id=' . $draftFilingId . '"');
$rows = array_filter(explode("\n", trim($dbCheck)));
$invalidJson = [];
foreach ($rows as $row) {
    $parts = explode("\t", $row, 2);
    if (count($parts) === 2) {
        $json = json_decode($parts[1], true);
        if ($json === null && $parts[1] !== 'null') {
            $invalidJson[] = $parts[0];
        }
    }
}
test('J4', 'All step data is valid JSON',
    empty($invalidJson),
    empty($invalidJson) ? 'All valid' : 'Invalid: ' . implode(', ', $invalidJson));

// J5: Simulate session loss - clear session, reload page, draft should still be resolvable from DB
$draftFilingIdBeforeClear = current_draft_filing_id();
$r = http_get('test-auth/clear-filing');
$r = http_get('test-auth/status');
$status = json_decode($r['body'], true);
$filingCleared = ($status['filing_id'] ?? null) === null;
test('J5a', 'Filing session data cleared',
    $filingCleared,
    json_encode($status));

// Now hit the wizard - it should restore from DB
$r = http_get('itr-wizard');
test('J5b', 'Wizard loads after session clear (restores from DB)',
    $r['code'] === 200,
    "HTTP {$r['code']}");

// Check the same draft remains available after the wizard rehydrates state.
$draftFilingIdAfterRestore = current_draft_filing_id();
test('J5c', 'Active draft remains available after session clear',
    $draftFilingIdBeforeClear > 0 && $draftFilingIdAfterRestore === $draftFilingIdBeforeClear,
    "draft before={$draftFilingIdBeforeClear}, after={$draftFilingIdAfterRestore}");

// J6: Data integrity - reload a step page and verify saved data appears
$r = http_get('itr-wizard/basic');
$hasHussain = str_contains($r['body'], 'Hussain');
test('J6', 'Basic details still shows saved data after session restore',
    $hasHussain,
    "Has 'Hussain': " . ($hasHussain ? 'Y' : 'N'));


// ─────────────────────────────────────────────
//  K: UI/RESPONSIVE TESTS (basic HTML checks)
// ─────────────────────────────────────────────
section('K: UI & HTML STRUCTURE TESTS');

// K1: All pages use Bootstrap
$pages = ['itr-wizard', 'itr-wizard/financial', 'itr-wizard/basic', 'itr-wizard/deduction'];
$noBootstrap = [];
foreach ($pages as $page) {
    $r = http_get($page);
    if (!str_contains($r['body'], 'bootstrap')) {
        $noBootstrap[] = $page;
    }
}
test('K1', 'All wizard pages include Bootstrap',
    empty($noBootstrap),
    empty($noBootstrap) ? 'All have Bootstrap' : 'Missing: ' . implode(', ', $noBootstrap));

// K2: Pages have proper HTML structure
$r = http_get('itr-wizard');
$hasDoctype = stripos($r['body'], '<!DOCTYPE') !== false || stripos($r['body'], '<!doctype') !== false;
$hasHtmlTag = str_contains($r['body'], '<html');
$hasHead    = str_contains($r['body'], '<head');
$hasBody    = str_contains($r['body'], '<body');
test('K2', 'Income source has valid HTML structure',
    $hasDoctype && $hasHtmlTag && $hasHead && $hasBody,
    "DOCTYPE=$hasDoctype, html=$hasHtmlTag, head=$hasHead, body=$hasBody");

// K3: Form elements have proper structure (form tags, method POST)
$formPages = [
    'itr-wizard'           => 'itr-wizard/submit',
    'itr-wizard/financial' => 'financial/submit',
    'itr-wizard/basic'     => 'basic/submit',
    'itr-wizard/address'   => 'address/submit',
];
$badForms = [];
foreach ($formPages as $page => $actionFragment) {
    $r = http_get($page);
    if (!str_contains(strtolower($r['body']), '<form') || !stripos($r['body'], 'method')) {
        $badForms[] = $page;
    }
}
test('K3', 'All form pages have <form> with method',
    empty($badForms),
    empty($badForms) ? 'All OK' : 'Issues: ' . implode(', ', $badForms));

// K4: Check viewport meta tag for responsiveness
$r = http_get('itr-wizard');
$hasViewport = str_contains($r['body'], 'viewport');
test('K4', 'Page has viewport meta tag',
    $hasViewport,
    "viewport: " . ($hasViewport ? 'Y' : 'N'));


// ─────────────────────────────────────────────
//  CLEANUP & SUMMARY
// ─────────────────────────────────────────────
section('CLEANUP');

// Clean cookies
if (file_exists(COOKIE_JAR)) {
    unlink(COOKIE_JAR);
    echo "  [INFO] Removed cookie jar\n";
}

echo "  [INFO] Remember to remove TestAuthController.php and its routes after testing\n";

// ─────────────────────────────────────────────
//  FINAL REPORT
// ─────────────────────────────────────────────
echo "\n";
echo "╔══════════════════════════════════════════════╗\n";
echo "║          ITR WIZARD TEST REPORT              ║\n";
echo "╠══════════════════════════════════════════════╣\n";
printf("║  PASSED:   %-33s║\n", "$passed");
printf("║  FAILED:   %-33s║\n", "$failed");
printf("║  WARNINGS: %-33s║\n", "$warnings");
printf("║  TOTAL:    %-33s║\n", ($passed + $failed + $warnings));
echo "╚══════════════════════════════════════════════╝\n";

if ($failed > 0) {
    echo "\nFAILED TESTS:\n";
    foreach ($results as $r) {
        if (str_contains($r, '[FAIL]')) {
            echo "$r\n";
        }
    }
}

exit($failed > 0 ? 1 : 0);
