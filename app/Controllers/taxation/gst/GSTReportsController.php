<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstPartyModel;
use App\Services\GstRequestContextResolver;
use App\Services\GSTSummaryService;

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
        $data['contentView'] = 'taxation/gst/gst_reports';
        $data['parties'] = $parties;
        $data['selectedParty'] = $selectedParty;
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Reports', 'url' => ''],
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