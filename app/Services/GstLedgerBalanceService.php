<?php

namespace App\Services;

use App\Models\GstLedgerBalanceModel;
use Config\GstApi;
use Config\Services;
use Throwable;
use App\Services\GstPublicSearchService;

class GstLedgerBalanceService
{
    private GstApi $config;

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
    }

    public function fetch(string $gstin, string $periodCode, string $email, array $authHeaders, ?string $registrationDate = null): array
    {
        $gstin = strtoupper(trim($gstin));
        $email = trim($email);

        if (array_key_exists('auth_valid', $authHeaders) && $authHeaders['auth_valid'] !== true) {
            return [
                'ok' => false,
                'status_code' => 401,
                'error' => (string) ($authHeaders['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.'),
                'error_code' => (string) ($authHeaders['context_error_code'] ?? 'GST_AUTH_REQUIRED'),
                'cash' => $this->emptyResponse(),
                'itc' => $this->emptyResponse(),
                'balances' => $this->emptyBalances(),
            ];
        }

        if (
            $gstin === ''
            || $email === ''
            || ! preg_match('/^(0[1-9]|1[0-2])(\d{4})$/D', $periodCode, $matches)
            || ! checkdate((int) $matches[1], 1, (int) $matches[2])
        ) {
            return [
                'ok' => false,
                'status_code' => 422,
                'error' => 'Ledger balance fetch requires a GSTIN, valid return period, and email.',
                'cash' => $this->emptyResponse(),
                'itc' => $this->emptyResponse(),
                'balances' => $this->emptyBalances(),
            ];
        }

        $month = (int) $matches[1];
        $year = (int) $matches[2];
        $periodStart = sprintf('01-%02d-%04d', $month, $year);
        $periodEnd = sprintf('%02d-%02d-%04d', cal_days_in_month(CAL_GREGORIAN, $month, $year), $month, $year);

        $headers = [
            'Accept' => 'application/json',
            'gst_username' => (string) ($authHeaders['gst_username'] ?? ''),
            'state_cd' => (string) ($authHeaders['state_cd'] ?? ''),
            'ip_address' => (string) ($authHeaders['ip_address'] ?? ''),
            'txn' => (string) ($authHeaders['txn'] ?? ''),
            'client_id' => (string) ($authHeaders['client_id'] ?? $this->config->clientId),
            'client_secret' => (string) ($authHeaders['client_secret'] ?? $this->config->clientSecret),
        ];

        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $name) {
            if (trim((string) $headers[$name]) === '') {
                return [
                    'ok' => false,
                    'status_code' => 422,
                    'error' => 'GST authentication request context is incomplete.',
                    'error_code' => 'GST_AUTH_CONTEXT_INCOMPLETE',
                    'cash' => $this->emptyResponse(),
                    'itc' => $this->emptyResponse(),
                    'balances' => $this->emptyBalances(),
                ];
            }
        }

        $combined = $this->requestCombinedLedger(
            rtrim($this->config->productionBaseUrl, '/') . '/ledgers/bal',
            ['gstin' => $gstin, 'retperiod' => $periodCode, 'email' => $email],
            $headers
        );

        $cash = is_array($combined['cash'] ?? null) ? $combined['cash'] : $this->emptyResponse();
        $itc = is_array($combined['itc'] ?? null) ? $combined['itc'] : $this->emptyResponse();
        $errors = [];
        if (! $cash['success']) {
            $errors[] = 'Cash ledger: ' . $cash['error'];
        }
        if (! $itc['success']) {
            $errors[] = 'ITC ledger: ' . $itc['error'];
        }

        return [
            'ok' => $cash['success'] && $itc['success'],
            'status_code' => (int) ($combined['http_status'] ?? 0),
            'error' => implode(' ', $errors),
            'error_code' => (string) ($combined['provider_error_code'] ?? ''),
            'cash' => $cash,
            'itc' => $itc,
            'balances' => $this->parseBalances(
                is_array($cash['data']) ? $cash['data'] : [],
                is_array($itc['data']) ? $itc['data'] : []
            ),
            'date_range' => [
                'cash' => ['from' => $periodStart, 'to' => $periodEnd],
                'itc' => ['from' => $periodStart, 'to' => $periodEnd],
                'registration_date' => trim((string) ($registrationDate ?? '')) ?: null,
            ],
            'raw' => (string) ($combined['raw'] ?? ''),
        ];
    }

    public function fetchLegacy(string $gstin, string $periodCode, string $email, array $authHeaders, ?string $registrationDate = null): array
    {
        $gstin = strtoupper(trim($gstin));
        $email = trim($email);

        if (array_key_exists('auth_valid', $authHeaders) && $authHeaders['auth_valid'] !== true) {
            return [
                'ok' => false,
                'status_code' => 401,
                'error' => (string) ($authHeaders['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.'),
                'error_code' => (string) ($authHeaders['context_error_code'] ?? 'GST_AUTH_REQUIRED'),
                'cash' => $this->emptyResponse(),
                'itc' => $this->emptyResponse(),
                'balances' => $this->emptyBalances(),
            ];
        }

        if (
            $gstin === ''
            || $email === ''
            || ! preg_match('/^(0[1-9]|1[0-2])(\d{4})$/D', $periodCode, $matches)
            || ! checkdate((int) $matches[1], 1, (int) $matches[2])
        ) {
            return [
                'ok' => false,
                'status_code' => 422,
                'error' => 'Ledger balance fetch requires a GSTIN, valid return period, and email.',
                'cash' => $this->emptyResponse(),
                'itc' => $this->emptyResponse(),
                'balances' => $this->emptyBalances(),
            ];
        }

        $month = (int) $matches[1];
        $year = (int) $matches[2];
        $periodStart = sprintf('01-%02d-%04d', $month, $year);
        $periodEnd = sprintf('%02d-%02d-%04d', cal_days_in_month(CAL_GREGORIAN, $month, $year), $month, $year);
        $query = ['gstin' => $gstin, 'frdt' => $periodStart, 'todt' => $periodEnd, 'email' => $email];
        $cashQuery = $query;
        $financialYearStart = sprintf('01-04-%04d', $month >= 4 ? $year : $year - 1);
        $effectiveCashStart = $this->laterDate($financialYearStart, trim((string) ($registrationDate ?? '')) ?: null);
        $cashQuery['frdt'] = $effectiveCashStart ?? $financialYearStart;

        $headers = [
            'Accept' => 'application/json',
            'gst_username' => (string) ($authHeaders['gst_username'] ?? ''),
            'state_cd' => (string) ($authHeaders['state_cd'] ?? ''),
            'ip_address' => (string) ($authHeaders['ip_address'] ?? ''),
            'txn' => (string) ($authHeaders['txn'] ?? ''),
            'client_id' => (string) ($authHeaders['client_id'] ?? $this->config->clientId),
            'client_secret' => (string) ($authHeaders['client_secret'] ?? $this->config->clientSecret),
        ];
        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $name) {
            if (trim((string) $headers[$name]) === '') {
                return [
                    'ok' => false,
                    'status_code' => 422,
                    'error' => 'GST authentication request context is incomplete.',
                    'error_code' => 'GST_AUTH_CONTEXT_INCOMPLETE',
                    'cash' => $this->emptyResponse(),
                    'itc' => $this->emptyResponse(),
                    'balances' => $this->emptyBalances(),
                ];
            }
        }

        $baseUrl = rtrim($this->config->productionBaseUrl, '/');
        $cash = $effectiveCashStart !== null && $this->dateToTimestamp($effectiveCashStart) > $this->dateToTimestamp($periodEnd)
            ? $this->invalidDateRangeResponse($cashQuery['frdt'], $periodEnd)
            : $this->requestLedgerEndpoint($baseUrl . '/ledgers/cashdtl', $cashQuery, $headers, 'Cash', 'cl_bal');
        $itc = $this->requestLedgerEndpoint($baseUrl . '/ledgers/itc', $query, $headers, 'ITC', 'itcLdgDtls');
        $ok = $cash['success'] && $itc['success'];
        $errors = [];
        if (! $cash['success']) {
            $errors[] = 'Cash ledger: ' . $cash['error'];
        }
        if (! $itc['success']) {
            $errors[] = 'ITC ledger: ' . $itc['error'];
        }

        return [
            'ok' => $ok,
            'status_code' => max($cash['http_status'], $itc['http_status']),
            'error' => implode(' ', $errors),
            'cash' => $cash,
            'itc' => $itc,
            'balances' => $this->parseBalances(
                is_array($cash['data']) ? $cash['data'] : [],
                is_array($itc['data']) ? $itc['data'] : []
            ),
            'date_range' => [
                'cash' => ['from' => $cashQuery['frdt'], 'to' => $periodEnd],
                'itc' => ['from' => $periodStart, 'to' => $periodEnd],
                'registration_date' => trim((string) ($registrationDate ?? '')) ?: null,
            ],
            'raw' => trim((string) ($cash['raw'] ?? '') . "\n" . (string) ($itc['raw'] ?? '')),
        ];
    }

    public function parseBalances(array $cash, array $itc): array
    {
        $combinedCash = $cash;
        $combinedItc = $itc;
        if (is_array($cash['data'] ?? null) && is_array($cash['data']['cash_bal'] ?? null)) {
            $combinedCash = $cash['data']['cash_bal'];
            $combinedItc = is_array($cash['data']['itc_bal'] ?? null) ? $cash['data']['itc_bal'] : [];
        } elseif (is_array($itc['data'] ?? null) && is_array($itc['data']['itc_bal'] ?? null)) {
            $combinedCash = is_array($itc['data']['cash_bal'] ?? null) ? $itc['data']['cash_bal'] : [];
            $combinedItc = $itc['data']['itc_bal'];
        }

        if (isset($combinedCash['igst_tot_bal']) || isset($combinedCash['cgst_tot_bal']) || isset($combinedCash['sgst_tot_bal']) || isset($combinedCash['cess_tot_bal'])
            || isset($combinedItc['igst_bal']) || isset($combinedItc['cgst_bal']) || isset($combinedItc['sgst_bal']) || isset($combinedItc['cess_bal'])) {
            return [
                'cash' => [
                    'igst' => $this->numericValue($combinedCash['igst_tot_bal'] ?? null),
                    'cgst' => $this->numericValue($combinedCash['cgst_tot_bal'] ?? null),
                    'sgst' => $this->numericValue($combinedCash['sgst_tot_bal'] ?? null),
                    'cess' => $this->numericValue($combinedCash['cess_tot_bal'] ?? null),
                ],
                'itc' => [
                    'igst' => $this->numericValue($combinedItc['igst_bal'] ?? null),
                    'cgst' => $this->numericValue($combinedItc['cgst_bal'] ?? null),
                    'sgst' => $this->numericValue($combinedItc['sgst_bal'] ?? null),
                    'cess' => $this->numericValue($combinedItc['cess_bal'] ?? null),
                ],
            ];
        }

        $cash = $this->unwrapResponseData($cash, 'cl_bal');
        $itc = $this->unwrapResponseData($itc, 'itcLdgDtls');
        $cashClosing = is_array($cash['cl_bal'] ?? null) ? $cash['cl_bal'] : [];
        $itcDetails = is_array($itc['itcLdgDtls'] ?? null) ? $itc['itcLdgDtls'] : [];
        $itcClosing = is_array($itcDetails['cl_bal'] ?? null) ? $itcDetails['cl_bal'] : [];

        $cashKeyMap = [
            'igst' => 'igstbal',
            'cgst' => 'cgstbal',
            'sgst' => 'sgstbal',
            'cess' => 'cessbal',
        ];
        $itcKeyMap = [
            'igst' => 'igstTaxBal',
            'cgst' => 'cgstTaxBal',
            'sgst' => 'sgstTaxBal',
            'cess' => 'cessTaxBal',
        ];
        $cashBalances = [];
        $itcBalances = [];

        foreach ($cashKeyMap as $head => $key) {
            $cashBucket = is_array($cashClosing[$key] ?? null) ? $cashClosing[$key] : [];
            $cashBalances[$head] = $this->numericValue($cashBucket['tot'] ?? null);
            $itcBalances[$head] = $this->numericValue($itcClosing[$itcKeyMap[$head]] ?? null);
        }

        return [
            'cash' => $cashBalances,
            'itc' => $itcBalances,
        ];
    }

    public function resolveRegistrationDate(string $gstin): array
    {
        $service = new GstPublicSearchService();
        if (! $service->hasCredentials()) {
            return ['ok' => false, 'error' => 'GST public search API credentials are missing.'];
        }

        $result = $service->searchByGstin($gstin);
        if (! ($result['ok'] ?? false)) {
            return ['ok' => false, 'error' => (string) ($result['error'] ?? 'Unable to fetch the GST taxpayer profile.')];
        }

        $payload = is_array($result['data'] ?? null) ? $result['data'] : [];
        $registrationDate = $this->findFirstStringByKeys($payload, [
            'rgdt',
            'registration_date',
            'date_of_registration',
            'registrationDate',
        ]);

        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d'] as $format) {
            $parsed = \DateTimeImmutable::createFromFormat('!' . $format, $registrationDate);
            if ($parsed !== false && $parsed->format($format) === $registrationDate) {
                return ['ok' => true, 'date' => $parsed->format('d-m-Y')];
            }
        }

        return ['ok' => false, 'error' => 'GST taxpayer profile did not return a valid registration date.'];
    }

    public function parsePaymentBalances(array $cash, array $itc): array
    {
        $cash = $this->unwrapResponseData($cash, 'cl_bal');
        $itc = $this->unwrapResponseData($itc, 'itcLdgDtls');
        $cashKeyMap = [
            'igst' => 'igstbal',
            'cgst' => 'cgstbal',
            'sgst' => 'sgstbal',
            'cess' => 'cessbal',
        ];
        $itcKeyMap = [
            'igst' => 'igstTaxBal',
            'cgst' => 'cgstTaxBal',
            'sgst' => 'sgstTaxBal',
            'cess' => 'cessTaxBal',
        ];
        $cashOpening = $this->parseCashHeadBalances(
            is_array($cash['op_bal'] ?? null) ? $cash['op_bal'] : [],
            $cashKeyMap
        );
        $cashClosingSource = is_array($cash['cl_bal'] ?? null) ? $cash['cl_bal'] : [];
        $cashClosing = $this->parseCashHeadBalances($cashClosingSource, $cashKeyMap);
        $itcDetails = is_array($itc['itcLdgDtls'] ?? null) ? $itc['itcLdgDtls'] : [];
        $itcOpeningSource = is_array($itcDetails['op_bal'] ?? null) ? $itcDetails['op_bal'] : [];
        $itcClosingSource = is_array($itcDetails['cl_bal'] ?? null) ? $itcDetails['cl_bal'] : [];
        $itcOpening = [];
        $itcClosing = [];
        $missing = [];

        foreach ($cashKeyMap as $head => $key) {
            $bucket = is_array($cashClosingSource[$key] ?? null) ? $cashClosingSource[$key] : [];
            foreach (['tx', 'intr', 'fee'] as $amountKey) {
                if (! $this->isFiniteNumeric($bucket[$amountKey] ?? null)) {
                    $missing[] = 'cash.cl_bal.' . $key . '.' . $amountKey;
                }
            }
        }

        foreach ($itcKeyMap as $head => $key) {
            $itcOpening[$head] = $this->numericValue($itcOpeningSource[$key] ?? null);
            $itcClosing[$head] = $this->numericValue($itcClosingSource[$key] ?? null);
            if ($itcOpening[$head] === null) {
                $missing[] = 'itc.itcLdgDtls.op_bal.' . $key;
            }
        }

        return [
            'cash_opening' => $cashOpening,
            'cash_closing' => $cashClosing,
            'itc_opening' => $itcOpening,
            'itc_closing' => $itcClosing,
            'cash_closing_total' => $this->numericValue($cashClosingSource['tot_rng_bal'] ?? null)
                ?? array_sum(array_column($cashClosing, 'total')),
            'missing' => $missing,
        ];
    }

    public function persistSuccessfulBalances(
        int $userId,
        int $partyId,
        string $gstin,
        string $periodCode,
        array $ledgerResult,
        string $clientId = ''
    ): array {
        if ($userId <= 0 || $partyId <= 0 || trim($gstin) === '') {
            return ['ok' => false, 'saved' => [], 'error' => 'Ledger ownership context is incomplete.'];
        }

        $gstin = strtoupper(trim($gstin));
        $balances = is_array($ledgerResult['balances'] ?? null) ? $ledgerResult['balances'] : [];
        $dateRange = is_array($ledgerResult['date_range'] ?? null) ? $ledgerResult['date_range'] : [];
        $saved = [];
        $db = db_connect();
        $model = new GstLedgerBalanceModel();

        try {
            $db->transStart();
            foreach ([
                'cash' => $ledgerResult['cash'] ?? [],
                'itc' => $ledgerResult['itc'] ?? [],
            ] as $ledgerType => $response) {
                if (! $this->isSuccessfulLedgerResponse($response)) {
                    continue;
                }

                $ledgerBalances = is_array($balances[$ledgerType] ?? null) ? $balances[$ledgerType] : [];
                if (! $this->hasCompleteBalances($ledgerBalances)) {
                    continue;
                }

                $range = is_array($dateRange[$ledgerType] ?? null) ? $dateRange[$ledgerType] : [];
                $fromDate = $this->storageDate((string) ($range['from'] ?? ''));
                $toDate = $this->storageDate((string) ($range['to'] ?? ''));
                if ($fromDate === null || $toDate === null) {
                    continue;
                }

                $where = [
                    'user_id' => $userId,
                    'party_id' => $partyId,
                    'gstin' => $gstin,
                    'ledger_type' => $ledgerType,
                    'period_code' => trim($periodCode),
                    'from_date' => $fromDate,
                    'to_date' => $toDate,
                ];
                $now = date('Y-m-d H:i:s');
                $row = $where + [
                    'client_id' => trim($clientId),
                    'registration_date' => $this->storageDate((string) ($dateRange['registration_date'] ?? '')),
                    'igst_balance' => (float) $ledgerBalances['igst'],
                    'cgst_balance' => (float) $ledgerBalances['cgst'],
                    'sgst_balance' => (float) $ledgerBalances['sgst'],
                    'cess_balance' => (float) $ledgerBalances['cess'],
                    'provider_http_status' => (int) ($response['http_status'] ?? 200),
                    'provider_status' => 'success',
                    'response_payload' => json_encode($response['data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'fetched_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $existing = $model->where($where)->first();
                if ($existing !== null) {
                    $model->update((int) $existing['id'], array_diff_key($row, $where, ['created_at' => true]));
                } else {
                    $model->insert($row);
                }
                $saved[] = $ledgerType;
            }
            $db->transComplete();
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Ledger balance transaction failed.');
            }
        } catch (Throwable $exception) {
            if ($db->transStatus() !== false) {
                $db->transRollback();
            }
            log_message('error', 'Unable to persist GST ledger balances: {message}', ['message' => $exception->getMessage()]);

            return ['ok' => false, 'saved' => [], 'error' => 'Unable to save GST ledger balances.'];
        }

        return ['ok' => true, 'saved' => $saved, 'error' => ''];
    }

    public function loadSavedBalances(
        int $userId,
        int $partyId,
        string $gstin,
        string $periodCode,
        int $freshnessSeconds = 86400,
        string $clientId = ''
    ): array {
        if ($userId <= 0 || $partyId <= 0 || trim($gstin) === '' || trim($periodCode) === '') {
            return $this->emptySavedBalances();
        }

        $query = (new GstLedgerBalanceModel())
            ->where('user_id', $userId)
            ->where('party_id', $partyId)
            ->where('gstin', strtoupper(trim($gstin)))
            ->where('period_code', trim($periodCode))
            ->where('provider_status', 'success');
        if (trim($clientId) !== '') {
            $query->groupStart()
                ->where('client_id', trim($clientId))
                ->orWhere('client_id', '')
                ->groupEnd();
        }
        $rows = $query->orderBy('fetched_at', 'DESC')->findAll();

        $byType = [];
        foreach ($rows as $row) {
            $type = (string) ($row['ledger_type'] ?? '');
            if (in_array($type, ['cash', 'itc'], true) && ! isset($byType[$type])) {
                $byType[$type] = $row;
            }
        }

        $data = [];
        $balances = [];
        $apiStatus = ['cash' => false, 'itc' => false];
        $dateRange = [];
        $fetchedAt = [];
        foreach (['cash', 'itc'] as $type) {
            $row = $byType[$type] ?? null;
            if (! is_array($row)) {
                continue;
            }
            $payload = json_decode((string) ($row['response_payload'] ?? ''), true);
            $payload = is_array($payload) ? $payload : [];
            $data[$type] = [
                'success' => true,
                'http_status' => (int) ($row['provider_http_status'] ?? 200),
                'status_cd' => '1',
                'provider_error_code' => '',
                'provider_error_message' => '',
                'data' => $payload,
                'raw' => '',
                'error' => '',
                'from_saved' => true,
            ];
            $balances[$type] = [
                'igst' => (float) $row['igst_balance'],
                'cgst' => (float) $row['cgst_balance'],
                'sgst' => (float) $row['sgst_balance'],
                'cess' => (float) $row['cess_balance'],
            ];
            $apiStatus[$type] = true;
            $dateRange[$type] = [
                'from' => $this->displayDate((string) $row['from_date']),
                'to' => $this->displayDate((string) $row['to_date']),
            ];
            $fetchedAt[$type] = (string) $row['fetched_at'];
        }

        $complete = $apiStatus['cash'] && $apiStatus['itc'];
        $fresh = $fetchedAt !== [];
        foreach ($fetchedAt as $timestamp) {
            $fetchedTimestamp = strtotime($timestamp);
            if ($fetchedTimestamp === false || $fetchedTimestamp < time() - $freshnessSeconds) {
                $fresh = false;
            }
        }

        return [
            'period_code' => trim($periodCode),
            'found' => $apiStatus['cash'] || $apiStatus['itc'],
            'ok' => $complete,
            'fresh' => $fresh,
            'cash_ok' => $apiStatus['cash'],
            'itc_ok' => $apiStatus['itc'],
            'balances' => $balances,
            'data' => $data,
            'api_status' => $apiStatus,
            'date_range' => $dateRange,
            'fetched_at' => $fetchedAt,
            'raw' => '',
            'error' => '',
        ];
    }

    private function parseCashHeadBalances(array $source, array $keyMap): array
    {
        $balances = [];
        foreach ($keyMap as $head => $key) {
            $bucket = is_array($source[$key] ?? null) ? $source[$key] : [];
            $tax = $this->numericValue($bucket['tx'] ?? null);
            $interest = $this->numericValue($bucket['intr'] ?? null);
            $lateFee = $this->numericValue($bucket['fee'] ?? null);
            $other = $this->numericValue($bucket['oth'] ?? null);
            $penalty = $this->numericValue($bucket['pen'] ?? null);
            $balances[$head] = [
                'tax' => $tax,
                'interest' => $interest,
                'late_fee' => $lateFee,
                'other' => $other,
                'penalty' => $penalty,
                'total' => $this->numericValue($bucket['tot'] ?? null)
                    ?? (float) ($tax ?? 0) + (float) ($interest ?? 0) + (float) ($lateFee ?? 0)
                        + (float) ($other ?? 0) + (float) ($penalty ?? 0),
            ];
        }

        return $balances;
    }

    private function isFiniteNumeric($value): bool
    {
        return is_numeric($value) && is_finite((float) $value);
    }

    private function requestCombinedLedger(
        string $endpoint,
        array $query,
        array $headers
    ): array {
        try {
            $response = Services::curlrequest()->request('GET', $endpoint . '?' . http_build_query($query), [
                'headers' => $headers,
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
            ]);
            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();
            $decoded = json_decode($raw, true);
            if (! is_array($decoded)) {
                $decoded = [];
            }

            $statusCd = (string) ($decoded['status_cd'] ?? '');
            $providerError = is_array($decoded['error'] ?? null) ? $decoded['error'] : [];
            $providerErrorCode = trim((string) ($providerError['errorCode'] ?? $providerError['error_cd'] ?? $providerError['error_code'] ?? $decoded['error_code'] ?? ''));
            $providerErrorMessage = trim((string) ($providerError['errorMessage'] ?? $providerError['message'] ?? $decoded['status_desc'] ?? ''));
            $data = is_array($decoded['data'] ?? null) ? $decoded['data'] : [];
            $cashSource = is_array($data['cash_bal'] ?? null) ? $data['cash_bal'] : [];
            $itcSource = is_array($data['itc_bal'] ?? null) ? $data['itc_bal'] : [];

            $legacyCash = is_array($decoded['cl_bal'] ?? null)
                ? $decoded['cl_bal']
                : (is_array($decoded['data']['cl_bal'] ?? null) ? $decoded['data']['cl_bal'] : []);
            $legacyItc = is_array($decoded['itcLdgDtls']['cl_bal'] ?? null)
                ? $decoded['itcLdgDtls']['cl_bal']
                : (is_array($decoded['data']['itcLdgDtls']['cl_bal'] ?? null) ? $decoded['data']['itcLdgDtls']['cl_bal'] : []);

            if ($cashSource === [] && $itcSource === [] && ($legacyCash !== [] || $legacyItc !== [])) {
                $periodCode = (string) ($query['retperiod'] ?? '');
                $month = (int) substr($periodCode, 0, 2);
                $year = (int) substr($periodCode, 2, 4);
                $periodStart = sprintf('01-%02d-%04d', $month, $year);
                $periodEnd = sprintf('%02d-%02d-%04d', cal_days_in_month(CAL_GREGORIAN, $month, $year), $month, $year);
                $baseUrl = substr($endpoint, 0, strrpos($endpoint, '/') ?: strlen($endpoint));

                if ($legacyCash !== []) {
                    $itcLegacy = $this->requestLedgerEndpoint($baseUrl . '/ledgers/itc', [
                        'gstin' => (string) ($query['gstin'] ?? ''),
                        'frdt' => $periodStart,
                        'todt' => $periodEnd,
                        'email' => (string) ($query['email'] ?? ''),
                    ], $headers, 'ITC', 'itcLdgDtls');
                    $legacyItc = is_array($itcLegacy['data']['itcLdgDtls']['cl_bal'] ?? null)
                        ? $itcLegacy['data']['itcLdgDtls']['cl_bal']
                        : [];
                    $cashSource = [
                        'igst_tot_bal' => $legacyCash['igstbal']['tot'] ?? null,
                        'cgst_tot_bal' => $legacyCash['cgstbal']['tot'] ?? null,
                        'sgst_tot_bal' => $legacyCash['sgstbal']['tot'] ?? null,
                        'cess_tot_bal' => $legacyCash['cessbal']['tot'] ?? null,
                    ];
                } elseif ($legacyItc !== []) {
                    $cashLegacy = $this->requestLedgerEndpoint($baseUrl . '/ledgers/cashdtl', [
                        'gstin' => (string) ($query['gstin'] ?? ''),
                        'frdt' => $periodStart,
                        'todt' => $periodEnd,
                        'email' => (string) ($query['email'] ?? ''),
                    ], $headers, 'Cash', 'cl_bal');
                    $legacyCash = is_array($cashLegacy['data']['cl_bal'] ?? null)
                        ? $cashLegacy['data']['cl_bal']
                        : [];
                    $itcSource = [
                        'igst_bal' => $legacyItc['igstTaxBal'] ?? null,
                        'cgst_bal' => $legacyItc['cgstTaxBal'] ?? null,
                        'sgst_bal' => $legacyItc['sgstTaxBal'] ?? null,
                        'cess_bal' => $legacyItc['cessTaxBal'] ?? null,
                    ];
                }

                if ($cashSource === [] && $legacyCash !== []) {
                    $cashSource = [
                        'igst_tot_bal' => $legacyCash['igstbal']['tot'] ?? null,
                        'cgst_tot_bal' => $legacyCash['cgstbal']['tot'] ?? null,
                        'sgst_tot_bal' => $legacyCash['sgstbal']['tot'] ?? null,
                        'cess_tot_bal' => $legacyCash['cessbal']['tot'] ?? null,
                    ];
                }
            }

            $emptyConfirmed = $statusCd === '0' && $providerErrorCode === 'LG9097';
            $success = $statusCode >= 200
                && $statusCode < 300
                && (($statusCd === '1') || $emptyConfirmed)
                && ($emptyConfirmed || ($cashSource !== [] && $itcSource !== []));

            if ($emptyConfirmed) {
                $cashSource = [
                    'igst_tot_bal' => 0,
                    'cgst_tot_bal' => 0,
                    'sgst_tot_bal' => 0,
                    'cess_tot_bal' => 0,
                ];
                $itcSource = [
                    'igst_bal' => 0,
                    'cgst_bal' => 0,
                    'sgst_bal' => 0,
                    'cess_bal' => 0,
                ];
            }

            $cashData = [
                'status_cd' => $success ? '1' : $statusCd,
                'cl_bal' => [
                    'igstbal' => ['tot' => $cashSource['igst_tot_bal'] ?? null],
                    'cgstbal' => ['tot' => $cashSource['cgst_tot_bal'] ?? null],
                    'sgstbal' => ['tot' => $cashSource['sgst_tot_bal'] ?? null],
                    'cessbal' => ['tot' => $cashSource['cess_tot_bal'] ?? null],
                ],
            ];
            $itcData = [
                'status_cd' => $success ? '1' : $statusCd,
                'itcLdgDtls' => [
                    'cl_bal' => [
                        'igstTaxBal' => $itcSource['igst_bal'] ?? null,
                        'cgstTaxBal' => $itcSource['cgst_bal'] ?? null,
                        'sgstTaxBal' => $itcSource['sgst_bal'] ?? null,
                        'cessTaxBal' => $itcSource['cess_bal'] ?? null,
                    ],
                ],
            ];

            $errorMessage = $providerErrorMessage !== ''
                ? $providerErrorMessage
                : 'Combined ledger request failed (HTTP ' . $statusCode . ').';

            $baseResponse = [
                'http_status' => $statusCode,
                'status_cd' => $statusCd,
                'provider_error_code' => $providerErrorCode,
                'provider_error_message' => $providerErrorMessage,
                'raw' => $raw,
            ];

            if (! $success) {
                $cashResponse = $baseResponse + ['success' => false, 'data' => null, 'error' => 'Cash ledger: ' . $errorMessage];
                $itcResponse = $baseResponse + ['success' => false, 'data' => null, 'error' => 'ITC ledger: ' . $errorMessage];
                return $baseResponse + ['cash' => $cashResponse, 'itc' => $itcResponse];
            }

            $cashResponse = $baseResponse + ['success' => true, 'data' => $cashData, 'error' => '', 'empty_confirmed' => $emptyConfirmed];
            $itcResponse = $baseResponse + ['success' => true, 'data' => $itcData, 'error' => '', 'empty_confirmed' => $emptyConfirmed];
            return $baseResponse + ['cash' => $cashResponse, 'itc' => $itcResponse];
        } catch (Throwable $exception) {
            $error = 'Combined ledger request failed: ' . $exception->getMessage();
            $failure = ['success' => false, 'http_status' => 502, 'status_cd' => '', 'provider_error_code' => 'CONNECTION_FAILURE', 'provider_error_message' => '', 'data' => null, 'raw' => '', 'error' => $error];
            return ['http_status' => 502, 'provider_error_code' => 'CONNECTION_FAILURE', 'cash' => $failure, 'itc' => $failure, 'raw' => ''];
        }
    }

    private function requestLedgerEndpoint(
        string $endpoint,
        array $query,
        array $headers,
        string $label,
        string $expectedKey
    ): array
    {
        try {
            $response = Services::curlrequest()->request('GET', $endpoint . '?' . http_build_query($query), [
                'headers' => $headers,
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
            ]);
            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();
            $decoded = json_decode($raw, true);
            $statusCd = is_array($decoded) ? (string) ($decoded['status_cd'] ?? '') : '';
            $hasExpectedData = is_array($decoded)
                && (
                    array_key_exists($expectedKey, $decoded)
                    || (is_array($decoded['data'] ?? null) && array_key_exists($expectedKey, $decoded['data']))
                );
            $success = $statusCode >= 200
                && $statusCode < 300
                && ($statusCd === '1' || ($statusCd === '' && $hasExpectedData))
                && $hasExpectedData
                && is_array($decoded);

            if (! $success) {
                $providerError = is_array($decoded['error'] ?? null) ? $decoded['error'] : [];
                $errorCode = trim((string) (
                    $providerError['errorCode']
                    ?? $providerError['error_cd']
                    ?? $providerError['error_code']
                    ?? ''
                ));
                $errorMessage = trim((string) (
                    $providerError['errorMessage']
                    ?? $providerError['message']
                    ?? $decoded['status_desc']
                    ?? ''
                ));
                $error = $label . ' ledger request failed (HTTP ' . $statusCode
                    . ', status_cd ' . ($statusCd !== '' ? $statusCd : 'missing') . ')';
                if ($errorCode !== '') {
                    $error .= ' [' . $errorCode . ']';
                }
                if ($errorMessage !== '') {
                    $error .= ': ' . $errorMessage;
                } else {
                    $error .= '.';
                }

                if ($errorCode === 'LG9097') {
                    return [
                        'success' => true,
                        'http_status' => $statusCode,
                        'status_cd' => '1',
                        'provider_error_code' => 'LG9097',
                        'provider_error_message' => $errorMessage,
                        'empty_confirmed' => true,
                        'data' => $this->emptyLedgerData($expectedKey),
                        'raw' => $raw,
                        'error' => '',
                    ];
                }

                return [
                    'success' => false,
                    'http_status' => $statusCode,
                    'status_cd' => $statusCd,
                    'provider_error_code' => $errorCode,
                    'provider_error_message' => $errorMessage,
                    'data' => null,
                    'raw' => '',
                    'error' => $error,
                ];
            }

            return [
                'success' => true,
                'http_status' => $statusCode,
                'status_cd' => $statusCd,
                'provider_error_code' => '',
                'provider_error_message' => '',
                'data' => $decoded,
                'raw' => $raw,
                'error' => '',
            ];
        } catch (Throwable) {
            return [
                'success' => false,
                'http_status' => 0,
                'status_cd' => '',
                'provider_error_code' => '',
                'provider_error_message' => '',
                'data' => null,
                'raw' => '',
                'error' => $label . ' ledger request failed.',
            ];
        }
    }

    private function numericValue($value): ?float
    {
        return $this->isFiniteNumeric($value) ? (float) $value : null;
    }

    private function emptyLedgerData(string $expectedKey): array
    {
        $cashHead = static fn (): array => [
            'tx' => 0,
            'intr' => 0,
            'fee' => 0,
            'oth' => 0,
            'pen' => 0,
            'tot' => 0,
        ];

        if ($expectedKey === 'itcLdgDtls') {
            return [
                'status_cd' => '1',
                'itcLdgDtls' => [
                    'op_bal' => [
                        'igstTaxBal' => 0,
                        'cgstTaxBal' => 0,
                        'sgstTaxBal' => 0,
                        'cessTaxBal' => 0,
                    ],
                    'cl_bal' => [
                        'igstTaxBal' => 0,
                        'cgstTaxBal' => 0,
                        'sgstTaxBal' => 0,
                        'cessTaxBal' => 0,
                    ],
                ],
            ];
        }

        return [
            'status_cd' => '1',
            'op_bal' => [
                'igstbal' => $cashHead(),
                'cgstbal' => $cashHead(),
                'sgstbal' => $cashHead(),
                'cessbal' => $cashHead(),
            ],
            'cl_bal' => [
                'igstbal' => $cashHead(),
                'cgstbal' => $cashHead(),
                'sgstbal' => $cashHead(),
                'cessbal' => $cashHead(),
                'tot_rng_bal' => 0,
            ],
        ];
    }

    private function findFirstStringByKeys(array $payload, array $keys): string
    {
        $normalizedKeys = array_map('strtolower', $keys);
        foreach ($payload as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), $normalizedKeys, true) && is_scalar($value)) {
                $candidate = trim((string) $value);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
            if (is_array($value)) {
                $candidate = $this->findFirstStringByKeys($value, $keys);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
        }

        return '';
    }

    private function laterDate(string $firstDate, ?string $secondDate): ?string
    {
        $firstTimestamp = $this->dateToTimestamp($firstDate);
        $secondTimestamp = $this->dateToTimestamp($secondDate);

        if ($firstTimestamp === null) {
            return $this->formatDate($secondDate);
        }

        if ($secondTimestamp === null) {
            return $firstDate;
        }

        return $secondTimestamp > $firstTimestamp ? $this->formatDate($secondDate) : $firstDate;
    }

    private function dateToTimestamp(?string $date): ?int
    {
        $date = trim((string) $date);
        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d'] as $format) {
            $parsed = \DateTimeImmutable::createFromFormat('!' . $format, $date);
            if ($parsed !== false && $parsed->format($format) === $date) {
                return $parsed->getTimestamp();
            }
        }

        return null;
    }

    private function formatDate(?string $date): ?string
    {
        $timestamp = $this->dateToTimestamp($date);

        return $timestamp === null ? null : date('d-m-Y', $timestamp);
    }

    private function invalidDateRangeResponse(string $from, string $to): array
    {
        return [
            'success' => false,
            'http_status' => 422,
            'status_cd' => '',
            'provider_error_code' => 'LEDGER_DATE_RANGE_INVALID',
            'provider_error_message' => '',
            'data' => null,
            'raw' => '',
            'error' => 'Cash ledger request was not made: the valid range starts on ' . $from . ' but the selected period ends on ' . $to . '.',
        ];
    }

    private function cashRegistrationDateResponse(string $error): array
    {
        return [
            'success' => false,
            'http_status' => 422,
            'status_cd' => '',
            'provider_error_code' => 'REGISTRATION_DATE_UNAVAILABLE',
            'provider_error_message' => $error,
            'data' => null,
            'raw' => '',
            'error' => 'Cash ledger request was not made: ' . $error,
        ];
    }

    private function emptyResponse(): array
    {
        return [
            'success' => false,
            'http_status' => 0,
            'status_cd' => '',
            'provider_error_code' => '',
            'provider_error_message' => '',
            'data' => null,
            'raw' => '',
            'error' => 'Ledger request was not made.',
        ];
    }

    private function unwrapResponseData(array $response, string $expectedKey): array
    {
        $current = $response;
        for ($depth = 0; $depth < 4; $depth++) {
            if (array_key_exists($expectedKey, $current)) {
                return $current;
            }
            $data = $current['data'] ?? null;
            if (! is_array($data)) {
                break;
            }
            $current = $data;
        }

        return $response;
    }

    private function isSuccessfulLedgerResponse($response): bool
    {
        return is_array($response)
            && ($response['success'] ?? false) === true
            && is_array($response['data'] ?? null)
            && $response['data'] !== [];
    }

    private function hasCompleteBalances(array $balances): bool
    {
        foreach (['igst', 'cgst', 'sgst', 'cess'] as $head) {
            if (! is_numeric($balances[$head] ?? null) || ! is_finite((float) $balances[$head])) {
                return false;
            }
        }

        return true;
    }

    private function storageDate(string $date): ?string
    {
        $timestamp = $this->dateToTimestamp($date);

        return $timestamp === null ? null : date('Y-m-d', $timestamp);
    }

    private function displayDate(string $date): string
    {
        $timestamp = $this->dateToTimestamp($date);

        return $timestamp === null ? $date : date('d-m-Y', $timestamp);
    }

    private function emptySavedBalances(): array
    {
        return [
            'period_code' => '',
            'found' => false,
            'ok' => false,
            'fresh' => false,
            'cash_ok' => false,
            'itc_ok' => false,
            'balances' => [],
            'data' => [],
            'api_status' => ['cash' => false, 'itc' => false],
            'date_range' => [],
            'fetched_at' => [],
            'raw' => '',
            'error' => '',
        ];
    }

    private function emptyBalances(): array
    {
        return [
            'cash' => ['igst' => null, 'cgst' => null, 'sgst' => null, 'cess' => null],
            'itc' => ['igst' => null, 'cgst' => null, 'sgst' => null, 'cess' => null],
        ];
    }
}
