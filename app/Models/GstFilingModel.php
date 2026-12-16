<?php

namespace App\Models;

use CodeIgniter\Model;

class GstFilingModel extends Model
{
    protected $table         = 'gst_filings';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'party_id',
        'return_type',
        'gstin',
        'filing_period',
        'status',
        'provider_status',
        'upload_status',
        'summary_status',
        'proceed_status',
        'otp_status',
        'filed_status',
        'provider_reference',
        'provider_response',
        'provider_error_code',
        'provider_error_message',
        'provider_synced_at',
        'filed_arn',
        'filed_at',
        'return_status',
        'return_status_arn',
        'return_status_filed_at',
        'return_status_verified_at',
        'json_path',
        'retry_count',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get or create a draft filing for the given user + party + return type + period.
     */
    public function getOrCreateDraft(int $userId, int $partyId, string $returnType = 'GSTR1', string $gstin = '', string $filingPeriod = '', bool $reuseDraftFromAnotherPeriod = true): array
    {
        $filing = null;

        // The database enforces uniqueness on user + party + return type + filing period,
        // so prefer that exact match before falling back to any draft lookup.
        if ($filingPeriod !== '') {
            $filing = $this->where('user_id', $userId)
                           ->where('party_id', $partyId)
                           ->where('return_type', $returnType)
                           ->where('filing_period', $filingPeriod)
                           ->first();
        }

        if (! $filing && $reuseDraftFromAnotherPeriod) {
            $filing = $this->where('user_id', $userId)
                           ->where('party_id', $partyId)
                           ->where('return_type', $returnType)
                           ->where('status', 'draft')
                           ->orderBy('updated_at', 'DESC')
                           ->first();
        }

        if ($filing) {
            $updates = [];
            if ($gstin !== '' && ($filing['gstin'] ?? '') === '') {
                $updates['gstin'] = $gstin;
            }
            if ($filingPeriod !== '' && ($filing['filing_period'] ?? '') === '') {
                $updates['filing_period'] = $filingPeriod;
            }
            if ($updates !== []) {
                $this->update($filing['id'], $updates);
                $filing = array_merge($filing, $updates);
            }
            return $filing;
        }

        $this->insert([
            'user_id'       => $userId,
            'party_id'      => $partyId,
            'return_type'   => $returnType,
            'gstin'         => $gstin,
            'filing_period' => $filingPeriod,
            'status'        => 'draft',
        ]);

        return $this->find($this->getInsertID());
    }

    /**
     * Get a filing by ID, verifying ownership.
     */
    public function getFilingForUser(int $filingId, int $userId): ?array
    {
        return $this->where('id', $filingId)
                    ->where('user_id', $userId)
                    ->first();
    }

    public function getFilingsForPartyPeriods(int $userId, int $partyId, array $periods): array
    {
        $periods = array_values(array_unique(array_filter($periods, static fn($period): bool => is_string($period) && preg_match('/^(0[1-9]|1[0-2])\d{4}$/D', $period) === 1)));
        if ($userId <= 0 || $partyId <= 0 || $periods === []) {
            return [];
        }

        return $this->where('user_id', $userId)
            ->where('party_id', $partyId)
            ->whereIn('filing_period', $periods)
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Update meta fields (gstin, filing_period) on a filing.
     */
    public function updateMeta(int $filingId, string $gstin, string $filingPeriod): array
    {
        $current = $this->find($filingId);
        if (! is_array($current)) {
            return [
                'success' => false,
                'message' => 'GST filing not found.',
            ];
        }

        $existing = $this->where('user_id', (int) ($current['user_id'] ?? 0))
                         ->where('party_id', (int) ($current['party_id'] ?? 0))
                         ->where('return_type', (string) ($current['return_type'] ?? 'GSTR1'))
                         ->where('filing_period', $filingPeriod)
                         ->where('id !=', $filingId)
                         ->first();

        if (is_array($existing)) {
            $updates = [];
            if ($gstin !== '' && ($existing['gstin'] ?? '') !== $gstin) {
                $updates['gstin'] = $gstin;
            }

            if ($updates !== []) {
                $this->update((int) $existing['id'], $updates);
            }

            return [
                'success' => true,
                'message' => 'Existing filing loaded for the selected period.',
                'filing' => $this->find((int) $existing['id']),
                'reused' => true,
            ];
        }

        $ok = $this->update($filingId, [
            'gstin'         => $gstin,
            'filing_period' => $filingPeriod,
        ]);

        return [
            'success' => $ok,
            'message' => $ok ? 'Meta saved.' : 'Failed to save GST filing meta.',
            'filing' => $ok ? $this->find($filingId) : null,
            'reused' => false,
        ];
    }

    public function updateProviderState(int $filingId, array $data): bool
    {
        $updates = array_intersect_key($data, array_flip($this->allowedFields));
        if ($updates === []) {
            return false;
        }

        return $this->update($filingId, $updates);
    }
}
