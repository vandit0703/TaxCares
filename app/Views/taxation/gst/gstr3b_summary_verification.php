<?php
$party = is_array($party ?? null) ? $party : [];
$officialSummary = is_array($officialSummary ?? null) ? $officialSummary : [];
$summarySections = is_array($summarySections ?? null) ? $summarySections : [];
$summaryValid = (bool) ($summaryValid ?? false);
$summaryConfirmed = (bool) ($summaryConfirmed ?? false);
$summaryFresh = (bool) ($summaryFresh ?? false);
$errorMessage = (string) (session()->getFlashdata('error') ?? '');
$successMessage = (string) (session()->getFlashdata('success') ?? '');
$amount = static fn ($value): string => '₹' . number_format((float) $value, 2, '.', ',');
$fieldLabel = static fn (string $field): string => ucwords(str_replace(['.', '_', '[', ']'], [' / ', ' ', ' ', ''], $field));
?>

<style>
  .g3b-summary-shell { padding:1rem; color:#243447; }
  .g3b-summary-board { overflow:hidden; background:#fff; border:1px solid rgba(2,6,23,.08); border-radius:12px; box-shadow:0 12px 30px rgba(15,23,42,.08); }
  .g3b-summary-topbar { padding:1rem 1.15rem; color:#fff; background:#1f4e79; }
  .g3b-summary-topbar h2 { margin:0; color:#fff; font-size:1.15rem; font-weight:800; }
  .g3b-summary-topbar p { margin:.3rem 0 0; color:rgba(255,255,255,.9); font-size:.8rem; }
  .g3b-summary-context { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.65rem; padding:.85rem 1rem; background:#f7fbff; border-bottom:1px solid #e5edf5; }
  .g3b-summary-context div { min-width:0; padding:.65rem .75rem; border:1px solid #e4edf5; border-radius:8px; overflow-wrap:anywhere; }
  .g3b-summary-context small { display:block; margin-bottom:.2rem; color:#64748b; font-size:.66rem; font-weight:800; text-transform:uppercase; }
  .g3b-summary-context strong { font-size:.82rem; }
  .g3b-summary-status { margin:.8rem 1rem 0; padding:.7rem .8rem; border-radius:8px; font-size:.82rem; }
  .g3b-summary-status--fresh { color:#075985; background:#e0f2fe; border:1px solid #bae6fd; }
  .g3b-summary-status--saved { color:#334155; background:#f1f5f9; border:1px solid #e2e8f0; }
  .g3b-summary-section { margin:1rem; border:1px solid #e2e8f0; border-radius:8px; overflow:hidden; }
  .g3b-summary-section h3 { margin:0; padding:.75rem .85rem; color:#17325c; background:#eaf2fb; border-bottom:1px solid #d5e0ec; font-size:.9rem; font-weight:800; }
  .g3b-summary-table-wrap { width:100%; overflow-x:auto; }
  .g3b-summary-section table { width:100%; min-width:720px; border-collapse:collapse; font-size:.78rem; }
  .g3b-summary-section thead th { padding:.65rem .7rem; color:#17325c; background:#f3f7fb; border:1px solid #dce5ee; font-weight:800; text-align:center; }
  .g3b-summary-section tbody th,.g3b-summary-section tbody td { padding:.62rem .7rem; border:1px solid #e2e8f0; }
  .g3b-summary-section tbody th { color:#334155; font-weight:700; text-align:left; overflow-wrap:anywhere; }
  .g3b-summary-section tbody td { color:#0f172a; font-variant-numeric:tabular-nums; text-align:right; white-space:nowrap; }
  .g3b-summary-section tbody tr:nth-child(even) { background:#f8fafc; }
  .g3b-summary-section tbody tr.g3b-summary-total { background:#eaf2fb; font-weight:800; }
  .g3b-summary-unavailable { color:#64748b !important; font-weight:500; }
  .g3b-summary-actions { display:flex; flex-wrap:wrap; gap:.65rem; align-items:center; padding:0 1rem 1rem; }
  .g3b-summary-actions .gst-btn { text-decoration:none; }
  .g3b-summary-confirm { margin:0 1rem 1rem; padding:.85rem; border:1px solid #e2e8f0; border-radius:8px; background:#f8fafc; }
  .g3b-summary-confirm label { display:flex; gap:.6rem; align-items:flex-start; font-size:.85rem; font-weight:700; }
  .g3b-summary-confirm input { margin-top:.15rem; }
  @media(max-width:850px) { .g3b-summary-context { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media(max-width:560px) { .g3b-summary-shell { padding:.35rem; } .g3b-summary-context { grid-template-columns:1fr; } .g3b-summary-section th { width:54%; } }
</style>

<div class="g3b-summary-shell">
  <div class="g3b-summary-board">
    <header class="g3b-summary-topbar">
      <h2>Official GSTR-3B Summary</h2>
      <p>Table-wise data retrieved from WhiteBooks RETSUM for taxpayer verification.</p>
    </header>

    <div class="g3b-summary-context">
      <div><small>GSTIN</small><strong><?= esc((string) ($gstin ?? '-')) ?></strong></div>
      <div><small>Taxpayer</small><strong><?= esc((string) ($taxpayerName ?? $party['party_name'] ?? $party['contact_name'] ?? 'Taxpayer')) ?></strong></div>
      <div><small>Return Period</small><strong><?= esc((string) ($returnPeriod ?? '-')) ?></strong></div>
      <div><small>Current Status</small><strong><?= esc(ucwords(str_replace('_', ' ', (string) ($currentStatus ?? 'unknown')))) ?></strong></div>
    </div>

    <?php if ($errorMessage !== ''): ?><div class="g3b-summary-status alert alert-danger"><?= esc($errorMessage) ?></div><?php endif; ?>
    <?php if ($successMessage !== ''): ?><div class="g3b-summary-status alert alert-success"><?= esc($successMessage) ?></div><?php endif; ?>

    <?php if ($summaryValid): ?>
      <div class="g3b-summary-status <?= $summaryFresh ? 'g3b-summary-status--fresh' : 'g3b-summary-status--saved' ?>">
        <strong><?= $summaryFresh ? 'Fresh official RETSUM' : 'Saved official RETSUM' ?></strong>
        <span> | Retrieved <?= esc((string) ($officialSummary['fetched_at'] ?? 'time unavailable')) ?></span>
        <?php if ($summaryConfirmed): ?>
          <span> | Confirmed <?= esc((string) ($officialSummary['confirmed_at'] ?? '')) ?></span>
        <?php endif; ?>
      </div>

      <?php foreach ($summarySections as $section): ?>
        <section class="g3b-summary-section">
          <h3><?= esc((string) ($section['title'] ?? 'GSTR-3B Data')) ?></h3>
          <?php if (($section['rows'] ?? []) === []): ?>
            <p class="p-3 mb-0 text-muted">The official response contains this section but no rows.</p>
          <?php else: ?>
            <?php $columns = is_array($section['columns'] ?? null) ? $section['columns'] : ['field' => 'Provider Field', 'value' => 'Provider Value']; ?>
            <?php $amountColumns = ['txval', 'iamt', 'camt', 'samt', 'csamt', 'inter', 'intra', 'tx', 'intr', 'fee']; ?>
            <div class="g3b-summary-table-wrap">
              <table>
                <thead>
                  <tr>
                    <?php foreach ($columns as $columnLabel): ?>
                      <th scope="col"><?= esc((string) $columnLabel) ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($section['rows'] as $row): ?>
                    <?php $isTotal = (bool) ($row['is_total'] ?? false); ?>
                    <tr class="<?= $isTotal ? 'g3b-summary-total' : '' ?>">
                      <?php foreach ($columns as $columnKey => $columnLabel): ?>
                        <?php $value = $row[$columnKey] ?? null; ?>
                        <?php if ($columnKey === 'label' || $columnKey === 'field'): ?>
                          <th scope="row"><?= esc($fieldLabel((string) ($value ?? ($columnKey === 'field' ? 'Provider field' : 'Provider row')))) ?></th>
                        <?php elseif ($value === null || $value === ''): ?>
                          <td class="g3b-summary-unavailable">&mdash;</td>
                        <?php elseif (($row['is_amount'] ?? false) || in_array(strtolower((string) $columnKey), $amountColumns, true)): ?>
                          <td><?= esc($amount($value)) ?></td>
                        <?php else: ?>
                          <td><?= esc((string) $value) ?></td>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>

      <?php if (! $summaryConfirmed): ?>
        <form method="post" action="<?= esc((string) ($summaryConfirmUrl ?? ''), 'attr') ?>" class="g3b-summary-confirm" id="gstr3bSummaryConfirmForm">
          <?= csrf_field() ?>
          <input type="hidden" name="summary_checksum" value="<?= esc((string) ($officialSummary['checksum'] ?? ''), 'attr') ?>">
          <label for="gstr3b-summary-reviewed">
            <input id="gstr3b-summary-reviewed" name="review_confirmed" value="1" type="checkbox" required>
            <span>I have reviewed and verified the GSTR-3B summary.</span>
          </label>
          <button type="submit" class="gst-btn mt-3">Confirm Summary</button>
        </form>
      <?php else: ?>
        <div class="g3b-summary-actions">
          <a class="gst-btn" href="<?= esc((string) ($evcUrl ?? ''), 'attr') ?>"><i class="bi bi-shield-check"></i> Continue to EVC Verification</a>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div class="g3b-summary-status alert alert-warning">No valid saved official RETSUM is available. Fetch the official summary to continue.</div>
    <?php endif; ?>

    <div class="g3b-summary-actions">
      <form method="post" action="<?= esc((string) ($summaryFetchUrl ?? ''), 'attr') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="gst-btn"><i class="bi bi-arrow-clockwise"></i> <?= $summaryValid ? 'Refresh Official Summary' : 'Fetch Official Summary' ?></button>
      </form>
      <a class="gst-btn" href="<?= site_url('tax/gst-return/' . esc((string) ($party['id'] ?? '')) . '/gstr3b/payment') ?>"><i class="bi bi-arrow-left"></i> Back to Payment</a>
    </div>
  </div>
</div>