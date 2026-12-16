<?php
helper('gst_ui');

$party = $party ?? [];
$summary = $summary ?? [];
$title = $title ?? 'GSTR-3B Section';
$description = $description ?? '';
$icon = $icon ?? 'bi-table';
$metrics = $metrics ?? [];
$tables = $tables ?? [];
$highlights = $highlights ?? [];
$checks = $checks ?? [];
$charts = $charts ?? [];
$sectionCards = $sectionCards ?? [];
$gstr3bProviderPayment = is_array($gstr3bProviderPayment ?? null) ? $gstr3bProviderPayment : [];
$sectionKey = (string) ($sectionKey ?? '');
$pid = esc((string) ($party['id'] ?? ''));
$emptyState = gst_ui_empty_message('gstr3b');
$hasRows = false;
foreach ($tables as $table) {
    if (! empty($table['rows'])) {
        $hasRows = true;
        break;
    }
}

$metricValue = static function (array $metric): string {
    $format = (string) ($metric['format'] ?? 'money');
    $value = $metric['amount'] ?? 0;

    return match ($format) {
        'count' => number_format((float) $value, 0, '.', ','),
        'percent' => number_format((float) $value, 0, '.', ',') . '%',
        default => '₹' . gst_ui_money($value),
    };
};
?>

<?= view('taxation/gst/partials/return_nav_card_styles') ?>

<style>
  .g3b-section-shell .g3b-inline-status-bar { display:flex; flex-wrap:wrap; gap:.55rem; align-items:center; margin-top:1rem; padding:.6rem .85rem; border-radius:999px; background:#f8fafc; border:1px solid rgba(15,23,42,.06); }
  .g3b-section-shell .g3b-inline-status-label { font-size:.72rem; font-weight:800; color:#475569; text-transform:uppercase; letter-spacing:.08em; }
  .g3b-section-shell .g3b-inline-status-pill { display:inline-flex; align-items:center; gap:.4rem; padding:.26rem .7rem; border-radius:999px; font-size:.72rem; font-weight:800; }
  .g3b-section-shell .g3b-inline-status-pill--done { background:rgba(5,150,105,.1); color:#047857; }
  .g3b-section-shell .g3b-inline-status-pill--pending { background:rgba(148,163,184,.12); color:#475569; }
  .g3b-section-shell .g3b-inline-status-pill--failed { background:rgba(220,38,38,.08); color:#b91c1c; }
  .g3b-section-shell .g3b-section-nav { display:flex; flex-wrap:wrap; gap:.6rem; margin-top:1rem; }
  .g3b-section-shell .g3b-section-nav-link { display:inline-flex; align-items:center; gap:.45rem; text-decoration:none; padding:.5rem .82rem; border-radius:999px; background:#fff; border:1px solid rgba(15,23,42,.08); color:#334155; font-size:.77rem; font-weight:800; box-shadow:0 8px 20px rgba(15,23,42,.04); }
  .g3b-section-shell .g3b-section-nav-link:hover { color:#0f766e; border-color:rgba(15,118,110,.22); }
  .g3b-section-shell .g3b-chart-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
  .g3b-section-shell .g3b-chart-card { padding:1rem; border-radius:18px; background:#f8fafc; border:1px solid rgba(15,23,42,.06); }
  .g3b-section-shell .g3b-chart-card h4 { margin:0; font-size:.92rem; font-weight:900; }
  .g3b-section-shell .g3b-chart-card p { margin:.25rem 0 0; font-size:.8rem; color:#64748b; }
  .g3b-section-shell .g3b-chart-bars { display:grid; grid-template-columns:repeat(auto-fit,minmax(52px,1fr)); gap:.7rem; margin-top:1rem; align-items:end; min-height:150px; }
  .g3b-section-shell .g3b-chart-bar-col { display:flex; flex-direction:column; align-items:center; gap:.45rem; }
  .g3b-section-shell .g3b-chart-bar-wrap { width:100%; min-height:108px; display:flex; align-items:flex-end; justify-content:center; }
  .g3b-section-shell .g3b-chart-bar { width:100%; max-width:34px; border-radius:12px 12px 8px 8px; background:linear-gradient(180deg,#14b8a6,#0f766e); box-shadow:0 10px 18px rgba(15,118,110,.16); }
  .g3b-section-shell .g3b-chart-value { font-size:.72rem; font-weight:800; color:#334155; text-align:center; }
  .g3b-section-shell .g3b-chart-label { font-size:.72rem; font-weight:800; color:#64748b; }
  .g3b-section-shell .g3b-check-list,
  .g3b-section-shell .g3b-note-list { display:grid; gap:.75rem; }
  .g3b-section-shell .g3b-check-item,
  .g3b-section-shell .g3b-note-item { padding:.85rem .95rem; border-radius:16px; background:#f8fafc; border:1px solid rgba(15,23,42,.06); }
  .g3b-section-shell .g3b-check-head { display:flex; justify-content:space-between; gap:.8rem; align-items:flex-start; }
  .g3b-section-shell .g3b-check-copy { margin:.3rem 0 0; color:#64748b; font-size:.84rem; }
  .g3b-section-shell .g3b-tag-row { display:flex; flex-wrap:wrap; gap:.35rem; margin-top:.45rem; }
  .g3b-section-shell .g3b-tag-chip { display:inline-flex; padding:.12rem .48rem; border-radius:999px; background:#eff6ff; color:#0f766e; font-size:.68rem; font-weight:800; }
  @media (max-width:1080px) {
    .g3b-section-shell .g3b-chart-grid,
    .g3b-section-shell .gst-layout-2-equal { grid-template-columns:1fr; }
  }
</style>

<div class="gst-shell g3b-section-shell">
  <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr3b') ?>" class="gr-back"><i class="bi bi-arrow-left-circle"></i> Back to GSTR-3B Dashboard</a>

  <section class="gst-hero">
    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start">
      <div>
        <h2 class="gst-hero-title"><i class="bi <?= esc($icon) ?>"></i> <?= esc($title) ?>&nbsp;&nbsp;<span class="gst-chip">GSTIN: <?= esc((string) ($party['party_gstin'] ?? '-')) ?></span></h2>
        <p class="gst-hero-copy"><?= esc($description) ?></p>
        <!-- <div class="gst-chip-row">
          <span class="gst-chip"><?= esc((string) ($party['party_name'] ?? 'Selected Party')) ?></span>
          <span class="gst-chip">GSTIN: <?= esc((string) ($party['party_gstin'] ?? '-')) ?></span>
          <span class="gst-chip">Period: <?= esc((string) ($summary['period'] ?? '-')) ?></span>
          <span class="gst-chip">Status: <?= esc((string) ($summary['filing_status'] ?? 'Review')) ?></span>
        </div> -->
      </div>
      <!-- <div class="gst-soft-panel" style="min-width:320px;background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.18);color:#fff;">
        <div class="gst-panel-title" style="color:#fff;">Section focus</div>
        <div class="gst-panel-copy" style="color:rgba(255,255,255,.84);">This workspace keeps search, sort, export, pagination, responsive review, and controlled empty states while staying within the existing GST filing flow.</div>
      </div> -->
    </div>
  </section>

  <?php if (! empty($gstr3bWorkflow)): ?>
    <div class="g3b-inline-status-bar">
      <?php
        $statusSummary = [];
        foreach ($gstr3bWorkflow as $step) {
          $state = (string) ($step['state'] ?? 'pending');
          $label = (string) ($step['label'] ?? '');
          $text = (string) ($step['text'] ?? '');
          if ($label !== '' && $text !== '') {
            $statusSummary[] = ['label' => $label, 'state' => $state, 'text' => $text];
          }
        }
        $statusSummary = array_slice($statusSummary, 0, 4);
      ?>
      <span class="g3b-inline-status-label">Workflow</span>
      <?php foreach ($statusSummary as $status): ?>
        <?php $stateClass = $status['state'] === 'done' ? 'g3b-inline-status-pill--done' : ($status['state'] === 'failed' ? 'g3b-inline-status-pill--failed' : 'g3b-inline-status-pill--pending'); ?>
        <span class="g3b-inline-status-pill <?= esc($stateClass) ?>">
          <?= esc($status['label']) ?>: <?= esc($status['text']) ?>
        </span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <nav class="g3b-section-nav">
    <?php foreach ($sectionCards as $card): ?>
      <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr3b/' . $card['slug']) ?>" class="g3b-section-nav-link"><i class="bi <?= esc((string) ($card['icon'] ?? 'bi-grid')) ?>"></i> <?= esc((string) ($card['title'] ?? 'Section')) ?></a>
    <?php endforeach; ?>
  </nav>

  <!-- <?php if (! empty($metrics)): ?>
    <section class="gst-grid-cards mt-3">
      <?php foreach ($metrics as $metric): ?>
        <article class="gst-stat-card gst-tone-teal">
          <div class="gst-stat-head">
            <div>
              <div class="gst-stat-label"><?= esc((string) ($metric['label'] ?? '')) ?></div>
              <div class="gst-stat-value"><?= esc($metricValue($metric)) ?></div>
            </div>
            <span class="gst-stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
          </div>
          <p class="gst-panel-copy mb-0 mt-2"><?= esc((string) ($metric['hint'] ?? '')) ?></p>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>

  <?php if (! empty($charts)): ?>
    <section class="gst-panel mt-3">
      <h3 class="gst-panel-title">Section Analytics</h3>
      <p class="gst-panel-copy">Lightweight visual summaries for this section using normalized dashboard totals.</p>
      <div class="g3b-chart-grid mt-3">
        <?php foreach ($charts as $chart): ?>
          <?php
          $series = $chart['series'] ?? [];
          $max = 0.0;
          foreach ($series as $point) {
              $max = max($max, (float) ($point['value'] ?? 0));
          }
          $max = $max > 0 ? $max : 1.0;
          ?>
          <article class="g3b-chart-card">
            <h4><?= esc((string) ($chart['title'] ?? 'Chart')) ?></h4>
            <p><?= esc((string) ($chart['subtitle'] ?? '')) ?></p>
            <div class="g3b-chart-bars">
              <?php foreach ($series as $point): ?>
                <?php $height = max(12, (int) round((((float) ($point['value'] ?? 0)) / $max) * 108)); ?>
                <div class="g3b-chart-bar-col">
                  <div class="g3b-chart-bar-wrap"><div class="g3b-chart-bar" style="height:<?= $height ?>px"></div></div>
                  <div class="g3b-chart-value">₹<?= esc(gst_ui_money($point['value'] ?? 0)) ?></div>
                  <div class="g3b-chart-label"><?= esc((string) ($point['label'] ?? '')) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="gst-layout-2-equal mt-3">
    <div class="gst-panel">
      <h3 class="gst-panel-title">Control Checks</h3>
      <p class="gst-panel-copy">Review checkpoints surfaced for this normalized GSTR-3B section.</p>
      <div class="g3b-check-list mt-3">
        <?php foreach ($checks as $check): ?>
          <article class="g3b-check-item">
            <div class="g3b-check-head">
              <strong><?= esc((string) ($check['label'] ?? 'Check')) ?></strong>
              <span class="gst-badge <?= esc(gst_ui_status_class((string) ($check['status'] ?? 'Review'))) ?>"><?= esc((string) ($check['status'] ?? 'Review')) ?></span>
            </div>
            <p class="g3b-check-copy"><?= esc((string) ($check['value'] ?? '')) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="gst-panel">
      <h3 class="gst-panel-title">Review Notes</h3>
      <p class="gst-panel-copy">Presentation and review guidance for the current section without changing filing logic.</p>
      <div class="g3b-note-list mt-3">
        <?php foreach ($highlights as $item): ?>
          <article class="g3b-note-item"><?= esc((string) $item) ?></article>
        <?php endforeach; ?>
      </div>
    </div>
  </section> -->

  <?php if (! $hasRows): ?>
    <section class="gst-empty mt-3">
      <div class="gst-empty-icon"><i class="bi bi-folder2-open"></i></div>
      <div class="gst-empty-title"><?= esc($emptyState['title']) ?></div>
      <p class="gst-empty-copy"><?= esc($emptyState['detail']) ?></p>
      <div class="gst-empty-actions">
        <a href="<?= current_url() ?>" class="gst-btn-secondary"><i class="bi bi-arrow-clockwise"></i> Retry</a>
        <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr3b') ?>" class="gst-btn-ghost"><i class="bi bi-grid"></i> Back to dashboard</a>
      </div>
    </section>
  <?php else: ?>
    <?php if ($sectionKey === 'payment'): ?>
      <?= view('taxation/gst/partials/gstr3b_payment_overview', ['tables' => $tables, 'partyId' => $pid, 'providerPayment' => $gstr3bProviderPayment]) ?>
    <?php else: ?>
      <?php foreach ($tables as $table): ?>
        <?= view('taxation/gst/partials/gstr3b_table', ['table' => $table, 'editable' => (bool) ($table['editable'] ?? true), 'partyId' => $pid]) ?>
      <?php endforeach; ?>
    <?php endif; ?>
  <?php endif; ?>
</div>