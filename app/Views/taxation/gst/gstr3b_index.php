<?php
helper('gst_ui');

$party = $party ?? [];
$summary = $summary ?? [];
$overviewCards = $overviewCards ?? [];
$sectionCards = $sectionCards ?? [];
$summaryGroups = $summaryGroups ?? [];
$alerts = $alerts ?? [];
$workflow = $workflow ?? [];
$analytics = $analytics ?? ['charts' => []];
$hasData = (bool) ($hasData ?? false);
$pid = esc((string) ($party['id'] ?? ''));
$emptyState = gst_ui_empty_message('gstr3b');
?>

<?= view('taxation/gst/partials/return_nav_card_styles') ?>

<style>
  .g3b-dashboard-index .gst-tone-cyan { --gst-stat-color: #0891b2; --gst-stat-glow: rgba(8, 145, 178, 0.1); }
  .g3b-dashboard-index .gst-tone-emerald { --gst-stat-color: #059669; --gst-stat-glow: rgba(5, 150, 105, 0.1); }
  .g3b-dashboard-index .gst-summary-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; }
  .g3b-dashboard-index .g3b-index-actions-wrap { display:flex; justify-content:center; width:100%; }
  .g3b-dashboard-index .g3b-index-actions { display:flex; flex-wrap:wrap; gap:.85rem; align-items:center; justify-content:center; }
  .g3b-dashboard-index .g3b-index-action { display:inline-flex; align-items:center; justify-content:center; gap:.55rem; min-width:200px; padding:.9rem 1.2rem; border-radius:14px; text-decoration:none; font-weight:800; }
  .g3b-dashboard-index .g3b-index-action--primary { background:linear-gradient(135deg,#0f766e,#14b8a6); color:#fff; box-shadow:0 14px 28px rgba(15,118,110,.18); }
  .g3b-dashboard-index .g3b-index-action--secondary { background:linear-gradient(135deg,#d97706,#f59e0b); color:#fff; box-shadow:0 14px 28px rgba(217,119,6,.18); }
  .g3b-dashboard-index .g3b-index-action:hover { color:#fff; transform:translateY(-1px); }
  @media (max-width:1080px) {
    .g3b-dashboard-index .gst-summary-grid { grid-template-columns:1fr; }
    .g3b-dashboard-index .g3b-index-actions-wrap { justify-content:stretch; }
    .g3b-dashboard-index .g3b-index-actions { flex-direction:column; align-items:stretch; }
    .g3b-dashboard-index .g3b-index-action { width:100%; }
  }
</style>

<div class="gst-shell g3b-dashboard-index">
  <a href="<?= site_url('tax/gst-return/' . $pid) ?>" class="gr-back"><i class="bi bi-arrow-left-circle"></i> Back to Return Types</a>

  <section class="gst-hero">
    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start">
      <div>
        <h2 class="gst-hero-title"><i class="bi bi-journal-check"></i> GSTR-3B Filing Dashboard</h2>
        <!-- <p class="gst-hero-copy">Enterprise-grade review workspace for outward liability, interstate reporting, eligible ITC, exempt turnover, interest, tax payment, liability adjustments, net payable, and filing analytics without changing backend GST logic.</p> -->
        <div class="gst-chip-row">
          <span class="gst-chip"><?= esc((string) ($party['party_name'] ?? 'Selected Party')) ?></span>
          <span class="gst-chip">GSTIN: <?= esc((string) ($party['party_gstin'] ?? '-')) ?></span>
          <span class="gst-chip">Period: <?= esc((string) ($summary['period'] ?? '-')) ?></span>
          <span class="gst-chip">Generated: <?= esc((string) ($summary['generated_on'] ?? '-')) ?></span>
        </div>
      </div>
    </div>
  </section>

  <section class="gst-grid-cards mt-3">
    <?php foreach ($overviewCards as $card): ?>
      <article class="gst-stat-card gst-tone-<?= esc((string) ($card['tone'] ?? 'blue')) ?>">
        <div class="gst-stat-head">
          <div>
            <div class="gst-stat-label"><?= esc((string) ($card['title'] ?? '')) ?></div>
            <div class="gst-stat-value"><?= esc(gst_ui_card_value($card)) ?></div>
          </div>
          <span class="gst-stat-icon"><i class="bi <?= esc((string) ($card['icon'] ?? 'bi-graph-up')) ?>"></i></span>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <?php if (! $hasData): ?>
    <section class="gst-empty mt-3">
      <div class="gst-empty-icon"><i class="bi bi-database-x"></i></div>
      <div class="gst-empty-title"><?= esc($emptyState['title']) ?></div>
      <p class="gst-empty-copy"><?= esc($emptyState['detail']) ?></p>
      <div class="gst-empty-actions">
        <a href="<?= current_url() ?>" class="gst-btn-secondary"><i class="bi bi-arrow-clockwise"></i> Refresh data</a>
        <a href="<?= site_url('tax/gst-return/' . $pid) ?>" class="gst-btn-ghost"><i class="bi bi-arrow-left"></i> Back to return types</a>
      </div>
    </section>
  <?php else: ?>
    <section class="gst-panel mt-3">
      <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start mb-3">
        <div>
          <h3 class="gst-panel-title">Section Navigator</h3>
          <p class="gst-panel-copy">Use the section cards for focused drilldown. All GSTR-3B tables remain editable within each section workspace.</p>
        </div>
      </div>
      <div class="gr-cards">
        <?php foreach ($sectionCards as $card): ?>
          <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr3b/' . $card['slug']) ?>" class="gr-card" style="--card-gradient: <?= esc((string) ($card['gradient'] ?? 'linear-gradient(135deg,#0f766e,#14b8a6)')) ?>; --card-shadow: <?= esc((string) ($card['shadow'] ?? 'rgba(15,118,110,.24)')) ?>;">
            <div>
              <div class="gr-card-top">
                <div class="gr-card-icon"><i class="bi <?= esc((string) ($card['icon'] ?? 'bi-grid')) ?>"></i></div>
                <div>
                  <div class="gr-card-label"><?= esc((string) ($card['title'] ?? 'Section')) ?></div>
                  <div class="gr-card-sublabel"><?= esc((string) ($card['count'] ?? 0)) ?> tables</div>
                </div>
              </div>
              <p class="gr-card-desc"><?= esc((string) ($card['description'] ?? '')) ?></p>
            </div>
            <div class="gr-card-footer">
              <span>Open section</span>
              <i class="bi bi-arrow-right"></i>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <div class="g3b-index-actions-wrap mt-3">
      <div class="g3b-index-actions">
        <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr3b/save-data') ?>" class="g3b-index-action g3b-index-action--secondary">
          <i class="bi bi-save2"></i>
          <span>Save Data</span>
        </a>
        <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr3b/payment') ?>" class="g3b-index-action g3b-index-action--primary">
          <i class="bi bi-credit-card-2-front"></i>
          <span>Proceed to Payment</span>
        </a>
      </div>
    </div>

  <?php endif; ?>
</div>