<?php
helper('gst_ui');

$party = $party ?? [];
$summary = $summary ?? [];
$cards = $cards ?? [];
$overview = $overview ?? [];
$summaryCards = $overview['summaryCards'] ?? [];
$supplierOverview = $overview['supplierOverview'] ?? [];
$itcSummaryRows = $overview['itcSummaryRows'] ?? [];
$pid = esc((string) ($party['id'] ?? ''));
$name = esc((string) ($party['party_name'] ?? 'Selected Party'));
$gstin = esc((string) ($party['party_gstin'] ?? '-'));
$hasData = (bool) ($overview['hasData'] ?? false);
$emptyState = gst_ui_empty_message('gstr2b');
?>

<?= view('taxation/gst/partials/return_nav_card_styles') ?>

<div class="gst-shell">
  <a href="<?= site_url('tax/gst-return/' . $pid) ?>" class="gr-back"><i class="bi bi-arrow-left-circle"></i> Back to Return Types</a>

  <section class="gst-hero">
    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start">
      <div>
        <h2 class="gst-hero-title"><i class="bi bi-file-earmark-bar-graph"></i> GSTR-2B Command Center&nbsp;&nbsp;<span class="gst-chip">GSTIN: <?= $gstin ?></span></h2>
        <!-- <p class="gst-hero-copy">Enterprise-grade inward tax intelligence for invoices, notes, imports, ISD, amendments, and operator-reported entries without exposing raw API structures.</p> -->
        <!-- <div class="gst-chip-row">
          <span class="gst-chip"><?= $name ?></span>
          <span class="gst-chip">GSTIN: <?= $gstin ?></span>
          <span class="gst-chip">Period: <?= esc((string) ($summary['period'] ?? '-')) ?></span>
          <span class="gst-chip">Generated: <?= esc((string) ($summary['generated_on'] ?? '-')) ?></span>
        </div> -->
      </div>
      <!-- <div class="gst-soft-panel" style="min-width:300px;background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.18);color:#fff;">
        <div class="gst-panel-title" style="color:#fff;">ITC posture</div>
        <div class="gst-panel-copy" style="color:rgba(255,255,255,.84);">Available ITC of ₹<?= gst_ui_money($summary['eligible_itc'] ?? 0) ?>, pending review ₹<?= gst_ui_money($summary['pending_review'] ?? 0) ?>, reversal ₹<?= gst_ui_money($summary['reversal_itc'] ?? 0) ?>.</div>
      </div> -->
    </div>
  </section>

  <section class="gst-grid-cards mt-3">
    <?php foreach ($summaryCards as $card): ?>
      <article class="gst-stat-card gst-tone-<?= esc((string) ($card['tone'] ?? 'blue')) ?> gst-skeleton">
        <div class="gst-stat-head">
          <div>
            <div class="gst-stat-label"><?= esc((string) ($card['label'] ?? '')) ?></div>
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
    <!-- <section class="gst-layout-2 mt-3">
      <div class="gst-panel">
        <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start mb-3">
          <div>
            <h3 class="gst-panel-title">Supplier Overview</h3>
            <p class="gst-panel-copy">Top counterparties ranked by taxable base and ITC impact, including filing posture and note activity.</p>
          </div>
          <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr2b/supplier-wise') ?>" class="gst-btn-ghost"><i class="bi bi-buildings"></i> Open supplier summary</a>
        </div>
        <div class="gst-list">
          <?php foreach (array_slice($supplierOverview, 0, 6) as $supplier): ?>
            <div class="gst-list-item">
              <div>
                <div class="gst-list-title"><?= esc((string) ($supplier['supplier_name'] ?? 'Unknown supplier')) ?></div>
                <div class="gst-list-sub"><?= esc((string) ($supplier['supplier_gstin'] ?? '-')) ?> • Filed <?= esc((string) ($supplier['filing_date'] ?? '-')) ?></div>
              </div>
              <div class="gst-metric-kpi">
                <div class="gst-metric-kpi-label">Invoices</div>
                <div class="gst-metric-kpi-value"><?= esc((string) ($supplier['invoice_count'] ?? 0)) ?></div>
              </div>
              <div class="gst-metric-kpi">
                <div class="gst-metric-kpi-label">Credit Notes</div>
                <div class="gst-metric-kpi-value"><?= esc((string) ($supplier['credit_notes'] ?? 0)) ?></div>
              </div>
              <div class="gst-metric-kpi">
                <div class="gst-metric-kpi-label">Debit Notes</div>
                <div class="gst-metric-kpi-value"><?= esc((string) ($supplier['debit_notes'] ?? 0)) ?></div>
              </div>
              <div class="gst-metric-kpi">
                <div class="gst-metric-kpi-label">Total ITC</div>
                <div class="gst-metric-kpi-value">₹<?= esc(gst_ui_money($supplier['total_itc'] ?? 0)) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="gst-panel">
        <h3 class="gst-panel-title">ITC Summary Table</h3>
        <p class="gst-panel-copy">Availability, reversal, blocked, and pending buckets aligned to business-safe GSTR-2B statuses.</p>
        <div class="gst-summary-table mt-3">
          <?php foreach ($itcSummaryRows as $row): ?>
            <div class="gst-summary-row">
              <div>
                <div class="gst-list-title"><?= esc((string) ($row['label'] ?? '')) ?></div>
                <div class="gst-list-sub"><?= esc((string) ($row['count'] ?? 0)) ?> documents</div>
              </div>
              <div class="gst-metric-kpi">
                <div class="gst-metric-kpi-value">₹<?= esc(gst_ui_money($row['amount'] ?? 0)) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="gst-grid-download-actions mt-3">
          <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr2b/summary') ?>" class="gst-btn-ghost"><i class="bi bi-pie-chart"></i> Open ITC summary</a>
        </div>
      </div>
    </section> -->

    <section class="gst-panel mt-3">
      <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start mb-3">
        <div>
          <h3 class="gst-panel-title">All GSTR-2B Tables</h3>
          <p class="gst-panel-copy">Navigate to official document buckets, supplier summary, and amendment views with full table tooling.</p>
        </div>
      </div>
      <div class="gr-cards">
        <?php foreach ($cards as $card): ?>
          <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr2b/' . $card['slug']) ?>" class="gr-card" style="--card-gradient: <?= esc((string) ($card['gradient'] ?? 'linear-gradient(135deg,#2563eb,#7c3aed)')) ?>; --card-shadow: <?= esc((string) ($card['shadow'] ?? 'rgba(37,99,235,.24)')) ?>;">
            <div>
              <div class="gr-card-top">
                <div class="gr-card-icon"><i class="bi <?= esc((string) ($card['icon'] ?? 'bi-grid')) ?>"></i></div>
                <div>
                  <div class="gr-card-label"><?= esc((string) ($card['title'] ?? 'Section')) ?></div>
                  <div class="gr-card-sublabel"><?= esc((string) ($card['count'] ?? 0)) ?> records • ₹<?= esc(gst_ui_money($card['amount'] ?? 0)) ?></div>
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

    <section class="gst-grid-download-actions mt-3">
      <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr2b/download') ?>" class="gst-btn"><i class="bi bi-download"></i> Download GSTR-2B Excel</a>
    </section>
  <?php endif; ?>
</div>
