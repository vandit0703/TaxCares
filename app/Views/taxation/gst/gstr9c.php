<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
       Mobile-first design tokens (consistent with previous pages)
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

    /* ============ Hero (same design) ============ */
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

    /* ============ Tables (stack to cards on mobile) ============ */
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
                <span class="badge-pill"><i class="bi bi-shield-check"></i> GST Audit (GSTR-9C)</span>
                <h1 class="mt-2">GSTR-9C — independent reconciliation that makes your numbers bulletproof</h1>
                <p class="mb-2">We prepare and certify the reconciliation between your audited financials and annual
                    return, document variances, and help you close the year risk-smart.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#advantages" class="btn-compare mt-1"><i class="bi bi-hand-thumbs-up-fill"></i>
                        Advantages</a>
                    <a href="#applicability" class="btn-compare mt-1"><i class="bi bi-person-lines-fill"></i>
                        Applicability</a>
                    <a href="#process" class="btn-compare mt-1"><i class="bi bi-list-check"></i> Process</a>
                    <a href="#risks" class="btn-compare mt-1"><i class="bi bi-exclamation-triangle"></i> Risks if
                        Skipped</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-award-fill me-1 text-success"></i> CA-led</span>
                    <span class="badge"><i class="bi bi-bug me-1 text-danger"></i> Variance-tested</span>
                    <span class="badge"><i class="bi bi-archive me-1 text-primary"></i> Audit-ready pack</span>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: Shield + Ledger + Recon lines -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated GSTR-9C illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#topBar)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Ledger card -->
                        <g transform="translate(36,78)">
                            <rect x="0" y="0" width="300" height="214" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,16)">
                                <rect x="0" y="0" width="112" height="26" rx="10" fill="url(#vio)" />
                                <text x="10" y="18" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    font-weight="700">AUDITED P&L</text>
                                <rect x="0" y="40" width="220" height="10" rx="5" fill="#dbe6f5" />
                                <rect x="0" y="58" width="250" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="76" width="200" height="10" rx="5" fill="#e6eefb" />
                            </g>
                            <g transform="translate(18,150)">
                                <rect x="0" y="0" width="128" height="30" rx="12" fill="url(#blu)" />
                                <text x="64" y="20" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    text-anchor="middle" font-weight="700">IMPORT</text>
                            </g>
                        </g>

                        <!-- Annual return card -->
                        <g transform="translate(340,78)">
                            <rect x="0" y="0" width="300" height="214" rx="16" fill="#ffffff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,16)">
                                <rect x="0" y="0" width="92" height="26" rx="10" fill="url(#gln)" />
                                <text x="10" y="18" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    font-weight="700">GSTR-9</text>
                                <rect x="0" y="40" width="230" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="58" width="190" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="76" width="250" height="10" rx="5" fill="#dbe6f5" />
                            </g>
                            <g transform="translate(18,150)">
                                <rect x="0" y="0" width="148" height="30" rx="12" fill="url(#orn)" />
                                <text x="74" y="20" font-family="Inter,system-ui" font-size="12" fill="#1f2937"
                                    text-anchor="middle" font-weight="800">GENERATE 9C</text>
                            </g>
                        </g>

                        <!-- Animated recon lines -->
                        <g transform="translate(336,140)">
                            <path d="M0 10 C40 10, 40 50, 80 50" fill="none" stroke="url(#blu)" stroke-width="4"
                                stroke-linecap="round">
                                <animate attributeName="stroke-dasharray" values="0 200;200 0" dur="1.1s" begin="0.4s"
                                    fill="freeze" />
                            </path>
                            <path d="M0 40 C40 40, 40 0, 80 0" fill="none" stroke="url(#vio)" stroke-width="4"
                                stroke-linecap="round">
                                <animate attributeName="stroke-dasharray" values="0 200;200 0" dur="1.1s" begin="0.6s"
                                    fill="freeze" />
                            </path>
                        </g>

                        <!-- Shield tick -->
                        <g transform="translate(510,24)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z" fill="url(#vio)"
                                opacity=".95" />
                            <path d="M26 62 L48 84 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.2s" begin="0.8s"
                                    fill="freeze" />
                            </path>
                        </g>

                        <defs>
                            <linearGradient id="topBar" x1="0" x2="1">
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
            <h2 class="ttl">What is GSTR-9C?</h2>
            <p class="sub">A reconciliation statement that compares figures declared in GSTR-9 with the audited
                financial statements for the FY. It highlights variances and proposes additional tax where applicable.
            </p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-2"></i></div>
                    <div>
                        <h6>Books ↔ Returns Bridge</h6>
                        <p>Turnover, taxable value, tax paid & ITC mapped across sources.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>ITC Reasonability</h6>
                        <p>Eligible vs ineligible credits, reversals, RCM alignment & timing.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>Certification</h6>
                        <p>Independent attestation with notes, annexures and recommendations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Applicability -->
<section class="section" id="applicability">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-person-lines-fill"></i> Applicability</span>
            <h2 class="ttl">Who needs GSTR-9C?</h2>
            <p class="sub">9C applicability depends on turnover thresholds and notifications for the FY. We confirm your
                status before kickoff.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-ui-checks-grid"></i></span> Typically required when
                </h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Turnover crosses the notified limit for the FY
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> You have multiple registrations (file per
                        GSTIN)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Complex transactions (cross-charges, ISD, RCM
                        heavy)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-journal-medical"></i></span> Not typically required
                    for</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Taxpayers notified as exempt for the FY</li>
                    <li><i class="bi bi-dot"></i> Cancelled businesses with specific relaxations</li>
                    <li><i class="bi bi-dot"></i> Nil operations (subject to FY instructions)</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">We’ll verify threshold computation (PAN-level aggregation, exclusions/inclusions) and
                documentation before proceeding.</span>
        </div>
    </div>
</section>

<!-- Advantages -->
<section class="section" id="advantages">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hand-thumbs-up-fill"></i> Benefits</span>
            <h2 class="ttl">Advantages of completing GSTR-9C diligently</h2>
            <p class="sub">A robust 9C reduces the probability and cost of future disputes.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h6>Risk Containment</h6>
                        <p>Issues surfaced and addressed before scrutiny begins.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <h6>Reliable Analytics</h6>
                        <p>Turnover/ITC validated, enabling better decisions next FY.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-people"></i></div>
                    <div>
                        <h6>Stakeholder Comfort</h6>
                        <p>Banks, boards and partners trust certified reconciliations.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-tools"></i></div>
                    <div>
                        <h6>Process SOPs</h6>
                        <p>We leave behind checklists to keep monthly filings clean.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <h6>Compliance Assurance</h6>
                        <p>Correct RCM/HSN/POS mapping reduces future liabilities.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-archive"></i></div>
                    <div>
                        <h6>Audit-ready Records</h6>
                        <p>Working papers & annexures ready for assessments.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Risks of NOT doing 9C when applicable -->
<section class="section" id="risks">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-slash-circle-fill"></i> Risks</span>
            <h2 class="ttl">Disadvantages of not filing GSTR-9C (when applicable)</h2>
            <p class="sub">Skipping mandated 9C invites penalties and prolonged uncertainty.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon-fill"></i></div>
                    <div>
                        <h6>Late Fees/Interest</h6>
                        <p>Statutory consequences and potential interest on gaps found later.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-ora g-orange"><i class="bi bi-envelope-exclamation"></i></div>
                    <div>
                        <h6>Notices & Demands</h6>
                        <p>Higher chance of demands arising from un-reconciled variances.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>Mismatch Chain</h6>
                        <p>Books↔1/3B↔2B inconsistencies spill into subsequent years.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Funding/Deal Friction</h6>
                        <p>Due diligence flags; banks/investors demand explanations.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-people-x"></i></div>
                    <div>
                        <h6>Buyer/Supplier Trust</h6>
                        <p>Enterprise counterparties may restrict exposure or credit.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <h6>Time-bar Issues</h6>
                        <p>Missed windows to correct/declare; higher remediation cost later.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What 9C covers -->
<section class="section" id="sections">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-table"></i> Sections</span>
            <h2 class="ttl">What GSTR-9C typically reconciles</h2>
            <p class="sub">High-level view; exact format can vary by FY notification.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Area</th>
                        <th>Examples</th>
                        <th>Key Control</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Area">Turnover</td>
                        <td data-label="Examples">Books turnover vs GSTR-9 taxable value</td>
                        <td data-label="Key Control">Rate/HSN bucketisation, notes & exemptions</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-graph-up-arrow"></i> Sales</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Area">Tax Paid</td>
                        <td data-label="Examples">IGST/CGST/SGST/Cess & interest</td>
                        <td data-label="Key Control">3B mapping; challan trail & ledgers</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-cash-coin"></i> Payment</span></td>
                    </tr>
                    <tr>
                        <td data-label="Area">Input Tax Credit</td>
                        <td data-label="Examples">Eligible, ineligible, reversals, re-availment</td>
                        <td data-label="Key Control">Rule 42/43, 2B annual summary & vendor match</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-arrow-left-right"></i> ITC</span></td>
                    </tr>
                    <tr>
                        <td data-label="Area">Demands/Refunds</td>
                        <td data-label="Examples">Outstanding demands, refunds claimed/received</td>
                        <td data-label="Key Control">Ledger match & agency correspondence</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-receipt"></i> D/R</span></td>
                    </tr>
                    <tr>
                        <td data-label="Area">Other Disclosures</td>
                        <td data-label="Examples">HSN, RCM, POS, adjustments</td>
                        <td data-label="Key Control">Checklists & SOP sign-offs</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-clipboard2-check"></i> Review</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Checklist -->
<section class="section" id="checklist">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Checklist</span>
            <h2 class="ttl">Documents & data needed for 9C</h2>
            <p class="sub">Clean inputs accelerate the certification.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-journals"></i></span> Financials & Returns</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Audited FS (P&L, Balance Sheet, Notes)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> GSTR-9 copy (final or draft) & monthly 1/3B
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Electronic ledgers (cash/credit/liability)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-arrow-left-right"></i></span> ITC & Tax Trail</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> 2A/2B annual summary, vendor-wise exceptions
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> RCM challans & ITC re-availment proofs</li>
                    <li><i class="bi bi-check2-circle text-success"></i> HSN/rate summary; credit/debit notes mapping
                    </li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="chip"><i class="bi bi-qr-code"></i> E-invoice</span>
                <span class="chip"><i class="bi bi-truck"></i> E-way Bill</span>
                <span class="chip"><i class="bi bi-diagram-3"></i> Cross-charge/ISD</span>
                <span class="chip"><i class="bi bi-globe"></i> Exports/SEZ</span>
            </div>
            <p class="mb-0 text-secondary">We tailor reconciliations to these features and include variance notes as
                needed.</p>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-check"></i> Process</span>
            <h2 class="ttl">How we prepare & certify your GSTR-9C</h2>
            <p class="sub">Independent review with documented controls and approvals.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-cloud-arrow-up"></i></div>
                    <div>
                        <h6>Data Intake</h6>
                        <p>Pull books, returns, ledgers; define reconcillation scope & timelines.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-sliders2"></i></div>
                    <div>
                        <h6>Bridge Mapping</h6>
                        <p>Books ↔ 1/3B ↔ 9 and ITC/RCM mapping with drill-downs.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-clipboard2-data"></i></div>
                    <div>
                        <h6>Variance Notes</h6>
                        <p>Document rate/HSN, POS, credit notes, reversals & rationale.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-people-check"></i></div>
                    <div>
                        <h6>Management Sign-off</h6>
                        <p>Review draft reconciliations & liabilities (if any) for approval.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <h6>Certification</h6>
                        <p>Issue certified 9C and file as per portal requirements.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-archive-fill"></i></div>
                    <div>
                        <h6>Archive & Handover</h6>
                        <p>Provide working papers, ledgers and SOPs for next FY.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recon checks -->
<section class="section" id="recon-checks">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bug-fill"></i> Reconciliation</span>
            <h2 class="ttl">Core checks we perform</h2>
            <p class="sub">Covers both value & tax components, with evidence references.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-graph-up-arrow"></i></span> Turnover & Tax</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Books vs 1 vs 3B vs 9 by rate & HSN</li>
                    <li><i class="bi bi-dot"></i> Supplies without GST (exempt/nil/SEZ)</li>
                    <li><i class="bi bi-dot"></i> POS consistency & inter-state vs intra-state</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-purple"><i class="bi bi-arrow-left-right"></i></span> ITC & RCM</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> 2B annual vs books; vendor-wise gaps</li>
                    <li><i class="bi bi-dot"></i> Blocked/ineligible credits; Rule 42/43</li>
                    <li><i class="bi bi-dot"></i> RCM paid ↔ ITC claimed evidence trail</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Industry notes -->
<section class="section" id="industry-notes">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-building"></i> Industries</span>
            <h2 class="ttl">Nuances we consider by industry</h2>
            <p class="sub">Sector-specific patterns inform our tests and notes.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-bag"></i></div>
                    <div>
                        <h6>Retail & Marketplaces</h6>
                        <p>TCS (GSTR-8), returns/replacements, discounts & coupons impact.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-hdd-network"></i></div>
                    <div>
                        <h6>IT/ITeS & SaaS</h6>
                        <p>OIDAR & place of supply, export LUT/BRC, foreign currency mapping.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-truck-front"></i></div>
                    <div>
                        <h6>Manufacturing</h6>
                        <p>Job-work challans, scrap, consumption vs production, e-way thresholds.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Deliverables -->
<section class="section" id="deliverables">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-box-seam"></i> Deliverables</span>
            <h2 class="ttl">What you receive</h2>
            <p class="sub">Neatly indexed and ready for future reference.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-file-earmark-text"></i></div>
                    <div>
                        <h6>Certified 9C</h6>
                        <p>Filed copy with ARN and certification pages.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-journals"></i></div>
                    <div>
                        <h6>Working Papers</h6>
                        <p>Recons, rate/HSN checks, ITC exceptions, management notes.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-archive-fill"></i></div>
                    <div>
                        <h6>Evidence Pack</h6>
                        <p>Ledgers, challans, vendor lists, and SOPs for monthly hygiene.</p>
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
            <p class="sub">Practical clarifications we’re asked most.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-calendar2-event"></i></span>
                        When is GSTR-9C due?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">9C is generally due along with/after GSTR-9 as per notifications for the
                        FY. We track updates and align your plan to the notified timeline.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-clipboard2-data"></i></span>
                        Can you coordinate with our statutory auditor?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes. We share reconciliations, notes and evidence with your statutory
                        team and incorporate their observations into the final 9C pack.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-pencil-square"></i></span>
                        Can earlier mistakes be corrected in 9C?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">9C reports differences and may recommend additional liability. Many
                        corrections must be made within specified windows in monthly returns; we guide compliant
                        options.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-exclamation-triangle"></i></span>
                        What happens if we skip 9C though applicable?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Expect late fees/interest and greater scrutiny. Un-reconciled positions
                        may lead to future demands and complications in audits or funding rounds.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa5">
                        <span class="badge-round fb-red me-2"><i class="bi bi-qr-code-scan"></i></span>
                        Is HSN-wise reporting necessary in 9C?
                    </button>
                </h2>
                <div id="fa5" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">9C references your GSTR-9 disclosures. If the FY requires HSN summary in
                        9, we reflect and test it within 9C reconciliations and notes.</div>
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
            <h2 class="ttl">Need help with GSTR-9C?</h2>
            <p class="sub">Share your FY, turnover, registrations and ERP. We’ll send a tailored checklist & plan.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/gstr-9c-audit">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="GSTR-9C Audit">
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
                        <input type="text" class="form-control no-select" value="GSTR-9C Audit / Reconciliation"
                            readonly tabindex="-1" aria-readonly="true" aria-label="GSTR-9C Audit / Reconciliation">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Share FY, turnover, registrations, ERP, e-invoice/e-way, and any pending notices"></textarea>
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
    /* Reveal on view (same behavior as other pages) */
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
</script>9