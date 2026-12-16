<?php
/** @var array $party */
/** @var array $authStatus */

$name  = esc($party['party_name']);
$gstin = esc($party['party_gstin']);
$state = esc($party['state_code']);
$gstType = 'Regular';

$returnPeriod = (string) ($party['return_period'] ?? '');
$formattedReturnPeriod = '';
$financialYear = '';

if (preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/', $returnPeriod, $rpMatches)) {
    $formattedReturnPeriod = $rpMatches[1] . '/' . $rpMatches[2];

    $rpMonth = (int) $rpMatches[1];
    $rpYear  = (int) $rpMatches[2];

    $financialYear = $rpMonth >= 4
        ? 'FY ' . $rpYear . '-' . substr((string)($rpYear + 1), 2)
        : 'FY ' . ($rpYear - 1) . '-' . substr((string)$rpYear, 2);
}

$words = array_filter(explode(' ', trim($party['party_name'])));
$initials = strtoupper(
    implode(
        '',
        array_map(
            fn($w) => $w[0],
            array_slice(array_values($words), 0, 2)
        )
    )
);
?>

<?= view('taxation/gst/partials/return_nav_card_styles') ?>

<style>

    /* =========================================================
       GST RETURN PAGE
    ========================================================= */

    .gst-page {
        min-height: 100%;
        padding: 28px;
        background: #f6f8fb;
    }

    .gst-container {
        max-width: 1180px;
        margin: 0 auto;
    }


    /* =========================================================
       TOP NAV
    ========================================================= */

    .gst-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 22px;
        transition: .2s ease;
    }

    .gst-back:hover {
        color: #0f172a;
    }


    /* =========================================================
       BUSINESS HEADER
    ========================================================= */

    .gst-business {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 30px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .04);
    }

    .gst-business-left {
        display: flex;
        align-items: center;
        gap: 17px;
        min-width: 0;
    }

    .gst-avatar {
        width: 64px;
        height: 64px;
        flex: 0 0 64px;
        border-radius: 16px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 800;
    }

    .gst-business-title {
        min-width: 0;
    }

    .gst-business-title h1 {
        margin: 0;
        font-size: 22px;
        line-height: 1.25;
        font-weight: 800;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .gst-business-title p {
        margin: 7px 0 0;
        color: #64748b;
        font-size: 14px;
    }

    .gst-business-title strong {
        color: #334155;
        font-weight: 700;
    }


    /* =========================================================
       BUSINESS META
    ========================================================= */

    .gst-meta {
        display: flex;
        align-items: stretch;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .gst-meta-item {
        min-width: 105px;
        padding: 9px 13px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #f8fafc;
    }

    .gst-meta-label {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-bottom: 3px;
    }

    .gst-meta-value {
        display: block;
        color: #1e293b;
        font-size: 13px;
        font-weight: 800;
    }


    /* =========================================================
       SECTION HEADER
    ========================================================= */

    .gst-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .gst-section-head h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .gst-section-head p {
        margin: 4px 0 0;
        color: #94a3b8;
        font-size: 13px;
    }


    /* =========================================================
       RETURN LIST
    ========================================================= */

    .gst-return-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .gst-return {
        position: relative;
        display: grid;
        grid-template-columns: 58px minmax(0, 1fr) auto;
        align-items: center;
        gap: 18px;

        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 18px 20px;

        text-decoration: none;
        color: inherit;

        transition:
            transform .2s ease,
            box-shadow .2s ease,
            border-color .2s ease;
    }

    .gst-return:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .08);
    }


    /* =========================================================
       RETURN ICON
    ========================================================= */

    .gst-return-icon {
        width: 58px;
        height: 58px;
        border-radius: 14px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 23px;
    }

    .gst-return-blue .gst-return-icon {
        background: #eff6ff;
        color: #2563eb;
    }

    .gst-return-purple .gst-return-icon {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .gst-return-cyan .gst-return-icon {
        background: #ecfeff;
        color: #0891b2;
    }


    /* =========================================================
       RETURN CONTENT
    ========================================================= */

    .gst-return-content {
        min-width: 0;
    }

    .gst-return-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .gst-return-title {
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .gst-return-type {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
    }

    .gst-return-subtitle {
        margin-top: 3px;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
    }

    .gst-return-description {
        margin-top: 5px;
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.5;
        max-width: 720px;
    }


    /* =========================================================
       ACTION
    ========================================================= */

    .gst-return-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 10px 15px;
        border-radius: 9px;

        font-size: 12px;
        font-weight: 800;

        white-space: nowrap;
    }

    .gst-return-blue .gst-return-action {
        background: #eff6ff;
        color: #2563eb;
    }

    .gst-return-purple .gst-return-action {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .gst-return-cyan .gst-return-action {
        background: #ecfeff;
        color: #0891b2;
    }

    .gst-return-action i {
        font-size: 14px;
        transition: transform .2s ease;
    }

    .gst-return:hover .gst-return-action i {
        transform: translateX(3px);
    }


    /* =========================================================
       FOOTER INFO
    ========================================================= */

    .gst-info {
        margin-top: 18px;
        padding: 13px 16px;
        border-radius: 11px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;

        display: flex;
        align-items: center;
        gap: 9px;

        color: #64748b;
        font-size: 12px;
    }

    .gst-info i {
        color: #64748b;
        font-size: 15px;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 900px) {

        .gst-business {
            align-items: flex-start;
            flex-direction: column;
        }

        .gst-meta {
            justify-content: flex-start;
            width: 100%;
        }

    }


    @media (max-width: 650px) {

        .gst-page {
            padding: 16px;
        }

        .gst-business {
            padding: 18px;
            border-radius: 14px;
        }

        .gst-business-left {
            align-items: flex-start;
        }

        .gst-avatar {
            width: 52px;
            height: 52px;
            flex-basis: 52px;
            border-radius: 13px;
            font-size: 16px;
        }

        .gst-business-title h1 {
            font-size: 18px;
        }

        .gst-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
        }

        .gst-meta-item {
            min-width: 0;
        }

        .gst-return {
            grid-template-columns: 48px minmax(0, 1fr);
            gap: 13px;
            padding: 15px;
        }

        .gst-return-icon {
            width: 48px;
            height: 48px;
            font-size: 19px;
        }

        .gst-return-description {
            display: none;
        }

        .gst-return-action {
            grid-column: 2;
            justify-self: start;
            margin-top: 2px;
        }

        .gst-section-head {
            margin-bottom: 12px;
        }

    }


    @media (max-width: 400px) {

        .gst-meta {
            grid-template-columns: 1fr;
        }

        .gst-return-title {
            font-size: 15px;
        }

    }

</style>


<div class="gst-page">

    <div class="gst-container">

        <!-- Back -->
        <a href="<?= site_url('tax/gst-parties') ?>" class="gst-back">
            <i class="bi bi-arrow-left"></i>
            Back to Party List
        </a>


        <!-- Business Header -->
        <div class="gst-business">

            <div class="gst-business-left">

                <div class="gst-avatar">
                    <?= esc($initials) ?>
                </div>

                <div class="gst-business-title">

                    <h1><?= $name ?></h1>

                    <p>
                        GSTIN:
                        <strong><?= $gstin ?></strong>
                        &nbsp; • &nbsp;
                        <?= esc($party['contact_name'] ?? 'Business Account') ?>
                    </p>

                </div>

            </div>


            <div class="gst-meta">

                <?php if ($financialYear !== ''): ?>
                    <div class="gst-meta-item">
                        <span class="gst-meta-label">Financial Year</span>
                        <span class="gst-meta-value">
                            <?= esc($financialYear) ?>
                        </span>
                    </div>
                <?php endif; ?>


                <?php if ($formattedReturnPeriod !== ''): ?>
                    <div class="gst-meta-item">
                        <span class="gst-meta-label">Return Period</span>
                        <span class="gst-meta-value">
                            <?= esc($formattedReturnPeriod) ?>
                        </span>
                    </div>
                <?php endif; ?>


                <div class="gst-meta-item">
                    <span class="gst-meta-label">State</span>
                    <span class="gst-meta-value">
                        <?= $state ?>
                    </span>
                </div>


                <div class="gst-meta-item">
                    <span class="gst-meta-label">GST Type</span>
                    <span class="gst-meta-value">
                        <?= esc($gstType) ?>
                    </span>
                </div>

            </div>

        </div>


        <!-- Section -->
        <div class="gst-section-head">

            <div>
                <h2>GST Returns</h2>
                <p>Select a return to continue filing or view its statement.</p>
            </div>

        </div>


        <!-- Return List -->
        <div class="gst-return-list">


            <!-- GSTR-1 -->
            <a
                href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr1') ?>"
                class="gst-return gst-return-blue"
            >

                <div class="gst-return-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>

                <div class="gst-return-content">

                    <div class="gst-return-title-row">

                        <span class="gst-return-title">
                            GSTR-1
                        </span>

                        <span class="gst-return-type">
                            OUTWARD SUPPLIES
                        </span>

                    </div>

                    <div class="gst-return-subtitle">
                        Sales & outward supply details
                    </div>

                    <div class="gst-return-description">
                        Report B2B, B2C, exports, credit/debit notes,
                        advances and other outward supply details.
                    </div>

                </div>

                <div class="gst-return-action">
                    Start Filing
                    <i class="bi bi-arrow-right"></i>
                </div>

            </a>


            <!-- GSTR-1A -->
            <a
                href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr1a') ?>"
                class="gst-return gst-return-blue"
            >

                <div class="gst-return-icon">
                    <i class="bi bi-file-earmark-plus"></i>
                </div>

                <div class="gst-return-content">

                    <div class="gst-return-title-row">

                        <span class="gst-return-title">GSTR-1A</span>

                        <span class="gst-return-type">ADDITIONAL OUTWARD SUPPLIES</span>

                    </div>

                    <div class="gst-return-subtitle">
                        Separate additional-supplies draft
                    </div>

                    <div class="gst-return-description">
                        Prepare a GSTR-1A draft using the shared outward-supplies tables.
                    </div>

                </div>

                <div class="gst-return-action">
                    Start Draft
                    <i class="bi bi-arrow-right"></i>
                </div>

            </a>


            <!-- GSTR-2B -->
            <a
                href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr2b') ?>"
                class="gst-return gst-return-purple"
            >

                <div class="gst-return-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <div class="gst-return-content">

                    <div class="gst-return-title-row">

                        <span class="gst-return-title">
                            GSTR-2B
                        </span>

                        <span class="gst-return-type">
                            INPUT TAX CREDIT
                        </span>

                    </div>

                    <div class="gst-return-subtitle">
                        Auto-generated ITC statement
                    </div>

                    <div class="gst-return-description">
                        View eligible Input Tax Credit based on
                        supplier filings for the selected tax period.
                    </div>

                </div>

                <div class="gst-return-action">
                    View Statement
                    <i class="bi bi-arrow-right"></i>
                </div>

            </a>


            <!-- GSTR-3B -->
            <a
                href="<?= site_url('tax/gst-return/' . esc($party['id']) . '/gstr3b') ?>"
                class="gst-return gst-return-cyan"
            >

                <div class="gst-return-icon">
                    <i class="bi bi-bar-chart-steps"></i>
                </div>

                <div class="gst-return-content">

                    <div class="gst-return-title-row">

                        <span class="gst-return-title">
                            GSTR-3B
                        </span>

                        <span class="gst-return-type">
                            SUMMARY RETURN
                        </span>

                    </div>

                    <div class="gst-return-subtitle">
                        Monthly tax summary
                    </div>

                    <div class="gst-return-description">
                        Declare outward taxable supplies, Input Tax Credit,
                        tax liability and net tax payable.
                    </div>

                </div>

                <div class="gst-return-action">
                    Start Filing
                    <i class="bi bi-arrow-right"></i>
                </div>

            </a>

        </div>


        <!-- Information -->
        <div class="gst-info">

            <i class="bi bi-info-circle"></i>

            <span>
                Select the appropriate return above to continue.
                Your GSTIN and selected return period will be used for filing.
            </span>

        </div>

    </div>

</div>