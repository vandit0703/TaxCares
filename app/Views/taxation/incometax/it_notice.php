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
                <span class="badge-pill"><i class="bi bi-envelope-exclamation"></i> Income Tax Notices &
                    Assessments</span>
                <h1 class="mt-2">Notices, Scrutiny & Assessments — calm, compliant, complete</h1>
                <p class="mb-2">We decode the notice, prepare reconciliations, draft responses with evidence, and
                    represent you across faceless assessments, rectifications, demands and appeals.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#types" class="btn-compare mt-1"><i class="bi bi-inboxes"></i> Types of Notices</a>
                    <a href="#process" class="btn-compare mt-1"><i class="bi bi-diagram-2"></i> Our Process</a>
                    <a href="#timelines" class="btn-compare mt-1"><i class="bi bi-calendar-check"></i> Timelines</a>
                    <a href="#appeals" class="btn-compare mt-1"><i class="bi bi-scales"></i> Appeals</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-success"></i> DIN-verified</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Quick drafting</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-primary"></i> CA/Adv. reviewed</span>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: Envelope → Bell → Shield → Scales -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated tax notice illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#heroTopNTC)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Envelope -->
                        <g transform="translate(40,80)">
                            <rect x="0" y="0" width="260" height="160" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <path d="M0 20 L130 100 L260 20" fill="none" stroke="url(#bluNTC)" stroke-width="6"
                                stroke-linecap="round">
                                <animate attributeName="stroke-dasharray" values="0 500;500 0" dur="1.2s" begin="0.2s"
                                    fill="freeze" />
                            </path>
                            <text x="18" y="142" font-size="12" font-weight="800" font-family="Inter,system-ui"
                                fill="#0f172a">IT NOTICE</text>
                        </g>

                        <!-- Bell -->
                        <g transform="translate(330,100)">
                            <circle cx="60" cy="60" r="60" fill="#fff" stroke="rgba(15,23,42,.06)" />
                            <path d="M60 15c22 0 40 18 40 40v24l10 10H10l10-10V55c0-22 18-40 40-40z"
                                fill="url(#oraNTC)" />
                            <circle cx="60" cy="120" r="10" fill="#ffd27a">
                                <animate attributeName="r" values="10;13;10" dur="1.6s" repeatCount="indefinite" />
                            </circle>
                        </g>

                        <!-- Shield -->
                        <g transform="translate(500,60)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z"
                                fill="url(#glnNTC)" opacity=".95" />
                            <path d="M26 62 L48 84 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.1s" begin="0.9s"
                                    fill="freeze" />
                            </path>
                            <text x="26" y="116" font-size="12" font-weight="800" font-family="Inter,system-ui"
                                fill="#0f172a">REPLY</text>
                        </g>

                        <!-- Scales -->
                        <g transform="translate(150,260)">
                            <rect x="0" y="0" width="360" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="170" y="0" width="20" height="60" rx="8" fill="#dbe6f5" />
                            <g>
                                <line x1="180" y1="-40" x2="120" y2="10" stroke="url(#vioNTC)" stroke-width="6" />
                                <line x1="180" y1="-40" x2="240" y2="10" stroke="url(#vioNTC)" stroke-width="6" />
                                <circle cx="120" cy="10" r="16" fill="#fff" stroke="rgba(15,23,42,.12)" />
                                <circle cx="240" cy="10" r="16" fill="#fff" stroke="rgba(15,23,42,.12)" />
                                <animateTransform attributeName="transform" type="rotate" from="-3 180 0" to="3 180 0"
                                    dur="2.4s" repeatCount="indefinite" />
                            </g>
                        </g>

                        <defs>
                            <linearGradient id="heroTopNTC" x1="0" x2="1">
                                <stop offset="0%" stop-color="#eef2ff" />
                                <stop offset="100%" stop-color="#f7fbff" />
                            </linearGradient>
                            <linearGradient id="bluNTC" x1="0" x2="1">
                                <stop offset="0%" stop-color="#2193b0" />
                                <stop offset="100%" stop-color="#6dd5ed" />
                            </linearGradient>
                            <linearGradient id="vioNTC" x1="0" x2="1">
                                <stop offset="0%" stop-color="#8e2de2" />
                                <stop offset="100%" stop-color="#4a00e0" />
                            </linearGradient>
                            <linearGradient id="glnNTC" x1="0" x2="1">
                                <stop offset="0%" stop-color="#56ab2f" />
                                <stop offset="100%" stop-color="#a8e063" />
                            </linearGradient>
                            <linearGradient id="oraNTC" x1="0" x2="1">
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

<!-- ========== EXISTING SECTIONS (KEPT SAME) ========== -->
<!-- Overview -->
<section class="section" id="overview">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-lightbulb"></i> Overview</span>
            <h2 class="ttl">Tackle notices with structure — not stress</h2>
            <p class="sub">We identify the section, decode the ask, compile proofs, align with AIS/26AS/GST and respond
                via the correct e-proceeding workflow.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-upc-scan"></i></div>
                    <div>
                        <h6>Section Mapping</h6>
                        <p>Classify the notice (e.g., 143(1), 139(9), 143(2), 148, 156, 154, 245) and pick the right
                            remedy.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-journal-check"></i></div>
                    <div>
                        <h6>Evidence First</h6>
                        <p>Bank/Broker GST tie-outs, ledgers, contracts, challans & reconciliations to back each point.
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-cloud-upload"></i></div>
                    <div>
                        <h6>Faceless Ready</h6>
                        <p>DIN check, concise submissions, annexures indexing & timely e-responses to avoid adverse
                            view.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Types -->
<section class="section" id="types">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-inboxes"></i> Types</span>
            <h2 class="ttl">Common notices & what they mean</h2>
            <p class="sub">Know the intent so you can respond precisely.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>143(1) Intimation</h6>
                        <p>Arithmetical/clerical adjustments post-processing. We analyze mismatch and file
                            response/rectification if needed.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-tools"></i></div>
                    <div>
                        <h6>139(9) Defective</h6>
                        <p>ITR considered defective for missing data/schedules. We correct reason codes and re-file in
                            time.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-search"></i></div>
                    <div>
                        <h6>143(2) Scrutiny</h6>
                        <p>Detailed assessment on selected issues or complete scrutiny. We prepare point-wise
                            submissions & evidence index.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-bell"></i></div>
                    <div>
                        <h6>148 Reassessment</h6>
                        <p>Income believed to have escaped assessment. We review reasons, jurisdiction & limitation,
                            then reply on facts & law.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-flag"></i></div>
                    <div>
                        <h6>156 Demand</h6>
                        <p>Demand notice after order/intimation. We verify computation, seek rectification/stay or pay &
                            appeal as advised.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-pencil-square"></i></div>
                    <div>
                        <h6>154 Rectification</h6>
                        <p>Apparent mistakes. We draft rectification application with proofs and track disposal.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>245 Adjustment</h6>
                        <p>Set-off of refund against outstanding demand. We verify demand legitimacy and contest/consent
                            accordingly.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon"></i></div>
                    <div>
                        <h6>131/133 Enquiries</h6>
                        <p>Information/summons. We collate records, authorize representation and ensure accurate,
                            complete replies.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-2"></i> Process</span>
            <h2 class="ttl">How we handle your notice end-to-end</h2>
            <p class="sub">Transparent steps with crisp deliverables.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-fingerprint"></i></div>
                    <div>
                        <h6>1) Verify Authenticity</h6>
                        <p>Confirm DIN/portal copy & section; check due date and scope. Flag phishing/invalids.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-folder2-open"></i></div>
                    <div>
                        <h6>2) Evidence Pack</h6>
                        <p>26AS/AIS, Form 16/16A, bank/broker, GST tie-outs, ledgers, contracts, workings — indexed.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-file-earmark-richtext"></i></div>
                    <div>
                        <h6>3) Draft Reply</h6>
                        <p>Point-wise reply, legal grounds, reconciliations, annexures & prayer. Plain English +
                            citations where needed.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-cloud-upload"></i></div>
                    <div>
                        <h6>4) E-submission</h6>
                        <p>Upload via e-proceedings with index & acknowledgement. Track hearing slots/VC links.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <h6>5) Hearing Support</h6>
                        <p>Prepare briefs, talking points, additional evidence and affidavits if required.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-flag-fill"></i></div>
                    <div>
                        <h6>6) Closure/Appeal</h6>
                        <p>On order, compute demand/refund; file 154/appeal/stay as appropriate; calendar next steps.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Timelines & Do/Don't -->
<section class="section" id="timelines">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-calendar-check"></i> Timelines</span>
            <h2 class="ttl">Typical response windows & best practices</h2>
            <p class="sub">Statutory dates vary by section; always go by the portal/docket due date.</p>
        </div>

        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Notice Type</th>
                        <th>Typical Window</th>
                        <th>What we do</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Notice Type">143(1) Intimation</td>
                        <td data-label="Typical Window">As per intimation</td>
                        <td data-label="What we do">Analyse adjustments; accept/pay or contest via response/154.</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-receipt"></i> Processing</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Notice Type">139(9) Defective</td>
                        <td data-label="Typical Window">Short window (portal)</td>
                        <td data-label="What we do">Fix reasons & re-file corrected ITR.</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-tools"></i> Fix</span></td>
                    </tr>
                    <tr>
                        <td data-label="Notice Type">143(2) Scrutiny</td>
                        <td data-label="Typical Window">Date fixed by AO</td>
                        <td data-label="What we do">Submit replies/evidence; attend hearings; follow-up.</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-search"></i> Scrutiny</span></td>
                    </tr>
                    <tr>
                        <td data-label="Notice Type">148 Reassessment</td>
                        <td data-label="Typical Window">Time-bound replies</td>
                        <td data-label="What we do">Challenge on facts/law; provide full reconciliation & proofs.</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-bell"></i> Critical</span></td>
                    </tr>
                    <tr>
                        <td data-label="Notice Type">156 Demand</td>
                        <td data-label="Typical Window">As per order</td>
                        <td data-label="What we do">Verify compute; pay/seek stay; file appeal/154 as needed.</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-cash"></i> Demand</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="grid grid--2 mt-3">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-check2-circle"></i></span> Do</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Download notice PDF from portal & verify DIN.
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Collect bank/ledger/GST/AIS evidence before
                        drafting.</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Use concise replies with annexure index & page
                        numbers.</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-x-octagon"></i></span> Don’t</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Ignore due dates; non-response can lead to best-judgment assessment.
                    </li>
                    <li><i class="bi bi-dot"></i> Upload incomplete scans; blurred docs weaken the case.</li>
                    <li><i class="bi bi-dot"></i> Contradict GST/26AS/AIS data; always reconcile first.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Documents -->
<section class="section" id="documents">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Documents</span>
            <h2 class="ttl">Checklist for a strong response</h2>
            <p class="sub">Submit only relevant, legible, paginated documents.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-journals"></i></span> Core</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> ITR, computation, acknowledgements</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Form 26AS/AIS/TIS, Form 16/16A</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Ledger extracts, bank statements,
                        contracts/invoices</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-receipt-cutoff"></i></span> Reconciliations</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Turnover: Books ↔ ITR ↔ GST</li>
                    <li><i class="bi bi-dot"></i> TDS/TCS credits: 26AS/AIS ↔ books</li>
                    <li><i class="bi bi-dot"></i> Capital gains: broker summary ↔ AIS</li>
                </ul>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="chip"><i class="bi bi-envelope-paper"></i> Annexure Index</span>
                <span class="chip"><i class="bi bi-123"></i> Page Numbers</span>
                <span class="chip"><i class="bi bi-cloud-arrow-up"></i> E-proceeding Uploads</span>
            </div>
            <p class="mb-0 text-secondary">We maintain a single PDF set per submission to keep referencing simple during
                hearing.</p>
        </div>
    </div>
</section>

<!-- Appeals & Remedies -->
<section class="section" id="appeals">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-scales"></i> Remedies</span>
            <h2 class="ttl">Rectification, Stay & Appeals — escalation path</h2>
            <p class="sub">Choose the right remedy based on error type, limitation and demand exposure.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-pencil-square"></i></div>
                    <div>
                        <h6>154 Rectification</h6>
                        <p>For mistakes apparent from record. Quickest relief if eligible.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-umbrella"></i></div>
                    <div>
                        <h6>Stay of Demand</h6>
                        <p>Seek stay/instalments basis merits & financial hardship; track conditions.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-arrow-up-right-square"></i></div>
                    <div>
                        <h6>Appeal to CIT(A)</h6>
                        <p>Draft grounds, statement of facts & evidence bundle; comply with pre-deposit where
                            applicable.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>ITAT & Higher Courts</h6>
                        <p>For substantial questions/interpretation; coordinate with counsel and compile paper books.
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <h6>Revision u/s 264</h6>
                        <p>Where appeal not filed/maintainable; seek revision on merits & equity.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-door-open"></i></div>
                    <div>
                        <h6>Condonation</h6>
                        <p>If delay due to reasonable cause, we prepare condonation application with affidavits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Risks of NOT responding -->
<section class="section" id="risks">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-exclamation-octagon-fill"></i> Risks</span>
            <h2 class="ttl">Disadvantages of not responding / late responding</h2>
            <p class="sub">Silence is costly — here’s what can happen.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-gavel"></i></div>
                    <div>
                        <h6>Best-Judgment Orders</h6>
                        <p>Adverse additions in absence of evidence; higher tax & interest.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-currency-rupee"></i></div>
                    <div>
                        <h6>Demand & Recovery</h6>
                        <p>Demands, refunds withheld, bank account attachment in extreme cases.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-x-circle"></i></div>
                    <div>
                        <h6>Penalty Exposure</h6>
                        <p>Penalties/interest and prosecution risk in severe wilful defaults.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- ========== NEW VALUE-ADD SECTIONS (ADDED WITHOUT CHANGING ABOVE CONTENT) ========== -->

<!-- Assessment Stages Deep-Dive -->
<section class="section" id="stages">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-node-plus"></i> Stages</span>
            <h2 class="ttl">Assessment lifecycle — from notice to order</h2>
            <p class="sub">Understanding stages helps plan submissions and follow-ups.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-mailbox"></i></div>
                    <div>
                        <h6>Notice Issued</h6>
                        <p>We capture DIN, section, due date and information sought; set internal calendar and owner.
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-archive"></i></div>
                    <div>
                        <h6>Data Collection</h6>
                        <p>Pull AIS/26AS/GST, bank/broker, ledgers & contracts; identify gaps; request client inputs
                            with templates.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-file-earmark-text"></i></div>
                    <div>
                        <h6>Submission & Hearing</h6>
                        <p>File primary reply; attend VC if scheduled; upload additional evidence promptly with
                            cross-references.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-clipboard2-check"></i></div>
                    <div>
                        <h6>Draft Order Review</h6>
                        <p>On receipt of order/intimation, verify computations and limitation; prepare next-step memo.
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>Relief Path</h6>
                        <p>Rectification (154), stay request, appeal prep & pre-deposit planning — as facts dictate.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Response Quality & Tone -->
<section class="section" id="response-quality">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-pencil-square"></i> Drafting</span>
            <h2 class="ttl">Reply drafting standards — what officers like to see</h2>
            <p class="sub">Concise, evidenced, and easy to navigate.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-check2-all"></i></span> Structure</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Covering letter with section, DIN, AY, issue
                        list.</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Point-wise replies referencing para/page
                        numbers.</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Annexure index with pagination & bookmarks.
                    </li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-chat-quote"></i></span> Tone</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Factual and courteous; avoid speculation.</li>
                    <li><i class="bi bi-dot"></i> Dispute respectfully; cite evidence first, then law.</li>
                    <li><i class="bi bi-dot"></i> Summarize the “prayer” (exact relief sought).</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Documentation Best Practices -->
<section class="section" id="doc-best">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-folder-check"></i> Documentation</span>
            <h2 class="ttl">Evidence packaging — reduce back-and-forth</h2>
            <p class="sub">Good packaging speeds up understanding and relief.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-paperclip"></i></div>
                    <div>
                        <h6>One PDF Rule</h6>
                        <p>Combine with bookmarks: “Issue → Evidence → Working”. Keep file names short & descriptive.
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-123"></i></div>
                    <div>
                        <h6>Number Everything</h6>
                        <p>Footer page numbers; refer “Annex A/1, A/2…” in reply to avoid confusion.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-eye"></i></div>
                    <div>
                        <h6>Legibility</h6>
                        <p>300 dpi scans, color when needed (stamps/signatures), avoid camera glare.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Industry Add-ons -->
<section class="section" id="industry">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-briefcase"></i> Industries</span>
            <h2 class="ttl">Annexure suggestions by industry</h2>
            <p class="sub">Tailored proofs increase credibility.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-bag-check"></i></div>
                    <div>
                        <h6>E-commerce/Marketplaces</h6>
                        <p>Settlement reports, TCS statements, order IDs ↔ invoices mapping.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-truck"></i></div>
                    <div>
                        <h6>Traders/Manufacturers</h6>
                        <p>E-way bills, GRNs, stock registers, job-work challans, rate contracts.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <h6>Investors/Brokers</h6>
                        <p>Broker P&L, contract notes, STT/charges summary, AIS tie-out.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick How-To -->
<section class="section" id="portal-steps">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-mouse3"></i> Portal</span>
            <h2 class="ttl">How to upload a reply on e-proceedings (quick steps)</h2>
            <p class="sub">UI evolves, but these steps keep you safe.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Step</th>
                        <th>Action</th>
                        <th>Tip</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Step">Login</td>
                        <td data-label="Action">Go to e-Proceedings → For your action</td>
                        <td data-label="Tip"><span class="tag info"><i class="bi bi-shield-lock"></i> Check DIN</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Step">Select Notice</td>
                        <td data-label="Action">Open the relevant AY/Section docket</td>
                        <td data-label="Tip"><span class="tag"><i class="bi bi-bookmark"></i> Download copy</span></td>
                    </tr>
                    <tr>
                        <td data-label="Step">Upload</td>
                        <td data-label="Action">Attach reply PDF + annexures; add short description</td>
                        <td data-label="Tip"><span class="tag warn"><i class="bi bi-paperclip"></i> Size/format
                                limits</span></td>
                    </tr>
                    <tr>
                        <td data-label="Step">Submit</td>
                        <td data-label="Action">Preview → Submit → Save Acknowledgement</td>
                        <td data-label="Tip"><span class="tag info"><i class="bi bi-download"></i> Keep receipt</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions on notices & assessments</h2>
            <p class="sub">Relatable icons, crisp answers.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-ui-checks-grid"></i></span> How do I
                        verify if a notice is genuine?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Check Document Identification Number (DIN) and download the notice from
                        your e-filing account. We never act on screenshots/forwards without portal verification.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-diagram-2"></i></span> What if I need
                        more time to reply?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">We file an adjournment/extension request with reasons before the
                        deadline. Approval is discretionary — always try to submit partial evidence meanwhile.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-arrow-repeat"></i></span> Can I correct
                        processing errors without appeal?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes, where it’s an apparent mistake, we use rectification (154). For
                        debatable issues or additions, appeal is the safer route.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-cash"></i></span> Do I need to pay before
                        filing appeal?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Appeals may require pre-deposit/part payment depending on context. We
                        evaluate stay/instalments and balance relief paths.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa5">
                        <span class="badge-round fb-red me-2"><i class="bi bi-exclamation-triangle"></i></span> What if
                        my AIS shows income I don’t recognise?
                    </button>
                </h2>
                <div id="fa5" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">We reconcile payers/brokers; if it’s reporting error/mapping issue, we
                        respond with evidence & request correction by the reporting entity and clarify in submissions.
                    </div>
                </div>
            </div>

            <!-- NEW FAQs with relatable icons -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa6">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-file-earmark-lock2"></i></span> My refund
                        is adjusted against an old demand (245). What now?
                    </button>
                </h2>
                <div id="fa6" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">We verify the demand’s validity (age, appeal/rectification status). If
                        incorrect, we contest the set-off with supporting orders and seek re-release.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa7">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-person-video2"></i></span> Are hearings
                        physical or online?
                    </button>
                </h2>
                <div id="fa7" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Faceless assessments use e-proceedings with VC slots where needed. We
                        prepare talking points and ensure documents are uploaded beforehand.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq8">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa8">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-diagram-3"></i></span> Can GST mismatches
                        trigger income-tax scrutiny?
                    </button>
                </h2>
                <div id="fa8" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes, cross-portal analytics can flag variances. We align GSTR-1/3B with
                        books & ITR and explain legitimate differences (exempt/other income).</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact form (kept at end) -->
<section class="inq section" id="contact">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h2 class="ttl">Share your notice details securely</h2>
            <p class="sub">Upload the PDF from portal with DIN, and tell us the due date shown in your e-proceedings.
            </p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate enctype="multipart/form-data">
                <input type="hidden" name="source_page" value="tax/it-notices-assessments">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Income Tax Notices & Assessments">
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
                        <label class="form-label" for="due_date">Portal Due Date</label>
                        <input id="due_date" type="text" name="due_date" class="form-control" placeholder="DD/MM/YYYY">
                    </div>
                    <div class="col-12">
                        <input type="text" class="form-control no-select" value="Income Tax Notices & Assessments"
                            readonly tabindex="-1" aria-readonly="true" aria-label="Income Tax Notices & Assessments">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="notice_pdf">Upload Notice (PDF)</label>
                        <input id="notice_pdf" type="file" name="notice_pdf" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Section (if known), brief background, refunds/demands, any past correspondence"></textarea>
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