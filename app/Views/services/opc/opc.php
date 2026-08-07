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

    /* Cards, grids, icons */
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

    /* Small utils */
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
                <span class="badge-pill"><i class="bi bi-person-fill"></i> One Person Company (OPC)</span>
                <h1 class="mt-2">Incorporate Your One Person Company</h1>
                <p class="mb-2">Limited liability for solo founders with a mandatory nominee, simple decision-making,
                    and smoother banking & vendor onboarding than proprietorship.</p>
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
                    <!-- Relatable lightweight illustration: founder + nominee + shield -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Solo founder with nominee and legal shield">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#top)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />
                        <g transform="translate(40,80)">
                            <rect x="0" y="0" width="280" height="198" rx="14" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="18" y="18" width="180" height="14" rx="7" fill="#c9d7ea" />
                            <rect x="18" y="42" width="236" height="10" rx="5" fill="#dbe6f5" />
                            <g transform="translate(18,130)">
                                <rect x="0" y="0" width="116" height="30" rx="12" fill="url(#vio)" />
                                <text x="58" y="20" text-anchor="middle" font-family="Inter,system-ui" font-size="12"
                                    fill="#fff" font-weight="700">SPICe+</text>
                            </g>
                        </g>
                        <g transform="translate(360,86)">
                            <g>
                                <circle cx="46" cy="38" r="26" fill="url(#blu)" />
                                <rect x="24" y="64" width="44" height="54" rx="10" fill="#eaf2ff" />
                            </g>
                            <g transform="translate(110,8)">
                                <circle cx="40" cy="32" r="18" fill="url(#grn)" />
                                <rect x="22" y="52" width="36" height="40" rx="10" fill="#ecfff6" />
                                <rect x="12" y="48" width="56" height="12" rx="6" fill="#d7f0e2" />
                            </g>
                        </g>
                        <g transform="translate(480,210)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z" fill="url(#vio)"
                                opacity=".95" />
                            <path d="M38 50 L70 36 L70 74 L38 88 Z" fill="url(#blu)" opacity=".95" />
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
            <h2 class="ttl">What is a One Person Company (OPC)?</h2>
            <p class="sub">A separate legal entity for a single shareholder with limited liability and a mandatory
                nominee. Governed by the Companies Act and administered by the MCA.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-building-lock"></i></div>
                    <div>
                        <h6>Separate Legal Entity</h6>
                        <p>Own assets, sign contracts, sue & be sued in its own name.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <h6>Limited Liability</h6>
                        <p>Member’s liability limited to unpaid shares.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-person-badge"></i></div>
                    <div>
                        <h6>Nominee Required</h6>
                        <p>Nominee’s prior consent; can be changed with due filing.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Eligibility & Key Limits -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-clipboard-check"></i> Requirements</span>
            <h2 class="ttl">Eligibility & key limits</h2>
            <p class="sub">Check if OPC fits your stage and compliance appetite.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-people"></i></span> Eligibility</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> 1 member/shareholder; 1 nominee (mandatory)
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> 1 director minimum (can be the same person)
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Resident Indian requirement for member/nominee
                        as per rules</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Unique name & lawful objects</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-exclamation-triangle"></i></span> Conversion
                    triggers</h6>
                <ul class="list">
                    <li><i class="bi bi-info-circle text-primary"></i> On breaching prescribed turnover/paid-up capital
                        thresholds you must convert (e.g., to Pvt Ltd)</li>
                    <li><i class="bi bi-info-circle text-primary"></i> Some activities need special approvals</li>
                    <li><i class="bi bi-info-circle text-primary"></i> Foreign ownership may need alternate structures
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Documents Checklist -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Documents</span>
            <h2 class="ttl">Checklist to get started</h2>
            <p class="sub">Keep clear scans; ensure KYC consistency across all proofs.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-person-badge"></i></span> Member/Director</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> PAN (Indians) / Passport (foreign nationals)
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Address proof: Aadhaar/Passport/Voter
                        ID/Driving Licence</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Recent bank/utility (≤3 months), photo &
                        specimen signature</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Digital Signature (DSC)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-geo-alt"></i></span> Registered office & Nominee</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Office proofs: latest utility + Rent
                        Agreement/Title & Owner NOC</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Nominee’s KYC + written consent</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Draft objects for MoA</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Process / Timeline (Colorful table → cards on mobile) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-3"></i> Process</span>
            <h2 class="ttl">OPC registration timeline</h2>
            <p class="sub">Indicative; based on name approval & ROC queries.</p>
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
                        <td data-label="Step">KYC & Scoping</td>
                        <td data-label="What happens">Collect KYC, office proofs, objects draft; identify nominee.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-info-circle-fill"></i>
                                Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">1–3</td>
                        <td data-label="Step">Name (SPICe+ A)</td>
                        <td data-label="What happens">Submit unique name with clear activity description.</td>
                        <td data-label="Status"><span class="tag info"><i class="bi bi-lightning"></i> Fast</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">3–7</td>
                        <td data-label="Step">SPICe+ B + MoA/AoA</td>
                        <td data-label="What happens">Prepare forms, attach nominee consent & proofs, AGILE-PRO as
                            applicable.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-pencil-square"></i> Draft</span></td>
                    </tr>
                    <tr>
                        <td data-label="Day">6–10</td>
                        <td data-label="Step">ROC Filing</td>
                        <td data-label="What happens">File & respond promptly to resubmission if any.</td>
                        <td data-label="Status"><span class="tag warn"><i class="bi bi-clock-history"></i> Varies</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Day">Varies</td>
                        <td data-label="Step">COI + PAN/TAN</td>
                        <td data-label="What happens">Certificate of Incorporation issued; PAN/TAN allotted when
                            bundled.</td>
                        <td data-label="Status"><span class="tag"><i class="bi bi-patch-check-fill"></i> Approved</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Governance Essentials -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-2"></i> Governance</span>
            <h2 class="ttl">OPC governance essentials</h2>
            <p class="sub">Focus your AoA for clarity in decision-making & continuity.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-list-check"></i></span> Must-haves</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> Clear objects & powers</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Director authority & reserved matters</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Nominee change workflow</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Banking & contracts signatory clarity</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-bug"></i></span> Common mistakes</h6>
                <ul class="list">
                    <li><i class="bi bi-x-circle text-danger"></i> Ignoring conversion triggers (turnover/capital)</li>
                    <li><i class="bi bi-x-circle text-danger"></i> Not updating nominee details promptly</li>
                    <li><i class="bi bi-x-circle text-danger"></i> Vague powers causing bank/vendor delays</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- OPC vs Proprietorship vs Pvt Ltd (Table/cards responsive) -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-columns-gap"></i> Compare</span>
            <h2 class="ttl">OPC vs Proprietorship vs Pvt Ltd</h2>
            <p class="sub">Understand liability, funding readiness, compliance & continuity.</p>
        </div>

        <!-- Phone: colorful cards (no table) -->
        <div class="d-block d-sm-none">
            <div class="grid">
                <div class="tile reveal">
                    <h6><span class="badge-sm g-purple"><i class="bi bi-person-fill"></i></span> OPC</h6>
                    <ul class="list">
                        <li><i class="bi bi-shield-check text-success"></i> Limited liability</li>
                        <li><i class="bi bi-graph-up"></i> Moderate compliance</li>
                        <li><i class="bi bi-person-badge"></i> Nominee required</li>
                        <li><i class="bi bi-arrow-left-right"></i> Convert when thresholds breached</li>
                    </ul>
                </div>
                <div class="tile reveal">
                    <h6><span class="badge-sm g-orange"><i class="bi bi-person"></i></span> Proprietorship</h6>
                    <ul class="list">
                        <li><i class="bi bi-exclamation-octagon text-danger"></i> Unlimited liability</li>
                        <li><i class="bi bi-gear"></i> Very low compliance</li>
                        <li><i class="bi bi-bank"></i> Banking/vendor acceptance varies</li>
                    </ul>
                </div>
                <div class="tile reveal">
                    <h6><span class="badge-sm g-teal"><i class="bi bi-buildings"></i></span> Pvt Ltd</h6>
                    <ul class="list">
                        <li><i class="bi bi-shield-lock"></i> Limited liability + investor friendly</li>
                        <li><i class="bi bi-people"></i> 2 members minimum</li>
                        <li><i class="bi bi-briefcase"></i> Higher governance & ESOPs possible</li>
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
                        <th>OPC</th>
                        <th>Proprietorship</th>
                        <th>Private Ltd</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Aspect">Liability</td>
                        <td data-label="OPC"><span class="tag"><i class="bi bi-shield-check"></i> Limited</span></td>
                        <td data-label="Proprietorship"><span class="tag warn"><i class="bi bi-exclamation-octagon"></i>
                                Unlimited</span></td>
                        <td data-label="Private Ltd"><span class="tag"><i class="bi bi-shield-lock"></i> Limited</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Members</td>
                        <td data-label="OPC">1 member + 1 nominee</td>
                        <td data-label="Proprietorship">1 proprietor</td>
                        <td data-label="Private Ltd">2–200 shareholders</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Compliance</td>
                        <td data-label="OPC">Moderate (Company Act)</td>
                        <td data-label="Proprietorship">Low</td>
                        <td data-label="Private Ltd">Higher (Board/AGM etc.)</td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Funding/ESOP</td>
                        <td data-label="OPC">Limited options</td>
                        <td data-label="Proprietorship">Not investor-friendly</td>
                        <td data-label="Private Ltd"><span class="tag info"><i class="bi bi-stars"></i> ESOPs,
                                VC-ready</span></td>
                    </tr>
                    <tr>
                        <td data-label="Aspect">Continuity</td>
                        <td data-label="OPC">Nominee ensures continuity</td>
                        <td data-label="Proprietorship">Ends with proprietor</td>
                        <td data-label="Private Ltd">Perpetual succession</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Deliverables -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-box-seam"></i> Deliverables</span>
            <h2 class="ttl">What you receive from us</h2>
            <p class="sub">All filings and documents neatly compiled for banks and partners.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-patch-check-fill"></i></div>
                    <div>
                        <h6>COI</h6>
                        <p>Certificate of Incorporation</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-ticket-perforated"></i></div>
                    <div>
                        <h6>PAN & TAN</h6>
                        <p>Allotment copies</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <h6>MoA & AoA</h6>
                        <p>Final, ROC-approved</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-folder2-open"></i></div>
                    <div>
                        <h6>Filed Forms Set</h6>
                        <p>SPICe+ pack & challans</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-bank"></i></div>
                    <div>
                        <h6>Bank Kit</h6>
                        <p>Intro letter & resolutions</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>Templates</h6>
                        <p>Registers & share certificate formats</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Annual & Event-based Compliances -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-check"></i> Calendar</span>
            <h2 class="ttl">Annual & event-based compliances</h2>
            <p class="sub">Avoid penalties with a simple rhythm of filings.</p>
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
                        <td data-label="When">Quarterly</td>
                        <td data-label="What">TDS/GST</td>
                        <td data-label="Notes">If applicable to activity</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-receipt"></i> Tax</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">Annually</td>
                        <td data-label="What">Financial Statements & ITR</td>
                        <td data-label="Notes">Company audit if thresholds/requirements triggered</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-upload"></i> File</span></td>
                    </tr>
                    <tr>
                        <td data-label="When">Event-based</td>
                        <td data-label="What">Nominee/Director/Office change</td>
                        <td data-label="Notes">File relevant forms within time</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-exclamation-triangle"></i>
                                Event</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Name & Trademark Tips -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-type-bold"></i> Naming</span>
            <h2 class="ttl">Choosing the right OPC name</h2>
            <p class="sub">Reduce resubmissions with a quick pre-check and clear activity hint.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-purple"><i class="bi bi-check2-square"></i></span> Distinct & lawful</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Not identical/too similar to existing names
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Avoid restricted words without approvals</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-journal-text"></i></span> Activity indicator</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-primary"></i> Use words that hint the main object</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Parallel trademark search recommended</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Who should choose OPC -->
<section class="section">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bounding-box-circles"></i> Fit</span>
            <h2 class="ttl">Who is OPC best for?</h2>
            <p class="sub">If you’re starting solo but want liability protection and brand credibility.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-rocket-takeoff"></i></div>
                    <div>
                        <h6>Solo founders</h6>
                        <p>Early validation before bringing in co-founders.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-megaphone"></i></div>
                    <div>
                        <h6>Consultants & Creators</h6>
                        <p>Ring-fence business risk from personal assets.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Service SMBs</h6>
                        <p>Credible banking & vendor onboarding.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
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
                        <span class="badge-round fb-blue me-2"><i class="bi bi-stopwatch"></i></span> How long does OPC
                        incorporation take?
                    </button>
                </h2>
                <div id="a1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Typically 7–12 working days based on name approval, documentation
                        quality, and ROC workload.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a2">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-person-badge"></i></span> Is a nominee
                        mandatory?
                    </button>
                </h2>
                <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes. OPC must have a nominee who gives prior written consent; you can
                        change the nominee later with filings.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a3">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-geo-alt"></i></span> Do I need a physical
                        office?
                    </button>
                </h2>
                <div id="a3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes, a registered office in India with valid proofs; Owner’s NOC if
                        rented/shared.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-arrow-left-right"></i></span> When must
                        OPC convert?
                    </button>
                </h2>
                <div id="a4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">On breaching the prescribed turnover or paid-up capital limits;
                        conversion is typically to a Private Limited Company.</div>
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

<!-- Inquiry Form (UI only; no backend wiring) -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Tell us about your OPC plan</h2>
            <p class="sub">We’ll reply with a checklist, timelines & compliance guidance.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="services/one-person-company">
                <input type="hidden" name="source_form" value="service-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="One Person Company Incorporation">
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
                        <label class="form-label" for="opc_name">Proposed OPC Name</label>
                        <input id="opc_name" type="text" name="opc_name" class="form-control"
                            placeholder="Your preferred OPC name">
                    </div>
                    <div class="col-12">
                        <input type="text" class="form-control no-select" value="One Person Company Incorporation"
                            readonly tabindex="-1" aria-readonly="true" aria-label="One Person Company Incorporation">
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
            <p class="mt-2 mb-0 small text-secondary"><i class="bi bi-shield-lock-fill me-1 text-primary"></i> We
                respect your privacy and will contact you only regarding this request.</p>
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