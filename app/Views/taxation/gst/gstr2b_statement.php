<?php
helper('gst_ui');

$party = $party ?? [];

$summary = $summary ?? [];
$rows = $rows ?? [];
$columns = $columns ?? [];
$filters = $filters ?? [];
$totals = $totals ?? [];
$metrics = $metrics ?? [];
$dateKey = $dateKey ?? '';
$title = $title ?? 'GSTR-2B Statement';
$description = $description ?? '';
$icon = $icon ?? 'bi-table';
$pid = esc((string) ($party['id'] ?? ''));

$emptyKey = 'invoices';
if (str_contains(strtolower($title), 'note')) {
    $emptyKey = 'notes';
} elseif (str_contains(strtolower($title), 'import')) {
    $emptyKey = 'imports';
} elseif (str_contains(strtolower($title), 'isd')) {
    $emptyKey = 'isd';
} elseif (str_contains(strtolower($title), 'e-commerce')) {
    $emptyKey = 'ecom';
} elseif (str_contains(strtolower($title), 'amendment')) {
    $emptyKey = 'amendments';
} elseif (str_contains(strtolower($title), 'supplier-wise')) {
    $emptyKey = 'suppliers';
}

$emptyState = gst_ui_empty_message($emptyKey);
$hasExpandableRows = false;
foreach ($rows as $row) {
    if (! empty($row['details']) && is_array($row['details'])) {
        $hasExpandableRows = true;
        break;
    }
}
?>

<?= view('taxation/gst/partials/return_nav_card_styles') ?>

<div class="gst-shell">
  <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr2b') ?>" class="gr-back"><i class="bi bi-arrow-left-circle"></i> Back to GSTR-2B Dashboard</a>

  <section class="gst-hero">
    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-start">
      <div>
        <h2 class="gst-hero-title"><i class="bi <?= esc($icon) ?>"></i> <?= esc($title) ?></h2>
        <p class="gst-hero-copy"><?= esc($description) ?></p>
        <div class="gst-chip-row">
          <span class="gst-chip"><?= esc((string) ($party['party_name'] ?? 'Selected Party')) ?></span>
          <span class="gst-chip">GSTIN: <?= esc((string) ($party['party_gstin'] ?? '-')) ?></span>
          <span class="gst-chip">Period: <?= esc((string) ($summary['period'] ?? '-')) ?></span>
          <span class="gst-chip">Rows: <?= esc((string) count($rows)) ?></span>
        </div>
      </div>
      <div class="gst-soft-panel" style="min-width:300px;background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.18);color:#fff;">
        <div class="gst-panel-title" style="color:#fff;">Section Snapshot</div>
        <div class="gst-panel-copy" style="color:rgba(255,255,255,.86);">Eligible ITC ₹<?= gst_ui_money($summary['eligible_itc'] ?? 0) ?> • Pending review ₹<?= gst_ui_money($summary['pending_review'] ?? 0) ?> • Reversal ₹<?= gst_ui_money($summary['reversal_itc'] ?? 0) ?></div>
      </div>
    </div>
  </section>

  <?php if (empty($rows)): ?>
    <section class="gst-empty mt-3">
      <div class="gst-empty-icon"><i class="bi bi-folder2-open"></i></div>
      <div class="gst-empty-title"><?= esc($emptyState['title']) ?></div>
      <p class="gst-empty-copy"><?= esc($emptyState['detail']) ?></p>
      <div class="gst-empty-actions">
        <a href="<?= current_url() ?>" class="gst-btn-secondary"><i class="bi bi-arrow-clockwise"></i> Retry</a>
        <a href="<?= site_url('tax/gst-return/' . $pid . '/gstr2b') ?>" class="gst-btn-ghost"><i class="bi bi-grid"></i> Back to dashboard</a>
      </div>
    </section>
  <?php else: ?>
    <section class="gst-grid-cards mt-3">
      <?php foreach ($metrics as $metric): ?>
        <article class="gst-stat-card gst-tone-blue">
          <div class="gst-stat-head">
            <div>
              <div class="gst-stat-label"><?= esc((string) ($metric['label'] ?? '')) ?></div>
              <div class="gst-stat-value">
                <?php if (($metric['format'] ?? '') === 'money'): ?>
                  ₹<?= esc(gst_ui_money($metric['value'] ?? 0)) ?>
                <?php else: ?>
                  <?= esc((string) ($metric['value'] ?? 0)) ?>
                <?php endif; ?>
              </div>
            </div>
            <span class="gst-stat-icon"><i class="bi <?= esc((string) ($metric['icon'] ?? 'bi-graph-up')) ?>"></i></span>
          </div>
        </article>
      <?php endforeach; ?>
    </section>

    <section class="gst-panel mt-3" data-gst-grid data-gst-export-name="<?= esc(strtolower(str_replace([' ', '/'], ['-', '-'], $title))) ?>">
      <div class="gst-toolbar">
        <div>
          <h3 class="gst-panel-title mb-1">Detailed Records</h3>
          <p class="gst-panel-copy mb-0">Search, filter, sort, paginate, export, and hide columns without exposing raw response payloads.</p>
        </div>
        <div class="gst-toolbar-group">
          <button type="button" class="gst-btn-ghost" data-gst-grid-columns-toggle><i class="bi bi-layout-three-columns"></i> Columns</button>
          <button type="button" class="gst-btn" data-gst-grid-export><i class="bi bi-download"></i> Export</button>
        </div>
      </div>

      <div class="gst-toolbar gst-toolbar--filters">
        <div class="gst-toolbar-group">
          <input type="search" class="gst-search" placeholder="Search supplier, GSTIN, invoice, note, or status" data-gst-grid-search>
          <?php foreach ($filters as $filter): ?>
            <select class="gst-filter" data-gst-grid-filter="<?= esc((string) ($filter['key'] ?? '')) ?>">
              <option value="">All <?= esc((string) ($filter['label'] ?? '')) ?></option>
              <?php foreach (($filter['options'] ?? []) as $option): ?>
                <option value="<?= esc((string) $option) ?>"><?= esc((string) $option) ?></option>
              <?php endforeach; ?>
            </select>
          <?php endforeach; ?>
          <?php if ($dateKey !== ''): ?>
            <input type="date" class="gst-filter" data-gst-grid-date-from="<?= esc($dateKey) ?>" aria-label="From date">
            <input type="date" class="gst-filter" data-gst-grid-date-to="<?= esc($dateKey) ?>" aria-label="To date">
          <?php endif; ?>
          <select class="gst-select" data-gst-grid-page-size>
            <option value="10">10 rows</option>
            <option value="25">25 rows</option>
            <option value="50">50 rows</option>
            <option value="100">100 rows</option>
          </select>
        </div>
      </div>

      <div class="gst-column-panel" data-gst-grid-columns-panel hidden>
        <div class="gst-column-panel-title">Display / Hide Columns</div>
        <div class="gst-column-list">
          <?php foreach ($columns as $column): ?>
            <label class="gst-column-toggle">
              <input type="checkbox" checked data-gst-grid-column-toggle="<?= esc((string) $column['key']) ?>">
              <span><?= esc((string) $column['label']) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="gst-table-shell gst-skeleton">
        <table class="gst-table" data-gst-grid-table>
          <thead>
            <tr>
              <?php foreach ($columns as $column): ?>
                <th data-grid-key="<?= esc((string) $column['key']) ?>" data-grid-label="<?= esc((string) $column['label']) ?>">
                  <button type="button" class="gst-th-button" data-gst-sort-key="<?= esc((string) $column['key']) ?>" data-gst-sort-type="<?= ! empty($column['money']) ? 'money' : 'text' ?>" aria-sort="none">
                    <span><?= esc((string) $column['label']) ?></span>
                    <i class="bi bi-arrow-down-up"></i>
                  </button>
                </th>
              <?php endforeach; ?>
              <?php if ($hasExpandableRows): ?>
                <th data-grid-key="details_text" data-grid-label="Details">Details</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <?php
              $detailText = '';
              if (! empty($row['details']) && is_array($row['details'])) {
                  $detailParts = [];
                  foreach ($row['details'] as $detailLabel => $detailValue) {
                      $detailValue = trim((string) $detailValue);
                      if ($detailValue !== '') {
                          $detailParts[] = $detailLabel . ': ' . $detailValue;
                      }
                  }
                  $detailText = implode(' | ', $detailParts);
              }
              ?>
              <tr data-grid-row data-grid-search="<?= esc(strtolower(implode(' ', array_map(static fn ($value): string => is_scalar($value) ? (string) $value : '', $row))) . ' ' . strtolower($detailText), 'attr') ?>">
                <?php foreach ($columns as $column): ?>
                  <?php $value = $row[$column['key']] ?? ''; ?>
                  <td data-grid-key="<?= esc((string) $column['key']) ?>" data-grid-value="<?= esc((string) $value, 'attr') ?>">
                    <?php if (! empty($column['money'])): ?>
                      <span class="gst-cell-money">₹<?= esc(gst_ui_money($value)) ?></span>
                    <?php elseif (! empty($column['badge'])): ?>
                      <span class="gst-badge <?= esc(gst_ui_status_class((string) $value)) ?>"><?= esc((string) $value) ?></span>
                    <?php else: ?>
                      <?= esc((string) $value) ?>
                    <?php endif; ?>
                  </td>
                <?php endforeach; ?>
                <?php if ($hasExpandableRows): ?>
                  <td data-grid-key="details_text" data-grid-value="<?= esc($detailText, 'attr') ?>">
                    <?php if ($detailText !== ''): ?>
                      <details class="gst-inline-details">
                        <summary>View</summary>
                        <div class="gst-inline-details-body">
                          <?php foreach (($row['details'] ?? []) as $detailLabel => $detailValue): ?>
                            <?php if (trim((string) $detailValue) !== ''): ?>
                              <div><strong><?= esc((string) $detailLabel) ?>:</strong> <?= esc((string) $detailValue) ?></div>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        </div>
                      </details>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
            <tr data-gst-grid-empty-row hidden>
              <td colspan="<?= count($columns) + ($hasExpandableRows ? 1 : 0) ?>">
                <div class="gst-empty" style="margin:1rem;">
                  <div class="gst-empty-icon"><i class="bi bi-search"></i></div>
                  <div class="gst-empty-title">No matching records</div>
                  <p class="gst-empty-copy">Adjust the search, dates, or filters to see more results.</p>
                </div>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <?php foreach ($columns as $index => $column): ?>
                <?php if ($index === 0): ?>
                  <td>Total</td>
                <?php elseif (! empty($column['money'])): ?>
                  <td><span class="gst-cell-money">₹<?= esc(gst_ui_money($totals[$column['key']] ?? 0)) ?></span></td>
                <?php else: ?>
                  <td>-</td>
                <?php endif; ?>
              <?php endforeach; ?>
              <?php if ($hasExpandableRows): ?>
                <td>-</td>
              <?php endif; ?>
            </tr>
          </tfoot>
        </table>
      </div>

      <div class="gst-grid-pagination">
        <div class="gst-grid-meta" data-gst-grid-meta></div>
        <div class="gst-grid-page-buttons" data-gst-grid-pages></div>
      </div>
    </section>
  <?php endif; ?>
</div>
