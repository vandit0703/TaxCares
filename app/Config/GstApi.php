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

	public string $apiId;
	public string $apiSecret;
	public string $customerId;
	public string $clientId;
	public string $clientSecret;
	public string $appKey;

	public string $otpEndpoint = 'authenticate/otp';
	public string $authTokenEndpoint = 'authenticate/authtoken';
	public string $evcOtpEndpoint = 'authenticate/evcotp';
	public string $saveGstr1Endpoint;
	public string $proceedToFileEndpoint;
	public string $fileGstr1Endpoint;
	public string $gstr1SummaryEndpoint;
	public string $gstr1HsnSummaryEndpoint;
	public string $gstr1ReturnStatusEndpoint;
	public string $gstr3bRetsumEndpoint;
	public string $gstr3bAutoLiabilityEndpoint;
	public string $gstr3bLedgerBalanceEndpoint;
	public string $saveGstr3bEndpoint;
	public string $submitGstr3bEndpoint;
	public string $offsetGstr3bEndpoint;
	public string $fileGstr3bEndpoint;
	public string $gstr2bEndpoint;
	public int $gstr2bFileNum;

	public function __construct()
	{
		parent::__construct();

		$this->useSandbox = (strtolower((string) env('GST_MODE', 'sandbox')) === 'sandbox');
		$this->verifySSL = filter_var(env('GST_VERIFY_SSL', false), FILTER_VALIDATE_BOOL);
		$this->timeout = (int) env('GST_TIMEOUT', 30);

		$prefix = $this->useSandbox ? 'GST_SANDBOX_' : 'GST_PRODUCTION_';

		$this->sandboxBaseUrl = rtrim((string) env('GST_SANDBOX_BASE_URL', 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v1.0'), '/');
		$this->productionBaseUrl = rtrim((string) env('GST_PRODUCTION_BASE_URL', 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v1.0'), '/');

		$this->apiId = (string) env($prefix . 'API_ID', env('gstApi.apiId', ''));
		$this->apiSecret = (string) env($prefix . 'API_SECRET', env('gstApi.apiSecret', ''));
		$this->customerId = (string) env($prefix . 'CUSTOMER_ID', env('gstApi.customerId', ''));
		$this->clientId = (string) env($prefix . 'CLIENT_ID', env('gstApi.clientId', ''));
		$this->clientSecret = (string) env($prefix . 'CLIENT_SECRET', env('gstApi.clientSecret', ''));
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
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/summary?action=RETSUM&gstin={GSTIN}&ret_period={RET_PERIOD}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v4.1/returns/gstr1/summary?action=RETSUM&gstin={GSTIN}&ret_period={RET_PERIOD}';
		$defaultGstr1HsnSummaryEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/data?action=HSNSUM&gstin={GSTIN}&ret_period={RET_PERIOD}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v4.1/returns/gstr1/data?action=HSNSUM&gstin={GSTIN}&ret_period={RET_PERIOD}';
		$defaultGstr1ReturnStatusEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v1.1/returns/status?action=RETSTATUS&gstin={GSTIN}&ret_period={RET_PERIOD}&ref_id={TRANS_ID}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v1.1/returns/status?action=RETSTATUS&gstin={GSTIN}&ret_period={RET_PERIOD}&ref_id={TRANS_ID}';

		$defaultGstr3bRetsumEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/returns/gstr3b?action=RETSUM&ret_period={RETPERIOD}&gstin={GSTIN}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/returns/gstr3b?action=RETSUM&ret_period={RETPERIOD}&gstin={GSTIN}';
		$defaultGstr3bAutoLiabilityEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/returns/gstr3b?action=AUTOLIAB&ret_period={RETPERIOD}&gstin={GSTIN}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/returns/gstr3b?action=AUTOLIAB&ret_period={RETPERIOD}&gstin={GSTIN}';
		$defaultGstr3bLedgerBalanceEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/ledgers?action=BAL&ret_period={RETPERIOD}&gstin={GSTIN}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/ledgers?action=BAL&ret_period={RETPERIOD}&gstin={GSTIN}';
		$defaultSaveGstr3bEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/returns/gstr3b/save'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/returns/gstr3b/save';
		$defaultSubmitGstr3bEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/returns/gstr3b/submit'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/returns/gstr3b/submit';
		$defaultOffsetGstr3bEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/returns/gstr3b/offset'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/returns/gstr3b/offset';
		$defaultFileGstr3bEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v0.3/returns/gstr3b/file?signId={SIGNID}&evcOtp={EVCOTP}'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v0.3/returns/gstr3b/file?signId={SIGNID}&evcOtp={EVCOTP}';
		$defaultGstr2bEndpoint = $this->useSandbox
			? 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v1.0/returns/gstr2b'
			: 'https://gstapi.mygstcafe.com/managed/taxpayerapi/v1.0/returns/gstr2b';

		$this->saveGstr1Endpoint = trim((string) env('gstApi.saveGstr1Endpoint', $defaultSaveEndpoint));
		$this->proceedToFileEndpoint = trim((string) env('gstApi.proceedToFileEndpoint', $defaultProceedEndpoint));
		$this->fileGstr1Endpoint = trim((string) env('gstApi.fileGstr1Endpoint', $defaultFileEndpoint));
		$this->gstr1SummaryEndpoint = trim((string) env('gstApi.gstr1SummaryEndpoint', $defaultGstr1SummaryEndpoint));
		$this->gstr1HsnSummaryEndpoint = trim((string) env('gstApi.gstr1HsnSummaryEndpoint', $defaultGstr1HsnSummaryEndpoint));
		$this->gstr1ReturnStatusEndpoint = trim((string) env('gstApi.gstr1ReturnStatusEndpoint', $defaultGstr1ReturnStatusEndpoint));
		$this->gstr3bRetsumEndpoint = trim((string) env('gstApi.gstr3bRetsumEndpoint', $defaultGstr3bRetsumEndpoint));
		$this->gstr3bAutoLiabilityEndpoint = trim((string) env('gstApi.gstr3bAutoLiabilityEndpoint', $defaultGstr3bAutoLiabilityEndpoint));
		$this->gstr3bLedgerBalanceEndpoint = trim((string) env('gstApi.gstr3bLedgerBalanceEndpoint', $defaultGstr3bLedgerBalanceEndpoint));
		$this->saveGstr3bEndpoint = trim((string) env('gstApi.saveGstr3bEndpoint', $defaultSaveGstr3bEndpoint));
		$this->submitGstr3bEndpoint = trim((string) env('gstApi.submitGstr3bEndpoint', $defaultSubmitGstr3bEndpoint));
		$this->offsetGstr3bEndpoint = trim((string) env('gstApi.offsetGstr3bEndpoint', $defaultOffsetGstr3bEndpoint));
		$this->fileGstr3bEndpoint = trim((string) env('gstApi.fileGstr3bEndpoint', $defaultFileGstr3bEndpoint));
		$this->gstr2bEndpoint = trim((string) env('gstApi.gstr2bEndpoint', $defaultGstr2bEndpoint));
		$this->gstr2bFileNum = max(1, (int) env('gstApi.gstr2bFileNum', 1));
	}

	public function baseUrl(): string
	{
		if ($this->useSandbox && $this->sandboxBaseUrl !== '') {
			return $this->sandboxBaseUrl;
		}

		return $this->productionBaseUrl;
	}
}

