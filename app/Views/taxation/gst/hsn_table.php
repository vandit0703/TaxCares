<?php
/**
 * GSTR-1 Temp – HSN Summary
 * Inline editable, AJAX save to temp file
 */
$rows = $rows ?? [];

$uqcOptions = [
  'BAG'=>'BAG-Bags','BAL'=>'BAL-Bale','BDL'=>'BDL-Bundles','BOX'=>'BOX-Box','BTL'=>'BTL-Bottles',
  'BUN'=>'BUN-Bunches','CAN'=>'CAN-Cans','CBM'=>'CBM-Cubic Meters','CMS'=>'CMS-Centimeters',
  'CTN'=>'CTN-Cartons','DOZ'=>'DOZ-Dozens','DRM'=>'DRM-Drums','GMS'=>'GMS-Grammes',
  'GRS'=>'GRS-Gross','KGS'=>'KGS-Kilograms','KLR'=>'KLR-Kilolitre','KME'=>'KME-Kilometre',
  'LTR'=>'LTR-Litres','MLT'=>'MLT-Mililitre','MTR'=>'MTR-Meters','MTS'=>'MTS-Metric Ton',
  'NOS'=>'NOS-Numbers','OTH'=>'OTH-Others','PAC'=>'PAC-Packs','PCS'=>'PCS-Pieces',
  'PRS'=>'PRS-Pairs','QTL'=>'QTL-Quintal','ROL'=>'ROL-Rolls','SET'=>'SET-Sets',
  'SQF'=>'SQF-Square Feet','SQM'=>'SQM-Square Meters','SQY'=>'SQY-Square Yards',
  'TBS'=>'TBS-Tablets','THD'=>'THD-Thousands','TON'=>'TON-Tonnes','TUB'=>'TUB-Tubes',
  'UNT'=>'UNT-Units','YDS'=>'YDS-Yards'
];
?>

<style>
  .invoice-header { padding:2rem 1rem; background:linear-gradient(135deg,#0891b2,#38bdf8); border-bottom:none; margin-bottom:1.5rem; border-radius:var(--radius-md); box-shadow:var(--shadow-md); }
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
  .invoice-table { width:100%; border-collapse:collapse; font-size:.8rem; table-layout:fixed; min-width:1250px; }
  .invoice-table thead {
    background:linear-gradient(135deg,#2193b0 0%,#00b09b 50%,#8e2de2 100%);
    position:sticky; top:0; z-index:20;
  }
  .invoice-table thead th {
    padding:.7rem .4rem; color:#fff; font-weight:800; text-transform:uppercase; font-size:.7rem;
    letter-spacing:.3px; white-space:nowrap; text-align:center;
  }
  .invoice-table tbody tr { border-bottom:1px solid rgba(0,176,155,.08); background:#fff; height:42px; }
  .invoice-table tbody tr:nth-child(even) { background:rgba(0,176,155,.02); }
  .invoice-table tbody tr:hover { background:rgba(0,176,155,.06) !important; }
  .invoice-table tbody td { padding:.4rem .3rem; color:#516276; vertical-align:middle; font-size:.8rem; text-align:center; }
  .invoice-table tfoot tr { background:linear-gradient(135deg,rgba(33,147,176,.12),rgba(142,45,226,.08)); border-top:2px solid rgba(0,176,155,.28); }
  .invoice-table tfoot td { padding:.55rem .35rem; font-weight:800; color:#172234; font-size:.82rem; }
  .invoice-total-label { text-align:center; }
  .invoice-total-value { text-align:center; font-family:'Courier New',monospace; }
  .invoice-total-money { white-space:nowrap; }
  .invoice-total-money::before { content:'₹'; color:#172234; font-weight:800; }

  /* 13 columns */
  .invoice-table th:nth-child(1),.invoice-table td:nth-child(1)  { width:3%; }
  .invoice-table th:nth-child(2),.invoice-table td:nth-child(2)  { width:3.5%; }
  .invoice-table th:nth-child(3),.invoice-table td:nth-child(3)  { width:8%; }
  .invoice-table th:nth-child(4),.invoice-table td:nth-child(4)  { width:8%; }
  .invoice-table th:nth-child(5),.invoice-table td:nth-child(5)  { width:17%; }
  .invoice-table th:nth-child(6),.invoice-table td:nth-child(6)  { width:7%; }
  .invoice-table th:nth-child(7),.invoice-table td:nth-child(7)  { width:8%; }
  .invoice-table th:nth-child(8),.invoice-table td:nth-child(8)  { width:6%; }
  .invoice-table th:nth-child(9),.invoice-table td:nth-child(9)  { width:10%; }
  .invoice-table th:nth-child(10),.invoice-table td:nth-child(10){ width:8.5%; }
  .invoice-table th:nth-child(11),.invoice-table td:nth-child(11){ width:7.5%; }
  .invoice-table th:nth-child(12),.invoice-table td:nth-child(12){ width:7.5%; }
  .invoice-table th:nth-child(13),.invoice-table td:nth-child(13){ width:6%; }

  .ie-input,.ie-select { width:100%; padding:.35rem .3rem; border:1.5px solid var(--border-strong); border-radius:var(--radius-sm); font-size:.76rem; background:#fff; color:var(--ink); outline:none; box-sizing:border-box; text-align:center; }
  .ie-input:focus,.ie-select:focus { border-color:var(--brand-blue-start); box-shadow:0 0 0 3px rgba(91,124,250,.14); background:#f8fbff; }
  .ie-input[readonly] { background:rgba(33,147,176,.04); color:#516276; cursor:default; border-color:rgba(0,0,0,.06); }
  .ie-input.ie-number { text-align:center; font-family:'Courier New',monospace; }
  .ie-input.ie-hsn { font-family:'Courier New',monospace; font-weight:700; letter-spacing:.5px; }
  .ie-input.ie-money {
    padding-left:1.2rem;
    text-align:left;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Ctext x='2' y='14' font-size='14' font-family='Segoe UI, Arial, sans-serif' fill='%23516276'%3E%E2%82%B9%3C/text%3E%3C/svg%3E");
    background-repeat:no-repeat;
    background-position:.35rem center;
    background-size:12px 12px;
  }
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

  /* HSN autocomplete dropdown */
  .hsn-ac-wrap { position:relative; }
  .hsn-ac-list {
    position:absolute; top:100%; left:0; right:0; z-index:100;
    max-height:220px; overflow-y:auto;
    background:#fff; border:1.5px solid var(--brand-blue-start);
    border-radius:0 0 var(--radius-sm) var(--radius-sm);
    box-shadow:0 8px 24px rgba(0,0,0,.14);
    display:none;
  }
  .hsn-ac-list.open { display:block; }
  .hsn-ac-item {
    padding:.45rem .5rem; cursor:pointer; font-size:.76rem; color:var(--ink);
    border-bottom:1px solid rgba(0,0,0,.05);
    display:flex; gap:.5rem; align-items:baseline;
  }
  .hsn-ac-item:hover, .hsn-ac-item.active { background:rgba(33,147,176,.10); }
  .hsn-ac-code { font-family:'Courier New',monospace; font-weight:800; color:var(--brand-blue-start); min-width:65px; }
  .hsn-ac-type { font-size:.65rem; font-weight:700; padding:.1rem .35rem; border-radius:4px; white-space:nowrap; }
  .hsn-ac-type.goods    { background:rgba(22,163,74,.12); color:#15803d; }
  .hsn-ac-type.services { background:rgba(37,99,235,.12); color:#2563eb; }
  .hsn-ac-desc { flex:1; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:#516276; }
  .hsn-ac-empty { padding:.6rem .5rem; font-size:.76rem; color:#94a3b8; text-align:center; }
</style>

<div class="invoice-header">
  <div class="invoice-header-content">
    <div class="invoice-header-text">
      <h1><span class="invoice-header-icon"><i class="bi bi-list-ol"></i></span> HSN Summary</h1>
      <p>HSN-wise aggregate summary. Auto-calculates IGST/CGST/SGST from taxable value × rate.</p>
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
          <th>HSN Code</th>
          <th>Type</th>
          <th>Description</th>
          <th>UQC</th>
          <th>Quantity</th>
          <th>GST %</th>
          <th>Taxable Value</th>
          <th>IGST</th>
          <th>CGST</th>
          <th>SGST</th>
          <th>CESS</th>
        </tr>
      </thead>
      <tbody id="tblBody"></tbody>
      <tfoot>
        <tr>
          <td colspan="7" class="invoice-total-label">Total</td>
          <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
          <td class="invoice-total-value invoice-total-money" id="totHsnTaxable">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totHsnIgst">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totHsnCgst">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totHsnSgst">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totHsnCess">0.00</td>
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
const UQC = <?= json_encode($uqcOptions) ?>;
const INIT_ROWS = <?= json_encode($rows, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
const HSN_SEARCH_URL = <?= json_encode((string) site_url((strtoupper((string) ($returnType ?? 'GSTR1')) === 'GSTR1A' ? 'gst/gstr1a' : 'gst') . '/search-hsn')) ?>;
let rowCounter = 0;
let acDebounce = null;

/* ── HSN / SAC autocomplete helpers ─────────────────── */

function openAc(wrap, items, onSelect) {
  let list = wrap.querySelector('.hsn-ac-list');
  if (!list) {
    list = document.createElement('div');
    list.className = 'hsn-ac-list';
    wrap.appendChild(list);
  }
  if (!items.length) {
    list.innerHTML = '<div class="hsn-ac-empty">No matching codes found</div>';
  } else {
    list.innerHTML = items.map((it, i) => {
      const cls = it.type === 'Services' ? 'services' : 'goods';
      return `<div class="hsn-ac-item" data-idx="${i}">
        <span class="hsn-ac-code">${esc(it.code)}</span>
        <span class="hsn-ac-type ${cls}">${esc(it.type)}</span>
        <span class="hsn-ac-desc" title="${esc(it.description)}">${esc(it.description)}</span>
      </div>`;
    }).join('');
  }
  list.classList.add('open');

  // Click handler
  list.onclick = function(e) {
    const el = e.target.closest('.hsn-ac-item');
    if (!el) return;
    onSelect(items[+el.dataset.idx]);
    closeAc(wrap);
  };
}

function closeAc(wrap) {
  const list = wrap.querySelector('.hsn-ac-list');
  if (list) list.classList.remove('open');
}

function fetchHsnResults(query) {
  return fetch(HSN_SEARCH_URL + '?q=' + encodeURIComponent(query), {
    method: 'GET',
    credentials: 'same-origin',
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  }).then(r => r.json());
}

function applyHsnItemToRow(tr, item) {
  const hsnInput = tr.querySelector('[data-col="hsn_code"]');
  const descEl = tr.querySelector('[data-col="description"]');
  const typeEl = tr.querySelector('[data-col="record_type"]');
  const gstEl = tr.querySelector('[data-col="gst_percent"]');

  if (hsnInput) hsnInput.value = item.code || '';
  if (descEl) descEl.value = item.description || '';
  if (typeEl) typeEl.value = 'B2B';

  if (gstEl && item.gst_rate !== null && item.gst_rate !== undefined && item.gst_rate !== '') {
    const rate = parseFloat(item.gst_rate);
    for (const opt of gstEl.options) {
      if (parseFloat(opt.value) === rate) {
        gstEl.value = opt.value;
        break;
      }
    }
  }

  updateTotals();
}

function attachHsnAutocomplete(tr) {
  const hsnInput = tr.querySelector('[data-col="hsn_code"]');
  const td = hsnInput.parentElement;
  td.classList.add('hsn-ac-wrap');

  hsnInput.addEventListener('input', function() {
    const q = this.value.replace(/\D/g, '');
    this.value = q; // enforce digits only
    clearTimeout(acDebounce);
    if (q.length < 2) { closeAc(td); return; }
    acDebounce = setTimeout(() => {
      fetchHsnResults(q).then(data => {
        if (!data.ok || !data.results) { closeAc(td); return; }
        const exactMatch = data.results.find(item => String(item.code) === q);
        if (exactMatch) {
          applyHsnItemToRow(tr, exactMatch);
          closeAc(td);
          return;
        }
        openAc(td, data.results, function(item) {
          applyHsnItemToRow(tr, item);
        });
      }).catch(() => closeAc(td));
    }, 300);
  });

  hsnInput.addEventListener('change', function() {
    const q = this.value.replace(/\D/g, '');
    if (q.length < 2) return;
    fetchHsnResults(q).then(data => {
      if (!data.ok || !data.results) return;
      const exactMatch = data.results.find(item => String(item.code) === q);
      if (exactMatch) {
        applyHsnItemToRow(tr, exactMatch);
        closeAc(td);
      }
    }).catch(() => {});
  });

  // Close dropdown on blur (with delay so click can register)
  hsnInput.addEventListener('blur', () => setTimeout(() => closeAc(td), 200));

  // Keyboard navigation
  hsnInput.addEventListener('keydown', function(e) {
    const list = td.querySelector('.hsn-ac-list.open');
    if (!list) return;
    const items = list.querySelectorAll('.hsn-ac-item');
    if (!items.length) return;
    let active = list.querySelector('.hsn-ac-item.active');
    let idx = active ? +active.dataset.idx : -1;

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      idx = Math.min(idx + 1, items.length - 1);
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      idx = Math.max(idx - 1, 0);
    } else if (e.key === 'Enter' && active) {
      e.preventDefault();
      active.click();
      return;
    } else if (e.key === 'Escape') {
      closeAc(td);
      return;
    } else {
      return;
    }
    items.forEach(it => it.classList.remove('active'));
    if (items[idx]) { items[idx].classList.add('active'); items[idx].scrollIntoView({ block: 'nearest' }); }
  });
}

function showToast(msg, type) {
  const t = document.getElementById('gtToast');
  t.textContent = msg; t.className = 'gt-toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 3000);
}
function esc(v) { return (v||'').toString().replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

function uqcOptions(sel) {
  let h = '<option value="">-- Select --</option>';
  for (const [c, n] of Object.entries(UQC)) h += `<option value="${c}"${sel===c?' selected':''}>${n}</option>`;
  return h;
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

function createRow(d) {
  d = d || {};
  rowCounter++;
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td class="select-cell"><input type="checkbox" class="row-chk"></td>
    <td style="text-align:center;font-weight:700">${rowCounter}</td>
    <td><input class="ie-input ie-hsn" data-col="hsn_code" value="${esc(d.hsn_code)}" maxlength="8" placeholder="4-8 digits"></td>
    <td><select class="ie-select" data-col="record_type">
      <option value="B2B"${(d.record_type||'')=='B2B'?' selected':''}>B2B</option>
      <option value="B2C"${(d.record_type||'')=='B2C'?' selected':''}>B2C</option>
    </select></td>
    <td><input class="ie-input" data-col="description" value="${esc(d.description)}" placeholder="Rice" readonly></td>
    <td><select class="ie-select" data-col="uqc">${uqcOptions(d.uqc||'')}</select></td>
    <td><input class="ie-input ie-number" data-col="total_quantity" type="number" step="0.01" value="${d.total_quantity||''}" placeholder="100"></td>
    <td><select class="ie-select" data-col="gst_percent">
      ${[0,0.25,1.5,3,5,12,18,28].map(r=>`<option value="${r}"${parseFloat(d.gst_percent)==r?' selected':''}>${r}%</option>`).join('')}
    </select></td>
    <td><input class="ie-input ie-number ie-money" data-col="taxable_value" type="text" inputmode="decimal" value="${d.taxable_value?fmtInd(d.taxable_value):''}" placeholder="25,000"></td>
    <td><input class="ie-input ie-number ie-money" data-col="igst" type="text" inputmode="decimal" value="${d.igst?fmtInd(d.igst):''}" placeholder="0"></td>
    <td><input class="ie-input ie-number ie-money" data-col="cgst" type="text" inputmode="decimal" value="${d.cgst?fmtInd(d.cgst):''}" placeholder="0"></td>
    <td><input class="ie-input ie-number ie-money" data-col="sgst" type="text" inputmode="decimal" value="${d.sgst?fmtInd(d.sgst):''}" placeholder="0"></td>
    <td><input class="ie-input ie-number ie-money" data-col="cess" type="text" inputmode="decimal" value="${fmtInd(d.cess||0)}" placeholder="0"></td>
  `;
  tr.querySelector('[data-col="taxable_value"]').addEventListener('input', () => updateTotals());
  tr.querySelector('[data-col="gst_percent"]').addEventListener('change', () => updateTotals());
  tr.querySelector('[data-col="igst"]').addEventListener('input', () => updateTotals());
  tr.querySelector('[data-col="cgst"]').addEventListener('input', () => updateTotals());
  tr.querySelector('[data-col="sgst"]').addEventListener('input', () => updateTotals());
  tr.querySelector('[data-col="cess"]').addEventListener('input', () => updateTotals());
  tr.querySelectorAll('.ie-money').forEach(el => {
    el.addEventListener('focus', function() { this.value = this.value.replace(/,/g, ''); });
    el.addEventListener('blur', function() {
      const r = this.value.replace(/,/g,'').trim();
      if (r !== '') this.value = fmtInd(parseFloat(r)||0);
      updateTotals();
    });
  });
  document.getElementById('tblBody').appendChild(tr);
  attachHsnAutocomplete(tr);
  updateTotals();
  return tr;
}

function updateTotals() {
  let taxable = 0, igst = 0, cgst = 0, sgst = 0, cess = 0;
  document.querySelectorAll('#tblBody tr').forEach(tr => {
    taxable += parseMoney(tr.querySelector('[data-col="taxable_value"]').value);
    igst += parseMoney(tr.querySelector('[data-col="igst"]').value);
    cgst += parseMoney(tr.querySelector('[data-col="cgst"]').value);
    sgst += parseMoney(tr.querySelector('[data-col="sgst"]').value);
    cess += parseMoney(tr.querySelector('[data-col="cess"]').value);
  });
  document.getElementById('totHsnTaxable').textContent = fmtInd(taxable);
  document.getElementById('totHsnIgst').textContent = fmtInd(igst);
  document.getElementById('totHsnCgst').textContent = fmtInd(cgst);
  document.getElementById('totHsnSgst').textContent = fmtInd(sgst);
  document.getElementById('totHsnCess').textContent = fmtInd(cess);
}

function addRow(n) { n = n || 1; let last; for (let i = 0; i < n; i++) last = createRow(); last.querySelector('[data-col="hsn_code"]').focus(); updateTotals(); }
function deleteSelected() { document.querySelectorAll('#tblBody .row-chk:checked').forEach(cb => cb.closest('tr').remove()); renumber(); updateTotals(); }
function renumber() { let i = 1; document.querySelectorAll('#tblBody tr').forEach(tr => tr.children[1].textContent = i++); rowCounter = i - 1; }

function collectRows() {
  const out = [];
  document.querySelectorAll('#tblBody tr').forEach(tr => {
    const row = {};
    tr.querySelectorAll('[data-col]').forEach(el => {
      let val = el.value;
      if (el.classList.contains('ie-money')) {
        val = val.replace(/,/g, '').trim();
        if (val === '') val = '0';
      }
      row[el.dataset.col] = val;
    });
    out.push(row);
  });
  return out;
}

function saveAll() {
  fetch(BASE + '/save/hsn', {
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
  const isMoneyFormat = (value) => /^\d+(\.\d{1,2})?$/.test(String(value || '').replace(/,/g, '').trim());
  const isOptionalMoneyFormat = (value) => {
    const cleaned = String(value || '').replace(/,/g, '').trim();
    return cleaned === '' || /^\d+(\.\d{1,2})?$/.test(cleaned);
  };
  const isQuantityFormat = (value) => /^\d+(\.\d+)?$/.test(String(value || '').trim());

  document.querySelectorAll('#tblBody tr').forEach(tr => {
    const hsnCode = tr.querySelector('[data-col="hsn_code"]');
    const recordType = tr.querySelector('[data-col="record_type"]');
    const description = tr.querySelector('[data-col="description"]');
    const uqc = tr.querySelector('[data-col="uqc"]');
    const quantity = tr.querySelector('[data-col="total_quantity"]');
    const gstPercent = tr.querySelector('[data-col="gst_percent"]');
    const taxable = tr.querySelector('[data-col="taxable_value"]');
    const igst = tr.querySelector('[data-col="igst"]');
    const cgst = tr.querySelector('[data-col="cgst"]');
    const sgst = tr.querySelector('[data-col="sgst"]');
    const cess = tr.querySelector('[data-col="cess"]');

    const taxableVal = parseMoney(taxable.value);
    const igstVal = parseMoney(igst.value);
    const cgstVal = parseMoney(cgst.value);
    const sgstVal = parseMoney(sgst.value);
    const cessVal = parseMoney(cess.value);

    mark(hsnCode, /^\d{4,8}$/.test((hsnCode.value || '').trim()));
    mark(recordType, (recordType.value || '').trim() !== '');
    mark(description, (description.value || '').trim() !== '');
    mark(uqc, (uqc.value || '').trim() !== '');
    mark(quantity, isQuantityFormat(quantity.value) && parseFloat(quantity.value) > 0);
    mark(gstPercent, !Number.isNaN(parseFloat(gstPercent.value)));
    mark(taxable, isMoneyFormat(taxable.value) && taxableVal > 0);
    mark(igst, isOptionalMoneyFormat(igst.value) && igstVal >= 0);
    mark(cgst, isOptionalMoneyFormat(cgst.value) && cgstVal >= 0);
    mark(sgst, isOptionalMoneyFormat(sgst.value) && sgstVal >= 0);
    mark(cess, isOptionalMoneyFormat(cess.value) && cessVal >= 0);
  });

  showToast(errors === 0 ? 'All rows validated successfully!' : errors + ' validation error(s) found. Check highlighted fields.', errors === 0 ? 'success' : 'error');
}

function hasMeaningfulRowData(row) {
  return !!(
    (row.hsn_code || '').toString().trim() ||
    (row.record_type || '').toString().trim() ||
    (row.description || '').toString().trim() ||
    (row.uqc || '').toString().trim() ||
    parseFloat(row.total_quantity) ||
    parseFloat(row.taxable_value) ||
    parseFloat(row.igst) ||
    parseFloat(row.cgst) ||
    parseFloat(row.sgst) ||
    parseFloat(row.cess)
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

