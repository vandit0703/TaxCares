    <style>
      .gst-ledger-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .gst-quick-access {
        align-self: start;
        padding: 1rem;
        background: #fff;
        border: 1px solid rgba(37, 99, 235, .08);
        border-radius: 18px;
      }

      .gst-quick-access h4 {
        margin: 0 0 .65rem;
        color: #64748b;
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: .06em;
      }

      .gst-quick-link {
        display: grid;
        grid-template-columns: 34px minmax(0, 1fr) 16px;
        align-items: center;
        gap: .65rem;
        min-height: 68px;
        padding: .65rem .25rem;
        color: #0f172a;
        text-decoration: none;
        transition: background-color .18s ease;
      }

      .gst-quick-link + .gst-quick-link {
        border-top: 1px solid #e2e8f0;
      }

      .gst-quick-link:hover,
      .gst-quick-link:focus-visible {
        color: #1d4ed8;
        background: #f8fafc;
      }

      .gst-quick-icon {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eef4ff;
        color: #2563eb;
        font-size: 1rem;
      }

      .gst-quick-link:nth-of-type(2) .gst-quick-icon {
        background: #e8f8f6;
        color: #0f766e;
      }

      .gst-quick-copy {
        min-width: 0;
      }

      .gst-quick-copy strong,
      .gst-quick-copy span {
        display: block;
      }

      .gst-quick-copy strong {
        font-size: .88rem;
        font-weight: 800;
      }

      .gst-quick-copy span {
        margin-top: .15rem;
        color: #64748b;
        font-size: .73rem;
        line-height: 1.35;
      }

      .gst-quick-arrow {
        color: #94a3b8;
        font-size: .8rem;
      }

      @media(min-width:992px) {
        .gst-ledger-wrapper {
          grid-template-columns: minmax(0, 1fr) 280px;
          align-items: start;
        }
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
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
      }

      .gst-calendar-refresh {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .35rem .6rem;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        font-size: .75rem;
        font-weight: 700;
        cursor: pointer;
      }

      .gst-calendar-refresh:disabled {
        cursor: wait;
        opacity: .65;
      }

      .gst-calendar-grid {
        display: grid;
        grid-template-columns: 132px repeat(5, minmax(110px, 1fr));
        gap: .5rem;
        padding: .75rem;
      }

      @media (max-width:768px) {

        .gst-return-calendar {
          overflow-x: auto;
          -webkit-overflow-scrolling: touch;
        }

        .gst-calendar-grid {
          min-width: 720px;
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
        min-height: 52px;
        padding: .5rem .65rem;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
        display: flex;
        align-items: center;
        font-size: .76rem;
        font-weight: 750;
      }

      .gst-return {
        min-height: 52px;
        padding: .35rem .5rem;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        gap: .35rem;
        background: #fff;
        color: #334155;
      }

      .gst-return strong {
        min-width: 0;
        color: #334155;
        font-size: .76rem;
        font-weight: 700;
        white-space: nowrap;
      }

      .gst-return-status {
        min-height: 22px;
        padding: .2rem .48rem;
        border-radius: 999px;
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        background: #e2e8f0;
        color: #475569;
        font-size: .68rem;
        font-weight: 750;
        line-height: 1;
        white-space: nowrap;
      }

      .gst-return.filed .gst-return-status,
      .gst-legend-dot.filed {
        background: #dcfce7;
        color: #166534;
      }

      .gst-return.not-filed .gst-return-status,
      .gst-legend-dot.not-filed {
        background: #ffedd5;
        color: #9a3412;
      }

      .gst-return.pending .gst-return-status,
      .gst-legend-dot.pending {
        background: #fef3c7;
        color: #92400e;
      }

      .gst-return.processing .gst-return-status,
      .gst-legend-dot.processing {
        background: #e0f2fe;
        color: #075985;
      }

      .gst-return.processing .gst-return-status::before {
        content: '';
        width: .55rem;
        height: .55rem;
        margin-right: .28rem;
        border: 2px solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        display: inline-block;
        animation: gst-status-spin .8s linear infinite;
      }

      @keyframes gst-status-spin {
        to { transform: rotate(360deg); }
      }

      .gst-return.status-error .gst-return-status,
      .gst-legend-dot.api-error {
        background: #fee2e2;
        color: #b91c1c;
      }

      .gst-return.no-data .gst-return-status,
      .gst-legend-dot.no-reference {
        background: #e2e8f0;
        color: #475569;
      }

      .gst-return.loading .gst-return-status {
        background: #e2e8f0;
        color: #64748b;
      }

      .gst-calendar-legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .45rem .9rem;
        padding: 0 .85rem .75rem;
        color: #64748b;
        font-size: .68rem;
      }

      .gst-legend-item {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        white-space: nowrap;
      }

      .gst-legend-dot {
        width: .65rem;
        height: .65rem;
        border-radius: 50%;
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
    $periods = is_array($periods ?? null) ? $periods : [];
    $periodsByType = is_array($periodsByType ?? null)
      ? $periodsByType
      : ['GSTR1' => $periods, 'GSTR1A' => $periods, 'GSTR3B' => $periods];
    $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE;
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
        <span>Returns Calendar (Last 5 Return Periods)</span>
        <button type="button" class="gst-calendar-refresh" id="gstReturnStatusRefresh" aria-label="Refresh return statuses">
          <i class="fas fa-sync-alt" aria-hidden="true"></i>
          <span>Refresh</span>
        </button>
      </div>

      <div class="gst-calendar-grid">

        <div class="gst-calendar-label">
          GSTR-1
        </div>

        <?php foreach ($periodsByType['GSTR1'] as $p): ?>
          <div class="gst-return loading" data-return-type="GSTR1" data-return-period="<?= esc($p['code']) ?>" aria-live="polite">
            <strong><?= esc($p['label']) ?></strong>
            <span class="gst-return-status">Loading...</span>
          </div>
        <?php endforeach; ?>

        <div class="gst-calendar-label">
          GSTR-3B
        </div>

        <?php foreach ($periodsByType['GSTR3B'] as $p): ?>
          <div class="gst-return loading" data-return-type="GSTR3B" data-return-period="<?= esc($p['code']) ?>" aria-live="polite">
            <strong><?= esc($p['label']) ?></strong>
            <span class="gst-return-status">Loading...</span>
          </div>
        <?php endforeach; ?>

      </div>

      <!-- <div class="gst-calendar-legend" aria-label="Return status legend">
        <span class="gst-legend-item"><i class="gst-legend-dot filed" aria-hidden="true"></i>Filed</span>
        <span class="gst-legend-item"><i class="gst-legend-dot not-filed" aria-hidden="true"></i>Not Filed</span>
        <span class="gst-legend-item"><i class="gst-legend-dot pending" aria-hidden="true"></i>Pending</span>
        <span class="gst-legend-item"><i class="gst-legend-dot processing" aria-hidden="true"></i>Processing</span>
        <span class="gst-legend-item"><i class="gst-legend-dot no-reference" aria-hidden="true"></i>No Reference</span>
        <span class="gst-legend-item"><i class="gst-legend-dot api-error" aria-hidden="true"></i>API Error</span>
      </div> -->

    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const calendar = document.querySelector('.gst-return-calendar');
        const refreshButton = document.getElementById('gstReturnStatusRefresh');
        if (!calendar || !refreshButton) return;

        const cells = Array.from(calendar.querySelectorAll('.gst-return[data-return-period][data-return-type]'));
        const periods = <?= json_encode(array_map(static fn(array $entries): array => array_column($entries, 'code'), $periodsByType), $jsonFlags) ?>;
        const endpoint = <?= json_encode(site_url('tax/gst-return-status/' . (int) ($party['id'] ?? 0)), $jsonFlags) ?>;
        const csrfName = <?= json_encode(csrf_token(), $jsonFlags) ?>;
        let csrfHash = <?= json_encode(csrf_hash(), $jsonFlags) ?>;

        function setCell(cell, result) {
          const value = cell.querySelector('.gst-return-status');
          cell.classList.remove('loading', 'filed', 'not-filed', 'pending', 'processing', 'rejected', 'failed', 'status-error', 'no-data');
          cell.title = '';

          if (result && ['Filed', 'Not Filed', 'Pending', 'Processing'].includes(result.calendar_status)) {
            value.textContent = result.calendar_status;
            cell.classList.add(result.calendar_status.toLowerCase().replace(' ', '-'));
            if (result.refresh_error) cell.title = result.refresh_error;
            return;
          }

          if (result && result.verification === 'no_reference') {
            value.textContent = 'No Reference';
            cell.classList.add('no-data');
          } else if (result && ['Rejected', 'Failed'].includes(result.calendar_status)) {
            value.textContent = 'API Error';
            cell.classList.add('status-error');
            cell.title = 'Provider status: ' + result.calendar_status;
          } else {
            value.textContent = 'API Error';
            cell.classList.add('status-error');
          }
          if (result && result.error) cell.title = result.error;
        }

        async function loadStatuses(forceRefresh = false) {
          refreshButton.disabled = true;
          refreshButton.querySelector('span').textContent = 'Loading...';
          cells.forEach(function (cell) {
            cell.classList.remove('filed', 'not-filed', 'pending', 'processing', 'rejected', 'failed', 'status-error', 'no-data');
            cell.classList.add('loading');
            cell.title = '';
            cell.querySelector('.gst-return-status').textContent = 'Loading...';
          });

          try {
            const formData = new FormData();
            formData.append('periods', JSON.stringify(periods));
            formData.append('refresh', forceRefresh ? '1' : '0');
            formData.append(csrfName, csrfHash);
            const response = await fetch(endpoint, {
              method: 'POST',
              headers: { 'X-Requested-With': 'XMLHttpRequest' },
              body: formData
            });
            const result = await response.json();
            if (result.csrfHash) csrfHash = result.csrfHash;
            if (!response.ok || !result.ok || !result.statuses) {
              throw new Error(result.error || 'Unable to retrieve return statuses.');
            }

            cells.forEach(function (cell) {
              const period = cell.dataset.returnPeriod;
              const returnType = cell.dataset.returnType;
              setCell(cell, result.statuses[period] && result.statuses[period][returnType]);
            });
          } catch (error) {
            cells.forEach(function (cell) {
              setCell(cell, { ok: false, verification: 'api_error', error: error.message });
            });
          } finally {
            refreshButton.disabled = false;
            refreshButton.querySelector('span').textContent = 'Refresh';
          }
        }

        refreshButton.addEventListener('click', function () { loadStatuses(true); });
        loadStatuses();
      });
    </script>

    <div class="gst-ledger-wrapper">


      <div class="gst-ledger-main">

        <div class="gst-ledger-header">
          <h3>Ledger Balance</h3>
          <div>
            <strong> <button
          type="button"
          id="fetchLatestBalanceBtn"
          class="btn-gst"
          style="border:none; cursor:pointer;"
      >
          <i class="fas fa-sync-alt me-2"></i>
          FETCH LATEST BALANCE
      </button></strong>
          <div id="ledgerDateRange" style="font-size:.75rem; margin-top:.4rem; opacity:.9;"></div>
          <div id="ledgerLoadingState" style="display:none; font-size:.75rem; margin-top:.35rem;"><i class="fas fa-spinner fa-spin me-1"></i> Fetching both ledger balances...</div>
          <div id="ledgerErrorMessage" role="alert" style="display:none; color:#b42318; font-size:.78rem; margin-top:.35rem;"></div>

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

            <!-- Ledger Balance Rows -->

            <tr>
                <td>Electronic Cash Ledger</td>
              <td id="cashIGST">Not fetched</td>
              <td id="cashCGST">Not fetched</td>
              <td id="cashSGST">Not fetched</td>
              <td id="cashCESS">Not fetched</td>
            </tr>
           

            <tr>
                <td><strong>Electronic Credit Ledger</strong></td>
              <td id="itcIGST"><strong>Not fetched</strong></td>
              <td id="itcCGST"><strong>Not fetched</strong></td>
              <td id="itcSGST"><strong>Not fetched</strong></td>
              <td id="itcCESS"><strong>Not fetched</strong></td>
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

      <aside class="gst-quick-access" aria-label="Quick access">
        <h4>QUICK ACCESS</h4>
        <a class="gst-quick-link" href="<?= site_url('tax/gst-notices/' . (int) ($party['id'] ?? 0)) ?>">
          <span class="gst-quick-icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
          <span class="gst-quick-copy">
            <strong>Notices</strong>
            <span>View GST notices and orders</span>
          </span>
          <i class="bi bi-arrow-right gst-quick-arrow" aria-hidden="true"></i>
        </a>
        <a class="gst-quick-link" href="<?= site_url('tax/gst-reports') ?>">
          <span class="gst-quick-icon" aria-hidden="true"><i class="bi bi-file-earmark-bar-graph"></i></span>
          <span class="gst-quick-copy">
            <strong>Reports</strong>
            <span>View and download GST reports</span>
          </span>
          <i class="bi bi-arrow-right gst-quick-arrow" aria-hidden="true"></i>
        </a>
      </aside>

    

    <script>
  document.addEventListener('DOMContentLoaded', function () {

      // ==========================================
      // VIEW OTHER BALANCES
      // KEEP THIS FOR FUTURE USE
      // ==========================================

      const row = document.getElementById('showMoreRow');
      const extraRows = document.querySelectorAll('.extra-ledger-row');
      const text = document.getElementById('ledgerToggleText');

      let expanded = false;

      if (row) {
          row.addEventListener('click', function () {

              expanded = !expanded;

              extraRows.forEach(function (r) {
                  r.style.display = expanded ? 'table-row' : 'none';
              });

              if (text) {
                  text.innerHTML = expanded
                      ? '<i class="fas fa-chevron-up me-2"></i> Hide Other Balances'
                      : '<i class="fas fa-chevron-down me-2"></i> View Other Balances';
              }
          });
      }


      // ==========================================
      // PERIOD DATA
      // ==========================================

      const periods = <?= json_encode($periods ?? [], $jsonFlags) ?>;
      const cachedLedger =
        <?= json_encode($cachedLedger ?? [], $jsonFlags) ?>;
      const ledgerData = {};
      // ==========================================
      // LOAD LAST SAVED LEDGER DATA
      // DO NOT CALL API ON PAGE LOAD
      // ==========================================

      if (
          cachedLedger &&
          cachedLedger.period_code &&
          cachedLedger.balances &&
          (cachedLedger.api_status?.cash === true || cachedLedger.api_status?.itc === true)
      ) {

          const periodCode =
              cachedLedger.period_code;

          ledgerData[periodCode] = {
              balances: cachedLedger.balances,
              responses: cachedLedger.data || {},
              apiStatus: cachedLedger.api_status || {},
              dateRange: cachedLedger.date_range || null,
              fetchedAt: cachedLedger.fetched_at || {},
              loaded: true
          };

          renderTable(periodCode);
      }
      const csrfTokenName = <?= json_encode(csrf_token(), $jsonFlags) ?>;

      let csrfHash = <?= json_encode(csrf_hash(), $jsonFlags) ?>;


      // ==========================================
      // FORMAT RUPEES
      // ==========================================

      function formatRupees(value) {

          if (
              value === null ||
              value === undefined ||
              (typeof value === 'string' && value.trim() === '')
          ) {
              return '—';
          }

          const number = Number(value);
          if (!Number.isFinite(number)) {
              return '—';
          }
          return '₹' + number.toLocaleString('en-IN');
      }

          function renderDateRange(dateRange, fetchedAt) {
            const element = document.getElementById('ledgerDateRange');
            const cashRange = dateRange && dateRange.cash;
            if (!element) {
              return;
            }
            const rangeText = cashRange && cashRange.from && cashRange.to
              ? 'Cash ledger range: ' + cashRange.from + ' to ' + cashRange.to
              : '';
            const fetchedValues = Object.values(fetchedAt || {}).filter(Boolean);
            const fetchedText = fetchedValues.length > 0
              ? 'Last fetched: ' + fetchedValues.sort().slice(-1)[0]
              : '';
            element.textContent = [rangeText, fetchedText].filter(Boolean).join(' | ');
          }


      // ==========================================
      // LOAD LIVE GST LEDGER DATA
      // ==========================================

      async function loadLedgerData(periodCode) {

          if (!periodCode) {
              return;
          }


          const loadingState = document.getElementById('ledgerLoadingState');
          const errorState = document.getElementById('ledgerErrorMessage');
          if (loadingState) loadingState.style.display = 'block';
          if (errorState) {
              errorState.style.display = 'none';
              errorState.textContent = '';
          }
          ['cashIGST','cashCGST','cashSGST','cashCESS','itcIGST','itcCGST','itcSGST','itcCESS'].forEach(function (id) {
              const element = document.getElementById(id);
              if (element) element.textContent = 'Loading...';
          });

          try {

              const formData = new FormData();

              formData.append(
                  'party_id',
                  <?= json_encode((int) ($party['id'] ?? 0), $jsonFlags) ?>
              );

              formData.append(
                  'period_code',
                  periodCode
              );

              formData.append(
                  csrfTokenName,
                  csrfHash
              );


              const response = await fetch(
                  '<?= site_url('tax/gst-ledger-balance/ajax-get-data') ?>',
                  {
                      method: 'POST',

                      headers: {
                          'X-Requested-With': 'XMLHttpRequest'
                      },

                      body: formData
                  }
              );


              const res = await response.json();


              // Update CSRF token
              if (res.csrfHash) {
                  csrfHash = res.csrfHash;
              }


                if (!res.balances || !res.data) {
                  throw new Error(res.error || 'Ledger responses were not returned by the provider.');
              }

              // Store API response
              ledgerData[periodCode] = {
                  balances: res.balances,
                    responses: res.data,
                    apiStatus: res.api_status || {},
                  dateRange: res.date_range || null,
                  fetchedAt: res.fetched_at || {},
                  loaded: true
              };


              // Render closing balance
              renderTable(periodCode);

                const hasSuccessfulLedger = res.api_status?.cash === true || res.api_status?.itc === true;
                if ((!response.ok || !res.ok) && !hasSuccessfulLedger) {
                  throw new Error(res.error || 'One or more ledgers could not be fetched.');
                }

              if (loadingState) loadingState.style.display = 'none';

          } catch (error) {

              if (loadingState) loadingState.style.display = 'none';
              if (errorState) {
                  errorState.textContent = error.message || 'Unable to fetch ledger balances.';
                  errorState.style.display = 'block';
              }

              console.error(
                  'Error fetching GST ledger:',
                  error
              );

              throw error;
          }
      }


      // ==========================================
      // SHOW CLOSING BALANCE IN UPPER TABLE
      // ==========================================

      function renderTable(periodCode) {

          const data = ledgerData[periodCode];

          if (!data) {
              return;
          }

            renderDateRange(data.dateRange, data.fetchedAt);


          // ==========================================
          // CASH LEDGER CLOSING BALANCE
          // ==========================================

            const cashResponse = data.responses?.cash || {};
            const itcResponse = data.responses?.itc || {};


          // ==========================================
          // UPDATE ELECTRONIC CASH LEDGER
          // ==========================================

          const cashIGSTElement =
              document.getElementById('cashIGST');

          const cashCGSTElement =
              document.getElementById('cashCGST');

          const cashSGSTElement =
              document.getElementById('cashSGST');

          const cashCESSElement =
              document.getElementById('cashCESS');


            renderLedgerCells(
              [cashIGSTElement, cashCGSTElement, cashSGSTElement, cashCESSElement],
              data.balances?.cash,
              cashResponse,
              document.getElementById('cashLedgerStatus'),
              'Cash Ledger'
            );


          // ==========================================
          // UPDATE ELECTRONIC CREDIT LEDGER
          // ==========================================

          const itcIGSTElement =
              document.getElementById('itcIGST');

          const itcCGSTElement =
              document.getElementById('itcCGST');

          const itcSGSTElement =
              document.getElementById('itcSGST');

          const itcCESSElement =
              document.getElementById('itcCESS');


            renderLedgerCells(
              [itcIGSTElement, itcCGSTElement, itcSGSTElement, itcCESSElement],
              data.balances?.itc,
              itcResponse,
              document.getElementById('itcLedgerStatus'),
              'Credit Ledger'
            );

      }

          function renderLedgerCells(elements, balances, response, statusElement, label) {
            const successful = response.success === true;
            const errorMessage = response.provider_error_message || response.error || 'Provider did not return this ledger.';
            const values = [balances?.igst, balances?.cgst, balances?.sgst, balances?.cess];

            elements.forEach(function (element, index) {
              if (!element) {
                return;
              }
              const value = values[index];
              const hasNumericBalance = value !== null
                && value !== undefined
                && value !== ''
                && Number.isFinite(Number(value));
              element.textContent = hasNumericBalance
                ? formatRupees(value)
                : '0';
            });

            if (statusElement) {
                statusElement.textContent = successful
                  ? (response.from_saved ? label + ': last successful saved balance.' : label + ' updated from the provider.')
                  : label + ': ' + errorMessage;
            }
          }


      // ==========================================
      // FETCH LATEST BALANCE BUTTON
      // API WILL RUN ONLY WHEN BUTTON IS CLICKED
      // ==========================================

      const fetchLatestBalanceBtn =
          document.getElementById('fetchLatestBalanceBtn');

      if (fetchLatestBalanceBtn) {

          fetchLatestBalanceBtn.addEventListener('click', async function () {

              if (!periods || periods.length === 0) {

                  alert('Return period is not available.');

                  return;
              }


              // Use the latest available return period
              const activePeriod =
                  periods[periods.length - 1].code;


              // Save original button text
              const originalText =
                  fetchLatestBalanceBtn.innerHTML;


              // Loading state
              fetchLatestBalanceBtn.disabled = true;

              fetchLatestBalanceBtn.innerHTML =
                  '<i class="fas fa-spinner fa-spin me-2"></i> FETCHING...';


              try {

                  await loadLedgerData(activePeriod);


                  // Success
                  fetchLatestBalanceBtn.innerHTML =
                      '<i class="fas fa-check me-2"></i> UPDATED';


              } catch (error) {

                  console.error(
                      'Ledger API Error:',
                      error
                  );


                  alert(
                      error.message ||
                      'Unable to fetch latest balance.'
                  );


                  } finally {
                    fetchLatestBalanceBtn.disabled = false;
                    fetchLatestBalanceBtn.innerHTML = originalText;
              }

          });

      }
      

  });
  </script>
