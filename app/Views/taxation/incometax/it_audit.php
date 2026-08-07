<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
     Mobile-first design tokens (consistent with earlier pages)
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
                <span class="badge-pill"><i class="bi bi-clipboard-check"></i> Income Tax Audit (Sec. 44AB)</span>
                <h1 class="mt-2">Tax Audit — accurate, on-time, bank-ready</h1>
                <p class="mb-2">We assess applicability, review books & controls, run analytics, and issue the audit
                    report with robust observations — minimizing risk of adjustments and notices.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#applicability" class="btn-compare mt-1"><i class="bi bi-check2-square"></i>
                        Applicability</a>
                    <a href="#process" class="btn-compare mt-1"><i class="bi bi-diagram-2"></i> Our Process</a>
                    <a href="#documents" class="btn-compare mt-1"><i class="bi bi-folder2-open"></i> Documents</a>
                    <a href="#advantages" class="btn-compare mt-1"><i class="bi bi-hand-thumbs-up"></i> Advantages</a>
                    <a href="#calendar" class="btn-compare mt-1"><i class="bi bi-calendar-event"></i> Calendar</a>
                    <a href="#clauses" class="btn-compare mt-1"><i class="bi bi-list-ol"></i> 3CD Clauses</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-success"></i> Standards-aligned</span>
                    <span class="badge"><i class="bi bi-graph-up-arrow me-1 text-primary"></i> Analytics-led</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Time-bound</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: Ledger → Checklist → Stamp -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated tax audit illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#topAudit)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Ledger -->
                        <g transform="translate(30,80)">
                            <rect x="0" y="0" width="290" height="210" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,20)">
                                <rect x="0" y="0" width="120" height="20" rx="8" fill="url(#vioAudit)" />
                                <rect x="0" y="34" width="250" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="54" width="210" height="10" rx="5" fill="#dbe6f5" />
                                <rect x="0" y="74" width="260" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="94" width="180" height="10" rx="5" fill="#dbe6f5" />
                            </g>
                        </g>

                        <!-- Checklist with animated ticks -->
                        <g transform="translate(350,80)">
                            <rect x="0" y="0" width="270" height="210" rx="16" fill="#fff" stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,24)" fill="none" stroke="url(#bluAudit)" stroke-width="6"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 10 L22 26 L46 0">
                                    <animate attributeName="stroke-dasharray" values="0 120;120 0" dur="0.9s"
                                        begin="0.3s" fill="freeze" />
                                </path>
                                <path d="M6 54 L22 70 L46 44">
                                    <animate attributeName="stroke-dasharray" values="0 120;120 0" dur="0.9s"
                                        begin="0.8s" fill="freeze" />
                                </path>
                                <path d="M6 98 L22 114 L46 88">
                                    <animate attributeName="stroke-dasharray" values="0 120;120 0" dur="0.9s"
                                        begin="1.3s" fill="freeze" />
                                </path>
                            </g>
                        </g>

                        <!-- Stamp -->
                        <g transform="translate(250,300)">
                            <circle cx="80" cy="20" r="20" fill="url(#grnAudit)">
                                <animate attributeName="r" values="10;20;18" dur="1.2s" begin="1.6s" fill="freeze" />
                            </circle>
                            <text x="60" y="54" font-size="14" font-weight="800" font-family="Inter,system-ui"
                                fill="#0f172a">FORM 3CD/3CA-3CB</text>
                        </g>

                        <defs>
                            <linearGradient id="topAudit" x1="0" x2="1">
                                <stop offset="0%" stop-color="#eef2ff" />
                                <stop offset="100%" stop-color="#f7fbff" />
                            </linearGradient>
                            <linearGradient id="bluAudit" x1="0" x2="1">
                                <stop offset="0%" stop-color="#2193b0" />
                                <stop offset="100%" stop-color="#6dd5ed" />
                            </linearGradient>
                            <linearGradient id="vioAudit" x1="0" x2="1">
                                <stop offset="0%" stop-color="#8e2de2" />
                                <stop offset="100%" stop-color="#4a00e0" />
                            </linearGradient>
                            <linearGradient id="grnAudit" x1="0" x2="1">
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
            <h2 class="ttl">What is a Tax Audit under Section 44AB?</h2>
            <p class="sub">An independent examination of books & compliance to report prescribed particulars in Form 3CD
                — issued along with Form 3CA/3CB as applicable.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-upc-scan"></i></div>
                    <div>
                        <h6>Scope</h6>
                        <p>Verification of books, compliance checks (TDS/TCS, GST tie-outs), and reporting of key
                            clauses impacting tax liability.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-journal-check"></i></div>
                    <div>
                        <h6>Outputs</h6>
                        <p>Form 3CD with observations, reconciliations & management representations; 3CA/3CB signed by
                            auditor.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-cloud-upload"></i></div>
                    <div>
                        <h6>E-filing</h6>
                        <p>Filed using audit utility & DSC/e-verify. Report flows to your ITR workflow seamlessly.</p>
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
            <span class="pre"><i class="bi bi-ui-checks-grid"></i> Applicability</span>
            <h2 class="ttl">Who needs a Tax Audit?</h2>
            <p class="sub">Indicative triggers — we confirm the latest thresholds/notifications during scoping.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-briefcase"></i></span> Business (44AB(a)/(e))</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Turnover > ₹1 crore (general rule).</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Enhanced limit up to ₹10 crore if cash receipts
                        & cash payments are each ≤ 5% of total (digital mode predominates).</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Opted 44AD presumptive but declaring lower
                        profit than deemed %, and total income exceeds basic exemption.</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-person-workspace"></i></span> Profession (44AB(b)/(d))
                </h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Gross receipts > ₹50 lakh.</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Opted 44ADA presumptive but declaring lower
                        profit than deemed %, and total income exceeds basic exemption.</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Conversions/mergers or multiple branches
                        requiring consolidated reporting.</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Certain sectors (e-comm, exporters, NBFC-like businesses) need extra care on turnover
                recognition & regulatory tie-outs. We’ll tailor audit procedures accordingly.</span>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-2"></i> Process</span>
            <h2 class="ttl">How we deliver your Tax Audit</h2>
            <p class="sub">Time-bound steps with clear deliverables and review gates.</p>
        </div>

        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Phase</th>
                        <th>What happens</th>
                        <th>Deliverable</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Phase">1. Scoping</td>
                        <td data-label="What happens">Applicability check, engagement terms, timelines, materiality.
                        </td>
                        <td data-label="Deliverable">Engagement Letter, Audit Plan</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-flag"></i> Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="Phase">2. Data Room</td>
                        <td data-label="What happens">Trial balance, ledgers, bank statements, inventory & revenue
                            templates; GST/26AS/AIS downloads.</td>
                        <td data-label="Deliverable">Document checklist & tracker</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-folder2-open"></i> Collect</span></td>
                    </tr>
                    <tr>
                        <td data-label="Phase">3. Testing</td>
                        <td data-label="What happens">Cut-off tests, revenue analytics, related party, TDS/TCS,
                            depreciation, 43B, 40(a)/(b) checks.</td>
                        <td data-label="Deliverable">Exception log & queries</td>
                        <td data-label="Status"><span class="tag warn"><i class="bi bi-search"></i> Review</span></td>
                    </tr>
                    <tr>
                        <td data-label="Phase">4. Recos</td>
                        <td data-label="What happens">Management responses, adjustments & notes finalised; CARO-style
                            observations where relevant.</td>
                        <td data-label="Deliverable">Final exception closure</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-check2-square"></i> Close</span></td>
                    </tr>
                    <tr>
                        <td data-label="Phase">5. Filing</td>
                        <td data-label="What happens">3CD + 3CA/3CB signed & e-filed with DSC; share acknowledgement &
                            JSON.</td>
                        <td data-label="Deliverable">Filed audit report</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-cloud-upload"></i> File</span>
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
            <span class="pre"><i class="bi bi-folder2-open"></i> Documents</span>
            <h2 class="ttl">Checklist to get started</h2>
            <p class="sub">Keep legible, signed, and consistent data to speed up closure.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-journals"></i></div>
                    <div>
                        <h6>Books & Ledgers</h6>
                        <p>Trial balance, GL, debtor/creditor ageing, cash/bank, inventory valuation, fixed assets
                            register.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>Statutory Data</h6>
                        <p>GST GSTR-1/3B/2B, e-way summaries, 26AS/AIS, TDS returns, PF/ESI challans, board/partner
                            minutes.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-file-ruled"></i></div>
                    <div>
                        <h6>Agreements</h6>
                        <p>Loan & lease agreements, vendor/customer contracts, related party approvals, transfer pricing
                            docs (if any).</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="chip"><i class="bi bi-cloud-arrow-up"></i> Secure data room</span>
                <span class="chip"><i class="bi bi-123"></i> Page-numbered</span>
                <span class="chip"><i class="bi bi-link-45deg"></i> Cross-referenced</span>
            </div>
            <p class="mb-0 text-secondary">We provide import templates for revenue, purchases, and advances to
                standardize validations.</p>
        </div>
    </div>
</section>

<!-- Advantages -->
<section class="section" id="advantages">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hand-thumbs-up"></i> Benefits</span>
            <h2 class="ttl">Advantages of timely Tax Audit</h2>
            <p class="sub">Compliance plus business-grade insights.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <h6>Fewer Notices</h6>
                        <p>Clean 3CD & reconciliations reduce mismatch triggers and assessment queries.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-award"></i></div>
                    <div>
                        <h6>Credibility</h6>
                        <p>Bankers & counterparties trust audited numbers for limits, tenders & valuations.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-bounding-box"></i></div>
                    <div>
                        <h6>Control Gaps</h6>
                        <p>Early flags on TDS/43B/40(a)/(b) save interest & penalty outgo.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Risks of NOT doing / not filing audit -->
<section class="section" id="risks">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-exclamation-octagon-fill"></i> Risks</span>
            <h2 class="ttl">Disadvantages of not doing/failing the Tax Audit</h2>
            <p class="sub">Avoid avoidable costs and roadblocks.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Penalty Exposure</h6>
                        <p>Penalty u/s 271B may apply (subject to reasonable cause). Interest and disallowances can
                            stack up.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-x-octagon"></i></div>
                    <div>
                        <h6>ITR Blockers</h6>
                        <p>Return filing dependencies on audit report can delay ITR and impact refunds.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-shield-exclamation"></i></div>
                    <div>
                        <h6>Higher Scrutiny</h6>
                        <p>Missing/late audit increases selection risk and may trigger disallowances in scrutiny.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">If there is a genuine “reasonable cause” for delay/non-furnishing, relief may be
                available. We evaluate and document cause appropriately.</span>
        </div>
    </div>
</section>

<!-- ====================== NEW CONTENT BELOW (ADDED, STYLE-COMPATIBLE) ====================== -->

<!-- Compliance Calendar -->
<section class="section" id="calendar">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-event"></i> Calendar</span>
            <h2 class="ttl">Compliance calendar — plan backwards</h2>
            <p class="sub">Milestones to keep the audit report and ITR on track.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>Milestone</th>
                        <th>Action</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="When">T–45 days</td>
                        <td data-label="Milestone">Kick-off</td>
                        <td data-label="Action">Engagement, data room, trial balance lock date.</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-flag"></i> Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">T–30 days</td>
                        <td data-label="Milestone">Testing</td>
                        <td data-label="Action">Walkthroughs, sample selections, variance analysis.</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-graph-up"></i> Review</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">T–15 days</td>
                        <td data-label="Milestone">Findings</td>
                        <td data-label="Action">Exception log closure, management notes.</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-check2-square"></i> Close</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="When">T–7 days</td>
                        <td data-label="Milestone">Sign-off</td>
                        <td data-label="Action">3CD review, DSC checks, JSON validation.</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-shield-lock"></i> File</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Clause Highlights -->
<section class="section" id="clauses">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-ol"></i> 3CD</span>
            <h2 class="ttl">Clause highlights we pay special attention to</h2>
            <p class="sub">Not exhaustive — tailored to your facts.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-2"></i></div>
                    <div>
                        <h6>Clause 13/21</h6>
                        <p>Method of accounting & disallowances (e.g., 40(a), 40(b), 43B) — reconciled with TB &
                            returns.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-cpu"></i></div>
                    <div>
                        <h6>Clause 18</h6>
                        <p>Depreciation schedule vs FA register; rate mapping & block movements.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-people"></i></div>
                    <div>
                        <h6>Clause 23/24</h6>
                        <p>Related parties & loans/advances; interest & section compliance.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Clause 26/27</h6>
                        <p>TDS/TCS compliance & returns; interest/late fee exposures quantified.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-cart-check"></i></div>
                    <div>
                        <h6>Clause 34</h6>
                        <p>GST interface: turnover, ITC capitalization, expense mapping.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>Clause 44</h6>
                        <p>Break-up of expenditure (registered/unregistered suppliers) — ties to GST & books.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Analytics Pack -->
<section class="section" id="analytics">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bar-chart-line"></i> Analytics</span>
            <h2 class="ttl">Variance & ratio analytics we run</h2>
            <p class="sub">Find anomalies early; fix before filing.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <h6>Margin Walk</h6>
                        <p>YoY margin, COGS %, freight, discounts; seasonality & channel mix.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Cash vs Accrual</h6>
                        <p>Receipts/payments checks vs ledger; revenue cut-off; advances/retentions.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-bank2"></i></div>
                    <div>
                        <h6>Bank Tie-out</h6>
                        <p>High-value credits, contra, round-tripping signals, loan covenants mapping.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Common Adjustments -->
<section class="section" id="adjustments">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-tools"></i> Adjustments</span>
            <h2 class="ttl">Typical adjustments/disallowances we watch for</h2>
            <p class="sub">Catching them early reduces interest and queries.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-exclamation-octagon"></i></span> High-risk</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> 40(a)(ia) TDS lapses on contractors, professionals, rent, commissions.
                    </li>
                    <li><i class="bi bi-dot"></i> 43B unpaid statutory dues; GST/EPF/ESI timing.</li>
                    <li><i class="bi bi-dot"></i> Capital vs revenue classification; R&D/software capitalization.</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-shield-check"></i></span> Controls</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Vendor master hygiene; PAN/GSTIN validation.
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> e-Invoice/e-Way mapping with sales register.
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> FAR tagging; WDV reconciliation to prior year.
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Engagement Models -->
<section class="section" id="engagement">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-people"></i> Engagement</span>
            <h2 class="ttl">Flexible engagement models</h2>
            <p class="sub">Pick what suits your timelines and scale.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-lightning-charge"></i></div>
                    <div>
                        <h6>Express</h6>
                        <p>For smaller entities with clean books; quick turnaround with standard testing.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>Standard</h6>
                        <p>Full-scope procedures, industry add-ons, analytics & management letter.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-building-gear"></i></div>
                    <div>
                        <h6>Enterprise</h6>
                        <p>Multi-branch, complex revenue, inventory heavy — extended testing & on-site walkthroughs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Security -->
<section class="section" id="security">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-shield-lock"></i> Security</span>
            <h2 class="ttl">Data security & confidentiality</h2>
            <p class="sub">Your data, protected end-to-end.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-lock"></i></span> Controls</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Restricted access data rooms with audit trails.
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Password-protected deliverables; DSC handling
                        SOP.</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-file-earmark-lock2"></i></span> Compliance</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Confidentiality clauses in engagement letters.</li>
                    <li><i class="bi bi-dot"></i> Data retention & destruction calendar.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Post-Audit Support -->
<section class="section" id="support">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-arrow-repeat"></i> Support</span>
            <h2 class="ttl">Post-audit support & representation</h2>
            <p class="sub">We stay with you even after filing.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-envelope-exclamation"></i></div>
                    <div>
                        <h6>Notice Handling</h6>
                        <p>Audit-linked queries? We prepare reconciliations & responses.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Tax Planning</h6>
                        <p>Adjustments feed into next year’s estimates, advance tax & TDS calendars.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-book"></i></div>
                    <div>
                        <h6>SOPs</h6>
                        <p>Simple checklists for cut-offs, vendor onboarding, and capitalization policy.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ (existing + more) -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions on Tax Audit</h2>
            <p class="sub">Relatable icons and clear answers.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-123"></i></span> What’s the due date for
                        Tax Audit?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">The audit report is generally due prior to the ITR due date for audited
                        cases. We confirm exact dates each year per CBDT notifications and your category.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-cash-coin"></i></span> Does audit change
                        my tax or only report it?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Audit itself doesn’t compute tax, but it reports particulars that can
                        affect your taxable income and may require accounting adjustments before filing ITR.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-diagram-2"></i></span> 3CA vs 3CB — which
                        one applies?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">3CA is for entities already subject to audit under other laws (e.g.,
                        Companies Act); 3CB applies where no other statutory audit exists. 3CD is common in both.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-shield-exclamation"></i></span> Missed
                        audit — any relief?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">If there’s a bona fide “reasonable cause”, penalty may be waived at the
                        Officer’s discretion. We document cause and seek relief as per law and precedents.</div>
                </div>
            </div>

            <!-- New FAQs -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa5">
                        <span class="badge-round fb-red me-2"><i class="bi bi-exclamation-octagon"></i></span> Can audit
                        trigger a scrutiny?
                    </button>
                </h2>
                <div id="fa5" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Audit doesn’t automatically trigger scrutiny. However, reported
                        exceptions/mismatches can be selection criteria — we address these with evidence and
                        explanations.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa6">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-filetype-json"></i></span> What file
                        formats do you share?
                    </button>
                </h2>
                <div id="fa6" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">We share the signed PDF, utility-generated JSON/XML (as applicable), and
                        a management letter summarizing key points & recommendations.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Start your Tax Audit</h2>
            <p class="sub">Share turnover/receipts, sector, branches, and accounting system. We’ll reply with scope &
                timelines.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/it-audit">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Income Tax Audit">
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
                        <label class="form-label" for="turnover">Turnover / Receipts (Approx.)</label>
                        <input id="turnover" type="text" name="turnover" class="form-control"
                            placeholder="e.g., ₹3.2 Cr / ₹72 Lakh">
                    </div>
                    <div class="col-12">
                        <input type="text" class="form-control no-select" value="Income Tax Audit (Sec. 44AB)" readonly
                            tabindex="-1" aria-readonly="true" aria-label="Income Tax Audit (Sec. 44AB)">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Business/profession type, number of branches, POS/GST specifics, accounting software (e.g., Tally, Zoho, SAP)"></textarea>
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