<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
   Mobile-first design tokens (consistent with your site)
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

    .btn-cta {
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

    .btn-cta:hover {
        transform: translateY(-2px);
        filter: brightness(1.05)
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
        font-size: .9rem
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
                <span class="badge-pill"><i class="bi bi-people"></i> About Us</span>
                <h1 class="mt-2">I CARE TAX ADVISORY PRIVATE LIMITED</h1>
                <p class="mb-2">
                    Founded in 2025, I Care Tax Advisory Private Limited is a forward-thinking tax consultancy firm
                    based in Jamnagar, Gujarat, India. We are dedicated to transforming the way individuals and small
                    businesses manage their tax compliance, by offering smarter, faster, and more efficient digital
                    solutions — all from a single, user-friendly platform.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#purpose" class="btn-cta mt-1"><i class="bi bi-bullseye"></i> Our Purpose</a>
                    <a href="#services" class="btn-cta mt-1"><i class="bi bi-grid-3x3-gap"></i> Services</a>
                    <a href="#difference" class="btn-cta mt-1"><i class="bi bi-stars"></i> Why Us</a>
                    <a href="#vision" class="btn-cta mt-1"><i class="bi bi-flag"></i> Vision</a>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Subtle SVG illustration -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img" aria-label="About illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#topP)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />
                        <g transform="translate(60,90)">
                            <rect x="0" y="0" width="250" height="160" rx="14" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="18" y="24" width="200" height="12" rx="6" fill="#dbe6f5" />
                            <rect x="18" y="48" width="220" height="12" rx="6" fill="#e6eefb" />
                            <rect x="18" y="72" width="180" height="12" rx="6" fill="#dbe6f5" />
                            <rect x="18" y="96" width="210" height="12" rx="6" fill="#e6eefb" />
                        </g>
                        <g transform="translate(360,90)">
                            <rect x="0" y="0" width="220" height="160" rx="14" fill="#fff" stroke="rgba(15,23,42,.1)" />
                            <rect x="24" y="30" width="80" height="80" rx="12" fill="url(#bluP)" />
                            <rect x="120" y="40" width="76" height="12" rx="6" fill="#e6eefb" />
                            <rect x="120" y="64" width="96" height="12" rx="6" fill="#dbe6f5" />
                            <rect x="120" y="88" width="86" height="12" rx="6" fill="#e6eefb" />
                        </g>
                        <defs>
                            <linearGradient id="topP" x1="0" x2="1">
                                <stop offset="0%" stop-color="#eef2ff" />
                                <stop offset="100%" stop-color="#f7fbff" />
                            </linearGradient>
                            <linearGradient id="bluP" x1="0" x2="1">
                                <stop offset="0%" stop-color="#2193b0" />
                                <stop offset="100%" stop-color="#6dd5ed" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Purpose -->
<section class="section" id="purpose">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-bullseye"></i> Our Purpose</span>
            <h2 class="ttl">Why we exist</h2>
            <p class="sub">Exact content preserved — formatted for readability.</p>
        </div>
        <div class="tile reveal">
            <h6><span class="badge-sm g-blue"><i class="bi bi-lightning-charge-fill"></i></span> Purpose Statement</h6>
            <p class="mb-0">
                At I Care Tax Advisory Private Limited, our purpose goes beyond simply offering tax consultancy services
                — we exist to empower small businesses by making tax compliance and documentation effortless, accurate,
                and fully digital.
            </p>
        </div>
        <div class="tile reveal">
            <h6><span class="badge-sm g-purple"><i class="bi bi-hourglass-split"></i></span> The Problem We Solve</h6>
            <p>In today’s fast-moving business environment, time is money — and traditional methods of tax filing are
                outdated, inefficient, and frustrating. Business owners often find themselves bogged down by paperwork,
                repeated office visits, and long delays just to stay compliant.</p>
            <p>We recognized this gap, and built a smarter, more intuitive way to manage taxation — a way that
                prioritizes your time, your energy, and your business priorities.</p>
        </div>
        <div class="grid grid--2 mt-2">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-cloud-check"></i></div>
                    <div>
                        <h6>GST — End-to-End on One Login</h6>
                        <p>Our platform enables users to handle their own GST operations — from creating invoices to
                            uploading them directly to the GST portal — all in a few clicks, under one secure login.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <h6>Income Tax — Expert-Backed</h6>
                        <p>For income tax, our backend system collects the required information, while our expert team
                            ensures everything is filed on time and in compliance.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="tile reveal mt-2">
            <h6><span class="badge-sm g-orange"><i class="bi bi-emoji-smile"></i></span> The Outcome</h6>
            <p class="mb-0">Our goal is not just to serve you — but to transform your tax experience into something
                streamlined, stress-free, and suited to the digital age.</p>
        </div>
    </div>
</section>

<!-- Services -->
<section class="section" id="services">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-grid-3x3-gap"></i> Our Services</span>
            <h2 class="ttl">What we offer</h2>
            <p class="sub">List kept exactly as provided.</p>
        </div>

        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-receipt"></i></div>
                    <div>
                        <h6>GST Consultancy</h6>
                        <p>Advisory & compliance</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6>Income Tax Consultancy</h6>
                        <p>Individuals & businesses</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-file-earmark-text"></i></div>
                    <div>
                        <h6>Legal Drafting</h6>
                        <p>Contracts, deeds, docs</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-orange"><i class="bi bi-envelope-exclamation"></i></div>
                    <div>
                        <h6>Assessment & Notice Handling</h6>
                        <p>Representation & replies</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-badge-tm"></i></div>
                    <div>
                        <h6>Trademark Registration</h6>
                        <p>IP protection</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-red"><i class="bi bi-people"></i></div>
                    <div>
                        <h6>Partnership Deeds</h6>
                        <p>Drafting & registration</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-gear"></i></div>
                    <div>
                        <h6>Other Specialized Tax Services</h6>
                        <p>Tailored engagements</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-building"></i></div>
                    <div>
                        <h6>MSME REGISTRAITON</h6>
                        <p>As stated in your content</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-teal"><i class="bi bi-bank2"></i></div>
                    <div>
                        <h6>LOAN PROCESSING</h6>
                        <p>Including MSME loan with subsidy processing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Differentiators -->
<section class="section" id="difference">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-stars"></i> What Makes Us Different</span>
            <h2 class="ttl">How we stand apart</h2>
            <p class="sub">Your points preserved; styled as tiles.</p>
        </div>

        <div class="grid grid--2">
            <div class="tile reveal">
                <h6><span class="badge-sm g-green"><i class="bi bi-check2-circle"></i></span> End-to-End GST Management
                    from One Login</h6>
                <p class="mb-0">Traditionally, clients had to compile invoices, send them to a CA, wait for processing,
                    and then have the GST filed. Our platform cuts down this multi-step process to a few clicks. From
                    invoice creation to direct portal upload and filing, everything happens in one place — through your
                    secure login, with full transparency.</p>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-journal-check"></i></span> Specialized Income Tax
                    Filing Without the Hassle</h6>
                <p class="mb-0">You don’t need to guess which documents are needed, or chase deadlines. Our system
                    collects the required data, and our trained accountants do the heavy lifting — ensuring accuracy,
                    compliance, and peace of mind.</p>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-purple"><i class="bi bi-pc-display"></i></span> Fully Digital Approach</h6>
                <p class="mb-0">No more paperwork. No more couriering documents. No more waiting in lines. Our goal is
                    to replace all manual, physical tasks with digital workflows, giving you faster turnaround, better
                    records, and full access at your fingertips.</p>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-orange"><i class="bi bi-mortarboard"></i></span> Specialist Team for Every
                    Area</h6>
                <p class="mb-0">From GST and Income Tax to Notice Handling, Scrutiny, Legal Drafting, and more — our
                    team is built around domain expertise, so you always get specialized service and sound guidance.</p>
            </div>
            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-heart-pulse"></i></span> Client-Centric Innovation
                </h6>
                <p class="mb-0">We listen to what business owners need — and build tools to solve those exact problems.
                    We’re not here to follow old practices — we’re here to lead the change.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team -->
<section class="section" id="team">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-people-fill"></i> Our Team</span>
            <h2 class="ttl">Experts behind the platform</h2>
            <p class="sub">Unchanged text, displayed clearly.</p>
        </div>
        <div class="tile reveal">
            <h6><span class="badge-sm g-blue"><i class="bi bi-person-gear"></i></span> Experienced & Specialized</h6>
            <p class="mb-0">
                Our strength lies in our experienced and specialized team. From GST experts and income tax professionals
                to legal drafting specialists and notice-handling consultants, our team is well-equipped to manage all
                aspects of your tax and compliance needs under one roof.
            </p>
        </div>
    </div>
</section>

<!-- Vision -->
<section class="section" id="vision">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-flag"></i> Our Vision</span>
            <h2 class="ttl">Building the future of digital compliance</h2>
            <p class="sub">Bullets preserved; arranged for scan-ability.</p>
        </div>

        <div class="tile reveal">
            <h6><span class="badge-sm g-purple"><i class="bi bi-diagram-3"></i></span> Vision Narrative</h6>
            <p>Our vision is to build the future of digital taxation and compliance in India — a future where no
                business owner has to leave their office, carry stacks of invoices, or depend on outdated manual
                processes to meet compliance requirements.</p>
            <p>We are working step-by-step to create a fully integrated platform where everything from tax invoicing and
                return filing to legal drafting and assessment support happens in a secure, guided, and automated
                environment.</p>
        </div>

        <div class="grid grid--2 mt-2">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-check2-square"></i></div>
                    <div>
                        <h6>Long-term aims</h6>
                        <ul class="list">
                            <li><i class="bi bi-dot"></i> Eliminates the need for physical visits to CA offices</li>
                            <li><i class="bi bi-dot"></i> Centralizes all compliance services — GST, Income Tax, Legal
                                Drafting, Trademarks, etc.</li>
                            <li><i class="bi bi-dot"></i> Makes high-quality consultancy accessible even to small and
                                micro enterprises</li>
                            <li><i class="bi bi-dot"></i> Empowers clients to understand and control their financial and
                                legal responsibilities with ease</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-rocket-takeoff"></i></div>
                    <div>
                        <h6>Looking Ahead</h6>
                        <p class="mb-0">
                            Though newly established, I Care Tax Advisory Private Limited is built on strong principles
                            and a deep understanding of client needs. We are committed to continuous improvement,
                            technological advancement, and building long-term trust with our clients.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Helpful chips / quick facts -->
<section class="section">
    <div class="container">
        <div class="tile reveal">
            <div class="d-flex flex-wrap gap-2 mb-1">
                <span class="chip"><i class="bi bi-cloud-arrow-up"></i> Fully Digital</span>
                <span class="chip"><i class="bi bi-lock"></i> Secure Access</span>
                <span class="chip"><i class="bi bi-lightning"></i> Faster Turnaround</span>
                <span class="chip"><i class="bi bi-eyeglasses"></i> Transparent Process</span>
            </div>
            <p class="mb-0 text-secondary">For full details on our services and commitments, explore the sections above.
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