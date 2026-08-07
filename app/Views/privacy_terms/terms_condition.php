<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="en">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6P6DLK47GH"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-6P6DLK47GH');
    </script>
    <meta charset="utf-8">
    <title>Terms & Conditions - 1TaxCAres</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons (ensures content and accordion render visibly) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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
            transition: transform .16s ease, filter .16s ease;
        }

        .btn-cta:hover {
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
</head>

<body>

    <!-- ============= HERO ============= -->
    <section class="hero section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-12 col-lg-6">
                    <span class="badge-pill"><i class="bi bi-file-earmark-text-fill"></i> Terms & Conditions</span>
                    <h1 class="mt-2">Use of our Platform — rights, responsibilities & limits</h1>
                    <p class="mb-2">Below are the Terms & Conditions for 1TaxCAres, formatted to match your new legal
                        pages style and ensure readability.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#overview" class="btn-cta mt-1"><i class="bi bi-book"></i> Overview</a>
                        <a href="#terms" class="btn-cta mt-1"><i class="bi bi-list-check"></i> Full Terms</a>
                        <a href="#notice" class="btn-cta mt-1"><i class="bi bi-bell"></i> Notices</a>
                    </div>
                    <div class="badges d-flex flex-wrap gap-2 mt-2">
                        <span class="badge"><i class="bi bi-shield-lock-fill me-1 text-primary"></i> IT Act
                            compliant</span>
                        <span class="badge"><i class="bi bi-patch-check-fill me-1 text-success"></i> Clear
                            consent</span>
                        <span class="badge"><i class="bi bi-hdd-network me-1 text-warning"></i> ISO/IEC 27001
                            aligned</span>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="illus">
                        <!-- Animated SVG: Gavel + document + scales pulse -->
                        <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img"
                            aria-label="Animated terms illustration">
                            <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff"
                                stroke="rgba(15,23,42,.12)" stroke-width="2" />
                            <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#topP)" />
                            <circle cx="42" cy="36" r="6" fill="#ef4444" />
                            <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                            <circle cx="82" cy="36" r="6" fill="#10b981" />

                            <!-- Doc -->
                            <g transform="translate(60,90)">
                                <rect x="0" y="0" width="230" height="140" rx="14" fill="#f7fbff"
                                    stroke="rgba(15,23,42,.1)" />
                                <rect x="18" y="24" width="160" height="12" rx="6" fill="#dbe6f5" />
                                <rect x="18" y="48" width="190" height="12" rx="6" fill="#e6eefb" />
                                <rect x="18" y="72" width="120" height="12" rx="6" fill="#dbe6f5" />
                                <rect x="18" y="96" width="170" height="12" rx="6" fill="#e6eefb" />
                            </g>

                            <!-- Gavel -->
                            <g transform="translate(320,110)">
                                <rect x="0" y="90" width="150" height="20" rx="10" fill="#dbe6f5" />
                                <rect x="60" y="10" width="32" height="120" rx="8" fill="url(#vioP)" />
                                <rect x="20" y="0" width="120" height="44" rx="10" fill="url(#vioP)" />
                                <rect x="20" y="46" width="120" height="12" rx="6" fill="#c9d8f2" />
                            </g>

                            <!-- Scales pulse -->
                            <g transform="translate(250,240)">
                                <rect x="0" y="0" width="160" height="80" rx="14" fill="#fff"
                                    stroke="rgba(15,23,42,.1)" />
                                <circle cx="40" cy="40" r="20" fill="url(#bluP)">
                                    <animate attributeName="r" values="18;22;18" dur="1.6s" repeatCount="indefinite" />
                                </circle>
                                <rect x="72" y="28" width="64" height="12" rx="6" fill="#e6eefb" />
                                <rect x="72" y="48" width="56" height="12" rx="6" fill="#dbe6f5" />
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

    <!-- Overview -->
    <section class="section" id="overview">
        <div class="container">
            <div class="head">
                <span class="pre"><i class="bi bi-info-circle"></i> Overview</span>
                <h2 class="ttl">What these Terms cover</h2>
                <p class="sub">Plain-English highlights before the full Terms.</p>
            </div>
            <div class="grid grid--3">
                <div class="card reveal">
                    <div class="fx">
                        <div class="ico g-blue"><i class="bi bi-file-lock2-fill"></i></div>
                        <div>
                            <h6>Legal basis & scope</h6>
                            <p>Published per Indian IT Rules; applies to your use of the 1TaxCAres Platform & Services.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card reveal">
                    <div class="fx">
                        <div class="ico g-green"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <h6>Your responsibilities</h6>
                            <p>Provide accurate info, keep your account secure, use Services lawfully.</p>
                        </div>
                    </div>
                </div>
                <div class="card reveal">
                    <div class="fx">
                        <div class="ico g-purple"><i class="bi bi-bullseye"></i></div>
                        <div>
                            <h6>Liability & disputes</h6>
                            <p>Our liability is limited; arbitration per Indian law; Jaipur courts’ jurisdiction.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Full Terms -->
    <section class="section" id="terms">
        <div class="container">
            <div class="head">
                <span class="pre"><i class="bi bi-list-stars"></i> Full Terms</span>
                <h2 class="ttl">Read the complete Terms & Conditions</h2>
                <p class="sub">Your original content is preserved below, structured for quick navigation.</p>
            </div>

            <!-- Publication & About -->
            <div class="tile reveal">
                <h6><span class="badge-sm g-blue"><i class="bi bi-file-text"></i></span> Publication & Legal Basis</h6>
                <p class="mb-0">
                    This document is published in accordance with the provisions of Rule 3 (1) (a) of the Information
                    Technology (Intermediary Guidelines and Digital Media Ethics Code) Rules, 2021, Information
                    Technology (Intermediaries guidelines) Rules, 2011, and Rule 4 of the (Indian) Information
                    Technology (Reasonable Security Practices and Procedures and Sensitive Personal data or Information)
                    Rules, 2011 framed under the (Indian) Information Technology Act, 2000 (as amended from time to
                    time) that require publishing the rules and regulations, privacy policy, and Terms of Use for access
                    or usage of www.1TaxCAres.in Platform.
                </p>
            </div>

            <div class="tile reveal">
                <h6><span class="badge-sm g-teal"><i class="bi bi-building"></i></span> About 1TaxCAres & Scope</h6>
                <p class="mb-0">
                    The online platform – www.1TaxCAres.in, is owned and operated by I CARE TAX ADVISORY PRIVATE
                    LIMITED, a private limited company incorporated under the Companies Act, 2013 with its registered
                    office at 4 ft, Office No. 413, Unicorn Prime Aasopalav Society, Ranjit Sagar Road, Unicorn Prime, Aasopalav Society, Jamnagar, Jamnagar, Gujarat, 361005 ("1TaxCAres", "We", "Our", "Us"). The Website, its sub-domains, and other sites/apps/other
                    channels including any mobile applications maintained by 1TaxCAres to enable the Services shall be
                    collectively referred to as the ("Platform"). The products and services provided by 1TaxCAres
                    through the Platform shall be referred to as ("Services").
                </p>
            </div>

            <!-- Accordion with your clauses -->
            <div class="accordion" id="tcAcc">

                <!-- 1 Acceptance -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t1">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#tc1"
                            aria-expanded="true">
                            <span class="badge-round fb-blue me-2"><i class="bi bi-check2-circle"></i></span> 1.
                            Acceptance to the Terms of Use
                        </button>
                    </h2>
                    <div id="tc1" class="accordion-collapse collapse show" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Read carefully and understand these terms of use (“Terms”) before accessing this
                                Platform. By accessing or using any part of the Platform, You agree to be bound by these
                                Terms. If You do not agree to these terms then You may not access the Platform or use
                                the Services provided by 1TaxCAres through the Platform.</p>
                            <p>For the purpose of the Terms and wherever the context so require, the terms 'You' or
                                'Your' shall mean any person who uses the Platform or the Services in any manner
                                whatsoever...</p>
                            <p>It will be Our sole discretion, to change, modify, add or remove portions of these Terms,
                                at any time without any prior written notice to You... By using Platform, we do not
                                grant authority to collect, aggregate, segregate, duplication, display or any other
                                derivative use of the Service or information provided by Us.</p>
                            <p>You understand and agree that translation of the Terms if any, into other languages is
                                for Your convenience only and that the English version governs...</p>
                        </div>
                    </div>
                </div>

                <!-- 2 Eligibility -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc2">
                            <span class="badge-round fb-red me-2"><i class="bi bi-person-check-fill"></i></span> 2.
                            Eligibility
                        </button>
                    </h2>
                    <div id="tc2" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Use of the Platform and/or the Services... is available only to persons, who are citizens
                                of India or Non-Resident Indians, who are 18 years of age and above and persons who can
                                enter into a legally binding contract...</p>
                        </div>
                    </div>
                </div>

                <!-- 3 Description of Service Provider -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc3">
                            <span class="badge-round fb-teal me-2"><i class="bi bi-gear-wide-connected"></i></span> 3.
                            Description of Service Provider
                        </button>
                    </h2>
                    <div id="tc3" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Form and nature of the Services which 1TAXCARES provides may change from time to time
                                without prior notice to You... You agree to allow Us to add You as Our client on the
                                Income Tax Department web services... and on the Goods and Services Tax portal...</p>
                            <p>You acknowledge and agree that while 1TAXCARES may not currently have set a fixed upper
                                limit... such fixed upper limits may be set by 1TAXCARES at any time, at 1TAXCARES’s
                                discretion.</p>
                        </div>
                    </div>
                </div>

                <!-- 4 Use of the Services by You -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t4">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc4">
                            <span class="badge-round fb-ora me-2"><i class="bi bi-clipboard-check"></i></span> 4. Use of
                            the Services by You
                        </button>
                    </h2>
                    <div id="tc4" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>While preparing Your tax return / filing Your tax return... “Tax Return Information”. You
                                agree that any Tax Return Information You give to 1TAXCARES will always be accurate...
                            </p>
                            <p>You will not access any of the Services by any means other than through the interface
                                provided by 1TAXCARES... No Illegal, Infringing or Abusive Message Content or Conduct...
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 5 Refunds Policy -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t5">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc5">
                            <span class="badge-round fb-grn me-2"><i class="bi bi-arrow-counterclockwise"></i></span> 5.
                            Refunds Policy
                        </button>
                    </h2>
                    <div id="tc5" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Both the Client and We have the right to terminate any Services for any reason... refunds
                                for unused Services are at the discretion of 1TaxCAres.</p>
                        </div>
                    </div>
                </div>

                <!-- 6 Privacy -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t6">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc6">
                            <span class="badge-round fb-blue me-2"><i class="bi bi-shield-lock"></i></span> 6. Your
                            Privacy and Personal Information
                        </button>
                    </h2>
                    <div id="tc6" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>For information about 1TAXCARES’s data protection practices, please read our Privacy
                                Policy. You agree to the use of Your data by 1TaxCAres in accordance with those
                                policies.</p>
                        </div>
                    </div>
                </div>

                <!-- 7 Correctness -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t7">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc7">
                            <span class="badge-round fb-vio me-2"><i class="bi bi-check2-square"></i></span> 7.
                            Correctness of Tax Returns
                        </button>
                    </h2>
                    <div id="tc7" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>We work hard to ensure correctness, but we provide no guarantee or warranty on
                                correctness of Your Tax Returns. You are required to review your returns...</p>
                        </div>
                    </div>
                </div>

                <!-- 8 Passwords -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t8">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc8">
                            <span class="badge-round fb-red me-2"><i class="bi bi-key-fill"></i></span> 8. Passwords and
                            Account Security
                        </button>
                    </h2>
                    <div id="tc8" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>You are responsible for maintaining confidentiality of passwords and activities under
                                your account; notify 1TAXCARES of any unauthorized use.</p>
                        </div>
                    </div>
                </div>

                <!-- 9 Force Majeure -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t9">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc9">
                            <span class="badge-round fb-teal me-2"><i
                                    class="bi bi-cloud-lightning-rain-fill"></i></span> 9. Force Majeure
                        </button>
                    </h2>
                    <div id="tc9" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Neither party shall be liable for failure to perform obligations due to events beyond
                                control... Affected party shall inform the other and use reasonable endeavours.</p>
                        </div>
                    </div>
                </div>

                <!-- 10 Jurisdiction -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t10">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc10">
                            <span class="badge-round fb-ora me-2"><i class="bi bi-geo-alt-fill"></i></span> 10.
                            Jurisdiction
                        </button>
                    </h2>
                    <div id="tc10" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Arbitration per the Arbitration and Conciliation Act, 1996 with sole arbitrator appointed
                                by 1TaxCAres; courts at Jaipur, India shall have exclusive jurisdiction.</p>
                        </div>
                    </div>
                </div>

                <!-- 11 Liability -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t11">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc11">
                            <span class="badge-round fb-grn me-2"><i class="bi bi-exclamation-triangle-fill"></i></span>
                            11. Liability of 1TAXCARES
                        </button>
                    </h2>
                    <div id="tc11" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Extensive limitation of liability and warranty disclaimers as provided in your content
                                (temporary unavailability, no implied warranties, no consequential damages, etc.).</p>
                        </div>
                    </div>
                </div>

                <!-- 12 Copyright -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t12">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc12">
                            <span class="badge-round fb-blue me-2"><i class="bi bi-c-circle-fill"></i></span> 12.
                            Copyright & No Retransmission
                        </button>
                    </h2>
                    <div id="tc12" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Platform design and information are property of 1TaxCAres. No
                                resale/redistribution/time-sharing without prior written authorization; no removal of
                                notices.</p>
                        </div>
                    </div>
                </div>

                <!-- 13 Delay in Services -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t13">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc13">
                            <span class="badge-round fb-vio me-2"><i class="bi bi-hourglass-split"></i></span> 13. Delay
                            in Services
                        </button>
                    </h2>
                    <div id="tc13" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Not liable for delays/interruptions due to equipment failures, server issues, telecom,
                                weather, strikes, riots, war, etc.</p>
                        </div>
                    </div>
                </div>

                <!-- 14 Information Disclaimer -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t14">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc14">
                            <span class="badge-round fb-red me-2"><i class="bi bi-info-lg"></i></span> 14. Information
                            Disclaimer
                        </button>
                    </h2>
                    <div id="tc14" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Data compiled from sources beyond control; provided “AS IS”; no warranties of accuracy,
                                timeliness, completeness, merchantability, fitness, title, non-infringement...</p>
                            <p>Tax laws subject to interpretation; calculations may differ; 1TaxCAres not responsible
                                for errors/miscalculations shown via services/products.</p>
                        </div>
                    </div>
                </div>

                <!-- 15 Equipment and Operation -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t15">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc15">
                            <span class="badge-round fb-teal me-2"><i class="bi bi-pc-display"></i></span> 15. Equipment
                            and Operation
                        </button>
                    </h2>
                    <div id="tc15" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>You provide and maintain equipment/internet to access the Platform and bear related
                                costs; you operate your own equipment.</p>
                        </div>
                    </div>
                </div>

                <!-- 16 Indemnification -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t16">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc16">
                            <span class="badge-round fb-ora me-2"><i class="bi bi-shield-fill-plus"></i></span> 16.
                            Indemnification
                        </button>
                    </h2>
                    <div id="tc16" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>You agree to indemnify and hold 1TaxCAres and affiliates harmless from claims arising out
                                of your use/misuse, violations, IP infringements, or offensive material posted by you.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 17 Intellectual Property -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t17">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc17">
                            <span class="badge-round fb-grn me-2"><i class="bi bi-layers-fill"></i></span> 17.
                            Intellectual Property
                        </button>
                    </h2>
                    <div id="tc17" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Limited, non-transferable, revocable license to access and use the Platform; copyright,
                                trademarks, design belong to 1TaxCAres or licensors; unauthorized use terminates
                                permission.</p>
                        </div>
                    </div>
                </div>

                <!-- 18 Usage of the Platform -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t18">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc18">
                            <span class="badge-round fb-blue me-2"><i class="bi bi-clipboard-data-fill"></i></span> 18.
                            Usage of the Platform
                        </button>
                    </h2>
                    <div id="tc18" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>Personal, non-commercial use; keep credentials secure; list of prohibited
                                content/activities as per your clause (defamatory, obscene, infringing, child harm,
                                malware, etc.).</p>
                        </div>
                    </div>
                </div>

                <!-- 19 Anti Spam -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t19">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc19">
                            <span class="badge-round fb-vio me-2"><i class="bi bi-envelope-slash-fill"></i></span> 19.
                            Anti Spam Policy
                        </button>
                    </h2>
                    <div id="tc19" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>All emails are subject to spam checks; suspicious spam may be rejected/reported; measures
                                taken to minimize spam in our environment.</p>
                        </div>
                    </div>
                </div>

                <!-- 20 Third-party Links -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t20">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc20">
                            <span class="badge-round fb-red me-2"><i class="bi bi-link-45deg"></i></span> 20. Links to
                            Third Party Sites
                        </button>
                    </h2>
                    <div id="tc20" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>We do not control/endorse third-party sites; not responsible for their content/promises;
                                third-party transactions are inter-se between parties.</p>
                        </div>
                    </div>
                </div>

                <!-- 21 Notice -->
                <div class="accordion-item reveal" id="notice">
                    <h2 class="accordion-header" id="t21">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc21">
                            <span class="badge-round fb-teal me-2"><i class="bi bi-bell-fill"></i></span> 21. Notice
                        </button>
                    </h2>
                    <div id="tc21" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>We may notify via e-mail, SMS, push, mail, WhatsApp or postings; keep your contact
                                details updated; not liable for failed/altered electronic delivery beyond our control.
                            </p>
                            <p>Contact: <a href="mailto:icaretaxadvisory@gmail.com">icaretaxadvisory@gmail.com</a></p>
                        </div>
                    </div>
                </div>

                <!-- 22 Call Recording Consent -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t22">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc22">
                            <span class="badge-round fb-ora me-2"><i class="bi bi-telephone-inbound-fill"></i></span>
                            22. Call Recording Consent
                        </button>
                    </h2>
                    <div id="tc22" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>By continuing with the call, you consent to recording for QA, training, dispute
                                resolution, and service improvement; handled per applicable data protection laws and our
                                privacy policy.</p>
                        </div>
                    </div>
                </div>

                <!-- 23 Deletion of Account -->
                <div class="accordion-item reveal">
                    <h2 class="accordion-header" id="t23">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#tc23">
                            <span class="badge-round fb-grn me-2"><i class="bi bi-person-x-fill"></i></span> 23.
                            Deletion of Account
                        </button>
                    </h2>
                    <div id="tc23" class="accordion-collapse collapse" data-bs-parent="#tcAcc">
                        <div class="accordion-body">
                            <p>You may delete your ITR account; however, by agreeing to these Terms, you consent that
                                the Company can retain/store certain data as required by law and internal policy. Data
                                related to paid/filed ITR or paid services will not be deleted upon account deletion.
                                Once deleted, access to ITRs is lost and cannot be restored.</p>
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
                    <span class="chip"><i class="bi bi-bookmark-check-fill"></i> Clear obligations</span>
                    <span class="chip"><i class="bi bi-briefcase-fill"></i> Limited license</span>
                    <span class="chip"><i class="bi bi-shield-exclamation"></i> Liability limits</span>
                    <span class="chip"><i class="bi bi-people-fill"></i> Fair use & conduct</span>
                </div>
                <p class="mb-0 text-secondary">These chips are convenience highlights only. For binding terms, rely on
                    the full Terms above.</p>
            </div>
        </div>
    </section>

    <!-- Reveal on view -->
    <script>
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

    <!-- Bootstrap JS (needed for accordion collapse) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>