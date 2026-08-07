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
        background: #eef6ff;
        color: #18314f;
        border: 1px solid rgba(13, 110, 253, .18);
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
        overflow: hidden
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

    @media(min-width:576px) {
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch
        }

        .tbl {
            min-width: 680px;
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
            box-shadow: none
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

    /* Button: lighter text weight for readability */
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
                <span class="badge-pill"><i class="bi bi-people"></i> Partnership Firm</span>
                <h1 class="mt-2">Incorporate Your Partnership Firm</h1>
                <p class="mb-2">Start a classic partnership with a clear deed, flexible profit-sharing, and simple
                    compliance. We help draft your Partnership Deed, get PAN, open the current account, and register
                    under local laws as applicable.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= site_url('services/limited-liability-partnership') ?>" class="btn-compare mt-1"><i
                            class="bi bi-arrow-left-right"></i> Compare with LLP</a>
                    <a href="<?= site_url('services/private-limited-company') ?>" class="btn-compare mt-1"><i
                            class="bi bi-arrow-left-right"></i> Compare with Pvt Ltd</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Quick setup</span>
                    <span class="badge"><i class="bi bi-pencil-square me-1 text-primary"></i> Deed drafting</span>
                    <span class="badge"><i class="bi bi-bank me-1 text-success"></i> Banking-ready docs</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Relatable illustration: two partners handshake + deed + shield -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Partners handshake, partnership deed and protection">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#top)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Deed card -->
                        <g transform="translate(40,78)">
                            <rect x="0" y="0" width="260" height="190" rx="14" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="16" y="16" width="140" height="12" rx="6" fill="#c9d7ea" />
                            <rect x="16" y="40" width="200" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="16" y="60" width="180" height="10" rx="5" fill="#e6eefb" />
                            <g transform="translate(16,120)">
                                <rect x="0" y="0" width="128" height="28" rx="10" fill="url(#vio)" />
                                <text x="64" y="19" text-anchor="middle" font-family="Inter,system-ui" font-size="12"
                                    fill="#fff" font-weight="700">PARTNERSHIP DEED</text>
                            </g>
                        </g>

                        <!-- Handshake -->
                        <g transform="translate(330,120)">
                            <path d="M0,40 C22,20 54,20 76,40 L76,40 C98,20 130,20 152,40" fill="none"
                                stroke="url(#blu)" stroke-width="12" stroke-linecap="round" />
                            <g transform="translate(20,0)">
                                <rect x="0" y="40" width="48" height="22" rx="8" fill="#ffdcdc"
                                    stroke="rgba(0,0,0,.05)" />
                            </g>
                            <g transform="translate(100,0)">
                                <rect x="0" y="40" width="48" height="22" rx="8" fill="#dcffe6"
                                    stroke="rgba(0,0,0,.05)" />
                            </g>
                        </g>

                        <!-- Shield -->
                        <g transform="translate(480,210)">
                            <path d="M54 0 L108 20 V60 C108 88 86 112 54 124 C22 112 0 88 0 60 V20 Z" fill="url(#vio)"
                                opacity=".95" />
                            <path d="M54 34 L80 44 V60 C80 72 69 84 54 88 C39 84 28 72 28 60 V44 Z" fill="url(#blu)"
                                opacity=".95" />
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
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-lightbulb"></i> Overview</span>
            <h2 class="ttl">What is a Partnership Firm?</h2>
            <p class="sub">Two or more persons carry on a business and share profits as per a written Partnership Deed.
                It is easy to start and operate, with flexibility in duties and profit split.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-people"></i></div>
                    <div>
                        <h6>Team-led</h6>
                        <p>Bring co-founders together with clear roles.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-gear"></i></div>
                    <div>
                        <h6>Flexible</h6>
                        <p>Profit sharing, capital, and duties are fully customizable.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon"></i></div>
                    <div>
                        <h6>Liability</h6>
                        <p>Partners are personally liable—use risk controls.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Who should choose / When not to -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bounding-box-circles"></i> Fit</span>
            <h2 class="ttl">When a Partnership Firm makes sense</h2>
            <p class="sub">Great for small teams seeking speed with shared ownership—without corporate formalities.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-emoji-smile"></i></span> Good choice if</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> You need a quick, low-cost multi-owner start
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Profit-sharing flexibility matters</li>
                    <li><i class="bi bi-check2-circle text-success"></i> You don’t need equity investment/ESOPs soon
                    </li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-slash-circle"></i></span> Consider LLP/Pvt Ltd if</h6>
                <ul class="list">
                    <li><i class="bi bi-dash-circle text-warning"></i> You want limited liability & stronger governance
                    </li>
                    <li><i class="bi bi-dash-circle text-warning"></i> You plan to raise equity or issue ESOPs</li>
                    <li><i class="bi bi-dash-circle text-warning"></i> Enterprise vendor onboarding needs corporate form
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Requirements & Documents -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-clipboard-check"></i> Requirements</span>
            <h2 class="ttl">Minimum requirements & documents</h2>
            <p class="sub">Exact needs vary by state, activity and bank’s KYC policy.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-people"></i></span> Partners & basics</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Minimum 2 partners (individuals/body
                        corporates)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Unique firm name (avoid trademark conflicts)
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Registered office with valid proofs</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-purple"><i class="bi bi-card-checklist"></i></span> Document checklist</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> KYC of partners: PAN, Aadhaar/Passport, photo &
                        signatures</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Office proof: utility bill + Rent
                        Agreement/Title & Owner NOC</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Draft Partnership Deed with capital & profit
                        share</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Deed essentials -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-file-earmark-text"></i> Deed</span>
            <h2 class="ttl">Partnership Deed essentials</h2>
            <p class="sub">Your rulebook for decision-making, profits, and exits.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-journal-check"></i></span> Must-have clauses</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Capital contribution & <strong>profit-loss
                            ratio</strong></li>
                    <li><i class="bi bi-check2-circle text-success"></i> Powers & duties of managing partner(s)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Banking powers & borrowing limits</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Admission/retirement/expulsion; settlement
                        method</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Non-compete, confidentiality & IP ownership
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Dispute resolution & governing law</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-bug"></i></span> Common mistakes</h6>
                <ul class="list">
                    <li><i class="bi bi-x-circle text-danger"></i> Vague voting thresholds → deadlocks</li>
                    <li><i class="bi bi-x-circle text-danger"></i> No method for goodwill/exit valuation</li>
                    <li><i class="bi bi-x-circle text-danger"></i> Missing indemnity & IP assignment</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Process — colorful table/cards -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-3"></i> Process</span>
            <h2 class="ttl">Partnership firm setup timeline</h2>
            <p class="sub">Indicative sequence; stamping & registrations are state-specific.</p>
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
                        <td data-label="Day">0–2</td>
                        <td data-label="Step">KYC & Name</td>
                        <td data-label="What happens">Collect partner KYC; finalize firm name & nature of business.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-info-circle-fill"></i>
                                Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">1–4</td>
                        <td data-label="Step">Draft & Stamp Deed</td>
                        <td data-label="What happens">Draft deed; stamp as per state; execute by partners.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-pencil-square"></i> Draft</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">2–6</td>
                        <td data-label="Step">Registration (State/ROF)</td>
                        <td data-label="What happens">Optional/Recommended: Register firm (if available in your state).
                        </td>
                        <td data-label="Status"><span class="tag warn"><i class="bi bi-clock-history"></i> Varies</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Day">3–7</td>
                        <td data-label="Step">PAN & Bank A/c</td>
                        <td data-label="What happens">Apply PAN; open current account with deed and KYC.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-patch-check-fill"></i> Approved</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Day">As needed</td>
                        <td data-label="Step">Other Registrations</td>
                        <td data-label="What happens">GST, Shops & Establishment, Professional Tax, trade licences.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-tools"></i> Apply</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Compliance snapshot -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-check"></i> Compliance</span>
            <h2 class="ttl">Ongoing compliance snapshot</h2>
            <p class="sub">Simple bookkeeping and returns; more if you opt into GST/TDS.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>Income tax</h6>
                        <p>File firm ITR; partners taxed on share/interest/remuneration as per law.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-clipboard-data"></i></div>
                    <div>
                        <h6>Books & audit</h6>
                        <p>Maintain books; audit thresholds may apply based on turnover.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-upc-scan"></i></div>
                    <div>
                        <h6>GST/TDS</h6>
                        <p>Register & file returns if applicable to your supplies and limits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQs -->
<section class="section">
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
                        <span class="badge-round fb-blue me-2"><i class="bi bi-person-plus"></i></span> Can we change
                        partners later?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes—admission/retirement can be done through deed amendments and
                        bank/KYC updates.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-bank"></i></span> Can we open a current
                        account without firm registration?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Many banks accept a properly stamped deed with KYC. Policies vary;
                        registration strengthens acceptance.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-file-earmark-text"></i></span> Is firm
                        registration mandatory?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Not everywhere, but recommended for legal standing and better
                        banking/vendor onboarding.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-shield-exclamation"></i></span> Do
                        partners have limited liability?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">No—partners are generally personally liable. Consider LLP if liability
                        protection is a priority.</div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-shield-exclamation"></i>
            <span class="ms-1">This page provides general information and is not legal/tax advice. Rules and timelines
                may change by state and authority.</span>
        </div>
    </div>
</section>

<!-- Contact form (UI only) -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Tell us about your partnership plan</h2>
            <p class="sub">We’ll reply with a deed template outline, stamping guidance & registration checklist.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="services/partnership-firm">
                <input type="hidden" name="source_form" value="service-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Partnership Firm Registration">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="full_name">Your Name</label>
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
                        <label class="form-label" for="firm_name">Proposed Firm Name</label>
                        <input id="firm_name" type="text" name="firm_name" class="form-control"
                            placeholder="Your firm name">
                    </div>
                    <div class="col-12">
                        <input type="text" class="form-control no-select" value="Partnership Firm Setup" readonly
                            tabindex="-1" aria-readonly="true" aria-label="Partnership Firm Setup">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Tell us about partners, profit share, city & activity"></textarea>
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