<?php

namespace App\Services;

use Config\GstApi;

class GSTFileService
{
    protected GSTApiService $api;
    protected GstApi $config;

    public function __construct(?GSTApiService $api = null, ?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->api = $api ?? new GSTApiService($this->config);
    }

    public function fileReturn(array $ctx, string $signId, string $evcOtp, int $filingId = 0): array
    {
        $endpoint = str_replace(
            ['{SIGNID}', '{EVCOTP}'],
            [rawurlencode($signId), rawurlencode($evcOtp)],
            $this->config->fileGstr1Endpoint
        );

        $ctx['extra_headers'] = [
            'api_version' => '4.1',
            'userrole'    => 'GSTR1',
            'rtn_typ'     => 'GSTR1',
            'rtn_type'    => 'GSTR1',
        ];

        return $this->api->executeRequest('POST', $endpoint, $ctx, null, 'FILE_RETURN', $filingId);
    }
}
