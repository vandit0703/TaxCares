<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=1taxcares;charset=utf8mb4', 'taxcares_app', 'TaxCares@2026');

$party = $pdo->query("SELECT * FROM gst_parties WHERE id = 1 AND is_active = 1")->fetch(PDO::FETCH_ASSOC);
$auth = $pdo->query("SELECT * FROM gst_party_auth WHERE party_id = 1 ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$rawAuth = json_decode((string) ($auth['raw_response'] ?? ''), true);
$rawAuth = is_array($rawAuth) ? $rawAuth : [];

$configLines = @file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES) ?: [];
$env = [];
foreach ($configLines as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) continue;
    [$key, $value] = explode('=', $line, 2);
    $env[trim($key)] = trim(trim($value), "'\"");
}

$gstin = (string) ($party['party_gstin'] ?? '');
$period = (string) ($auth['return_period'] ?? '112026');
$email = 'icaretaxadvisory@gmail.com';
$url = 'https://api.whitebooks.in/ledgers/bal?' . http_build_query(['gstin' => $gstin, 'retperiod' => $period, 'email' => $email]);
$headers = [
    'Accept: application/json',
    'gst_username: ' . (string) ($rawAuth['username'] ?? $party['username'] ?? ''),
    'state_cd: ' . (string) ($rawAuth['state_cd'] ?? $party['state_code'] ?? ''),
    'ip_address: ' . (string) ($rawAuth['ip_usr'] ?? ''),
    'txn: ' . (string) ($rawAuth['txn'] ?? ''),
    'client_id: ' . (string) ($env['GST_PRODUCTION_CLIENT_ID'] ?? $env['gstApi.clientId'] ?? ''),
    'client_secret: ' . (string) ($env['GST_PRODUCTION_CLIENT_SECRET'] ?? $env['gstApi.clientSecret'] ?? ''),
];

$curl = curl_init($url);
curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => $headers, CURLOPT_TIMEOUT => 60, CURLOPT_CONNECTTIMEOUT => 15]);
$body = curl_exec($curl);
$status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
$error = curl_error($curl);
curl_close($curl);

$data = is_string($body) ? json_decode($body, true) : null;
$data = is_array($data) ? $data : [];

function shape($value, $depth = 0) {
    if ($depth > 4) return '[truncated]';
    if (is_array($value)) {
        $out = [];
        foreach ($value as $key => $item) {
            $out[(string) $key] = is_array($item) ? shape($item, $depth + 1) : get_debug_type($item);
        }
        return $out;
    }
    return get_debug_type($value);
}

echo json_encode([
    'request' => ['gstin' => $gstin, 'retperiod' => $period, 'email_present' => $email !== '', 'headers_present' => array_map(fn ($h) => explode(':', $h, 2)[0], $headers)],
    'http_status' => $status,
    'curl_error' => $error,
    'response_shape' => shape($data),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
