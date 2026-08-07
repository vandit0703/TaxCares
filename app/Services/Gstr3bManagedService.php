<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class Gstr3bManagedService
{
    private GstApi $config;

    public function __construct(?GstApi $config = null)
    {
        helper('gst_ui');
        $this->config = $config ?? config('GstApi');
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

        $retsum = $this->callManagedApi('GET', trim((string) $this->config->gstr3bRetsumEndpoint), $ctx, [
            '{RETPERIOD}' => $returnPeriod,
            '{GSTIN}' => $gstin,
        ], 'GSTR-3B RETSUM');

        $autoliab = $this->callManagedApi('GET', trim((string) $this->config->gstr3bAutoLiabilityEndpoint), $ctx, [
            '{RETPERIOD}' => $returnPeriod,
            '{GSTIN}' => $gstin,
        ], 'GSTR-3B AUTOLIAB');

        $ledger = $this->fetchLedgerBalances($ctx);

        $rawData = $this->mergePayloads(
            is_array($retsum['data'] ?? null) ? $retsum['data'] : [],
            is_array($autoliab['data'] ?? null) ? $autoliab['data'] : []
        );
        if (is_array($ledger['data'] ?? null) && $ledger['data'] !== []) {
            $rawData['_ledger_balance'] = $ledger['data'];
        }

        $dataset = $this->buildDashboardDataset($rawData, $returnPeriod, $gstin, [
            'retsum_ok' => (bool) ($retsum['ok'] ?? false),
            'autoliab_ok' => (bool) ($autoliab['ok'] ?? false),
        ]);
        $dataset = $this->applyLedgerBalancesToDataset($dataset, is_array($ledger['data'] ?? null) ? $ledger['data'] : []);
        $dataset = $this->refreshDatasetFromTables($dataset);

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

        return $this->requestConfiguredEndpoint(
            'PUT',
            trim((string) $this->config->saveGstr3bEndpoint),
            $ctx,
            $payload,
            'Save GSTR-3B endpoint is not configured.',
            'GSTR-3B SAVE'
        );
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

    public function buildSavePayloadFromDataset(array $dataset, string $gstin, string $returnPeriod): array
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

        return [
            'gstin' => $gstin,
            'ret_period' => $returnPeriod,
            'sup_details' => [
                'osup_det' => $this->taxRowByNatureAliases($table31Rows, ['Outward taxable supplies (other than zero rated, nil rated and exempted)', 'Outward taxable supplies']),
                'osup_zero' => $this->taxRowByNatureAliases($table31Rows, ['Outward taxable supplies (zero rated)', 'Zero rated supplies']),
                'osup_nil_exmp' => $this->taxRowByNatureAliases($table31Rows, ['Other outward supplies (nil rated, exempted)', 'Nil/exempt supplies']),
                'isup_rev' => $this->taxRowByNatureAliases($table31Rows, ['Inward supplies liable to reverse charge', 'Reverse charge supplies']),
                'osup_nongst' => $this->taxRowByNatureAliases($table31Rows, ['Non-GST outward supplies']),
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
                'isup_details' => [
                    $this->inwardSupplyRow($table5Rows, 'From a supplier under composition scheme, exempt and nil rated supply', 'GST'),
                    $this->inwardSupplyRow($table5Rows, 'Non-GST supply', 'NONGST'),
                ],
            ],
            'intr_ltfee' => [
                'intr_details' => $this->interestRowsToTaxTotals($tableInterestRows, 'interest_amount'),
                'ltfee_details' => $this->interestRowsToTaxTotals($tableInterestRows, 'late_fee_amount'),
            ],
            'eco_dtls' => [
                'eco_sup' => ['txval' => 0.0, 'iamt' => 0.0, 'camt' => 0.0, 'samt' => 0.0, 'csamt' => 0.0],
                'eco_reg_sup' => ['txval' => 0.0, 'iamt' => 0.0, 'camt' => 0.0, 'samt' => 0.0, 'csamt' => 0.0],
            ],
        ];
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

        return $this->requestConfiguredEndpoint(
            'PUT',
            trim((string) $this->config->saveGstr3bEndpoint),
            $ctx,
            $payload,
            'Save GSTR-3B endpoint is not configured.',
            'GSTR-3B SAVE'
        );
    }

    public function fetchLedgerBalances(array $ctx): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));

        $result = $this->callManagedApi('GET', trim((string) $this->config->gstr3bLedgerBalanceEndpoint), $ctx, [
            '{RETPERIOD}' => $returnPeriod,
            '{GSTIN}' => $gstin,
        ], 'GSTR-3B LEDGER BAL');

        $payload = is_array($result['data'] ?? null) ? $result['data'] : [];

        return [
            'ok' => (bool) ($result['ok'] ?? false),
            'data' => $payload,
            'balances' => $this->extractLedgerBalances($payload),
            'status_code' => (int) ($result['status_code'] ?? 0),
            'raw' => (string) ($result['raw'] ?? ''),
            'error' => (string) ($result['error'] ?? ''),
            'error_code' => (string) ($result['error_code'] ?? ''),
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

    private function callManagedApi(string $method, string $endpoint, array $ctx, array $replacements, string $label): array
    {
        if ($endpoint === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => $label . ' endpoint is not configured.',
                'error_code' => 'CONFIG',
            ];
        }

        $url = strtr($endpoint, $replacements);

        try {
            $client = Services::curlrequest();
            $response = $client->request($method, $url, [
                'headers' => $this->buildHeaders($ctx),
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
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
                        'url'      => $url,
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
                    'url' => $url,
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

    private function requestConfiguredEndpoint(string $method, string $endpoint, array $ctx, array $payload, string $missingMessage, string $label): array
    {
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

    private function requestJson(string $method, string $endpoint, array $ctx, array $jsonBody, string $label): array
    {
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
                        'url'      => $endpoint,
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
                    'url' => $endpoint,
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

        return [
            'gstin' => $gstin,
            'ret_period' => $returnPeriod,
            'sup_details' => $this->buildSaveSupDetails($structured['sup_details'] ?? []),
            'inter_sup' => $this->buildSaveInterSup($structured['inter_sup'] ?? []),
            'itc_elg' => $this->buildSaveItcElg($structured['itc_elg'] ?? []),
            'inward_sup' => $this->buildSaveInwardSup($structured['inward_sup'] ?? []),
            'intr_ltfee' => $this->buildSaveInterestLateFee($structured['intr_ltfee'] ?? []),
            'eco_dtls' => $this->buildSaveEcoDetails($structured['eco_dtls'] ?? []),
        ];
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

    private function taxRowByNatureAliases(array $rows, array $aliases): array
    {
        $expected = array_values(array_filter(array_map([$this, 'normalizeIdentifier'], $aliases)));
        foreach ($rows as $row) {
            $nature = $this->normalizeIdentifier(trim((string) ($row['nature'] ?? '')));
            if ($nature !== '' && in_array($nature, $expected, true)) {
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
        $totals = ['txval' => 0.0, 'iamt' => 0.0, 'camt' => 0.0, 'samt' => 0.0, 'csamt' => 0.0];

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
        return [
            'eco_sup' => $this->buildTaxHeadTotals(is_array($source['eco_sup'] ?? null) ? $source['eco_sup'] : []),
            'eco_reg_sup' => $this->buildTaxHeadTotals(is_array($source['eco_reg_sup'] ?? null) ? $source['eco_reg_sup'] : []),
        ];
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
        $message = trim((string) (($data['error']['message'] ?? '') ?: ($data['message'] ?? '')));
        return $message !== '' ? $message : $fallback;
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

    private function extractLedgerBalances(array $payload): array
    {
        return [
            'opening_cash_ledger' => max(0.0, $this->resolveLedgerTotal($payload, ['cash', 'cash_bal', 'cash_balance', 'cashledger', 'cash_ledger'], ['cash_bal', 'cash_balance', 'cash_total', 'cash_ledger_balance'])),
            'opening_credit_ledger' => max(0.0, $this->resolveLedgerTotal($payload, ['itc', 'itc_bal', 'itc_balance', 'credit', 'credit_balance', 'creditledger', 'credit_ledger', 'itcledger', 'itc_ledger'], ['itc_bal', 'itc_balance', 'credit_balance', 'credit_ledger_balance', 'itc_ledger_balance'])),
        ];
    }

    private function extractLedgerHeadBreakdown(array $payload): array
    {
        $creditBucket = $this->findNestedArrayByKeys($payload, ['itc_bal', 'itc_balance', 'credit_balance', 'credit_ledger', 'itc_ledger']);
        $cashBucket = $this->findNestedArrayByKeys($payload, ['cash_bal', 'cash_balance', 'cash_ledger']);
        $credit = $this->emptyTaxHeadAmounts();
        $cash = $this->emptyCashLedgerHeadBreakdown();

        foreach (array_keys($credit) as $head) {
            $credit[$head] = max(0.0, $this->findFirstNumberByKeys($creditBucket, [$head . '_bal', $head, $this->ledgerHeadAmountKey($head)]));

            $headBucket = is_array($cashBucket[$head] ?? null) ? $cashBucket[$head] : [];
            $cash[$head] = [
                'tax' => max(0.0, $this->findFirstNumberByKeys($headBucket, ['tx', 'tax'])),
                'interest' => max(0.0, $this->findFirstNumberByKeys($headBucket, ['intr', 'interest'])),
                'late_fee' => max(0.0, $this->findFirstNumberByKeys($headBucket, ['fee', 'late_fee'])),
                'other' => max(0.0, $this->findFirstNumberByKeys($headBucket, ['oth', 'other'])),
                'penalty' => max(0.0, $this->findFirstNumberByKeys($headBucket, ['pen', 'penalty'])),
                'total' => max(0.0, $this->findFirstNumberByKeys($cashBucket, [$head . '_tot_bal'], $this->sumCashBucket($headBucket))),
            ];
        }

        return [
            'credit' => $credit,
            'cash' => $cash,
        ];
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

    private function ledgerHeadAmountKey(string $head): string
    {
        return match ($head) {
            'igst' => 'iamt',
            'cgst' => 'camt',
            'sgst' => 'samt',
            'cess' => 'csamt',
            default => $head,
        };
    }

    private function sumCashBucket(array $bucket): float
    {
        return max(
            0.0,
            $this->findFirstNumberByKeys($bucket, ['tx', 'tax'])
            + $this->findFirstNumberByKeys($bucket, ['intr', 'interest'])
            + $this->findFirstNumberByKeys($bucket, ['fee', 'late_fee'])
            + $this->findFirstNumberByKeys($bucket, ['oth', 'other'])
            + $this->findFirstNumberByKeys($bucket, ['pen', 'penalty'])
        );
    }

    private function resolveLedgerTotal(array $payload, array $bucketKeys, array $directKeys): float
    {
        $bucket = $this->findNestedArrayByKeys($payload, $bucketKeys);
        if ($bucket !== []) {
            $explicitTotal = $this->findFirstNumberByKeys($bucket, ['tot_rng_bal', 'tot_bal', 'total_balance', 'balance', 'bal', 'closing_balance', 'opening_balance'], -1.0);
            if ($explicitTotal >= 0) {
                return $explicitTotal;
            }

            return $this->sumLedgerHeadValues($bucket);
        }

        return $this->findFirstNumberByKeys($payload, $directKeys, 0.0);
    }

    private function findNestedArrayByKeys(array $payload, array $keys): array
    {
        $expected = array_values(array_filter(array_map([$this, 'normalizeIdentifier'], $keys)));
        foreach ($payload as $key => $value) {
            $normalizedKey = is_string($key) ? $this->normalizeIdentifier($key) : '';
            if ($normalizedKey !== '' && in_array($normalizedKey, $expected, true) && is_array($value)) {
                return $value;
            }

            if (is_array($value)) {
                $found = $this->findNestedArrayByKeys($value, $keys);
                if ($found !== []) {
                    return $found;
                }
            }
        }

        return [];
    }

    private function sumLedgerHeadValues(array $payload): float
    {
        return $this->findFirstNumberByKeys($payload, ['igst_bal', 'igst', 'iamt'], 0.0)
            + $this->findFirstNumberByKeys($payload, ['cgst_bal', 'cgst', 'camt'], 0.0)
            + $this->findFirstNumberByKeys($payload, ['sgst_bal', 'sgst', 'samt'], 0.0)
            + $this->findFirstNumberByKeys($payload, ['cess_bal', 'cess', 'csamt'], 0.0);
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