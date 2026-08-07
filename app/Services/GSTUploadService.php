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

    public function uploadReturn(array $ctx, array $payload, int $filingId = 0): array
    {
        return $this->api->executeRequest('PUT', $this->config->saveGstr1Endpoint, $ctx, $payload, 'UPLOAD_INVOICES', $filingId);
    }
}
