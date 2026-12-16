<?php
/**
 * GSTR-1 Temp – Credit / Debit Notes
 * Inline editable, AJAX save to temp file
 */
$rows = $rows ?? [];

$states = [
  '01'=>'Jammu & Kashmir','02'=>'Himachal Pradesh','03'=>'Punjab','04'=>'Chandigarh',
  '05'=>'Uttarakhand','06'=>'Haryana','07'=>'Delhi','08'=>'Rajasthan','09'=>'Uttar Pradesh',
  '10'=>'Bihar','11'=>'Sikkim','12'=>'Arunachal Pradesh','13'=>'Nagaland','14'=>'Manipur',
  '15'=>'Mizoram','16'=>'Tripura','17'=>'Meghalaya','18'=>'Assam','19'=>'West Bengal',
  '20'=>'Jharkhand','21'=>'Odisha','22'=>'Chhattisgarh','23'=>'Madhya Pradesh',
  '24'=>'Gujarat','25'=>'Daman & Diu','26'=>'Dadra & Nagar Haveli','27'=>'Maharashtra',
  '29'=>'Karnataka','30'=>'Goa','31'=>'Lakshadweep','32'=>'Kerala',
  '33'=>'Tamil Nadu','34'=>'Puducherry','35'=>'Andaman & Nicobar','36'=>'Telangana',
  '37'=>'Andhra Pradesh','38'=>'Ladakh','97'=>'Other Territory'
];
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
  /* Date picker input styling */
  .flatpickr-input { cursor:pointer !important; }
  input.date-picker-input.flatpickr-input,
  .date-picker-input {
    background-image:none !important;
    background-color:#fff !important;
  }
  .date-picker-input::placeholder { color:#2193b0 !important; opacity:.7 !important; font-size:.74rem; }
  .date-picker-input::-webkit-input-placeholder { color:#2193b0 !important; opacity:.7 !important; }
  .date-picker-input::-ms-input-placeholder { color:#2193b0 !important; opacity:.7 !important; }

  /* Colorful Flatpickr calendar theme */
  .flatpickr-calendar {
    box-shadow:0 12px 40px rgba(33,147,176,.25) !important;
    border-radius:14px !important;
    border:2px solid rgba(33,147,176,.3) !important;
    overflow:hidden;
    font-family:inherit !important;
  }
  .flatpickr-months {
    background:linear-gradient(135deg,#2193b0 0%,#00b09b 50%,#8e2de2 100%) !important;
    border-radius:12px 12px 0 0 !important;
    padding:4px 0 !important;
  }
  .flatpickr-months .flatpickr-month { height:38px !important; }
  .flatpickr-current-month { color:#fff !important; font-weight:700 !important; font-size:1rem !important; }
  .flatpickr-current-month .flatpickr-monthDropdown-months { background:transparent !important; color:#fff !important; font-weight:700 !important; border:none !important; }
  .flatpickr-current-month .flatpickr-monthDropdown-months option { background:#fff; color:#172234; }
  .flatpickr-current-month input.cur-year { color:#fff !important; font-weight:700 !important; }
  .flatpickr-months .flatpickr-prev-month,
  .flatpickr-months .flatpickr-next-month { fill:#fff !important; color:#fff !important; }
  .flatpickr-months .flatpickr-prev-month:hover,
  .flatpickr-months .flatpickr-next-month:hover { background:rgba(255,255,255,.2) !important; border-radius:50% !important; }
  .flatpickr-months .flatpickr-prev-month svg,
  .flatpickr-months .flatpickr-next-month svg { fill:#fff !important; }
  span.flatpickr-weekday {
    color:#2193b0 !important;
    font-weight:800 !important;
    font-size:.8rem !important;
    text-transform:uppercase !important;
  }
  .flatpickr-day {
    border-radius:8px !important;
    font-weight:600 !important;
    color:#172234 !important;
    transition:all .15s ease !important;
  }
  .flatpickr-day:hover {
    background:linear-gradient(135deg,rgba(33,147,176,.15),rgba(0,176,155,.15)) !important;
    border-color:rgba(33,147,176,.3) !important;
  }
  .flatpickr-day.today {
    border:2px solid #00b09b !important;
    background:rgba(0,176,155,.08) !important;
    color:#00b09b !important;
    font-weight:800 !important;
  }
  .flatpickr-day.selected,
  .flatpickr-day.selected:hover {
    background:linear-gradient(135deg,#2193b0,#00b09b) !important;
    border-color:transparent !important;
    color:#fff !important;
    box-shadow:0 4px 12px rgba(33,147,176,.35) !important;
    font-weight:800 !important;
  }
  .flatpickr-day.flatpickr-disabled { color:#ccc !important; }
  .flatpickr-innerContainer { padding:6px 8px !important; }
  .invoice-header { padding:2rem 1rem; background:linear-gradient(135deg,#ea580c,#fb923c); border-bottom:none; margin-bottom:1.5rem; border-radius:var(--radius-md); box-shadow:var(--shadow-md); }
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
  .invoice-table { width:100%; border-collapse:collapse; font-size:.8rem; table-layout:fixed; min-width:1700px; }
  .invoice-table thead {
    background:linear-gradient(135deg,#2193b0 0%,#00b09b 50%,#8e2de2 100%);
    position:sticky; top:0; z-index:20;
  }
  .invoice-table thead th {
    padding:.7rem .4rem; color:#fff; font-weight:800; text-transform:uppercase; font-size:.7rem;
    letter-spacing:.3px; white-space:normal; text-align:center; line-height:1.15;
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

  /* 17 columns: Chk | S.No | GSTIN | Trade Name | Note No | Note Date | Note Type | Taxable | GST Rate | IGST | CGST | SGST | CESS | Invoice Value | POS | RCM | Supply Type */
  .invoice-table th:nth-child(1),.invoice-table td:nth-child(1)  { width:3%; }
  .invoice-table th:nth-child(2),.invoice-table td:nth-child(2)  { width:3.5%; }
  .invoice-table th:nth-child(3),.invoice-table td:nth-child(3)  { width:10%; }
  .invoice-table th:nth-child(4),.invoice-table td:nth-child(4)  { width:10%; }
  .invoice-table th:nth-child(5),.invoice-table td:nth-child(5)  { width:8%; }
  .invoice-table th:nth-child(6),.invoice-table td:nth-child(6)  { width:7%; }
  .invoice-table th:nth-child(7),.invoice-table td:nth-child(7)  { width:7%; }
  .invoice-table th:nth-child(8),.invoice-table td:nth-child(8)  { width:8%; }
  .invoice-table th:nth-child(9),.invoice-table td:nth-child(9)  { width:5%; }
  .invoice-table th:nth-child(10),.invoice-table td:nth-child(10){ width:7%; }
  .invoice-table th:nth-child(11),.invoice-table td:nth-child(11){ width:7%; }
  .invoice-table th:nth-child(12),.invoice-table td:nth-child(12){ width:7%; }
  .invoice-table th:nth-child(13),.invoice-table td:nth-child(13){ width:6%; }
  .invoice-table th:nth-child(14),.invoice-table td:nth-child(14){ width:8%; }
  .invoice-table th:nth-child(15),.invoice-table td:nth-child(15){ width:9%; }
  .invoice-table th:nth-child(16),.invoice-table td:nth-child(16){ width:5.5%; }
  .invoice-table th:nth-child(17),.invoice-table td:nth-child(17){ width:6.5%; }

  .ie-input,.ie-select { width:100%; padding:.35rem .3rem; border:1.5px solid var(--border-strong); border-radius:var(--radius-sm); font-size:.76rem; background:#fff; color:var(--ink); outline:none; box-sizing:border-box; text-align:center; }
  .ie-input:focus,.ie-select:focus { border-color:var(--brand-blue-start); box-shadow:0 0 0 3px rgba(91,124,250,.14); background:#f8fbff; }
  .ie-input[readonly] { background:rgba(33,147,176,.04); color:#516276; cursor:default; border-color:rgba(0,0,0,.06); }
  .ie-input.ie-number { text-align:center; font-family:'Courier New',monospace; }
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
</style>

<div class="invoice-header">
  <div class="invoice-header-content">
    <div class="invoice-header-text">
      <h1><span class="invoice-header-icon"><i class="bi bi-journal-minus"></i></span> Credit / Debit Notes</h1>
      <p>Adjustments against previously reported invoices. Enter taxable value and tax is calculated automatically.</p>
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
          <th>GST Number</th>
          <th>Trade Name</th>
          <th>Credit/Debit Note Number</th>
          <th>Credit/Debit Note Date</th>
          <th>Credit/Debit Note Type</th>
          <th>Taxable</th>
          <th>GST Rate</th>
          <th>IGST</th>
          <th>CGST</th>
          <th>SGST</th>
          <th>CESS</th>
          <th>Invoice Value</th>
          <th>Place of Supply</th>
          <th>RCM</th>
          <th>Supply Type</th>
        </tr>
      </thead>
      <tbody id="tblBody"></tbody>
      <tfoot>
        <tr>
          <td colspan="7" class="invoice-total-label">Total</td>
          <td class="invoice-total-value invoice-total-money" id="totCdnrTaxable">0.00</td>
          <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
          <td class="invoice-total-value invoice-total-money" id="totCdnrIgst">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totCdnrCgst">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totCdnrSgst">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totCdnrCess">0.00</td>
          <td class="invoice-total-value invoice-total-money" id="totCdnrNote">0.00</td>
          <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
          <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
          <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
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
const GSTIN_SEARCH_URL = '<?= site_url("tax/gst-parties/search-gstin") ?>';
const STATES = <?= json_encode($states) ?>;
const INIT_ROWS = <?= json_encode($rows, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
const PARTY_GSTIN = '<?= esc(strtoupper((string) (($meta['gstin'] ?? '') ?: ''))) ?>';
const PARTY_STATE_CODE = PARTY_GSTIN.slice(0, 2);
const gstinTradeNameCache = new Map();
let rowCounter = 0;

function showToast(msg, type) {
  const t = document.getElementById('gtToast');
  t.textContent = msg; t.className = 'gt-toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 3000);
}

function isValidGstinFormat(value) {
  return /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test((value || '').trim().toUpperCase());
}

function fetchTradeNameByGstin(gstin) {
  const normalizedGstin = (gstin || '').trim().toUpperCase();
  if (gstinTradeNameCache.has(normalizedGstin)) {
    return Promise.resolve(gstinTradeNameCache.get(normalizedGstin));
  }

  return fetch(GSTIN_SEARCH_URL + '?gstin=' + encodeURIComponent(normalizedGstin), {
    method: 'GET',
    credentials: 'same-origin',
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.json())
    .then(data => {
      gstinTradeNameCache.set(normalizedGstin, data);
      return data;
    });
}

function applyTradeNameLookup(tr, showError) {
  const gstinEl = tr.querySelector('[data-col="gstin"]');
  const tradeNameEl = tr.querySelector('[data-col="trade_name"]');
  const normalizedGstin = (gstinEl.value || '').trim().toUpperCase();

  if (!isValidGstinFormat(normalizedGstin)) {
    return;
  }

  if (tr.dataset.lookupResolvedGstin === normalizedGstin || tr.dataset.lookupPendingGstin === normalizedGstin) {
    return;
  }

  tr.dataset.lookupPendingGstin = normalizedGstin;
  const currentTradeName = (tradeNameEl.value || '').trim();
  const lastAutoFilledName = tradeNameEl.dataset.autoFilledName || '';

  fetchTradeNameByGstin(normalizedGstin)
    .then(data => {
      tr.dataset.lookupPendingGstin = '';
      if ((gstinEl.value || '').trim().toUpperCase() !== normalizedGstin) {
        return;
      }

      if (!data.ok) {
        tr.dataset.lookupResolvedGstin = '';
        if (showError) {
          showToast(data.message || 'Unable to fetch trade name for this GSTIN.', 'error');
        }
        return;
      }

      const resolvedTradeName = (data.trade_name || data.legal_name || '').trim();
      if (!resolvedTradeName) {
        tr.dataset.lookupResolvedGstin = '';
        return;
      }

      tr.dataset.lookupResolvedGstin = normalizedGstin;
      if (currentTradeName === '' || currentTradeName === lastAutoFilledName) {
        tradeNameEl.value = resolvedTradeName;
        tradeNameEl.dataset.autoFilledName = resolvedTradeName;
      }
    })
    .catch(() => {
      tr.dataset.lookupPendingGstin = '';
      tr.dataset.lookupResolvedGstin = '';
      if (showError) {
        showToast('Unable to fetch trade name for this GSTIN.', 'error');
      }
    });
}

function posOptions(sel) {
  let h = '<option value="">-- Select --</option>';
  for (const [c, n] of Object.entries(STATES)) h += `<option value="${c}"${sel===c?' selected':''}>${c} - ${n}</option>`;
  return h;
}

function rcmOptions(sel) {
  return [['N', 'No'], ['Y', 'Yes']].map(([value, label]) => `<option value="${value}"${sel===value?' selected':''}>${label}</option>`).join('');
}

function esc(v) { return (v||'').toString().replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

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

function resolveInvoiceStateCode(tr) {
  const gstin = (tr.querySelector('[data-col="gstin"]').value || '').trim().toUpperCase();
  if (gstin.length >= 2) {
    return gstin.substring(0, 2);
  }

  return (tr.querySelector('[data-col="place_of_supply"]').value || '').trim();
}

function deriveSupplyType(tr) {
  const invoiceStateCode = resolveInvoiceStateCode(tr);
  if (PARTY_STATE_CODE && invoiceStateCode) {
    return PARTY_STATE_CODE === invoiceStateCode ? 'INTRA' : 'INTER';
  }

  return (tr.querySelector('[data-col="supply_type"]').value || 'INTRA').trim() === 'INTER' ? 'INTER' : 'INTRA';
}

function fmtDate(v) {
  if (!v) return '';
  if (/^\d{4}-\d{2}-\d{2}$/.test(v)) return v.split('-').reverse().join('-');
  return v;
}

function resolveTaxableValue(d) {
  if (d.taxable_value !== undefined && d.taxable_value !== null && d.taxable_value !== '') {
    return parseMoney(d.taxable_value);
  }
  const noteValue = parseMoney(d.note_value);
  const cess = parseMoney(d.cess);
  const rate = parseFloat(d.tax_rate) || 0;
  return rate > 0 ? +((noteValue - cess) / (1 + rate / 100)).toFixed(2) : +(noteValue - cess).toFixed(2);
}

function initDatePicker(el) {
  const fp = flatpickr(el, {
    dateFormat: 'd-m-Y',
    allowInput: false,
    disableMobile: true,
    animate: true,
    clickOpens: true,
    defaultDate: el.value || null,
    onReady: function(selectedDates, dateStr, instance) {
      instance.input.setAttribute('readonly', 'readonly');
      if (!dateStr) instance.input.setAttribute('placeholder', 'dd-mm-yyyy');
    },
    onChange: function(selectedDates, dateStr, instance) {
      instance.input.setAttribute('readonly', 'readonly');
    }
  });
}

function createRow(d) {
  d = d || {};
  const taxableValue = resolveTaxableValue(d);
  rowCounter++;
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td class="select-cell"><input type="checkbox" class="row-chk"></td>
    <td style="text-align:center;font-weight:700">${rowCounter}</td>
    <td><input class="ie-input" data-col="gstin" value="${esc(d.gstin)}" maxlength="15" style="text-transform:uppercase" placeholder="27AABCU9603R1ZM"></td>
    <td><input class="ie-input" data-col="trade_name" value="${esc(d.trade_name || d.name)}" placeholder="ABC Traders"></td>
    <td><input class="ie-input" data-col="note_no" value="${esc(d.note_no)}" style="text-transform:uppercase" placeholder="CN-001"></td>
    <td><input class="ie-input date-picker-input" data-col="note_date" type="text" placeholder="dd-mm-yyyy" value="${fmtDate(d.note_date)}" style="text-align:center;cursor:pointer"></td>
    <td><select class="ie-select" data-col="note_type">
      <option value="Credit"${(d.note_type||'')=='Credit'?' selected':''}>Credit</option>
      <option value="Debit"${(d.note_type||'')=='Debit'?' selected':''}>Debit</option>
    </select></td>
    <td><input class="ie-input ie-number ie-money" data-col="taxable_value" type="text" inputmode="decimal" value="${taxableValue?fmtInd(taxableValue):''}" placeholder="5,000"></td>
    <td><select class="ie-select" data-col="tax_rate">
      ${[0,0.25,1.5,3,5,12,18,28].map(r=>`<option value="${r}"${parseFloat(d.tax_rate)==r?' selected':''}>${r}%</option>`).join('')}
    </select></td>
    <td><input class="ie-input ie-number ie-money" data-col="igst" readonly value="${d.igst?fmtInd(d.igst):''}"></td>
    <td><input class="ie-input ie-number ie-money" data-col="cgst" readonly value="${d.cgst?fmtInd(d.cgst):''}"></td>
    <td><input class="ie-input ie-number ie-money" data-col="sgst" readonly value="${d.sgst?fmtInd(d.sgst):''}"></td>
    <td><input class="ie-input ie-number ie-money" data-col="cess" type="text" inputmode="decimal" value="${fmtInd(d.cess||0)}" placeholder="0"></td>
    <td><input class="ie-input ie-number ie-money" data-col="note_value" readonly value="${d.note_value?fmtInd(d.note_value):''}"></td>
    <td><select class="ie-select" data-col="place_of_supply">${posOptions(d.place_of_supply||'')}</select></td>
    <td><select class="ie-select" data-col="rcm">${rcmOptions(d.rcm || 'N')}</select></td>
    <td><select class="ie-select" data-col="supply_type">
      <option value="INTRA"${(d.supply_type||'INTRA')=='INTRA'?' selected':''}>INTRA</option>
      <option value="INTER"${(d.supply_type||'')=='INTER'?' selected':''}>INTER</option>
    </select></td>
  `;
  initDatePicker(tr.querySelector('[data-col="note_date"]'));
  const gstinEl = tr.querySelector('[data-col="gstin"]');
  const tradeNameEl = tr.querySelector('[data-col="trade_name"]');
  gstinEl.addEventListener('input', function() {
    this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 15);
    const v = this.value.trim().toUpperCase();
    if (v.length >= 2) {
      const code = v.substring(0, 2);
      const pos = tr.querySelector('[data-col="place_of_supply"]');
      if (STATES[code]) {
        pos.value = code;
      }
      calcRow(tr);
    }
    if (isValidGstinFormat(v)) {
      applyTradeNameLookup(tr, false);
    } else {
      tr.dataset.lookupPendingGstin = '';
      tr.dataset.lookupResolvedGstin = '';
    }
  });
  gstinEl.addEventListener('blur', function() {
    applyTradeNameLookup(tr, true);
  });
  tradeNameEl.addEventListener('input', function() {
    if (this.value.trim() !== (this.dataset.autoFilledName || '')) {
      this.dataset.autoFilledName = this.dataset.autoFilledName || '';
    }
  });
  ['taxable_value','tax_rate','cess','supply_type'].forEach(col => {
    const el = tr.querySelector(`[data-col="${col}"]`);
    el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', () => calcRow(tr));
  });
  tr.querySelectorAll('.ie-money:not([readonly])').forEach(el => {
    el.addEventListener('focus', function() { this.value = this.value.replace(/,/g, ''); });
    el.addEventListener('blur', function() { const r = this.value.replace(/,/g,'').trim(); if(r !== '') this.value = fmtInd(parseFloat(r)||0); });
  });
  document.getElementById('tblBody').appendChild(tr);
  if (taxableValue || d.note_value) calcRow(tr);
  return tr;
}

function calcRow(tr) {
  const taxable = parseMoney(tr.querySelector('[data-col="taxable_value"]').value);
  const rate = parseFloat(tr.querySelector('[data-col="tax_rate"]').value) || 0;
  const cess = parseMoney(tr.querySelector('[data-col="cess"]').value);
  const sply = deriveSupplyType(tr);
  tr.querySelector('[data-col="supply_type"]').value = sply;
  const tax = +(taxable * rate / 100).toFixed(2);
  if (sply === 'INTER') {
    tr.querySelector('[data-col="igst"]').value = fmtInd(tax);
    tr.querySelector('[data-col="cgst"]').value = fmtInd(0);
    tr.querySelector('[data-col="sgst"]').value = fmtInd(0);
  } else {
    tr.querySelector('[data-col="igst"]').value = fmtInd(0);
    tr.querySelector('[data-col="cgst"]').value = fmtInd(tax / 2);
    tr.querySelector('[data-col="sgst"]').value = fmtInd(tax / 2);
  }
  tr.querySelector('[data-col="note_value"]').value = fmtInd(taxable + tax + cess);
  updateTotals();
}

function updateTotals() {
  let note = 0, taxable = 0, igst = 0, cgst = 0, sgst = 0, cess = 0;
  document.querySelectorAll('#tblBody tr').forEach(tr => {
    note += parseMoney(tr.querySelector('[data-col="note_value"]').value);
    taxable += parseMoney(tr.querySelector('[data-col="taxable_value"]').value);
    igst += parseMoney(tr.querySelector('[data-col="igst"]').value);
    cgst += parseMoney(tr.querySelector('[data-col="cgst"]').value);
    sgst += parseMoney(tr.querySelector('[data-col="sgst"]').value);
    cess += parseMoney(tr.querySelector('[data-col="cess"]').value);
  });
  document.getElementById('totCdnrNote').textContent = fmtInd(note);
  document.getElementById('totCdnrTaxable').textContent = fmtInd(taxable);
  document.getElementById('totCdnrIgst').textContent = fmtInd(igst);
  document.getElementById('totCdnrCgst').textContent = fmtInd(cgst);
  document.getElementById('totCdnrSgst').textContent = fmtInd(sgst);
  document.getElementById('totCdnrCess').textContent = fmtInd(cess);
}

function addRow(n) { n = n || 1; let last; for (let i = 0; i < n; i++) last = createRow(); last.querySelector('[data-col="gstin"]').focus(); updateTotals(); }
function deleteSelected() { document.querySelectorAll('#tblBody .row-chk:checked').forEach(cb => cb.closest('tr').remove()); renumber(); updateTotals(); }
function renumber() { let i = 1; document.querySelectorAll('#tblBody tr').forEach(tr => tr.children[1].textContent = i++); rowCounter = i - 1; }

function collectRows() {
  const out = [];
  document.querySelectorAll('#tblBody tr').forEach(tr => {
    const row = {};
    tr.querySelectorAll('[data-col]').forEach(el => row[el.dataset.col] = el.classList.contains('ie-money') ? el.value.replace(/,/g,'') : el.value);
    row.name = row.trade_name || '';
    out.push(row);
  });
  return out;
}

function saveAll() {
  fetch(BASE + '/save/cdnr', {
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
  const isValidDate = (value) => {
    const match = /^(\d{2})-(\d{2})-(\d{4})$/.exec((value || '').trim());
    if (!match) return false;
    const day = Number(match[1]);
    const month = Number(match[2]);
    const year = Number(match[3]);
    const dt = new Date(year, month - 1, day);
    return dt.getFullYear() === year && dt.getMonth() === month - 1 && dt.getDate() === day;
  };
  const isMoneyFormat = (value) => /^\d+(\.\d{1,2})?$/.test(String(value || '').replace(/,/g, '').trim());

  document.querySelectorAll('#tblBody tr').forEach(tr => {
    const gstin = tr.querySelector('[data-col="gstin"]');
    const tradeName = tr.querySelector('[data-col="trade_name"]');
    const noteNo = tr.querySelector('[data-col="note_no"]');
    const noteDate = tr.querySelector('[data-col="note_date"]');
    const noteType = tr.querySelector('[data-col="note_type"]');
    const taxable = tr.querySelector('[data-col="taxable_value"]');
    const taxRate = tr.querySelector('[data-col="tax_rate"]');
    const igst = tr.querySelector('[data-col="igst"]');
    const cgst = tr.querySelector('[data-col="cgst"]');
    const sgst = tr.querySelector('[data-col="sgst"]');
    const cess = tr.querySelector('[data-col="cess"]');
    const noteValue = tr.querySelector('[data-col="note_value"]');
    const pos = tr.querySelector('[data-col="place_of_supply"]');
    const rcm = tr.querySelector('[data-col="rcm"]');
    const supplyType = tr.querySelector('[data-col="supply_type"]');

    const gstVal = (gstin.value || '').trim().toUpperCase();
    const taxableVal = parseMoney(taxable.value);
    const cessVal = parseMoney(cess.value);
    const rateVal = parseFloat(taxRate.value) || 0;
    const supplyTypeVal = deriveSupplyType(tr);
    const expectedTax = +(taxableVal * rateVal / 100).toFixed(2);
    const expectedNoteValue = +(taxableVal + expectedTax + cessVal).toFixed(2);

    mark(gstin, /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(gstVal));
    mark(tradeName, (tradeName.value || '').trim() !== '');
    mark(noteNo, (noteNo.value || '').trim() !== '');
    mark(noteDate, isValidDate(noteDate.value));
    mark(noteType, (noteType.value || '').trim() !== '');
    mark(taxable, isMoneyFormat(taxable.value) && taxableVal > 0);
    mark(taxRate, parseFloat(taxRate.value) > 0);
    mark(cess, isMoneyFormat(cess.value) && cessVal >= 0);
    mark(pos, (pos.value || '').trim() !== '');
    mark(rcm, (rcm.value || '').trim() !== '');
    mark(supplyType, supplyTypeVal === 'INTRA' || supplyTypeVal === 'INTER');
    mark(igst, Math.abs(parseMoney(igst.value) - (supplyTypeVal === 'INTER' ? expectedTax : 0)) < 0.01);
    mark(cgst, Math.abs(parseMoney(cgst.value) - (supplyTypeVal === 'INTER' ? 0 : expectedTax / 2)) < 0.01);
    mark(sgst, Math.abs(parseMoney(sgst.value) - (supplyTypeVal === 'INTER' ? 0 : expectedTax / 2)) < 0.01);
    mark(noteValue, Math.abs(parseMoney(noteValue.value) - expectedNoteValue) < 0.01);
  });

  showToast(errors === 0 ? 'All rows validated successfully!' : errors + ' validation error(s) found. Check highlighted fields.', errors === 0 ? 'success' : 'error');
}

function hasMeaningfulRowData(row) {
  return !!(
    (row.gstin || '').toString().trim() ||
    (row.trade_name || row.name || '').toString().trim() ||
    (row.note_no || '').toString().trim() ||
    (row.note_date || '').toString().trim() ||
    parseFloat(row.note_value) ||
    parseFloat(row.taxable_value) ||
    parseFloat(row.igst) ||
    parseFloat(row.cgst) ||
    parseFloat(row.sgst) ||
    parseFloat(row.cess) ||
    (row.place_of_supply || '').toString().trim()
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

