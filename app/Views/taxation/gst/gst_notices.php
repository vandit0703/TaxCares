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
                <span class="badge-pill"><i class="bi bi-shield-exclamation"></i> GST Notices Handling</span>
                <h1 class="mt-2">GST Notices — swift assessment, strong reply, safer outcomes</h1>
                <p class="mb-2">From portal intimation to final order, we triage, reconcile, draft replies with
                    evidence, and represent you through hearings for the best possible resolution.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#types" class="btn-compare mt-1"><i class="bi bi-inboxes"></i> Types of Notices</a>
                    <a href="#process" class="btn-compare mt-1"><i class="bi bi-list-check"></i> Our Playbook</a>
                    <a href="#risks" class="btn-compare mt-1"><i class="bi bi-exclamation-triangle"></i> Risks if
                        Ignored</a>
                    <a href="#faq" class="btn-compare mt-1"><i class="bi bi-question-circle"></i> FAQ</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-clipboard2-check me-1 text-success"></i> Evidence-led</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Rapid response</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-primary"></i> CA/Adv panel</span>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: envelope -> document -> shield -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated GST notices illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#heroTop)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Envelope -->
                        <g transform="translate(52,96)">
                            <rect x="0" y="0" width="180" height="120" rx="12" fill="url(#blu)" opacity=".95" />
                            <path d="M0 10 L90 70 L180 10" fill="none" stroke="#fff" stroke-width="6" opacity=".9" />
                            <text x="90" y="98" text-anchor="middle" font-size="12" font-weight="800" fill="#fff"
                                font-family="Inter,system-ui">NOTICE</text>
                            <animateTransform attributeName="transform" type="translate" values="52,96; 120,96" dur="1s"
                                fill="freeze" begin="0.2s" />
                        </g>

                        <!-- Document panel -->
                        <g id="doc" transform="translate(320,86)" opacity="0">
                            <rect x="0" y="0" width="220" height="180" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="16" y="16" width="72" height="22" rx="10" fill="url(#vio)" />
                            <text x="24" y="31" font-size="12" font-weight="700" fill="#fff"
                                font-family="Inter,system-ui">REPLY</text>
                            <rect x="16" y="52" width="160" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="16" y="70" width="180" height="10" rx="5" fill="#e6eefb" />
                            <rect x="16" y="88" width="140" height="10" rx="5" fill="#e6eefb" />
                            <rect x="16" y="130" width="90" height="28" rx="10" fill="url(#gln)" />
                            <text x="61" y="149" font-size="12" text-anchor="middle" fill="#fff" font-weight="700"
                                font-family="Inter,system-ui">UPLOAD</text>
                            <animate attributeName="opacity" from="0" to="1" dur="0.8s" begin="0.8s" fill="freeze" />
                        </g>

                        <!-- Shield tick -->
                        <g transform="translate(520,28)">
                            <path d="M54 0 L108 20 V58 C108 86 86 110 54 122 C22 110 0 86 0 58 V20 Z" fill="url(#vio)"
                                opacity=".95" />
                            <path d="M26 62 L48 84 L86 38" fill="none" stroke="#fff" stroke-width="8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 160;160 0" dur="1.2s" begin="1.1s"
                                    fill="freeze" />
                            </path>
                        </g>

                        <!-- Small progress bars -->
                        <g transform="translate(100,250)">
                            <rect x="0" y="0" width="460" height="70" rx="12" fill="#ffffff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="20" y="18" width="120" height="10" rx="5" fill="#e6eefb" />
                            <rect x="20" y="40" width="420" height="10" rx="5" fill="#dbe6f5" />
                            <rect x="20" y="40" width="0" height="10" rx="5" fill="url(#blu)">
                                <animate attributeName="width" from="0" to="280" dur="1.2s" begin="1s" fill="freeze" />
                            </rect>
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

<!-- Overview (kept) -->
<section class="section" id="overview">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-lightbulb"></i> Overview</span>
            <h2 class="ttl">What is a GST notice?</h2>
            <p class="sub">A communication by the department seeking information, clarifying discrepancies, levying
                demand, or initiating adjudication. We ensure timely responses with reconciled facts and supporting
                evidence.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-envelope-open"></i></div>
                    <div>
                        <h6>Intimation & Advisory</h6>
                        <p>Auto system flags (e.g., 2B vs 3B mismatch) or gentle reminders.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-clipboard2-data"></i></div>
                    <div>
                        <h6>Information/Inquiry</h6>
                        <p>Calls for records, explanations, or clarifications on returns.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-file-earmark-exclamation"></i></div>
                    <div>
                        <h6>Demand/Adjudication</h6>
                        <p>DRC series notices with proposed tax, interest, penalty.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Types of notices (kept) -->
<section class="section" id="types">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-inboxes"></i> Types</span>
            <h2 class="ttl">Common GST notices & triggers</h2>
            <p class="sub">We recognise patterns to respond faster and stronger.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-journal-x"></i></div>
                    <div>
                        <h6>GSTR-3A / Return Default</h6>
                        <p>Non-filing / delayed filing of 1, 3B, 9/9C; leads to late fees & restrictions.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>ITC Mismatch (2A/2B vs 3B)</h6>
                        <p>Supplier non-compliance or timing differences; may require reversals or vendor follow-up.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-2"></i></div>
                    <div>
                        <h6>ASMT-10/11</h6>
                        <p>Discrepancy between declared liability and system analytics; asks for reasons & corrections.
                        </p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-truck-front"></i></div>
                    <div>
                        <h6>E-way Bill Issues</h6>
                        <p>Movement without valid e-way, expiry, or mismatch with invoices.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-bank"></i></div>
                    <div>
                        <h6>REG / KYC / Address</h6>
                        <p>Registration verifications, place-of-business photos, signage, bank proof.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon"></i></div>
                    <div>
                        <h6>DRC-01/07 (SCN/Demand)</h6>
                        <p>Show-cause for tax/interest/penalty; requires detailed rebuttal with law & facts.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why notices arrive (kept) -->
<section class="section" id="reasons">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-search-heart"></i> Reasons</span>
            <h2 class="ttl">Why you may receive a notice</h2>
            <p class="sub">Most notices trace back to data mismatches, missed filings, or documentation gaps.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-graph-up-arrow"></i></span> Data mismatches</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> GSTR-1 vs 3B vs Books (rate/HSN/amount)</li>
                    <li><i class="bi bi-dot"></i> 2B vs 3B ITC eligibility/timing</li>
                    <li><i class="bi bi-dot"></i> POS/RCM classification errors</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-ui-checks"></i></span> Process lapses</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Missed returns or challan payments</li>
                    <li><i class="bi bi-dot"></i> E-way bill lapses or documentation gaps</li>
                    <li><i class="bi bi-dot"></i> Registration KYC/POB non-compliance</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Our Playbook (kept) -->
<section class="section" id="process">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-check"></i> Process</span>
            <h2 class="ttl">Our 6-step notices response playbook</h2>
            <p class="sub">A structured path from triage to closure—minimising cash outflow and risk.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-clipboard2-pulse"></i></div>
                    <div>
                        <h6>1) Triage</h6>
                        <p>Read notice, identify sections, response format, due date & forum.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-sliders2"></i></div>
                    <div>
                        <h6>2) Recon</h6>
                        <p>Books ↔ 1/3B ↔ 2B ↔ e-invoice/e-way; quantify exposure & defenses.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-journals"></i></div>
                    <div>
                        <h6>3) Evidence Pack</h6>
                        <p>Ledgers, invoices, contracts, mails, screenshots—indexed & stamped.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-pencil-square"></i></div>
                    <div>
                        <h6>4) Draft Reply</h6>
                        <p>Fact matrix + legal grounds + computation; annexures & affidavits.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-people"></i></div>
                    <div>
                        <h6>5) Representation</h6>
                        <p>File on portal, attend hearing/VC, submit rejoinders & clarifications.</p>
                    </div>
                </div>
            </div>

            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-archive-fill"></i></div>
                    <div>
                        <h6>6) Closure</h6>
                        <p>Order tracking, payment (if any), appeal evaluation & SOP fixes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Deliverables (kept) -->
<section class="section" id="deliverables">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-box-seam"></i> Deliverables</span>
            <h2 class="ttl">What you receive from us</h2>
            <p class="sub">Clarity for today, controls for tomorrow.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-file-earmark-text"></i></div>
                    <div>
                        <h6>Drafts & Final Reply</h6>
                        <p>Portal-ready reply with annexures and working papers.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h6>Reconciliation Sheets</h6>
                        <p>Books↔1/3B↔2B maps, HSN, POS, RCM & interest workings.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h6>SOP Recommendations</h6>
                        <p>Preventive controls—vendor checks, calendar, validations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Risks (kept) -->
<section class="section" id="risks">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-slash-circle-fill"></i> Risks</span>
            <h2 class="ttl">Disadvantages of not responding in time</h2>
            <p class="sub">Silence is interpreted against you—costs escalate quickly.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-exclamation-octagon-fill"></i></div>
                    <div>
                        <h6>Ex-parte Orders</h6>
                        <p>Demands confirmed without considering your evidence or explanations.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-ora g-orange"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <h6>Interest & Penalties</h6>
                        <p>Compounded outflows; attachment risk in extreme defaults.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-ban"></i></div>
                    <div>
                        <h6>E-way/ITC Restrictions</h6>
                        <p>Blocking of e-way or ITC; vendor/customer friction increases.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-wrap reveal mt-2">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Scenario</th>
                        <th>Impact</th>
                        <th>Mitigation</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Scenario">Missed deadline</td>
                        <td data-label="Impact">Reply window closes; ex-parte order likely</td>
                        <td data-label="Mitigation">Seek extension/condonation; file at earliest with reasons</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-alarm"></i> Time-bound</span></td>
                    </tr>
                    <tr>
                        <td data-label="Scenario">ITC mismatch</td>
                        <td data-label="Impact">Reversal + interest; vendor disputes</td>
                        <td data-label="Mitigation">Vendor chase, 2B alignment, staggered re-availment plan</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-arrow-left-right"></i> ITC</span></td>
                    </tr>
                    <tr>
                        <td data-label="Scenario">E-way lapse</td>
                        <td data-label="Impact">Penalty & goods/doc detention risk</td>
                        <td data-label="Mitigation">Evidence of bona fides, distance/logs, SOP for thresholds</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-truck-front"></i> Movement</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- SLA (kept) -->
<section class="section" id="sla">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-stopwatch"></i> SLA</span>
            <h2 class="ttl">Indicative timeline & service levels</h2>
            <p class="sub">Exact plan depends on notice type and data readiness.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Stage</th>
                        <th>TAT</th>
                        <th>What we do</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Stage">Triage & Checklist</td>
                        <td data-label="TAT">0–1 working day</td>
                        <td data-label="What we do">Decode notice, due date, documents list</td>
                        <td data-label="Flag"><span class="tag info"><i class="bi bi-info-circle"></i> Start</span></td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Reconciliation</td>
                        <td data-label="TAT">1–4 working days</td>
                        <td data-label="What we do">Books/returns/2B/e-invoice/e-way mapping</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-clipboard2-data"></i> Analysis</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Reply Drafting</td>
                        <td data-label="TAT">1–3 working days</td>
                        <td data-label="What we do">Legal grounds, computations, annexures</td>
                        <td data-label="Flag"><span class="tag warn"><i class="bi bi-pencil-square"></i> Draft</span>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Filing & Hearing</td>
                        <td data-label="TAT">As scheduled</td>
                        <td data-label="What we do">Portal filing, representation, rejoinders</td>
                        <td data-label="Flag"><span class="tag"><i class="bi bi-people"></i> Submit</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Documents Checklist (kept) -->
<section class="section" id="checklist">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-card-checklist"></i> Checklist</span>
            <h2 class="ttl">Documents & data typically required</h2>
            <p class="sub">Good records = stronger replies and faster closure.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-receipt-cutoff"></i></span> Core</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Copy of notice & annexures</li>
                    <li><i class="bi bi-check2-circle text-success"></i> GSTR-1/3B, 2B annual, e-invoice & e-way
                        summaries</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Books exports (trial balance, ledgers,
                        HSN/Rate)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-folder2-open"></i></span> Evidence</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Invoices, DCs, contracts, mails, payments</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Vendor confirmations & 2B corrections</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Site photos/POB/KYC (where asked)</li>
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
            <p class="mb-0 text-secondary">We tailor the defense pack to your business model and the specific sections
                cited.</p>
        </div>
    </div>
</section>

<!-- Preventive Controls (kept) -->
<section class="section" id="controls">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-shield-lock"></i> Controls</span>
            <h2 class="ttl">Prevention: controls that cut future notices</h2>
            <p class="sub">A few habits drastically reduce scrutiny.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-calendar-check"></i></div>
                    <div>
                        <h6>Compliance Calendar</h6>
                        <p>Automated reminders for 1/3B/9/9C & challans; ownership matrix.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-check2-square"></i></div>
                    <div>
                        <h6>2B Discipline</h6>
                        <p>Vendor checks, GRN vs invoice match, credit blocks & reversal policy.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-truck-front"></i></div>
                    <div>
                        <h6>E-way SOP</h6>
                        <p>Thresholds, distance, validity buffers, driver checklists & logs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========= ADDED CONTENT BELOW (kept style & expanded value) ========= -->

<!-- Notice Lifecycle -->
<section class="section" id="lifecycle">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-diagram-3"></i> Lifecycle</span>
            <h2 class="ttl">Typical GST notice lifecycle</h2>
            <p class="sub">Understand where you are and what comes next.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Stage</th>
                        <th>Department Action</th>
                        <th>Your Action</th>
                        <th>Outcome</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Stage">Trigger/Intimation</td>
                        <td data-label="Department Action">System flag or officer query</td>
                        <td data-label="Your Action">Acknowledge, collect data, assign owner</td>
                        <td data-label="Outcome"><span class="tag info"><i class="bi bi-bell"></i> Triage</span></td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Notice/SCN</td>
                        <td data-label="Department Action">Detailed questions or proposed demand</td>
                        <td data-label="Your Action">Recon + legal reply + annexures</td>
                        <td data-label="Outcome"><span class="tag"><i class="bi bi-reply"></i> Reply filed</span></td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Hearing/VC</td>
                        <td data-label="Department Action">Clarifications sought</td>
                        <td data-label="Your Action">Representation & rejoinders</td>
                        <td data-label="Outcome"><span class="tag warn"><i class="bi bi-people"></i> Under
                                consideration</span></td>
                    </tr>
                    <tr>
                        <td data-label="Stage">Order</td>
                        <td data-label="Department Action">Order passed with reasoning</td>
                        <td data-label="Your Action">Pay/appeal; implement SOP changes</td>
                        <td data-label="Outcome"><span class="tag"><i class="bi bi-patch-check"></i>
                                Closure/Appeal</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Mitigation Playbook by Notice Type -->
<section class="section" id="playbook-by-type">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-tools"></i> Playbook</span>
            <h2 class="ttl">Mitigation by notice type — quick actions</h2>
            <p class="sub">Use the right lever for the right trigger.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-journal-x"></i></div>
                    <div>
                        <h6>GSTR-3A</h6>
                        <p>File pending returns; compute late fee/interest; seek relief only if genuine hardship
                            documented.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h6>2B vs 3B ITC</h6>
                        <p>Vendor chase, obtain amendments, staged reversal/re-availment within allowed windows;
                            affidavit trail.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-truck"></i></div>
                    <div>
                        <h6>E-way lapses</h6>
                        <p>Trip logs, distance evidence, delivery proofs; emphasize bona fides; SOP for validity
                            buffers.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Escalation & Appeals -->
<section class="section" id="appeals">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-arrow-up-right-circle"></i> Appeals</span>
            <h2 class="ttl">If the order is adverse — appeal ladder</h2>
            <p class="sub">Time-bound steps preserve your rights.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-purple"><i class="bi bi-1-circle"></i></span> First Appeal</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Grounds: law misapplied, facts ignored, computation error</li>
                    <li><i class="bi bi-dot"></i> Pre-deposit norms; fresh evidence strategy</li>
                    <li><i class="bi bi-dot"></i> Relief: modification, remand, or set-aside</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-2-circle"></i></span> Tribunal/HC</h6>
                <ul class="list">
                    <li><i class="bi bi-dot"></i> Complex questions of law or jurisdiction</li>
                    <li><i class="bi bi-dot"></i> Interim relief possibilities</li>
                    <li><i class="bi bi-dot"></i> Parallel rectification if computational</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- State-wise Nuances -->
<section class="section" id="nuances">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-geo-alt-fill"></i> Nuances</span>
            <h2 class="ttl">State-wise and officer preferences</h2>
            <p class="sub">Formatting, photos, and specific annexures often vary.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-camera"></i></div>
                    <div>
                        <h6>POB Photos</h6>
                        <p>Exterior/interior, signage in trade name, geo-tag/time-stamp preferred.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-filetype-csv"></i></div>
                    <div>
                        <h6>CSV Templates</h6>
                        <p>Ask for officer’s preferred columns (invoice no., GSTIN, HSN, tax, remarks).</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-envelope-paper"></i></div>
                    <div>
                        <h6>Signed Replies</h6>
                        <p>Letterhead, page numbering, indexing & bookmarks speed up review.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Do & Don't -->
<section class="section" id="dosdonts">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-shield-check"></i> Hygiene</span>
            <h2 class="ttl">Do’s & Don’ts when you receive a notice</h2>
            <p class="sub">Small habits = big difference in outcomes.</p>
        </div>
        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-hand-thumbs-up-fill"></i></span> Do’s</h6>
                <ul class="list">
                    <li><i class="bi bi-check2-circle text-success"></i> Download full notice & annexures; note
                        deadlines</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Centralise records; assign an internal owner
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Keep a communication log & proof of submissions
                    </li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-red"><i class="bi bi-hand-thumbs-down-fill"></i></span> Don’ts</h6>
                <ul class="list">
                    <li><i class="bi bi-x-octagon text-danger"></i> Don’t ignore; even “informational” notices have
                        timers</li>
                    <li><i class="bi bi-x-octagon text-danger"></i> Don’t submit partial, inconsistent, or unverifiable
                        data</li>
                    <li><i class="bi bi-x-octagon text-danger"></i> Don’t pay without quantification & legal review</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Packages (optional content block) -->
<section class="section" id="packages">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-basket"></i> Packages</span>
            <h2 class="ttl">Engagement options</h2>
            <p class="sub">Pick the level of support you need right now.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-lightning-charge"></i></div>
                    <div>
                        <h6>Rapid Review</h6>
                        <p>48-hr triage, issue list, checklists, draft outline.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-pen"></i></div>
                    <div>
                        <h6>Full Reply & Filing</h6>
                        <p>Complete recon, legal reply, annexures, portal filing.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-megaphone"></i></div>
                    <div>
                        <h6>Representation</h6>
                        <p>Hearings/VC, rejoinders, closure & appeal advisory.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile mt-3 reveal">
            <i class="bi bi-info-circle"></i>
            <span class="ms-1">Final quote depends on notice complexity, volume of invoices, and number of
                hearings.</span>
        </div>
    </div>
</section>

<!-- Extra FAQ with relatable icons -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions</h2>
            <p class="sub">Clear, practical answers for quick action.</p>
        </div>
        <div class="accordion" id="faqAcc2">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq6">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa6"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-cloud-download"></i></span>
                        Where can I download notices from the GST portal?
                    </button>
                </h2>
                <div id="fa6" class="accordion-collapse collapse show" data-bs-parent="#faqAcc2">
                    <div class="accordion-body">Login → Services → User Services → View Additional Notices/Orders.
                        Download both the notice and all annexures for context.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa7">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-cash-coin"></i></span>
                        Should I pay first to avoid penalties?
                    </button>
                </h2>
                <div id="fa7" class="accordion-collapse collapse" data-bs-parent="#faqAcc2">
                    <div class="accordion-body">Not always. If the issue is defensible, paying early can weaken your
                        case. We quantify exposure, evaluate legal merits, then advise the least-cost path.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq8">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa8">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-qr-code-scan"></i></span>
                        Does e-invoice/e-way data help my defense?
                    </button>
                </h2>
                <div id="fa8" class="accordion-collapse collapse" data-bs-parent="#faqAcc2">
                    <div class="accordion-body">Yes. It establishes transaction trail and movement. We extract
                        summaries, cross-tally with returns, and attach to the reply as corroboration.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq9">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa9">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-calendar2-week"></i></span>
                        What if the deadline is today?
                    </button>
                </h2>
                <div id="fa9" class="accordion-collapse collapse" data-bs-parent="#faqAcc2">
                    <div class="accordion-body">We file a brief reply citing need for time, attach partial evidence, and
                        seek an extension. Then we submit a detailed rejoinder with annexures.</div>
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
            <h2 class="ttl">Need help with a GST notice?</h2>
            <p class="sub">Share the notice number, due date, and brief context—we’ll revert with a plan.</p>
        </div>
        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="tax/gst-notices">
                <input type="hidden" name="source_form" value="tax-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="GST Notices Handling">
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
                        <input type="text" class="form-control no-select" value="GST Notices Handling" readonly
                            tabindex="-1" aria-readonly="true" aria-label="GST Notices Handling">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Enter notice number, date, due date, brief reason (ITC mismatch/e-way/etc.)"></textarea>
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
    /* Reveal on view (consistent behavior with other pages) */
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