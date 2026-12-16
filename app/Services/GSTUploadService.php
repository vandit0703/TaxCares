<?php

namespace App\Services;

use Config\GstApi;

class GSTUploadService
{
    protected GSTApiService $api;
    protected GstApi $config;

    public function __construct(?GSTApiService $api = null, ?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->api = $api ?? new GSTApiService($this->config);
    }

    public function uploadReturn(array $ctx, array $payload, int $filingId = 0, string $returnType = 'GSTR1'): array
    {
        $returnType = strtoupper(trim($returnType));
        $endpoint = $this->config->endpointForReturnType($this->config->saveGstr1Endpoint, $returnType);
        if ($endpoint === '') {
            $result = $this->api->formatResponse(500, false, 'Configured managed save endpoint has no matching return path.', [], ['ENDPOINT_NOT_CONFIGURED']);
            $result['error_code'] = 'ENDPOINT_NOT_CONFIGURED';
            return $result;
        }

        $ctx['return_type'] = $returnType;
        return $this->api->executeRequest('PUT', $endpoint, $ctx, $payload, 'UPLOAD_INVOICES', $filingId);
    }
}
