<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class Gstr2bManagedService
{
    private GstApi $config;
    private GSTApiService $api;

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->api = new GSTApiService($this->config);
    }

    public function generateReturn(array $ctx): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));
        $email = trim((string) ($ctx['email'] ?? ''));

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin)
            || ! preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/', $returnPeriod)
            || $email === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-2B generation requires a valid GSTIN, MMYYYY return period, and email.',
                'error_code' => 'VALIDATION',
            ];
        }

        $missingHeaders = [];
        foreach ([
            'gst_username' => trim((string) ($ctx['gst_username'] ?? $ctx['username'] ?? '')),
            'state_cd' => trim((string) ($ctx['state_cd'] ?? '')),
            'ip_address' => trim((string) ($ctx['ip_address'] ?? $ctx['ip_usr'] ?? '')),
            'txn' => trim((string) ($ctx['txn'] ?? '')),
            'client_id' => trim((string) ($ctx['client_id'] ?? $this->config->clientId)),
            'client_secret' => trim((string) ($ctx['client_secret'] ?? $this->config->clientSecret)),
        ] as $header => $value) {
            if ($value === '') $missingHeaders[] = $header;
        }
        if ($missingHeaders !== []) {
            return [
                'ok' => false,
                'status_code' => 401,
                'data' => [],
                'raw' => '',
                'error' => 'GSTR-2B generation request context is incomplete: ' . implode(', ', $missingHeaders) . '.',
                'error_code' => 'GST_AUTH_CONTEXT_INCOMPLETE',
            ];
        }

        $endpoint = 'https://api.whitebooks.in/gstr2b/gen2b?' . http_build_query(['email' => $email]);
        $requestContext = $ctx;
        $requestContext['whitebooks_new_api'] = true;
        $requestContext['extra_headers'] = array_merge(
            is_array($ctx['extra_headers'] ?? null) ? $ctx['extra_headers'] : [],
            ['gstin' => $gstin, 'ret_period' => $returnPeriod]
        );

        $apiResponse = $this->api->executeRequest('PUT', $endpoint, $requestContext, null, 'GENERATE_GSTR2B');
        $statusCode = (int) ($apiResponse['status'] ?? $apiResponse['status_code'] ?? 0);
        $data = is_array($apiResponse['data'] ?? null) ? $apiResponse['data'] : [];
        $raw = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '';
        $statusCd = (string) ($data['status_cd'] ?? '');
        $ok = ($apiResponse['success'] ?? false)
            && $statusCode >= 200
            && $statusCode < 300
            && $statusCd === '1'
            && $data !== [];

        if ($ok) {
            return ['ok' => true, 'status_code' => $statusCode, 'data' => $data, 'raw' => $raw];
        }

        return [
            'ok' => false,
            'status_code' => $statusCode,
            'data' => $data,
            'raw' => $raw,
            'error' => $this->extractErrorMessage($data, 'WhiteBooks GSTR-2B generation failed.'),
            'error_code' => (string) ($apiResponse['error_code'] ?? $data['error']['error_cd'] ?? 'API_ERROR'),
        ];
    }

    public function fetchReturn(array $ctx, ?int $fileNum = null): array
    {
        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));
        $email = trim((string) ($ctx['email'] ?? ''));

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin)
            || ! preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/', $returnPeriod)
            || $email === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'dataset' => $this->emptyDataset($returnPeriod),
                'raw' => '',
                'error' => 'GSTIN, return period, and email are required for GSTR-2B fetch.',
                'error_code' => 'VALIDATION',
            ];
        }

        $endpoint = 'https://api.whitebooks.in/gstr2b/all';
        $ctx['whitebooks_new_api'] = true;

        $missingHeaders = [];
        foreach ([
            'gst_username' => trim((string) ($ctx['gst_username'] ?? $ctx['username'] ?? '')),
            'state_cd' => trim((string) ($ctx['state_cd'] ?? '')),
            'ip_address' => trim((string) ($ctx['ip_address'] ?? $ctx['ip_usr'] ?? '')),
            'txn' => trim((string) ($ctx['txn'] ?? '')),
            'client_id' => trim((string) ($ctx['client_id'] ?? $this->config->clientId)),
            'client_secret' => trim((string) ($ctx['client_secret'] ?? $this->config->clientSecret)),
        ] as $header => $value) {
            if ($value === '') $missingHeaders[] = $header;
        }
        if ($missingHeaders !== []) {
            return [
                'ok' => false,
                'status_code' => 401,
                'data' => [],
                'dataset' => $this->emptyDataset($returnPeriod),
                'raw' => '',
                'error' => 'GSTR-2B request context is incomplete: ' . implode(', ', $missingHeaders) . '.',
                'error_code' => 'GST_AUTH_CONTEXT_INCOMPLETE',
            ];
        }

        $queryData = [
            'gstin' => $gstin,
            'rtnprd' => $returnPeriod,
            'email' => $email,
        ];
        if ($fileNum !== null && $fileNum > 0) {
            $queryData['filenum'] = (string) $fileNum;
        }
        $query = http_build_query($queryData);

        $url = $endpoint . '?' . $query;

        $apiResponse = $this->api->executeRequest('GET', $url, $ctx, null, 'FETCH_GSTR2B');

        $statusCode = (int) ($apiResponse['status'] ?? 0);
        $data = is_array($apiResponse['data'] ?? null) ? $apiResponse['data'] : [];
        $raw = '';
        if (is_string($apiResponse['raw'] ?? null) && $apiResponse['raw'] !== '') {
            $raw = $apiResponse['raw'];
        } elseif ($data !== []) {
            $raw = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '';
        }

        $statusCd = (string) ($data['status_cd'] ?? '');
        $dataset = $this->normalizeDataset($data, $returnPeriod);
        $ok = ($apiResponse['success'] ?? false)
            && ($statusCode >= 200 && $statusCode < 300)
            && $statusCd === '1'
            && $data !== [];

        if ($ok) {
            return [
                'ok' => true,
                'status_code' => $statusCode,
                'data' => $data,
                'dataset' => $dataset,
                'raw' => $raw,
            ];
        }

        $errorMessage = $data === []
            ? 'WhiteBooks returned an empty GSTR-2B response.'
            : $this->extractErrorMessage($data, 'WhiteBooks GSTR-2B request failed.');
        $errorCode = (string) ($apiResponse['error_code'] ?? ($data['error']['error_cd'] ?? ''));

        return [
            'ok' => false,
            'status_code' => $statusCode,
            'data' => $data,
            'dataset' => $this->emptyDataset($returnPeriod),
            'raw' => $raw,
            'error' => $errorMessage,
            'error_code' => $errorCode,
        ];
    }

    private function normalizeDataset(array $data, string $returnPeriod): array
    {
        $b2b = $this->normalizeB2bRows($this->collectArraysByKeys($data, ['b2b']));
        $b2ba = $this->normalizeB2bRows($this->collectArraysByKeys($data, ['b2ba']), true);
        $cdnr = $this->normalizeCdnrRows($this->collectArraysByKeys($data, ['cdnr']));
        $cdnra = $this->normalizeCdnrRows($this->collectArraysByKeys($data, ['cdnra']), true);
        $isd = $this->normalizeIsdRows($this->collectArraysByKeys($data, ['isd']));
        $isda = $this->normalizeIsdRows($this->collectArraysByKeys($data, ['isda']), true);
        $impg = $this->normalizeImportGoodsRows($this->collectArraysByKeys($data, ['impg']), false, 'Overseas');
        $impgAmendments = $this->normalizeImportGoodsRows($this->collectArraysByKeys($data, ['impga']), true, 'Overseas');
        $impgSez = $this->normalizeImportGoodsRows($this->collectArraysByKeys($data, ['impgsez']), false, 'SEZ');
        $impgSezAmendments = $this->normalizeImportGoodsRows($this->collectArraysByKeys($data, ['impgseza']), true, 'SEZ');
        $imps = $this->normalizeImportServiceRows($this->collectArraysByKeys($data, ['imps']));
        $ecom = $this->normalizeEcomRows($this->collectArraysByKeys($data, ['ecom', 'eco']));
        $ecoma = $this->normalizeEcomRows($this->collectArraysByKeys($data, ['ecoma', 'ecoa']), true);

        $imports = array_values(array_merge($impg, $impgAmendments, $impgSez, $impgSezAmendments, $imps));
        $creditNotes = array_values(array_filter(array_merge($cdnr, $cdnra), static fn (array $row): bool => ($row['note_type'] ?? '') === 'Credit'));
        $debitNotes = array_values(array_filter(array_merge($cdnr, $cdnra), static fn (array $row): bool => ($row['note_type'] ?? '') === 'Debit'));
        $amendments = $this->buildAmendmentRows($b2ba, $cdnra, $isda, $impgAmendments, $impgSezAmendments, $ecoma);

        return [
            'summary' => $this->buildSummary($returnPeriod, [
                'b2b' => $b2b,
                'b2ba' => $b2ba,
                'cdnr' => $cdnr,
                'cdnra' => $cdnra,
                'isd' => $isd,
                'isda' => $isda,
                'impg' => $impg,
                'impg_amendments' => $impgAmendments,
                'impgsez' => $impgSez,
                'impgsez_amendments' => $impgSezAmendments,
                'imps' => $imps,
                'ecom' => $ecom,
                'ecoma' => $ecoma,
                'credit_notes' => $creditNotes,
                'debit_notes' => $debitNotes,
                'amendments' => $amendments,
            ]),
            'b2b' => $b2b,
            'b2ba' => $b2ba,
            'cdnr' => $cdnr,
            'cdnra' => $cdnra,
            'credit_notes' => $creditNotes,
            'debit_notes' => $debitNotes,
            'isd' => $isd,
            'isda' => $isda,
            'impg' => $impg,
            'impg_amendments' => $impgAmendments,
            'impgsez' => $impgSez,
            'impgsez_amendments' => $impgSezAmendments,
            'imps' => $imps,
            'ecom' => $ecom,
            'ecoma' => $ecoma,
            'imports' => $imports,
            'amendments' => $amendments,
        ];
    }

    private function normalizeB2bRows(array $rows, bool $isAmendment = false): array
    {
        $normalized = [];

        foreach ($this->normalizeRows($rows) as $party) {
            $supplierGstin = $this->findFirstStringByKeys($party, ['ctin', 'supplier_gstin', 'gstin']);
            $supplierName = $this->findFirstStringByKeys($party, ['trdnm', 'trade_name', 'supplier_name', 'lgnm', 'legal_name']);
            $invoices = $this->normalizeRows($party['inv'] ?? $party['invoices'] ?? []);

            if ($invoices === [] && $this->looksLikeFlatInvoice($party)) {
                $invoices = [$party];
            }

            foreach ($invoices as $invoice) {
                $taxes = $this->extractTaxTotals($invoice);
                $status = $this->mapAvailabilityStatus($invoice);
                $filingDate = $this->normalizeDate($this->findFirstStringByKeys($invoice, ['filing_date', 'cfs', 'fp']));

                $normalized[] = [
                    'supplier_gstin' => $supplierGstin !== '' ? $supplierGstin : $this->findFirstStringByKeys($invoice, ['ctin', 'supplier_gstin', 'gstin']),
                    'supplier_name' => $supplierName !== '' ? $supplierName : $this->findFirstStringByKeys($invoice, ['trdnm', 'trade_name', 'supplier_name', 'lgnm', 'legal_name']),
                    'invoice_no' => $this->findFirstStringByKeys($invoice, ['inum', 'inv_no', 'invoice_no', 'invoice_number', 'document_number', 'docnum', 'num']),
                    'invoice_date' => $this->normalizeDate($this->findFirstStringByKeys($invoice, ['idt', 'dt', 'docdt', 'invoice_date', 'invoice_dt', 'inv_date', 'document_date'])),
                    'invoice_value' => $this->findFirstNumberByKeys($invoice, ['val', 'invoice_value'], $taxes['invoice_value']),
                    'taxable_value' => $taxes['taxable_value'],
                    'cgst' => $taxes['cgst'],
                    'sgst' => $taxes['sgst'],
                    'igst' => $taxes['igst'],
                    'cess' => $taxes['cess'],
                    'invoice_type' => $this->findFirstStringByKeys($invoice, ['inv_typ', 'invoice_type']) ?: 'Regular',
                    'place_of_supply' => $this->findFirstStringByKeys($invoice, ['pos', 'place_of_supply', 'pos_cd']),
                    'reverse_charge' => $this->mapYesNo($this->findFirstStringByKeys($invoice, ['rchrg', 'reverse_charge', 'rcm', 'rc'])),
                    'itc_availability' => $status['itc_availability'],
                    'status' => $status['status'],
                    'filing_date' => $filingDate,
                    'source_type' => $this->findFirstStringByKeys($invoice, ['source_type', 'src', 'doctype', 'doc_type']) ?: ($isAmendment ? 'Amendment' : 'GSTR-1'),
                    'irn' => $this->findFirstStringByKeys($invoice, ['irn']),
                    'irn_generated_date' => $this->normalizeDate($this->findFirstStringByKeys($invoice, ['irngendate', 'irn_generated_date', 'irn_gen_dt'])),
                    'ims_status' => $this->findFirstStringByKeys($invoice, ['ims_status', 'ims', 'ims_sts']) ?: $status['status'],
                    'original_invoice_no' => $this->findFirstStringByKeys($invoice, ['oinum', 'odocnum', 'orig_invoice_no', 'original_invoice_no', 'original_document_number']),
                    'original_invoice_date' => $this->normalizeDate($this->findFirstStringByKeys($invoice, ['oidt', 'odt', 'orig_invoice_date', 'original_invoice_date', 'original_document_date'])),
                    'document_type' => $isAmendment ? 'B2BA' : 'B2B',
                    'section_slug' => $isAmendment ? 'b2ba' : 'b2b',
                    'is_amendment' => $isAmendment,
                    'details' => [
                        'Filing date' => $filingDate,
                        'Source type' => $this->findFirstStringByKeys($invoice, ['source_type', 'src', 'doctype', 'doc_type']) ?: ($isAmendment ? 'Amendment' : 'GSTR-1'),
                        'Original invoice' => $this->findFirstStringByKeys($invoice, ['oinum', 'odocnum', 'orig_invoice_no', 'original_invoice_no', 'original_document_number']),
                    ],
                ];
            }
        }

        return array_values(array_filter($normalized, static fn (array $row): bool => $row['invoice_no'] !== '' || $row['supplier_gstin'] !== '' || $row['taxable_value'] > 0));
    }

    private function normalizeCdnrRows(array $rows, bool $isAmendment = false): array
    {
        $normalized = [];

        foreach ($this->normalizeRows($rows) as $party) {
            $supplierGstin = $this->findFirstStringByKeys($party, ['ctin', 'supplier_gstin', 'gstin']);
            $supplierName = $this->findFirstStringByKeys($party, ['trdnm', 'trade_name', 'supplier_name', 'lgnm', 'legal_name']);
            $notes = $this->normalizeRows($party['nt'] ?? $party['notes'] ?? []);

            if ($notes === [] && $this->looksLikeFlatNote($party)) {
                $notes = [$party];
            }

            foreach ($notes as $note) {
                $taxes = $this->extractTaxTotals($note);
                $rawNoteType = $this->findFirstStringByKeys($note, ['ntty', 'note_type', 'type', 'nt_type', 'typ', 'doc_type']);
                $noteType = $this->mapNoteType($rawNoteType);
                $mappedStatus = $this->mapAvailabilityStatus($note);
                $status = $noteType === 'Credit' && $mappedStatus['status'] === 'Eligible' ? 'Action' : $mappedStatus['status'];
                $filingDate = $this->normalizeDate($this->findFirstStringByKeys($note, ['filing_date', 'cfs', 'fp']));

                $normalized[] = [
                    'supplier_gstin' => $supplierGstin !== '' ? $supplierGstin : $this->findFirstStringByKeys($note, ['ctin', 'supplier_gstin', 'gstin']),
                    'supplier_name' => $supplierName !== '' ? $supplierName : $this->findFirstStringByKeys($note, ['trdnm', 'trade_name', 'supplier_name', 'lgnm', 'legal_name']),
                    'note_no' => $this->findFirstStringByKeys($note, ['nt_num', 'ntnum', 'nt_no', 'note_no', 'note_number', 'document_number', 'doc_num', 'docnum', 'docno', 'inum', 'num']),
                    'note_date' => $this->normalizeDate($this->findFirstStringByKeys($note, ['nt_dt', 'dt', 'docdt', 'note_date', 'document_date', 'idt'])),
                    'note_type' => $noteType,
                    'invoice_value' => $taxes['invoice_value'],
                    'taxable_value' => $taxes['taxable_value'],
                    'cgst' => $taxes['cgst'],
                    'sgst' => $taxes['sgst'],
                    'igst' => $taxes['igst'],
                    'cess' => $taxes['cess'],
                    'invoice_type' => $this->findFirstStringByKeys($note, ['inv_typ', 'invoice_type']) ?: 'Regular',
                    'place_of_supply' => $this->findFirstStringByKeys($note, ['pos', 'place_of_supply', 'pos_cd']),
                    'reverse_charge' => $this->mapYesNo($this->findFirstStringByKeys($note, ['rchrg', 'reverse_charge', 'rcm', 'rc'])),
                    'itc_availability' => $noteType === 'Credit' ? 'Reversal' : $mappedStatus['itc_availability'],
                    'itc_impact' => $noteType === 'Credit' ? 'Reverse ITC' : 'Additional ITC',
                    'status' => $status,
                    'filing_date' => $filingDate,
                    'irn' => $this->findFirstStringByKeys($note, ['irn']),
                    'ims_status' => $this->findFirstStringByKeys($note, ['ims_status', 'ims', 'ims_sts']) ?: $status,
                    'original_document' => $this->findFirstStringByKeys($note, ['ont_num', 'ontnum', 'odocnum', 'orig_note_no', 'original_note_no', 'original_note_number', 'oinum', 'original_document_number']),
                    'document_type' => $isAmendment ? 'CDNRA' : 'CDNR',
                    'section_slug' => $isAmendment ? 'cdnra' : 'cdnr',
                    'is_amendment' => $isAmendment,
                    'details' => [
                        'Filing date' => $filingDate,
                        'Original document' => $this->findFirstStringByKeys($note, ['ont_num', 'ontnum', 'odocnum', 'orig_note_no', 'original_note_no', 'original_note_number', 'oinum', 'original_document_number']),
                        'IRN' => $this->findFirstStringByKeys($note, ['irn']),
                    ],
                ];
            }
        }

        return array_values(array_filter($normalized, static fn (array $row): bool => $row['note_no'] !== '' || $row['supplier_gstin'] !== '' || $row['taxable_value'] > 0));
    }

    private function normalizeIsdRows(array $rows, bool $isAmendment = false): array
    {
        $normalized = [];

        foreach ($this->normalizeRows($rows) as $row) {
            $distributorGstin = $this->findFirstStringByKeys($row, ['ctin', 'isd_gstin', 'gstin']);
            $distributorName = $this->findFirstStringByKeys($row, ['trdnm', 'trade_name', 'supplier_name', 'lgnm', 'legal_name', 'isd_name']);
            $documents = $this->findNestedRows($row, ['doc', 'docs', 'isd_doc', 'documents']);

            if ($documents === [] && $this->looksLikeFlatDocument($row)) {
                $documents = [$row];
            }

            foreach ($documents as $document) {
                $taxes = $this->extractTaxTotals($document);
                $status = $this->mapAvailabilityStatus($document);
                $creditAmount = $taxes['igst'] + $taxes['cgst'] + $taxes['sgst'] + $taxes['cess'];

                $normalized[] = [
                    'isd_gstin' => $distributorGstin !== '' ? $distributorGstin : $this->findFirstStringByKeys($document, ['ctin', 'isd_gstin', 'gstin']),
                    'supplier_name' => $distributorName !== '' ? $distributorName : $this->findFirstStringByKeys($document, ['trdnm', 'trade_name', 'supplier_name', 'lgnm', 'legal_name', 'isd_name']),
                    'document_number' => $this->findFirstStringByKeys($document, ['docnum', 'document_number', 'inum', 'nt_num', 'num']),
                    'document_date' => $this->normalizeDate($this->findFirstStringByKeys($document, ['docdt', 'dt', 'document_date', 'idt', 'nt_dt'])),
                    'tax_type' => $this->findFirstStringByKeys($document, ['tax_type', 'doctype', 'isdt']) ?: 'ISD Credit',
                    'credit_amount' => $creditAmount,
                    'available_itc' => $status['itc_availability'],
                    'distribution_details' => $this->findFirstStringByKeys($document, ['distribution_details', 'desc', 'remarks', 'remark']) ?: 'Distributed through ISD',
                    'taxable_value' => $taxes['taxable_value'],
                    'cgst' => $taxes['cgst'],
                    'sgst' => $taxes['sgst'],
                    'igst' => $taxes['igst'],
                    'cess' => $taxes['cess'],
                    'status' => $status['status'],
                    'filing_date' => $this->normalizeDate($this->findFirstStringByKeys($document, ['filing_date', 'cfs', 'fp'])),
                    'document_type' => $isAmendment ? 'ISDA' : 'ISD',
                    'section_slug' => $isAmendment ? 'isda' : 'isd',
                    'is_amendment' => $isAmendment,
                    'details' => [
                        'Distribution' => $this->findFirstStringByKeys($document, ['distribution_details', 'desc', 'remarks', 'remark']) ?: 'Distributed through ISD',
                    ],
                ];
            }
        }

        return array_values(array_filter($normalized, static fn (array $row): bool => $row['document_number'] !== '' || $row['isd_gstin'] !== '' || $row['credit_amount'] > 0));
    }

    private function normalizeImportGoodsRows(array $rows, bool $isAmendment = false, string $importType = 'Overseas'): array
    {
        $normalized = [];

        foreach ($this->normalizeRows($rows) as $row) {
            if (! $this->looksLikeFlatImport($row) && isset($row['boe']) && is_array($row['boe'])) {
                $row = array_merge($row, $row['boe']);
            }

            $taxes = $this->extractTaxTotals($row);
            $eligibility = $this->mapEligibility($this->findFirstStringByKeys($row, ['itc_eligibility', 'itc_elg', 'status']));
            $billEntryNo = $this->findFirstStringByKeys($row, ['boe_num', 'bill_entry_no', 'boe_number', 'inum', 'document_number', 'docnum', 'num']);

            $normalized[] = [
                'source' => $this->findFirstStringByKeys($row, ['source', 'supply_type', 'doctype']) ?: 'Import of Goods',
                'port_code' => $this->findFirstStringByKeys($row, ['port_code', 'portcd', 'port']),
                'bill_entry_no' => $billEntryNo,
                'bill_entry_date' => $this->normalizeDate($this->findFirstStringByKeys($row, ['boe_dt', 'dt', 'docdt', 'bill_entry_date', 'document_date', 'idt'])),
                'taxable_value' => $taxes['taxable_value'],
                'igst' => $taxes['igst'],
                'cess' => $taxes['cess'],
                'import_type' => $importType,
                'itc_eligibility' => $eligibility,
                'remarks' => $this->findFirstStringByKeys($row, ['remarks', 'remark', 'desc', 'description']),
                'status' => $eligibility,
                'filing_date' => $this->normalizeDate($this->findFirstStringByKeys($row, ['filing_date', 'cfs', 'fp'])),
                'original_document' => $this->findFirstStringByKeys($row, ['oboe_num', 'odocnum', 'orig_bill_entry_no', 'original_bill_entry_no', 'original_document_number']),
                'document_type' => $isAmendment ? ($importType === 'SEZ' ? 'IMPGSEZA' : 'IMPGA') : ($importType === 'SEZ' ? 'IMPGSEZ' : 'IMPG'),
                'section_slug' => $isAmendment ? ($importType === 'SEZ' ? 'impgsez_amendments' : 'impg_amendments') : ($importType === 'SEZ' ? 'impgsez' : 'impg'),
                'is_amendment' => $isAmendment,
                'details' => [
                    'Port code' => $this->findFirstStringByKeys($row, ['port_code', 'portcd', 'port']),
                    'Original document' => $this->findFirstStringByKeys($row, ['oboe_num', 'odocnum', 'orig_bill_entry_no', 'original_bill_entry_no', 'original_document_number']),
                ],
            ];
        }

        return array_values(array_filter($normalized, static fn (array $row): bool => $row['bill_entry_no'] !== '' || $row['taxable_value'] > 0 || $row['igst'] > 0));
    }

    private function normalizeImportServiceRows(array $rows): array
    {
        $normalized = [];

        foreach ($this->normalizeRows($rows) as $row) {
            $taxes = $this->extractTaxTotals($row);
            $eligibility = $this->mapEligibility($this->findFirstStringByKeys($row, ['itc_eligibility', 'itc_elg', 'status']));

            $normalized[] = [
                'supplier_name' => $this->findFirstStringByKeys($row, ['supplier_name', 'trdnm', 'lgnm', 'legal_name']) ?: 'Overseas supplier',
                'supplier_gstin' => $this->findFirstStringByKeys($row, ['supplier_gstin', 'ctin', 'gstin']),
                'invoice_no' => $this->findFirstStringByKeys($row, ['inum', 'inv_no', 'invoice_no', 'document_number', 'docnum', 'num']),
                'invoice_date' => $this->normalizeDate($this->findFirstStringByKeys($row, ['idt', 'dt', 'docdt', 'invoice_date', 'document_date', 'inv_date'])),
                'taxable_value' => $taxes['taxable_value'],
                'igst' => $taxes['igst'],
                'reverse_charge' => $this->mapYesNo($this->findFirstStringByKeys($row, ['rchrg', 'reverse_charge', 'rcm', 'rc'])),
                'place_of_supply' => $this->findFirstStringByKeys($row, ['pos', 'place_of_supply', 'pos_cd']),
                'itc_eligibility' => $eligibility,
                'status' => $eligibility,
                'filing_date' => $this->normalizeDate($this->findFirstStringByKeys($row, ['filing_date', 'cfs', 'fp'])),
                'document_type' => 'IMPS',
                'section_slug' => 'imps',
                'details' => [
                    'Supplier GSTIN' => $this->findFirstStringByKeys($row, ['supplier_gstin', 'ctin', 'gstin']),
                ],
            ];
        }

        return array_values(array_filter($normalized, static fn (array $row): bool => $row['invoice_no'] !== '' || $row['taxable_value'] > 0 || $row['igst'] > 0));
    }

    private function normalizeEcomRows(array $rows, bool $isAmendment = false): array
    {
        $normalized = [];

        foreach ($this->normalizeRows($rows) as $row) {
            $taxes = $this->extractTaxTotals($row);
            $tcsAmount = $this->findFirstNumberByKeys($row, ['tcsamt', 'tcs_amount'], $taxes['cgst'] + $taxes['sgst'] + $taxes['igst'] + $taxes['cess']);

            $normalized[] = [
                'ecommerce_gstin' => $this->findFirstStringByKeys($row, ['etin', 'ecommerce_gstin', 'gstin']),
                'platform_name' => $this->findFirstStringByKeys($row, ['trdnm', 'trade_name', 'platform_name', 'lgnm', 'legal_name']) ?: 'E-commerce operator',
                'taxable_value' => $taxes['taxable_value'],
                'tcs_amount' => $tcsAmount,
                'filing_period' => $this->findFirstStringByKeys($row, ['fp', 'filing_period', 'return_period']),
                'tax_distribution' => $this->findFirstStringByKeys($row, ['tax_distribution', 'desc', 'remarks']) ?: 'Section 9(5) supplies',
                'igst' => $taxes['igst'],
                'cgst' => $taxes['cgst'],
                'sgst' => $taxes['sgst'],
                'cess' => $taxes['cess'],
                'status' => $this->mapEligibility($this->findFirstStringByKeys($row, ['status', 'itc_eligibility', 'itc_elg'])),
                'document_type' => $isAmendment ? 'ECOA' : 'ECO',
                'section_slug' => $isAmendment ? 'ecoma' : 'ecom',
                'is_amendment' => $isAmendment,
                'details' => [
                    'Filing period' => $this->findFirstStringByKeys($row, ['fp', 'filing_period', 'return_period']),
                ],
            ];
        }

        return array_values(array_filter($normalized, static fn (array $row): bool => $row['ecommerce_gstin'] !== '' || $row['taxable_value'] > 0 || $row['tcs_amount'] > 0));
    }

    private function buildSummary(string $returnPeriod, array $sections): array
    {
        $b2b = $sections['b2b'] ?? [];
        $b2ba = $sections['b2ba'] ?? [];
        $cdnr = $sections['cdnr'] ?? [];
        $isd = $sections['isd'] ?? [];
        $impg = array_merge($sections['impg'] ?? [], $sections['impgsez'] ?? []);
        $imps = $sections['imps'] ?? [];
        $ecom = $sections['ecom'] ?? [];
        $creditNotes = $sections['credit_notes'] ?? [];
        $debitNotes = $sections['debit_notes'] ?? [];
        $amendments = $sections['amendments'] ?? [];

        $documentRows = array_merge($b2b, $cdnr, $isd, $impg, $imps, $ecom);
        $suppliers = [];
        foreach (array_merge($b2b, $cdnr, $isd, $imps) as $row) {
            $key = strtoupper(trim((string) ($row['supplier_gstin'] ?? $row['isd_gstin'] ?? '')));
            if ($key === '') {
                $key = strtolower(trim((string) ($row['supplier_name'] ?? '')));
            }
            if ($key !== '') {
                $suppliers[$key] = true;
            }
        }

        $availableRows = $this->filterRowsByStatus(array_merge($b2b, $debitNotes, $isd, $impg, $imps), ['Eligible']);
        $notAvailableRows = $this->filterRowsByStatus(array_merge($b2b, $cdnr, $isd, $impg, $imps, $ecom), ['Ineligible']);
        $pendingRows = $this->filterRowsByStatus(array_merge($b2b, $cdnr, $isd, $impg, $imps, $ecom), ['Review']);
        $rejectedRows = $this->filterRowsByStatus(array_merge($b2b, $cdnr, $isd, $impg, $imps, $ecom), ['Rejected']);
        $eligibleB2bRows = $this->filterRowsByStatus($b2b, ['Eligible']);
        $importRows = array_merge($impg, $imps);

        $availableItc = $this->sumRows($availableRows, ['cgst', 'sgst', 'igst', 'cess', 'credit_amount']);
        $notAvailableItc = $this->sumRows($notAvailableRows, ['cgst', 'sgst', 'igst', 'cess', 'credit_amount']);
        $pendingReview = $this->sumRows($pendingRows, ['cgst', 'sgst', 'igst', 'cess', 'credit_amount']);
        $rejectedItc = $this->sumRows($rejectedRows, ['cgst', 'sgst', 'igst', 'cess', 'credit_amount']);
        $reversalItc = $this->sumRows($creditNotes, ['cgst', 'sgst', 'igst', 'cess']);

        $actions = [];
        $reviewCount = $this->countWhere(array_merge($b2b, $cdnr, $isd, $impg, $imps, $ecom), 'status', ['Review']);
        if ($reviewCount > 0) {
            $actions[] = [
                'title' => 'Review queue open',
                'detail' => $reviewCount . ' document(s) still need reconciliation before ITC claim.',
            ];
        }

        $creditNoteCount = count($creditNotes);
        if ($creditNoteCount > 0) {
            $actions[] = [
                'title' => 'Credit note impact pending',
                'detail' => $creditNoteCount . ' credit note(s) should be netted off against purchase ITC.',
            ];
        }

        if (count($amendments) > 0) {
            $actions[] = [
                'title' => 'Amendments detected',
                'detail' => count($amendments) . ' amendment record(s) changed previously reported values.',
            ];
        }

        if ($actions === []) {
            $actions[] = [
                'title' => 'No pending action',
                'detail' => 'The fetched GSTR-2B data does not currently indicate any review queue items.',
            ];
        }

        return [
            'period' => $returnPeriod,
            'generated_on' => date('d M Y, h:i A'),
            'eligible_itc' => $availableItc,
            'ineligible_itc' => $notAvailableItc,
            'reversal_itc' => $reversalItc,
            'pending_review' => $pendingReview,
            'rejected_itc' => $rejectedItc,
            'total_suppliers' => count($suppliers),
            'total_invoices' => count($documentRows),
            'total_taxable_amount' => $this->sumRows($documentRows, ['taxable_value']),
            'total_igst' => $this->sumRows($documentRows, ['igst']),
            'total_cgst' => $this->sumRows($documentRows, ['cgst']),
            'total_sgst' => $this->sumRows($documentRows, ['sgst']),
            'total_cess' => $this->sumRows($documentRows, ['cess']),
            'credit_notes_count' => count($creditNotes),
            'debit_notes_count' => count($debitNotes),
            'import_entries_count' => count($impg) + count($imps),
            'isd_credits_count' => count($isd),
            'breakup' => [
                $this->buildTaxBucketRow('B2B invoices', $eligibleB2bRows, $this->sumRows($eligibleB2bRows, ['cgst', 'sgst', 'igst', 'cess'])),
                $this->buildTaxBucketRow('Debit notes', $debitNotes, $this->sumRows($debitNotes, ['cgst', 'sgst', 'igst', 'cess'])),
                $this->buildTaxBucketRow('ISD credits', $isd, $this->sumRows($isd, ['credit_amount'])),
                $this->buildTaxBucketRow('Imports', $importRows, $this->sumRows($impg, ['igst', 'cess']) + $this->sumRows($imps, ['igst'])),
            ],
            'blocked' => [
                $this->buildTaxBucketRow('ITC not available', $notAvailableRows, $notAvailableItc),
                $this->buildTaxBucketRow('Reversal required', $creditNotes, $reversalItc),
                $this->buildTaxBucketRow('Pending review', $pendingRows, $pendingReview),
                $this->buildTaxBucketRow('Rejected on IMS', $rejectedRows, $rejectedItc),
            ],
            'itc_summary_rows' => [
                $this->buildTaxBucketRow('ITC Available', $availableRows, $availableItc, 'positive'),
                $this->buildTaxBucketRow('ITC Not Available', $notAvailableRows, $notAvailableItc, 'danger'),
                $this->buildTaxBucketRow('Reversal Required', $creditNotes, $reversalItc, 'warning'),
                $this->buildTaxBucketRow('Pending ITC', $pendingRows, $pendingReview, 'warning'),
                $this->buildTaxBucketRow('Blocked / Rejected', $rejectedRows, $rejectedItc, 'danger'),
            ],
            'actions' => $actions,
        ];
    }

    private function emptyDataset(string $returnPeriod): array
    {
        return [
            'summary' => $this->buildSummary($returnPeriod, [
                'b2b' => [],
                'b2ba' => [],
                'cdnr' => [],
                'cdnra' => [],
                'isd' => [],
                'isda' => [],
                'impg' => [],
                'impg_amendments' => [],
                'impgsez' => [],
                'impgsez_amendments' => [],
                'imps' => [],
                'ecom' => [],
                'ecoma' => [],
                'credit_notes' => [],
                'debit_notes' => [],
                'amendments' => [],
            ]),
            'b2b' => [],
            'b2ba' => [],
            'cdnr' => [],
            'cdnra' => [],
            'credit_notes' => [],
            'debit_notes' => [],
            'isd' => [],
            'isda' => [],
            'impg' => [],
            'impg_amendments' => [],
            'impgsez' => [],
            'impgsez_amendments' => [],
            'imps' => [],
            'ecom' => [],
            'ecoma' => [],
            'imports' => [],
            'amendments' => [],
        ];
    }

    private function extractTaxTotals(array $row): array
    {
        $taxable = $this->findFirstNumberByKeys($row, ['txval', 'taxable_value']);
        $cgst = $this->findFirstNumberByKeys($row, ['camt', 'cgst']);
        $sgst = $this->findFirstNumberByKeys($row, ['samt', 'sgst']);
        $igst = $this->findFirstNumberByKeys($row, ['iamt', 'igst']);
        $cess = $this->findFirstNumberByKeys($row, ['csamt', 'cess']);

        $items = $this->normalizeRows($row['itms'] ?? $row['items'] ?? []);
        if ($items !== [] && $taxable === 0.0 && $cgst === 0.0 && $sgst === 0.0 && $igst === 0.0 && $cess === 0.0) {
            foreach ($items as $item) {
                $detail = is_array($item['itm_det'] ?? null) ? $item['itm_det'] : $item;
                $taxable += $this->findFirstNumberByKeys($detail, ['txval', 'taxable_value']);
                $cgst += $this->findFirstNumberByKeys($detail, ['camt', 'cgst']);
                $sgst += $this->findFirstNumberByKeys($detail, ['samt', 'sgst']);
                $igst += $this->findFirstNumberByKeys($detail, ['iamt', 'igst']);
                $cess += $this->findFirstNumberByKeys($detail, ['csamt', 'cess']);
            }
        }

        return [
            'taxable_value' => $taxable,
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => $igst,
            'cess' => $cess,
            'invoice_value' => $taxable + $cgst + $sgst + $igst + $cess,
        ];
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

    private function extractErrorMessage(array $data, string $default): string
    {
        foreach ([
            $data['error']['message'] ?? null,
            $data['error']['error_message'] ?? null,
            $data['message'] ?? null,
            $data['msg'] ?? null,
            $data['error_description'] ?? null,
            $data['status_desc'] ?? null,
        ] as $candidate) {
            $message = trim((string) $candidate);
            if ($message !== '') {
                return $message;
            }
        }

        return $default;
    }

    private function collectArraysByKeys(array $data, array $keys): array
    {
        $matches = [];
        $lookup = array_fill_keys($keys, true);

        $walk = function ($node) use (&$walk, &$matches, $lookup): void {
            if (! is_array($node)) {
                return;
            }

            foreach ($node as $key => $value) {
                if (isset($lookup[$key]) && is_array($value)) {
                    $matches = array_merge($matches, $this->normalizeRows($value));
                }

                if (is_array($value)) {
                    $walk($value);
                }
            }
        };

        $walk($data);

        return $matches;
    }

    private function findNestedRows(array $row, array $keys): array
    {
        foreach ($keys as $key) {
            if (isset($row[$key]) && is_array($row[$key])) {
                $matches = $this->normalizeRows($row[$key]);
                if ($matches !== []) {
                    return $matches;
                }
            }
        }

        return [];
    }

    private function findFirstStringByKeys(array $row, array $keys): string
    {
        foreach ($keys as $key) {
            if (! array_key_exists($key, $row)) {
                continue;
            }

            $value = $row[$key];
            if (! is_scalar($value) && $value !== null) {
                continue;
            }

            $value = trim((string) $value);
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }

    private function findFirstNumberByKeys(array $row, array $keys, float $default = 0.0): float
    {
        foreach ($keys as $key) {
            if (! array_key_exists($key, $row)) {
                continue;
            }

            $value = $row[$key];
            if ($value === '' || $value === null) {
                continue;
            }

            if (! is_scalar($value)) {
                continue;
            }

            return (float) $value;
        }

        return $default;
    }

    private function normalizeRows(mixed $rows): array
    {
        if (! is_array($rows) || $rows === []) {
            return [];
        }

        $isList = array_keys($rows) === range(0, count($rows) - 1);
        if ($isList) {
            return array_values(array_filter($rows, 'is_array'));
        }

        return [$rows];
    }

    private function normalizeDate(string $date): string
    {
        $date = trim($date);
        if ($date === '') {
            return '';
        }

        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d', 'dmY', 'mY'] as $format) {
            $parsed = \DateTimeImmutable::createFromFormat($format, $date);
            if ($parsed instanceof \DateTimeImmutable) {
                return $parsed->format($format === 'mY' ? 'mY' : 'd-m-Y');
            }
        }

        return $date;
    }

    private function mapAvailabilityStatus(array $row): array
    {
        $value = strtolower($this->findFirstStringByKeys($row, ['itc_availability', 'itc_avl', 'avl', 'status', 'itc_eligibility']));

        return match (true) {
            $value === 'rej', str_contains($value, 'reject') => [
                'status' => 'Rejected',
                'itc_availability' => 'Rejected on IMS',
            ],
            $value === 'n', $value === 'u', str_contains($value, 'ineligible'), str_contains($value, 'blocked'), str_contains($value, 'not avail') => [
                'status' => 'Ineligible',
                'itc_availability' => 'Not available',
            ],
            $value === 'p', $value === 'r', str_contains($value, 'review'), str_contains($value, 'pending'), str_contains($value, 'action') => [
                'status' => 'Review',
                'itc_availability' => 'Review required',
            ],
            default => [
                'status' => 'Eligible',
                'itc_availability' => 'Available',
            ],
        };
    }

    private function mapEligibility(string $value): string
    {
        $value = strtolower(trim($value));

        return match (true) {
            $value === 'rej', str_contains($value, 'reject') => 'Rejected',
            $value === 'n', $value === 'u', str_contains($value, 'ineligible'), str_contains($value, 'blocked') => 'Ineligible',
            $value === 'p', $value === 'r', str_contains($value, 'review'), str_contains($value, 'pending'), str_contains($value, 'action') => 'Review',
            default => 'Eligible',
        };
    }

    private function mapYesNo(string $value): string
    {
        $value = strtolower(trim($value));
        if ($value === '') {
            return 'No';
        }

        return in_array($value, ['y', 'yes', '1', 'true'], true) ? 'Yes' : 'No';
    }

    private function mapNoteType(string $value): string
    {
        $value = strtoupper(trim($value));

        if (in_array($value, ['C', 'CR', 'CREDIT', 'CREDIT NOTE', 'NOTE CREDIT'], true)) {
            return 'Credit';
        }

        if (in_array($value, ['D', 'DR', 'DEBIT', 'DEBIT NOTE', 'NOTE DEBIT'], true)) {
            return 'Debit';
        }

        return $value !== '' ? 'Debit' : 'Debit';
    }

    private function countWhere(array $rows, string $key, array $expected): int
    {
        $count = 0;
        foreach ($rows as $row) {
            if (in_array((string) ($row[$key] ?? ''), $expected, true)) {
                $count++;
            }
        }

        return $count;
    }

    private function filterRowsByStatus(array $rows, array $expected): array
    {
        return array_values(array_filter($rows, static function (array $row) use ($expected): bool {
            return in_array((string) ($row['status'] ?? ''), $expected, true);
        }));
    }

    private function buildTaxBucketRow(string $label, array $rows, float $amount, string $tone = 'info'): array
    {
        return [
            'label' => $label,
            'count' => count($rows),
            'igst' => $this->sumRows($rows, ['igst']),
            'cgst' => $this->sumRows($rows, ['cgst']),
            'sgst' => $this->sumRows($rows, ['sgst']),
            'cess' => $this->sumRows($rows, ['cess']),
            'amount' => $amount,
            'tone' => $tone,
        ];
    }

    private function sumWhere(array $rows, string $key, array $expected, array $columns): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            if (! in_array((string) ($row[$key] ?? ''), $expected, true)) {
                continue;
            }

            foreach ($columns as $column) {
                $sum += (float) ($row[$column] ?? 0);
            }
        }

        return $sum;
    }

    private function sumRows(array $rows, array $columns): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            foreach ($columns as $column) {
                $sum += (float) ($row[$column] ?? 0);
            }
        }

        return $sum;
    }

    private function sumRowsByStatus(array $rows, array $statuses, array $columns): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            if (! in_array((string) ($row['status'] ?? ''), $statuses, true)) {
                continue;
            }

            foreach ($columns as $column) {
                $sum += (float) ($row[$column] ?? 0);
            }
        }

        return $sum;
    }

    private function buildAmendmentRows(array ...$groups): array
    {
        $rows = [];

        foreach ($groups as $group) {
            foreach ($group as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $original = (string) ($row['original_invoice_no'] ?? $row['original_document'] ?? '');
                $amended = (string) ($row['invoice_no'] ?? $row['note_no'] ?? $row['document_number'] ?? $row['bill_entry_no'] ?? '');
                $taxDiff = (float) ($row['cgst'] ?? 0) + (float) ($row['sgst'] ?? 0) + (float) ($row['igst'] ?? 0) + (float) ($row['cess'] ?? 0);
                $rows[] = [
                    'original_invoice' => $original,
                    'amended_invoice' => $amended,
                    'amendment_date' => (string) ($row['invoice_date'] ?? $row['note_date'] ?? $row['document_date'] ?? $row['bill_entry_date'] ?? ''),
                    'difference_amount' => (float) ($row['taxable_value'] ?? 0),
                    'tax_difference' => $taxDiff,
                    'amendment_type' => (string) ($row['document_type'] ?? 'Amendment'),
                    'supplier_gstin' => (string) ($row['supplier_gstin'] ?? $row['isd_gstin'] ?? ''),
                    'supplier_name' => (string) ($row['supplier_name'] ?? ''),
                    'status' => (string) ($row['status'] ?? 'Eligible'),
                    'filing_date' => (string) ($row['filing_date'] ?? ''),
                    'details' => $row['details'] ?? [],
                ];
            }
        }

        return array_values(array_filter($rows, static fn (array $row): bool => $row['amended_invoice'] !== '' || $row['difference_amount'] !== 0.0 || $row['tax_difference'] !== 0.0));
    }

    private function looksLikeFlatInvoice(array $row): bool
    {
        return isset($row['inum']) || isset($row['invoice_no']) || isset($row['invoice_number']);
    }

    private function looksLikeFlatNote(array $row): bool
    {
        return isset($row['nt_num']) || isset($row['note_no']) || isset($row['document_number']);
    }

    private function looksLikeFlatImport(array $row): bool
    {
        return isset($row['boe_num']) || isset($row['bill_entry_no']) || isset($row['port_code']);
    }

    private function looksLikeFlatDocument(array $row): bool
    {
        return isset($row['docnum']) || isset($row['document_number']) || isset($row['inum']) || isset($row['nt_num']);
    }
}