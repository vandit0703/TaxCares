<?php

namespace App\Services;

use Config\GstApi;

class GSTSummaryService
{
    protected GSTApiService $api;
    protected GstApi $config;

    public function __construct(?GSTApiService $api = null, ?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->api = $api ?? new GSTApiService($this->config);
    }

    public function generateSummary(array $ctx, int $filingId = 0): array
    {
        $payload = [
            'gstin'      => $ctx['gstin'] ?? '',
            'ret_period' => $ctx['ret_period'] ?? '',
        ];

        $ctx['extra_headers'] = [
            'api_version' => '1.1',
            'userrole'    => 'GSTR1',
            'rtn_typ'     => 'GSTR1',
            'rtn_type'    => 'GSTR1',
        ];

        return $this->api->executeRequest('POST', $this->config->proceedToFileEndpoint, $ctx, $payload, 'PROCEED_TO_FILE', $filingId);
    }

    public function fetchSummary(array $ctx, int $filingId = 0): array
    {
        $gstin = $ctx['gstin'] ?? '';
        $fp = $ctx['ret_period'] ?? '';

        $endpoint = str_replace(
            ['{GSTIN}', '{RET_PERIOD}'],
            [rawurlencode($gstin), rawurlencode($fp)],
            $this->config->gstr1SummaryEndpoint
        );

        $ctx['extra_headers'] = [
            'api_version' => '4.1',
            'userrole'    => 'GSTR1',
            'rtn_typ'     => 'GSTR1',
            'rtn_type'    => 'GSTR1',
        ];

        return $this->api->executeRequest('GET', $endpoint, $ctx, null, 'FETCH_SUMMARY', $filingId);
    }

    public function fetchHsnSummary(array $ctx, int $filingId = 0): array
    {
        $gstin = $ctx['gstin'] ?? '';
        $fp = $ctx['ret_period'] ?? '';

        $endpoint = str_replace(
            ['{GSTIN}', '{RET_PERIOD}'],
            [rawurlencode($gstin), rawurlencode($fp)],
            $this->config->gstr1HsnSummaryEndpoint
        );

        $ctx['extra_headers'] = [
            'api_version' => '4.1',
            'userrole'    => 'GSTR1',
            'rtn_typ'     => 'GSTR1',
            'rtn_type'    => 'GSTR1',
        ];

        return $this->api->executeRequest('GET', $endpoint, $ctx, null, 'FETCH_HSN_SUMMARY', $filingId);
    }

    /**
     * Poll the GST portal to check if the summary is generated.
     */
    public function pollSummaryUntilComplete(array $ctx, int $filingId = 0, int $maxAttempts = 5, int $sleepSeconds = 2): array
    {
        for ($i = 1; $i <= $maxAttempts; $i++) {
            $result = $this->fetchSummary($ctx, $filingId);
            
            if ($result['success']) {
                $data = $result['data'] ?? [];
                $newSumFlag = filter_var($data['newSumFlag'] ?? false, FILTER_VALIDATE_BOOL);
                $statusCd = (string) ($data['status_cd'] ?? '');
                
                // If summary is generated successfully
                if ($newSumFlag || $statusCd === '1' || !empty($data['sec_sum'])) {
                    return $result;
                }
            }

            if ($i < $maxAttempts) {
                sleep($sleepSeconds);
            }
        }

        return $this->api->formatResponse(202, false, 'Summary generation is in progress. Please check again in a few moments.', [], ['TIMEOUT'], null);
    }

    public function fetchReturnStatus(array $ctx, string $transId, int $filingId = 0): array
    {
        $gstin = $ctx['gstin'] ?? '';
        $fp = $ctx['ret_period'] ?? '';

        $endpoint = str_replace(
            ['{GSTIN}', '{RET_PERIOD}', '{TRANS_ID}'],
            [rawurlencode($gstin), rawurlencode($fp), rawurlencode($transId)],
            $this->config->gstr1ReturnStatusEndpoint
        );

        $ctx['extra_headers'] = [
            'api_version' => '1.1',
            'userrole'    => 'GSTR1',
            'rtn_typ'     => 'GSTR1',
            'rtn_type'    => 'GSTR1',
        ];

        return $this->api->executeRequest('GET', $endpoint, $ctx, null, 'FETCH_RETURN_STATUS', $filingId);
    }
}
