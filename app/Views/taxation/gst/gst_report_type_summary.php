<?php
$returnType = (string) ($returnType ?? 'GSTR-2B');
$reportParties = is_array($parties ?? null) ? $parties : [];
$reportParty = is_array($selectedParty ?? null) ? $selectedParty : null;
$reportPartyId = (int) ($reportParty['id'] ?? 0);
?>
<section class="gst-common-report-page" aria-labelledby="gstCommonReportTitle">
    <div class="gst-reports-heading">
        <span class="bi bi-file-earmark-bar-graph" aria-hidden="true"></span>
        <div>
            <h1 id="gstCommonReportTitle"><?= esc($returnType) ?> Report</h1>
            <p>GSTIN and return-period summary.</p>
        </div>
    </div>

    <div class="gst-common-report-controls">
        <label>
            <span>Taxpayer</span>
            <select id="commonReportParty">
                <?php foreach ($reportParties as $party): ?>
                    <option value="<?= (int) $party['id'] ?>" <?= (int) $party['id'] === $reportPartyId ? 'selected' : '' ?>><?= esc($party['party_name']) ?> · <?= esc($party['party_gstin']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span>Financial year</span>
            <select id="commonReportFy"></select>
        </label>
        <label>
            <span>Return period</span>
            <select id="commonReportPeriod"></select>
        </label>
        <button type="button" id="commonReportFetch" class="gst-common-report-button"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Fetch Summary</button>
    </div>

    <div id="commonReportLoading" class="gst-common-report-loading" hidden><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Loading <?= esc($returnType) ?> summary...</div>
    <div id="commonReportState" class="gst-common-report-state" hidden></div>
    <div id="commonReportDetails" class="gst-common-report-details">
        <div class="gst-common-report-empty">Select a return period and fetch the summary.</div>
    </div>
</section>

<script>
(function () {
    'use strict';

    const returnType = <?= json_encode($returnType, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const endpoint = <?= json_encode($summaryEndpoint, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const partySelect = document.getElementById('commonReportParty');
    const fySelect = document.getElementById('commonReportFy');
    const periodSelect = document.getElementById('commonReportPeriod');
    const fetchButton = document.getElementById('commonReportFetch');
    const loading = document.getElementById('commonReportLoading');
    const state = document.getElementById('commonReportState');
    const details = document.getElementById('commonReportDetails');

    const now = new Date();
    const currentStart = now.getMonth() + 1 >= 4 ? now.getFullYear() : now.getFullYear() - 1;

    function pad(value) { return String(value).padStart(2, '0'); }

    function initFy() {
        for (let offset = 0; offset < 6; offset += 1) {
            const start = currentStart - offset;
            const option = document.createElement('option');
            option.value = String(start);
            option.textContent = start + '-' + (start + 1);
            fySelect.appendChild(option);
        }
    }

    function renderPeriods() {
        const start = Number(fySelect.value);
        const periods = [];
        [4,5,6,7,8,9,10,11,12,1,2,3].forEach((month) => {
            periods.push({ month, label: new Date(month === 1 || month === 2 || month === 3 ? start + 1 : start, month - 1, 1).toLocaleString('en-IN', { month: 'long', year: 'numeric' }), period: pad(month) + String(month >= 4 ? start : start + 1) });
        });
        periodSelect.innerHTML = '';
        periods.forEach((item) => {
            const option = document.createElement('option');
            option.value = item.period;
            option.textContent = item.label + ' · ' + item.period;
            periodSelect.appendChild(option);
        });
    }

    function setLoading(active) {
        loading.hidden = !active;
        fetchButton.disabled = active;
        if (active) {
            state.hidden = true;
            state.textContent = '';
        }
    }

    function setError(message, statusCode) {
        state.hidden = false;
        state.className = 'gst-common-report-state is-error';
        state.textContent = message || 'Unable to load ' + returnType + ' summary.';
        details.innerHTML = '';
        const retry = document.createElement('button');
        retry.type = 'button';
        retry.className = 'gst-common-report-button';
        retry.textContent = 'Retry';
        retry.addEventListener('click', fetchSummary);
        state.appendChild(retry);
    }

    async function fetchSummary() {
        if (!partySelect.value || !periodSelect.value) {
            setError('Select a taxpayer and return period.', 422);
            return;
        }

        setLoading(true);
        const params = new URLSearchParams({ party_id: partySelect.value, retperiod: periodSelect.value, refresh: '1' });
        try {
            const response = await fetch(endpoint + '?' + params.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            const payload = await response.json().catch(() => ({}));
            setLoading(false);
            if (!response.ok || !payload.ok) {
                const providerDetail = returnType === 'GSTR-2B' && payload.provider_status_desc
                    ? payload.provider_status_desc
                    : '';
                setError(providerDetail || payload.message || 'Unable to load ' + returnType + ' summary.', payload.status_code || response.status);
                return;
            }
            renderSummary(payload);
        } catch (error) {
            setLoading(false);
            setError('Unable to contact the summary service. Please retry.', 0);
        }
    }

    function normalizeTitle(key) {
        return String(key).replace(/[_-]+/g, ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());
    }

    function formatMoney(value) {
        if (value === null || value === undefined || value === '') return '₹0.00';
        const number = typeof value === 'number' ? value : Number(String(value).replace(/,/g, ''));
        if (!Number.isFinite(number)) return '₹' + String(value);
        return '₹' + number.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function renderSummary(payload) {
        state.hidden = true;
        state.textContent = '';
        details.innerHTML = '';

        const tables = [];
        if (returnType === 'GSTR-2B') {
            if (String(payload.data_status_cd || '') === '0') {
                setError(payload.provider_status_desc || payload.message || 'GSTR-2B provider request failed.', payload.status_code || 200);
                return;
            }
            const dataset = payload.dataset || {};
            Object.keys(dataset).forEach((key) => {
                if (key === 'summary') return;
                const value = dataset[key];
                if (Array.isArray(value)) tables.push({ title: normalizeTitle(key), rows: value });
            });
        } else {
            const report = payload.report || (payload.data && payload.data.data) || {};
            const context = document.createElement('div');
            context.className = 'gst-common-report-context';
            context.innerHTML = '<div><span>GSTIN</span><strong>' + String(payload.gstin || '-').replace(/[<>&]/g, '') + '</strong></div>'
                + '<div><span>Return Period</span><strong>' + String(payload.ret_period || periodSelect.value).replace(/[<>&]/g, '') + '</strong></div>';
            details.appendChild(context);

            const sections = Array.isArray(payload.sections) ? payload.sections : [];
            sections.forEach((section) => {
                const rows = Array.isArray(section.rows) ? section.rows : [];
                if (rows.length > 0) {
                    tables.push({ title: section.title || 'GSTR-3B Section', rows: rows, columns: section.columns || {} });
                }
            });
        }

        const filteredTables = tables.filter((table) => table.rows.length > 0);
        if (filteredTables.length === 0) {
            details.innerHTML = '<div class="gst-common-report-empty">No summary data is available for ' + periodSelect.value + '.</div>';
            return;
        }

        filteredTables.forEach((table) => {
            const section = document.createElement('section');
            section.className = 'gst-common-report-table-section';
            const heading = document.createElement('h2');
            heading.textContent = table.title;
            section.appendChild(heading);

            let columns = [];
            if (table.columns && typeof table.columns === 'object') {
                columns = Object.keys(table.columns);
            } else {
                table.rows.forEach((row) => Object.keys(row).forEach((key) => {
                    const hidden = ['chksum', 'sec_nm', 'gstin', 'ret_period', 'retperiod', 'status_cd', 'status_desc', 'newsumflag'];
                    if (!hidden.includes(key.toLowerCase().replace(/[^a-z0-9]/g, '')) && !columns.includes(key)) columns.push(key);
                }));
            }

            if (columns.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'gst-common-report-empty';
                empty.textContent = 'No displayable data is available for this section.';
                section.appendChild(empty);
                details.appendChild(section);
                return;
            }

            const wrap = document.createElement('div');
            wrap.className = 'gst-common-report-table-wrap';
            const tableElement = document.createElement('table');
            tableElement.className = 'gst-common-report-table';
            const head = document.createElement('thead');
            const headRow = document.createElement('tr');
            columns.forEach((column) => {
                const th = document.createElement('th');
                th.textContent = table.columns && table.columns[column] ? table.columns[column] : normalizeTitle(column);
                headRow.appendChild(th);
            });
            head.appendChild(headRow);
            tableElement.appendChild(head);

            const body = document.createElement('tbody');
            table.rows.forEach((row) => {
                const tr = document.createElement('tr');
                columns.forEach((column) => {
                    const td = document.createElement('td');
                    const moneyColumns = ['txval', 'iamt', 'camt', 'samt', 'csamt', 'inter', 'intra', 'tx', 'intr', 'fee'];
                    const rawValue = row[column];
                    td.textContent = rawValue === null || rawValue === undefined || rawValue === ''
                        ? (moneyColumns.includes(column) ? '₹0.00' : '-')
                        : (moneyColumns.includes(column) && typeof rawValue !== 'object' ? formatMoney(rawValue) : String(rawValue));
                    tr.appendChild(td);
                });
                body.appendChild(tr);
            });
            tableElement.appendChild(body);
            wrap.appendChild(tableElement);
            section.appendChild(wrap);
            details.appendChild(section);
        });
    }

    fySelect.addEventListener('change', renderPeriods);
    fetchButton.addEventListener('click', fetchSummary);
    initFy();
    renderPeriods();
})();
</script>

<style>
    .gst-common-report-page { padding: 1.25rem; border: 1px solid #dbe3ea; border-radius: 8px; background: #fff; }
    .gst-reports-heading { display: flex; align-items: center; gap: .85rem; margin-bottom: 1.1rem; }
    .gst-reports-heading > span { display: inline-flex; width: 42px; height: 42px; align-items: center; justify-content: center; border-radius: 8px; background: #e8f8f6; color: #0f766e; font-size: 1.15rem; }
    .gst-reports-heading h1 { margin: 0; color: #0f172a; font-size: 1.1rem; font-weight: 800; }
    .gst-reports-heading p { margin: .25rem 0 0; color: #64748b; font-size: .9rem; }
    .gst-common-report-controls { display: grid; grid-template-columns: minmax(260px, 1fr) minmax(180px, .55fr) minmax(180px, .55fr) auto; gap: .75rem; align-items: end; padding: .9rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; }
    .gst-common-report-controls label { display: grid; gap: .35rem; color: #334155; font-size: .78rem; font-weight: 700; }
    .gst-common-report-controls select { width: 100%; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #0f172a; padding: .45rem .65rem; }
    .gst-common-report-button { min-height: 38px; border: 0; border-radius: 6px; background: #0f766e; color: #fff; padding: .55rem .85rem; font-weight: 700; cursor: pointer; }
    .gst-common-report-button:disabled { opacity: .55; cursor: not-allowed; }
    .gst-common-report-loading { margin: .75rem 0; color: #0f766e; font-weight: 700; }
    .gst-common-report-loading i { display: inline-block; animation: gst-report-spin 1s linear infinite; }
    @keyframes gst-report-spin { to { transform: rotate(360deg); } }
    .gst-common-report-state { margin: .75rem 0; border-radius: 6px; padding: .75rem; font-weight: 700; }
    .gst-common-report-state.is-error { background: #fef2f2; color: #b91c1c; }
    .gst-common-report-state .gst-common-report-button { margin-left: .75rem; }
    .gst-common-report-context { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1px; margin-bottom: .75rem; background: #dbe3ea; border: 1px solid #dbe3ea; border-radius: 8px; overflow: hidden; }
    .gst-common-report-context > div { background: #fff; padding: .75rem; }
    .gst-common-report-context span { display: block; color: #64748b; font-size: .72rem; }
    .gst-common-report-context strong { display: block; margin-top: .2rem; color: #0f172a; }
    .gst-common-report-empty { display: grid; place-items: center; min-height: 130px; border: 1px dashed #cbd5e1; border-radius: 8px; background: #f8fafc; color: #64748b; padding: 1rem; }
    .gst-common-report-table-section { margin-top: .9rem; }
    .gst-common-report-table-section h2 { margin: 0 0 .45rem; color: #0f172a; font-size: .95rem; }
    .gst-common-report-table-wrap { overflow-x: auto; border: 1px solid #dbe3ea; border-radius: 8px; }
    .gst-common-report-table { width: 100%; border-collapse: collapse; font-size: .82rem; }
    .gst-common-report-table th, .gst-common-report-table td { border-bottom: 1px solid #e2e8f0; padding: .55rem .65rem; text-align: left; vertical-align: top; white-space: nowrap; }
    .gst-common-report-table th { background: #f8fafc; color: #334155; font-weight: 800; }
    @media (max-width: 900px) { .gst-common-report-controls { grid-template-columns: 1fr 1fr; } .gst-common-report-context { grid-template-columns: 1fr; } }
    @media (max-width: 560px) { .gst-common-report-page { padding: .85rem; } .gst-common-report-controls { grid-template-columns: 1fr; } }
</style>
