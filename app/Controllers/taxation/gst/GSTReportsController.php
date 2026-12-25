<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstPartyModel;
use App\Services\GstRequestContextResolver;
use App\Services\GSTSummaryService;
use App\Services\Gstr2bManagedService;
use App\Services\Gstr3bManagedService;

class GSTReportsController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $parties = $partyModel->getPartiesForUser($userId);
        $activePartyId = (int) session()->get('gst_active_party_id');
        $selectedParty = null;

        foreach ($parties as $party) {
            if ((int) $party['id'] === $activePartyId) {
                $selectedParty = $party;
                break;
            }
        }
        if ($selectedParty === null && $parties !== []) {
            $selectedParty = $parties[0];
        }

        $data['pageTitle'] = 'GST Reports';
        $data['contentView'] = 'taxation/gst/gst_reports_selection';
        $data['parties'] = $parties;
        $data['selectedParty'] = $selectedParty;
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Reports', 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function gstr1()
    {
        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $parties = $partyModel->getPartiesForUser($userId);
        $activePartyId = (int) session()->get('gst_active_party_id');
        $selectedParty = null;

        foreach ($parties as $party) {
            if ((int) $party['id'] === $activePartyId) {
                $selectedParty = $party;
                break;
            }
        }
        if ($selectedParty === null && $parties !== []) {
            $selectedParty = $parties[0];
        }

        $data['pageTitle'] = 'GSTR-1 Reports';
        $data['contentView'] = 'taxation/gst/gst_reports';
        $data['parties'] = $parties;
        $data['selectedParty'] = $selectedParty;
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Reports', 'url' => 'tax/gst-reports'],
            ['label' => 'GSTR-1', 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function gstr2b()
    {
        return $this->reportTypePage('GSTR-2B');
    }

    public function gstr3b()
    {
        return $this->reportTypePage('GSTR-3B');
    }

    private function reportTypePage(string $returnType)
    {
        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $parties = $partyModel->getPartiesForUser($userId);
        $activePartyId = (int) session()->get('gst_active_party_id');
        $selectedParty = null;

        foreach ($parties as $party) {
            if ((int) $party['id'] === $activePartyId) {
                $selectedParty = $party;
                break;
            }
        }
        if ($selectedParty === null && $parties !== []) {
            $selectedParty = $parties[0];
        }

        $data['pageTitle'] = $returnType . ' Reports';
        $data['contentView'] = 'taxation/gst/gst_report_type_summary';
        $data['parties'] = $parties;
        $data['selectedParty'] = $selectedParty;
        $data['returnType'] = $returnType;
        $data['summaryEndpoint'] = site_url('tax/gst-reports/' . strtolower(str_replace('-', '', $returnType)) . '/summary');
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Reports', 'url' => 'tax/gst-reports'],
            ['label' => $returnType, 'url' => ''],
        ];

        return view('layout/panel', $data);
    }

    public function summary()
    {
        $userId = (int) session()->get('user_id');
        $partyId = (int) $this->request->getGet('party_id');
        if ($partyId <= 0) {
            $partyId = (int) session()->get('gst_active_party_id');
        }

        $period = trim((string) $this->request->getGet('retperiod'));
        $summaryType = strtoupper(trim((string) $this->request->getGet('smrytyp')));

        if ($partyId <= 0) {
            return $this->jsonError(422, 'Select a GST taxpayer before loading a report.', 'PARTY_REQUIRED');
        }
        if (! preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/', $period)) {
            return $this->jsonError(422, 'Invalid return period. Use MMYYYY.', 'INVALID_RETURN_PERIOD');
        }
        if ($summaryType !== '' && $summaryType !== 'L') {
            return $this->jsonError(422, 'Unsupported summary type. Use L for the long summary.', 'INVALID_SUMMARY_TYPE');
        }

        $party = $this->partyModel()->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return $this->jsonError(422, 'The selected GST taxpayer is not available.', 'PARTY_NOT_FOUND');
        }

        $resolved = $this->contextResolver()->resolve(
            $party,
            ['filing_period' => $period],
            $userId
        );
        if (! ($resolved['ok'] ?? false)) {
            return $this->jsonError(
                401,
                (string) ($resolved['error'] ?? 'GST authentication is required for this taxpayer.'),
                (string) ($resolved['error_code'] ?? 'GST_AUTH_REQUIRED')
            );
        }

        $context = $resolved['context'];
        $context['ret_period'] = $period;
        $context['smrytyp'] = $summaryType;
        $context['return_type'] = 'GSTR1';

        $cacheKey = implode(':', [$partyId, $period, $summaryType === 'L' ? 'L' : 'S']);
        $cache = session()->get('gst_gstr1_report_cache');
        $cache = is_array($cache) ? $cache : [];
        $refresh = (int) $this->request->getGet('refresh') === 1;
        $cached = $cache[$cacheKey] ?? null;

        if (! $refresh && is_array($cached) && (int) ($cached['expires_at'] ?? 0) > time()) {
            $payload = $cached['payload'] ?? [];
            $payload['cached'] = true;
            return $this->response->setStatusCode(200)->setJSON($payload);
        }

        $result = $this->summaryService()->fetchSummary($context, 0);
        $statusCode = (int) ($result['status'] ?? $result['status_code'] ?? 500);
        $success = (bool) ($result['success'] ?? false);
        $payload = [
            'ok' => $success,
            'status_code' => $statusCode,
            'message' => (string) ($result['message'] ?? ''),
            'error_code' => (string) ($result['error_code'] ?? ''),
            'data' => is_array($result['data'] ?? null) ? $result['data'] : [],
            'cached' => false,
        ];

        if ($success) {
            $cache[$cacheKey] = [
                'expires_at' => time() + 300,
                'payload' => $payload,
            ];
            session()->set('gst_gstr1_report_cache', $cache);
        }

        return $this->response->setStatusCode($statusCode)->setJSON($payload);
    }

    public function gstr2bSummary()
    {
        $prepared = $this->prepareReportRequest('GSTR-2B');
        if (! is_array($prepared)) {
            return $prepared;
        }

        [$party, $context, $period] = $prepared;
        $refresh = (int) $this->request->getGet('refresh') === 1;
        $filenum = trim((string) $this->request->getGet('filenum'));
        $cacheKey = 'gstr2b:' . (int) $party['id'] . ':' . $period . ($filenum !== '' ? ':' . $filenum : '');
        $cached = $this->loadReportCache($cacheKey);
        if (! $refresh && $cached !== null) {
            $cached['cached'] = true;
            return $this->response->setStatusCode(200)->setJSON($cached);
        }

        $service = new Gstr2bManagedService();
        $fileNum = preg_match('/^[1-9][0-9]*$/', $filenum) ? (int) $filenum : null;
        $result = $service->fetchReturn($context, $fileNum);
        $statusCode = (int) ($result['status_code'] ?? 500);
        $payload = [
            'ok' => (bool) ($result['ok'] ?? false),
            'status_code' => $statusCode,
            'message' => (string) ($result['error'] ?? ($result['ok'] ? 'GSTR-2B summary retrieved successfully.' : 'Unable to retrieve GSTR-2B summary.')),
            'error_code' => (string) ($result['error_code'] ?? ''),
            'data' => is_array($result['data'] ?? null) ? $result['data'] : [],
            'dataset' => is_array($result['dataset'] ?? null) ? $result['dataset'] : [],
            'data_status_cd' => (string) ((is_array($result['data'] ?? null) ? $result['data'] : [])['status_cd'] ?? ''),
            'provider_status_desc' => (string) ((is_array($result['data'] ?? null) ? $result['data'] : [])['status_desc'] ?? ''),
            'raw' => (string) ($result['raw'] ?? ''),
            'cached' => false,
        ];

        if ($payload['ok']) {
            $this->saveReportCache($cacheKey, $payload);
        }

        return $this->response->setStatusCode($payload['ok'] ? 200 : $statusCode)->setJSON($payload);
    }

    public function gstr3bSummary()
    {
        $prepared = $this->prepareReportRequest('GSTR-3B');
        if (! is_array($prepared)) {
            return $prepared;
        }

        [$party, $context, $period] = $prepared;
        $refresh = (int) $this->request->getGet('refresh') === 1;
        $cacheKey = 'gstr3b:' . (int) $party['id'] . ':' . $period;
        $cached = $this->loadReportCache($cacheKey);
        if (! $refresh && $cached !== null) {
            $cached['cached'] = true;
            return $this->response->setStatusCode(200)->setJSON($cached);
        }

        $gstr3bService = new Gstr3bManagedService();
        $result = $gstr3bService->fetchReturnSummary($context);
        $statusCode = (int) ($result['status_code'] ?? 500);
        $data = is_array($result['data'] ?? null) ? $result['data'] : [];
        $report = is_array($data['data'] ?? null) ? $data['data'] : [];
        $sections = ($result['ok'] ?? false)
            ? $gstr3bService->buildOfficialSummarySections($report)
            : [];
        $payload = [
            'ok' => (bool) ($result['ok'] ?? false),
            'status_code' => $statusCode,
            'message' => (string) ($result['error'] ?? ($result['ok'] ? 'GSTR-3B summary retrieved successfully.' : 'Unable to retrieve GSTR-3B summary.')),
            'error_code' => (string) ($result['error_code'] ?? ''),
            'data' => $data,
            'report' => $report,
            'gstin' => strtoupper(trim((string) ($report['gstin'] ?? $context['gstin'] ?? ''))),
            'ret_period' => trim((string) ($report['ret_period'] ?? $period)),
            'sections' => $sections,
            'cached' => false,
        ];

        if ($payload['ok']) {
            $this->saveReportCache($cacheKey, $payload);
        }

        return $this->response->setStatusCode($payload['ok'] ? 200 : $statusCode)->setJSON($payload);
    }

    private function prepareReportRequest(string $returnType)
    {
        $userId = (int) session()->get('user_id');
        $partyId = (int) $this->request->getGet('party_id');
        if ($partyId <= 0) {
            $partyId = (int) session()->get('gst_active_party_id');
        }
        $period = trim((string) $this->request->getGet('retperiod'));

        if ($partyId <= 0) {
            return $this->jsonError(422, 'Select a GST taxpayer before loading a report.', 'PARTY_REQUIRED');
        }
        if (! preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/', $period)) {
            return $this->jsonError(422, 'Invalid return period. Use MMYYYY.', 'INVALID_RETURN_PERIOD');
        }

        $party = $this->partyModel()->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return $this->jsonError(422, 'The selected GST taxpayer is not available.', 'PARTY_NOT_FOUND');
        }

        $resolved = $this->contextResolver()->resolve($party, ['filing_period' => $period], $userId);
        if (! ($resolved['ok'] ?? false)) {
            return $this->jsonError(
                401,
                (string) ($resolved['error'] ?? 'GST authentication is required for this taxpayer.'),
                (string) ($resolved['error_code'] ?? 'GST_AUTH_REQUIRED')
            );
        }

        $context = $resolved['context'];
        $context['ret_period'] = $period;
        $context['return_type'] = str_replace('-', '', $returnType);
        return [$party, $context, $period];
    }

    private function reportError(array $result)
    {
        $statusCode = (int) ($result['status_code'] ?? 500);
        return $this->response->setStatusCode($statusCode > 0 ? $statusCode : 500)->setJSON([
            'ok' => false,
            'status_code' => $statusCode,
            'message' => (string) ($result['error'] ?? 'Unable to retrieve report.'),
            'error_code' => (string) ($result['error_code'] ?? 'API_ERROR'),
            'data' => is_array($result['data'] ?? null) ? $result['data'] : [],
            'dataset' => [],
            'cached' => false,
        ]);
    }

    private function loadReportCache(string $cacheKey)
    {
        $cache = session()->get('gst_unified_report_cache');
        $cache = is_array($cache) ? $cache : [];
        $cached = $cache[$cacheKey] ?? null;
        return is_array($cached) && (int) ($cached['expires_at'] ?? 0) > time()
            ? ($cached['payload'] ?? null)
            : null;
    }

    private function saveReportCache(string $cacheKey, array $payload): void
    {
        $cache = session()->get('gst_unified_report_cache');
        $cache = is_array($cache) ? $cache : [];
        $cache[$cacheKey] = ['expires_at' => time() + 300, 'payload' => $payload];
        session()->set('gst_unified_report_cache', $cache);
    }

    protected function partyModel(): GstPartyModel
    {
        return new GstPartyModel();
    }

    protected function contextResolver(): GstRequestContextResolver
    {
        return new GstRequestContextResolver();
    }

    protected function summaryService(): GSTSummaryService
    {
        return new GSTSummaryService();
    }

    private function jsonError(int $statusCode, string $message, string $errorCode)
    {
        return $this->response->setStatusCode($statusCode)->setJSON([
            'ok' => false,
            'status_code' => $statusCode,
            'message' => $message,
            'error_code' => $errorCode,
            'data' => [],
            'cached' => false,
        ]);
    }
}