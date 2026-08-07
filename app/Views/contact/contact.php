<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    /* =========================
     Mobile-first design tokens (same visual language as earlier pages)
     ========================= */
    :root {
        --ink: var(--panel-navy);
        --ink-2: var(--ink);
        --muted: var(--ink-soft);
        --bg: var(--surface);
        --bg-soft: var(--surface-soft);
        --brd: var(--border-strong);
        --card: var(--surface);
        --shadow-1: var(--shadow-sm);
        --shadow-2: var(--shadow-md);
        --r-12: var(--radius-sm);
        --r-14: 14px;
        --r-16: var(--radius-md);
        --r-18: var(--radius-lg);
        --c1: var(--brand-blue-start);
        --c2: var(--brand-blue-end);
        --p1: var(--brand-purple-start);
        --p2: var(--brand-purple-end);
        --b1: #2193b0;
        --b2: #6dd5ed;
        --g1: var(--brand-green-start);
        --g2: var(--brand-green-end);
        --o1: var(--brand-orange-start);
        --o2: var(--brand-orange-end);
        --t1: var(--brand-teal-start);
        --t2: var(--brand-teal-end);
        --r1: #f85032;
        --r2: #e73827;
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
        font-family: var(--font-display);
        font-weight: 800;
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
        font-family: var(--font-display);
        color: var(--ink);
        font-weight: 800;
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
        font-family: var(--font-display);
        color: var(--ink);
        font-weight: 700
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
        font-family: var(--font-display);
        font-weight: 700;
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
        font-size: .9rem;
        width: auto;
        height: auto;
        white-space: nowrap;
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
        font-family: var(--font-display);
        font-weight: 700;
        color: var(--ink)
    }

    .form-control {
        border: 1px solid rgba(0, 0, 0, .12);
        border-radius: 12px;
        padding: .68rem .8rem;
        width: 100%
    }

    .form-select {
        border: 1px solid rgba(0, 0, 0, .12);
        border-radius: 12px;
        padding: .68rem .8rem;
        width: 100%;
        background-color: #fff
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #6a11cb;
        box-shadow: none
    }

    .no-select {
        user-select: none;
        pointer-events: none;
        background: #f8fafc;
        color: #334155
    }

    .btn-submit {
        -webkit-appearance: none;
        appearance: none;
        width: 100%;
        border: 0;
        border-radius: var(--r-12);
        padding: 1rem 1.1rem;
        color: #fff;
        font-family: var(--font-display);
        font-weight: 700;
        letter-spacing: .15px;
        font-size: 1rem;
        background-image: linear-gradient(135deg, var(--c1), var(--c2));
        box-shadow: 0 14px 26px rgba(42, 160, 255, .22);
        transition: transform .16s ease, filter .16s ease;
        text-decoration: none !important
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        filter: brightness(1.05)
    }

    .btn-submit:active {
        transform: translateY(0);
        filter: brightness(.98)
    }

    .help {
        font-size: .88rem;
        color: #61738a
    }

    /* ============ Tables (for hours) ============ */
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
            min-width: 620px;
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

    .fb-grn {
        background: linear-gradient(135deg, var(--g1), var(--g2))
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
                <span class="badge-pill"><i class="bi bi-chat-left-text"></i> Contact Us</span>
                <h1 class="mt-2">We’re here to help — talk to a tax specialist</h1>
                <p class="mb-2">Reach us via phone, WhatsApp, or email. Prefer forms? Share a few details and we’ll call
                    you back with next steps.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#contact-options" class="btn-compare mt-1"><i class="bi bi-headset"></i> Contact
                        Options</a>
                    <a href="#contact-form" class="btn-compare mt-1"><i class="bi bi-ui-checks"></i> Quick Form</a>
                    <a href="#locations" class="btn-compare mt-1"><i class="bi bi-geo"></i> Locations</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-shield-lock me-1 text-success"></i> Data-safe</span>
                    <span class="badge"><i class="bi bi-lightning me-1 text-warning"></i> Fast response</span>
                    <span class="badge"><i class="bi bi-award-fill me-1 text-primary"></i> CA-led team</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: Chat bubbles + location ping + mail plane -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated contact illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#topC)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Chat bubbles -->
                        <g transform="translate(60,90)">
                            <rect x="0" y="0" width="240" height="120" rx="16" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="16" y="24" width="140" height="12" rx="6" fill="#dbe6f5" />
                            <rect x="16" y="44" width="180" height="12" rx="6" fill="#e6eefb" />
                            <rect x="16" y="64" width="120" height="12" rx="6" fill="#dbe6f5" />
                            <circle cx="210" cy="94" r="14" fill="url(#vioC)">
                                <animate attributeName="r" values="10;14;12" dur="1.4s" repeatCount="indefinite" />
                            </circle>
                        </g>

                        <!-- Location card -->
                        <g transform="translate(340,90)">
                            <rect x="0" y="0" width="240" height="120" rx="16" fill="#fff" stroke="rgba(15,23,42,.1)" />
                            <circle cx="200" cy="28" r="12" fill="url(#bluC)" />
                            <path d="M200 48 q18 24 0 48 q-18 -24 0 -48" fill="url(#grnC)" opacity=".85">
                                <animate attributeName="opacity" values=".55;.95;.55" dur="1.8s"
                                    repeatCount="indefinite" />
                            </path>
                            <rect x="18" y="24" width="140" height="12" rx="6" fill="#e6eefb" />
                            <rect x="18" y="44" width="180" height="12" rx="6" fill="#dbe6f5" />
                            <rect x="18" y="64" width="120" height="12" rx="6" fill="#e6eefb" />
                        </g>

                        <!-- Paper plane -->
                        <g transform="translate(80,240)">
                            <path d="M0 40 L120 0 L100 60 L70 45 Z" fill="url(#bluC)" opacity=".9">
                                <animateTransform attributeName="transform" type="translate" values="0 0; 420 40; 0 0"
                                    dur="4s" repeatCount="indefinite" />
                            </path>
                        </g>

                        <defs>
                            <linearGradient id="topC" x1="0" x2="1">
                                <stop offset="0%" stop-color="#eef2ff" />
                                <stop offset="100%" stop-color="#f7fbff" />
                            </linearGradient>
                            <linearGradient id="bluC" x1="0" x2="1">
                                <stop offset="0%" stop-color="#2193b0" />
                                <stop offset="100%" stop-color="#6dd5ed" />
                            </linearGradient>
                            <linearGradient id="vioC" x1="0" x2="1">
                                <stop offset="0%" stop-color="#8e2de2" />
                                <stop offset="100%" stop-color="#4a00e0" />
                            </linearGradient>
                            <linearGradient id="grnC" x1="0" x2="1">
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

<!-- Contact Options -->
<section class="section" id="contact-options">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-headset"></i> Get in touch</span>
            <h2 class="ttl">Choose a channel that works for you</h2>
            <p class="sub">We usually respond within a few business hours.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-telephone-outbound-fill"></i></div>
                    <div>
                        <h6>Call</h6>
                        <p class="mb-1"><a href="tel:+919104131818" style="color: inherit; text-decoration: none;">+91 91041 31818</a></p>
                        <span class="chip"><i class="bi bi-clock"></i> Mon–Sat, 10am–7pm</span>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-whatsapp"></i></div>
                    <div>
                        <h6>WhatsApp</h6>
                        <p class="mb-1"><a href="https://wa.me/919104131818" target="_blank" style="color: inherit; text-decoration: none;">+91 91041 31818</a></p>
                        <span class="chip"><i class="bi bi-lightning-charge"></i> Fastest</span>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-envelope-paper-fill"></i></div>
                    <div>
                        <h6>Email</h6>
                        <p class="mb-1"><a href="mailto:icaretaxadvisory@gmail.com" style="color: inherit; text-decoration: none;">icaretaxadvisory@gmail.com</a></p>
                        <span class="chip"><i class="bi bi-reply-all"></i> Same-day reply</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="inq section" id="contact-form">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-ui-checks"></i> Quick Form</span>
            <h2 class="ttl">Tell us what you need — we’ll call back</h2>
            <p class="sub">Share basic details; we’ll route your request to the right specialist.</p>
        </div>

        <div class="inq-card reveal">
            <form method="post" action="<?= site_url('contact/submit') ?>" novalidate id="contactLead">
                <input type="hidden" name="source_page" value="contact">
                <input type="hidden" name="source_form" value="contactLead">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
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
                        <input id="mobile" type="tel" name="mobile" class="form-control mobile-number" placeholder="+91 XXXXX XXXXX" minlength="10" maxlength="10"
                            required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="service">Service Interested In</label>
                        <select id="service" name="service" class="form-select" required>
                            <option value="">Select a service</option>
                            <option>GST Registration</option>
                            <option>GST Filing</option>
                            <option>GST Annual Return (GSTR-9)</option>
                            <option>GST Audit (GSTR-9C)</option>
                            <option>GST Notices Handling</option>
                            <option>Income Tax – Salaried</option>
                            <option>Income Tax – Business/Profession</option>
                            <option>Income Tax – Audit (44AB)</option>
                            <option>Income Tax – Notices & Assessments</option>
                            <option>Others</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="state">State</label>
                        <input id="state" type="text" name="state" class="form-control" placeholder="Your State / UT">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="preferred_time">Preferred Contact Time</label>
                        <select id="preferred_time" name="preferred_time" class="form-select">
                            <option value="">Anytime (Mon–Sat)</option>
                            <option>10am–12pm</option>
                            <option>12pm–3pm</option>
                            <option>3pm–5pm</option>
                            <option>5pm–7pm</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="message">Your Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control"
                            placeholder="Tell us your requirement, timelines, and any specific questions"></textarea>
                    </div>

                    <!-- Honeypot -->
                    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

                    <!-- reCAPTCHA placeholder -->
                    <div class="col-12">
                        <div class="no-select form-control text-center" aria-readonly="true">reCAPTCHA placeholder</div>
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

<!-- Office Locations -->
<section class="section" id="locations">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-geo-alt-fill"></i> Offices</span>
            <h2 class="ttl">Visit us or book a video meeting</h2>
            <p class="sub">Our consultants are available across locations and online.</p>
        </div>
        <div class="grid grid--2">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-building"></i></div>
                    <div>
                        <h6>Head Office</h6>
                        <p>4 ft, Office No. 413, Unicorn Prime Aasopalav Society, Ranjit Sagar Road, Unicorn Prime, Aasopalav Society, Jamnagar, Jamnagar, Gujarat, 361005</p>
                        <span class="chip"><i class="bi bi-clock"></i> Mon–Sat, 10am–7pm</span>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-laptop"></i></div>
                    <div>
                        <h6>Virtual Desk (PAN India)</h6>
                        <p>Zoom/Meet for document review & advisory.</p>
                        <span class="chip"><i class="bi bi-camera-video"></i> Online</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Embed (placeholder) -->
        <div class="tile mt-3 reveal">
            <h6 class="mb-2"><span class="badge-sm g-blue"><i class="bi bi-map"></i></span> Map</h6>
            <div
                style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:14px;border:1px solid var(--brd);box-shadow:var(--shadow-1);">
                <iframe title="Office Map"
                    src="https://maps.google.com/maps?q=Unicorn%20Prime%2C%20Ranjit%20Sagar%20Road%2C%20Jamnagar%2C%20Gujarat%20361005&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    style="position:absolute;top:0;left:0;width:100%;height:100%;border:0" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- Support Hours -->
<section class="section" id="hours">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-alarm"></i> Support Hours</span>
            <h2 class="ttl">When we’re available</h2>
            <p class="sub">We try to respond outside hours, but expect a slower reply.</p>
        </div>
        <div class="table-wrap reveal">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Hours</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Day">Mon–Fri</td>
                        <td data-label="Hours">10:00 AM – 7:00 PM</td>
                        <td data-label="Mode">Phone / WhatsApp / Email</td>
                    </tr>
                    <tr>
                        <td data-label="Day">Saturday</td>
                        <td data-label="Hours">10:00 AM – 4:00 PM</td>
                        <td data-label="Mode">Phone / WhatsApp / Email</td>
                    </tr>
                    <tr>
                        <td data-label="Day">Sunday & Holidays</td>
                        <td data-label="Hours">Closed</td>
                        <td data-label="Mode">Email (Emergency only)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQs -->
<section class="section" id="faq">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
            <h2 class="ttl">Common questions</h2>
            <p class="sub">Short answers with relatable icons.</p>
        </div>
        <div class="accordion" id="faqAcc">
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fa1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-shield-lock"></i></span> Is my data
                        secure?
                    </button>
                </h2>
                <div id="fa1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes. We use access-controlled folders and share password-protected
                        deliverables. We never share files without your consent.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa2">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-rocket-takeoff"></i></span> How soon will
                        I hear back?
                    </button>
                </h2>
                <div id="fa2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Within a few business hours for WhatsApp and email. Calls are answered
                        during support hours; we return missed calls promptly.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa3">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-file-earmark-arrow-up"></i></span> Can I
                        send documents online?
                    </button>
                </h2>
                <div id="fa3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Absolutely. If needed, request a secure upload link from our team for
                        larger files.</div>
                </div>
            </div>
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="fq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#fa4">
                        <span class="badge-round fb-red me-2"><i class="bi bi-exclamation-octagon"></i></span> Do you
                        handle urgent notices?
                    </button>
                </h2>
                <div id="fa4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                    <div class="accordion-body">Yes. Mark your request as “Urgent” in the message and we’ll prioritize a
                        call-back and action plan.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" id="cta">
    <div class="container">
        <div class="tile reveal">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge-sm g-green"><i class="bi bi-telephone"></i></span>
                    <div>
                        <h6 class="mb-1">Prefer talking to a human?</h6>
                        <p class="mb-0 text-secondary">Call +91 91041 31818 or send “Hi” on WhatsApp to start.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="tel:+919104131818" class="btn-compare"><i class="bi bi-telephone-forward"></i> Call Now</a>
                    <a href="https://wa.me/919104131818" target="_blank" class="btn-compare"><i
                            class="bi bi-whatsapp"></i> WhatsApp</a>
                    <a href="#contact-form" class="btn-compare"><i class="bi bi-ui-checks"></i> Send Query</a>
                </div>
            </div>
        </div>
    </div>
</section>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

    /* Tiny front-end validation complement (updated per your request) */
    /* (function () {
        const form = document.getElementById('contactLead');
        if (!form) return;
        form.addEventListener('submit', function (e) {
            const hp = form.querySelector('input[name="website"]');
            if (hp && hp.value) { e.preventDefault(); return; } // honeypot
            const required = ['full_name', 'email', 'mobile', 'service'];
            for (const id of required) {
                const el = document.getElementById(id);
                if (!el) continue;
                if ((el.type === 'checkbox' && !el.checked) || (el.value || '').trim() === '') {
                    e.preventDefault();
                    el.focus();
                    alert('Please complete the required fields.');
                    return;
                }
            }
        });
    })(); */


    /* Tiny front-end validation complement */

(function () {

    const form = document.getElementById('contactLead');

    if (!form) return;

    form.addEventListener('submit', function (e) {

        // Honeypot
        const hp = form.querySelector('input[name="website"]');
        if (hp && hp.value) {
            e.preventDefault();
            return;
        }

        // Required fields
        const required = ['full_name', 'email', 'mobile', 'service'];

        for (const id of required) {

            const el = document.getElementById(id);

            if (!el) continue;

            if ((el.type === 'checkbox' && !el.checked) || (el.value || '').trim() === '') {

                e.preventDefault();
                el.focus();

                Swal.fire({
                    icon: 'warning',
                    title: 'Required Fields',
                    text: 'Please complete all required fields.'
                });

                return;
            }
        }

        // Mobile number validation
        const mobileInput = form.querySelector('.mobile-number');

        if (mobileInput) {

            const mobile = mobileInput.value.trim();

            if (!/^\d{10}$/.test(mobile)) {

                e.preventDefault();
                mobileInput.focus();

                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Mobile Number',
                    text: 'Please enter a valid 10-digit mobile number.'
                });

                return;
            }
        }

    });

})();
</script>