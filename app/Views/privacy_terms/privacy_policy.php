<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================
     Mobile-first design tokens (kept consistent with your site)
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
                <span class="badge-pill"><i class="bi bi-shield-lock"></i> Privacy Policy</span>
                <h1 class="mt-2">Your privacy, protected — our commitment & practices</h1>
                <p class="mb-2">Below is the complete Privacy Policy for 1TaxCAres, formatted for easy reading without
                    changing your content.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#overview" class="btn-compare mt-1"><i class="bi bi-book"></i> Overview</a>
                    <a href="#policy" class="btn-compare mt-1"><i class="bi bi-list-check"></i> Full Policy</a>
                    <a href="#contact-privacy" class="btn-compare mt-1"><i class="bi bi-person-lines-fill"></i>
                        Grievance</a>
                </div>
                <div class="badges d-flex flex-wrap gap-2 mt-2">
                    <span class="badge"><i class="bi bi-file-earmark-lock2-fill me-1 text-primary"></i> Indian IT Act
                        compliant</span>
                    <span class="badge"><i class="bi bi-check2-circle me-1 text-success"></i> Consent-first</span>
                    <span class="badge"><i class="bi bi-hdd-network me-1 text-warning"></i> ISO/IEC 27001 aligned</span>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="illus">
                    <!-- Animated SVG: Shield + documents + lock pulse -->
                    <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                        aria-label="Animated privacy illustration">
                        <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                            stroke-width="2" />
                        <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#topP)" />
                        <circle cx="42" cy="36" r="6" fill="#ef4444" />
                        <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                        <circle cx="82" cy="36" r="6" fill="#10b981" />

                        <!-- Doc stack -->
                        <g transform="translate(60,90)">
                            <rect x="0" y="0" width="230" height="140" rx="14" fill="#f7fbff"
                                stroke="rgba(15,23,42,.1)" />
                            <rect x="18" y="24" width="160" height="12" rx="6" fill="#dbe6f5" />
                            <rect x="18" y="48" width="190" height="12" rx="6" fill="#e6eefb" />
                            <rect x="18" y="72" width="120" height="12" rx="6" fill="#dbe6f5" />
                            <rect x="18" y="96" width="170" height="12" rx="6" fill="#e6eefb" />
                        </g>

                        <!-- Shield -->
                        <g transform="translate(330,80)">
                            <path d="M100 0 L200 40 V120 C200 170 160 210 100 230 C40 210 0 170 0 120 V40 Z"
                                fill="url(#vioP)" opacity=".9" />
                            <path d="M55 120 L95 160 L155 90" fill="none" stroke="#fff" stroke-width="10"
                                stroke-linecap="round" stroke-linejoin="round">
                                <animate attributeName="stroke-dasharray" values="0 280;280 0" dur="1.4s" begin="0.4s"
                                    fill="freeze" />
                            </path>
                        </g>

                        <!-- Lock pulse -->
                        <g transform="translate(260,240)">
                            <rect x="0" y="0" width="140" height="80" rx="14" fill="#fff" stroke="rgba(15,23,42,.1)" />
                            <circle cx="40" cy="40" r="20" fill="url(#bluP)">
                                <animate attributeName="r" values="18;22;18" dur="1.6s" repeatCount="indefinite" />
                            </circle>
                            <rect x="72" y="28" width="50" height="12" rx="6" fill="#e6eefb" />
                            <rect x="72" y="48" width="68" height="12" rx="6" fill="#dbe6f5" />
                        </g>

                        <defs>
                            <linearGradient id="topP" x1="0" x2="1">
                                <stop offset="0%" stop-color="#eef2ff" />
                                <stop offset="100%" stop-color="#f7fbff" />
                            </linearGradient>
                            <linearGradient id="vioP" x1="0" x2="1">
                                <stop offset="0%" stop-color="#8e2de2" />
                                <stop offset="100%" stop-color="#4a00e0" />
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

<!-- Overview bullets -->
<section class="section" id="overview">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-info-circle"></i> Overview</span>
            <h2 class="ttl">At a glance</h2>
            <p class="sub">Plain-English highlights before you read the full policy.</p>
        </div>
        <div class="grid grid--3">
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-blue"><i class="bi bi-lock-fill"></i></div>
                    <div>
                        <h6>Confidential by default</h6>
                        <p>We do not sell or rent your personal data. Disclosures are limited to what the law or service
                            delivery requires.</p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-green"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <h6>Security-first</h6>
                        <p>Controls aligned with Indian IT Act & ISO/IEC 27001 practices to protect your information.
                        </p>
                    </div>
                </div>
            </div>
            <div class="card reveal">
                <div class="fx">
                    <div class="ico g-purple"><i class="bi bi-person-check-fill"></i></div>
                    <div>
                        <h6>Consent & Rights</h6>
                        <p>You can access, unsubscribe, or withdraw consent via icaretaxadvisory@gmail.com.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Full Policy (your original content preserved) -->
<section class="section" id="policy">
    <div class="container">
        <div class="head">
            <span class="pre"><i class="bi bi-list-stars"></i> Full Policy</span>
            <h2 class="ttl">Read the complete Privacy Policy</h2>
            <p class="sub">Structured sections for quick navigation. Content below is exactly as provided by you.</p>
        </div>

        <!-- Preamble / Publication -->
        <div class="tile reveal">
            <h6><span class="badge-sm g-blue"><i class="bi bi-file-text"></i></span> Publication & Legal Basis</h6>
            <p class="mb-0">
                This document is published in accordance with the provisions of Rule 3 (1) (a) of the Information
                Technology (Intermediary Guidelines and Digital Media Ethics Code) Rules, 2021 and Rule 4 of the
                (Indian) Information Technology (Reasonable Security Practices and Procedures and Sensitive Personal
                data or Information) Rules, 2011 framed under the (Indian) Information Technology Act, 2000 (as amended
                from time to time) that require publishing the rules and regulations, privacy policy and Terms of Use
                for access or usage of www.1TaxCAres.in Platform.
            </p>
        </div>

        <!-- About 1TaxCAres -->
        <div class="tile reveal">
            <h6><span class="badge-sm g-teal"><i class="bi bi-building-lock"></i></span> About 1TaxCAres & Scope</h6>
            <p class="mb-0">
                The online platform – www.1TaxCAres.in (“Website”), is owned and operated by I CARE TAX ADVISORY PRIVATE
                LIMITED, a private limited company incorporated under the Companies Act, 2013 with its registered office
                at 4 ft, Office No. 413, Unicorn Prime Aasopalav Society, Ranjit Sagar Road, Unicorn Prime, Aasopalav Society, Jamnagar, Jamnagar, Gujarat, 361005, (“1TaxCAres”, “We”, “Our”. “Us”). The Website its sub-domains and other sites/ apps/
                other channels including any mobile applications maintained by 1TaxCAres to enable the Services shall be
                collectively referred to hereinafter as the (“Platform”). The products and services provided by
                1TaxCAres through the Platform shall be referred as (“Services”).
            </p>
        </div>

        <!-- Users & Applicability -->
        <div class="tile reveal">
            <h6><span class="badge-sm g-orange"><i class="bi bi-people"></i></span> Users & Applicability</h6>
            <p class="mb-0">
                The words “Customer”, “User”, "You" and “Your” refer to the person(s) who use and avail the Services
                provided by 1TaxCAres through the Platform and shall include both singular and plural. The Services
                provided herein is only for the Indian citizens and tax resident of India.
            </p>
        </div>

        <!-- Policy Intro -->
        <div class="tile reveal">
            <h6><span class="badge-sm g-purple"><i class="bi bi-shield-shaded"></i></span> Policy Introduction</h6>
            <p>1TaxCAres is concerned about the privacy of its Users and their privacy is very important for Us. This
                Privacy policy governs the manner in which, we collect and use, disclose and protect Your Personal
                Information.</p>
            <p>“Personal Information” for the purposes of this Privacy Policy shall include, but not be limited to,
                information regarding User’s name, address, telephone number, date of birth, gender, e-mail address,
                computer sign-in data, statistics on page views, traffic to and from 1TaxCAres and Ad data (all through
                cookies – You can take steps to disable the cookies on Your browser although this is likely to affect
                Your ability to use the site), Users IP address and standard web log information.</p>
            <p class="mb-0">This Privacy Policy governs the manner in which 1TaxCAres collects, uses, maintains and
                discloses information collected from the Users. This Privacy Policy applies to the site and to the other
                products and services offered by 1TaxCAres.</p>
        </div>

        <!-- Accordion for numbered sections -->
        <div class="accordion" id="ppAcc">

            <!-- 1 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#ppc1"
                        aria-expanded="true">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-incognito"></i></span> 1. Privacy of
                        Customer Data
                    </button>
                </h2>
                <div id="ppc1" class="accordion-collapse collapse show" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>1TaxCAres understands the value of Your financial information and any information within the
                            domain of 1TaxCAres is treated as strictly confidential and 1TaxCAres does not and will not
                            disclose or share such confidential information to/with any external organization.</p>
                        <p>1TaxCAres does not share its User’s Personal Information with another Company, organization
                            or individual. You may trust Us as everything is kept safe and secure with Us and none of
                            the Personal Information provided by You will be shared to another by Us, except as provided
                            under this Privacy Policy.</p>
                        <p>We are governed by the provisions of applicable law in India including the Information
                            Technology Act 2000 and the Information Technology (Reasonable security practices and
                            procedures and sensitive personal data or information) Rules, 2011 to maintain the privacy
                            of your Personal Information (including sensitive personal information).</p>
                    </div>
                </div>
            </div>

            <!-- 2 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc2">
                        <span class="badge-round fb-red me-2"><i class="bi bi-exclamation-triangle"></i></span> 2.
                        Extent of Liability of 1TaxCAres
                    </button>
                </h2>
                <div id="ppc2" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>1TaxCAres is not responsible for any breach of security or for any actions of any third
                            parties that receive Your Personal Information.</p>
                        <p>1TaxCAres is concerned and values Your Personal Information and privacy. However,
                            notwithstanding anything contained in this Privacy Policy or elsewhere, 1TaxCAres shall not
                            be held responsible for any loss, damage or misuse of Your Personal Information, if such
                            loss, damage or misuse is attributable to a Force Majeure Event (as defined below).</p>
                        <p>A "Force Majeure Event" shall mean any event that is beyond the reasonable control of
                            1TaxCAres and shall include, without limitation, sabotage, fire, flood, explosion, acts of
                            God, inevitable accidents, civil commotion, strikes or industrial action of any kind, riots,
                            insurrection, war, acts of government, computer hacking, system hacking, unauthorized access
                            to computer data and storage device, computer crashes, breach of security and encryption,
                            etc.</p>
                        <p>1TaxCAres will take reasonable steps to protect that information from misuse and loss and
                            from unauthorized access, modification or disclosure.</p>
                    </div>
                </div>
            </div>

            <!-- 3 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc3">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-collection"></i></span> 3. Information
                        1TaxCAres Collects and Uses
                    </button>
                </h2>
                <div id="ppc3" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>i. When You visit Our Platform, You are not required to provide any Personal Information
                            unless You choose to avail Our online services or sign up for Our blog or free newsletter or
                            other services which are described below. For availing Our online services, you hereby
                            consent to the collection, use, storage, disclosure and otherwise processing of your
                            information (including sensitive personal information) on the Platform in accordance with
                            this Privacy Policy. If you disclose to us any Personal Information (including sensitive
                            personal information) relating to other person, you represent that you have the authority
                            and consent from the other person to do so and to permit us to use such Personal Information
                            (including sensitive personal information) provided in accordance with this Privacy Policy.
                        </p>
                        <p>ii. Blog and Newsletters: When You subscribe to Our blog or newsletters we collect Your email
                            address to e- mail You the newsletters. If at any time You wish to limit the communication
                            You receive from 1TaxCAres, You can click on the "Unsubscribe" link or follow the
                            instruction in each of promotional or marketing e-mail message.</p>
                        <p>iii. Availing a Service related to Tax Returns filing under The Income Tax Act,1961 and The
                            Goods and Services Tax Act, 2017 and other related service - When availing services of
                            1TaxCAres for filing tax returns, advisory or any other service, certain information; such
                            as Your name, address, email address, phone number, permanent account number ("PAN"), bank
                            account number, IFSC Code, income and deductions data, expenses data, asset and income
                            details, vouchers, bank statements, tax certificates, tax payment challans, debit and
                            credit account numbers and its expiration, Sales Data, Purchase Data related to Input Tax
                            Credit and any other information as may be required to prepare Your tax returns is required
                            to be shared by You; all the information provided are critical and required at the time of
                            filing any income tax return or GST Return. This information is collected for preparation
                            and filing of Your Income Tax Return, GST return and to complete the payment transaction,
                            customer service purposes, marketing communication with You, both online and offline.</p>
                        <p>iv. Registration: In order to avail Our tax preparation return filing services You must
                            register Yourself on the Website and You must provide Your contact number, email address, a
                            password. At the time of registration 1TaxCAres requires Your e-mail id, contact details
                            which helps in communicating the ITR acknowledgements, client’s refund status, GST Returns
                            any further notices, Your work status and related details etc. which may be required in
                            future for various critical reasons. This information is collected for personal
                            identification, to provide the tax preparation services, to allow Us to contact You for
                            customer service purpose, to send You the tax update, newsletter and for marketing
                            communication with You, both online and offline.</p>
                        <p>v. 1TaxCAres may collect information of the viewed pages, links, actions taken using the
                            standard information that browsers send to each website You use such as IP address, browser
                            type, and the previously visited web pages. All the information is used by 1TaxCAres only to
                            improve and enhance the return filing experience.</p>
                        <p>vi. Towards the commitment of quality and for the better experience of the User, we record
                            the journey of tax filing of the User. This activity is solely restricted to understand the
                            User behaviour so that we can improve the product and simplify the process.</p>
                        <p>vii. At the time of registering with 1TaxCAres, the Platform will ask You for Personal
                            Information such as Your name, email address, birth date, pin code, occupation and industry.
                            Once You register with 1TaxCAres and sign in to the services, you are not anonymous to
                            1TaxCAres.</p>
                        <p>viii. 1TaxCAres will only collect, store, use, and share Your Personal Information as it is
                            defined under this Privacy Policy and as regulated by Indian laws. When filing a tax return
                            online, in addition to entering Your own Personal Information, You may be asked to enter
                            Personal Information of those who are either dependents or persons for whose income You are
                            liable.</p>
                        <p>ix. Only information provided by You is stored by 1TaxCAres. 1TaxCAres does not supplement
                            Your information with information from other companies. The exception to this would be when
                            Your employer has bought the services/products for bulk use for its employees and to
                            facilitate that We may upload information provided by Your employer.</p>
                        <p>x. When You use calculators and other tools on the Platform that may or may not require
                            registration, 1TaxCAres may collect non-identifiable data from such tools, to help customize
                            offers and tools to Your particular interests. 1TaxCAres will not record or track any data
                            You enter into standalone tools and calculators in any way that identifies You personally,
                            unless We specifically inform You that We are doing so at the time You provide such data.
                        </p>
                        <p>xi. In case You avail any other services of 1TaxCAres wherein 1TaxCAres is required to access
                            Your tax certificates, GSTR 2B/2A either in physical or electronic form provided to 1TaxCAres either
                            physically through post, courier or any other mode or by email, it is presumed that You have
                            read this Privacy Policy and has authorized 1TaxCAres to access such information as is
                            required for the service sought.</p>
                        <p>xii. You agree and authorize 1TaxCAres to save Your income tax platform user id and password
                            and, accordingly, 1TaxCAres can use Your income tax platform account, GST Account and other
                            related accounts to provide You services and for research purpose.</p>
                        <p>xiii. 1TaxCAres uses Your information for the following general purposes: to customize the
                            advertising and content You see, fulfil Your requests for provision of products and
                            services, improve Our services, contact You, conduct research, and provide anonymous
                            reporting for internal and external clients. 1TaxCAres reserves the right to make use of the
                            Personal Information in any investigation or judicial process relating to fraud on account
                            of such transactions during the period when 1TaxCAres retains such information.</p>
                        <p>xiv. 1TaxCAres reserves the right to track the information which is deleted from the Platform
                            after when the investigation under any law has been initiated.</p>
                        <p>xv. 1TaxCAres do not and shall not at any point in time, either sell or rent Users’ Personal
                            Information to third parties without Users’ explicit consent.</p>
                        <p>xvi. 1TaxCAres uses Personal Information to protect the integrity of the Platform.</p>
                        <p>xvii. We analyse Your Personal Information to learn about the use of 1TAXCARES products and
                            services to help Us develop new products and services. We retain copies of Your completed
                            and filed tax returns in accordance with 1TAXCARES’s records and information management
                            policy, subject to this Privacy Policy.</p>
                    </div>
                </div>
            </div>

            <!-- 4 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc4">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-arrow-left-right"></i></span> 4.
                        Disclosure and Transfer of Personal Information
                    </button>
                </h2>
                <div id="ppc4" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>i. Under no circumstances, 1TaxCAres will sell, distribute, trade, lease or rent Your
                            Personal Information to anyone, for any reason(s). Also, we may provide aggregate statistics
                            about Our Customers, sales, traffic patterns, and related website information to reputable
                            third-party vendors, but these statistics will, in no way, include Your personally
                            identifying information.</p>
                        <p>ii. All employees of 1TaxCAres have been selected in accordance with Our strict security
                            policies and practices and are bound by confidentiality obligations. 1TaxCAres employees are
                            subject to stern disciplinary action, including termination, civil liability, and criminal
                            prosecution, if they fail to meet any of these obligations, as stated.</p>
                        <p>iii. 1TaxCAres may also use third party vendors or personnel or service providers to provide
                            services and/or to enable us provide Services to You, such as couriering documents to You on
                            Our behalf or operating the payment gateway functionality of the Platform etc. Such third
                            parties are required to maintain the confidentiality of the information. We provide to them
                            under specific agreements which we have entered with them and under applicable laws.</p>
                        <p>iv. We may share Personal Information, with government agencies or law enforcing agencies or
                            Our regulators as mandated under law to obtain information including sensitive Personal
                            Information or Personal Information for the purpose of verification of identity, or for
                            prevention, detection, investigation including cyber incidents, prosecution, and punishment
                            of offences, or to protect the interests of 1TaxCAres and/or any particular User(s), but We
                            will only do so under proper authority and wherever possible with the User’s consent. You
                            authorize Us to disclose Your Personal Information in such cases. Notwithstanding anything
                            contained in this Privacy Policy, any Sensitive Personal Information or Personal Information
                            shall be disclosed to any third party by an order under the law for the time being in force.
                        </p>
                        <p>v. 1TaxCAres may transfer Personal Information, to any other body corporate or a person,
                            provided that such transfer is necessary for the performance of a lawful contract between
                            1TaxCAres and the User or where the User has consented to such transfer.</p>
                        <p>vi. Further, 1TaxCAres shall ensure that such body corporate or person adheres, to whom the
                            transfer of data takes place, adheres to the same level of data protection as mandated under
                            applicable laws.</p>
                        <p>vii. We may share Personal Information with our group companies and affiliates. These group
                            companies and affiliates may market to You as a result of such sharing unless You explicitly
                            opt-out by notifying Us in writing.</p>
                        <p>viii. We and Our group companies and affiliates will share / sell some or all of Your
                            Personal Information with another business entity should We plan to merge with, or be
                            acquired by that business entity, or re-organization, amalgamation, restructuring of
                            business. Should such a transaction occur that other business entity (or the new combined
                            entity) will be required to comply with the terms agreed under this Privacy Policy with
                            respect to Your Personal Information.</p>
                    </div>
                </div>
            </div>

            <!-- 5 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc5">
                        <span class="badge-round fb-grn me-2"><i class="bi bi-shield-lock"></i></span> 5.
                        Confidentiality and Information Security
                    </button>
                </h2>
                <div id="ppc5" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>1TAXCARES works to protect Your Personal Information including Your tax return information
                            from loss, misuse or unauthorized alteration by using industry recognized security
                            safeguards, coupled with carefully developed security procedures and practices. 1TaxCAres
                            maintains electronic and procedural safeguards of all tax return information and uses both
                            internal and external resources to review its security procedures. 1TaxCAres whenever
                            requires transmitting of sensitive information, such as tax return or credit card
                            information, it is supported by encryption of all the information transmitted to Us. We work
                            to protect the security of your information as per the International Standard ISO/IEC 27001
                            on “Information Technology Security Techniques Information Security Management
                            System-Requirements”.</p>
                    </div>
                </div>
            </div>

            <!-- 6 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc6">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-chat-quote"></i></span> 6. Customer
                        Testimonials and Comments
                    </button>
                </h2>
                <div id="ppc6" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>We post customer testimonials and comments on Our Platform, which may contain Personal
                            Information. We post this information only when receiving this from the customer over mail
                            or on Our social media pages and You hereby consent to the same.</p>
                    </div>
                </div>
            </div>

            <!-- 7 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc7">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-cookie"></i></span> 7. Cookies
                    </button>
                </h2>
                <div id="ppc7" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>To enhance Your experience with Our Platform, many of Our web pages use “cookies” and client
                            ID’s. Cookies are text files we place in Your computer’s browser to store Your preferences.
                            Cookies, by themselves, do not reveal Us Your e-mail address or other Personal Information
                            unless You choose to provide this information to Us. However, once You choose to furnish Us
                            with personally identifiable information, this information may be linked to the data stored
                            in the cookie.</p>
                    </div>
                </div>
            </div>

            <!-- 8 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp8">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc8">
                        <span class="badge-round fb-blue me-2"><i class="bi bi-person-x"></i></span> 8. Withdrawal of
                        Consent
                    </button>
                </h2>
                <div id="ppc8" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>You may decide to withdraw Your consent provided to Us under this Policy at any point in
                            time. Such withdrawal of consent must be sent in writing to icaretaxadvisory@gmail.com. In such a
                            scenario, we shall delete Your Personal Information (including sensitive personal
                            information) or de-identify it so that it is anonymous and not attributable to You.</p>
                    </div>
                </div>
            </div>

            <!-- 9 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp9">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc9">
                        <span class="badge-round fb-teal me-2"><i class="bi bi-person-badge"></i></span> 9. Access to
                        Your Information
                    </button>
                </h2>
                <div id="ppc9" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>You can access your information in the "My Dashboard" section on the Platform. To request
                            access to information provided by You, that is not available through My Dashboard section,
                            You can submit a request in writing to icaretaxadvisory@gmail.com.</p>
                    </div>
                </div>
            </div>

            <!-- 10 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp10">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc10">
                        <span class="badge-round fb-ora me-2"><i class="bi bi-link-45deg"></i></span> 10. Others
                    </button>
                </h2>
                <div id="ppc10" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>Our Website may provide links to other websites. We will not control and not responsible for,
                            the content or practices of those other this parties and their platforms. You hereby confirm
                            that You understand and agree that, this Privacy Policy does not apply to these other
                            platforms, which are subject to any privacy and other policies they may have.</p>
                        <p>We offer publicly accessible message boards, blogs, and community forums. You hereby confirm
                            that You understand and agree that, if You directly disclose any information through Our
                            public message boards, blogs, or forums, this information may be collected and used by
                            others. We will correct or delete any information You have posted on the Websites if You so
                            request in writing to Us.</p>
                        <p>It is your responsibility to share the details of Form26AS, Annual Information Statement
                            (AIS), Total Information System (TIS) to enable Us to file the tax accurately. Also the
                            details filed by you at the time of filing GSTR 1 and GSTR 3B is checked by you sincerely
                            and if there were any errors and if any subsequent claims are raised which are not
                            attributable to 1TaxCAres, it is hereby clarified that 1TaxCAres shall not be responsible in
                            any manner whatsoever.</p>
                    </div>
                </div>
            </div>

            <!-- 11 -->
            <div class="accordion-item reveal">
                <h2 class="accordion-header" id="pp11">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc11">
                        <span class="badge-round fb-vio me-2"><i class="bi bi-arrow-repeat"></i></span> 11. Changes to
                        This Privacy Policy
                    </button>
                </h2>
                <div id="ppc11" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>This Privacy Policy may change from time to time. 1TaxCAres will not reduce your rights under
                            this Privacy Policy without your explicit consent. 1TaxCAres will post any Privacy Policy
                            changes on this page and We will provide a prominent notice (ie. email or popup or similar
                            notification) and the changes will become effective on a going-forward basis with respect to
                            Your continued use of the Platform or availing the Services or when a payment transaction is
                            initiated by You through the Platform. If You do not agree with any such change, your sole
                            and exclusive remedy is to terminate Your use of the Platform and the Service. Your
                            continued use of the Platform following the posting of changes will mean that You accept and
                            agree to the Changes.</p>
                        <p class="mb-0">In addition to the foregoing, any disputes arising under this Privacy Policy
                            shall be governed by the Arbitration and Conciliation Act, 1996. The same shall be subject
                            to the jurisdiction of the Courts at Rajkot.</p>
                    </div>
                </div>
            </div>

            <!-- 12 -->
            <div class="accordion-item reveal" id="contact-privacy">
                <h2 class="accordion-header" id="pp12">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#ppc12">
                        <span class="badge-round fb-grn me-2"><i class="bi bi-person-lines-fill"></i></span> 12.
                        Contacting Us (Grievance)
                    </button>
                </h2>
                <div id="ppc12" class="accordion-collapse collapse" data-bs-parent="#ppAcc">
                    <div class="accordion-body">
                        <p>In case of any grievance related to the Privacy Policy and other matters, please contact Our
                            grievance redressal officer Ms. Aakanksha Agrawal. Contact Number - 91166 84439. E-Mail -
                            icaretaxadvisory@gmail.com. As per directions given under Information Technology Act, 2000 and the
                            Rules , we shall ensure acknowledgment and resolution of Your grievance within the
                            prescribed timelines. If you have any questions about this Privacy Policy, the practices of
                            this Platform, or your dealings with this Platform, please contact us at:</p>
                        <p class="mb-0">
                            <strong>I CARE TAX ADVISORY PRIVATE LIMITED</strong><br>
                            4 ft, Office No. 413, Unicorn Prime Aasopalav Society,<br>
                            Ranjit Sagar Road, Unicorn Prime, Aasopalav Society,<br>
                            Jamnagar, Jamnagar, Gujarat, 361005<br>
                            Phone: (91) 9660 99 66 55 or 01414700999<br>
                            Email: icaretaxadvisory@gmail.com
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Helpful chips -->
<section class="section">
    <div class="container">
        <div class="tile reveal">
            <div class="d-flex flex-wrap gap-2 mb-1">
                <span class="chip"><i class="bi bi-file-earmark-lock2"></i> No sale of data</span>
                <span class="chip"><i class="bi bi-shield-check"></i> Security controls</span>
                <span class="chip"><i class="bi bi-envelope-check"></i> Unsubscribe anytime</span>
                <span class="chip"><i class="bi bi-key"></i> Consent-based access</span>
            </div>
            <p class="mb-0 text-secondary">These chips are convenience highlights only. For binding terms, rely on the
                full policy above.</p>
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