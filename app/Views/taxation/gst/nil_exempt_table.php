<?php
/**
 * GSTR-1 Temp – Nil Rated, Exempted & Non-GST Supplies (8A-8D)
 * Fixed 4 rows, inline editable, AJAX save to temp file
 */
$rows = $rows ?? [];
$defaults = [
  ['desc' => 'Inter-state supplies to registered persons',   'nil_rated' => 0, 'exempted' => 0, 'non_gst' => 0],
  ['desc' => 'Intra-state supplies to registered persons',   'nil_rated' => 0, 'exempted' => 0, 'non_gst' => 0],
  ['desc' => 'Inter-state supplies to unregistered persons',  'nil_rated' => 0, 'exempted' => 0, 'non_gst' => 0],
  ['desc' => 'Intra-state supplies to unregistered persons',  'nil_rated' => 0, 'exempted' => 0, 'non_gst' => 0],
];
// Merge saved data over defaults
for ($i = 0; $i < 4; $i++) {
  if (isset($rows[$i])) {
    $defaults[$i]['nil_rated'] = $rows[$i]['nil_rated'] ?? 0;
    $defaults[$i]['exempted']  = $rows[$i]['exempted'] ?? 0;
    $defaults[$i]['non_gst']   = $rows[$i]['non_gst'] ?? 0;
  }
}
?>

<style>
  .section-header { padding:2rem 1rem; background:linear-gradient(135deg,#0f766e,#14b8a6); border-bottom:none; margin-bottom:1.5rem; border-radius:var(--radius-md); box-shadow:var(--shadow-md); }
  .section-header-content { max-width:1400px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; }
  .section-header-text h1 { font-size:clamp(1.5rem,2.5vw,2rem); font-family:var(--font-display); font-weight:800; color:#fff !important; margin:0 0 .3rem; display:flex; align-items:center; gap:.75rem; }
  .section-header-icon { width:40px; height:40px; border-radius:12px; background:rgba(255,255,255,.2); border:1px solid rgba(255,255,255,.28); display:inline-flex; align-items:center; justify-content:center; font-size:1.1rem; flex:0 0 auto; }
  .section-header-text p { color:rgba(255,255,255,.85); font-size:.95rem; margin:0; }
  input[type=number]::-webkit-outer-spin-button,
  input[type=number]::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
  input[type=number] { -moz-appearance:textfield; appearance:textfield; }

  .section-container { max-width:1400px; margin:0 auto; padding:0 1rem 3rem; }
  .section-table-wrapper {
    background:linear-gradient(135deg,rgba(42,160,255,.05),rgba(17,153,142,.04));
    border:1px solid var(--border-strong); border-radius:var(--radius-lg); overflow:hidden;
    box-shadow:var(--shadow-sm);
  }
  .section-table { width:100%; border-collapse:collapse; font-size:.85rem; table-layout:fixed; }
  .section-table th:nth-child(1),.section-table td:nth-child(1) { width:36%; }
  .section-table th:nth-child(2),.section-table td:nth-child(2) { width:22%; }
  .section-table th:nth-child(3),.section-table td:nth-child(3) { width:22%; }
  .section-table th:nth-child(4),.section-table td:nth-child(4) { width:20%; }

  .section-table thead {
    background:linear-gradient(135deg,#2193b0 0%,#00b09b 50%,#8e2de2 100%);
    position:relative;
  }
  .section-table thead th {
    padding:1rem 1.25rem; color:#fff; font-weight:800; text-transform:uppercase; font-size:.78rem;
    letter-spacing:.3px; text-shadow:0 1px 2px rgba(0,0,0,.1);
  }
  .section-table thead th:not(:first-child) { text-align:center; }
  .section-table thead th:first-child { text-align:center; }

  .section-table tbody tr { border-bottom:1px solid rgba(0,176,155,.08); background:#fff; height:54px; transition:background .18s; }
  .section-table tbody tr:nth-child(even) { background:rgba(0,176,155,.02); }
  .section-table tbody tr:hover { background:rgba(0,176,155,.06) !important; }
  .section-table tbody td { padding:.8rem 1.25rem; color:#516276; vertical-align:middle; text-align:center; }
  .section-table tbody td:first-child { font-weight:600; color:#172234; font-size:.88rem; }

  .section-table tbody tr.total-row {
    background:linear-gradient(135deg,rgba(33,147,176,.12),rgba(142,45,226,.08)) !important;
    border-top:2px solid rgba(0,176,155,.3);
  }
  .section-table tbody tr.total-row td { font-weight:800; color:#172234; font-size:.92rem; }

  .nil-input {
    width:100%; padding:.55rem .6rem; border:1.5px solid var(--border-strong);
    border-radius:var(--radius-sm); font-size:.88rem; font-family:'Courier New',monospace;
    text-align:center; background:#fff; color:var(--ink); outline:none; box-sizing:border-box;
    font-weight:600; transition:border-color .18s;
  }
  .nil-input:focus { border-color:var(--brand-blue-start); box-shadow:0 0 0 3px rgba(91,124,250,.14); background:#f8fbff; }
  .nil-input.ie-money {
    padding-left:1.5rem;
    text-align:left;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Ctext x='2' y='15' font-size='15' font-family='Segoe UI, Arial, sans-serif' fill='%23516276'%3E%E2%82%B9%3C/text%3E%3C/svg%3E");
    background-repeat:no-repeat;
    background-position:.5rem center;
    background-size:13px 13px;
  }
  .rupee-total { display:inline-flex; align-items:center; gap:0; }
  .rupee-total::before {
    content:'₹'; color:#172234; font-weight:800; line-height:1; margin-right:0;
  }

  .invoice-action-bar { margin-top:1.2rem; padding:1rem 1.2rem; background:linear-gradient(135deg,rgba(42,160,255,.07),rgba(17,153,142,.05)); border-top:2px solid var(--border-strong); border-radius:var(--radius-md); display:flex; justify-content:flex-end; align-items:center; gap:.6rem; }
  .btn-invoice-primary { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.1rem; border-radius:var(--radius-sm); border:0; font-family:var(--font-display); font-weight:700; font-size:.85rem; cursor:pointer; background:linear-gradient(135deg,var(--brand-blue-start),var(--brand-blue-end)); color:#fff; box-shadow:0 4px 14px rgba(42,160,255,.2); transition:transform .2s,filter .2s; }
  .btn-invoice-primary:hover { transform:translateY(-2px); filter:brightness(1.08); }
  .btn-invoice-warning { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.1rem; border-radius:var(--radius-sm); border:0; font-weight:700; font-size:.85rem; cursor:pointer; background:linear-gradient(135deg,var(--brand-orange-start),var(--brand-orange-end)); color:#1f2937; box-shadow:0 4px 14px rgba(247,151,30,.2); transition:transform .2s,filter .2s; }
  .btn-invoice-warning:hover { transform:translateY(-2px); filter:brightness(1.08); }
  .btn-invoice-outline { display:inline-flex; align-items:center; gap:.5rem; padding:.55rem 1rem; border-radius:var(--radius-sm); border:1.5px solid rgba(255,255,255,.5); background:rgba(255,255,255,.15); color:#fff; font-weight:700; font-size:.83rem; cursor:pointer; transition:all .2s; text-decoration:none; }
  .btn-invoice-outline:hover { background:rgba(255,255,255,.25); border-color:rgba(255,255,255,.7); transform:translateY(-2px); color:#fff; }

  .validation-error,
  .nil-input.validation-error { border-color:#b91c1c !important; background:#dc2626 !important; color:#fff !important; }
  .validation-error::placeholder,
  .nil-input.validation-error::placeholder { color:rgba(255,255,255,.88) !important; }
  .validation-ok,
  .nil-input.validation-ok { border-color:#15803d !important; background:#16a34a !important; color:#fff !important; }

  .gt-toast { position:fixed; bottom:1.5rem; right:1.5rem; padding:.75rem 1.25rem; border-radius:var(--radius-sm); font-weight:700; font-size:.88rem; color:#fff; z-index:9999; box-shadow:0 8px 24px rgba(0,0,0,.18); transform:translateY(120%); opacity:0; transition:transform .35s,opacity .35s; }
  .gt-toast.show { transform:translateY(0); opacity:1; }
  .gt-toast.success { background:linear-gradient(135deg,#00b09b,#56ab2f); }
  .gt-toast.error   { background:linear-gradient(135deg,#ff6b6b,#ee5a6f); }
</style>

<div class="section-header">
  <div class="section-header-content">
    <div class="section-header-text">
      <h1><span class="section-header-icon"><i class="bi bi-slash-circle"></i></span> Nil Rated, Exempted & Non-GST</h1>
      <p>Sections 8A, 8B, 8C, 8D — Declare nil-rated, exempt, and non-GST outward supplies.</p>
    </div>
    <a href="javascript:history.back()" class="btn-invoice-outline"><i class="bi bi-arrow-left"></i> Back to Index</a>
  </div>
</div>

<div class="section-container">
  <div class="section-table-wrapper">
    <table class="section-table" id="nilTable">
      <thead>
        <tr>
          <th>Description</th>
          <th>Nil Rated Supplies (₹)</th>
          <th>Exempted Supplies (₹)</th>
          <th>Non-GST Supplies (₹)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($defaults as $i => $row): ?>
        <tr>
          <td><?= esc($row['desc']) ?></td>
          <td><input class="nil-input ie-money" data-row="<?= $i ?>" data-col="nil_rated" type="text" inputmode="decimal" value="<?= $row['nil_rated'] ?>" placeholder="0.00"></td>
          <td><input class="nil-input ie-money" data-row="<?= $i ?>" data-col="exempted" type="text" inputmode="decimal" value="<?= $row['exempted'] ?>" placeholder="0.00"></td>
          <td><input class="nil-input ie-money" data-row="<?= $i ?>" data-col="non_gst" type="text" inputmode="decimal" value="<?= $row['non_gst'] ?>" placeholder="0.00"></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total-row">
          <td>Total</td>
          <td style="text-align:center"><span class="rupee-total" id="totNil">0.00</span></td>
          <td style="text-align:center"><span class="rupee-total" id="totExempt">0.00</span></td>
          <td style="text-align:center"><span class="rupee-total" id="totNonGst">0.00</span></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="invoice-action-bar">
    <button class="btn-invoice-warning" onclick="validateAll()"><i class="bi bi-check2-all"></i> Validate All</button>
    <button class="btn-invoice-primary" onclick="saveAll()"><i class="bi bi-check-lg"></i> Save & Close</button>
  </div>
</div>

<div class="gt-toast" id="gtToast"></div>

<script>
const BASE = <?= json_encode((string) ($gstBaseUrl ?? site_url('gst'))) ?>;

function showToast(msg, type) {
  const t = document.getElementById('gtToast');
  t.textContent = msg; t.className = 'gt-toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 3000);
}

function fmtInd(n) {
  n = parseFloat(n) || 0;
  const [int, dec] = n.toFixed(2).split('.');
  const sign = int.startsWith('-') ? '-' : '';
  const abs = int.replace('-', '');
  if (abs.length <= 3) return sign + abs + '.' + dec;
  const last3 = abs.slice(-3);
  const rest = abs.slice(0, -3);
  return sign + rest.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + ',' + last3 + '.' + dec;
}
function parseMoney(v) { return parseFloat(String(v).replace(/,/g, '')) || 0; }

function calcTotals() {
  let sn = 0, se = 0, sg = 0;
  document.querySelectorAll('.nil-input[data-col="nil_rated"]').forEach(el => sn += parseMoney(el.value));
  document.querySelectorAll('.nil-input[data-col="exempted"]').forEach(el => se += parseMoney(el.value));
  document.querySelectorAll('.nil-input[data-col="non_gst"]').forEach(el => sg += parseMoney(el.value));
  document.getElementById('totNil').textContent = fmtInd(sn);
  document.getElementById('totExempt').textContent = fmtInd(se);
  document.getElementById('totNonGst').textContent = fmtInd(sg);
}

document.querySelectorAll('.nil-input').forEach(el => {
  el.addEventListener('input', calcTotals);
  el.addEventListener('focus', function() { this.value = this.value.replace(/,/g, ''); });
  el.addEventListener('blur', function() { const r = this.value.replace(/,/g,'').trim(); if(r !== '') this.value = fmtInd(parseFloat(r)||0); });
});
// Format initial values
document.querySelectorAll('.nil-input').forEach(el => { const v = parseFloat(el.value); if(v) el.value = fmtInd(v); });
calcTotals();

function collectRows() {
  const rows = [];
  for (let i = 0; i < 4; i++) {
    rows.push({
      nil_rated: parseMoney(document.querySelector(`.nil-input[data-row="${i}"][data-col="nil_rated"]`).value),
      exempted:  parseMoney(document.querySelector(`.nil-input[data-row="${i}"][data-col="exempted"]`).value),
      non_gst:   parseMoney(document.querySelector(`.nil-input[data-row="${i}"][data-col="non_gst"]`).value),
    });
  }
  return rows;
}

function saveAll() {
  fetch(BASE + '/save/nil', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(collectRows())
  }).then(r => r.json()).then(d => {
    if (d.success) { showToast(d.message, 'success'); setTimeout(() => history.back(), 600); }
    else { showToast(d.message, 'error'); }
  }).catch(() => showToast('Save failed', 'error'));
}

function validateAll() {
  let errors = 0;
  document.querySelectorAll('.nil-input.validation-error').forEach(el => el.classList.remove('validation-error'));
  document.querySelectorAll('.nil-input.validation-ok').forEach(el => el.classList.remove('validation-ok'));
  const isMoneyFormat = (value) => /^\d+(\.\d{1,2})?$/.test(String(value || '').replace(/,/g, '').trim());
  document.querySelectorAll('.nil-input').forEach(el => {
    const normalized = String(el.value || '').replace(/,/g, '').trim();
    const isValid = isMoneyFormat(el.value) && parseFloat(normalized || '0') >= 0;
    el.classList.add(isValid ? 'validation-ok' : 'validation-error');
    if (!isValid) errors++;
  });
  showToast(errors === 0 ? 'All rows validated successfully!' : errors + ' validation error(s) found. Check highlighted fields.', errors === 0 ? 'success' : 'error');
}
</script>

