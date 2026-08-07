<?php

namespace App\Services;

use Config\GstPublicSearch;
use Config\Services;
use Throwable;

class GstPublicSearchService
{
	private GstPublicSearch $config;

	public function __construct(?GstPublicSearch $config = null)
	{
		$this->config = $config ?? config('GstPublicSearch');
	}

	public function searchByGstin(string $gstin): array
	{
		$url = $this->config->buildUrl($gstin);

		$options = [
			'headers' => [
				'Accept' => 'application/json',
				'CustomerId' => $this->config->customerId,
				'APIId' => $this->config->apiId,
				'APISecret' => $this->config->apiSecret,
				'environment-type' => $this->config->environmentType,
			],
			'http_errors' => false,
			'verify' => $this->config->verifySSL,
			'timeout' => $this->config->timeout,
		];

		try {
			$client = Services::curlrequest();
			$response = $client->request('GET', $url, $options);
			$statusCode = $response->getStatusCode();
			$raw = $response->getBody();

			$data = json_decode($raw, true);
			if (! is_array($data)) {
				$data = [];
			}

			$statusCd = (string) ($data['status_cd'] ?? '1');
			$ok = ($statusCode >= 200 && $statusCode < 300) && ($statusCd === '' || $statusCd === '1');

			if ($ok) {
				return [
					'ok' => true,
					'status_code' => $statusCode,
					'data' => $data,
					'raw' => $raw,
				];
			}

			log_message('error', '[GST Public Search API Failure] GSTIN: ' . $gstin . ', Status Code: ' . $statusCode . ', Raw Response: ' . $raw);

			return [
				'ok' => false,
				'status_code' => $statusCode,
				'data' => $data,
				'raw' => $raw,
				'error' => (string) ($data['error']['message'] ?? $data['message'] ?? 'Unable to fetch GST details.'),
				'error_code' => (string) ($data['error']['error_cd'] ?? ''),
			];
		} catch (Throwable $e) {
			log_message('critical', '[GST Public Search Exception] GSTIN: ' . $gstin . ', Exception: ' . $e->getMessage() . ', Trace: ' . $e->getTraceAsString());
			return [
				'ok' => false,
				'status_code' => 0,
				'data' => [],
				'raw' => '',
				'error' => 'Unable to connect to GST public search API: ' . $e->getMessage(),
				'error_code' => 'NETWORK',
			];
		}
	}

	public function hasCredentials(): bool
	{
		return $this->config->customerId !== ''
			&& $this->config->apiId !== ''
			&& $this->config->apiSecret !== '';
	}
}