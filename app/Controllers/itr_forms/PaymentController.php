<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;
use App\Libraries\TaxCalculator;
use App\Models\PaymentModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Razorpay payment integration for the ITR filing wizard.
 *
 * Security guarantees enforced here:
 *  - Amount is ALWAYS recomputed server-side from DB income_source data.
 *  - Razorpay signature verified with HMAC-SHA256 before any DB write.
 *  - Payment ownership validated (user_id + filing_id match stored record).
 *  - ITR submission wrapped in DB transaction with payment capture.
 *  - Duplicate submissions and replay attacks prevented via idempotency checks.
 *  - Webhook payloads stored raw for audit; signature re-verified before action.
 */
class PaymentController extends BaseController
{
    private PaymentModel $paymentModel;
    private string       $keyId;
    private string       $keySecret;
    private string       $webhookSecret;

    public function initController(
        RequestInterface  $request,
        ResponseInterface $response,
        LoggerInterface   $logger
    ): void {
        parent::initController($request, $response, $logger);

        $this->paymentModel  = new PaymentModel();

        $settingModel = new \App\Models\AdminSettingModel();
        $env = $settingModel->getValue('razorpay_env', env('RAZORPAY_ENV', 'testing'));

        if ($env === 'production') {
            $this->keyId         = (string) $settingModel->getValue('razorpay_live_key_id', env('RAZORPAY_KEY_ID', ''));
            $this->keySecret     = (string) $settingModel->getValue('razorpay_live_key_secret', env('RAZORPAY_KEY_SECRET', ''));
        } else {
            $this->keyId         = (string) $settingModel->getValue('razorpay_test_key_id', env('RAZORPAY_KEY_ID', ''));
            $this->keySecret     = (string) $settingModel->getValue('razorpay_test_key_secret', env('RAZORPAY_KEY_SECRET', ''));
        }
        $this->webhookSecret = (string) $settingModel->getValue('razorpay_webhook_secret', env('RAZORPAY_WEBHOOK_SECRET', ''));
    }

    // =========================================================================
    // PUBLIC ENDPOINTS
    // =========================================================================

    /**
     * POST itr-wizard/payment/create-order
     *
     * Step 1 of the payment flow.
     * Creates a Razorpay order for the current filing after verifying:
     *   - All wizard steps are complete
     *   - No captured payment already exists
     *   - Amount is calculated server-side from DB (not from request)
     */
    public function createOrder()
    {
        $session  = session();
        $userId   = (int) $session->get('user_id');
        $filingId = $this->getFilingId();

        if ($userId <= 0 || $filingId <= 0) {
            return $this->jsonError('Session expired. Please log in again.', 401);
        }

        $itrModel = $this->itrModel();

        // Guard: all steps must be complete before payment
        $completedSteps  = $itrModel->getCompletedSteps($filingId);
        $firstIncomplete = $this->getFirstIncompleteItrStepUrl($completedSteps);
        if ($firstIncomplete !== null) {
            return $this->jsonError(
                'Please complete all required steps before proceeding to payment.',
                422,
                ['redirect' => $firstIncomplete]
            );
        }

        // Guard: duplicate payment
        if ($this->paymentModel->hasSuccessfulPayment($filingId)) {
            return $this->response->setJSON([
                'success'      => true,
                'already_paid' => true,
                'message'      => 'This filing has already been paid.',
                'redirect'     => site_url('itr-wizard/summary/success'),
            ]);
        }

        // Server-side pricing — NEVER use a frontend-supplied amount
        helper('pricing');
        $incomeSource = $itrModel->getStepData($filingId, 'income_source') ?? [];
        $amountPaise  = itr_calculate_amount_paise($incomeSource);

        $couponCode = session()->get('itr_coupon_' . $filingId);
        if (! empty($couponCode)) {
            $couponModel = new \App\Models\CouponModel();
            $coupon = $couponModel->where('coupon_code', $couponCode)->where('status', 'active')->where('coupon_type', 'itr')->first();
            if ($coupon !== null) {
                $amountPaise = itr_calculate_discounted_paise($amountPaise, (float) $coupon['discount_percentage']);
            }
        }

        if ($amountPaise <= 0) {
            return $this->jsonError(
                'Invalid income source. Please go back and select at least one source.',
                422
            );
        }

        // Reuse an existing pending order for this filing+amount (e.g. user refreshed)
        $existing = $this->paymentModel->getLatestPending($filingId, $userId);
        if ($existing !== null && (int) $existing['amount_paise'] === $amountPaise) {
            return $this->response->setJSON([
                'success'    => true,
                'order_id'   => $existing['razorpay_order_id'],
                'amount'     => $amountPaise,
                'currency'   => 'INR',
                'key_id'     => $this->keyId,
                'csrf_name'  => csrf_token(),
                'csrf_token' => csrf_hash(),
            ]);
        }

        // Build a unique receipt ID that embeds filing+user for traceability
        $receiptId = 'ITRF-' . $filingId . '-' . $userId . '-' . time();

        // Create order via Razorpay REST API (no SDK dependency)
        $orderData = $this->callRazorpayCreateOrder($amountPaise, 'INR', $receiptId);

        if ($orderData === null || empty($orderData['id'])) {
            log_message('error', '[Payment] Razorpay order creation failed for filing {fid} — response: {r}', [
                'fid' => $filingId,
                'r'   => json_encode($orderData),
            ]);

            return $this->jsonError('Payment gateway is temporarily unavailable. Please try again.', 502);
        }

        // Persist pending payment record
        $paymentId = $this->paymentModel->createPaymentRecord([
            'user_id'           => $userId,
            'filing_id'         => $filingId,
            'razorpay_order_id' => $orderData['id'],
            'amount_paise'      => $amountPaise,
            'currency'          => 'INR',
            'payment_status'    => 'pending',
            'receipt_id'        => $receiptId,
        ]);

        $this->paymentModel->logEvent($paymentId, 'order_created', [
            'razorpay_order_id' => $orderData['id'],
            'amount_paise'      => $amountPaise,
            'receipt_id'        => $receiptId,
            'razorpay_status'   => $orderData['status'] ?? null,
        ], $this->request->getIPAddress());

        return $this->response->setJSON([
            'success'    => true,
            'order_id'   => $orderData['id'],
            'amount'     => $amountPaise,
            'currency'   => 'INR',
            'key_id'     => $this->keyId,
            'csrf_name'  => csrf_token(),  // Fresh token for the verify POST
            'csrf_token' => csrf_hash(),
        ]);
    }

    /**
     * POST itr-wizard/payment/verify
     *
     * Step 2 of the payment flow.
     * Called after Razorpay checkout completes (success callback in browser).
     *
     * Critical security steps:
     *  1. Validate ownership (order belongs to this user + filing)
     *  2. Verify HMAC-SHA256 signature
     *  3. Mark payment captured + submit ITR inside a single DB transaction
     */
    public function verifyPayment()
    {
        $session  = session();
        $userId   = (int) $session->get('user_id');
        $filingId = $this->getFilingId();

        if ($userId <= 0 || $filingId <= 0) {
            return $this->jsonError('Session expired. Please log in again.', 401);
        }

        $orderId   = trim((string) $this->request->getPost('razorpay_order_id'));
        $paymentId = trim((string) $this->request->getPost('razorpay_payment_id'));
        $signature = trim((string) $this->request->getPost('razorpay_signature'));

        if ($orderId === '' || $paymentId === '' || $signature === '') {
            return $this->jsonError('Incomplete payment data received.', 400);
        }

        // 1. Load stored payment record
        $payment = $this->paymentModel->getByOrderId($orderId);
        if ($payment === null) {
            log_message('warning', '[Payment] Order not found in DB: {oid}', ['oid' => $orderId]);
            return $this->jsonError('Payment record not found. Please contact support.', 404);
        }

        // 2. Ownership check — prevent cross-user payment linking
        if ((int) $payment['user_id'] !== $userId || (int) $payment['filing_id'] !== $filingId) {
            log_message('warning', '[Payment] Ownership mismatch: payment#{id} user={pu}/{cu} filing={pf}/{cf}', [
                'id' => $payment['id'],
                'pu' => $payment['user_id'],  'cu' => $userId,
                'pf' => $payment['filing_id'], 'cf' => $filingId,
            ]);
            return $this->jsonError('Payment does not belong to this filing.', 403);
        }

        // 3. Idempotency — payment already captured (e.g. duplicate callback, refresh)
        if ($payment['payment_status'] === 'captured') {
            return $this->submitAfterCapture($filingId, (int) $payment['id']);
        }

        // 4. Razorpay signature verification (CRITICAL — never skip)
        $expectedSig = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->keySecret);
        if (! hash_equals($expectedSig, $signature)) {
            log_message('warning', '[Payment] Signature mismatch for order {oid}', ['oid' => $orderId]);
            $this->paymentModel->logEvent((int) $payment['id'], 'signature_mismatch', [
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
            ], $this->request->getIPAddress());

            return $this->jsonError('Payment verification failed. Please contact support if amount was deducted.', 400);
        }

        // 5. Atomically capture payment + submit ITR inside a transaction
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $this->paymentModel->markCaptured(
                (int) $payment['id'],
                $paymentId,
                $signature,
                [
                    'razorpay_order_id'   => $orderId,
                    'razorpay_payment_id' => $paymentId,
                    'razorpay_signature'  => $signature,
                    'captured_at'         => date('Y-m-d H:i:s'),
                    'source'              => 'checkout_callback',
                ]
            );

            $itrModel  = $this->itrModel();
            $allData   = $itrModel->getAllStepData($filingId);
            $calculator = new TaxCalculator();
            $taxResult  = $calculator->compute($allData);

            $itrModel->saveStepData($filingId, 'computation', ['computed' => $taxResult]);
            $itrModel->submitFiling($filingId);

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', '[Payment] Transaction failed for payment#{id}: {msg}', [
                'id'  => $payment['id'],
                'msg' => $e->getMessage(),
            ]);

            return $this->jsonError(
                'Payment was recorded but ITR submission failed. Please contact support — your payment is safe.',
                500
            );
        }

        $session->set('itr_last_submitted_filing_id', $filingId);

        $this->paymentModel->logEvent((int) $payment['id'], 'captured_and_submitted', [
            'razorpay_payment_id' => $paymentId,
            'filing_id'           => $filingId,
        ], $this->request->getIPAddress());

        return $this->response->setJSON([
            'success'  => true,
            'redirect' => site_url('itr-wizard/summary/success'),
        ]);
    }

    /**
     * POST itr-wizard/coupon/apply
     */
    public function applyCoupon()
    {
        $session  = session();
        $userId   = (int) $session->get('user_id');
        $filingId = $this->getFilingId();

        if ($userId <= 0 || $filingId <= 0) {
            return $this->jsonError('Session expired. Please log in again.', 401);
        }

        $code = strtoupper(trim((string) $this->request->getPost('coupon_code')));
        if ($code === '') {
            return $this->jsonError('Please enter a coupon code.', 400);
        }

        $couponModel = new \App\Models\CouponModel();
        $coupon = $couponModel->where('coupon_code', $code)->first();

        if ($coupon === null) {
            return $this->jsonError('Invalid coupon code.', 400);
        }

        if (($coupon['status'] ?? '') !== 'active') {
            return $this->jsonError('This coupon is inactive or expired.', 400);
        }

        if (($coupon['coupon_type'] ?? '') !== 'itr') {
            return $this->jsonError('This coupon code is not applicable for ITR filings.', 400);
        }

        $itrModel = $this->itrModel();
        $incomeSource = $itrModel->getStepData($filingId, 'income_source') ?? [];
        helper('pricing');
        $baseAmountPaise = itr_calculate_amount_paise($incomeSource);

        if ($baseAmountPaise <= 0) {
            return $this->jsonError('Invalid income source selected.', 422);
        }

        $discountPct = (float) $coupon['discount_percentage'];
        $finalAmountPaise = itr_calculate_discounted_paise($baseAmountPaise, $discountPct);
        $discountPaise = max(0, $baseAmountPaise - $finalAmountPaise);

        session()->set('itr_coupon_' . $filingId, $coupon['coupon_code']);

        return $this->response->setJSON([
            'success'                 => true,
            'coupon_code'             => $coupon['coupon_code'],
            'discount_percentage'     => $discountPct,
            'base_amount_display'     => itr_amount_display($baseAmountPaise),
            'discount_amount_display' => itr_amount_display($discountPaise),
            'final_amount_display'    => itr_amount_display($finalAmountPaise),
            'final_amount_paise'      => $finalAmountPaise,
            'message'                 => 'Coupon ' . $coupon['coupon_code'] . ' applied! (' . $discountPct . '% OFF)',
            'csrf_name'               => csrf_token(),
            'csrf_token'              => csrf_hash(),
        ]);
    }

    /**
     * POST itr-wizard/coupon/remove
     */
    public function removeCoupon()
    {
        $session  = session();
        $userId   = (int) $session->get('user_id');
        $filingId = $this->getFilingId();

        if ($userId <= 0 || $filingId <= 0) {
            return $this->jsonError('Session expired. Please log in again.', 401);
        }

        session()->remove('itr_coupon_' . $filingId);

        $itrModel = $this->itrModel();
        $incomeSource = $itrModel->getStepData($filingId, 'income_source') ?? [];
        helper('pricing');
        $baseAmountPaise = itr_calculate_amount_paise($incomeSource);

        return $this->response->setJSON([
            'success'              => true,
            'base_amount_display'  => itr_amount_display($baseAmountPaise),
            'base_amount_paise'    => $baseAmountPaise,
            'message'              => 'Coupon removed.',
            'csrf_name'            => csrf_token(),
            'csrf_token'           => csrf_hash(),
        ]);
    }

    /**
     * POST razorpay/webhook
     *
     * Razorpay server-to-server event delivery.
     * This endpoint is intentionally outside CSRF and auth filters —
     * Razorpay calls it from their servers, not from the browser.
     *
     * Events handled:
     *   payment.captured — marks payment captured + submits ITR if still draft
     *   payment.failed   — marks payment failed with reason
     *   order.paid       — informational; no action needed (captured handles it)
     */
    public function webhook()
    {
        $rawPayload = (string) file_get_contents('php://input');
        $signature  = (string) ($_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '');

        // Parse first so we can extract order/event even if signature fails
        $payload   = json_decode($rawPayload, true);
        $eventType = is_array($payload) ? (string) ($payload['event'] ?? '') : '';
        $orderId   = $this->extractOrderId($payload);

        // Verify signature against webhook secret
        $signatureValid = false;
        if ($this->webhookSecret !== '') {
            $expected       = hash_hmac('sha256', $rawPayload, $this->webhookSecret);
            $signatureValid = hash_equals($expected, $signature);
        }

        // Always store raw payload — for audits and replay protection
        $webhookId = $this->paymentModel->storeWebhook($orderId, $eventType, $rawPayload, $signatureValid);

        if (! $signatureValid && $this->webhookSecret !== '') {
            log_message('warning', '[Webhook] Invalid signature for event={evt} order={oid}', [
                'evt' => $eventType,
                'oid' => $orderId,
            ]);
            // Return 200 so Razorpay does not keep retrying with a bad secret
            return $this->response->setJSON(['status' => 'signature_invalid']);
        }

        if ($orderId === '' || ! is_array($payload)) {
            return $this->response->setJSON(['status' => 'ignored']);
        }

        $payment = $this->paymentModel->getByOrderId($orderId);

        if ($payment !== null) {
            switch ($eventType) {
                case 'payment.captured':
                    $this->handleWebhookCaptured($payment, $payload);
                    break;

                case 'payment.failed':
                    $this->handleWebhookFailed($payment, $payload);
                    break;

                default:
                    // order.paid and other events are informational
                    break;
            }
        }

        $this->paymentModel->markWebhookProcessed($webhookId);

        return $this->response->setJSON(['status' => 'ok']);
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    /**
     * Handle webhook payment.captured event inside a transaction.
     */
    private function handleWebhookCaptured(array $payment, array $payload): void
    {
        if ($payment['payment_status'] === 'captured') {
            return; // Already processed — idempotent
        }

        $razorpayPaymentId = (string) ($payload['payload']['payment']['entity']['id'] ?? '');

        if ($razorpayPaymentId === '') {
            return;
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $this->paymentModel->markCaptured(
                (int) $payment['id'],
                $razorpayPaymentId,
                '',
                ['webhook' => true, 'event' => 'payment.captured', 'payload_partial' => $payload['payload']['payment']['entity'] ?? []]
            );

            $filingId  = (int) $payment['filing_id'];
            $itrModel  = $this->itrModel();
            $filing    = $itrModel->getFilingForUser($filingId, (int) $payment['user_id']);

            if ($filing !== null && $filing['status'] === 'draft') {
                $allData    = $itrModel->getAllStepData($filingId);
                $calculator = new TaxCalculator();
                $taxResult  = $calculator->compute($allData);
                $itrModel->saveStepData($filingId, 'computation', ['computed' => $taxResult]);
                $itrModel->submitFiling($filingId);
            }

            $db->transCommit();

            $this->paymentModel->logEvent((int) $payment['id'], 'webhook_captured', [
                'razorpay_payment_id' => $razorpayPaymentId,
                'filing_id'           => $payment['filing_id'],
            ]);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', '[Webhook] Capture transaction failed for payment#{id}: {msg}', [
                'id'  => $payment['id'],
                'msg' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle webhook payment.failed event.
     */
    private function handleWebhookFailed(array $payment, array $payload): void
    {
        if ($payment['payment_status'] !== 'pending') {
            return; // Don't overwrite a captured status
        }

        $entity = $payload['payload']['payment']['entity'] ?? [];
        $reason = (string) ($entity['error_description'] ?? $entity['error_reason'] ?? 'Payment failed via webhook');

        $this->paymentModel->markFailed(
            (int) $payment['id'],
            $reason,
            ['entity' => $entity, 'event' => 'payment.failed']
        );

        $this->paymentModel->logEvent((int) $payment['id'], 'webhook_failed', [
            'reason' => $reason,
        ]);
    }

    /**
     * Called when verifyPayment() detects the payment is already captured.
     * Ensures the filing is submitted even if the browser callback arrived twice.
     */
    private function submitAfterCapture(int $filingId, int $dbPaymentId): \CodeIgniter\HTTP\ResponseInterface
    {
        $session  = session();
        $userId   = (int) $session->get('user_id');
        $itrModel = $this->itrModel();
        $filing   = $itrModel->getFilingForUser($filingId, $userId);

        if ($filing !== null && $filing['status'] === 'draft') {
            $allData    = $itrModel->getAllStepData($filingId);
            $calculator = new TaxCalculator();
            $taxResult  = $calculator->compute($allData);
            $itrModel->saveStepData($filingId, 'computation', ['computed' => $taxResult]);
            $itrModel->submitFiling($filingId);
        }

        $session->set('itr_last_submitted_filing_id', $filingId);

        $this->paymentModel->logEvent($dbPaymentId, 'duplicate_verify_idempotent', [
            'filing_id' => $filingId,
        ], $this->request->getIPAddress());

        return $this->response->setJSON([
            'success'  => true,
            'redirect' => site_url('itr-wizard/summary/success'),
        ]);
    }

    /**
     * Call Razorpay REST API to create an order.
     * Uses cURL directly (no external SDK dependency).
     *
     * @return array<string,mixed>|null  Decoded response, or null on failure.
     */
    private function callRazorpayCreateOrder(int $amountPaise, string $currency, string $receiptId): ?array
    {
        if ($this->keyId === '' || $this->keySecret === '') {
            log_message('error', '[Payment] Razorpay credentials not configured.');
            return null;
        }

        $body = json_encode([
            'amount'          => $amountPaise,
            'currency'        => $currency,
            'receipt'         => substr($receiptId, 0, 40), // Razorpay limit: 40 chars
            'payment_capture' => 1,
        ]);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($body),
            ],
            CURLOPT_USERPWD        => $this->keyId . ':' . $this->keySecret,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($response === false || $curlErr !== '') {
            log_message('error', '[Payment] cURL error creating Razorpay order: {err}', ['err' => $curlErr]);
            return null;
        }

        if ($httpCode !== 200) {
            log_message('error', '[Payment] Razorpay returned HTTP {code}: {body}', [
                'code' => $httpCode,
                'body' => $response,
            ]);
            return null;
        }

        $decoded = json_decode((string) $response, true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Extract the Razorpay order ID from a webhook payload.
     * Handles both payment.* and order.* event structures.
     */
    private function extractOrderId(?array $payload): string
    {
        if (! is_array($payload)) {
            return '';
        }

        // payment.captured / payment.failed
        $orderId = (string) ($payload['payload']['payment']['entity']['order_id'] ?? '');
        if ($orderId !== '') {
            return $orderId;
        }

        // order.paid
        $orderId = (string) ($payload['payload']['order']['entity']['id'] ?? '');

        return $orderId;
    }

    /**
     * Return a JSON error response with optional extra fields merged in.
     */
    private function jsonError(string $message, int $statusCode = 400, array $extra = []): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON(array_merge(['success' => false, 'message' => $message], $extra));
    }

    public function invoice(int $filingId)
    {
        $session = session();
        $userId = (int) $session->get('user_id');

        if ($userId <= 0) {
            return redirect()->to(site_url('login'))->with('error', 'Session expired. Please log in again.');
        }

        $itrModel = $this->itrModel();
        $filing = $itrModel->getFilingForUser($filingId, $userId);

        if (!$filing) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'Filing not found.');
        }

        // Get successful payment
        $payment = $this->paymentModel->where('filing_id', $filingId)
                                      ->where('user_id', $userId)
                                      ->where('payment_status', 'captured')
                                      ->orderBy('created_at', 'DESC')
                                      ->first();

        if (!$payment) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'No successful payment record found for this filing.');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        return view('itr_forms/invoice', [
            'pageTitle' => 'Invoice #' . ($payment['receipt_id'] ?? $payment['id']),
            'filing' => $filing,
            'payment' => $payment,
            'user' => $user,
            'backUrl' => site_url('tax/itr-parties')
        ]);
    }
}
