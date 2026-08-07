<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
       Mobile-first design tokens (same language as previous pages)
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

    /* ============ Hero (carry over design) ============ */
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
            min-width: 940px;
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
                <span class="badge-pill"><i class="bi bi-cash-coin"></i> Income Tax for Salaried</span>
                <h1 class="mt-2">Salary ITR — compliant, accurate, refund-smart</h1>
                <p class="mb-2">We reconcile Form 16, AIS/26AS, salary break-ups & investments; pick the right regime;
                    compute tax with deductions; and file on time with audit-proof workpapers.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#comparison" class="btn-compare mt-1"><i class="bi bi-columns-gap"></i> Regimes</a>
                    <a href="#dates" class="btn-compare mt-1"><i class="bi bi-calendar-week"></i> Due Dates</a>
                    <a href="#checklist" class="btn-compare mt-1"><i class="bi bi-card-checklist"></i> Checklist</a>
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
                    <!-- Animated SVG: payslip → calculator → refund -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated salaried ITR illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#heroTop)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Payslip card -->
                        <g transform="translate(40,80)">
                            <rect x="0" y="0" width="290" height="200" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <g transform="translate(18,16)">
                                <rect x="0" y="0" width="92" height="24" rx="10" fill="url(#vio)" />
                                <text x="12" y="16" font-size="12" fill="#fff" font-weight="800"
                                    font-family="Inter,system-ui">FORM 16</text>
                                <rect x="0" y="36" width="200" height="10" rx="5" fill="#dbe6f5" />
                                <rect x="0" y="54" width="230" height="10" rx="5" fill="#e6eefb" />
                                <rect x="0" y="72" width="180" height="10" rx="5" fill="#e6eefb" />
                            </g>
                        </g>

                        <!-- Calculator ring -->
                        <g transform="translate(360,94)">
                            <circle cx="60" cy="60" r="60" fill="#fff" stroke="rgba(15,23,42,.06)" />
                            <circle cx="60" cy="60" r="50" fill="none" stroke="url(#blu)" stroke-width="14"
                                stroke-dasharray="360" stroke-dashoffset="360">
                                <animate attributeName="stroke-dashoffset" from="360" to="60" dur="1.4s" begin="0.2s"
                                    fill="freeze" />
                            </circle>
                            <text x="60" y="66" text-anchor="middle" font-size="16" font-weight="800"
                                font-family="Inter,system-ui" fill="#0f172a">TAX</text>
                        </g>

                        <!-- Refund shield -->
                        <g transform="translate(520,40)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z" fill="url(#gln)"
                                opacity=".95" />
                            <path d="M26 62 L48 84 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.1s" begin="0.8s"
                                    fill="freeze" />
                            </path>
                        </g>

                        <!-- Progress bar -->
                        <g transform="translate(120,300)">
                            <rect x="0" y="0" width="420" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="0" y="0" width="0" height="10" rx="5" fill="url(#gln)">
                                <animate attributeName="width" from="0" to="320" dur="1.2s" begin="0.9s"
                                    fill="freeze" />
                            </rect>
                            <text x="430" y="8" font-size="10" font-family="Inter,system-ui"
                                fill="#0f172a">E-VERIFY</text>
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
            <h2 class="ttl">Income tax filing for salaried individuals</h2>
            <p class="sub">Choose the right regime (new u/s 115BAC(1A) or old), reconcile Form 16 with AIS/26AS, claim
                eligible deductions, and e-verify timely.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-file-earmark-person"></i></div>
                    <div>
                        <h6>Form 16 + AIS/26AS</h6>
                        <p>Match TDS, salary components and other incomes before filing.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-diagram-2"></i></div>
                    <div>
                        <h6>Regime Selection</h6>
                        <p>Compare old vs new based on deductions, HRA/LTA and investments.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-patch-check-fill"></i></div>
                    <div>
                        <h6>Compliant Closure</h6>
                        <p>E-filing + e-verification + workpapers for future reference.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Advantages & Risks -->
<section class="section" id="why">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hand-thumbs-up-fill"></i> Why file</span>
            <h2 class="ttl">Advantages of filing on time</h2>
            <p class="sub">Savings today, documentation for tomorrow.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Faster Refunds</h6>
                        <p>Early e-verification speeds refund issue and interest credit where due.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-credit-card-2-front"></i></div>
                    <div>
                        <h6>Financial Proof</h6>
                        <p>ITR acknowledged is widely accepted by banks/PGs for credit/KYC.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-archive"></i></div>
                    <div>
                        <h6>Loss Carry-forward</h6>
                        <p>Timely filing preserves carry-forward of specified losses.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="head mt-3">
            <span class="pre"><i class="bi bi-exclamation-octagon-fill"></i> Risks</span>
            <h2 class="ttl">Disadvantages of not filing / filing late</h2>
            <p class="sub">Avoid avoidable costs and restrictions.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Late Fee & Interest</h6>
                        <p>Late fee may apply and interest can accrue on unpaid tax.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-x-octagon"></i></div>
                    <div>
                        <h6>Loss of Benefits</h6>
                        <p>Carry-forward of certain losses may be disallowed when filed late.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <h6>Refund Delays</h6>
                        <p>Delayed filing typically pushes refund timelines and may restrict options.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Regimes comparison (kept) -->
<section class="section" id="comparison">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-columns-gap"></i> Compare</span>
            <h2 class="ttl">Old vs New Regime — AY 2025-26 (Default: New u/s 115BAC(1A))</h2>
            <p class="sub">Standard deduction of ₹50,000 is available in <em>both</em> regimes from AY 2024-25.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Aspect</th>
                        <th>New Regime (115BAC(1A))</th>
                        <th>Old Regime</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Aspect">Basic slab idea</td>
                        <td data-label="New">Lower rates, limited exemptions/deductions; default selection.</td>
                        <td data-label="Old">Higher rates but many exemptions/deductions (HRA/LTA/80C etc.)</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Std. deduction</td>
                        <td data-label="New">₹50,000 (AY 2025-26).</td>
                        <td data-label="Old">₹50,000.</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">87A rebate (resident)</td>
                        <td data-label="New">Rebate available up to specified income threshold.</td>
                        <td data-label="Old">Lower threshold; compare before choosing.</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Common deductions</td>
                        <td data-label="New">Std. deduction; employer NPS u/s 80CCD(2) etc. (many popular ones not
                            allowed).</td>
                        <td data-label="Old">80C/80D/80G, HRA u/s 10(13A), LTA, housing loan interest (self-occupied
                            limits), etc.</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Best for</td>
                        <td data-label="New">Low deductions/HRA users; simple structure</td>
                        <td data-label="Old">Those with substantial HRA/80C/80D/HL interest etc.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="tile mt-3 reveal">
            <h6 class="mb-1"><span class="badge-sm g-purple"><i class="bi bi-megaphone"></i></span> Heads-up for next
                year</h6>
            <p class="mb-0">Recent Budget announcements indicate more relief in the new regime from the next assessment
                year. We’ll apply the updated slabs/rebate when applicable.</p>
        </div>
    </div>
</section>

<!-- Dates (kept) -->
<section class="section" id="dates">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-week"></i> Due dates</span>
            <h2 class="ttl">Important timelines — AY 2025-26</h2>
            <p class="sub">For most salaried (non-audit) taxpayers, the original ITR due date was extended.
                Belated/revised returns are generally allowed up to 31 Dec 2025.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>When</th>
                        <th>Notes</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Event">Original ITR due date (non-audit)</td>
                        <td data-label="When">Extended in AY 2025-26</td>
                        <td data-label="Notes">Pay self-assessment tax timely to reduce interest.</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-alarm"></i> Deadline</span></td>
                    </tr>
                    <tr>
                        <td data-label="Event">Belated Return u/s 139(4)</td>
                        <td data-label="When">Up to 31 Dec 2025</td>
                        <td data-label="Notes">Late fee may apply.</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-hourglass-split"></i> Last
                                window</span></td>
                    </tr>
                    <tr>
                        <td data-label="Event">Revised Return u/s 139(5)</td>
                        <td data-label="When">Up to 31 Dec 2025 / before assessment</td>
                        <td data-label="Notes">Fix mistakes in original/belated return.</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-arrow-repeat"></i> Fix</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Checklist (kept) -->
<section class="section" id="checklist">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Documents</span>
            <h2 class="ttl">Checklist for salaried filing</h2>
            <p class="sub">Keep clear scans and ensure consistency across proofs.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-file-earmark-spreadsheet"></i></span> Salary & TDS
                </h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Form 16 (Part A: TDS summary; Part B: salary
                        breakup & deductions)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> AIS & 26AS for interest/dividends, TDS/TCS
                        match</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Payslips, bonus/variable statements, perquisite
                        reports</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-ui-checks"></i></span> Deductions (old regime)</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> 80C investments (EPF/PPF/ELSS/Principal), 80CCD(1B) NPS (₹50k extra),
                        80D mediclaim</li>
                    <li><i class="bi bi-dot"></i> HRA (rent receipts, landlord PAN if required), LTA proofs (as per
                        policy)</li>
                    <li><i class="bi bi-dot"></i> Home-loan interest & possession certificates (as applicable)</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="chip"><i class="bi bi-building"></i> HRA/LTA (old only)</span>
                <span class="chip"><i class="bi bi-diagram-3"></i> Employer NPS u/s 80CCD(2)</span>
                <span class="chip"><i class="bi bi-cash-coin"></i> Std. deduction (both regimes)</span>
            </div>
            <p class="mb-0 text-secondary">We’ll advise what to claim under the chosen regime and what to skip.</p>
        </div>
    </div>
</section>

<!-- Process (kept) -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-check"></i> Process</span>
            <h2 class="ttl">How we file your ITR (salaried)</h2>
            <p class="sub">Indicative flow—adjusted to your facts and deadlines.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-clipboard2-pulse"></i></div>
                    <div>
                        <h6>1) Intake & Reconciliation</h6>
                        <p>Collect Form 16/AIS/26AS; map incomes & TDS.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-sliders2"></i></div>
                    <div>
                        <h6>2) Regime Decision</h6>
                        <p>Side-by-side tax compare; pick old/new per savings.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-journals"></i></div>
                    <div>
                        <h6>3) Computation</h6>
                        <p>Apply deductions/exemptions correctly; interest if any.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-cloud-upload"></i></div>
                    <div>
                        <h6>4) E-Filing & E-Verification</h6>
                        <p>OTP/Bank/DSC; track acknowledgement & refund.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h6>5) Workpapers</h6>
                        <p>Saved computation, schedules & proof index for records.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-emoji-wink"></i></div>
                    <div>
                        <h6>6) Post-filing Help</h6>
                        <p>Notices/revisions, advance tax planning, HRA/NPS optimisation.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick rate cues (kept) -->
<section class="section" id="rates">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-percent"></i> Rates</span>
            <h2 class="ttl">Quick cues on rates & rebates — AY 2025-26</h2>
            <p class="sub">New regime slabs apply by default; old regime optional. Use our compare tool to see which is
                lighter for you.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-clipboard-data"></i></span> New regime (default)</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Standard deduction ₹50,000 available</li>
                    <li><i class="bi bi-dot"></i> Resident rebate available up to specified threshold</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-megaphone"></i></span> Heads-up for next year</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Budget proposals point to wider relief in the new regime from the next
                        AY</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ============ ADDED CONTENT: DEEPER SALARY & PROOF GUIDES ============ -->

<section class="section" id="salary-components">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-person-badge"></i> Salary</span>
            <h2 class="ttl">Salary components & typical tax treatment</h2>
            <p class="sub">Understand what is taxable, exempt, or deductible—so you don’t leave money on the table.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-house-door"></i></div>
                    <div>
                        <h6>HRA</h6>
                        <p>Exemption based on rent, salary %, and metro/non-metro status (old regime). Maintain rent
                            receipts and landlord details.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-airplane"></i></div>
                    <div>
                        <h6>LTA</h6>
                        <p>Eligible for specified travel within India as per employer policy; keep tickets/invoices;
                            blocks typically over 4 years (per rules).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-gift"></i></div>
                    <div>
                        <h6>Perquisites</h6>
                        <p>Company car, ESOP, accommodation, meal cards—taxable perquisite valuation rules; reported in
                            Form 16.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <h6 class="mb-1"><span class="badge-sm g-purple"><i class="bi bi-calculator"></i></span> House Property &
                HRA interplay</h6>
            <p class="mb-0">If you pay rent in one city (claim HRA) and have a home loan elsewhere, interest deduction
                rules and HRA exemption can both apply in the old regime subject to conditions. Keep possession
                certificates and interest certificates ready.</p>
        </div>
    </div>
</section>

<section class="section" id="multi-employer">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-3"></i> Multiple Jobs</span>
            <h2 class="ttl">Switched jobs? Avoid double TDS or underpayment</h2>
            <p class="sub">Tell your new employer about earlier income/TDS to align monthly tax, or let us reconcile at
                filing.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-collection"></i></span> Practical steps</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Collect Form 16 from each employer</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Reconcile PAN-wise TDS in 26AS/AIS</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Compute relief u/s 89 if arrears paid (file
                        Form 10E)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-clipboard2-check"></i></span> Common pitfalls</h6>
                <ul class="list">
                    <li><i class="bi bi-x-octagon text-danger"></i> Claiming 80C twice across employers</li>
                    <li><i class="bi bi-x-octagon text-danger"></i> Missing perquisite valuation in final computation
                    </li>
                    <li><i class="bi bi-x-octagon text-danger"></i> Ignoring earlier month HRA/LTA proofs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" id="other-income">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-currency-exchange"></i> Other Income</span>
            <h2 class="ttl">Disclose interest/dividends, capital gains & foreign details</h2>
            <p class="sub">Salaried returns often miss these—leading to notices. We surface them from AIS and broker
                statements.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-bank2"></i></div>
                    <div>
                        <h6>Savings/FD Interest</h6>
                        <p>Report and claim 80TTA/80TTB (as eligible). Match AIS entries and TDS, if any.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <h6>Capital Gains</h6>
                        <p>Equity/MFs/property—apply correct holding period & rate; adjust STT and indexation as
                            applicable.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-globe2"></i></div>
                    <div>
                        <h6>Foreign Assets</h6>
                        <p>Report foreign bank/ESOPs/RSUs in the schedule; consider DTAA and tax credits for foreign tax
                            paid.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="advance-tax">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-hourglass-split"></i> Advance Tax</span>
            <h2 class="ttl">Advance tax & interest guardrails</h2>
            <p class="sub">If other income is material (rent, capital gains, interest), consider advance tax to avoid
                interest.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-cash-coin"></i></span> Estimate early</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Use quarterly instalments to spread out payments</li>
                    <li><i class="bi bi-dot"></i> Factor sale dates for capital gains-triggered instalments</li>
                    <li><i class="bi bi-dot"></i> Consider TDS credits timing from AIS/26AS</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-exclamation-octagon"></i></span> Missed it?</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Self-assessment tax before filing reduces carrying interest</li>
                    <li><i class="bi bi-dot"></i> Keep challan copies (CIN) with computation</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" id="intimation-rectification">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-inbox"></i> Post-filing</span>
            <h2 class="ttl">143(1) intimation, refunds & rectification</h2>
            <p class="sub">We track the CPC intimation, compare with your computation, and take action if there’s a
                mismatch.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <h6>Intimation 143(1)</h6>
                        <p>Automated adjustments; verify arithmetical and TDS credits; download order & JSON.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <h6>Rectification</h6>
                        <p>If credits missed or sections misapplied, we file rectification with evidence.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <h6>Refund Tracking</h6>
                        <p>Update bank validation, ECS details; respond if refund failed due to bank/KYC.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Planning table -->
<section class="section" id="planner">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-clipboard2-data"></i> Planner</span>
            <h2 class="ttl">Mid-year tax planner — keep your TDS smooth</h2>
            <p class="sub">Share this with HR/payroll so monthly TDS stays accurate.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>When to do</th>
                        <th>Evidence</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Item">Declare Investments</td>
                        <td data-label="When to do">Apr–Jun</td>
                        <td data-label="Evidence">Provisional 80C/80D plans, NPS</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-bag"></i> HR</span></td>
                    </tr>
                    <tr>
                        <td data-label="Item">HRA/Landlord PAN</td>
                        <td data-label="When to do">Quarterly</td>
                        <td data-label="Evidence">Rent receipts, agreement</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-house"></i> HRA</span></td>
                    </tr>
                    <tr>
                        <td data-label="Item">Capital Gains Estimate</td>
                        <td data-label="When to do">Before 15 Sep/Dec/Mar</td>
                        <td data-label="Evidence">Broker statement</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-graph-up"></i> Adv. Tax</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Common errors -->
<section class="section" id="errors">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bug"></i> Errors</span>
            <h2 class="ttl">Common mistakes & quick fixes</h2>
            <p class="sub">A few careful checks avoid most notices.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-x-circle"></i></div>
                    <div>
                        <h6>Skipping AIS Items</h6>
                        <p>Small interest/dividends missed → add under “Other sources”.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>Regime Mismatch</h6>
                        <p>Employer used one, ITR used another → ensure final match in return.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>Wrong Bank for Refund</h6>
                        <p>Validate bank in e-filing portal before ITR submission.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ (kept) -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common salaried questions</h2>
            <p class="sub">Friendly answers, regulation-aware.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-people"></i></span> What’s Form 16 Part A
                        vs Part B?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Part A shows your TDS summary & employer details (TRACES-generated).
                        Part B shows your salary breakup, exemptions & deductions used. Cross-check both with AIS/26AS.
                    </div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-arrows-expand"></i></span> Can I revise
                        my return?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes. You may revise up to 31 Dec 2025 (or before assessment) for AY
                        2025-26. Ensure you e-verify the revised ITR.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-exclamation-triangle"></i></span> What if
                        I miss the due date?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">File a belated return by 31 Dec 2025; late fee may apply and some losses
                        can’t be carried forward. Interest may apply on unpaid tax.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-piggy-bank"></i></span> Is standard
                        deduction allowed in new regime?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes, ₹50,000 for AY 2025-26 in both regimes. (Budget proposals indicate
                        higher relief from AY 2026-27 for salaried.)</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact form (kept) -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Tell us about your salary ITR</h2>
            <p class="sub">Share employer count, HRA/LTA, any capital gains/other income, and preferred regime.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/it-salaried">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Income Tax for Salaried">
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
                        <input type="text" class="form-control no-select" value="Income Tax for Salaried" readonly
                            tabindex="-1" aria-readonly="true" aria-label="Income Tax for Salaried">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Employer(s), HRA/LTA, investments (80C/80D), home loan, capital gains/interest/dividends, preferred regime"></textarea>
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