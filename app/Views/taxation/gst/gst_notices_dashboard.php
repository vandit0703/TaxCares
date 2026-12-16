<section class="gst-notices-page" aria-labelledby="gstNoticesTitle">
    <header class="gst-notices-header">
        <div>
            <h1 id="gstNoticesTitle">Notices &amp; Orders</h1>
            <p>Selected Customer: <strong><?= esc($selectedParty['party_name'] ?? 'No GST customer selected') ?></strong>
                <span aria-hidden="true">|</span>
                GSTIN: <strong><?= esc($selectedParty['party_gstin'] ?? 'Not available') ?></strong>
                <span aria-hidden="true">|</span> Last 60 Days</p>
        </div>
        <div class="gst-notices-actions">
            <?php if (! empty($gstParties)): ?>
                <label class="visually-hidden" for="gstNoticeParty">Select GST customer</label>
                <select id="gstNoticeParty" class="form-select" aria-label="Select GST customer">
                    <?php foreach ($gstParties as $gstParty): ?>
                        <option value="<?= (int) $gstParty['id'] ?>" <?= (int) ($selectedParty['id'] ?? 0) === (int) $gstParty['id'] ? 'selected' : '' ?>>
                            <?= esc($gstParty['party_name'] ?? '') ?> (<?= esc($gstParty['party_gstin'] ?? '') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
            <?php if ($selectedParty !== null): ?>
                <button type="button" class="btn btn-outline-primary" id="gstNoticeRefresh">
                    <i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Refresh
                </button>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($selectedParty === null): ?>
        <div class="gst-notice-state" role="status">
            <i class="bi bi-building" aria-hidden="true"></i>
            <p>No GST customers are available. Add a GST customer to view its notices.</p>
            <a class="btn btn-primary" href="<?= site_url('tax/gst-parties') ?>">Open GST customers</a>
        </div>
    <?php else: ?>
        <div class="gst-notice-state" id="gstNoticeLoading" role="status" aria-live="polite">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span>Loading notices...</span>
        </div>
        <div class="gst-notice-state gst-notice-error" id="gstNoticeError" role="alert" hidden>
            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
            <span id="gstNoticeErrorMessage"></span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="gstNoticeRetry">Retry</button>
        </div>
        <div class="gst-notices-list" id="gstNoticesList" aria-live="polite"></div>
    <?php endif; ?>
</section>

<style>
    .gst-notices-page {
        --notice-ink: #172234;
        --notice-muted: #64748b;
        --notice-border: #e2e8f0;
        color: var(--notice-ink);
    }

    .gst-notices-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid var(--notice-border);
    }

    .gst-notices-header h1 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 800;
    }

    .gst-notices-header p {
        margin: .4rem 0 0;
        color: var(--notice-muted);
        font-size: .88rem;
    }

    .gst-notices-actions {
        display: flex;
        align-items: center;
        gap: .6rem;
    }

    .gst-notices-actions select {
        width: min(280px, 42vw);
        font-size: .85rem;
    }

    .gst-notice-state {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .65rem;
        flex-wrap: wrap;
        padding: 2rem 1rem;
        color: var(--notice-muted);
        text-align: center;
    }

    .gst-notice-state p {
        width: 100%;
        margin: 0;
    }

    .gst-notice-error {
        color: #b42318;
    }

    .gst-notices-list {
        display: grid;
        gap: .75rem;
        padding-top: 1rem;
    }

    .gst-notice-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .45rem;
        padding: 2.5rem 1rem;
        border: 1px solid var(--notice-border);
        border-radius: 12px;
        background: #fff;
        text-align: center;
    }

    .gst-notice-empty > i {
        margin-bottom: .35rem;
        color: #0f766e;
        font-size: 1.8rem;
    }

    .gst-notice-empty h2 {
        margin: 0;
        color: var(--notice-ink);
        font-size: 1rem;
        font-weight: 800;
    }

    .gst-notice-empty p {
        margin: 0;
        color: var(--notice-muted);
        font-size: .88rem;
    }

    .gst-notice-item {
        padding: 1rem;
        border: 1px solid var(--notice-border);
        border-radius: 12px;
        background: #fff;
    }

    .gst-notice-item dl {
        display: grid;
        grid-template-columns: minmax(120px, .35fr) minmax(0, 1fr);
        gap: .5rem 1rem;
        margin: 0;
    }

    .gst-notice-item dt {
        color: var(--notice-muted);
        font-size: .8rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .gst-notice-item dd {
        margin: 0;
        font-size: .88rem;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    @media (max-width: 767.98px) {
        .gst-notices-header {
            flex-direction: column;
        }

        .gst-notices-actions {
            width: 100%;
        }

        .gst-notices-actions select {
            width: 100%;
            min-width: 0;
        }

        .gst-notice-item dl {
            grid-template-columns: 1fr;
            gap: .15rem;
        }

        .gst-notice-item dd + dt {
            margin-top: .45rem;
        }
    }
</style>

<?php if ($selectedParty !== null): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const partySelect = document.getElementById('gstNoticeParty');
    const refreshButton = document.getElementById('gstNoticeRefresh');
    const retryButton = document.getElementById('gstNoticeRetry');
    const loading = document.getElementById('gstNoticeLoading');
    const errorPanel = document.getElementById('gstNoticeError');
    const errorMessage = document.getElementById('gstNoticeErrorMessage');
    const list = document.getElementById('gstNoticesList');
    const endpoint = <?= json_encode(site_url('tax/gst-notices/fetch/' . (int) $selectedParty['id'])) ?>;
    const csrfName = <?= json_encode(csrf_token()) ?>;
    let csrfHash = <?= json_encode(csrf_hash()) ?>;

    function showError(message) {
        errorMessage.textContent = message || 'Unable to load notices. Please try again.';
        errorPanel.hidden = false;
    }

    function displayValue(value) {
        if (value === null || value === undefined) {
            return '';
        }
        if (typeof value === 'object') {
            return JSON.stringify(value, null, 2);
        }
        return String(value);
    }

    function renderNotices(notices) {
        list.replaceChildren();
        if (notices.length === 0) {
            const empty = document.createElement('section');
            empty.className = 'gst-notice-empty';
            empty.setAttribute('role', 'status');

            const icon = document.createElement('i');
            icon.className = 'bi bi-file-earmark-text';
            icon.setAttribute('aria-hidden', 'true');

            const title = document.createElement('h2');
            title.textContent = 'No Notices Found';

            const summary = document.createElement('p');
            summary.textContent = 'There are currently no GST notices for this customer in the last 60 days.';

            const detail = document.createElement('p');
            detail.textContent = 'Your notices will appear here when issued by the GST department.';

            empty.append(icon, title, summary, detail);
            list.append(empty);
            return;
        }

        notices.forEach(function (notice) {
            const item = document.createElement('article');
            item.className = 'gst-notice-item';
            const fields = document.createElement('dl');
            const values = notice && typeof notice === 'object' ? notice : { notice: notice };

            Object.entries(values).forEach(function ([key, value]) {
                const label = document.createElement('dt');
                label.textContent = key.replace(/[_-]+/g, ' ');
                const content = document.createElement('dd');
                content.textContent = displayValue(value);
                fields.append(label, content);
            });

            item.append(fields);
            list.append(item);
        });
    }

    async function loadNotices() {
        loading.hidden = false;
        errorPanel.hidden = true;
        list.replaceChildren();
        if (refreshButton) refreshButton.disabled = true;
        if (retryButton) retryButton.disabled = true;

        try {
            const formData = new FormData();
            formData.append(csrfName, csrfHash);
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            });
            const result = await response.json();
            if (result.csrfHash) csrfHash = result.csrfHash;
            if (!response.ok || !result.ok) {
                const reference = result.request_id ? ' Reference ID: ' + result.request_id : '';
                throw new Error((result.error || 'Unable to load notices. Please try again.') + reference);
            }
            if (!Array.isArray(result.notices)) {
                throw new Error('WhiteBooks returned an unsupported notices response format.');
            }
            renderNotices(result.notices);
        } catch (error) {
            showError(error.message);
        } finally {
            loading.hidden = true;
            if (refreshButton) refreshButton.disabled = false;
            if (retryButton) retryButton.disabled = false;
        }
    }

    if (partySelect) {
        partySelect.addEventListener('change', function () {
            window.location.href = <?= json_encode(site_url('tax/gst-notices')) ?> + '/' + encodeURIComponent(partySelect.value);
        });
    }
    if (refreshButton) refreshButton.addEventListener('click', loadNotices);
    if (retryButton) retryButton.addEventListener('click', loadNotices);
    loadNotices();
});
</script>
<?php endif; ?>