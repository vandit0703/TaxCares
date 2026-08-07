<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
       Mobile-first design tokens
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

    /* ============ Hero ============ */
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

    /* ============ Grids & cards ============ */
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

    /* ============ Colorful tables → stacked cards on phones ============ */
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
            min-width: 760px;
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
        padding: .68rem .8rem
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

    /* ============ FAQ & reveal ============ */
    .accordion .accordion-item {
        border: 1px solid var(--brd);
        border-radius: var(--r-14);
        overflow: hidden;
        box-shadow: var(--shadow-1)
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
                <span class="badge-pill"><i class="bi bi-receipt"></i> GST Registration</span>
                <h1 class="mt-2">GST Registration — fast, compliant, bank-ready</h1>
                <p class="mb-2">We handle eligibility, forms, state-wise documentation, and officer clarifications. Get
                    a clean GSTIN with invoice & return guidance from day one.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#advantages" class="btn-compare mt-1"><i class="bi bi-hand-thumbs-up-fill"></i>
                        Advantages</a>
                    <a href="#comparison" class="btn-compare mt-1"><i class="bi bi-columns-gap"></i> Compare Types</a>
                    <a href="#fees-timeline" class="btn-compare mt-1"><i class="bi bi-cash-coin"></i> Fees &
                        Timeline</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-primary"></i> Govt-compliant</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Quick filing</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-success"></i> CA-reviewed</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated illustration -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated GST registration illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#top)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />
                        <g transform="translate(40,80)">
                            <rect x="0" y="0" width="320" height="210" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(20,18)">
                                <rect x="0" y="0" width="80" height="26" rx="10" fill="url(#vio)" />
                                <text x="16" y="18" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    font-weight="700">GST</text>
                                <rect x="0" y="40" width="220" height="10" rx="5" fill="#dbe6f5" />
                                <rect x="0" y="58" width="260" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="76" width="200" height="10" rx="5" fill="#e6eefb" />
                            </g>
                            <g transform="translate(20,140)">
                                <rect x="0" y="0" width="120" height="30" rx="12" fill="url(#blu)" />
                                <text x="60" y="20" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    text-anchor="middle" font-weight="700">SUBMIT</text>
                            </g>
                        </g>
                        <g transform="translate(420,110)">
                            <circle cx="60" cy="60" r="60" fill="#fff" stroke="rgba(15,23,42,.06)" />
                            <circle cx="60" cy="60" r="50" fill="none" stroke="url(#blu)" stroke-width="14"
                                stroke-dasharray="360" stroke-dashoffset="360">
                                <animate attributeName="stroke-dashoffset" from="360" to="60" dur="1.4s" fill="freeze"
                                    begin="0.2s" />
                            </circle>
                            <g transform="translate(150,10)">
                                <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z"
                                    fill="url(#vio)" opacity=".95" />
                                <path d="M26 62 L48 84 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.2s"
                                        begin="0.6s" fill="freeze" />
                                </path>
                            </g>
                        </g>
                        <defs>
                            <linearGradient id="top" x1="0" x2="1">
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
            <h2 class="ttl">What is GST registration?</h2>
            <p class="sub">A centralised indirect tax enrollment that enables lawful collection of GST, input tax credit
                (ITC) claim, and inter-state supplies on a single GSTIN.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-upc-scan"></i></div>
                    <div>
                        <h6>Single GSTIN</h6>
                        <p>Operate across channels (retail, B2B, online) under one registration per state.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>ITC Flow</h6>
                        <p>Claim/set-off eligible taxes on purchases against your output tax.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-layers"></i></div>
                    <div>
                        <h6>Unified Returns</h6>
                        <p>Upload invoices, report outward/inward supplies, and pay tax online.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits -->
<section class="section" id="advantages">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hand-thumbs-up-fill"></i> Benefits</span>
            <h2 class="ttl">Advantages of getting a GSTIN</h2>
            <p class="sub">Growth, credibility, and smoother B2B operations—backed by eligibility to claim ITC.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-bag-check-fill"></i></div>
                    <div>
                        <h6>Nationwide Selling</h6>
                        <p>Sell inter-state and on marketplaces with compliant invoicing & e-way bills.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-collection-fill"></i></div>
                    <div>
                        <h6>ITC Eligibility</h6>
                        <p>Offset input taxes on purchases, improving margins and cash flow discipline.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-building-check"></i></div>
                    <div>
                        <h6>Vendor Preference</h6>
                        <p>Most B2B buyers prefer GST-compliant vendors for seamless credit flow.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-clipboard2-check-fill"></i></div>
                    <div>
                        <h6>Tender Readiness</h6>
                        <p>Required for government tenders, corporate empanelments & exports schemes.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Bank & PG Trust</h6>
                        <p>Strengthens KYC for current accounts, payment gateways and credit lines.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-shield-lock-fill"></i></div>
                    <div>
                        <h6>Lower Risk Flags</h6>
                        <p>Proper filings reduce chances of portal blocks, ITC mismatches & notices.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- REPLACED SECTION: Disadvantages of NOT getting GST (when required) -->
<section class="section" id="no-gst-disadvantages">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-slash-circle-fill"></i> If You Don’t Register</span>
            <h2 class="ttl">Disadvantages of not getting GST (when required)</h2>
            <p class="sub">Skipping GST where it’s applicable can limit growth and invite compliance pain. Here’s what
                you miss or risk.</p>
        </div>

        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-emoji-frown-fill"></i></div>
                    <div>
                        <h6>No ITC Chain</h6>
                        <p>Buyers can’t claim input tax credit on your invoices—hurts B2B demand and pricing power.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-bag-x-fill"></i></div>
                    <div>
                        <h6>Marketplace Access</h6>
                        <p>Onboarding to major e-commerce platforms, payment gateways, and larger vendors is often
                            blocked.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-compass-fill"></i></div>
                    <div>
                        <h6>Inter-State Limits</h6>
                        <p>Restrictions on inter-state supplies of goods/services; expansion plans hit a ceiling.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-bank2"></i></div>
                    <div>
                        <h6>Weaker KYC</h6>
                        <p>Banking/PG approvals and business credit lines are harder without a GSTIN profile.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-briefcase-fill"></i></div>
                    <div>
                        <h6>Tenders & B2B</h6>
                        <p>Govt/corporate tenders generally mandate GST; many B2B buyers avoid non-GST suppliers.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-shield-exclamation"></i></div>
                    <div>
                        <h6>Compliance Exposure</h6>
                        <p>Risk of notices, back-dated tax with interest, and penalties if liable but unregistered.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="tile mt-3 reveal">
            <h6 class="mb-1"><span class="badge-sm g-blue"><i class="bi bi-coin"></i></span> Hidden costs without GST
            </h6>
            <ul class="list">
                <li><i class="bi bi-dot"></i> Higher effective procurement cost—no ITC on inputs, services, logistics.
                </li>
                <li><i class="bi bi-dot"></i> Price disadvantage vs GST-registered competitors in B2B negotiations.</li>
                <li><i class="bi bi-dot"></i> No access to export refunds/LUT workflows; limits global channels.</li>
                <li><i class="bi bi-dot"></i> “Bill of supply” constraints; many enterprise clients need tax invoices.
                </li>
            </ul>
            <p class="mt-2 text-secondary mb-0">
                <i class="bi bi-info-circle"></i> If your turnover is below threshold and you sell locally B2C only,
                voluntary GST is optional.
                We’ll validate your specific case during scoping.
            </p>
        </div>
    </div>
</section>

<!-- Types -->
<section class="section" id="types">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bounding-box-circles"></i> Types</span>
            <h2 class="ttl">Common GST registration types</h2>
            <p class="sub">Pick the mode that matches your business model and turnover profile.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-briefcase-fill"></i></div>
                    <div>
                        <h6>Regular (Normal)</h6>
                        <p>Standard ITC-enabled registration for goods/services suppliers.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-clipboard2-pulse-fill"></i></div>
                    <div>
                        <h6>Composition</h6>
                        <p>Lower compliance & tax on turnover; no ITC & subject to limits/conditions.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-pin-map-fill"></i></div>
                    <div>
                        <h6>Casual / NRTP</h6>
                        <p>Temporary/inter-state fairs & non-resident taxable persons.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-2-fill"></i></div>
                    <div>
                        <h6>ISD</h6>
                        <p>Input Service Distributor for head office credit allocation.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <h6>TDS/TCS</h6>
                        <p>Govt deductors & e-commerce operators for tax deduction/collection.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-globe2"></i></div>
                    <div>
                        <h6>OIDAR</h6>
                        <p>Online services from abroad to Indian customers—special rules apply.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Eligibility -->
<section class="section" id="eligibility">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-clipboard-check-fill"></i> Eligibility</span>
            <h2 class="ttl">Who must register?</h2>
            <p class="sub">General cues; we’ll confirm your exact requirement as per latest notifications.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-rocket-takeoff"></i></span> Mandatory triggers</h6>
                <ul class="list">
                    <li><i class="bi bi-check-circle-fill text-success"></i> Turnover beyond applicable threshold for
                        your state/category</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Inter-state taxable supplies of goods (with
                        notified exceptions)</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> E-commerce sellers / marketplace onboarding
                    </li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Casual/temporary businesses & NRTPs</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Reverse charge liabilities in certain
                        sectors</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-ui-checks-grid"></i></span> Good-to-have cases</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> B2B focus with clients demanding GST invoices & ITC pass-through</li>
                    <li><i class="bi bi-dot"></i> Planned scale-up across states or exports/refunds</li>
                    <li><i class="bi bi-dot"></i> Need for better banking/PG KYC profile</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Thresholds & special conditions vary by state/category and are updated periodically.
                We’ll validate your exact position during scoping.</span>
        </div>
    </div>
</section>

<!-- Regular vs Composition -->
<section class="section" id="comparison">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-columns-gap"></i> Compare</span>
            <h2 class="ttl">Regular vs Composition — quick view</h2>
            <p class="sub">Pick based on margins, buyer profile (B2B vs B2C), and compliance appetite.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Aspect</th>
                        <th>Regular</th>
                        <th>Composition</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Aspect">ITC (Input Credit)</td>
                        <td data-label="Regular"><span class="tag"><i class="bi bi-check2"></i> Allowed (subject to
                                rules)</span></td>
                        <td data-label="Composition"><span class="tag warn"><i class="bi bi-x"></i> Not allowed</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Invoicing</td>
                        <td data-label="Regular">Tax invoice with GST breakup & HSN/SAC</td>
                        <td data-label="Composition">Bill of supply (no tax shown)</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Returns Rhythm</td>
                        <td data-label="Regular">GSTR-1 + 3B (monthly/QRMP)</td>
                        <td data-label="Composition">CMP-08 quarterly + GSTR-4 annual</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Best For</td>
                        <td data-label="Regular">B2B, higher margins, ITC-heavy sectors</td>
                        <td data-label="Composition">B2C with small turnovers & low ITC</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Constraints</td>
                        <td data-label="Regular">Higher compliance effort</td>
                        <td data-label="Composition">Turnover cap, no inter-state supplies of goods (generally)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-check"></i> Process</span>
            <h2 class="ttl">How we get your GSTIN</h2>
            <p class="sub">Indicative timeline—subject to portal load & officer queries.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Step</th>
                        <th>What happens</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Day">0–1</td>
                        <td data-label="Step">Eligibility & Scoping</td>
                        <td data-label="What happens">Map your supplies, channels, states, and choose the right
                            registration type.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-info-circle-fill"></i>
                                Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">1–3</td>
                        <td data-label="Step">KYC & Drafts</td>
                        <td data-label="What happens">Collect KYC; prepare authorisations, deed/COI, office proofs &
                            bank docs.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-pencil-square"></i> Draft</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">3–5</td>
                        <td data-label="Step">Portal Filing</td>
                        <td data-label="What happens">File application; ARN generated; respond to clarifications
                            promptly.</td>
                        <td data-label="Status"><span class="tag warn"><i class="bi bi-clock-history"></i> Varies</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Day">Varies</td>
                        <td data-label="Step">Verification</td>
                        <td data-label="What happens">Site verification / video KYC in some jurisdictions.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-eye"></i> Check</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">After approval</td>
                        <td data-label="Step">GSTIN & Onboarding</td>
                        <td data-label="What happens">GSTIN issued; we share invoice format, HSN/SAC, e-way bill &
                            returns calendar.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-patch-check-fill"></i> Approved</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Documents -->
<section class="section" id="documents">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Documents</span>
            <h2 class="ttl">Checklist to get started</h2>
            <p class="sub">Keep clear scans; ensure name/address consistency across all proofs.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-person-badge-fill"></i></span> Promoters & Entity</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> PAN, Aadhaar/Passport; photo & specimen
                        signature</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Constitution proof (Deed/COI/LLP Agreement)
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Authorisation letter/board resolution</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Existing tax registrations (if any)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-geo-alt-fill"></i></span> Office & Banking</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> Office proof: recent utility + Rent
                        Agreement/Title + Owner NOC</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Cancelled cheque / bank letter</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Website/storefront screenshots (if online)</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Additional for NRTP/Casual (advance deposit)
                    </li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="chip"><i class="bi bi-bag"></i> E-commerce sellers</span>
                <span class="chip"><i class="bi bi-truck"></i> Inter-state supplies</span>
                <span class="chip"><i class="bi bi-buildings"></i> Multi-state branches</span>
                <span class="chip"><i class="bi bi-globe"></i> OIDAR/exports</span>
            </div>
            <p class="mb-0 text-secondary">Special rules apply for the above. We’ll tailor the application accordingly.
            </p>
        </div>
    </div>
</section>

<!-- Fees & Timelines -->
<section class="section" id="fees-timeline">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-cash-coin"></i> Cost & Time</span>
            <h2 class="ttl">Our fees & indicative timeline</h2>
            <p class="sub">Transparent pricing. Timelines depend on portal load & officer verification.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-receipt-cutoff"></i></div>
                    <div>
                        <h6>Professional Fee</h6>
                        <p>Covers consultation, filing, clarifications & onboarding pack.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-bank2"></i></div>
                    <div>
                        <h6>Govt. Charges</h6>
                        <p>No govt fee for registration in most cases; special cases vary.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <h6>Timeline</h6>
                        <p>Typically a few working days post-filing; varies with checks.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">We’ll share an exact quote and plan after eligibility scoping and document review.</span>
        </div>
    </div>
</section>

<!-- Returns Calendar -->
<section class="section" id="returns">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-check"></i> Calendar</span>
            <h2 class="ttl">GST returns snapshot</h2>
            <p class="sub">Filing frequency depends on your scheme and turnover. We’ll set this up during onboarding.
            </p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Form</th>
                        <th>Purpose</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Period">Monthly/Quarterly</td>
                        <td data-label="Form">GSTR-1</td>
                        <td data-label="Purpose">Outward supplies (invoice upload & amendments)</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-upload"></i> Sales</span></td>
                    </tr>
                    <tr>
                        <td data-label="Period">Monthly</td>
                        <td data-label="Form">GSTR-3B</td>
                        <td data-label="Purpose">Summary return with tax payment & ITC claim</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-cash-coin"></i> Payment</span></td>
                    </tr>
                    <tr>
                        <td data-label="Period">Quarterly</td>
                        <td data-label="Form">CMP-08</td>
                        <td data-label="Purpose">Composition scheme tax payment</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-clipboard2-pulse"></i> Comp.</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Period">Annual</td>
                        <td data-label="Form">GSTR-9/9C</td>
                        <td data-label="Purpose">Annual return & reconciliation (where applicable)</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-clipboard2-check"></i> Year-end</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Applicability/thresholds and due dates vary by category and updates. We’ll confirm your
                exact rhythm during onboarding.</span>
        </div>
    </div>
</section>

<!-- Compliance Guardrails -->
<section class="section" id="penalties">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-shield-exclamation"></i> Compliance</span>
            <h2 class="ttl">Penalties & non-compliance risks</h2>
            <p class="sub">Avoid avoidable costs with on-time filings and accurate disclosures.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-exclamation-triangle-fill"></i></span> Common risks
                </h6>
                <ul class="list">
                    <li><i class="bi bi-x-octagon text-danger"></i> Late fees & interest on delayed returns & payments
                    </li>
                    <li><i class="bi bi-x-octagon text-danger"></i> E-way bill blocking due to default</li>
                    <li><i class="bi bi-x-octagon text-danger"></i> ITC reversal on vendor mismatch/2B issues</li>
                    <li><i class="bi bi-x-octagon text-danger"></i> Notices for incorrect HSN/POS/RCM</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-check2-circle"></i></span> Our guardrails</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Filing reminders & calendar setup</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Vendor compliance checks & 2A/2B match</li>
                    <li><i class="bi bi-check2-circle text-success"></i> SOPs for credit notes, RCM & POS</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Pre-filing review & anomaly flags</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- State-wise Nuances -->
<section class="section" id="state-nuance">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-geo-fill"></i> Nuances</span>
            <h2 class="ttl">State-wise nuances & officer objections</h2>
            <p class="sub">We pre-empt typical queries with crisp documentation.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-door-open-fill"></i></div>
                    <div>
                        <h6>Place of Business</h6>
                        <p>Rent/ownership proof, recent utility & NOC to avoid address objections.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-window-sidebar"></i></div>
                    <div>
                        <h6>Photo/Signage</h6>
                        <p>Exterior/interior photos or video KYC; signage in firm name if asked.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-globe2"></i></div>
                    <div>
                        <h6>Online Stores</h6>
                        <p>Website/screenshots, marketplace letters & product listings if relevant.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-wallet-fill"></i></div>
                    <div>
                        <h6>Bank Proofs</h6>
                        <p>Cancelled cheque/bank letter with entity name & address alignment.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-ui-checks"></i></div>
                    <div>
                        <h6>Authorisation</h6>
                        <p>Correct board resolution/authorisation for signatory and DSC/eVC.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-clipboard2-x-fill"></i></div>
                    <div>
                        <h6>Mismatch Fixes</h6>
                        <p>Name/DOB/address mismatches across KYC handled with affidavits where needed.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Post-Registration Setup -->
<section class="section" id="setup">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-rocket-takeoff"></i> Go Live</span>
            <h2 class="ttl">Post-registration essentials</h2>
            <p class="sub">Practical steps to start invoicing and claiming ITC correctly.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-receipt-cutoff"></i></div>
                    <div>
                        <h6>Invoice Format</h6>
                        <p>GSTIN, invoice series, HSN/SAC, place of supply, tax breakup.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-distribute-horizontal"></i></div>
                    <div>
                        <h6>HSN/SAC</h6>
                        <p>Use correct classification to ensure ITC eligibility & rate mapping.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-truck-front"></i></div>
                    <div>
                        <h6>E-way Bill</h6>
                        <p>Enable e-way portal; train staff on movement rules & thresholds.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <h6>Returns Rhythm</h6>
                        <p>Monthly/quarterly cycles, interest/late fee guardrails, recon.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h6>ITC Controls</h6>
                        <p>Vendor compliance checks, 2A/2B matching, time limits.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-ban"></i></div>
                    <div>
                        <h6>Common Pitfalls</h6>
                        <p>Wrong POS, missed RCM, unreported credit notes, non-filing holds.</p>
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
            <h2 class="ttl">Common questions</h2>
            <p class="sub">Clear answers to help you decide confidently.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-graph-up"></i></span> Do I need GST if I
                        sell online?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">E-commerce selling often requires GST registration and TCS flow through
                        the marketplace. We’ll confirm based on your category and state.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-pin-map"></i></span> One GSTIN for all
                        India?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Registration is state-wise. If you have places of business in multiple
                        states, you may need separate GSTINs.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-arrow-repeat"></i></span> Can I switch to
                        Composition later?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Switching is allowed subject to eligibility, timelines, and conditions.
                        We’ll evaluate your turnover mix and margins.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-exclamation-triangle"></i></span> What if
                        I miss returns?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Late fees/interest may apply and portal restrictions can kick in (e.g.,
                        e-way bill block). We set reminders and reconcile 2A/2B to avoid slippage.</div>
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
            <h2 class="ttl">Tell us about your GST requirement</h2>
            <p class="sub">Share your state, activity (goods/services), and channels (retail/B2B/online). We’ll reply
                with an exact checklist & timelines.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/gst-registration">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="GST Registration">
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
                        <input type="text" class="form-control no-select" value="GST Registration" readonly
                            tabindex="-1" aria-readonly="true" aria-label="GST Registration">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Tell us your business model, channels, and preferred filing cycle"></textarea>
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
        if (!('IntersectionObserver' in window) || els.length === 0) { els.forEach(e => e.classList.add('show')); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(ent => { if (ent.isIntersecting) { ent.target.classList.add('show'); io.unobserve(ent.target); } });
        }, { threshold: 0.12 });
        els.forEach(e => io.observe(e));
    })();
</script>