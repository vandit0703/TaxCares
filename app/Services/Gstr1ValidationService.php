<?php

namespace App\Services;

class Gstr1ValidationService
{
    private const GSTIN_REGEX = '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/';
    private const FP_REGEX = '/^(0[1-9]|1[0-2])[0-9]{4}$/';

    /**
     * Sanitize and soft-validate table rows before DB save.
     * Returns normalized rows + warnings + blocking errors.
     */
    public function sanitizeTableRows(string $table, array $rows): array
    {
        $normalized = [];
        $warnings = [];
        $errors = [];

        foreach ($rows as $i => $row) {
            if (! is_array($row)) {
                $errors[] = 'Row ' . ($i + 1) . ' is not a valid object.';
                continue;
            }

            $row = $this->sanitizeCommonScalars($row);

            switch ($table) {
                case 'b2b':
                    $row = $this->sanitizeB2b($row, $i, $warnings);
                    break;
                case 'b2cs':
                    $row = $this->sanitizeB2cs($row, $i, $warnings);
                    break;
                case 'cdnr':
                    $row = $this->sanitizeCdnr($row, $i, $warnings);
                    break;
                case 'nil':
                    $row = $this->sanitizeNil($row, $i, $warnings);
                    break;
                case 'hsn':
                    $row = $this->sanitizeHsn($row, $i, $warnings);
                    break;
                case 'doc_issue':
                    $row = $this->sanitizeDocIssue($row, $i, $warnings);
                    break;
                default:
                    $errors[] = 'Unsupported table key: ' . $table;
                    continue 2;
            }

            $normalized[] = $row;
        }

        return [
            'rows' => $normalized,
            'warnings' => array_values(array_unique($warnings)),
            'errors' => array_values(array_unique($errors)),
        ];
    }

    /**
     * Remove blank placeholder rows so only meaningful entries are stored/generated.
     */
    public function removePlaceholderRows(string $table, array $rows): array
    {
        $clean = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            if (! $this->isPlaceholderRow($table, $row)) {
                $clean[] = $row;
            }
        }

        return array_values($clean);
    }

    /**
     * Soft-validate final JSON for portal compatibility.
     */
    public function validateFinalJson(array $json): array
    {
        $warnings = [];

        $gstin = strtoupper(trim((string) ($json['gstin'] ?? '')));
        $fp = trim((string) ($json['fp'] ?? ''));

        if ($gstin === '' || ! preg_match(self::GSTIN_REGEX, $gstin)) {
            $warnings[] = 'Header GSTIN is missing or invalid.';
        }

        if ($fp === '' || ! preg_match(self::FP_REGEX, $fp)) {
            $warnings[] = 'Header filing period (fp) must be MMYYYY.';
        }

        if (isset($json['nil']['inv']) && is_array($json['nil']['inv']) && count($json['nil']['inv']) !== 4) {
            $warnings[] = 'NIL section usually expects 4 supply-type rows.';
        }

        if (isset($json['b2b']) && is_array($json['b2b'])) {
            foreach ($json['b2b'] as $idx => $party) {
                $ctin = trim((string) ($party['ctin'] ?? ''));
                if ($ctin === '' || ! preg_match(self::GSTIN_REGEX, strtoupper($ctin))) {
                    $warnings[] = 'B2B party #' . ($idx + 1) . ' has invalid or missing recipient GSTIN.';
                }
            }
        }

        if (isset($json['doc_issue']['doc_det']) && is_array($json['doc_issue']['doc_det'])) {
            foreach ($json['doc_issue']['doc_det'] as $idx => $doc) {
                $docs = $doc['docs'][0] ?? [];
                $tot = (int) ($docs['totnum'] ?? 0);
                $cancel = (int) ($docs['cancel'] ?? 0);
                if ($cancel > $tot) {
                    $warnings[] = 'DOC issue row #' . ($idx + 1) . ' has cancelled count greater than total count.';
                }
            }
        }

        return [
            'warnings' => array_values(array_unique($warnings)),
        ];
    }

    private function sanitizeCommonScalars(array $row): array
    {
        foreach ($row as $key => $value) {
            if (is_string($value)) {
                $row[$key] = trim($value);
            }
        }

        return $row;
    }

    private function isPlaceholderRow(string $table, array $row): bool
    {
        switch ($table) {
            case 'b2b':
                return ! $this->hasAnyString($row, ['gstin', 'invoice_no', 'invoice_date'])
                    && ! $this->hasAnyNonZero($row, ['invoice_value', 'taxable_value', 'igst', 'cgst', 'sgst', 'cess', 'gst_percent']);

            case 'b2cs':
                return ! $this->hasAnyString($row, ['place_of_supply'])
                    && ! $this->hasAnyNonZero($row, ['taxable_value', 'rate_of_tax', 'igst', 'cgst', 'sgst', 'cess']);

            case 'cdnr':
                return ! $this->hasAnyString($row, ['gstin', 'trade_name', 'name', 'note_no', 'note_date'])
                    && ! $this->hasAnyNonZero($row, ['note_value', 'taxable_value', 'tax_rate', 'igst', 'cgst', 'sgst', 'cess']);

            case 'nil':
                return ! $this->hasAnyNonZero($row, ['nil_rated', 'exempted', 'non_gst']);

            case 'hsn':
                return ! $this->hasAnyString($row, ['hsn_code', 'description'])
                    && ! $this->hasAnyNonZero($row, ['total_quantity', 'gst_percent', 'taxable_value', 'igst', 'cgst', 'sgst', 'cess']);

            case 'doc_issue':
                return ! $this->hasAnyString($row, ['series_from', 'series_to'])
                    && ! $this->hasAnyNonZero($row, ['total_number', 'cancelled']);

            default:
                return false;
        }
    }

    private function hasAnyString(array $row, array $keys): bool
    {
        foreach ($keys as $key) {
            $value = trim((string) ($row[$key] ?? ''));
            if ($value !== '') {
                return true;
            }
        }

        return false;
    }

    private function hasAnyNonZero(array $row, array $keys): bool
    {
        foreach ($keys as $key) {
            if ($this->toDecimal($row[$key] ?? 0) != 0.0) {
                return true;
            }
        }

        return false;
    }

    private function sanitizeB2b(array $row, int $index, array &$warnings): array
    {
        $row['gstin'] = strtoupper((string) ($row['gstin'] ?? ''));
        $row['invoice_no'] = (string) ($row['invoice_no'] ?? '');
        $row['invoice_date'] = $this->normalizeDate((string) ($row['invoice_date'] ?? ''));
        $row['invoice_value'] = $this->toDecimal($row['invoice_value'] ?? 0);
        $row['place_of_supply'] = strtoupper((string) ($row['place_of_supply'] ?? ''));
        $row['rcm'] = strtoupper((string) ($row['rcm'] ?? 'N')) === 'Y' ? 'Y' : 'N';
        $row['invoice_type'] = strtoupper((string) ($row['invoice_type'] ?? 'R'));
        $row['gst_percent'] = $this->toDecimal($row['gst_percent'] ?? 0);
        $row['taxable_value'] = $this->toDecimal($row['taxable_value'] ?? 0);
        $row['igst'] = $this->toDecimal($row['igst'] ?? 0);
        $row['cgst'] = $this->toDecimal($row['cgst'] ?? 0);
        $row['sgst'] = $this->toDecimal($row['sgst'] ?? 0);
        $row['cess'] = $this->toDecimal($row['cess'] ?? 0);

        if ($row['gstin'] !== '' && ! preg_match(self::GSTIN_REGEX, $row['gstin'])) {
            $warnings[] = 'B2B row ' . ($index + 1) . ': recipient GSTIN looks invalid.';
        }

        return $row;
    }

    private function sanitizeB2cs(array $row, int $index, array &$warnings): array
    {
        $row['supply_type'] = strtoupper((string) ($row['supply_type'] ?? 'INTRA')) === 'INTER' ? 'INTER' : 'INTRA';
        $row['place_of_supply'] = strtoupper((string) ($row['place_of_supply'] ?? ''));
        $row['taxable_value'] = $this->toDecimal($row['taxable_value'] ?? 0);
        $row['rate_of_tax'] = $this->toDecimal($row['rate_of_tax'] ?? 0);
        $row['igst'] = $this->toDecimal($row['igst'] ?? 0);
        $row['cgst'] = $this->toDecimal($row['cgst'] ?? 0);
        $row['sgst'] = $this->toDecimal($row['sgst'] ?? 0);
        $row['cess'] = $this->toDecimal($row['cess'] ?? 0);

        if ($row['taxable_value'] < 0) {
            $warnings[] = 'B2CS row ' . ($index + 1) . ': taxable value is negative.';
        }

        return $row;
    }

    private function sanitizeCdnr(array $row, int $index, array &$warnings): array
    {
        $row['gstin'] = strtoupper((string) ($row['gstin'] ?? ''));
        $row['trade_name'] = (string) ($row['trade_name'] ?? '');
        $row['name'] = (string) ($row['name'] ?? '');
        $row['note_type'] = strtoupper(substr((string) ($row['note_type'] ?? 'C'), 0, 1));
        if ($row['note_type'] !== 'D') {
            $row['note_type'] = 'C';
        }
        $row['note_no'] = (string) ($row['note_no'] ?? '');
        $row['note_date'] = $this->normalizeDate((string) ($row['note_date'] ?? ''));
        $row['note_value'] = $this->toDecimal($row['note_value'] ?? 0);
        $row['place_of_supply'] = strtoupper((string) ($row['place_of_supply'] ?? ''));
        $row['rcm'] = strtoupper((string) ($row['rcm'] ?? 'N')) === 'Y' ? 'Y' : 'N';
        $row['tax_rate'] = $this->toDecimal($row['tax_rate'] ?? 0);
        $row['taxable_value'] = $this->toDecimal($row['taxable_value'] ?? 0);
        $row['igst'] = $this->toDecimal($row['igst'] ?? 0);
        $row['cgst'] = $this->toDecimal($row['cgst'] ?? 0);
        $row['sgst'] = $this->toDecimal($row['sgst'] ?? 0);
        $row['cess'] = $this->toDecimal($row['cess'] ?? 0);

        if ($row['gstin'] !== '' && ! preg_match(self::GSTIN_REGEX, $row['gstin'])) {
            $warnings[] = 'CDNR row ' . ($index + 1) . ': recipient GSTIN looks invalid.';
        }

        return $row;
    }

    private function sanitizeNil(array $row, int $index, array &$warnings): array
    {
        $row['nil_rated'] = $this->toDecimal($row['nil_rated'] ?? 0);
        $row['exempted'] = $this->toDecimal($row['exempted'] ?? 0);
        $row['non_gst'] = $this->toDecimal($row['non_gst'] ?? 0);

        if ($row['nil_rated'] < 0 || $row['exempted'] < 0 || $row['non_gst'] < 0) {
            $warnings[] = 'NIL row ' . ($index + 1) . ': one or more values are negative.';
        }

        return $row;
    }

    private function sanitizeHsn(array $row, int $index, array &$warnings): array
    {
        $row['hsn_code'] = preg_replace('/[^0-9]/', '', (string) ($row['hsn_code'] ?? '')) ?? '';
        $row['record_type'] = strtoupper((string) ($row['record_type'] ?? 'B2B'));
        if ($row['record_type'] !== 'B2C') {
            $row['record_type'] = 'B2B';
        }
        $row['description'] = (string) ($row['description'] ?? '');
        $row['uqc'] = strtoupper((string) ($row['uqc'] ?? 'NOS'));
        $row['total_quantity'] = $this->toDecimal($row['total_quantity'] ?? 0);
        $row['gst_percent'] = $this->toDecimal($row['gst_percent'] ?? 0);
        $row['taxable_value'] = $this->toDecimal($row['taxable_value'] ?? 0);
        $row['igst'] = $this->toDecimal($row['igst'] ?? 0);
        $row['cgst'] = $this->toDecimal($row['cgst'] ?? 0);
        $row['sgst'] = $this->toDecimal($row['sgst'] ?? 0);
        $row['cess'] = $this->toDecimal($row['cess'] ?? 0);

        $len = strlen($row['hsn_code']);
        if ($row['hsn_code'] !== '' && ($len < 4 || $len > 8)) {
            $warnings[] = 'HSN row ' . ($index + 1) . ': HSN code should be 4 to 8 digits.';
        }

        return $row;
    }

    private function sanitizeDocIssue(array $row, int $index, array &$warnings): array
    {
        $row['doc_type'] = (string) ($row['doc_type'] ?? 'Invoices for outward supply');
        $row['series_from'] = (string) ($row['series_from'] ?? '');
        $row['series_to'] = (string) ($row['series_to'] ?? '');
        $row['total_number'] = $this->toInt($row['total_number'] ?? 0);
        $row['cancelled'] = $this->toInt($row['cancelled'] ?? 0);

        if ($row['cancelled'] > $row['total_number']) {
            $warnings[] = 'Document row ' . ($index + 1) . ': cancelled cannot exceed total number.';
        }

        return $row;
    }

    private function toDecimal($value): float
    {
        if (is_string($value)) {
            $value = str_replace(',', '', trim($value));
        }

        if (! is_numeric($value)) {
            return 0.0;
        }

        return round((float) $value, 2);
    }

    private function toInt($value): int
    {
        if (is_string($value)) {
            $value = str_replace(',', '', trim($value));
        }

        if (! is_numeric($value)) {
            return 0;
        }

        return (int) round((float) $value);
    }

    private function normalizeDate(string $date): string
    {
        if ($date === '') {
            return '';
        }

        if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $date)) {
            return $date;
        }

        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $date, $m)) {
            return $m[1] . '-' . $m[2] . '-' . $m[3];
        }

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }

        return $date;
    }
}
