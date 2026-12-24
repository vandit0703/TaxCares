<?php
$reportParties = is_array($parties ?? null) ? $parties : [];
$reportParty = is_array($selectedParty ?? null) ? $selectedParty : null;
$reportPartyId = (int) ($reportParty['id'] ?? 0);
?>
<section class="gst-reports-page" aria-labelledby="gstReportsTitle">
    <div class="gst-reports-heading">
        <span class="bi bi-file-earmark-bar-graph" aria-hidden="true"></span>
        <div>
            <h1 id="gstReportsTitle">GSTR-1 Reports</h1>
            <p>Table-wise WhiteBooks summary for the selected taxpayer and return period.</p>
        </div>
    </div>

    <div class="gst-report-controls" aria-label="GSTR-1 report controls">
        <label class="gst-report-field">
            <span>Taxpayer</span>
            <select id="reportPartySelect">
                <?php if ($reportParties === []): ?>
                    <option value="">No active GST taxpayer</option>
                <?php else: ?>
                    <?php foreach ($reportParties as $party): ?>
                        <option value="<?= (int) $party['id'] ?>" <?= (int) $party['id'] === $reportPartyId ? 'selected' : '' ?>>
                            <?= esc($party['party_name']) ?> · <?= esc($party['party_gstin']) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </label>
        <label class="gst-report-field">
            <span>Financial year</span>
            <select id="reportFinancialYear"></select>
        </label>
        <label class="gst-report-toggle">
            <input type="checkbox" id="reportLongSummary">
            <span>Long summary</span>
        </label>
        <button type="button" class="gst-report-button gst-report-button-secondary" id="reportRefresh" disabled>
            <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
            Refresh
        </button>
    </div>

    <div class="gst-report-selection">
        <div>
            <span class="gst-report-label">Financial year</span>
            <strong id="reportSelectedFy">-</strong>
        </div>
        <div>
            <span class="gst-report-label">Quarter</span>
            <strong id="reportSelectedQuarter">-</strong>
        </div>
        <div>
            <span class="gst-report-label">Month / return period</span>
            <strong id="reportSelectedMonth">Select a month</strong>
        </div>
    </div>

    <div class="gst-report-navigation" id="reportQuarterNavigation" aria-label="Financial year quarters"></div>

    <div class="gst-report-loading" id="reportLoading" hidden>
        <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
        Loading GSTR-1 summary...
    </div>

    <div class="gst-report-state" id="reportState" hidden></div>

    <section class="gst-report-details" id="reportDetails" aria-live="polite">
        <div class="gst-report-empty">
            <i class="bi bi-calendar3" aria-hidden="true"></i>
            <strong>Select a month to load its GSTR-1 summary.</strong>
            <span>The report is fetched only for the selected return period.</span>
        </div>
    </section>
</section>

<script>
(function () {
    'use strict';

    const endpoint = <?= json_encode(site_url('tax/gst-reports/summary'), JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const partySelect = document.getElementById('reportPartySelect');
    const fySelect = document.getElementById('reportFinancialYear');
    const longSummary = document.getElementById('reportLongSummary');
    const refreshButton = document.getElementById('reportRefresh');
    const quarterNavigation = document.getElementById('reportQuarterNavigation');
    const loading = document.getElementById('reportLoading');
    const state = document.getElementById('reportState');
    const details = document.getElementById('reportDetails');
    const selectedFy = document.getElementById('reportSelectedFy');
    const selectedQuarter = document.getElementById('reportSelectedQuarter');
    const selectedMonth = document.getElementById('reportSelectedMonth');

    const now = new Date();
    const currentYear = now.getFullYear();
    const currentMonth = now.getMonth() + 1;
    const currentFyStart = currentMonth >= 4 ? currentYear : currentYear - 1;
    let fyStart = currentFyStart;
    let activeQuarter = currentMonth >= 4 ? Math.ceil((currentMonth - 3) / 3) : 4;
    let activeMonth = null;
    let activePeriod = '';
    let requestId = 0;
    let currentTables = [];

    const quarters = [
        { id: 'Q1', label: 'Q1 · Apr-Jun', months: [{ name: 'April', month: 4 }, { name: 'May', month: 5 }, { name: 'June', month: 6 }] },
        { id: 'Q2', label: 'Q2 · Jul-Sep', months: [{ name: 'July', month: 7 }, { name: 'August', month: 8 }, { name: 'September', month: 9 }] },
        { id: 'Q3', label: 'Q3 · Oct-Dec', months: [{ name: 'October', month: 10 }, { name: 'November', month: 11 }, { name: 'December', month: 12 }] },
        { id: 'Q4', label: 'Q4 · Jan-Mar', months: [{ name: 'January', month: 1 }, { name: 'February', month: 2 }, { name: 'March', month: 3 }] }
    ];

    function pad(value) {
        return String(value).padStart(2, '0');
    }

    function fyLabel(start) {
        return start + '-' + (start + 1);
    }

    function periodFor(month) {
        const year = month >= 4 ? fyStart : fyStart + 1;
        return pad(month) + String(year);
    }

    function monthLabel(month) {
        const item = quarters.flatMap((quarter) => quarter.months).find((entry) => entry.month === month);
        return item ? item.name : String(month);
    }

    function initializeFinancialYears() {
        fySelect.innerHTML = '';
        for (let offset = 0; offset < 6; offset += 1) {
            const start = currentFyStart - offset;
            const option = document.createElement('option');
            option.value = String(start);
            option.textContent = fyLabel(start);
            fySelect.appendChild(option);
        }
        fySelect.value = String(fyStart);
    }

    function renderNavigation() {
        selectedFy.textContent = fyLabel(fyStart);
        selectedQuarter.textContent = activeQuarter ? 'Q' + activeQuarter : '-';
        selectedMonth.textContent = activeMonth ? monthLabel(activeMonth.month) + ' · ' + activePeriod : 'Select a month';
        quarterNavigation.innerHTML = '';

        quarters.forEach((quarter, index) => {
            const quarterNumber = index + 1;
            const wrapper = document.createElement('div');
            wrapper.className = 'gst-report-quarter';
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'gst-report-quarter-button' + (activeQuarter === quarterNumber ? ' is-active' : '');
            button.textContent = quarter.label;
            button.setAttribute('aria-expanded', activeQuarter === quarterNumber ? 'true' : 'false');
            button.addEventListener('click', () => {
                activeQuarter = activeQuarter === quarterNumber ? null : quarterNumber;
                renderNavigation();
            });
            wrapper.appendChild(button);

            if (activeQuarter === quarterNumber) {
                const months = document.createElement('div');
                months.className = 'gst-report-months';
                quarter.months.forEach((month) => {
                    const monthButton = document.createElement('button');
                    monthButton.type = 'button';
                    monthButton.className = 'gst-report-month' + (activeMonth && activeMonth.month === month.month ? ' is-selected' : '');
                    monthButton.innerHTML = '<strong>' + month.name + '</strong><span>' + periodFor(month.month) + '</span>';
                    monthButton.addEventListener('click', () => loadMonth(month));
                    months.appendChild(monthButton);
                });
                wrapper.appendChild(months);
            }
            quarterNavigation.appendChild(wrapper);
        });
    }

    function setState(message, kind) {
        state.hidden = false;
        state.className = 'gst-report-state is-' + kind;
        state.textContent = message;
    }

    function clearState() {
        state.hidden = true;
        state.textContent = '';
    }

    function showLoading() {
        loading.hidden = false;
        clearState();
        details.innerHTML = '';
        refreshButton.disabled = true;
    }

    function hideLoading() {
        loading.hidden = true;
        refreshButton.disabled = !activePeriod;
    }

    function loadMonth(month) {
        activeMonth = month;
        activePeriod = periodFor(month.month);
        renderNavigation();
        fetchSummary(false);
    }

    async function fetchSummary(forceRefresh) {
        if (!activePeriod || !partySelect.value) {
            setState('Select a taxpayer and a month to load the report.', 'warning');
            return;
        }

        const request = ++requestId;
        const period = activePeriod;
        showLoading();

        const params = new URLSearchParams({
            party_id: partySelect.value,
            retperiod: period,
            smrytyp: longSummary.checked ? 'L' : '',
            refresh: forceRefresh ? '1' : '0'
        });

        try {
            const response = await fetch(endpoint + '?' + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const payload = await response.json();
            if (request !== requestId || period !== activePeriod) {
                return;
            }
            hideLoading();

            if (!payload.ok) {
                const message = payload.message || 'Unable to load GSTR-1 summary.';
                renderError(message, payload.status_code || response.status);
                return;
            }

            renderSummary(payload.data || {}, longSummary.checked);
        } catch (error) {
            if (request !== requestId || period !== activePeriod) {
                return;
            }
            hideLoading();
            renderError('Unable to contact the reports service. Please retry.', 0);
        }
    }

    function renderError(message, statusCode) {
        details.innerHTML = '';
        const status = statusCode === 404
            ? 'No GSTR-1 summary was found for this return period.'
            : (message || 'Unable to load GSTR-1 summary.');
        setState(status, statusCode >= 500 ? 'error' : 'warning');
        const retry = document.createElement('button');
        retry.type = 'button';
        retry.className = 'gst-report-button';
        retry.textContent = 'Retry';
        retry.addEventListener('click', () => fetchSummary(true));
        state.appendChild(retry);
    }

    const supportedSections = [
        { technical: ['B2B'], label: 'B2B Invoices' },
        { technical: ['HSN'], label: 'HSN Summary' },
        { technical: ['DOC_ISS', 'DOCISS', 'DOCISSUE', 'DOC_ISSUE'], label: 'Documents Issued' },
        { technical: ['B2CS'], label: 'B2CS Invoices' },
        { technical: ['NIL'], label: 'Nil / Exempt' },
        { technical: ['CDNR'], label: 'Credit / Debit Notes' }
    ];

    function normalizeTables(data) {
        const root = data && typeof data === 'object' && data.data && typeof data.data === 'object'
            ? data.data
            : data;
        const rows = root && Array.isArray(root.sec_sum) ? root.sec_sum : [];
        const hiddenColumns = new Set(['sec_nm', 'chksum', 'newsumflag', 'gstin', 'ret_period', 'retperiod', 'status_cd', 'status_desc']);

        return supportedSections.map((section) => {
            const matchingRows = rows.filter((row) => row && typeof row === 'object'
                && section.technical.includes(String(row.sec_nm || '').toUpperCase()));
            const visibleRows = matchingRows.map((row) => {
                const visible = {};
                Object.keys(row).forEach((key) => {
                    if (!hiddenColumns.has(key.toLowerCase().replace(/[^a-z0-9]/g, ''))) {
                        visible[key] = row[key];
                    }
                });
                return visible;
            });
            const columns = [];
            visibleRows.forEach((row) => Object.keys(row).forEach((key) => {
                if (!columns.includes(key)) columns.push(key);
            }));
            return { title: section.label, rows: visibleRows, columns: columns };
        });
    }

    function displayColumnName(column) {
        const labels = {
            ttl_rec: 'Total Records',
            ttl_tax: 'Total Tax',
            ttl_igst: 'IGST',
            ttl_sgst: 'SGST',
            ttl_cgst: 'CGST',
            ttl_val: 'Total Value',
            ttl_cess: 'CESS',
            act_tax: 'Actual Tax',
            act_igst: 'Actual IGST',
            act_sgst: 'Actual SGST',
            act_cgst: 'Actual CGST',
            act_val: 'Actual Value',
            act_cess: 'Actual CESS'
        };
        if (labels[column]) return labels[column];
        return column.replace(/[_-]+/g, ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());
    }

    function displayValue(value) {
        if (value === null || value === undefined || value === '') return '-';
        if (typeof value === 'object') return JSON.stringify(value);
        return String(value);
    }

    function renderSummary(data, isLong) {
        currentTables = normalizeTables(data);
        clearState();
        details.innerHTML = '';

        if (currentTables.length === 0) {
            details.innerHTML = '<div class="gst-report-empty"><i class="bi bi-inbox" aria-hidden="true"></i><strong>No summary tables were returned.</strong><span>The API returned no table-wise data for this return period.</span></div>';
            return;
        }

        const summaryCard = document.createElement('div');
        summaryCard.className = 'gst-report-summary-card';
        summaryCard.innerHTML = '<div><span>Selected return period</span><strong>' + activePeriod + '</strong></div>'
            + '<div><span>Summary type</span><strong>' + (isLong ? 'Long' : 'Short') + '</strong></div>'
            + '<div><span>Tables returned</span><strong>' + currentTables.length + '</strong></div>'
            + '<div><span>Rows available</span><strong id="reportRowCount">0</strong></div>';
        details.appendChild(summaryCard);

        const filterArea = document.createElement('div');
        filterArea.className = 'gst-report-filter-area';
        filterArea.innerHTML = '<label><span>Search available data</span><input id="reportSearch" type="search" placeholder="Party, GSTIN, invoice, amount..."></label>'
            + '<label><span>Invoice date</span><input id="reportInvoiceDate" type="date"></label>'
            + '<label><span>Invoice type</span><select id="reportInvoiceType"><option value="">All types</option></select></label>'
            + '<label><span>Return period</span><select id="reportReturnPeriod"><option value="">All periods</option></select></label>';
        details.appendChild(filterArea);

        const note = document.createElement('p');
        note.className = 'gst-report-data-note';
        note.textContent = 'This report shows only table-wise summary data returned by WhiteBooks. Party or invoice records appear here only when the API response contains them.';
        details.appendChild(note);

        const tablesContainer = document.createElement('div');
        tablesContainer.id = 'reportTablesContainer';
        details.appendChild(tablesContainer);

        populateFilterOptions();
        bindFilters();
        applyFilters();
    }

    function allRows() {
        return currentTables.flatMap((table) => table.rows.map((row) => ({ table: table, row: row })));
    }

    function aliasedValue(row, aliases) {
        const keys = Object.keys(row);
        const match = keys.find((key) => aliases.includes(key.toLowerCase().replace(/[^a-z0-9]/g, '')));
        return match ? row[match] : '';
    }

    function populateFilterOptions() {
        const typeValues = new Set();
        const periodValues = new Set();
        allRows().forEach((entry) => {
            const type = aliasedValue(entry.row, ['invoicetype', 'invtype', 'doctype', 'type']);
            const period = aliasedValue(entry.row, ['retperiod', 'retperiodcode', 'returnperiod']);
            if (type !== '') typeValues.add(String(type));
            if (period !== '') periodValues.add(String(period));
        });
        const typeSelect = document.getElementById('reportInvoiceType');
        const periodSelect = document.getElementById('reportReturnPeriod');
        typeValues.forEach((value) => typeSelect.add(new Option(value, value)));
        periodValues.forEach((value) => periodSelect.add(new Option(value, value)));
    }

    function bindFilters() {
        ['reportSearch', 'reportInvoiceDate', 'reportInvoiceType', 'reportReturnPeriod'].forEach((id) => {
            document.getElementById(id).addEventListener('input', applyFilters);
            document.getElementById(id).addEventListener('change', applyFilters);
        });
    }

    function applyFilters() {
        const search = (document.getElementById('reportSearch').value || '').trim().toLowerCase();
        const date = document.getElementById('reportInvoiceDate').value;
        const type = document.getElementById('reportInvoiceType').value;
        const period = document.getElementById('reportReturnPeriod').value;
        let visibleRows = 0;

        const filteredTables = currentTables.map((table) => {
            const rows = table.rows.filter((row) => {
                if (search && !JSON.stringify(row).toLowerCase().includes(search)) return false;
                if (date) {
                    const value = aliasedValue(row, ['invoicedate', 'invdate', 'invoicedt', 'date']);
                    if (String(value).indexOf(date) === -1) return false;
                }
                if (type && String(aliasedValue(row, ['invoicetype', 'invtype', 'doctype', 'type'])) !== type) return false;
                if (period && String(aliasedValue(row, ['retperiod', 'retperiodcode', 'returnperiod'])) !== period) return false;
                return true;
            });
            visibleRows += rows.length;
            return { title: table.title, rows: rows, columns: table.columns };
        });

        document.getElementById('reportRowCount').textContent = String(visibleRows);
        renderTables(filteredTables, search !== '' || date !== '' || type !== '' || period !== '');
    }

    function renderTables(tables, filterActive) {
        const container = document.getElementById('reportTablesContainer');
        container.innerHTML = '';

        tables.forEach((table) => {
            const section = document.createElement('section');
            section.className = 'gst-report-table-section';
            const heading = document.createElement('h2');
            heading.textContent = table.title;
            section.appendChild(heading);

            if (table.rows.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'gst-report-section-empty';
                empty.textContent = filterActive
                    ? 'No rows match the current filters.'
                    : 'No data available for this section.';
                section.appendChild(empty);
                container.appendChild(section);
                return;
            }

            const wrap = document.createElement('div');
            wrap.className = 'gst-report-table-wrap';
            const htmlTable = document.createElement('table');
            htmlTable.className = 'gst-report-table';
            const head = document.createElement('thead');
            const headRow = document.createElement('tr');
            table.columns.forEach((column) => {
                const th = document.createElement('th');
                th.textContent = displayColumnName(column);
                headRow.appendChild(th);
            });
            head.appendChild(headRow);
            htmlTable.appendChild(head);
            const body = document.createElement('tbody');
            table.rows.forEach((row) => {
                const tr = document.createElement('tr');
                table.columns.forEach((column) => {
                    const td = document.createElement('td');
                    td.textContent = displayValue(row[column]);
                    tr.appendChild(td);
                });
                body.appendChild(tr);
            });
            htmlTable.appendChild(body);
            wrap.appendChild(htmlTable);
            section.appendChild(wrap);
            container.appendChild(section);
        });
    }

    fySelect.addEventListener('change', () => {
        fyStart = Number(fySelect.value);
        activeQuarter = fyStart === currentFyStart ? (currentMonth >= 4 ? Math.ceil((currentMonth - 3) / 3) : 4) : 1;
        activeMonth = null;
        activePeriod = '';
        requestId += 1;
        clearState();
        details.innerHTML = '<div class="gst-report-empty"><i class="bi bi-calendar3" aria-hidden="true"></i><strong>Select a month to load its GSTR-1 summary.</strong><span>The report is fetched only for the selected return period.</span></div>';
        refreshButton.disabled = true;
        renderNavigation();
    });

    partySelect.addEventListener('change', () => {
        activeMonth = null;
        activePeriod = '';
        requestId += 1;
        clearState();
        details.innerHTML = '<div class="gst-report-empty"><i class="bi bi-calendar3" aria-hidden="true"></i><strong>Select a month to load its GSTR-1 summary.</strong><span>The report is fetched only for the selected return period.</span></div>';
        refreshButton.disabled = true;
        renderNavigation();
    });

    longSummary.addEventListener('change', () => {
        if (activePeriod) fetchSummary(false);
    });

    refreshButton.addEventListener('click', () => fetchSummary(true));

    initializeFinancialYears();
    renderNavigation();
})();
</script>

<style>
    .gst-reports-page { padding: 1.25rem; border: 1px solid #dbe3ea; border-radius: 8px; background: #fff; }
    .gst-reports-heading { display: flex; align-items: center; gap: .85rem; margin-bottom: 1.1rem; }
    .gst-reports-heading > span { display: inline-flex; width: 42px; height: 42px; align-items: center; justify-content: center; border-radius: 8px; background: #e8f8f6; color: #0f766e; font-size: 1.15rem; }
    .gst-reports-heading h1 { margin: 0; color: #0f172a; font-size: 1.1rem; font-weight: 800; }
    .gst-reports-heading p { margin: .25rem 0 0; color: #64748b; font-size: .9rem; }
    .gst-report-controls { display: grid; grid-template-columns: minmax(260px, 1fr) minmax(180px, .55fr) auto auto; gap: .75rem; align-items: end; padding: .9rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; }
    .gst-report-field, .gst-report-toggle { display: grid; gap: .35rem; color: #334155; font-size: .78rem; font-weight: 700; }
    .gst-report-field select, .gst-report-filter-area input, .gst-report-filter-area select { width: 100%; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #0f172a; padding: .45rem .65rem; }
    .gst-report-toggle { grid-template-columns: auto auto; align-items: center; align-self: center; padding-top: 1.1rem; }
    .gst-report-toggle input { width: 18px; height: 18px; }
    .gst-report-button { min-height: 38px; border: 0; border-radius: 6px; background: #0f766e; color: #fff; padding: .55rem .85rem; font-weight: 700; cursor: pointer; }
    .gst-report-button-secondary { background: #334155; }
    .gst-report-button:disabled { opacity: .55; cursor: not-allowed; }
    .gst-report-selection { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1px; margin: 1rem 0 .75rem; background: #e2e8f0; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
    .gst-report-selection > div { padding: .75rem; background: #fff; }
    .gst-report-label { display: block; color: #64748b; font-size: .72rem; font-weight: 700; text-transform: uppercase; }
    .gst-report-selection strong { display: block; margin-top: .2rem; color: #0f172a; font-size: .92rem; }
    .gst-report-navigation { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .65rem; margin-bottom: 1rem; }
    .gst-report-quarter { min-width: 0; }
    .gst-report-quarter-button { width: 100%; min-height: 42px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #334155; font-weight: 800; cursor: pointer; }
    .gst-report-quarter-button.is-active { border-color: #0f766e; background: #e8f8f6; color: #0f766e; }
    .gst-report-months { display: grid; gap: .35rem; margin-top: .35rem; }
    .gst-report-month { display: grid; gap: .15rem; min-height: 48px; border: 1px solid #e2e8f0; border-radius: 6px; background: #fff; color: #334155; padding: .45rem .55rem; text-align: left; cursor: pointer; }
    .gst-report-month span { color: #64748b; font-size: .72rem; }
    .gst-report-month.is-selected { border-color: #0f766e; background: #0f766e; color: #fff; }
    .gst-report-month.is-selected span { color: #dff8f5; }
    .gst-report-loading { margin: .75rem 0; color: #0f766e; font-weight: 700; }
    .gst-report-loading i { display: inline-block; animation: gst-report-spin 1s linear infinite; }
    @keyframes gst-report-spin { to { transform: rotate(360deg); } }
    .gst-report-state { margin: .75rem 0; border-radius: 6px; padding: .75rem; font-weight: 700; }
    .gst-report-state.is-warning { background: #fff7ed; color: #9a3412; }
    .gst-report-state.is-error { background: #fef2f2; color: #b91c1c; }
    .gst-report-state .gst-report-button { margin-left: .75rem; }
    .gst-report-details { margin-top: 1rem; }
    .gst-report-empty { display: grid; place-items: center; gap: .35rem; min-height: 160px; border: 1px dashed #cbd5e1; border-radius: 8px; background: #f8fafc; color: #64748b; text-align: center; padding: 1rem; }
    .gst-report-empty i { color: #0f766e; font-size: 1.45rem; }
    .gst-report-empty strong { color: #334155; }
    .gst-report-summary-card { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1px; margin-bottom: .75rem; background: #dbe3ea; border: 1px solid #dbe3ea; border-radius: 8px; overflow: hidden; }
    .gst-report-summary-card > div { background: #fff; padding: .75rem; }
    .gst-report-summary-card span { display: block; color: #64748b; font-size: .72rem; }
    .gst-report-summary-card strong { display: block; color: #0f172a; margin-top: .2rem; }
    .gst-report-filter-area { display: grid; grid-template-columns: 2fr repeat(3, minmax(150px, 1fr)); gap: .65rem; padding: .75rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; }
    .gst-report-filter-area label { display: grid; gap: .3rem; color: #475569; font-size: .75rem; font-weight: 700; }
    .gst-report-data-note { color: #64748b; font-size: .78rem; margin: .65rem 0; }
    .gst-report-table-section { margin-top: .9rem; }
    .gst-report-table-section h2 { margin: 0 0 .45rem; color: #0f172a; font-size: .95rem; }
    .gst-report-section-empty { border: 1px dashed #cbd5e1; border-radius: 8px; background: #f8fafc; color: #64748b; padding: .75rem; font-size: .82rem; }
    .gst-report-table-wrap { overflow-x: auto; border: 1px solid #dbe3ea; border-radius: 8px; }
    .gst-report-table { width: 100%; border-collapse: collapse; font-size: .82rem; }
    .gst-report-table th, .gst-report-table td { border-bottom: 1px solid #e2e8f0; padding: .55rem .65rem; text-align: left; vertical-align: top; white-space: nowrap; }
    .gst-report-table th { background: #f8fafc; color: #334155; font-weight: 800; text-transform: capitalize; }
    .gst-report-table tbody tr:last-child td { border-bottom: 0; }
    @media (max-width: 900px) {
        .gst-report-controls { grid-template-columns: 1fr 1fr; }
        .gst-report-navigation { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .gst-report-summary-card { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .gst-report-filter-area { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 560px) {
        .gst-reports-page { padding: .85rem; }
        .gst-report-controls, .gst-report-selection, .gst-report-navigation, .gst-report-summary-card, .gst-report-filter-area { grid-template-columns: 1fr; }
        .gst-report-toggle { padding-top: 0; }
    }
</style>