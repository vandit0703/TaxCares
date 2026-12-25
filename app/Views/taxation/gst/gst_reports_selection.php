<?php
$parties = is_array($parties ?? null) ? $parties : [];
?>
<section class="gst-report-selection-page" aria-labelledby="gstReportSelectionTitle">
    <div class="gst-reports-heading">
        <span class="bi bi-file-earmark-bar-graph" aria-hidden="true"></span>
        <div>
            <h1 id="gstReportSelectionTitle">GST Reports</h1>
            <p>Select a GST return report.</p>
        </div>
    </div>

    <?php if ($parties === []): ?>
        <div class="gst-report-selection-empty">
            <i class="bi bi-building" aria-hidden="true"></i>
            <strong>No active GST taxpayer is available.</strong>
            <span>Add a GST registration before opening reports.</span>
        </div>
    <?php else: ?>
        <div class="gst-report-type-grid">
            <a class="gst-report-type-card" href="<?= site_url('tax/gst-reports/gstr1') ?>">
                <span class="gst-report-type-icon"><i class="bi bi-receipt-cutoff" aria-hidden="true"></i></span>
                <strong>GSTR-1</strong>
                <span>Outward supplies report</span>
                <i class="bi bi-chevron-right gst-report-type-arrow" aria-hidden="true"></i>
            </a>
            <a class="gst-report-type-card" href="<?= site_url('tax/gst-reports/gstr2b') ?>">
                <span class="gst-report-type-icon"><i class="bi bi-arrow-down-left-circle" aria-hidden="true"></i></span>
                <strong>GSTR-2B</strong>
                <span>Auto-drafted inward supplies report</span>
                <i class="bi bi-chevron-right gst-report-type-arrow" aria-hidden="true"></i>
            </a>
            <a class="gst-report-type-card" href="<?= site_url('tax/gst-reports/gstr3b') ?>">
                <span class="gst-report-type-icon"><i class="bi bi-calculator" aria-hidden="true"></i></span>
                <strong>GSTR-3B</strong>
                <span>Monthly return summary</span>
                <i class="bi bi-chevron-right gst-report-type-arrow" aria-hidden="true"></i>
            </a>
        </div>
    <?php endif; ?>
</section>

<style>
    .gst-report-selection-page { padding: 1.25rem; border: 1px solid #dbe3ea; border-radius: 8px; background: #fff; }
    .gst-reports-heading { display: flex; align-items: center; gap: .85rem; margin-bottom: 1.1rem; }
    .gst-reports-heading > span { display: inline-flex; width: 42px; height: 42px; align-items: center; justify-content: center; border-radius: 8px; background: #e8f8f6; color: #0f766e; font-size: 1.15rem; }
    .gst-reports-heading h1 { margin: 0; color: #0f172a; font-size: 1.1rem; font-weight: 800; }
    .gst-reports-heading p { margin: .25rem 0 0; color: #64748b; font-size: .9rem; }
    .gst-report-type-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; }
    .gst-report-type-card { position: relative; display: grid; grid-template-columns: 42px 1fr 24px; grid-template-rows: auto auto; column-gap: .75rem; align-items: center; min-height: 92px; border: 1px solid #dbe3ea; border-radius: 8px; background: #fff; color: #334155; padding: .85rem; text-decoration: none; }
    .gst-report-type-card:hover { border-color: #0f766e; background: #f8fafc; color: #0f766e; }
    .gst-report-type-icon { grid-row: 1 / 3; display: inline-flex; width: 42px; height: 42px; align-items: center; justify-content: center; border-radius: 8px; background: #e8f8f6; color: #0f766e; font-size: 1.1rem; }
    .gst-report-type-card strong { color: #0f172a; font-size: .95rem; }
    .gst-report-type-card > span:not(.gst-report-type-icon) { color: #64748b; font-size: .78rem; }
    .gst-report-type-arrow { grid-row: 1 / 3; grid-column: 3; color: #94a3b8; }
    .gst-report-selection-empty { display: grid; place-items: center; gap: .35rem; min-height: 180px; border: 1px dashed #cbd5e1; border-radius: 8px; background: #f8fafc; color: #64748b; text-align: center; }
    .gst-report-selection-empty i { color: #0f766e; font-size: 1.45rem; }
    .gst-report-selection-empty strong { color: #334155; }
    @media (max-width: 900px) { .gst-report-type-grid { grid-template-columns: 1fr; } }
</style>
