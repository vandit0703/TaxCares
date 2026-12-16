<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class GstPublicSearch extends BaseConfig
{
	public string $url;
	public string $customerId;
	public string $apiId;
	public string $apiSecret;
	public string $environmentType;
	public bool $verifySSL;
	public int $timeout;

	public function __construct()
	{
		parent::__construct();

		$this->url = (string) env('gstPublicSearch.url', 'https://gstapi.mygstcafe.com/managed/commonapi/v1.1/search?gstin={GSTIN}');
		$this->customerId = (string) env('gstPublicSearch.customerId', '');
		$this->apiId = (string) env('gstPublicSearch.apiId', '');
		$this->apiSecret = (string) env('gstPublicSearch.apiSecret', '');
		$this->environmentType = (string) env('gstPublicSearch.environmentType', 'sandbox');
		$this->verifySSL = filter_var(
			env('gstPublicSearch.verifySSL', env('GST_VERIFY_SSL', false)),
			FILTER_VALIDATE_BOOL
		);
		$this->timeout = (int) env('gstPublicSearch.timeout', 30);
	}

	public function buildUrl(string $gstin): string
	{
		$normalizedGstin = strtoupper(trim($gstin));
		$encodedGstin = rawurlencode($normalizedGstin);

		return str_replace(['{GSTIN}', '{}', '%7B%7D'], $encodedGstin, $this->url);
	}
}