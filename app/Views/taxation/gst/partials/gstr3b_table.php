<?php
helper('gst_ui');

$table = $table ?? [];
$columns = $table['columns'] ?? [];
$rows = $table['rows'] ?? [];
$totals = $table['totals'] ?? [];
$searchPlaceholder = $searchPlaceholder ?? 'Search rows, tax heads, supply descriptions, or statuses';
$exportName = strtolower(str_replace([' ', '/'], ['-', '-'], (string) ($table['title'] ?? 'gstr3b-table')));
$editable = (bool) ($editable ?? false) && (bool) ($table['editable'] ?? true);
$partyId = trim((string) ($partyId ?? ''));

$gridColumns = array_map(static function (array $column): array {
    $type = (string) ($column['type'] ?? 'text');

    return [
        'key' => (string) ($column['key'] ?? ''),
        'label' => (string) ($column['label'] ?? 'Column'),
        'money' => $type === 'money',
        'badge' => $type === 'badge',
    ];
}, $columns);

$badgeFilters = [];
$badgeOptionsByKey = [];
foreach ($gridColumns as $column) {
    if (! ($column['badge'] ?? false)) {
        continue;
    }

    $options = [];
    foreach ($rows as $row) {
        $value = trim((string) ($row[$column['key']] ?? ''));
        if ($value !== '') {
            $options[$value] = $value;
        }
    }

    if ($options !== []) {
      $badgeOptionsByKey[$column['key']] = array_values($options);
        $badgeFilters[] = [
            'key' => $column['key'],
            'label' => $column['label'],
            'options' => array_values($options),
        ];
    }
}

$hasExpandableRows = false;
foreach ($rows as $row) {
    if (! empty($row['details']) && is_array($row['details'])) {
        $hasExpandableRows = true;
        break;
    }
}
?>

<section class="gst-panel g3b-section-table mt-3">
  <div class="gst-toolbar">
    <div>
      <h3 class="gst-panel-title mb-1"><?= esc((string) ($table['title'] ?? 'Table')) ?></h3>
      <p class="gst-panel-copy mb-0"><?= esc((string) ($table['caption'] ?? '')) ?></p>
    </div>
  </div>

  <?php if (empty($rows)): ?>
    <div class="gst-empty mt-3">
      <div class="gst-empty-icon"><i class="bi bi-folder2-open"></i></div>
      <div class="gst-empty-title"><?= esc((string) (($table['empty']['title'] ?? 'No rows found'))) ?></div>
      <p class="gst-empty-copy"><?= esc((string) (($table['empty']['detail'] ?? 'No records are available for this table right now.'))) ?></p>
    </div>
  <?php else: ?>
    <div class="gst-panel mt-3" data-gst-grid data-gst-export-name="<?= esc($exportName) ?>"<?= $editable ? ' data-g3b-editable-grid="true"' : '' ?><?= trim((string) ($table['id'] ?? '')) !== '' ? ' data-g3b-table-key="' . esc((string) ($table['id'] ?? ''), 'attr') . '"' : '' ?><?= $editable && $partyId !== '' ? ' data-g3b-save-url="' . esc(site_url('tax/gst-return/' . $partyId . '/gstr3b/table/' . (string) ($table['id'] ?? '') . '/save'), 'attr') . '"' : '' ?>>
      <div class="gst-toolbar gst-toolbar--filters">
        <div class="gst-toolbar-group">
          <input type="search" class="gst-search" placeholder="<?= esc($searchPlaceholder) ?>" data-gst-grid-search>
          <?php foreach ($badgeFilters as $filter): ?>
            <select class="gst-filter" data-gst-grid-filter="<?= esc((string) ($filter['key'] ?? '')) ?>">
              <option value="">All <?= esc((string) ($filter['label'] ?? '')) ?></option>
              <?php foreach (($filter['options'] ?? []) as $option): ?>
                <option value="<?= esc((string) $option) ?>"><?= esc((string) $option) ?></option>
              <?php endforeach; ?>
            </select>
          <?php endforeach; ?>
          <select class="gst-select" data-gst-grid-page-size>
            <option value="10">10 rows</option>
            <option value="25">25 rows</option>
            <option value="50">50 rows</option>
            <option value="100">100 rows</option>
          </select>
        </div>
        <div class="gst-toolbar-group">
          <button type="button" class="gst-btn-ghost" data-gst-grid-columns-toggle><i class="bi bi-layout-three-columns"></i> Columns</button>
          <button type="button" class="gst-btn" data-gst-grid-export><i class="bi bi-download"></i> Export</button>
        </div>
      </div>

      <div class="gst-column-panel" data-gst-grid-columns-panel hidden>
        <div class="gst-column-panel-title">Display / Hide Columns</div>
        <div class="gst-column-list">
          <?php foreach ($gridColumns as $column): ?>
            <label class="gst-column-toggle">
              <input type="checkbox" checked data-gst-grid-column-toggle="<?= esc((string) ($column['key'] ?? '')) ?>">
              <span><?= esc((string) ($column['label'] ?? '')) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="gst-table-shell gst-skeleton">
        <table class="gst-table" data-gst-grid-table>
          <thead>
            <tr>
              <?php foreach ($gridColumns as $column): ?>
                <th data-grid-key="<?= esc((string) ($column['key'] ?? '')) ?>" data-grid-label="<?= esc((string) ($column['label'] ?? '')) ?>" data-grid-type="<?= esc(! empty($column['money']) ? 'money' : (! empty($column['badge']) ? 'badge' : 'text')) ?>">
                  <button type="button" class="gst-th-button" data-gst-sort-key="<?= esc((string) ($column['key'] ?? '')) ?>" data-gst-sort-type="<?= ! empty($column['money']) ? 'money' : 'text' ?>" aria-sort="none">
                    <span><?= esc((string) ($column['label'] ?? '')) ?></span>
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
                  $parts = [];
                  foreach ($row['details'] as $detailLabel => $detailValue) {
                      $detailValue = trim((string) $detailValue);
                      if ($detailValue !== '') {
                          $parts[] = $detailLabel . ': ' . $detailValue;
                      }
                  }
                  $detailText = implode(' | ', $parts);
              }
              $tagsText = implode(' ', array_map('strval', $row['tags'] ?? []));
              ?>
              <tr data-grid-row data-grid-search="<?= esc(strtolower(implode(' ', array_map(static fn ($value): string => is_scalar($value) ? (string) $value : '', $row))) . ' ' . strtolower($detailText) . ' ' . strtolower($tagsText), 'attr') ?>">
                <?php foreach ($gridColumns as $column): ?>
                  <?php $value = $row[$column['key']] ?? ''; ?>
                  <td data-grid-key="<?= esc((string) ($column['key'] ?? '')) ?>" data-grid-value="<?= esc((string) $value, 'attr') ?>">
                    <?php if ($editable && ! empty($column['money'])): ?>
                      <input type="text" class="form-control form-control-sm" value="<?= esc(gst_ui_money($value)) ?>" inputmode="decimal" data-g3b-edit-field data-g3b-money>
                    <?php elseif (! empty($column['money'])): ?>
                      <span class="gst-cell-money">₹<?= esc(gst_ui_money($value)) ?></span>
                    <?php elseif (! empty($column['badge'])): ?>
                      <span class="gst-badge <?= esc(gst_ui_status_class((string) $value)) ?>"><?= esc((string) $value) ?></span>
                    <?php else: ?>
                      <?= esc((string) $value) ?>
                    <?php endif; ?>
                    <?php if (($column['key'] ?? '') === ($gridColumns[0]['key'] ?? '') && ! empty($row['tags'])): ?>
                      <div class="g3b-tag-row">
                        <?php foreach (($row['tags'] ?? []) as $tag): ?>
                          <span class="g3b-tag-chip"><?= esc((string) $tag) ?></span>
                        <?php endforeach; ?>
                      </div>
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
              <td colspan="<?= count($gridColumns) + ($hasExpandableRows ? 1 : 0) ?>">
                <div class="gst-empty" style="margin:1rem;">
                  <div class="gst-empty-icon"><i class="bi bi-search"></i></div>
                  <div class="gst-empty-title">No matching records</div>
                  <p class="gst-empty-copy">Adjust the search or filters to see more results.</p>
                </div>
              </td>
            </tr>
          </tbody>
          <?php if (! empty($totals)): ?>
            <tfoot>
              <tr>
                <?php foreach ($gridColumns as $index => $column): ?>
                  <?php $key = (string) ($column['key'] ?? ''); ?>
                  <?php $totalValue = $totals[$key] ?? ''; ?>
                  <?php if ($index === 0): ?>
                    <td>Total</td>
                  <?php elseif (! empty($column['money'])): ?>
                    <td data-g3b-total-key="<?= esc($key, 'attr') ?>"><span class="gst-cell-money">₹<?= esc(gst_ui_money($totalValue)) ?></span></td>
                  <?php elseif ($totalValue !== ''): ?>
                    <td>
                      <?php if (! empty($column['badge'])): ?>
                        <span class="gst-badge <?= esc(gst_ui_status_class((string) $totalValue)) ?>"><?= esc((string) $totalValue) ?></span>
                      <?php else: ?>
                        <?= esc((string) $totalValue) ?>
                      <?php endif; ?>
                    </td>
                  <?php else: ?>
                    <td>-</td>
                  <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($hasExpandableRows): ?>
                  <td>-</td>
                <?php endif; ?>
              </tr>
            </tfoot>
          <?php endif; ?>
        </table>
      </div>

      <div class="gst-grid-pagination">
        <div class="gst-grid-meta" data-gst-grid-meta></div>
        <div class="gst-grid-page-buttons" data-gst-grid-pages></div>
      </div>

      <?php if ($editable && $partyId !== ''): ?>
        <div class="d-flex justify-content-end mt-3">
          <button type="button" class="gst-btn" data-g3b-save-table>
            <i class="bi bi-save2"></i> Save
          </button>
        </div>
      <?php endif; ?>
    </div>
    <?php if ($editable): ?>
      <script>
        (function () {
          if (typeof window.__g3bEditableGridInit === 'function') {
            window.__g3bEditableGridInit();
            return;
          }

          window.__g3bEditableGridInit = function () {
            function toNumber(value) {
              var normalized = String(value || '').replace(/[^0-9.-]/g, '');
              var numeric = parseFloat(normalized);
              return Number.isNaN(numeric) ? 0 : numeric;
            }

            function formatMoney(value) {
              var amount = toNumber(value);
              return amount.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
              });
            }

            function updateSearchText(row) {
              var parts = [];
              row.querySelectorAll('[data-grid-key]').forEach(function (cell) {
                parts.push(String(cell.getAttribute('data-grid-value') || '').toLowerCase());
              });
              row.setAttribute('data-grid-search', parts.join(' '));
            }

            function updateTotals(grid) {
              grid.querySelectorAll('[data-g3b-total-key]').forEach(function (cell) {
                var key = cell.getAttribute('data-g3b-total-key') || '';
                if (!key) {
                  return;
                }

                var total = 0;
                grid.querySelectorAll('tr[data-grid-row] [data-grid-key="' + key + '"]').forEach(function (valueCell) {
                  total += toNumber(valueCell.getAttribute('data-grid-value') || valueCell.textContent || '');
                });

                cell.innerHTML = '<span class="gst-cell-money">₹' + formatMoney(total) + '</span>';
              });
            }

            function showToast(message, tone) {
              if (typeof window.panelShowToast === 'function') {
                window.panelShowToast(message, tone || 'info');
                return;
              }

              var container = document.getElementById('panelToastContainer');
              if (!container || !window.bootstrap || !window.bootstrap.Toast) {
                return;
              }

              var toast = document.createElement('div');
              toast.className = 'toast panel-toast panel-toast--' + (tone || 'info');
              toast.setAttribute('role', 'status');
              toast.setAttribute('aria-live', 'polite');
              toast.setAttribute('aria-atomic', 'true');
              toast.innerHTML =
                '<div class="toast-body">' +
                  '<div class="panel-toast-message">' + String(message || '') + '</div>' +
                  '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>' +
                '</div>';

              container.appendChild(toast);
              var instance = new window.bootstrap.Toast(toast, { delay: 3500 });
              toast.addEventListener('hidden.bs.toast', function () {
                toast.remove();
              });
              instance.show();
            }

            function gridColumns(grid) {
              return Array.prototype.map.call(grid.querySelectorAll('thead th[data-grid-key]'), function (header) {
                return {
                  key: header.getAttribute('data-grid-key') || '',
                  type: header.getAttribute('data-grid-type') || 'text'
                };
              }).filter(function (column) {
                return column.key !== '' && column.key !== 'details_text';
              });
            }

            function collectRows(grid) {
              var columns = gridColumns(grid);
              return Array.prototype.map.call(grid.querySelectorAll('tbody tr[data-grid-row]'), function (row) {
                var data = {};
                columns.forEach(function (column) {
                  var cell = row.querySelector('[data-grid-key="' + column.key + '"]');
                  if (!cell) {
                    return;
                  }

                  var value = cell.getAttribute('data-grid-value') || '';
                  data[column.key] = column.type === 'money' ? toNumber(value) : value;
                });
                return data;
              });
            }

            function syncField(field) {
              var cell = field.closest('[data-grid-key]');
              if (!cell) {
                return;
              }

              var isMoney = field.hasAttribute('data-g3b-money');
              var value = field.value || '';
              cell.setAttribute('data-grid-value', isMoney ? String(toNumber(value)) : value);
            }

            function setGridCellValue(cell, value, type) {
              if (!cell) {
                return;
              }

              if (type === 'money') {
                cell.setAttribute('data-grid-value', String(toNumber(value)));
                cell.innerHTML = '<span class="gst-cell-money">₹' + formatMoney(value) + '</span>';
                return;
              }

              if (type === 'badge') {
                cell.setAttribute('data-grid-value', String(value || ''));
                cell.textContent = String(value || '');
                return;
              }

              cell.setAttribute('data-grid-value', String(value || ''));
              cell.textContent = String(value || '');
            }

            function updateNetItcGrid() {
              var availableGrid = document.querySelector('[data-g3b-table-key="g3b-table-4a"]');
              var reversedGrid = document.querySelector('[data-g3b-table-key="g3b-table-4b"]');
              var netGrid = document.querySelector('[data-g3b-table-key="g3b-table-4c"]');
              if (!availableGrid || !reversedGrid || !netGrid) {
                return;
              }

              var totals = {
                igst: Math.max(0, sumColumn(availableGrid, 'igst') - sumColumn(reversedGrid, 'igst')),
                cgst: Math.max(0, sumColumn(availableGrid, 'cgst') - sumColumn(reversedGrid, 'cgst')),
                sgst: Math.max(0, sumColumn(availableGrid, 'sgst') - sumColumn(reversedGrid, 'sgst')),
                cess: Math.max(0, sumColumn(availableGrid, 'cess') - sumColumn(reversedGrid, 'cess'))
              };
              var netRow = netGrid.querySelector('tbody tr[data-grid-row]');
              if (!netRow) {
                return;
              }

              setGridCellValue(netRow.querySelector('[data-grid-key="description"]'), 'Net ITC Available', 'text');
              setGridCellValue(netRow.querySelector('[data-grid-key="igst"]'), totals.igst, 'money');
              setGridCellValue(netRow.querySelector('[data-grid-key="cgst"]'), totals.cgst, 'money');
              setGridCellValue(netRow.querySelector('[data-grid-key="sgst"]'), totals.sgst, 'money');
              setGridCellValue(netRow.querySelector('[data-grid-key="cess"]'), totals.cess, 'money');
              setGridCellValue(netRow.querySelector('[data-grid-key="status"]'), (totals.igst + totals.cgst + totals.sgst + totals.cess) > 0 ? 'Available' : 'Ready', 'text');
              updateSearchText(netRow);
              updateTotals(netGrid);
            }

            function sumColumn(grid, key) {
              var sum = 0;
              grid.querySelectorAll('tbody tr[data-grid-row] [data-grid-key="' + key + '"]').forEach(function (cell) {
                sum += toNumber(cell.getAttribute('data-grid-value') || cell.textContent || '');
              });
              return sum;
            }

            document.querySelectorAll('[data-g3b-editable-grid]').forEach(function (grid) {
              if (grid.dataset.g3bEditBound === '1') {
                return;
              }
              grid.dataset.g3bEditBound = '1';

              grid.querySelectorAll('[data-g3b-edit-field]').forEach(function (field) {
                var row = field.closest('tr[data-grid-row]');

                var applyField = function () {
                  syncField(field);
                  if (row) {
                    updateSearchText(row);
                  }
                  updateTotals(grid);
                  updateNetItcGrid();
                };

                field.addEventListener('input', applyField);
                field.addEventListener('change', applyField);

                if (field.hasAttribute('data-g3b-money')) {
                  field.addEventListener('focus', function () {
                    field.value = String(toNumber(field.value || ''));
                  });
                  field.addEventListener('blur', function () {
                    field.value = formatMoney(field.value || '0');
                    applyField();
                  });
                }

                applyField();
              });

              var saveButton = grid.querySelector('[data-g3b-save-table]');
              if (saveButton && grid.dataset.g3bSaveBound !== '1') {
                grid.dataset.g3bSaveBound = '1';
                saveButton.addEventListener('click', async function () {
                  var saveUrl = grid.getAttribute('data-g3b-save-url') || '';
                  if (!saveUrl) {
                    return;
                  }

                  saveButton.setAttribute('disabled', 'disabled');
                  try {
                    var response = await fetch(saveUrl, {
                      method: 'POST',
                      headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                      },
                      credentials: 'same-origin',
                      body: JSON.stringify({ rows: collectRows(grid) })
                    });
                    var payload = await response.json();
                    if (!response.ok || payload.success === false) {
                      throw new Error(payload.message || 'Unable to save table data.');
                    }

                    showToast(payload.message || 'Data saved successfully', 'success');
                  } catch (error) {
                    showToast(error.message || 'Unable to save table data.', 'error');
                  } finally {
                    saveButton.removeAttribute('disabled');
                  }
                });
              }
            });

            updateNetItcGrid();
          };

          window.__g3bEditableGridInit();
        })();
      </script>
    <?php endif; ?>
  <?php endif; ?>
</section>