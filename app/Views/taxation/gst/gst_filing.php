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

        /* Brand gradients (unchanged) */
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
        background: radial-gradient(900px 420px at 100% -8%, rgba(106, 17, 203, .14), transparent 60%),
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
            min-width: 860px;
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

    /* ============ Accordion (match previous pages) ============ */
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

    /* Badge rounds for FAQ icons (match previous pages) */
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
                <span class="badge-pill"><i class="bi bi-receipt-cutoff"></i> GST Filing</span>
                <h1 class="mt-2">GST Filing — accurate returns, clean ITC, audit-ready</h1>
                <p class="mb-2">We prepare & file your returns with 2A/2B reconciliation, error checks, and a clear
                    payment plan—no last-minute panic.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#advantages-filing" class="btn-compare mt-1"><i class="bi bi-hand-thumbs-up-fill"></i>
                        Advantages</a>
                    <a href="#returns-types" class="btn-compare mt-1"><i class="bi bi-diagram-2"></i> Return Types</a>
                    <a href="#calendar" class="btn-compare mt-1"><i class="bi bi-calendar-week"></i> Calendar</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-primary"></i> Compliance-first</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Fast turnaround</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-success"></i> CA-reviewed</span>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated GST filing illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#top)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />
                        <g transform="translate(36,78)">
                            <rect x="0" y="0" width="330" height="214" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,16)">
                                <rect x="0" y="0" width="100" height="26" rx="10" fill="url(#vio)" />
                                <text x="14" y="18" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    font-weight="700">GSTR-3B</text>
                                <rect x="0" y="42" width="240" height="10" rx="5" fill="#dbe6f5" />
                                <rect x="0" y="60" width="270" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="78" width="210" height="10" rx="5" fill="#e6eefb" />
                            </g>
                            <g transform="translate(18,152)">
                                <rect x="0" y="0" width="130" height="30" rx="12" fill="url(#blu)" />
                                <text x="65" y="20" font-family="Inter,system-ui" font-size="12" fill="#fff"
                                    text-anchor="middle" font-weight="700">FILE NOW</text>
                            </g>
                        </g>
                        <g transform="translate(420,110)">
                            <circle cx="60" cy="60" r="60" fill="#fff" stroke="rgba(15,23,42,.06)" />
                            <circle cx="60" cy="60" r="50" fill="none" stroke="url(#blu)" stroke-width="14"
                                stroke-dasharray="360" stroke-dashoffset="360">
                                <animate attributeName="stroke-dashoffset" from="360" to="80" dur="1.4s" fill="freeze"
                                    begin="0.2s" />
                            </circle>
                            <text x="60" y="66" font-size="18" text-anchor="middle" fill="#0f172a"
                                font-family="Inter,system-ui" font-weight="800">2B 92%</text>
                            <text x="60" y="88" font-size="11" text-anchor="middle" fill="#64748b"
                                font-family="Inter,system-ui">MATCHED</text>
                        </g>
                        <g transform="translate(520,32)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z" fill="url(#vio)"
                                opacity=".95" />
                            <path d="M26 62 L48 84 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.2s" begin="0.6s"
                                    fill="freeze" />
                            </path>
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
            <h2 class="ttl">What is GST filing?</h2>
            <p class="sub">Periodic reporting of outward/inward supplies, tax liability and ITC via prescribed returns
                with online payment & reconciliation.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-2"></i></div>
                    <div>
                        <h6>Return Stack</h6>
                        <p>GSTR-1, IFF, PMT-06 (QRMP), GSTR-3B, GSTR-9/9C, CMP-08/GSTR-4 (composition).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>ITC Discipline</h6>
                        <p>Claim only eligible credits matched with GSTR-2B and within time limits.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <h6>Audit-ready</h6>
                        <p>Consistent trail: books ↔ 1/3B ↔ 2A/2B ↔ e-invoice/e-way to avoid notices.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Advantages of Filing -->
<section class="section" id="advantages-filing">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hand-thumbs-up-fill"></i> Benefits</span>
            <h2 class="ttl">Advantages of timely GST filing</h2>
            <p class="sub">Strong vendor trust, clean ITC, and smooth operations—month after month.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Faster ITC Flow</h6>
                        <p>Customers get credit on time; fewer payment holds & escalations.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>Lower Risk Flags</h6>
                        <p>Avoid e-way bill blocks, interest, and late fees from slippages.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <h6>Working Capital</h6>
                        <p>Planned challans (PMT-06/3B) stabilize monthly cash outflows.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-people"></i></div>
                    <div>
                        <h6>Vendor Confidence</h6>
                        <p>2B matching improves your score with enterprise buyers.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>Refund Readiness</h6>
                        <p>Clean trail speeds export/IGST refunds & department queries.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-shield-lock-fill"></i></div>
                    <div>
                        <h6>Audit Comfort</h6>
                        <p>Consistent 1↔3B↔2B reconciliation reduces scrutiny and notices.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Disadvantages of NOT filing -->
<section class="section" id="disadvantages-not-filing">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-slash-circle-fill"></i> Risks</span>
            <h2 class="ttl">Disadvantages of not filing GST</h2>
            <p class="sub">Skipping or delaying returns hurts growth and creates compliance exposure.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon-fill"></i></div>
                    <div>
                        <h6>Late Fees & Interest</h6>
                        <p>Penalties on 1/3B/CMP-08 and interest on delayed payments.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-ban"></i></div>
                    <div>
                        <h6>E-way Bill Block</h6>
                        <p>Default can restrict e-way bill generation—logistics slowdown.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>ITC Reversal</h6>
                        <p>Mismatches/time-bar can force ITC reversals and margin hits.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-envelope-exclamation"></i></div>
                    <div>
                        <h6>Notices & Scrutiny</h6>
                        <p>Incorrect HSN/POS/RCM or gaps draw departmental queries.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-people-x"></i></div>
                    <div>
                        <h6>Buyer Friction</h6>
                        <p>Customers withhold payments if their 2B credits don’t reflect.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-graph-down-arrow"></i></div>
                    <div>
                        <h6>Credit/KYC Impact</h6>
                        <p>Bank/PG trust reduces without consistent compliance history.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">If you’ve missed returns, we’ll compute late fees/interest and build a catch-up plan
                before the next due date.</span>
        </div>
    </div>
</section>

<!-- Return Types -->
<section class="section" id="returns-types">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-body-text"></i> Returns</span>
            <h2 class="ttl">GST return types & when they apply</h2>
            <p class="sub">We guide the right mix based on scheme, turnover, and invoicing scenario.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-upload"></i></div>
                    <div>
                        <h6>GSTR-1</h6>
                        <p>Outward supplies; monthly or QRMP via IFF (M1/M2) + quarterly file.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>GSTR-3B</h6>
                        <p>Summary return with tax payment & ITC; monthly (or monthly in QRMP).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-calendar2-event"></i></div>
                    <div>
                        <h6>PMT-06 / IFF</h6>
                        <p>QRMP deposit (M1/M2) and optional monthly B2B upload through IFF.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>GSTR-9 / 9C</h6>
                        <p>Annual return & reconciliation statement (as applicable).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-clipboard2-pulse"></i></div>
                    <div>
                        <h6>CMP-08 / GSTR-4</h6>
                        <p>Composition quarterly payment & annual return.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-repeat"></i></div>
                    <div>
                        <h6>Amendments</h6>
                        <p>Corrections via amendment tables within permitted windows.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <h6 class="mb-1"><span class="badge-sm g-blue"><i class="bi bi-info-circle"></i></span> Special flows</h6>
            <ul class="list">
                <li><i class="bi bi-dot"></i><strong>RCM:</strong> Track liabilities & claim eligible ITC post-payment.
                </li>
                <li><i class="bi bi-dot"></i><strong>Exports/SEZ:</strong> LUT/IGST route, refunds, and distinct tables.
                </li>
                <li><i class="bi bi-dot"></i><strong>E-com TCS:</strong> Reconcile GSTR-8 with books & 3B.</li>
            </ul>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-check"></i> Process</span>
            <h2 class="ttl">How we file your GST returns</h2>
            <p class="sub">Clear steps, proactive queries, and final sign-off before filing.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-cloud-arrow-up"></i></div>
                    <div>
                        <h6>Data Intake</h6>
                        <p>Sales/purchase/e-invoice/e-way, bank & adjustments via templates.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-sliders2"></i></div>
                    <div>
                        <h6>Reconciliation</h6>
                        <p>Books ↔ GSTR-1/3B ↔ 2A/2B; flag rate/HSN/POS/GSTIN/doc errors.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-clipboard2-data"></i></div>
                    <div>
                        <h6>Working & Review</h6>
                        <p>RCM, blocked credits, reversals, interest & late fee if any.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-envelope-check"></i></div>
                    <div>
                        <h6>Client Sign-off</h6>
                        <p>Filing sheet + challan plan; we proceed only after approval.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <h6>Filing & Challans</h6>
                        <p>Generate PMT-06/3B payments, submit returns, share ARNs.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-file-earmark-ruled"></i></div>
                    <div>
                        <h6>Post-Filing</h6>
                        <p>Download ledgers, reconcile and maintain audit trail.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Calendar -->
<section class="section" id="calendar">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-week"></i> Calendar</span>
            <h2 class="ttl">Compliance calendar — quick snapshot</h2>
            <p class="sub">We set reminders and align payment plans to avoid interest & late fees.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Frequency</th>
                        <th>Form</th>
                        <th>Purpose</th>
                        <th>Typical Due</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Frequency">Monthly / QRMP</td>
                        <td data-label="Form">GSTR-1</td>
                        <td data-label="Purpose">Outward supplies (invoice upload & amendments)</td>
                        <td data-label="Typical Due"><span class="tag info"><i class="bi bi-calendar2-week"></i> 11th /
                                QRMP: 13th (IFF)</span></td>
                    </tr>
                    <tr>
                        <td data-label="Frequency">Monthly</td>
                        <td data-label="Form">GSTR-3B</td>
                        <td data-label="Purpose">Summary return with net tax & ITC claim</td>
                        <td data-label="Typical Due"><span class="tag"><i class="bi bi-clock-history"></i> 20th
                                (state-wise variations)</span></td>
                    </tr>
                    <tr>
                        <td data-label="Frequency">QRMP (M1/M2)</td>
                        <td data-label="Form">PMT-06</td>
                        <td data-label="Purpose">Monthly tax deposit under QRMP</td>
                        <td data-label="Typical Due"><span class="tag"><i class="bi bi-cash-coin"></i> 25th
                                (M1/M2)</span></td>
                    </tr>
                    <tr>
                        <td data-label="Frequency">Quarterly</td>
                        <td data-label="Form">CMP-08</td>
                        <td data-label="Purpose">Composition tax payment</td>
                        <td data-label="Typical Due"><span class="tag warn"><i class="bi bi-clipboard2-pulse"></i> 18th
                                after Quarter</span></td>
                    </tr>
                    <tr>
                        <td data-label="Frequency">Annual</td>
                        <td data-label="Form">GSTR-9 / 9C</td>
                        <td data-label="Purpose">Year-end return & reconciliation</td>
                        <td data-label="Typical Due"><span class="tag"><i class="bi bi-calendar2-check"></i> Typically
                                Dec (as notified)</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Actual due dates/fee policies may change by notifications. We’ll confirm your exact cycle
                during onboarding.</span>
        </div>
    </div>
</section>

<!-- ITC & Reconciliation -->
<section class="section" id="reconciliation">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-arrow-left-right"></i> ITC</span>
            <h2 class="ttl">ITC eligibility & 2A/2B reconciliation</h2>
            <p class="sub">Protect margins with disciplined credits—only eligible, on time, and matched.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-shield-lock"></i></span> Controls we apply</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Match GSTIN, invoice no./date, HSN, tax rate &
                        POS</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Filter blocked credits; handle Rule 37/42/43
                        reversals</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Time-bar checks; deferred credits &
                        re-availment</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Vendor follow-ups for missing
                        uploads/amendments</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-bug-fill"></i></span> Typical mismatch reasons</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Wrong GSTIN/Place of Supply/HSN or tax rate</li>
                    <li><i class="bi bi-dot"></i> Vendor filed in wrong period or wrong document type</li>
                    <li><i class="bi bi-dot"></i> Amendments posted but not mirrored in books</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">We share vendor-wise 2B status with recommended actions (chase/amend/defer/reverse)
                before 3B filing.</span>
        </div>
    </div>
</section>

<!-- Errors & Corrections -->
<section class="section" id="corrections">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-tools"></i> Corrections</span>
            <h2 class="ttl">Error handling & amendment windows</h2>
            <p class="sub">Fix with precision and within timelines.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>GSTR-1 Errors</h6>
                        <p>Amend via later-period tables; ensure counterparty reflection.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-triangle"></i></div>
                    <div>
                        <h6>3B Adjustments</h6>
                        <p>Adjust in the next month with interest if due; keep internal notes.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <h6>Credit Notes</h6>
                        <p>Issue & disclose timely; link back to original invoice & buyer ITC.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-lightbulb"></i>
            <span class="ms-1">We maintain an “open items” register so nothing slips across financial years.</span>
        </div>
    </div>
</section>

<!-- E-invoice & E-way -->
<section class="section" id="einvoice-eway">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-qr-code-scan"></i> Integrations</span>
            <h2 class="ttl">E-invoice & E-way bill alignment</h2>
            <p class="sub">Stronger compliance when invoicing & logistics align with returns.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-qr-code"></i></div>
                    <div>
                        <h6>E-invoice (IRN)</h6>
                        <p>Map series & IRP generation so GSTR-1 auto-population is clean.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-truck"></i></div>
                    <div>
                        <h6>E-way Bill</h6>
                        <p>Movement rules, vehicle no./distance, and reconciliation to 1/3B.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>System Hooks</h6>
                        <p>Templates & SOPs for Tally/Zoho/ERP to reduce manual edits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing (UI only) -->
<section class="section" id="pricing">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-cash-stack"></i> Pricing</span>
            <h2 class="ttl">Simple plans for filing</h2>
            <p class="sub">Transparent scope; add-ons for refunds, clean-ups or notices.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>Starter (₹999/mo)</h6>
                        <p>GSTR-1 & 3B; basic 2B match & challan plan.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal" style="border:2px solid rgba(42,160,255,.35)">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-stars"></i></div>
                    <div>
                        <h6>Growth (₹1,999/mo)</h6>
                        <p>QRMP/IFF/PMT-06 support, deeper ITC controls, vendor follow-ups.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-trophy"></i></div>
                    <div>
                        <h6>Pro (₹3,499+/mo)</h6>
                        <p>Multi-state, e-invoice/e-way alignment, analytics, annual 9/9C prep.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Final quote depends on volume, states, and integrations.</span>
        </div>
    </div>
</section>

<!-- FAQ: Relatable icons updated -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions</h2>
            <p class="sub">Quick answers so you can plan with clarity.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-calendar2-range"></i></span>
                        QRMP or Monthly—what’s better for me?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Depends on turnover and cash-flow preference. We simulate both options
                        (PMT-06 vs monthly 3B) and recommend the best fit for your business rhythm.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-shield-check"></i></span>
                        How do you safeguard my ITC?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Vendor-wise 2B status, blocked credit filters, reversals under Rule
                        42/43, and ageing dashboards are reviewed before 3B sign-off.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-pencil-square"></i></span>
                        Can I amend old invoices if I made a mistake?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes, within permitted amendment windows in GSTR-1. We check counterparty
                        impact and advise whether to amend or use credit/debit notes.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-red me-2"><i class="bi bi-calendar2-x"></i></span>
                        What if I miss the due date for filing?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">We compute late fees and interest, create a catch-up plan, and set
                        calendar/SLA guardrails for future periods. We’ll also assess e-way bill status and any ITC
                        impact.</div>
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
            <h2 class="ttl">Talk to a CA about your GST filings</h2>
            <p class="sub">Share volume, states, ERP/accounting tool, and last return filed—we’ll send a checklist.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/gst-filing">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="GST Filing">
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
                        <input type="text" class="form-control no-select" value="GST Filing" readonly tabindex="-1"
                            aria-readonly="true" aria-label="GST Filing">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Tell us monthly volume, QRMP or monthly, e-invoice status, and any notices"></textarea>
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