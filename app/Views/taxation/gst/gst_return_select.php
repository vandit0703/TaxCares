<?php
/** @var array $party */
/** @var array $authStatus */
$name  = esc($party['party_name']);
$gstin = esc($party['party_gstin']);
$state = esc($party['state_code']);
$gstType = 'Regular';

$returnPeriod = (string) ($party['return_period'] ?? '');
$formattedReturnPeriod = '';
$financialYear = '';
if (preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/', $returnPeriod, $rpMatches)) {
    $formattedReturnPeriod = $rpMatches[1] . '/' . $rpMatches[2];
    $rpMonth = (int) $rpMatches[1];
    $rpYear  = (int) $rpMatches[2];
    $financialYear = $rpMonth >= 4
        ? 'FY ' . $rpYear . '-' . substr((string)($rpYear + 1), 2)
        : 'FY ' . ($rpYear - 1) . '-' . substr((string)$rpYear, 2);
}
?>

<?= view('taxation/gst/partials/return_nav_card_styles') ?>

<style>
/* ─── Shell ─────────────────────────────────────────────── */
.gr-shell { padding: 1.4rem; }

/* ─── Hero ───────────────────────────────────────────────── */
.gr-hero {
  border-radius: var(--radius-lg);
  padding: 1.5rem 1.8rem;
  background: linear-gradient(135deg, var(--brand-teal-start) 0%, var(--brand-blue-start) 55%, var(--brand-purple-start) 100%);
  color: #fff;
  position: relative;
  overflow: hidden;
  margin-bottom: 1.6rem;
  display: flex;
  align-items: center;
  gap: 1rem;
}

.gr-hero::before {
  content: "";
  position: absolute;
  width: 180px;
  height: 180px;
  border-radius: 999px;
  background: rgba(255,255,255,.08);
  top: 40px;
  left: 40%;
}

.gr-hero > * {
  position: relative;
  z-index: 1;
}

.gr-hero-avatar {
  width: 72px;
  height: 72px;
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 0 0 auto;
  font-family: var(--font-display);
  font-size: 1.45rem;
  font-weight: 800;
  background: rgba(255,255,255,.18);
  border: 1.5px solid rgba(255,255,255,.28);
  color: #fff;
}

.gr-hero-info {
  min-width: 0;
}

.gr-hero-info h2 {
  color: #fff !important;
  margin: 0;
  font-size: clamp(1.5rem, 2.8vw, 2.1rem);
  font-family: var(--font-display);
  font-weight: 800;
}

.gr-hero-info p {
  margin: .3rem 0 0;
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: .6rem;
  color: rgba(255,255,255,.88);
}

.gr-hero-gstin {
  display: inline-flex;
  align-items: center;
  padding: .16rem .55rem;
  border-radius: 999px;
  background: rgba(255,255,255,.14);
  border: 1px solid rgba(255,255,255,.22);
  font-weight: 800;
  letter-spacing: .2px;
}

.gr-hero-fy,
.gr-hero-rp {
  display: inline-flex;
  align-items: center;
  padding: .22rem .7rem;
  border-radius: 999px;
  font-size: .92rem;
  font-weight: 700;
  letter-spacing: .2px;
}
.gr-hero-fy {
  background: rgba(255,255,255,.18);
  border: 1px solid rgba(255,255,255,.30);
  color: #fff;
}
.gr-hero-rp {
  background: rgba(255,255,255,.12);
  border: 1px solid rgba(255,255,255,.22);
  color: rgba(255,255,255,.92);
}

@media (max-width: 760px) {
  .gr-hero {
    padding: 1.25rem;
    flex-direction: column;
    align-items: flex-start;
  }
}

/* ─── Section label ──────────────────────────────────────── */
.gr-section-label {
  font-size: .8rem;
  font-family: var(--font-display);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .6px;
  color: var(--ink-soft);
  margin-bottom: .85rem;
}

/* ─── Return-type cards ──────────────────────────────────── */
</style>

<div class="gr-shell">

  <a href="<?= site_url('tax/gst-parties') ?>" class="gr-back">
    <i class="bi bi-arrow-left-circle"></i> Back to Party List
  </a>

  <!-- Hero -->
  <div class="gr-hero">
    <?php
      $words    = array_filter(explode(' ', trim($party['party_name'])));
      $initials = strtoupper(implode('', array_map(fn($w) => $w[0], array_slice(array_values($words), 0, 2))));
    ?>
    <div class="gr-hero-avatar"><?= esc($initials) ?></div>
    <div class="gr-hero-info">
      <h2><?= $name ?></h2>
      <p>
        <span class="gr-hero-gstin"><?= $gstin ?></span>
        <span>State: <?= $state ?></span>
        <span class="gr-hero-type"><i class="bi bi-patch-check"></i> GST Type: <?= esc($gstType) ?></span>
        <?php if ($financialYear !== ''): ?><span class="gr-hero-fy"><?= esc($financialYear) ?></span><?php endif; ?>
        <?php if ($formattedReturnPeriod !== ''): ?><span class="gr-hero-rp"><?= esc($formattedReturnPeriod) ?></span><?php endif; ?>
        <?php if (! empty($party['contact_name'])): ?>
          <span>· <?= esc($party['contact_name']) ?></span>
        <?php endif; ?>
      </p>
    </div>
  </div>

  <div class="gr-section-label">Select Return Type</div>

  <!-- Return-type cards -->
  <div class="gr-cards">

    <!-- GSTR-1 -->
    <!-- <a href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr1-form') ?>" -->
    <a href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr1') ?>"

       class="gr-card"
       style="--card-gradient: linear-gradient(135deg,#1d4ed8 0%,#2563eb 50%,#3b82f6 100%);
              --card-shadow: rgba(37,99,235,.35);">
      <div class="gr-card-top">
        <div class="gr-card-icon"><i class="bi bi-receipt-cutoff"></i></div>
        <div>
          <div class="gr-card-label">GSTR-1</div>
          <div class="gr-card-sublabel">Outward Supplies</div>
        </div>
      </div>
      <div class="gr-card-desc">
        Report details of all outward supplies (sales) made during the tax period including B2B, B2CS, exports, credit/debit notes and advances received.
      </div>
      <div class="gr-card-footer">
        Start Filing <i class="bi bi-arrow-right"></i>
      </div>
    </a>

    <!-- GSTR-2B -->
    <a href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr2b') ?>"
       class="gr-card"
       style="--card-gradient: linear-gradient(135deg,#6d28d9 0%,#7c3aed 50%,#8b5cf6 100%);
              --card-shadow: rgba(124,58,237,.35);">
      <div class="gr-card-top">
        <div class="gr-card-icon"><i class="bi bi-file-earmark-text"></i></div>
        <div>
          <div class="gr-card-label">GSTR-2B</div>
          <div class="gr-card-sublabel">Input Tax Credit</div>
        </div>
      </div>
      <div class="gr-card-desc">
        Auto-generated static statement of Input Tax Credit (ITC) available to you based on GSTR-1 filed by your suppliers for the tax period.
      </div>
      <div class="gr-card-footer">
        View Statement <i class="bi bi-arrow-right"></i>
      </div>
    </a>

    <!-- GSTR-3B -->
    <a href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr3b') ?>"
       class="gr-card"
       style="--card-gradient: linear-gradient(135deg,#0891b2 0%,#0ea5e9 50%,#38bdf8 100%);
              --card-shadow: rgba(14,165,233,.35);">
      <div class="gr-card-top">
        <div class="gr-card-icon"><i class="bi bi-bar-chart-steps"></i></div>
        <div>
          <div class="gr-card-label">GSTR-3B</div>
          <div class="gr-card-sublabel">Monthly Summary</div>
        </div>
      </div>
      <div class="gr-card-desc">
        File your monthly self-declared summary return covering total outward taxable supplies, ITC claimed, and net tax liability payable for the period.
      </div>
      <div class="gr-card-footer">
        Start Filing <i class="bi bi-arrow-right"></i>
      </div>
    </a>

  </div>
</div>
