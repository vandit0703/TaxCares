<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class Gstr3bManagedService
{
    private GstApi $config;
    private GstLedgerBalanceService $ledgerBalanceService;

    public function __construct(?GstApi $config = null, ?GstLedgerBalanceService $ledgerBalanceService = null)
    {
        helper('gst_ui');
        $this->config = $config ?? config('GstApi');
        $this->ledgerBalanceService = $ledgerBalanceService ?? new GstLedgerBalanceService($this->config);
    }

    public function fetchReturn(array $ctx): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));

        if ($gstin === '' || $returnPeriod === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'dataset' => $this->emptyDashboardDataset($returnPeriod, $gstin),
                'raw' => '',
                'error' => 'GSTIN and return period are required for GSTR-3B fetch.',
                'error_code' => 'VALIDATION',
            ];
        }

        $autoliab = $this->fetchAutoLiability($ctx);

        /*
         * RETSUM is a WhiteBooks endpoint.  Do not send it through the legacy
         * managed-client path: that path neither appends WhiteBooks' gstin,
         * retperiod and email query parameters nor sends the WhiteBooks auth
         * headers.  fetchReturnSummary() is the existing working WhiteBooks
         * implementation used by the filing workflow.
         */
        $retsum = $this->fetchReturnSummary($ctx);

        $ledger = $this->fetchLedgerBalances($ctx);

        $rawData = $this->mergePayloads(
            is_array($retsum['data'] ?? null) ? $retsum['data'] : [],
            is_array($autoliab['data'] ?? null) ? $autoliab['data'] : []
        );
        $ledgerData = is_array($ledger['data'] ?? null) ? $ledger['data'] : [];
        if (($ledger['cash_ok'] ?? false) || ($ledger['itc_ok'] ?? false)) {
            $rawData['_ledger_balance'] = $ledgerData;
        }

        $dataset = $this->buildDashboardDataset($rawData, $returnPeriod, $gstin, [
            'retsum_ok' => (bool) ($retsum['ok'] ?? false),
            'autoliab_ok' => (bool) ($autoliab['ok'] ?? false),
        ]);
        $dataset = $this->applyLedgerBalancesToDataset($dataset, $ledgerData);
        $dataset = $this->refreshDatasetFromTables($dataset);

        // Key-only diagnostics make a response-shape mismatch visible without
        // writing taxpayer values or the raw WhiteBooks response to the log.
        log_message('info', 'GSTR-3B dashboard payload flow: ret_sum_ok={retsumOk}, autoliab_ok={autoliabOk}, ret_sum_keys={retsumKeys}, merged_keys={mergedKeys}, structured={structured}, has_data={hasData}, section_rows={sectionRows}', [
            'retsumOk' => (bool) ($retsum['ok'] ?? false) ? '1' : '0',
            'autoliabOk' => (bool) ($autoliab['ok'] ?? false) ? '1' : '0',
            'retsumKeys' => json_encode(array_keys(is_array($retsum['data'] ?? null) ? $retsum['data'] : [])),
            'mergedKeys' => json_encode(array_keys($rawData)),
            'structured' => $this->extractStructuredPayload($rawData) !== [] ? '1' : '0',
            'hasData' => (bool) ($dataset['has_data'] ?? false) ? '1' : '0',
            'sectionRows' => $this->datasetSectionRowCount($dataset),
        ]);

        $ok = (bool) ($retsum['ok'] ?? false) || (bool) ($autoliab['ok'] ?? false);
        $primaryError = (string) ($retsum['error'] ?? $autoliab['error'] ?? 'Unable to fetch GSTR-3B from GSTCafe.');
        $primaryCode = (string) ($retsum['error_code'] ?? $autoliab['error_code'] ?? 'FETCH_FAILED');

        return [
            'ok' => $ok,
            'status_code' => (int) max((int) ($retsum['status_code'] ?? 0), (int) ($autoliab['status_code'] ?? 0)),
            'data' => $rawData,
            'dataset' => $dataset,
            'raw' => trim((string) ($retsum['raw'] ?? '') . "\n" . (string) ($autoliab['raw'] ?? '') . "\n" . (string) ($ledger['raw'] ?? '')),
            'error' => $ok ? '' : $primaryError,
            'error_code' => $ok ? '' : $primaryCode,
            'user_message' => $ok ? '' : $this->buildUserFacingError($primaryCode, $primaryError),
        ];
    }

    public function saveReturn(array $ctx, array $rawPayload): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));

        if ($gstin === '' || $returnPeriod === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'GSTIN and return period are required for GSTR-3B save.',
                'error_code' => 'VALIDATION',
            ];
        }

        $payload = $this->buildSavePayload($rawPayload, $gstin, $returnPeriod);
        if ($payload === []) {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'No GSTR-3B data is available to save to GSTCafe for this period.',
                'error_code' => 'NO_DATA',
            ];
        }

        return $this->prepareFiling($ctx, $payload);
    }

    public function buildDatasetFromPayload(array $payload, string $returnPeriod, string $gstin, array $flags = []): array
    {
        $resolvedFlags = [
            'retsum_ok' => (bool) ($flags['retsum_ok'] ?? true),
            'autoliab_ok' => (bool) ($flags['autoliab_ok'] ?? true),
        ];

        $dataset = $this->buildDashboardDataset($payload, $returnPeriod, $gstin, $resolvedFlags);

        return $this->applyLedgerBalancesToDataset(
            $dataset,
            is_array($payload['_ledger_balance'] ?? null) ? $payload['_ledger_balance'] : []
        );
    }

    public function buildSavePayloadFromDataset(array $dataset, string $gstin, string $returnPeriod, array $providerSnapshot = []): array
    {
        $tablesById = [];
        foreach ((array) ($dataset['sections'] ?? []) as $section) {
            foreach ((array) ($section['tables'] ?? []) as $table) {
                $tableId = (string) ($table['id'] ?? '');
                if ($tableId !== '') {
                    $tablesById[$tableId] = is_array($table) ? $table : [];
                }
            }
        }

        if ($tablesById === []) {
            return [];
        }

        $table31Rows = $this->tableRows($tablesById, 'g3b-table-31');
        $table32Rows = $this->tableRows($tablesById, 'g3b-table-32');
        $table4aRows = $this->tableRows($tablesById, 'g3b-table-4a');
        $table4bRows = $this->tableRows($tablesById, 'g3b-table-4b');
        $table4dRows = $this->tableRows($tablesById, 'g3b-table-4d');
        $table5Rows = $this->tableRows($tablesById, 'g3b-table-5');
        $tableInterestRows = $this->tableRows($tablesById, 'g3b-table-interest');
        $itcAvailableRows = $this->buildSaveItcRowsFromTable($table4aRows, [
            'IMPG' => ['Import of goods', 'Import of Goods (IMPG)'],
            'IMPS' => ['Import of services', 'Import of Services (IMPS)'],
            'ISRC' => ['Inward supplies liable to reverse charge', 'Inward supplies reverse charge (ISRC)'],
            'ISD' => ['Input service distributor', 'ISD credit'],
            'OTH' => ['All other ITC', 'Others'],
        ]);
        $itcReversalRows = $this->buildSaveItcRowsFromTable($table4bRows, [
            'RUL' => ['As per rules 42 & 43 of CGST Rules and section 17(5)', 'As per Rules'],
            'OTH' => ['Others'],
        ]);
        $structuredProviderData = $this->extractStructuredPayload($providerSnapshot);

        $payload = [
            'gstin' => $gstin,
            'ret_period' => $returnPeriod,
            'sup_details' => [
                'osup_det' => $this->taxRowByNatureAliases($table31Rows, ['Outward taxable supplies (other than zero rated, nil rated and exempted)', 'Outward taxable supplies']),
                'osup_zero' => $this->taxRowByNatureAliases($table31Rows, ['Outward taxable supplies (zero rated)', 'Zero rated supplies'], ['txval', 'iamt', 'csamt']),
                'osup_nil_exmp' => $this->taxRowByNatureAliases($table31Rows, ['Other outward supplies (nil rated, exempted)', 'Nil/exempt supplies'], ['txval']),
                'isup_rev' => $this->taxRowByNatureAliases($table31Rows, ['Inward supplies liable to reverse charge', 'Reverse charge supplies']),
                'osup_nongst' => $this->taxRowByNatureAliases($table31Rows, ['Non-GST outward supplies'], ['txval']),
            ],
            'inter_sup' => [
                'unreg_details' => $this->interSupRowsByRecipient($table32Rows, 'Unregistered'),
                'comp_details' => $this->interSupRowsByRecipient($table32Rows, 'Composition taxable persons'),
                'uin_details' => $this->interSupRowsByRecipient($table32Rows, 'UIN holders'),
            ],
            'itc_elg' => [
                'itc_avl' => $itcAvailableRows,
                'itc_rev' => $itcReversalRows,
                'itc_net' => $this->calculateItcNetTotals($itcAvailableRows, $itcReversalRows),
                'itc_inelg' => $this->itcRowsForTypes($table4dRows, ['As per section 17(5)' => 'RUL', 'Others' => 'OTH']),
            ],
            'inward_sup' => [
                'isup_details' => $table5Rows === [] ? [] : [
                    $this->inwardSupplyRow($table5Rows, 'From a supplier under composition scheme, exempt and nil rated supply', 'GST'),
                    $this->inwardSupplyRow($table5Rows, 'Non-GST supply', 'NONGST'),
                ],
            ],
            'intr_ltfee' => $tableInterestRows === [] ? [] : [
                'intr_details' => $this->interestRowsToTaxTotals($tableInterestRows, 'interest_amount'),
                'ltfee_details' => $this->interestRowsToTaxTotals($tableInterestRows, 'late_fee_amount'),
            ],
        ];

        $ecoDetails = $this->buildSaveEcoDetailsFromStructured($structuredProviderData['eco_dtls'] ?? []);
        if ($ecoDetails !== []) {
            $payload['eco_dtls'] = $ecoDetails;
        }

        return $payload;
    }

    public function savePreparedPayload(array $ctx, array $payload): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));

        if ($gstin === '' || $returnPeriod === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'GSTIN and return period are required for GSTR-3B save.',
                'error_code' => 'VALIDATION',
            ];
        }

        if ($payload === []) {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'No GSTR-3B data is available to save to GSTCafe for this period.',
                'error_code' => 'NO_DATA',
            ];
        }

        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        if ($email === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSAVE email is missing.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $gstUsername = trim((string) ($ctx['gst_username'] ?? $ctx['username'] ?? ''));
        $stateCode = trim((string) ($ctx['state_cd'] ?? ''));
        $ipAddress = trim((string) ($ctx['ip_address'] ?? ''));
        $txn = trim((string) ($ctx['txn'] ?? ''));
        $clientId = trim((string) ($ctx['client_id'] ?? $this->config->clientId));
        $clientSecret = trim((string) ($ctx['client_secret'] ?? $this->config->clientSecret));
        $missingHeaders = [];
        foreach ([
            'gst_username' => $gstUsername,
            'state_cd' => $stateCode,
            'ip_address' => $ipAddress,
            'txn' => $txn,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
        ] as $name => $value) {
            if ($value === '') {
                $missingHeaders[] = $name;
            }
        }
        if ($missingHeaders !== []) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => ['missing_headers' => $missingHeaders],
                'raw' => '',
                'error' => 'GSTR-3B RETSAVE requires populated headers: ' . implode(', ', $missingHeaders) . '.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        if (preg_match('/^[0-9]{2}[A-Z0-9]{13}$/D', $gstin) !== 1) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSAVE GSTIN must be a 15-character GSTIN.',
                'error_code' => 'INVALID_GSTIN',
            ];
        }
        if (preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/D', $returnPeriod) !== 1) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSAVE return period must use MMYYYY format.',
                'error_code' => 'INVALID_RETURN_PERIOD',
            ];
        }
        if (! hash_equals(substr($gstin, 0, 2), $stateCode)) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSAVE state code does not match the GSTIN prefix.',
                'error_code' => 'GSTIN_STATE_MISMATCH',
            ];
        }
        if (! filter_var($ipAddress, FILTER_VALIDATE_IP)) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSAVE requires a valid IP address.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }
        if (strtoupper(trim((string) ($payload['gstin'] ?? ''))) !== $gstin
            || trim((string) ($payload['ret_period'] ?? '')) !== $returnPeriod) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSAVE payload GSTIN and return period must match the request headers.',
                'error_code' => 'REQUEST_CONTEXT_MISMATCH',
            ];
        }

        $endpoint = trim((string) $this->config->saveGstr3bEndpoint) . '?'
            . http_build_query(['email' => $email]);

        return $this->requestRetSave($endpoint, $ctx, $payload);
    }

    public function prepareFiling(array $ctx, array $payload): array
    {
        $autoLiability = $this->fetchAutoLiability($ctx);
        if (! ($autoLiability['ok'] ?? false)) {
            return $this->flowFailure('AUTOLIAB', $autoLiability);
        }

        [$payload, $missingPayloadFields] = $this->mergeAutoLiabilityIntoSavePayload(
            $payload,
            is_array($autoLiability['data'] ?? null) ? $autoLiability['data'] : [],
            $ctx
        );
        if ($missingPayloadFields !== []) {
            $error = 'AUTOLIAB succeeded, but RETSAVE data is incomplete: ' . implode(', ', $missingPayloadFields);

            return $this->flowFailure('RETSAVE', [
                'error' => $error,
                'error_code' => 'RETSAVE_DATA_MISSING',
                'status_code' => 422,
                'data' => [
                    'missing_fields' => $missingPayloadFields,
                    'autoliab' => $autoLiability['data'] ?? [],
                ],
            ]);
        }

        $saved = $this->savePreparedPayload($ctx, $payload);
        if (! ($saved['ok'] ?? false)) {
            return $this->flowFailure('RETSAVE', $saved);
        }

        $reference = $this->extractFirstValue($saved['data'] ?? [], ['reference', 'reference_id', 'ref_id', 'refid']);
        if ($reference === '') {
            return $this->flowFailure('RETSAVE', [
                'error' => 'GSTR-3B RETSAVE did not return a provider reference.',
                'error_code' => 'MISSING_REFERENCE',
                'status_code' => $saved['status_code'] ?? 502,
            ]);
        }

        $status = $this->checkReturnStatus($ctx, $reference);
        if (! ($status['ok'] ?? false)) {
            return $this->flowFailure('RETSTATUS', $status);
        }

        $initialRetsum = $this->fetchReturnSummary($ctx);
        if (! ($initialRetsum['ok'] ?? false)) {
            return $this->flowFailure('RETSUM', $initialRetsum);
        }

        return [
            'ok' => true,
            'status_code' => 200,
            'data' => [
                'reference' => $reference,
                'autoliability' => $autoLiability['data'] ?? [],
                'retsave_payload' => $payload,
                'first_retsum' => $initialRetsum['data'] ?? [],
                'first_retsum_raw' => $initialRetsum['raw'] ?? '',
                'initial_retsum' => $initialRetsum['data'] ?? [],
                'initial_retsum_raw' => $initialRetsum['raw'] ?? '',
                'offset_payload' => [],
            ],
            'raw' => implode("\n", array_filter([
                $saved['raw'] ?? '', $status['raw'] ?? '', $initialRetsum['raw'] ?? '',
            ])),
        ];
    }

    private function mergeAutoLiabilityIntoSavePayload(array $payload, array $autoLiability, array $ctx): array
    {
        $auto = $autoLiability['r3bautopop']['liabitc']
            ?? $autoLiability['data']['r3bautopop']['liabitc']
            ?? $autoLiability['liabitc']
            ?? [];
        if (! is_array($auto) || $auto === []) {
            return [$payload, ['r3bautopop.liabitc']];
        }

        $payload = is_array($payload) ? $payload : [];
        $payload['gstin'] = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $payload['ret_period'] = trim((string) ($ctx['ret_period'] ?? ''));

        $supDetails = (array) ($auto['sup_details'] ?? []);
        $existingSupDetails = (array) ($payload['sup_details'] ?? []);
        $payload['sup_details'] = [
            'osup_det' => $this->autoSubtotal($supDetails['osup_3_1a'] ?? [], (array) ($existingSupDetails['osup_det'] ?? [])),
            'osup_zero' => $this->autoSubtotal($supDetails['osup_3_1b'] ?? [], (array) ($existingSupDetails['osup_zero'] ?? []), ['txval', 'iamt', 'csamt']),
            'osup_nil_exmp' => $this->autoSubtotal($supDetails['osup_3_1c'] ?? [], (array) ($existingSupDetails['osup_nil_exmp'] ?? []), ['txval']),
            'isup_rev' => $this->autoSubtotal($supDetails['isup_3_1d'] ?? [], (array) ($existingSupDetails['isup_rev'] ?? [])),
            'osup_nongst' => $this->autoSubtotal($supDetails['osup_3_1e'] ?? [], (array) ($existingSupDetails['osup_nongst'] ?? []), ['txval']),
        ];

        $interSup = (array) ($auto['inter_sup'] ?? []);
        $existingInterSup = (array) ($payload['inter_sup'] ?? []);
        $unregistered = $this->autoInterstateRows($interSup['osup_unreg_3_2']['subtotal'] ?? [], (array) ($existingInterSup['unreg_details'] ?? []));
        $composition = $this->autoInterstateRows($interSup['osup_comp_3_2']['subtotal'] ?? [], (array) ($existingInterSup['comp_details'] ?? []));
        $uin = $this->autoInterstateRows($interSup['osup_uin_3_2']['subtotal'] ?? [], (array) ($existingInterSup['uin_details'] ?? []));
        $payload['inter_sup'] = [
            'unreg_details' => $unregistered,
            'comp_details' => $composition,
            'uin_details' => $uin,
        ];

        $itc = (array) ($auto['elgitc'] ?? []);
        $existingItc = (array) ($payload['itc_elg'] ?? []);
        $existingAvailable = $this->indexItcRowsByType((array) ($existingItc['itc_avl'] ?? []));
        $existingReversal = $this->indexItcRowsByType((array) ($existingItc['itc_rev'] ?? []));
        $availableRows = [];
        $availableTypes = [
            'itc4a1' => 'IMPG',
            'itc4a2' => 'IMPS',
            'itc4a3' => 'ISRC',
            'itc4a4' => 'ISD',
            'itc4a5' => 'OTH',
        ];
        foreach ($availableTypes as $key => $type) {
            $existing = $existingAvailable[$type] ?? null;
            if (isset($itc[$key]) && is_array($itc[$key])) {
                $availableRows[] = ['ty' => $type] + $this->mergeAutoTaxTotals($itc[$key], $existing ?? []);
            } elseif ($existing !== null) {
                $availableRows[] = $existing;
            }
        }
        $reversalRows = [];
        $reversalTypes = ['itc4b1' => 'RUL', 'itc4b2' => 'OTH'];
        foreach ($reversalTypes as $key => $type) {
            $existing = $existingReversal[$type] ?? null;
            if (isset($itc[$key]) && is_array($itc[$key])) {
                $reversalRows[] = ['ty' => $type] + $this->mergeAutoTaxTotals($itc[$key], $existing ?? []);
            } elseif ($existing !== null) {
                $reversalRows[] = $existing;
            }
        }
        $payload['itc_elg']['itc_avl'] = $availableRows;
        $payload['itc_elg']['itc_rev'] = $reversalRows;
        if ($availableRows !== [] || $reversalRows !== []) {
            $payload['itc_elg']['itc_net'] = $this->calculateItcNetTotals($availableRows, $reversalRows);
        } else {
            $payload['itc_elg']['itc_net'] = (array) ($existingItc['itc_net'] ?? []);
        }

        $missing = [];
        if (! is_array($payload['inward_sup']['isup_details'] ?? null) || $payload['inward_sup']['isup_details'] === []) {
            $missing[] = 'inward_sup.isup_details';
        }
        if (! is_array($payload['intr_ltfee']['intr_details'] ?? null) || ! is_array($payload['intr_ltfee']['ltfee_details'] ?? null)) {
            $missing[] = 'intr_ltfee';
        }
        $ecoDetails = $this->buildSaveEcoDetails($payload['eco_dtls'] ?? []);
        if ($ecoDetails === []) {
            unset($payload['eco_dtls']);
        } else {
            $payload['eco_dtls'] = $ecoDetails;
        }

        return [$payload, $missing];
    }

    private function autoSubtotal($section, array $fallback = [], array $fields = ['txval', 'iamt', 'camt', 'samt', 'csamt']): array
    {
        $subtotal = is_array($section) ? ($section['subtotal'] ?? $section) : [];
        $totals = $this->mergeAutoTaxTotals(is_array($subtotal) ? $subtotal : [], $fallback);

        return array_intersect_key($totals, array_flip($fields));
    }

    private function mergeAutoTaxTotals(array $source, array $fallback): array
    {
        $fields = [
            'txval' => ['txval'],
            'iamt' => ['iamt', 'igst'],
            'camt' => ['camt', 'cgst'],
            'samt' => ['samt', 'sgst'],
            'csamt' => ['csamt', 'cess'],
        ];
        $merged = [];
        foreach ($fields as $field => $aliases) {
            $value = $this->findFirstNumericValueByKeys($source, $aliases);
            $merged[$field] = $value ?? (float) ($fallback[$field] ?? 0);
        }

        return $merged;
    }

    private function findFirstNumericValueByKeys(array $payload, array $keys): ?float
    {
        $normalizedKeys = array_map('strtolower', $keys);
        foreach ($payload as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), $normalizedKeys, true) && is_numeric($value)) {
                return (float) $value;
            }
            if (is_array($value)) {
                $candidate = $this->findFirstNumericValueByKeys($value, $keys);
                if ($candidate !== null) {
                    return $candidate;
                }
            }
        }

        return null;
    }

    private function indexItcRowsByType(array $rows): array
    {
        $indexed = [];
        foreach ($rows as $row) {
            if (is_array($row) && isset($row['ty'])) {
                $indexed[(string) $row['ty']] = $row;
            }
        }

        return $indexed;
    }

    private function autoTaxTotals(array $source): array
    {
        return [
            'txval' => $this->findFirstNumberByKeys($source, ['txval']),
            'iamt' => $this->findFirstNumberByKeys($source, ['iamt', 'igst']),
            'camt' => $this->findFirstNumberByKeys($source, ['camt', 'cgst']),
            'samt' => $this->findFirstNumberByKeys($source, ['samt', 'sgst']),
            'csamt' => $this->findFirstNumberByKeys($source, ['csamt', 'cess']),
        ];
    }

    private function autoInterstateRows($source, array $fallback = []): array
    {
        if (! is_array($source)) {
            return $fallback;
        }

        if (array_key_exists('txval', $source) || array_key_exists('iamt', $source)) {
            $existing = $fallback[0] ?? [];
            return [[
                'pos' => trim((string) ($source['pos'] ?? $existing['pos'] ?? '')),
                'txval' => $this->findFirstNumericValueByKeys($source, ['txval']) ?? (float) ($existing['txval'] ?? 0),
                'iamt' => $this->findFirstNumericValueByKeys($source, ['iamt', 'igst']) ?? (float) ($existing['iamt'] ?? 0),
            ]];
        }

        $rows = [];
        foreach ($source as $row) {
            if (is_array($row)) {
                $pos = trim((string) ($row['pos'] ?? ''));
                $existing = [];
                foreach ($fallback as $fallbackRow) {
                    if (is_array($fallbackRow) && trim((string) ($fallbackRow['pos'] ?? '')) === $pos) {
                        $existing = $fallbackRow;
                        break;
                    }
                }
                $rows[] = [
                    'pos' => $pos !== '' ? $pos : trim((string) ($existing['pos'] ?? '')),
                    'txval' => $this->findFirstNumericValueByKeys($row, ['txval']) ?? (float) ($existing['txval'] ?? 0),
                    'iamt' => $this->findFirstNumericValueByKeys($row, ['iamt', 'igst']) ?? (float) ($existing['iamt'] ?? 0),
                ];
            }
        }

        return $rows !== [] ? $rows : $fallback;
    }

    public function previewOffsetAllocation(array $ctx, array $initialRetsum, array $autoliability = [], array $retsavePayload = []): array
    {
        $ledgers = $this->fetchLedgerBalances($ctx);
        if (! ($ledgers['cash_ok'] ?? false) || ! ($ledgers['itc_ok'] ?? false)) {
            return $this->flowFailure('RETOFFSET', [
                'error' => (string) ($ledgers['error'] ?? '') ?: 'Payment calculation requires fresh successful WhiteBooks cash and ITC ledger balances.',
                'error_code' => ($ledgers['error_code'] ?? '') === 'LEDGER_BALANCE_UNAVAILABLE'
                    ? 'OFFSET_LEDGER_BALANCE_UNAVAILABLE'
                    : 'OFFSET_LEDGER_FETCH_FAILED',
                'status_code' => (int) ($ledgers['status_code'] ?? 502),
                'data' => [
                    'cash_ok' => (bool) ($ledgers['cash_ok'] ?? false),
                    'itc_ok' => (bool) ($ledgers['itc_ok'] ?? false),
                ],
            ]);
        }

        [$offsetPayload, $calculationSummary] = $this->buildOffsetPayload(
            $initialRetsum,
            $autoliability,
            $retsavePayload,
            is_array($ledgers['data'] ?? null) ? $ledgers['data'] : [],
            $ctx
        );
        if (($calculationSummary['missing_liability_sources'] ?? []) !== []) {
            $missingLiabilitySources = $calculationSummary['missing_liability_sources'];
            return $this->flowFailure('RETOFFSET', [
                'error' => 'RETOFFSET cannot be calculated because actual gross tax liability sources are incomplete: ' . implode(', ', $missingLiabilitySources),
                'error_code' => 'OFFSET_LIABILITY_SOURCE_INCOMPLETE',
                'status_code' => 422,
                'data' => ['missing_fields' => $missingLiabilitySources],
            ]);
        }
        if (($calculationSummary['missing_charge_sources'] ?? []) !== []) {
            $missingChargeSources = $calculationSummary['missing_charge_sources'];
            return $this->flowFailure('RETOFFSET', [
                'error' => 'Payment calculation requires actual interest and late-fee values: ' . implode(', ', $missingChargeSources)
                    . (($calculationSummary['charge_source_error'] ?? '') !== '' ? ' ' . $calculationSummary['charge_source_error'] : ''),
                'error_code' => 'OFFSET_CHARGE_SOURCE_INCOMPLETE',
                'status_code' => 422,
                'data' => ['missing_fields' => $missingChargeSources],
            ]);
        }

        return [
            'ok' => true,
            'status_code' => 200,
            'data' => [
                'offset_calculation' => $calculationSummary,
                'offset_payload' => $offsetPayload,
                'charge_resolution' => $calculationSummary['charge_resolution'] ?? [],
                'cash_ledger' => $ledgers['data']['cash'] ?? [],
                'itc_ledger' => $ledgers['data']['itc'] ?? [],
            ],
            'raw' => $ledgers['raw'] ?? '',
        ];
    }

    public function buildGenerateChallanPayload(array $ctx, array $calculationSummary, array $details): array
    {
        $requiredDetails = [
            'email_id', 'mobile_num', 'tp_name', 'address', 'payment_mod', 'chln_rsn',
        ];
        $missing = [];
        foreach ($requiredDetails as $field) {
            if (trim((string) ($details[$field] ?? '')) === '') {
                $missing[] = $field;
            }
        }
        if (trim((string) ($ctx['gstin'] ?? '')) === '') {
            $missing[] = 'gstin';
        }
        if (trim((string) ($ctx['ip_address'] ?? '')) === '') {
            $missing[] = 'ipAddr';
        }
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));
        if (preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/D', $returnPeriod) !== 1) {
            $missing[] = 'ret_period';
        }
        $paymentMode = strtoupper(trim((string) ($details['payment_mod'] ?? '')));
        if (! in_array($paymentMode, ['OTC', 'NER', 'IMP'], true)) {
            $missing[] = 'payment_mod';
        }
        $subPaymentMode = strtoupper(trim((string) ($details['sub_pay_mod'] ?? '')));
        if ($paymentMode === 'OTC' && ! in_array($subPaymentMode, ['CA', 'CQ', 'DD'], true)) {
            $missing[] = 'sub_pay_mod';
        }
        $bankCode = strtoupper(trim((string) ($details['bank_cd'] ?? '')));
        if (strlen($bankCode) > 4 || ($bankCode !== '' && preg_match('/^[A-Z0-9]{1,4}$/D', $bankCode) !== 1)) {
            $missing[] = 'bank_cd';
        }
        if ($missing !== []) {
            return [
                'ok' => false,
                'error' => 'Generate Challan details are incomplete: ' . implode(', ', $missing),
                'error_code' => 'CHALLAN_DETAILS_MISSING',
            ];
        }

        $components = is_array($calculationSummary['challan_required_components'] ?? null)
            ? $calculationSummary['challan_required_components']
            : [];
        $amounts = [
            'cgst_tax_amt' => 0.0, 'cgst_int_amt' => 0.0, 'cgst_fee_amt' => 0.0, 'cgst_oth_amt' => 0.0, 'cgst_pen_amt' => 0.0,
            'igst_tax_amt' => 0.0, 'igst_int_amt' => 0.0, 'igst_fee_amt' => 0.0, 'igst_oth_amt' => 0.0, 'igst_pen_amt' => 0.0,
            'sgst_tax_amt' => 0.0, 'sgst_int_amt' => 0.0, 'sgst_fee_amt' => 0.0, 'sgst_oth_amt' => 0.0, 'sgst_pen_amt' => 0.0,
            'cess_tax_amt' => 0.0, 'cess_int_amt' => 0.0, 'cess_fee_amt' => 0.0, 'cess_oth_amt' => 0.0, 'cess_pen_amt' => 0.0,
            'cgst_tot_amt' => 0.0, 'igst_tot_amt' => 0.0, 'sgst_tot_amt' => 0.0, 'cess_tot_amt' => 0.0,
        ];
        $total = 0.0;
        foreach ([
            'cgst' => 'cgst',
            'igst' => 'igst',
            'sgst' => 'sgst',
            'cess' => 'cess',
        ] as $head => $prefix) {
            $component = is_array($components[$head] ?? null) ? $components[$head] : [];
            $headTotal = 0.0;
            foreach (['tax', 'interest', 'fee', 'other', 'penalty'] as $kind) {
                $amount = round(max(0.0, (float) ($component[$kind] ?? 0)), 2);
                if ($amount <= 0) {
                    continue;
                }
                $field = $prefix . '_' . match ($kind) {
                    'tax' => 'tax',
                    'interest' => 'int',
                    'fee' => 'fee',
                    'other' => 'oth',
                    'penalty' => 'pen',
                } . '_amt';
                $amounts[$field] = $amount;
                $headTotal += $amount;
            }
            $headTotal = round($headTotal, 2);
            $amounts[$prefix . '_tot_amt'] = $headTotal;
            $total += $headTotal;
        }
        if ($total <= 0) {
            return [
                'ok' => false,
                'error' => 'Generate Challan is unavailable because the calculated additional cash requirement is zero.',
                'error_code' => 'CHALLAN_NOT_REQUIRED',
            ];
        }

        $payload = [
            'gstin' => strtoupper(trim((string) $ctx['gstin'])),
            'email_id' => trim((string) $details['email_id']),
            'mobile_num' => trim((string) $details['mobile_num']),
            'tp_name' => trim((string) $details['tp_name']),
            'address' => trim((string) $details['address']),
            'payment_mod' => $paymentMode,
            'bank_cd' => $bankCode,
            'sub_pay_mod' => $subPaymentMode,
            'ipAddr' => trim((string) $ctx['ip_address']),
        ] + $amounts + [
            'total_amt' => round($total, 2),
            'chln_rsn' => strtoupper(trim((string) $details['chln_rsn'])),
            'chln_prd' => $returnPeriod,
        ];

        return [
            'ok' => true,
            'payload' => $payload,
        ];
    }

    public function generateChallan(array $ctx, array $payload): array
    {
        $endpoint = trim((string) $this->config->generateChallanEndpoint);
        $ctx = $this->normalizeWhitebooksAuthContext($ctx);
        $email = trim($this->config->email);
        $this->logWhitebooksAuthDiagnostic('GENERATE_CHALLAN', 'POST', $endpoint, $ctx, null, $email, $payload);
        if ($endpoint === '' || $email === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => $endpoint === '' ? 'Generate Challan endpoint is not configured.' : 'Generate Challan email is missing.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $missingHeaders = $this->missingChallanHeaders($ctx, true);
        if ($missingHeaders !== []) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => ['missing_headers' => $missingHeaders],
                'raw' => '',
                'error' => 'Generate Challan requires populated headers: ' . implode(', ', $missingHeaders) . '.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }
        if (preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/D', trim((string) ($ctx['ret_period'] ?? ''))) !== 1) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'Generate Challan return period must use MMYYYY format.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $requiredBodyFields = [
            'gstin', 'email_id', 'mobile_num', 'tp_name', 'address', 'payment_mod', 'bank_cd', 'sub_pay_mod', 'ipAddr',
            'cgst_tax_amt', 'cgst_int_amt', 'cgst_fee_amt', 'cgst_oth_amt', 'cgst_pen_amt',
            'igst_tax_amt', 'igst_int_amt', 'igst_fee_amt', 'igst_oth_amt', 'igst_pen_amt',
            'sgst_tax_amt', 'sgst_int_amt', 'sgst_fee_amt', 'sgst_oth_amt', 'sgst_pen_amt',
            'cess_tax_amt', 'cess_int_amt', 'cess_fee_amt', 'cess_oth_amt', 'cess_pen_amt',
            'cgst_tot_amt', 'igst_tot_amt', 'sgst_tot_amt', 'cess_tot_amt',
            'total_amt', 'chln_rsn', 'chln_prd',
        ];
        if (array_keys($payload) !== $requiredBodyFields) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'Generate Challan payload contains fields outside the documented API contract.',
                'error_code' => 'INVALID_CHALLAN_PAYLOAD',
            ];
        }

        $url = $endpoint . (str_contains($endpoint, '?') ? '&' : '?')
            . http_build_query(['email' => $email]);

        $result = $this->requestWhitebooksJson(
            'POST',
            $url,
            $ctx,
            $payload,
            'GSTR-3B GENERATE CHALLAN',
            true
        );
        $this->logWhitebooksAuthDiagnostic('GENERATE_CHALLAN', 'POST', $endpoint, $ctx, $result, $email, $payload);
        if (($result['ok'] ?? false) && (string) ($result['data']['status_cd'] ?? '') !== '1') {
            return [
                'ok' => false,
                'status_code' => (int) ($result['status_code'] ?? 502),
                'data' => $result['data'] ?? [],
                'raw' => $result['raw'] ?? '',
                'error' => $this->extractErrorMessage($result['data'] ?? [], 'WhiteBooks Generate Challan did not return status_cd=1.'),
                'error_code' => $this->extractProviderErrorCode($result['data'] ?? []) ?: 'CHALLAN_STATUS_UNCONFIRMED',
            ];
        }
        if (($result['ok'] ?? false) && ($result['data'] ?? []) === []) {
            return [
                'ok' => false,
                'status_code' => (int) ($result['status_code'] ?? 502),
                'data' => [],
                'raw' => $result['raw'] ?? '',
                'error' => 'WhiteBooks Generate Challan returned an empty response.',
                'error_code' => 'EMPTY_CHALLAN_RESPONSE',
            ];
        }

        return $result;
    }

    public function fetchChallanHistory(array $ctx, string $fromDate, string $toDate): array
    {
        $endpoint = trim((string) $this->config->challanHistoryEndpoint);
        $ctx = $this->normalizeWhitebooksAuthContext($ctx);
        $email = trim($this->config->email);
        $this->logWhitebooksAuthDiagnostic('CHALLAN_HISTORY', 'GET', $endpoint, $ctx, null, $email);
        if ($endpoint === '' || $email === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => $endpoint === '' ? 'Challan History endpoint is not configured.' : 'Challan History email is missing.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }
        if (trim((string) ($ctx['gstin'] ?? '')) === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'Challan History GSTIN is missing.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $missingHeaders = $this->missingChallanHeaders($ctx, false);
        if ($missingHeaders !== []) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => ['missing_headers' => $missingHeaders],
                'raw' => '',
                'error' => 'Challan History requires populated headers: ' . implode(', ', $missingHeaders) . '.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $from = $this->parseWhitebooksDate($fromDate);
        $to = $this->parseWhitebooksDate($toDate);
        if ($from === null || $to === null || $from > $to) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'Challan History dates must be valid DD-MM-YYYY dates with fromdate not after todate.',
                'error_code' => 'INVALID_DATES',
            ];
        }

        $query = http_build_query([
            'gstin' => strtoupper(trim((string) ($ctx['gstin'] ?? ''))),
            'fromdate' => $fromDate,
            'todate' => $toDate,
            'email' => $email,
        ]);

        $result = $this->requestWhitebooksJson(
            'GET',
            $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . $query,
            $ctx,
            [],
            'GSTR-3B CHALLAN HISTORY'
        );
        $this->logWhitebooksAuthDiagnostic('CHALLAN_HISTORY', 'GET', $endpoint, $ctx, $result, $email);

        return $result;
    }

    private function normalizeWhitebooksAuthContext(array $ctx): array
    {
        $ctx['client_id'] = $this->config->clientId;
        $ctx['client_secret'] = $this->config->clientSecret;

        return $ctx;
    }

    private function missingChallanHeaders(array $ctx, bool $includeReturnContext): array
    {
        $required = ['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'];
        if ($includeReturnContext) {
            array_unshift($required, 'gstin', 'ret_period');
        }

        $missing = [];
        foreach ($required as $name) {
            $value = $name === 'gst_username'
                ? ($ctx['gst_username'] ?? $ctx['username'] ?? '')
                : ($ctx[$name] ?? '');
            if (trim((string) $value) === '') {
                $missing[] = $name;
            }
        }

        return $missing;
    }

    private function parseWhitebooksDate(string $value): ?\DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('!d-m-Y', $value);
        $errors = \DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date->format('d-m-Y') !== $value) {
            return null;
        }

        return $date;
    }

    private function logWhitebooksAuthDiagnostic(string $operation, string $method, string $endpoint, array $ctx, ?array $result = null, string $queryEmail = '', array $jsonBody = []): void
    {
        $clientId = (string) ($ctx['client_id'] ?? '');
        $clientSecret = (string) ($ctx['client_secret'] ?? '');
        $configClientId = (string) $this->config->clientId;
        $configClientSecret = (string) $this->config->clientSecret;
        $matchesConfig = $configClientId !== ''
            && $configClientSecret !== ''
            && hash_equals($configClientId, $clientId)
            && hash_equals($configClientSecret, $clientSecret);
        $parts = parse_url($endpoint);
        $responseData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $responseMessage = $result === null
            ? ''
            : $this->extractErrorMessage($responseData, (string) ($result['error'] ?? ''));
        $maskedClientId = $clientId === ''
            ? '[empty]'
            : (strlen($clientId) <= 6
                ? str_repeat('*', strlen($clientId))
                : substr($clientId, 0, 3) . str_repeat('*', strlen($clientId) - 6) . substr($clientId, -3));

        $diagnostic = [
            'operation' => $operation,
            'method' => $method,
            'endpoint' => (string) ($parts['scheme'] ?? '') . '://' . (string) ($parts['host'] ?? '') . (string) ($parts['path'] ?? ''),
            'mode' => $this->config->useSandbox ? 'sandbox' : 'production',
            'credential_source' => $matchesConfig ? $this->config->clientCredentialSource : 'request_context_override_or_mismatch',
            'credentials_complete' => $this->config->clientCredentialsComplete,
            'client_id_present' => $clientId !== '',
            'client_id_masked' => $maskedClientId,
            'client_secret_present' => $clientSecret !== '',
            'context_matches_configured_pair' => $matchesConfig,
            'email_source' => $this->config->emailCredentialSource,
            'email_present' => trim($this->config->email) !== '',
            'query_email_source' => $this->config->emailCredentialSource,
            'query_email_matches_config' => $queryEmail !== '' && hash_equals(trim($this->config->email), $queryEmail),
            'query_parameter_names' => ['email'],
            'header_names' => $operation === 'GENERATE_CHALLAN'
                ? ['gstin', 'ret_period', 'gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret']
                : ['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'],
            'json_body_field_names' => array_keys($jsonBody),
        ];
        if ($result !== null) {
            $diagnostic['response'] = [
                'http_status' => (int) ($result['status_code'] ?? 0),
                'status_cd' => (string) ($responseData['status_cd'] ?? ''),
                'error_code' => $this->sanitizeProviderDiagnostic((string) ($result['error_code'] ?? '')),
                'message' => $this->sanitizeProviderDiagnostic($responseMessage),
            ];
        }

        log_message(($result !== null && ! ($result['ok'] ?? false)) ? 'error' : 'info', 'WhiteBooks challan auth diagnostic: {diagnostic}', [
            'diagnostic' => json_encode($diagnostic, JSON_UNESCAPED_SLASHES),
        ]);
    }

    public function completeOffset(
        array $ctx,
        array $initialRetsum,
        array $autoliability = [],
        array $retsavePayload = [],
        array $resolvedCharges = []
    ): array
    {
        $ledgers = $this->fetchLedgerBalances($ctx);
        if (! ($ledgers['cash_ok'] ?? false) || ! ($ledgers['itc_ok'] ?? false)) {
            return $this->flowFailure('RETOFFSET', [
                'error' => (string) ($ledgers['error'] ?? '') ?: 'RETOFFSET requires fresh successful WhiteBooks cash and ITC ledger balances.',
                'error_code' => ($ledgers['error_code'] ?? '') === 'LEDGER_BALANCE_UNAVAILABLE'
                    ? 'OFFSET_LEDGER_BALANCE_UNAVAILABLE'
                    : 'OFFSET_LEDGER_FETCH_FAILED',
                'status_code' => (int) ($ledgers['status_code'] ?? 502),
                'data' => [
                    'cash_ok' => (bool) ($ledgers['cash_ok'] ?? false),
                    'itc_ok' => (bool) ($ledgers['itc_ok'] ?? false),
                ],
            ]);
        }

        [$offsetPayload, $calculationSummary] = $this->buildOffsetPayload(
            $initialRetsum,
            $autoliability,
            $retsavePayload,
            is_array($ledgers['data'] ?? null) ? $ledgers['data'] : [],
            $ctx,
            $resolvedCharges
        );
        if (($calculationSummary['missing_liability_sources'] ?? []) !== []) {
            $missingLiabilitySources = $calculationSummary['missing_liability_sources'];
            return $this->flowFailure('RETOFFSET', [
                'error' => 'RETOFFSET cannot be calculated because actual gross tax liability sources are incomplete: ' . implode(', ', $missingLiabilitySources),
                'error_code' => 'OFFSET_LIABILITY_SOURCE_INCOMPLETE',
                'status_code' => 422,
                'data' => ['missing_fields' => $missingLiabilitySources],
            ]);
        }
        if (($calculationSummary['missing_charge_sources'] ?? []) !== []) {
            $missingChargeSources = $calculationSummary['missing_charge_sources'];
            return $this->flowFailure('RETOFFSET', [
                'error' => 'Payment calculation requires actual interest and late-fee values: ' . implode(', ', $missingChargeSources)
                    . (($calculationSummary['charge_source_error'] ?? '') !== '' ? ' ' . $calculationSummary['charge_source_error'] : ''),
                'error_code' => 'OFFSET_CHARGE_SOURCE_INCOMPLETE',
                'status_code' => 422,
                'data' => ['missing_fields' => $missingChargeSources],
            ]);
        }

        if (($calculationSummary['challan_required_total'] ?? 0) > 0) {
            return $this->flowFailure('RETOFFSET', [
                'error' => 'RETOFFSET is blocked until the actual cash ledger covers the calculated payment requirement. Generate and pay the challan, then verify the fresh cash ledger.',
                'error_code' => 'OFFSET_CASH_BALANCE_INSUFFICIENT',
                'status_code' => 422,
                'data' => [
                    'challan_required_components' => $calculationSummary['challan_required_components'] ?? [],
                    'challan_required_total' => $calculationSummary['challan_required_total'] ?? 0,
                ],
            ]);
        }

        $utilizedCreditTotal = array_sum(array_map('floatval', (array) ($calculationSummary['itc_utilization'] ?? [])));
        $zeroOffsetRequired = $offsetPayload === []
            && ($calculationSummary['output_tax_liability'] ?? null) === 0.0
            && ($calculationSummary['rcm_liability'] ?? null) === 0.0
            && ($calculationSummary['interest_required_total'] ?? null) === 0.0
            && ($calculationSummary['late_fee_required_total'] ?? null) === 0.0
            && $utilizedCreditTotal === 0.0
            && ($calculationSummary['cash_required_total'] ?? null) === 0.0
            && ($calculationSummary['challan_required_total'] ?? null) === 0.0;

        if ($zeroOffsetRequired) {
            $finalRetsum = $this->fetchReturnSummary($ctx);
            if (! ($finalRetsum['ok'] ?? false)) {
                return $this->flowFailure('RETSUM_FINAL', $finalRetsum);
            }

            return [
                'ok' => true,
                'status_code' => (int) ($finalRetsum['status_code'] ?? 200),
                'submitted' => false,
                'no_offset_required' => true,
                'data' => [
                    'offset_payload' => [],
                    'offset_calculation' => $calculationSummary,
                    'charge_resolution' => $calculationSummary['charge_resolution'] ?? [],
                    'final_retsum' => $finalRetsum['data'] ?? [],
                    'final_retsum_raw' => $finalRetsum['raw'] ?? '',
                ],
                'raw' => (string) ($finalRetsum['raw'] ?? ''),
            ];
        }

        if ($offsetPayload === []) {
            return $this->flowFailure('RETOFFSET', [
                'error' => 'RETOFFSET cannot be submitted because no actual cash or ITC allocation was calculated.',
                'error_code' => 'OFFSET_ALLOCATION_UNAVAILABLE',
                'status_code' => 422,
                'data' => ['missing_fields' => ['calculated cash or ITC allocation']],
            ]);
        }

        log_message('info', 'GSTR-3B RETOFFSET generated payload: {diagnostic}', [
            'diagnostic' => json_encode([
                'sources' => $calculationSummary,
                'offset_payload' => $offsetPayload,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);

        $offset = $this->offsetReturn($ctx, $offsetPayload);
        if (! ($offset['ok'] ?? false)) {
            return $this->flowFailure('RETOFFSET', $offset);
        }

        $finalRetsum = $this->fetchReturnSummary($ctx);
        if (! ($finalRetsum['ok'] ?? false)) {
            return $this->flowFailure('RETSUM_FINAL', $finalRetsum);
        }

        return [
            'ok' => true,
            'status_code' => 200,
            'data' => [
                'offset_payload' => $offsetPayload,
                'offset_calculation' => $calculationSummary,
                'charge_resolution' => $calculationSummary['charge_resolution'] ?? [],
                'offset' => $offset['data'] ?? [],
                'final_retsum' => $finalRetsum['data'] ?? [],
                'final_retsum_raw' => $finalRetsum['raw'] ?? '',
            ],
            'raw' => implode("\n", array_filter([
                $ledgers['raw'] ?? '', $offset['raw'] ?? '', $finalRetsum['raw'] ?? '',
            ])),
        ];
    }

    private function buildOffsetPayload(
        array $initialRetsum,
        array $autoliability,
        array $retsavePayload,
        array $ledgers,
        array $ctx = [],
        array $resolvedCharges = []
    ): array
    {
        $autoLiabilityData = $autoliability['r3bautopop']['liabitc']
            ?? $autoliability['data']['r3bautopop']['liabitc']
            ?? $autoliability['liabitc']
            ?? [];
        $retSumData = $this->unwrapReturnSummaryPayload($initialRetsum);
        $liabilitySources = [
            'autoliability' => is_array($autoLiabilityData['sup_details'] ?? null) ? $autoLiabilityData['sup_details'] : [],
            'retsave' => is_array($retsavePayload['sup_details'] ?? null) ? $retsavePayload['sup_details'] : [],
            'retsum' => is_array($retSumData['sup_details'] ?? null) ? $retSumData['sup_details'] : [],
        ];
        $liability = $this->calculateOffsetLiabilities($liabilitySources);
        $ledgerHeads = $this->extractLedgerHeadBreakdown($ledgers, true);
        $retsumItc = is_array($retSumData['itc_elg']['itc_net'] ?? null) ? $retSumData['itc_elg']['itc_net'] : [];
        $retsaveItc = is_array($retsavePayload['itc_elg']['itc_net'] ?? null) ? $retsavePayload['itc_elg']['itc_net'] : [];
        $currentPeriodItc = [];
        $currentPeriodItcSources = [];
        foreach ([
            'igst' => ['iamt', 'igst'],
            'cgst' => ['camt', 'cgst'],
            'sgst' => ['samt', 'sgst'],
            'cess' => ['csamt', 'cess'],
        ] as $head => $aliases) {
            $amount = $this->findFirstNumericValueByKeys($retsumItc, $aliases);
            $sourceName = 'RETSUM';
            if ($amount === null) {
                $amount = $this->findFirstNumericValueByKeys($retsaveItc, $aliases);
                $sourceName = 'RETSAVE';
            }
            if ($amount !== null) {
                $currentPeriodItc[$head] = max(0.0, $amount);
                $currentPeriodItcSources[$head] = $sourceName;
            }
        }
        $availableCredit = $this->sumTaxHeadGroups([$ledgerHeads['credit'], $currentPeriodItc]);
        $itcOffset = $this->calculateItcOffsetByLaw($availableCredit, $liability['tax']);

        $cashRequired = array_map(static fn (float $amount): float => round($amount, 2), $itcOffset['remaining_tax']);
        foreach (array_keys($cashRequired) as $head) {
            $cashRequired[$head] = round($cashRequired[$head] + $liability['rcm'][$head], 2);
        }

        $cashAllocation = [];
        $challanRequiredComponents = [];
        $cashLedgerRequired = [];
        foreach (array_keys($cashRequired) as $head) {
            $challanRequiredComponents[$head] = [
                'tax' => 0.0,
                'interest' => 0.0,
                'fee' => 0.0,
            ];
            $cashLedgerRequired[$head] = [
                'tax' => $cashRequired[$head],
                'interest' => 0.0,
                'fee' => 0.0,
            ];
        }
        $cashFieldMap = [
            'igst' => 'ipd',
            'cgst' => 'cpd',
            'sgst' => 'spd',
            'cess' => 'cspd',
        ];
        foreach ($cashFieldMap as $head => $field) {
            $amount = round(min($ledgerHeads['cash'][$head]['tax'], $cashRequired[$head]), 2);
            if ($amount > 0) {
                $cashAllocation[$field] = $amount;
            }
            $challanRequiredComponents[$head]['tax'] = round(max(0.0, $cashRequired[$head] - $amount), 2);
        }

        $chargeResolution = $this->resolvePaymentCharges($retSumData, $ctx, $resolvedCharges);
        $missingChargeSources = $chargeResolution['missing'];
        $interestValues = $chargeResolution['interest'];
        $lateFeeValues = $chargeResolution['late_fee'];
        $interestFieldMap = [
            'igst' => 'i_intrpd',
            'cgst' => 'c_intrpd',
            'sgst' => 's_intrpd',
            'cess' => 'cs_intrpd',
        ];
        foreach ($interestFieldMap as $head => $field) {
            $due = $interestValues[$head] ?? null;
            $available = $ledgerHeads['cash'][$head]['interest'];
            $amount = round(min(max(0.0, $due ?? 0.0), $available), 2);
            if ($amount > 0) {
                $cashAllocation[$field] = $amount;
            }
            $cashLedgerRequired[$head]['interest'] = max(0.0, $due ?? 0.0);
            $challanRequiredComponents[$head]['interest'] = round(max(0.0, ($due ?? 0.0) - $amount), 2);
        }

        foreach (['cgst' => 'c_lfeepd', 'sgst' => 's_lfeepd'] as $head => $field) {
            $due = $lateFeeValues[$head] ?? null;
            $available = $ledgerHeads['cash'][$head]['late_fee'];
            $amount = round(min(max(0.0, $due ?? 0.0), $available), 2);
            if ($amount > 0) {
                $cashAllocation[$field] = $amount;
            }
            $cashLedgerRequired[$head]['fee'] = max(0.0, $due ?? 0.0);
            $challanRequiredComponents[$head]['fee'] = round(max(0.0, ($due ?? 0.0) - $amount), 2);
        }

        $itcFieldMap = [
            'igst' => ['igst' => 'i_pdi', 'cgst' => 'i_pdc', 'sgst' => 'i_pds'],
            'cgst' => ['cgst' => 'c_pdc', 'igst' => 'c_pdi'],
            'sgst' => ['sgst' => 's_pds', 'igst' => 's_pdi'],
            'cess' => ['cess' => 'cs_pdcs'],
        ];
        $itcAllocation = [];
        foreach ($itcFieldMap as $sourceHead => $targets) {
            foreach ($targets as $targetHead => $field) {
                $amount = (float) ($itcOffset['utilized'][$sourceHead][$targetHead] ?? 0);
                if ($amount > 0) {
                    $itcAllocation[$field] = $amount;
                }
            }
        }

        $payload = [];
        if ($cashAllocation !== []) {
            $payload['pdcash'] = [$cashAllocation];
        }
        if ($itcAllocation !== []) {
            $payload['pditc'] = $itcAllocation;
        }
        $challanRequiredTotal = 0.0;
        foreach ($challanRequiredComponents as $headAmounts) {
            $challanRequiredTotal += array_sum($headAmounts);
        }
        $cashRequiredTotal = 0.0;
        foreach ($cashLedgerRequired as $headAmounts) {
            $cashRequiredTotal += array_sum($headAmounts);
        }
        $challanRequiredTotal = round($challanRequiredTotal, 2);
        $cashRequiredTotal = round($cashRequiredTotal, 2);
        $cashAvailableTotal = 0.0;
        foreach ($ledgerHeads['cash'] as $headAmounts) {
            $cashAvailableTotal += (float) ($headAmounts['tax'] ?? 0)
                + (float) ($headAmounts['interest'] ?? 0)
                + (float) ($headAmounts['late_fee'] ?? 0);
        }

        return [
            $payload,
            [
                'liability_source' => $liability['source'],
                'output_tax_liability' => $this->sumHeadAmounts($liability['tax']),
                'rcm_liability' => $this->sumHeadAmounts($liability['rcm']),
                'cash_ledger' => 'fresh WhiteBooks /ledgers/cashdtl cl_bal',
                'itc_ledger' => 'fresh WhiteBooks opening credit plus current-period net ITC from RETSUM (RETSAVE fallback)',
                'current_period_itc' => $currentPeriodItc,
                'current_period_itc_sources' => $currentPeriodItcSources,
                'liability_reference' => 'AUTOLIAB gross sup_details; RETSAVE/RETSUM sup_details used only as section fallbacks',
                'retsum_net_tax_pay' => 'preserved as provider data; not mapped to pdcash or pditc',
                'itc_utilization' => $itcOffset['totals'],
                'cash_utilization' => $cashAllocation,
                'cash_required_total' => $cashRequiredTotal,
                'cash_ledger_available_total' => $cashAvailableTotal,
                'challan_required_components' => $challanRequiredComponents,
                'challan_required_total' => $challanRequiredTotal,
                'interest_required_total' => array_sum(array_map('floatval', $interestValues)),
                'late_fee_required_total' => array_sum(array_map('floatval', $lateFeeValues)),
                'no_offset_required' => $payload === []
                    && $this->sumHeadAmounts($liability['tax']) === 0.0
                    && $this->sumHeadAmounts($liability['rcm']) === 0.0
                    && array_sum(array_map('floatval', $interestValues)) === 0.0
                    && array_sum(array_map('floatval', $lateFeeValues)) === 0.0
                    && array_sum(array_map('floatval', $itcOffset['totals'])) === 0.0
                    && $cashRequiredTotal === 0.0
                    && $challanRequiredTotal === 0.0,
                'missing_charge_sources' => array_values(array_unique($missingChargeSources)),
                'charge_sources' => $chargeResolution['sources'],
                'charge_source_error' => $chargeResolution['error'],
                'missing_liability_sources' => $liability['missing'],
                'charge_resolution' => [
                    'interest' => $interestValues,
                    'late_fee' => $lateFeeValues,
                    'sources' => $chargeResolution['sources'],
                ],
            ],
        ];
    }

    private function unwrapReturnSummaryPayload(array $payload): array
    {
        $sectionKeys = ['sup_details', 'itc_elg', 'intr_ltfee', 'tx_pmt', 'inter_sup', 'inward_sup'];
        for ($depth = 0; $depth < 6; $depth++) {
            foreach ($sectionKeys as $sectionKey) {
                if (array_key_exists($sectionKey, $payload)) {
                    return $payload;
                }
            }

            $next = null;
            foreach (['data', 'result', 'ret', 'ret_data'] as $wrapperKey) {
                if (is_array($payload[$wrapperKey] ?? null)) {
                    $next = $payload[$wrapperKey];
                    break;
                }
            }
            if (! is_array($next)) {
                break;
            }
            $payload = $next;
        }

        return $payload;
    }

    private function resolvePaymentCharges(array $retSumData, array $ctx, array $resolved): array
    {
        $interestSource = is_array($retSumData['intr_ltfee']['intr_details'] ?? null)
            ? $retSumData['intr_ltfee']['intr_details']
            : [];
        $lateFeeSource = is_array($retSumData['intr_ltfee']['ltfee_details'] ?? null)
            ? $retSumData['intr_ltfee']['ltfee_details']
            : [];
        $interest = is_array($resolved['interest'] ?? null) ? $resolved['interest'] : [];
        $lateFee = is_array($resolved['late_fee'] ?? null) ? $resolved['late_fee'] : [];
        $sources = is_array($resolved['sources'] ?? null) ? $resolved['sources'] : [];
        $missing = [];

        foreach (['igst', 'cgst', 'sgst', 'cess'] as $head) {
            if (! array_key_exists($head, $interest) || ! is_numeric($interest[$head])) {
                $value = $this->resolveOffsetCharge($interestSource, $head, 'interest');
                if ($value !== null) {
                    $interest[$head] = $value;
                    $sources['interest.' . $head] = 'RETSUM';
                }
            }
            if (! array_key_exists($head, $lateFee) || ! is_numeric($lateFee[$head])) {
                $value = $this->resolveOffsetCharge($lateFeeSource, $head, 'late_fee');
                if ($value !== null) {
                    $lateFee[$head] = $value;
                    $sources['late_fee.' . $head] = 'RETSUM';
                }
            }
        }

        $required = [];
        foreach (['igst', 'cgst', 'sgst', 'cess'] as $head) {
            if (! array_key_exists($head, $interest) || ! is_numeric($interest[$head])) {
                $required[] = 'intr_ltfee.intr_details.' . $head;
            }
        }
        foreach (['cgst', 'sgst'] as $head) {
            if (! array_key_exists($head, $lateFee) || ! is_numeric($lateFee[$head])) {
                $required[] = 'intr_ltfee.ltfee_details.' . $head;
            }
        }

        $error = '';
        if ($required !== []) {
            $taxLedger = $this->fetchReturnTaxLedger($ctx);
            if ($taxLedger['ok'] ?? false) {
                $closing = $this->findFirstArrayByKey(
                    is_array($taxLedger['data'] ?? null) ? $taxLedger['data'] : [],
                    'cl_bal'
                );
                $headKeys = [
                    'igst' => 'igstbal',
                    'cgst' => 'cgstbal',
                    'sgst' => 'sgstbal',
                    'cess' => 'cessbal',
                ];
                foreach ($headKeys as $head => $ledgerKey) {
                    $bucket = is_array($closing[$ledgerKey] ?? null) ? $closing[$ledgerKey] : [];
                    foreach (['interest' => 'intr', 'late_fee' => 'fee'] as $charge => $providerKey) {
                        $current = $charge === 'interest' ? $interest : $lateFee;
                        if (array_key_exists($head, $current) && is_numeric($current[$head])) {
                            continue;
                        }
                        $amount = $this->findFirstNumericValueByKeys($bucket, [$providerKey, $charge]);
                        if ($amount !== null) {
                            if ($charge === 'interest') {
                                $interest[$head] = $amount;
                            } else {
                                $lateFee[$head] = $amount;
                            }
                            $sources[$charge . '.' . $head] = 'WHITEBOOKS_TAX_LEDGER';
                        }
                    }
                }
            } elseif (
                strtoupper((string) ($taxLedger['error_code'] ?? '')) === 'LG9087'
                && stripos((string) ($taxLedger['error'] ?? ''), 'no liabilities found for the given return period') !== false
            ) {
                foreach ($required as $field) {
                    [, $section, $head] = explode('.', $field);
                    if ($section === 'intr_details') {
                        $interest[$head] = 0.0;
                        $sources['interest.' . $head] = 'WHITEBOOKS_TAX_LEDGER_NO_LIABILITIES';
                    } else {
                        $lateFee[$head] = 0.0;
                        $sources['late_fee.' . $head] = 'WHITEBOOKS_TAX_LEDGER_NO_LIABILITIES';
                    }
                }
            } else {
                $error = (string) ($taxLedger['error'] ?? 'WhiteBooks return tax ledger did not provide charge balances.');
            }
        }

        $missing = [];
        foreach (['igst', 'cgst', 'sgst', 'cess'] as $head) {
            if (! array_key_exists($head, $interest) || ! is_numeric($interest[$head])) {
                $missing[] = 'intr_ltfee.intr_details.' . $head;
            }
        }
        foreach (['cgst', 'sgst'] as $head) {
            if (! array_key_exists($head, $lateFee) || ! is_numeric($lateFee[$head])) {
                $missing[] = 'intr_ltfee.ltfee_details.' . $head;
            }
        }

        return [
            'interest' => $interest,
            'late_fee' => $lateFee,
            'sources' => $sources,
            'missing' => $missing,
            'error' => $error,
        ];
    }

    private function fetchReturnTaxLedger(array $ctx): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $period = trim((string) ($ctx['ret_period'] ?? ''));
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        if ($gstin === '' || $email === '' || ! preg_match('/^(0[1-9]|1[0-2])\d{4}$/D', $period)) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'WhiteBooks return tax ledger requires a GSTIN, MMYYYY period, and email.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $endpoint = rtrim($this->config->productionBaseUrl, '/') . '/ledgers/tax?' . http_build_query([
            'gstin' => $gstin,
            'frdt' => $period,
            'todt' => $period,
            'email' => $email,
        ]);

        return $this->requestWhitebooksGet($endpoint, $ctx, 'GSTR-3B RETURN TAX LEDGER');
    }

    private function findFirstArrayByKey(array $payload, string $key): array
    {
        foreach ($payload as $name => $value) {
            if (strtolower((string) $name) === strtolower($key) && is_array($value)) {
                return $value;
            }
            if (is_array($value)) {
                $found = $this->findFirstArrayByKey($value, $key);
                if ($found !== []) {
                    return $found;
                }
            }
        }

        return [];
    }

    private function resolveOffsetCharge(array $source, string $head, string $charge): ?float
    {
        $headData = is_array($source[$head] ?? null) ? $source[$head] : [];
        $chargeAliases = $charge === 'interest'
            ? ['intr', 'interest', 'intr_amt']
            : ['fee', 'ltfee', 'late_fee'];
        if ($headData !== []) {
            return $this->findFirstNumericValueByKeys($headData, $chargeAliases);
        }

        $flatAliases = match ($head) {
            'igst' => ['iamt', 'igst'],
            'cgst' => ['camt', 'cgst'],
            'sgst' => ['samt', 'sgst'],
            'cess' => ['csamt', 'cess'],
            default => [],
        };
        $direct = $this->findFirstNumericValueByKeys($source, $flatAliases);
        if ($direct !== null) {
            return $direct;
        }

        foreach ($this->normalizeRows($source) as $row) {
            $candidateHead = $this->normalizePaymentHead(
                $this->findFirstStringByKeys($row, ['tax_head', 'tax_type', 'description', 'label', 'type'])
            );
            if ($candidateHead === $head) {
                return $this->findFirstNumericValueByKeys($row, $chargeAliases);
            }
        }

        return null;
    }

    private function calculateOffsetLiabilities(array $sources): array
    {
        $sectionMap = [
            'osup_3_1a' => ['liability' => 'osup_det', 'rcm' => false],
            'osup_3_1b' => ['liability' => 'osup_zero', 'rcm' => false],
            'osup_3_1c' => ['liability' => 'osup_nil_exmp', 'rcm' => false],
            'osup_3_1d' => ['liability' => 'isup_rev', 'rcm' => true],
            'osup_3_1e' => ['liability' => 'osup_nongst', 'rcm' => false],
        ];
        $headFields = [
            'igst' => ['iamt', 'igst'],
            'cgst' => ['camt', 'cgst'],
            'sgst' => ['samt', 'sgst'],
            'cess' => ['csamt', 'cess'],
        ];
        $totals = [
            'tax' => $this->emptyTaxHeadAmounts(),
            'rcm' => $this->emptyTaxHeadAmounts(),
        ];
        $resolvedSources = [];
        $missingSources = [];

        foreach ($sectionMap as $autoKey => $definition) {
            $retSaveKey = (string) $definition['liability'];
            $sourceSections = [
                'autoliability' => $autoKey,
                'retsave' => $retSaveKey,
                'retsum' => $retSaveKey,
            ];
            foreach ($headFields as $head => $aliases) {
                $resolved = false;
                foreach ($sourceSections as $sourceName => $sourceKey) {
                    $sourceSection = $sources[$sourceName][$sourceKey] ?? null;
                    if (! is_array($sourceSection) || $sourceSection === []) {
                        continue;
                    }
                    $amounts = is_array($sourceSection['subtotal'] ?? null)
                        ? $sourceSection['subtotal']
                        : $sourceSection;
                    $amount = $this->findFirstNumericValueByKeys($amounts, $aliases);
                    if ($amount === null) {
                        continue;
                    }
                    $target = $definition['rcm'] ? 'rcm' : 'tax';
                    $totals[$target][$head] += max(0.0, $amount);
                    $resolvedSources[] = $sourceName . '.' . $sourceKey . '.' . $head;
                    $resolved = true;
                    break;
                }
                if (! $resolved) {
                    $missingSources[] = 'sup_details.' . $autoKey . '.' . $head;
                }
            }
        }

        return [
            'tax' => $totals['tax'],
            'rcm' => $totals['rcm'],
            'source' => $resolvedSources,
            'missing' => $missingSources,
        ];
    }

    public function fetchAutoLiability(array $ctx): array
    {
        $endpoint = trim((string) $this->config->gstr3bAutoLiabilityEndpoint);
        $ctx = $this->normalizeWhitebooksAuthContext($ctx);
        $blocked = $this->invalidAuthContextResult($ctx, 'GSTR-3B AUTOLIAB');
        if ($blocked !== null) {
            return $blocked;
        }
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));
        $email = trim($this->config->email);
        $this->logWhitebooksAuthDiagnostic('AUTOLIAB', 'GET', $endpoint, $ctx, null, $email);
        $missing = [];

        foreach ([
            'gstin' => $gstin,
            'retperiod' => $returnPeriod,
            'email' => $email,
            'gst_username' => (string) ($ctx['gst_username'] ?? $ctx['username'] ?? ''),
            'state_cd' => (string) ($ctx['state_cd'] ?? ''),
            'ip_address' => (string) ($ctx['ip_address'] ?? ''),
            'txn' => (string) ($ctx['txn'] ?? ''),
            'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
            'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
        ] as $field => $value) {
            if (trim($value) === '') {
                $missing[] = $field;
            }
        }

        if ($endpoint === '' || $missing !== []) {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => $endpoint === ''
                    ? 'GSTR-3B AUTOLIAB endpoint is not configured.'
                    : 'GSTR-3B AUTOLIAB context is missing: ' . implode(', ', $missing),
                'error_code' => $endpoint === '' ? 'CONFIG' : 'INVALID_CONTEXT',
            ];
        }

        $query = http_build_query([
            'gstin' => $gstin,
            'retperiod' => $returnPeriod,
            'email' => $email,
        ]);

        $result = $this->requestWhitebooksJson(
            'GET',
            $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . $query,
            [
                'gst_username' => (string) ($ctx['gst_username'] ?? $ctx['username'] ?? ''),
                'state_cd' => (string) ($ctx['state_cd'] ?? ''),
                'ip_address' => (string) ($ctx['ip_address'] ?? ''),
                'txn' => (string) ($ctx['txn'] ?? ''),
                'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
                'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
            ],
            [],
            'GSTR-3B AUTOLIAB'
        );
        $this->logWhitebooksAuthDiagnostic('AUTOLIAB', 'GET', $endpoint, $ctx, $result, $email);

        return $result;
    }

    private function requestWhitebooksJson(string $method, string $endpoint, array $ctx, array $jsonBody, string $label, bool $includeReturnContextHeaders = false): array
    {
        $blocked = $this->invalidAuthContextResult($ctx, $label);
        if ($blocked !== null) {
            return $blocked;
        }

        try {
            $client = Services::curlrequest();
            $headers = [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'gst_username' => (string) ($ctx['gst_username'] ?? ''),
                'state_cd' => (string) ($ctx['state_cd'] ?? ''),
                'ip_address' => (string) ($ctx['ip_address'] ?? ''),
                'txn' => (string) ($ctx['txn'] ?? ''),
                'client_id' => (string) ($ctx['client_id'] ?? ''),
                'client_secret' => (string) ($ctx['client_secret'] ?? ''),
            ];
            if ($includeReturnContextHeaders) {
                $headers['gstin'] = (string) ($ctx['gstin'] ?? '');
                $headers['ret_period'] = (string) ($ctx['ret_period'] ?? '');
            }

            $options = [
                'headers' => $headers,
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
            ];
            if ($jsonBody !== []) {
                $options['json'] = $jsonBody;
            }
            $response = $client->request($method, $endpoint, $options);

            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();
            $data = json_decode($raw, true);
            $data = is_array($data) ? $data : [];
            $statusCd = (string) ($data['status_cd'] ?? '');
            $ok = ($statusCode >= 200 && $statusCode < 300) && ($statusCd === '' || $statusCd === '1');
            $this->logWhitebooksRequestDiagnostic($label, $method, $endpoint, $ctx, $statusCode, $statusCd, $data);

            if (! $ok) {
                log_message('error', 'WhiteBooks {label} API [{method}] {url} => HTTP {status}, status_cd={statusCd}, error={error}', [
                    'label' => $label,
                    'method' => $method,
                    'url' => $this->maskEndpoint($endpoint),
                    'status' => $statusCode,
                    'statusCd' => $statusCd,
                    'error' => $this->extractErrorMessage($data, $label . ' request failed.'),
                ]);
            }

            return [
                'ok' => $ok,
                'status_code' => $statusCode,
                'data' => $data,
                'raw' => $raw,
                'error' => $ok ? '' : $this->extractErrorMessage($data, $label . ' request failed.'),
                'error_code' => $ok ? '' : (string) ($data['error']['error_cd'] ?? $data['error']['errorCode'] ?? ''),
            ];
        } catch (Throwable $e) {
            log_message('error', 'WhiteBooks {label} API [{method}] {url} transport failure: {message}', [
                'label' => $label,
                'method' => $method,
                'url' => $this->maskEndpoint($endpoint),
                'message' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'Unable to connect to WhiteBooks ' . $label . ' API: ' . $e->getMessage(),
                'error_code' => 'NETWORK',
            ];
        }
    }

    private function requestRetSave(string $endpoint, array $ctx, array $payload): array
    {
        $blocked = $this->invalidAuthContextResult($ctx, 'GSTR-3B RETSAVE');
        if ($blocked !== null) {
            return $blocked;
        }

        try {
            $client = Services::curlrequest();
            $headers = [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'gstin' => (string) ($ctx['gstin'] ?? ''),
                'ret_period' => (string) ($ctx['ret_period'] ?? ''),
                'gst_username' => (string) ($ctx['gst_username'] ?? $ctx['username'] ?? ''),
                'state_cd' => (string) ($ctx['state_cd'] ?? ''),
                'ip_address' => (string) ($ctx['ip_address'] ?? ''),
                'txn' => (string) ($ctx['txn'] ?? ''),
                'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
                'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
            ];
            $this->logRetSaveRequestDiagnostics($endpoint, $headers, $payload);

            $response = $client->request('PUT', $endpoint, [
                'headers' => $headers,
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
                'json' => $payload,
            ]);

            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();
            $data = json_decode($raw, true);
            $data = is_array($data) ? $data : [];
            $statusCd = (string) ($data['status_cd'] ?? '');
            $ok = ($statusCode >= 200 && $statusCode < 300) && $statusCd === '1';
            $this->logWhitebooksRequestDiagnostic('GSTR-3B RETSAVE', 'PUT', $endpoint, $ctx, $statusCode, $statusCd, $data);
            $decodedRaw = json_decode($raw, true);
            $providerRequestId = method_exists($response, 'getHeaderLine')
                ? (string) $response->getHeaderLine('uid')
                : '';
            if ($this->retSaveDiagnosticsEnabled()) {
                $sensitiveValues = $this->retSaveDiagnosticSensitiveValues($ctx);
                log_message($ok ? 'info' : 'error', 'WhiteBooks GSTR-3B RETSAVE response diagnostic: {diagnostics}', [
                    'diagnostics' => json_encode([
                        'status_code' => $statusCode,
                        'status_cd' => $statusCd,
                        'error_code' => $this->extractProviderErrorCode($data),
                        'error_message' => $this->redactRetSaveDiagnosticValue(
                            $this->extractErrorMessage($data, ''),
                            'message',
                            $sensitiveValues
                        ),
                        'provider_request_id' => $providerRequestId,
                        'txn_fingerprint' => $this->retSaveTxnFingerprint((string) ($ctx['txn'] ?? '')),
                        'response_body' => $this->redactRetSaveDiagnosticValue(
                            is_array($decodedRaw) ? $decodedRaw : ['raw_body' => $raw],
                            '',
                            $sensitiveValues
                        ),
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]);
            }

            if (! $ok) {
                log_message('error', 'WhiteBooks GSTR-3B RETSAVE [PUT] => HTTP {status}, status_cd={statusCd}, error_code={errorCode}, error={error}', [
                    'status' => $statusCode,
                    'statusCd' => $statusCd,
                    'errorCode' => $this->extractProviderErrorCode($data),
                    'error' => $this->extractErrorMessage($data, 'GSTR-3B RETSAVE request failed.'),
                ]);
            }

            return [
                'ok' => $ok,
                'status_code' => $statusCode,
                'data' => $data,
                'raw' => $raw,
                'error' => $ok ? '' : $this->extractErrorMessage($data, 'GSTR-3B RETSAVE request failed.'),
                'error_code' => $ok ? '' : $this->extractProviderErrorCode($data),
            ];
        } catch (Throwable $e) {
            log_message('error', 'WhiteBooks GSTR-3B RETSAVE [PUT] {url} transport failure: {message}', [
                'url' => $this->maskEndpoint($endpoint),
                'message' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'Unable to connect to WhiteBooks GSTR-3B RETSAVE API: ' . $e->getMessage(),
                'error_code' => 'NETWORK',
            ];
        }
    }

    private function logRetSaveRequestDiagnostics(string $endpoint, array $headers, array $payload): void
    {
        if (! $this->retSaveDiagnosticsEnabled()) {
            return;
        }

        $urlParts = parse_url($endpoint);
        $query = [];
        parse_str((string) ($urlParts['query'] ?? ''), $query);
        $safeHeaders = [];
        foreach (['gstin', 'ret_period', 'gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $name) {
            $value = (string) ($headers[$name] ?? '');
            $safeHeaders[$name] = match ($name) {
                'gstin' => substr($value, 0, 2) . '********' . substr($value, -3),
                'ret_period' => substr($value, 0, 2) . '****',
                'state_cd' => '**',
                'ip_address', 'gst_username' => '[MASKED]',
                'txn', 'client_id' => '[HASH:' . substr(hash('sha256', $value), 0, 12) . ']',
                'client_secret' => '[REDACTED]',
                default => '[REDACTED]',
            };
        }

        log_message('info', 'WhiteBooks GSTR-3B RETSAVE request diagnostic: {diagnostics}', [
            'diagnostics' => json_encode([
                'method' => 'PUT',
                'endpoint' => (string) ($urlParts['scheme'] ?? '') . '://' . (string) ($urlParts['host'] ?? '') . (string) ($urlParts['path'] ?? ''),
                'query_parameter_names' => array_keys($query),
                'header_names' => array_keys($safeHeaders),
                'headers' => $safeHeaders,
                'gstin_matches_payload' => strtoupper(trim((string) ($headers['gstin'] ?? ''))) === strtoupper(trim((string) ($payload['gstin'] ?? ''))),
                'return_period_matches_payload' => trim((string) ($headers['ret_period'] ?? '')) === trim((string) ($payload['ret_period'] ?? '')),
                'return_period_format_valid' => preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/D', (string) ($headers['ret_period'] ?? '')) === 1,
                'state_code_matches_gstin' => substr((string) ($headers['gstin'] ?? ''), 0, 2) === (string) ($headers['state_cd'] ?? ''),
                'txn_fingerprint' => $this->retSaveTxnFingerprint((string) ($headers['txn'] ?? '')),
                'payload' => $this->redactRetSaveDiagnosticValue($payload),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    private function retSaveTxnFingerprint(string $txn): string
    {
        return $txn === '' ? '' : substr(hash('sha256', $txn), 0, 16);
    }

    private function retSaveDiagnosticSensitiveValues(array $ctx): array
    {
        $values = [
            $ctx['gstin'] ?? '',
            $ctx['email'] ?? '',
            $ctx['gst_username'] ?? $ctx['username'] ?? '',
            $ctx['ip_address'] ?? '',
            $ctx['txn'] ?? '',
            $ctx['client_id'] ?? $this->config->clientId,
            $ctx['client_secret'] ?? $this->config->clientSecret,
            $ctx['auth_token'] ?? '',
            $ctx['sek'] ?? '',
        ];

        return array_values(array_filter(array_map('strval', $values), static fn (string $value): bool => strlen($value) >= 4));
    }

    private function retSaveDiagnosticsEnabled(): bool
    {
        return in_array(strtolower(trim((string) env('GST_RETSAVE_DIAGNOSTICS', 'false'))), ['1', 'true', 'yes', 'on'], true);
    }

    private function redactRetSaveDiagnosticValue($value, string $key = '', array $sensitiveValues = [])
    {
        $sensitiveKeys = [
            'gstin', 'email', 'gst_username', 'username', 'ip_address', 'client_id', 'client_secret',
            'txn', 'pos', 'name', 'address', 'mobile_num', 'email_id', 'pan', 'auth_token', 'sek',
            'otp', 'evcotp', 'reference', 'reference_id', 'ref_id', 'refid',
        ];
        if (in_array(strtolower($key), $sensitiveKeys, true)) {
            return '[REDACTED]';
        }
        if (is_string($value)) {
            foreach ($sensitiveValues as $sensitiveValue) {
                $value = str_ireplace((string) $sensitiveValue, '[REDACTED]', $value);
            }
            return $value;
        }
        if (! is_array($value)) {
            return $value;
        }

        $redacted = [];
        foreach ($value as $childKey => $childValue) {
            $redacted[$childKey] = $this->redactRetSaveDiagnosticValue($childValue, (string) $childKey, $sensitiveValues);
        }

        return $redacted;
    }

    private function requestWhitebooksGet(string $endpoint, array $ctx, string $label): array
    {
        $blocked = $this->invalidAuthContextResult($ctx, $label);
        if ($blocked !== null) {
            return $blocked;
        }

        try {
            $client = Services::curlrequest();
            $response = $client->request('GET', $endpoint, [
                'headers' => [
                    'Accept' => 'application/json',
                    'gst_username' => (string) ($ctx['gst_username'] ?? $ctx['username'] ?? ''),
                    'state_cd' => (string) ($ctx['state_cd'] ?? ''),
                    'ip_address' => (string) ($ctx['ip_address'] ?? ''),
                    'txn' => (string) ($ctx['txn'] ?? ''),
                    'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
                    'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
                ],
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
            ]);
            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();
            $data = json_decode($raw, true);
            $data = is_array($data) ? $data : [];
            $statusCd = (string) ($data['status_cd'] ?? '');
            $ok = ($statusCode >= 200 && $statusCode < 300) && ($statusCd === '' || $statusCd === '1');
            $this->logWhitebooksRequestDiagnostic($label, 'GET', $endpoint, $ctx, $statusCode, $statusCd, $data);

            if (! $ok) {
                log_message('error', 'WhiteBooks {label} API [GET] {url} => HTTP {status}, status_cd={statusCd}, error={error}', [
                    'label' => $label,
                    'url' => $this->maskEndpoint($endpoint),
                    'status' => $statusCode,
                    'statusCd' => $statusCd,
                    'error' => $this->extractErrorMessage($data, $label . ' request failed.'),
                ]);
            }

            return [
                'ok' => $ok,
                'status_code' => $statusCode,
                'data' => $data,
                'raw' => $raw,
                'error' => $ok ? '' : $this->extractErrorMessage($data, $label . ' request failed.'),
                'error_code' => $ok ? '' : (string) ($data['error']['error_cd'] ?? $data['error']['errorCode'] ?? ''),
            ];
        } catch (Throwable $e) {
            log_message('error', 'WhiteBooks {label} API [GET] {url} transport failure: {message}', [
                'label' => $label,
                'url' => $this->maskEndpoint($endpoint),
                'message' => $e->getMessage(),
            ]);
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'Unable to connect to WhiteBooks ' . $label . ' API: ' . $e->getMessage(),
                'error_code' => 'NETWORK',
            ];
        }
    }

    public function checkReturnStatus(array $ctx, string $reference): array
    {
        $reference = trim($reference);
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        if ($reference === '' || $email === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSTATUS requires the RETSAVE refid and email.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $endpoint = trim((string) $this->config->gstr3bRetstatusEndpoint) . '?' . http_build_query([
            'gstin' => strtoupper(trim((string) ($ctx['gstin'] ?? ''))),
            'returnperiod' => trim((string) ($ctx['ret_period'] ?? '')),
            'refid' => $reference,
            'email' => $email,
        ]);

        return $this->requestWhitebooksGet($endpoint, $ctx, 'GSTR-3B RETSTATUS');
    }

    public function fetchReturnSummary(array $ctx): array
    {
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        if ($email === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-3B RETSUM email is missing.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        $endpoint = trim((string) $this->config->gstr3bRetsumEndpoint) . '?' . http_build_query([
            'gstin' => strtoupper(trim((string) ($ctx['gstin'] ?? ''))),
            'retperiod' => trim((string) ($ctx['ret_period'] ?? '')),
            'email' => $email,
        ]);

        return $this->requestWhitebooksGet($endpoint, $ctx, 'GSTR-3B RETSUM');
    }

    public function normalizeOfficialSummary(array $response): array
    {
        $summary = $this->unwrapReturnSummaryPayload($response);
        $sectionKeys = [
            'sup_details', 'inter_sup', 'itc_elg', 'inward_sup',
            'intr_ltfee', 'tx_pmt', 'eco_dtls', 'liab', 'liab_pd',
        ];
        foreach ($sectionKeys as $key) {
            if (is_array($summary[$key] ?? null)) {
                return $summary;
            }
        }

        return [];
    }

    public function buildOfficialSummarySections(array $response): array
    {
        $summary = $this->normalizeOfficialSummary($response);
        $sections = [];

        $supplyRows = [];
        $supplyDefinitions = [
            'osup_det' => '3.1(a) Outward taxable supplies (other than zero rated, nil rated and exempted)',
            'osup_zero' => '3.1(b) Outward taxable supplies (zero rated)',
            'osup_nil_exmp' => '3.1(c) Other outward supplies (nil rated, exempted)',
            'isup_rev' => '3.1(d) Inward supplies liable to reverse charge',
            'osup_nongst' => '3.1(e) Non-GST outward supplies',
        ];
        foreach ($supplyDefinitions as $key => $label) {
            if (array_key_exists($key, (array) ($summary['sup_details'] ?? []))) {
                $supplyRows[] = $this->officialTaxAmountRow(
                    $label,
                    (array) $summary['sup_details'][$key],
                    ['txval', 'iamt', 'camt', 'samt', 'csamt']
                );
            }
        }
        if (is_array($summary['sup_details']['subtotal'] ?? null)) {
            $providerTotal = $this->officialTaxAmountRow(
                'Total reported by provider',
                $summary['sup_details']['subtotal'],
                ['txval', 'iamt', 'camt', 'samt', 'csamt']
            );
            $providerTotal['is_total'] = true;
            $supplyRows[] = $providerTotal;
        }
        if ($supplyRows !== []) {
            $sections[] = $this->officialTableSection(
                '3.1',
                '3.1 Details of Outward Supplies and Inward Supplies Liable to Reverse Charge',
                $supplyRows,
                [
                    'label' => 'Nature of Supplies',
                    'txval' => 'Total Taxable Value',
                    'iamt' => 'Integrated Tax',
                    'camt' => 'Central Tax',
                    'samt' => 'State/UT Tax',
                    'csamt' => 'Cess',
                ]
            );
        }

        $ecoRows = [];
        if (array_key_exists('osup_3_1f', (array) ($summary['sup_details'] ?? []))) {
            $ecoRows[] = $this->officialTaxAmountRow(
                'Supplies notified under section 9(5)',
                (array) $summary['sup_details']['osup_3_1f'],
                ['txval', 'iamt', 'camt', 'samt', 'csamt']
            );
        }
        foreach (['eco_sup' => 'Supplies on which e-commerce operator is liable', 'eco_reg_sup' => 'Supplies made through registered e-commerce operator'] as $key => $label) {
            if (array_key_exists($key, (array) ($summary['eco_dtls'] ?? []))) {
                $ecoRows[] = $this->officialTaxAmountRow($label, (array) $summary['eco_dtls'][$key], ['txval', 'iamt', 'camt', 'samt', 'csamt']);
            }
        }
        if ($ecoRows !== []) {
            $sections[] = $this->officialTableSection(
                '3.1.1',
                '3.1.1 Supplies notified under section 9(5)',
                $ecoRows,
                [
                    'label' => 'Nature of Supplies',
                    'txval' => 'Total Taxable Value',
                    'iamt' => 'Integrated Tax',
                    'camt' => 'Central Tax',
                    'samt' => 'State/UT Tax',
                    'csamt' => 'Cess',
                ]
            );
        }

        $interRows = [];
        foreach (['unreg_details' => 'Unregistered persons', 'comp_details' => 'Composition taxpayers', 'uin_details' => 'UIN holders'] as $key => $label) {
            if (! array_key_exists($key, (array) ($summary['inter_sup'] ?? []))) {
                continue;
            }
            foreach ($this->normalizeRows($summary['inter_sup'][$key]) as $entry) {
                $interRows[] = $this->officialInterStateRow($label, $entry);
            }
        }
        if (array_key_exists('inter_sup', $summary)) {
            $sections[] = $this->officialTableSection(
                '3.2',
                '3.2 Inter-State Supplies',
                $interRows,
                ['label' => 'Recipient Type', 'pos' => 'Place of Supply', 'txval' => 'Total Taxable Value', 'iamt' => 'Integrated Tax']
            );
        }

        $itc = is_array($summary['itc_elg'] ?? null) ? $summary['itc_elg'] : [];
        $itcDefinitions = [
            'itc_avl' => ['4(A)', 'ITC Available', ['IMPG' => 'Import of goods', 'IMPS' => 'Import of services', 'ISRC' => 'Inward supplies liable to reverse charge', 'ISD' => 'Input service distributor', 'OTH' => 'All other ITC']],
            'itc_rev' => ['4(B)', 'ITC Reversed', ['RUL' => 'As per rules 42 and 43 and section 17(5)', 'OTH' => 'Others']],
            'itc_net' => ['4(C)', 'Net ITC Available', []],
            'itc_inelg' => ['4(D)', 'Ineligible ITC', ['RUL' => 'As per section 17(5)', 'OTH' => 'Others']],
        ];
        foreach ($itcDefinitions as $key => [$number, $title, $typeLabels]) {
            if (! array_key_exists($key, $itc)) {
                continue;
            }
            $source = $itc[$key];
            $rows = [];
            if ($key === 'itc_net') {
                if (is_array($source)) {
                    $netRow = $this->officialTaxAmountRow('Net ITC available', $source, ['iamt', 'camt', 'samt', 'csamt']);
                    $netRow['is_total'] = true;
                    $rows[] = $netRow;
                }
            } else {
                foreach ($this->normalizeRows($source) as $entry) {
                    $type = strtoupper(trim((string) ($entry['ty'] ?? '')));
                    $rows[] = $this->officialTaxAmountRow($typeLabels[$type] ?? ($type !== '' ? $type : 'Provider row'), $entry, ['iamt', 'camt', 'samt', 'csamt']);
                }
            }
            if ($rows !== [] || (is_array($source) && $source === [])) {
                $sections[] = $this->officialTableSection(
                    $number,
                    $number . ' ' . $title,
                    $rows,
                    ['label' => 'Details', 'iamt' => 'Integrated Tax', 'camt' => 'Central Tax', 'samt' => 'State/UT Tax', 'csamt' => 'Cess']
                );
            }
        }

        $inward = is_array($summary['inward_sup']['isup_details'] ?? null)
            ? $summary['inward_sup']['isup_details']
            : null;
        if ($inward !== null) {
            $inwardRows = [];
            foreach ($this->normalizeRows($inward) as $entry) {
                $type = strtoupper(trim((string) ($entry['ty'] ?? '')));
                $typeLabel = match ($type) {
                    'GST' => 'From composition, exempt and nil-rated suppliers',
                    'NONGST', 'NON_GST' => 'Non-GST supplies',
                    default => $type !== '' ? $type : 'Provider row',
                };
                $inwardRows[] = [
                    'label' => $typeLabel,
                    'inter' => $this->officialNumericCell($entry, ['inter', 'inter_state', 'inter_sup']),
                    'intra' => $this->officialNumericCell($entry, ['intra', 'intra_state', 'intra_sup']),
                ];
            }
            $sections[] = $this->officialTableSection(
                '5',
                '5 Exempt, Nil-Rated and Non-GST Inward Supplies',
                $inwardRows,
                ['label' => 'Nature of Supplies', 'inter' => 'Inter-State Supplies', 'intra' => 'Intra-State Supplies']
            );
        }

        $charges = is_array($summary['intr_ltfee'] ?? null) ? $summary['intr_ltfee'] : [];
        $chargeRows = [];
        foreach (['intr_details' => 'Interest', 'ltfee_details' => 'Late Fee'] as $key => $label) {
            if (array_key_exists($key, $charges) && is_array($charges[$key])) {
                $chargeRows[] = $this->officialTaxAmountRow($label, $charges[$key], ['iamt', 'camt', 'samt', 'csamt']);
            }
        }
        if ($chargeRows !== []) {
            $sections[] = $this->officialTableSection(
                '5.1',
                '5.1 Interest and Late Fee',
                $chargeRows,
                ['label' => 'Details', 'iamt' => 'Integrated Tax', 'camt' => 'Central Tax', 'samt' => 'State/UT Tax', 'csamt' => 'Cess']
            );
        }

        $payment = is_array($summary['tx_pmt'] ?? null) ? $summary['tx_pmt'] : [];
        foreach (['tx_py' => 'Tax Paid', 'adjnegliab' => 'Adjustment of Negative Liability', 'net_tax_pay' => 'Net Tax Payable'] as $key => $label) {
            if (! array_key_exists($key, $payment)) {
                continue;
            }
            $paymentRows = [];
            foreach ($this->normalizeRows($payment[$key]) as $entry) {
                foreach (['igst', 'cgst', 'sgst', 'cess'] as $head) {
                    $bucket = is_array($entry[$head] ?? null) ? $entry[$head] : [];
                    if ($bucket === []) {
                        continue;
                    }
                    $paymentRows[] = [
                        'label' => trim((string) ($entry['tran_desc'] ?? '')) ?: $label,
                        'trans_typ' => $entry['trans_typ'] ?? null,
                        'head' => strtoupper($head),
                        'tx' => $this->officialNumericCell($bucket, ['tx']),
                        'intr' => $this->officialNumericCell($bucket, ['intr']),
                        'fee' => $this->officialNumericCell($bucket, ['fee']),
                    ];
                }
            }
            if ($paymentRows !== [] || (is_array($payment[$key]) && $payment[$key] === [])) {
                $sections[] = $this->officialTableSection(
                    '6.1',
                    '6.1 Payment of Tax - ' . $label,
                    $paymentRows,
                    ['label' => 'Payment Details', 'trans_typ' => 'Transaction Type', 'head' => 'Tax Head', 'tx' => 'Tax', 'intr' => 'Interest', 'fee' => 'Late Fee']
                );
            }
        }

        $known = ['gstin', 'ret_period', 'retperiod', 'sup_details', 'inter_sup', 'itc_elg', 'inward_sup', 'intr_ltfee', 'tx_pmt', 'eco_dtls', 'status_cd', 'status_desc'];
        foreach ($summary as $key => $value) {
            if (in_array(strtolower((string) $key), $known, true) || ! is_array($value)) {
                continue;
            }
            $sections[] = $this->officialGenericSection((string) $key, $value);
        }

        return $sections;
    }

    private function officialTableSection(string $number, string $title, array $rows, array $columns): array
    {
        return ['key' => $number, 'number' => $number, 'title' => $title, 'columns' => $columns, 'rows' => $rows];
    }

    private function officialTaxAmountRow(string $label, array $source, array $fields): array
    {
        $source = is_array($source['subtotal'] ?? null) ? $source['subtotal'] : $source;
        $aliases = [
            'txval' => ['txval', 'taxable_value'],
            'iamt' => ['iamt', 'igst'],
            'camt' => ['camt', 'cgst'],
            'samt' => ['samt', 'sgst'],
            'csamt' => ['csamt', 'cess'],
        ];
        $row = ['label' => $label];
        foreach ($fields as $field) {
            $row[$field] = $this->officialNumericCell($source, $aliases[$field] ?? [$field]);
        }

        return $row;
    }

    private function officialNumericCell(array $source, array $aliases): ?float
    {
        foreach ($aliases as $alias) {
            if (array_key_exists($alias, $source) && is_numeric($source[$alias])) {
                return (float) $source[$alias];
            }
        }

        return null;
    }

    private function officialInterStateRow(string $label, array $source): array
    {
        $source = is_array($source['subtotal'] ?? null) ? $source['subtotal'] : $source;
        return [
            'label' => $label,
            'pos' => $source['pos'] ?? null,
            'txval' => $this->officialNumericCell($source, ['txval', 'taxable_value']),
            'iamt' => $this->officialNumericCell($source, ['iamt', 'igst']),
        ];
    }

    private function officialGenericSection(string $key, array $source): array
    {
        $rows = [];
        $this->flattenOfficialSummaryRows($source, $key, $rows);
        return $this->officialTableSection(
            ucwords(str_replace(['_', '-'], ' ', $key)),
            ucwords(str_replace(['_', '-'], ' ', $key)),
            $rows,
            ['field' => 'Provider Field', 'value' => 'Provider Value']
        );
    }

    private function flattenOfficialSummaryRows(array $payload, string $path, array &$rows): void
    {
        foreach ($payload as $key => $value) {
            $field = is_int($key) ? $path . '[' . ($key + 1) . ']' : ($path === '' ? (string) $key : $path . '.' . $key);
            if (is_array($value)) {
                $this->flattenOfficialSummaryRows($value, $field, $rows);
                continue;
            }
            if ($value === null || is_object($value) || is_resource($value)) {
                continue;
            }
            $rows[] = ['field' => $field, 'value' => $value];
        }
    }

    public function offsetReturn(array $ctx, array $payload): array
    {
        $endpoint = trim((string) $this->config->offsetGstr3bEndpoint);
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        if ($endpoint === '' || $email === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => $endpoint === ''
                    ? 'GSTR-3B RETOFFSET endpoint is not configured.'
                    : 'GSTR-3B RETOFFSET email is missing.',
                'error_code' => $endpoint === '' ? 'CONFIG' : 'INVALID_CONTEXT',
            ];
        }

        $endpoint .= (str_contains($endpoint, '?') ? '&' : '?') . http_build_query(['email' => $email]);
        $requestContext = [
            'gstin' => strtoupper(trim((string) ($ctx['gstin'] ?? ''))),
            'ret_period' => trim((string) ($ctx['ret_period'] ?? '')),
            'gst_username' => (string) ($ctx['gst_username'] ?? $ctx['username'] ?? ''),
            'state_cd' => (string) ($ctx['state_cd'] ?? ''),
            'ip_address' => (string) ($ctx['ip_address'] ?? ''),
            'txn' => (string) ($ctx['txn'] ?? ''),
            'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
            'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
        ];

        return $this->requestWhitebooksJson('PUT', $endpoint, $requestContext, $payload, 'GSTR-3B RETOFFSET', true);
    }

    public function fileReturn(array $ctx, array $finalRetsum, string $evcOtp): array
    {
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $pan = strtoupper(trim((string) ($ctx['pan'] ?? '')));
        $otp = trim($evcOtp);
        if ($email === '' || $gstin === '' || $pan === '' || $otp === '') {
            return $this->flowFailure('RETEVCFILE', [
                'error' => 'Direct WhiteBooks RETEVCFILE requires email, gstin, pan, and evcotp.',
                'error_code' => 'INVALID_CONTEXT',
                'status_code' => 422,
            ]);
        }
        if ($finalRetsum === [] || $this->normalizeOfficialSummary($finalRetsum) === []) {
            return $this->flowFailure('RETEVCFILE', [
                'error' => 'A valid final WhiteBooks GSTR-3B RETSUM is required for RETEVCFILE.',
                'error_code' => 'INVALID_RETSUM_PAYLOAD',
                'status_code' => 422,
            ]);
        }

        if ($finalRetsum === [] || $this->normalizeOfficialSummary($finalRetsum) === []) {
            return $this->flowFailure('RETEVCFILE', [
                'error' => 'A valid final WhiteBooks GSTR-3B RETSUM is required for RETEVCFILE.',
                'error_code' => 'INVALID_RETSUM_PAYLOAD',
                'status_code' => 422,
            ]);
        }

        $endpoint = trim((string) $this->config->fileGstr3bEndpoint) . '?' . http_build_query([
            'email' => $email,
            'pan' => $pan,
            'evcotp' => $otp,
        ]);

        return $this->requestWhitebooksRetEvcFile($endpoint, $ctx, $finalRetsum);
    }

    private function requestWhitebooksRetEvcFile(string $endpoint, array $ctx, array $payload): array
    {
        $blocked = $this->invalidAuthContextResult($ctx, 'GSTR-3B EVC FILE');
        if ($blocked !== null) {
            return $blocked;
        }

        try {
            $client = Services::curlrequest();
            $response = $client->request('POST', $endpoint, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'gstin' => (string) ($ctx['gstin'] ?? ''),
                    'ret_period' => (string) ($ctx['ret_period'] ?? ''),
                    'gst_username' => (string) ($ctx['gst_username'] ?? $ctx['username'] ?? ''),
                    'state_cd' => (string) ($ctx['state_cd'] ?? ''),
                    'ip_address' => (string) ($ctx['ip_address'] ?? ''),
                    'txn' => (string) ($ctx['txn'] ?? ''),
                    'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
                    'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
                ],
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
                'json' => $payload,
            ]);
            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();
            $data = json_decode($raw, true);
            $data = is_array($data) ? $data : [];
            $statusCd = (string) ($data['status_cd'] ?? '');
            $ok = ($statusCode >= 200 && $statusCode < 300) && ($statusCd === '' || $statusCd === '1');

            return [
                'ok' => $ok,
                'status_code' => $statusCode,
                'data' => $data,
                'raw' => $raw,
                'error' => $ok ? '' : $this->extractErrorMessage($data, 'GSTR-3B RETEVCFILE request failed.'),
                'error_code' => $ok ? '' : (string) ($data['error']['error_cd'] ?? $data['error']['errorCode'] ?? ''),
            ];
        } catch (Throwable) {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'Unable to connect to WhiteBooks GSTR-3B RETEVCFILE API. The OTP value was not recorded.',
                'error_code' => 'NETWORK',
            ];
        }
    }

    private function flowFailure(string $step, array $result): array
    {
        return [
            'ok' => false,
            'step' => $step,
            'status_code' => (int) ($result['status_code'] ?? 502),
            'data' => is_array($result['data'] ?? null) ? $result['data'] : [],
            'raw' => (string) ($result['raw'] ?? ''),
            'error' => (string) ($result['error'] ?? ($step . ' failed.')),
            'error_code' => (string) ($result['error_code'] ?? ($step . '_FAILED')),
        ];
    }

    private function extractFirstValue($payload, array $keys): string
    {
        if (! is_array($payload)) {
            return '';
        }

        foreach ($payload as $key => $value) {
            if (in_array(strtolower((string) $key), array_map('strtolower', $keys), true) && is_scalar($value)) {
                $candidate = trim((string) $value);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
            if (is_array($value)) {
                $candidate = $this->extractFirstValue($value, $keys);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
        }

        return '';
    }

    private function derivePan(string $gstin): string
    {
        $gstin = strtoupper(trim($gstin));
        return strlen($gstin) === 15 ? substr($gstin, 2, 10) : '';
    }

    public function fetchLedgerBalances(array $ctx): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        $userId = (int) ($ctx['user_id'] ?? 0);
        $partyId = (int) ($ctx['party_id'] ?? 0);

        if (
            $gstin === ''
            || $email === ''
            || ! preg_match('/^(0[1-9]|1[0-2])(\d{4})$/D', $returnPeriod, $matches)
            || ! checkdate((int) $matches[1], 1, (int) $matches[2])
        ) {
            return [
                'ok' => false,
                'data' => [],
                'balances' => $this->extractLedgerBalances([]),
                'status_code' => 422,
                'raw' => '',
                'error' => 'GSTR-3B LEDGER balance fetch requires a valid GSTIN, ret_period (MMYYYY), and email.',
                'error_code' => 'INVALID_CONTEXT',
            ];
        }

        if ($userId > 0 && $partyId > 0) {
            $saved = $this->ledgerBalanceService->loadSavedBalances(
                $userId,
                $partyId,
                $gstin,
                $returnPeriod,
                86400,
                (string) $this->config->clientId
            );
            if (($saved['found'] ?? false) && ($saved['fresh'] ?? false)) {
                return [
                    'ok' => (bool) ($saved['ok'] ?? false),
                    'cash_ok' => (bool) ($saved['cash_ok'] ?? false),
                    'itc_ok' => (bool) ($saved['itc_ok'] ?? false),
                    'data' => [
                        'cash' => $saved['data']['cash'] ?? [],
                        'itc' => $saved['data']['itc'] ?? [],
                    ],
                    'balances' => $this->extractLedgerBalances([
                        'cash' => $saved['data']['cash'] ?? [],
                        'itc' => $saved['data']['itc'] ?? [],
                    ]),
                    'status_code' => 200,
                    'raw' => '',
                    'error' => '',
                    'error_code' => '',
                    'date_range' => $saved['date_range'] ?? [],
                ];
            }
        }

        $registrationDate = trim((string) ($ctx['registration_date'] ?? ''));
        if ($registrationDate === '') {
            $registrationDateResult = $this->ledgerBalanceService->resolveRegistrationDate($gstin);
            if ($registrationDateResult['ok'] ?? false) {
                $registrationDate = (string) ($registrationDateResult['date'] ?? '');
            }
        }
        $ledger = $this->ledgerBalanceService->fetch(
            $gstin,
            $returnPeriod,
            $email,
            $ctx,
            $registrationDate !== '' ? $registrationDate : null
        );
        if ($userId > 0 && $partyId > 0) {
            $this->ledgerBalanceService->persistSuccessfulBalances(
                $userId,
                $partyId,
                $gstin,
                $returnPeriod,
                $ledger,
                (string) $this->config->clientId
            );
        }
        $cashResponse = is_array($ledger['cash'] ?? null) ? $ledger['cash'] : [];
        $itcResponse = is_array($ledger['itc'] ?? null) ? $ledger['itc'] : [];

        $payload = [
            'cash' => is_array($cashResponse['data'] ?? null) ? $cashResponse['data'] : [],
            'itc' => is_array($itcResponse['data'] ?? null) ? $itcResponse['data'] : [],
        ];
        $missingAmounts = $this->missingLedgerBalanceAmounts($payload);
        $cashOk = (bool) ($cashResponse['success'] ?? false)
            && ! array_filter($missingAmounts, static fn (string $field): bool => str_starts_with($field, 'cash.'));
        $itcOk = (bool) ($itcResponse['success'] ?? false)
            && ! array_filter($missingAmounts, static fn (string $field): bool => str_starts_with($field, 'itc.'));
        $ok = $cashOk && $itcOk;
        $providerFailed = ! (bool) ($cashResponse['success'] ?? false) || ! (bool) ($itcResponse['success'] ?? false);
        $error = $ok
            ? ''
            : ($providerFailed
                ? trim(
                    (string) ($cashResponse['success'] ?? false ? '' : ('CASH: ' . (string) ($cashResponse['error'] ?? ''))) . ' '
                    . (string) ($itcResponse['success'] ?? false ? '' : ('ITC: ' . (string) ($itcResponse['error'] ?? ''))),
                    ' '
                )
                : 'Required closing cash or opening ITC ledger amounts are missing or invalid: ' . implode(', ', $missingAmounts));

        return [
            'ok' => $ok,
            'cash_ok' => $cashOk,
            'itc_ok' => $itcOk,
            'data' => $payload,
            'balances' => $this->extractLedgerBalances($payload),
            'status_code' => (int) ($ledger['status_code'] ?? 0),
            'raw' => (string) ($ledger['raw'] ?? ''),
            'date_range' => $ledger['date_range'] ?? [],
            'error' => $error,
            'error_code' => $ok ? '' : ($providerFailed ? 'LEDGER_FETCH_FAILED' : 'LEDGER_BALANCE_UNAVAILABLE'),
        ];
    }

    public function withLedgerBalances(array $dataset, array $payload): array
    {
        return $this->applyLedgerBalancesToDataset($dataset, $payload);
    }

    public function refreshDatasetFromTables(array $dataset): array
    {
        $tables = [];
        foreach ((array) ($dataset['sections'] ?? []) as $section) {
            foreach ((array) ($section['tables'] ?? []) as $table) {
                $tableId = (string) ($table['id'] ?? '');
                if ($tableId !== '') {
                    $tables[$tableId] = is_array($table) ? $table : [];
                }
            }
        }

        if ($tables === []) {
            return $dataset;
        }

        $summary = is_array($dataset['summary'] ?? null) ? $dataset['summary'] : [];
        $supDetails = $this->tableRows($tables, 'g3b-table-31');
        $interSup = $this->tableRows($tables, 'g3b-table-32');
        $itc = [
            'available' => $this->tableRows($tables, 'g3b-table-4a'),
            'reversed' => $this->tableRows($tables, 'g3b-table-4b'),
            'net' => $this->tableRows($tables, 'g3b-table-4c'),
            'ineligible' => $this->tableRows($tables, 'g3b-table-4d'),
        ];
        $inwardSup = $this->tableRows($tables, 'g3b-table-5');
        $interest = $this->tableRows($tables, 'g3b-table-interest');
        $payments = [
            'tax_payment' => $this->tableRows($tables, 'g3b-table-payment-tax'),
            'liability_adjustments' => $this->tableRows($tables, 'g3b-table-payment-adjustments'),
            'net_tax_payable' => $this->tableRows($tables, 'g3b-table-payment-net'),
        ];
        $ecommerce = [];

        $totalTaxableValue = $this->sumByKey($supDetails, 'taxable_value');
        $totalIgst = $this->sumByKey($supDetails, 'igst');
        $totalCgst = $this->sumByKey($supDetails, 'cgst');
        $totalSgst = $this->sumByKey($supDetails, 'sgst');
        $totalCess = $this->sumByKey($supDetails, 'cess');
        $totalOutputTax = $totalIgst + $totalCgst + $totalSgst + $totalCess;
        $totalItcAvailable = $this->sumTaxTable($itc['available']);
        $itcReversed = $this->sumTaxTable($itc['reversed']);
        $netItc = $this->sumTaxTable($itc['net']);
        $ineligibleItc = $this->sumTaxTable($itc['ineligible']);
        $interestTotal = $this->sumByKey($interest, 'interest_amount');
        $lateFeeTotal = $this->sumByKey($interest, 'late_fee_amount');
        $interestLateFee = $interestTotal + $lateFeeTotal;
        $rcmPayable = $this->findRowAmount($supDetails, 'Reverse charge supplies', 'igst')
            + $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cgst')
            + $this->findRowAmount($supDetails, 'Reverse charge supplies', 'sgst')
            + $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cess');
        $taxPayable = $this->sumTaxTable($payments['net_tax_payable']);
        if ($taxPayable <= 0) {
            $taxPayable = $this->sumByKey($payments['tax_payment'], 'tax');
        }
        $taxPaid = $this->sumByKey($payments['tax_payment'], 'tax');
        $openingCashLedger = (float) ($summary['opening_cash_ledger'] ?? 0.0);
        $openingCreditLedger = (float) ($summary['opening_credit_ledger'] ?? 0.0);
        $grossPayableBeforeLedgers = max(0.0, ($totalOutputTax + $interestLateFee) - $netItc);
        $payableAfterLedgers = max(0.0, $grossPayableBeforeLedgers - $openingCashLedger - $openingCreditLedger);
        $pendingLiability = max(0, ($taxPayable + $interestLateFee) - ($taxPaid + $this->sumTaxTable($payments['liability_adjustments'])));

        $summary['filing_status'] = $payableAfterLedgers > 0 ? 'Action' : 'Ready';
        $summary['total_taxable_value'] = $totalTaxableValue;
        $summary['total_output_tax'] = $totalOutputTax;
        $summary['total_igst'] = $totalIgst;
        $summary['total_cgst'] = $totalCgst;
        $summary['total_sgst'] = $totalSgst;
        $summary['total_cess'] = $totalCess;
        $summary['total_itc_available'] = $totalItcAvailable;
        $summary['itc_reversed'] = $itcReversed;
        $summary['net_itc'] = $netItc;
        $summary['ineligible_itc'] = $ineligibleItc;
        $summary['net_tax_liability'] = max(0, $totalOutputTax - $netItc);
        $summary['tax_payable'] = $taxPayable;
        $summary['tax_paid'] = $taxPaid;
        $summary['pending_liability'] = $pendingLiability;
        $summary['net_cash'] = max(0, $taxPaid - $netItc);
        $summary['interest_late_fee'] = $interestLateFee;
        $summary['total_interest'] = $interestTotal;
        $summary['total_late_fee'] = $lateFeeTotal;
        $summary['rcm_payable'] = $rcmPayable;
        $summary['rcm_heads'] = [
            'igst' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'igst'),
            'cgst' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cgst'),
            'sgst' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'sgst'),
            'cess' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cess'),
        ];
        $summary['opening_cash_ledger'] = $openingCashLedger;
        $summary['opening_credit_ledger'] = $openingCreditLedger;
        $summary['gross_payable_before_ledgers'] = $grossPayableBeforeLedgers;
        $summary['payable_after_ledgers'] = $payableAfterLedgers;
        $summary['interstate_taxable_value'] = $this->sumByKey($interSup, 'taxable_value');
        $summary['ecommerce_taxable_value'] = $this->sumByKey($ecommerce, 'taxable_value');

        $dataset['summary'] = $summary;
        $dataset['sections'] = $this->buildSections(
            $summary,
            $supDetails,
            $interSup,
            $itc,
            $inwardSup,
            $interest,
            $payments,
            $ecommerce,
            is_array($dataset['analytics'] ?? null) ? $dataset['analytics'] : ['charts' => []]
        );
        $dataset['overview_cards'] = $this->buildOverviewCards($summary);
        $dataset['summary_groups'] = $this->buildSummaryGroups($summary, $payments, $itc, $interSup);
        $dataset['section_cards'] = $this->buildSectionCards((array) ($dataset['sections'] ?? []));
        $dataset['index_rows'] = $this->buildIndexRows($summary, (array) ($dataset['sections'] ?? []));
        $dataset['workflow'] = $this->buildWorkflow($summary, $payments, ['retsum_ok' => true]);
        $dataset['analytics'] = $this->buildAnalytics($summary, $supDetails, $payments, $itc, $interest, $ecommerce);
        $dataset['has_data'] = $this->hasSectionData((array) ($dataset['sections'] ?? []));

        return $dataset;
    }

    private function applyLedgerBalancesToDataset(array $dataset, array $payload): array
    {
        if ($payload === []) {
            return $dataset;
        }

        $summary = is_array($dataset['summary'] ?? null) ? $dataset['summary'] : [];
        $balances = $this->extractLedgerBalances($payload);
        $breakdown = $this->extractLedgerHeadBreakdown($payload);
        $summary['opening_cash_ledger'] = $balances['opening_cash_ledger'];
        $summary['opening_credit_ledger'] = $balances['opening_credit_ledger'];
        $summary['opening_cash_ledger_heads'] = $breakdown['cash'];
        $summary['opening_credit_ledger_heads'] = $breakdown['credit'];
        $dataset['summary'] = $summary;

        return $dataset;
    }

    public function emptyDashboardDataset(string $returnPeriod, string $gstin = ''): array
    {
        $periodLabel = $this->formatReturnPeriodLabel($returnPeriod);

        return [
            'summary' => [
                'period' => $periodLabel,
                'generated_on' => date('d M Y, h:i A'),
                'filing_window' => 'Awaiting GST provider data sync',
                'filing_status' => 'Awaiting data',
                'gstin' => $gstin,
                'total_taxable_value' => 0.0,
                'total_output_tax' => 0.0,
                'total_igst' => 0.0,
                'total_cgst' => 0.0,
                'total_sgst' => 0.0,
                'total_cess' => 0.0,
                'total_itc_available' => 0.0,
                'net_itc' => 0.0,
                'net_tax_liability' => 0.0,
                'tax_payable' => 0.0,
                'tax_paid' => 0.0,
                'pending_liability' => 0.0,
                'net_cash' => 0.0,
                'interest_late_fee' => 0.0,
                'total_interest' => 0.0,
                'total_late_fee' => 0.0,
                'rcm_payable' => 0.0,
                'rcm_heads' => $this->emptyTaxHeadAmounts(),
                'opening_cash_ledger' => 0.0,
                'opening_credit_ledger' => 0.0,
                'opening_cash_ledger_heads' => $this->emptyCashLedgerHeadBreakdown(),
                'opening_credit_ledger_heads' => $this->emptyTaxHeadAmounts(),
                'gross_payable_before_ledgers' => 0.0,
                'payable_after_ledgers' => 0.0,
            ],
            'available_periods' => [$periodLabel],
            'overview_cards' => [],
            'summary_groups' => [],
            'section_cards' => $this->sectionCards(),
            'alerts' => [
                ['icon' => 'bi-shield-check', 'tone' => 'positive', 'title' => 'Secure rendering', 'text' => 'The dashboard shows normalized presentation data only and never prints raw provider payloads.'],
                ['icon' => 'bi-arrow-repeat', 'tone' => 'warning', 'title' => 'Provider sync pending', 'text' => 'We could not load statement values for this period yet. Retry once GST authentication and provider access are ready.'],
                ['icon' => 'bi-layout-text-window-reverse', 'tone' => 'neutral', 'title' => 'Workflow preserved', 'text' => 'The redesign keeps the existing GST routes, authentication flow, and filing boundaries unchanged.'],
            ],
            'workflow' => [
                ['title' => 'GST authentication', 'detail' => 'Use the existing party authentication workflow before retrying the return fetch.', 'status' => 'Review'],
                ['title' => 'Statement sync', 'detail' => 'GSTR-3B tables and summaries populate automatically once the provider returns structured data.', 'status' => 'Review'],
                ['title' => 'Review dashboard', 'detail' => 'Enterprise index tables, drilldowns, exports, and analytics remain available once data lands.', 'status' => 'Available'],
            ],
            'index_rows' => $this->emptyIndexRows(),
            'analytics' => ['charts' => []],
            'sections' => $this->emptySections(),
            'has_data' => false,
        ];
    }

    private function requestConfiguredEndpoint(string $method, string $endpoint, array $ctx, array $payload, string $missingMessage, string $label): array
    {
        $blocked = $this->invalidAuthContextResult($ctx, $label);
        if ($blocked !== null) {
            return $blocked;
        }

        $endpoint = trim($endpoint);
        if ($endpoint === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => $missingMessage,
                'error_code' => 'CONFIG',
            ];
        }

        return $this->requestJson($method, $endpoint, $ctx, $payload, $label);
    }

    private function invalidAuthContextResult(array $ctx, string $label): ?array
    {
        if (! array_key_exists('auth_valid', $ctx) || $ctx['auth_valid'] === true) {
            return null;
        }

        return [
            'ok' => false,
            'status_code' => 401,
            'data' => [],
            'raw' => '',
            'error' => (string) ($ctx['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.'),
            'error_code' => (string) ($ctx['context_error_code'] ?? 'GST_AUTH_REQUIRED'),
            'step' => $label,
        ];
    }

    private function logWhitebooksRequestDiagnostic(string $label, string $method, string $endpoint, array $ctx, int $statusCode, string $statusCd, array $data): void
    {
        $clientId = (string) ($ctx['client_id'] ?? $this->config->clientId);
        $clientSecret = (string) ($ctx['client_secret'] ?? $this->config->clientSecret);
        $matchesConfiguredPair = $clientId !== ''
            && $clientSecret !== ''
            && hash_equals($this->config->clientId, $clientId)
            && hash_equals($this->config->clientSecret, $clientSecret);
        $maskedClientId = $clientId === ''
            ? '[empty]'
            : (strlen($clientId) <= 6
                ? str_repeat('*', strlen($clientId))
                : substr($clientId, 0, 3) . str_repeat('*', strlen($clientId) - 6) . substr($clientId, -3));
        $parts = parse_url($endpoint);
        $isSuccess = $statusCode >= 200 && $statusCode < 300 && ($statusCd === '' || $statusCd === '1');

        log_message($isSuccess ? 'info' : 'error', 'WhiteBooks request context/result: {diagnostic}', [
            'diagnostic' => json_encode([
                'label' => $label,
                'method' => strtoupper($method),
                'endpoint' => (string) ($parts['scheme'] ?? '') . '://' . (string) ($parts['host'] ?? '') . (string) ($parts['path'] ?? ''),
                'party_id' => (int) ($ctx['party_id'] ?? 0),
                'gstin_masked' => $this->maskGstin((string) ($ctx['gstin'] ?? '')),
                'context_source' => (string) ($ctx['context_source'] ?? 'caller_context'),
                'auth_valid' => $ctx['auth_valid'] ?? null,
                'credential_source' => $matchesConfiguredPair ? $this->config->clientCredentialSource : 'request_context_override_or_mismatch',
                'client_id_masked' => $maskedClientId,
                'client_secret_present' => $clientSecret !== '',
                'developer_email_source' => $this->config->emailCredentialSource,
                'developer_email_present' => trim($this->config->email) !== '',
                'response' => [
                    'http_status' => $statusCode,
                    'status_cd' => $statusCd,
                    'error_code' => $this->sanitizeProviderDiagnostic($this->extractProviderErrorCode($data)),
                    'message' => $this->sanitizeProviderDiagnostic($this->extractErrorMessage($data, '')),
                ],
            ], JSON_UNESCAPED_SLASHES),
        ]);
    }

    private function maskGstin(string $gstin): string
    {
        $gstin = strtoupper(trim($gstin));
        if ($gstin === '') {
            return '[empty]';
        }

        return substr($gstin, 0, 2) . '**********' . substr($gstin, -3);
    }

    private function requestJson(string $method, string $endpoint, array $ctx, array $jsonBody, string $label): array
    {
        $blocked = $this->invalidAuthContextResult($ctx, $label);
        if ($blocked !== null) {
            return $blocked;
        }

        try {
            $client = Services::curlrequest();
            $response = $client->request($method, $endpoint, [
                'headers' => $this->buildHeaders($ctx),
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
                'json' => $jsonBody,
            ]);

            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();
            $data = json_decode($raw, true);
            if (! is_array($data)) {
                $data = [];
            }

            $statusCd = (string) ($data['status_cd'] ?? '');
            $ok = ($statusCode >= 200 && $statusCode < 300) && ($statusCd === '' || $statusCd === '1');

            if (! $ok) {
                log_message(
                    'error',
                    'GST managed {label} API [{method}] {url} => HTTP {status}, status_cd={statusCd}, error={error}',
                    [
                        'label'    => $label,
                        'method'   => $method,
                        'url'      => $this->maskEndpoint($endpoint),
                        'status'   => $statusCode,
                        'statusCd' => $statusCd,
                        'error'    => $this->extractErrorMessage($data, $label . ' request failed.'),
                    ]
                );
            }

            return [
                'ok' => $ok,
                'status_code' => $statusCode,
                'data' => $data,
                'raw' => $raw,
                'error' => $ok ? '' : $this->extractErrorMessage($data, $label . ' request failed.'),
                'error_code' => $ok ? '' : (string) ($data['error']['error_cd'] ?? ''),
            ];
        } catch (Throwable $e) {
            log_message(
                'error',
                'GST managed {label} API [{method}] {url} transport failure: {message}',
                [
                    'label' => $label,
                    'method' => $method,
                        'url' => $this->maskEndpoint($endpoint),
                    'message' => $e->getMessage(),
                ]
            );

            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'Unable to connect to GSTCafe managed ' . $label . ' API: ' . $e->getMessage(),
                'error_code' => 'NETWORK',
            ];
        }
    }

    private function buildDashboardDataset(array $payload, string $returnPeriod, string $gstin, array $flags): array
    {
        $structured = $this->extractStructuredPayload($payload);
        if ($structured === []) {
            return $this->emptyDashboardDataset($returnPeriod, $gstin);
        }

        $supDetails = $this->normalizeSupDetails($structured['sup_details'] ?? []);
        $interSup = $this->normalizeInterSup($structured['inter_sup'] ?? []);
        $itc = $this->normalizeItc($structured['itc_elg'] ?? []);
        $inwardSup = $this->normalizeInwardSup($structured['inward_sup'] ?? []);
        $payments = $this->normalizePaymentData($structured['tx_pmt'] ?? []);
        $interest = $this->normalizeInterestLateFee($structured['intr_ltfee'] ?? [], $payments);
        $ecommerce = $this->normalizeEcommerce($structured['eco_dtls'] ?? []);

        $summary = $this->buildSummary($returnPeriod, $gstin, $supDetails, $itc, $interest, $payments, $interSup, $ecommerce, $flags);
        $analytics = $this->buildAnalytics($summary, $supDetails, $payments, $itc, $interest, $ecommerce);
        $sections = $this->buildSections($summary, $supDetails, $interSup, $itc, $inwardSup, $interest, $payments, $ecommerce, $analytics);

        return [
            'summary' => $summary,
            'available_periods' => [$summary['period']],
            'overview_cards' => $this->buildOverviewCards($summary),
            'summary_groups' => $this->buildSummaryGroups($summary, $payments, $itc, $interSup),
            'section_cards' => $this->buildSectionCards($sections),
            'alerts' => $this->buildAlerts($structured, $flags),
            'workflow' => $this->buildWorkflow($summary, $payments, $flags),
            'index_rows' => $this->buildIndexRows($summary, $sections),
            'analytics' => $analytics,
            'sections' => $sections,
            'has_data' => $this->hasSectionData($sections),
        ];
    }

    private function extractStructuredPayload(array $payload): array
    {
        foreach (['data', 'result', 'ret', 'ret_data'] as $key) {
            if (isset($payload[$key]) && is_array($payload[$key])) {
                $candidate = $this->extractStructuredPayload($payload[$key]);
                if ($candidate !== []) {
                    return $candidate;
                }
            }
        }

        $requiredKeys = ['sup_details', 'inter_sup', 'itc_elg', 'inward_sup', 'intr_ltfee', 'tx_pmt', 'eco_dtls'];
        $found = [];
        foreach ($requiredKeys as $key) {
            if (array_key_exists($key, $payload)) {
                $found[$key] = is_array($payload[$key]) ? $payload[$key] : [];
            }
        }

        return count($found) >= 2 ? $found : [];
    }

    private function buildSavePayload(array $rawPayload, string $gstin, string $returnPeriod): array
    {
        $structured = $this->extractStructuredPayload($rawPayload);
        if ($structured === []) {
            return [];
        }

        $savePayload = [
            'gstin' => $gstin,
            'ret_period' => $returnPeriod,
            'sup_details' => $this->buildSaveSupDetails($structured['sup_details'] ?? []),
            'inter_sup' => $this->buildSaveInterSup($structured['inter_sup'] ?? []),
            'itc_elg' => $this->buildSaveItcElg($structured['itc_elg'] ?? []),
            'inward_sup' => $this->buildSaveInwardSup($structured['inward_sup'] ?? []),
            'intr_ltfee' => $this->buildSaveInterestLateFee($structured['intr_ltfee'] ?? []),
        ];

        $ecoDetails = $this->buildSaveEcoDetails($structured['eco_dtls'] ?? []);
        if ($ecoDetails !== []) {
            $savePayload['eco_dtls'] = $ecoDetails;
        }

        return $savePayload;
    }

    private function tableRows(array $tablesById, string $tableId): array
    {
        $table = $tablesById[$tableId] ?? [];
        return is_array($table['rows'] ?? null) ? $table['rows'] : [];
    }

    private function taxRowByNature(array $rows, string $nature): array
    {
        foreach ($rows as $row) {
            if (strcasecmp(trim((string) ($row['nature'] ?? '')), $nature) === 0) {
                return [
                    'txval' => $this->toFloat($row['taxable_value'] ?? 0),
                    'iamt' => $this->toFloat($row['igst'] ?? 0),
                    'camt' => $this->toFloat($row['cgst'] ?? 0),
                    'samt' => $this->toFloat($row['sgst'] ?? 0),
                    'csamt' => $this->toFloat($row['cess'] ?? 0),
                ];
            }
        }

        return ['txval' => 0.0, 'iamt' => 0.0, 'camt' => 0.0, 'samt' => 0.0, 'csamt' => 0.0];
    }

    private function taxRowByNatureAliases(array $rows, array $aliases, array $fields = ['txval', 'iamt', 'camt', 'samt', 'csamt']): array
    {
        $expected = array_values(array_filter(array_map([$this, 'normalizeIdentifier'], $aliases)));
        foreach ($rows as $row) {
            $nature = $this->normalizeIdentifier(trim((string) ($row['nature'] ?? '')));
            if ($nature !== '' && in_array($nature, $expected, true)) {
                $taxAmounts = [
                    'txval' => $this->toFloat($row['taxable_value'] ?? 0),
                    'iamt' => $this->toFloat($row['igst'] ?? 0),
                    'camt' => $this->toFloat($row['cgst'] ?? 0),
                    'samt' => $this->toFloat($row['sgst'] ?? 0),
                    'csamt' => $this->toFloat($row['cess'] ?? 0),
                ];
                return array_intersect_key($taxAmounts, array_flip($fields));
            }
        }

        return array_fill_keys($fields, 0.0);
    }

    private function interSupRowsByRecipient(array $rows, string $recipientType): array
    {
        $result = [];
        foreach ($rows as $row) {
            if (strcasecmp(trim((string) ($row['recipient_type'] ?? '')), $recipientType) !== 0) {
                continue;
            }

            $result[] = [
                'pos' => trim((string) ($row['place_of_supply'] ?? '')),
                'txval' => $this->toFloat($row['taxable_value'] ?? 0),
                'iamt' => $this->toFloat($row['igst'] ?? ($row['tax_amount'] ?? 0)),
            ];
        }

        return $result;
    }

    private function itcRowsForTypes(array $rows, array $labelMap): array
    {
        $result = [];
        foreach ($labelMap as $label => $type) {
            $matched = [];
            foreach ($rows as $row) {
                if (strcasecmp(trim((string) ($row['description'] ?? '')), $label) === 0) {
                    $matched = $row;
                    break;
                }
            }

            $result[] = [
                'ty' => $type,
                'iamt' => $this->toFloat($matched['igst'] ?? 0),
                'camt' => $this->toFloat($matched['cgst'] ?? 0),
                'samt' => $this->toFloat($matched['sgst'] ?? 0),
                'csamt' => $this->toFloat($matched['cess'] ?? 0),
            ];
        }

        return $result;
    }

    private function buildSaveItcRowsFromTable(array $rows, array $typeAliases): array
    {
        $result = [];
        foreach ($typeAliases as $type => $aliases) {
            $matched = $this->findItcTableRowByAliases($rows, (array) $aliases);
            $result[] = [
                'ty' => $type,
                'iamt' => $this->toFloat($matched['igst'] ?? 0),
                'camt' => $this->toFloat($matched['cgst'] ?? 0),
                'samt' => $this->toFloat($matched['sgst'] ?? 0),
                'csamt' => $this->toFloat($matched['cess'] ?? 0),
            ];
        }

        return $result;
    }

    private function findItcTableRowByAliases(array $rows, array $aliases): array
    {
        $expected = array_values(array_filter(array_map([$this, 'normalizeIdentifier'], $aliases)));
        foreach ($rows as $row) {
            $description = $this->normalizeIdentifier(trim((string) ($row['description'] ?? '')));
            if ($description !== '' && in_array($description, $expected, true)) {
                return is_array($row) ? $row : [];
            }
        }

        return [];
    }

    private function calculateItcNetTotals(array $availableRows, array $reversalRows): array
    {
        return [
            'iamt' => max(0.0, $this->sumTaxHeadFromTypedRows($availableRows, 'iamt') - $this->sumTaxHeadFromTypedRows($reversalRows, 'iamt')),
            'camt' => max(0.0, $this->sumTaxHeadFromTypedRows($availableRows, 'camt') - $this->sumTaxHeadFromTypedRows($reversalRows, 'camt')),
            'samt' => max(0.0, $this->sumTaxHeadFromTypedRows($availableRows, 'samt') - $this->sumTaxHeadFromTypedRows($reversalRows, 'samt')),
            'csamt' => max(0.0, $this->sumTaxHeadFromTypedRows($availableRows, 'csamt') - $this->sumTaxHeadFromTypedRows($reversalRows, 'csamt')),
        ];
    }

    private function sumTaxHeadFromTypedRows(array $rows, string $key): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            $sum += $this->toFloat($row[$key] ?? 0);
        }

        return $sum;
    }

    private function firstItcTotals(array $rows): array
    {
        $row = $rows[0] ?? [];
        return [
            'iamt' => $this->toFloat($row['igst'] ?? 0),
            'camt' => $this->toFloat($row['cgst'] ?? 0),
            'samt' => $this->toFloat($row['sgst'] ?? 0),
            'csamt' => $this->toFloat($row['cess'] ?? 0),
        ];
    }

    private function inwardSupplyRow(array $rows, string $label, string $type): array
    {
        foreach ($rows as $row) {
            if (strcasecmp(trim((string) ($row['supply_type'] ?? '')), $label) === 0) {
                return [
                    'ty' => $type,
                    'inter' => $this->toFloat($row['inter_state'] ?? 0),
                    'intra' => $this->toFloat($row['intra_state'] ?? 0),
                ];
            }
        }

        return ['ty' => $type, 'inter' => 0.0, 'intra' => 0.0];
    }

    private function interestRowsToTaxTotals(array $rows, string $valueKey): array
    {
        $map = [
            'Integrated Tax' => 'iamt',
            'Central Tax' => 'camt',
            'State/UT Tax' => 'samt',
            'Cess' => 'csamt',
        ];
        $totals = ['iamt' => 0.0, 'camt' => 0.0, 'samt' => 0.0, 'csamt' => 0.0];

        foreach ($rows as $row) {
            $taxHead = trim((string) ($row['tax_head'] ?? ''));
            $target = $map[$taxHead] ?? null;
            if ($target === null) {
                continue;
            }

            $totals[$target] = $this->toFloat($row[$valueKey] ?? 0);
        }

        return $totals;
    }

    private function buildSaveSupDetails($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        $keys = ['osup_det', 'osup_zero', 'osup_nil_exmp', 'isup_rev', 'osup_nongst'];
        $result = [];

        foreach ($keys as $key) {
            $item = is_array($source[$key] ?? null) ? $source[$key] : [];
            $result[$key] = $this->buildTaxHeadTotals($item);
        }

        return $result;
    }

    private function buildSaveInterSup($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        return [
            'unreg_details' => $this->normalizeRows($source['unreg_details'] ?? []),
            'comp_details' => $this->normalizeRows($source['comp_details'] ?? []),
            'uin_details' => $this->normalizeRows($source['uin_details'] ?? []),
        ];
    }

    private function buildSaveItcElg($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        return [
            'itc_avl' => $this->buildSaveTaxTypeRows($source['itc_avl'] ?? [], ['IMPG', 'IMPS', 'ISRC', 'ISD', 'OTH']),
            'itc_rev' => $this->buildSaveTaxTypeRows($source['itc_rev'] ?? [], ['RUL', 'OTH']),
            'itc_net' => $this->buildTaxHeadTotals(is_array($source['itc_net'] ?? null) ? $source['itc_net'] : []),
            'itc_inelg' => $this->buildSaveTaxTypeRows($source['itc_inelg'] ?? [], ['RUL', 'OTH']),
        ];
    }

    private function buildSaveInwardSup($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        $rows = $this->normalizeRows($source['isup_details'] ?? []);

        return [
            'isup_details' => [
                $this->buildSupplyTypeRow($this->resolveTypedRow($rows, ['GST']), 'GST'),
                $this->buildSupplyTypeRow($this->resolveTypedRow($rows, ['NONGST', 'NON_GST']), 'NONGST'),
            ],
        ];
    }

    private function buildSaveInterestLateFee($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        return [
            'intr_details' => $this->buildTaxHeadTotals(is_array($source['intr_details'] ?? null) ? $source['intr_details'] : []),
            'ltfee_details' => $this->buildTaxHeadTotals(is_array($source['ltfee_details'] ?? null) ? $source['ltfee_details'] : []),
        ];
    }

    private function buildSaveEcoDetails($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        $fieldAliases = [
            'txval' => ['txval', 'taxable_value'],
            'iamt' => ['iamt', 'igst'],
            'camt' => ['camt', 'cgst'],
            'samt' => ['samt', 'sgst'],
            'csamt' => ['csamt', 'cess'],
        ];
        foreach (['eco_sup', 'eco_reg_sup'] as $key) {
            if (! is_array($source[$key] ?? null) || $source[$key] === []) {
                return [];
            }

            foreach ($fieldAliases as $aliases) {
                $hasNumericValue = false;
                foreach ($aliases as $alias) {
                    if (array_key_exists($alias, $source[$key]) && is_numeric($source[$key][$alias])) {
                        $hasNumericValue = true;
                        break;
                    }
                }
                if (! $hasNumericValue) {
                    return [];
                }
            }
        }

        return [
            'eco_sup' => $this->buildTaxHeadTotals(is_array($source['eco_sup'] ?? null) ? $source['eco_sup'] : []),
            'eco_reg_sup' => $this->buildTaxHeadTotals(is_array($source['eco_reg_sup'] ?? null) ? $source['eco_reg_sup'] : []),
        ];
    }

    private function buildSaveEcoDetailsFromStructured($payload): array
    {
        return $this->buildSaveEcoDetails($payload);
    }

    private function buildSaveTaxTypeRows($payload, array $types): array
    {
        $rows = $this->normalizeRows($payload);
        $result = [];

        foreach ($types as $type) {
            $result[] = $this->buildTypedTaxRow($this->resolveTypedRow($rows, [$type]), $type);
        }

        return $result;
    }

    private function resolveTypedRow(array $rows, array $types): array
    {
        $expected = array_values(array_filter(array_map([$this, 'normalizeIdentifier'], $types)));
        foreach ($rows as $row) {
            $candidate = $this->normalizeIdentifier($this->findFirstStringByKeys($row, ['ty', 'type', 'tax_type', 'label']));
            if ($candidate !== '' && in_array($candidate, $expected, true)) {
                return $row;
            }
        }

        return [];
    }

    private function buildTypedTaxRow(array $payload, string $type): array
    {
        return ['ty' => $type] + $this->buildTaxHeadTotals($payload);
    }

    private function buildSupplyTypeRow(array $payload, string $type): array
    {
        return [
            'ty' => $type,
            'inter' => $this->findFirstNumberByKeys($payload, ['inter', 'inter_state', 'inter_sup']),
            'intra' => $this->findFirstNumberByKeys($payload, ['intra', 'intra_state', 'intra_sup']),
        ];
    }

    private function buildTaxHeadTotals(array $payload): array
    {
        return [
            'txval' => $this->findFirstNumberByKeys($payload, ['txval', 'taxable_value']),
            'iamt' => $this->findFirstNumberByKeys($payload, ['iamt', 'igst']),
            'camt' => $this->findFirstNumberByKeys($payload, ['camt', 'cgst']),
            'samt' => $this->findFirstNumberByKeys($payload, ['samt', 'sgst']),
            'csamt' => $this->findFirstNumberByKeys($payload, ['csamt', 'cess']),
        ];
    }

    private function normalizeSupDetails($payload): array
    {
        $map = [
            'osup_det' => 'Outward taxable supplies',
            'osup_zero' => 'Zero rated supplies',
            'osup_nil_exmp' => 'Nil/exempt supplies',
            'isup_rev' => 'Reverse charge supplies',
            'osup_nongst' => 'Non-GST outward supplies',
        ];

        $rows = [];
        $source = is_array($payload) ? $payload : [];
        foreach ($map as $key => $label) {
            $row = is_array($source[$key] ?? null) ? $source[$key] : [];
            $rows[] = [
                'nature' => $label,
                'section_code' => strtoupper(str_replace('osup_', '3.1-', $key)),
                'taxable_value' => $this->findFirstNumberByKeys($row, ['txval', 'taxable_value', 'txval_amt']),
                'igst' => $this->findFirstNumberByKeys($row, ['iamt', 'igst']),
                'cgst' => $this->findFirstNumberByKeys($row, ['camt', 'cgst']),
                'sgst' => $this->findFirstNumberByKeys($row, ['samt', 'sgst']),
                'cess' => $this->findFirstNumberByKeys($row, ['csamt', 'cess']),
                'status' => $this->classifyRowStatus($row),
                'tags' => $this->rowTags($label),
            ];
        }

        return $rows;
    }

    private function normalizeInterSup($payload): array
    {
        $groups = [
            ['keys' => ['unreg_details', 'osup_unreg_3_2'], 'recipient_type' => 'Unregistered'],
            ['keys' => ['comp_details', 'osup_comp_3_2'], 'recipient_type' => 'Composition taxable persons'],
            ['keys' => ['uin_details', 'osup_uin_3_2'], 'recipient_type' => 'UIN holders'],
        ];

        $rows = [];
        $source = is_array($payload) ? $payload : [];
        foreach ($groups as $group) {
            $recipientType = (string) ($group['recipient_type'] ?? 'Unregistered');
            $groupRows = [];
            foreach (($group['keys'] ?? []) as $candidateKey) {
                $groupRows = $this->normalizeRows($source[$candidateKey] ?? []);
                if ($groupRows !== []) {
                    break;
                }
            }

            foreach ($groupRows as $item) {
                $rows[] = [
                    'place_of_supply' => $this->findFirstStringByKeys($item, ['pos', 'place_of_supply', 'posad']),
                    'taxable_value' => $this->findFirstNumberByKeys($item, ['txval', 'taxable_value']),
                    'igst' => $this->findFirstNumberByKeys($item, ['iamt', 'igst', 'tax_amount']),
                    'recipient_type' => $recipientType,
                    'gstin_uin' => $this->findFirstStringByKeys($item, ['uin', 'gstin', 'ctin', 'gstin_uin']),
                    'tax_amount' => $this->findFirstNumberByKeys($item, ['tax_amount', 'iamt', 'igst']),
                    'status' => $this->classifyRowStatus($item),
                    'tags' => ['interstate', strtolower(str_replace(' ', '-', $recipientType))],
                ];
            }
        }

        return $rows;
    }

    private function normalizeItc($payload): array
    {
        $source = is_array($payload) ? $payload : [];

        $availableMap = [
            'impg' => ['label' => 'Import of Goods (IMPG)', 'aliases' => ['impg']],
            'imps' => ['label' => 'Import of Services (IMPS)', 'aliases' => ['imps']],
            'isrc' => ['label' => 'Inward supplies reverse charge (ISRC)', 'aliases' => ['isrc']],
            'isd' => ['label' => 'ISD credit', 'aliases' => ['isd']],
            'oth' => ['label' => 'Others', 'aliases' => ['oth']],
        ];
        $reversalMap = [
            'rule' => ['label' => 'As per Rules', 'aliases' => ['rule', 'rul']],
            'oth' => ['label' => 'Others', 'aliases' => ['oth']],
        ];

        $availableRows = $this->buildTaxRows($source['itc_avl'] ?? [], $availableMap);
        $reversedRows = $this->buildTaxRows($source['itc_rev'] ?? [], $reversalMap);

        return [
            'available' => $availableRows,
            'reversed' => $reversedRows,
            'net' => $this->buildNetItcRows($availableRows, $reversedRows),
            'ineligible' => $this->buildTaxRows($source['itc_inelg'] ?? [], $reversalMap),
        ];
    }

    private function buildNetItcRows(array $availableRows, array $reversedRows): array
    {
        $igst = max(0.0, $this->sumByKey($availableRows, 'igst') - $this->sumByKey($reversedRows, 'igst'));
        $cgst = max(0.0, $this->sumByKey($availableRows, 'cgst') - $this->sumByKey($reversedRows, 'cgst'));
        $sgst = max(0.0, $this->sumByKey($availableRows, 'sgst') - $this->sumByKey($reversedRows, 'sgst'));
        $cess = max(0.0, $this->sumByKey($availableRows, 'cess') - $this->sumByKey($reversedRows, 'cess'));

        return [[
            'description' => 'Net ITC Available',
            'igst' => $igst,
            'cgst' => $cgst,
            'sgst' => $sgst,
            'cess' => $cess,
            'status' => ($igst + $cgst + $sgst + $cess) > 0 ? 'Available' : 'Ready',
            'tags' => ['net-itc-available'],
        ]];
    }

    private function normalizeInwardSup($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        $inwardSource = is_array($source['isup_details'] ?? null) ? $source['isup_details'] : [];
        $inwardRows = $this->normalizeRows($inwardSource);
        $gstSupplies = $inwardRows !== []
            ? $this->resolveMappedItem($inwardSource, ['gst'])
            : $inwardSource;
        $nonGstSupplies = is_array($source['non_gst'] ?? null) ? $source['non_gst'] : [];
        if ($nonGstSupplies === [] && $inwardRows !== []) {
            $nonGstSupplies = $this->resolveMappedItem($inwardSource, ['nongst', 'non_gst', 'non-gst']);
        }

        return [
            [
                'supply_type' => 'GST supplies',
                'inter_state' => $this->findFirstNumberByKeys($gstSupplies, ['inter', 'inter_state', 'inter_sup']),
                'intra_state' => $this->findFirstNumberByKeys($gstSupplies, ['intra', 'intra_state', 'intra_sup']),
                'status' => $this->classifyRowStatus($gstSupplies),
                'tags' => ['gst-supplies'],
            ],
            [
                'supply_type' => 'Non-GST supplies',
                'inter_state' => $this->findFirstNumberByKeys($nonGstSupplies, ['inter', 'inter_state', 'inter_sup']),
                'intra_state' => $this->findFirstNumberByKeys($nonGstSupplies, ['intra', 'intra_state', 'intra_sup']),
                'status' => $this->classifyRowStatus($nonGstSupplies),
                'tags' => ['non-gst'],
            ],
        ];
    }

    private function normalizeInterestLateFee($payload, array $payments = []): array
    {
        $heads = ['igst' => 'IGST', 'cgst' => 'CGST', 'sgst' => 'SGST', 'cess' => 'CESS'];
        $source = is_array($payload) ? $payload : [];
        $normalizedRows = $this->normalizeRows($source);
        $interestSummary = is_array($source['intr_details'] ?? null) ? $source['intr_details'] : [];
        $lateFeeSummary = is_array($source['ltfee_details'] ?? null) ? $source['ltfee_details'] : [];
        $rows = [];
        foreach ($heads as $key => $label) {
            $item = is_array($source[$key] ?? null) ? $source[$key] : [];
            if ($item === [] && $normalizedRows !== []) {
                foreach ($normalizedRows as $candidate) {
                    $candidateHead = strtolower($this->findFirstStringByKeys($candidate, ['tax_head', 'tax_type', 'desc', 'description', 'label', 'type']));
                    if ($candidateHead === $key || $candidateHead === strtolower($label)) {
                        $item = $candidate;
                        break;
                    }
                }
            }

            $interest = $this->findFirstNumberByKeys($item, ['intr', 'interest', 'intr_amt']);
            if ($interest <= 0 && $interestSummary !== []) {
                $interest = $this->taxHeadAmountFromTotals($interestSummary, $key);
            }

            $lateFee = $this->findFirstNumberByKeys($item, ['ltfee', 'late_fee', 'fee']);
            if ($lateFee <= 0 && $lateFeeSummary !== []) {
                $lateFee = $this->taxHeadAmountFromTotals($lateFeeSummary, $key);
            }

            $rows[] = [
                'tax_head' => $label,
                'interest_amount' => $interest,
                'late_fee_amount' => $lateFee,
                'total_amount' => $interest + $lateFee,
                'status' => $interest + $lateFee > 0 ? 'Review' : 'Available',
                'tags' => ['interest'],
            ];
        }

        if ($this->sumByKey($rows, 'total_amount') <= 0 && ! empty($payments['tax_payment'])) {
            $fallbackRows = $this->fallbackInterestLateFeeRowsFromPayments($payments['tax_payment']);
            if ($this->sumByKey($fallbackRows, 'total_amount') > 0) {
                return $fallbackRows;
            }
        }

        return $rows;
    }

    private function fallbackInterestLateFeeRowsFromPayments(array $rows): array
    {
        $heads = ['IGST', 'CGST', 'SGST', 'CESS'];
        $totals = [];

        foreach ($heads as $head) {
            $totals[$head] = [
                'tax_head' => $head,
                'interest_amount' => 0.0,
                'late_fee_amount' => 0.0,
                'total_amount' => 0.0,
                'status' => 'Available',
                'tags' => ['interest'],
            ];
        }

        foreach ($rows as $row) {
            $head = strtoupper(trim((string) ($row['tax_head'] ?? '')));
            if (! isset($totals[$head])) {
                continue;
            }

            $totals[$head]['interest_amount'] += (float) ($row['interest'] ?? 0);
            $totals[$head]['late_fee_amount'] += (float) ($row['late_fee'] ?? 0);
        }

        foreach ($totals as $head => $row) {
            $totals[$head]['total_amount'] = $row['interest_amount'] + $row['late_fee_amount'];
            $totals[$head]['status'] = $totals[$head]['total_amount'] > 0 ? 'Review' : 'Available';
        }

        return array_values($totals);
    }

    private function normalizePaymentData($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        $rows = [];
        foreach ($this->normalizeRows($source['tx_py'] ?? []) as $item) {
            $type = $this->findFirstStringByKeys($item, ['tran_desc', 'transaction_type', 'desc', 'type', 'trans_typ']) ?: 'Other than Reverse Charge';
            foreach (['igst' => 'IGST', 'cgst' => 'CGST', 'sgst' => 'SGST', 'cess' => 'CESS'] as $key => $label) {
                $taxRow = is_array($item[$key] ?? null) ? $item[$key] : [];
                $rows[] = [
                    'transaction_type' => $type,
                    'tax_head' => $label,
                    'tax' => $this->findFirstNumberByKeys($taxRow, ['tx', 'tax', 'tax_amt']),
                    'interest' => $this->findFirstNumberByKeys($taxRow, ['intr', 'interest']),
                    'late_fee' => $this->findFirstNumberByKeys($taxRow, ['fee', 'ltfee', 'late_fee']),
                    'status' => $this->classifyRowStatus($taxRow),
                    'tags' => ['tax-payment', strtolower($key), strtolower(str_replace(' ', '-', $type))],
                ];
            }
        }

        $adjRows = [];
        foreach ($this->normalizeRows($source['adjnegliab'] ?? []) as $item) {
            $adjRows[] = [
                'transaction_type' => $this->findFirstStringByKeys($item, ['tran_desc', 'transaction_type', 'desc', 'type', 'trans_typ']) ?: 'Liability adjustment',
                'igst' => $this->findFirstNumberByKeys($item, ['igst', 'iamt']),
                'cgst' => $this->findFirstNumberByKeys($item, ['cgst', 'camt']),
                'sgst' => $this->findFirstNumberByKeys($item, ['sgst', 'samt']),
                'cess' => $this->findFirstNumberByKeys($item, ['cess', 'csamt']),
                'interest' => $this->findFirstNumberByKeys($item, ['interest', 'intr']),
                'fee' => $this->findFirstNumberByKeys($item, ['fee', 'ltfee']),
                'status' => $this->classifyRowStatus($item),
                'tags' => ['liability-adjustment'],
            ];
        }

        $netRows = [];
        foreach ($this->normalizeRows($source['net_tax_pay'] ?? []) as $item) {
            $netRows[] = [
                'transaction_type' => $this->findFirstStringByKeys($item, ['tran_desc', 'transaction_type', 'desc', 'type', 'trans_typ']) ?: 'Net tax payable',
                'igst' => $this->findFirstNumberByKeys($item, ['igst', 'iamt']),
                'cgst' => $this->findFirstNumberByKeys($item, ['cgst', 'camt']),
                'sgst' => $this->findFirstNumberByKeys($item, ['sgst', 'samt']),
                'cess' => $this->findFirstNumberByKeys($item, ['cess', 'csamt']),
                'status' => $this->classifyRowStatus($item),
                'tags' => ['net-tax-payable'],
            ];
        }

        return [
            'tax_payment' => $rows,
            'liability_adjustments' => $adjRows,
            'net_tax_payable' => $netRows,
        ];
    }

    private function normalizeEcommerce($payload): array
    {
        $source = is_array($payload) ? $payload : [];
        $map = [
            'eco_sup' => 'E-commerce supplies',
            'eco_reg_sup' => 'Registered ecommerce supplies',
        ];
        return $this->buildTaxRows($source, $map, 'label');
    }

    private function buildSections(array $summary, array $supDetails, array $interSup, array $itc, array $inwardSup, array $interest, array $payments, array $ecommerce, array $analytics): array
    {
        $outwardTotals = $this->sumTaxRows($supDetails, 'nature');
        $interstateTotals = $this->sumTaxRows($interSup, 'place_of_supply');
        $itcAvailableTotals = $this->sumTaxRows($itc['available'], 'description');
        $itcReversedTotals = $this->sumTaxRows($itc['reversed'], 'description');
        $itcNetTotals = $this->sumTaxRows($itc['net'], 'description');
        $itcIneligibleTotals = $this->sumTaxRows($itc['ineligible'], 'description');
        $inwardTotals = [
            'supply_type' => 'Total',
            'inter_state' => $this->sumByKey($inwardSup, 'inter_state'),
            'intra_state' => $this->sumByKey($inwardSup, 'intra_state'),
            'status' => 'Ready',
        ];
        $interestTotals = [
            'tax_head' => 'Total',
            'interest_amount' => $this->sumByKey($interest, 'interest_amount'),
            'late_fee_amount' => $this->sumByKey($interest, 'late_fee_amount'),
            'total_amount' => $this->sumByKey($interest, 'total_amount'),
            'status' => $this->sumByKey($interest, 'total_amount') > 0 ? 'Review' : 'Available',
        ];

        $ecommerceTotals = $this->sumTaxRows($ecommerce, 'description');
        $offsetModel = $this->buildPaymentOffsetModel($summary, $interest, $itc);

        return [
            'outward' => [
                'title' => 'GSTR-3B Outward Supplies',
                'description' => 'Official Tables 3.1 and 3.2 with outward liability, category totals, and inter-state exposure mapped from normalized provider data.',
                'icon' => 'bi-receipt-cutoff',
                'metrics' => [
                    ['label' => 'Outward taxable', 'amount' => $summary['total_taxable_value'], 'hint' => 'Aggregate taxable value across outward supply buckets.'],
                    ['label' => 'Output tax', 'amount' => $summary['total_output_tax'], 'hint' => 'Combined IGST, CGST, SGST, and cess liability.'],
                    ['label' => 'Inter-state rows', 'amount' => count($interSup), 'format' => 'count', 'hint' => 'State-level Table 3.2 records surfaced for review.'],
                    ['label' => 'Pending liability', 'amount' => $summary['pending_liability'], 'hint' => 'Unsettled dues after set-off and payments.'],
                ],
                'filters' => ['tags' => ['All records' => 'all', 'taxable' => 'taxable', 'interstate' => 'interstate', 'reverse-charge' => 'reverse-charge', 'non-gst' => 'non-gst']],
                'tables' => [
                    $this->makeTable('g3b-table-31', 'Table 3.1 Outward Supplies', 'Nature-wise outward supplies with tax breakup and validation posture.', $supDetails, [
                        ['key' => 'nature', 'label' => 'Nature of Supply', 'type' => 'text'],
                        ['key' => 'taxable_value', 'label' => 'Taxable Value', 'type' => 'money'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'cgst', 'label' => 'CGST', 'type' => 'money'],
                        ['key' => 'sgst', 'label' => 'SGST', 'type' => 'money'],
                        ['key' => 'cess', 'label' => 'CESS', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $outwardTotals, 'No GSTR-3B outward supply data available', 'Refresh the statement after syncing outward liability registers for this period.'),
                    $this->makeTable('g3b-table-32', 'Table 3.2 Inter-state Supplies', 'Place-of-supply breakup for unregistered persons, composition taxpayers, and UIN holders.', $interSup, [
                        ['key' => 'place_of_supply', 'label' => 'Place of Supply', 'type' => 'text'],
                        ['key' => 'taxable_value', 'label' => 'Taxable Value', 'type' => 'money'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'recipient_type', 'label' => 'Recipient Type', 'type' => 'badge'],
                        ['key' => 'gstin_uin', 'label' => 'GSTIN/UIN', 'type' => 'text'],
                        ['key' => 'tax_amount', 'label' => 'Tax Amount', 'type' => 'money'],
                    ], $interstateTotals, 'No interstate supply data', 'No Table 3.2 records are available for the selected period.'),
                ],
                'highlights' => [
                    'The outward workspace retains the filing workflow and only upgrades presentation, hierarchy, and review tooling.',
                    'Inter-state liability stays isolated for quick CA review of IGST-heavy exposure before filing handoff.',
                ],
                'checks' => [
                    ['label' => 'Table 3.1 categories', 'value' => count($supDetails) . ' buckets mapped', 'status' => count($supDetails) > 0 ? 'Available' : 'Review'],
                    ['label' => 'Table 3.2 destinations', 'value' => count($interSup) . ' rows surfaced', 'status' => count($interSup) > 0 ? 'Available' : 'Review'],
                    ['label' => 'Output tax total', 'value' => '₹' . gst_ui_money($summary['total_output_tax']), 'status' => 'Available'],
                ],
            ],
            'interstate' => [
                'title' => 'GSTR-3B Inter-state Liability Drilldown',
                'description' => 'Recipient-type wise Table 3.2 view with professional empty states and auditable state-level totals.',
                'icon' => 'bi-globe2',
                'metrics' => [
                    ['label' => 'States covered', 'amount' => count(array_unique(array_filter(array_map(static fn (array $row): string => (string) ($row['place_of_supply'] ?? ''), $interSup)))), 'format' => 'count', 'hint' => 'Distinct place-of-supply destinations appearing in the drilldown.'],
                    ['label' => 'Unregistered rows', 'amount' => count(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'Unregistered')), 'format' => 'count', 'hint' => 'Unregistered recipient records.'],
                    ['label' => 'Composition rows', 'amount' => count(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'Composition taxable persons')), 'format' => 'count', 'hint' => 'Composition recipient records.'],
                    ['label' => 'UIN rows', 'amount' => count(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'UIN holders')), 'format' => 'count', 'hint' => 'UIN holder records.'],
                ],
                'filters' => ['tags' => ['All recipient types' => 'all', 'interstate' => 'interstate', 'unregistered' => 'unregistered', 'composition-taxable-persons' => 'composition-taxable-persons', 'uin-holders' => 'uin-holders']],
                'tables' => [
                    $this->makeTable('g3b-table-interstate-unreg', 'Inter-state Supplies to Unregistered Persons', 'Dedicated table for unregistered recipients.', array_values(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'Unregistered')), [
                        ['key' => 'place_of_supply', 'label' => 'Place of Supply', 'type' => 'text'],
                        ['key' => 'taxable_value', 'label' => 'Taxable Value', 'type' => 'money'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'recipient_type', 'label' => 'Recipient Type', 'type' => 'badge'],
                        ['key' => 'gstin_uin', 'label' => 'GSTIN/UIN', 'type' => 'text'],
                    ], $this->sumTaxRows(array_values(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'Unregistered')), 'place_of_supply'), 'No interstate supply data', 'No unregistered interstate supply records are available.'),
                    $this->makeTable('g3b-table-interstate-comp', 'Inter-state Supplies to Composition Taxable Persons', 'Dedicated table for composition taxpayers.', array_values(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'Composition taxable persons')), [
                        ['key' => 'place_of_supply', 'label' => 'Place of Supply', 'type' => 'text'],
                        ['key' => 'taxable_value', 'label' => 'Taxable Value', 'type' => 'money'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'recipient_type', 'label' => 'Recipient Type', 'type' => 'badge'],
                        ['key' => 'gstin_uin', 'label' => 'GSTIN/UIN', 'type' => 'text'],
                    ], $this->sumTaxRows(array_values(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'Composition taxable persons')), 'place_of_supply'), 'No interstate supply data', 'No composition recipient records are available.'),
                    $this->makeTable('g3b-table-interstate-uin', 'Inter-state Supplies to UIN Holders', 'Dedicated table for UIN holders.', array_values(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'UIN holders')), [
                        ['key' => 'place_of_supply', 'label' => 'Place of Supply', 'type' => 'text'],
                        ['key' => 'taxable_value', 'label' => 'Taxable Value', 'type' => 'money'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'recipient_type', 'label' => 'Recipient Type', 'type' => 'badge'],
                        ['key' => 'gstin_uin', 'label' => 'GSTIN/UIN', 'type' => 'text'],
                    ], $this->sumTaxRows(array_values(array_filter($interSup, static fn (array $row): bool => ($row['recipient_type'] ?? '') === 'UIN holders')), 'place_of_supply'), 'No interstate supply data', 'No UIN holder records are available.'),
                ],
                'highlights' => ['Empty states stay professional when recipient arrays are empty.', 'State and recipient views remain derived from normalized statement data, not raw JSON.'],
                'checks' => [
                    ['label' => 'Inter-state rows', 'value' => count($interSup) . ' total rows', 'status' => count($interSup) > 0 ? 'Available' : 'Review'],
                    ['label' => 'Inter-state IGST', 'value' => '₹' . gst_ui_money($this->sumByKey($interSup, 'igst')), 'status' => 'Available'],
                ],
            ],
            'itc' => [
                'title' => 'GSTR-3B Eligible ITC',
                'description' => 'Section 4 with ITC available, reversals, net claim, and ineligible buckets mapped from the provider structure.',
                'icon' => 'bi-wallet2',
                'metrics' => [
                    ['label' => 'ITC available', 'amount' => $summary['total_itc_available'], 'hint' => 'Section 4A gross eligible credit.'],
                    ['label' => 'ITC reversed', 'amount' => $summary['itc_reversed'], 'hint' => 'Section 4B reversals.'],
                    ['label' => 'Net ITC available', 'amount' => $summary['net_itc'], 'hint' => 'Section 4C net eligible credit.'],
                    ['label' => 'Ineligible ITC', 'amount' => $summary['ineligible_itc'], 'hint' => 'Section 4D blocked or ineligible credit.'],
                ],
                'filters' => ['tags' => ['All ITC rows' => 'all', 'import' => 'import', 'reversal' => 'reversal', 'ineligible' => 'ineligible', 'available' => 'available']],
                'tables' => [
                    $this->makeTable('g3b-table-4a', 'Table 4A ITC Available', 'Eligible credit available across import, reverse charge, ISD, and other buckets.', $itc['available'], [
                        ['key' => 'description', 'label' => 'Type', 'type' => 'text'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'cgst', 'label' => 'CGST', 'type' => 'money'],
                        ['key' => 'sgst', 'label' => 'SGST', 'type' => 'money'],
                        ['key' => 'cess', 'label' => 'CESS', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $itcAvailableTotals, 'No ITC data found', 'No eligible ITC data is available for the selected period.'),
                    $this->makeTable('g3b-table-4b', 'Table 4B ITC Reversed', 'Rule-based and other reversals impacting net ITC.', $itc['reversed'], [
                        ['key' => 'description', 'label' => 'Type', 'type' => 'text'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'cgst', 'label' => 'CGST', 'type' => 'money'],
                        ['key' => 'sgst', 'label' => 'SGST', 'type' => 'money'],
                        ['key' => 'cess', 'label' => 'CESS', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $itcReversedTotals, 'No ITC reversal data', 'No Section 4B reversal records are available.'),
                    $this->makeTable('g3b-table-4c', 'Table 4C Net ITC Available', 'Net ITC available after reversals.', $itc['net'], [
                        ['key' => 'description', 'label' => 'Type', 'type' => 'text'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'cgst', 'label' => 'CGST', 'type' => 'money'],
                        ['key' => 'sgst', 'label' => 'SGST', 'type' => 'money'],
                        ['key' => 'cess', 'label' => 'CESS', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $itcNetTotals, 'No net ITC data', 'Net ITC will appear once Sections 4A and 4B are available.', ['editable' => false]),
                    $this->makeTable('g3b-table-4d', 'Table 4D Ineligible ITC', 'Blocked and ineligible ITC kept visible outside the utilization path.', $itc['ineligible'], [
                        ['key' => 'description', 'label' => 'Type', 'type' => 'text'],
                        ['key' => 'igst', 'label' => 'IGST', 'type' => 'money'],
                        ['key' => 'cgst', 'label' => 'CGST', 'type' => 'money'],
                        ['key' => 'sgst', 'label' => 'SGST', 'type' => 'money'],
                        ['key' => 'cess', 'label' => 'CESS', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $itcIneligibleTotals, 'No ineligible ITC data', 'No Section 4D ineligible ITC records are available.'),
                ],
                'highlights' => ['The ITC dashboard preserves claim logic and improves only visibility, hierarchy, and maintainability.', 'Section 4 is kept structurally complete, including the net and ineligible blocks.'],
                'checks' => [
                    ['label' => '4A mapped rows', 'value' => count($itc['available']) . ' buckets', 'status' => count($itc['available']) > 0 ? 'Available' : 'Review'],
                    ['label' => 'Net ITC', 'value' => '₹' . gst_ui_money($summary['net_itc']), 'status' => 'Available'],
                ],
            ],
            'exempt' => [
                'title' => 'GSTR-3B Exempt / Nil / Non-GST Supplies',
                'description' => 'Section 5 support view for exempt, nil-rated, and non-GST inward supplies with inter/intra-state split.',
                'icon' => 'bi-slash-circle',
                'metrics' => [
                    ['label' => 'GST inward support', 'amount' => $this->sumByKey($inwardSup, 'inter_state') + $this->sumByKey($inwardSup, 'intra_state'), 'hint' => 'Combined inter and intra state inward support values.'],
                    ['label' => 'Inter-state', 'amount' => $this->sumByKey($inwardSup, 'inter_state'), 'hint' => 'Inter-state inward support.'],
                    ['label' => 'Intra-state', 'amount' => $this->sumByKey($inwardSup, 'intra_state'), 'hint' => 'Intra-state inward support.'],
                    ['label' => 'Rows', 'amount' => count($inwardSup), 'format' => 'count', 'hint' => 'Supply-type rows modelled for Section 5.'],
                ],
                'filters' => ['tags' => ['All rows' => 'all', 'gst-supplies' => 'gst-supplies', 'non-gst' => 'non-gst']],
                'tables' => [
                    $this->makeTable('g3b-table-5', 'Section 5 Exempt / Nil / Non-GST Inward Supplies', 'Exempt, nil, and non-GST inward supplies split across inter-state and intra-state values.', $inwardSup, [
                        ['key' => 'supply_type', 'label' => 'Supply Type', 'type' => 'text'],
                        ['key' => 'inter_state', 'label' => 'Inter-state', 'type' => 'money'],
                        ['key' => 'intra_state', 'label' => 'Intra-state', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $inwardTotals, 'No inward supply data', 'No exempt, nil, or non-GST inward supply data is available for this period.'),
                ],
                'highlights' => ['This section stays presentation-safe and does not expose source payload objects.', 'Section 5 support values remain visible even when totals are zero, improving dashboard completeness.'],
                'checks' => [['label' => 'Section 5 rows', 'value' => count($inwardSup) . ' rows', 'status' => count($inwardSup) > 0 ? 'Available' : 'Review']],
            ],
            'interest' => [
                'title' => 'GSTR-3B Interest & Late Fee',
                'description' => 'GST portal-style Section 5.1 workspace for interest and late fee breakup, kept in the current site UI language.',
                'icon' => 'bi-hourglass-split',
                'metrics' => [
                    ['label' => 'Total interest', 'amount' => $summary['total_interest'], 'hint' => 'Interest surfaced for the selected return period.'],
                    ['label' => 'Total late fee', 'amount' => $summary['total_late_fee'], 'hint' => 'Late fee surfaced for the selected return period.'],
                    ['label' => 'Total charges', 'amount' => $summary['interest_late_fee'], 'hint' => 'Combined interest and late fee payable.'],
                    ['label' => 'Tax heads', 'amount' => count($interest), 'format' => 'count', 'hint' => 'Tax heads available in the Section 5.1 breakup.'],
                ],
                'filters' => ['tags' => ['All charges' => 'all', 'interest' => 'interest']],
                'tables' => [
                    $this->makeTable('g3b-table-interest', 'Section 5.1 Interest & Late Fee', 'Interest and late fee breakup across tax heads in GST portal order.', $interest, [
                        ['key' => 'tax_head', 'label' => 'Tax Type', 'type' => 'text'],
                        ['key' => 'interest_amount', 'label' => 'Interest Amount', 'type' => 'money'],
                        ['key' => 'late_fee_amount', 'label' => 'Late Fee', 'type' => 'money'],
                        ['key' => 'total_amount', 'label' => 'Total', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $interestTotals, 'No interest or late fee data', 'No interest or late fee rows are available.'),
                ],
                'highlights' => ['This section mirrors the GST portal focus on Section 5.1 while retaining the current site card, table, and review patterns.', 'Interest and late fee remain isolated for faster CA review before final filing handoff.'],
                'checks' => [
                    ['label' => 'Interest total', 'value' => '₹' . gst_ui_money($summary['total_interest']), 'status' => 'Available'],
                    ['label' => 'Late fee total', 'value' => '₹' . gst_ui_money($summary['total_late_fee']), 'status' => 'Available'],
                ],
            ],
            'payment' => [
                'title' => 'GSTR-3B Payment & Challan Working',
                'description' => 'GST-law payment view showing head-wise output tax, ITC pool, opening balances, ITC set-off order, and challan values.',
                'icon' => 'bi-credit-card-2-front',
                'metrics' => [
                    ['label' => 'Output tax', 'amount' => $summary['total_output_tax'], 'hint' => 'Total output tax from the filled outward tables.'],
                    ['label' => 'Total credit pool', 'amount' => $offsetModel['total_credit_pool'], 'hint' => 'Net ITC plus opening credit ledger available for set-off.'],
                    ['label' => 'RCM in cash', 'amount' => $summary['rcm_payable'], 'hint' => 'Reverse-charge liability that must be paid in cash.'],
                    ['label' => 'Challan required', 'amount' => $offsetModel['challan_required_total'], 'hint' => 'Additional cash to deposit after opening cash ledger is used.'],
                ],
                'filters' => ['tags' => ['All payment tables' => 'all', 'liability' => 'liability', 'balances' => 'balances', 'itc-offset' => 'itc-offset', 'challan' => 'challan']],
                'tables' => [
                    $this->makeTable('g3b-table-payment-liability', '1. Liability Head-wise', 'Use this to see total output tax head-wise, the RCM part payable in cash, and the tax portion eligible for ITC set-off.', $offsetModel['liability_head_rows'], [
                        ['key' => 'tax_head', 'label' => 'Tax Head', 'type' => 'text'],
                        ['key' => 'output_tax', 'label' => 'Total Output Tax', 'type' => 'money'],
                        ['key' => 'rcm_cash', 'label' => 'RCM Payable in Cash', 'type' => 'money'],
                        ['key' => 'tax_open_for_itc', 'label' => 'Tax Open for ITC', 'type' => 'money'],
                        ['key' => 'interest_cash', 'label' => 'Interest in Cash', 'type' => 'money'],
                        ['key' => 'late_fee_cash', 'label' => 'Late Fee in Cash', 'type' => 'money'],
                        ['key' => 'gross_cash_component', 'label' => 'Gross Cash Component', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $offsetModel['liability_head_totals'], 'No liability data available', 'No head-wise liability is available for the selected period.', ['editable' => false]),
                    $this->makeTable('g3b-table-payment-balances', '2. Credit And Opening Balances Head-wise', 'Net ITC, opening credit ledger, and opening cash ledger shown head-wise for payment planning.', $offsetModel['balance_head_rows'], [
                        ['key' => 'tax_head', 'label' => 'Tax Head', 'type' => 'text'],
                        ['key' => 'net_itc', 'label' => 'Net ITC', 'type' => 'money'],
                        ['key' => 'opening_credit', 'label' => 'Opening Credit', 'type' => 'money'],
                        ['key' => 'total_credit_pool', 'label' => 'Total Credit Pool', 'type' => 'money'],
                        ['key' => 'opening_cash_tax', 'label' => 'Opening Cash Tax', 'type' => 'money'],
                        ['key' => 'opening_cash_interest', 'label' => 'Opening Cash Interest', 'type' => 'money'],
                        ['key' => 'opening_cash_late_fee', 'label' => 'Opening Cash Late Fee', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $offsetModel['balance_head_totals'], 'No balances available', 'No ITC or opening balance data is available for the selected period.', ['editable' => false]),
                    $this->makeTable('g3b-table-payment-offset', '3. ITC Set-Off As Per GST Act', 'This shows the utilization order used for offset. IGST credit is exhausted first, then CGST and SGST are used only against permitted heads.', $offsetModel['offset_trace_rows'], [
                        ['key' => 'step', 'label' => 'Step', 'type' => 'text'],
                        ['key' => 'rule', 'label' => 'GST Rule Applied', 'type' => 'text'],
                        ['key' => 'source_credit', 'label' => 'Source Credit', 'type' => 'money'],
                        ['key' => 'target_liability', 'label' => 'Target Liability', 'type' => 'money'],
                        ['key' => 'utilized_amount', 'label' => 'Credit Utilized', 'type' => 'money'],
                        ['key' => 'balance_credit', 'label' => 'Credit Balance Left', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $offsetModel['offset_trace_totals'], 'No offset trail available', 'No ITC set-off trail is available for the selected period.', ['editable' => false]),
                    $this->makeTable('g3b-table-payment-challan', '4. Challan Working Head-wise', 'Use this table to prepare the payment challan. It shows the tax, RCM, interest, and late fee payable in cash head-wise and the extra challan amount required after opening cash is used.', $offsetModel['challan_rows'], [
                        ['key' => 'tax_head', 'label' => 'Tax Head', 'type' => 'text'],
                        ['key' => 'tax_payable_cash', 'label' => 'Tax Payable In Cash', 'type' => 'money'],
                        ['key' => 'rcm_payable_cash', 'label' => 'RCM In Cash', 'type' => 'money'],
                        ['key' => 'interest_payable_cash', 'label' => 'Interest In Cash', 'type' => 'money'],
                        ['key' => 'late_fee_payable_cash', 'label' => 'Late Fee In Cash', 'type' => 'money'],
                        ['key' => 'opening_cash_used', 'label' => 'Opening Cash Used', 'type' => 'money'],
                        ['key' => 'challan_required', 'label' => 'Additional Challan', 'type' => 'money'],
                        ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ], $offsetModel['challan_totals'], 'No challan data available', 'No challan working could be prepared for the selected period.', ['editable' => false]),
                ],
                'highlights' => [
                    'RCM is kept separate because it must be discharged in cash and is not offset through ITC.',
                    'Net ITC of the current return and opening credit ledger are shown separately and then combined into one credit pool for set-off.',
                    'The challan table is the final payment table to use for tax, RCM, interest, and late fee head-wise.',
                ],
                'checks' => [
                    ['label' => 'Total credit pool', 'value' => '₹' . gst_ui_money($offsetModel['total_credit_pool']), 'status' => $offsetModel['total_credit_pool'] > 0 ? 'Available' : 'Review'],
                    ['label' => 'RCM payable in cash', 'value' => '₹' . gst_ui_money($summary['rcm_payable']), 'status' => $summary['rcm_payable'] > 0 ? 'Action' : 'Available'],
                    ['label' => 'Additional challan required', 'value' => '₹' . gst_ui_money($offsetModel['challan_required_total']), 'status' => $offsetModel['challan_required_total'] > 0 ? 'Action' : 'Completed'],
                ],
            ],
        ];
    }

    private function buildPaymentOffsetModel(array $summary, array $interest, array $itc): array
    {
        $taxLiability = [
            'igst' => (float) ($summary['total_igst'] ?? 0),
            'cgst' => (float) ($summary['total_cgst'] ?? 0),
            'sgst' => (float) ($summary['total_sgst'] ?? 0),
            'cess' => (float) ($summary['total_cess'] ?? 0),
        ];
        $rcmHeads = $this->normalizeTaxHeadAmounts($summary['rcm_heads'] ?? []);
        $interestCharges = $this->emptyTaxHeadAmounts();
        $lateFeeCharges = $this->emptyTaxHeadAmounts();

        foreach ($interest as $row) {
            $head = $this->normalizePaymentHead((string) ($row['tax_head'] ?? ''));
            if ($head === '') {
                continue;
            }

            $interestCharges[$head] += (float) ($row['interest_amount'] ?? 0);
            $lateFeeCharges[$head] += (float) ($row['late_fee_amount'] ?? 0);
        }

        $openingCredit = $this->normalizeTaxHeadAmounts($summary['opening_credit_ledger_heads'] ?? []);
        $netItc = [
            'igst' => $this->sumByKey($itc['net'] ?? [], 'igst'),
            'cgst' => $this->sumByKey($itc['net'] ?? [], 'cgst'),
            'sgst' => $this->sumByKey($itc['net'] ?? [], 'sgst'),
            'cess' => $this->sumByKey($itc['net'] ?? [], 'cess'),
        ];
        $itcAvailable = $this->sumTaxHeadGroups([$netItc, $openingCredit]);
        $cashLedger = $this->normalizeCashLedgerHeadBreakdown($summary['opening_cash_ledger_heads'] ?? []);
        $offsetableTaxLiability = [];
        foreach (array_keys($taxLiability) as $head) {
            $offsetableTaxLiability[$head] = max(0.0, $taxLiability[$head] - $rcmHeads[$head]);
        }

        $itcOffset = $this->calculateItcOffsetByLaw($itcAvailable, $offsetableTaxLiability);
        $remainingTax = $itcOffset['remaining_tax'];
        $remainingInterest = $interestCharges;
        $remainingLateFee = $lateFeeCharges;
        $taxCashRequired = $this->sumTaxHeadGroups([$remainingTax, $rcmHeads]);
        $cashUtilizedTax = $this->emptyTaxHeadAmounts();
        $cashUtilizedInterest = $this->emptyTaxHeadAmounts();
        $cashUtilizedLateFee = $this->emptyTaxHeadAmounts();

        foreach (array_keys($taxCashRequired) as $head) {
            $cashUtilizedTax[$head] = min($cashLedger[$head]['tax'], $taxCashRequired[$head]);

            $cashUtilizedInterest[$head] = min($cashLedger[$head]['interest'], $remainingInterest[$head]);
            $remainingInterest[$head] -= $cashUtilizedInterest[$head];

            $cashUtilizedLateFee[$head] = min($cashLedger[$head]['late_fee'], $remainingLateFee[$head]);
            $remainingLateFee[$head] -= $cashUtilizedLateFee[$head];
        }

        $cashTaxAvailable = $this->cashLedgerComponentTotals($cashLedger, 'tax');
        $cashInterestAvailable = $this->cashLedgerComponentTotals($cashLedger, 'interest');
        $cashLateFeeAvailable = $this->cashLedgerComponentTotals($cashLedger, 'late_fee');
        $cashTotalAvailable = $this->emptyTaxHeadAmounts();
        foreach (array_keys($cashTotalAvailable) as $head) {
            $cashTotalAvailable[$head] = (float) ($cashLedger[$head]['total'] ?? 0);
        }
        $liabilityHeadRows = [];
        $balanceHeadRows = [];
        $challanRows = [];
        foreach (['igst', 'cgst', 'sgst', 'cess'] as $head) {
            $grossCashComponent = $taxCashRequired[$head] + $interestCharges[$head] + $lateFeeCharges[$head];
            $challanRequired = max(0.0, $taxCashRequired[$head] - $cashUtilizedTax[$head])
                + max(0.0, $interestCharges[$head] - $cashUtilizedInterest[$head])
                + max(0.0, $lateFeeCharges[$head] - $cashUtilizedLateFee[$head]);

            $liabilityHeadRows[] = [
                'tax_head' => strtoupper($head),
                'output_tax' => $taxLiability[$head],
                'rcm_cash' => $rcmHeads[$head],
                'tax_open_for_itc' => $offsetableTaxLiability[$head],
                'interest_cash' => $interestCharges[$head],
                'late_fee_cash' => $lateFeeCharges[$head],
                'gross_cash_component' => $grossCashComponent,
                'status' => $grossCashComponent > 0 ? 'Available' : 'Completed',
            ];

            $balanceHeadRows[] = [
                'tax_head' => strtoupper($head),
                'net_itc' => $netItc[$head],
                'opening_credit' => $openingCredit[$head],
                'total_credit_pool' => $itcAvailable[$head],
                'opening_cash_tax' => $cashLedger[$head]['tax'],
                'opening_cash_interest' => $cashLedger[$head]['interest'],
                'opening_cash_late_fee' => $cashLedger[$head]['late_fee'],
                'status' => ($itcAvailable[$head] + $cashTotalAvailable[$head]) > 0 ? 'Available' : 'Review',
            ];

            $challanRows[] = [
                'tax_head' => strtoupper($head),
                'tax_payable_cash' => max(0.0, $remainingTax[$head]),
                'rcm_payable_cash' => $rcmHeads[$head],
                'interest_payable_cash' => $interestCharges[$head],
                'late_fee_payable_cash' => $lateFeeCharges[$head],
                'opening_cash_used' => $cashUtilizedTax[$head] + $cashUtilizedInterest[$head] + $cashUtilizedLateFee[$head],
                'challan_required' => $challanRequired,
                'status' => $challanRequired > 0 ? 'Action' : 'Completed',
            ];
        }

        $offsetTraceRows = $this->buildOffsetTraceRows($itcOffset);
        $balancePayableTotal = $this->sumByKey($challanRows, 'challan_required');

        return [
            'gross_liability' => $this->sumHeadAmounts($taxLiability) + $this->sumHeadAmounts($interestCharges) + $this->sumHeadAmounts($lateFeeCharges),
            'total_credit_pool' => $this->sumHeadAmounts($itcAvailable),
            'itc_utilized_total' => $this->sumHeadAmounts($itcOffset['totals']),
            'cash_utilized_total' => $this->sumHeadAmounts($cashUtilizedTax) + $this->sumHeadAmounts($cashUtilizedInterest) + $this->sumHeadAmounts($cashUtilizedLateFee),
            'balance_payable_total' => $balancePayableTotal,
            'challan_required_total' => $balancePayableTotal,
            'liability_head_rows' => $liabilityHeadRows,
            'liability_head_totals' => [
                'tax_head' => 'Total',
                'output_tax' => $this->sumByKey($liabilityHeadRows, 'output_tax'),
                'rcm_cash' => $this->sumByKey($liabilityHeadRows, 'rcm_cash'),
                'tax_open_for_itc' => $this->sumByKey($liabilityHeadRows, 'tax_open_for_itc'),
                'interest_cash' => $this->sumByKey($liabilityHeadRows, 'interest_cash'),
                'late_fee_cash' => $this->sumByKey($liabilityHeadRows, 'late_fee_cash'),
                'gross_cash_component' => $this->sumByKey($liabilityHeadRows, 'gross_cash_component'),
                'status' => 'Available',
            ],
            'balance_head_rows' => $balanceHeadRows,
            'balance_head_totals' => [
                'tax_head' => 'Total',
                'net_itc' => $this->sumByKey($balanceHeadRows, 'net_itc'),
                'opening_credit' => $this->sumByKey($balanceHeadRows, 'opening_credit'),
                'total_credit_pool' => $this->sumByKey($balanceHeadRows, 'total_credit_pool'),
                'opening_cash_tax' => $this->sumByKey($balanceHeadRows, 'opening_cash_tax'),
                'opening_cash_interest' => $this->sumByKey($balanceHeadRows, 'opening_cash_interest'),
                'opening_cash_late_fee' => $this->sumByKey($balanceHeadRows, 'opening_cash_late_fee'),
                'status' => 'Available',
            ],
            'offset_trace_rows' => $offsetTraceRows,
            'offset_trace_totals' => [
                'step' => 'Total utilized',
                'rule' => '',
                'source_credit' => $this->sumByKey($offsetTraceRows, 'source_credit'),
                'target_liability' => $this->sumByKey($offsetTraceRows, 'target_liability'),
                'utilized_amount' => $this->sumByKey($offsetTraceRows, 'utilized_amount'),
                'balance_credit' => $this->sumByKey($offsetTraceRows, 'balance_credit'),
                'status' => 'Available',
            ],
            'challan_rows' => $challanRows,
            'challan_totals' => [
                'tax_head' => 'Total',
                'tax_payable_cash' => $this->sumByKey($challanRows, 'tax_payable_cash'),
                'rcm_payable_cash' => $this->sumByKey($challanRows, 'rcm_payable_cash'),
                'interest_payable_cash' => $this->sumByKey($challanRows, 'interest_payable_cash'),
                'late_fee_payable_cash' => $this->sumByKey($challanRows, 'late_fee_payable_cash'),
                'opening_cash_used' => $this->sumByKey($challanRows, 'opening_cash_used'),
                'challan_required' => $this->sumByKey($challanRows, 'challan_required'),
                'status' => $balancePayableTotal > 0 ? 'Action' : 'Completed',
            ],
        ];
    }

    private function buildOffsetTraceRows(array $itcOffset): array
    {
        $labels = [
            'igst' => 'IGST credit',
            'cgst' => 'CGST credit',
            'sgst' => 'SGST credit',
            'cess' => 'CESS credit',
        ];
        $rules = [
            ['source' => 'igst', 'target' => 'igst', 'rule' => 'IGST credit is used first against IGST liability.'],
            ['source' => 'igst', 'target' => 'cgst', 'rule' => 'Remaining IGST credit is then used against CGST liability.'],
            ['source' => 'igst', 'target' => 'sgst', 'rule' => 'Remaining IGST credit is then used against SGST liability.'],
            ['source' => 'cgst', 'target' => 'cgst', 'rule' => 'CGST credit is used against CGST liability.'],
            ['source' => 'cgst', 'target' => 'igst', 'rule' => 'Remaining CGST credit can then move to IGST liability.'],
            ['source' => 'sgst', 'target' => 'sgst', 'rule' => 'SGST credit is used against SGST liability.'],
            ['source' => 'sgst', 'target' => 'igst', 'rule' => 'Remaining SGST credit can then move to IGST liability.'],
            ['source' => 'cess', 'target' => 'cess', 'rule' => 'CESS credit is used only against CESS liability.'],
        ];

        $rows = [];
        foreach ($rules as $index => $rule) {
            $source = $rule['source'];
            $target = $rule['target'];
            $row = $itcOffset['utilized'][$source] ?? [];
            $utilizedAmount = (float) ($row[$target] ?? 0);
            $rows[] = [
                'step' => 'Step ' . ($index + 1),
                'rule' => $rule['rule'],
                'source_credit' => (float) ($row['opening_balance'] ?? 0),
                'target_liability' => $utilizedAmount,
                'utilized_amount' => $utilizedAmount,
                'balance_credit' => (float) ($row['closing_balance'] ?? 0),
                'status' => $utilizedAmount > 0 ? 'Completed' : ((float) ($row['opening_balance'] ?? 0) > 0 ? 'Available' : 'Review'),
            ];
        }

        return $rows;
    }

    private function normalizeTaxHeadAmounts(array $amounts): array
    {
        $normalized = $this->emptyTaxHeadAmounts();
        foreach (array_keys($normalized) as $head) {
            $normalized[$head] = max(0.0, (float) ($amounts[$head] ?? 0));
        }

        return $normalized;
    }

    private function normalizeCashLedgerHeadBreakdown(array $amounts): array
    {
        $normalized = $this->emptyCashLedgerHeadBreakdown();
        foreach (array_keys($normalized) as $head) {
            $row = is_array($amounts[$head] ?? null) ? $amounts[$head] : [];
            $normalized[$head] = [
                'tax' => max(0.0, (float) ($row['tax'] ?? 0)),
                'interest' => max(0.0, (float) ($row['interest'] ?? 0)),
                'late_fee' => max(0.0, (float) ($row['late_fee'] ?? 0)),
                'other' => max(0.0, (float) ($row['other'] ?? 0)),
                'penalty' => max(0.0, (float) ($row['penalty'] ?? 0)),
                'total' => max(0.0, (float) ($row['total'] ?? 0)),
            ];
        }

        return $normalized;
    }

    private function sumHeadAmounts(array $amounts): float
    {
        return (float) array_sum($this->normalizeTaxHeadAmounts($amounts));
    }

    private function sumTaxHeadGroups(array $groups): array
    {
        $totals = $this->emptyTaxHeadAmounts();
        foreach ($groups as $group) {
            foreach ($totals as $head => $value) {
                $totals[$head] += (float) ($group[$head] ?? 0);
            }
        }

        return $totals;
    }

    private function cashLedgerComponentTotals(array $cashLedger, string $component): array
    {
        $totals = $this->emptyTaxHeadAmounts();
        foreach (array_keys($totals) as $head) {
            $totals[$head] = max(0.0, (float) ($cashLedger[$head][$component] ?? 0));
        }

        return $totals;
    }

    private function normalizePaymentHead(string $value): string
    {
        return match ($this->normalizeIdentifier($value)) {
            'integratedtax', 'igst' => 'igst',
            'centraltax', 'cgst' => 'cgst',
            'stateuttax', 'statetax', 'unionterritorytax', 'sgst', 'utgst' => 'sgst',
            'cess' => 'cess',
            default => '',
        };
    }

    private function makeOffsetAmountRow(string $label, array $amounts, string $status, string $labelKey = 'component'): array
    {
        $normalized = $this->normalizeTaxHeadAmounts($amounts);

        return [
            $labelKey => $label,
            'igst' => $normalized['igst'],
            'cgst' => $normalized['cgst'],
            'sgst' => $normalized['sgst'],
            'cess' => $normalized['cess'],
            'total' => $this->sumHeadAmounts($normalized),
            'status' => $status,
        ];
    }

    private function calculateItcOffsetByLaw(array $availableCredit, array $taxLiability): array
    {
        $remainingCredit = $this->normalizeTaxHeadAmounts($availableCredit);
        $remainingTax = $this->normalizeTaxHeadAmounts($taxLiability);
        $utilized = [];

        foreach (array_keys($remainingCredit) as $head) {
            $utilized[$head] = ['opening_balance' => $remainingCredit[$head], 'igst' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'cess' => 0.0, 'closing_balance' => 0.0];
        }

        $this->applyCreditOffset($remainingCredit, $remainingTax, $utilized, 'igst', 'igst');

        $igstTargets = ['cgst', 'sgst'];
        usort($igstTargets, fn (string $left, string $right): int => $remainingTax[$right] <=> $remainingTax[$left]);
        foreach ($igstTargets as $target) {
            $this->applyCreditOffset($remainingCredit, $remainingTax, $utilized, 'igst', $target);
        }

        $this->applyCreditOffset($remainingCredit, $remainingTax, $utilized, 'cgst', 'cgst');
        $this->applyCreditOffset($remainingCredit, $remainingTax, $utilized, 'cgst', 'igst');
        $this->applyCreditOffset($remainingCredit, $remainingTax, $utilized, 'sgst', 'sgst');
        $this->applyCreditOffset($remainingCredit, $remainingTax, $utilized, 'sgst', 'igst');
        $this->applyCreditOffset($remainingCredit, $remainingTax, $utilized, 'cess', 'cess');

        foreach (array_keys($remainingCredit) as $head) {
            $utilized[$head]['closing_balance'] = $remainingCredit[$head];
        }

        return [
            'utilized' => $utilized,
            'remaining_tax' => $remainingTax,
            'totals' => [
                'igst' => $this->sumByKey($utilized, 'igst'),
                'cgst' => $this->sumByKey($utilized, 'cgst'),
                'sgst' => $this->sumByKey($utilized, 'sgst'),
                'cess' => $this->sumByKey($utilized, 'cess'),
            ],
        ];
    }

    private function applyCreditOffset(array &$remainingCredit, array &$remainingTax, array &$utilized, string $sourceHead, string $targetHead): void
    {
        $amount = min($remainingCredit[$sourceHead], $remainingTax[$targetHead]);
        if ($amount <= 0) {
            return;
        }

        $remainingCredit[$sourceHead] -= $amount;
        $remainingTax[$targetHead] -= $amount;
        $utilized[$sourceHead][$targetHead] += $amount;
        }

    private function buildSummary(string $returnPeriod, string $gstin, array $supDetails, array $itc, array $interest, array $payments, array $interSup, array $ecommerce, array $flags): array
    {
        $totalTaxableValue = $this->sumByKey($supDetails, 'taxable_value');
        $totalIgst = $this->sumByKey($supDetails, 'igst');
        $totalCgst = $this->sumByKey($supDetails, 'cgst');
        $totalSgst = $this->sumByKey($supDetails, 'sgst');
        $totalCess = $this->sumByKey($supDetails, 'cess');
        $totalOutputTax = $totalIgst + $totalCgst + $totalSgst + $totalCess;
        $totalItcAvailable = $this->sumTaxTable($itc['available']);
        $itcReversed = $this->sumTaxTable($itc['reversed']);
        $netItc = $this->sumTaxTable($itc['net']);
        $ineligibleItc = $this->sumTaxTable($itc['ineligible']);
        $interestTotal = $this->sumByKey($interest, 'interest_amount');
        $lateFeeTotal = $this->sumByKey($interest, 'late_fee_amount');
        $interestLateFee = $interestTotal + $lateFeeTotal;
        $rcmPayable = $this->findRowAmount($supDetails, 'Reverse charge supplies', 'igst')
            + $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cgst')
            + $this->findRowAmount($supDetails, 'Reverse charge supplies', 'sgst')
            + $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cess');
        $rcmHeads = [
            'igst' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'igst'),
            'cgst' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cgst'),
            'sgst' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'sgst'),
            'cess' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'cess'),
        ];
        $taxPayable = $this->sumTaxTable($payments['net_tax_payable']);
        if ($taxPayable <= 0) {
            $taxPayable = $this->sumByKey($payments['tax_payment'], 'tax');
        }
        $taxPaid = $this->sumByKey($payments['tax_payment'], 'tax');
        $openingCashLedger = 0.0;
        $openingCreditLedger = 0.0;
        $grossPayableBeforeLedgers = max(0.0, ($totalOutputTax + $interestLateFee) - $netItc);
        $payableAfterLedgers = max(0.0, $grossPayableBeforeLedgers - $openingCashLedger - $openingCreditLedger);
        $pendingLiability = max(0, ($taxPayable + $interestLateFee) - ($taxPaid + $this->sumTaxTable($payments['liability_adjustments'])));
        $periodLabel = $this->formatReturnPeriodLabel($returnPeriod);

        $status = 'Ready';
        if (! ($flags['retsum_ok'] ?? false)) {
            $status = 'Review';
        }
        if ($payableAfterLedgers > 0) {
            $status = 'Action';
        }

        return [
            'period' => $periodLabel,
            'generated_on' => date('d M Y, h:i A'),
            'filing_window' => 'Monthly return workspace for ' . $periodLabel,
            'filing_status' => $status,
            'gstin' => $gstin,
            'total_taxable_value' => $totalTaxableValue,
            'total_output_tax' => $totalOutputTax,
            'total_igst' => $totalIgst,
            'total_cgst' => $totalCgst,
            'total_sgst' => $totalSgst,
            'total_cess' => $totalCess,
            'total_itc_available' => $totalItcAvailable,
            'itc_reversed' => $itcReversed,
            'net_itc' => $netItc,
            'ineligible_itc' => $ineligibleItc,
            'net_tax_liability' => max(0, $totalOutputTax - $netItc),
            'tax_payable' => $taxPayable,
            'tax_paid' => $taxPaid,
            'pending_liability' => $pendingLiability,
            'net_cash' => max(0, $taxPaid - $netItc),
            'interest_late_fee' => $interestLateFee,
            'total_interest' => $interestTotal,
            'total_late_fee' => $lateFeeTotal,
            'rcm_payable' => $rcmPayable,
            'rcm_heads' => $rcmHeads,
            'opening_cash_ledger' => $openingCashLedger,
            'opening_credit_ledger' => $openingCreditLedger,
            'gross_payable_before_ledgers' => $grossPayableBeforeLedgers,
            'payable_after_ledgers' => $payableAfterLedgers,
            'interstate_taxable_value' => $this->sumByKey($interSup, 'taxable_value'),
            'ecommerce_taxable_value' => $this->sumByKey($ecommerce, 'taxable_value'),
        ];
    }

    private function buildOverviewCards(array $summary): array
    {
        return [
            ['title' => 'Total Tax Liability', 'value' => $summary['total_output_tax'], 'format' => 'money', 'icon' => 'bi-bank2', 'tone' => 'slate', 'trend' => 'Before ITC and ledgers', 'badge' => 'Liability'],
            ['title' => 'Total ITC Available', 'value' => $summary['total_itc_available'], 'format' => 'money', 'icon' => 'bi-wallet2', 'tone' => 'green', 'trend' => 'Current period ITC', 'badge' => 'ITC'],
            ['title' => 'Total RCM Payable', 'value' => $summary['rcm_payable'] ?? 0, 'format' => 'money', 'icon' => 'bi-arrow-repeat', 'tone' => 'teal', 'trend' => 'Included in liability', 'badge' => 'RCM'],
            ['title' => 'Total Interest Payable', 'value' => $summary['total_interest'], 'format' => 'money', 'icon' => 'bi-hourglass-split', 'tone' => 'amber', 'trend' => 'Section 5.1', 'badge' => 'Interest'],
            ['title' => 'Total Late Fee Payable', 'value' => $summary['total_late_fee'], 'format' => 'money', 'icon' => 'bi-clock-history', 'tone' => 'amber', 'trend' => 'Section 5.1', 'badge' => 'Late Fee'],
            ['title' => 'Opening Cash Ledger', 'value' => $summary['opening_cash_ledger'] ?? 0, 'format' => 'money', 'icon' => 'bi-cash-stack', 'tone' => 'emerald', 'trend' => 'Awaiting ledger API', 'badge' => 'Cash'],
            ['title' => 'Opening Credit Ledger', 'value' => $summary['opening_credit_ledger'] ?? 0, 'format' => 'money', 'icon' => 'bi-safe2', 'tone' => 'cyan', 'trend' => 'Awaiting ledger API', 'badge' => 'Credit'],
            ['title' => 'Net Payable After Ledgers', 'value' => $summary['payable_after_ledgers'] ?? 0, 'format' => 'money', 'icon' => 'bi-calculator', 'tone' => 'violet', 'trend' => ($summary['payable_after_ledgers'] ?? 0) > 0 ? 'Action needed' : 'Cleared', 'badge' => 'Net'],
            ['title' => 'GST Filing Period', 'value' => $summary['period'], 'icon' => 'bi-calendar3', 'tone' => 'cyan', 'trend' => 'Selected', 'badge' => 'Period'],
            ['title' => 'GSTIN', 'value' => $summary['gstin'] !== '' ? $summary['gstin'] : '-', 'icon' => 'bi-upc-scan', 'tone' => 'indigo', 'trend' => 'Authenticated', 'badge' => 'GSTIN'],
        ];
    }

    private function buildSummaryGroups(array $summary, array $payments, array $itc, array $interSup): array
    {
        return [
            [
                'title' => 'Set-Off Mix',
                'items' => [
                    ['label' => 'ITC utilized base', 'value' => '₹' . gst_ui_money($summary['net_itc'])],
                    ['label' => 'Tax paid', 'value' => '₹' . gst_ui_money($summary['tax_paid'])],
                    ['label' => 'Interest + fee', 'value' => '₹' . gst_ui_money($summary['interest_late_fee'])],
                ],
            ],
            [
                'title' => 'Coverage',
                'items' => [
                    ['label' => 'ITC tables', 'value' => (string) (count($itc['available']) + count($itc['reversed']) + count($itc['net']) + count($itc['ineligible'])) . ' rows'],
                    ['label' => 'Payment rows', 'value' => (string) count($payments['tax_payment'])],
                    ['label' => 'Dashboard sections', 'value' => '6 workspaces'],
                ],
            ],
        ];
    }

    private function buildSectionCards(array $sections): array
    {
        $cards = [];
        foreach ($this->sectionCards() as $card) {
            $slug = (string) $card['slug'];
            $section = $sections[$slug] ?? [];
            $cards[] = $card + [
                'count' => count($section['tables'] ?? []),
            ];
        }

        return $cards;
    }

    private function buildAlerts(array $structured, array $flags): array
    {
        return [
            ['icon' => 'bi-shield-check', 'tone' => 'positive', 'title' => 'Secure rendering', 'text' => 'Only normalized presentation rows are sent to the views, keeping raw provider payloads hidden.'],
            ['icon' => 'bi-arrow-repeat', 'tone' => (($flags['retsum_ok'] ?? false) ? 'neutral' : 'warning'), 'title' => 'Provider sync posture', 'text' => ($flags['retsum_ok'] ?? false) ? 'Managed RETSUM data mapped successfully into enterprise dashboard sections.' : 'Some provider calls did not return data; empty states and retry affordances are shown instead of raw errors.'],
            ['icon' => 'bi-grid-3x3-gap', 'tone' => 'neutral', 'title' => 'Complete section coverage', 'text' => 'The dashboard now models outward supplies, ITC, exempt supplies, interest, tax payment, liability adjustments, net payable, and e-commerce details.'],
        ];
    }

    private function buildWorkflow(array $summary, array $payments, array $flags): array
    {
        return [
            ['title' => 'Statement synced', 'detail' => ($flags['retsum_ok'] ?? false) ? 'Provider data was normalized into official GSTR-3B sections.' : 'Waiting for statement data from the provider.', 'status' => ($flags['retsum_ok'] ?? false) ? 'Completed' : 'Review'],
            ['title' => 'Liability reviewed', 'detail' => 'Payment, adjustment, and net payable tables are available in one workspace.', 'status' => ! empty($payments['tax_payment']) ? 'Completed' : 'Review'],
            ['title' => 'Pending dues', 'detail' => 'Open dues including interest and fee: ₹' . gst_ui_money($summary['pending_liability']) . '.', 'status' => $summary['pending_liability'] > 0 ? 'Action' : 'Completed'],
        ];
    }

    private function buildIndexRows(array $summary, array $sections): array
    {
        $definitions = [
            'outward' => ['section_no' => '3.1', 'title' => 'Outward Supplies', 'description' => 'Outward taxable, zero-rated, nil/exempt, reverse charge, and non-GST outward supplies.'],
            'interstate' => ['section_no' => '3.2', 'title' => 'Interstate Supplies', 'description' => 'Inter-state supplies to unregistered, composition, and UIN recipients.'],
            'itc' => ['section_no' => '4', 'title' => 'Eligible ITC', 'description' => 'ITC available, reversed, net available, and ineligible ITC.'],
            'exempt' => ['section_no' => '5', 'title' => 'Exempt/Nil Supplies', 'description' => 'Exempt, nil, and non-GST inward supplies with inter/intra state support.'],
            'interest' => ['section_no' => '5.1', 'title' => 'Interest & Late Fee', 'description' => 'GST portal-style Section 5.1 interest and late fee breakup across tax heads.'],
        ];

        $rows = [];
        foreach ($definitions as $slug => $meta) {
            $section = $sections[$slug] ?? [];
            $rows[] = [
                'section_no' => $meta['section_no'],
                'section_title' => $meta['title'],
                'description' => $meta['description'],
                'taxable_amount' => $this->sectionTaxableAmount($slug, $summary, $section),
                'total_tax' => $this->sectionTotalTax($slug, $summary, $section),
                'status' => $this->sectionStatus($section),
                'slug' => $slug,
            ];
        }

        return $rows;
    }

    private function buildAnalytics(array $summary, array $supDetails, array $payments, array $itc, array $interest, array $ecommerce): array
    {
        $distributionRows = [
            ['comparison_area' => 'Output tax', 'gstr3b_value' => $summary['total_output_tax'], 'status' => 'Available'],
            ['comparison_area' => 'Net ITC', 'gstr3b_value' => $summary['net_itc'], 'status' => 'Available'],
            ['comparison_area' => 'Tax paid', 'gstr3b_value' => $summary['tax_paid'], 'status' => 'Available'],
            ['comparison_area' => 'Interest + late fee', 'gstr3b_value' => $summary['interest_late_fee'], 'status' => $summary['interest_late_fee'] > 0 ? 'Review' : 'Available'],
        ];

        return [
            'charts' => [
                [
                    'title' => 'Tax Distribution',
                    'subtitle' => 'Output tax split across tax heads.',
                    'series' => [
                        ['label' => 'IGST', 'value' => $summary['total_igst']],
                        ['label' => 'CGST', 'value' => $summary['total_cgst']],
                        ['label' => 'SGST', 'value' => $summary['total_sgst']],
                        ['label' => 'CESS', 'value' => $summary['total_cess']],
                    ],
                ],
                [
                    'title' => 'Liability Breakdown',
                    'subtitle' => 'Net liability, paid tax, and pending dues.',
                    'series' => [
                        ['label' => 'Net liability', 'value' => $summary['net_tax_liability']],
                        ['label' => 'Tax paid', 'value' => $summary['tax_paid']],
                        ['label' => 'Pending', 'value' => $summary['pending_liability']],
                    ],
                ],
                [
                    'title' => 'ITC Utilization',
                    'subtitle' => 'Available, reversed, net, and ineligible ITC posture.',
                    'series' => [
                        ['label' => 'Available', 'value' => $summary['total_itc_available']],
                        ['label' => 'Reversed', 'value' => $summary['itc_reversed']],
                        ['label' => 'Net', 'value' => $summary['net_itc']],
                        ['label' => 'Ineligible', 'value' => $summary['ineligible_itc']],
                    ],
                ],
                [
                    'title' => 'Supply Mix',
                    'subtitle' => 'Taxable supply mix across outward categories and e-commerce exposure.',
                    'series' => array_values(array_filter([
                        ['label' => 'Outward taxable', 'value' => $this->findRowAmount($supDetails, 'Outward taxable supplies', 'taxable_value')],
                        ['label' => 'Zero rated', 'value' => $this->findRowAmount($supDetails, 'Zero rated supplies', 'taxable_value')],
                        ['label' => 'Nil/exempt', 'value' => $this->findRowAmount($supDetails, 'Nil/exempt supplies', 'taxable_value')],
                        ['label' => 'RCM', 'value' => $this->findRowAmount($supDetails, 'Reverse charge supplies', 'taxable_value')],
                        ['label' => 'E-commerce', 'value' => $this->sumByKey($ecommerce, 'taxable_value')],
                    ], static fn (array $row): bool => ($row['value'] ?? 0) > 0)),
                ],
            ],
            'distribution_rows' => $distributionRows,
        ];
    }

    private function buildTaxRows($source, array $map, string $labelKey = 'description'): array
    {
        $payload = is_array($source) ? $source : [];
        $rows = [];
        foreach ($map as $key => $definition) {
            $label = is_array($definition) ? (string) ($definition['label'] ?? $key) : (string) $definition;
            $aliases = is_array($definition) ? (array) ($definition['aliases'] ?? []) : [];
            $item = $this->resolveMappedItem($payload, array_merge([$key], $aliases));
            $rows[] = [
                $labelKey => $label,
                'description' => $label,
                'igst' => $this->findFirstNumberByKeys($item, ['iamt', 'igst']),
                'cgst' => $this->findFirstNumberByKeys($item, ['camt', 'cgst']),
                'sgst' => $this->findFirstNumberByKeys($item, ['samt', 'sgst']),
                'cess' => $this->findFirstNumberByKeys($item, ['csamt', 'cess']),
                'taxable_value' => $this->findFirstNumberByKeys($item, ['txval', 'taxable_value']),
                'status' => $this->classifyRowStatus($item),
                'tags' => $this->rowTags($label),
            ];
        }

        return $rows;
    }

    private function resolveMappedItem(array $payload, array $identifiers): array
    {
        foreach ($identifiers as $identifier) {
            if (! is_string($identifier) || $identifier === '') {
                continue;
            }

            $item = $payload[$identifier] ?? null;
            if (is_array($item) && $item !== []) {
                return $item;
            }
        }

        $rows = $this->normalizeRows($payload);
        if ($rows === []) {
            return [];
        }

        $expected = array_values(array_filter(array_map([$this, 'normalizeIdentifier'], $identifiers)));
        foreach ($rows as $row) {
            $candidate = $this->normalizeIdentifier($this->findFirstStringByKeys($row, ['ty', 'type', 'tax_head', 'tax_type', 'desc', 'description', 'label', 'nature', 'supply_type']));
            if ($candidate !== '' && in_array($candidate, $expected, true)) {
                return $row;
            }
        }

        return [];
    }

    private function taxHeadAmountFromTotals(array $payload, string $head): float
    {
        return match ($head) {
            'igst' => $this->findFirstNumberByKeys($payload, ['iamt', 'igst']),
            'cgst' => $this->findFirstNumberByKeys($payload, ['camt', 'cgst']),
            'sgst' => $this->findFirstNumberByKeys($payload, ['samt', 'sgst']),
            'cess' => $this->findFirstNumberByKeys($payload, ['csamt', 'cess']),
            default => 0.0,
        };
    }

    private function normalizeIdentifier(string $value): string
    {
        $normalized = strtolower(trim($value));
        return preg_replace('/[^a-z0-9]+/', '', $normalized) ?? '';
    }

    private function makeTable(string $id, string $title, string $caption, array $rows, array $columns, array $totals, string $emptyTitle, string $emptyDetail, array $extra = []): array
    {
        return $extra + [
            'id' => $id,
            'title' => $title,
            'caption' => $caption,
            'columns' => $columns,
            'rows' => $rows,
            'totals' => $totals,
            'empty' => ['title' => $emptyTitle, 'detail' => $emptyDetail],
        ];
    }

    private function sectionCards(): array
    {
        return [
            ['title' => 'Outward Supplies', 'slug' => 'outward', 'count' => 0, 'description' => 'Tables 3.1 and 3.2 with outward liability and inter-state tracking.', 'gradient' => 'linear-gradient(135deg,#0f766e,#14b8a6)', 'shadow' => 'rgba(15,118,110,.28)', 'icon' => 'bi-receipt-cutoff'],
            ['title' => 'Inter-state Breakup', 'slug' => 'interstate', 'count' => 0, 'description' => 'Separate recipient-wise interstate tables for unregistered, composition, and UIN recipients.', 'gradient' => 'linear-gradient(135deg,#0f172a,#334155)', 'shadow' => 'rgba(15,23,42,.28)', 'icon' => 'bi-globe2'],
            ['title' => 'Eligible ITC', 'slug' => 'itc', 'count' => 0, 'description' => 'Full Section 4 coverage including available, reversed, net, and ineligible ITC.', 'gradient' => 'linear-gradient(135deg,#166534,#22c55e)', 'shadow' => 'rgba(22,101,52,.28)', 'icon' => 'bi-wallet2'],
            ['title' => 'Exempt & Non-GST', 'slug' => 'exempt', 'count' => 0, 'description' => 'Section 5 support tables for exempt, nil, and non-GST inward supplies.', 'gradient' => 'linear-gradient(135deg,#9a3412,#f97316)', 'shadow' => 'rgba(154,52,18,.28)', 'icon' => 'bi-slash-circle'],
            ['title' => 'Interest & Late Fee', 'slug' => 'interest', 'count' => 0, 'description' => 'GST portal-style Section 5.1 interest and late fee breakup in the current dashboard UI.', 'gradient' => 'linear-gradient(135deg,#92400e,#f59e0b)', 'shadow' => 'rgba(146,64,14,.28)', 'icon' => 'bi-hourglass-split'],
        ];
    }

    private function emptyIndexRows(): array
    {
        $rows = [];
        foreach ($this->sectionCards() as $card) {
            $rows[] = [
                'section_no' => $card['slug'],
                'section_title' => $card['title'],
                'description' => $card['description'],
                'taxable_amount' => 0.0,
                'total_tax' => 0.0,
                'status' => 'Review',
                'slug' => $card['slug'],
            ];
        }

        return $rows;
    }

    private function emptySections(): array
    {
        $sections = [];
        foreach ($this->sectionCards() as $card) {
            $sections[$card['slug']] = [
                'title' => 'GSTR-3B ' . $card['title'],
                'description' => $card['description'],
                'icon' => $card['icon'],
                'metrics' => [],
                'filters' => ['tags' => ['All records' => 'all']],
                'tables' => [],
                'highlights' => ['No GSTR-3B data available for the selected period.'],
                'checks' => [],
                'charts' => [],
            ];
        }

        return $sections;
    }

    private function buildHeaders(array $ctx): array
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'APIId' => (string) ($ctx['api_id'] ?? ''),
            'APISecret' => (string) ($ctx['api_secret'] ?? ''),
            'CustomerId' => (string) ($ctx['customer_id'] ?? ''),
            'clientid' => (string) ($ctx['client_id'] ?? ''),
            'client-secret' => (string) ($ctx['client_secret'] ?? ''),
            'username' => (string) ($ctx['username'] ?? ''),
            'gstin' => (string) ($ctx['gstin'] ?? ''),
            'ret_period' => (string) ($ctx['ret_period'] ?? ''),
            'state-cd' => (string) ($ctx['state_cd'] ?? ''),
        ];

        if (! empty($ctx['auth_token'])) {
            $headers['auth-token'] = (string) $ctx['auth_token'];
        }

        if (! empty($ctx['sek'])) {
            $headers['sek'] = (string) $ctx['sek'];
        }

        return $headers;
    }

    private function extractErrorMessage(array $data, string $fallback): string
    {
        $candidates = [
            is_array($data['error'] ?? null)
                ? ($data['error']['message'] ?? $data['error']['errorMessage'] ?? $data['error']['error_desc'] ?? '')
                : ($data['error'] ?? ''),
            $data['error_message'] ?? '',
            $data['errorMessage'] ?? '',
            $data['errors'] ?? '',
            $data['error_report'] ?? '',
            $data['message'] ?? '',
            $data['status_desc'] ?? '',
        ];

        foreach ($candidates as $candidate) {
            $message = $this->normalizeProviderMessage($candidate);
            if ($message !== '') {
                return $this->sanitizeProviderDiagnostic($message);
            }
        }

        return $this->sanitizeProviderDiagnostic($fallback);
    }

    private function extractProviderErrorCode(array $data): string
    {
        $error = $data['error'] ?? null;
        $candidates = [
            is_array($error) ? ($error['error_cd'] ?? $error['errorCode'] ?? $error['code'] ?? '') : '',
            $data['error_cd'] ?? '',
            $data['errorCode'] ?? '',
            $data['error_code'] ?? '',
        ];

        foreach ($candidates as $candidate) {
            if (is_scalar($candidate) && trim((string) $candidate) !== '') {
                return $this->sanitizeProviderDiagnostic((string) $candidate);
            }
        }

        foreach (['errors', 'error_report'] as $field) {
            $code = $this->findProviderErrorCode($data[$field] ?? null);
            if ($code !== '') {
                return $this->sanitizeProviderDiagnostic($code);
            }
        }

        return '';
    }

    private function findProviderErrorCode($value): string
    {
        if (! is_array($value)) {
            return '';
        }

        foreach (['error_cd', 'errorCode', 'error_code', 'code'] as $key) {
            if (isset($value[$key]) && is_scalar($value[$key]) && trim((string) $value[$key]) !== '') {
                return (string) $value[$key];
            }
        }

        foreach ($value as $nested) {
            $code = $this->findProviderErrorCode($nested);
            if ($code !== '') {
                return $code;
            }
        }

        return '';
    }

    private function normalizeProviderMessage($value): string
    {
        if (is_scalar($value)) {
            return trim((string) $value);
        }
        if (! is_array($value)) {
            return '';
        }

        foreach (['message', 'error_message', 'errorMessage', 'description', 'detail', 'error_desc'] as $key) {
            if (isset($value[$key]) && is_scalar($value[$key]) && trim((string) $value[$key]) !== '') {
                return trim((string) $value[$key]);
            }
        }

        foreach ($value as $nested) {
            $message = $this->normalizeProviderMessage($nested);
            if ($message !== '') {
                return $message;
            }
        }

        return '';
    }

    private function sanitizeProviderDiagnostic(string $value): string
    {
        return (string) preg_replace([
            '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i',
            '/\b\d{2}[A-Z]{5}\d{4}[A-Z]\d[Z0-9][A-Z0-9]\b/i',
            '/\b[A-Z]{5}\d{4}[A-Z]\b/i',
            '/\b(client[_ -]?secret|client[_ -]?id|token|otp|txn)\b\s*[:=]\s*["\']?[^,\s"\'&}]+/i',
            '/\bBearer\s+[A-Z0-9._~-]+/i',
        ], [
            '[email masked]',
            '[gstin masked]',
            '[pan masked]',
            '$1=[masked]',
            'Bearer [masked]',
        ], $value);
    }

    private function maskEndpoint(string $endpoint): string
    {
        return (string) preg_replace_callback(
            '/([?&](?:evcOtp|otp|signId|email|gstin|retperiod|ret_period)=)[^&]*/i',
            static fn (array $match): string => $match[1] . '***MASKED***',
            $endpoint
        );
    }

    private function buildUserFacingError(string $errorCode, string $errorMessage): string
    {
        $code = strtoupper(trim($errorCode));
        $message = strtolower(trim($errorMessage));

        if ($code === 'REQ101' || str_contains($message, 'customerid not found')) {
            return 'GSTR-3B details could not be loaded because the GSTCafe customer configuration is incomplete.';
        }

        if ($code === 'RT-R1R3BAV-1007' || str_contains($message, 'auth-token') || str_contains($message, 'username is invalid')) {
            return 'GSTR-3B details could not be loaded because the GST authentication session has expired. Re-authenticate the party and retry.';
        }

        if ($code === 'RT-3BGV1002' || str_contains($message, 'not a valid gsp user')) {
            return 'GSTR-3B details are not available for this GST account through the current GSTCafe setup. Please verify the provider account and access rights.';
        }

        if ($code === 'GEN5008' || str_contains($message, 'under maintenance')) {
            return 'GSTR-3B details are temporarily unavailable because the GSTCafe provider is under maintenance. Please retry after some time.';
        }

        if ($code === 'NETWORK') {
            return 'GSTR-3B details could not be loaded because the GSTCafe service is currently unreachable. Please retry shortly.';
        }

        return 'GSTR-3B details are temporarily unavailable for the selected period. Please retry after confirming GST authentication and provider access.';
    }

    private function mergePayloads(array $left, array $right): array
    {
        foreach ($right as $key => $value) {
            if (! array_key_exists($key, $left)) {
                $left[$key] = $value;
                continue;
            }

            if (is_array($left[$key]) && is_array($value)) {
                $left[$key] = $this->mergePayloads($left[$key], $value);
            }
        }

        return $left;
    }

    private function normalizeRows($rows): array
    {
        return array_values(array_filter(is_array($rows) ? $rows : [], 'is_array'));
    }

    /**
     * $payload is the merged { cash: <WhiteBooks /ledgers/cashdtl body>, itc: <WhiteBooks /ledgers/itc body> }
     * shape produced by fetchLedgerBalances(). Field names below (op_bal, tot_rng_bal, igstbal, igstTaxBal, ...)
     * come straight from the WhiteBooks response schema used by the working ledger balance page
     * (GstPartiesController::ajax_get_ledger_data).
     */
    private function extractLedgerBalances(array $payload): array
    {
        $balances = $this->parsePaymentLedgerBalances($payload);

        return [
            'opening_cash_ledger' => max(0.0, (float) ($balances['cash_closing_total'] ?? 0)),
            'opening_credit_ledger' => array_sum(array_map(
                static fn ($amount): float => max(0.0, (float) ($amount ?? 0)),
                (array) ($balances['itc_opening'] ?? [])
            )),
        ];
    }

    private function extractLedgerHeadBreakdown(array $payload, bool $useClosingCash = false): array
    {
        $balances = $this->parsePaymentLedgerBalances($payload);
        $cash = $useClosingCash ? $balances['cash_closing'] : $balances['cash_opening'];
        $credit = array_map(
            static fn ($amount): float => max(0.0, (float) ($amount ?? 0)),
            $balances['itc_opening']
        );

        return [
            'credit' => $credit,
            'cash' => $cash,
        ];
    }

    private function parsePaymentLedgerBalances(array $payload): array
    {
        $cash = is_array($payload['cash'] ?? null) ? $payload['cash'] : [];
        $itc = is_array($payload['itc'] ?? null) ? $payload['itc'] : [];

        return $this->ledgerBalanceService->parsePaymentBalances($cash, $itc);
    }

    private function missingLedgerBalanceAmounts(array $payload): array
    {
        return $this->parsePaymentLedgerBalances($payload)['missing'];
    }

    private function emptyTaxHeadAmounts(): array
    {
        return ['igst' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'cess' => 0.0];
    }

    private function emptyCashLedgerHeadBreakdown(): array
    {
        return [
            'igst' => ['tax' => 0.0, 'interest' => 0.0, 'late_fee' => 0.0, 'other' => 0.0, 'penalty' => 0.0, 'total' => 0.0],
            'cgst' => ['tax' => 0.0, 'interest' => 0.0, 'late_fee' => 0.0, 'other' => 0.0, 'penalty' => 0.0, 'total' => 0.0],
            'sgst' => ['tax' => 0.0, 'interest' => 0.0, 'late_fee' => 0.0, 'other' => 0.0, 'penalty' => 0.0, 'total' => 0.0],
            'cess' => ['tax' => 0.0, 'interest' => 0.0, 'late_fee' => 0.0, 'other' => 0.0, 'penalty' => 0.0, 'total' => 0.0],
        ];
    }

    private function toFloat($value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_string($value)) {
            $normalized = preg_replace('/[^0-9.\-]/', '', $value);
            if ($normalized !== null && $normalized !== '' && is_numeric($normalized)) {
                return (float) $normalized;
            }
        }

        return 0.0;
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

    private function findFirstNumberByKeys(array $payload, array $keys, float $default = 0.0): float
    {
        $normalizedKeys = array_map('strtolower', $keys);
        foreach ($payload as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), $normalizedKeys, true) && is_scalar($value) && $value !== '') {
                return (float) $value;
            }
            if (is_array($value)) {
                $candidate = $this->findFirstNumberByKeys($value, $keys, $default);
                if ($candidate !== $default) {
                    return $candidate;
                }
            }
        }

        return $default;
    }

    private function classifyRowStatus(array $row): string
    {
        $value = strtolower($this->findFirstStringByKeys($row, ['status', 'sts', 'desc', 'remark']));
        if (str_contains($value, 'review') || str_contains($value, 'pending')) {
            return 'Review';
        }
        if (str_contains($value, 'block') || str_contains($value, 'ineligible')) {
            return 'Ineligible';
        }

        return 'Available';
    }

    private function rowTags(string $label): array
    {
        $slug = strtolower(str_replace([' ', '/', '(', ')'], ['-', '-', '', ''], $label));
        $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug) ?? 'row';
        $slug = trim($slug, '-');
        $tags = [$slug];
        if (str_contains($slug, 'zero')) {
            $tags[] = 'zero-rated';
        }
        if (str_contains($slug, 'import')) {
            $tags[] = 'import';
        }
        if (str_contains($slug, 'reverse')) {
            $tags[] = 'reverse-charge';
        }
        if (str_contains($slug, 'ineligible')) {
            $tags[] = 'ineligible';
        }
        if (str_contains($slug, 'outward')) {
            $tags[] = 'taxable';
        }

        return array_values(array_unique($tags));
    }

    private function sumByKey(array $rows, string $key): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            $sum += (float) ($row[$key] ?? 0);
        }

        return $sum;
    }

    private function sumTaxTable(array $rows): float
    {
        return $this->sumByKey($rows, 'igst')
            + $this->sumByKey($rows, 'cgst')
            + $this->sumByKey($rows, 'sgst')
            + $this->sumByKey($rows, 'cess');
    }

    private function sumTaxRows(array $rows, string $firstKey, array $extraKeys = []): array
    {
        $totals = [
            $firstKey => 'Total',
            'taxable_value' => $this->sumByKey($rows, 'taxable_value'),
            'igst' => $this->sumByKey($rows, 'igst'),
            'cgst' => $this->sumByKey($rows, 'cgst'),
            'sgst' => $this->sumByKey($rows, 'sgst'),
            'cess' => $this->sumByKey($rows, 'cess'),
            'tax_amount' => $this->sumByKey($rows, 'tax_amount'),
            'status' => 'Ready',
        ];

        foreach ($extraKeys as $key) {
            $totals[$key] = $this->sumByKey($rows, $key);
        }

        return $totals;
    }

    private function groupPaymentRowsForTable(array $rows): array
    {
        return $rows;
    }

    private function formatReturnPeriodLabel(string $returnPeriod): string
    {
        if (preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/', $returnPeriod, $matches)) {
            $date = \DateTime::createFromFormat('!m', $matches[1]);
            return ($date ? $date->format('M') : $matches[1]) . ' ' . $matches[2];
        }

        return $returnPeriod !== '' ? $returnPeriod : date('M Y');
    }

    private function hasSectionData(array $sections): bool
    {
        foreach ($sections as $section) {
            foreach (($section['tables'] ?? []) as $table) {
                if (! empty($table['rows'])) {
                    return true;
                }
            }
        }

        return false;
    }

    private function datasetSectionRowCount(array $dataset): int
    {
        $count = 0;
        foreach ((array) ($dataset['sections'] ?? []) as $section) {
            foreach ((array) ($section['tables'] ?? []) as $table) {
                $count += count((array) ($table['rows'] ?? []));
            }
        }

        return $count;
    }

    private function sectionTaxableAmount(string $slug, array $summary, array $section): float
    {
        return match ($slug) {
            'outward' => (float) ($summary['total_taxable_value'] ?? 0),
            'interstate' => (float) ($summary['interstate_taxable_value'] ?? 0),
            'itc' => (float) ($summary['total_itc_available'] ?? 0),
            'payment' => (float) ($summary['tax_payable'] ?? 0),
            default => 0.0,
        };
    }

    private function sectionTotalTax(string $slug, array $summary, array $section): float
    {
        return match ($slug) {
            'outward' => (float) ($summary['total_output_tax'] ?? 0),
            'interstate' => (float) ($summary['total_igst'] ?? 0),
            'itc' => (float) ($summary['net_itc'] ?? 0),
            'payment' => (float) ($summary['tax_paid'] ?? 0),
            default => 0.0,
        };
    }

    private function sectionStatus(array $section): string
    {
        foreach (($section['checks'] ?? []) as $check) {
            if (($check['status'] ?? '') === 'Review') {
                return 'Review';
            }
        }

        return ! empty($section['tables']) ? 'Available' : 'Review';
    }

    private function findRowAmount(array $rows, string $label, string $key): float
    {
        foreach ($rows as $row) {
            if (($row['nature'] ?? $row['description'] ?? '') === $label) {
                return (float) ($row[$key] ?? 0);
            }
        }

        return 0.0;
    }
}
