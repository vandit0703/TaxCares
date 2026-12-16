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
$providerPayment = is_array($providerPayment ?? null) ? $providerPayment : [];
$initialRetsum = is_array($providerPayment['initial_retsum'] ?? null) ? $providerPayment['initial_retsum'] : [];
$offsetCalculation = is_array($providerPayment['preview'] ?? null)
    ? $providerPayment['preview']
    : (is_array($providerPayment['offset_calculation'] ?? null) ? $providerPayment['offset_calculation'] : []);
$finalRetsum = is_array($providerPayment['final_retsum'] ?? null) ? $providerPayment['final_retsum'] : [];
$challanResponse = is_array($providerPayment['challan_response'] ?? null) ? $providerPayment['challan_response'] : [];
$sanitizeChallanResponse = static function ($value) use (&$sanitizeChallanResponse) {
    if (! is_array($value)) {
        return $value;
    }
    $safe = [];
    foreach ($value as $key => $item) {
        if (preg_match('/gstin|email|mobile|phone|address|token|secret|password|auth|cookie|otp|credential|txn|client|state_cd|ip_address/i', (string) $key)) {
            $safe[$key] = '[redacted]';
        } else {
            $safe[$key] = $sanitizeChallanResponse($item);
        }
    }
    return $safe;
};
$safeChallanResponseJson = json_encode($sanitizeChallanResponse($challanResponse), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$paymentDetails = is_array($providerPayment['payment_details'] ?? null) ? $providerPayment['payment_details'] : [];
$challanSelection = is_array($providerPayment['challan_selection'] ?? null) ? $providerPayment['challan_selection'] : [];
$challanRequired = (float) ($offsetCalculation['challan_required_total'] ?? 0);
$itcUtilized = array_sum((array) ($offsetCalculation['itc_utilization'] ?? []));
$hasOffsetCalculation = $offsetCalculation !== [];
$noOffsetRequired = (bool) ($offsetCalculation['no_offset_required'] ?? false);
$challanComponents = is_array($offsetCalculation['challan_required_components'] ?? null)
    ? $offsetCalculation['challan_required_components']
    : [];
$amountInWords = static function (float $amount): string {
    $ones = [
        0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
        18 => 'Eighteen', 19 => 'Nineteen',
    ];
    $tens = [2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty', 6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'];
    $underThousand = static function (int $number) use ($ones, $tens): string {
        $words = [];
        if ($number >= 100) {
            $words[] = $ones[intdiv($number, 100)] . ' Hundred';
            $number %= 100;
        }
        if ($number >= 20) {
            $words[] = $tens[intdiv($number, 10)];
            $number %= 10;
        }
        if ($number > 0 || $words === []) {
            $words[] = $ones[$number];
        }

        return implode(' ', $words);
    };
    $number = (int) floor($amount);
    $paise = (int) round(($amount - $number) * 100);
    $groups = [
        10000000 => 'Crore',
        100000 => 'Lakh',
        1000 => 'Thousand',
        1 => '',
    ];
    $parts = [];
    foreach ($groups as $divisor => $label) {
        $group = intdiv($number, $divisor);
        $number %= $divisor;
        if ($group > 0) {
            $parts[] = $divisor === 1 ? $underThousand($group) : $underThousand($group) . ' ' . $label;
        }
    }
    $words = implode(' ', $parts ?: ['Zero']) . ' Rupees';
    if ($paise > 0) {
        $words .= ' and ' . $underThousand($paise) . ' Paise';
    }

    return $words . ' Only';
};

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
  <?php if ($initialRetsum !== []): ?>
    <section class="gst-panel">
      <h3 class="gst-panel-title">Payment and Challan Status</h3>
      <p class="gst-panel-copy">Payment uses actual AUTOLIAB liability, current-period RETSUM ITC, and fresh WhiteBooks cash/ITC ledgers. RETSUM is not expected to contain RETOFFSET allocation fields.</p>
      <div class="g3b-payment-strip mt-3">
        <?php foreach ([
          ['ITC utilized', $itcUtilized],
          ['Cash liability after ITC', (float) ($offsetCalculation['cash_required_total'] ?? 0)],
          ['Existing cash ledger balance', (float) ($offsetCalculation['cash_ledger_available_total'] ?? 0)],
          ['Additional challan required', $challanRequired],
        ] as [$label, $amount]): ?>
          <article class="g3b-payment-card">
            <h3><?= esc($label) ?></h3>
            <div class="g3b-payment-amount"><?= $hasOffsetCalculation ? '₹' . esc(gst_ui_money($amount)) : 'Unavailable' ?></div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if (! empty($providerPayment['preview_error'])): ?>
        <div class="alert alert-warning mt-3"><?= esc((string) $providerPayment['preview_error']) ?></div>
      <?php endif; ?>
      <?php if ($challanResponse !== []): ?>
        <div class="alert alert-info mt-3">
          <?php if (trim((string) ($providerPayment['challan_cpin'] ?? '')) !== ''): ?>
            <div><strong>CPIN / Challan ID:</strong> <?= esc((string) $providerPayment['challan_cpin']) ?></div>
          <?php endif; ?>
          <strong>Challan status:</strong>
          <?= esc((string) ($providerPayment['challan_status'] ?? '') !== '' ? (string) $providerPayment['challan_status'] : 'Status not supplied by provider') ?>
          <div>Complete the challan payment with the provider/bank, then verify the fresh cash ledger below.</div>
          <details class="mt-2">
            <summary>Challan response details</summary>
            <pre class="mt-2 mb-0"><?= esc(is_string($safeChallanResponseJson) ? $safeChallanResponseJson : '') ?></pre>
          </details>
        </div>
      <?php endif; ?>
      <?php if ($finalRetsum !== []): ?>
        <form method="post" action="<?= esc((string) ($providerPayment['official_summary_fetch_url'] ?? ''), 'attr') ?>" class="mt-3">
          <?= csrf_field() ?>
          <button type="submit" class="gst-btn"><i class="bi bi-clipboard2-check"></i> Review Final GSTR-3B Summary</button>
        </form>
      <?php endif; ?>
      <?php if ($finalRetsum === [] && $challanRequired > 0 && $challanResponse === [] && empty($providerPayment['preview_error'])): ?>
        <form method="post" action="<?= esc((string) ($providerPayment['challan_url'] ?? ''), 'attr') ?>" class="mt-3">
          <?= csrf_field() ?>
          <div class="row g-3">
            <?php foreach ([
              'email_id' => ['Email', $paymentDetails['email_id'] ?? '', 'email'],
              'mobile_num' => ['Mobile number', $paymentDetails['mobile_num'] ?? '', 'text'],
              'tp_name' => ['Taxpayer name', $paymentDetails['tp_name'] ?? '', 'text'],
              'address' => ['Address', $paymentDetails['address'] ?? '', 'text'],
            ] as $field => [$label, $default, $type]): ?>
              <div class="col-md-6">
                <label class="form-label" for="gstr3b-challan-<?= esc($field, 'attr') ?>"><?= esc($label) ?></label>
                <input class="form-control" id="gstr3b-challan-<?= esc($field, 'attr') ?>" name="<?= esc($field, 'attr') ?>" type="<?= esc($type, 'attr') ?>" value="<?= esc((string) old($field, $default), 'attr') ?>" required>
              </div>
            <?php endforeach; ?>
          </div>
          <h4 class="mt-4">Reason For Challan</h4>
          <label class="form-label" for="gstr3b-challan-reason">Reason for Challan</label>
          <select class="form-select" id="gstr3b-challan-reason" name="challan_reason" required>
            <option value="any_other_payment" <?= old('challan_reason', $challanSelection['challan_reason'] ?? '') === 'any_other_payment' ? 'selected' : '' ?>>Any Other Payment</option>
          </select>
          <h4 class="mt-4">Details of Deposit</h4>
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead>
                <tr>
                  <th>Head</th>
                  <th>Tax</th>
                  <th>Interest</th>
                  <th>Penalty</th>
                  <th>Fees</th>
                  <th>Others</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (['cgst' => 'CGST', 'igst' => 'IGST', 'cess' => 'CESS', 'sgst' => 'SGST'] as $head => $label): ?>
                  <?php $components = is_array($challanComponents[$head] ?? null) ? $challanComponents[$head] : []; ?>
                  <?php
                    $displayAmounts = [
                      'tax' => $components['tax'] ?? null,
                      'interest' => $components['interest'] ?? null,
                      'penalty' => $components['penalty'] ?? null,
                      'fee' => $components['fee'] ?? null,
                      'other' => $components['other'] ?? null,
                    ];
                    $rowTotal = array_sum(array_map(static fn ($value): float => is_numeric($value) ? (float) $value : 0.0, $displayAmounts));
                  ?>
                  <tr>
                    <th scope="row"><?= esc($label) ?></th>
                    <?php foreach ($displayAmounts as $value): ?>
                      <td class="text-end"><?= $value === null ? '—' : '₹' . esc(gst_ui_money((float) $value)) ?></td>
                    <?php endforeach; ?>
                    <td class="text-end fw-bold">₹<?= esc(gst_ui_money($rowTotal)) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="g3b-payment-summary-band">
            <strong>Total Challan Amount</strong>
            <span>₹<?= esc(gst_ui_money($challanRequired)) ?></span>
          </div>
          <p class="gst-panel-copy mt-2"><strong>Total Challan Amount in Words:</strong> <?= esc($amountInWords($challanRequired)) ?></p>
          <fieldset class="mt-4">
            <legend class="fs-6 fw-bold">Payment Mode</legend>
            <?php foreach ([
              'e_payment' => 'E-Payment',
              'over_the_counter' => 'Over The Counter',
              'neft_rtgs' => 'NEFT/RTGS',
            ] as $mode => $label): ?>
              <div class="form-check form-check-inline">
                <input class="form-check-input" id="gstr3b-payment-mode-<?= esc($mode, 'attr') ?>" name="payment_mode" type="radio" value="<?= esc($mode, 'attr') ?>" <?= old('payment_mode', $challanSelection['payment_mode'] ?? '') === $mode ? 'checked' : '' ?> required>
                <label class="form-check-label" for="gstr3b-payment-mode-<?= esc($mode, 'attr') ?>"><?= esc($label) ?></label>
              </div>
            <?php endforeach; ?>
          </fieldset>
          <p class="gst-panel-copy mt-3">The challan amount is calculated server-side from the remaining liability after lawful ITC utilization and actual cash ledger balances. No ITC amount is sent as challan cash.</p>
          <button type="submit" class="gst-btn"><i class="bi bi-receipt"></i> Generate Challan</button>
        </form>
      <?php endif; ?>
      <?php if ($finalRetsum === [] && empty($providerPayment['preview_error']) && ($challanRequired <= 0 || $challanResponse !== [])): ?>
        <form method="post" action="<?= esc((string) ($providerPayment['offset_url'] ?? ''), 'attr') ?>" class="mt-3">
          <?= csrf_field() ?>
          <button type="submit" class="gst-btn"><i class="bi bi-arrow-repeat"></i> <?= $noOffsetRequired ? 'Verify Cash Ledger &amp; Complete Payment Step' : 'Verify Cash Ledger &amp; Continue to RETOFFSET' ?></button>
        </form>
      <?php elseif ($finalRetsum !== []): ?>
        <div class="gst-panel-copy mt-3"><?= ! empty($providerPayment['no_offset_required'])
          ? 'No liability required RETOFFSET. No RETOFFSET request was submitted; final RETSUM is ready for filing.'
          : 'RETOFFSET completed. EVC has not been requested.' ?></div>
      <?php endif; ?>
    </section>
  <?php endif; ?>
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
