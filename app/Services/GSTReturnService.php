<?php

namespace App\Services;

use App\Models\GstFilingModel;
use App\Models\GstFilingTableModel;

class GSTReturnService
{
    protected Gstr1ValidationService $validator;
    protected GstFilingTableModel $tableModel;
    protected GstFilingModel $filingModel;

    public function __construct()
    {
        $this->validator = new Gstr1ValidationService();
        $this->tableModel = new GstFilingTableModel();
        $this->filingModel = new GstFilingModel();
    }

    /**
     * Generate the GSTR-1 JSON from local tables, validate it, and write it to writable directory.
     */
    public function generateGstr1Json(int $filingId, int $userId): array
    {
        $filing = $this->filingModel->getFilingForUser($filingId, $userId);
        if (!$filing) {
            return [
                'success' => false,
                'message' => 'Filing session not found.',
                'errors' => ['Filing not found'],
                'data' => [],
            ];
        }

        $gstin = strtoupper(trim((string) ($filing['gstin'] ?? '')));
        $fp    = trim((string) ($filing['filing_period'] ?? ''));
        $returnType = strtoupper(trim((string) ($filing['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return [
                'success' => false,
                'message' => 'Unsupported GST return type.',
                'errors' => ['INVALID_RETURN_TYPE'],
                'data' => [],
            ];
        }

        if ($gstin === '' || $fp === '') {
            return [
                'success' => false,
                'message' => 'GSTIN and filing period must be specified.',
                'errors' => ['Missing metadata'],
                'data' => [],
            ];
        }

        $json = [
            'gstin'     => $gstin,
            'fp'        => $fp,
            'b2b'       => [],
            'hsn'       => [
                'hsn_b2c' => [],
                'hsn_b2b' => [],
            ],
            'doc_issue' => [
                'doc_det' => [],
            ],
        ];

        // ── B2B ──
        $b2bRows = $this->validator->removePlaceholderRows('b2b', $this->tableModel->loadTableData($filingId, 'b2b'));
        if ($b2bRows) {
            $grouped = [];
            foreach ($b2bRows as $r) {
                $ctin = strtoupper(trim((string) ($r['gstin'] ?? '')));
                if ($ctin === '') {
                    continue;
                }
                if (! isset($grouped[$ctin])) {
                    $grouped[$ctin] = [];
                }
                $grouped[$ctin][] = $r;
            }
            $b2b = [];
            foreach ($grouped as $ctin => $invs) {
                $inv = [];
                foreach ($invs as $r) {
                    $rate = (float) ($r['gst_percent'] ?? 0);
                    $posCode = str_pad(preg_replace('/[^0-9]/', '', (string) ($r['place_of_supply'] ?? '')), 2, '0', STR_PAD_LEFT);
                    $inv[] = [
                        'inum'    => trim((string) ($r['invoice_no'] ?? '')),
                        'idt'     => $this->toGstDate($r['invoice_date'] ?? ''),
                        'val'     => round((float) ($r['invoice_value'] ?? 0), 2),
                        'pos'     => $posCode,
                        'rchrg'   => strtoupper(trim((string) ($r['rcm'] ?? 'N'))) === 'Y' ? 'Y' : 'N',
                        'inv_typ' => trim((string) ($r['invoice_type'] ?? 'R')),
                        'itms'    => [[
                            'num'     => (int) ($rate * 100),
                            'itm_det' => [
                                'rt'    => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                                'txval' => round((float) ($r['taxable_value'] ?? 0), 2),
                                'iamt'  => round((float) ($r['igst'] ?? 0), 2),
                                'camt'  => round((float) ($r['cgst'] ?? 0), 2),
                                'samt'  => round((float) ($r['sgst'] ?? 0), 2),
                                'csamt' => round((float) ($r['cess'] ?? 0), 2),
                            ],
                        ]],
                    ];
                }
                $b2b[] = ['ctin' => $ctin, 'inv' => $inv];
            }
            $json['b2b'] = $b2b;
        }

        // ── B2CS ──
        $b2csRows = $this->validator->removePlaceholderRows('b2cs', $this->tableModel->loadTableData($filingId, 'b2cs'));
        if ($b2csRows) {
            $b2cs = [];
            foreach ($b2csRows as $r) {
                $rate = (float) ($r['rate_of_tax'] ?? 0);
                $b2cs[] = [
                    'sply_ty' => strtoupper($r['supply_type'] ?? 'INTRA') === 'INTER' ? 'INTER' : 'INTRA',
                    'pos'     => str_pad(preg_replace('/[^0-9]/', '', (string) ($r['place_of_supply'] ?? '')), 2, '0', STR_PAD_LEFT),
                    'typ'     => 'OE',
                    'txval'   => round((float) ($r['taxable_value'] ?? 0), 2),
                    'rt'      => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                    'iamt'    => round((float) ($r['igst'] ?? 0), 2),
                    'camt'    => round((float) ($r['cgst'] ?? 0), 2),
                    'samt'    => round((float) ($r['sgst'] ?? 0), 2),
                    'csamt'   => round((float) ($r['cess'] ?? 0), 2),
                ];
            }
            $json['b2cs'] = $b2cs;
        }

        // ── CDNR ──
        $cdnrRows = $this->validator->removePlaceholderRows('cdnr', $this->tableModel->loadTableData($filingId, 'cdnr'));
        if ($cdnrRows) {
            $grouped = [];
            foreach ($cdnrRows as $r) {
                $ctin = strtoupper(trim((string) ($r['gstin'] ?? '')));
                if ($ctin === '') {
                    continue;
                }
                if (! isset($grouped[$ctin])) {
                    $grouped[$ctin] = [];
                }
                $grouped[$ctin][] = $r;
            }
            $cdnr = [];
            foreach ($grouped as $ctin => $notes) {
                $nt = [];
                foreach ($notes as $r) {
                    $rate = (float) ($r['tax_rate'] ?? 0);
                    $posCode = str_pad(preg_replace('/[^0-9]/', '', (string) ($r['place_of_supply'] ?? '')), 2, '0', STR_PAD_LEFT);
                    $nt[] = [
                        'ntty'    => strtoupper(substr(trim((string) ($r['note_type'] ?? 'C')), 0, 1)),
                        'nt_num'  => trim((string) ($r['note_no'] ?? '')),
                        'nt_dt'   => $this->toGstDate($r['note_date'] ?? ''),
                        'val'     => round((float) ($r['note_value'] ?? 0), 2),
                        'pos'     => $posCode,
                        'rchrg'   => strtoupper(trim((string) ($r['rcm'] ?? 'N'))) === 'Y' ? 'Y' : 'N',
                        'inv_typ' => 'R',
                        'itms'    => [[
                            'num'     => (int) ($rate * 100),
                            'itm_det' => [
                                'rt'    => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                                'txval' => round((float) ($r['taxable_value'] ?? 0), 2),
                                'iamt'  => round((float) ($r['igst'] ?? 0), 2),
                                'camt'  => round((float) ($r['cgst'] ?? 0), 2),
                                'samt'  => round((float) ($r['sgst'] ?? 0), 2),
                                'csamt' => round((float) ($r['cess'] ?? 0), 2),
                            ],
                        ]],
                    ];
                }
                $cdnr[] = ['ctin' => $ctin, 'inv_typ' => 'R', 'nt' => $nt];
            }
            $json['cdnr'] = $cdnr;
        }

        // ── NIL ──
        $nilRows = $this->validator->removePlaceholderRows('nil', $this->tableModel->loadTableData($filingId, 'nil'));
        if ($nilRows) {
            $inv = [];
            $typeMap = [
                0 => 'INTRB2B',
                1 => 'INTRB2C',
                2 => 'INTRAB2B',
                3 => 'INTRAB2C',
            ];
            foreach ($nilRows as $i => $r) {
                $inv[] = [
                    'sply_ty'  => $typeMap[$i] ?? 'INTRB2B',
                    'nil_amt'  => round((float) ($r['nil_rated'] ?? 0), 2),
                    'expt_amt' => round((float) ($r['exempted'] ?? 0), 2),
                    'ngsup_amt' => round((float) ($r['non_gst'] ?? 0), 2),
                ];
            }
            $json['nil'] = ['inv' => $inv];
        }

        // ── HSN ──
        $hsnRows = $this->validator->removePlaceholderRows('hsn', $this->tableModel->loadTableData($filingId, 'hsn'));
        if ($hsnRows) {
            $hsnB2b = [];
            $hsnB2c = [];
            foreach ($hsnRows as $i => $r) {
                $rate = (float) ($r['gst_percent'] ?? 0);
                $entry = [
                    'num'       => $i + 1,
                    'hsn_sc'    => trim((string) ($r['hsn_code'] ?? '')),
                    'desc'      => trim((string) ($r['description'] ?? '')),
                    'user_desc' => '',
                    'uqc'       => trim((string) ($r['uqc'] ?? 'NOS')),
                    'qty'       => round((float) ($r['total_quantity'] ?? 0), 2),
                    'rt'        => (floor($rate) == $rate) ? (int) $rate : (float) $rate,
                    'txval'     => round((float) ($r['taxable_value'] ?? 0), 2),
                    'iamt'      => round((float) ($r['igst'] ?? 0), 2),
                    'camt'      => round((float) ($r['cgst'] ?? 0), 2),
                    'samt'      => round((float) ($r['sgst'] ?? 0), 2),
                    'csamt'     => round((float) ($r['cess'] ?? 0), 2),
                ];

                $recordType = strtoupper((string) ($r['record_type'] ?? 'B2B'));
                if ($recordType === 'B2C') {
                    $hsnB2c[] = $entry;
                } else {
                    $hsnB2b[] = $entry;
                }
            }
            $json['hsn']['hsn_b2b'] = array_values($hsnB2b);
            $json['hsn']['hsn_b2c'] = array_values($hsnB2c);
        }

        // ── DOC ISSUE ──
        $docRows = $this->validator->removePlaceholderRows('doc_issue', $this->tableModel->loadTableData($filingId, 'doc_issue'));
        if ($docRows) {
            $docDet = [];
            foreach ($docRows as $i => $r) {
                $docDet[] = [
                    'doc_num' => $i + 1,
                    'doc_typ' => str_replace('Invoices for', 'Invoice for', $r['doc_type'] ?? 'Invoices for outward supply'),
                    'docs'    => [[
                        'num'       => 1,
                        'from'      => trim((string) ($r['series_from'] ?? '')),
                        'to'        => trim((string) ($r['series_to'] ?? '')),
                        'totnum'    => (int) ($r['total_number'] ?? 0),
                        'cancel'    => (int) ($r['cancelled'] ?? 0),
                        'net_issue' => (int) ($r['total_number'] ?? 0) - (int) ($r['cancelled'] ?? 0),
                    ]],
                ];
            }
            $json['doc_issue']['doc_det'] = $docDet;
        }

        // Validate GSTR-1 format
        $validation = $this->validator->validateFinalJson($json);
        $warnings = $validation['warnings'] ?? [];

        // Save JSON file to filesystem
        $dir = WRITEPATH . 'uploads/' . strtolower($returnType) . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $filename = $returnType . '_' . $gstin . '_' . $fp . '.json';
        $jsonPath = $dir . $filename;
        $body = json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        file_put_contents($jsonPath, $body);

        // Update database with json_path
        $this->filingModel->update($filingId, ['json_path' => $jsonPath]);

        return [
            'success' => true,
            'message' => 'GSTR-1 JSON generated and verified successfully.',
            'warnings' => $warnings,
            'errors'  => [],
            'data'    => [
                'filename'  => $filename,
                'json_path' => $jsonPath,
                'return_type' => $returnType,
                'warnings'  => $warnings,
                'json'      => $json,
                'body'      => $body,
            ]
        ];
    }

    private function toGstDate(string $date): string
    {
        if (empty($date)) {
            return '';
        }
        if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $date, $m)) {
            return $m[1] . '-' . $m[2] . '-' . $m[3];
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }
        return $date;
    }
}
