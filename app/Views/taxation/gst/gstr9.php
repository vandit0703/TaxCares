<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
       Mobile-first design tokens (same design system)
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

    /* ============ Hero (same style) ============ */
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

    /* ============ Grids & cards (same) ============ */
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

    /* ============ Tables (same) ============ */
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
            min-width: 900px;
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

    /* ============ Accordion (match) ============ */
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

    /* ============ Form (same) ============ */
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
                <span class="badge-pill"><i class="bi bi-journal-check"></i> GST Annual Return (GSTR-9)</span>
                <h1 class="mt-2">GSTR-9 — consolidate your year, reconcile cleanly, and close with confidence</h1>
                <p class="mb-2">We compile, reconcile and file your annual return with ledgers, ITC adjustments, and
                    variance notes—so your year-end is audit-ready.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#advantages" class="btn-compare mt-1"><i class="bi bi-hand-thumbs-up-fill"></i>
                        Advantages</a>
                    <a href="#who-must-file" class="btn-compare mt-1"><i class="bi bi-person-lines-fill"></i> Who Must
                        File</a>
                    <a href="#process" class="btn-compare mt-1"><i class="bi bi-list-check"></i> Process</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-primary"></i> Compliance-first</span>
                    <span class="badge"><i class="bi bi-bar-chart-line me-1 text-warning"></i> Reconciliation</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-success"></i> CA-reviewed</span>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: colorful, relatable (documents + charts + tick) -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated GSTR-9 illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#heroTop)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />
                        <!-- Left card -->
                        <g transform="translate(36,78)">
                            <rect x="0" y="0" width="320" height="214" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,16)">
                                <rect x="0" y="0" width="90" height="26" rx="10" fill="url(#vio)" />
                                <text x="12" y="18" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    font-weight="700">GSTR-9</text>
                                <rect x="0" y="40" width="230" height="10" rx="5" fill="#dbe6f5" />
                                <rect x="0" y="58" width="260" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="76" width="200" height="10" rx="5" fill="#e6eefb" />
                            </g>
                            <!-- Filing CTA -->
                            <g transform="translate(18,150)">
                                <rect x="0" y="0" width="128" height="30" rx="12" fill="url(#blu)" />
                                <text x="64" y="20" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    text-anchor="middle" font-weight="700">GENERATE</text>
                            </g>
                        </g>
                        <!-- Right circular progress + tick -->
                        <g transform="translate(420,110)">
                            <circle cx="60" cy="60" r="60" fill="#fff" stroke="rgba(15,23,42,.06)" />
                            <circle cx="60" cy="60" r="50" fill="none" stroke="url(#blu)" stroke-width="14"
                                stroke-dasharray="360" stroke-dashoffset="360">
                                <animate attributeName="stroke-dashoffset" from="360" to="60" dur="1.4s" fill="freeze"
                                    begin="0.2s" />
                            </circle>
                            <text x="60" y="66" font-size="18" text-anchor="middle" fill="#0f172a"
                                font-family="Inter,system-ui" font-weight="800">RECON</text>
                            <text x="60" y="88" font-size="11" text-anchor="middle" fill="#64748b"
                                font-family="Inter,system-ui">95% DONE</text>
                        </g>
                        <!-- Shield tick -->
                        <g transform="translate(520,32)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z" fill="url(#vio)"
                                opacity=".95" />
                            <path d="M26 62 L48 84 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.2s" begin="0.6s"
                                    fill="freeze" />
                            </path>
                        </g>
                        <!-- Bar chart animation -->
                        <g transform="translate(370,250)">
                            <rect x="0" y="0" width="200" height="70" rx="12" fill="#ffffff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="20" y="50" width="14" height="10" fill="url(#blu)">
                                <animate attributeName="y" from="60" to="30" dur="1s" fill="freeze" begin="0.4s" />
                                <animate attributeName="height" from="0" to="30" dur="1s" fill="freeze" begin="0.4s" />
                            </rect>
                            <rect x="60" y="50" width="14" height="10" fill="url(#vio)">
                                <animate attributeName="y" from="60" to="22" dur="1s" fill="freeze" begin="0.5s" />
                                <animate attributeName="height" from="0" to="38" dur="1s" fill="freeze" begin="0.5s" />
                            </rect>
                            <rect x="100" y="50" width="14" height="10" fill="url(#gln)">
                                <animate attributeName="y" from="60" to="15" dur="1s" fill="freeze" begin="0.6s" />
                                <animate attributeName="height" from="0" to="45" dur="1s" fill="freeze" begin="0.6s" />
                            </rect>
                            <rect x="140" y="50" width="14" height="10" fill="url(#orn)">
                                <animate attributeName="y" from="60" to="25" dur="1s" fill="freeze" begin="0.7s" />
                                <animate attributeName="height" from="0" to="35" dur="1s" fill="freeze" begin="0.7s" />
                            </rect>
                        </g>
                        <defs>
                            <linearGradient id="heroTop" x1="0" x2="1">
                                <stop offset="0%" stop-color="#eef2ff" />
                                <stop offset="100%" stop-color="#f7fbff" />
                            </linearGradient>
                            <linearGradient id="blu" x1="0" x2="1">
                                <stop offset="0%" stop-color="#2193b0" />
                                <stop offset="100%" stop-color="#6dd5ed" />
                            </linearGradient>
                            <linearGradient id="vio" x1="0" x2="1">
                                <stop offset="0%" stop-color="#8e2de2" />
                                <stop offset="100%" stop-color="#4a00e0" />
                            </linearGradient>
                            <linearGradient id="gln" x1="0" x2="1">
                                <stop offset="0%" stop-color="#56ab2f" />
                                <stop offset="100%" stop-color="#a8e063" />
                            </linearGradient>
                            <linearGradient id="orn" x1="0" x2="1">
                                <stop offset="0%" stop-color="#f7971e" />
                                <stop offset="100%" stop-color="#ffd200" />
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
            <h2 class="ttl">What is GSTR-9?</h2>
            <p class="sub">An annual summary of the financial year’s outward & inward supplies, taxes paid, ITC
                availed/reversed, and reconciliations against monthly/quarterly returns.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-2"></i></div>
                    <div>
                        <h6>Year Consolidation</h6>
                        <p>Brings together GSTR-1, GSTR-3B, ledgers & books into one report.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>ITC Hygiene</h6>
                        <p>Validates credits (eligible, ineligible, reversals) with clear break-up.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>Audit Trail</h6>
                        <p>Variance notes & working papers make you audit/assessment-ready.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Who must file & 9 vs 9C -->
<section class="section" id="who-must-file">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-person-lines-fill"></i> Applicability</span>
            <h2 class="ttl">Who must file GSTR-9? What about GSTR-9C?</h2>
            <p class="sub">Most regular taxpayers must file GSTR-9. GSTR-9C is a reconciliation statement/certification
                based on turnover criteria.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-ui-checks-grid"></i></span> GSTR-9 — typically
                    required for</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Regular taxpayers (excluding certain categories
                        as notified)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Multiple registrations (state-wise) — file per
                        GSTIN</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Nil operations? Nil GSTR-9 (subject to rules)
                    </li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-journal-medical"></i></span> GSTR-9C — reconciliation
                    statement</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Turnover-based applicability and certification norms</li>
                    <li><i class="bi bi-dot"></i> Recon between audited financials and annual return</li>
                    <li><i class="bi bi-dot"></i> Report reasons for variances & additional liabilities, if any</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Exact applicability, exemptions and formats may be notified year-to-year. We confirm your
                scenario before kickoff.</span>
        </div>
    </div>
</section>

<!-- Advantages of filing GSTR-9 -->
<section class="section" id="advantages">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hand-thumbs-up-fill"></i> Benefits</span>
            <h2 class="ttl">Advantages of filing the annual return on time</h2>
            <p class="sub">It’s not just a formality—it cleans your year-end picture and reduces future pain.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <h6>Clean Closure</h6>
                        <p>Consolidates 1/3B with books; fewer queries later.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <h6>Better Analytics</h6>
                        <p>Year-at-a-glance for sales, ITC, liabilities & refunds.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>ITC Discipline</h6>
                        <p>Validates reversals & blocks; avoids surprise outflows.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-people"></i></div>
                    <div>
                        <h6>Stakeholder Trust</h6>
                        <p>Banks, buyers & auditors prefer timely compliance.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h6>Lower Risk</h6>
                        <p>Correct classification/RCM/HSN reconciled at year-end.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-archive"></i></div>
                    <div>
                        <h6>Ready Records</h6>
                        <p>Organised workings help during assessments or audits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Disadvantages of NOT filing GSTR-9 -->
<section class="section" id="risks-not-filing">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-slash-circle-fill"></i> Risks</span>
            <h2 class="ttl">Disadvantages of not filing annual GST return</h2>
            <p class="sub">Skipping the annual close creates recurring headaches across finance, tax and operations.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon-fill"></i></div>
                    <div>
                        <h6>Late Fees/Interest</h6>
                        <p>Statutory late fees and potential interest on liabilities discovered later.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-envelope-exclamation"></i></div>
                    <div>
                        <h6>Notices & Scrutiny</h6>
                        <p>Higher chance of queries on classification, RCM and ITC sections.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>Unreconciled ITC</h6>
                        <p>Carry forward of errors → reversals, cash outflows in next year.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Refund Delays</h6>
                        <p>Refunds/claims may face delays without clean annual mapping.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-people-x"></i></div>
                    <div>
                        <h6>Stakeholder Friction</h6>
                        <p>Auditors, banks and enterprise buyers may flag compliance risk.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <h6>Time-Bar Issues</h6>
                        <p>Missed windows to correct/declare can lock problems into the record.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Fallen behind? We prepare a catch-up plan: compute late fees/interest, reconcile gaps,
                and file with variance notes.</span>
        </div>
    </div>
</section>

<!-- Prep Checklist -->
<section class="section" id="checklist">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Checklist</span>
            <h2 class="ttl">Documents & data needed for GSTR-9</h2>
            <p class="sub">Neat inputs = faster filing. Keep clear exports from accounting/ERP.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-receipt"></i></span> Sales & Liability</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Year-wise GSTR-1/3B summary & amendments</li>
                    <li><i class="bi bi-check2-circle text-success"></i> E-invoice/e-way bill summary (if applicable)
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Debit/Credit notes & rate/HSN break-ups</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-arrow-left-right"></i></span> Purchases & ITC</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> 2A/2B annual summary; ineligible/blocked
                        credits</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Reversal workings (Rule 37/42/43) &
                        re-availment</li>
                    <li><i class="bi bi-check2-circle text-success"></i> RCM liabilities with paid challans & ITC claim
                    </li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="chip"><i class="bi bi-qr-code"></i> E-invoice</span>
                <span class="chip"><i class="bi bi-truck"></i> E-way Bill</span>
                <span class="chip"><i class="bi bi-buildings"></i> Multi-state</span>
                <span class="chip"><i class="bi bi-globe"></i> Exports/SEZ</span>
            </div>
            <p class="mb-0 text-secondary">We tailor the annual return to these nuances and attach variance notes where
                needed.</p>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-check"></i> Process</span>
            <h2 class="ttl">How we prepare & file your GSTR-9</h2>
            <p class="sub">Consistency across books ↔ 1/3B ↔ ledgers with variance memos where required.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-cloud-arrow-up"></i></div>
                    <div>
                        <h6>Data Intake</h6>
                        <p>Collect annual exports from books, 1/3B, 2A/2B, e-invoice/e-way.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-sliders2"></i></div>
                    <div>
                        <h6>Reconciliation</h6>
                        <p>Map turnover, tax rates, HSN, POS, RCM & ITC to remove gaps.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-clipboard2-data"></i></div>
                    <div>
                        <h6>Working Papers</h6>
                        <p>ITC eligibility/reversals, interest/late fees, differential tax if any.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-envelope-check"></i></div>
                    <div>
                        <h6>Client Sign-off</h6>
                        <p>Share draft GSTR-9 with annexures & variance notes.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <h6>Filing</h6>
                        <p>Generate challans (if needed) and file; share ARN & copies.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-file-earmark-ruled"></i></div>
                    <div>
                        <h6>Archive</h6>
                        <p>Deliver zipped working papers & ledgers for future audits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Tables: GSTR-9 Sections (UI only quick view) -->
<section class="section" id="sections">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-table"></i> Sections</span>
            <h2 class="ttl">What GSTR-9 typically covers</h2>
            <p class="sub">High-level snapshot of disclosures to expect in the annual return.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Part</th>
                        <th>Area</th>
                        <th>Examples</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Part">I</td>
                        <td data-label="Area">Basic Details</td>
                        <td data-label="Examples">FY, GSTIN, Legal/Trade name</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-info-circle"></i> Info</span></td>
                    </tr>
                    <tr>
                        <td data-label="Part">II</td>
                        <td data-label="Area">Outward Supplies</td>
                        <td data-label="Examples">B2B/B2C/Exports/SEZ/Exempt/Nil</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-upload"></i> Sales</span></td>
                    </tr>
                    <tr>
                        <td data-label="Part">III</td>
                        <td data-label="Area">ITC Details</td>
                        <td data-label="Examples">Input, Capital goods, Reversals</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-arrow-left-right"></i> ITC</span></td>
                    </tr>
                    <tr>
                        <td data-label="Part">IV</td>
                        <td data-label="Area">Tax Paid</td>
                        <td data-label="Examples">IGST/CGST/SGST/Cess & interest</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-cash-coin"></i> Payment</span></td>
                    </tr>
                    <tr>
                        <td data-label="Part">V & VI</td>
                        <td data-label="Area">Previous FY adjustments & other info</td>
                        <td data-label="Examples">Amendments, demands, refunds</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-repeat"></i> Amend</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- =========================
     ADDED VALUE CONTENT (kept design/style; content appended)
     ========================= -->

<!-- HSN & Rate Summary -->
<section class="section" id="hsn-summary">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-qr-code-scan"></i> HSN</span>
            <h2 class="ttl">HSN & rate summary expectations</h2>
            <p class="sub">Accurate classification reduces disputes and improves analytics.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-123"></i></div>
                    <div>
                        <h6>Top HSN Coverage</h6>
                        <p>List top goods/services HSN with taxable value & tax split.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-filter-circle"></i></div>
                    <div>
                        <h6>Rate Buckets</h6>
                        <p>Break down 0/5/12/18/28% to match tariffs & returns trail.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-ui-checks"></i></div>
                    <div>
                        <h6>Common Pitfalls</h6>
                        <p>Wrong HSN length, mixed SAC/HSN, or missed cess mapping.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Top 10 Reconciliation Checks -->
<section class="section" id="recon-checks">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bug-fill"></i> Reconciliation</span>
            <h2 class="ttl">Top 10 checks we run before filing</h2>
            <p class="sub">Prevents last-minute surprises and keeps audit notes short.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-check2-square"></i></span> Sales & Liability</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Books vs GSTR-1 (turnover, notes, exports/SEZ)</li>
                    <li><i class="bi bi-dot"></i> GSTR-1 vs 3B (taxable value & tax by rate)</li>
                    <li><i class="bi bi-dot"></i> Reverse charge outward & POS consistency</li>
                    <li><i class="bi bi-dot"></i> E-invoice/e-way vs 1/3B coverage</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-purple"><i class="bi bi-arrow-left-right"></i></span> ITC & Ledgers</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> 2B annual vs books (GSTIN wise)</li>
                    <li><i class="bi bi-dot"></i> Blocked/ineligible, Rule 42/43 workings</li>
                    <li><i class="bi bi-dot"></i> RCM paid & ITC claimed – proof in ledgers</li>
                    <li><i class="bi bi-dot"></i> Electronic ledgers (cash/credit/liability) match</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Industry Nuances -->
<section class="section" id="industry-notes">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-building"></i> Industries</span>
            <h2 class="ttl">Industry-specific nuances we consider</h2>
            <p class="sub">Because one size rarely fits all.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-bag"></i></div>
                    <div>
                        <h6>Retail/e-commerce</h6>
                        <p>TCS (GSTR-8) alignment, returns/replacements, offers & coupons.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-hdd-network"></i></div>
                    <div>
                        <h6>SaaS/Services</h6>
                        <p>Place of supply, OIDAR considerations, cross-border B2B/B2C.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-truck-front"></i></div>
                    <div>
                        <h6>Manufacturing</h6>
                        <p>Job-work, scrap, consumption vs production, e-way thresholds.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Penalties Matrix (UI only) -->
<section class="section" id="penalties-matrix">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-exclamation-triangle"></i> Penalties</span>
            <h2 class="ttl">Non-compliance impact — quick matrix</h2>
            <p class="sub">Indicative; actuals depend on notifications and facts of the case.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Scenario</th>
                        <th>Impact</th>
                        <th>Mitigation</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Scenario">Late GSTR-9</td>
                        <td data-label="Impact">Late fees + possible interest</td>
                        <td data-label="Mitigation">Compute & pay; file with variance notes</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-alarm"></i> Time-bound</span></td>
                    </tr>
                    <tr>
                        <td data-label="Scenario">ITC misreport</td>
                        <td data-label="Impact">Reversal + interest; future credit impact</td>
                        <td data-label="Mitigation">Reconcile 2B, apply Rule 42/43, document</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-shield-lock"></i> Controls</span></td>
                    </tr>
                    <tr>
                        <td data-label="Scenario">HSN/POS errors</td>
                        <td data-label="Impact">Scrutiny & demands possible</td>
                        <td data-label="Mitigation">HSN audit, POS mapping, SOPs</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-clipboard2-check"></i>
                                Review</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Deliverables -->
<section class="section" id="deliverables">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-box-seam"></i> Deliverables</span>
            <h2 class="ttl">What you receive from us</h2>
            <p class="sub">A tidy package that makes future audits simpler.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-file-earmark-text"></i></div>
                    <div>
                        <h6>Filed Copies</h6>
                        <p>GSTR-9 PDF/JSON and ARN acknowledgements per GSTIN.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-journals"></i></div>
                    <div>
                        <h6>Working Papers</h6>
                        <p>Recons (books↔1/3B↔2B), HSN, ITC blocks & reversals.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-archive-fill"></i></div>
                    <div>
                        <h6>Zip Archive</h6>
                        <p>All annexures & ledgers neatly indexed for your records.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ with relatable icons -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions</h2>
            <p class="sub">Answering what most businesses ask at year-end.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-calendar2-event"></i></span>
                        When is GSTR-9 due and can it be extended?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">The department notifies due dates each year; extensions may be
                        announced. We’ll track notifications and plan your timeline accordingly.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-clipboard2-data"></i></span>
                        Do I need GSTR-9C as well?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">GSTR-9C depends on turnover thresholds and certification rules for the
                        FY. We’ll confirm applicability and arrange certification if needed.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-pencil-square"></i></span>
                        Can I correct mistakes of earlier months in GSTR-9?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">GSTR-9 is a summary. Many corrections must be made within specified
                        windows in regular returns. We document variances and guide permissible adjustments.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-exclamation-triangle"></i></span>
                        What happens if I skip the annual return?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Expect late fees/interest, more scrutiny, and unresolved ITC/RCM issues
                        carrying into the next FY. We recommend closing the year with a reconciled GSTR-9.</div>
                </div>
            </div>
            <!-- Added extra FAQs with relatable icons -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa5">
                        <span class="badge-round fb-red me-2"><i class="bi bi-qr-code-scan"></i></span>
                        Is HSN summary mandatory for all taxpayers?
                    </button>
                </h2>
                <div id="fa5" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">HSN disclosures depend on turnover thresholds and yearly instructions.
                        We compile a rate & HSN-wise summary from your books to meet the year’s requirement.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa6">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-cloud-download"></i></span>
                        Can you work directly with my ERP/Tally/Zoho?
                    </button>
                </h2>
                <div id="fa6" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes. We provide import templates and SOPs to extract yearly summaries
                        safely, minimizing manual edits and ensuring repeatability next year.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact form (UI only) -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Need help with GSTR-9 / 9C?</h2>
            <p class="sub">Tell us your FY, turnover, e-invoice status and states—we’ll share a checklist & plan.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/gstr-9">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="GSTR-9 Annual Return">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="full_name">Full Name</label>
                        <input id="full_name" type="text" name="full_name" class="form-control"
                            placeholder="Your full name" required>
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
                        <input type="text" class="form-control no-select" value="GSTR-9 Annual Return" readonly
                            tabindex="-1" aria-readonly="true" aria-label="GSTR-9 Annual Return">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Share FY, turnover, QRMP/monthly, e-invoice, and any pending notices"></textarea>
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
    /* Reveal on view (same behavior) */
    (function () {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window) || els.length === 0) {
            els.forEach(e => e.classList.add('show'));
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(ent => {
                if (ent.isIntersecting) { ent.target.classList.add('show'); io.unobserve(ent.target); }
            });
        }, { threshold: 0.12 });
        els.forEach(e => io.observe(e));
    })();
</script>