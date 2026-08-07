<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================================
       Mobile-first design tokens
       ========================================= */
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
        --r-10: 10px;
        --r-12: 12px;
        --r-14: 14px;
        --r-16: 16px;
        --r-18: 18px;
        --r-20: 20px;
        --c1: #5b7cfa;
        --c2: #2aa0ff;
        --p1: #8e2de2;
        --p2: #4a00e0;
        --b1: #2193b0;
        --b2: #6dd5ed;
        --g1: #56ab2f;
        --g2: #a8e063;
        --o1: #f7971e;
        --o2: #ffd200;
        --t1: #11998e;
        --t2: #38ef7d;
        --r1: #f85032;
        --r2: #e73827;
        --tbl-head: #eaf2ff;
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

    /* Hero */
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

    /* Section heads */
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

    /* Grids, cards, icons */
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
        background: var(--chip);
        color: #18314f;
        border: 1px solid var(--chip-brd);
        font-weight: 700;
        font-size: .9rem
    }

    /* Colorful tables → stacked cards on phones */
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

    /* Form (UI only) */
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
        border-radius: var(--r-12);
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

    .inq-card .btn-submit:disabled {
        opacity: .7;
        cursor: not-allowed
    }

    /* FAQ & reveal */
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

    .mt-1 {
        margin-top: .25rem
    }

    .mt-2 {
        margin-top: .5rem
    }

    .mt-3 {
        margin-top: .9rem
    }

    .mb-0 {
        margin-bottom: 0
    }

    .mb-1 {
        margin-bottom: .25rem
    }

    .mb-2 {
        margin-bottom: .5rem
    }

    .mb-3 {
        margin-bottom: .9rem
    }
</style>

<section class="hero section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-6">
                <span class="badge-pill"><i class="bi bi-briefcase"></i> Sole Proprietorship</span>
                <h1 class="mt-2">Incorporate your Sole Proprietorship</h1>
                <p class="mb-2">Fast to start, simple to operate. We help you with the right registrations (GST,
                    Udyam/MSME, Shops & Establishment, Professional Tax as applicable) and a clean bank setup so you can
                    focus on business.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= site_url('services/one-person-company') ?>" class="btn-compare mt-1"><i
                            class="bi bi-arrow-left-right"></i> Compare with OPC</a>
                    <a href="<?= site_url('services/private-limited-company') ?>" class="btn-compare mt-1"><i
                            class="bi bi-arrow-left-right"></i> Compare with Pvt Ltd</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Quick start</span>
                    <span class="badge"><i class="bi bi-cash-coin me-1 text-success"></i> Low cost</span>
                    <span class="badge"><i class="bi bi-check2-circle me-1 text-primary"></i> Compliant setup</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Relatable illustration: storefront + owner + checklist -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Storefront, owner, and compliance checklist">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#top)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />
                        <!-- Storefront -->
                        <g transform="translate(36,78)">
                            <rect x="0" y="22" width="280" height="168" rx="14" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="0" y="0" width="280" height="44" rx="12" fill="url(#vio)" opacity=".95" />
                            <rect x="18" y="64" width="80" height="84" rx="10" fill="#e6f0ff" />
                            <rect x="112" y="64" width="150" height="14" rx="7" fill="#c9d7ea" />
                            <rect x="112" y="86" width="150" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="112" y="106" width="130" height="10" rx="5" fill="#eaf2ff" />
                            <rect x="112" y="126" width="170" height="10" rx="5" fill="#e6f7ff" />
                        </g>
                        <!-- Owner -->
                        <g transform="translate(360,90)">
                            <circle cx="46" cy="40" r="26" fill="url(#blu)" />
                            <rect x="24" y="66" width="44" height="56" rx="12" fill="#eaf2ff" />
                            <rect x="18" y="122" width="56" height="10" rx="6" fill="#dbe6f5" />
                        </g>
                        <!-- Checklist card -->
                        <g transform="translate(440,198)">
                            <rect x="0" y="0" width="180" height="120" rx="14" fill="#ffffff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="16" y="16" width="120" height="10" rx="5" fill="#c9d7ea" />
                            <g transform="translate(16,40)">
                                <circle r="6" fill="url(#grn)" />
                                <rect x="14" y="-6" width="112" height="12" rx="6" fill="#eaf7ff" />
                            </g>
                            <g transform="translate(16,66)">
                                <circle r="6" fill="url(#grn)" />
                                <rect x="14" y="-6" width="132" height="12" rx="6" fill="#eaf7ff" />
                            </g>
                            <g transform="translate(16,92)">
                                <circle r="6" fill="url(#grn)" />
                                <rect x="14" y="-6" width="90" height="12" rx="6" fill="#eaf7ff" />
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
            <h2 class="ttl">What is a Sole Proprietorship?</h2>
            <p class="sub">A business owned and controlled by one person. Easiest to start and operate, with minimal
                formalities. Liability remains with the proprietor personally, so smart registration and clean banking
                matter.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-rocket-takeoff"></i></div>
                    <div>
                        <h6>Quick to start</h6>
                        <p>Begin operations with basic registrations as applicable.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-gear"></i></div>
                    <div>
                        <h6>Low compliance</h6>
                        <p>Straightforward bookkeeping and returns (tax/GST where applicable).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon"></i></div>
                    <div>
                        <h6>Unlimited liability</h6>
                        <p>Business liabilities are personal—risk management is essential.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- When is it right for you? -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bounding-box-circles"></i> Fit</span>
            <h2 class="ttl">Who should choose a Proprietorship?</h2>
            <p class="sub">Ideal for solo operators, early tests, and micro businesses without equity funding plans.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-bag"></i></div>
                    <div>
                        <h6>Solo sellers</h6>
                        <p>D2C sellers, local services, freelancers.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-cart3"></i></div>
                    <div>
                        <h6>Small retail</h6>
                        <p>Shops, boutiques, online marketplaces.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-pencil-square"></i></div>
                    <div>
                        <h6>Consultants/Creators</h6>
                        <p>Bill simply under one PAN, keep costs low.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Registrations & Essentials -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-clipboard-check"></i> Essentials</span>
            <h2 class="ttl">Registrations & setup checklist</h2>
            <p class="sub">What you may need depends on your state, turnover and activity.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-card-checklist"></i></span> Registrations (as
                    applicable)</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> GST Registration (if turnover/activity
                        triggers)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Udyam (MSME) for benefits & recognition</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Shops & Establishment (state-specific)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Professional Tax (in applicable states)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Trade/Local licences (as required)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-bank"></i></span> Banking & brand basics</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> Current account in the trade name</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Letterheads/invoices with trade name, GSTIN (if
                        any), address</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Optional: trademark your brand</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Documents -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-folder2-open"></i> Documents</span>
            <h2 class="ttl">Checklist to get started</h2>
            <p class="sub">Keep clear scans; ensure consistency across all proofs.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-purple"><i class="bi bi-person-badge"></i></span> Proprietor KYC</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> PAN & Aadhaar (Indians) / Passport (foreign
                        nationals)</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Address proof: Passport/Voter ID/Driving
                        Licence</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Recent bank/utility (≤3 months), photo &
                        signature</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-geo-alt"></i></span> Office/Shop proof</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Latest utility bill/property tax</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Rent Agreement/Ownership proof & Owner NOC</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Process (Colorful table → cards) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-3"></i> Process</span>
            <h2 class="ttl">Proprietorship setup timeline</h2>
            <p class="sub">Indicative; varies by state portal, bank and documentation quality.</p>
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
                        <td data-label="Step">KYC & Trade Name</td>
                        <td data-label="What happens">Confirm business name & activity; collect proofs.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-info-circle-fill"></i>
                                Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">1–3</td>
                        <td data-label="Step">Udyam + Local Licence</td>
                        <td data-label="What happens">Apply for Udyam and Shops & Establishment (if required).</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-pencil-square"></i> Draft</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">2–5</td>
                        <td data-label="Step">GST (if applicable)</td>
                        <td data-label="What happens">File GST registration with address & KYC proofs.</td>
                        <td data-label="Status"><span class="tag warn"><i class="bi bi-clock-history"></i> Varies</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Day">3–6</td>
                        <td data-label="Step">Bank A/c</td>
                        <td data-label="What happens">Open current account; enable online banking & UPI.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-patch-check-fill"></i> Approved</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Taxes snapshot (cards on mobile) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-cash-stack"></i> Taxes</span>
            <h2 class="ttl">Taxation snapshot (proprietor)</h2>
            <p class="sub">Income is taxed in the proprietor’s hands. Choose the right method with your advisor.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>Regular books</h6>
                        <p>Maintain books, claim actual expenses, file ITR accordingly.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-clipboard-data"></i></div>
                    <div>
                        <h6>Presumptive options</h6>
                        <p>Eligible small businesses/professionals may opt for presumptive schemes (subject to
                            conditions).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-credit-card-2-front"></i></div>
                    <div>
                        <h6>TDS/GST</h6>
                        <p>Apply TDS/GST rules if applicable to your activity and turnover.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-2 reveal">
            <i class="bi bi-shield-exclamation"></i>
            <span class="ms-1">This is general information. Consult your tax professional for the latest thresholds and
                applicability.</span>
        </div>
    </div>
</section>

<!-- Compare Proprietorship vs OPC vs Pvt Ltd -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-columns-gap"></i> Compare</span>
            <h2 class="ttl">Proprietorship vs OPC vs Pvt Ltd</h2>
            <p class="sub">See the trade-offs in liability, compliance, banking, and funding readiness.</p>
        </div>

        <!-- Phone: card layout -->
        <div class="d-block d-sm-none">
            <div class="grid">
                <div class="tile reveal">
                    <h6><span class="badge-sm g-orange"><i class="bi bi-person"></i></span> Proprietorship</h6>
                    <ul class="list">
                        <li><i class="bi bi-exclamation-octagon text-danger"></i> Unlimited liability</li>
                        <li><i class="bi bi-gear"></i> Lowest compliance</li>
                        <li><i class="bi bi-bank"></i> Banking acceptance varies by documents</li>
                    </ul>
                </div>
                <div class="tile reveal">
                    <h6><span class="badge-sm g-teal"><i class="bi bi-person-fill"></i></span> OPC</h6>
                    <ul class="list">
                        <li><i class="bi bi-shield-check text-success"></i> Limited liability</li>
                        <li><i class="bi bi-person-badge"></i> Nominee required</li>
                        <li><i class="bi bi-arrow-left-right"></i> Convert on crossing thresholds</li>
                    </ul>
                </div>
                <div class="tile reveal">
                    <h6><span class="badge-sm g-purple"><i class="bi bi-buildings"></i></span> Pvt Ltd</h6>
                    <ul class="list">
                        <li><i class="bi bi-shield-lock"></i> Limited liability, investor friendly</li>
                        <li><i class="bi bi-people"></i> 2+ members, ESOP capable</li>
                        <li><i class="bi bi-journal-text"></i> Higher governance</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- ≥576px: colorful table -->
        <div class="table-wrap d-none d-sm-block reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Aspect</th>
                        <th>Proprietorship</th>
                        <th>OPC</th>
                        <th>Private Ltd</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Aspect">Liability</td>
                        <td data-label="Proprietorship"><span class="tag warn"><i class="bi bi-exclamation-octagon"></i>
                                Unlimited</span></td>
                        <td data-label="OPC"><span class="tag"><i class="bi bi-shield-check"></i> Limited</span></td>
                        <td data-label="Private Ltd"><span class="tag"><i class="bi bi-shield-lock"></i> Limited</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Setup speed</td>
                        <td data-label="Proprietorship">Fastest</td>
                        <td data-label="OPC">Fast</td>
                        <td data-label="Private Ltd">Moderate</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Compliance</td>
                        <td data-label="Proprietorship">Low</td>
                        <td data-label="OPC">Moderate</td>
                        <td data-label="Private Ltd">Higher</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Funding/ESOP</td>
                        <td data-label="Proprietorship">Not investor-friendly</td>
                        <td data-label="OPC">Limited</td>
                        <td data-label="Private Ltd"><span class="tag info"><i class="bi bi-stars"></i> VC & ESOP
                                ready</span></td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Banking/vendor</td>
                        <td data-label="Proprietorship">Varies by docs</td>
                        <td data-label="OPC">Good</td>
                        <td data-label="Private Ltd">Very good</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQs -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions</h2>
            <p class="sub">Clear answers to help you move quickly.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-stopwatch"></i></span> How fast can I
                        start?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Often within a few days once KYC and applicable registrations are filed
                        correctly.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-exclamation-triangle"></i></span> Do I
                        need GST?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Only if your turnover or the nature/location of supplies requires it.
                        We’ll guide you based on your case.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-bank"></i></span> Can I open a current
                        account without GST?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Banks typically accept alternate proofs (e.g., Udyam, Shop Act licence)
                        as per their KYC policy.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-person-lock"></i></span> What about
                        liability?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Liability is personal in a proprietorship. Use contracts, insurance, and
                        prudent credit limits to manage risk.</div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-shield-exclamation"></i>
            <span class="ms-1">This page is for general information only and is not legal or tax advice. Rules, forms
                and timelines may change.</span>
        </div>
    </div>
</section>

<!-- Contact form (UI only, no backend wiring here) -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Tell us about your proprietorship plan</h2>
            <p class="sub">We’ll reply with a registration checklist, timelines & banking guidance.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="services/sole-proprietorship">
                <input type="hidden" name="source_form" value="service-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Sole Proprietorship Registration">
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
                        <label class="form-label" for="trade_name">Proprietorship (Trade) Name</label>
                        <input id="trade_name" type="text" name="trade_name" class="form-control"
                            placeholder="Your trade/brand name">
                    </div>
                    <div class="col-12">
                        <input type="text" class="form-control no-select" value="Sole Proprietorship Setup" readonly
                            tabindex="-1" aria-readonly="true" aria-label="Sole Proprietorship Setup">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Tell us about your activity, turnover, and city"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn-submit"><i class="bi bi-send-fill me-1"></i> Submit
                            Inquiry</button>
                    </div>
                </div>
            </form>
            <p class="mt-2 mb-0 small text-secondary"><i class="bi bi-shield-lock-fill me-1 text-primary"></i> We
                respect your privacy and will contact you only for this request.</p>
        </div>
    </div>
</section>

<script>
    // Reveal on view
    (function () {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window) || els.length === 0) { els.forEach(e => e.classList.add('show')); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(ent => { if (ent.isIntersecting) { ent.target.classList.add('show'); io.unobserve(ent.target); } });
        }, { threshold: 0.12 });
        els.forEach(e => io.observe(e));
    })();
</script>