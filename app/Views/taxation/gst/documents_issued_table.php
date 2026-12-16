<?php
/**
 * GSTR-1 Temp – Documents Issued
 * Inline editable, AJAX save to temp file
 */
$rows = $rows ?? [];

$docTypes = [
  'Invoices for outward supply',
  'Invoices for inward supply from unregistered person',
  'Revised Invoice',
  'Debit Note',
  'Credit Note',
  'Receipt Voucher',
  'Payment Voucher',
  'Refund Voucher',
  'Delivery Challan for job work',
  'Delivery Challan for supply on approval',
  'Delivery Challan in case of liquid gas',
  'Delivery Challan in other cases',
];
?>

<style>
  .invoice-header { padding:2rem 1rem; background:linear-gradient(135deg,#be123c,#f43f5e); border-bottom:none; margin-bottom:1.5rem; border-radius:var(--radius-md); box-shadow:var(--shadow-md); }
  .invoice-header-content { max-width:1400px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; }
  .invoice-header-text h1 { font-size:clamp(1.5rem,2.5vw,2rem); font-family:var(--font-display); font-weight:800; color:#fff !important; margin:0 0 .3rem; display:flex; align-items:center; gap:.75rem; }
  .invoice-header-icon { width:40px; height:40px; border-radius:12px; background:rgba(255,255,255,.2); border:1px solid rgba(255,255,255,.28); display:inline-flex; align-items:center; justify-content:center; font-size:1.1rem; flex:0 0 auto; }
  .invoice-header-text p { color:rgba(255,255,255,.85); font-size:.95rem; margin:0; }
  input[type=number]::-webkit-outer-spin-button,
  input[type=number]::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
  input[type=number] { -moz-appearance:textfield; appearance:textfield; }

  .invoice-container { max-width:100%; padding:0 1rem 3rem; }
  .invoice-table-wrapper {
    background:linear-gradient(135deg,rgba(42,160,255,.05),rgba(17,153,142,.04));
    border:1px solid var(--border-strong); border-radius:var(--radius-lg); overflow-x:auto;
    box-shadow:var(--shadow-sm);
  }
  .invoice-table { width:100%; border-collapse:collapse; font-size:.82rem; table-layout:fixed; min-width:900px; }
  .invoice-table thead {
    background:linear-gradient(135deg,#2193b0 0%,#00b09b 50%,#8e2de2 100%);
    position:sticky; top:0; z-index:20;
  }
  .invoice-table thead th {
    padding:.75rem .5rem; color:#fff; font-weight:800; text-transform:uppercase; font-size:.72rem;
    letter-spacing:.3px; white-space:nowrap; text-align:center;
  }
  .invoice-table tbody tr { border-bottom:1px solid rgba(0,176,155,.08); background:#fff; height:44px; }
  .invoice-table tbody tr:nth-child(even) { background:rgba(0,176,155,.02); }
  .invoice-table tbody tr:hover { background:rgba(0,176,155,.06) !important; }
  .invoice-table tbody td { padding:.45rem .4rem; color:#516276; vertical-align:middle; font-size:.82rem; text-align:center; }

  /* 8 columns */
  .invoice-table th:nth-child(1),.invoice-table td:nth-child(1) { width:4%; }
  .invoice-table th:nth-child(2),.invoice-table td:nth-child(2) { width:5%; }
  .invoice-table th:nth-child(3),.invoice-table td:nth-child(3) { width:30%; }
  .invoice-table th:nth-child(4),.invoice-table td:nth-child(4) { width:13%; }
  .invoice-table th:nth-child(5),.invoice-table td:nth-child(5) { width:13%; }
  .invoice-table th:nth-child(6),.invoice-table td:nth-child(6) { width:12%; }
  .invoice-table th:nth-child(7),.invoice-table td:nth-child(7) { width:12%; }
  .invoice-table th:nth-child(8),.invoice-table td:nth-child(8) { width:11%; }

  .ie-input,.ie-select { width:100%; padding:.4rem .35rem; border:1.5px solid var(--border-strong); border-radius:var(--radius-sm); font-size:.78rem; background:#fff; color:var(--ink); outline:none; box-sizing:border-box; text-align:center; }
  .ie-input:focus,.ie-select:focus { border-color:var(--brand-blue-start); box-shadow:0 0 0 3px rgba(91,124,250,.14); background:#f8fbff; }
  .ie-input[readonly] { background:rgba(33,147,176,.04); color:#516276; cursor:default; border-color:rgba(0,0,0,.06); }
  .ie-input.ie-number { text-align:center; font-family:'Courier New',monospace; }
  .select-cell input { width:14px; height:14px; accent-color:#2193b0; cursor:pointer; }

  .invoice-action-bar { margin-top:1.2rem; padding:1rem 1.2rem; background:linear-gradient(135deg,rgba(42,160,255,.07),rgba(17,153,142,.05)); border-top:2px solid var(--border-strong); border-radius:var(--radius-md); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.6rem; }
  .action-group { display:flex; gap:.6rem; flex-wrap:wrap; align-items:center; }
  .btn-invoice-primary { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.1rem; border-radius:var(--radius-sm); border:0; font-family:var(--font-display); font-weight:700; font-size:.85rem; cursor:pointer; background:linear-gradient(135deg,var(--brand-blue-start),var(--brand-blue-end)); color:#fff; box-shadow:0 4px 14px rgba(42,160,255,.2); transition:transform .2s,filter .2s; }
  .btn-invoice-primary:hover { transform:translateY(-2px); filter:brightness(1.08); }
  .btn-invoice-outline { display:inline-flex; align-items:center; gap:.5rem; padding:.55rem 1rem; border-radius:var(--radius-sm); border:1.5px solid rgba(255,255,255,.5); background:rgba(255,255,255,.15); color:#fff; font-weight:700; font-size:.83rem; cursor:pointer; transition:all .2s; text-decoration:none; }
  .btn-invoice-outline:hover { background:rgba(255,255,255,.25); border-color:rgba(255,255,255,.7); transform:translateY(-2px); color:#fff; }
  .btn-invoice-danger { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.1rem; border-radius:var(--radius-sm); border:0; font-weight:700; font-size:.85rem; cursor:pointer; background:linear-gradient(135deg,#ef4444,#dc2626); color:#fff; transition:transform .2s,filter .2s; }
  .btn-invoice-danger:hover { transform:translateY(-2px); filter:brightness(1.08); }
  .btn-invoice-warning { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.1rem; border-radius:var(--radius-sm); border:0; font-weight:700; font-size:.85rem; cursor:pointer; background:linear-gradient(135deg,var(--brand-orange-start),var(--brand-orange-end)); color:#1f2937; transition:transform .2s,filter .2s; }
  .btn-invoice-warning:hover { transform:translateY(-2px); filter:brightness(1.08); }

  .validation-error,
  .ie-input.validation-error,
  .ie-select.validation-error,
  .ie-input.validation-error[readonly] { border-color:#b91c1c !important; background:#dc2626 !important; color:#fff !important; }
  .validation-error::placeholder,
  .ie-input.validation-error::placeholder { color:rgba(255,255,255,.88) !important; }
  .validation-ok,
  .ie-input.validation-ok,
  .ie-select.validation-ok,
  .ie-input.validation-ok[readonly] { border-color:#15803d !important; background:#16a34a !important; color:#fff !important; }

  .gt-toast { position:fixed; bottom:1.5rem; right:1.5rem; padding:.75rem 1.25rem; border-radius:var(--radius-sm); font-weight:700; font-size:.88rem; color:#fff; z-index:9999; box-shadow:0 8px 24px rgba(0,0,0,.18); transform:translateY(120%); opacity:0; transition:transform .35s,opacity .35s; }
  .gt-toast.show { transform:translateY(0); opacity:1; }
  .gt-toast.success { background:linear-gradient(135deg,#00b09b,#56ab2f); }
  .gt-toast.error   { background:linear-gradient(135deg,#ff6b6b,#ee5a6f); }
  .invoice-table tfoot tr { background:linear-gradient(135deg,rgba(33,147,176,.12),rgba(142,45,226,.08)); border-top:2px solid rgba(0,176,155,.28); }
  .invoice-table tfoot td { padding:.55rem .35rem; font-weight:800; color:#172234; font-size:.82rem; }
  .invoice-total-label { text-align:right; }
  .invoice-total-value { text-align:center; font-family:'Courier New',monospace; }
</style>

<div class="invoice-header">
  <div class="invoice-header-content">
    <div class="invoice-header-text">
      <h1><span class="invoice-header-icon"><i class="bi bi-file-earmark-check"></i></span> Documents Issued</h1>
      <p>Summary of documents issued during the tax period. Net Issued auto-calculates.</p>
    </div>
    <a href="javascript:history.back()" class="btn-invoice-outline"><i class="bi bi-arrow-left"></i> Back to Index</a>
  </div>
</div>

<div class="invoice-container">
  <div class="invoice-table-wrapper">
    <table class="invoice-table" id="tbl">
      <thead>
        <tr>
          <th><input type="checkbox" id="selectAll"></th>
          <th>S.No</th>
          <th>Type of Document</th>
          <th>Series From</th>
          <th>Series To</th>
          <th>Total Number</th>
          <th>Cancelled</th>
          <th>Net Issued</th>
        </tr>
      </thead>
      <tbody id="tblBody"></tbody>
      <tfoot>
        <tr>
          <td colspan="5" class="invoice-total-label">Total</td>
          <td class="invoice-total-value" id="totDocTotal">0</td>
          <td class="invoice-total-value" id="totDocCancelled">0</td>
          <td class="invoice-total-value" id="totDocNet">0</td>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="invoice-action-bar">
    <div class="action-group">
      <button class="btn-invoice-primary" onclick="addRow()"><i class="bi bi-plus-lg"></i> Add Row</button>

      <button class="btn-invoice-danger" onclick="deleteSelected()"><i class="bi bi-trash3"></i> Delete Selected</button>
    </div>
    <div class="action-group">
      <button class="btn-invoice-warning" onclick="validateAll()"><i class="bi bi-check2-all"></i> Validate All</button>
      <button class="btn-invoice-primary" onclick="saveAll()"><i class="bi bi-check-lg"></i> Save & Close</button>
    </div>
  </div>
</div>

<div class="gt-toast" id="gtToast"></div>

<script>
const BASE = <?= json_encode((string) ($gstBaseUrl ?? site_url('gst'))) ?>;
const DOC_TYPES = <?= json_encode($docTypes) ?>;
const INIT_ROWS = <?= json_encode($rows, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
let rowCounter = 0;

function showToast(msg, type) {
  const t = document.getElementById('gtToast');
  t.textContent = msg; t.className = 'gt-toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 3000);
}
function esc(v) { return (v||'').toString().replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

function docOptions(sel) {
  let h = '<option value="">-- Select --</option>';
  DOC_TYPES.forEach(t => h += `<option value="${esc(t)}"${sel===t?' selected':''}>${esc(t)}</option>`);
  return h;
}

function createRow(d) {
  d = d || {};
  rowCounter++;
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td class="select-cell"><input type="checkbox" class="row-chk"></td>
    <td style="text-align:center;font-weight:700">${rowCounter}</td>
    <td><select class="ie-select" data-col="doc_type">${docOptions(d.doc_type||'')}</select></td>
    <td><input class="ie-input" data-col="series_from" value="${esc(d.series_from)}" placeholder="INV-001"></td>
    <td><input class="ie-input" data-col="series_to" value="${esc(d.series_to)}" placeholder="INV-100"></td>
    <td><input class="ie-input ie-number" data-col="total_number" type="number" step="1" min="0" value="${d.total_number||''}" placeholder="100"></td>
    <td><input class="ie-input ie-number" data-col="cancelled" type="number" step="1" min="0" value="${d.cancelled||0}" placeholder="2"></td>
    <td><input class="ie-input ie-number" data-col="net_issued" readonly value="${d.net_issued||''}"></td>
  `;
  ['total_number','cancelled'].forEach(col => {
    tr.querySelector(`[data-col="${col}"]`).addEventListener('input', () => calcRow(tr));
  });
  document.getElementById('tblBody').appendChild(tr);
  if (d.total_number) calcRow(tr);
  return tr;
}

function calcRow(tr) {
  const total = parseInt(tr.querySelector('[data-col="total_number"]').value) || 0;
  const canc  = parseInt(tr.querySelector('[data-col="cancelled"]').value) || 0;
  tr.querySelector('[data-col="net_issued"]').value = Math.max(0, total - canc);
  updateTotals();
}

function updateTotals() {
  let total = 0, cancelled = 0, net = 0;
  document.querySelectorAll('#tblBody tr').forEach(tr => {
    total += parseInt(tr.querySelector('[data-col="total_number"]').value) || 0;
    cancelled += parseInt(tr.querySelector('[data-col="cancelled"]').value) || 0;
    net += parseInt(tr.querySelector('[data-col="net_issued"]').value) || 0;
  });
  document.getElementById('totDocTotal').textContent = total;
  document.getElementById('totDocCancelled').textContent = cancelled;
  document.getElementById('totDocNet').textContent = net;
}

function addRow(n) { n = n || 1; let last; for (let i = 0; i < n; i++) last = createRow(); last.querySelector('[data-col="doc_type"]').focus(); updateTotals(); }
function deleteSelected() { document.querySelectorAll('#tblBody .row-chk:checked').forEach(cb => cb.closest('tr').remove()); renumber(); updateTotals(); }
function renumber() { let i = 1; document.querySelectorAll('#tblBody tr').forEach(tr => tr.children[1].textContent = i++); rowCounter = i - 1; }

function collectRows() {
  const out = [];
  document.querySelectorAll('#tblBody tr').forEach(tr => {
    const row = {};
    tr.querySelectorAll('[data-col]').forEach(el => row[el.dataset.col] = el.value);
    out.push(row);
  });
  return out;
}

function saveAll() {
  fetch(BASE + '/save/doc_issue', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(collectRows())
  }).then(r => r.json()).then(d => {
    if (d.success) { showToast(d.message, 'success'); setTimeout(() => history.back(), 600); }
    else { showToast(d.message, 'error'); }
  }).catch(() => showToast('Save failed', 'error'));
}

function validateAll() {
  let errors = 0;
  document.querySelectorAll('#tblBody .validation-error').forEach(el => el.classList.remove('validation-error'));
  document.querySelectorAll('#tblBody .validation-ok').forEach(el => el.classList.remove('validation-ok'));
  const mark = (el, isValid) => {
    el.classList.remove('validation-error', 'validation-ok');
    el.classList.add(isValid ? 'validation-ok' : 'validation-error');
    if (!isValid) errors++;
  };
  const isWholeNumber = (value) => /^\d+$/.test(String(value || '').trim());

  document.querySelectorAll('#tblBody tr').forEach(tr => {
    const docType = tr.querySelector('[data-col="doc_type"]');
    const seriesFrom = tr.querySelector('[data-col="series_from"]');
    const seriesTo = tr.querySelector('[data-col="series_to"]');
    const totalNumber = tr.querySelector('[data-col="total_number"]');
    const cancelled = tr.querySelector('[data-col="cancelled"]');
    const netIssued = tr.querySelector('[data-col="net_issued"]');

    const totalVal = parseInt(totalNumber.value, 10);
    const cancelledVal = parseInt(cancelled.value, 10);

    mark(docType, (docType.value || '').trim() !== '');
    mark(seriesFrom, (seriesFrom.value || '').trim() !== '');
    mark(seriesTo, (seriesTo.value || '').trim() !== '');
    mark(totalNumber, isWholeNumber(totalNumber.value) && totalVal >= 0);
    mark(cancelled, isWholeNumber(cancelled.value) && cancelledVal >= 0 && cancelledVal <= totalVal);
    mark(netIssued, parseInt(netIssued.value, 10) === Math.max(0, totalVal - cancelledVal));
  });

  showToast(errors === 0 ? 'All rows validated successfully!' : errors + ' validation error(s) found. Check highlighted fields.', errors === 0 ? 'success' : 'error');
}

function hasMeaningfulRowData(row) {
  return !!(
    (row.doc_type || '').toString().trim() ||
    (row.series_from || '').toString().trim() ||
    (row.series_to || '').toString().trim() ||
    parseInt(row.total_number, 10) ||
    parseInt(row.cancelled, 10) ||
    parseInt(row.net_issued, 10)
  );
}

document.getElementById('selectAll').addEventListener('change', function() {
  document.querySelectorAll('#tblBody .row-chk').forEach(cb => cb.checked = this.checked);
});

const initialRows = INIT_ROWS.filter(hasMeaningfulRowData);
if (initialRows.length) initialRows.forEach(r => createRow(r));
else addRow(1);
updateTotals();
</script>

