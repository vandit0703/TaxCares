<style>
    /* ===========================
     Tokens & Global (mobile-first)
     =========================== */
    :root {
        --ink: #0f172a;
        --ink-2: #162132;
        --muted: #4a5b70;
        --bg: #ffffff;
        --bg-soft: #f7fbff;
        --brd: rgba(2, 6, 23, .08);
        --card: #fff;
        --shadow-1: 0 12px 26px rgba(0, 0, 0, .06);
        --shadow-2: 0 26px 70px rgba(2, 6, 23, .12);
        --r-12: 12px;
        --r-14: 14px;
        --r-16: 16px;
        --r-18: 18px;
        --r-20: 20px;

        --c1: #5b7cfa;
        --c2: #2aa0ff;
        /* blue gradient */
        --p1: #8e2de2;
        --p2: #4a00e0;
        /* purple */
        --b1: #2193b0;
        --b2: #6dd5ed;
        /* blue-teal */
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
    }

    .section {
        padding: 1rem 0;
    }

    @media (min-width:768px) {
        .section {
            padding: 1.5rem 0;
        }
    }

    /* ===========================
     Hero
     =========================== */
    .plc-hero {
        isolation: isolate;
        padding: 2.2rem 0 1.8rem;
        background:
            radial-gradient(1100px 520px at 100% -8%, rgba(106, 17, 203, .14), transparent 60%),
            radial-gradient(1000px 520px at -8% 110%, rgba(37, 117, 252, .12), transparent 60%),
            linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
    }

    .pre-badge {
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

    .plc-hero h1 {
        color: #162132;
        font-weight: 900;
        line-height: 1.06;
    }

    .plc-hero p {
        color: var(--muted);
        font-size: 1.04rem;
        font-weight: 500;
    }

    .btn-compare {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        border: 0;
        border-radius: 12px;
        padding: .9rem 1.2rem;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, var(--c1), var(--c2));
        box-shadow: 0 14px 26px rgba(42, 160, 255, .22);
        transition: transform .16s ease, filter .16s ease;
        text-decoration: none !important;
    }

    .btn-compare:hover {
        transform: translateY(-2px);
        filter: brightness(1.05);
    }

    .tag-badges .badge {
        background: #fff;
        color: #1e293b;
        border: 1px solid var(--brd);
        font-weight: 700;
    }

    .ill-wrap {
        min-height: 280px;
        perspective: 1000px;
    }

    .ill-card {
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(15, 23, 42, .10);
        border-radius: 20px;
        padding: 1rem;
        box-shadow: var(--shadow-2);
        max-width: 560px;
        margin-left: auto;
        transition: transform .35s ease;
    }

    .ill-wrap:hover .ill-card {
        transform: rotateX(4deg) rotateY(-4deg) scale(1.01);
    }

    /* ===========================
     Section heads
     =========================== */
    .section-head {
        text-align: center;
        margin-bottom: 1rem;
    }

    .section-pre {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .42rem .7rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #eef4ff, #f7fbff);
        color: #375277;
        font-weight: 800;
        font-size: .92rem;
    }

    .section-title {
        margin: .5rem 0 .25rem;
        color: #172234;
        letter-spacing: .2px;
        font-weight: 900;
        font-size: clamp(1.35rem, 1.4vw + 1rem, 2rem);
    }

    .section-sub {
        color: var(--muted);
        font-weight: 500;
        margin: 0;
    }

    /* ===========================
     Cards & grids
     =========================== */
    .fx-grid {
        display: grid;
        gap: 1rem;
        grid-template-columns: 1fr;
    }

    @media (min-width:576px) {
        .fx-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width:992px) {
        .fx-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .fx-card {
        display: flex;
        gap: .8rem;
        align-items: flex-start;
        padding: 1rem;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .06);
        border-radius: 14px;
        box-shadow: var(--shadow-1);
        transition: transform .16s ease, box-shadow .16s ease;
    }

    .fx-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(0, 0, 0, .08);
    }

    .fx-ico {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 20px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35);
    }

    .g-purple {
        background: linear-gradient(135deg, #8e2de2, #4a00e0);
    }

    .g-blue {
        background: linear-gradient(135deg, #2193b0, #6dd5ed);
    }

    .g-green {
        background: linear-gradient(135deg, #56ab2f, #a8e063);
    }

    .g-orange {
        background: linear-gradient(135deg, #f7971e, #ffd200);
        color: #1f1f1f;
    }

    .g-teal {
        background: linear-gradient(135deg, #11998e, #38ef7d);
    }

    .g-red {
        background: linear-gradient(135deg, #f85032, #e73827);
    }

    .fx-card h6 {
        margin: 0;
        font-weight: 900;
        color: #142033;
    }

    .fx-card p {
        margin: .2rem 0 0;
        color: #516276;
        font-weight: 600;
    }

    .two-col {
        display: grid;
        gap: 1rem;
        grid-template-columns: 1fr;
    }

    @media(min-width:992px) {
        .two-col {
            grid-template-columns: 1fr 1fr;
        }
    }

    .tile {
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .06);
        border-radius: 14px;
        padding: 1rem;
        box-shadow: var(--shadow-1);
    }

    .tile h6 {
        font-weight: 900;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .tiny-badge {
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

    .ul-check {
        list-style: none;
        padding-left: 0;
        margin: 0;
    }

    .ul-check li {
        display: flex;
        gap: .55rem;
        align-items: flex-start;
        padding: .35rem 0;
        color: #41556d;
        font-weight: 600;
    }

    .ul-check i {
        margin-top: .2rem;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .34rem .6rem;
        border-radius: 999px;
        background: #f1f5ff;
        color: #18314f;
        border: 1px solid rgba(13, 110, 253, .18);
        font-weight: 700;
        font-size: .9rem;
    }

    /* ===========================
     Mobile/desktop split for "tables"
     =========================== */
    .only-mobile {
        display: block;
    }

    .only-desktop {
        display: none;
    }

    @media(min-width:576px) {
        .only-mobile {
            display: none;
        }

        .only-desktop {
            display: block;
        }
    }

    /* Desktop table styles + animations */
    .table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .tbl {
        min-width: 720px;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid var(--brd);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: var(--shadow-1);
    }

    .tbl thead th {
        padding: .9rem;
        background: linear-gradient(135deg, #e9f0ff, #f6fbff);
        color: #0f172a;
        font-weight: 900;
        border-bottom: 1px solid var(--brd);
    }

    .tbl td {
        padding: .85rem;
        background: #fff;
        border-bottom: 1px solid var(--brd);
        color: #334155;
    }

    .tbl tr:nth-child(odd) td {
        background: var(--tbl-alt);
    }

    /* Row enter animation + hover pulse */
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

    .tbl tbody tr {
        animation: rowIn .5s ease both;
    }

    .tbl tbody tr:hover td {
        background: #eaf7ff;
        transition: background .25s ease;
    }

    .tag {
        display: inline-block;
        padding: .22rem .5rem;
        border-radius: 999px;
        background: #e7f7ef;
        color: #0b5b2a;
        font-weight: 700;
        font-size: .8rem;
    }

    .tag.warn {
        background: #fff3d4;
        color: #7a4b00;
    }

    .tag.info {
        background: #e6f0ff;
        color: #114a9c;
    }

    /* ===========================
     Inquiry form
     =========================== */
    .inq-wrap {
        padding: 2rem 0;
    }

    .inq-card {
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .06);
        border-radius: 16px;
        padding: 1rem;
        box-shadow: 0 14px 34px rgba(0, 0, 0, .08);
    }

    .form-label {
        font-weight: 800;
        color: #0f172a;
    }

    .form-control {
        border: 1px solid rgba(0, 0, 0, .12);
        border-radius: 12px;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #6a11cb;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--c1), var(--c2));
        color: #fff;
        font-weight: 600;
        /* lighter text */
        border: 0;
        border-radius: 12px;
        padding: .95rem 1rem;
        box-shadow: 0 12px 24px rgba(42, 160, 255, .20);
        text-decoration: none !important;
    }

    .no-select {
        user-select: none;
        pointer-events: none;
        caret-color: transparent;
        background: #f8fafc;
        color: #334155;
    }

    /* ===========================
     FAQ
     =========================== */
    .faq-wrap {
        padding: 2.2rem 0;
    }

    .faq-ac .accordion-item {
        border: 1px solid rgba(0, 0, 0, .06);
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: .8rem;
        box-shadow: 0 12px 26px rgba(0, 0, 0, .06);
    }

    .faq-title {
        display: flex;
        align-items: center;
        gap: .6rem;
        font-weight: 900;
        color: #0f172a;
    }

    .faq-badge {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 16px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35)
    }

    .fb-blue {
        background: linear-gradient(135deg, #2193b0, #6dd5ed);
    }

    .fb-vio {
        background: linear-gradient(135deg, #8e2de2, #4a00e0);
    }

    .fb-teal {
        background: linear-gradient(135deg, #11998e, #38ef7d);
    }

    .fb-ora {
        background: linear-gradient(135deg, #f7971e, #ffd200);
        color: #1f1f1f;
    }

    .accordion-button {
        padding: 1rem;
    }

    .accordion-button:not(.collapsed) {
        color: #0f172a;
        background: #eef6ff;
    }

    .accordion-button:focus {
        box-shadow: none;
    }

    .accordion-body {
        color: #41556d;
        font-weight: 600;
        padding: 1rem 1rem 1.1rem;
    }

    .note {
        background: linear-gradient(135deg, #fff 0%, #f7fbff 100%);
        border: 1px dashed rgba(13, 110, 253, .35);
        border-radius: 14px;
        padding: 1rem;
        color: #34506b;
        font-weight: 600;
    }

    /* ===========================
     Reveal (no-JS fallback)
     =========================== */
    .reveal {
        opacity: 1;
        transform: none;
    }

    .js .reveal {
        opacity: 0;
        transform: translateY(14px);
    }

    .js .reveal.show {
        opacity: 1;
        transform: none;
        transition: .6s ease;
    }

    @media(prefers-reduced-motion:reduce) {

        .js .reveal,
        .js .reveal.show {
            transition: none;
            opacity: 1;
            transform: none;
        }
    }
</style>

<script>document.documentElement.classList.add('js');</script>

<section class="plc-hero section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-6">
                <span class="pre-badge"><i class="bi bi-stars"></i> Private Limited Company (Pvt Ltd)</span>
                <h1 class="mt-3">Incorporate Private Limited Company</h1>
                <p class="mb-3">Limited liability, higher credibility, ESOP-ready structure, and smoother fundraising.
                    We draft, prepare, and file everything—while you focus on building.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= site_url('services/limited-liability-partnership') ?>" class="btn-compare"><i
                            class="bi bi-arrow-left-right me-1"></i> Compare with LLP</a>
                </div>
                <div class="tag-badges d-flex flex-wrap gap-2 mt-3">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-primary"></i> CA-Reviewed</span>
                    <span class="badge"><i class="bi bi-lightning-charge-fill me-1 text-warning"></i> Fast
                        Turnaround</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-success"></i> Govt-Recognized
                        Process</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="ill-wrap">
                    <div class="ill-card" aria-hidden="true">
                        <!-- SVG kept from your design -->
                        <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img" aria-label="">
                            <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff"
                                stroke="rgba(15,23,42,.12)" stroke-width="2" />
                            <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#gradTop)" />
                            <circle cx="42" cy="36" r="6" fill="#ef4444" />
                            <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                            <circle cx="82" cy="36" r="6" fill="#10b981" />
                            <g transform="translate(36,86)">
                                <rect x="0" y="0" width="290" height="96" rx="12" fill="#f7fbff"
                                    stroke="rgba(15,23,42,.08)" />
                                <g transform="translate(16,16)">
                                    <rect x="0" y="0" width="36" height="36" rx="10" fill="url(#vio)" />
                                    <rect x="58" y="4" width="136" height="10" rx="5" fill="#c9d7ea" />
                                    <rect x="58" y="22" width="180" height="10" rx="5" fill="#dbe6f5" />
                                </g>
                            </g>
                            <g transform="translate(36,196)">
                                <rect x="0" y="0" width="290" height="120" rx="12" fill="#f7fbff"
                                    stroke="rgba(15,23,42,.08)" />
                                <g transform="translate(16,16)">
                                    <rect x="0" y="0" width="36" height="36" rx="10" fill="url(#grn)" />
                                    <rect x="58" y="4" width="168" height="10" rx="5" fill="#c9d7ea" />
                                    <rect x="58" y="22" width="204" height="10" rx="5" fill="#dbe6f5" />
                                    <rect x="0" y="56" width="248" height="10" rx="5" fill="#eaf2ff" />
                                </g>
                            </g>
                            <g transform="translate(348,86)">
                                <rect x="0" y="0" width="284" height="230" rx="12" fill="#f7fbff"
                                    stroke="rgba(15,23,42,.08)" />
                                <g transform="translate(24,20)">
                                    <rect x="0" y="0" width="236" height="12" rx="6" fill="#c9d7ea" />
                                    <rect x="0" y="22" width="212" height="10" rx="5" fill="#dbe6f5" />
                                    <g transform="translate(118,120)">
                                        <circle r="62" fill="#fff" stroke="rgba(15,23,42,.06)" />
                                        <circle r="54" fill="none" stroke="url(#vio)" stroke-width="16"
                                            stroke-dasharray="380" stroke-dashoffset="60" />
                                        <circle r="38" fill="none" stroke="url(#blu)" stroke-width="12"
                                            stroke-dasharray="180 160" />
                                    </g>
                                </g>
                            </g>
                            <defs>
                                <linearGradient id="gradTop" x1="0" x2="1">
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
    </div>
</section>

<!-- Overview -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-lightbulb"></i> Overview</span>
            <h2 class="section-title">What is a Private Limited Company?</h2>
            <p class="section-sub">A separate legal entity registered under the Companies Act with limited liability
                protection to its shareholders, perpetual succession, and structured governance through the MoA/AoA and
                a Board of Directors.</p>
        </div>
        <div class="fx-grid">
            <div class="fx-card reveal">
                <div class="fx-ico g-purple"><i class="bi bi-building-lock"></i></div>
                <div>
                    <h6>Separate Legal Entity</h6>
                    <p>Assets & liabilities are distinct from shareholders/directors.</p>
                </div>
            </div>
            <div class="fx-card reveal">
                <div class="fx-ico g-green"><i class="bi bi-shield-check"></i></div>
                <div>
                    <h6>Limited Liability</h6>
                    <p>Members’ liability limited to unpaid amount on shares held by them.</p>
                </div>
            </div>
            <div class="fx-card reveal">
                <div class="fx-ico g-blue"><i class="bi bi-diagram-3"></i></div>
                <div>
                    <h6>Governed by Law</h6>
                    <p>Companies Act, Rules, and MCA/ROC notifications define formation & compliance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Timeline / Process -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-diagram-3"></i> Timeline</span>
            <h2 class="section-title">How long does it take?</h2>
            <p class="section-sub">Indicative sequence—actual timelines vary by ROC workload and responses.</p>
        </div>

        <!-- Mobile cards (NO table on mobile) -->
        <div class="only-mobile">
            <div class="tile reveal">
                <h6><span class="tiny-badge" style="background:linear-gradient(135deg,#2193b0,#6dd5ed)"><i
                            class="bi bi-clipboard2"></i></span> Day 0–2 · KYC & Drafting</h6>
                <p class="mb-1 text-secondary">Collect KYC; draft objects; choose capital & share split.</p>
                <span class="chip"><i class="bi bi-info-circle"></i> Start</span>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge" style="background:linear-gradient(135deg,#56ab2f,#a8e063)"><i
                            class="bi bi-lightning"></i></span> Day 1–5 · DSC & Name</h6>
                <p class="mb-1 text-secondary">DSC procurement; name reservation with object line.</p>
                <span class="chip"><i class="bi bi-rocket-takeoff"></i> Fast</span>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge" style="background:linear-gradient(135deg,#8e2de2,#4a00e0)"><i
                            class="bi bi-pencil-square"></i></span> Day 3–7 · SPICe+ Filing</h6>
                <p class="mb-1 text-secondary">SPICe+ A/B, MoA/AoA prep & filing; respond to queries.</p>
                <span class="chip"><i class="bi bi-file-earmark-arrow-up"></i> File</span>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge" style="background:linear-gradient(135deg,#f7971e,#ffd200)"><i
                            class="bi bi-patch-check-fill"></i></span> Varies · ROC Approval</h6>
                <p class="mb-1 text-secondary">COI issued with PAN/TAN once approved.</p>
                <span class="chip"><i class="bi bi-check2-circle"></i> Approved</span>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge" style="background:linear-gradient(135deg,#11998e,#38ef7d)"><i
                            class="bi bi-clock-history"></i></span> Post-COI · Post-incorporation</h6>
                <p class="mb-1 text-secondary">Open bank A/c, issue share certificates, appoint auditor.</p>
                <span class="chip"><i class="bi bi-gear-wide-connected"></i> Action</span>
            </div>
        </div>

        <!-- Desktop animated colorful table -->
        <div class="only-desktop">
            <div class="table-wrap reveal">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th style="width:110px">Day</th>
                            <th>Step</th>
                            <th>What happens</th>
                            <th style="width:150px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>0–2</td>
                            <td>KYC & Drafting</td>
                            <td>Collect KYC; draft objects; choose capital & share split.</td>
                            <td><span class="tag info"><i class="bi bi-clipboard2"></i> Start</span></td>
                        </tr>
                        <tr>
                            <td>1–5</td>
                            <td>DSC & Name</td>
                            <td>DSC procurement; name reservation with object line.</td>
                            <td><span class="tag info"><i class="bi bi-lightning"></i> Fast</span></td>
                        </tr>
                        <tr>
                            <td>3–7</td>
                            <td>SPICe+ Filing</td>
                            <td>SPICe+ A/B, MoA/AoA prep & filing; respond to queries.</td>
                            <td><span class="tag"><i class="bi bi-pencil-square"></i> File</span></td>
                        </tr>
                        <tr>
                            <td>Varies</td>
                            <td>ROC Approval</td>
                            <td>COI issued with PAN/TAN once approved.</td>
                            <td><span class="tag"><i class="bi bi-patch-check-fill"></i> Approved</span></td>
                        </tr>
                        <tr>
                            <td>Post-COI</td>
                            <td>Post-incorporation</td>
                            <td>Open bank A/c, issue share certificates, appoint auditor.</td>
                            <td><span class="tag warn"><i class="bi bi-clock-history"></i> Action</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Eligibility & Minimum Requirements -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-clipboard-check"></i> Eligibility</span>
            <h2 class="section-title">Minimum requirements</h2>
            <p class="section-sub">Basic thresholds to incorporate a Private Limited Company in India.</p>
        </div>
        <div class="two-col">
            <div class="tile reveal">
                <h6 class="mb-2"><span class="tiny-badge g-teal"><i class="bi bi-people"></i></span> Promoters &
                    governance</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-success"></i> Minimum <strong>2 shareholders</strong> (up to
                        200)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Minimum <strong>2 directors</strong> (one may
                        be a shareholder)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> At least <strong>1 resident director</strong>
                        (≥182 days)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> No minimum paid-up capital mandated</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6 class="mb-2"><span class="tiny-badge g-orange"><i class="bi bi-geo-alt"></i></span> Name & office
                </h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-success"></i> Unique name (not identical/too similar to
                        existing names or trademarks)</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Valid <strong>registered office</strong> with
                        proofs</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Lawful objects stated in MoA</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Documents Checklist -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-card-checklist"></i> Documents</span>
            <h2 class="section-title">Checklist to get started</h2>
            <p class="section-sub">Have clear scans; keep consistency across KYC and address proofs.</p>
        </div>
        <div class="two-col">
            <div class="tile reveal">
                <h6><span class="tiny-badge g-purple"><i class="bi bi-person-badge"></i></span> For
                    Directors/Shareholders</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-primary"></i> PAN (Indians) / Passport (foreign nationals)
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Address proof: Aadhaar/Voter ID/Driving
                        License/Passport</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Recent bank/utility bill (≤3 months)</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Photograph & specimen signature</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Director consent + DIN/DSC support docs</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge g-green"><i class="bi bi-building"></i></span> For Registered Office</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-primary"></i> Latest utility bill/Property tax receipt</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Rent agreement/Ownership proof</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Owner’s NOC for using premises</li>
                </ul>
                <div class="note mt-2"><i class="bi bi-info-circle"></i> Additional docs may be asked by bank/MCA based
                    on the case.</div>
            </div>
        </div>
    </div>
</section>

<!-- Name Rules -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-type-bold"></i> Name</span>
            <h2 class="section-title">Choosing the right name</h2>
            <p class="section-sub">Follow naming rules to reduce resubmissions and delays.</p>
        </div>
        <div class="fx-grid">
            <div class="fx-card reveal">
                <div class="fx-ico g-blue"><i class="bi bi-check2-square"></i></div>
                <div>
                    <h6>Distinct & lawful</h6>
                    <p>Avoid identical/similar names to existing companies/LLPs or registered trademarks.</p>
                </div>
            </div>
            <div class="fx-card reveal">
                <div class="fx-ico g-orange"><i class="bi bi-journal-text"></i></div>
                <div>
                    <h6>Activity indicative</h6>
                    <p>Include a word that fairly describes the company’s main objects.</p>
                </div>
            </div>
            <div class="fx-card reveal">
                <div class="fx-ico g-green"><i class="bi bi-badge-ad"></i></div>
                <div>
                    <h6>Words needing approval</h6>
                    <p>Terms like “Bank”, “Stock Exchange” need prior regulator/MCA approvals.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Compliances (Mobile cards + Desktop table) -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-calendar-check"></i> Compliances</span>
            <h2 class="section-title">Post-incorporation & Annual compliances</h2>
            <p class="section-sub">Stay compliant to avoid penalties and preserve credibility.</p>
        </div>

        <!-- Mobile cards -->
        <div class="only-mobile">
            <div class="tile reveal">
                <h6><span class="tiny-badge g-teal"><i class="bi bi-rocket-takeoff"></i></span> Immediately after
                    incorporation</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-success"></i> Open current account; deposit share capital
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Appoint first auditor within statutory timeline
                    </li>
                    <li><i class="bi bi-check2-circle text-success"></i> Issue share certificates to subscribers</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Maintain statutory registers & minutes</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Apply for GST (if applicable); MSME/Udyam
                        (optional)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge g-red"><i class="bi bi-repeat"></i></span> Annual & periodic</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-primary"></i> Board meetings, AGM, and minutes maintenance
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Financials, Statutory audit & Company ITR</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> ROC annual filings (AOC-4, MGT-7)</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> TDS/GST returns, PF/ESI (if applicable)</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge g-orange"><i class="bi bi-exclamation-octagon"></i></span> Event-based
                    filings (illustrative)</h6>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="chip"><i class="bi bi-people"></i> Director appointment/change</span>
                    <span class="chip"><i class="bi bi-cash-coin"></i> Share allotment/transfer</span>
                    <span class="chip"><i class="bi bi-building"></i> Registered office shift</span>
                    <span class="chip"><i class="bi bi-pen"></i> Amend MoA/AoA</span>
                    <span class="chip"><i class="bi bi-bank"></i> Charge creation/satisfaction</span>
                </div>
                <p class="mb-0 text-secondary">Timely filing avoids additional fees and penalties.</p>
            </div>
        </div>

        <!-- Desktop table -->
        <div class="only-desktop">
            <div class="table-wrap reveal">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>What</th>
                            <th>Details</th>
                            <th>Flag</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Post-COI</td>
                            <td>Initial actions</td>
                            <td>Open current A/c, issue share certificates, appoint auditor, statutory registers.</td>
                            <td><span class="tag info"><i class="bi bi-gear"></i> Start</span></td>
                        </tr>
                        <tr>
                            <td>Quarterly</td>
                            <td>Board meetings</td>
                            <td>Hold and minute as per Companies Act requirements.</td>
                            <td><span class="tag"><i class="bi bi-journal-check"></i> Governance</span></td>
                        </tr>
                        <tr>
                            <td>Annually</td>
                            <td>Financials & Audit</td>
                            <td>Prepare financial statements; statutory audit; ITR.</td>
                            <td><span class="tag warn"><i class="bi bi-receipt"></i> Due</span></td>
                        </tr>
                        <tr>
                            <td>Annually</td>
                            <td>ROC filings</td>
                            <td>AOC-4 & MGT-7 (as applicable) within timelines.</td>
                            <td><span class="tag"><i class="bi bi-upload"></i> File</span></td>
                        </tr>
                        <tr>
                            <td>Event-based</td>
                            <td>ROC updates</td>
                            <td>Director change, share allotment/transfer, office shift, etc.</td>
                            <td><span class="tag info"><i class="bi bi-bell"></i> Event</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Extra knowledge -->
<section class="section">
    <div class="container">
        <div class="two-col">
            <div class="tile reveal">
                <h6><span class="tiny-badge g-blue"><i class="bi bi-cash-stack"></i></span> Taxation snapshot</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-success"></i> Corporate tax per prevailing slab; MAT may
                        apply</li>
                    <li><i class="bi bi-check2-circle text-success"></i> Dividends taxable in shareholders’ hands</li>
                    <li><i class="bi bi-check2-circle text-success"></i> TDS/TCS/GST compliance where applicable</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge g-purple"><i class="bi bi-gem"></i></span> Share Capital & ESOP basics</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-primary"></i> Decide authorized vs paid-up; maintain
                        registers</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> ESOPs require board/shareholder approvals &
                        accounting</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Cap table hygiene helps in diligence &
                        fundraising</li>
                </ul>
            </div>
        </div>

        <div class="two-col mt-2">
            <div class="tile reveal">
                <h6><span class="tiny-badge g-teal"><i class="bi bi-bank"></i></span> Bank A/c & capital deposit</h6>
                <p class="mb-2 text-secondary">Open the current account post-COI and deposit subscription money as per
                    share allocation.</p>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-success"></i> Keep bank advice and board resolutions on
                        record</li>
                    <li><i class="bi bi-check2-circle text-success"></i> KYC consistency avoids delays</li>
                </ul>
            </div>
            <div class="tile reveal">
                <h6><span class="tiny-badge g-red"><i class="bi bi-x-octagon"></i></span> Conversion / Closure
                    (overview)</h6>
                <ul class="ul-check">
                    <li><i class="bi bi-check2-circle text-primary"></i> Conversion to LLP/Section 8 requires approvals
                    </li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Strike-off or voluntary liquidation follows due
                        process</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-wrap section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h3 class="section-title">Common questions</h3>
            <p class="section-sub">Clear answers to help you decide confidently.</p>
        </div>

        <div class="accordion faq-ac" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#a1"
                        aria-expanded="true" aria-controls="a1">
                        <span class="faq-title"><span class="faq-badge fb-blue"><i class="bi bi-stopwatch"></i></span>
                            How long does incorporation usually take?</span>
                    </button>
                </h2>
                <div id="a1" class="accordion-collapse collapse show" aria-labelledby="q1" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Typically a few working days to a couple of weeks based on name
                        approval, document quality, and ROC workload. Prompt responses to MCA queries shorten timelines.
                    </div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a2" aria-expanded="false" aria-controls="a2">
                        <span class="faq-title"><span class="faq-badge fb-vio"><i class="bi bi-person-check"></i></span>
                            Is a resident director mandatory?</span>
                    </button>
                </h2>
                <div id="a2" class="accordion-collapse collapse" aria-labelledby="q2" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes. At least one director should have stayed in India for not less than
                        182 days during the immediately preceding calendar year (resident director requirement).</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a3" aria-expanded="false" aria-controls="a3">
                        <span class="faq-title"><span class="faq-badge fb-teal"><i class="bi bi-geo-alt"></i></span> Do
                            I need a physical office at incorporation?</span>
                    </button>
                </h2>
                <div id="a3" class="accordion-collapse collapse" aria-labelledby="q3" data-bs-parent="#faqAcc">
                    <div class="accordion-body">You need a registered office in India (owned/leased) with proof and the
                        owner’s NOC. Virtual office options may be acceptable subject to local ROC practice and
                        documentation standards.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a4" aria-expanded="false" aria-controls="a4">
                        <span class="faq-title"><span class="faq-badge fb-ora"><i
                                    class="bi bi-journal-check"></i></span> What are typical post-incorporation
                            compliances?</span>
                    </button>
                </h2>
                <div id="a4" class="accordion-collapse collapse" aria-labelledby="q4" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Open current account, appoint auditor, issue share certificates,
                        maintain statutory registers/minutes, and file periodic ROC/ITD returns. Obtain GST if required
                        based on turnover/activity.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a5" aria-expanded="false" aria-controls="a5">
                        <span class="faq-title"><span class="faq-badge fb-blue"><i class="bi bi-cash-coin"></i></span>
                            Do I need to deposit any minimum capital?</span>
                    </button>
                </h2>
                <div id="a5" class="accordion-collapse collapse" aria-labelledby="q5" data-bs-parent="#faqAcc">
                    <div class="accordion-body">No statutory minimum paid-up capital is mandated; however, a practical
                        capital is advisable to meet initial expenses and demonstrate substance to banks and
                        stakeholders.</div>
                </div>
            </div>

            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="q6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a6" aria-expanded="false" aria-controls="a6">
                        <span class="faq-title"><span class="faq-badge fb-vio"><i
                                    class="bi bi-patch-question"></i></span> Pvt Ltd vs LLP?</span>
                    </button>
                </h2>
                <div id="a6" class="accordion-collapse collapse" aria-labelledby="q6" data-bs-parent="#faqAcc">
                    <div class="accordion-body">A Pvt Ltd is generally preferred for equity funding and ESOPs; LLPs
                        offer operational flexibility and pass-through taxation in some scenarios. Use the “Compare with
                        LLP” button above for a deeper dive.</div>
                </div>
            </div>
        </div>

        <div class="note mt-3">
            <i class="bi bi-shield-exclamation"></i> This page provides general information only and does not constitute
            legal advice. Rules, forms, and timelines may change based on MCA/ROC notifications.
        </div>
    </div>
</section>

<!-- Inquiry Form -->
<section class="inq-wrap section">
    <div class="container">
        <div class="section-head">
            <span class="section-pre"><i class="bi bi-chat-left-dots-fill"></i> Get a Call Back</span>
            <h3 class="section-title">Tell us about your Pvt Ltd plan</h3>
            <p class="section-sub">We’ll reach out with a quick checklist and timelines.</p>
        </div>

        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate>
                <input type="hidden" name="source_page" value="services/private-limited-company">
                <input type="hidden" name="source_form" value="service-inquiry">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="hidden" name="service" value="Private Limited Company Incorporation">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Your full name" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" name="mobile" class="form-control" placeholder="+91 XXXXX XXXXX" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company_name" class="form-control" placeholder="Proposed company name">
                    </div>

                    <!-- View-only context -->
                    <div class="col-12">
                        <input type="text" class="form-control no-select" value="Private Limited Company Incorporation"
                            readonly tabindex="-1" aria-readonly="true"
                            aria-label="Private Limited Company Incorporation">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="4" class="form-control"
                            placeholder="Tell us about your requirements or questions"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn-submit w-100"><i class="bi bi-send-fill me-1"></i> Submit
                            Inquiry</button>
                    </div>
                </div>
            </form>
            <p class="mt-2 mb-0 small text-secondary"><i class="bi bi-shield-lock-fill me-1 text-primary"></i> By
                submitting, you authorize us to contact you regarding this request. We respect your privacy.</p>
        </div>
    </div>
</section>



<script>
    // Reveal only if JS is active (content is visible by default)
    (function () {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window) || els.length === 0) {
            els.forEach(e => e.classList.add('show')); return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(ent => { if (ent.isIntersecting) { ent.target.classList.add('show'); io.unobserve(ent.target); } });
        }, { threshold: 0.12 });
        els.forEach(e => io.observe(e));
    })();
</script>