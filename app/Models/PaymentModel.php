<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table             = 'itr_payments';
    protected $primaryKey        = 'id';
    protected $useAutoIncrement  = true;
    protected $returnType        = 'array';
    protected $useTimestamps     = true;
    protected $createdField      = 'created_at';
    protected $updatedField      = 'updated_at';
    protected $allowedFields     = [
        'user_id',
        'filing_id',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'amount_paise',
        'currency',
        'payment_status',
        'receipt_id',
        'failure_reason',
        'raw_response',
    ];

    // -------------------------------------------------------------------------
    // WRITE
    // -------------------------------------------------------------------------

    public function createPaymentRecord(array $data): int
    {
        $this->insert($data);

        return (int) $this->getInsertID();
    }

    public function markCaptured(int $id, string $razorpayPaymentId, string $signature, array $rawResponse): bool
    {
        return $this->update($id, [
            'razorpay_payment_id' => $razorpayPaymentId,
            'razorpay_signature'  => $signature,
            'payment_status'      => 'captured',
            'raw_response'        => json_encode($rawResponse),
        ]);
    }

    public function markFailed(int $id, string $reason, array $rawResponse = []): bool
    {
        return $this->update($id, [
            'payment_status' => 'failed',
            'failure_reason' => $reason,
            'raw_response'   => json_encode($rawResponse),
        ]);
    }

    public function markCancelled(int $id): bool
    {
        return $this->update($id, ['payment_status' => 'cancelled']);
    }

    // -------------------------------------------------------------------------
    // READ
    // -------------------------------------------------------------------------

    public function getByOrderId(string $orderId): ?array
    {
        return $this->where('razorpay_order_id', $orderId)->first();
    }

    public function getByFilingId(int $filingId, int $userId): array
    {
        return $this->where('filing_id', $filingId)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function hasSuccessfulPayment(int $filingId): bool
    {
        return $this->where('filing_id', $filingId)
            ->where('payment_status', 'captured')
            ->countAllResults() > 0;
    }

    /**
     * Return the most recent pending order for this user+filing, or null.
     * Used to avoid creating duplicate Razorpay orders.
     */
    public function getLatestPending(int $filingId, int $userId): ?array
    {
        return $this->where('filing_id', $filingId)
            ->where('user_id', $userId)
            ->where('payment_status', 'pending')
            ->orderBy('created_at', 'DESC')
            ->first();
    }

    // -------------------------------------------------------------------------
    // AUDIT LOGGING
    // -------------------------------------------------------------------------

    /**
     * Append an event to the immutable payment_logs table.
     */
    public function logEvent(int $paymentId, string $event, array $data = [], string $ipAddress = ''): void
    {
        \Config\Database::connect()->table('payment_logs')->insert([
            'payment_id' => $paymentId,
            'event'      => $event,
            'data'       => json_encode($data),
            'ip_address' => $ipAddress,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // -------------------------------------------------------------------------
    // WEBHOOK STORE
    // -------------------------------------------------------------------------

    /**
     * Persist a raw webhook payload for idempotency checks and replay protection.
     *
     * @return int  Inserted webhook row ID
     */
    public function storeWebhook(
        string $orderId,
        string $eventType,
        string $rawPayload,
        bool   $signatureValid
    ): int {
        $db = \Config\Database::connect();

        $db->table('payment_webhooks')->insert([
            'razorpay_order_id' => $orderId !== '' ? $orderId : null,
            'event_type'        => $eventType,
            'payload'           => $rawPayload,
            'signature_valid'   => $signatureValid ? 1 : 0,
            'processed'         => 0,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        return (int) $db->insertID();
    }

    public function markWebhookProcessed(int $webhookId): void
    {
        \Config\Database::connect()
            ->table('payment_webhooks')
            ->where('id', $webhookId)
            ->update(['processed' => 1]);
    }
}
