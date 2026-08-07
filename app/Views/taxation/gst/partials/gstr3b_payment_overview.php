<?php
helper('gst_ui');

$tables = is_array($tables ?? null) ? $tables : [];
$tableMap = [];
foreach ($tables as $table) {
    $tableId = (string) ($table['id'] ?? '');
    if ($tableId !== '') {
        $tableMap[$tableId] = $table;
    }
}

$liabilityRows = (array) ($tableMap['g3b-table-payment-liability']['rows'] ?? []);
$balanceRows = (array) ($tableMap['g3b-table-payment-balances']['rows'] ?? []);
$offsetRows = (array) ($tableMap['g3b-table-payment-offset']['rows'] ?? []);
$challanRows = (array) ($tableMap['g3b-table-payment-challan']['rows'] ?? []);
$challanTotals = (array) ($tableMap['g3b-table-payment-challan']['totals'] ?? []);

$heads = [];
foreach ($liabilityRows as $row) {
    $head = strtoupper((string) ($row['tax_head'] ?? ''));
    if ($head === '') {
        continue;
    }

    $balance = [];
    foreach ($balanceRows as $candidate) {
        if (strtoupper((string) ($candidate['tax_head'] ?? '')) === $head) {
            $balance = $candidate;
            break;
        }
    }

    $challan = [];
    foreach ($challanRows as $candidate) {
        if (strtoupper((string) ($candidate['tax_head'] ?? '')) === $head) {
            $challan = $candidate;
            break;
        }
    }

    $heads[] = [
        'head' => $head,
        'liability' => $row,
        'balance' => $balance,
        'challan' => $challan,
    ];
}

  $headMap = [];
  foreach ($heads as $head) {
    $headMap[$head['head']] = $head;
  }

  $matrixRows = [
    ['label' => 'Total Output Tax', 'hint' => 'From outward liability', 'key' => 'output_tax', 'source' => 'liability'],
    ['label' => 'RCM Payable In Cash', 'hint' => 'Always paid in cash', 'key' => 'rcm_payable_cash', 'source' => 'challan'],
    ['label' => 'Tax Open For ITC', 'hint' => 'Output tax less reverse charge', 'key' => 'tax_open_for_itc', 'source' => 'liability'],
    ['label' => 'Net ITC', 'hint' => 'Current return ITC', 'key' => 'net_itc', 'source' => 'balance'],
    ['label' => 'Opening Credit', 'hint' => 'Opening electronic credit ledger', 'key' => 'opening_credit', 'source' => 'balance'],
    ['label' => 'Total Credit Pool', 'hint' => 'Net ITC plus opening credit', 'key' => 'total_credit_pool', 'source' => 'balance'],
    ['label' => 'Tax Payable In Cash', 'hint' => 'Tax left after ITC set-off', 'key' => 'tax_payable_cash', 'source' => 'challan'],
    ['label' => 'Interest Payable In Cash', 'hint' => 'Cash-only payment', 'key' => 'interest_payable_cash', 'source' => 'challan'],
    ['label' => 'Late Fee Payable In Cash', 'hint' => 'Cash-only payment', 'key' => 'late_fee_payable_cash', 'source' => 'challan'],
    ['label' => 'Opening Cash Used', 'hint' => 'Cash ledger used before challan', 'key' => 'opening_cash_used', 'source' => 'challan'],
    ['label' => 'Additional Challan Required', 'hint' => 'Fresh cash deposit needed', 'key' => 'challan_required', 'source' => 'challan'],
  ];

  $offsetByStep = [];
  foreach ($offsetRows as $row) {
    $offsetByStep[(string) ($row['step'] ?? '')] = $row;
  }

  $offsetMatrixRows = [
    [
      'label' => 'Opening ITC Credit',
      'hint' => 'Credit available before set-off starts',
      'values' => [
        'IGST' => (float) (($offsetByStep['Step 1']['source_credit'] ?? 0)),
        'CGST' => (float) (($offsetByStep['Step 4']['source_credit'] ?? 0)),
        'SGST' => (float) (($offsetByStep['Step 6']['source_credit'] ?? 0)),
        'CESS' => (float) (($offsetByStep['Step 8']['source_credit'] ?? 0)),
      ],
    ],
    [
      'label' => 'IGST Credit Used Against IGST',
      'hint' => 'First utilization rule',
      'values' => [
        'IGST' => (float) (($offsetByStep['Step 1']['utilized_amount'] ?? 0)),
        'CGST' => 0.0,
        'SGST' => 0.0,
        'CESS' => 0.0,
      ],
    ],
    [
      'label' => 'IGST Credit Used Against CGST',
      'hint' => 'Remaining IGST credit if any',
      'values' => [
        'IGST' => 0.0,
        'CGST' => (float) (($offsetByStep['Step 2']['utilized_amount'] ?? 0)),
        'SGST' => 0.0,
        'CESS' => 0.0,
      ],
    ],
    [
      'label' => 'IGST Credit Used Against SGST',
      'hint' => 'Remaining IGST credit if any',
      'values' => [
        'IGST' => 0.0,
        'CGST' => 0.0,
        'SGST' => (float) (($offsetByStep['Step 3']['utilized_amount'] ?? 0)),
        'CESS' => 0.0,
      ],
    ],
    [
      'label' => 'CGST Credit Used Against CGST',
      'hint' => 'CGST set-off against CGST',
      'values' => [
        'IGST' => 0.0,
        'CGST' => (float) (($offsetByStep['Step 4']['utilized_amount'] ?? 0)),
        'SGST' => 0.0,
        'CESS' => 0.0,
      ],
    ],
    [
      'label' => 'CGST Credit Used Against IGST',
      'hint' => 'Only remaining CGST credit can move to IGST',
      'values' => [
        'IGST' => (float) (($offsetByStep['Step 5']['utilized_amount'] ?? 0)),
        'CGST' => 0.0,
        'SGST' => 0.0,
        'CESS' => 0.0,
      ],
    ],
    [
      'label' => 'SGST Credit Used Against SGST',
      'hint' => 'SGST set-off against SGST',
      'values' => [
        'IGST' => 0.0,
        'CGST' => 0.0,
        'SGST' => (float) (($offsetByStep['Step 6']['utilized_amount'] ?? 0)),
        'CESS' => 0.0,
      ],
    ],
    [
      'label' => 'SGST Credit Used Against IGST',
      'hint' => 'Only remaining SGST credit can move to IGST',
      'values' => [
        'IGST' => (float) (($offsetByStep['Step 7']['utilized_amount'] ?? 0)),
        'CGST' => 0.0,
        'SGST' => 0.0,
        'CESS' => 0.0,
      ],
    ],
    [
      'label' => 'CESS Credit Used Against CESS',
      'hint' => 'CESS can offset only CESS',
      'values' => [
        'IGST' => 0.0,
        'CGST' => 0.0,
        'SGST' => 0.0,
        'CESS' => (float) (($offsetByStep['Step 8']['utilized_amount'] ?? 0)),
      ],
    ],
    [
      'label' => 'Closing ITC Credit',
      'hint' => 'Credit balance left after set-off',
      'values' => [
        'IGST' => (float) (($offsetByStep['Step 3']['balance_credit'] ?? ($offsetByStep['Step 1']['balance_credit'] ?? 0))),
        'CGST' => (float) (($offsetByStep['Step 5']['balance_credit'] ?? 0)),
        'SGST' => (float) (($offsetByStep['Step 7']['balance_credit'] ?? 0)),
        'CESS' => (float) (($offsetByStep['Step 8']['balance_credit'] ?? 0)),
      ],
    ],
  ];
?>

<style>
  .g3b-payment-overview { display:grid; gap:1rem; margin-top:1rem; }
  .g3b-payment-strip { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:1rem; }
  .g3b-payment-card { padding:1rem 1.05rem; border-radius:20px; background:#fff; border:1px solid rgba(15,23,42,.06); box-shadow:0 14px 34px rgba(15,23,42,.06); }
  .g3b-payment-card h3 { margin:0; font-size:.82rem; font-weight:900; color:#0f172a; }
  .g3b-payment-card p { margin:.28rem 0 0; font-size:.78rem; color:#64748b; }
  .g3b-payment-amount { margin-top:.7rem; font-size:1.3rem; font-weight:900; color:#0f172a; }
  .g3b-payment-matrix { display:grid; gap:.5rem; margin-top:1rem; }
  .g3b-payment-matrix-row { display:grid; grid-template-columns:minmax(220px,1.35fr) repeat(4,minmax(110px,1fr)); gap:.55rem; align-items:stretch; }
  .g3b-payment-matrix-head { padding:.8rem .9rem; border-radius:16px; background:linear-gradient(135deg,#0f766e,#4f46e5); color:#fff; font-size:.8rem; font-weight:900; text-align:center; box-shadow:0 10px 24px rgba(79,70,229,.18); }
  .g3b-payment-matrix-label { padding:.85rem .95rem; border-radius:18px; background:#f8fafc; border:1px solid rgba(15,23,42,.06); }
  .g3b-payment-matrix-label strong { display:block; font-size:.82rem; color:#0f172a; }
  .g3b-payment-matrix-label span { display:block; margin-top:.18rem; font-size:.72rem; color:#64748b; }
  .g3b-payment-matrix-value { padding:.9rem .8rem; border-radius:18px; background:#fff; border:1px solid rgba(15,23,42,.06); text-align:right; font-size:.88rem; font-weight:900; color:#0f172a; box-shadow:0 10px 24px rgba(15,23,42,.04); }
  .g3b-payment-matrix-value.muted { color:#94a3b8; }
  .g3b-payment-offset { display:grid; gap:.8rem; }
  .g3b-payment-step { display:grid; grid-template-columns:90px 1fr auto; gap:.85rem; align-items:start; padding:.95rem 1rem; border-radius:18px; background:#fff; border:1px solid rgba(15,23,42,.06); box-shadow:0 10px 24px rgba(15,23,42,.05); }
  .g3b-payment-step-index { font-size:.78rem; font-weight:900; color:#2563eb; }
  .g3b-payment-step-copy { font-size:.82rem; color:#334155; }
  .g3b-payment-step-copy strong { display:block; color:#0f172a; font-size:.84rem; margin-bottom:.15rem; }
  .g3b-payment-step-amount { font-size:.94rem; font-weight:900; color:#0f172a; white-space:nowrap; }
  .g3b-payment-summary-band { display:flex; justify-content:space-between; gap:1rem; align-items:center; padding:1rem 1.1rem; border-radius:20px; background:linear-gradient(135deg,#14b8a6,#6366f1); color:#fff; }
  .g3b-payment-summary-band strong { font-size:1rem; }
  .g3b-payment-summary-band span { font-size:1.35rem; font-weight:900; }
  @media (max-width:1080px) {
    .g3b-payment-strip,
    .g3b-payment-matrix-row { grid-template-columns:1fr; }
    .g3b-payment-step { grid-template-columns:1fr; }
    .g3b-payment-summary-band { flex-direction:column; align-items:flex-start; }
  }
</style>

<div class="g3b-payment-overview">
  <section class="g3b-payment-strip">
    <article class="g3b-payment-card">
      <h3>Total Output Tax</h3>
      <p>Head-wise outward liability from the filled GSTR-3B data.</p>
      <div class="g3b-payment-amount">₹<?= esc(gst_ui_money(array_sum(array_map(static fn(array $row): float => (float) ($row['output_tax'] ?? 0), $liabilityRows)))) ?></div>
    </article>
    <article class="g3b-payment-card">
      <h3>Total ITC + Opening Credit</h3>
      <p>Credit pool available for GST-law set-off.</p>
      <div class="g3b-payment-amount">₹<?= esc(gst_ui_money(array_sum(array_map(static fn(array $row): float => (float) ($row['total_credit_pool'] ?? 0), $balanceRows)))) ?></div>
    </article>
    <article class="g3b-payment-card">
      <h3>RCM Payable In Cash</h3>
      <p>This part cannot be adjusted against ITC.</p>
      <div class="g3b-payment-amount">₹<?= esc(gst_ui_money(array_sum(array_map(static fn(array $row): float => (float) ($row['rcm_payable_cash'] ?? 0), $challanRows)))) ?></div>
    </article>
    <article class="g3b-payment-card">
      <h3>Additional Challan</h3>
      <p>Net deposit needed after opening cash ledger usage.</p>
      <div class="g3b-payment-amount">₹<?= esc(gst_ui_money((float) ($challanTotals['challan_required'] ?? 0))) ?></div>
    </article>
  </section>

  <section class="gst-panel">
    <h3 class="gst-panel-title">One-Eye-View Payment Matrix</h3>
    <p class="gst-panel-copy">Descriptions are on the left and all tax heads are shown side by side, so the user can see the full challan picture in one view.</p>
    <div class="g3b-payment-matrix mt-3">
      <div class="g3b-payment-matrix-row">
        <div class="g3b-payment-matrix-head" style="text-align:left;">Description</div>
        <div class="g3b-payment-matrix-head">IGST</div>
        <div class="g3b-payment-matrix-head">CGST</div>
        <div class="g3b-payment-matrix-head">SGST</div>
        <div class="g3b-payment-matrix-head">CESS</div>
      </div>
      <?php foreach ($matrixRows as $matrixRow): ?>
        <div class="g3b-payment-matrix-row">
          <div class="g3b-payment-matrix-label">
            <strong><?= esc($matrixRow['label']) ?></strong>
            <span><?= esc($matrixRow['hint']) ?></span>
          </div>
          <?php foreach (['IGST', 'CGST', 'SGST', 'CESS'] as $headName): ?>
            <?php
              $bucket = $headMap[$headName][$matrixRow['source']] ?? [];
              $value = (float) ($bucket[$matrixRow['key']] ?? 0);
            ?>
            <div class="g3b-payment-matrix-value<?= $value <= 0 ? ' muted' : '' ?>">₹<?= esc(gst_ui_money($value)) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="gst-panel">
    <h3 class="gst-panel-title">How ITC Is Offset</h3>
    <p class="gst-panel-copy">The same GST-law offset is shown below in one eye view, with descriptions on the left and the tax heads across the top.</p>
    <div class="g3b-payment-matrix mt-3">
      <div class="g3b-payment-matrix-row">
        <div class="g3b-payment-matrix-head" style="text-align:left;">Offset Description</div>
        <div class="g3b-payment-matrix-head">IGST</div>
        <div class="g3b-payment-matrix-head">CGST</div>
        <div class="g3b-payment-matrix-head">SGST</div>
        <div class="g3b-payment-matrix-head">CESS</div>
      </div>
      <?php foreach ($offsetMatrixRows as $matrixRow): ?>
        <div class="g3b-payment-matrix-row">
          <div class="g3b-payment-matrix-label">
            <strong><?= esc($matrixRow['label']) ?></strong>
            <span><?= esc($matrixRow['hint']) ?></span>
          </div>
          <?php foreach (['IGST', 'CGST', 'SGST', 'CESS'] as $headName): ?>
            <?php $value = (float) ($matrixRow['values'][$headName] ?? 0); ?>
            <div class="g3b-payment-matrix-value<?= $value <= 0 ? ' muted' : '' ?>">₹<?= esc(gst_ui_money($value)) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="g3b-payment-summary-band">
    <strong>Total Additional Challan Required</strong>
    <span>₹<?= esc(gst_ui_money((float) ($challanTotals['challan_required'] ?? 0))) ?></span>
  </section>
</div>
