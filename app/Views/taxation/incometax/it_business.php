<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
       Mobile-first design tokens (kept consistent with previous pages)
       ========================= */
    :root {
        --ink: #0f172a;
        --ink-2: #162132;
        --muted: #475569;
        --bg: #fff;
        --bg-soft: #f7fbff;
        --brd: rgba(15, 23, 42, .10);
        --card: #fff;
        --shadow-1: 0 8px 18px rgba(2, 6, 23, .06);
        --shadow-2: 0 16px 34px rgba(2, 6, 23, .10);
        --r-12: 12px;
        --r-14: 14px;
        --r-16: 16px;
        --r-18: 18px;

        /* Brand gradients */
        --c1: #5b7cfa;
        --c2: #2aa0ff;
        /* blue */
        --p1: #8e2de2;
        --p2: #4a00e0;
        /* purple */
        --b1: #2193b0;
        --b2: #6dd5ed;
        /* blue teal */
        --g1: #56ab2f;
        --g2: #a8e063;
        /* green */
        --o1: #f7971e;
        --o2: #ffd200;
        /* orange */
        --t1: #11998e;
        --t2: #38ef7d;
        /* teal */
        --r1: #f85032;
        --r2: #e73827;
        /* red */

        --tbl-alt: #fbfdff;
        --chip: #eef6ff;
        --chip-brd: rgba(13, 110, 253, .18);
    }

    .section {
        padding: 1rem 0
    }

    @media(min-width:576px) {
        .section {
            padding: 1.25rem 0
        }
    }

    @media(min-width:992px) {
        .section {
            padding: 1.75rem 0
        }
    }

    .container {
        max-width: 1140px
    }

    /* ============ Hero (carry-over styling) ============ */
    .hero {
        position: relative;
        isolation: isolate;
        padding: 2rem 0 1.6rem;
        background:
            radial-gradient(900px 420px at 100% -8%, rgba(106, 17, 203, .14), transparent 60%),
            radial-gradient(800px 420px at -8% 110%, rgba(37, 117, 252, .12), transparent 60%),
            linear-gradient(180deg, #fff 0%, var(--bg-soft) 100%);
    }

    .badge-pill {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .44rem .78rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #eef4ff, #f7fbff);
        color: #355071;
        font-weight: 800;
        font-size: .92rem
    }

    .hero h1 {
        color: var(--ink-2);
        font-weight: 900;
        line-height: 1.1
    }

    .hero p {
        color: var(--muted);
        font-weight: 500
    }

    .btn-compare {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        border: 0;
        border-radius: var(--r-12);
        padding: .9rem 1.1rem;
        color: #fff;
        font-weight: 700;
        text-decoration: none !important;
        background-image: linear-gradient(135deg, var(--c1), var(--c2));
        box-shadow: 0 14px 26px rgba(42, 160, 255, .22);
        transition: transform .16s ease, filter .16s ease
    }

    .btn-compare:hover {
        transform: translateY(-2px);
        filter: brightness(1.05)
    }

    .badges .badge {
        background: #fff;
        color: #1e293b;
        border: 1px solid var(--brd);
        font-weight: 700
    }

    .illus {
        background: rgba(255, 255, 255, .92);
        border: 1px solid var(--brd);
        border-radius: var(--r-18);
        box-shadow: var(--shadow-2);
        padding: .8rem
    }

    /* ============ Section heads ============ */
    .head {
        text-align: center;
        margin-bottom: .9rem
    }

    .pre {
        display: inline-flex;
        gap: .45rem;
        align-items: center;
        padding: .38rem .66rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #eef4ff, #f7fbff);
        color: #375277;
        font-weight: 800;
        font-size: .92rem
    }

    .ttl {
        margin: .45rem 0 .2rem;
        color: #172234;
        font-weight: 900;
        font-size: clamp(1.3rem, 1.4vw + .9rem, 2rem)
    }

    .sub {
        color: var(--muted);
        margin: 0;
        font-weight: 500
    }

    /* ============ Cards / Tiles ============ */
    .grid {
        display: grid;
        gap: .85rem;
        grid-template-columns: 1fr
    }

    @media(min-width:576px) {
        .grid--2 {
            grid-template-columns: repeat(2, 1fr)
        }
    }

    @media(min-width:992px) {
        .grid--3 {
            grid-template-columns: repeat(3, 1fr)
        }
    }

    @media(min-width:1200px) {
        .grid--4 {
            grid-template-columns: repeat(4, 1fr)
        }
    }

    .card,
    .tile {
        background: var(--card);
        border: 1px solid var(--brd);
        border-radius: var(--r-14);
        padding: 1rem;
        box-shadow: var(--shadow-1)
    }

    .fx {
        display: flex;
        gap: .75rem;
        align-items: flex-start
    }

    .ico {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 20px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35)
    }

    .g-purple {
        background: linear-gradient(135deg, var(--p1), var(--p2))
    }

    .g-blue {
        background: linear-gradient(135deg, var(--b1), var(--b2))
    }

    .g-green {
        background: linear-gradient(135deg, var(--g1), var(--g2))
    }

    .g-orange {
        background: linear-gradient(135deg, var(--o1), var(--o2));
        color: #1f1f1f
    }

    .g-teal {
        background: linear-gradient(135deg, var(--t1), var(--t2))
    }

    .g-red {
        background: linear-gradient(135deg, var(--r1), var(--r2))
    }

    .card h6 {
        margin: 0;
        color: #142033;
        font-weight: 900
    }

    .card p {
        margin: .22rem 0 0;
        color: #516276;
        font-weight: 600
    }

    .tile h6 {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-weight: 900;
        color: var(--ink)
    }

    .badge-sm {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35)
    }

    .list {
        list-style: none;
        padding: 0;
        margin: 0
    }

    .list li {
        display: flex;
        gap: .55rem;
        align-items: flex-start;
        padding: .35rem 0;
        color: #41556d;
        font-weight: 600
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .34rem .6rem;
        border-radius: 999px;
        background: var(--chip);
        color: #18314f;
        border: 1px solid var(--chip-brd);
        font-weight: 700;
        font-size: .9rem
    }

    /* ============ Tables (mobile → stacked) ============ */
    .table-wrap {
        margin: 0 -.5rem
    }

    @media(min-width:576px) {
        .table-wrap {
            margin: 0
        }
    }

    .tbl {
        width: 100%;
        border: 0
    }

    .tbl thead {
        display: none
    }

    .tbl tr {
        display: block;
        background: #fff;
        border: 1px solid var(--brd);
        border-radius: var(--r-14);
        box-shadow: var(--shadow-1);
        margin: .6rem .5rem;
        overflow: hidden;
        animation: row-pop .5s ease both
    }

    .tbl td {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: .75rem;
        padding: .75rem .9rem;
        border-bottom: 1px solid var(--brd);
        background: var(--tbl-alt)
    }

    .tbl td:last-child {
        border-bottom: 0
    }

    .tbl td::before {
        content: attr(data-label);
        font-weight: 800;
        color: #0f172a;
        min-width: 42%
    }

    .tbl .tag {
        display: inline-block;
        padding: .22rem .5rem;
        border-radius: 999px;
        background: #e7f7ef;
        color: #0b5b2a;
        font-weight: 700;
        font-size: .8rem
    }

    .tbl .tag.warn {
        background: #fff3d4;
        color: #7a4b00
    }

    .tbl .tag.info {
        background: #e6f0ff;
        color: #114a9c
    }

    @keyframes row-pop {
        from {
            transform: translateY(8px);
            opacity: 0
        }

        to {
            transform: none;
            opacity: 1
        }
    }

    @media(min-width:576px) {
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch
        }

        .tbl {
            min-width: 980px;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid var(--brd);
            border-radius: var(--r-14);
            overflow: hidden
        }

        .tbl thead {
            display: table-header-group
        }

        .tbl tr {
            display: table-row;
            margin: 0;
            box-shadow: none;
            animation: none
        }

        .tbl th {
            padding: .85rem;
            background: linear-gradient(135deg, #e9f0ff, #f6fbff);
            color: #0f172a;
            font-weight: 900;
            border-bottom: 1px solid var(--brd)
        }

        .tbl td {
            display: table-cell;
            padding: .8rem;
            border-bottom: 1px solid var(--brd);
            background: #fff
        }

        .tbl tr:nth-child(odd) td {
            background: var(--tbl-alt)
        }

        .tbl tr:hover td {
            background: #eaf7ff
        }

        .tbl td::before {
            content: none
        }
    }

    /* ============ Accordion ============ */
    .accordion .accordion-item {
        border: 1px solid var(--brd);
        border-radius: var(--r-14);
        overflow: hidden;
        box-shadow: var(--shadow-1);
        margin-bottom: .6rem
    }

    .accordion .accordion-button {
        padding: 1rem
    }

    .accordion .accordion-button:not(.collapsed) {
        background: #eef6ff;
        color: #0f172a
    }

    .badge-round {
        width: 28px;
        height: 28px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35)
    }

    .fb-blue {
        background: linear-gradient(135deg, var(--b1), var(--b2))
    }

    .fb-vio {
        background: linear-gradient(135deg, var(--p1), var(--p2))
    }

    .fb-teal {
        background: linear-gradient(135deg, var(--t1), var(--t2))
    }

    .fb-ora {
        background: linear-gradient(135deg, var(--o1), var(--o2));
        color: #1f1f1f
    }

    .fb-red {
        background: linear-gradient(135deg, var(--r1), var(--r2))
    }

    /* ============ Form ============ */
    .inq {
        padding: 1.25rem 0
    }

    .inq-card {
        background: #fff;
        border: 1px solid var(--brd);
        border-radius: var(--r-18);
        padding: 1rem;
        box-shadow: var(--shadow-2)
    }

    .form-label {
        font-weight: 800;
        color: #0f172a
    }

    .form-control {
        border: 1px solid rgba(0, 0, 0, .12);
        border-radius: 12px;
        padding: .68rem .8rem;
        width: 100%
    }

    .form-control:focus {
        border-color: #6a11cb;
        box-shadow: none
    }

    .no-select {
        user-select: none;
        pointer-events: none;
        background: #f8fafc;
        color: #334155
    }

    .inq-card .btn-submit {
        -webkit-appearance: none;
        appearance: none;
        width: 100%;
        border: 0;
        border-radius: 12px;
        padding: 1rem 1.1rem;
        color: #fff;
        font-weight: 600;
        letter-spacing: .15px;
        font-size: 1rem;
        background-image: linear-gradient(135deg, var(--c1), var(--c2));
        box-shadow: 0 14px 26px rgba(42, 160, 255, .22);
        transition: transform .16s ease, filter .16s ease;
        text-decoration: none !important
    }

    .inq-card .btn-submit:hover {
        transform: translateY(-2px);
        filter: brightness(1.05)
    }

    .inq-card .btn-submit:active {
        transform: translateY(0);
        filter: brightness(.98)
    }

    /* ============ Reveal ============ */
    .reveal {
        opacity: 0;
        transform: translateY(14px)
    }

    .reveal.show {
        opacity: 1;
        transform: none;
        transition: .6s ease
    }

    @media(prefers-reduced-motion:reduce) {

        .reveal,
        .reveal.show {
            transition: none
        }
    }

    .mt-2 {
        margin-top: .5rem
    }

    .mt-3 {
        margin-top: .9rem
    }
</style>

<section class="hero section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-6">
                <span class="badge-pill"><i class="bi bi-briefcase"></i> Income Tax for Business / Profession</span>
                <h1 class="mt-2">ITR for Businesses & Professionals — robust, audit-ready</h1>
                <p class="mb-2">From presumptive (44AD/44ADA/44AE) to regular books with audits, we prepare
                    computations, align TDS/TCS, and e-file with clear workpapers & schedules.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#modes" class="btn-compare mt-1"><i class="bi bi-diagram-2"></i> Presumptive vs Regular</a>
                    <a href="#audit" class="btn-compare mt-1"><i class="bi bi-journal-check"></i> Audit & Due Dates</a>
                    <a href="#itrs" class="btn-compare mt-1"><i class="bi bi-file-earmark-text"></i> ITR Forms</a>
                    <a href="#faq" class="btn-compare mt-1"><i class="bi bi-question-circle"></i> FAQ</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-check me-1 text-success"></i> Law-aligned</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Quick e-file</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-primary"></i> CA-reviewed</span>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: ledger → calculator → audit stamp -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated business ITR illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#heroTopBiz)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Ledger card -->
                        <g transform="translate(36,78)">
                            <rect x="0" y="0" width="300" height="208" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,16)">
                                <rect x="0" y="0" width="120" height="24" rx="10" fill="url(#vioBiz)" />
                                <text x="12" y="16" font-size="12" fill="#fff" font-weight="800"
                                    font-family="Inter,system-ui">LEDGER</text>
                                <rect x="0" y="36" width="220" height="10" rx="5" fill="#dbe6f5" />
                                <rect x="0" y="54" width="240" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="72" width="180" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="90" width="260" height="10" rx="5" fill="#e6eefb" />
                            </g>
                        </g>

                        <!-- Calculator ring -->
                        <g transform="translate(360,106)">
                            <circle cx="60" cy="60" r="60" fill="#fff" stroke="rgba(15,23,42,.06)" />
                            <circle cx="60" cy="60" r="50" fill="none" stroke="url(#bluBiz)" stroke-width="14"
                                stroke-dasharray="360" stroke-dashoffset="360">
                                <animate attributeName="stroke-dashoffset" from="360" to="100" dur="1.4s" begin="0.2s"
                                    fill="freeze" />
                            </circle>
                            <text x="60" y="66" text-anchor="middle" font-size="16" font-weight="800"
                                font-family="Inter,system-ui" fill="#0f172a">P&L</text>
                        </g>

                        <!-- Audit stamp -->
                        <g transform="translate(516,40)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z"
                                fill="url(#glnBiz)" opacity=".95" />
                            <path d="M30 62 L50 82 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.1s" begin="0.8s"
                                    fill="freeze" />
                            </path>
                            <text x="20" y="116" font-size="12" font-weight="800" fill="#0f172a"
                                font-family="Inter,system-ui">AUDIT</text>
                        </g>

                        <!-- Progress bar -->
                        <g transform="translate(120,300)">
                            <rect x="0" y="0" width="420" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="0" y="0" width="0" height="10" rx="5" fill="url(#glnBiz)">
                                <animate attributeName="width" from="0" to="360" dur="1.2s" begin="0.9s"
                                    fill="freeze" />
                            </rect>
                            <text x="430" y="8" font-size="10" font-family="Inter,system-ui"
                                fill="#0f172a">E-VERIFY</text>
                        </g>

                        <defs>
                            <linearGradient id="heroTopBiz" x1="0" x2="1">
                                <stop offset="0%" stop-color="#eef2ff" />
                                <stop offset="100%" stop-color="#f7fbff" />
                            </linearGradient>
                            <linearGradient id="bluBiz" x1="0" x2="1">
                                <stop offset="0%" stop-color="#2193b0" />
                                <stop offset="100%" stop-color="#6dd5ed" />
                            </linearGradient>
                            <linearGradient id="vioBiz" x1="0" x2="1">
                                <stop offset="0%" stop-color="#8e2de2" />
                                <stop offset="100%" stop-color="#4a00e0" />
                            </linearGradient>
                            <linearGradient id="glnBiz" x1="0" x2="1">
                                <stop offset="0%" stop-color="#56ab2f" />
                                <stop offset="100%" stop-color="#a8e063" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Overview -->
<section class="section" id="overview">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-lightbulb"></i> Overview</span>
            <h2 class="ttl">Business/Professional ITR — what we cover</h2>
            <p class="sub">Choice of scheme, accurate books, compliant reports, and timely e-filing for AY 2025–26.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>Scheme Fitment</h6>
                        <p>Assess presumptive (44AD/44ADA/44AE) vs regular based on turnover, margins, and cash/digital
                            mix.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-journal-bookmark"></i></div>
                    <div>
                        <h6>Books & Audit</h6>
                        <p>Evaluate audit need & prepare report/tax schedules where applicable.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-patch-check-fill"></i></div>
                    <div>
                        <h6>ITR & E-Verify</h6>
                        <p>File the correct form (ITR-3/ITR-4/others) & e-verify with bank/OTP/DSC.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Presumptive vs Regular -->
<section class="section" id="modes">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-2"></i> Compare</span>
            <h2 class="ttl">Presumptive vs Regular — quick view</h2>
            <p class="sub">Pick based on turnover level, digital share, record-keeping and growth plans.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Aspect</th>
                        <th>Presumptive (44AD/44ADA/44AE)</th>
                        <th>Regular (Normal)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Aspect">Eligibility & Caps</td>
                        <td data-label="Presumptive">Businesses up to notified turnover limits; enhanced limits apply
                            where cash receipts are within a small % of total. Specified professions have separate
                            limits.</td>
                        <td data-label="Regular">All businesses/professions (no presumptive cap); mandatory if you don’t
                            meet presumptive conditions.</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Profit Declaration</td>
                        <td data-label="Presumptive">Declare a fixed % of turnover/receipts (e.g., typical 6%/8% for
                            44AD; 50% for 44ADA, model-specific for 44AE).</td>
                        <td data-label="Regular">Report actual profits as per books (P&L, Balance Sheet, schedules).
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Books & Audit</td>
                        <td data-label="Presumptive">Books/audit generally not required if conditions are met;
                            exceptions apply on opting out.</td>
                        <td data-label="Regular">Books compulsory; audit if turnover thresholds hit or other triggers
                            apply.</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Best For</td>
                        <td data-label="Presumptive">Simple ops, high digital share, lower documentation appetite.</td>
                        <td data-label="Regular">Growing businesses, credit-seeking entities, complex expenses/stock/TP.
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">ITR Form</td>
                        <td data-label="Presumptive">Typically ITR-4 (Sugam) for eligible resident individuals/HUFs &
                            certain firms (non-LLP).</td>
                        <td data-label="Regular">ITR-3 for individuals/HUFs with business/professional income on regular
                            basis.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Audit & Due Dates -->
<section class="section" id="audit">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-journal-check"></i> Audit & Dates</span>
            <h2 class="ttl">Tax audit triggers & compliance calendar — AY 2025–26</h2>
            <p class="sub">Know when audit applies and what’s due when.</p>
        </div>

        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-clipboard2-pulse"></i></div>
                    <div>
                        <h6>Audit Thresholds</h6>
                        <p>Audit generally at a base turnover threshold; relaxed to a higher threshold where cash
                            receipts & payments each stay within a small percentage of totals.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-calendar-week"></i></div>
                    <div>
                        <h6>TAR Due Date</h6>
                        <p>Tax audit report typically due about a month before the audit-case ITR due date.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <h6>ITR Windows</h6>
                        <p>Non-audit and audit cases have different original due dates; belated/revised returns are
                            generally allowed till end-December (AY window).</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="tile mt-3 reveal">
            <h6 class="mb-1"><span class="badge-sm g-purple"><i class="bi bi-megaphone"></i></span> Practical tip</h6>
            <p class="mb-0">Close books early and freeze trial balance; start bank/vendor confirmations and inventory
                counts well before the audit rush.</p>
        </div>
    </div>
</section>

<!-- ITR Forms -->
<section class="section" id="itrs">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-file-earmark-text"></i> ITR</span>
            <h2 class="ttl">Which ITR do I file?</h2>
            <p class="sub">We select the right form and map every schedule to your books.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-file-earmark-ruled"></i></span> ITR-3</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Individuals/HUFs with business/profession
                        income (regular books).</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Partners drawing remuneration/interest from
                        firm (as applicable).</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Supports capital gains, multiple house
                        property, foreign schedules, etc.</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-file-earmark-check"></i></span> ITR-4 (Sugam)</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Resident Individuals/HUFs & resident firms
                        (non-LLP) on presumptive basis within overall income limits.</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Not for LLPs/companies or where ineligible
                        incomes exceed limits.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Advantages & Risks -->
<section class="section" id="benefits">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hand-thumbs-up-fill"></i> Benefits</span>
            <h2 class="ttl">Advantages of timely, accurate filing</h2>
            <p class="sub">Better finance access, lower risk, cleaner growth.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-bank2"></i></div>
                    <div>
                        <h6>Credit & Tenders</h6>
                        <p>Filed ITRs & audited statements boost bankability & vendor onboarding.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h6>Lower Notice Risk</h6>
                        <p>Reconciled TDS/TCS, GST cross-checks and accurate 26AS/AIS mapping reduce mismatches.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Cash-flow Predictability</h6>
                        <p>Planned advance tax & optimized regime/presumptive choices avoid interest shocks.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="head mt-3">
            <span class="pre"><i class="bi bi-exclamation-octagon-fill"></i> If you don’t file</span>
            <h2 class="ttl">Disadvantages of not filing / late filing</h2>
            <p class="sub">Avoid penalties & operational blocks.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Fees / Interest / Penalties</h6>
                        <p>Late fee, interest on tax and potential audit-related penalties where applicable.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-clipboard2-x"></i></div>
                    <div>
                        <h6>Loss Carry-forward Hit</h6>
                        <p>Belated filing can restrict carry-forward of certain losses.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-building-x"></i></div>
                    <div>
                        <h6>Vendor/Bank Friction</h6>
                        <p>ITR gaps can affect loans, tenders, and marketplace onboarding.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Documents -->
<section class="section" id="docs">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Documents</span>
            <h2 class="ttl">Checklist to get started</h2>
            <p class="sub">Keep clear scans; match names & addresses across proofs.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-journals"></i></span> Business/Profession</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Trial balance, ledgers, sales/purchase
                        registers</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Bank statements, cash book, stock summary</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Fixed assets, depreciation details</li>
                    <li><i class="bi bi-check2-circle text-success"></i> TDS/TCS statements, Form 26AS/AIS</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-receipt-cutoff"></i></span> Statutory & Others</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> GST returns & reconciliation, e-way summaries (if registered)</li>
                    <li><i class="bi bi-dot"></i> Loan statements, bank confirmations</li>
                    <li><i class="bi bi-dot"></i> Agreements (rent, vendor, contracts), licenses</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="chip"><i class="bi bi-currency-exchange"></i> Advance Tax Planner</span>
                <span class="chip"><i class="bi bi-diagram-2"></i> Presumptive Eligibility</span>
                <span class="chip"><i class="bi bi-journal-check"></i> Audit Ready</span>
            </div>
            <p class="mb-0 text-secondary">We’ll tailor the computation & reports to your industry (trader, freelancer,
                doctor, CA/CS, transporter, etc.).</p>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-check"></i> Process</span>
            <h2 class="ttl">How we deliver your ITR</h2>
            <p class="sub">From scoping to e-verification — and after.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-clipboard2-data"></i></div>
                    <div>
                        <h6>1) Scoping</h6>
                        <p>Understand ops, revenue streams, cash/digital profile, and scheme choice.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-journal-richtext"></i></div>
                    <div>
                        <h6>2) Books & Proofs</h6>
                        <p>Clean ledgers, reconcile 26AS/AIS/TDS/TCS and GST returns.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-calculator"></i></div>
                    <div>
                        <h6>3) Computation</h6>
                        <p>Apply correct rates, deductions, depreciation & presumptive rules.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <h6>4) Audit / TAR</h6>
                        <p>Where applicable, finalize audit report with annexures & UDIN.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-cloud-upload"></i></div>
                    <div>
                        <h6>5) E-Filing</h6>
                        <p>Correct ITR schema, JSON validation & acknowledgements.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <h6>6) Post-Filing</h6>
                        <p>Respond to 143(1) adjustments, rectifications, and planning for next year.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEW: Deeper Compliance Add-ons -->
<section class="section" id="books-compliance">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-journal"></i> Books</span>
            <h2 class="ttl">Book-keeping standards that save time at audit</h2>
            <p class="sub">Small tweaks now avoid last-minute reconciliations.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-bank"></i></div>
                    <div>
                        <h6>Bank-First Posting</h6>
                        <p>Post from bank feeds; tag UPI/POS/PG references to invoice IDs for clean receivable trails.
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <h6>Inventory Controls</h6>
                        <p>Periodic stock-take, item masters with HSN, and costing method locked (FIFO/weighted avg).
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>Expense Proof Index</h6>
                        <p>Vendor-wise folders; annotate GSTIN, invoice date, tax breakup & payment mode for each bill.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="tds-tcs">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-3"></i> TDS/TCS</span>
            <h2 class="ttl">TDS/TCS hygiene to prevent credit mismatches</h2>
            <p class="sub">A few controls keep 26AS/AIS aligned with books.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-diagram-2-fill"></i></div>
                    <div>
                        <h6>Vendor PAN & Section</h6>
                        <p>Capture PAN, section & rate at onboarding; auto-calc threshold breaches.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-calendar2-check"></i></div>
                    <div>
                        <h6>Quarterly Recos</h6>
                        <p>Match booked TDS with Form 26Q/27Q/24Q & challans; chase short deductions.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon"></i></div>
                    <div>
                        <h6>Nil/Lower Certificates</h6>
                        <p>Track vendor lower-rate certificates; store copies and validity.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="depreciation">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-cpu"></i> Depreciation</span>
            <h2 class="ttl">Assets & depreciation — don’t leave benefits unclaimed</h2>
            <p class="sub">Consistent capitalisation policy + correct rates = fewer notices.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-hdd-network"></i></div>
                    <div>
                        <h6>FA Register</h6>
                        <p>Maintain acquisition dates, put-to-use proofs, component-wise breakup and location tags.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-recycle"></i></div>
                    <div>
                        <h6>Disposals</h6>
                        <p>Scrap/sale entries with supporting documents to avoid block-level discrepancies.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-lightning-charge"></i></div>
                    <div>
                        <h6>Additional Benefits</h6>
                        <p>Check eligibility for accelerated/additional allowances where notified.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="partners-firms-llp">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-people"></i> Firms & LLPs</span>
            <h2 class="ttl">Partner remuneration & interest — do it right</h2>
            <p class="sub">Draft deed clauses carefully and ensure book entries match clauses.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-cash-coin"></i></span> Remuneration</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Pay within deed limits and allowable slabs.
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Cross-check with partner ITRs for symmetry.
                    </li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-percent"></i></span> Interest on Capital</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Rate capped per law/deed; maintain capital/current account clarity.
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" id="gst-reco">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-arrow-left-right"></i> GST ↔ ITR</span>
            <h2 class="ttl">GST-ITR tie-out — fewer questions from both sides</h2>
            <p class="sub">Match revenue & ITC signals to prevent cross-portal inconsistencies.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-receipt-cutoff"></i></div>
                    <div>
                        <h6>Turnover Mapping</h6>
                        <p>Reconcile GSTR-1/3B turnover with books & ITR P&L, adjust for non-GST income.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-journal-check"></i></div>
                    <div>
                        <h6>ITC Controls</h6>
                        <p>Match 2B with purchase register; provide ageing for ineligible/blocked credits.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-truck-front"></i></div>
                    <div>
                        <h6>E-way Trail</h6>
                        <p>Keep movement documents & delivery challans for scrutiny support.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="turnover-cash">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-cash"></i> Cash vs Digital</span>
            <h2 class="ttl">Turnover & cash/digital mix — why it matters</h2>
            <p class="sub">Cash limits influence audit thresholds and presumptive eligibility.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-upc-scan"></i></span> Good Practice</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Tag receipts by mode: UPI, NEFT, cards, cash.
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Reconcile PG settlements & MDR with bank.</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-exclamation-circle"></i></span> Watch-outs</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Keep evidence for cash limits; avoid split entries to bypass
                        thresholds.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- NEW: Penalty Matrix -->
<section class="section" id="penalties">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-shield-exclamation"></i> Compliance</span>
            <h2 class="ttl">Penalties & non-compliance — typical scenarios</h2>
            <p class="sub">Indicative view; exact outcomes depend on facts and current circulars.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>What can happen</th>
                        <th>How we reduce risk</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Event">Late ITR (non-audit)</td>
                        <td data-label="What can happen">Late fee/interest; limits on loss carry-forward</td>
                        <td data-label="How we reduce risk">Early computation & challans; reminders</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-alarm"></i> Deadline</span></td>
                    </tr>
                    <tr>
                        <td data-label="Event">Late/Missing Audit</td>
                        <td data-label="What can happen">Audit-related penalties; enquiry risk</td>
                        <td data-label="How we reduce risk">Audit calendar, UDIN control, checklists</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-clipboard2-check"></i> Audit</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Event">TDS Mismatch</td>
                        <td data-label="What can happen">Credit shortfall; demand in 143(1)</td>
                        <td data-label="How we reduce risk">Quarterly reconciliation with 26AS/AIS</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-diagram-2"></i> TDS</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- NEW: KPIs -->
<section class="section" id="kpis">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-speedometer2"></i> KPIs</span>
            <h2 class="ttl">MIS ratios we can share with your banker</h2>
            <p class="sub">Because tax numbers should also tell your growth story.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-clipboard-data"></i></div>
                    <div>
                        <h6>Gross & Net Margins</h6>
                        <p>With variance vs previous year & industry notes.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <h6>DSO/DPO/Inventory Days</h6>
                        <p>Working capital profile to support credit lines.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Cash Conversion</h6>
                        <p>Operating cash vs EBITDA to demonstrate health.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions — business & professionals</h2>
            <p class="sub">Clear, practical answers with relatable icons.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-graph-up"></i></span> Can I opt 44AD this
                        year and switch later?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Frequent switching can restrict future presumptive eligibility due to
                        lock-in/exit rules. We evaluate long-term impact before choosing.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-person-workspace"></i></span> Is 44ADA
                        for all freelancers?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">44ADA covers specified professions (e.g., medical, legal, engineering,
                        accounting, technical consultancy, etc.) within notified limits.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-exclamation-triangle"></i></span> When is
                        tax audit mandatory?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Broadly, above the base turnover threshold or specific conditions.
                        Threshold can be higher where cash receipts & payments remain within a small percentage of
                        totals.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-file-earmark-text"></i></span> ITR-3 or
                        ITR-4 for me?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">ITR-4 is for eligible residents on presumptive basis within overall
                        income limits (non-LLP). Otherwise ITR-3 for regular books. We confirm from your facts.</div>
                </div>
            </div>

            <!-- Added FAQs with relatable icons -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa5">
                        <span class="badge-round fb-red me-2"><i class="bi bi-bug"></i></span> What if AIS shows income
                        I didn’t receive?
                    </button>
                </h2>
                <div id="fa5" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">We reconcile broker/bank statements with AIS; if it’s a reporting error,
                        we add an explanation and, where needed, seek correction from the reporting entity.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa6">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-cash-coin"></i></span> How do I plan
                        advance tax for erratic cashflows?
                    </button>
                </h2>
                <div id="fa6" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">We set conservative quarterly estimates and true-up with self-assessment
                        tax before filing to cap interest. Capital gains spikes get mid-quarter top-ups.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact form -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Tell us about your business/professional ITR</h2>
            <p class="sub">Share turnover band, digital % of receipts, presumptive preference, and any audits or TP.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/it-business-profession">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Income Tax - Business/Profession">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="full_name">Full Name / Firm</label>
                        <input id="full_name" type="text" name="full_name" class="form-control"
                            placeholder="Your name / firm name" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" type="email" name="email" class="form-control" placeholder="you@example.com"
                            required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="mobile">Mobile Number</label>
                        <input id="mobile" type="tel" name="mobile" class="form-control" placeholder="+91 XXXXX XXXXX"
                            required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="state">State</label>
                        <input id="state" type="text" name="state" class="form-control" placeholder="Your State / UT">
                    </div>
                    <div class="col-12">
                        <input type="text" class="form-control no-select" value="ITR — Business / Profession" readonly
                            tabindex="-1" aria-readonly="true" aria-label="ITR — Business / Profession">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Turnover & cash/digital %, presumptive (44AD/ADA/AE) or regular, GST registered (Y/N), audit last year (Y/N), special items (capital gains, foreign, TP)"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn-submit"><i class="bi bi-send-fill me-1"></i> Submit
                            Inquiry</button>
                    </div>
                </div>
            </form>
            <p class="mt-2 mb-0 small text-secondary">
                <i class="bi bi-shield-lock-fill me-1 text-primary"></i> We respect your privacy and will contact you
                only for this request.
            </p>
        </div>
    </div>
</section>

<script>
    /* Reveal on view */
    (function () {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window) || els.length === 0) {
            els.forEach(e => e.classList.add('show'));
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(ent => { if (ent.isIntersecting) { ent.target.classList.add('show'); io.unobserve(ent.target); } });
        }, { threshold: 0.12 });
        els.forEach(e => io.observe(e));
    })();
</script>