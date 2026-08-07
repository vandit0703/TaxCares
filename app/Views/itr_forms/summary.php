<?php
/**
 * ITR Wizard — Summary & Submit
 * Expected: $steps, $current_step, $filing, $allData, $completedSteps
 */
$allData        = $allData ?? [];
$completedSteps = $completedSteps ?? [];
$filing         = $filing ?? [];

// Helper to get step data safely
$get = function(string $key, string $field = null, $default = '') use ($allData) {
    if ($field === null) return $allData[$key] ?? [];
    return $allData[$key][$field] ?? $default;
};

$formatSummaryKey = function(string $key): string {
    $cleanKey = preg_replace('/^fin_/i', '', $key);

    $map = [
        'has_particulars_global' => 'Financial Particulars',
        'bank_balance'           => 'Bank Balance',
        'cash_balance'           => 'Cash Balance',
        'sundry_debtors'         => 'Sundry Debtors',
        'sundry_creditors'       => 'Sundry Creditors',
        'gstin'                  => 'GSTIN',
        'gst_turnover'           => 'GST Turnover',
        'business_nature'        => 'Nature of Business',
        'financial_year'         => 'Financial Year',
        'assessment_year'        => 'Assessment Year',
    ];

    if (isset($map[$cleanKey])) {
        return $map[$cleanKey];
    }

    return ucwords(str_replace('_', ' ', $cleanKey));
};

$formatSummaryVal = function(string $key, $val): string {
    $cleanKey = preg_replace('/^fin_/i', '', $key);

    if ($cleanKey === 'has_particulars_global') {
        return ((string) $val === '1' || $val === true) ? 'Yes' : 'No';
    }

    if (in_array($cleanKey, ['bank_balance', 'cash_balance', 'sundry_debtors', 'sundry_creditors', 'gst_turnover'], true) && is_numeric($val)) {
        return '₹ ' . number_format((float) $val);
    }

    return (string) $val;
};

$income  = $allData['income_source'] ?? [];
$fin     = $allData['financial'] ?? [];
$basic   = $allData['basic'] ?? [];
$address = $allData['address'] ?? [];
$completedRequiredSteps = (int) ($completedRequiredSteps ?? count($completedSteps));
$totalRequiredSteps = (int) ($totalRequiredSteps ?? max(count($steps) - 1, 0));
?>
<?php echo view('layout/itr_forms_bg'); ?>
<?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

<section class="container itr-wizard-shell">
  <div class="wizard-container">

    <?php echo view('layout/itr_page_intro', [
      'icon' => 'bi-clipboard-check',
      'title' => 'Summary & Submit',
      'subtitle' => 'Review the filing snapshot, confirm the computation, and submit only when every required section looks correct.',
      'chips' => [
        ($filing['status'] ?? 'draft') === 'submitted' ? 'Submitted filing' : 'Draft filing',
        'Final review',
      ],
    ]); ?>

    <!-- Flash messages -->
    <?php if ($msg = session()->getFlashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= esc($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Filing info bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 p-3 bg-light rounded-3 border">
      <div>
        <span class="fw-bold">Filing #<?= esc($filing['id'] ?? '') ?></span>
        <span class="ms-2 status-badge <?= ($filing['status'] ?? '') === 'submitted' ? 'badge-submitted' : 'badge-draft' ?>">
          <?= ucfirst(esc($filing['status'] ?? 'draft')) ?>
        </span>
      </div>
      <div class="text-muted small">
        FY: <strong><?= esc($fin['financial_year'] ?? ($filing['financial_year'] ?? '—')) ?></strong>
        &nbsp;|&nbsp; AY: <strong><?= esc($filing['assessment_year'] ?? '—') ?></strong>
      </div>
    </div>

    <!-- ============================== -->
    <!-- SECTION: Income Source -->
    <!-- ============================== -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-blue"><i class="bi bi-briefcase-fill"></i></span> Income Source</h6>
        <a href="<?= site_url('itr-wizard') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php if (empty($income)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <?php
          $qLabels = [
            'q1' => 'Salary/Pension',
            'q2' => 'House Property',
            'q3' => 'Business/Profession',
            'q4' => 'Capital Gains',
            'q5' => 'Other Sources',
          ];
          foreach ($qLabels as $k => $label): ?>
            <div class="summary-row">
              <span class="summary-label"><?= $label ?></span>
              <span class="summary-value">
                <?php if (($income[$k] ?? 'no') === 'yes'): ?>
                  <span class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i>Yes</span>
                <?php else: ?>
                  <span class="text-danger"><i class="bi bi-x-circle me-1"></i>No</span>
                <?php endif; ?>
              </span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- ============================== -->
    <!-- SECTION: Financial Details -->
    <!-- ============================== -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-teal"><i class="bi bi-calendar3"></i></span> Financial Details</h6>
        <a href="<?= site_url('itr-wizard/financial') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php if (empty($fin)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <div class="summary-row"><span class="summary-label">Financial Year</span><span class="summary-value"><?= esc($fin['financial_year'] ?? '') ?></span></div>
          <div class="summary-row"><span class="summary-label">PAN</span><span class="summary-value"><?= esc($fin['pan'] ?? '') ?></span></div>
          <div class="summary-row"><span class="summary-label">Date of Birth</span><span class="summary-value"><?= esc($fin['dob_dmy'] ?? $fin['dob_iso'] ?? '') ?></span></div>
        <?php endif; ?>
      </div>
    </div>

    <!-- ============================== -->
    <!-- SECTION: Basic Details -->
    <!-- ============================== -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-purple"><i class="bi bi-person-fill"></i></span> Basic Details</h6>
        <a href="<?= site_url('itr-wizard/basic') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php if (empty($basic)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <div class="summary-row"><span class="summary-label">Name</span><span class="summary-value"><?= esc(trim(($basic['first_name'] ?? '') . ' ' . ($basic['middle_name'] ?? '') . ' ' . ($basic['last_name'] ?? ''))) ?></span></div>
          <div class="summary-row"><span class="summary-label">Father's Name</span><span class="summary-value"><?= esc($basic['father_name'] ?? '') ?></span></div>
          <div class="summary-row"><span class="summary-label">Mobile</span><span class="summary-value"><?= esc($basic['mobile'] ?? '') ?></span></div>
          <div class="summary-row"><span class="summary-label">Email</span><span class="summary-value"><?= esc($basic['email'] ?? '') ?></span></div>
          <div class="summary-row"><span class="summary-label">Gender</span><span class="summary-value"><?= esc($basic['gender'] ?? '') ?></span></div>
        <?php endif; ?>
      </div>
    </div>

    <!-- ============================== -->
    <!-- SECTION: Address -->
    <!-- ============================== -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-orange"><i class="bi bi-geo-alt-fill"></i></span> Address Details</h6>
        <a href="<?= site_url('itr-wizard/address') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php if (empty($address)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <div class="summary-row"><span class="summary-label">Address</span><span class="summary-value"><?= esc(trim(($address['flat'] ?? '') . ', ' . ($address['area'] ?? ''))) ?></span></div>
          <div class="summary-row"><span class="summary-label">City / State</span><span class="summary-value"><?= esc(($address['city'] ?? '') . ', ' . ($address['state'] ?? '')) ?></span></div>
          <div class="summary-row"><span class="summary-label">Pincode</span><span class="summary-value"><?= esc($address['pincode'] ?? '') ?></span></div>
          <div class="summary-row"><span class="summary-label">Country</span><span class="summary-value"><?= esc($address['country'] ?? '') ?></span></div>
          <div class="summary-row"><span class="summary-label">Employer Category</span><span class="summary-value"><?= esc($address['employer_category'] ?? '') ?></span></div>
        <?php endif; ?>
      </div>
    </div>

    <!-- ============================== -->
    <!-- CONDITIONAL SECTIONS -->
    <!-- ============================== -->

    <?php if (($income['q1'] ?? 'no') === 'yes'): ?>
    <!-- Salary -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-blue"><i class="bi bi-cash-stack"></i></span> Salary Details</h6>
        <a href="<?= site_url('itr-wizard/salary') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php $salary = $allData['salary'] ?? []; ?>
        <?php if (empty($salary)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <?php foreach ($salary as $k => $v): ?>
            <?php if (!is_array($v)): ?>
              <div class="summary-row"><span class="summary-label"><?= esc($formatSummaryKey($k)) ?></span><span class="summary-value"><?= esc($formatSummaryVal($k, $v)) ?></span></div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (($income['q2'] ?? 'no') === 'yes'): ?>
    <!-- House Property -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-green"><i class="bi bi-house-fill"></i></span> House Property</h6>
        <a href="<?= site_url('itr-wizard/house-property') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php $house = $allData['house_property'] ?? []; ?>
        <?php if (empty($house)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <?php foreach ($house as $k => $v): ?>
            <?php if (!is_array($v)): ?>
              <div class="summary-row"><span class="summary-label"><?= esc($formatSummaryKey($k)) ?></span><span class="summary-value"><?= esc($formatSummaryVal($k, $v)) ?></span></div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (($income['q3'] ?? 'no') === 'yes'): ?>
    <!-- Presumptive Income -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-orange"><i class="bi bi-person-workspace"></i></span> Presumptive Income</h6>
        <a href="<?= site_url('itr-wizard/presumptive-income') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php $presump = $allData['presumptive'] ?? []; ?>
        <?php if (empty($presump)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <?php foreach ($presump as $k => $v): ?>
            <?php if (!is_array($v)): ?>
              <div class="summary-row"><span class="summary-label"><?= esc($formatSummaryKey($k)) ?></span><span class="summary-value"><?= esc($formatSummaryVal($k, $v)) ?></span></div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (($income['q4'] ?? 'no') === 'yes' || ($income['q5'] ?? 'no') === 'yes'): ?>
    <!-- Other Income -->
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip chip-red"><i class="bi bi-cash-coin"></i></span> Other Income</h6>
        <a href="<?= site_url('itr-wizard/other-income') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php $other = $allData['other_income'] ?? []; ?>
        <?php if (empty($other)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <?php foreach ($other as $k => $v): ?>
            <?php if (!is_array($v)): ?>
              <div class="summary-row"><span class="summary-label"><?= esc($formatSummaryKey($k)) ?></span><span class="summary-value"><?= esc($formatSummaryVal($k, $v)) ?></span></div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- ============================== -->
    <!-- ALWAYS-SHOWN SECTIONS -->
    <!-- ============================== -->

    <?php
    $alwaysSections = [
      ['key' => 'deduction',     'label' => 'Deductions',     'icon' => 'bi-shield-check',   'chip' => 'chip-indigo', 'url' => 'deduction'],
      ['key' => 'bank_details',  'label' => 'Bank Details',   'icon' => 'bi-bank',           'chip' => 'chip-teal',   'url' => 'bank-details'],
      ['key' => 'prepaid_taxes', 'label' => 'Prepaid Taxes',  'icon' => 'bi-receipt',        'chip' => 'chip-sky',    'url' => 'prepaid-taxes'],
      ['key' => 'extra_details', 'label' => 'Extra Details',  'icon' => 'bi-card-list',      'chip' => 'chip-purple', 'url' => 'extra-details'],
      ['key' => 'computation',   'label' => 'Computation',    'icon' => 'bi-calculator',     'chip' => 'chip-blue',   'url' => 'computation'],
    ];
    foreach ($alwaysSections as $sec):
      $secData = $allData[$sec['key']] ?? [];
    ?>
    <div class="summary-section">
      <div class="summary-header">
        <h6><span class="chip <?= $sec['chip'] ?>"><i class="bi <?= $sec['icon'] ?>"></i></span> <?= $sec['label'] ?></h6>
        <a href="<?= site_url('itr-wizard/' . $sec['url']) ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
      </div>
      <div class="summary-body">
        <?php if (empty($secData)): ?>
          <div class="empty-step">Not completed yet</div>
        <?php else: ?>
          <?php foreach ($secData as $k => $v): ?>
            <?php if (!is_array($v) && $v !== '' && $v !== null): ?>
              <div class="summary-row"><span class="summary-label"><?= esc($formatSummaryKey($k)) ?></span><span class="summary-value"><?= esc($formatSummaryVal($k, $v)) ?></span></div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- ============================== -->
    <!-- TAX COMPUTATION SUMMARY -->
    <!-- ============================== -->
    <?php
      $t = $tax ?? [];
      $fmtR = function($val) {
          $v = (int) ($val ?? 0);
          $sign = $v < 0 ? '- ' : '';
          return $sign . '₹ ' . number_format(abs($v));
      };
    ?>
    <?php if (!empty($t)): ?>
    <div class="summary-section summary-section--tax">
      <div class="summary-header summary-header--tax">
        <h6><span class="chip chip-blue"><i class="bi bi-calculator-fill"></i></span> Tax Computation (New Regime)</h6>
        <a href="<?= site_url('itr-wizard/computation') ?>" class="edit-link text-primary"><i class="bi bi-pencil-square me-1"></i>View</a>
      </div>
      <div class="summary-body">
        <div class="summary-row"><span class="summary-label">Income from Salary (net)</span><span class="summary-value"><?= $fmtR($t['salary_net'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label">Income from House Property</span><span class="summary-value"><?= $fmtR($t['house_property_net'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label">Income from Business</span><span class="summary-value"><?= $fmtR($t['presumptive_net'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label">Income from Other Sources</span><span class="summary-value"><?= $fmtR($t['other_income_net'] ?? 0) ?></span></div>
        <div class="summary-row summary-row--highlight"><span class="summary-label fw-bold">Gross Total Income</span><span class="summary-value fw-bold"><?= $fmtR($t['gross_total_income'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label">Less: Deductions</span><span class="summary-value"><?= $fmtR($t['total_deductions'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label fw-bold">Total Taxable Income</span><span class="summary-value fw-bold"><?= $fmtR($t['total_income'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label">Tax on Income</span><span class="summary-value"><?= $fmtR($t['tax_on_income'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label">Less: Rebate u/s 87A</span><span class="summary-value"><?= $fmtR($t['rebate'] ?? 0) ?></span></div>
        <?php if (($t['surcharge'] ?? 0) > 0): ?>
        <div class="summary-row"><span class="summary-label">Surcharge</span><span class="summary-value"><?= $fmtR($t['surcharge']) ?></span></div>
        <?php endif; ?>
        <div class="summary-row"><span class="summary-label">Health &amp; Education Cess (4%)</span><span class="summary-value"><?= $fmtR($t['cess'] ?? 0) ?></span></div>
        <div class="summary-row summary-row--highlight"><span class="summary-label fw-bold">Total Tax Liability</span><span class="summary-value fw-bold"><?= $fmtR($t['total_tax_liability'] ?? 0) ?></span></div>
        <div class="summary-row"><span class="summary-label">Less: Taxes Already Paid</span><span class="summary-value"><?= $fmtR($t['taxes_paid'] ?? 0) ?></span></div>
        <?php
          $np = $t['net_payable'] ?? 0;
          $npColor = $np < 0 ? 'text-success' : ($np > 0 ? 'text-danger' : 'text-muted');
          $npLabel = $np < 0 ? 'Refundable' : ($np > 0 ? 'Net Tax Payable' : 'No Tax Due');
        ?>
        <div class="summary-row p-2 rounded-3 mt-2 <?= $np < 0 ? 'bg-success bg-opacity-10' : ($np > 0 ? 'bg-danger bg-opacity-10' : 'bg-light') ?>">
          <span class="summary-label fw-bold <?= $npColor ?>"><?= $npLabel ?></span>
          <span class="summary-value fw-bold <?= $npColor ?>"><?= $fmtR($np) ?></span>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- ============================== -->
    <!-- COMPLETION STATUS -->
    <!-- ============================== -->
    <div class="card border-0 bg-light rounded-3 p-3 mb-3">
      <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-bar-chart-fill text-primary"></i>
        <strong>Completion Status</strong>
      </div>
      <?php
      $totalSteps = $totalRequiredSteps;
      $completed  = $completedRequiredSteps;
      $pct = $totalSteps > 0 ? round(($completed / $totalSteps) * 100) : 0;
      ?>
      <div class="progress mb-2 itr-progress-slim">
        <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
      </div>
      <small class="text-muted"><?= $completed ?> of <?= $totalSteps ?> steps completed (<?= $pct ?>%)</small>
    </div>

    <!-- ============================== -->
    <!-- PAYMENT + SUBMIT -->
    <!-- ============================== -->

    <?php
      $filingStatus   = $filing['status'] ?? 'draft';
      $paymentDone    = $payment_done ?? false;
      $amountDisplay  = $payment_amount_display ?? '₹10';
      $planLabel      = $payment_plan_label ?? 'Standard Filing Plan';
      $amountPaise    = (int) ($payment_amount_paise ?? 1000);
      $basic          = $allData['basic'] ?? [];
      $financial      = $allData['financial'] ?? [];
      $prefillName    = trim(implode(' ', array_filter([
          trim((string) ($basic['first_name']  ?? '')),
          trim((string) ($basic['middle_name'] ?? '')),
          trim((string) ($basic['last_name']   ?? '')),
      ])));
      $prefillEmail   = trim((string) ($basic['email'] ?? ''));
      $prefillContact = trim((string) ($basic['mobile'] ?? ''));
    ?>

    <?php if ($filingStatus !== 'submitted'): ?>

      <!-- Pricing card (informational only; server always recalculates) -->
      <div class="card border-0 shadow-sm mb-4 rounded-4" style="background:linear-gradient(135deg,#f0f9ff 0%,#e0f2fe 100%);">
        <div class="card-body px-4 py-3">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
              <div class="fw-bold text-dark" style="font-size:1.05rem;">
                <i class="bi bi-shield-check text-primary me-2"></i><?= esc($planLabel) ?>
              </div>
              <div class="text-muted small mt-1">One-time filing fee &bull; Secure payment via Razorpay</div>
            </div>
            <div class="text-end">
              <span class="badge rounded-pill px-3 py-2 fs-6 fw-bold text-white" id="planFeeDisplay" style="background:#1d4ed8;"><?= esc($amountDisplay) ?></span>
            </div>
          </div>
          <div class="mt-2 d-flex flex-wrap gap-2" style="font-size:0.82rem;">
            <span class="text-success"><i class="bi bi-lock-fill me-1"></i>256-bit SSL</span>
            <span class="text-success"><i class="bi bi-patch-check-fill me-1"></i>RBI-regulated gateway</span>
            <span class="text-success"><i class="bi bi-credit-card-2-front-fill me-1"></i>Cards &bull; UPI &bull; Net Banking</span>
          </div>
        </div>
      </div>

      <?php if ($paymentDone): ?>
        <!-- Payment already captured (e.g. user returned to summary after paying) -->
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
          <i class="bi bi-check-circle-fill fs-5"></i>
          <span>Payment of <strong><?= esc($amountDisplay) ?></strong> received. You can now submit your ITR.</span>
        </div>
      <?php endif; ?>

      <form id="summarySubmitForm">
        <?= csrf_field() ?>
        <div class="submit-card itr-actions">
          <div class="form-check summary-declaration text-start mb-3 d-inline-block">
            <input class="form-check-input" type="checkbox" id="declarationCheck" name="declaration_agree" value="1" required>
            <label class="form-check-label ms-2" for="declarationCheck">
              I declare that the information provided is correct and complete to the best of my knowledge and belief.
            </label>
          </div>

          <!-- Coupon Code Section -->
          <?php $hasCoupon = !empty($applied_coupon); ?>
          <div class="card border border-primary border-opacity-25 bg-white rounded-3 p-3 mb-3 text-start mx-auto shadow-sm" style="max-width: 460px;" >
            <label for="couponCodeInput" class="form-label fw-bold text-dark small mb-2 d-flex align-items-center justify-content-between">
              <span><i class="bi bi-ticket-perforated-fill text-primary me-1"></i> Have a Coupon Code?</span>
              <span class="badge bg-primary bg-opacity-10 text-primary fw-normal px-2 py-1 small">ITR Discount</span>
            </label>

            <div id="appliedCouponContainer" class="<?= $hasCoupon ? '' : 'd-none' ?>">
              <div class="d-flex align-items-center justify-content-between bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 p-2 px-3">
                <div>
                  <span class="badge text-bg-success font-monospace me-1 fs-6" id="appliedCouponCode"><?= esc($applied_coupon['coupon_code'] ?? '') ?></span>
                  <span class="small fw-semibold text-success ms-1" id="appliedCouponText">
                    <?= esc($applied_coupon['discount_percentage'] ?? 0) ?>% OFF (Saved <?= esc($applied_coupon['discount_amount_display'] ?? '') ?>)
                  </span>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 ms-2" id="removeCouponBtn" title="Remove Coupon">
                  <i class="bi bi-x-lg me-1"></i>Remove
                </button>
              </div>
            </div>

            <div id="couponInputContainer" class="<?= $hasCoupon ? 'd-none' : '' ?>">
              <div class="input-group">
                <input type="text" id="couponCodeInput" class="form-control font-monospace text-uppercase" placeholder="Enter coupon code (e.g. SAVE20)" maxlength="50">
                <button type="button" class="btn btn-primary fw-semibold" id="applyCouponBtn">
                  <i class="bi bi-check2-circle me-1"></i>Apply
                </button>
              </div>
              <div id="couponFeedback" class="small mt-2 d-none"></div>
            </div>
          </div>

          <!-- Status message area -->
          <div id="paymentStatusMsg" class="alert d-none mb-3" role="alert"></div>

          <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
            <a href="<?= $back_url ?>" class="btn btn-outline-secondary fw-bold px-4" id="backBtn">
              <i class="bi bi-arrow-left me-1"></i>Back to Computation
            </a>
            <button type="submit" class="btn btn-primary fw-bold px-4" id="submitBtn" disabled>
              <i class="bi bi-credit-card me-1"></i><span id="payBtnText">Pay <?= esc($amountDisplay) ?> &amp; Submit ITR</span>
            </button>
          </div>
        </div>
      </form>

      <!-- Razorpay checkout script (loaded only when needed) -->
      <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

      <script>
      (function () {
        'use strict';

        var declarationCheck       = document.getElementById('declarationCheck');
        var submitBtn              = document.getElementById('submitBtn');
        var backBtn                = document.getElementById('backBtn');
        var statusMsg              = document.getElementById('paymentStatusMsg');
        var form                   = document.getElementById('summarySubmitForm');

        var applyCouponBtn         = document.getElementById('applyCouponBtn');
        var removeCouponBtn        = document.getElementById('removeCouponBtn');
        var couponCodeInput        = document.getElementById('couponCodeInput');
        var couponFeedback         = document.getElementById('couponFeedback');
        var couponInputContainer   = document.getElementById('couponInputContainer');
        var appliedCouponContainer = document.getElementById('appliedCouponContainer');
        var appliedCouponCode      = document.getElementById('appliedCouponCode');
        var appliedCouponText      = document.getElementById('appliedCouponText');
        var planFeeDisplay         = document.getElementById('planFeeDisplay');
        var payBtnText             = document.getElementById('payBtnText');

        var CREATE_ORDER_URL  = <?= json_encode(site_url('itr-wizard/payment/create-order')) ?>;
        var VERIFY_URL        = <?= json_encode(site_url('itr-wizard/payment/verify')) ?>;
        var SUCCESS_URL       = <?= json_encode(site_url('itr-wizard/summary/success')) ?>;
        var APPLY_COUPON_URL  = <?= json_encode(site_url('itr-wizard/coupon/apply')) ?>;
        var REMOVE_COUPON_URL = <?= json_encode(site_url('itr-wizard/coupon/remove')) ?>;
        var AMOUNT_DISPLAY    = <?= json_encode($amountDisplay) ?>;
        var PREFILL_NAME      = <?= json_encode($prefillName) ?>;
        var PREFILL_EMAIL     = <?= json_encode($prefillEmail) ?>;
        var PREFILL_CONTACT   = <?= json_encode($prefillContact) ?>;

        if (applyCouponBtn) {
          applyCouponBtn.addEventListener('click', function () {
            var code = (couponCodeInput.value || '').trim().toUpperCase();
            if (!code) {
              showCouponFeedback('Please enter a coupon code.', 'danger');
              return;
            }

            applyCouponBtn.disabled = true;
            applyCouponBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Applying...';
            hideCouponFeedback();

            var formData = new FormData();
            formData.append('coupon_code', code);
            var csrfInput = form.querySelector('input[name="<?= csrf_token() ?>"]');
            if (csrfInput) {
              formData.append(csrfInput.name, csrfInput.value);
            }

            fetch(APPLY_COUPON_URL, {
              method: 'POST',
              headers: { 'X-Requested-With': 'XMLHttpRequest' },
              body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
              applyCouponBtn.disabled = false;
              applyCouponBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Apply';

              if (data.csrf_name && data.csrf_token) {
                var csrfInput = form.querySelector('input[name="' + data.csrf_name + '"]');
                if (csrfInput) csrfInput.value = data.csrf_token;
              }

              if (data.success) {
                AMOUNT_DISPLAY = data.final_amount_display;
                appliedCouponCode.textContent = data.coupon_code;
                appliedCouponText.textContent = data.discount_percentage + '% OFF (Saved ' + data.discount_amount_display + ')';
                couponInputContainer.classList.add('d-none');
                appliedCouponContainer.classList.remove('d-none');
                
                if (planFeeDisplay) planFeeDisplay.textContent = data.final_amount_display;
                if (payBtnText) payBtnText.textContent = 'Pay ' + data.final_amount_display + ' & Submit ITR';
                showCouponFeedback(data.message, 'success');
              } else {
                showCouponFeedback(data.message || 'Failed to apply coupon.', 'danger');
              }
            })
            .catch(function() {
              applyCouponBtn.disabled = false;
              applyCouponBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Apply';
              showCouponFeedback('An error occurred. Please try again.', 'danger');
            });
          });
        }

        if (removeCouponBtn) {
          removeCouponBtn.addEventListener('click', function () {
            removeCouponBtn.disabled = true;
            var formData = new FormData();
            var csrfInput = form.querySelector('input[name="<?= csrf_token() ?>"]');
            if (csrfInput) {
              formData.append(csrfInput.name, csrfInput.value);
            }

            fetch(REMOVE_COUPON_URL, {
              method: 'POST',
              headers: { 'X-Requested-With': 'XMLHttpRequest' },
              body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
              removeCouponBtn.disabled = false;
              if (data.csrf_name && data.csrf_token) {
                var csrfInput = form.querySelector('input[name="' + data.csrf_name + '"]');
                if (csrfInput) csrfInput.value = data.csrf_token;
              }

              if (data.success) {
                AMOUNT_DISPLAY = data.base_amount_display;
                couponCodeInput.value = '';
                appliedCouponContainer.classList.add('d-none');
                couponInputContainer.classList.remove('d-none');
                if (planFeeDisplay) planFeeDisplay.textContent = data.base_amount_display;
                if (payBtnText) payBtnText.textContent = 'Pay ' + data.base_amount_display + ' & Submit ITR';
                hideCouponFeedback();
              }
            })
            .catch(function() {
              removeCouponBtn.disabled = false;
            });
          });
        }

        function showCouponFeedback(msg, type) {
          couponFeedback.className = 'small mt-2 alert alert-' + type + ' py-1 px-2 mb-0';
          couponFeedback.textContent = msg;
          couponFeedback.classList.remove('d-none');
        }

        function hideCouponFeedback() {
          couponFeedback.classList.add('d-none');
          couponFeedback.textContent = '';
        }

        // ---- Helpers --------------------------------------------------------

        function showStatus(msg, type) {
          statusMsg.textContent = msg;
          statusMsg.className   = 'alert alert-' + type + ' mb-3';
        }

        function hideStatus() {
          statusMsg.className = 'alert d-none mb-3';
        }

        function btnReset() {
          submitBtn.disabled   = !declarationCheck.checked;
          submitBtn.innerHTML  = '<i class="bi bi-credit-card me-1"></i>Pay ' + AMOUNT_DISPLAY + ' &amp; Submit ITR';
          if (backBtn) backBtn.classList.remove('d-none');
        }

        function btnLoading(text) {
          submitBtn.disabled  = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + text;
          if (backBtn) backBtn.classList.add('d-none');
        }

        // ---- Declaration toggle --------------------------------------------

        declarationCheck.addEventListener('change', function () {
          submitBtn.disabled = !this.checked;
        });

        // ---- Main payment flow ---------------------------------------------

        form.addEventListener('submit', function (e) {
          e.preventDefault();
          hideStatus();
          btnLoading('Creating order…');

          // Collect the CSRF token from the form (regenerate=true means we
          // must pass the fresh token received in each response forward)
          var csrfName  = null;
          var csrfToken = null;
          var csrfInput = form.querySelector('input[type="hidden"]');
          if (csrfInput) {
            csrfName  = csrfInput.name;
            csrfToken = csrfInput.value;
          }

          var fd = new FormData(form);

          // Step 1 — Create Razorpay order server-side
          fetch(CREATE_ORDER_URL, {
            method:  'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body:    fd,
          })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (data.already_paid || (data.success && data.already_paid)) {
              // Edge case: user already paid in another tab
              window.location.href = data.redirect || SUCCESS_URL;
              return;
            }

            if (!data.success) {
              if (data.redirect) { window.location.href = data.redirect; return; }
              showStatus(data.message || 'Unable to create payment order. Please try again.', 'danger');
              btnReset();
              return;
            }

            // Update CSRF tokens for the next request
            if (data.csrf_name && data.csrf_token) {
              csrfName  = data.csrf_name;
              csrfToken = data.csrf_token;
              if (csrfInput) {
                csrfInput.name  = csrfName;
                csrfInput.value = csrfToken;
              }
            }

            // Step 2 — Open Razorpay checkout popup
            var options = {
              key:         data.key_id,
              amount:      data.amount,
              currency:    data.currency || 'INR',
              order_id:    data.order_id,
              name:        '1TaxCares',
              description: 'ITR Filing Fee — ' + AMOUNT_DISPLAY,
              image:       '',
              prefill: {
                name:    PREFILL_NAME,
                email:   PREFILL_EMAIL,
                contact: PREFILL_CONTACT,
              },
              theme:  { color: '#1d4ed8' },
              modal: {
                ondismiss: function () {
                  showStatus('Payment cancelled. Your draft is safe — you can retry anytime.', 'warning');
                  btnReset();
                },
              },
              handler: function (rzpResponse) {
                // Step 3 — Verify signature and submit ITR
                btnLoading('Verifying payment…');
                doVerify(rzpResponse, csrfName, csrfToken);
              },
            };

            var rzp = new window.Razorpay(options);

            rzp.on('payment.failed', function (response) {
              showStatus(
                'Payment failed: ' + (response.error.description || 'Unknown error') +
                '. Your draft is safe — please try again.',
                'danger'
              );
              btnReset();
            });

            rzp.open();
            // Restore button while modal is open so user can close and retry
            submitBtn.disabled  = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Awaiting payment…';
          })
          .catch(function () {
            showStatus('Network error. Please check your connection and try again.', 'danger');
            btnReset();
          });
        });

        // ---- Verify payment (Step 3) ----------------------------------------

        function doVerify(rzpResponse, csrfName, csrfToken) {
          hideStatus();

          var fd2 = new FormData();
          if (csrfName && csrfToken) {
            fd2.append(csrfName, csrfToken);
          }
          fd2.append('razorpay_order_id',   rzpResponse.razorpay_order_id);
          fd2.append('razorpay_payment_id',  rzpResponse.razorpay_payment_id);
          fd2.append('razorpay_signature',   rzpResponse.razorpay_signature);

          fetch(VERIFY_URL, {
            method:  'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body:    fd2,
          })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (data.success) {
              btnLoading('Submitting ITR…');
              window.location.href = data.redirect || SUCCESS_URL;
              return;
            }
            showStatus(data.message || 'Verification failed. Please contact support if amount was deducted.', 'danger');
            btnReset();
          })
          .catch(function () {
            showStatus(
              'Network error during verification. If amount was deducted please contact support.',
              'danger'
            );
            btnReset();
          });
        }

      }());
      </script>

    <?php endif; ?>

  </div>
</section>
