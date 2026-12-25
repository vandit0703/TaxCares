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
use App\Services\GstRequestContextResolver;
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
        $party = $partyState;

        $dbPartyId = (int) $party['id'];

        $defaultGstin = strtoupper((string) ($party['party_gstin'] ?? ''));
        $defaultFp    = (string) ($party['return_period'] ?? '');

        // Get current logged-in user ID
        $userId = (int) session()->get('user_id');

        // Get or create a draft filing in DB
        $filingModel = new GstFilingModel();

        $filing = $filingModel->getOrCreateDraft(
            $userId,
            $dbPartyId,
            'GSTR1',
            $defaultGstin,
            $defaultFp
        );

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

    public function gstr1aForm(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        $party = $partyState['party'];
        session()->set([
            'gst_active_party_id' => (int) ($party['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($party['party_gstin'] ?? ''),
        ]);
        $userId = (int) session()->get('user_id');
        $filing = (new GstFilingModel())->getOrCreateDraft(
            $userId,
            (int) $party['id'],
            'GSTR1A',
            strtoupper((string) ($party['party_gstin'] ?? '')),
            (string) ($party['return_period'] ?? '')
        );
        $filingId = (int) $filing['id'];
        session()->set('gst_active_filing_id_GSTR1A', $filingId);

        $tableModel = new GstFilingTableModel();
        $data = [
            'party' => $party,
            'tableStatus' => $tableModel->getTableCounts($filingId),
            'meta' => [
                'gstin' => $filing['gstin'] ?? '',
                'fp' => $filing['filing_period'] ?? '',
            ],
            'rows' => $tableModel->loadTableData($filingId, 'b2b'),
            'filing' => $filing,
            'returnType' => 'GSTR1A',
            'gstBaseUrl' => site_url('gst/gstr1a'),
            'pageTitle' => 'GSTR-1A Tables',
            'contentView' => 'taxation/gst/gstr1_tables_form',
            'breadcrumb' => [
                ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
                ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
                ['label' => 'GSTR-1A Tables', 'url' => ''],
            ],
        ];

        return view('layout/panel', $data);
    }

    public function gstr1aIndex(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        $party = $partyState['party'];
        session()->set([
            'gst_active_party_id' => (int) ($party['id'] ?? 0),
            'gst_active_party_gstin' => (string) ($party['party_gstin'] ?? ''),
        ]);
        $userId = (int) session()->get('user_id');
        $filing = (new GstFilingModel())->getOrCreateDraft(
            $userId,
            (int) $party['id'],
            'GSTR1A',
            strtoupper((string) ($party['party_gstin'] ?? '')),
            (string) ($party['return_period'] ?? '')
        );
        $filingId = (int) $filing['id'];
        session()->set('gst_active_filing_id_GSTR1A', $filingId);

        $data = [
            'party' => $party,
            'authStatus' => $partyState['auth'],
            'tableStatus' => (new GstFilingTableModel())->getTableCounts($filingId),
            'meta' => [
                'gstin' => $filing['gstin'] ?? '',
                'fp' => $filing['filing_period'] ?? '',
            ],
            'filing' => $filing,
            'returnType' => 'GSTR1A',
            'gstBaseUrl' => site_url('gst/gstr1a'),
            'pageTitle' => 'GSTR-1A Tables',
            'contentView' => 'taxation/gst/gstr1_tables_index',
            'breadcrumb' => [
                ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
                ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
                ['label' => 'GSTR-1A', 'url' => ''],
            ],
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
        [$filing] = $this->resolveGstr3bFiling($partyState['party']);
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
        $data['gstr3bOtpRequired'] = (string) ($filing['provider_status'] ?? '') === 'otp_required';
        $data['gstr3bFileUrl'] = site_url('tax/gst-return/' . $partyId . '/gstr3b/file');
        $data['gstr3bEvcUrl'] = site_url('tax/gst-return/' . $partyId . '/gstr3b/evc');
        $data['gstr3bProviderStatus'] = (string) ($filing['provider_status'] ?? '');
        $data['gstr3bFiledArn'] = (string) ($filing['filed_arn'] ?? '');
        $data['gstr3bFiledAt'] = (string) ($filing['filed_at'] ?? '');
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        $paymentSection = is_array($dataset['sections']['payment'] ?? null)
            ? $dataset['sections']['payment']
            : [];
        $providerPayment = [
            'initial_retsum' => $snapshot['initial_retsum'] ?? [],
            'offset_payload' => $snapshot['offset_payload'] ?? [],
            'offset_calculation' => $snapshot['offset_calculation'] ?? [],
            'final_retsum' => $snapshot['final_retsum'] ?? [],
            'no_offset_required' => (bool) ($snapshot['no_offset_required'] ?? false),
            'local_challan' => $snapshot['local_challan'] ?? [],
            'saved_at' => (string) ($snapshot['saved_at'] ?? ''),
            'dashboard_matrix' => true,
            'save_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/save-data'),
            'evc_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'),
            'offset_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/offset'),
            'challan_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/challan'),
            'challan_download_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/challan/download'),
            'official_summary_fetch_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary/fetch'),
            'official_summary_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'),
        ];
        $firstRetsum = is_array($snapshot['first_retsum'] ?? null)
            ? $snapshot['first_retsum']
            : (is_array($snapshot['initial_retsum'] ?? null) ? $snapshot['initial_retsum'] : []);
        if ($firstRetsum !== []) {
            $preview = (new Gstr3bManagedService())->previewOffsetAllocation(
                $this->buildManagedApiContext($partyState['party'], (string) ($filing['gstin'] ?? ''), (string) ($filing['filing_period'] ?? ''), $partyState['auth']),
                $firstRetsum,
                is_array($snapshot['autoliability'] ?? null) ? $snapshot['autoliability'] : [],
                is_array($snapshot['retsave_payload'] ?? null) ? $snapshot['retsave_payload'] : []
            );
            $providerPayment['preview'] = ($preview['ok'] ?? false)
                ? ($preview['data']['offset_calculation'] ?? [])
                : [];
            if ($providerPayment['preview'] !== []) {
                $snapshot['offset_calculation'] = $providerPayment['preview'];
            }
        }
        $data['gstr3bPaymentTables'] = is_array($paymentSection['tables'] ?? null)
            ? $paymentSection['tables']
            : [];
        $data['gstr3bProviderPayment'] = $providerPayment;
        $data['gstr3bWorkflow'] = $this->buildGstr3bWorkflowState(
            $partyState['auth'],
            $filing,
            $snapshot
        );
        $data['gstr3bActionState'] = $this->buildGstr3bActionState(
            $partyState['party'],
            $filing,
            $snapshot
        );
        $data['gstr3bProviderPayment']['action_state'] = $data['gstr3bActionState'];
        $data['pageTitle'] = 'GSTR-3B Summary';
        $data['contentView'] = 'taxation/gst/gstr3b_index';
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Return Types', 'url' => 'tax/gst-return/' . $partyId],
            ['label' => 'GSTR-3B', 'url' => ''],
        ];

        // Keep the controller-to-view contract observable while troubleshooting
        // provider mappings. Values are deliberately not logged.
        log_message('info', 'GSTR-3B dashboard view data: has_data={hasData}, sections={sections}, overview_cards={overviewCards}, summary_keys={summaryKeys}', [
            'hasData' => $data['hasData'] ? '1' : '0',
            'sections' => count($data['sections']),
            'overviewCards' => count($data['overviewCards']),
            'summaryKeys' => json_encode(array_keys($data['summary'])),
        ]);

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
        [$paymentFiling, $paymentGstin, $paymentPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $paymentFiling);
        $providerPayment = [
            'initial_retsum' => $snapshot['initial_retsum'] ?? [],
            'offset_payload' => $snapshot['offset_payload'] ?? [],
            'offset_calculation' => $snapshot['offset_calculation'] ?? [],
            'final_retsum' => $snapshot['final_retsum'] ?? [],
            'no_offset_required' => (bool) ($snapshot['no_offset_required'] ?? false),
            'local_challan' => $snapshot['local_challan'] ?? [],
            'offset_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/offset'),
            'challan_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/challan'),
            'challan_download_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/challan/download'),
            'saved_at' => (string) ($snapshot['saved_at'] ?? ''),
            'official_summary_fetch_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary/fetch'),
            'official_summary_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'),
            'save_url' => site_url('tax/gst-return/' . $partyId . '/gstr3b/save-data'),
            'action_state' => $data['gstr3bActionState'] ?? [],
        ];
        $firstRetsum = is_array($snapshot['first_retsum'] ?? null)
            ? $snapshot['first_retsum']
            : (is_array($snapshot['initial_retsum'] ?? null) ? $snapshot['initial_retsum'] : []);
        if ($section === 'payment' && $firstRetsum !== []) {
            $preview = (new Gstr3bManagedService())->previewOffsetAllocation(
                $this->buildManagedApiContext($partyState['party'], $paymentGstin, $paymentPeriod, $partyState['auth']),
                $firstRetsum,
                is_array($snapshot['autoliability'] ?? null) ? $snapshot['autoliability'] : [],
                is_array($snapshot['retsave_payload'] ?? null) ? $snapshot['retsave_payload'] : []
            );
            if ($preview['ok'] ?? false) {
                $providerPayment['preview'] = $preview['data']['offset_calculation'] ?? [];
                if ($providerPayment['preview'] !== []) {
                    $snapshot['offset_calculation'] = $providerPayment['preview'];
                }
            } else {
                $providerPayment['preview'] = [];
                log_message('error', 'GSTR-3B payment preview failed: {reason}', ['reason' => (string) ($preview['error'] ?? 'unknown')]);
                $providerPayment['preview_error'] = 'Payment information is temporarily unavailable.';
            }
            $providerPayment['payment_details'] = [
                'email_id' => (string) ($partyState['party']['email'] ?? ''),
                'mobile_num' => (string) ($partyState['party']['phone'] ?? ''),
                'tp_name' => (string) ($partyState['party']['party_name'] ?? $partyState['party']['contact_name'] ?? ''),
                'address' => '',
            ];
        }
        $data['gstr3bProviderPayment'] = $providerPayment;
        $data['gstr3bWorkflow'] = $this->buildGstr3bWorkflowState(
            $partyState['auth'],
            $paymentFiling,
            $snapshot
        );
        $data['gstr3bActionState'] = $this->buildGstr3bActionState(
            $partyState['party'],
            $paymentFiling,
            $snapshot
        );
        $data['gstr3bProviderPayment']['action_state'] = $data['gstr3bActionState'];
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

    public function gstr3bOfficialSummary(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        if (! $this->gstr3bPaymentSummaryIsReady($filing, $snapshot)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'Complete RETOFFSET or confirm that no offset is required before reviewing the final GSTR-3B summary.');
        }

        $officialState = $this->resolveOfficialGstr3bSummaryState($snapshot, $partyState['party'], $gstin, $returnPeriod);
        $officialResponse = is_array($officialState['record']['response'] ?? null)
            ? $officialState['record']['response']
            : [];
        $providerTaxpayerName = $this->findFirstStringByKeys($officialResponse, [
            'lgnm', 'legal_name', 'legalName', 'trade_name', 'tradeNam', 'tradeName',
        ]);
        $providerReturnStatus = $this->findFirstStringByKeys($officialResponse, [
            'filing_status', 'filingStatus', 'return_status', 'ret_status',
        ]);
        $filingStatus = (string) ($filing['provider_status'] ?? 'ready_for_payment');
        $data = [
            'party' => $partyState['party'],
            'authStatus' => $partyState['auth'],
            'filing' => $filing,
            'gstin' => $gstin,
            'returnPeriod' => $returnPeriod,
            'officialSummary' => $officialState['record'],
            'summarySections' => $officialState['sections'],
            'summaryValid' => $officialState['valid'],
            'summaryConfirmed' => $officialState['confirmed'],
            'officialSummaryFresh' => (bool) session()->getFlashdata('official_summary_fresh'),
            'taxpayerName' => $providerTaxpayerName !== ''
                ? $providerTaxpayerName
                : (string) ($partyState['party']['party_name'] ?? $partyState['party']['contact_name'] ?? 'Taxpayer'),
            'currentStatus' => $providerReturnStatus !== '' ? $providerReturnStatus : $filingStatus,
            'summaryFetchUrl' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary/fetch'),
            'summaryConfirmUrl' => site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary/confirm'),
            'evcUrl' => site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'),
            'pageTitle' => 'Official GSTR-3B Summary Verification',
            'contentView' => 'taxation/gst/gstr3b_summary_verification',
            'breadcrumb' => [
                ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
                ['label' => 'GSTR-3B Payment', 'url' => 'tax/gst-return/' . $partyId . '/gstr3b/payment'],
                ['label' => 'Official Summary', 'url' => ''],
            ],
        ];

        return view('layout/panel', $data);
    }

    public function fetchGstr3bOfficialSummary(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        if (! $this->gstr3bPaymentSummaryIsReady($filing, $snapshot)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'The final GSTR-3B summary is available only after payment offset is complete or no offset is required.');
        }

        $service = new Gstr3bManagedService();
        $result = $service->fetchReturnSummary(
            $this->buildManagedApiContext($partyState['party'], $gstin, $returnPeriod, $partyState['auth'])
        );
        if (! ($result['ok'] ?? false)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', 'Unable to retrieve the official GSTR-3B summary. Please try again.');
        }

        $responseData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $normalized = $service->normalizeOfficialSummary($responseData);
        $sections = $service->buildOfficialSummarySections($normalized);
        if ($normalized === [] || $sections === []) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', 'WhiteBooks returned a successful response without a usable table-wise GSTR-3B summary. The previous saved summary was preserved.');
        }

        $checksum = $this->gstr3bOfficialSummaryChecksum($normalized);
        $previousRecord = is_array($snapshot['official_retsum'] ?? null) ? $snapshot['official_retsum'] : [];
        $sameContext = strtoupper(trim((string) ($previousRecord['gstin'] ?? ''))) === strtoupper(trim($gstin))
            && trim((string) ($previousRecord['ret_period'] ?? '')) === trim($returnPeriod)
            && trim((string) ($previousRecord['client_id'] ?? '')) === trim((string) config('GstApi')->clientId);
        $sameSummary = $sameContext && hash_equals((string) ($previousRecord['checksum'] ?? ''), $checksum);
        $confirmedChecksum = $sameSummary
            ? (string) ($previousRecord['confirmed_checksum'] ?? '')
            : '';
        $snapshot['official_retsum'] = [
            'response' => $responseData,
            'data' => $normalized,
            'gstin' => $gstin,
            'ret_period' => $returnPeriod,
            'client_id' => (string) config('GstApi')->clientId,
            'checksum' => $checksum,
            'fetched_at' => date('Y-m-d H:i:s'),
            'source' => 'whitebooks_retsum',
            'confirmed_checksum' => $confirmedChecksum,
            'confirmed_at' => $sameSummary ? ($previousRecord['confirmed_at'] ?? '') : '',
            'confirmed_by' => $sameSummary ? ($previousRecord['confirmed_by'] ?? 0) : 0,
        ];
        if (! $sameSummary) {
            unset($snapshot['gstr3b_evc']);
        }
        $providerUpdates = [];
        if (! $sameSummary && strtolower((string) ($filing['provider_status'] ?? '')) === 'otp_required') {
            $providerUpdates['provider_status'] = ! empty($snapshot['no_offset_required'])
                ? 'offset_not_required'
                : 'offset_completed';
        }
        if (! $this->persistGstr3bPaymentSnapshot((int) $partyId, (int) ($filing['id'] ?? 0), $snapshot, $providerUpdates)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', 'WhiteBooks returned the official summary, but it could not be saved to the filing record. The previous saved summary remains active.');
        }

        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
            ->with('success', $sameSummary
                ? 'Official GSTR-3B summary refreshed. Its contents are unchanged.'
                : 'Official GSTR-3B summary retrieved. Review and confirm the updated data before EVC verification.')
            ->with('official_summary_fresh', true);
    }

    public function confirmGstr3bOfficialSummary(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        if (! $this->gstr3bPaymentSummaryIsReady($filing, $snapshot)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'Complete the payment step before confirming the official summary.');
        }
        $officialState = $this->resolveOfficialGstr3bSummaryState($snapshot, $partyState['party'], $gstin, $returnPeriod);
        $postedChecksum = trim((string) $this->request->getPost('summary_checksum'));
        if (
            (string) $this->request->getPost('review_confirmed') !== '1'
            || ! ($officialState['valid'] ?? false)
            || $postedChecksum === ''
            || ! hash_equals((string) $officialState['checksum'], $postedChecksum)
        ) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', 'The current official summary could not be confirmed. Refresh it and review the displayed values again.');
        }

        $snapshot['official_retsum']['confirmed_checksum'] = $officialState['checksum'];
        $snapshot['official_retsum']['confirmed_at'] = date('Y-m-d H:i:s');
        $snapshot['official_retsum']['confirmed_by'] = (int) session()->get('user_id');
        if (! $this->persistGstr3bPaymentSnapshot((int) $partyId, (int) ($filing['id'] ?? 0), $snapshot)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', 'Your confirmation could not be saved. Please confirm the current official summary again.');
        }

        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
            ->with('success', 'GSTR-3B summary confirmation saved. You may continue to EVC verification.');
    }

    public function gstr3bEvcVerification(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        if (! $this->gstr3bPaymentSummaryIsReady($filing, $snapshot)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'Complete the payment step before continuing to EVC verification.');
        }
        $officialState = $this->resolveOfficialGstr3bSummaryState($snapshot, $partyState['party'], $gstin, $returnPeriod);
        if (! ($officialState['confirmed'] ?? false)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', 'Review and confirm the current official GSTR-3B summary before continuing to EVC.');
        }

        $evcState = is_array($snapshot['gstr3b_evc'] ?? null) ? $snapshot['gstr3b_evc'] : [];
        $data = [
            'party' => $partyState['party'],
            'gstin' => $gstin,
            'returnPeriod' => $returnPeriod,
            'officialSummary' => $officialState['record'],
            'otpRequestedAt' => (string) ($evcState['otp_requested_at'] ?? ''),
            'otpRequestMessage' => (string) ($evcState['message'] ?? ''),
            'requestEvcUrl' => site_url('tax/gst-return/' . $partyId . '/gstr3b/evc/request'),
            'fileUrl' => site_url('tax/gst-return/' . $partyId . '/gstr3b/file'),
            'pageTitle' => 'GSTR-3B EVC Verification',
            'contentView' => 'taxation/gst/gstr3b_evc_verification',
            'breadcrumb' => [
                ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
                ['label' => 'Official GSTR-3B Summary', 'url' => 'tax/gst-return/' . $partyId . '/gstr3b/payment/summary'],
                ['label' => 'EVC Verification', 'url' => ''],
            ],
        ];

        return view('layout/panel', $data);
    }

    public function requestGstr3bEvcOtp(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(401)->setJSON([
                    'ok' => false,
                    'message' => 'GST authentication is missing or expired. Re-authenticate this party before requesting EVC OTP.',
                    'error_code' => 'GST_AUTH_REQUIRED',
                ]);
            }
            return $partyState;
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        if (! $this->gstr3bPaymentSummaryIsReady($filing, $snapshot)) {
            $message = 'Complete the payment step before requesting EVC OTP.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'PAYMENT_NOT_READY']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', $message);
        }
        $officialState = $this->resolveOfficialGstr3bSummaryState($snapshot, $partyState['party'], $gstin, $returnPeriod);
        if (! ($officialState['confirmed'] ?? false)) {
            $message = 'A current confirmed official summary is required before requesting EVC OTP.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'OFFICIAL_SUMMARY_NOT_CONFIRMED']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', $message);
        }

        $previousEvc = is_array($snapshot['gstr3b_evc'] ?? null) ? $snapshot['gstr3b_evc'] : [];
        $lastOtpAt = strtotime((string) ($previousEvc['otp_requested_at'] ?? ''));
        if (
            hash_equals($officialState['checksum'], (string) ($previousEvc['summary_checksum'] ?? ''))
            && $lastOtpAt !== false
            && $lastOtpAt > time() - 60
        ) {
            $message = 'An EVC OTP was just requested for this verified summary. Wait before requesting another.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(429)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'EVC_OTP_COOLDOWN']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'))
                ->with('error', $message);
        }

        $ctx = $this->buildManagedApiContext($partyState['party'], $gstin, $returnPeriod, $partyState['auth']);
        $ctx['pan'] = $this->derivePanFromGstin($gstin);
        $ctx['form_type'] = 'R3B';
        $result = (new GstApiAuthService())->requestEvcOtp($ctx, (int) ($filing['id'] ?? 0));
        if (! ($result['ok'] ?? $result['success'] ?? false)) {
            $message = (string) ($result['message'] ?? $result['error'] ?? 'Unable to request the EVC OTP. Please try again.');
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode((int) ($result['status_code'] ?? 502))->setJSON([
                    'ok' => false,
                    'message' => $message,
                    'error_code' => (string) ($result['error_code'] ?? ''),
                ]);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'))
                ->with('error', $message);
        }

        $snapshot['gstr3b_evc'] = [
            'otp_requested_at' => date('Y-m-d H:i:s'),
            'form_type' => 'R3B',
            'summary_checksum' => $officialState['checksum'],
            'message' => 'EVC OTP request accepted.',
            'response' => is_array($result['data'] ?? null) ? $result['data'] : [],
        ];
        if (! $this->persistGstr3bPaymentSnapshot(
            (int) $partyId,
            (int) ($filing['id'] ?? 0),
            $snapshot,
            ['provider_status' => 'otp_required']
        )) {
            $message = 'The EVC OTP request could not be recorded. Do not file until the request state is confirmed.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'EVC_STATE_SAVE_FAILED']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'))
                ->with('error', $message);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(200)->setJSON([
                'ok' => true,
                'message' => 'EVC OTP request accepted. Enter the OTP to file GSTR-3B.',
                'otp_requested' => true,
            ]);
        }

        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'))
            ->with('success', 'EVC OTP request accepted.');
    }

    private function gstr3bPaymentSummaryIsReady(array $filing, array $snapshot): bool
    {
        $status = strtolower((string) ($filing['provider_status'] ?? ''));
        return is_array($snapshot['final_retsum'] ?? null)
            && $snapshot['final_retsum'] !== []
            && in_array($status, [
                'offset_completed', 'offset_not_required', 'summary_reviewed',
                'otp_required', 'evc_requested', 'file_failed', 'evc_failed',
            ], true);
    }

    private function gstr3bOffsetAllowed(array $filing): bool
    {
        return in_array(strtolower(trim((string) ($filing['provider_status'] ?? ''))), [
            'ready_for_payment', 'challan_generated', 'offset_failed',
        ], true);
    }

    private function resolveOfficialGstr3bSummaryState(array $snapshot, array $party, string $gstin, string $returnPeriod): array
    {
        $record = is_array($snapshot['official_retsum'] ?? null) ? $snapshot['official_retsum'] : [];
        $service = new Gstr3bManagedService();
        $data = is_array($record['data'] ?? null) ? $record['data'] : [];
        $sections = $service->buildOfficialSummarySections($data);
        $checksum = $this->gstr3bOfficialSummaryChecksum($data);
        $contextMatches = strtoupper(trim((string) ($record['gstin'] ?? ''))) === strtoupper(trim($gstin))
            && trim((string) ($record['ret_period'] ?? '')) === trim($returnPeriod)
            && trim((string) ($record['client_id'] ?? '')) === trim((string) config('GstApi')->clientId);
        $valid = $sections !== []
            && $contextMatches
            && $checksum !== ''
            && hash_equals((string) ($record['checksum'] ?? ''), $checksum);
        $confirmed = $valid
            && hash_equals($checksum, (string) ($record['confirmed_checksum'] ?? ''));

        return [
            'record' => $record,
            'data' => $data,
            'sections' => $sections,
            'checksum' => $checksum,
            'valid' => $valid,
            'confirmed' => $confirmed,
        ];
    }

    private function gstr3bOfficialSummaryChecksum(array $summary): string
    {
        $encoded = json_encode($summary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $encoded === false ? '' : hash('sha256', $encoded);
    }

    private function persistGstr3bPaymentSnapshot(int $partyId, int $filingId, array $snapshot, array $updates = []): bool
    {
        $saved = (new GstFilingModel())->updateProviderState($filingId, array_merge([
            'provider_response' => json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ], $updates));
        if ($saved) {
            session()->set('gst_gstr3b_saved_snapshot_' . $partyId, $snapshot);
        }

        return $saved;
    }

    private function buildGstr3bWorkflowState(array $authStatus, array $filing, array $snapshot = []): array
    {
        $providerStatus = strtolower((string) ($filing['provider_status'] ?? ''));
        $hasAuth = (bool) ($authStatus['is_authenticated'] ?? false);
        $hasRef = trim((string) ($filing['provider_reference'] ?? '')) !== '';
        $hasInitialSummary = ! empty($snapshot['initial_retsum'] ?? null) || ! empty($snapshot['first_retsum'] ?? null);
        $hasFinalSummary = ! empty($snapshot['final_retsum'] ?? null);
        $hasArn = trim((string) ($filing['filed_arn'] ?? '')) !== '';
        $officialSummaryState = $this->resolveOfficialGstr3bSummaryState(
            $snapshot,
            [],
            (string) ($filing['gstin'] ?? ''),
            (string) ($filing['filing_period'] ?? '')
        );
        $evcOtpRequested = trim((string) ($snapshot['gstr3b_evc']['otp_requested_at'] ?? '')) !== '';
        $autoliabFailed = $providerStatus === 'autoliab_failed';
        $retsaveFailed = in_array($providerStatus, ['save_failed', 'retsave_failed'], true);
        $retstatusFailed = $providerStatus === 'retstatus_failed';
        $returnStatusDone = ! $retsaveFailed && (
            in_array($providerStatus, ['ready_for_payment', 'challan_generated', 'offset_completed', 'offset_not_required', 'otp_required', 'offset_failed', 'evc_failed', 'file_failed', 'filed', 'retsum_failed'], true)
            || $hasInitialSummary
        );
        $returnStatusText = $retstatusFailed
            ? 'Return status failed'
            : ($retsaveFailed ? 'Waiting for successful save' : ($returnStatusDone ? 'Saved on GST portal' : 'Return status pending'));

        $steps = [
            ['label' => 'Authentication', 'state' => $hasAuth ? 'done' : 'pending', 'text' => $hasAuth ? 'Authenticated' : 'Authentication required'],
            ['label' => 'Auto Liability', 'state' => $autoliabFailed ? 'failed' : (($hasRef || $providerStatus !== '') ? 'done' : 'pending'), 'text' => $autoliabFailed ? 'Auto liability failed' : 'Auto liability fetched'],
            ['label' => 'Save Return', 'state' => ($hasRef && ! $retsaveFailed) ? 'done' : ($retsaveFailed ? 'failed' : 'pending'), 'text' => $retsaveFailed ? (string) ($filing['provider_error_message'] ?? 'Save failed') : 'Save Return'],
            ['label' => 'Return Status', 'state' => $returnStatusDone ? 'done' : ($retstatusFailed ? 'failed' : 'pending'), 'text' => $returnStatusText],
            ['label' => 'Return Summary', 'state' => $hasInitialSummary ? 'done' : 'pending', 'text' => $hasInitialSummary ? 'Summary generated' : 'Waiting for summary'],
            ['label' => 'Payment / Offset', 'state' => $providerStatus === 'offset_failed' ? 'failed' : (in_array($providerStatus, ['offset_completed', 'offset_not_required', 'otp_required', 'evc_failed', 'file_failed', 'filed'], true) ? 'done' : 'pending'), 'text' => $providerStatus === 'offset_failed' ? 'Offset failed' : ($providerStatus === 'challan_generated' ? 'Challan generated; payment verification pending' : ($providerStatus === 'offset_not_required' ? 'No offset required' : (in_array($providerStatus, ['offset_completed', 'otp_required', 'evc_failed', 'file_failed', 'filed'], true) ? 'Offset completed' : 'Pending offset')))],
            ['label' => 'Final Summary', 'state' => $hasFinalSummary ? 'done' : 'pending', 'text' => $hasFinalSummary ? 'Updated after offset' : 'Awaiting final summary'],
            ['label' => 'Official Summary Review', 'state' => ($officialSummaryState['confirmed'] ?? false) ? 'done' : 'pending', 'text' => ($officialSummaryState['confirmed'] ?? false) ? 'Official RETSUM verified' : (($officialSummaryState['valid'] ?? false) ? 'Taxpayer confirmation required' : 'Official RETSUM not fetched')],
            ['label' => 'EVC OTP', 'state' => ($providerStatus === 'evc_failed' ? 'failed' : (($providerStatus === 'filed' || $evcOtpRequested) ? 'done' : 'pending')), 'text' => $providerStatus === 'evc_failed' ? 'EVC OTP failed' : ($evcOtpRequested ? 'OTP requested' : ($providerStatus === 'filed' ? 'OTP used' : 'EVC verification required'))],
            ['label' => 'File Return', 'state' => ($providerStatus === 'filed' ? 'done' : ($providerStatus === 'file_failed' ? 'failed' : 'pending')), 'text' => $providerStatus === 'file_failed' ? 'Filing failed' : ($providerStatus === 'filed' ? 'Return filed successfully' : 'Awaiting filing')],
            ['label' => 'ARN', 'state' => $hasArn ? 'done' : 'pending', 'text' => $hasArn ? 'ARN available' : 'Awaiting ARN'],
        ];

        return $steps;
    }

    private function buildGstr3bActionState(array $party, array $filing, array $snapshot = []): array
    {
        $partyGstin = strtoupper(trim((string) ($party['party_gstin'] ?? '')));
        $filingGstin = strtoupper(trim((string) ($filing['gstin'] ?? $partyGstin)));
        $period = trim((string) ($filing['filing_period'] ?? ''));
        $providerStatus = strtolower(trim((string) ($filing['provider_status'] ?? '')));

        $savedGstin = strtoupper(trim((string) ($snapshot['gstin'] ?? '')));
        $savedPeriod = trim((string) ($snapshot['ret_period'] ?? ''));
        $hasReference = trim((string) ($filing['provider_reference'] ?? '')) !== '';
        $saved = $savedGstin !== ''
            && $savedGstin === $partyGstin
            && $savedGstin === $filingGstin
            && $savedPeriod === $period
            && $hasReference
            && ! in_array($providerStatus, ['saving', 'save_failed', 'retsave_failed', 'retstatus_failed', 'autoliab_failed'], true);

        $offsetCalculation = is_array($snapshot['offset_calculation'] ?? null)
            ? $snapshot['offset_calculation']
            : [];
        $challanRequired = (float) ($offsetCalculation['challan_required_total'] ?? 0) > 0;

        $localChallan = is_array($snapshot['local_challan'] ?? null) ? $snapshot['local_challan'] : [];
        $challanGenerated = $challanRequired
            && strtoupper(trim((string) ($localChallan['gstin'] ?? ''))) === $partyGstin
            && trim((string) ($localChallan['period'] ?? '')) === $period
            && trim((string) ($localChallan['file'] ?? '')) !== '';

        $noOffsetRequired = (bool) ($snapshot['no_offset_required'] ?? false);
        $paymentComplete = $saved && (
            $noOffsetRequired
            || in_array($providerStatus, ['offset_completed', 'offset_not_required', 'otp_required', 'evc_failed', 'file_failed', 'evc_requested', 'filed'], true)
        );
        if ($challanRequired && ! $challanGenerated) {
            $paymentComplete = false;
        }

        $officialState = $this->resolveOfficialGstr3bSummaryState($snapshot, $party, $filingGstin, $period);
        $evcState = is_array($snapshot['gstr3b_evc'] ?? null) ? $snapshot['gstr3b_evc'] : [];
        $evcOtpRequested = trim((string) ($evcState['otp_requested_at'] ?? '')) !== ''
            && hash_equals((string) ($officialState['checksum'] ?? ''), (string) ($evcState['summary_checksum'] ?? ''));

        $canEvc = $saved && $paymentComplete && (bool) ($officialState['confirmed'] ?? false);
        $canFile = $canEvc && $evcOtpRequested;

        return [
            'saved' => $saved,
            'challan_required' => $challanRequired,
            'challan_generated' => $challanGenerated,
            'payment_complete' => $paymentComplete,
            'evc_otp_requested' => $evcOtpRequested,
            'can_evc' => $canEvc,
            'can_file' => $canFile,
        ];
    }

    public function saveGstr3bData(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $partyState;
        }

        $party = $partyState['party'];
        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($party);

        if (strtolower((string) ($filing['provider_status'] ?? '')) === 'saving') {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'A GSTR-3B save is already in progress. Wait for it to finish before submitting again.');
        }

        $filingModel = new GstFilingModel();
        $db = db_connect();
        $db->table('gst_filings')
            ->where('id', (int) ($filing['id'] ?? 0))
            ->where('user_id', (int) session()->get('user_id'))
            ->where('provider_status !=', 'saving')
            ->update([
                'provider_status' => 'saving',
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);
        if ($db->affectedRows() !== 1) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'A GSTR-3B save is already in progress. Wait for it to finish before submitting again.');
        }

        $service = new Gstr3bManagedService();
        $ctx = $this->buildManagedApiContext($party, $gstin, $returnPeriod, $partyState['auth']);
        $dataset = $this->getGstr3bDataset($party);
        $savedFiling = $filingModel->find((int) ($filing['id'] ?? 0));
        $providerSnapshot = json_decode((string) ($savedFiling['provider_response'] ?? ''), true);
        $providerSnapshot = is_array($providerSnapshot) ? $providerSnapshot : [];

        $payload = $service->buildSavePayloadFromDataset($dataset, $gstin, $returnPeriod, $providerSnapshot);
        $result = $service->prepareFiling($ctx, $payload);
        $providerData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $reference = $this->extractProviderReference($providerData);

        if (! ($result['ok'] ?? false)) {
            $message = (string) ($result['error'] ?? 'Unable to save GSTR-3B to GSTCafe.');
            log_message('error', 'GSTR-3B save failed: {reason}', ['reason' => $message]);
            $failureStatus = match (strtoupper((string) ($result['step'] ?? ''))) {
                'AUTOLIAB' => 'autoliab_failed',
                'RETSAVE' => 'retsave_failed',
                'RETSTATUS' => 'retstatus_failed',
                'RETSUM' => 'retsum_failed',
                default => 'save_failed',
            };
            $providerErrorCode = (string) ($result['error_code'] ?? '');
            $providerMessage = $providerErrorCode === 'RT-3BAS1011'
                ? 'The current GSTR-3B filing is already Frozen/Filed at WhiteBooks. No save was performed.'
                : $message;
            $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
                'provider_status' => $failureStatus,
                'provider_reference' => $reference,
                'provider_response' => (string) ($result['raw'] ?? '') !== ''
                    ? (string) $result['raw']
                    : json_encode($providerData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'provider_error_code' => $providerErrorCode,
                'provider_error_message' => $providerMessage,
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);
            session()->remove('gst_gstr3b_saved_snapshot_' . (int) $partyId);
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', $providerMessage);
        }

        $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
            'provider_status' => 'ready_for_payment',
            'provider_reference' => $reference,
            'provider_response' => json_encode($providerData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'provider_error_code' => '',
            'provider_error_message' => '',
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ]);

        session()->set('gst_gstr3b_saved_snapshot_' . (int) $partyId, [
            'saved_at' => date('d M Y, h:i A'),
            'gstin' => $gstin,
            'ret_period' => $returnPeriod,
            'summary' => $dataset['summary'] ?? [],
            'index_rows' => $dataset['index_rows'] ?? [],
            'provider_reference' => $reference,
            'autoliability' => $providerData['autoliability'] ?? [],
            'retsave_payload' => $providerData['retsave_payload'] ?? [],
            'first_retsum' => $providerData['first_retsum'] ?? [],
            'first_retsum_raw' => $providerData['first_retsum_raw'] ?? '',
            'initial_retsum' => $providerData['initial_retsum'] ?? [],
            'initial_retsum_raw' => $providerData['initial_retsum_raw'] ?? '',
            'offset_payload' => $providerData['offset_payload'] ?? [],
            'final_retsum' => $providerData['final_retsum'] ?? [],
            'provider_response' => (string) ($result['raw'] ?? ''),
        ]);

        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
            ->with('success', 'GSTR-3B saved successfully. Payment details are ready.');
    }

    public function generateChallanGstr3b(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'GST party authentication is required.');
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        $actionState = $this->buildGstr3bActionState($partyState['party'], $filing, $snapshot);
        if (! ($actionState['saved'] ?? false)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'Save GSTR-3B data successfully before generating a payment document.');
        }
        $firstRetsum = is_array($snapshot['first_retsum'] ?? null)
            ? $snapshot['first_retsum']
            : (is_array($snapshot['initial_retsum'] ?? null) ? $snapshot['initial_retsum'] : []);
        if ($firstRetsum === []) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'Payment details are not ready. Save GSTR-3B data first.');
        }

        $service = new Gstr3bManagedService();
        $ctx = $this->buildManagedApiContext($partyState['party'], $gstin, $returnPeriod, $partyState['auth']);
        $sources = [
            is_array($snapshot['autoliability'] ?? null) ? $snapshot['autoliability'] : [],
            is_array($snapshot['retsave_payload'] ?? null) ? $snapshot['retsave_payload'] : [],
        ];
        $preview = $service->previewOffsetAllocation($ctx, $firstRetsum, $sources[0], $sources[1]);
        if (! ($preview['ok'] ?? false)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'Payment information is temporarily unavailable.');
        }

        $calculation = is_array($preview['data']['offset_calculation'] ?? null)
            ? $preview['data']['offset_calculation']
            : [];
        $amount = max(0.0, (float) ($calculation['challan_required_total'] ?? 0));
        if ($amount <= 0) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))->with('error', 'There is no additional cash payment required.');
        }
        $previewActionState = $this->buildGstr3bActionState($partyState['party'], $filing, array_merge($snapshot, ['offset_calculation' => $calculation]));
        if (! ($previewActionState['challan_required'] ?? false) || ($previewActionState['payment_complete'] ?? false)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'A cash payment is not required or has already been completed.');
        }
        $rounding = $service->roundPaymentDocumentAmount(number_format($amount, 2, '.', ''));
        $roundedRupees = $rounding['rounded_rupees'];
        $components = (array) ($calculation['liability_tax_components'] ?? []);
        $rcmComponents = (array) ($calculation['liability_rcm_components'] ?? []);
        foreach (['igst', 'cgst', 'sgst', 'cess'] as $head) {
            $components[$head] = (float) ($components[$head] ?? 0) + (float) ($rcmComponents[$head] ?? 0);
        }
        $cashComponents = (array) ($calculation['challan_required_components'] ?? []);
        $liabilityTotal = (float) ($calculation['output_tax_liability'] ?? 0) + (float) ($calculation['rcm_liability'] ?? 0);
        $documentNo = '1TC-G3B-' . strtoupper(bin2hex(random_bytes(6)));
        $words = $this->amountInIndianWords($roundedRupees);
        $document = [
            'document_no' => $documentNo, 'generated_at' => date('d-m-Y H:i:s T'),
            'taxpayer_name' => (string) ($partyState['party']['party_name'] ?? $partyState['party']['contact_name'] ?? ''),
            'gstin' => $gstin, 'address' => (string) ($partyState['party']['address'] ?? 'Not available'),
            'period' => $returnPeriod, 'components' => $components, 'cash_components' => array_map(static fn ($v): float => array_sum(array_map('floatval', (array) $v)), $cashComponents),
            'total_liability' => $liabilityTotal, 'itc_utilized' => array_sum(array_map('floatval', (array) ($calculation['itc_utilization'] ?? []))),
            'cash_liability' => (float) ($calculation['cash_required_total'] ?? 0), 'cash_balance' => (float) ($calculation['cash_ledger_available_total'] ?? 0),
            'additional_exact' => $amount, 'rounding' => $rounding['adjustment_cents'] / 100, 'rounded_total' => $roundedRupees, 'amount_words' => $words,
        ];
        try {
            $pdfBytes = $service->renderLocalPaymentDocument($document);
            $dir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'gstr3b-challans' . DIRECTORY_SEPARATOR . (int) $partyId;
            if (! is_dir($dir) && ! mkdir($dir, 0700, true) && ! is_dir($dir)) { throw new \RuntimeException('Unable to create document directory'); }
            $fileName = bin2hex(random_bytes(16)) . '.pdf';
            if (file_put_contents($dir . DIRECTORY_SEPARATOR . $fileName, $pdfBytes, LOCK_EX) === false) { throw new \RuntimeException('Unable to save document'); }
            @chmod($dir . DIRECTORY_SEPARATOR . $fileName, 0600);
            $snapshot['local_challan'] = [
                'file' => $fileName, 'period' => $returnPeriod, 'document_no' => $documentNo,
                'user_id' => (int) session()->get('user_id'), 'party_id' => (int) $partyId, 'gstin' => $gstin,
            ];
            session()->set('gst_gstr3b_saved_snapshot_' . (int) $partyId, $snapshot);
        } catch (\Throwable $e) {
            log_message('error', 'Local GSTR-3B payment document generation failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))->with('error', 'Unable to generate the payment document. Please try again.');
        }
        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))->with('success', 'Payment challan PDF generated successfully.');
    }

    public function downloadGstr3bChallan(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) return $partyState;
        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        $metadata = is_array($snapshot['local_challan'] ?? null) ? $snapshot['local_challan'] : [];
        $name = (string) ($metadata['file'] ?? '');
        if (! (new Gstr3bManagedService())->localPaymentDocumentMatches(
            $metadata,
            (int) session()->get('user_id'),
            (int) $partyId,
            $gstin,
            $returnPeriod
        )) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))->with('error', 'Payment document is unavailable.');
        }
        if ($name === '' || basename($name) !== $name || ! preg_match('/^[a-f0-9]{32}\.pdf$/D', $name)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))->with('error', 'Payment document is unavailable.');
        }
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'gstr3b-challans' . DIRECTORY_SEPARATOR . (int) $partyId . DIRECTORY_SEPARATOR . $name;
        if (! is_file($path)) return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))->with('error', 'Payment document is unavailable.');
        return $this->response->download($path, null)->setFileName('GSTR3B-Payment-' . (string) ($snapshot['local_challan']['period'] ?? 'return') . '.pdf');
    }

    public function offsetGstr3b(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'GST party authentication is required.');
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        if (! $this->gstr3bOffsetAllowed($filing)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'A successful GSTR-3B RETSAVE is required before RETOFFSET.');
        }
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        $firstRetsum = is_array($snapshot['first_retsum'] ?? null)
            ? $snapshot['first_retsum']
            : (is_array($snapshot['initial_retsum'] ?? null) ? $snapshot['initial_retsum'] : []);
        if ($firstRetsum === []) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', 'Payment details are not ready. Save GSTR-3B data first.');
        }

        $service = new Gstr3bManagedService();
        $ctx = $this->buildManagedApiContext($partyState['party'], $gstin, $returnPeriod, $partyState['auth']);
        $preview = $service->previewOffsetAllocation(
            $ctx,
            $firstRetsum,
            is_array($snapshot['autoliability'] ?? null) ? $snapshot['autoliability'] : [],
            is_array($snapshot['retsave_payload'] ?? null) ? $snapshot['retsave_payload'] : []
        );
        if (! ($preview['ok'] ?? false)) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'Payment information is temporarily unavailable.');
        }

        $previewCalculation = is_array($preview['data']['offset_calculation'] ?? null)
            ? $preview['data']['offset_calculation']
            : [];
        if (($previewCalculation['challan_required_total'] ?? 0) > 0) {
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'The fresh cash ledger does not yet cover the calculated payment requirement. Complete challan payment and verify again.');
        }

        $result = $service->completeOffset(
            $ctx,
            $firstRetsum,
            is_array($snapshot['autoliability'] ?? null) ? $snapshot['autoliability'] : [],
            is_array($snapshot['retsave_payload'] ?? null) ? $snapshot['retsave_payload'] : [],
            is_array($preview['data']['charge_resolution'] ?? null) ? $preview['data']['charge_resolution'] : []
        );
        $providerData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $filingModel = new GstFilingModel();

        if (! ($result['ok'] ?? false)) {
            $message = (string) ($result['error'] ?? 'GSTR-3B payment offset failed.');
            log_message('error', 'GSTR-3B payment offset failed: {reason}', ['reason' => $message]);
            $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
                'provider_status' => 'offset_failed',
                'provider_error_code' => (string) ($result['error_code'] ?? ''),
                'provider_error_message' => 'Payment information is temporarily unavailable.',
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);

            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', 'Unable to continue with payment. Please try again.');
        }

        $noOffsetRequired = (bool) ($result['no_offset_required'] ?? false);
        $snapshot = array_merge(is_array($snapshot) ? $snapshot : [], [
            'no_offset_required' => $noOffsetRequired,
            'offset_payload' => $providerData['offset_payload'] ?? [],
            'offset_calculation' => $providerData['offset_calculation'] ?? [],
            'offset' => $providerData['offset'] ?? [],
            'final_retsum' => $providerData['final_retsum'] ?? [],
            'final_retsum_raw' => $providerData['final_retsum_raw'] ?? '',
        ]);
        session()->set('gst_gstr3b_saved_snapshot_' . (int) $partyId, $snapshot);
        $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
            'provider_status' => $noOffsetRequired ? 'offset_not_required' : 'offset_completed',
            'provider_response' => json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'provider_error_code' => '',
            'provider_error_message' => '',
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
            ->with('success', $noOffsetRequired
                ? 'No tax, interest, or late fee is payable. RETOFFSET was not submitted; the final RETSUM is ready for filing.'
                : 'RETOFFSET completed after fresh cash ledger verification. EVC was not requested.');
    }

    public function fileGstr3b(string $partyId)
    {
        $partyState = $this->resolveAuthenticatedParty($partyId);
        if ($partyState instanceof RedirectResponse) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'GST party authentication is required.',
            ]);
        }

        [$filing, $gstin, $returnPeriod] = $this->resolveGstr3bFiling($partyState['party']);
        $snapshot = $this->loadGstr3bPaymentSnapshot($partyId, $filing);
        if (! $this->gstr3bPaymentSummaryIsReady($filing, $snapshot)) {
            $message = 'Complete the payment step before filing GSTR-3B.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'PAYMENT_NOT_READY']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment'))
                ->with('error', $message);
        }
        $officialState = $this->resolveOfficialGstr3bSummaryState($snapshot, $partyState['party'], $gstin, $returnPeriod);
        if (! ($officialState['confirmed'] ?? false)) {
            $message = 'Review and confirm the current official GSTR-3B summary before filing.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'OFFICIAL_SUMMARY_NOT_CONFIRMED']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', $message);
        }

        $evcState = is_array($snapshot['gstr3b_evc'] ?? null) ? $snapshot['gstr3b_evc'] : [];
        if (
            trim((string) ($evcState['otp_requested_at'] ?? '')) === ''
            || ! hash_equals($officialState['checksum'], (string) ($evcState['summary_checksum'] ?? ''))
        ) {
            $message = 'Request EVC OTP for the currently confirmed summary before filing.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'EVC_OTP_NOT_REQUESTED']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'))
                ->with('error', $message);
        }

        $json = $this->request->getJSON(true);
        $otp = trim((string) (((is_array($json) ? ($json['evc_otp'] ?? '') : '') ?: $this->request->getPost('evc_otp'))));
        if (! preg_match('/^[0-9]{6}$/', $otp)) {
            $message = 'Enter a valid 6-digit EVC OTP for final GSTR-3B filing.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'EVC_OTP_REQUIRED']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'))
                ->with('error', $message);
        }

        $finalRetsum = is_array($officialState['record']['response'] ?? null)
            ? $officialState['record']['response']
            : [];
        if ($finalRetsum === []) {
            $message = 'The confirmed official RETSUM response is unavailable. Refresh and verify it again.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'OFFICIAL_RETSUM_UNAVAILABLE']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/payment/summary'))
                ->with('error', $message);
        }

        if (trim((string) ($filing['filed_arn'] ?? '')) !== '' || strtolower((string) ($filing['provider_status'] ?? '')) === 'filed') {
            $message = 'This GSTR-3B filing already has a filed status. Duplicate filing was prevented.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'DUPLICATE_FILING']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', $message);
        }

        $db = db_connect();
        $db->table('gst_filings')
            ->where('id', (int) ($filing['id'] ?? 0))
            ->where('user_id', (int) session()->get('user_id'))
            ->whereIn('provider_status', ['otp_required', 'file_failed'])
            ->update([
                'provider_status' => 'filing_in_progress',
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);
        if ($db->affectedRows() !== 1) {
            $message = 'A GSTR-3B filing request is already in progress or the EVC request is no longer current. Refresh the filing status before retrying.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $message, 'error_code' => 'FILING_STATE_CONFLICT']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b/evc'))
                ->with('error', $message);
        }

        $service = new Gstr3bManagedService();
        $ctx = $this->buildManagedApiContext($partyState['party'], $gstin, $returnPeriod, $partyState['auth']);
        $ctx['pan'] = $this->derivePanFromGstin($gstin);
        $result = $service->fileReturn(
            $ctx,
            $finalRetsum,
            $otp
        );
        $data = is_array($result['data'] ?? null) ? $result['data'] : [];
        $arn = $this->extractProviderArn($data);
        $filingModel = new GstFilingModel();

        if (! ($result['ok'] ?? false) || $arn === '') {
            $message = (string) ($result['error'] ?? 'GSTR-3B filing failed or ARN was not returned by the provider.');
            log_message('error', 'GSTR-3B filing failed: {reason}', ['reason' => $message]);
            $alreadyFiled = str_contains(strtolower($message), 'already filed')
                || str_contains(strtolower($message), 'already been filed');
            $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
                'provider_status' => $alreadyFiled ? 'filing_status_check_required' : 'file_failed',
                'provider_error_code' => (string) ($result['error_code'] ?? 'ARN_MISSING'),
                'provider_error_message' => 'Unable to complete filing. Please try again.',
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);

            $failureMessage = $alreadyFiled
                ? 'WhiteBooks reports that this return may already be filed. No success was recorded because no confirmed filing ARN was returned. Verify the filing status with the GST portal before retrying.'
                : $message;
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(502)->setJSON([
                    'ok' => false,
                    'message' => $failureMessage,
                    'arn' => '',
                    'error_code' => (string) ($result['error_code'] ?? 'FILE_FAILED'),
                ]);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', $failureMessage);
        }

        $snapshot['file_response'] = $data;
        $snapshot['filed_at'] = date('Y-m-d H:i:s');
        $snapshot['filed_arn'] = $arn;
        $fileStateSaved = $this->persistGstr3bPaymentSnapshot((int) $partyId, (int) ($filing['id'] ?? 0), $snapshot, [
            'provider_status' => 'filed',
            'filed_status' => 'filed',
            'filed_arn' => $arn,
            'filed_at' => date('Y-m-d H:i:s'),
            'provider_error_code' => '',
            'provider_error_message' => '',
        ]);
        if (! $fileStateSaved) {
            log_message('critical', 'WhiteBooks accepted GSTR-3B filing for party {partyId}, but local filing state could not be persisted.', [
                'partyId' => (int) $partyId,
            ]);

            $message = 'WhiteBooks accepted the GSTR-3B filing and returned ARN ' . $arn . ', but the local filing state could not be saved. Do not retry filing; verify the ARN on the GST portal.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON(['ok' => false, 'message' => $message, 'arn' => $arn, 'error_code' => 'FILING_STATE_SAVE_FAILED']);
            }
            return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
                ->with('error', $message);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(200)->setJSON([
                'ok' => true,
                'message' => 'GSTR-3B filed successfully.',
                'arn' => $arn,
                'status' => 'filed',
            ]);
        }

        return redirect()->to(site_url('tax/gst-return/' . $partyId . '/gstr3b'))
            ->with('success', 'GSTR-3B filed successfully. ARN: ' . $arn);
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
        $savedFiling = $filingModel->find((int) ($filing['id'] ?? 0));
        $providerSnapshot = json_decode((string) ($savedFiling['provider_response'] ?? ''), true);
        $providerSnapshot = is_array($providerSnapshot) ? $providerSnapshot : [];
        $providerPayload = $service->buildSavePayloadFromDataset($dataset, $gstin, $returnPeriod, $providerSnapshot);
        $result = $service->prepareFiling(
            $this->buildManagedApiContext($partyState['party'], $gstin, $returnPeriod, $partyState['auth']),
            $providerPayload
        );
        $providerData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $reference = $this->extractProviderReference($providerData);

        if (! ($result['ok'] ?? false)) {
            $message = trim((string) ($result['error'] ?? 'Unable to save GSTR-3B to GSTCafe.'));
            log_message('error', 'GSTR-3B table save failed: {reason}', ['reason' => $message]);
            $failureStatus = match (strtoupper((string) ($result['step'] ?? ''))) {
                'AUTOLIAB' => 'autoliab_failed',
                'RETSAVE' => 'retsave_failed',
                'RETSTATUS' => 'retstatus_failed',
                'RETSUM' => 'retsum_failed',
                default => 'save_failed',
            };
            $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
                'provider_status' => $failureStatus,
                'provider_reference' => $reference,
                'provider_response' => (string) ($result['raw'] ?? '') !== ''
                    ? (string) $result['raw']
                    : json_encode($providerData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'provider_error_code' => (string) ($result['error_code'] ?? ''),
                'provider_error_message' => 'Filing information is temporarily unavailable.',
                'provider_synced_at' => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setStatusCode(502)->setJSON([
                'success' => false,
                'message' => 'Data is saved, but filing information is temporarily unavailable. Please try again.',
                'count' => count($sanitizedRows),
            ]);
        }

        $filingModel->updateProviderState((int) ($filing['id'] ?? 0), [
            'provider_status' => 'ready_for_payment',
            'provider_response' => json_encode($providerData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'provider_error_code' => '',
            'provider_error_message' => '',
            'provider_synced_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data saved successfully',
            'count' => count($sanitizedRows),
        ]);
    }

    /* ── Save table data (AJAX) ────────────────────────── */
    public function saveTable(string $table, string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        if (! in_array($table, self::ALLOWED_TABLES, true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid table name.']);
        }

        $filingId = $this->activeFilingIdForType($returnType);
        if ($filingId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active filing session. Please open ' . $returnType . ' first.']);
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
    public function deleteRow(string $table, string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        if (! in_array($table, self::ALLOWED_TABLES, true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid table.']);
        }

        $filingId = $this->activeFilingIdForType($returnType);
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
    public function saveMeta(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        $meta = $this->request->getJSON(true);
        if (! is_array($meta)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid data.']);
        }

        if ($returnType === 'GSTR1A') {
            $gstin = strtoupper(trim((string) ($meta['gstin'] ?? '')));
            $filingPeriod = trim((string) ($meta['fp'] ?? ''));
            if ($gstin === '' || $filingPeriod === '') {
                return $this->response->setJSON(['success' => false, 'message' => 'GSTIN and filing period are required for GSTR-1A.']);
            }
            if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $gstin)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid GSTIN format.']);
            }
            if (! preg_match('/^[0-9]{6}$/', $filingPeriod)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Filing period must be MMYYYY (6 digits).']);
            }
        }

        $filingId = $this->activeFilingIdForType($returnType);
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
            $resolvedId = (int) ($resolvedFiling['id'] ?? $filingId);
            session()->set('gst_active_filing_id_' . $returnType, $resolvedId);
            if ($returnType === 'GSTR1') {
                session()->set('gst_active_filing_id', $resolvedId);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $result['message'] ?? 'Meta saved.',
            'reused' => (bool) ($result['reused'] ?? false),
        ]);
    }

    /* ── Generate GST-portal JSON ──────────────────────── */
    public function generateJson(string $returnType = 'GSTR1')
    {
        $payload = $this->buildGstr1JsonPayload($returnType);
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

    public function previewJson(string $returnType = 'GSTR1')
    {
        $payload = $this->buildGstr1JsonPayload($returnType);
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

    public function previewSummaryFragment(string $returnType = 'GSTR1')
    {

        //   log_message('info', 'gst/provider/preview-summary api respoce  ' );



        $data = $this->buildPreviewSummaryViewData($returnType);

        // log_message('info', 'gst/provider/preview-summary api respoce strat  ' . json_encode($data));

        if (isset($data['response'])) {
            return $data['response'];
        }

        // log_message('info', 'gst/provider/preview-summary api respoce end ' . json_encode($data));

        return view('taxation/gst/gstr1_preview_summary', $data);
    }

    public function saveToProvider(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Unsupported GST return type.',
                'error_code' => 'INVALID_RETURN_TYPE',
            ]);
        }

        $filingId = $this->activeFilingIdForType($returnType);
        $userId   = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'message' => 'Active GSTR-1 filing session could not be resolved.',
                ]);
        }

        /*
        * ==========================================
        * 1. BUILD GSTR-1 JSON
        * ==========================================
        */
        $payload = $this->buildGstr1JsonPayload($returnType);

        if (isset($payload['response'])) {
            return $payload['response'];
        }

        $filing = $payload['filing'] ?? [];
        $json   = $payload['json'] ?? [];
        // =========================================================
        // SAVE EXACT GSTR-1 PAYLOAD SNAPSHOT
        // This is the exact JSON that will be sent to RETSAVE.
        // Do NOT regenerate it during final EVC filing.
        // =========================================================

        $gstinSnapshot = preg_replace(
            '/[^A-Za-z0-9]/',
            '',
            strtoupper((string) ($filing['gstin'] ?? ''))
        );

        $periodSnapshot = preg_replace(
            '/[^A-Za-z0-9]/',
            '',
            (string) ($filing['filing_period'] ?? '')
        );

        $snapshotDir = WRITEPATH . 'uploads/' . strtolower($returnType) . '/';

        if (!is_dir($snapshotDir)) {
            mkdir($snapshotDir, 0777, true);
        }

        $snapshotFilename =
            $returnType . '_' .
            $gstinSnapshot .
            '_' .
            $periodSnapshot .
            '_filing_' .
            $filingId .
            '.json';

        $snapshotPath = $snapshotDir . $snapshotFilename;

        $snapshotBody = json_encode(
            $json,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        if ($snapshotBody === false || $snapshotBody === '') {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'message' => 'Unable to create GSTR-1 payload snapshot.',
                ]);
        }

        if (file_put_contents($snapshotPath, $snapshotBody) === false) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success' => false,
                    'message' => 'Unable to save GSTR-1 payload snapshot.',
                ]);
        }

        // Store the exact snapshot path
        $filingModel = new GstFilingModel();

        $filingModel->update(
            $filingId,
            [
                'json_path' => $snapshotPath,
            ]
        );

        log_message(
            'info',
            '[GSTR1 SNAPSHOT] Saved exact RETSAVE payload: ' .
            json_encode([
                'filing_id' => $filingId,
                'path' => $snapshotPath,
                'sha256' => hash('sha256', $snapshotBody),
                'bytes' => strlen($snapshotBody),
            ])
        );
        if (!is_array($filing) || !$filing) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'GSTR-1 filing could not be found.',
                ]);
        }

        if (!is_array($json) || !$json) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'message' => 'GSTR-1 JSON payload could not be generated.',
                ]);
        }

        /*
        * ==========================================
        * 2. GET PARTY
        * ==========================================
        */
        $partyId = (int) ($filing['party_id'] ?? 0);

        $partyModel = new GstPartyModel();

        $party = $partyModel->getPartyForUser(
            $partyId,
            $userId
        );

        if (!$party) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'GST party not found.',
                ]);
        }

        $resolvedContext = (new GstRequestContextResolver())->resolve($party, $filing, $userId);
        if (! ($resolvedContext['ok'] ?? false)) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => (string) ($resolvedContext['error'] ?? 'GST authentication is missing or expired.'),
                    'error_code' => (string) ($resolvedContext['error_code'] ?? 'GST_AUTH_REQUIRED'),
                ]);
        }
        $ctx = $resolvedContext['context'];
        $ctx['return_type'] = $returnType;

        /*
        * ==========================================
        * 7. SAVE TO WHITEBOOKS
        *
        * PUT /gstr1/retsave
        * ==========================================
        */


        $service = new Gstr1ManagedFilingService();

        $result = $service->saveReturn(
            $ctx,
            $json,
            $returnType
        );

        /*
        * ==========================================
        * 8. LOG RESPONSE
        * ==========================================
        */
        log_message(
            'info',
            'WHITEBOOKS ' . $returnType . ' RETSAVE RESPONSE: ' .
            json_encode(
                $result,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            )
        );

        /*
        * ==========================================
        * 9. SAVE PROVIDER RESPONSE
        * ==========================================
        */
        if (($result['ok'] ?? false) === true) {

            $providerReference =
                $this->extractProviderReference(
                    $result['data'] ?? []
                );

            $filingModel = new GstFilingModel();

            $updateData = [
                'provider_status' =>
                    'saved',

                'provider_response' =>
                    (string) (
                        $result['raw']
                        ?? json_encode(
                            $result['data'] ?? []
                        )
                    ),

                'provider_error_code' => '',

                'provider_error_message' => '',

                'provider_synced_at' =>
                    date('Y-m-d H:i:s'),
            ];

            if ($providerReference !== '') {
                $updateData['provider_reference'] =
                    $providerReference;
            }

            $filingModel->updateProviderState(
                $filingId,
                $updateData
            );

            /*
            * Save reference in session too.
            * Step 2 RETSTATUS will use this.
            */
            if ($providerReference !== '') {

                session()->set('gst_' . strtolower($returnType) . '_provider_reference_' . $filingId, $providerReference);
            }

            return $this->response
                ->setStatusCode(200)
                ->setJSON([
                    'success' => true,
                    'ok' => true,
                    'status' => 200,
                    'status_code' => 200,
                    'message' =>
                        $returnType . ' data uploaded successfully to WhiteBooks.',
                    'reference_id' =>
                        $providerReference,
                    'data' =>
                        $result['data'] ?? [],
                ]);
        }

        /*
        * ==========================================
        * 10. WHITEBOOKS ERROR
        * ==========================================
        */
        $statusCode = (int) (
            $result['status']
            ?? $result['status_code']
            ?? 500
        );

        if ($statusCode < 400) {
            $statusCode = 500;
        }

        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'success' => false,
                'ok' => false,
                'status' => $statusCode,
                'status_code' => $statusCode,
                'message' =>
                    $result['error']
                    ?? 'WhiteBooks GSTR-1 upload failed.',
                'error' =>
                    $result['error']
                    ?? 'WhiteBooks GSTR-1 upload failed.',
                'error_code' =>
                    $result['error_code']
                    ?? '',
                'data' =>
                    $result['data']
                    ?? [],
            ]);
    }

    public function proceedToProviderFile(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        $requestStartedAt = date('c');
        $filingId = $this->activeFilingIdForType($returnType);
        $userId   = (int) session()->get('user_id');

        log_message('info', '[GSTR1 ENDPOINT DEBUG] START request_start=' . $requestStartedAt . ' filing_id=' . $filingId . ' endpoint=/provider/proceed-to-file action=proceedToProviderFile step=REQUEST');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'message' => 'Active GSTR-1 filing session could not be resolved.',
                ]);
        }

        /*
        * ==========================================
        * 1. CONFIG
        * ==========================================
        */
        $config = config('GstApi');

        /*
        * ==========================================
        * 2. GET FILING
        * ==========================================
        */
        $filingModel = new GstFilingModel();

        $filing = $filingModel->getFilingForUser(
            $filingId,
            $userId
        );

        if (!$filing) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'GSTR-1 filing record not found.',
                ]);
        }

        /*
        * ==========================================
        * 3. GET PARTY
        * ==========================================
        */
        $partyModel = new GstPartyModel();

        $partyId = (int) ($filing['party_id'] ?? 0);

        $party = $partyModel->getPartyForUser(
            $partyId,
            $userId
        );

        if (!$party) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'GST party not found.',
                ]);
        }

        /*
        * ==========================================
        * 4. GSTIN
        * ==========================================
        */
        $gstin = strtoupper(
            trim(
                (string) (
                    $filing['gstin']
                    ?? $party['party_gstin']
                    ?? ''
                )
            )
        );

        /*
        * ==========================================
        * 5. RETURN PERIOD
        * ==========================================
        */
        $returnPeriod = trim(
            (string) (
                $filing['filing_period']
                ?? $party['return_period']
                ?? ''
            )
        );

        $resolvedContext = (new GstRequestContextResolver())->resolve($party, $filing, $userId);
        if (! ($resolvedContext['ok'] ?? false)) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => (string) ($resolvedContext['error'] ?? 'GST authentication is missing or expired.'),
                    'error_code' => (string) ($resolvedContext['error_code'] ?? 'GST_AUTH_REQUIRED'),
                ]);
        }
        $ctx = $resolvedContext['context'];
        $gstin = $ctx['gstin'];
        $returnPeriod = $ctx['ret_period'];
        $gstUsername = $ctx['gst_username'];
        $stateCode = $ctx['state_cd'];
        $email = $ctx['email'];
        $ipAddress = $ctx['ip_address'];
        $txn = $ctx['txn'];

        /*
        * ==========================================
        * 12. VALIDATION
        * ==========================================
        */
        $missing = [];

        if ($gstin === '') {
            $missing['gstin'] = true;
        }

        if ($returnPeriod === '') {
            $missing['return_period'] = false;
        }

        if ($gstUsername === '') {
            $missing['gst_username'] = true;
        }

        if ($stateCode === '') {
            $missing['state_code'] = true;
        }

        if ($ipAddress === '') {
            $missing['ip_address'] = true;
        }

        if ($txn === '') {
            $missing['txn'] = true;
        }

        if ($email === '') {
            $missing['email'] = false;
        }

        if (!empty($missing)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'message' => 'Required WhiteBooks fields are missing.',
                    'missing' => $missing,
                    'debug' => [
                        'gstin' => $gstin !== '',
                        'return_period' => $returnPeriod !== '',
                        'gst_username' => $gstUsername !== '',
                        'state_code' => $stateCode !== '',
                        'ip_address' => $ipAddress !== '',
                        'txn' => $txn !== '',
                        'email' => $email !== '',
                    ],
                ]);
        }

        /*
        * ==========================================
        * 13. WHITEBOOKS CONTEXT
        * ==========================================
        *
        * New API:
        * NO auth_token
        * NO sek
        */
        $ctx['return_type'] = $returnType;

        /*
        * ==========================================
        * 14. PROCEED TO FILE
        * ==========================================
        */
        $orchestrator = new ManagedDocument();

        $result = $orchestrator->generateAndFetchSummary(
            $filingId,
            $userId
        );

        /*
        * ==========================================
        * 15. RET00003 = ALREADY READY TO FILE
        * ==========================================
        */
        if (
            strtoupper(
                (string) ($result['error_code'] ?? '')
            ) === 'RET00003'
        ) {
            return $this->response
                ->setStatusCode(200)
                ->setJSON([
                    'success' => true,
                    'ok' => true,
                    'status' => 200,
                    'status_code' => 200,
                    'message' => 'Return Form is already ready to be filed.',
                    'ready_to_file' => true,
                    'already_ready' => true,
                    'data' => $result['data'] ?? [],
                ]);
        }

        /*
        * ==========================================
        * 16. NORMAL RESPONSE
        * ==========================================
        */
        $status = (int) (
            $result['status']
            ?? $result['status_code']
            ?? 500
        );

        log_message('info', '[GSTR1 ENDPOINT DEBUG] FINISH request_finish=' . date('c') . ' filing_id=' . $filingId . ' endpoint=/provider/proceed-to-file action=proceedToProviderFile step=RESPONSE status=' . $status . ' success=' . (($result['success'] ?? false) ? '1' : '0'));

        return $this->response
            ->setStatusCode($status)
            ->setJSON($result);
    }

    public function requestProviderEvcOtp(string $returnType = 'GSTR1')
    {
        $filingId = $this->activeFilingIdForType(strtoupper(trim($returnType)));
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

    public function fileProviderReturn(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        $requestStartedAt = date('c');
        $filingId = $this->activeFilingIdForType($returnType);
        $userId = (int) session()->get('user_id');

        log_message('info', '[GSTR1 ENDPOINT DEBUG] START request_start=' . $requestStartedAt . ' filing_id=' . $filingId . ' endpoint=/provider/file-gstr1 action=fileProviderReturn step=REQUEST');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $body = $this->request->getJSON(true) ?? [];
        $evcOtp = trim((string) ($body['evc_otp'] ?? ''));

        $orchestrator = new ManagedDocument();
        $result = $orchestrator->submitOtpAndFile($filingId, $userId, $evcOtp);

            log_message('error', '[submitOtpAndFile error] gst/provider/file-gstr1 api respoce  ' . json_encode($result));


        $statusCode = $result['status'] ?? 400;
        log_message('info', '[GSTR1 ENDPOINT DEBUG] FINISH request_finish=' . date('c') . ' filing_id=' . $filingId . ' endpoint=/provider/file-gstr1 action=fileProviderReturn step=RESPONSE status=' . $statusCode . ' success=' . (($result['success'] ?? false) ? '1' : '0'));
        return $this->response->setStatusCode($statusCode)->setJSON($result);
    }

    public function checkFinalFilingStatus(string $returnType = 'GSTR1')
    {
        $filingId = $this->activeFilingIdForType(strtoupper(trim($returnType)));
        $userId = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Active GSTR-1 filing session could not be resolved.',
            ]);
        }

        $result = (new ManagedDocument())->checkFinalFilingStatus($filingId, $userId);
        return $this->response
            ->setStatusCode((int) ($result['status'] ?? 200))
            ->setJSON($result);
    }

    public function fetchPortalSummary(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        $filingId = $this->activeFilingIdForType($returnType);
        $userId   = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'message' => 'Active GSTR-1 filing session could not be resolved.',
                ]);
        }

        $filingModel = new GstFilingModel();

        $filing = $filingModel->getFilingForUser(
            $filingId,
            $userId
        );

        if (!$filing) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'Filing not found.',
                ]);
        }

        $partyModel = new GstPartyModel();

        $party = $partyModel->getPartyForUser(
            (int) $filing['party_id'],
            $userId
        );

        if (!$party) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'Party not found.',
                ]);
        }

        $config = config('GstApi');

        /*
        * =====================================================
        * GSTIN
        * =====================================================
        */
        $gstin = strtoupper(trim((string) (
            $filing['gstin']
            ?? $party['party_gstin']
            ?? ''
        )));

        /*
        * =====================================================
        * GST USERNAME
        * =====================================================
        */
        $gstUsername = trim((string) (
            $party['username']
            ?? $party['gst_username']
            ?? ''
        ));

        /*
        * =====================================================
        * STATE CODE
        * =====================================================
        */
        $stateCode = trim((string) (
            $party['state_code']
            ?? $party['state_cd']
            ?? ''
        ));

        $resolvedContext = (new GstRequestContextResolver())->resolve($party, $filing, $userId);
        if (! ($resolvedContext['ok'] ?? false)) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => (string) ($resolvedContext['error'] ?? 'GST authentication is missing or expired.'),
                    'error_code' => (string) ($resolvedContext['error_code'] ?? 'GST_AUTH_REQUIRED'),
                ]);
        }
        $ctx = $resolvedContext['context'];
        $ctx['return_type'] = $returnType;
        $gstin = $ctx['gstin'];
        $gstUsername = $ctx['gst_username'];
        $stateCode = $ctx['state_cd'];
        $txn = $ctx['txn'];
        $ipAddress = $ctx['ip_address'];
        $email = $ctx['email'];
        $returnPeriod = $ctx['ret_period'];

        /*
        * =====================================================
        * VALIDATION
        * =====================================================
        */
        $missing = [];

        if ($gstin === '') {
            $missing[] = 'gstin';
        }

        if ($returnPeriod === '') {
            $missing[] = 'ret_period';
        }

        if ($email === '') {
            $missing[] = 'email';
        }

        if ($gstUsername === '') {
            $missing[] = 'gst_username';
        }

        if ($stateCode === '') {
            $missing[] = 'state_cd';
        }

        if ($ipAddress === '') {
            $missing[] = 'ip_address';
        }

        if ($txn === '') {
            $missing[] = 'txn';
        }

        if (!empty($missing)) {

            log_message(
                'error',
                'GSTR1 RETSUM MISSING CONTEXT: ' .
                json_encode([
                    'missing' => $missing,
                    'gstin_present' => $gstin !== '',
                    'ret_period_present' => $returnPeriod !== '',
                    'email_present' => $email !== '',
                    'gst_username_present' => $gstUsername !== '',
                    'state_cd_present' => $stateCode !== '',
                    'ip_address_present' => $ipAddress !== '',
                    'txn_present' => $txn !== '',
                ], JSON_UNESCAPED_SLASHES)
            );

            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'message' =>
                        'Required WhiteBooks GSTR-1 authentication fields are missing: '
                        . implode(', ', $missing),
                    'missing' => $missing,
                ]);
        }

        /*
        * =====================================================
        * CALL WHITEBOOKS RETSUM
        * =====================================================
        */
        $summaryService = new \App\Services\GSTSummaryService();

        $result = $summaryService->fetchSummary(
            $ctx,
            $filingId
        );

        return $this->response
            ->setStatusCode(
                (int) ($result['status'] ?? $result['status_code'] ?? 500)
            )
            ->setJSON($result);
    }

    private function activeFilingIdForType(string $returnType): int
    {
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return 0;
        }

        $filingId = (int) session()->get('gst_active_filing_id_' . $returnType);
        if ($filingId <= 0 && $returnType === 'GSTR1') {
            $filingId = (int) session()->get('gst_active_filing_id');
        }
        if ($filingId <= 0) {
            return 0;
        }

        $filing = (new GstFilingModel())->getFilingForUser($filingId, (int) session()->get('user_id'));
        if (! is_array($filing) || strtoupper((string) ($filing['return_type'] ?? '')) !== $returnType) {
            return 0;
        }

        return $filingId;
    }

    private function buildGstr1JsonPayload(string $returnType = 'GSTR1'): array
    {
        $returnType = strtoupper(trim($returnType));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return ['response' => $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'error' => 'Unsupported GST return type.',
            ])];
        }

        $filingId = $this->activeFilingIdForType($returnType);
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

        $filename = $returnType . '_' . preg_replace('/[^A-Za-z0-9]/', '', $gstin) . '_' . preg_replace('/[^A-Za-z0-9]/', '', $fp) . '.json';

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

    private function buildPreviewSummaryViewData(string $returnType = 'GSTR1'): array
    {
        $payload = $this->buildGstr1JsonPayload($returnType);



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

    private function buildManagedApiContext(array $party, string $gstin, string $filingPeriod, ?array $auth = null): array
    {
        $resolved = (new GstRequestContextResolver())->resolve(
            $party,
            ['filing_period' => $filingPeriod, 'gstin' => $gstin],
            (int) session()->get('user_id')
        );
        if ($resolved['ok'] ?? false) {
            return $resolved['context'];
        }

        return [
            'party_id' => (int) ($party['id'] ?? 0),
            'user_id' => (int) ($party['user_id'] ?? 0),
            'gstin' => $gstin,
            'ret_period' => $filingPeriod,
            'auth_valid' => false,
            'context_error' => (string) ($resolved['error'] ?? 'GST request context is unavailable.'),
            'context_error_code' => (string) ($resolved['error_code'] ?? 'GST_CONTEXT_INVALID'),
            'whitebooks_new_api' => true,
        ];
    }

    private function extractProviderReference(array $payload): string
    {
        return $this->findFirstStringByKeys($payload, [
            'reference',
            'reference_id',
            'referenceId',
            'referenceid',
            'ref_id',
            'refid',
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
    public function clearAll(string $returnType = 'GSTR1')
    {
        $filingId = $this->activeFilingIdForType(strtoupper(trim($returnType)));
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

        $model = new HsnSacCodeModel();
        $exact = $model->findExactCode($q);

        if ($exact) {
            $exact['uqc'] = $exact['type'] === 'Services' ? 'OTH' : 'KGS';

            return $this->response->setJSON([
                'ok'      => true,
                'exact'   => $exact,
                'results' => [$exact],
            ]);
        }

        $db = db_connect();
        $databaseName = (string) ($db->getDatabase() ?: 'unknown');
        $exact = $model->findExactCode($q);

        log_message('debug', '[HSN lookup] input=' . $q . ' database=' . $databaseName . ' matches=' . ($exact ? 1 : 0));

        $results = $exact ? [$exact] : [];

        return $this->response->setJSON([
            'ok'      => true,
            'exact'   => null,
            'results' => $results,
            'message' => 'HSN code not found in the HSN master table.',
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
        $status = (new GstPartyAuthModel())->buildAuthStatus($party);
        $resolved = (new GstRequestContextResolver())->resolve(
            $party,
            [],
            (int) session()->get('user_id')
        );
        $authValid = (bool) ($status['is_authenticated'] ?? false) && (bool) ($resolved['ok'] ?? false);
        $isExpired = (bool) ($status['is_expired'] ?? false) || ($resolved['error_code'] ?? '') === 'GST_AUTH_EXPIRED';
        $formattedReturnPeriod = (string) ($status['return_period_label'] ?? '');

        if ($resolved['ok'] ?? false) {
            $status['txn'] = $resolved['context']['txn'];
            $status['ip_address'] = $resolved['context']['ip_address'];
        }

        $status['is_authenticated'] = $authValid;
        $status['is_expired'] = $isExpired;
        $status['message'] = $authValid
            ? 'GST authentication is active.'
            : (string) ($resolved['error'] ?? $this->buildAuthFailureMessage($isExpired, $formattedReturnPeriod));

        return $status;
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

        $auth = $this->getPartyAuthStatus($party);
        $service = new Gstr2bManagedService();
        $result = $service->fetchReturn($this->buildManagedApiContext($party, $gstin, $returnPeriod, $auth));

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
        $auth = $this->getPartyAuthStatus($party);

        $service = new Gstr3bManagedService();
        $storedDataset = $this->buildStoredGstr3bDataset($service, $filing, $gstin, $returnPeriod);
        $hasLocalTables = $this->hasPersistedGstr3bTables((int) ($filing['id'] ?? 0));

        if ($storedDataset === null && $hasLocalTables) {
            $storedDataset = $service->buildDatasetFromPayload([], $returnPeriod, $gstin, [
                'retsum_ok' => false,
                'autoliab_ok' => false,
            ]);
        }

        if ($storedDataset !== null) {
            if (! ($storedDataset['has_data'] ?? false) && $hasLocalTables) {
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
                $ledger = $service->fetchLedgerBalances($this->buildManagedApiContext($party, $gstin, $returnPeriod, $auth));
                if ($ledger['ok'] ?? false) {
                    $storedDataset = $service->withLedgerBalances($storedDataset, is_array($ledger['data'] ?? null) ? $ledger['data'] : []);
                    $this->persistGstr3bLedgerSnapshot((int) ($filing['id'] ?? 0), $filing, is_array($ledger['data'] ?? null) ? $ledger['data'] : []);
                }
            }

            if (! $hasLocalTables) {
                $this->persistGstr3bDataset((int) ($filing['id'] ?? 0), $storedDataset);
            }
            $storedDataset = $service->refreshDatasetFromTables($this->applyGstr3bStoredTables($storedDataset, (int) ($filing['id'] ?? 0)));
            if (($storedDataset['has_data'] ?? false) || $hasLocalTables) {
                return $storedDataset;
            }
        }

        $result = $service->fetchReturn($this->buildManagedApiContext($party, $gstin, $returnPeriod, $auth));
        if (! ($result['ok'] ?? false) || ! is_array($result['dataset'] ?? null)) {
            $empty = $service->emptyDashboardDataset($returnPeriod, $gstin);
            $empty['alerts'][] = [
                'icon' => 'bi-exclamation-triangle',
                'tone' => 'warning',
                'title' => 'GSTR-3B data unavailable',
                'text' => (string) ($result['error'] ?? 'No local GSTR-3B tables exist and the provider did not return dashboard data.'),
            ];
            return $empty;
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
        $filing = $filingModel->getOrCreateDraft($userId, $partyId, 'GSTR3B', $gstin, $returnPeriod, false);
        $this->cleanupLegacyGstr3bTableKeys((int) ($filing['id'] ?? 0));
        session()->set('gst_active_gstr3b_filing_id', (int) ($filing['id'] ?? 0));

        return [$filing, $gstin, $returnPeriod];
    }

    private function amountInIndianWords(int $amount): string
    {
        if ($amount === 0) return 'Zero';
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        $underThousand = static function (int $n) use ($ones, $tens): string {
            $out = [];
            if ($n >= 100) { $out[] = $ones[intdiv($n, 100)] . ' Hundred'; $n %= 100; }
            if ($n >= 20) { $out[] = $tens[intdiv($n, 10)]; $n %= 10; }
            if ($n > 0) $out[] = $ones[$n];
            return implode(' ', $out);
        };
        $parts = [];
        foreach ([10000000 => 'Crore', 100000 => 'Lakh', 1000 => 'Thousand', 1 => ''] as $divisor => $label) {
            if ($amount >= $divisor) {
                $value = intdiv($amount, $divisor);
                $parts[] = $underThousand($value) . ($label !== '' ? ' ' . $label : '');
                $amount %= $divisor;
            }
        }
        return implode(' ', $parts);
    }

    private function loadGstr3bPaymentSnapshot(string $partyId, array $filing): array
    {
        $sessionSnapshot = session()->get('gst_gstr3b_saved_snapshot_' . (int) $partyId);
        $sessionSnapshot = is_array($sessionSnapshot) ? $sessionSnapshot : [];
        $expectedPeriod = trim((string) ($filing['filing_period'] ?? ''));
        $sessionPeriod = trim((string) ($sessionSnapshot['ret_period'] ?? ''));
        $sessionReference = trim((string) ($sessionSnapshot['provider_reference'] ?? ''));
        $filingReference = trim((string) ($filing['provider_reference'] ?? ''));
        if (($sessionPeriod !== '' && $expectedPeriod !== '' && $sessionPeriod !== $expectedPeriod)
            || ($sessionPeriod === '' && $sessionReference !== $filingReference)) {
            $sessionSnapshot = [];
        }
        $persistedSnapshot = json_decode((string) ($filing['provider_response'] ?? ''), true);
        $persistedSnapshot = is_array($persistedSnapshot) ? $persistedSnapshot : [];

        $snapshot = array_merge($persistedSnapshot, $sessionSnapshot);
        if (is_array($persistedSnapshot['official_retsum'] ?? null)) {
            $persistedOfficial = $persistedSnapshot['official_retsum'];
            $sessionOfficial = is_array($sessionSnapshot['official_retsum'] ?? null)
                ? $sessionSnapshot['official_retsum']
                : [];
            $snapshot['official_retsum'] = $persistedOfficial;
            if (array_key_exists('gstr3b_evc', $persistedSnapshot)) {
                $snapshot['gstr3b_evc'] = $persistedSnapshot['gstr3b_evc'];
            } elseif (($sessionOfficial['checksum'] ?? '') !== ($persistedOfficial['checksum'] ?? '')) {
                unset($snapshot['gstr3b_evc']);
            }
        }

        return $snapshot;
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
            if (($counts[$tableKey] ?? 0) > 0) {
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

    public function checkUploadStatus(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType));
        $filingId = $this->activeFilingIdForType($returnType);
        $userId   = (int) session()->get('user_id');

        if ($filingId <= 0 || $userId <= 0) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'message' => 'Active GSTR-1 filing session could not be resolved.',
                ]);
        }

        /*
        * ==========================================
        * GET FILING
        * ==========================================
        */
        $filingModel = new GstFilingModel();

        $filing = $filingModel->getFilingForUser(
            $filingId,
            $userId
        );

        if (!$filing) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'GSTR-1 filing not found.',
                ]);
        }

        /*
        * ==========================================
        * GET PARTY
        * ==========================================
        */
        $partyModel = new GstPartyModel();

        $party = $partyModel->getPartyForUser(
            (int) ($filing['party_id'] ?? 0),
            $userId
        );

        if (!$party) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'GST party not found.',
                ]);
        }

        /*
        * ==========================================
        * GET AUTH DATA
        * ==========================================
        */
        $authModel = new \App\Models\GstPartyAuthModel();

        $auth = $authModel->buildAuthStatus($party);

        /*
        * ==========================================
        * GET WHITEBOOKS CONFIG
        * ==========================================
        */
        $config = config('GstApi');

        $gstin = strtoupper(
            trim(
                (string) (
                    $filing['gstin']
                    ?? $party['party_gstin']
                    ?? ''
                )
            )
        );

        $returnPeriod = trim(
            (string) (
                $filing['filing_period']
                ?? $party['return_period']
                ?? ''
            )
        );

        $gstUsername = trim(
            (string) (
                $party['username']
                ?? ''
            )
        );

        $email = trim((string) $config->email);

        $stateCode = trim(
            (string) (
                $party['state_code']
                ?? ''
            )
        );

        $ipAddress = trim((string) ($auth['ip_usr'] ?? ''));

        /*
        * ==========================================
        * GET TRANSACTION ID
        * ==========================================
        */
        $txn = trim(
            (string) (
                $auth['txn']
                ?? ''
            )
        );


        /*
        * ==========================================
        * VALIDATE REQUIRED WHITEBOOKS DATA
        * ==========================================
        */
        $missing = [];

        if ($gstin === '') {
            $missing[] = 'GSTIN';
        }

        if ($returnPeriod === '') {
            $missing[] = 'Return Period';
        }

        if ($email === '') {
            $missing[] = 'Email';
        }

        if ($gstUsername === '') {
            $missing[] = 'GST Username';
        }

        if ($stateCode === '') {
            $missing[] = 'State Code';
        }

        if ($ipAddress === '') {
            $missing[] = 'IP Address';
        }

        if ($txn === '') {
            $missing[] = 'Transaction ID';
        }

        if ($missing) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'message' =>
                        'Required WhiteBooks fields are missing: '
                        . implode(', ', $missing),
                ]);
        }

        /*
        * ==========================================
        * WHITEBOOKS CONTEXT
        *
        * NO auth_token
        * NO sek
        * ==========================================
        */
        $ctx = [

            'gst_username' => $gstUsername,

            'username' => $gstUsername,

            'state_cd' => $stateCode,

            'ip_address' => $ipAddress,

            'txn' => $txn,

            'client_id' => (string) (
                $config->clientId
            ),

            'client_secret' => (string) (
                $config->clientSecret
            ),

            'email' => $email,

            'gstin' => $gstin,

            'ret_period' => $returnPeriod,
            'return_type' => $returnType,
        ];

        $resolvedContext = (new GstRequestContextResolver())->resolve($party, $filing, $userId);
        if (! ($resolvedContext['ok'] ?? false)) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => (string) ($resolvedContext['error'] ?? 'GST authentication is missing or expired.'),
                    'error_code' => (string) ($resolvedContext['error_code'] ?? 'GST_AUTH_REQUIRED'),
                ]);
        }
        $ctx = $resolvedContext['context'];
        $ctx['return_type'] = $returnType;

        /*
        * ==========================================
        * WHITEBOOKS RETSTATUS
        * ==========================================
        *
        * The reference ID returned by RETSAVE
        * must be sent to RETSTATUS.
        */
        $referenceId = '';

        /*
        * First try filing DB.
        */
        $referenceId = trim(
            (string) (
                $filing['provider_reference']
                ?? $filing['reference_id']
                ?? ''
            )
        );

        /*
        * Then try the session reference for this return type.
        */
        if ($referenceId === '') {

            $referenceId = trim(
                (string) session()->get('gst_' . strtolower($returnType) . '_provider_reference_' . $filingId)
            );
        }

        if ($referenceId === '') {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'message' =>
                        'WhiteBooks reference ID is not available. '
                        . 'Please upload the ' . $returnType . ' to the portal first.',
                ]);
        }

        /*
        * ==========================================
        * CALL WHITEBOOKS
        * ==========================================
        */
        $service = new Gstr1ManagedFilingService();

        $result = $service->checkStatus(
            $ctx,
            $referenceId
        );

        /*
        * ==========================================
        * LOG RESPONSE
        * ==========================================
        */
        log_message(
            'info',
            'WHITEBOOKS ' . $returnType . ' RETSTATUS RESPONSE: ' .
            json_encode(
                $result,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            )
        );

        /*
        * ==========================================
        * RETURN RESULT
        * ==========================================
        */
        $statusCode = (int) (
            $result['status']
            ?? $result['status_code']
            ?? 500
        );

        if ($statusCode <= 0) {
            $statusCode = 500;
        }

        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON($result);
    }
}
