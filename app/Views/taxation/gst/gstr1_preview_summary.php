<?php
$party = $party ?? [];
$jsonData = $jsonData ?? [];
$warnings = $warnings ?? [];

$gstin = strtoupper(trim((string) ($gstin ?? '')));
$fp = trim((string) ($fp ?? ''));

$b2b = is_array($jsonData['b2b'] ?? null) ? $jsonData['b2b'] : [];
$b2cs = is_array($jsonData['b2cs'] ?? null) ? $jsonData['b2cs'] : [];
$cdnr = is_array($jsonData['cdnr'] ?? null) ? $jsonData['cdnr'] : [];
$nilInv = is_array($jsonData['nil']['inv'] ?? null) ? $jsonData['nil']['inv'] : [];
$hsnB2b = is_array($jsonData['hsn']['hsn_b2b'] ?? null) ? $jsonData['hsn']['hsn_b2b'] : [];
$hsnB2c = is_array($jsonData['hsn']['hsn_b2c'] ?? null) ? $jsonData['hsn']['hsn_b2c'] : [];
$docDet = is_array($jsonData['doc_issue']['doc_det'] ?? null) ? $jsonData['doc_issue']['doc_det'] : [];

$emptyBucket = [
    'records' => 0,
    'value' => 0.0,
    'igst' => 0.0,
    'cgst' => 0.0,
    'sgst' => 0.0,
    'cess' => 0.0,
];

$sumInvoiceDetails = static function (array $items): array {
    $bucket = [
        'value' => 0.0,
        'igst' => 0.0,
        'cgst' => 0.0,
        'sgst' => 0.0,
        'cess' => 0.0,
    ];

    foreach ($items as $item) {
        $detail = is_array($item['itm_det'] ?? null) ? $item['itm_det'] : [];
        $bucket['value'] += (float) ($detail['txval'] ?? 0);
        $bucket['igst'] += (float) ($detail['iamt'] ?? 0);
        $bucket['cgst'] += (float) ($detail['camt'] ?? 0);
        $bucket['sgst'] += (float) ($detail['samt'] ?? 0);
        $bucket['cess'] += (float) ($detail['csamt'] ?? 0);
    }

    return $bucket;
};

$addBucket = static function (array &$bucket, array $values): void {
    $bucket['records'] += (int) ($values['records'] ?? 0);
    $bucket['value'] += (float) ($values['value'] ?? 0);
    $bucket['igst'] += (float) ($values['igst'] ?? 0);
    $bucket['cgst'] += (float) ($values['cgst'] ?? 0);
    $bucket['sgst'] += (float) ($values['sgst'] ?? 0);
    $bucket['cess'] += (float) ($values['cess'] ?? 0);
};

$b2bRegular = $emptyBucket;
$b2bReverse = $emptyBucket;
foreach ($b2b as $partyBlock) {
    $invoices = is_array($partyBlock['inv'] ?? null) ? $partyBlock['inv'] : [];
    foreach ($invoices as $invoice) {
        $detailTotals = $sumInvoiceDetails(is_array($invoice['itms'] ?? null) ? $invoice['itms'] : []);
        $row = [
            'records' => 1,
            'value' => (float) ($invoice['val'] ?? 0),
            'igst' => $detailTotals['igst'],
            'cgst' => $detailTotals['cgst'],
            'sgst' => $detailTotals['sgst'],
            'cess' => $detailTotals['cess'],
        ];

        if (strtoupper((string) ($invoice['rchrg'] ?? 'N')) === 'Y') {
            $addBucket($b2bReverse, $row);
            continue;
        }

        $addBucket($b2bRegular, $row);
    }
}

$b2csSummary = $emptyBucket;
foreach ($b2cs as $row) {
    $addBucket($b2csSummary, [
        'records' => 1,
        'value' => (float) ($row['txval'] ?? 0),
        'igst' => (float) ($row['iamt'] ?? 0),
        'cgst' => (float) ($row['camt'] ?? 0),
        'sgst' => (float) ($row['samt'] ?? 0),
        'cess' => (float) ($row['csamt'] ?? 0),
    ]);
}

$nilSummary = $emptyBucket;
foreach ($nilInv as $row) {
    $nilSummary['records']++;
    $nilSummary['value'] += (float) ($row['nil_amt'] ?? 0) + (float) ($row['expt_amt'] ?? 0) + (float) ($row['ngsup_amt'] ?? 0);
}

$cdnrRegistered = $emptyBucket;
foreach ($cdnr as $partyBlock) {
    $notes = is_array($partyBlock['nt'] ?? null) ? $partyBlock['nt'] : [];
    foreach ($notes as $note) {
        $detailTotals = $sumInvoiceDetails(is_array($note['itms'] ?? null) ? $note['itms'] : []);
        $addBucket($cdnrRegistered, [
            'records' => 1,
            'value' => (float) ($note['val'] ?? 0),
            'igst' => $detailTotals['igst'],
            'cgst' => $detailTotals['cgst'],
            'sgst' => $detailTotals['sgst'],
            'cess' => $detailTotals['cess'],
        ]);
    }
}

$cdnur = $emptyBucket;

$hsnSummary = $emptyBucket;
foreach (array_merge($hsnB2b, $hsnB2c) as $row) {
    $addBucket($hsnSummary, [
        'records' => 1,
        'value' => (float) ($row['txval'] ?? 0),
        'igst' => (float) ($row['iamt'] ?? 0),
        'cgst' => (float) ($row['camt'] ?? 0),
        'sgst' => (float) ($row['samt'] ?? 0),
        'cess' => (float) ($row['csamt'] ?? 0),
    ]);
}

$documentSummary = $emptyBucket;
foreach ($docDet as $row) {
    $docs = is_array($row['docs'] ?? null) ? $row['docs'] : [];
    foreach ($docs as $doc) {
        $documentSummary['records'] += (int) ($doc['net_issue'] ?? 0);
    }
}

$rows = [
  [
    'label' => 'B2B',
    'description' => 'Registered outward invoices including reverse charge split.',
    'doc_type' => 'Invoice',
    'bucket' => [
      'records' => $b2bRegular['records'] + $b2bReverse['records'],
      'value' => $b2bRegular['value'] + $b2bReverse['value'],
      'igst' => $b2bRegular['igst'] + $b2bReverse['igst'],
      'cgst' => $b2bRegular['cgst'] + $b2bReverse['cgst'],
      'sgst' => $b2bRegular['sgst'] + $b2bReverse['sgst'],
      'cess' => $b2bRegular['cess'] + $b2bReverse['cess'],
    ],
    'meta' => $b2bReverse['records'] > 0 ? 'Includes ' . $b2bReverse['records'] . ' reverse charge invoice(s)' : 'Regular outward invoices',
  ],
  [
    'label' => 'B2CS',
    'description' => 'Unregistered outward supplies captured in the B2CS table.',
    'doc_type' => 'Net Value',
    'bucket' => $b2csSummary,
    'meta' => 'Taxable outward supplies to unregistered persons',
  ],
  [
    'label' => 'CDNR',
    'description' => 'Credit and debit notes issued for registered recipients.',
    'doc_type' => 'Note',
    'bucket' => $cdnrRegistered,
    'meta' => 'Registered credit/debit note adjustments',
  ],
  [
    'label' => 'NIL',
    'description' => 'Nil rated, exempt and non-GST outward supplies.',
    'doc_type' => 'Net Value',
    'bucket' => $nilSummary,
    'meta' => 'Combined nil rated, exempted and non-GST supplies',
  ],
  [
    'label' => 'HSN',
    'description' => 'HSN wise outward supply summary prepared from saved rows.',
    'doc_type' => 'HSN Rows',
    'bucket' => $hsnSummary,
    'meta' => 'B2B and B2C HSN rows combined',
  ],
  [
    'label' => 'DOCS',
    'description' => 'Documents issued summary from saved document series.',
    'doc_type' => 'Documents',
    'bucket' => $documentSummary,
    'meta' => 'Net issued documents',
  ],
];

$liabilityTotal = $emptyBucket;
foreach ($rows as $row) {
  $addBucket($liabilityTotal, $row['bucket']);
}

$formatAmount = static function (float $amount): string {
    return number_format($amount, 2, '.', ',');
};

$formatCount = static function (int $count, string $docType): string {
    return (string) $count;
};

$partyName = (string) ($party['party_name'] ?? 'Selected Party');
$fyLabel = $fp !== '' && strlen($fp) >= 4 ? substr($fp, 0, 2) . '/' . substr($fp, 2) : '-';
?>

<style>
  .gps-shell {
    padding: 1rem;
    background: linear-gradient(180deg, rgba(42,160,255,.08) 0%, rgba(17,153,142,.06) 52%, rgba(124,58,237,.05) 100%);
    color: #243447;
    font-family: var(--font-display, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif);
  }
  .gps-board {
    background: #fff;
    border: 1px solid var(--border-strong, rgba(2,6,23,.08));
    border-radius: var(--radius-lg, 20px);
    box-shadow: var(--shadow-md, 0 20px 50px rgba(15, 23, 42, .12));
    overflow: hidden;
  }
  .gps-topbar {
    background: linear-gradient(135deg, var(--brand-teal-start, #11998e) 0%, var(--brand-blue-start, #2aa0ff) 55%, var(--brand-purple-start, #7c3aed) 100%);
    color: #fff;
    padding: 1rem 1.1rem;
  }
  .gps-topbar-title {
    font-size: 1.05rem;
    font-weight: 800;
    letter-spacing: .02em;
  }
  .gps-topbar-subtitle {
    margin-top: .22rem;
    font-size: .76rem;
    opacity: .88;
  }
  .gps-context {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: .7rem;
    padding: .9rem 1rem;
    background: linear-gradient(135deg, rgba(42,160,255,.06), rgba(17,153,142,.04));
    border-bottom: 1px solid rgba(2,6,23,.08);
  }
  .gps-context-item {
    min-width: 0;
    font-size: .75rem;
    line-height: 1.45;
    padding: .7rem .8rem;
    border-radius: var(--radius-md, 14px);
    background: rgba(255,255,255,.92);
    border: 1px solid rgba(42,160,255,.14);
  }
  .gps-context-label {
    display: block;
    color: #5b6b7c;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .04em;
    font-size: .66rem;
    margin-bottom: .08rem;
  }
  .gps-banner {
    margin: 1rem 1rem 0;
    padding: .75rem .9rem;
    border: 1px solid rgba(42,160,255,.14);
    background: linear-gradient(135deg, rgba(42,160,255,.08), rgba(124,58,237,.08));
    color: #1e3a8a;
    font-size: .86rem;
    font-weight: 800;
    border-radius: var(--radius-md, 14px);
  }
  .gps-note {
    margin: .45rem 1rem 0;
    color: #556575;
    font-size: .78rem;
  }
  .gps-warning {
    margin: .8rem 1rem 0;
    border: 1px solid #f1c29b;
    background: #fff3e9;
    color: #9a3412;
    padding: .7rem .8rem;
    font-size: .75rem;
  }
  .gps-warning strong {
    display: block;
    margin-bottom: .3rem;
    font-size: .77rem;
  }
  .gps-warning ul {
    margin: 0;
    padding-left: 1rem;
  }
  .gps-table-wrap {
    overflow: auto;
    padding: 1rem;
  }
  .gps-table {
    width: 100%;
    min-width: 980px;
    border-collapse: collapse;
    font-size: .76rem;
    color: #243447;
    border-radius: var(--radius-md, 14px);
    overflow: hidden;
  }
  .gps-table thead th {
    background: linear-gradient(135deg, rgba(42,160,255,.12), rgba(17,153,142,.1));
    border: 1px solid rgba(42,160,255,.14);
    padding: .7rem .55rem;
    text-align: center;
    font-weight: 800;
    color: #17325c;
  }
  .gps-table td {
    border: 1px solid rgba(2,6,23,.06);
    padding: .75rem .55rem;
    vertical-align: top;
  }
  .gps-table tbody tr:nth-child(even) td {
    background: rgba(248,250,252,.85);
  }
  .gps-desc {
    width: 36%;
    font-weight: 700;
    color: #17325c;
  }
  .gps-label {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .3rem .55rem;
    border-radius: 999px;
    background: rgba(124,58,237,.09);
    color: #6d28d9;
    font-size: .7rem;
    font-weight: 800;
    letter-spacing: .04em;
    text-transform: uppercase;
    margin-bottom: .45rem;
  }
  .gps-subtext {
    margin-top: .32rem;
    color: #64748b;
    font-size: .72rem;
    line-height: 1.45;
  }
  .gps-num,
  .gps-doc {
    text-align: center;
    white-space: nowrap;
  }
  .gps-money {
    text-align: right;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
    font-weight: 700;
  }
  .gps-total td {
    background: linear-gradient(135deg, rgba(17,153,142,.16), rgba(42,160,255,.14)) !important;
    font-weight: 800;
    color: #0f5132;
  }
  .gps-zero {
    color: #94a3b8;
  }
  @media (max-width: 900px) {
    .gps-context {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }
  @media (max-width: 640px) {
    .gps-shell {
      padding: .4rem;
    }
    .gps-context {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="gps-shell">
  <div class="gps-board">
    <div class="gps-topbar">
      <div class="gps-topbar-title">Goods and Services Tax Preview Summary</div>
      <div class="gps-topbar-subtitle">Government style consolidated return summary for GSTR-1 preview</div>
    </div>

    <div class="gps-context">
      <div class="gps-context-item">
        <span class="gps-context-label">GSTIN</span>
        <?= esc($gstin !== '' ? $gstin : '-') ?>
      </div>
      <div class="gps-context-item">
        <span class="gps-context-label">Party Name</span>
        <?= esc($partyName) ?>
      </div>
      <div class="gps-context-item">
        <span class="gps-context-label">Filing Period</span>
        <?= esc($fp !== '' ? $fp : '-') ?>
      </div>
      <div class="gps-context-item">
        <span class="gps-context-label">FY</span>
        <?= esc($fyLabel) ?>
      </div>
    </div>

    <div class="gps-banner">Saved Tables Summary</div>
    <div class="gps-note">Only the GST tables available in your current workspace are shown here: B2B, B2CS, CDNR, NIL, HSN and Documents Issued.</div>

    <?php if (! empty($warnings)): ?>
      <div class="gps-warning">
        <strong>Portal compatibility warnings</strong>
        <ul>
          <?php foreach ($warnings as $warning): ?>
            <li><?= esc((string) $warning) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="gps-table-wrap">
      <table class="gps-table">
        <thead>
          <tr>
            <th>Description</th>
            <th>No. of records</th>
            <th>Document Type</th>
            <th>Value (Rs.)</th>
            <th>Integrated tax (Rs.)</th>
            <th>Central tax (Rs.)</th>
            <th>State / UT tax (Rs.)</th>
            <th>Cess (Rs.)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <?php $bucket = $row['bucket']; ?>
            <tr>
              <td class="gps-desc">
                <span class="gps-label"><?= esc((string) $row['label']) ?></span>
                <div><?= esc((string) $row['description']) ?></div>
                <div class="gps-subtext"><?= esc((string) ($row['meta'] ?? '')) ?></div>
              </td>
              <td class="gps-num"><?= esc($formatCount((int) $bucket['records'], (string) $row['doc_type'])) ?></td>
              <td class="gps-doc"><?= esc((string) $row['doc_type']) ?></td>
              <td class="gps-money<?= (float) $bucket['value'] === 0.0 ? ' gps-zero' : '' ?>"><?= esc($formatAmount((float) $bucket['value'])) ?></td>
              <td class="gps-money<?= (float) $bucket['igst'] === 0.0 ? ' gps-zero' : '' ?>"><?= esc($formatAmount((float) $bucket['igst'])) ?></td>
              <td class="gps-money<?= (float) $bucket['cgst'] === 0.0 ? ' gps-zero' : '' ?>"><?= esc($formatAmount((float) $bucket['cgst'])) ?></td>
              <td class="gps-money<?= (float) $bucket['sgst'] === 0.0 ? ' gps-zero' : '' ?>"><?= esc($formatAmount((float) $bucket['sgst'])) ?></td>
              <td class="gps-money<?= (float) $bucket['cess'] === 0.0 ? ' gps-zero' : '' ?>"><?= esc($formatAmount((float) $bucket['cess'])) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr class="gps-total">
            <td>Total Across Available Tables</td>
            <td class="gps-num"><?= esc((string) $liabilityTotal['records']) ?></td>
            <td class="gps-doc">Summary</td>
            <td class="gps-money"><?= esc($formatAmount((float) $liabilityTotal['value'])) ?></td>
            <td class="gps-money"><?= esc($formatAmount((float) $liabilityTotal['igst'])) ?></td>
            <td class="gps-money"><?= esc($formatAmount((float) $liabilityTotal['cgst'])) ?></td>
            <td class="gps-money"><?= esc($formatAmount((float) $liabilityTotal['sgst'])) ?></td>
            <td class="gps-money"><?= esc($formatAmount((float) $liabilityTotal['cess'])) ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
