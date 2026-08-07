<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================================
   Mobile-first design tokens
   ========================================= */
    :root {
        --ink: #0f172a;
        --ink-2: #162132;
        --muted: #475569;
        --bg: #ffffff;
        --bg-soft: #f7fbff;
        --brd: rgba(15, 23, 42, .10);
        --card: #ffffff;
        --shadow-1: 0 8px 18px rgba(2, 6, 23, .06);
        --shadow-2: 0 16px 34px rgba(2, 6, 23, .10);
        --r-10: 10px;
        --r-12: 12px;
        --r-14: 14px;
        --r-16: 16px;
        --r-18: 18px;
        --r-20: 20px;

        /* Brand accents & gradients */
        --c1: #5b7cfa;
        --c2: #2aa0ff;
        /* blue gradient */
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

        --tbl-head: #eaf2ff;
        --tbl-alt: #fbfdff;
        --chip: #eef6ff;
        --chip-brd: rgba(13, 110, 253, .18);
    }

    /* =========================================
   Global spacing & layout (Mobile-first)
   ========================================= */
    .section {
        padding: 1rem 0;
    }

    @media(min-width:576px) {
        .section {
            padding: 1.25rem 0;
        }
    }

    @media(min-width:992px) {
        .section {
            padding: 1.75rem 0;
        }
    }

    .container {
        max-width: 1140px;
    }

    /* =========================================
   Hero
   ========================================= */
    .hero {
        position: relative;
        isolation: isolate;
        padding: 2rem 0 1.5rem;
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
        font-size: .92rem;
    }

    .hero h1 {
        color: var(--ink-2);
        font-weight: 900;
        line-height: 1.1;
    }

    .hero p {
        color: var(--muted);
        font-weight: 500;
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
        transition: transform .16s ease, filter .16s ease;
    }

    .btn-compare:hover {
        transform: translateY(-2px);
        filter: brightness(1.05);
    }

    .badges .badge {
        background: #fff;
        color: #1e293b;
        border: 1px solid var(--brd);
        font-weight: 700;
    }

    /* Illustrator card */
    .illus {
        background: rgba(255, 255, 255, .92);
        border: 1px solid var(--brd);
        border-radius: var(--r-18);
        box-shadow: var(--shadow-2);
        padding: .8rem;
    }

    /* =========================================
   Section heads
   ========================================= */
    .head {
        text-align: center;
        margin-bottom: .85rem;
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
        font-size: .92rem;
    }

    .ttl {
        margin: .45rem 0 .2rem;
        color: #172234;
        font-weight: 900;
        font-size: clamp(1.3rem, 1.4vw + .9rem, 2rem);
    }

    .sub {
        color: var(--muted);
        margin: 0;
        font-weight: 500;
    }

    /* =========================================
   Cards, grids & colorful icons
   ========================================= */
    .grid {
        display: grid;
        gap: .85rem;
        grid-template-columns: 1fr;
    }

    @media(min-width:576px) {
        .grid--2 {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(min-width:992px) {
        .grid--3 {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .card,
    .tile {
        background: var(--card);
        border: 1px solid var(--brd);
        border-radius: var(--r-14);
        padding: 1rem;
        box-shadow: var(--shadow-1);
    }

    .fx {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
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
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35);
    }

    .g-purple {
        background: linear-gradient(135deg, var(--p1), var(--p2));
    }

    .g-blue {
        background: linear-gradient(135deg, var(--b1), var(--b2));
    }

    .g-green {
        background: linear-gradient(135deg, var(--g1), var(--g2));
    }

    .g-orange {
        background: linear-gradient(135deg, var(--o1), var(--o2));
        color: #1f1f1f;
    }

    .g-teal {
        background: linear-gradient(135deg, var(--t1), var(--t2));
    }

    .g-red {
        background: linear-gradient(135deg, var(--r1), var(--r2));
    }

    .card h6 {
        margin: 0;
        color: #142033;
        font-weight: 900;
    }

    .card p {
        margin: .22rem 0 0;
        color: #516276;
        font-weight: 600;
    }

    .tile h6 {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-weight: 900;
        color: var(--ink);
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
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35);
    }

    .list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .list li {
        display: flex;
        gap: .55rem;
        align-items: flex-start;
        padding: .35rem 0;
        color: #41556d;
        font-weight: 600;
    }

    .list i {
        margin-top: .2rem;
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
        font-size: .9rem;
    }

    /* =========================================
   COLORFUL TABLES — Mobile-first “stacked cards”
   ========================================= */
    .table-wrap {
        margin: 0 -.5rem;
    }

    @media(min-width:576px) {
        .table-wrap {
            margin: 0;
        }
    }

    /* Phones: stacked card rows */
    .tbl {
        width: 100%;
        border: 0;
    }

    .tbl thead {
        display: none;
    }

    .tbl tr {
        display: block;
        background: #fff;
        border: 1px solid var(--brd);
        border-radius: var(--r-14);
        box-shadow: var(--shadow-1);
        margin: .6rem .5rem;
        overflow: hidden;
        /* enter animation (also used on desktop) */
        animation: rowIn .5s ease both;
    }

    .tbl td {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: .75rem;
        padding: .75rem .9rem;
        border-bottom: 1px solid var(--brd);
        background: var(--tbl-alt);
    }

    .tbl td:last-child {
        border-bottom: 0;
    }

    .tbl td::before {
        content: attr(data-label);
        font-weight: 800;
        color: #0f172a;
        min-width: 44%;
    }

    .tbl .tag {
        display: inline-block;
        padding: .22rem .5rem;
        border-radius: 999px;
        background: #e7f7ef;
        color: #0b5b2a;
        font-weight: 700;
        font-size: .8rem;
    }

    .tbl .tag.warn {
        background: #fff3d4;
        color: #7a4b00;
    }

    .tbl .tag.info {
        background: #e6f0ff;
        color: #114a9c;
    }

    /* ≥576px: real table with colorful head, hover, and animations */
    @media(min-width:576px) {
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .tbl {
            min-width: 680px;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid var(--brd);
            border-radius: var(--r-14);
            overflow: hidden;
        }

        .tbl thead {
            display: table-header-group;
        }

        .tbl tr {
            display: table-row;
            margin: 0;
            box-shadow: none;
        }

        .tbl th {
            padding: .85rem;
            background: linear-gradient(135deg, #e9f0ff, #f6fbff);
            color: #0f172a;
            font-weight: 900;
            border-bottom: 1px solid var(--brd);
        }

        .tbl td {
            display: table-cell;
            padding: .8rem;
            border-bottom: 1px solid var(--brd);
            background: #fff;
        }

        .tbl tr:nth-child(odd) td {
            background: var(--tbl-alt);
        }

        .tbl tr:hover td {
            background: #eaf7ff;
            transition: background .25s ease;
        }

        .tbl td::before {
            content: none;
        }
    }

    /* Row animation */
    @keyframes rowIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    /* =========================================
   Form — mobile friendly with lighter text on button
   ========================================= */
    .inq {
        padding: 1.25rem 0;
    }

    .inq-card {
        background: #fff;
        border: 1px solid var(--brd);
        border-radius: var(--r-18);
        padding: 1rem;
        box-shadow: var(--shadow-2);
    }

    .form-label {
        font-weight: 800;
        color: #0f172a;
    }

    .form-control {
        border: 1px solid rgba(0, 0, 0, .12);
        border-radius: 12px;
        padding: .68rem .8rem;
    }

    .form-control:focus {
        border-color: #6a11cb;
        box-shadow: none;
    }

    .no-select {
        user-select: none;
        pointer-events: none;
        background: #f8fafc;
        color: #334155;
    }

    .inq-card .btn-submit {
        -webkit-appearance: none;
        appearance: none;
        width: 100%;
        border: 0;
        border-radius: var(--r-12);
        padding: 1rem 1.1rem;
        color: #fff;
        font-weight: 600;
        letter-spacing: .15px;
        font-size: 1rem;
        background-image: linear-gradient(135deg, var(--c1), var(--c2));
        box-shadow: 0 14px 26px rgba(42, 160, 255, .22);
        transition: transform .16s ease, filter .16s ease;
        text-decoration: none !important;
    }

    .inq-card .btn-submit:hover {
        transform: translateY(-2px);
        filter: brightness(1.05);
    }

    .inq-card .btn-submit:active {
        transform: translateY(0);
        filter: brightness(.98);
    }

    .inq-card .btn-submit:disabled {
        opacity: .7;
        cursor: not-allowed;
    }

    /* =========================================
   FAQ / Reveal animations
   ========================================= */
    .accordion .accordion-item {
        border: 1px solid var(--brd);
        border-radius: var(--r-14);
        overflow: hidden;
        box-shadow: var(--shadow-1);
    }

    .accordion .accordion-button {
        padding: 1rem;
    }

    .accordion .accordion-button:not(.collapsed) {
        background: #eef6ff;
        color: #0f172a;
    }

    .badge-round {
        width: 28px;
        height: 28px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35);
    }

    .fb-blue {
        background: linear-gradient(135deg, var(--b1), var(--b2));
    }

    .fb-vio {
        background: linear-gradient(135deg, var(--p1), var(--p2));
    }

    .fb-teal {
        background: linear-gradient(135deg, var(--t1), var(--t2));
    }

    .fb-ora {
        background: linear-gradient(135deg, var(--o1), var(--o2));
        color: #1f1f1f;
    }

    .reveal {
        opacity: 0;
        transform: translateY(14px);
    }

    .reveal.show {
        opacity: 1;
        transform: none;
        transition: .6s ease;
    }

    @media(prefers-reduced-motion:reduce) {

        .reveal,
        .reveal.show {
            transition: none;
        }
    }

    /* Small utilities */
    .mt-1 {
        margin-top: .25rem;
    }

    .mt-2 {
        margin-top: .5rem;
    }

    .mt-3 {
        margin-top: .9rem;
    }

    .mb-0 {
        margin-bottom: 0;
    }

    .mb-1 {
        margin-bottom: .25rem;
    }

    .mb-2 {
        margin-bottom: .5rem;
    }

    .mb-3 {
        margin-bottom: .9rem;
    }
</style>

<section class="hero section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-6">
                <span class="badge-pill"><i class="bi bi-stars"></i> Limited Liability Partnership (LLP)</span>
                <h1 class="mt-2">Incorporate Limited Liability Partnership with Confidence</h1>
                <p class="mb-2">Enjoy limited liability with partnership-style control and lighter annual compliance. We
                    manage RUN-LLP, FiLLiP, LLP Agreement & PAN/TAN while you focus on delivery.</p>
                <a href="<?= site_url('services/private-limited-company') ?>" class="btn-compare mt-1"><i
                        class="bi bi-arrow-left-right"></i> Compare with Private Limited Company</a>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-primary"></i> MCA-compliant</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Fast processing</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-success"></i> CA-reviewed</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Lightweight vector illustration -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Partners, agreement and shield">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#top)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />
                        <g transform="translate(48,78)">
                            <rect x="0" y="0" width="300" height="200" rx="14" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="18" y="18" width="180" height="14" rx="7" fill="#c9d7ea" />
                            <rect x="18" y="42" width="236" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="18" y="62" width="216" height="10" rx="5" fill="#e6eefb" />
                            <g transform="translate(18,132)">
                                <rect x="0" y="0" width="146" height="30" rx="12" fill="url(#vio)" />
                                <text x="73" y="20" text-anchor="middle" font-family="Inter,system-ui" font-size="12"
                                    fill="#fff" font-weight="700">LLP AGREEMENT</text>
                            </g>
                        </g>
                        <g transform="translate(380,86)">
                            <g>
                                <circle cx="48" cy="40" r="26" fill="url(#blu)" />
                                <rect x="26" y="66" width="44" height="54" rx="10" fill="#eaf2ff" />
                            </g>
                            <g transform="translate(120,0)">
                                <circle cx="48" cy="40" r="26" fill="url(#grn)" />
                                <rect x="26" y="66" width="44" height="54" rx="10" fill="#ecfff6" />
                            </g>
                            <g transform="translate(38,88)">
                                <path d="M0,20 C16,4 42,4 58,20 L58,20 C74,4 100,4 116,20" fill="none"
                                    stroke="url(#vio)" stroke-width="10" stroke-linecap="round" />
                            </g>
                        </g>
                        <g transform="translate(480,212)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z" fill="url(#vio)"
                                opacity=".95" />
                            <path d="M54 32 L80 42 V58 C80 70 69 82 54 86 C39 82 28 70 28 58 V42 Z" fill="url(#blu)"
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
                            <linearGradient id="grn" x1="0" x2="1">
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
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-lightbulb"></i> Overview</span>
            <h2 class="ttl">What is a Limited Liability Partnership?</h2>
            <p class="sub">A separate legal entity combining partnership flexibility with limited liability. Governed by
                the LLP Act and administered by the MCA.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-building-lock"></i></div>
                    <div>
                        <h6>Separate Entity</h6>
                        <p>Owns property, signs contracts, and is sued/sues in its own name.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <h6>Limited Liability</h6>
                        <p>Partner liability typically capped to agreed contribution.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>Flexible Governance</h6>
                        <p>Rights & duties are contractual via the LLP Agreement.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Advantages vs Limitations (existing, unchanged) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bounding-box-circles"></i> Perspective</span>
            <h2 class="ttl">Advantages & limitations</h2>
            <p class="sub">Choose after balancing flexibility, compliance appetite, and funding plans.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-emoji-smile"></i></span> Advantages</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Lower ongoing compliance vs companies</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Contractual freedom in roles & profit share
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Pass-through style economics in many scenarios
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Easy to add/retire partners with clear clauses
                    </li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-exclamation-triangle"></i></span> Limitations</h6>
                <ul class="list">
                    <li><i class="bi bi-dash-circle text-warning"></i> Not ideal for VC equity/ESOP heavy plans</li>
                    <li><i class="bi bi-dash-circle text-warning"></i> Banking & enterprise vendor onboarding can prefer
                        Pvt Ltd</li>
                    <li><i class="bi bi-dash-circle text-warning"></i> Some sectors need specific regulator approvals
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Process — colorful, mobile stacked table -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-3"></i> Process</span>
            <h2 class="ttl">LLP registration timeline</h2>
            <p class="sub">Indicative; depends on name approval & ROC queries.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th style="width:100px">Day</th>
                        <th>Step</th>
                        <th>What happens</th>
                        <th style="width:140px">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Day">0–1</td>
                        <td data-label="Step">KYC & Scoping</td>
                        <td data-label="What happens">Collect partner KYC, contribution split, office proofs, and object
                            line.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-info-circle-fill"></i>
                                Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">1–3</td>
                        <td data-label="Step">DSC + RUN-LLP</td>
                        <td data-label="What happens">DSCs; submit 2 name options with clear activity description.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-lightning"></i> Fast</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">3–6</td>
                        <td data-label="Step">FiLLiP Drafting</td>
                        <td data-label="What happens">Prepare FiLLiP, subscribers’ sheet, consents, proofs attached.
                        </td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-pencil-square"></i> Draft</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">6–8</td>
                        <td data-label="Step">ROC Filing</td>
                        <td data-label="What happens">File FiLLiP; respond promptly to resubmissions if any.</td>
                        <td data-label="Status"><span class="tag warn"><i class="bi bi-clock-history"></i> Varies</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Day">Varies</td>
                        <td data-label="Step">COI + PAN/TAN</td>
                        <td data-label="What happens">COI issued; PAN/TAN when bundled.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-patch-check-fill"></i> Approved</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Day">+7–20</td>
                        <td data-label="Step">LLP Agreement & Form-3</td>
                        <td data-label="What happens">Stamp (state-wise), execute & file Form-3 in time.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-file-earmark-text"></i>
                                File</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Eligibility & Documents (existing, unchanged) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-clipboard-check"></i> Requirements</span>
            <h2 class="ttl">Eligibility & documents</h2>
            <p class="sub">Mobile cards summarize what you need.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-people"></i></span> Eligibility</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Minimum <strong>2 partners</strong> (DPs must
                        be individuals)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> At least <strong>1 resident Designated
                            Partner</strong></li>
                    <li><i class="bi bi-check2-circle text-success"></i> No minimum capital; cash/kind contribution
                        allowed</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Unique name & lawful objects</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-card-checklist"></i></span> Documents</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> PAN/Passport; Address proof; recent
                        bank/utility (≤3 months)</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Office proofs: utility bill + Rent
                        Agreement/Title & Owner NOC</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Photos, emails, mobiles; DSC paperwork</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Subscribers’ sheet & consents</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Agreement essentials (existing, unchanged) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-file-earmark-text"></i> Agreement</span>
            <h2 class="ttl">LLP Agreement essentials</h2>
            <p class="sub">Your internal rulebook for roles, profits, decisions & exits.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-diagram-2"></i></span> Must-have clauses</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> Contribution & profit share; drawings policy
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> DP powers; reserved matters with thresholds
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Remuneration/interest limits per tax rules</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Admission/retirement/expulsion; exit valuation
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Non-compete, confidentiality, IP & dispute
                        resolution</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-bug"></i></span> Common mistakes</h6>
                <ul class="list">
                    <li><i class="bi bi-x-circle text-danger"></i> Vague voting thresholds → deadlocks</li>
                    <li><i class="bi bi-x-circle text-danger"></i> No exit/valuation method → disputes later</li>
                    <li><i class="bi bi-x-circle text-danger"></i> Not updating Agreement after partner change</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Compliance calendar — colorful, mobile stacked table (existing) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-check"></i> Calendar</span>
            <h2 class="ttl">Annual & event-based compliances</h2>
            <p class="sub">Stay current to avoid penalties.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>What</th>
                        <th>Notes</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="When">April</td>
                        <td data-label="What">Close books; collect proofs</td>
                        <td data-label="Notes">Prep for Form-11 & Form-8</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-tools"></i> Prep</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">May</td>
                        <td data-label="What">Form-11</td>
                        <td data-label="Notes">Annual Return (typically by 30 May)</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-upload"></i> File</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">Jun–Jul</td>
                        <td data-label="What">Tax provisioning</td>
                        <td data-label="Notes">Advance tax/TDS where applicable</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-cash-coin"></i> Tax</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">Oct</td>
                        <td data-label="What">Form-8</td>
                        <td data-label="Notes">Statement of A/c & Solvency (by 30 Oct)</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-clipboard2-check"></i> File</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">Jul/Oct</td>
                        <td data-label="What">ITR (LLP)</td>
                        <td data-label="Notes">Non-audit vs audit timelines</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-receipt"></i> ITR</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">Event-based</td>
                        <td data-label="What">Partner/Contribution/Office change</td>
                        <td data-label="Notes">File respective forms promptly</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-exclamation-triangle"></i>
                                Event</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ======= NEW CONTENT BLOCKS (Mobile-first, icon-rich) ======= -->

<!-- Who should choose LLP -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-people"></i> Fitment</span>
            <h2 class="ttl">Who should choose an LLP?</h2>
            <p class="sub">Great for professionals, service firms, and small partnerships prioritizing control &
                simplicity.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-briefcase"></i></div>
                    <div>
                        <h6>Professional firms</h6>
                        <p>Agencies, consultancies, tech services, design studios.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <h6>Family partnerships</h6>
                        <p>Clear roles, capital/withdrawal rules, and smooth exits.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Capital-light</h6>
                        <p>Where VC/ESOP isn’t the primary plan for now.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LLP vs Pvt Ltd — quick comparison (colorful, stacked on mobile) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-arrow-left-right"></i> Compare</span>
            <h2 class="ttl">LLP vs Private Limited Company (quick look)</h2>
            <p class="sub">Same content in both views; phones see cards, desktops see an animated colorful table.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>LLP</th>
                        <th>Pvt Ltd</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Feature">Ownership</td>
                        <td data-label="LLP"><span class="tag info">Partners</span></td>
                        <td data-label="Pvt Ltd"><span class="tag">Shareholders</span></td>
                        <td data-label="Note">LLP Agreement vs MoA/AoA</td>
                    </tr>
                    <tr>
                        <td data-label="Feature">Governance</td>
                        <td data-label="LLP">Contractual</td>
                        <td data-label="Pvt Ltd">Companies Act heavy</td>
                        <td data-label="Note"><span class="tag warn">Trade-off</span></td>
                    </tr>
                    <tr>
                        <td data-label="Feature">Funding</td>
                        <td data-label="LLP">Limited VC appetite</td>
                        <td data-label="Pvt Ltd"><span class="tag info">VC-friendly</span></td>
                        <td data-label="Note">ESOPs easier in Pvt Ltd</td>
                    </tr>
                    <tr>
                        <td data-label="Feature">Compliance</td>
                        <td data-label="LLP">Lighter</td>
                        <td data-label="Pvt Ltd">Heavier</td>
                        <td data-label="Note">Annual filings differ</td>
                    </tr>
                    <tr>
                        <td data-label="Feature">Tax</td>
                        <td data-label="LLP">Partnership tax regime</td>
                        <td data-label="Pvt Ltd">Corporate regime</td>
                        <td data-label="Note">Subject to changes</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Costs & Government touchpoints (informational; not pricing plans) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bank2"></i> Touchpoints</span>
            <h2 class="ttl">Government touchpoints & documents flow</h2>
            <p class="sub">What you’ll interact with during the journey.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Stage</th>
                        <th>Portal/Form</th>
                        <th>Output</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Stage">Name Reservation</td>
                        <td data-label="Portal/Form">RUN-LLP</td>
                        <td data-label="Output">Approved name</td>
                        <td data-label="Notes"><span class="tag info">2 options</span> Clear activity description helps
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Incorporation</td>
                        <td data-label="Portal/Form">FiLLiP</td>
                        <td data-label="Output">COI, PAN/TAN (bundled)</td>
                        <td data-label="Notes">Respond fast to resubmissions</td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Agreement</td>
                        <td data-label="Portal/Form">Form-3</td>
                        <td data-label="Output">Agreement on record</td>
                        <td data-label="Notes"><span class="tag warn">State stamp duty</span> varies by capital</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="tile mt-2 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Stamp duty differs by state and contribution—ensure correct valuation & stamping
                window.</span>
        </div>
    </div>
</section>

<!-- Post-incorporation checklist -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-clipboard2-check"></i> Next steps</span>
            <h2 class="ttl">Post-incorporation checklist</h2>
            <p class="sub">What to do immediately after receiving the COI.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-bank"></i></div>
                    <div>
                        <h6>Open current account</h6>
                        <p>Board/partner resolution + KYC, COI & PAN/TAN.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Deposit contribution</h6>
                        <p>Record entries; issue capital acknowledgement.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-journals"></i></div>
                    <div>
                        <h6>Registers & minutes</h6>
                        <p>Maintain partner register, minutes, resolutions.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>Tax & GST</h6>
                        <p>Assess GST threshold & TDS applicability early.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-envelope-paper-heart"></i></div>
                    <div>
                        <h6>Vendor onboarding</h6>
                        <p>Share statutory docs with key clients/vendors.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon"></i></div>
                    <div>
                        <h6>Event filings</h6>
                        <p>File timely on partner/office/contribution changes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Name & trademark tips -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-type-bold"></i> Naming</span>
            <h2 class="ttl">Name & trademark tips</h2>
            <p class="sub">Reduce resubmissions with strong choices.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-search"></i></span> Check conflicts</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> MCA name search—avoid identical/similar results
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Basic trademark search in relevant classes</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-badge-ad"></i></span> Be descriptive & lawful</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Add an activity word (e.g., “Consulting”,
                        “Technology”)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Words like “Bank” need prior approvals</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Deliverables you receive -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-box-seam"></i> Deliverables</span>
            <h2 class="ttl">What you receive from us</h2>
            <p class="sub">Neat, organized, and bank-ready documentation.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-patch-check-fill"></i></div>
                    <div>
                        <h6>COI + PAN/TAN</h6>
                        <p>Official incorporation + tax IDs (when bundled).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-filetype-pdf"></i></div>
                    <div>
                        <h6>Filed forms set</h6>
                        <p>RUN-LLP, FiLLiP, Form-3, acknowledgements.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-journal-bookmark-fill"></i></div>
                    <div>
                        <h6>LLP Agreement</h6>
                        <p>Executed copy + key clause summary.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ (existing) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions</h2>
            <p class="sub">Quick answers to help you decide confidently.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#a1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-stopwatch"></i></span> How long does
                        incorporation take?
                    </button>
                </h2>
                <div id="a1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Usually 7–12 working days based on name approval, documentation quality
                        and ROC workload.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a2">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-person-check"></i></span> Is a resident
                        Designated Partner mandatory?
                    </button>
                </h2>
                <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes—at least one designated partner must meet the residency requirement.
                    </div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a3">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-geo-alt"></i></span> Do we need a
                        physical office?
                    </button>
                </h2>
                <div id="a3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes—a registered office in India with valid proofs; Owner’s NOC if
                        rented/shared.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-journal-check"></i></span> Annual
                        compliances?
                    </button>
                </h2>
                <div id="a4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Form-11 (Annual Return), Form-8 (A/c & Solvency), Income-tax return, and
                        TDS/GST returns if applicable.</div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-shield-exclamation"></i>
            <span class="ms-1">This page provides general information and is not legal advice. Rules/forms/timelines may
                change with MCA/ROC notifications.</span>
        </div>
    </div>
</section>

<!-- Inquiry Form (UI only) -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Tell us about your LLP plans</h2>
            <p class="sub">We’ll reply with a checklist, timelines & compliance guidance.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="services/limited-liability-partnership">
                <input type="hidden" name="source_form" value="service-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Limited Liability Partnership Incorporation">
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
                        <label class="form-label" for="llp_name">Proposed LLP Name</label>
                        <input id="llp_name" type="text" name="llp_name" class="form-control"
                            placeholder="Your preferred LLP name">
                    </div>
                    <div class="col-12">
                        <!-- Read-only context (no label) -->
                        <input type="text" class="form-control no-select"
                            value="Limited Liability Partnership Incorporation" readonly tabindex="-1"
                            aria-readonly="true" aria-label="Limited Liability Partnership Incorporation">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Tell us about your requirements or questions"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn-submit"><i class="bi bi-send-fill me-1"></i> Submit
                            Inquiry</button>
                    </div>
                </div>
            </form>
            <p class="mt-2 mb-0 small text-secondary">
                <i class="bi bi-shield-lock-fill me-1 text-primary"></i>
                We respect your privacy and will contact you only regarding this request.
            </p>
        </div>
    </div>
</section>



<script>
    /* Reveal on view (lightweight) */
    (function () {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window) || els.length === 0) { els.forEach(e => e.classList.add('show')); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(ent => { if (ent.isIntersecting) { ent.target.classList.add('show'); io.unobserve(ent.target); } });
        }, { threshold: 0.12 });
        els.forEach(e => io.observe(e));
    })();
</script>