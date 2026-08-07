<?php

namespace App\Models;

use CodeIgniter\Model;

class ItrFilingModel extends Model
{
    protected $table         = 'itr_filings';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'party_id',
        'financial_year',
        'assessment_year',
        'status',
        'current_step',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get or create a draft filing for the given user.
     * Returns the existing draft if one exists, otherwise creates a new one.
     */
    public function getOrCreateDraft(int $userId, ?int $partyId = null): array
    {
        $builder = $this->where('user_id', $userId)
                        ->where('status', 'draft');

        if ($partyId !== null && $partyId > 0) {
            $builder->where('party_id', $partyId);
        }

        $filing = $builder->orderBy('updated_at', 'DESC')
                          ->first();

        if ($filing) {
            return $filing;
        }

        $payload = [
            'user_id' => $userId,
            'status'  => 'draft',
        ];

        if ($partyId !== null && $partyId > 0) {
            $payload['party_id'] = $partyId;
        }

        $this->insert($payload);

        return $this->find($this->getInsertID());
    }

    /**
     * Get a specific filing by ID, verifying ownership.
     */
    public function getFilingForUser(int $filingId, int $userId): ?array
    {
        return $this->where('id', $filingId)
                    ->where('user_id', $userId)
                    ->first();
    }

    /**
     * Get the most recent submitted or completed filing for the given user.
     */
    public function getLatestFinalizedFilingForUser(int $userId): ?array
    {
        return $this->where('user_id', $userId)
                    ->whereIn('status', ['submitted', 'completed'])
                    ->orderBy('updated_at', 'DESC')
                    ->first();
    }

    /**
     * Update the current step tracker for a filing.
     */
    public function updateCurrentStep(int $filingId, string $step): bool
    {
        return $this->update($filingId, ['current_step' => $step]);
    }

    /**
     * Update the financial year on the filing record.
     */
    public function updateFinancialYear(int $filingId, string $fy, string $ay): bool
    {
        return $this->update($filingId, [
            'financial_year'  => $fy,
            'assessment_year' => $ay,
        ]);
    }

    /**
     * Save step data (upsert: insert or update).
     */
    public function saveStepData(int $filingId, string $stepKey, array $data): bool
    {
        $db = \Config\Database::connect();
        $existing = $db->table('itr_filing_data')
                       ->where('filing_id', $filingId)
                       ->where('step_key', $stepKey)
                       ->get()
                       ->getRowArray();

        $now = date('Y-m-d H:i:s');

        if ($existing) {
            return $db->table('itr_filing_data')
                      ->where('id', $existing['id'])
                      ->update([
                          'data'       => json_encode($data),
                          'updated_at' => $now,
                      ]);
        }

        return $db->table('itr_filing_data')
                  ->insert([
                      'filing_id'  => $filingId,
                      'step_key'   => $stepKey,
                      'data'       => json_encode($data),
                      'created_at' => $now,
                      'updated_at' => $now,
                  ]);
    }

    /**
     * Get step data for a filing.
     * Returns the decoded array or null if no data saved yet.
     */
    public function getStepData(int $filingId, string $stepKey): ?array
    {
        $row = \Config\Database::connect()
            ->table('itr_filing_data')
            ->where('filing_id', $filingId)
            ->where('step_key', $stepKey)
            ->get()
            ->getRowArray();

        if (! $row) {
            return null;
        }

        $decoded = json_decode($row['data'], true);
        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Get all step data for a filing (for summary/computation).
     * Returns associative array keyed by step_key.
     */
    public function getAllStepData(int $filingId): array
    {
        $rows = \Config\Database::connect()
            ->table('itr_filing_data')
            ->where('filing_id', $filingId)
            ->get()
            ->getResultArray();

        $result = [];
        foreach ($rows as $row) {
            $decoded = json_decode($row['data'], true);
            $result[$row['step_key']] = is_array($decoded) ? $decoded : [];
        }

        return $result;
    }

    /**
     * Get all completed step keys for a filing.
     */
    public function getCompletedSteps(int $filingId): array
    {
        $rows = \Config\Database::connect()
            ->table('itr_filing_data')
            ->select('step_key')
            ->where('filing_id', $filingId)
            ->get()
            ->getResultArray();

        return array_column($rows, 'step_key');
    }

    /**
     * Mark a filing as submitted.
     */
    public function submitFiling(int $filingId): bool
    {
        return $this->update($filingId, ['status' => 'submitted']);
    }

    /**
     * Get all filings for a user.
     */
    public function getUserFilings(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('updated_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get all filings for a specific party, scoped to the current user.
     */
    public function getPartyFilings(int $userId, int $partyId): array
    {
        return $this->where('user_id', $userId)
                    ->where('party_id', $partyId)
                    ->orderBy('updated_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get aggregate filing stats for a user (for dashboard KPI cards).
     */
    public function getFilingStats(int $userId): array
    {
        $all = $this->where('user_id', $userId)->findAll();

        $stats = ['total' => 0, 'draft' => 0, 'submitted' => 0, 'completed' => 0];
        foreach ($all as $f) {
            $stats['total']++;
            $status = $f['status'] ?? 'draft';
            if (isset($stats[$status])) {
                $stats[$status]++;
            }
        }

        return $stats;
    }

    /**
     * Get recent activity events derived from filing data (for dashboard timeline).
     * Returns last N events from itr_filing_data updates + filing creation/submission.
     */
    public function getRecentActivity(int $userId, int $limit = 5): array
    {
        $db = \Config\Database::connect();
        $events = [];

        // Filing-level events (created / submitted)
        $filings = $this->where('user_id', $userId)
                        ->orderBy('updated_at', 'DESC')
                        ->findAll();

        foreach ($filings as $f) {
            if ($f['status'] === 'submitted' || $f['status'] === 'completed') {
                $events[] = [
                    'icon'    => 'bi-check-circle-fill',
                    'color'   => '#2ecc71',
                    'text'    => 'ITR filing ' . ($f['financial_year'] ?: '') . ' ' . $f['status'],
                    'time'    => $f['updated_at'],
                ];
            }
            $events[] = [
                'icon'    => 'bi-file-earmark-plus',
                'color'   => '#3498db',
                'text'    => 'Started ITR filing' . ($f['financial_year'] ? ' for ' . $f['financial_year'] : ''),
                'time'    => $f['created_at'],
            ];
        }

        // Step-level events (last saved steps)
        $filingIds = array_column($filings, 'id');
        if (! empty($filingIds)) {
            $stepRows = $db->table('itr_filing_data')
                           ->whereIn('filing_id', $filingIds)
                           ->orderBy('updated_at', 'DESC')
                           ->limit($limit * 2)
                           ->get()
                           ->getResultArray();

            $stepLabels = [
                'income_source'     => 'Income source selection',
                'financial'         => 'Financial details',
                'basic'             => 'Basic details',
                'address'           => 'Address details',
                'salary'            => 'Salary details',
                'house_property'    => 'House property details',
                'presumptive'       => 'Presumptive income',
                'other_income'      => 'Other income sources',
                'deduction'         => 'Deductions',
                'bank'              => 'Bank details',
                'prepaid_taxes'     => 'Prepaid taxes',
                'extra'             => 'Extra details',
                'computation'       => 'Tax computation',
                'summary'           => 'Filing summary',
            ];

            foreach ($stepRows as $row) {
                $label = $stepLabels[$row['step_key']] ?? ucfirst(str_replace('_', ' ', $row['step_key']));
                $events[] = [
                    'icon'  => 'bi-pencil-square',
                    'color' => '#e67e22',
                    'text'  => 'Saved ' . $label,
                    'time'  => $row['updated_at'],
                ];
            }
        }

        // Sort by time descending and take limit
        usort($events, fn($a, $b) => strtotime($b['time']) - strtotime($a['time']));

        return array_slice($events, 0, $limit);
    }
}
