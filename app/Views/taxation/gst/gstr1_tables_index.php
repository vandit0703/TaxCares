<?php
/**
 * GSTR-1 Filing – Index Page
 * Shows GSTIN/FP inputs, 6 table cards with row counts, and export preparation actions
 */
$status = $tableStatus ?? [];
$meta   = $meta ?? [];
$name   = esc((string) ($party['party_name'] ?? 'Selected Party'));
$pgstin = esc((string) ($party['party_gstin'] ?? '-'));
$pid    = esc((string) ($party['id'] ?? ''));
$gstin  = esc($meta['gstin'] ?? $party['party_gstin'] ?? '');
$fp     = esc($meta['fp'] ?? '');
$returnType = strtoupper((string) ($returnType ?? 'GSTR1'));
$isGstr1a = $returnType === 'GSTR1A';
$gstBaseUrl = (string) ($gstBaseUrl ?? site_url('gst'));
$tableFormUrl = site_url('tax/gst-return/' . $pid . ($isGstr1a ? '/gstr1a/form' : '/gstr1-form'));

$providerStatus = (string) ($filing['provider_status'] ?? '');

// Step 1: Upload
$s1Done = in_array($providerStatus, ['saved', 'processed', 'ready_to_file', 'evc_requested', 'filed']);

// Step 2: Check Status
$s2Disabled = !$s1Done;
$s2Done = in_array($providerStatus, ['processed', 'ready_to_file', 'evc_requested', 'filed']);

// Step 3: Proceed to File
$s3Disabled = !$s2Done;
$s3Done = in_array($providerStatus, ['ready_to_file', 'evc_requested', 'filed']);

// Step 4: Verify & File
$s4Disabled = !$s3Done;
$s4Done = ($providerStatus === 'filed');
?>

<style>
  .gt-shell { padding: 1.3rem; }

  /* ── Hero ── */
  .gt-hero {
    border-radius: var(--radius-lg); padding: 1.6rem 1.7rem;
    background: linear-gradient(135deg, var(--brand-teal-start) 0%, var(--brand-blue-start) 55%, var(--brand-purple-start) 100%);
    color: #fff; margin-bottom: 1.3rem; position: relative; overflow: hidden;
    box-shadow: var(--shadow-md);
  }
  .gt-hero::before, .gt-hero::after {
    content: ""; position: absolute; border-radius: 999px; background: rgba(255,255,255,.12);
  }
  .gt-hero::before { width: 180px; height: 180px; right: -70px; top: -80px; }
  .gt-hero::after  { width: 120px; height: 120px; left: 48%; bottom: -60px; }
  .gt-hero h2 { margin: 0; font-size: clamp(1.15rem,2.3vw,1.6rem); font-family: var(--font-display); font-weight: 800; color:#fff !important; position: relative; z-index: 1; }
  .gt-hero p  { margin: .35rem 0 0; font-size: .9rem; color: rgba(255,255,255,.9); position: relative; z-index: 1; }

  /* ── Meta inputs ── */
  .gt-meta {
    display: flex; flex-wrap: wrap; gap: .8rem; margin-top: 1rem; position: relative; z-index: 1;
  }
  .gt-meta label { font-size: .75rem; font-weight: 700; display: block; margin-bottom: .2rem; color: rgba(255,255,255,.85); }
  .gt-meta input {
    padding: .55rem .7rem; border-radius: var(--radius-sm); border: 1.5px solid rgba(255,255,255,.3);
    background: rgba(255,255,255,.15); color: #fff; font-weight: 700; font-size: .88rem;
    outline: none; transition: border-color .2s;
  }
  .gt-meta input::placeholder { color: rgba(255,255,255,.5); }
  .gt-meta input:focus { border-color: #fff; background: rgba(255,255,255,.22); }

  /* ── Card grid ── */
  .gt-grid {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .9rem; margin-bottom: 1.3rem;
  }
  .gt-card {
    border-radius: var(--radius-md); padding: 1rem; color: #fff; text-decoration: none;
    box-shadow: 0 8px 24px var(--card-shadow);
    transition: transform .16s ease, filter .16s ease, box-shadow .16s ease;
    background: var(--card-gradient); position: relative; overflow: hidden;
    min-height: 170px; display: flex; flex-direction: column; justify-content: space-between;
  }
  .gt-card::after {
    content: ""; position: absolute; width: 120px; height: 120px; border-radius: 999px;
    right: -35px; top: -40px; background: rgba(255,255,255,.13);
  }
  .gt-card:hover { transform: translateY(-3px); filter: brightness(1.03); box-shadow: 0 14px 34px var(--card-shadow); }
  .gt-card-top { display: flex; align-items: center; gap: .65rem; position: relative; z-index: 1; }
  .gt-icon {
    width: 40px; height: 40px; border-radius: 12px;
    background: rgba(255,255,255,.2); border: 1px solid rgba(255,255,255,.28);
    display: inline-flex; align-items: center; justify-content: center; font-size: 1.1rem;
  }
  .gt-title { margin: 0; font-size: 1.05rem; font-family: var(--font-display); font-weight: 800; color:#fff !important; line-height: 1.2; }
  .gt-desc { margin: .65rem 0 0; font-size: .83rem; color: rgba(255,255,255,.9); line-height: 1.5; position: relative; z-index: 1; }
  .gt-foot {
    margin-top: .85rem; font-size: .82rem; font-weight: 800;
    display: flex; justify-content: space-between; align-items: center;
    border-top: 1px solid rgba(255,255,255,.22); padding-top: .65rem; position: relative; z-index: 1;
  }
  .gt-badge {
    background: rgba(255,255,255,.22); border-radius: 999px; padding: .15rem .55rem;
    font-size: .72rem; font-weight: 800;
  }

  /* ── Action bar ── */
  .gt-actions {
    display: flex; flex-wrap: wrap; gap: .8rem; align-items: center; justify-content: center;
    padding: 1.2rem; border-radius: var(--radius-md);
    background: linear-gradient(135deg, rgba(42,160,255,.07), rgba(17,153,142,.05));
    border: 1px solid var(--border-strong);
  }
  .gt-btn {
    display: inline-flex; align-items: center; gap: .5rem; padding: .7rem 1.5rem;
    border-radius: var(--radius-sm); border: 0; font-family: var(--font-display); font-weight: 700; font-size: .92rem; cursor: pointer;
    transition: transform .2s, filter .2s, box-shadow .2s; white-space: nowrap;
  }
  .gt-btn:hover { transform: translateY(-2px); filter: brightness(1.08); }
  .gt-btn-green { background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end)); color: #fff; box-shadow: 0 6px 18px rgba(42,160,255,.24); }
  .gt-btn-purple { background: linear-gradient(135deg,#7c3aed,#a855f7); color: #fff; box-shadow: 0 6px 18px rgba(124,58,237,.24); }
  .gt-btn-amber { background: linear-gradient(135deg,#f59e0b,#f97316); color: #1f2937; box-shadow: 0 6px 18px rgba(245,158,11,.24); }
  .gt-btn-red   { background: linear-gradient(135deg,#ef4444,#dc2626); color: #fff; box-shadow: 0 6px 18px rgba(239,68,68,.2); }
  .gt-btn-blue  { background: linear-gradient(135deg, #0284c7, #0369a1); color: #fff; box-shadow: 0 6px 18px rgba(3,105,161,.24); }

  .gt-back {
    display:inline-flex;align-items:center;gap:.35rem;font-size:.86rem;font-weight:700;color:var(--ink-soft);text-decoration:none;margin-bottom:.75rem;
  }

  .gt-back:hover {
    color: var(--brand-blue-start);
  }

  .gt-chip {
    background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.25);color:#fff;border-radius:999px;padding:.25rem .6rem;font-size:.75rem;font-weight:700;
  }

  .gt-save-meta {
    padding:.48rem 1rem; font-size:.82rem;
  }

  /* ── Toast ── */
  .gt-toast {
    position: fixed; bottom: 1.5rem; right: 1.5rem; padding: .75rem 1.25rem;
    border-radius: 12px; font-weight: 700; font-size: .88rem; color: #fff; z-index: 9999;
    box-shadow: 0 8px 24px rgba(0,0,0,.18); transform: translateY(120%); opacity: 0;
    transition: transform .35s ease, opacity .35s ease;
  }
  .gt-toast.show { transform: translateY(0); opacity: 1; }
  .gt-toast.success { background: linear-gradient(135deg,#00b09b,#56ab2f); }
  .gt-toast.error   { background: linear-gradient(135deg,#ff6b6b,#ee5a6f); }

  .gt-json-output {
    margin-top: 1rem;
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-md);
    background: #ffffff;
    box-shadow: var(--shadow-sm);
    display: none;
  }
  .gt-json-output.open { display: block; }
  .gt-json-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: .6rem;
    padding: .7rem .85rem;
    border-bottom: 1px solid rgba(2,6,23,.08);
    background: linear-gradient(135deg, rgba(42,160,255,.06), rgba(17,153,142,.05));
  }
  .gt-json-head strong {
    font-size: .82rem;
    color: #1f2937;
    font-weight: 800;
    letter-spacing: .2px;
  }
  .gt-export-summary {
    padding: .9rem;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: .8rem;
  }
  .gt-export-card {
    border-radius: 14px;
    border: 1px solid rgba(2,6,23,.08);
    background: linear-gradient(135deg, rgba(42,160,255,.05), rgba(17,153,142,.04));
    padding: .85rem .9rem;
  }
  .gt-export-label {
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #64748b;
    font-weight: 800;
  }
  .gt-export-value {
    margin-top: .28rem;
    font-size: .96rem;
    font-weight: 900;
    color: #172234;
  }
  .gt-export-note {
    margin: 0;
    padding: 0 1rem 1rem;
    color: #516276;
    font-size: .82rem;
    line-height: 1.55;
  }

  .gt-preview-modal {
    position: fixed;
    inset: 0;
    background: rgba(2, 6, 23, .55);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 12000;
    padding: 1rem;
  }
  .gt-preview-modal.open { display: flex; }
  .gt-preview-dialog {
    width: min(1200px, 96vw);
    height: min(760px, 92vh);
    background: #fff;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-strong);
    box-shadow: 0 20px 60px rgba(2,6,23,.28);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .gt-preview-head {
    padding: .7rem .9rem;
    border-bottom: 1px solid rgba(2,6,23,.08);
    background: linear-gradient(135deg, rgba(42,160,255,.07), rgba(17,153,142,.05));
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .7rem;
  }
  .gt-preview-head strong {
    font-size: .86rem;
    color: #0f172a;
    font-weight: 800;
  }
  .gt-preview-close {
    border: 0;
    background: rgba(15,23,42,.06);
    color: #0f172a;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
  }
  .gt-preview-close:hover { background: rgba(220,38,38,.14); color: #dc2626; }
  .gt-preview-body { flex: 1; min-height: 0; }
  .gt-preview-content {
    height: 100%;
    overflow: auto;
    background: #f8fafc;
  }
  .gt-preview-loading,
  .gt-preview-error {
    padding: 1rem;
    font-size: .86rem;
    color: #334155;
  }
  .gt-preview-error {
    color: #b91c1c;
  }
  .gt-preview-foot {
    padding: .65rem .9rem;
    border-top: 1px solid rgba(2,6,23,.08);
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: .6rem;
    flex-wrap: wrap;
  }

  .gt-preview-workflow {
    display: grid;
    gap: .8rem;
    padding: .15rem 0 .1rem;
  }
  .gt-preview-accept {
    display: flex;
    gap: .6rem;
    align-items: flex-start;
    font-size: .84rem;
    color: #334155;
    line-height: 1.5;
    font-weight: 600;
  }
  .gt-preview-accept input {
    margin-top: .15rem;
    width: 16px;
    height: 16px;
    accent-color: #2563eb;
  }
  .gt-preview-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .8rem;
  }
  .gt-preview-field {
    display: grid;
    gap: .35rem;
  }
  .gt-preview-field label {
    font-size: .75rem;
    font-weight: 800;
    color: #334155;
  }
  .gt-preview-field input {
    width: 100%;
    padding: .68rem .78rem;
    border-radius: 12px;
    border: 1px solid rgba(2,6,23,.12);
    background: #fff;
    color: #0f172a;
    font-size: .88rem;
    font-weight: 700;
    outline: none;
  }
  .gt-preview-field input:focus {
    border-color: rgba(42,160,255,.6);
    box-shadow: 0 0 0 3px rgba(42,160,255,.12);
  }
  .gt-preview-hint {
    font-size: .73rem;
    color: #64748b;
    line-height: 1.45;
  }
  .gt-preview-status {
    min-height: 1.15rem;
    font-size: .78rem;
    font-weight: 700;
    color: #475569;
  }
  .gt-preview-status.error { color: #b91c1c; }
  .gt-preview-status.success { color: #15803d; }
  .gt-preview-actions {
    display: flex;
    gap: .6rem;
    justify-content: flex-end;
    flex-wrap: wrap;
  }
  .gt-btn[disabled] {
    opacity: .55;
    cursor: not-allowed;
    transform: none;
    filter: none;
    box-shadow: none;
  }

  @media (max-width: 1080px) {
    .gt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .gt-export-summary { grid-template-columns: 1fr; }
  }
  @media (max-width: 680px)  {
    .gt-grid { grid-template-columns: 1fr; }
    .gt-preview-fields { grid-template-columns: 1fr; }
  }
  .gt-card-hidden {
    display: none !important;
  }
  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }
  .animate-spin {
    display: inline-block;
    animation: spin 1s linear infinite;
  }
</style>

<div class="gt-shell">
  <a href="<?= site_url('tax/gst-return/' . $pid) ?>" class="gt-back">
    <i class="bi bi-arrow-left-circle"></i> Back to Return Types
  </a>

  <!-- Hero -->
  <div class="gt-hero">
    <h2><i class="bi bi-file-earmark-text"></i> <?= $isGstr1a ? 'GSTR-1A' : 'GSTR-1' ?> Filing</h2>
    <!-- <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.5rem;position:relative;z-index:1;">
      <span class="gt-chip"><?= $name ?></span>
      <span class="gt-chip">GSTIN: <?= $pgstin ?></span>
    </div> -->
    <div class="gt-meta">
      <label for="metaGstin">GSTIN</label>
      <?php if ($isGstr1a): ?>
        <input id="metaGstin" type="text" maxlength="15" value="<?= esc($gstin) ?>" readonly style="width:210px; text-transform:uppercase;">
      <?php else: ?>
        <label id="metaGstin" style="width:210px; text-transform:uppercase;"><?= esc($gstin) ?></label>
      <?php endif; ?>
    </div>
    <div>
      <?php if ($isGstr1a): ?>
      <div>
        <label for="metaFp">Filing Period (MMYYYY)</label>
        <input id="metaFp" type="text" maxlength="6" placeholder="032026" value="<?= esc($fp) ?>" style="width:140px;">
      </div>
      <?php endif; ?>
      <!-- <div style="align-self:flex-end;">
        <button onclick="saveMeta()" class="gt-btn gt-btn-green gt-save-meta">
          <i class="bi bi-check-lg"></i> Save
        </button>
      </div> -->
    </div>
  </div>
<!-- site_url('tax/gst-invoice') -->
  <!-- Cards -->
  <div class="gt-grid">
    <a href="<?= esc($tableFormUrl, 'attr') ?>" class="gt-card" style="--card-gradient:linear-gradient(135deg,#1d4ed8,#3b82f6);--card-shadow:rgba(37,99,235,.28);">
      <div>
        <div class="gt-card-top">
          <span class="gt-icon"><i class="bi bi-building"></i></span>
          <h3 class="gt-title">B2B Invoices</h3>
        </div>
        <p class="gt-desc">Business-to-business outward invoices with GSTIN-wise reporting.</p>
      </div>
      <div class="gt-foot">Open Table <span class="gt-badge" id="cnt-b2b"><?= $status['b2b'] ?? 0 ?> rows</span></div>
    </a>

    <a href="<?= esc($gstBaseUrl . '/hsn-summary', 'attr') ?>" class="gt-card" style="--card-gradient:linear-gradient(135deg,#0891b2,#38bdf8);--card-shadow:rgba(14,165,233,.28);">
      <div>
        <div class="gt-card-top">
          <span class="gt-icon"><i class="bi bi-list-ol"></i></span>
          <h3 class="gt-title">HSN Summary</h3>
        </div>
        <p class="gt-desc">HSN-wise aggregate summary of quantity, taxable value, and tax amounts.</p>
      </div>
      <div class="gt-foot">Open Table <span class="gt-badge" id="cnt-hsn"><?= $status['hsn'] ?? 0 ?> rows</span></div>
    </a>

    <a href="<?= esc($gstBaseUrl . '/documents-issued', 'attr') ?>" class="gt-card" style="--card-gradient:linear-gradient(135deg,#be123c,#f43f5e);--card-shadow:rgba(244,63,94,.28);">
      <div>
        <div class="gt-card-top">
          <span class="gt-icon"><i class="bi bi-file-earmark-check"></i></span>
          <h3 class="gt-title">Documents Issued</h3>
        </div>
        <p class="gt-desc">Invoice number series and issued documents summary.</p>
      </div>
      <div class="gt-foot">Open Table <span class="gt-badge" id="cnt-doc_issue"><?= $status['doc_issue'] ?? 0 ?> rows</span></div>
    </a>

    <a href="<?= esc($gstBaseUrl . '/b2cs', 'attr') ?>" class="gt-card gt-card-hidden" style="--card-gradient:linear-gradient(135deg,#7c3aed,#a855f7);--card-shadow:rgba(124,58,237,.28);">
      <div>
        <div class="gt-card-top">
          <span class="gt-icon"><i class="bi bi-person"></i></span>
          <h3 class="gt-title">B2CS Invoices</h3>
        </div>
        <p class="gt-desc">Business-to-consumer small invoices for interstate and intrastate sales.</p>
      </div>
      <div class="gt-foot">Open Table <span class="gt-badge" id="cnt-b2cs"><?= $status['b2cs'] ?? 0 ?> rows</span></div>
    </a>

    <a href="<?= esc($gstBaseUrl . '/nil-exempt-non-gst', 'attr') ?>" class="gt-card gt-card-hidden" style="--card-gradient:linear-gradient(135deg,#0f766e,#14b8a6);--card-shadow:rgba(20,184,166,.28);">
      <div>
        <div class="gt-card-top">
          <span class="gt-icon"><i class="bi bi-slash-circle"></i></span>
          <h3 class="gt-title">Nil / Exempt</h3>
        </div>
        <p class="gt-desc">Outward supplies that are nil-rated, exempt, or non-GST.</p>
      </div>
      <div class="gt-foot">Open Table <span class="gt-badge" id="cnt-nil"><?= $status['nil'] ?? 0 ?> rows</span></div>
    </a>

    <a href="<?= esc($gstBaseUrl . '/credit-debit-notes', 'attr') ?>" class="gt-card gt-card-hidden" style="--card-gradient:linear-gradient(135deg,#ea580c,#fb923c);--card-shadow:rgba(234,88,12,.28);">
      <div>
        <div class="gt-card-top">
          <span class="gt-icon"><i class="bi bi-journal-minus"></i></span>
          <h3 class="gt-title">Credit / Debit Notes</h3>
        </div>
        <p class="gt-desc">Adjustments against previously reported invoices and taxable values.</p>
      </div>
      <div class="gt-foot">Open Table <span class="gt-badge" id="cnt-cdnr"><?= $status['cdnr'] ?? 0 ?> rows</span></div>
    </a>

  </div>

  <div id="showAllContainer" style="text-align: center; margin: 1.5rem 0;">
    <button type="button" class="gt-btn gt-btn-green" onclick="showAllCards()">
      <i class="bi bi-eye"></i> Show All Services
    </button>
  </div>


  <!-- Action bar -->
  <div class="gt-actions" style="justify-content: space-between; width: 100%;">
    <?php if ($isGstr1a): ?>
      <div class="alert alert-info mb-0" role="status" style="width:100%;">
        This return keeps its own draft and provider status; the shared GSTR-1 tables are submitted using the GSTR-1A API path.
      </div>
    <?php endif; ?>
    <div style="display: flex; gap: .8rem; flex-wrap: wrap;">
      <button id="btnUpload" onclick="stepUpload()" class="gt-btn gt-btn-blue">
        <?php if ($s1Done): ?>
          <i class="bi bi-check-circle-fill"></i> Step 1: Upload (Done)
        <?php else: ?>
          <i class="bi bi-cloud-upload"></i> Step 1: Upload to Portal
        <?php endif; ?>
      </button>
      <button id="btnCheckStatus" onclick="stepCheckStatus()" class="gt-btn gt-btn-purple" <?= $s2Disabled ? 'disabled' : '' ?>>
        <?php if ($s2Done): ?>
          <i class="bi bi-check-circle-fill"></i> Step 2: Status (Processed)
        <?php elseif ($providerStatus === 'saved'): ?>
          <i class="bi bi-patch-question"></i> Step 2: Check Status
        <?php else: ?>
          <i class="bi bi-patch-question"></i> Step 2: Check Status (Pending)
        <?php endif; ?>
      </button>
      <button id="btnProceed" onclick="stepProceed()" class="gt-btn gt-btn-amber" <?= $s3Disabled ? 'disabled' : '' ?>>
        <?php if ($s3Done): ?>
          <i class="bi bi-check-circle-fill"></i> Step 3: Proceed (Done)
        <?php else: ?>
          <i class="bi bi-gear"></i> Step 3: Proceed to File
        <?php endif; ?>
      </button>
      <button id="btnVerifyFile" onclick="stepVerifyFile()" class="gt-btn gt-btn-green" <?= $s4Disabled ? 'disabled' : '' ?>>
        <?php if ($s4Done): ?>
          <i class="bi bi-check-circle-fill"></i> Step 4: Filed (ARN: <?= esc($filing['filed_arn'] ?? '') ?>)
        <?php else: ?>
          <i class="bi bi-shield-check"></i> Step 4: Verify & File
        <?php endif; ?>
      </button>
    </div>
    
    <div style="display: flex; gap: .8rem; flex-wrap: wrap;">
      <button onclick="openJsonPreviewModal()" class="gt-btn gt-btn-blue" style="background: #475569;">
        <i class="bi bi-filetype-json"></i> Preview JSON
      </button>
      <button onclick="clearAll()" class="gt-btn gt-btn-red">
        <i class="bi bi-trash3"></i> Clear All Data
      </button>
    </div>
  </div>

  <div id="jsonOutputWrap" class="gt-json-output">
    <div class="gt-json-head">
      <strong>GST Portal Export Ready</strong>
      <button type="button" onclick="downloadRenderedJson()" class="gt-btn gt-btn-green" style="padding:.45rem .9rem;font-size:.78rem;">
        <i class="bi bi-download"></i> Download
      </button>
    </div>
    <div id="exportSummary" class="gt-export-summary"></div>
    <p class="gt-export-note">The filing export is prepared for download only. Raw payload structure is intentionally hidden from the workspace UI.</p>
  </div>
</div>

<div class="gt-toast" id="gtToast"></div>

<div id="previewModal" class="gt-preview-modal" aria-hidden="true">
  <div class="gt-preview-dialog" role="dialog" aria-modal="true" aria-labelledby="previewModalTitle">
    <div class="gt-preview-head">
      <strong id="previewModalTitle"><?= esc($isGstr1a ? 'GSTR-1A' : 'GSTR-1') ?> Preview Summary</strong>
      <button type="button" class="gt-preview-close" onclick="closePreviewModal()" aria-label="Close">&times;</button>
    </div>
    <div class="gt-preview-body" style="display:flex; flex-direction:column; height:100%; min-height:0;">
      <!-- Tabs for Local vs Portal comparison -->
      <div style="display:flex; background:#f1f5f9; border-bottom:1px solid rgba(2,6,23,.08); padding:.5rem 1rem; gap:.5rem;">
        <button id="tab-local-btn" type="button" class="gt-btn" style="padding:.4rem .9rem; font-size:.8rem; background:#fff; color:#0f172a; border:1px solid rgba(2,6,23,.08);" onclick="switchPreviewTab('local')">
          <i class="bi bi-file-earmark-check"></i> Local Draft Data
        </button>
        <button id="tab-portal-btn" type="button" class="gt-btn" style="padding:.4rem .9rem; font-size:.8rem; background:transparent; color:#64748b; border:1px solid transparent;" onclick="switchPreviewTab('portal')">
          <i class="bi bi-cloud-check"></i> Live Government Portal Summary
        </button>
      </div>
      <div style="flex:1; overflow:hidden; display:flex; flex-direction:column; min-height:0;">
        <div id="previewContent" class="gt-preview-content" style="flex:1; overflow:auto;">
          <div class="gt-preview-loading">Loading preview summary...</div>
        </div>
        <div id="portalSummaryContent" class="gt-preview-content" style="flex:1; overflow:auto; display:none; padding:1rem; box-sizing:border-box;">
          <div class="gt-preview-loading">Loading live summary...</div>
        </div>
      </div>
    </div>
    <div class="gt-preview-foot">
      <div class="gt-preview-workflow">
        <label class="gt-preview-accept" for="previewDeclarationCheckbox">
          <input id="previewDeclarationCheckbox" type="checkbox" onchange="updatePreviewWorkflowState()">
          <span>I hereby confirm that I have reviewed this <?= esc($isGstr1a ? 'GSTR-1A' : 'GSTR-1') ?> preview and want to continue with EVC OTP request and final filing.</span>
        </label>

        <div class="gt-preview-fields">
          <div class="gt-preview-field">
            <label for="previewEvcOtp">EVC OTP</label>
            <input id="previewEvcOtp" type="text" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit OTP">
            <div class="gt-preview-hint">Request the OTP first, then enter the 6-digit code received for form type <?= esc($isGstr1a ? 'R1A' : 'R1') ?>.</div>
          </div>
          <div class="gt-preview-field">
            <label for="previewSignId">signId</label>
            <input id="previewSignId" type="text" maxlength="120" placeholder="Optional if provider reference is already stored">
            <div class="gt-preview-hint">Leave blank to reuse the stored provider sign or reference value.</div>
          </div>
        </div>

        <div id="previewWorkflowStatus" class="gt-preview-status"></div>

        <div class="gt-preview-actions">
          <button type="button" class="gt-btn gt-btn-purple" onclick="refreshPreviewModal()">
            <i class="bi bi-arrow-clockwise"></i> Refresh Preview
          </button>
          <button id="previewRequestOtpButton" type="button" class="gt-btn gt-btn-amber" onclick="requestEvcOtp()" disabled>
            <i class="bi bi-shield-lock"></i> Request EVC OTP
          </button>
          <button id="previewFileReturnButton" type="button" class="gt-btn gt-btn-green" onclick="confirmFinalFile()" disabled>
            <i class="bi bi-patch-check"></i> File Return
          </button>
          <button type="button" class="gt-btn gt-btn-red" onclick="closePreviewModal()">
            <i class="bi bi-x-circle"></i> Close
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="jsonPreviewModal" class="gt-preview-modal" aria-hidden="true">
  <div class="gt-preview-dialog" role="dialog" aria-modal="true" aria-labelledby="jsonPreviewModalTitle" style="width: min(800px, 95vw); height: min(600px, 85vh);">
    <div class="gt-preview-head">
      <strong id="jsonPreviewModalTitle"><?= esc($isGstr1a ? 'GSTR-1A' : 'GSTR-1') ?> JSON Payload Preview</strong>
      <button type="button" class="gt-preview-close" onclick="closeJsonPreviewModal()" aria-label="Close">&times;</button>
    </div>
    <div class="gt-preview-body" style="padding: 1.25rem; overflow: hidden; display: flex; flex-direction: column; height: 100%; box-sizing: border-box;">
      <div id="jsonValidationBadge" style="margin-bottom: 1rem;"></div>
      <div style="flex: 1; overflow: auto; background: #0f172a; border-radius: 12px; border: 1px solid #1e293b; box-shadow: inset 0 2px 8px rgba(0,0,0,0.4);">
        <pre id="jsonPreviewContent" class="text-white p-3 m-0 font-monospace" style="font-size: 0.84rem; line-height: 1.55; white-space: pre-wrap; word-break: break-all; color: #e2e8f0; margin: 0; padding: 1.2rem; box-sizing: border-box;"></pre>
      </div>
    </div>
    <div class="gt-preview-foot" style="flex-direction: row; justify-content: flex-end; gap: 0.6rem;">
      <button type="button" onclick="downloadJsonFromPreview()" class="gt-btn gt-btn-green" id="jsonDownloadBtn" disabled>
        <i class="bi bi-download"></i> Download JSON
      </button>
      <button type="button" onclick="downloadErrorReport()" class="gt-btn gt-btn-amber" id="errorDownloadBtn" style="display: none;">
        <i class="bi bi-file-earmark-arrow-down-fill"></i> Download Error Report (.txt)
      </button>
      <button type="button" onclick="closeJsonPreviewModal()" class="gt-btn gt-btn-red">
        <i class="bi bi-x-circle"></i> Close
      </button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const BASE = <?= json_encode($gstBaseUrl) ?>;
const RETURN_TYPE = <?= json_encode($returnType) ?>;
const RETURN_LABEL = <?= json_encode($isGstr1a ? 'GSTR-1A' : 'GSTR-1') ?>;
const META_GSTIN = <?= json_encode((string) $gstin) ?>;
const META_FP = <?= json_encode((string) $fp) ?>;

function getMetaFieldValue(id, fallback) {
  const element = document.getElementById(id);
  if (!element) return String(fallback ?? '').trim();
  if ('value' in element) return String(element.value ?? '').trim();
  return String(element.textContent ?? '').trim();
}

function markFilingAsFiled(arn) {
  const btn1 = document.getElementById('btnUpload');
  if (btn1) {
    btn1.innerHTML = '<i class="bi bi-check-circle-fill"></i> Step 1: Upload (Done)';
    btn1.disabled = false;
  }
  const btn2 = document.getElementById('btnCheckStatus');
  if (btn2) {
    btn2.innerHTML = '<i class="bi bi-check-circle-fill"></i> Step 2: Status (Processed)';
    btn2.disabled = false;
  }
  const btn3 = document.getElementById('btnProceed');
  if (btn3) {
    btn3.innerHTML = '<i class="bi bi-check-circle-fill"></i> Step 3: Proceed (Done)';
    btn3.disabled = false;
  }
  const btn4 = document.getElementById('btnVerifyFile');
  if (btn4) {
    btn4.innerHTML = '<i class="bi bi-check-circle-fill"></i> Step 4: Filed' + (arn ? ' (ARN: ' + arn + ')' : '');
    btn4.disabled = false;
  }
}

function stepUpload() {
  const btn = document.getElementById('btnUpload');
  const oldHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> Uploading...';
  
  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) {
      btn.disabled = false;
      btn.innerHTML = oldHtml;
      return;
    }
    
    saveToProviderRequest()
    .then(data => {
      if (data && data.is_filed) {
        showToast(RETURN_LABEL + ' is already filed on the GST portal.', 'success');
        return;
      }
      showToast(data.message || 'Invoices uploaded to GST portal successfully.', 'success');
      btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Step 1: Upload (Done)';
      btn.disabled = false;
      
      // Enable Step 2 Check Status
      const btnCheck = document.getElementById('btnCheckStatus');
      if (btnCheck) {
        btnCheck.disabled = false;
        btnCheck.innerHTML = '<i class="bi bi-patch-question"></i> Step 2: Check Status';
      }
    })
    .catch(err => {
      showToast(err.message || 'Failed to upload invoices.', 'error');
      btn.disabled = false;
      btn.innerHTML = oldHtml;
    });
  });
}

function stepCheckStatus() {
  const btn = document.getElementById('btnCheckStatus');
  const oldHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> Checking...';

  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) {
      btn.disabled = false;
      btn.innerHTML = oldHtml;
      return;
    }

    console.log('Checking status from provider...');

    console.log(BASE + '/provider/check-status');


    fetch(BASE + '/provider/check-status', {
      method: 'GET',
      headers: { 'Accept': 'application/json' }
    })
    .then(async r => {
      const data = await r.json().catch(() => ({}));
      if (data && data.is_filed) {
        showToast('GSTR-1 is already filed on the GST portal.', 'success');
        btn.disabled = false;
        return;
      }
      if (!r.ok || !data.success) {
        throw new Error(data.message || 'Failed to check return status.');
      }
      
      const status = data.data && (data.data.status || data.data.status_cd);
      if (status === 'COMPLETED' || status === 'PROCESSED' || status === '1') {
        showToast('GST portal successfully processed uploaded invoices.', 'success');
        btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Step 2: Status (Processed)';
        
        // Enable Step 3 Proceed
        const btnProc = document.getElementById('btnProceed');
        if (btnProc) {
          btnProc.disabled = false;
          btnProc.innerHTML = '<i class="bi bi-gear"></i> Step 3: Proceed to File';
        }
      } else {
        showToast('Processing status: ' + (status || 'IN_PROGRESS') + '. Check again in a moment.', 'success');
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Step 2: Status (' + (status || 'Pending') + ')';
      }
      btn.disabled = false;
    })
    .catch(err => {
      showToast(err.message || 'Failed to check status.', 'error');
      btn.disabled = false;
      btn.innerHTML = oldHtml;
    });
  });
}

function stepProceed() {
  const btn = document.getElementById('btnProceed');
  const oldHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> Processing...';
  
  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) {
      btn.disabled = false;
      btn.innerHTML = oldHtml;
      return;
    }
    
    proceedToProviderRequest()
    .then(data => {
      if (data && data.is_filed) {
        showToast('GSTR-1 is already filed on the GST portal.', 'success');
        return;
      }
      showToast(data.message || 'Proceed to File initiated. Summary generation started.', 'success');
      btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Step 3: Proceed (Done)';
      btn.disabled = false;
      
      // Enable Step 4 Verify & File
      const btnVerify = document.getElementById('btnVerifyFile');
      if (btnVerify) {
        btnVerify.disabled = false;
        btnVerify.innerHTML = '<i class="bi bi-shield-check"></i> Step 4: Verify & File';
      }
    })
    .catch(err => {
      showToast(err.message || 'Failed to initiate Proceed to File.', 'error');
      btn.disabled = false;
      btn.innerHTML = oldHtml;
    });
  });
}

function stepVerifyFile() {
  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) return;
    openPreviewModal();
  });
}
function showAllCards() {
  document.querySelectorAll('.gt-card-hidden').forEach(el => {
    el.classList.remove('gt-card-hidden');
  });
  const container = document.getElementById('showAllContainer');
  if (container) {
    container.style.display = 'none';
  }
}
let latestGeneratedJson = '';
let previewRequestToken = 0;
let previewDeclarationAccepted = false;
let loadedJsonPayload = '';
let errorReportContent = '';

function openJsonPreviewModal() {
  const modal = document.getElementById('jsonPreviewModal');
  modal.classList.add('open');
  
  const content = document.getElementById('jsonPreviewContent');
  const badge = document.getElementById('jsonValidationBadge');
  const dlBtn = document.getElementById('jsonDownloadBtn');
  const errDlBtn = document.getElementById('errorDownloadBtn');
  
  content.textContent = 'Loading JSON payload...';
  badge.innerHTML = `
    <div style="display: flex; align-items: center; gap: 0.6rem; background: #f1f5f9; border: 1px solid #cbd5e1; color: #475569; padding: 0.75rem 1rem; border-radius: 12px; font-weight: 700; font-size: 0.85rem;">
      <i class="bi bi-hourglass-split" style="color: #64748b; font-size: 1.1rem;"></i>
      <span>Fetching JSON payload & running portal validations...</span>
    </div>
  `;
  
  loadedJsonPayload = '';
  errorReportContent = '';
  dlBtn.style.display = 'inline-flex';
  dlBtn.disabled = true;
  errDlBtn.style.display = 'none';
  
  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) {
      content.textContent = 'Failed to save metadata before fetching JSON.';
      badge.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.6rem; background: #fef2f2; border: 1px solid #f87171; color: #991b1b; padding: 0.75rem 1rem; border-radius: 12px; font-weight: 700; font-size: 0.85rem;">
          <i class="bi bi-x-circle-fill" style="color: #ef4444; font-size: 1.1rem;"></i>
          <span>Failed to save metadata. Ensure GSTIN and filing period are filled.</span>
        </div>
      `;
      return;
    }
    
    fetch(BASE + '/preview-json', {
      method: 'GET',
      headers: { 'Accept': 'application/json' }
    })
    .then(async r => {
      const txt = await r.text();
      const cleanTxt = txt.trim().replace(/^\uFEFF/, '');
      let parsedResponse = null;
      let parseError = null;
      try {
        parsedResponse = JSON.parse(cleanTxt);
      } catch(e) {
        parseError = e.message;
        console.error("JSON parse error:", e, "Cleaned text:", cleanTxt);
      }
      
      const parsedJson = parsedResponse ? parsedResponse.body : null;
      const warnings = parsedResponse ? (parsedResponse.warnings || []) : [];
      const warningCount = warnings.length;
      
      const isPayloadSuccessful = parsedJson && (parsedJson.gstin !== undefined) && (parsedJson.fp !== undefined);
      
      if (isPayloadSuccessful) {
        loadedJsonPayload = JSON.stringify(parsedJson, null, 2);
        content.textContent = loadedJsonPayload;
        dlBtn.disabled = false;
        dlBtn.style.display = 'inline-flex';
        errDlBtn.style.display = 'none';
        
        if (!r.ok) {
          console.warn('--- ' + RETURN_LABEL + ' JSON PREVIEW STATUS WARNING ---');
          console.warn("HTTP Status:", r.status);
          console.warn("HTTP Status Text:", r.statusText);
          console.warn("Response Headers:");
          try {
            r.headers.forEach((value, key) => {
              console.warn("  " + key + ": " + value);
            });
          } catch(e) {
            console.warn("Could not print headers:", e);
          }
          console.warn("Warnings list:", warnings);
          console.warn("-----------------------------------------");
        }
        
        if (warningCount === 0) {
          badge.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.6rem; background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 0.75rem 1rem; border-radius: 12px; font-weight: 700; font-size: 0.85rem;">
              <i class="bi bi-check-circle-fill" style="color: #10b981; font-size: 1.1rem;"></i>
              <span>Valid ${RETURN_LABEL} Format (No Portal Warnings)</span>
            </div>
          `;
        } else {
          let listItems = '';
          warnings.forEach(w => {
            listItems += '<li style="margin-top: 0.2rem;">' + w + '</li>';
          });
          badge.innerHTML = `
            <div style="background: #fffbe5; border: 1px solid #f59e0b; color: #b45309; padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.85rem;">
              <div style="display: flex; align-items: center; gap: 0.6rem; font-weight: 800; margin-bottom: 0.4rem;">
                <i class="bi bi-exclamation-triangle-fill" style="color: #d97706; font-size: 1.1rem;"></i>
                <span>Portal Validation Warnings (${warningCount})</span>
              </div>
              <ul style="margin: 0; padding-left: 1.2rem; line-height: 1.5; font-weight: 600;">
                ${listItems}
              </ul>
            </div>
          `;
        }
      } else {
        let errDetails = '';
        if (parseError) {
          errDetails += 'Parse Error: ' + parseError + '\n\n';
        }
        errDetails += 'Response Status: ' + r.status + ' ' + r.statusText + '\n\n';
        errDetails += 'Response Content:\n' + txt;

        content.textContent = 'Error parsing generated JSON payload:\n' + errDetails;
        badge.innerHTML = `
          <div style="display: flex; align-items: center; gap: 0.6rem; background: #fef2f2; border: 1px solid #f87171; color: #991b1b; padding: 0.75rem 1rem; border-radius: 12px; font-weight: 700; font-size: 0.85rem;">
            <i class="bi bi-x-circle-fill" style="color: #ef4444; font-size: 1.1rem;"></i>
            <span>JSON Format Error.</span>
          </div>
        `;
        
        errorReportContent = generateErrorReportString(parseError, r.status, r.statusText, txt);
        dlBtn.style.display = 'none';
        errDlBtn.style.display = 'inline-flex';
      }
    })
    .catch(err => {
      console.error(err);
      content.textContent = 'Failed to load JSON preview payload.';
      badge.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.6rem; background: #fef2f2; border: 1px solid #f87171; color: #991b1b; padding: 0.75rem 1rem; border-radius: 12px; font-weight: 700; font-size: 0.85rem;">
          <i class="bi bi-x-circle-fill" style="color: #ef4444; font-size: 1.1rem;"></i>
          <span>Failed to connect to JSON preview service.</span>
        </div>
      `;
      
      errorReportContent = generateErrorReportString(err.message || 'Fetch failed', 'Network Error', '', '');
      dlBtn.style.display = 'none';
      errDlBtn.style.display = 'inline-flex';
    });
  });
}

function generateErrorReportString(parseError, status, statusText, rawResponse) {
  const timestamp = new Date().toISOString();
  let report = "======================================================================\n";
  report += "                " + RETURN_LABEL + " JSON PREVIEW ERROR REPORT\n";
  report += "======================================================================\n";
  report += "Generated At: " + timestamp + "\n\n";
  
  report += "1. ERROR DETAILS:\n";
  report += "-----------------\n";
  if (parseError) {
    report += "JSON Parse Exception: " + parseError + "\n";
  }
  report += "HTTP Status Code: " + status + " (" + (statusText || 'N/A') + ")\n\n";
  
  report += "2. DIAGNOSIS & TROUBLESHOOTING:\n";
  report += "--------------------------------\n";
  if (parseError && parseError.includes("position 0")) {
    report += "- DIAGNOSIS: The response started with an invalid character (likely HTML, PHP warnings, or a database connection error).\n";
    report += "- RESOLUTION:\n";
    report += "  1. Review 'RAW RESPONSE CONTENT' below for any PHP warning or database stack trace.\n";
    report += "  2. Disable display_errors in your php.ini or app Config if PHP warnings are polluting the JSON body.\n";
  } else if (status !== 200 && status !== 'Network Error') {
    report += "- DIAGNOSIS: The server rejected the request or threw an internal error (500).\n";
    report += "- RESOLUTION:\n";
    report += "  1. Check CodeIgniter/PHP system logs in writable/logs/ to trace any unhandled exceptions.\n";
    report += "  2. Make sure you have selected an active party filing session and saved the metadata first.\n";
  } else if (status === 'Network Error') {
    report += "- DIAGNOSIS: The browser failed to connect to the server endpoint.\n";
    report += "- RESOLUTION:\n";
    report += "  1. Verify the local web server is running and the BASE URL is correct: " + BASE + "\n";
    report += "  2. Check the browser console network tab for blocked requests or CORS issues.\n";
  } else {
    report += "- DIAGNOSIS: The generated payload does not conform to valid JSON format.\n";
    report += "- RESOLUTION: Check for syntax errors, extra commas, or missing brackets in the backend template/controller.\n";
  }
  report += "\n";
  
  report += "3. RAW RESPONSE CONTENT:\n";
  report += "------------------------\n";
  report += rawResponse || "[Empty Response]";
  report += "\n\n======================================================================\n";
  return report;
}

function downloadErrorReport() {
  if (!errorReportContent) return;
  const gstin = getMetaFieldValue('metaGstin', META_GSTIN).toUpperCase() || 'GSTIN';
  const fp = getMetaFieldValue('metaFp', META_FP) || 'FP';
  const fileName = RETURN_TYPE + '_Error_Report_' + gstin.replace(/[^A-Z0-9]/g, '') + '_' + fp.replace(/[^0-9]/g, '') + '.txt';
  const blob = new Blob([errorReportContent], { type: 'text/plain' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = fileName;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

function closeJsonPreviewModal() {
  document.getElementById('jsonPreviewModal').classList.remove('open');
}

function downloadJsonFromPreview() {
  if (!loadedJsonPayload) return;
  const gstin = getMetaFieldValue('metaGstin', META_GSTIN).toUpperCase() || 'GSTIN';
  const fp = getMetaFieldValue('metaFp', META_FP) || 'FP';
  const fileName = RETURN_TYPE + '_' + gstin.replace(/[^A-Z0-9]/g, '') + '_' + fp.replace(/[^0-9]/g, '') + '.json';
  const blob = new Blob([loadedJsonPayload], { type: 'application/json' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = fileName;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

function showToast(msg, type) {
  const t = document.getElementById('gtToast');
  t.textContent = msg;
  t.className = 'gt-toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 3000);
}

function saveMeta() {
  saveMetaRequest({ successMessage: 'GSTIN and filing period saved locally.' });
}

function saveMetaRequest(options = {}) {
  const showSuccessToast = options.showSuccessToast !== false;
  const showErrorToast = options.showErrorToast !== false;
  const successMessage = options.successMessage || 'GSTIN and filing period saved locally.';
  const errorMessage = options.errorMessage || 'Failed to save GSTIN and filing period locally.';
  const gstin = getMetaFieldValue('metaGstin', META_GSTIN).toUpperCase();
  const fp = getMetaFieldValue('metaFp', META_FP);
  if (!gstin || !fp) {
    if (showErrorToast) {
      showToast('Please enter GSTIN & Filing Period', 'error');
    }
    return Promise.resolve(false);
  }
  if (!/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/.test(gstin)) {
    if (showErrorToast) {
      showToast('Invalid GSTIN format', 'error');
    }
    return Promise.resolve(false);
  }
  if (!/^\d{6}$/.test(fp)) {
    if (showErrorToast) {
      showToast('Filing period must be MMYYYY (6 digits)', 'error');
    }
    return Promise.resolve(false);
  }

  return fetch(BASE + '/save-meta', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ gstin, fp })
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) {
      if (d.reused) {
        if (showSuccessToast) {
          showToast(d.message || 'Existing filing loaded for the selected period.', 'success');
        }
        window.setTimeout(() => window.location.reload(), 350);
        return true;
      }

      if (showSuccessToast) {
        showToast(d.message || successMessage, 'success');
      }
    } else if (showErrorToast) {
      showToast(d.message || errorMessage, 'error');
    }
    return !!d.success;
  })
  .catch(() => {
    if (showErrorToast) {
      showToast(errorMessage, 'error');
    }
    return false;
  });
}

function previewJson() {
  saveMetaRequest().then(success => {
    if (!success) return;
    openPreviewModal();
  });
}

function openPreviewModal() {
  const modal = document.getElementById('previewModal');
  modal.classList.add('open');
  modal.setAttribute('aria-hidden', 'false');
  resetPreviewWorkflow();
  switchPreviewTab('local');
  loadPreviewModal();
}

function refreshPreviewModal() {
  const localBtn = document.getElementById('tab-local-btn');
  if (localBtn.style.background === 'transparent') {
    loadPortalSummary();
  } else {
    loadPreviewModal();
  }
}

function closePreviewModal() {
  const modal = document.getElementById('previewModal');
  const content = document.getElementById('previewContent');
  const portalContent = document.getElementById('portalSummaryContent');
  modal.classList.remove('open');
  modal.setAttribute('aria-hidden', 'true');
  content.innerHTML = '<div class="gt-preview-loading">Loading preview summary...</div>';
  portalContent.innerHTML = '<div class="gt-preview-loading">Loading live summary...</div>';
}

function setPreviewWorkflowStatus(message, tone) {
  const el = document.getElementById('previewWorkflowStatus');
  el.textContent = message || '';
  el.className = 'gt-preview-status' + (tone ? ' ' + tone : '');
}

function resetPreviewWorkflow() {
  document.getElementById('previewDeclarationCheckbox').checked = false;
  document.getElementById('previewEvcOtp').value = '';
  document.getElementById('previewSignId').value = '';
  previewDeclarationAccepted = false;
  setPreviewWorkflowStatus('', '');
  updatePreviewWorkflowState();
}

function updatePreviewWorkflowState() {
  previewDeclarationAccepted = document.getElementById('previewDeclarationCheckbox').checked;
  document.getElementById('previewRequestOtpButton').disabled = !previewDeclarationAccepted;
  document.getElementById('previewFileReturnButton').disabled = !previewDeclarationAccepted;
}

function switchPreviewTab(tab) {
  const localBtn = document.getElementById('tab-local-btn');
  const portalBtn = document.getElementById('tab-portal-btn');
  const localContent = document.getElementById('previewContent');
  const portalContent = document.getElementById('portalSummaryContent');
  
  if (tab === 'local') {
    localBtn.style.background = '#fff';
    localBtn.style.color = '#0f172a';
    localBtn.style.borderColor = 'rgba(2,6,23,.08)';
    
    portalBtn.style.background = 'transparent';
    portalBtn.style.color = '#64748b';
    portalBtn.style.borderColor = 'transparent';
    
    localContent.style.display = 'block';
    portalContent.style.display = 'none';
  } else {
    portalBtn.style.background = '#fff';
    portalBtn.style.color = '#0f172a';
    portalBtn.style.borderColor = 'rgba(2,6,23,.08)';
    
    localBtn.style.background = 'transparent';
    localBtn.style.color = '#64748b';
    localBtn.style.borderColor = 'transparent';
    
    localContent.style.display = 'none';
    portalContent.style.display = 'block';
    loadPortalSummary();
  }
}

function loadPortalSummary() {
  const portalSumContainer = document.getElementById('portalSummaryContent');
  if (!portalSumContainer) return;
  portalSumContainer.innerHTML = '<div class="gt-preview-loading"><i class="bi bi-arrow-clockwise animate-spin"></i> Fetching latest summary from GST portal...</div>';

  fetch(BASE + '/provider/fetch-summary', {
    method: 'GET',
    headers: { 'Accept': 'application/json' }
  })
  .then(r => r.json())
  .then(res => {
    if (res.success && res.data) {
      let html = '<div style="padding: 1rem; background: #fff; border-radius: 12px; border: 1px solid rgba(2,6,23,.08);">';
      html += '<h4 style="margin:0 0 .75rem 0; font-size:.9rem; font-weight:800; color:#0f172a;"><i class="bi bi-cloud-check-fill text-success"></i> GST Portal Summary Data</h4>';
      
      const sections = (res.data && res.data.data && res.data.data.sec_sum) || (res.data && res.data.sec_sum) || [];
      if (sections.length === 0) {
        html += '<p style="margin:0; font-size:.83rem; color:#64748b;">No summary records found on the portal. They may still be generating.</p>';
      } else {
        html += '<table style="width:100%; border-collapse:collapse; font-size:.82rem;">';
        html += '<thead><tr style="border-bottom:1px solid rgba(2,6,23,.08); text-align:left; color:#64748b;"><th style="padding:.5rem;">Section</th><th style="padding:.5rem;">Invoices</th><th style="padding:.5rem; text-align:right;">Taxable Value</th><th style="padding:.5rem; text-align:right;">Tax Amount</th></tr></thead>';
        html += '<tbody>';
        
        let totalTaxable = 0;
        let totalTax = 0;
        
        sections.forEach(sec => {
          const secName = sec.sec_nm || sec.section_name || 'Unknown';
          const recCount = sec.ttl_rec || sec.records_count || 0;
          const taxVal = parseFloat(sec.ttl_tax || sec.taxable_value || 0);
          const taxAmt = parseFloat(sec.ttl_val || sec.tax_amount || 0);
          
          totalTaxable += taxVal;
          totalTax += taxAmt;
          
          html += '<tr style="border-bottom:1px solid rgba(2,6,23,.04);">';
          html += '<td style="padding:.5rem; font-weight:700;">' + secName + '</td>';
          html += '<td style="padding:.5rem;">' + recCount + '</td>';
          html += '<td style="padding:.5rem; text-align:right;">₹' + taxVal.toLocaleString('en-IN', {minimumFractionDigits: 2}) + '</td>';
          html += '<td style="padding:.5rem; text-align:right;">₹' + taxAmt.toLocaleString('en-IN', {minimumFractionDigits: 2}) + '</td>';
          html += '</tr>';
        });
        
        html += '<tr style="font-weight:800; background:rgba(2,6,23,.02);">';
        html += '<td style="padding:.5rem;" colspan="2">Total</td>';
        html += '<td style="padding:.5rem; text-align:right;">₹' + totalTaxable.toLocaleString('en-IN', {minimumFractionDigits: 2}) + '</td>';
        html += '<td style="padding:.5rem; text-align:right;">₹' + totalTax.toLocaleString('en-IN', {minimumFractionDigits: 2}) + '</td>';
        html += '</tr>';
        
        html += '</tbody></table>';
      }
      html += '</div>';
      portalSumContainer.innerHTML = html;
    } else {
      portalSumContainer.innerHTML = '<div class="gt-preview-error"><i class="bi bi-exclamation-triangle-fill"></i> Failed to retrieve portal summary: ' + (res.message || 'Unknown response format') + '</div>';
    }
  })
  .catch(err => {
    portalSumContainer.innerHTML = '<div class="gt-preview-error"><i class="bi bi-exclamation-triangle-fill"></i> Connection failed while loading portal summary.</div>';
  });
}

function saveToProviderRequest() {
  const isGstr1a = RETURN_TYPE === 'GSTR1A';
  const controller = isGstr1a ? new AbortController() : null;
  const timeoutId = isGstr1a ? window.setTimeout(() => controller.abort(), 60000) : null;

  return fetch(BASE + '/provider/save-gstr1', {
    method: 'POST',
    headers: { 'Accept': 'application/json' },
    ...(controller ? { signal: controller.signal } : {})
  })
  .then(async r => {
    const data = await r.json().catch(() => ({}));
    if (!r.ok || !data.success) {
      throw new Error(data.message || ('Failed to save ' + RETURN_LABEL + ' to provider'));
    }
    if (data.is_filed) {
      markFilingAsFiled(data.arn);
    }
    return data;
  })
  .catch(err => {
    if (controller && err && err.name === 'AbortError') {
      throw new Error('GSTR-1A upload timed out. Please retry.');
    }
    throw err;
  })
  .finally(() => {
    if (timeoutId !== null) window.clearTimeout(timeoutId);
  });
}

function proceedToProviderRequest() {
  return fetch(BASE + '/provider/proceed-to-file', {
    method: 'POST',
    headers: { 'Accept': 'application/json' }
  })
  .then(async r => {
    const data = await r.json().catch(() => ({}));
    if (!r.ok || !data.success) {
      const err = new Error(data.message || 'Failed to proceed to file');
      err.code = data.error_code || (data.errors && data.errors[0]) || '';
      throw err;
    }
    if (data.is_filed) {
      markFilingAsFiled(data.arn);
    }
    return data;
  });
}

function setProceedFlowBusy(isBusy) {
  const button = document.getElementById('proceedFlowButton');
  if (!button) {
    return;
  }

  button.disabled = !!isBusy;
  button.innerHTML = isBusy
    ? '<i class="bi bi-arrow-repeat"></i> Processing...'
    : '<i class="bi bi-box-arrow-up-right"></i> Proceed To File';
}

function loadPreviewModal() {
  const content = document.getElementById('previewContent');
  const token = ++previewRequestToken;
  content.innerHTML = '<div class="gt-preview-loading">Loading preview summary...</div>';

  console.log("Fetching preview summary fragment with token:", token, "at", new Date().toISOString());

  console.log("base url Fetching preview summary fragment :", BASE + '/preview-summary-fragment?t=' + Date.now());


  fetch(BASE + '/preview-summary-fragment?t=' + Date.now(), {
    method: 'GET',
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(r => {

  console.log("Preview summary fragment response :", r);

    if (!r.ok) {
      throw new Error('Preview request failed');
    }
    return r.text();
  })
  .then(html => {

  console.log("Preview summary fragment response html :", html);


    if (token !== previewRequestToken) {

    console.log("Preview summary fragment tokenis invalid :", token , "current token:", previewRequestToken);


      return;
    }
    console.log("Preview summary html genrated and loded");

    content.innerHTML = html;
  })
  .catch((e) => {

    console.error("Error fetching preview summary fragment:", e);

    if (token !== previewRequestToken) {
    console.log("Preview summary fragment tokenis invalid :", token , "current token:", previewRequestToken);

      return;
    }
    content.innerHTML = '<div class="gt-preview-error">Failed to load preview summary. Please try again.</div>';
  });
}

function generateJson() {
  saveMetaRequest().then(success => {
    if (!success) return;
    fetch(BASE + '/generate-json', {
      method: 'GET',
      headers: { 'Accept': 'application/json' }
    })
    .then(r => r.text())
    .then(txt => {
      latestGeneratedJson = txt || '';
      const wrap = document.getElementById('jsonOutputWrap');
      const summary = document.getElementById('exportSummary');
      const gstin = getMetaFieldValue('metaGstin', META_GSTIN).toUpperCase() || 'GSTIN';
      const fp = getMetaFieldValue('metaFp', META_FP) || 'FP';
      const fileName = RETURN_TYPE + '_' + gstin.replace(/[^A-Z0-9]/g, '') + '_' + fp.replace(/[^0-9]/g, '') + '.json';
      const size = new Blob([latestGeneratedJson], { type: 'application/json' }).size;
      const sizeLabel = size >= 1024 ? (size / 1024).toFixed(1) + ' KB' : size + ' B';
      summary.innerHTML = [
        '<div class="gt-export-card"><div class="gt-export-label">Export file</div><div class="gt-export-value">' + fileName + '</div></div>',
        '<div class="gt-export-card"><div class="gt-export-label">Payload size</div><div class="gt-export-value">' + sizeLabel + '</div></div>',
        '<div class="gt-export-card"><div class="gt-export-label">Prepared at</div><div class="gt-export-value">' + new Date().toLocaleString('en-IN') + '</div></div>'
      ].join('');
      wrap.classList.add('open');
      showToast('GST portal export prepared successfully.', 'success');
      wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
    })
    .catch(() => showToast('Failed to prepare export file', 'error'));
  });
}

function saveToProvider() {
  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) return;
    saveToProviderRequest()
    .then(data => {
      showToast(data.message || (RETURN_LABEL + ' data saved to provider successfully.'), 'success');
    })
    .catch(err => showToast(err.message || ('Failed to save ' + RETURN_LABEL + ' to provider'), 'error'));
  });
}

function downloadRenderedJson() {
  if (!latestGeneratedJson) {
    showToast('No generated JSON available yet.', 'error');
    return;
  }

  const gstin = getMetaFieldValue('metaGstin', META_GSTIN).toUpperCase() || 'GSTIN';
  const fp = getMetaFieldValue('metaFp', META_FP) || 'FP';
  const fileName = RETURN_TYPE + '_' + gstin.replace(/[^A-Z0-9]/g, '') + '_' + fp.replace(/[^0-9]/g, '') + '.json';
  const blob = new Blob([latestGeneratedJson], { type: 'application/json' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = fileName;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

function startProceedToFileFlow() {
  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) return;
    
    Swal.fire({
      title: 'Automated ' + RETURN_LABEL + ' Upload Wizard',
      html: `
        <div style="text-align: left; font-size: 0.88rem; line-height: 1.8; padding: 0.5rem 1rem;">
          <div id="step-upload" style="color: #64748b; margin-bottom: 0.5rem;"><i class="bi bi-circle"></i> 1. Preparing and uploading invoices...</div>
          <div id="step-proceed" style="color: #64748b; margin-bottom: 0.5rem;"><i class="bi bi-circle"></i> 2. Verifying upload status & proceeding...</div>
          <div id="step-summary" style="color: #64748b;"><i class="bi bi-circle"></i> 3. Polling and verifying portal summary...</div>
        </div>
      `,
      allowOutsideClick: false,
      showConfirmButton: false,
      didOpen: () => {
        Swal.showLoading();
        
        // Step 1: Upload
        const elUpload = document.getElementById('step-upload');
        elUpload.style.color = '#2563eb';
        elUpload.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> <strong>1. Uploading invoices to GST portal...</strong>';
        
        saveToProviderRequest()
        .then(data => {
          if (data && data.is_filed) {
            Swal.close();
            showToast('GSTR-1 is already filed on the GST portal.', 'success');
            throw new Error('ALREADY_FILED');
          }
          elUpload.style.color = '#16a34a';
          elUpload.innerHTML = '<i class="bi bi-check-circle-fill"></i> 1. Invoices uploaded successfully.';
          
          const elProceed = document.getElementById('step-proceed');
          elProceed.style.color = '#2563eb';
          elProceed.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> <strong>2. Verifying upload status on GST portal...</strong>';
          
          let attempts = 0;
          const maxAttempts = 15;
          const intervalMs = 4000;
          
          function pollStatus() {
            return fetch(BASE + '/provider/check-status', {
              headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
              if (data && data.is_filed) {
                Swal.close();
                showToast('GSTR-1 is already filed on the GST portal.', 'success');
                throw new Error('ALREADY_FILED');
              }
              if (!data.success) {
                attempts++;
                if (attempts >= maxAttempts) {
                  throw new Error(data.message || 'Failed to verify upload status on portal.');
                }
                return new Promise(resolve => setTimeout(resolve, intervalMs)).then(pollStatus);
              }
              
              const status = data.data && (data.data.status || data.data.status_cd);
              const statusStr = (status || '').toUpperCase();
              
              if (statusStr === 'COMPLETED' || statusStr === 'PROCESSED' || statusStr === '1') {
                elProceed.style.color = '#16a34a';
                elProceed.innerHTML = '<i class="bi bi-check-circle-fill"></i> 2. Upload processed and verified on portal.';
                
                return proceedToProviderRequest().then(proceedRes => {
                  if (proceedRes && proceedRes.is_filed) {
                    Swal.close();
                    showToast('GSTR-1 is already filed on the GST portal.', 'success');
                    throw new Error('ALREADY_FILED');
                  }
                  return proceedRes;
                });
              } else if (statusStr === 'FAILED' || statusStr === '0') {
                throw new Error('Government portal failed to process the uploaded invoices.');
              } else {
                attempts++;
                if (attempts >= maxAttempts) {
                  throw new Error('Timeout waiting for government portal to process invoices. Please click "Proceed to File" again in 1-2 minutes.');
                }
                elProceed.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> <strong>2. Verifying upload status (Attempt ' + attempts + '/' + maxAttempts + ')...</strong>';
                return new Promise(resolve => setTimeout(resolve, intervalMs)).then(pollStatus);
              }
            });
          }
          
          return pollStatus();
        })
        .then(data => {
          if (data && data.is_filed) {
            Swal.close();
            showToast('GSTR-1 is already filed on the GST portal.', 'success');
            throw new Error('ALREADY_FILED');
          }
          // Step 3: Fetch Summary
          const elSummary = document.getElementById('step-summary');
          elSummary.style.color = '#2563eb';
          elSummary.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> <strong>3. Polling and verifying portal summary...</strong>';
          
          // Wait briefly, then fetch
          return new Promise((resolve) => setTimeout(resolve, 2000)).then(() => {
            return fetch(BASE + '/provider/fetch-summary', {
              headers: { 'Accept': 'application/json' }
            }).then(r => r.json());
          });
        })
        .then(summaryRes => {
          if (summaryRes && summaryRes.is_filed) {
            Swal.close();
            showToast('GSTR-1 is already filed on the GST portal.', 'success');
            throw new Error('ALREADY_FILED');
          }
          const elSummary = document.getElementById('step-summary');
          if (summaryRes.success) {
            elSummary.style.color = '#16a34a';
            elSummary.innerHTML = '<i class="bi bi-check-circle-fill"></i> 3. Portal summary fetched and verified.';
            
            setTimeout(() => {
              Swal.close();
              openPreviewModal();
              setPreviewWorkflowStatus(RETURN_LABEL + ' upload complete. Please review the live summary and request OTP.', 'success');
              showToast('Filing summary successfully loaded from government portal.', 'success');
            }, 1000);
          } else {
            throw new Error(summaryRes.message || 'Failed to fetch portal summary.');
          }
        })
        .catch(err => {
          if (err.message === 'ALREADY_FILED') {
            return;
          }
          console.error(err);
          const msg = err.message || '';
          if (err.code === 'RET00009' || err.code === 'RET09001' || msg.includes('pending status') || msg.includes('RET00009') || msg.includes('RET09001')) {
            Swal.fire({
              icon: 'warning',
              title: 'Government Portal is Processing',
              text: 'The government portal is still processing your uploaded invoices/summary. This is normal. Please wait 1-2 minutes and try again.',
              confirmButtonText: 'Got it',
              confirmButtonColor: '#eab308'
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Filing Step Failed',
              text: msg || 'An error occurred during GSTR-1 filing.',
              confirmButtonText: 'Close',
              confirmButtonColor: '#3b82f6'
            });
          }
        });
      }
    });
  });
}

function requestEvcOtp() {
  if (!previewDeclarationAccepted) {
    setPreviewWorkflowStatus('Accept the declaration before requesting EVC OTP.', 'error');
    return;
  }

  saveMetaRequest({ showSuccessToast: false }).then(success => {
    if (!success) return;
    fetch(BASE + '/provider/request-evc-otp', {
      method: 'POST',
      headers: { 'Accept': 'application/json' }
    })
    .then(async r => {
      const data = await r.json().catch(() => ({}));
      if (!r.ok || !data.success) {
        throw new Error(data.message || 'Failed to request EVC OTP');
      }
      setPreviewWorkflowStatus(data.message || 'EVC OTP requested successfully.', 'success');
      showToast(data.message || 'EVC OTP requested successfully.', 'success');
    })
    .catch(err => {
      setPreviewWorkflowStatus(err.message || 'Failed to request EVC OTP', 'error');
      showToast(err.message || 'Failed to request EVC OTP', 'error');
    });
  });
}

function confirmFinalFile() {
  if (!previewDeclarationAccepted) {
    setPreviewWorkflowStatus('Accept the declaration before filing the return.', 'error');
    return;
  }

  const evcOtp = getMetaFieldValue('previewEvcOtp', '');
  const signId = getMetaFieldValue('previewSignId', '');

  // if (!/^\d{6}$/.test(evcOtp)) {
  //   setPreviewWorkflowStatus('Enter a valid 6-digit EVC OTP.', 'error');
  //  return;
 // }

  setPreviewWorkflowStatus('Submitting final filing request...', '');

  console.log('Submitting final filing request with EVC OTP:', evcOtp, 'and Sign ID:', signId);

  fetch(BASE + '/provider/file-gstr1', {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      evc_otp: evcOtp,
      sign_id: signId
    })
  })
  .then(async r => {

   console.log('Submitting final filing request with EVC OTP:', evcOtp, 'and Sign ID:', signId, 'Response status:', r.status, 'Response ok:', r.ok , 'Response :', r);

    const data = await r.json().catch(() => ({}));

   console.log('data of the api call :- provider/file-gstr1 ', data);


    if (!r.ok || !data.success) {
      throw new Error(data.message || 'Failed to file GSTR-1');
    }

   console.log('Data of the API call - provider/file-gstr1: ', data);


    const arnSuffix = data.arn ? ' ARN: ' + data.arn : '';
    setPreviewWorkflowStatus((data.message || 'GSTR-1 filed successfully.') + arnSuffix, 'success');
    showToast((data.message || 'GSTR-1 filed successfully.') + arnSuffix, 'success');
  })
  .catch(err => {

  console.error('Error during final filing request:', err);

    setPreviewWorkflowStatus(err.message || 'Failed to file GSTR-1', 'error');
    showToast(err.message || 'Failed to file GSTR-1', 'error');
  });


}

function clearAll() {
  Swal.fire({
    title: 'Clear All Data?',
    text: 'This will permanently delete ALL temporary data for all tables. This action cannot be undone!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#64748b',
    confirmButtonText: 'Yes, clear it!',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      fetch(BASE + '/clear-all', { method: 'POST' })
      .then(r => r.json())
      .then(d => {
        if (d.success) {
          showToast(d.message, 'success');
          setTimeout(() => location.reload(), 800);
        } else {
          showToast(d.message, 'error');
        }
      })
      .catch(() => showToast('Failed to clear data', 'error'));
    }
  });
}
</script>

