<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class GstApi extends BaseConfig
{
	public string $sandboxBaseUrl;
	public string $productionBaseUrl;
	public bool $useSandbox;
	public bool $verifySSL;
	public int $timeout;
	public string $whitebooksAuthServiceUrl;
	public string $whitebooksAuthHmacSecret;
	public int $whitebooksAuthTimeout;
	public bool $whitebooksAuthVerifySSL;

	public string $apiId;
	public string $apiSecret;
	public string $customerId;
	public string $clientId;
	public string $clientSecret;
	public string $clientCredentialSource;
	public bool $clientCredentialsComplete;
	public string $email;
	public string $emailCredentialSource;
	public string $appKey;

	public string $otpEndpoint = 'authentication/otprequest';
	public string $authTokenEndpoint = 'authentication/authtoken';
	public string $evcOtpEndpoint = 'authentication/otpforevc';
	public string $saveGstr1Endpoint;
	public string $proceedToFileEndpoint;
	public string $fileGstr1Endpoint;
	public string $gstr1SummaryEndpoint;
	public string $gstr1HsnSummaryEndpoint;
	public string $gstr1ReturnStatusEndpoint;
	public string $gstr3bRetsumEndpoint;
	public string $gstr3bAutoLiabilityEndpoint;
	public string $gstr3bRetstatusEndpoint;
	public string $saveGstr3bEndpoint;
	public string $submitGstr3bEndpoint;
	public string $offsetGstr3bEndpoint;
	public string $generateChallanEndpoint;
	public string $challanHistoryEndpoint;
	public string $fileGstr3bEndpoint;
	public string $gstr2bEndpoint;
	public string $noticesEndpoint;
	public string $returnStatusEndpoint;
	public string $returnStatusByTypeEndpoint;
	public string $publicReturnTrackEndpoint;
	public string $returnStatusClientId;
	public string $returnStatusClientSecret;
	public string $returnStatusEmail;
	public string $gstr1ReturnStatusType;
	public string $gstr1aReturnStatusType;
	public string $gstr3bReturnStatusType;
	public int $gstr2bFileNum;

	public function __construct()
	{
		parent::__construct();

		$this->useSandbox = (strtolower((string) env('GST_MODE', 'sandbox')) === 'sandbox');
		$this->verifySSL = filter_var(env('GST_VERIFY_SSL', true), FILTER_VALIDATE_BOOL);
		$this->timeout = (int) env('GST_TIMEOUT', 30);
		$this->whitebooksAuthServiceUrl = rtrim((string) env('WHITEBOOKS_AUTH_SERVICE_URL', 'http://127.0.0.1:5050'), '/');
		$this->whitebooksAuthHmacSecret = (string) env('WHITEBOOKS_AUTH_HMAC_SECRET', '');
		$this->whitebooksAuthTimeout = (int) env('WHITEBOOKS_AUTH_TIMEOUT', 30);
		$this->whitebooksAuthVerifySSL = filter_var(env('WHITEBOOKS_AUTH_VERIFY_SSL', true), FILTER_VALIDATE_BOOL);

		$prefix = $this->useSandbox ? 'GST_SANDBOX_' : 'GST_PRODUCTION_';

		$this->sandboxBaseUrl = rtrim((string) env(
			'GST_SANDBOX_BASE_URL',
			'https://apisandbox.whitebooks.in'
		), '/');

		$this->productionBaseUrl = rtrim((string) env(
			'GST_PRODUCTION_BASE_URL',
			'https://api.whitebooks.in'
		), '/');

		$this->apiId = (string) env($prefix . 'API_ID', env('gstApi.apiId', ''));
		$this->apiSecret = (string) env($prefix . 'API_SECRET', env('gstApi.apiSecret', ''));
		$this->customerId = (string) env($prefix . 'CUSTOMER_ID', env('gstApi.customerId', ''));
		$modeClientIdKey = $prefix . 'CLIENT_ID';
		$modeClientSecretKey = $prefix . 'CLIENT_SECRET';
		$modeClientId = env($modeClientIdKey, null);
		$modeClientSecret = env($modeClientSecretKey, null);
		if ($modeClientId !== null || $modeClientSecret !== null) {
			$this->clientId = trim((string) ($modeClientId ?? ''));
			$this->clientSecret = trim((string) ($modeClientSecret ?? ''));
			$this->clientCredentialSource = $modeClientIdKey . ' + ' . $modeClientSecretKey;
		} else {
			$legacyClientId = env('gstApi.clientId', null);
			$legacyClientSecret = env('gstApi.clientSecret', null);
			$this->clientId = trim((string) ($legacyClientId ?? ''));
			$this->clientSecret = trim((string) ($legacyClientSecret ?? ''));
			$this->clientCredentialSource = ($legacyClientId !== null || $legacyClientSecret !== null)
				? 'gstApi.clientId + gstApi.clientSecret'
				: 'unset';
		}
		$this->clientCredentialsComplete = $this->clientId !== '' && $this->clientSecret !== '';
		$modeEmail = env($prefix . 'EMAIL', null);
		if ($modeEmail !== null) {
			$this->email = trim((string) $modeEmail);
			$this->emailCredentialSource = $prefix . 'EMAIL';
		} else {
			$legacyEmail = env('gstApi.email', null);
			$this->email = trim((string) ($legacyEmail ?? ''));
			$this->emailCredentialSource = $legacyEmail !== null ? 'gstApi.email' : 'unset';
		}
		$this->appKey = (string) env($prefix . 'APP_KEY', env('gstApi.appKey', ''));

		$defaultSaveEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/save'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v4.1/returns/gstr1/save';
		$defaultProceedEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v1.1/returns/gstrptf'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v1.1/returns/gstrptf';
		$defaultFileEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/file?signId={SIGNID}&evcOtp={EVCOTP}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v4.1/returns/gstr1/file?signId={SIGNID}&evcOtp={EVCOTP}';
		$defaultGstr1SummaryEndpoint = $this->useSandbox
			? 'https://apisandbox.whitebooks.in/gstr1/retsum'
			: 'https://api.whitebooks.in/gstr1/retsum';
		$defaultGstr1HsnSummaryEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/data?action=HSNSUM&gstin={GSTIN}&ret_period={RET_PERIOD}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v4.1/returns/gstr1/data?action=HSNSUM&gstin={GSTIN}&ret_period={RET_PERIOD}';
		$defaultGstr1ReturnStatusEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v1.1/returns/status?action=RETSTATUS&gstin={GSTIN}&ret_period={RET_PERIOD}&ref_id={TRANS_ID}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v1.1/returns/status?action=RETSTATUS&gstin={GSTIN}&ret_period={RET_PERIOD}&ref_id={TRANS_ID}';

		$defaultGstr3bRetsumEndpoint = 'https://api.whitebooks.in/gstr3b/retsum';
		$defaultGstr3bAutoLiabilityEndpoint = 'https://api.whitebooks.in/gstr3b/autoliab';
		$defaultGstr3bRetstatusEndpoint = 'https://api.whitebooks.in/gstr/retstatus';
		$defaultSaveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
		$defaultSubmitGstr3bEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/returns/gstr3b/submit'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/returns/gstr3b/submit';
		$defaultOffsetGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retoffset';
		$defaultGenerateChallanEndpoint = 'https://api.whitebooks.in/payment/generateChallan';
		$defaultChallanHistoryEndpoint = 'https://api.whitebooks.in/payment/chllnlst';
		$defaultFileGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retevcfile';
		$defaultGstr2bEndpoint = rtrim((string) $this->baseUrl(), '/') . '/gstr2b/all';

		$this->saveGstr1Endpoint = trim((string) env('gstApi.saveGstr1Endpoint', $defaultSaveEndpoint));
		$this->proceedToFileEndpoint = trim((string) env('gstApi.proceedToFileEndpoint', $defaultProceedEndpoint));
		$this->fileGstr1Endpoint = trim((string) env('gstApi.fileGstr1Endpoint', $defaultFileEndpoint));
		$this->gstr1SummaryEndpoint = trim((string) env('gstApi.gstr1SummaryEndpoint', $defaultGstr1SummaryEndpoint));
		$this->gstr1HsnSummaryEndpoint = trim((string) env('gstApi.gstr1HsnSummaryEndpoint', $defaultGstr1HsnSummaryEndpoint));
		$this->gstr1ReturnStatusEndpoint = trim((string) env('gstApi.gstr1ReturnStatusEndpoint', $defaultGstr1ReturnStatusEndpoint));
		$this->gstr3bRetsumEndpoint = $defaultGstr3bRetsumEndpoint;
		$this->gstr3bAutoLiabilityEndpoint = $defaultGstr3bAutoLiabilityEndpoint;
		$this->gstr3bRetstatusEndpoint = $defaultGstr3bRetstatusEndpoint;
		$this->saveGstr3bEndpoint = $defaultSaveGstr3bEndpoint;
		$this->submitGstr3bEndpoint = trim((string) env('gstApi.submitGstr3bEndpoint', $defaultSubmitGstr3bEndpoint));
		$this->offsetGstr3bEndpoint = $defaultOffsetGstr3bEndpoint;
		$this->generateChallanEndpoint = $defaultGenerateChallanEndpoint;
		$this->challanHistoryEndpoint = $defaultChallanHistoryEndpoint;
		$this->fileGstr3bEndpoint = $defaultFileGstr3bEndpoint;
		$this->gstr2bEndpoint = trim((string) env('gstApi.gstr2bEndpoint', $defaultGstr2bEndpoint));
		$this->noticesEndpoint = trim((string) env(
			'gstApi.noticesEndpoint',
			rtrim($this->baseUrl(), '/') . '/notices/noticelist'
		));
		$this->returnStatusEndpoint = trim((string) env('GST_RETURN_STATUS_ENDPOINT', 'https://api.whitebooks.in/gstr/retstatus'));
		$this->returnStatusByTypeEndpoint = trim((string) env('GST_RETURN_STATUS_BY_TYPE_ENDPOINT', 'https://api.whitebooks.in/all/newretstatus'));
		$this->publicReturnTrackEndpoint = trim((string) env('GST_PUBLIC_RETTRACK_ENDPOINT', 'https://api.whitebooks.in/public/rettrack'));
		$this->returnStatusClientId = trim((string) env('GST_RETURN_STATUS_CLIENT_ID', env('GST_PRODUCTION_CLIENT_ID', env('gstApi.clientId', ''))));
		$this->returnStatusClientSecret = trim((string) env('GST_RETURN_STATUS_CLIENT_SECRET', env('GST_PRODUCTION_CLIENT_SECRET', env('gstApi.clientSecret', ''))));
		$this->returnStatusEmail = trim((string) env('GST_RETURN_STATUS_EMAIL', env('GST_PRODUCTION_EMAIL', env('gstApi.email', ''))));
		$this->gstr1ReturnStatusType = trim((string) env('GST_RETURN_STATUS_GSTR1_TYPE', ''));
		$this->gstr1aReturnStatusType = trim((string) env('GST_RETURN_STATUS_GSTR1A_TYPE', ''));
		$this->gstr3bReturnStatusType = trim((string) env('GST_RETURN_STATUS_GSTR3B_TYPE', ''));
		$this->gstr2bFileNum = max(1, (int) env('gstApi.gstr2bFileNum', 1));
	}

	public function endpointForReturnType(string $endpoint, string $returnType): string
	{
		$returnType = strtoupper(trim($returnType));
		if ($returnType === 'GSTR1') {
			return $endpoint;
		}

		if ($returnType !== 'GSTR1A' || preg_match('~(^|/)gstr1(?=/|\\?|$)~i', $endpoint) !== 1) {
			return '';
		}

		return preg_replace_callback(
			'~(^|/)gstr1(?=/|\\?|$)~i',
			static fn (array $match): string => $match[1] . 'gstr1a',
			$endpoint,
			1
		) ?? '';
	}

	public function baseUrl(): string
	{
		if ($this->useSandbox && $this->sandboxBaseUrl !== '') {
			return $this->sandboxBaseUrl;
		}

		return $this->productionBaseUrl;
	}
}
