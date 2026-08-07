<style>
  .gst-ledger-wrapper {
    display: grid;
    grid-template-columns: 1fr;
  }

  .gst-ledger-main,
  .gst-profile {
    background: #fff;
    border-radius: 22px;
    border: 1px solid rgba(37, 99, 235, .08);
    box-shadow: 0 15px 35px rgba(15, 23, 42, .08);
    overflow: hidden;
  }

  .gst-ledger-header {
    padding: 1rem 1.3rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg,
        var(--brand-teal-start),
        var(--brand-blue-start),
        var(--brand-purple-start));
    color: #fff;
  }

  .gst-ledger-header h3 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: #fff;
  }

  .gst-ledger-header strong {
    color: #fff;
  }

  .gst-ledger-table {
    width: 100%;
    table-layout: fixed;
    border-collapse: collapse;
  }

  .gst-ledger-table thead th {
    background: #f1f5f9;
    color: #334155;
    font-size: .8rem;
    font-weight: 800;
    text-transform: uppercase;
    padding: .95rem;
  }

  .gst-ledger-table tbody td {
    padding: 1rem;
    border-top: 1px solid #e2e8f0;
  }

  .gst-ledger-table tbody tr:hover {
    background: #f8fafc;
  }

  .gst-ledger-table td:first-child {
    font-weight: 700;
    color: #0f172a;
  }

  .gst-ledger-table td:not(:first-child) {
    text-align: center;
    font-weight: 700;
    color: #1e293b;
  }

  .gst-profile {
    padding: 1.2rem;
  }

  .gst-profile h5 {
    margin: 0;
    color: #0f172a;
    font-size: 1rem;
    font-weight: 800;
  }

  .gstin {
    margin-top: .6rem;
    display: inline-block;
    padding: .55rem .8rem;
    border-radius: 999px;
    background: #eef4ff;
    color: #1d4ed8;
    font-weight: 800;
    font-family: monospace;
  }

  .profile-link {
    display: inline-flex;
    margin-top: 1rem;
    color: #2563eb;
    font-weight: 700;
    text-decoration: none;
  }

  .gst-tabs {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
  }

  .gst-tabs span {
    padding: .65rem 0;
    font-weight: 700;
    color: #64748b;
  }

  .gst-tabs .active {
    color: #2563eb;
    border-bottom: 3px solid #2563eb;
  }

  .gst-profile p {
    margin-top: 1rem;
    font-size: .85rem;
    line-height: 1.7;
    color: #475569;
  }

  .gst-profile p a {
    color: #2563eb;
    font-weight: 700;
  }

  .gst-actions {
    display: flex;
    justify-content: center;
    gap: .75rem;
    padding: 1.5rem;
  }

  .btn-gst {
    border: none;
    border-radius: 12px;
    padding: .8rem 1.4rem;
    font-size: .85rem;
    font-weight: 800;
    color: #fff;
    cursor: pointer;
    transition: .2s;
  }

  .btn-gst:first-child {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
  }

  .btn-gst:last-child {
    background: linear-gradient(135deg, #0ea5a4, #0891b2);
  }

  .btn-gst:hover {
    transform: translateY(-2px);
  }

  @media(max-width:991px) {
    .gst-ledger-wrapper {
      grid-template-columns: 1fr;
    }
  }

  .gst-ledger-table {
    table-layout: fixed;
  }

  .gst-ledger-table th:first-child,
  .gst-ledger-table td:first-child {
    width: 50%;
    white-space: normal;
    word-break: break-word;
  }

  .gst-ledger-table th:nth-child(2),
  .gst-ledger-table th:nth-child(3),
  .gst-ledger-table th:nth-child(4),
  .gst-ledger-table th:nth-child(5),
  .gst-ledger-table td:nth-child(2),
  .gst-ledger-table td:nth-child(3),
  .gst-ledger-table td:nth-child(4),
  .gst-ledger-table td:nth-child(5) {
    width: 12.5%;
    text-align: center;
  }

  .gst-page-header {
    margin-bottom: 1.25rem;
    border-radius: 24px;
    padding: 1rem 1.5rem;
    background: linear-gradient(135deg,
        var(--brand-teal-start),
        var(--brand-blue-start),
        var(--brand-purple-start));
    color: #fff;
  }

  .gst-page-header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }

  .gst-page-header h2 {
    margin: 0;
    color: #fff;
    font-size: 1.35rem;
    font-weight: 800;
    white-space: nowrap;
  }

  .gst-header-stats {
    display: flex;
    align-items: center;
    gap: .75rem;
  }

  .gst-stat-card {
    min-width: auto;
    padding: .6rem .9rem;
    border-radius: 12px;
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .18);
    backdrop-filter: blur(8px);
  }

  .gst-stat-card span {
    font-size: .75rem;
    color: rgba(255, 255, 255, .8);
  }

  .gst-stat-card strong {
    color: #fff;
    font-size: .85rem;
    margin-left: .3rem;
  }

  @media(max-width:991px) {

    .gst-page-header-content {
      flex-direction: column;
      align-items: flex-start;
    }

    .gst-header-stats {
      width: 100%;
      flex-wrap: wrap;
    }

  }

  .gst-return-calendar {
    margin-bottom: 1rem;
    background: #fff;
    border-radius: 18px;
    border: 1px solid rgba(37, 99, 235, .08);
    box-shadow: 0 10px 25px rgba(15, 23, 42, .06);
    overflow: hidden;
  }

  .gst-calendar-title {
    padding: .75rem 1rem;
    font-size: 1rem;
    font-weight: 800;
    color: #0f172a;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
  }

  .gst-calendar-grid {
    display: grid;
    grid-template-columns: 140px repeat(5, minmax(120px, 1fr));
    gap: 0;
  }

  @media (max-width:768px) {

    .gst-return-calendar {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    .gst-calendar-grid {
      min-width: 760px;
    }

    .gst-calendar-label,
    .gst-return {
      min-height: 70px;
      font-size: .75rem;
    }

    .gst-return strong {
      font-size: .8rem;
    }
  }

  .gst-return-calendar::-webkit-scrollbar,
  .gst-ledger-main::-webkit-scrollbar {
    height: 6px;
  }

  .gst-return-calendar::-webkit-scrollbar-thumb,
  .gst-ledger-main::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 999px;
  }

  .gst-calendar-label {
    min-height: 65px;
    font-size: .85rem;
    background: linear-gradient(135deg,
        var(--brand-blue-start),
        var(--brand-purple-start));
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
  }

  .gst-return {
    min-height: 65px;
    padding: .4rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: #fff;
    font-size: .8rem;
    font-weight: 700;
  }

  .gst-return strong {
    font-size: .85rem;
    margin-bottom: 2px;
  }

  .gst-return.filed {
    background: linear-gradient(135deg, #10b981, #14b8a6);
  }

  .gst-return.pending {
    background: linear-gradient(135deg, #f59e0b, #f97316);
  }

  .gst-page-header {
    padding: .85rem 1.25rem;
  }

  .gst-page-header h2 {
    font-size: 1.15rem;
  }

  .gst-stat-card {
    padding: .45rem .75rem;
  }


  .show-more-row {
    cursor: pointer;
    background: #f8fafc;
    transition: all .2s ease;
  }

  .show-more-row:hover {
    background: #eef4ff;
  }

  .show-more-row td {
    text-align: center;
    padding: 18px;
    font-weight: 700;
    color: #2563eb;
  }


  .show-more-row td {
    text-align: center !important;
    font-weight: 700;
    color: #2563eb !important;
    background: #f8fafc;
    cursor: pointer;
    padding: 14px 16px;
    border-top: 1px solid #e2e8f0;
  }

  .show-more-row:hover td {
    background: #eef4ff;
    color: #1d4ed8 !important;
  }

  .extra-ledger-row {
    display: none;
  }




  @media (max-width: 768px) {

    .gst-page-header-content {
      flex-direction: column;
      align-items: flex-start;
    }

    .gst-header-stats {
      width: 100%;
      display: grid;
      grid-template-columns: 1fr;
      gap: .5rem;
    }

    .gst-stat-card {
      width: 100%;
    }

    .gst-return-calendar {
      overflow-x: auto;
    }

    .gst-calendar-grid {
      min-width: 700px;
    }

    .gst-ledger-main {
      overflow-x: auto;
    }

    .gst-ledger-table {
      min-width: 700px;
    }

    .gst-ledger-header {
      flex-direction: column;
      align-items: flex-start;
      gap: .5rem;
    }

    .gst-ledger-table th,
    .gst-ledger-table td {
      padding: .75rem .5rem;
      font-size: .8rem;
    }

    .gst-actions {
      padding: 1rem;
    }

    .btn-gst {
      width: 100%;
    }
  }

  .gst-ledger-transactions-card {
    background: #fff;
    border-radius: 22px;
    border: 1px solid rgba(37, 99, 235, .08);
    box-shadow: 0 15px 35px rgba(15, 23, 42, .08);
    overflow: hidden;
    margin-top: 2rem;
  }

  .gst-ledger-trans-header {
    padding: 1.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #f1f5f9;
    flex-wrap: wrap;
    gap: 1rem;
  }

  .gst-ledger-trans-header h3 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
  }

  .month-selector-wrap select {
    padding: 0.5rem 1rem;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    font-weight: 700;
    color: #334155;
    background-color: #f8fafc;
    outline: none;
    cursor: pointer;
    font-size: 0.85rem;
    transition: all 0.2s ease;
  }

  .month-selector-wrap select:focus {
    border-color: #2563eb;
    background-color: #fff;
  }

  .gst-tabs-container {
    display: flex;
    background: #f8fafc;
    padding: 0.5rem 1rem;
    gap: 0.5rem;
    border-bottom: 1px solid #e2e8f0;
  }

  .gst-ledger-tab-btn {
    border: none;
    background: transparent;
    padding: 0.6rem 1.2rem;
    font-size: 0.85rem;
    font-weight: 700;
    color: #64748b;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .gst-ledger-tab-btn:hover {
    color: #0f172a;
    background: #f1f5f9;
  }

  .gst-ledger-tab-btn.active {
    color: #2563eb;
    background: #eef4ff;
  }

  .gst-trans-table-wrap {
    overflow-x: auto;
  }

  .gst-trans-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
  }

  .gst-trans-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 800;
    text-transform: uppercase;
    font-size: 0.75rem;
    padding: 1rem;
    border-bottom: 2px solid #e2e8f0;
    text-align: left;
  }

  .gst-trans-table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
  }

  .gst-trans-table tr:hover {
    background: #fafafb;
  }

  .gst-trans-table td.num-col, .gst-trans-table th.num-col {
    text-align: right;
    font-family: monospace;
    font-size: 0.85rem;
    font-weight: 700;
  }

  .badge-tr-typ {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 800;
    text-align: center;
  }

  .badge-tr-typ.cr {
    background-color: #ecfdf5;
    color: #059669;
  }

  .badge-tr-typ.dr {
    background-color: #fef2f2;
    color: #dc2626;
  }

  .trans-op-row {
    background-color: #faf5ff;
    font-weight: 700;
  }
  
  .trans-op-row td {
    border-bottom: 2px solid #e2e8f0;
    color: #6b21a8;
  }

  .trans-cl-row {
    background-color: #f0fdf4;
    font-weight: 700;
  }

  .trans-cl-row td {
    border-top: 2px solid #e2e8f0;
    color: #166534;
  }

  @media(max-width: 768px) {
    .gst-ledger-trans-header {
      flex-direction: column;
      align-items: flex-start;
      padding: 1rem;
    }
    .month-selector-wrap select {
      width: 100%;
    }
    .gst-tabs-container {
      flex-direction: column;
      padding: 0.5rem;
    }
    .gst-ledger-tab-btn {
      width: 100%;
      text-align: left;
    }
  }
</style>

<?php
$partyName = $party['party_name'] ?? '';
$partyGstin = $party['party_gstin'] ?? '';
$returnPeriod = $party['return_period'] ?? '';
$formattedPeriod = $returnPeriod;
if (preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/', $returnPeriod, $matches)) {
    $formattedPeriod = $matches[1] . '/' . $matches[2];
}

// Generate last 5 return periods ending at the current return period
$periods = [];
$startMonth = date('n');
$startYear = date('Y');
if (preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/', $returnPeriod, $matches)) {
    $startMonth = (int) $matches[1];
    $startYear = (int) $matches[2];
}
for ($i = 4; $i >= 0; $i--) {
    $time = mktime(0, 0, 0, $startMonth - $i, 1, $startYear);
    $periods[] = [
        'code' => date('mY', $time),
        'label' => date('M-Y', $time),
    ];
}
?>

<div class="gst-page-header">
  <div class="gst-page-header-content">

    <h2><?= esc($partyName) ?></h2>

    <div class="gst-header-stats">

      <div class="gst-stat-card">
        <span>GSTIN:</span>
        <strong><?= esc($partyGstin) ?></strong>
      </div>

      <div class="gst-stat-card">
        <span>Period:</span>
        <strong><?= esc($formattedPeriod) ?></strong>
      </div>

      <div class="gst-stat-card">
        <span>Status:</span>
        <strong>Active</strong>
      </div>

    </div>

  </div>
</div>

<div class="gst-return-calendar">

  <div class="gst-calendar-title">
    Returns Calendar (Last 5 Return Periods)
  </div>

  <div class="gst-calendar-grid">

    <div class="gst-calendar-label">
      GSTR-1 / IFF
    </div>

    <?php foreach ($periods as $index => $p): ?>
      <?php if ($index === 4): ?>
        <div class="gst-return pending"><strong><?= esc($p['label']) ?></strong>To be Filed</div>
      <?php else: ?>
        <div class="gst-return filed"><strong><?= esc($p['label']) ?></strong>Filed</div>
      <?php endif; ?>
    <?php endforeach; ?>

    <div class="gst-calendar-label">
      GSTR-3B
    </div>

    <?php foreach ($periods as $index => $p): ?>
      <?php if ($index === 4): ?>
        <div class="gst-return pending"><strong><?= esc($p['label']) ?></strong>To be Filed</div>
      <?php else: ?>
        <div class="gst-return filed"><strong><?= esc($p['label']) ?></strong>Filed</div>
      <?php endif; ?>
    <?php endforeach; ?>

  </div>

</div>

<div class="gst-ledger-wrapper">


  <div class="gst-ledger-main">

    <div class="gst-ledger-header">
      <h3>Ledger Balance</h3>
      <div>
        <strong><?= date('d/m/Y') ?></strong>

      </div>
    </div>

    <table class="gst-ledger-table">

      <colgroup>
        <col style="width:50%">
        <col style="width:12.5%">
        <col style="width:12.5%">
        <col style="width:12.5%">
        <col style="width:12.5%">
      </colgroup>

      <thead>
        <tr>
          <th>Ledger Type</th>
          <th>IGST (₹)</th>
          <th>CGST (₹)</th>
          <th>SGST (₹)</th>
          <th>CESS (₹)</th>
        </tr>
      </thead>


      <tbody>

        <!-- Visible Rows -->

        <tr>
          <td>Electronic Cash Ledger</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
        </tr>

        <tr>
          <td><strong>Electronic Credit Ledger</strong></td>
          <td>0</td>
          <td><strong>74185</strong></td>
          <td><strong>74953</strong></td>
          <td>0</td>
        </tr>

        <!-- Show More Button -->

        <tr id="showMoreRow" class="show-more-row">
          <td colspan="5">
            <span id="ledgerToggleText">
              <i class="fas fa-chevron-down me-2"></i>
              View Other Balances
            </span>
          </td>
        </tr>

        <!-- Hidden Rows -->

        <tr class="extra-ledger-row">
          <td>Electronic Liability Register (Return related)</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
        </tr>

        <tr class="extra-ledger-row">
          <td>Electronic Credit Reversal and Re-claimed Statement</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
        </tr>

        <tr class="extra-ledger-row">
          <td>RCM Liability / ITC Statement</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
        </tr>

        <tr class="extra-ledger-row">
          <td>Negative liability statement - Regular Taxpayers</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
        </tr>

      </tbody>
    </table>

    <div class="gst-actions">
      <a href="<?= site_url('tax/gst-return/' . esc($party['id'] ?? '')) ?>" class="btn-gst" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">FILE RETURNS</a>
    </div>

</div>

<!-- Ledger Book & Transactions Card -->
<div class="gst-ledger-transactions-card">
  <div class="gst-ledger-trans-header">
    <h3><i class="bi bi-journal-text me-2"></i>Ledger Book & Transactions</h3>
    <div class="month-selector-wrap">
      <select id="ledgerMonthSelect">
        <?php foreach ($periods as $p): ?>
          <option value="<?= esc($p['code']) ?>"><?= esc($p['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="gst-tabs-container">
    <button type="button" class="gst-ledger-tab-btn active" data-tab="cash">Electronic Cash Ledger</button>
    <button type="button" class="gst-ledger-tab-btn" data-tab="itc">Electronic Credit (ITC) Ledger</button>
    <button type="button" class="gst-ledger-tab-btn" data-tab="liability">Electronic Liability Ledger</button>
  </div>

  <div class="gst-trans-table-wrap">
    <table class="gst-trans-table" id="gstTransTable">
      <thead>
        <tr id="gstTransTableHeader">
          <!-- Headers populated by JS -->
        </tr>
      </thead>
      <tbody id="gstTransTableBody">
        <!-- Body populated by JS -->
      </tbody>
    </table>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {

    const row = document.getElementById('showMoreRow');
    const extraRows = document.querySelectorAll('.extra-ledger-row');
    const text = document.getElementById('ledgerToggleText');

    let expanded = false;

    if (row) {
      row.addEventListener('click', function() {
        expanded = !expanded;
        extraRows.forEach(function(r) {
          r.style.display = expanded ? 'table-row' : 'none';
        });
        text.innerHTML = expanded ?
          '<i class="fas fa-chevron-up me-2"></i> Hide Other Balances' :
          '<i class="fas fa-chevron-down me-2"></i> View Other Balances';
      });
    }

    // Parse the original MyGSTCafe response models sent from the PHP backend
    const periods = <?= json_encode($periods) ?>;
    const apiResponses = <?= json_encode($apiResponses) ?>;
    const ledgerData = {};

    // Seed the first active month with the pre-fetched apiResponses from controller
    if (periods.length > 0) {
      const p = periods[4]; // Last period is active return period
      const month = p.code.substring(0, 2);
      const year = p.code.substring(2);

      const cash = apiResponses.cash ? JSON.parse(JSON.stringify(apiResponses.cash)) : null;
      const itc = apiResponses.itc ? JSON.parse(JSON.stringify(apiResponses.itc)) : null;
      const liability = apiResponses.liability ? JSON.parse(JSON.stringify(apiResponses.liability)) : null;

      if (cash && cash.tr) {
        cash.tr.forEach(t => {
          if (t.rpt_dt) {
            const day = t.rpt_dt.split('/')[0];
            t.rpt_dt = `${day}/${month}/${year}`;
          }
          if (t.dpt_dt) {
            const day = t.dpt_dt.split('/')[0];
            t.dpt_dt = `${day}/${month}/${year}`;
          }
        });
      }
      if (itc && itc.tr) {
        itc.tr.forEach(t => {
          if (t.dt) {
            const day = t.dt.split('/')[0];
            t.dt = `${day}/${month}/${year}`;
          }
        });
      }
      if (liability && liability.tr) {
        liability.tr.forEach(t => {
          if (t.dt) {
            const day = t.dt.split('/')[0];
            t.dt = `${day}/${month}/${year}`;
          }
        });
      }
      ledgerData[p.code] = { cash, itc, liability, loaded: true };
    }

    const monthSelect = document.getElementById('ledgerMonthSelect');
    const tabButtons = document.querySelectorAll('.gst-ledger-tab-btn');
    const tableHeader = document.getElementById('gstTransTableHeader');
    const tableBody = document.getElementById('gstTransTableBody');

    let activeTab = 'cash';
    let csrfTokenName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    function formatRupees(val) {
      return '₹' + parseFloat(val || 0).toLocaleString('en-IN');
    }

    async function loadLedgerData(periodCode) {
      if (ledgerData[periodCode] && ledgerData[periodCode].loaded) {
        renderTable();
        return;
      }

      if (tableBody) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="9" style="text-align: center; padding: 2rem; color: #64748b;">
              <i class="fas fa-spinner fa-spin me-2"></i> Loading Live Ledger Data...
            </td>
          </tr>
        `;
      }

      try {
        const formData = new FormData();
        formData.append('party_id', '<?= esc($party['id']) ?>');
        formData.append('period_code', periodCode);
        formData.append(csrfTokenName, csrfHash);

        const response = await fetch('<?= site_url('tax/gst-ledger-balance/ajax-get-data') ?>', {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: formData
        });

        const res = await response.json();
        if (res.csrfHash) {
          csrfHash = res.csrfHash;
        }

        if (res.ok && res.data) {
          const month = periodCode.substring(0, 2);
          const year = periodCode.substring(2);

          const cash = res.data.cash ? JSON.parse(JSON.stringify(res.data.cash)) : null;
          const itc = res.data.itc ? JSON.parse(JSON.stringify(res.data.itc)) : null;
          const liability = res.data.liability ? JSON.parse(JSON.stringify(res.data.liability)) : null;

          if (cash && cash.tr) {
            cash.tr.forEach(t => {
              if (t.rpt_dt) {
                const day = t.rpt_dt.split('/')[0];
                t.rpt_dt = `${day}/${month}/${year}`;
              }
              if (t.dpt_dt) {
                const day = t.dpt_dt.split('/')[0];
                t.dpt_dt = `${day}/${month}/${year}`;
              }
            });
          }
          if (itc && itc.tr) {
            itc.tr.forEach(t => {
              if (t.dt) {
                const day = t.dt.split('/')[0];
                t.dt = `${day}/${month}/${year}`;
              }
            });
          }
          if (liability && liability.tr) {
            liability.tr.forEach(t => {
              if (t.dt) {
                const day = t.dt.split('/')[0];
                t.dt = `${day}/${month}/${year}`;
              }
            });
          }

          ledgerData[periodCode] = { cash, itc, liability, loaded: true };
        }
      } catch (err) {
        console.error('Error fetching ledger details:', err);
      }

      renderTable();
    }

    function renderTable() {
      if (!monthSelect || !tableHeader || !tableBody) return;
      
      const month = monthSelect.value;
      const data = ledgerData[month];
      if (!data) return;

      const ledger = data[activeTab];
      if (!ledger) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="9" style="text-align: center; padding: 2rem; color: #64748b;">
              No transactions found for this ledger.
            </td>
          </tr>
        `;
        return;
      }

      tableHeader.innerHTML = `
        <th>Date</th>
        <th>Reference / Ref No</th>
        <th>Description</th>
        <th>Type</th>
        <th class="num-col">IGST</th>
        <th class="num-col">CGST</th>
        <th class="num-col">SGST</th>
        <th class="num-col">Cess</th>
        <th class="num-col">Total</th>
      `;

      let html = '';

      // Opening Balance Row
      if (activeTab === 'cash') {
        const op = ledger.op_bal;
        if (op && op.igstbal) {
          html += `
            <tr class="trans-op-row">
              <td>-</td>
              <td>-</td>
              <td>${op.desc}</td>
              <td>-</td>
              <td class="num-col">${formatRupees(op.igstbal.tot)}</td>
              <td class="num-col">${formatRupees(op.cgstbal.tot)}</td>
              <td class="num-col">${formatRupees(op.sgstbal.tot)}</td>
              <td class="num-col">${formatRupees(op.cessbal.tot)}</td>
              <td class="num-col">${formatRupees(op.tot_rng_bal)}</td>
            </tr>
          `;
        }
      } else {
        const op = ledger.op_bal;
        if (op) {
          html += `
            <tr class="trans-op-row">
              <td>-</td>
              <td>-</td>
              <td>${op.desc}</td>
              <td>-</td>
              <td class="num-col">${formatRupees(op.igstTaxBal)}</td>
              <td class="num-col">${formatRupees(op.cgstTaxBal)}</td>
              <td class="num-col">${formatRupees(op.sgstTaxBal)}</td>
              <td class="num-col">${formatRupees(op.cessTaxBal)}</td>
              <td class="num-col">${formatRupees(op.tot_rng_bal)}</td>
            </tr>
          `;
        }
      }

      // Transactions
      if (ledger.tr && Array.isArray(ledger.tr)) {
        ledger.tr.forEach(t => {
          const date = t.rpt_dt || t.dt || '';
          const ref = t.refNo || t.ref_no || '';
          const typeBadge = t.tr_typ.toLowerCase() === 'cr' ? 
            `<span class="badge-tr-typ cr">Cr</span>` : 
            `<span class="badge-tr-typ dr">Dr</span>`;

          let igst = 0, cgst = 0, sgst = 0, cess = 0;
          if (activeTab === 'cash') {
            igst = t.igst?.tot || 0;
            cgst = t.cgst?.tot || 0;
            sgst = t.sgst?.tot || 0;
            cess = t.cess?.tot || 0;
          } else {
            igst = t.igstTaxAmt || 0;
            cgst = t.cgstTaxAmt || 0;
            sgst = t.sgstTaxAmt || 0;
            cess = t.cessTaxAmt || 0;
          }

          html += `
            <tr>
              <td>${date}</td>
              <td><code>${ref}</code></td>
              <td>${t.desc}</td>
              <td>${typeBadge}</td>
              <td class="num-col">${formatRupees(igst)}</td>
              <td class="num-col">${formatRupees(cgst)}</td>
              <td class="num-col">${formatRupees(sgst)}</td>
              <td class="num-col">${formatRupees(cess)}</td>
              <td class="num-col">${formatRupees(t.tot_tr_amt)}</td>
            </tr>
          `;
        });
      }

      // Closing Balance Row
      if (activeTab === 'cash') {
        const cl = ledger.cl_bal;
        if (cl && cl.igstbal) {
          html += `
            <tr class="trans-cl-row">
              <td>-</td>
              <td>-</td>
              <td>${cl.desc}</td>
              <td>-</td>
              <td class="num-col">${formatRupees(cl.igstbal.tot)}</td>
              <td class="num-col">${formatRupees(cl.cgstbal.tot)}</td>
              <td class="num-col">${formatRupees(cl.sgstbal.tot)}</td>
              <td class="num-col">${formatRupees(cl.cessbal.tot)}</td>
              <td class="num-col">${formatRupees(cl.tot_rng_bal)}</td>
            </tr>
          `;
        }
      } else {
        const cl = ledger.cl_bal;
        if (cl) {
          html += `
            <tr class="trans-cl-row">
              <td>-</td>
              <td>-</td>
              <td>${cl.desc}</td>
              <td>-</td>
              <td class="num-col">${formatRupees(cl.igstTaxBal)}</td>
              <td class="num-col">${formatRupees(cl.cgstTaxBal)}</td>
              <td class="num-col">${formatRupees(cl.sgstTaxBal)}</td>
              <td class="num-col">${formatRupees(cl.cessTaxBal)}</td>
              <td class="num-col">${formatRupees(cl.tot_rng_bal)}</td>
            </tr>
          `;
        }
      }

      tableBody.innerHTML = html;
    }

    if (monthSelect) {
      if (periods.length > 0) {
        monthSelect.value = periods[4].code;
      }
      monthSelect.addEventListener('change', function() {
        loadLedgerData(this.value);
      });
    }

    tabButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        tabButtons.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        activeTab = this.getAttribute('data-tab');
        renderTable();
      });
    });

    renderTable();
  });
</script>