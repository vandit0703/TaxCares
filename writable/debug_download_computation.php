<?php
$cookie = tempnam(sys_get_temp_dir(), 'itr');

function request_page(string $url, ?array $post = null, bool $follow = true): array
{
    global $cookie;

    $ch = curl_init('http://localhost/1taxcares/public/' . $url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_FOLLOWLOCATION => $follow,
        CURLOPT_MAXREDIRS => 10,
    ]);

    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }

    $response = curl_exec($ch);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $statusCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $headers = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    curl_close($ch);

    return [$statusCode, $headers, $body];
}

request_page('test-auth/login');
request_page('itr-wizard/submit', ['q1' => 'yes', 'q2' => 'yes', 'q3' => 'yes', 'q4' => 'yes', 'q5' => 'yes']);
request_page('itr-wizard/form16/upload', ['continue_without_form16' => '1']);
request_page('itr-wizard/financial/submit', ['financial_year' => '2025-2026', 'pan' => 'QWERJ1234Z', 'dob' => '15/01/1990']);
request_page('itr-wizard/basic/submit', ['first_name' => 'QA', 'last_name' => 'Fallback', 'father_name' => 'Father', 'mobile' => '9876543210', 'email' => 'qa.fallback@test.com', 'gender' => 'male']);
request_page('itr-wizard/address/submit', ['pincode' => '400001', 'country' => 'INDIA', 'state' => 'Maharashtra', 'city' => 'Mumbai', 'flat' => '101 Test']);
request_page('itr-wizard/salary/submit', ['salary_income' => ['500000'], 'tds' => ['25000']]);
request_page('itr-wizard/house-property/submit', ['property_type' => ['self-occupied']]);
request_page('itr-wizard/presumptive-income/submit', ['business_nature' => ['Consulting'], 'gross_receipts' => ['100000'], 'profit_percentage' => ['8']]);
request_page('itr-wizard/other-income/submit', ['interests_has' => '0']);
request_page('itr-wizard/deduction/submit', []);
request_page('itr-wizard/bank-details/submit', ['bank_name' => ['SBI'], 'bank_ifsc' => ['SBIN0001234'], 'bank_account' => ['12345678901234'], 'bank_type' => ['savings']]);
request_page('itr-wizard/prepaid-taxes/submit', []);
request_page('itr-wizard/extra-details/submit', ['filing_type' => 'original']);
request_page('itr-wizard/computation/submit', ['declaration_agree' => '1']);
request_page('itr-wizard/summary/submit', ['declaration_agree' => '1']);
[$statusCode, $headers, $body] = request_page('itr-wizard/summary/download-computation', null, false);

echo 'CODE=' . $statusCode . PHP_EOL;
echo (stripos($headers, 'Content-Type: application/pdf') !== false ? 'PDF' : 'NOTPDF') . PHP_EOL;
echo 'DISPOSITION=' . (stripos($headers, 'Content-Disposition: attachment;') !== false ? 'ATTACHMENT' : 'OTHER') . PHP_EOL;

@unlink($cookie);
