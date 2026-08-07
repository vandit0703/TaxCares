<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstPartyModel;
use App\Models\GstPartyAuthModel;
use App\Models\GstFilingModel;
use App\Models\GstFilingTableModel;
use App\Models\HsnSacCodeModel;
use App\Services\GstDashboardPresenter;
use App\Services\GstApiAuthService;
use App\Services\Gstr2bManagedService;
use App\Services\Gstr3bManagedService;
use App\Services\Gstr1ManagedFilingService;
use App\Services\Gstr1ValidationService;
use App\Services\GstPublicSearchService;
use App\Services\ManagedDocument;
use CodeIgniter\HTTP\RedirectResponse;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class GstReturnController extends BaseController
{
    private const ALLOWED_TABLES = ['b2b', 'b2cs', 'cdnr', 'nil', 'hsn', 'doc_issue'];
    private const GSTR3B_TABLES = [
        'g3b-table-31' => 'g3b31',
        'g3b-table-32' => 'g3b32',
        'g3b-table-interstate-unreg' => 'g3biunreg',
        'g3b-table-interstate-comp' => 'g3bicomp',
        'g3b-table-interstate-uin' => 'g3biuin',
        'g3b-table-4a' => 'g3b4a',
        'g3b-table-4b' => 'g3b4b',
        'g3b-table-4c' => 'g3b4c',
        'g3b-table-4d' => 'g3b4d',
        'g3b-table-5' => 'g3b5',
        'g3b-table-interest' => 'g3bint',
        'g3b-table-payment-tax' => 'g3bpaytax',
        'g3b-table-payment-adjustments' => 'g3bpayadj',
        'g3b-table-payment-net' => 'g3bpaynet',
    ];

    public function before_select(string $partyId)
    {
        // $partyState = $this->resolveAuthenticatedParty($partyId);
        // if ($partyState instanceof RedirectResponse) {
        //     return $partyState;
        // }

        // session()->set([
        //     'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
        //     'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        // ]);

        // $data['party']       = $partyState['party'];
        // $data['authStatus']  = $partyState['auth'];
        $data['pageTitle']   = 'Select GST Return Type';
        $data['contentView'] = 'taxation/gst/gst_return_before_select';


        return view('layout/panel', $data);
    }

    public function select(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        session()->set([
            'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        ]);

        $data['party']       = $partyState['party'];
        $data['authStatus']  = $partyState['auth'];
        $data['pageTitle']   = 'Select GST Return Type';
        $data['contentView'] = 'taxation/gst/gst_return_select';
        $data['breadcrumb']  = [
            ['label' => 'GST Filing',  'url' => 'tax/gst-parties'],
            ['label' => esc($partyState['party']['party_name']), 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function gstr1Form(string $partyId)
    {
        // after desig we will enabal this its is for chehck real time gas authnticat or not 

        // $partyState = $this->resolveAuthenticatedParty($partyId);
        // if ($partyState instanceof RedirectResponse) {
        //     return $partyState;
        // }

        // after desig we will enabal this its is for chehck real time gas authnticat or not 

         $partyState = $this->findPartyById($partyId);

          if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        //  dd($partyState);

         if ($partyState === null) {
            return redirect()->to(site_url('tax/gst-parties'))
                ->with('error', 'GST party not found.');
        }

        // session()->set([
        //     'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
        //     'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        // ]);

        session()->set([
            'gst_active_party_id' => (int) ($partyState['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($partyState['party_gstin'] ?? ''),
        ]);

        $userId = (int) session()->get('user_id');

        // $party  = $partyState['party'];
        $party = $partyState;

        $dbPartyId = (int) $party['id'];

        $defaultGstin = strtoupper((string) ($party['party_gstin'] ?? ''));
        $defaultFp    = (string) ($party['return_period'] ?? '');

        // Get or create a draft filing in DB
        $filingModel = new GstFilingModel();
        $filing = $filingModel->getOrCreateDraft($userId, $dbPartyId, 'GSTR1', $defaultGstin, $defaultFp);
        $filingId = (int) $filing['id'];

        // Store active filing_id in session for table controllers
        session()->set('gst_active_filing_id', $filingId);

        // Load table counts from DB
        $tableModel = new GstFilingTableModel();
        $rows = $tableModel->loadTableData($filingId, 'b2b');
        $dbCounts = $tableModel->getTableCounts($filingId);
        $status = [];
        foreach (self::ALLOWED_TABLES as $t) {
            $status[$t] = $dbCounts[$t] ?? 0;
        }

        $meta = [
            'gstin' => $filing['gstin'] ?? $defaultGstin,
            'fp'    => $filing['filing_period'] ?? $defaultFp,
        ];

        $data['party']       = $party;
        // $data['authStatus']  = $partyState['auth'];
        $data['tableStatus'] = $status;
        $data['meta']        = $meta;
        $data['rows']        = $rows;
        $data['pageTitle']   = 'GSTR-1 Form Tables';
        $data['contentView'] = 'taxation/gst/gstr1_tables_form';
        $data['breadcrumb']  = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
            ['label' => 'GSTR-1 Tables', 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function gstr1Index(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        session()->set([
            'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        ]);

        $userId = (int) session()->get('user_id');
        $party  = $partyState['party'];
        $dbPartyId = (int) $party['id'];

        $defaultGstin = strtoupper((string) ($party['party_gstin'] ?? ''));
        $defaultFp    = (string) ($party['return_period'] ?? '');

        // Get or create a draft filing in DB
        $filingModel = new GstFilingModel();
        $filing = $filingModel->getOrCreateDraft($userId, $dbPartyId, 'GSTR1', $defaultGstin, $defaultFp);
        $filingId = (int) $filing['id'];

        // Store active filing_id in session for table controllers
        session()->set('gst_active_filing_id', $filingId);

        // Load table counts from DB
        $tableModel = new GstFilingTableModel();
        $dbCounts = $tableModel->getTableCounts($filingId);
        $status = [];
        foreach (self::ALLOWED_TABLES as $t) {
            $status[$t] = $dbCounts[$t] ?? 0;
        }

        $meta = [
            'gstin' => $filing['gstin'] ?? $defaultGstin,
            'fp'    => $filing['filing_period'] ?? $defaultFp,
        ];

        $data['party']       = $party;
        $data['authStatus']  = $partyState['auth'];
        $data['tableStatus'] = $status;
        $data['meta']        = $meta;
        $data['filing']      = $filing;
        $data['pageTitle']   = 'GSTR-1 Tables';
        $data['contentView'] = 'taxation/gst/gstr1_tables_index';
        $data['breadcrumb']  = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
            ['label' => 'GSTR-1 Tables', 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function gstr2bIndex(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        session()->set([
            'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        ]);

        $dataset = $this->getGstr2bDataset($partyState['party']);
        $presenter = new GstDashboardPresenter();
        $overview = $presenter->buildGstr2bOverview($dataset);
        $summary = $overview['summary'];
        $sections = $this->gstr2bSectionDefinitions();

        $data['party']   = $partyState['party'];
        $data['authStatus'] = $partyState['auth'];
        $data['overview'] = $overview;
        $data['summary'] = $summary;
        $data['cards'] = $this->buildGstr2bCards($overview['sectionStats'] ?? [], $sections);
        $data['pageTitle']   = 'GSTR-2B Statement';
        $data['contentView'] = 'taxation/gst/gstr2b_index';
        $data['breadcrumb']  = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
            ['label' => 'GSTR-2B', 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function gstr2bSection(string $partyId, string $section)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        session()->set([
            'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        ]);

        $dataset = $this->getGstr2bDataset($partyState['party']);
        $presenter = new GstDashboardPresenter();
        $sectionData = $presenter->buildGstr2bSection($section, $dataset);
        $sections = $this->gstr2bSectionDefinitions();

        if (! isset($sections[$section])) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr2b'))
                ->with('error', 'Invalid GSTR-2B section.');
        }

        $data = $sections[$section];
        $data['party'] = $partyState['party'];
        $data['authStatus'] = $partyState['auth'];
        $data['summary'] = $sectionData['summary'];
        $data['overview'] = $sectionData['overview'];
        $data['rows'] = $sectionData['rows'];
        $data['filters'] = $sectionData['filters'];
        $data['totals'] = $sectionData['totals'];
        $data['metrics'] = is_array($sectionData['metrics'] ?? null) ? $sectionData['metrics'] : [];
        $data['dateKey'] = (string) ($sectionData['dateKey'] ?? '');
        $data['hasData'] = $sectionData['hasData'];
        $data['pageTitle'] = $sections[$section]['title'];
        $data['contentView'] = $sections[$section]['view'];
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
            ['label' => 'GSTR-2B', 'url' => 'tax/gst-return/' . $partyId . '/gstr2b'],
            ['label' => $sections[$section]['title'], 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function downloadGstr2b(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        $party = $partyState['party'];
        $dataset = $this->getGstr2bDataset($party);
        $sections = $this->gstr2bSectionDefinitions();
        $excel = $this->buildGstr2bWorkbook($dataset, $sections);

        if ($excel === '') {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr2b'))
                ->with('error', 'No GSTR-2B records are available to download.');
        }

        $gstin = preg_replace('/[^A-Z0-9]/', '', strtoupper((string) ($party['party_gstin'] ?? '')));
        $period = preg_replace('/[^0-9]/', '', (string) (($dataset['summary']['period'] ?? '') ?: date('mY')));
        $filename = 'GSTR2B_' . ($gstin !== '' ? $gstin : 'DATA') . '_' . ($period !== '' ? $period : date('mY')) . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($excel);
    }

    public function gstr3bIndex(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        session()->set([
            'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        ]);

        $dataset = $this->getGstr3bDataset($partyState['party']);
        $data['party'] = $partyState['party'];
        $data['authStatus'] = $partyState['auth'];
        $data['summary'] = $dataset['summary'];
        $data['overviewCards'] = $dataset['overview_cards'];
        $data['sectionCards'] = $dataset['section_cards'];
        $data['summaryGroups'] = $dataset['summary_groups'] ?? [];
        $data['alerts'] = $dataset['alerts'];
        $data['workflow'] = $dataset['workflow'] ?? [];
        $data['indexRows'] = $dataset['index_rows'] ?? [];
        $data['analytics'] = $dataset['analytics'] ?? ['charts' => []];
        $data['sections'] = $dataset['sections'] ?? [];
        $data['hasData'] = (bool) ($dataset['has_data'] ?? false);
        $data['pageTitle'] = 'GSTR-3B Summary';
        $data['contentView'] = 'taxation/gst/gstr3b_index';
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
            ['label' => 'GSTR-3B', 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function gstr3bSection(string $partyId, string $section)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        session()->set([
            'gst_active_party_id' => (int) ($partyState['party']['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($partyState['party']['party_gstin'] ?? ''),
        ]);

        $dataset = $this->getGstr3bDataset($partyState['party']);
        $sections = $dataset['sections'];

        if (! isset($sections[$section])) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'Invalid GSTR-3B section.');
        }

        $data = $sections[$section];
        $data['sectionKey'] = $section;
        $data['party'] = $partyState['party'];
        $data['authStatus'] = $partyState['auth'];
        $data['summary'] = $dataset['summary'];
        $data['sectionCards'] = $dataset['section_cards'];
        $data['availablePeriods'] = $dataset['available_periods'];
        $data['pageTitle'] = $sections[$section]['title'];
        $data['contentView'] = 'taxation/gst/gstr3b_section';
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
            ['label' => 'GSTR-3B', 'url' => 'tax/gst-return/' . $partyId . '/gstr3b'],
            ['label' => $sections[$section]['title'], 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function saveGstr3bData(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        $party = $partyState['party'];
        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($party);
        $service = new Gstr3bManagedService();
        $ctx = $this->buildManagedApiContext($party, $gstin, $returnPeriod);
        $dataset = $this->getGstr3bDataset($party);

        if (! ($dataset['has_data'] ?? false)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'No GSTR-3B data is available to save for this party right now.');
        }

        $payload = $service->buildSavePayloadFromDataset($dataset, $gstin, $returnPeriod);
        $result = $service->savePreparedPayload($ctx, $payload);
        $providerData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $reference = $this->extractProviderReference($providerData);
        $filingModel = new GstFilingModel();

        if (! ($result['ok'] ?? false)) {
            $message = (string) ($result['error'] ?? 'Unable to save GSTR-3B to GSTCafe.');
            $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
                'provider_status' => 'save_failed',
                'provider_reference' => $reference,
                'provider_error_code' => (string) ($result['error_code'] ?? ''),
                'provider_error_message' => $message,
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', $message);
        }

        $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
            'provider_status' => 'saved',
            'provider_reference' => $reference,
            'provider_error_code' => '',
            'provider_error_message' => '',
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ]);

        session()->set('gst_gstr3b_saved_snapshot_' . (int) $partyId, [
            'saved_at' => date('d M Y, h:i A'),
            'summary' => $dataset['summary'] ?? [],
            'index_rows' => $dataset['index_rows'] ?? [],
            'provider_reference' => $reference,
            'provider_response' => (string) ($result['raw'] ?? ''),
        ]);

        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
            ->with('success', 'Data saved successfully');
    }

    public function saveGstr3bTable(string $partyId, string $tableKey)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'GST party authentication is required.',
            ]);
        }

        if (! array_key_exists($tableKey, self::GSTR3B_TABLES)) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Invalid GSTR-3B table.',
            ]);
        }

        if ($tableKey === 'g3b-table-4c') {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Table 4C is calculated automatically from Tables 4A and 4B.',
            ]);
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $payload = $this->request->getJSON(true);
        $rows = is_array($payload['rows'] ?? null) ? $payload['rows'] : null;
        if ($rows === null) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Invalid table data.',
            ]);
        }

        $tableModel = new GstFilingTableModel();
        $filingModel = new GstFilingModel();
        $storageKey = $this->gstr3bStorageKey($tableKey);
        $existingRows = $tableModel->loadTableData((int) ($filing['id'] ?? 0), $storageKey);
        $sanitizedRows = [];
        foreach ($rows as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $sanitizedRows[] = array_merge(
                is_array($existingRows[$index] ?? null) ? $existingRows[$index] : [],
                $row
            );
        }

        $tableModel->saveTableData((int) ($filing['id'] ?? 0), $storageKey, $sanitizedRows);

        $service = new Gstr3bManagedService();
        $dataset = $this->getGstr3bDataset($partyState['party']);
        $providerPayload = $service->buildSavePayloadFromDataset($dataset, $gstin, $returnPeriod);
        $result = $service->savePreparedPayload($this->buildManagedApiContext($partyState['party'], $gstin, $returnPeriod), $providerPayload);
        $providerData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $reference = $this->extractProviderReference($providerData);

        if (! ($result['ok'] ?? false)) {
            $message = trim((string) ($result['error'] ?? 'Unable to save GSTR-3B to GSTCafe.'));
            $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
                'provider_status' => 'save_failed',
                'provider_reference' => $reference,
                'provider_error_code' => (string) ($result['error_code'] ?? ''),
                'provider_error_message' => $message,
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setStatusCode((int) (($result['status_code'] ?? 0) > 0 ? $result['status_code'] : 502))->setJSON([
                'success' => false,
                'message' => 'Data saved in database, but GST portal upload failed. ' . $message,
                'count' => count($sanitizedRows),
                'provider_error_code' => (string) ($result['error_code'] ?? ''),
            ]);
        }

        $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
            'provider_status' => 'saved',
            'provider_reference' => $reference,
            'provider_error_code' => '',
            'provider_error_message' => '',
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data saved successfully',
            'count' => count($sanitizedRows),
            'provider_reference' => $reference,
        ]);
    }

    /* ── Save table data (AJAX) ────────────────────────── */
    public function saveTable(string $table)
    {
        if (! in_array($table, self::ALLOWED_TABLES, true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid table name.']);
        }

        $filingId = (int) session()->get('gst_active_filing_id');
        if ($filingId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active filing session. Please open GSTR-1 first.']);
        }

        $rows = $this->request->getJSON(true);
        if (! is_array($rows)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid data.']);
        }

        $validator = new Gstr1ValidationService();
        try {
            $check = $validator->sanitizeTableRows($table, $rows);
        } catch (\Throwable $e) {
            log_message('error', '[GSTR1 Save Table Validation Exception] Table: ' . $table . ', filingId: ' . $filingId . ', Exception: ' . $e->getMessage() . ', Trace: ' . $e->getTraceAsString());
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Validation error while parsing table data: ' . $e->getMessage(),
            ]);
        }

        if (! empty($check['errors'])) {
            log_message('warning', '[GSTR1 Save Table Validation Fail] Table: ' . $table . ', filingId: ' . $filingId . ', Errors: ' . json_encode($check['errors']));
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Table data has invalid row shape. Please fix and retry.',
                'errors' => $check['errors'],
            ]);
        }

        $filteredRows = $validator->removePlaceholderRows($table, $check['rows']);

        $tableModel = new GstFilingTableModel();
        try {
            $tableModel->saveTableData($filingId, $table, $filteredRows);
            if ($table === 'b2b') {
                $this->updateHsnSummaryFromB2b($filingId, $filteredRows);
            }
        } catch (\Throwable $e) {
            log_message('critical', '[GSTR1 Save Table Database Exception] Table: ' . $table . ', filingId: ' . $filingId . ', Exception: ' . $e->getMessage() . ', Trace: ' . $e->getTraceAsString());
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Database error while saving data: ' . $e->getMessage(),
            ]);
        }

        $warnings = is_array($check['warnings']) ? $check['warnings'] : [];
        $warningCount = count($warnings);

        return $this->response->setJSON([
            'success' => true,
            'message' => ucfirst($table) . ' data saved (' . count($filteredRows) . ' rows).',
            'count'   => count($filteredRows),
            'warnings' => $warnings,
            'warning_count' => $warningCount,
        ]);
    }

    /* ── Delete a row (AJAX) ───────────────────────────── */
    public function deleteRow(string $table)
    {
        if (! in_array($table, self::ALLOWED_TABLES, true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid table.']);
        }

        $filingId = (int) session()->get('gst_active_filing_id');
        if ($filingId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active filing session.']);
        }

        $body = $this->request->getJSON(true);
        $idx  = $body['index'] ?? null;

        $tableModel = new GstFilingTableModel();
        $validator = new Gstr1ValidationService();
        $rows = $tableModel->loadTableData($filingId, $table);

        if ($idx === null || ! isset($rows[$idx])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Row not found.']);
        }

        array_splice($rows, (int) $idx, 1);
        $tableModel->saveTableData($filingId, $table, $rows);
        if ($table === 'b2b') {
            $this->updateHsnSummaryFromB2b($filingId, $rows);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Row deleted.',
            'count'   => count($rows),
        ]);
    }

    /* ── Save meta (GSTIN + period) ────────────────────── */
    public function saveMeta()
    {
        $meta = $this->request->getJSON(true);
        if (! is_array($meta)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid data.']);
        }

        $filingId = (int) session()->get('gst_active_filing_id');
        if ($filingId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active filing session.']);
        }

        $filingModel = new GstFilingModel();
        $result = $filingModel->updateMeta($filingId, (string) ($meta['gstin'] ?? ''), (string) ($meta['fp'] ?? ''));

        if (! ($result['success'] ?? false)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $result['message'] ?? 'Failed to save GST filing meta.',
            ]);
        }

        $resolvedFiling = is_array($result['filing'] ?? null) ? $result['filing'] : null;
        if ($resolvedFiling !== null) {
            session()->set('gst_active_filing_id', (int) ($resolvedFiling['id'] ?? $filingId));
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $result['message'] ?? 'Meta saved.',
            'reused' => (bool) ($result['reused'] ?? false),
        ]);
    }

    /* ── Generate GST-portal JSON ──────────────────────── */
    public function generateJson()
    {
        $payload = $this->buildGstr1JsonPayload();
        if (isset($payload['response'])) {
            return $payload['response'];
        }

        $warningCount = count($payload['warnings'] ?? []);

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/json')
            ->setHeader('X-GSTR1-Warning-Count', (string) $warningCount)
            ->setHeader('Content-Disposition', 'attachment; filename="' . $payload['filename'] . '"')
            ->setBody($payload['body']);
    }

    public function previewJson()
    {
        $payload = $this->buildGstr1JsonPayload();
        if (isset($payload['response'])) {
            return $payload['response'];
        }

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'warnings' => $payload['warnings'] ?? [],
                'body'     => $payload['json'],
            ]);
    }

    public function previewSummary()
    {
        $data = $this->buildPreviewSummaryViewData();
        if (isset($data['response'])) {
            return $data['response'];
        }

        $data = [
            'pageTitle' => 'GSTR-1 Preview Summary',
            'contentView' => 'taxation/gst/gstr1_preview_summary',
            'breadcrumb' => [
                ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
                ['label' => 'GSTR-1 Tables', 'url' => ''],
                ['label' => 'Preview Summary', 'url' => ''],
            ],
        ] + $data;

        return view('layout/panel', $data);
    }

    public function previewSummaryFragment()
    {

        //   log_message('info', 'gst/provider/preview-summary api respoce  ' );



        $data = $this->buildPreviewSummaryViewData();

        // log_message('info', 'gst/provider/preview-summary api respoce strat  ' . json_encode($data));

        if (isset($data['response'])) {
            return $data['response'];
        }

        // log_message('info', 'gst/provider/preview-summary api respoce end ' . json_encode($data));

        return view('taxation/gst/gstr1_preview_summary', $data);
    }

    public function saveToProvider()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $userId = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $orchestrator = new ManagedDocument();
        $result = $orchestrator->uploadInvoices($filingId, $userId);

        return $this->response->setStatusCode($result['status'])->setJSON($result);
    }

    public function proceedToProviderFile()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $userId = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $orchestrator = new ManagedDocument();
        $result = $orchestrator->generateAndFetchSummary($filingId, $userId);

        return $this->response->setStatusCode($result['status'])->setJSON($result);
    }

    public function requestProviderEvcOtp()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $userId = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $orchestrator = new ManagedDocument();
        $result = $orchestrator->requestFilingOtp($filingId, $userId);

        return $this->response->setStatusCode($result['status'])->setJSON($result);
    }

    public function fileProviderReturn()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $userId = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $body = $this->request->getJSON(true) ?? [];
        $evcOtp = trim((string) ($body['evc_otp'] ?? ''));
        $signId = trim((string) ($body['sign_id'] ?? ''));

        $orchestrator = new ManagedDocument();
        $result = $orchestrator->submitOtpAndFile($filingId, $userId, $evcOtp, $signId);

            log_message('error', '[submitOtpAndFile error] gst/provider/file-gstr1 api respoce  ' . json_encode($result));


        $statusCode = $result['status'] ?? 400;
        return $this->response->setStatusCode($statusCode)->setJSON($result);
    }

    public function fetchPortalSummary()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $userId = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $filingModel = new GstFilingModel();
        $filing = $filingModel->getFilingForUser($filingId, $userId);
        if (!$filing) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Filing not found.',
            ]);
        }

        $partyModel = new GstPartyModel();
        $party = $partyModel->getPartyForUser((int)$filing['party_id'], $userId);
        if (!$party) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Party not found.',
            ]);
        }

        $authModel = new \App\Models\GstPartyAuthModel();
        $auth = $authModel->buildAuthStatus($party);
        
        $config = config('GstApi');
        $ctx = [
            'api_id'          => $config->apiId,
            'api_secret'      => $config->apiSecret,
            'customer_id'     => $config->customerId,
            'client_id'       => $config->clientId,
            'client_secret'   => $config->clientSecret,
            'app_key'         => $config->appKey,
            'username'        => (string) ($party['username'] ?? ''),
            'gstin'           => strtoupper(trim((string) ($filing['gstin'] ?? ''))),
            'ret_period'      => trim((string) ($filing['filing_period'] ?? '')),
            'state_cd'        => (string) ($party['state_code'] ?? ''),
            'auth_token'      => (string) ($auth['auth_token'] ?? ''),
            'sek'             => (string) ($auth['sek'] ?? ''),
        ];

        $summaryService = new \App\Services\GSTSummaryService();
        $result = $summaryService->fetchSummary($ctx, $filingId);

        return $this->response->setStatusCode($result['status'])->setJSON($result);
    }

    private function buildGstr1JsonPayload(): array
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        if ($filingId <= 0) {
            return ['response' => $this->response->setStatusCode(400)->setJSON(['error' => 'No active filing session.'])];
        }

        $filingModel = new GstFilingModel();
        $userId = (int) session()->get('user_id');
        $filing = $filingModel->getFilingForUser($filingId, $userId);
        if (! $filing) {
            return ['response' => $this->response->setStatusCode(404)->setJSON(['error' => 'Filing not found.'])];
        }

        $gstin = strtoupper(trim((string) ($filing['gstin'] ?? '')));
        $fp    = trim((string) ($filing['filing_period'] ?? ''));

        $tableModel = new GstFilingTableModel();
        $validator = new Gstr1ValidationService();

        $json = [
            'gstin'     => $gstin,
            'fp'        => $fp,
            'b2b'       => [],
            'hsn'       => [
                'hsn_b2c' => [],
                'hsn_b2b' => [],
            ],
            'doc_issue' => [
                'doc_det' => [],
            ],
        ];

        // ── B2B ──
        $b2bRows = $validator->removePlaceholderRows('b2b', $tableModel->loadTableData($filingId, 'b2b'));
        if ($b2bRows) {
            $grouped = [];
            foreach ($b2bRows as $r) {
                $ctin = strtoupper(trim((string) ($r['gstin'] ?? '')));
                if ($ctin === '') {
                    continue;
                }
                if (! isset($grouped[$ctin])) {
                    $grouped[$ctin] = [];
                }
                $grouped[$ctin][] = $r;
            }
            $b2b = [];
            foreach ($grouped as $ctin => $invs) {
                $inv = [];
                foreach ($invs as $r) {
                    $rate = (float) ($r['gst_percent'] ?? 0);
                    $posCode = str_pad(preg_replace('/[^0-9]/', '', (string) ($r['place_of_supply'] ?? '')), 2, '0', STR_PAD_LEFT);
                    $inv[] = [
                        'inum'    => trim((string) ($r['invoice_no'] ?? '')),
                        'idt'     => $this->toGstDate($r['invoice_date'] ?? ''),
                        'val'     => round((float) ($r['invoice_value'] ?? 0), 2),
                        'pos'     => $posCode,
                        'rchrg'   => strtoupper(trim((string) ($r['rcm'] ?? 'N'))) === 'Y' ? 'Y' : 'N',
                        'inv_typ' => trim((string) ($r['invoice_type'] ?? 'R')),
                        'itms'    => [[
                            'num'     => (int) ($rate * 100),
                            'itm_det' => [
                                'rt'    => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                                'txval' => round((float) ($r['taxable_value'] ?? 0), 2),
                                'iamt'  => round((float) ($r['igst'] ?? 0), 2),
                                'camt'  => round((float) ($r['cgst'] ?? 0), 2),
                                'samt'  => round((float) ($r['sgst'] ?? 0), 2),
                                'csamt' => round((float) ($r['cess'] ?? 0), 2),
                            ],
                        ]],
                    ];
                }
                $b2b[] = ['ctin' => $ctin, 'inv' => $inv];
            }
            $json['b2b'] = $b2b;
        }

        // ── B2CS ──
        $b2csRows = $validator->removePlaceholderRows('b2cs', $tableModel->loadTableData($filingId, 'b2cs'));
        if ($b2csRows) {
            $b2cs = [];
            foreach ($b2csRows as $r) {
                $rate = (float) ($r['rate_of_tax'] ?? 0);
                $b2cs[] = [
                    'sply_ty' => strtoupper($r['supply_type'] ?? 'INTRA') === 'INTER' ? 'INTER' : 'INTRA',
                    'pos'     => str_pad(preg_replace('/[^0-9]/', '', (string) ($r['place_of_supply'] ?? '')), 2, '0', STR_PAD_LEFT),
                    'typ'     => 'OE',
                    'txval'   => round((float) ($r['taxable_value'] ?? 0), 2),
                    'rt'      => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                    'iamt'    => round((float) ($r['igst'] ?? 0), 2),
                    'camt'    => round((float) ($r['cgst'] ?? 0), 2),
                    'samt'    => round((float) ($r['sgst'] ?? 0), 2),
                    'csamt'   => round((float) ($r['cess'] ?? 0), 2),
                ];
            }
            $json['b2cs'] = $b2cs;
        }

        // ── CDNR ──
        $cdnrRows = $validator->removePlaceholderRows('cdnr', $tableModel->loadTableData($filingId, 'cdnr'));
        if ($cdnrRows) {
            $grouped = [];
            foreach ($cdnrRows as $r) {
                $ctin = strtoupper(trim((string) ($r['gstin'] ?? '')));
                if ($ctin === '') {
                    continue;
                }
                if (! isset($grouped[$ctin])) {
                    $grouped[$ctin] = [];
                }
                $grouped[$ctin][] = $r;
            }
            $cdnr = [];
            foreach ($grouped as $ctin => $notes) {
                $nt = [];
                foreach ($notes as $r) {
                    $rate = (float) ($r['tax_rate'] ?? 0);
                    $posCode = str_pad(preg_replace('/[^0-9]/', '', (string) ($r['place_of_supply'] ?? '')), 2, '0', STR_PAD_LEFT);
                    $nt[] = [
                        'ntty'    => strtoupper(substr(trim((string) ($r['note_type'] ?? 'C')), 0, 1)),
                        'nt_num'  => trim((string) ($r['note_no'] ?? '')),
                        'nt_dt'   => $this->toGstDate($r['note_date'] ?? ''),
                        'val'     => round((float) ($r['note_value'] ?? 0), 2),
                        'pos'     => $posCode,
                        'rchrg'   => strtoupper(trim((string) ($r['rcm'] ?? 'N'))) === 'Y' ? 'Y' : 'N',
                        'inv_typ' => 'R',
                        'itms'    => [[
                            'num'     => (int) ($rate * 100),
                            'itm_det' => [
                                'rt'    => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                                'txval' => round((float) ($r['taxable_value'] ?? 0), 2),
                                'iamt'  => round((float) ($r['igst'] ?? 0), 2),
                                'camt'  => round((float) ($r['cgst'] ?? 0), 2),
                                'samt'  => round((float) ($r['sgst'] ?? 0), 2),
                                'csamt' => round((float) ($r['cess'] ?? 0), 2),
                            ],
                        ]],
                    ];
                }
                $cdnr[] = ['ctin' => $ctin, 'nt' => $nt];
            }
            $json['cdnr'] = $cdnr;
        }

        // ── NIL ──
        $nilRows = $validator->removePlaceholderRows('nil', $tableModel->loadTableData($filingId, 'nil'));
        if ($nilRows) {
            $inv = [];
            $typeMap = [
                0 => 'INTRB2B',
                1 => 'INTRB2C',
                2 => 'INTRAB2B',
                3 => 'INTRAB2C',
            ];
            foreach ($nilRows as $i => $r) {
                $entry = [
                    'sply_ty'  => $typeMap[$i] ?? 'INTRB2B',
                    'nil_amt'  => round((float) ($r['nil_rated'] ?? 0), 2),
                    'expt_amt' => round((float) ($r['exempted'] ?? 0), 2),
                    'ngsup_amt' => round((float) ($r['non_gst'] ?? 0), 2),
                ];
                $inv[] = $entry;
            }
            $json['nil'] = ['inv' => $inv];
        }

        // ── HSN ──
        $hsnRows = $validator->removePlaceholderRows('hsn', $tableModel->loadTableData($filingId, 'hsn'));
        if ($hsnRows) {
            $hsnB2b = [];
            $hsnB2c = [];
            foreach ($hsnRows as $i => $r) {
                $rate = (float) ($r['gst_percent'] ?? 0);
                $entry = [
                    'num'       => $i + 1,
                    'hsn_sc'    => trim((string) ($r['hsn_code'] ?? '')),
                    'desc'      => trim((string) ($r['description'] ?? '')),
                    'user_desc' => '',
                    'uqc'       => trim((string) ($r['uqc'] ?? 'NOS')),
                    'qty'       => round((float) ($r['total_quantity'] ?? 0), 2),
                    'rt'        => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                    'txval'     => round((float) ($r['taxable_value'] ?? 0), 2),
                    'iamt'      => round((float) ($r['igst'] ?? 0), 2),
                    'camt'      => round((float) ($r['cgst'] ?? 0), 2),
                    'samt'      => round((float) ($r['sgst'] ?? 0), 2),
                    'csamt'     => round((float) ($r['cess'] ?? 0), 2),
                ];

                $recordType = strtoupper((string) ($r['record_type'] ?? 'B2B'));
                if ($recordType === 'B2C') {
                    $hsnB2c[] = $entry;
                } else {
                    $hsnB2b[] = $entry;
                }
            }
            $json['hsn']['hsn_b2b'] = array_values($hsnB2b);
            $json['hsn']['hsn_b2c'] = array_values($hsnB2c);
        }

        // ── DOC ISSUE ──
        $docRows = $validator->removePlaceholderRows('doc_issue', $tableModel->loadTableData($filingId, 'doc_issue'));
        if ($docRows) {
            $docDet = [];
            foreach ($docRows as $i => $r) {
                $docDet[] = [
                    'doc_num' => $i + 1,
                    'doc_typ' => str_replace('Invoices for', 'Invoice for', $r['doc_type'] ?? 'Invoices for outward supply'),
                    'docs'    => [[
                        'num'       => 1,
                        'from'      => trim((string) ($r['series_from'] ?? '')),
                        'to'        => trim((string) ($r['series_to'] ?? '')),
                        'totnum'    => (int) ($r['total_number'] ?? 0),
                        'cancel'    => (int) ($r['cancelled'] ?? 0),
                        'net_issue' => (int) ($r['total_number'] ?? 0) - (int) ($r['cancelled'] ?? 0),
                    ]],
                ];
            }
            $json['doc_issue']['doc_det'] = $docDet;
        }

        $jsonWarnings = $validator->validateFinalJson($json);
        $warnings = is_array($jsonWarnings['warnings'] ?? null) ? $jsonWarnings['warnings'] : [];

        $filename = 'GSTR1_' . preg_replace('/[^A-Za-z0-9]/', '', $gstin) . '_' . preg_replace('/[^A-Za-z0-9]/', '', $fp) . '.json';

        return [
            'filename' => $filename,
            'warnings' => $warnings,
            'filing'   => $filing,
            'json'     => $json,
            'body'     => json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];
    }

    private function encodeWarningsHeader(array $warnings): string
    {
        if (empty($warnings)) {
            return base64_encode('[]');
        }

        $trimmed = array_slice($warnings, 0, 10);
        $json = json_encode(array_values($trimmed), JSON_UNESCAPED_UNICODE);
        $val = is_string($json) ? $json : '[]';
        return base64_encode($val);
    }

    private function buildPreviewSummaryViewData(): array
    {
        $payload = $this->buildGstr1JsonPayload();



        if (isset($payload['response'])) {
            return ['response' => $payload['response']];
        }

        $filing = $payload['filing'] ?? [];
        $party = [];
        $partyId = (int) ($filing['party_id'] ?? 0);
        $userId = (int) session()->get('user_id');
        if ($partyId > 0 && $userId > 0) {
            $partyModel = new GstPartyModel();
            $party = $partyModel->getPartyForUser($partyId, $userId) ?? [];
        }

        $jsonData = is_array($payload['json'] ?? null) ? $payload['json'] : [];

        return [
            'party' => $party,
            'gstin' => (string) ($jsonData['gstin'] ?? ''),
            'fp' => (string) ($jsonData['fp'] ?? ''),
            'jsonData' => $jsonData,
            'warnings' => $payload['warnings'] ?? [],
        ];
    }

    private function buildManagedApiContext(array $party, string $gstin, string $filingPeriod): array
    {
        $config = config('GstApi');

        return [
            'api_id' => $config->apiId,
            'api_secret' => $config->apiSecret,
            'customer_id' => $config->customerId,
            'client_id' => $config->clientId,
            'client_secret' => $config->clientSecret,
            'app_key' => $config->appKey,
            'username' => (string) ($party['username'] ?? ''),
            'gstin' => $gstin,
            'ret_period' => $filingPeriod,
            'state_cd' => (string) ($party['state_code'] ?? ''),
            'auth_token' => (string) ($party['auth_token'] ?? ''),
            'sek' => (string) ($party['sek'] ?? ''),
        ];
    }

    private function extractProviderReference(array $payload): string
    {
        return $this->findFirstStringByKeys($payload, [
            'reference',
            'reference_id',
            'referenceId',
            'referenceid',
            'sign_id',
            'signId',
            'signid',
            'ref_id',
            'refid',
            'txn',
            'ack_num',
            'acknowledgement_no',
            'arn',
        ]);
    }

    private function extractProviderSignId(array $filing): string
    {
        $reference = trim((string) ($filing['provider_reference'] ?? ''));
        if ($reference !== '') {
            return $reference;
        }

        $payload = json_decode((string) ($filing['provider_response'] ?? ''), true);
        if (! is_array($payload)) {
            return '';
        }

        return $this->findFirstStringByKeys($payload, [
            'sign_id',
            'signId',
            'signid',
            'reference',
            'reference_id',
            'referenceId',
            'txn',
        ]);
    }

    private function extractProviderArn(array $payload): string
    {
        return $this->findFirstStringByKeys($payload, [
            'arn',
            'ack_num',
            'acknowledgement_no',
            'ackNo',
        ]);
    }

    private function derivePanFromGstin(string $gstin): string
    {
        $gstin = strtoupper(trim($gstin));
        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $gstin)) {
            return '';
        }

        return substr($gstin, 2, 10);
    }

    private function buildProceedToFilePayload(array $filing, string $gstin, string $fp): array
    {
        return [
            'gstin' => $gstin,
            'ret_period' => $fp,
        ];
    }

    private function normalizeProceedToFileError(string $message, string $errorCode, string $reference): string
    {
        $message = trim($message);

        if ($errorCode === 'RET000083') {
            if ($reference !== '') {
                return 'Provider rejected Proceed To File for reference ' . $reference . '. The save step succeeded, but the provider is rejecting the proceed payload contract for this filing.';
            }

            return 'Provider rejected Proceed To File because the proceed payload contract was not accepted for this filing.';
        }

        return $message !== '' ? $message : 'Proceed To File failed.';
    }

    /* ── Clear all temp data ───────────────────────────── */
    public function clearAll()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        if ($filingId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active filing session.']);
        }

        $tableModel = new GstFilingTableModel();
        $tableModel->deleteAllForFiling($filingId);

        // Also reset meta and provider statuses on the filing record
        $filingModel = new GstFilingModel();
        $filingModel->updateMeta($filingId, '', '');
        $filingModel->update($filingId, [
            'status'                 => 'draft',
            'provider_status'        => null,
            'upload_status'          => null,
            'summary_status'         => null,
            'proceed_status'         => null,
            'otp_status'             => null,
            'filed_status'           => null,
            'provider_reference'     => null,
            'provider_response'      => null,
            'provider_error_code'    => null,
            'provider_error_message' => null,
            'provider_synced_at'     => null,
            'filed_arn'              => null,
            'filed_at'               => null,
            'retry_count'            => 0,
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'All data cleared.']);
    }

    public function searchGstin()
    {
        $gstin = strtoupper(trim((string) ($this->request->getGet('gstin') ?? $this->request->getPost('gstin') ?? '')));

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin)) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false,
                'message' => 'Enter a valid 15-character GSTIN.',
                'trade_name' => '',
                'legal_name' => '',
            ]);
        }

        $service = new GstPublicSearchService();
        if (! $service->hasCredentials()) {
            return $this->response->setStatusCode(500)->setJSON([
                'ok' => false,
                'message' => 'GST public search API credentials are missing in .env.',
                'trade_name' => '',
                'legal_name' => '',
            ]);
        }

        $result = $service->searchByGstin($gstin);
        if (! ($result['ok'] ?? false)) {
            return $this->response->setStatusCode((int) (($result['status_code'] ?? 0) > 0 ? $result['status_code'] : 200))->setJSON([
                'ok' => false,
                'message' => (string) ($result['error'] ?? 'Unable to fetch GST details.'),
                'trade_name' => '',
                'legal_name' => '',
                'error_code' => (string) ($result['error_code'] ?? ''),
            ]);
        }

        $payload = is_array($result['data'] ?? null) ? $result['data'] : [];
        $tradeName = $this->findFirstStringByKeys($payload, ['trade_name', 'tradeName', 'tradename', 'tradeNam']);
        $legalName = $this->findFirstStringByKeys($payload, ['legal_name', 'legalName', 'legalname', 'lgnm', 'legalNam']);

        if ($tradeName === '' && $legalName === '') {
            return $this->response->setStatusCode(404)->setJSON([
                'ok' => false,
                'message' => 'GST details were found but no trade name was returned by the API.',
                'trade_name' => '',
                'legal_name' => '',
            ]);
        }

        if ($tradeName === '') {
            $tradeName = $legalName;
        }

        return $this->response->setJSON([
            'ok' => true,
            'message' => 'GST details fetched successfully.',
            'trade_name' => $tradeName,
            'legal_name' => $legalName,
        ]);
    }

    /* ── HSN / SAC code lookup ──────────────────────────── */

    public function searchHsn()
    {
        $q = trim((string) $this->request->getGet('q'));

        if (strlen($q) < 2 || ! ctype_digit($q)) {
            return $this->response->setJSON([
                'ok'      => false,
                'message' => 'Enter at least 2 digits.',
                'results' => [],
            ]);
        }

        $model   = new HsnSacCodeModel();
        $results = $model->searchByCode($q);

        return $this->response->setJSON([
            'ok'      => true,
            'results' => $results,
        ]);
    }

    /* ── Private helpers ───────────────────────────────── */

    private function findPartyById(string $partyId): ?array
    {
        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();

        return $partyModel->getPartyForUser((int) $partyId, $userId);
    }

    private function resolveAuthenticatedParty(string $partyId)
    {
        $party = $this->findPartyById($partyId);

        if ($party === null) {
            return redirect()->to(site_url('tax/gst-parties'))
                ->with('error', 'Party not found. Please select again.');
        }

        $auth = $this->getPartyAuthStatus($party);

        if (! $auth['is_authenticated']) {
            return redirect()->to(site_url('tax/gst-parties'))
                ->with('error', $auth['message']);
        }

        return [
            'party' => $auth['party'],
            'auth' => $auth,
        ];
    }

    private function getPartyAuthStatus(array $party): array
    {
        $gstin = strtoupper((string) ($party['party_gstin'] ?? ''));

        // Try session first (fresh auth tokens during active session)
        $sessionAuth = session()->get($this->getAuthSessionKey($gstin));
        if (is_array($sessionAuth)) {
            $party['auth_token']    = (string) ($sessionAuth['auth_token'] ?? ($party['auth_token'] ?? ''));
            $party['sek']           = (string) ($sessionAuth['sek'] ?? ($party['sek'] ?? ''));
            $party['auth_expiry']   = $sessionAuth['expires_at'] ?? ($party['auth_expiry'] ?? null);
            $party['username']      = (string) ($sessionAuth['username'] ?? ($party['username'] ?? ''));
            $party['return_period'] = (string) ($sessionAuth['ret_period'] ?? ($party['return_period'] ?? ''));
            $party['state_code']    = (string) ($sessionAuth['state_code'] ?? ($party['state_code'] ?? ''));
        } else {
            // Fall back to DB auth record
            $authModel = new GstPartyAuthModel();
            $auth = $authModel->getLatestAuth((int) $party['id']);
            if ($auth) {
                $party['auth_token']    = (string) ($auth['auth_token'] ?? '');
                $party['sek']           = (string) ($auth['sek'] ?? '');
                $party['auth_expiry']   = $auth['expires_at'] !== null ? strtotime($auth['expires_at']) : null;
                $party['return_period'] = (string) ($auth['return_period'] ?? ($party['return_period'] ?? ''));
            }
        }

        $authToken = trim((string) ($party['auth_token'] ?? ''));
        $sek = trim((string) ($party['sek'] ?? ''));
        $expiresAt = $party['auth_expiry'] ?? null;
        $expiresAt = is_numeric($expiresAt) ? (int) $expiresAt : null;
        $isExpired = $expiresAt !== null && $expiresAt <= time();
        $returnPeriod = (string) ($party['return_period'] ?? '');
        $formattedReturnPeriod = $this->formatReturnPeriod($returnPeriod);

        return [
            'party' => $party,
            'auth_token' => $authToken,
            'sek' => $sek,
            'expires_at' => $expiresAt,
            'expires_at_label' => $expiresAt !== null ? date('d M Y, h:i A', $expiresAt) : 'Not provided by API',
            'return_period' => $returnPeriod,
            'return_period_label' => $formattedReturnPeriod,
            'is_authenticated' => $authToken !== '' && $sek !== '' && ! $isExpired,
            'is_expired' => $isExpired,
            'message' => $this->buildAuthFailureMessage($isExpired, $formattedReturnPeriod),
        ];
    }

    private function buildAuthFailureMessage(bool $isExpired, string $formattedReturnPeriod): string
    {
        if ($isExpired) {
            if ($formattedReturnPeriod !== '') {
                return 'Your GST session for ' . $formattedReturnPeriod . ' has expired. Click Re-authenticate to continue.';
            }

            return 'Your GST session has expired. Click Re-authenticate to continue.';
        }

        if ($formattedReturnPeriod !== '') {
            return 'GST authentication is required for ' . $formattedReturnPeriod . '. Click Authenticate to continue.';
        }

        return 'GST authentication is required for this party. Click Authenticate to continue.';
    }

    private function getAuthSessionKey(string $gstin): string
    {
        $userId = (int) session()->get('user_id');

        return 'gst_party_auth_' . $userId . '_' . strtoupper($gstin);
    }

    private function formatReturnPeriod(string $returnPeriod): string
    {
        if (! preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/', $returnPeriod, $matches)) {
            return '';
        }

        return $matches[1] . '/' . $matches[2];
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

    private function toGstDate(string $date): string
    {
        if (empty($date)) {
            return '';
        }
        // Handle dd-mm-yyyy format
        if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $date, $m)) {
            return $m[1] . '-' . $m[2] . '-' . $m[3];
        }
        // Handle yyyy-mm-dd format
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }
        return $date;
    }

    private function getGstr2bDataset(array $party): array
    {
        $gstin = strtoupper((string) ($party['party_gstin'] ?? ''));
        $returnPeriod = trim((string) ($party['return_period'] ?? ''));

        if ($returnPeriod === '') {
            $returnPeriod = date('mY');
        }

        $service = new Gstr2bManagedService();
        $result = $service->fetchReturn($this->buildManagedApiContext($party, $gstin, $returnPeriod));

        return is_array($result['dataset'] ?? null)
            ? $result['dataset']
            : [
                'summary' => [
                    'period' => $returnPeriod,
                    'generated_on' => date('d M Y, h:i A'),
                    'eligible_itc' => 0.0,
                    'ineligible_itc' => 0.0,
                    'reversal_itc' => 0.0,
                    'pending_review' => 0.0,
                    'breakup' => [],
                    'blocked' => [],
                    'actions' => [],
                ],
                'b2b' => [],
                'cdnr' => [],
                'imports' => [],
            ];
    }

    private function buildGstr2bWorkbook(array $dataset, array $sections): string
    {
        $presenter = new GstDashboardPresenter();
        $overview = $presenter->buildGstr2bOverview($dataset);

        $sheetDefinitions = [
            [
                'title' => 'ITC Summary',
                'columns' => [
                    ['key' => 'label', 'label' => 'Category'],
                    ['key' => 'count', 'label' => 'Documents'],
                    ['key' => 'igst', 'label' => 'IGST'],
                    ['key' => 'cgst', 'label' => 'CGST'],
                    ['key' => 'sgst', 'label' => 'SGST'],
                    ['key' => 'cess', 'label' => 'CESS'],
                    ['key' => 'amount', 'label' => 'Total ITC'],
                ],
                'rows' => $dataset['summary']['itc_summary_rows'] ?? [],
            ],
            ['title' => $sections['supplier-wise']['card_title'] ?? 'Supplier-Wise Summary', 'columns' => $sections['supplier-wise']['columns'] ?? [], 'rows' => $overview['supplierOverview'] ?? []],
            ['title' => $sections['b2b']['card_title'] ?? 'B2B Invoices', 'columns' => $sections['b2b']['columns'] ?? [], 'rows' => $dataset['b2b'] ?? []],
            ['title' => $sections['credit-notes']['card_title'] ?? 'Credit Notes', 'columns' => $sections['credit-notes']['columns'] ?? [], 'rows' => $dataset['credit_notes'] ?? []],
            ['title' => $sections['debit-notes']['card_title'] ?? 'Debit Notes', 'columns' => $sections['debit-notes']['columns'] ?? [], 'rows' => $dataset['debit_notes'] ?? []],
            ['title' => $sections['isd']['card_title'] ?? 'ISD Credits', 'columns' => $sections['isd']['columns'] ?? [], 'rows' => $dataset['isd'] ?? []],
            ['title' => $sections['impg']['card_title'] ?? 'Import of Goods', 'columns' => $sections['impg']['columns'] ?? [], 'rows' => array_merge($dataset['impg'] ?? [], $dataset['impgsez'] ?? [])],
            ['title' => $sections['imps']['card_title'] ?? 'Import of Services', 'columns' => $sections['imps']['columns'] ?? [], 'rows' => $dataset['imps'] ?? []],
            ['title' => $sections['ecom']['card_title'] ?? 'E-Commerce', 'columns' => $sections['ecom']['columns'] ?? [], 'rows' => $dataset['ecom'] ?? []],
            ['title' => $sections['amendments']['card_title'] ?? 'Amendments', 'columns' => $sections['amendments']['columns'] ?? [], 'rows' => $dataset['amendments'] ?? []],
        ];

        $populatedSheets = array_values(array_filter($sheetDefinitions, static function (array $sheet): bool {
            return ! empty($sheet['columns']) && ! empty($sheet['rows']);
        }));

        if ($populatedSheets === []) {
            return '';
        }

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($populatedSheets as $index => $sheetDefinition) {
            $worksheet = $index === 0
                ? $spreadsheet->createSheet(0)
                : $spreadsheet->createSheet();

            $worksheet->setTitle($this->sanitizeSpreadsheetTitle((string) ($sheetDefinition['title'] ?? ('Sheet ' . ($index + 1)))));
            $this->populateGstr2bWorksheet($worksheet, $sheetDefinition['columns'], $sheetDefinition['rows']);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $tempFile = tempnam(sys_get_temp_dir(), 'g2b');
        if ($tempFile === false) {
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            return '';
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);
        $binary = file_get_contents($tempFile) ?: '';
        @unlink($tempFile);
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return $binary;
    }

    private function populateGstr2bWorksheet($worksheet, array $columns, array $rows): void
    {
        $columnIndex = 1;
        foreach ($columns as $column) {
            $worksheet->setCellValue(Coordinate::stringFromColumnIndex($columnIndex) . '1', (string) ($column['label'] ?? ''));
            $columnIndex++;
        }

        $worksheet->getStyle('1:1')->getFont()->setBold(true);

        $rowIndex = 2;
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $columnIndex = 1;
            foreach ($columns as $column) {
                $key = (string) ($column['key'] ?? '');
                $value = $row[$key] ?? '';
                $worksheet->setCellValue(Coordinate::stringFromColumnIndex($columnIndex) . $rowIndex, is_scalar($value) ? $value : '');
                $columnIndex++;
            }

            $rowIndex++;
        }

        $worksheet->freezePane('A2');
        foreach (range(1, count($columns)) as $index) {
            $worksheet->getColumnDimensionByColumn($index)->setAutoSize(true);
        }
    }

    private function sanitizeSpreadsheetTitle(string $title): string
    {
        $title = preg_replace('~[\\/?*\[\]:]~', ' ', $title) ?? 'Sheet';
        $title = trim($title);

        if ($title === '') {
            $title = 'Sheet';
        }

        return mb_substr($title, 0, 31);
    }

    private function buildGstr2bCards(array $sectionStats, array $sections): array
    {
        $cards = [];
        foreach (['b2b','debit-notes','credit-notes', 'summary', 'supplier-wise','isd', 'impg', 'imps', 'ecom', 'amendments'] as $slug) {
            if (! isset($sections[$slug])) {
                continue;
            }

            $cards[] = [
                'title' => $sections[$slug]['card_title'] ?? $sections[$slug]['title'],
                'slug' => $slug,
                'count' => $sectionStats[$slug]['count'] ?? 0,
                'amount' => $sectionStats[$slug]['amount'] ?? 0,
                'description' => $sections[$slug]['description'] ?? '',
                'gradient' => $sections[$slug]['gradient'] ?? 'linear-gradient(135deg,#2563eb,#7c3aed)',
                'shadow' => $sections[$slug]['shadow'] ?? 'rgba(37,99,235,.24)',
                'icon' => $sections[$slug]['icon'] ?? 'bi-grid',
            ];
        }

        return $cards;
    }

    private function gstr2bSectionDefinitions(): array
    {
        return [
            'b2b' => [
                'title' => 'GSTR-2B B2B Invoices',
                'card_title' => 'B2B Invoices',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Taxable inward supplies received from registered persons with ITC, IMS, filing, and IRN visibility.',
                'icon' => 'bi-building-check',
                'gradient' => 'linear-gradient(135deg,#14532d,#22c55e)',
                'shadow' => 'rgba(21,128,61,.22)',
                'columns' => [
                    ['key' => 'supplier_gstin', 'label' => 'Supplier GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'invoice_no', 'label' => 'Invoice Number'],
                    ['key' => 'invoice_date', 'label' => 'Invoice Date'],
                    ['key' => 'invoice_type', 'label' => 'Invoice Type'],
                    ['key' => 'invoice_value', 'label' => 'Invoice Value', 'money' => true],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'cgst', 'label' => 'CGST', 'money' => true],
                    ['key' => 'sgst', 'label' => 'SGST', 'money' => true],
                    ['key' => 'cess', 'label' => 'CESS', 'money' => true],
                    ['key' => 'place_of_supply', 'label' => 'Place of Supply'],
                    ['key' => 'reverse_charge', 'label' => 'Reverse Charge', 'badge' => true],
                    ['key' => 'itc_availability', 'label' => 'ITC Availability', 'badge' => true],
                    ['key' => 'filing_date', 'label' => 'Filing Date'],
                    ['key' => 'source_type', 'label' => 'Source Type'],
                    ['key' => 'irn', 'label' => 'IRN'],
                    ['key' => 'irn_generated_date', 'label' => 'IRN Generated Date'],
                    ['key' => 'ims_status', 'label' => 'IMS Status', 'badge' => true],
                ],
            ],
            'b2ba' => [
                'title' => 'GSTR-2B B2BA Amendments',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Amendments to previously filed B2B invoices.',
                'icon' => 'bi-arrow-repeat',
                'columns' => [
                    ['key' => 'supplier_gstin', 'label' => 'Supplier GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'original_invoice_no', 'label' => 'Original Invoice'],
                    ['key' => 'invoice_no', 'label' => 'Amended Invoice'],
                    ['key' => 'invoice_date', 'label' => 'Amendment Date'],
                    ['key' => 'taxable_value', 'label' => 'Difference Amount', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST Diff', 'money' => true],
                    ['key' => 'cgst', 'label' => 'CGST Diff', 'money' => true],
                    ['key' => 'sgst', 'label' => 'SGST Diff', 'money' => true],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
            ],
            'cdnr' => [
                'title' => 'GSTR-2B Credit / Debit Notes',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Combined note register for supplier-issued credit and debit note impact on ITC.',
                'icon' => 'bi-journal-minus',
                'columns' => [
                    ['key' => 'supplier_gstin', 'label' => 'Supplier GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'note_no', 'label' => 'Note Number'],
                    ['key' => 'note_date', 'label' => 'Note Date'],
                    ['key' => 'note_type', 'label' => 'Credit/Debit Type', 'badge' => true],
                    ['key' => 'invoice_value', 'label' => 'Invoice Value', 'money' => true],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'cgst', 'label' => 'CGST', 'money' => true],
                    ['key' => 'sgst', 'label' => 'SGST', 'money' => true],
                    ['key' => 'cess', 'label' => 'CESS', 'money' => true],
                    ['key' => 'reverse_charge', 'label' => 'Reverse Charge', 'badge' => true],
                    ['key' => 'itc_availability', 'label' => 'ITC Availability', 'badge' => true],
                    ['key' => 'filing_date', 'label' => 'Filing Date'],
                    ['key' => 'irn', 'label' => 'IRN'],
                    ['key' => 'ims_status', 'label' => 'IMS Status', 'badge' => true],
                ],
            ],
            'credit-notes' => [
                'title' => 'GSTR-2B Credit Notes',
                'card_title' => 'Credit Notes',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Credit notes highlighted separately for direct ITC reversal analysis.',
                'icon' => 'bi-journal-arrow-down',
                'gradient' => 'linear-gradient(135deg,#991b1b,#fb7185)',
                'shadow' => 'rgba(190,24,93,.22)',
                'columns' => [
                    ['key' => 'supplier_gstin', 'label' => 'Supplier GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'note_no', 'label' => 'Note Number'],
                    ['key' => 'note_date', 'label' => 'Note Date'],
                    ['key' => 'note_type', 'label' => 'Credit/Debit Type', 'badge' => true],
                    ['key' => 'invoice_value', 'label' => 'Invoice Value', 'money' => true],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'cgst', 'label' => 'CGST', 'money' => true],
                    ['key' => 'sgst', 'label' => 'SGST', 'money' => true],
                    ['key' => 'cess', 'label' => 'CESS', 'money' => true],
                    ['key' => 'reverse_charge', 'label' => 'Reverse Charge', 'badge' => true],
                    ['key' => 'itc_availability', 'label' => 'ITC Availability', 'badge' => true],
                    ['key' => 'filing_date', 'label' => 'Filing Date'],
                    ['key' => 'irn', 'label' => 'IRN'],
                    ['key' => 'ims_status', 'label' => 'IMS Status', 'badge' => true],
                ],
            ],
            'debit-notes' => [
                'title' => 'GSTR-2B Debit Notes',
                'card_title' => 'Debit Notes',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Debit notes separated visually to track additional ITC and note-level deltas.',
                'icon' => 'bi-journal-arrow-up',
                'gradient' => 'linear-gradient(135deg,#1d4ed8,#38bdf8)',
                'shadow' => 'rgba(37,99,235,.22)',
                'columns' => [
                    ['key' => 'supplier_gstin', 'label' => 'Supplier GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'note_no', 'label' => 'Note Number'],
                    ['key' => 'note_date', 'label' => 'Note Date'],
                    ['key' => 'note_type', 'label' => 'Credit/Debit Type', 'badge' => true],
                    ['key' => 'invoice_value', 'label' => 'Invoice Value', 'money' => true],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'cgst', 'label' => 'CGST', 'money' => true],
                    ['key' => 'sgst', 'label' => 'SGST', 'money' => true],
                    ['key' => 'cess', 'label' => 'CESS', 'money' => true],
                    ['key' => 'reverse_charge', 'label' => 'Reverse Charge', 'badge' => true],
                    ['key' => 'itc_availability', 'label' => 'ITC Availability', 'badge' => true],
                    ['key' => 'filing_date', 'label' => 'Filing Date'],
                    ['key' => 'irn', 'label' => 'IRN'],
                    ['key' => 'ims_status', 'label' => 'IMS Status', 'badge' => true],
                ],
            ],
            'isd' => [
                'title' => 'GSTR-2B ISD Credits',
                'card_title' => 'ISD Credits',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Input service distributor credits with document-level distribution details and ITC visibility.',
                'icon' => 'bi-diagram-3',
                'gradient' => 'linear-gradient(135deg,#0f766e,#2dd4bf)',
                'shadow' => 'rgba(13,148,136,.22)',
                'columns' => [
                    ['key' => 'isd_gstin', 'label' => 'ISD GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'ISD Name'],
                    ['key' => 'document_number', 'label' => 'Document Number'],
                    ['key' => 'document_date', 'label' => 'Date'],
                    ['key' => 'tax_type', 'label' => 'Tax Type'],
                    ['key' => 'credit_amount', 'label' => 'Credit Amount', 'money' => true],
                    ['key' => 'available_itc', 'label' => 'Available ITC', 'badge' => true],
                    ['key' => 'distribution_details', 'label' => 'Distribution Details'],
                ],
            ],
            'isda' => [
                'title' => 'GSTR-2B ISDA Amendments',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Amendments to ISD credit documents.',
                'icon' => 'bi-arrow-repeat',
                'columns' => [
                    ['key' => 'isd_gstin', 'label' => 'ISD GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'ISD Name'],
                    ['key' => 'document_number', 'label' => 'Amended Document'],
                    ['key' => 'document_date', 'label' => 'Amendment Date'],
                    ['key' => 'credit_amount', 'label' => 'Credit Amount', 'money' => true],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
            ],
            'impg' => [
                'title' => 'GSTR-2B Import of Goods',
                'card_title' => 'Import of Goods',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Bill of entry level goods imports from overseas and SEZ with ITC visibility and port tracking.',
                'icon' => 'bi-box-seam',
                'gradient' => 'linear-gradient(135deg,#7c2d12,#fb923c)',
                'shadow' => 'rgba(234,88,12,.22)',
                'columns' => [
                    ['key' => 'port_code', 'label' => 'Port Code'],
                    ['key' => 'bill_entry_no', 'label' => 'Bill of Entry Number'],
                    ['key' => 'bill_entry_date', 'label' => 'Bill Date'],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'cess', 'label' => 'CESS', 'money' => true],
                    ['key' => 'import_type', 'label' => 'Import Type'],
                    ['key' => 'itc_eligibility', 'label' => 'ITC Eligibility', 'badge' => true],
                ],
            ],
            'imps' => [
                'title' => 'GSTR-2B Import of Services',
                'card_title' => 'Import of Services',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Overseas service import invoices with reverse charge and place of supply visibility.',
                'icon' => 'bi-globe-central-south-asia',
                'gradient' => 'linear-gradient(135deg,#155e75,#22d3ee)',
                'shadow' => 'rgba(8,145,178,.22)',
                'columns' => [
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'invoice_no', 'label' => 'Invoice Number'],
                    ['key' => 'invoice_date', 'label' => 'Invoice Date'],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'reverse_charge', 'label' => 'Reverse Charge', 'badge' => true],
                    ['key' => 'place_of_supply', 'label' => 'Place of Supply'],
                ],
            ],
            'ecom' => [
                'title' => 'GSTR-2B E-Commerce Documents',
                'card_title' => 'E-Commerce',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Documents reported by e-commerce operators liable under Section 9(5), with tax split and filing period.',
                'icon' => 'bi-shop',
                'gradient' => 'linear-gradient(135deg,#4c1d95,#8b5cf6)',
                'shadow' => 'rgba(139,92,246,.22)',
                'columns' => [
                    ['key' => 'ecommerce_gstin', 'label' => 'Ecommerce GSTIN'],
                    ['key' => 'platform_name', 'label' => 'Platform Name'],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'tcs_amount', 'label' => 'TCS Amount', 'money' => true],
                    ['key' => 'filing_period', 'label' => 'Filing Period'],
                    ['key' => 'tax_distribution', 'label' => 'Tax Distribution'],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
            ],
            'ecoma' => [
                'title' => 'GSTR-2B E-Commerce Amendments',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Amendments to e-commerce operator reported documents.',
                'icon' => 'bi-arrow-repeat',
                'columns' => [
                    ['key' => 'ecommerce_gstin', 'label' => 'Ecommerce GSTIN'],
                    ['key' => 'platform_name', 'label' => 'Platform Name'],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'tcs_amount', 'label' => 'TCS Amount', 'money' => true],
                    ['key' => 'filing_period', 'label' => 'Filing Period'],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
            ],
            'amendments' => [
                'title' => 'GSTR-2B Amendments',
                'card_title' => 'Amendments',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Cross-table amendment tracker covering invoices, notes, ISD adjustments, imports, and operator amendments.',
                'icon' => 'bi-arrow-repeat',
                'gradient' => 'linear-gradient(135deg,#312e81,#818cf8)',
                'shadow' => 'rgba(99,102,241,.22)',
                'columns' => [
                    ['key' => 'supplier_gstin', 'label' => 'Supplier GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'original_invoice', 'label' => 'Original Invoice'],
                    ['key' => 'amended_invoice', 'label' => 'Amended Invoice'],
                    ['key' => 'amendment_date', 'label' => 'Amendment Date'],
                    ['key' => 'difference_amount', 'label' => 'Difference Amount', 'money' => true],
                    ['key' => 'tax_difference', 'label' => 'Tax Difference', 'money' => true],
                    ['key' => 'amendment_type', 'label' => 'Amendment Type', 'badge' => true],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
            ],
            'supplier-wise' => [
                'title' => 'GSTR-2B Supplier-Wise Summary',
                'card_title' => 'Supplier-Wise Summary',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Supplier-level analytics for invoice volume, taxable amount, total ITC, and filing posture.',
                'icon' => 'bi-building',
                'gradient' => 'linear-gradient(135deg,#0f172a,#475569)',
                'shadow' => 'rgba(51,65,85,.22)',
                'columns' => [
                    ['key' => 'supplier_gstin', 'label' => 'Supplier GSTIN'],
                    ['key' => 'supplier_name', 'label' => 'Supplier Name'],
                    ['key' => 'invoice_count', 'label' => 'Invoice Count'],
                    ['key' => 'taxable_amount', 'label' => 'Taxable Amount', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'cgst', 'label' => 'CGST', 'money' => true],
                    ['key' => 'sgst', 'label' => 'SGST', 'money' => true],
                    ['key' => 'cess', 'label' => 'CESS', 'money' => true],
                    ['key' => 'total_itc', 'label' => 'Total ITC', 'money' => true],
                    ['key' => 'filing_status', 'label' => 'Filing Status', 'badge' => true],
                    ['key' => 'filing_date', 'label' => 'Latest Filing Date'],
                ],
            ],
            'imports' => [
                'title' => 'GSTR-2B Imports & SEZ',
                'view' => 'taxation/gst/gstr2b_statement',
                'description' => 'Combined import register preserved for backward compatibility.',
                'icon' => 'bi-globe-central-south-asia',
                'columns' => [
                    ['key' => 'source', 'label' => 'Source'],
                    ['key' => 'bill_entry_no', 'label' => 'Document Number'],
                    ['key' => 'bill_entry_date', 'label' => 'Document Date'],
                    ['key' => 'port_code', 'label' => 'Port Code'],
                    ['key' => 'taxable_value', 'label' => 'Taxable Value', 'money' => true],
                    ['key' => 'igst', 'label' => 'IGST', 'money' => true],
                    ['key' => 'cess', 'label' => 'CESS', 'money' => true],
                    ['key' => 'itc_eligibility', 'label' => 'ITC Eligibility', 'badge' => true],
                ],
            ],
            'summary' => [
                'title' => 'GSTR-2B ITC Summary',
                'card_title' => 'ITC Summary',
                'view' => 'taxation/gst/gstr2b_summary',
                'description' => 'Summary dashboard for ITC available, not available, reversal, pending, and blocked credits.',
                'icon' => 'bi-pie-chart',
                'gradient' => 'linear-gradient(135deg,#6d28d9,#a855f7)',
                'shadow' => 'rgba(124,58,237,.24)',
            ],
        ];
    }

    private function getGstr3bDataset(array $party): array
    {
        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($party);

        $service = new Gstr3bManagedService();
        $storedDataset = $this->buildStoredGstr3bDataset($service, $filing, $gstin, $returnPeriod);
        if ($storedDataset !== null) {
            if (! ($storedDataset['has_data'] ?? false) && $this->hasPersistedGstr3bTables((int) ($filing['id'] ?? 0))) {
                $raw = json_decode((string) ($filing['provider_response'] ?? ''), true);
                $storedDataset = $service->buildDatasetFromPayload([
                    'sup_details' => [],
                    'inter_sup' => [],
                    'itc_elg' => [],
                    'inward_sup' => [],
                    'intr_ltfee' => [],
                    'tx_pmt' => [],
                    'eco_dtls' => [],
                    '_ledger_balance' => is_array($raw['_ledger_balance'] ?? null) ? $raw['_ledger_balance'] : [],
                ], $returnPeriod, $gstin, [
                    'retsum_ok' => true,
                    'autoliab_ok' => true,
                ]);
            }

            if ($this->gstr3bStoredPayloadNeedsLedgerRefresh($filing) && trim((string) ($party['auth_token'] ?? '')) !== '') {
                $ledger = $service->fetchLedgerBalances($this->buildManagedApiContext($party, $gstin, $returnPeriod));
                if ($ledger['ok'] ?? false) {
                    $storedDataset = $service->withLedgerBalances($storedDataset, is_array($ledger['data'] ?? null) ? $ledger['data'] : []);
                    $this->persistGstr3bLedgerSnapshot((int) ($filing['id'] ?? 0), $filing, is_array($ledger['data'] ?? null) ? $ledger['data'] : []);
                }
            }

            if (! $this->hasPersistedGstr3bTables((int) ($filing['id'] ?? 0))) {
                $this->persistGstr3bDataset((int) ($filing['id'] ?? 0), $storedDataset);
            }
            return $service->refreshDatasetFromTables($this->applyGstr3bStoredTables($storedDataset, (int) ($filing['id'] ?? 0)));
        }

        $result = $service->fetchReturn($this->buildManagedApiContext($party, $gstin, $returnPeriod));
        if (! ($result['ok'] ?? false) || ! is_array($result['dataset'] ?? null)) {
            return $service->emptyDashboardDataset($returnPeriod, $gstin);
        }

        $dataset = $result['dataset'];
        $this->persistGstr3bDataset((int) ($filing['id'] ?? 0), $dataset);

        $filingModel = new GstFilingModel();
        $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
            'provider_status' => 'fetched',
            'provider_response' => json_encode($result['data'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'provider_error_code' => '',
            'provider_error_message' => '',
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ]);

        return $service->refreshDatasetFromTables($this->applyGstr3bStoredTables($dataset, (int) ($filing['id'] ?? 0)));
    }

    private function resolveGstr3bFiling(array $party): array
    {
        $userId = (int) session()->get('user_id');
        $partyId = (int) ($party['id'] ?? 0);
        $gstin = strtoupper((string) ($party['party_gstin'] ?? ''));
        $returnPeriod = trim((string) ($party['return_period'] ?? ''));
        if ($returnPeriod === '') {
            $returnPeriod = date('mY');
        }

        $filingModel = new GstFilingModel();
        $filing = $filingModel->getOrCreateDraft($userId, $partyId, 'GSTR3B', $gstin, $returnPeriod);
        $this->cleanupLegacyGstr3bTableKeys((int) ($filing['id'] ?? 0));
        session()->set('gst_active_gstr3b_filing_id', (int) ($filing['id'] ?? 0));

        return [$filing, $gstin, $returnPeriod];
    }

    private function buildStoredGstr3bDataset(Gstr3bManagedService $service, array $filing, string $gstin, string $returnPeriod): ?array
    {
        $raw = json_decode((string) ($filing['provider_response'] ?? ''), true);
        if (! is_array($raw) || $raw === []) {
            return null;
        }

        return $service->buildDatasetFromPayload($raw, $returnPeriod, $gstin, [
            'retsum_ok' => true,
            'autoliab_ok' => true,
        ]);
    }

    private function gstr3bStoredPayloadNeedsLedgerRefresh(array $filing): bool
    {
        $raw = json_decode((string) ($filing['provider_response'] ?? ''), true);

        return is_array($raw) && $raw !== [] && ! is_array($raw['_ledger_balance'] ?? null);
    }

    private function persistGstr3bLedgerSnapshot(int $filingId, array $filing, array $payload): void
    {
        $raw = json_decode((string) ($filing['provider_response'] ?? ''), true);
        if (! is_array($raw) || $raw === []) {
            return;
        }

        $raw['_ledger_balance'] = $payload;

        $filingModel = new GstFilingModel();
        $filingModel->updateProviderState($filingId, [
            'provider_response' => json_encode($raw, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function persistGstr3bDataset(int $filingId, array $dataset): void
    {
        $tableModel = new GstFilingTableModel();
        $this->cleanupLegacyGstr3bTableKeys($filingId);

        foreach ((array) ($dataset['sections'] ?? []) as $section) {
            foreach ((array) ($section['tables'] ?? []) as $table) {
                $tableId = (string) ($table['id'] ?? '');
                if ($tableId === '' || ! array_key_exists($tableId, self::GSTR3B_TABLES)) {
                    continue;
                }

                $rows = is_array($table['rows'] ?? null) ? $table['rows'] : [];
                $tableModel->saveTableData($filingId, $this->gstr3bStorageKey($tableId), $rows);
            }
        }
    }

    private function hasPersistedGstr3bTables(int $filingId): bool
    {
        $tableModel = new GstFilingTableModel();
        $counts = $tableModel->getTableCounts($filingId);
        foreach (array_values(self::GSTR3B_TABLES) as $tableKey) {
            if (array_key_exists($tableKey, $counts)) {
                return true;
            }
        }

        return false;
    }

    private function applyGstr3bStoredTables(array $dataset, int $filingId): array
    {
        $tableModel = new GstFilingTableModel();
        foreach ((array) ($dataset['sections'] ?? []) as $sectionKey => $section) {
            foreach ((array) ($section['tables'] ?? []) as $tableIndex => $table) {
                $tableId = (string) ($table['id'] ?? '');
                if ($tableId === '' || ! array_key_exists($tableId, self::GSTR3B_TABLES)) {
                    continue;
                }

                $storedRows = $tableModel->loadTableData($filingId, $this->gstr3bStorageKey($tableId));
                if ($storedRows === []) {
                    continue;
                }

                $table['rows'] = $storedRows;
                $dataset['sections'][$sectionKey]['tables'][$tableIndex] = $this->recalculateGstr3bTableTotals($table);
            }
        }

        return $this->applyDerivedGstr3bTables($dataset);
    }

    private function applyDerivedGstr3bTables(array $dataset): array
    {
        $availableRows = [];
        $reversedRows = [];

        foreach ((array) ($dataset['sections'] ?? []) as $section) {
            foreach ((array) ($section['tables'] ?? []) as $table) {
                $tableId = (string) ($table['id'] ?? '');
                if ($tableId === 'g3b-table-4a') {
                    $availableRows = is_array($table['rows'] ?? null) ? $table['rows'] : [];
                }
                if ($tableId === 'g3b-table-4b') {
                    $reversedRows = is_array($table['rows'] ?? null) ? $table['rows'] : [];
                }
            }
        }

        $netRow = [[
            'description' => 'Net ITC Available',
            'igst' => max(0.0, $this->sumGstr3bMoneyColumn($availableRows, 'igst') - $this->sumGstr3bMoneyColumn($reversedRows, 'igst')),
            'cgst' => max(0.0, $this->sumGstr3bMoneyColumn($availableRows, 'cgst') - $this->sumGstr3bMoneyColumn($reversedRows, 'cgst')),
            'sgst' => max(0.0, $this->sumGstr3bMoneyColumn($availableRows, 'sgst') - $this->sumGstr3bMoneyColumn($reversedRows, 'sgst')),
            'cess' => max(0.0, $this->sumGstr3bMoneyColumn($availableRows, 'cess') - $this->sumGstr3bMoneyColumn($reversedRows, 'cess')),
            'status' => 'Available',
            'tags' => ['net-itc-available'],
        ]];

        foreach ((array) ($dataset['sections'] ?? []) as $sectionKey => $section) {
            foreach ((array) ($section['tables'] ?? []) as $tableIndex => $table) {
                if ((string) ($table['id'] ?? '') !== 'g3b-table-4c') {
                    continue;
                }

                $table['rows'] = $netRow;
                $table['editable'] = false;
                $dataset['sections'][$sectionKey]['tables'][$tableIndex] = $this->recalculateGstr3bTableTotals($table);
            }
        }

        return $dataset;
    }

    private function recalculateGstr3bTableTotals(array $table): array
    {
        $columns = is_array($table['columns'] ?? null) ? $table['columns'] : [];
        $rows = is_array($table['rows'] ?? null) ? $table['rows'] : [];
        $totals = is_array($table['totals'] ?? null) ? $table['totals'] : [];
        $firstKey = (string) (($columns[0]['key'] ?? 'label'));

        foreach ($columns as $index => $column) {
            $key = (string) ($column['key'] ?? '');
            $type = (string) ($column['type'] ?? 'text');
            if ($key === '') {
                continue;
            }

            if ($index === 0) {
                $totals[$key] = 'Total';
                continue;
            }

            if ($type !== 'money') {
                continue;
            }

            $sum = 0.0;
            foreach ($rows as $row) {
                $value = $row[$key] ?? 0;
                if (is_numeric($value)) {
                    $sum += (float) $value;
                    continue;
                }

                if (is_string($value)) {
                    $normalized = preg_replace('/[^0-9.\-]/', '', $value);
                    if ($normalized !== null && $normalized !== '' && is_numeric($normalized)) {
                        $sum += (float) $normalized;
                    }
                }
            }

            $totals[$key] = $sum;
        }

        if (! array_key_exists($firstKey, $totals)) {
            $totals[$firstKey] = 'Total';
        }

        $table['totals'] = $totals;
        return $table;
    }

    private function sumGstr3bMoneyColumn(array $rows, string $key): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            $value = $row[$key] ?? 0;
            if (is_numeric($value)) {
                $sum += (float) $value;
                continue;
            }

            if (is_string($value)) {
                $normalized = preg_replace('/[^0-9.\-]/', '', $value);
                if ($normalized !== null && $normalized !== '' && is_numeric($normalized)) {
                    $sum += (float) $normalized;
                }
            }
        }

        return $sum;
    }

    private function gstr3bStorageKey(string $tableId): string
    {
        return self::GSTR3B_TABLES[$tableId] ?? $tableId;
    }

    private function cleanupLegacyGstr3bTableKeys(int $filingId): void
    {
        $tableModel = new GstFilingTableModel();
        $tableModel->where('filing_id', $filingId)
            ->like('table_key', 'g3b-table-', 'after')
            ->delete();
    }

    private function updateHsnSummaryFromB2b(int $filingId, array $b2bRows): void
    {
        $tableModel = new GstFilingTableModel();
        
        // 1. Load the active filing to get party_id
        $filingModel = new \App\Models\GstFilingModel();
        $filing = $filingModel->find($filingId);
        $partyId = $filing ? (int)$filing['party_id'] : 0;
        
        // 2. Resolve party state code
        $partyStateCode = '';
        if ($partyId > 0) {
            $partyModel = new \App\Models\GstPartyModel();
            $party = $partyModel->find($partyId);
            if ($party) {
                $partyStateCode = substr(strtoupper(trim((string)($party['party_gstin'] ?? ''))), 0, 2);
            }
        }
        
        $hsnItems = [];
        foreach ($b2bRows as $b2bRow) {
            $hsnRows = $b2bRow['hsn_rows'] ?? [];
            if (! is_array($hsnRows)) {
                continue;
            }
            
            // Determine inter-state vs intra-state supply
            $pos = strtoupper(trim((string)($b2bRow['place_of_supply'] ?? '')));
            $gstin = strtoupper(trim((string)($b2bRow['gstin'] ?? '')));
            $gstinState = substr($gstin, 0, 2);
            
            $invoiceStateCode = ($gstinState !== '') ? $gstinState : $pos;
            $isInter = false;
            if ($partyStateCode !== '' && $invoiceStateCode !== '') {
                $isInter = ($partyStateCode !== $invoiceStateCode);
            }
            
            foreach ($hsnRows as $hsnRow) {
                $hsnCode = preg_replace('/[^0-9]/', '', (string)($hsnRow['hsn_code'] ?? ''));
                if ($hsnCode === '') {
                    continue;
                }
                
                $uqc = strtoupper(trim((string)($hsnRow['uqc'] ?? 'NOS')));
                if ($uqc === '') {
                    $uqc = 'NOS';
                }
                
                $qty = (float)($hsnRow['qty'] ?? 0);
                $total = (float)($hsnRow['total'] ?? 0); // taxable value
                $desc = trim((string)($hsnRow['description'] ?? ''));
                $rate = (float)($b2bRow['gst_percent'] ?? 0);
                
                // Calculate tax for this row
                $tax = round($total * $rate / 100, 2);
                $igst = 0.0;
                $cgst = 0.0;
                $sgst = 0.0;
                
                if ($isInter) {
                    $igst = $tax;
                } else {
                    $cgst = round($tax / 2, 2);
                    $sgst = round($tax / 2, 2);
                }
                
                // Proportionate Cess
                $b2bTaxable = (float)($b2bRow['taxable_value'] ?? 0);
                $b2bCess = (float)($b2bRow['cess'] ?? 0);
                $cess = 0.0;
                if ($b2bTaxable > 0 && $b2bCess > 0) {
                    $cess = round($b2bCess * ($total / $b2bTaxable), 2);
                }
                
                $hsnItems[] = [
                    'hsn_code'       => $hsnCode,
                    'uqc'            => $uqc,
                    'record_type'    => 'B2B',
                    'description'    => $desc,
                    'total_quantity' => $qty,
                    'gst_percent'    => $rate,
                    'taxable_value'  => $total,
                    'igst'           => $igst,
                    'cgst'           => $cgst,
                    'sgst'           => $sgst,
                    'cess'           => $cess
                ];
            }
        }
        
        // Merge entries grouped by HSN code, UQC, and GST %
        $merged = [];
        foreach ($hsnItems as $item) {
            $key = $item['hsn_code'] . '_' . $item['uqc'] . '_' . $item['gst_percent'];
            if (! isset($merged[$key])) {
                $merged[$key] = [
                    'hsn_code'       => $item['hsn_code'],
                    'uqc'            => $item['uqc'],
                    'record_type'    => 'B2B',
                    'description'    => $item['description'],
                    'total_quantity' => 0.0,
                    'gst_percent'    => $item['gst_percent'],
                    'taxable_value'  => 0.0,
                    'igst'           => 0.0,
                    'cgst'           => 0.0,
                    'sgst'           => 0.0,
                    'cess'           => 0.0
                ];
            }
            $merged[$key]['total_quantity'] += $item['total_quantity'];
            $merged[$key]['taxable_value']  += $item['taxable_value'];
            $merged[$key]['igst']           += $item['igst'];
            $merged[$key]['cgst']           += $item['cgst'];
            $merged[$key]['sgst']           += $item['sgst'];
            $merged[$key]['cess']           += $item['cess'];
            
            if (empty($merged[$key]['description']) && ! empty($item['description'])) {
                $merged[$key]['description'] = $item['description'];
            }
        }
        
        // Round all numeric fields to 2 decimal places
        $mergedHsnRows = array_values($merged);
        foreach ($mergedHsnRows as &$row) {
            $row['total_quantity'] = round($row['total_quantity'], 2);
            $row['taxable_value']  = round($row['taxable_value'], 2);
            $row['igst']           = round($row['igst'], 2);
            $row['cgst']           = round($row['cgst'], 2);
            $row['sgst']           = round($row['sgst'], 2);
            $row['cess']           = round($row['cess'], 2);
        }
        unset($row);
        
        // Load existing HSN rows and keep non-B2B ones
        $existingHsnRows = $tableModel->loadTableData($filingId, 'hsn');
        $nonB2bHsnRows = [];
        foreach ($existingHsnRows as $hRow) {
            $recType = strtoupper(trim((string)($hRow['record_type'] ?? '')));
            if ($recType !== 'B2B') {
                $nonB2bHsnRows[] = $hRow;
            }
        }
        
        $finalHsnRows = array_merge($nonB2bHsnRows, $mergedHsnRows);
        $tableModel->saveTableData($filingId, 'hsn', $finalHsnRows);
    }

    public function checkUploadStatus()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $userId = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $orchestrator = new ManagedDocument();
        $result = $orchestrator->getReturnStatus($filingId, $userId);

        return $this->response->setStatusCode($result['status'] ?? 200)->setJSON($result);
    }
}

