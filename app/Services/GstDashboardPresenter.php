<?php

namespace App\Services;

class GstDashboardPresenter
{
    public function buildGstr2bOverview(array $dataset): array
    {
        $b2b = $this->normalizeRows($dataset['b2b'] ?? []);
        $cdnr = $this->normalizeRows($dataset['cdnr'] ?? []);
        $creditNotes = $this->normalizeRows($dataset['credit_notes'] ?? []);
        $debitNotes = $this->normalizeRows($dataset['debit_notes'] ?? []);
        $imports = $this->normalizeRows($dataset['imports'] ?? []);
        $summary = is_array($dataset['summary'] ?? null) ? $dataset['summary'] : [];

        $supplierOverview = $this->buildSupplierOverview($b2b, $cdnr);
        $monthlyTrend = $this->buildMonthlyTrend($b2b, $cdnr, $imports);
        $supplierDistribution = $this->buildSupplierDistribution($supplierOverview);

        return [
            'summary' => $summary,
            'hasData' => $b2b !== [] || $cdnr !== [] || $creditNotes !== [] || $debitNotes !== [] || $imports !== [],
            'summaryCards' => [
                ['label' => 'Total invoices', 'value' => $summary['total_invoices'] ?? count($b2b), 'tone' => 'blue', 'icon' => 'bi-receipt'],
                ['label' => 'Taxable amount', 'value' => $summary['total_taxable_amount'] ?? ($this->sum($b2b, 'taxable_value') + $this->sum($cdnr, 'taxable_value') + $this->sum($imports, 'taxable_value')), 'tone' => 'teal', 'icon' => 'bi-cash-stack', 'format' => 'money'],
                ['label' => 'Total CGST', 'value' => $summary['total_cgst'] ?? ($this->sum($b2b, 'cgst') + $this->sum($cdnr, 'cgst')), 'tone' => 'indigo', 'icon' => 'bi-bank', 'format' => 'money'],
                ['label' => 'Total SGST', 'value' => $summary['total_sgst'] ?? ($this->sum($b2b, 'sgst') + $this->sum($cdnr, 'sgst')), 'tone' => 'violet', 'icon' => 'bi-buildings', 'format' => 'money'],
                ['label' => 'Total IGST', 'value' => $summary['total_igst'] ?? ($this->sum($b2b, 'igst') + $this->sum($cdnr, 'igst') + $this->sum($imports, 'igst')), 'tone' => 'amber', 'icon' => 'bi-globe2', 'format' => 'money'],
                ['label' => 'Total suppliers', 'value' => $summary['total_suppliers'] ?? count($supplierOverview), 'tone' => 'slate', 'icon' => 'bi-people'],
                ['label' => 'Credit notes', 'value' => $summary['credit_notes_count'] ?? count($creditNotes), 'tone' => 'rose', 'icon' => 'bi-journal-arrow-down'],
                ['label' => 'Debit notes', 'value' => $summary['debit_notes_count'] ?? count($debitNotes), 'tone' => 'green', 'icon' => 'bi-journal-arrow-up'],
            ],
            'supplierOverview' => $supplierOverview,
            'supplierDistribution' => $supplierDistribution,
            'monthlyTrend' => $monthlyTrend,
            'sectionStats' => [
                'b2b' => ['count' => count($b2b), 'amount' => $this->sum($b2b, 'taxable_value')],
                'credit-notes' => ['count' => count($creditNotes), 'amount' => $this->sum($creditNotes, 'taxable_value')],
                'debit-notes' => ['count' => count($debitNotes), 'amount' => $this->sum($debitNotes, 'taxable_value')],
                'cdnr' => ['count' => count($cdnr), 'amount' => $this->sum($cdnr, 'taxable_value')],
                'imports' => ['count' => count($imports), 'amount' => $this->sum($imports, 'taxable_value')],
            ],
        ];
    }

    public function buildGstr2bSection(string $section, array $dataset): array
    {
        $overview = $this->buildGstr2bOverview($dataset);
        $summary = $overview['summary'];

        $rows = match ($section) {
            'b2b' => $this->normalizeStatementRows($dataset['b2b'] ?? [], [
                'supplier_gstin', 'supplier_name', 'invoice_no', 'invoice_date', 'invoice_value', 'taxable_value', 'cgst', 'sgst', 'igst', 'cess', 'invoice_type', 'itc_availability', 'status', 'filing_date'
            ]),
            'cdnr' => $this->normalizeStatementRows($dataset['cdnr'] ?? [], [
                'note_no', 'note_type', 'supplier_name', 'supplier_gstin', 'note_date', 'taxable_value', 'cgst', 'sgst', 'igst', 'cess', 'status', 'itc_impact'
            ]),
            'credit-notes' => $this->normalizeStatementRows($dataset['credit_notes'] ?? [], [
                'note_no', 'note_type', 'supplier_name', 'supplier_gstin', 'note_date', 'taxable_value', 'cgst', 'sgst', 'igst', 'cess', 'status', 'itc_impact'
            ]),
            'debit-notes' => $this->normalizeStatementRows($dataset['debit_notes'] ?? [], [
                'note_no', 'note_type', 'supplier_name', 'supplier_gstin', 'note_date', 'taxable_value', 'cgst', 'sgst', 'igst', 'cess', 'status', 'itc_impact'
            ]),
            'imports' => $this->normalizeStatementRows($dataset['imports'] ?? [], [
                'source', 'bill_entry_no', 'bill_entry_date', 'port_code', 'taxable_value', 'igst', 'cess', 'itc_eligibility', 'remarks', 'status'
            ]),
            default => [],
        };

        $filters = $this->buildFilters($section, $rows);

        return [
            'overview' => $overview,
            'summary' => $summary,
            'rows' => $rows,
            'filters' => $filters,
            'hasData' => $rows !== [],
            'totals' => $this->buildTotals($rows),
        ];
    }

    private function normalizeRows(array $rows): array
    {
        return array_values(array_filter($rows, 'is_array'));
    }

    private function normalizeStatementRows(array $rows, array $keys): array
    {
        $normalized = [];
        foreach ($this->normalizeRows($rows) as $row) {
            $item = [];
            foreach ($keys as $key) {
                $item[$key] = $row[$key] ?? '';
            }

            if (($item['invoice_value'] ?? '') === '') {
                $item['invoice_value'] = (float) ($item['taxable_value'] ?? 0)
                    + (float) ($item['cgst'] ?? 0)
                    + (float) ($item['sgst'] ?? 0)
                    + (float) ($item['igst'] ?? 0)
                    + (float) ($item['cess'] ?? 0);
            }

            if (($item['invoice_type'] ?? '') === '') {
                $item['invoice_type'] = 'Regular';
            }

            if (($item['itc_availability'] ?? '') === '') {
                $status = strtolower(trim((string) ($item['status'] ?? $item['itc_eligibility'] ?? '')));
                $item['itc_availability'] = match ($status) {
                    'eligible' => 'Available',
                    'review', 'action' => 'Review required',
                    default => 'Available',
                };
            }

            if (($item['status'] ?? '') === '') {
                $item['status'] = (string) ($item['itc_eligibility'] ?? 'Available');
            }

            if (($item['filing_date'] ?? '') === '') {
                $item['filing_date'] = (string) ($item['invoice_date'] ?? $item['note_date'] ?? $item['bill_entry_date'] ?? '');
            }

            $normalized[] = $item;
        }

        return $normalized;
    }

    private function buildSupplierOverview(array $b2b, array $cdnr): array
    {
        $suppliers = [];

        foreach ($b2b as $row) {
            $key = strtoupper(trim((string) ($row['supplier_gstin'] ?? '')));
            if ($key === '') {
                $key = 'SUP-' . md5((string) ($row['supplier_name'] ?? ''));
            }

            if (! isset($suppliers[$key])) {
                $suppliers[$key] = [
                    'supplier_gstin' => (string) ($row['supplier_gstin'] ?? '-'),
                    'supplier_name' => (string) ($row['supplier_name'] ?? 'Unknown supplier'),
                    'filing_date' => (string) ($row['invoice_date'] ?? '-'),
                    'invoice_count' => 0,
                    'credit_notes' => 0,
                    'debit_notes' => 0,
                    'total_tax_value' => 0.0,
                ];
            }

            $suppliers[$key]['invoice_count']++;
            $suppliers[$key]['total_tax_value'] += (float) ($row['igst'] ?? 0) + (float) ($row['cgst'] ?? 0) + (float) ($row['sgst'] ?? 0) + (float) ($row['cess'] ?? 0);
            $suppliers[$key]['filing_date'] = (string) ($row['invoice_date'] ?? $suppliers[$key]['filing_date']);
        }

        foreach ($cdnr as $row) {
            $key = strtoupper(trim((string) ($row['supplier_gstin'] ?? '')));
            if ($key === '') {
                $key = 'SUP-' . md5((string) ($row['supplier_name'] ?? ''));
            }

            if (! isset($suppliers[$key])) {
                $suppliers[$key] = [
                    'supplier_gstin' => (string) ($row['supplier_gstin'] ?? '-'),
                    'supplier_name' => (string) ($row['supplier_name'] ?? 'Unknown supplier'),
                    'filing_date' => (string) ($row['note_date'] ?? '-'),
                    'invoice_count' => 0,
                    'credit_notes' => 0,
                    'debit_notes' => 0,
                    'total_tax_value' => 0.0,
                ];
            }

            if (strcasecmp((string) ($row['note_type'] ?? ''), 'Credit') === 0) {
                $suppliers[$key]['credit_notes']++;
            } else {
                $suppliers[$key]['debit_notes']++;
            }

            $suppliers[$key]['total_tax_value'] += (float) ($row['igst'] ?? 0) + (float) ($row['cgst'] ?? 0) + (float) ($row['sgst'] ?? 0) + (float) ($row['cess'] ?? 0);
            $suppliers[$key]['filing_date'] = (string) ($row['note_date'] ?? $suppliers[$key]['filing_date']);
        }

        uasort($suppliers, static function (array $left, array $right): int {
            return [$right['total_tax_value'], $right['invoice_count']] <=> [$left['total_tax_value'], $left['invoice_count']];
        });

        return array_values($suppliers);
    }

    private function buildSupplierDistribution(array $supplierOverview): array
    {
        $topSuppliers = array_slice($supplierOverview, 0, 5);

        return [
            'labels' => array_map(static fn(array $row): string => (string) $row['supplier_name'], $topSuppliers),
            'values' => array_map(static fn(array $row): float => (float) $row['total_tax_value'], $topSuppliers),
        ];
    }

    private function buildMonthlyTrend(array $b2b, array $cdnr, array $imports): array
    {
        $buckets = [];

        foreach ([['rows' => $b2b, 'date' => 'invoice_date'], ['rows' => $cdnr, 'date' => 'note_date'], ['rows' => $imports, 'date' => 'bill_entry_date']] as $config) {
            foreach ($config['rows'] as $row) {
                $label = $this->monthLabel((string) ($row[$config['date']] ?? ''));
                if ($label === '') {
                    $label = 'Current';
                }

                if (! isset($buckets[$label])) {
                    $buckets[$label] = 0.0;
                }

                $buckets[$label] += (float) ($row['taxable_value'] ?? 0);
            }
        }

        if ($buckets === []) {
            $buckets[date('M Y')] = 0.0;
        }

        return [
            'labels' => array_keys($buckets),
            'values' => array_values($buckets),
        ];
    }

    private function monthLabel(string $date): string
    {
        $date = trim($date);
        if ($date === '') {
            return '';
        }

        $formats = ['d-m-Y', 'Y-m-d'];
        foreach ($formats as $format) {
            $parsed = \DateTimeImmutable::createFromFormat($format, $date);
            if ($parsed instanceof \DateTimeImmutable) {
                return $parsed->format('M Y');
            }
        }

        return '';
    }

    private function buildFilters(string $section, array $rows): array
    {
        $filters = [];
        if ($section === 'b2b') {
            $filters[] = ['key' => 'status', 'label' => 'Status', 'options' => $this->uniqueOptions($rows, 'status')];
            $filters[] = ['key' => 'itc_availability', 'label' => 'ITC', 'options' => $this->uniqueOptions($rows, 'itc_availability')];
        }

        if ($section === 'cdnr') {
            $filters[] = ['key' => 'note_type', 'label' => 'Note type', 'options' => $this->uniqueOptions($rows, 'note_type')];
            $filters[] = ['key' => 'status', 'label' => 'Status', 'options' => $this->uniqueOptions($rows, 'status')];
        }

        if ($section === 'imports') {
            $filters[] = ['key' => 'source', 'label' => 'Source', 'options' => $this->uniqueOptions($rows, 'source')];
            $filters[] = ['key' => 'itc_eligibility', 'label' => 'ITC', 'options' => $this->uniqueOptions($rows, 'itc_eligibility')];
        }

        return $filters;
    }

    private function buildTotals(array $rows): array
    {
        return [
            'invoice_value' => $this->sum($rows, 'invoice_value'),
            'taxable_value' => $this->sum($rows, 'taxable_value'),
            'cgst' => $this->sum($rows, 'cgst'),
            'sgst' => $this->sum($rows, 'sgst'),
            'igst' => $this->sum($rows, 'igst'),
            'cess' => $this->sum($rows, 'cess'),
        ];
    }

    private function uniqueOptions(array $rows, string $key): array
    {
        $values = [];
        foreach ($rows as $row) {
            $value = trim((string) ($row[$key] ?? ''));
            if ($value !== '') {
                $values[$value] = $value;
            }
        }

        return array_values($values);
    }

    private function sum(array $rows, string $key): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            $sum += (float) ($row[$key] ?? 0);
        }
        return $sum;
    }

    private function countWhere(array $rows, string $key, string $expected): int
    {
        $count = 0;
        foreach ($rows as $row) {
            if (strcasecmp((string) ($row[$key] ?? ''), $expected) === 0) {
                $count++;
            }
        }
        return $count;
    }
}
