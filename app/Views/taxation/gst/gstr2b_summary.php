<?php
helper('gst_ui');

$party = $party ?? [];
$summary = $summary ?? [];
$title = $title ?? 'GSTR-2B Summary';
$description = $description ?? '';
$pid = esc((string) ($party['id'] ?? ''));
$itcSummaryRows = $summary['itc_summary_rows'] ?? [];
$breakupRows = $summary['breakup'] ?? [];
$blockedRows = $summary['blocked'] ?? [];

$summaryTableTotals = static function (array $rows): array {
    $totals = ['count' => 0, 'igst' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'cess' => 0.0, 'amount' => 0.0];
    foreach ($rows as $row) {
        $totals['count'] += (int) ($row['count'] ?? 0);
        $totals['igst'] += (float) ($row['igst'] ?? 0);
        $totals['cgst'] += (float) ($row['cgst'] ?? 0);
        $totals['sgst'] += (float) ($row['sgst'] ?? 0);
        $totals['cess'] += (float) ($row['cess'] ?? 0);
        $totals['amount'] += (float) ($row['amount'] ?? 0);
    }

    return $totals;
};
?>

<?= view('taxation/gst/partials/return_nav_card_styles') ?>

<div class="gst-shell">
  <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr2b') ?>" class="gr-back"><i class="bi bi-arrow-left-circle"></i> Back to GSTR-2B Dashboard</a>

  <section class="gst-hero">
    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start">
      <div>
        <h2 class="gst-hero-title"><i class="bi bi-pie-chart"></i> <?= esc($title) ?></h2>
        <p class="gst-hero-copy"><?= esc($description) ?></p>
        <div class="gst-chip-row">
          <span class="gst-chip"><?= esc((string) ($party['party_name'] ?? 'Selected Party')) ?></span>
          <span class="gst-chip">GSTIN: <?= esc((string) ($party['party_gstin'] ?? '-')) ?></span>
          <span class="gst-chip">Generated: <?= esc((string) ($summary['generated_on'] ?? '-')) ?></span>
        </div>
      </div>
      <div class="gst-soft-panel" style="min-width:280px;background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.18);color:#fff;">
        <div class="gst-panel-title" style="color:#fff;">Headline ITC</div>
        <div class="gst-panel-copy" style="color:rgba(255,255,255,.86);">Available ₹<?= gst_ui_money($summary['eligible_itc'] ?? 0) ?> • Not available ₹<?= gst_ui_money($summary['ineligible_itc'] ?? 0) ?> • Rejected ₹<?= gst_ui_money($summary['rejected_itc'] ?? 0) ?></div>
      </div>
    </div>
  </section>

  <section class="gst-grid-cards mt-3">
    <article class="gst-stat-card gst-tone-green"><div class="gst-stat-label">Eligible ITC</div><div class="gst-stat-value">₹<?= esc(gst_ui_money($summary['eligible_itc'] ?? 0)) ?></div></article>
    <article class="gst-stat-card gst-tone-rose"><div class="gst-stat-label">Ineligible ITC</div><div class="gst-stat-value">₹<?= esc(gst_ui_money($summary['ineligible_itc'] ?? 0)) ?></div></article>
    <article class="gst-stat-card gst-tone-amber"><div class="gst-stat-label">Reversal ITC</div><div class="gst-stat-value">₹<?= esc(gst_ui_money($summary['reversal_itc'] ?? 0)) ?></div></article>
    <article class="gst-stat-card gst-tone-violet"><div class="gst-stat-label">Pending Review</div><div class="gst-stat-value">₹<?= esc(gst_ui_money($summary['pending_review'] ?? 0)) ?></div></article>
  </section>

  <section class="gst-panel mt-3">
    <h3 class="gst-panel-title">ITC Eligibility Summary</h3>
    <p class="gst-panel-copy">Professional summary of available, blocked, reversal, and rejected input tax credit buckets.</p>
    <div class="gst-table-shell mt-3">
      <table class="gst-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Documents</th>
            <th>IGST</th>
            <th>CGST</th>
            <th>SGST</th>
            <th>CESS</th>
            <th>Total ITC</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($itcSummaryRows as $item): ?>
            <tr>
              <td><?= esc((string) ($item['label'] ?? '')) ?></td>
              <td><?= esc((string) ($item['count'] ?? 0)) ?></td>
              <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($item['igst'] ?? 0)) ?></span></td>
              <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($item['cgst'] ?? 0)) ?></span></td>
              <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($item['sgst'] ?? 0)) ?></span></td>
              <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($item['cess'] ?? 0)) ?></span></td>
              <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($item['amount'] ?? 0)) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <?php $itcTotals = $summaryTableTotals($itcSummaryRows); ?>
          <tr>
            <td>Total</td>
            <td><?= esc((string) $itcTotals['count']) ?></td>
            <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($itcTotals['igst'])) ?></span></td>
            <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($itcTotals['cgst'])) ?></span></td>
            <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($itcTotals['sgst'])) ?></span></td>
            <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($itcTotals['cess'])) ?></span></td>
            <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($itcTotals['amount'])) ?></span></td>
          </tr>
        </tfoot>
      </table>
    </div>

  </section>
</div>
