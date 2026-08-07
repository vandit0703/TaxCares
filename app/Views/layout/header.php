<!doctype html>
<html lang="en">

<?php $route = $route ?? service('uri')->getPath(); ?>

<head>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-6P6DLK47GH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-6P6DLK47GH');
  </script>
  <!-- Meta Pixel Code -->
  <script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '910020438171645');
  fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=910020438171645&ev=PageView&noscript=1"/></noscript>
  <!-- End Meta Pixel Code -->

  <meta charset="utf-8">
  <title><?= isset($title) ? $title . ' | ' : '' ?>ITR eFiling Wizard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Flatpickr date picker -->
  <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
  <!-- ITR Wizard shared styles -->
  <link href="<?= base_url('assets/css/itr-wizard.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/site-theme.css') ?>" rel="stylesheet">

  <style>
    /* ====== GLOBAL LAYOUT FIX FOR FIXED NAV ====== */
    html,
      height: 100%;
    }

    body {
      padding-top: 76px;
    }

    /* safe default; JS below will fine-tune */

    /* =========== HEADER / NAV (ALWAYS VISIBLE) =========== */
    .nav-elevate {
      background: #fff;
      border-bottom: 1px solid rgba(0, 0, 0, .06);
      backdrop-filter: saturate(120%) blur(6px);
      z-index: 1055;
      transition:
        box-shadow .22s ease,
        border-color .22s ease,
        background-color .22s ease,
        transform .28s cubic-bezier(.2, .7, .2, 1),
        opacity .28s cubic-bezier(.2, .7, .2, 1);
      transform: translateY(-8px);
      opacity: 0;
    }

    .nav-elevate.nav-ready {
      transform: none;
      opacity: 1;
    }

    .nav-elevate.nav-scrolled {
      border-bottom-color: rgba(0, 0, 0, .08);
      background-color: rgba(255, 255, 255, .98);
      box-shadow: 0 8px 22px rgba(2, 6, 23, .06);
    }

    .brand-text {
      font-family: var(--font-display);
      font-weight: 800;
      letter-spacing: .2px;
      color: var(--ink);
    }

    /* 🔧 Make logo display larger (like your first image) and preserve aspect ratio */
    .navbar-brand img.brand-logo {
      height: 38px;
      /* default for mobile/tablet */
      width: auto;
      /* keep aspect ratio */
      display: block;
      flex-shrink: 0;
      /* don't let flex squeeze the logo */
    }

    @media (min-width: 992px) {
      .navbar-brand img.brand-logo {
        height: 44px;
      }

      /* larger on desktop */
    }

    /* menu spacing + slightly bigger font */
    .navbar .navbar-nav .nav-item {
      margin: 0 .6rem;
    }

    .navbar .nav-link {
      font-weight: 600;
      color: #4f5b6a;
      padding: .75rem 1rem;
      transition: color .18s ease;
      font-size: 1.06rem;
    }

    .navbar .nav-link:hover {
      color: var(--brand-blue-start);
    }

    /* underline hover (desktop only) */
    @media (min-width: 992px) {
      #mainNav .navbar-nav {
        margin-left: auto;
        margin-right: auto;
      }

      .navbar .nav-link {
        position: relative;
      }

      .navbar .nav-link::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: .45rem;
        width: 0;
        height: 2px;
        background: var(--brand-blue-start);
        transition: all .22s cubic-bezier(.2, .7, .2, 1);
      }

      .navbar .nav-link:hover::after,
      .navbar .nav-link.active::after {
        left: 15%;
        width: 70%;
      }
    }

    /* ===== Mega menu ===== */
    .mega-parent {
      position: relative;
    }

    .mega-parent::after {
      content: "";
      position: absolute;
      left: 0;
      right: 0;
      top: 100%;
      height: 18px;
      background: transparent;
    }

    .mega-parent .dropdown-menu.mega-menu {
      --anim-t: .22s;
      --anim-ease: cubic-bezier(.2, .7, .2, 1);
      border: 0;
      border-radius: 14px;
      box-shadow: 0 14px 40px rgba(0, 0, 0, .12);
      transform-origin: top center;
      opacity: 0;
      transform: translateY(8px) scale(.98);
      display: block;
      visibility: hidden;
      padding: 0;
      margin-top: 0;
    }

    .mega-parent .dropdown-menu.mega-menu.show {
      opacity: 1;
      transform: translateY(0) scale(1);
      visibility: visible;
      transition: all var(--anim-t) var(--anim-ease);
    }

    .mega-item {
      display: flex;
      gap: .75rem;
      align-items: center;
      padding: .85rem;
      border-radius: 12px;
      text-decoration: none;
      color: inherit;
      background: #fff;
      border: 1px solid var(--bs-border-color-translucent);
      transition: transform .18s ease, box-shadow .18s ease;
    }

    .mega-item:hover {
      box-shadow: 0 10px 28px rgba(0, 0, 0, .08);
      transform: translateY(-1px);
    }

    .mega-text strong {
      display: block;
      font-weight: 600;
      color: #232a36;
    }

    .mega-text small {
      color: #6b7280;
      font-weight: 400;
    }

    .mega-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      color: #fff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex: 0 0 42px;
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .25);
      transition: transform .18s ease;
    }

    .mega-item:hover .mega-icon {
      transform: scale(1.06) rotate(-2deg);
    }

    /* gradients for icons */
    .bg-gradient-purple {
      background: linear-gradient(135deg, #8e2de2, #4a00e0)
    }

    .bg-gradient-blue {
      background: linear-gradient(135deg, #2193b0, #6dd5ed)
    }

    .bg-gradient-green {
      background: linear-gradient(135deg, #56ab2f, #a8e063)
    }

    .bg-gradient-orange {
      background: linear-gradient(135deg, #f7971e, #ffd200);
      color: #1f1f1f
    }

    .bg-gradient-pink {
      background: linear-gradient(135deg, #ff6a88, #ff99ac)
    }

    .bg-gradient-teal {
      background: linear-gradient(135deg, #11998e, #38ef7d)
    }

    .bg-gradient-red {
      background: linear-gradient(135deg, #f85032, #e73827)
    }

    .mega-heading {
      display: flex;
      align-items: center;
      gap: .5rem;
      margin-bottom: .6rem;
    }

    .mega-dot {
      width: 10px;
      height: 10px;
      border-radius: 999px;
      display: inline-block;
    }

    .mega-list {
      list-style: none;
      padding-left: 0;
      margin: 0;
      display: grid;
      gap: .35rem;
    }

    .mega-list a {
      display: flex;
      align-items: center;
      gap: .6rem;
      padding: .55rem .6rem;
      border-radius: 10px;
      text-decoration: none;
      color: #2e3845;
      border: 1px solid transparent;
      font-weight: 500;
      transition: background .18s ease, transform .18s ease, border-color .18s ease;
    }

    .mega-list a:hover {
      background: rgba(13, 110, 253, .06);
      border-color: rgba(13, 110, 253, .18);
      transform: translateX(2px);
    }

    .mega-badge {
      width: 32px;
      height: 32px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 16px;
      flex: 0 0 32px;
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .25);
    }

    /* mobile offcanvas */
    @media (max-width:991.98px) {
      .desktop-only {
        display: none !important;
      }
    }

    .oc-link {
      display: flex;
      align-items: center;
      gap: .6rem;
      padding: .7rem 1rem;
      border-radius: .75rem;
      text-decoration: none;
      color: #1e2733;
    }

    .oc-link+.oc-link {
      margin-top: .35rem;
    }

    .oc-link:hover {
      background: rgba(13, 110, 253, .06);
    }

    .oc-badge {
      width: 32px;
      height: 32px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 16px;
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .25);
    }

    .section-title {
      font-weight: 700;
      margin: .25rem 0 .5rem 0;
    }

    .section-muted {
      font-size: .9rem;
      color: #5f6b7a;
      margin-top: .75rem;
      margin-bottom: .35rem;
    }
  </style>
</head>

<body>
  <?php $route = trim(service('uri')->getPath(), '/'); ?>

  <!-- NAVBAR (ALWAYS VISIBLE) -->
  <nav class="navbar navbar-expand-lg nav-elevate fixed-top">
    <div class="container">
      <a class="navbar-brand d-inline-flex align-items-center gap-2" href="<?= base_url('home') ?>">
        <!-- Your logo, now larger -->
        <img src="<?= base_url('assets/images/mainlogo.png') ?>" alt="1 TaxCares" class="brand-logo"
          loading="lazy">
      </a>

      <!-- Mobile toggler → OFFCANVAS -->
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
        aria-controls="mobileMenu" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- DESKTOP (lg+) CENTERED MENU -->
      <div class="collapse navbar-collapse justify-content-center desktop-only" id="mainNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link <?= ($route === '' || $route === 'home') ? 'active' : '' ?>"
              href="<?= site_url('home') ?>">Home</a>
          </li>

          <!-- Business Creation -->
          <li class="nav-item dropdown position-static mega-parent">
            <a class="nav-link dropdown-toggle" href="#" id="navBusiness" data-bs-toggle="dropdown"
              aria-expanded="false">Business Creation</a>
            <div class="dropdown-menu w-100 mega-menu" aria-labelledby="navBusiness">
              <div class="container py-4">
                <div class="row g-3 g-lg-4 row-cols-1 row-cols-md-2 row-cols-lg-3">
                  <div class="col">
                    <a class="mega-item" href="<?= site_url('services/private-limited-company') ?>">
                      <span class="mega-icon bg-gradient-purple"><i class="bi bi-building-lock"></i></span>
                      <span class="mega-text"><strong>Private Limited Company</strong><small>VC-friendly corporate
                          structure</small></span>
                    </a>
                  </div>
                  <div class="col">
                    <a class="mega-item" href="<?= site_url('services/limited-liability-partnership') ?>">
                      <span class="mega-icon bg-gradient-blue"><i class="bi bi-people-fill"></i></span>
                      <span class="mega-text"><strong>Limited Liability Partnership</strong><small>Flexible partnership,
                          limited risk</small></span>
                    </a>
                  </div>
                  <div class="col">
                    <a class="mega-item" href="<?= site_url('services/one-person-company') ?>">
                      <span class="mega-icon bg-gradient-green"><i class="bi bi-person-circle"></i></span>
                      <span class="mega-text"><strong>One Person Company</strong><small>Single founder
                          advantages</small></span>
                    </a>
                  </div>
                  <div class="col">
                    <a class="mega-item" href="<?= site_url('services/sole-proprietorship') ?>">
                      <span class="mega-icon bg-gradient-orange"><i class="bi bi-briefcase-fill"></i></span>
                      <span class="mega-text"><strong>Sole Proprietorship</strong><small>Quick & simple
                          setup</small></span>
                    </a>
                  </div>
                  <!-- Nidhi Company removed -->
                  <div class="col">
                    <a class="mega-item" href="<?= site_url('services/partnership-firm') ?>">
                      <span class="mega-icon bg-gradient-teal"><i class="bi bi-people"></i></span>
                      <span class="mega-text"><strong>Partnership Firm</strong><small>Shared control, classic
                          model</small></span>
                    </a>
                  </div>
                  <div class="col">
                    <a class="mega-item" href="<?= site_url('services/any-other-firm-registration') ?>">
                      <span class="mega-icon bg-gradient-red"><i class="bi bi-plus-circle-fill"></i></span>
                      <span class="mega-text"><strong>Any Other Firm Registration</strong><small>We’ll guide the right
                          fit</small></span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </li>

          <!-- Tax Filing -->
          <li class="nav-item dropdown position-static mega-parent">
            <a class="nav-link dropdown-toggle" href="#" id="navTax" data-bs-toggle="dropdown" aria-expanded="false">Tax
              Filing</a>
            <div class="dropdown-menu w-100 mega-menu" aria-labelledby="navTax">
              <div class="container py-4">
                <div class="row g-4">
                  <div class="col-12 col-lg-6">
                    <div class="mega-heading">
                      <span class="mega-dot" style="background:linear-gradient(135deg,#2193b0,#6dd5ed);"></span>
                      <h6 class="mb-0" style="font-weight:600;">GST &amp; Other Indirect Taxes</h6>
                    </div>
                    <ul class="mega-list">
                      <li><a href="<?= site_url('tax/gst-registration') ?>"><span
                            class="mega-badge bg-gradient-purple"><i class="bi bi-person-badge-fill"></i></span> GST
                          Registration</a></li>
                      <li><a href="<?= site_url('tax/gst-filing') ?>"><span class="mega-badge bg-gradient-green"><i
                              class="bi bi-cloud-arrow-up-fill"></i></span> GST Filing</a></li>
                      <li><a href="<?= site_url('tax/gstr-9') ?>"><span class="mega-badge bg-gradient-orange"><i
                              class="bi bi-calendar2-check-fill"></i></span> GST Annual Return (GSTR 9)</a></li>
                      <li><a href="<?= site_url('tax/gstr-9c-audit') ?>"><span class="mega-badge bg-gradient-pink"><i
                              class="bi bi-clipboard2-data-fill"></i></span> GST Audit (GSTR 9C)</a></li>
                      <li><a href="<?= site_url('tax/gst-notices') ?>"><span class="mega-badge bg-gradient-red"><i
                              class="bi bi-bell-fill"></i></span> GST Notices Handling</a></li>
                    </ul>
                  </div>
                  <div class="col-12 col-lg-6">
                    <div class="mega-heading">
                      <span class="mega-dot" style="background:linear-gradient(135deg,#56ab2f,#a8e063);"></span>
                      <h6 class="mb-0" style="font-weight:600;">Income Tax</h6>
                    </div>
                    <ul class="mega-list">
                      <li><a href="<?= site_url('tax/it-salaried') ?>"><span class="mega-badge bg-gradient-teal"><i
                              class="bi bi-person-workspace"></i></span> Salaried</a></li>
                      <li><a href="<?= site_url('tax/it-business-profession') ?>"><span
                            class="mega-badge bg-gradient-blue"><i class="bi bi-briefcase-fill"></i></span> Business /
                          Profession</a></li>
                      <li><a href="<?= site_url('tax/it-notices-assessments') ?>"><span
                            class="mega-badge bg-gradient-red"><i class="bi bi-envelope-exclamation-fill"></i></span>
                          Income Tax Notices &amp; Assessments</a></li>
                      <li><a href="<?= site_url('tax/it-audit') ?>"><span class="mega-badge bg-gradient-purple"><i
                              class="bi bi-file-earmark-bar-graph-fill"></i></span> Income Tax Audit</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </li>

          <li class="nav-item"><a class="nav-link <?= ($route === 'about') ? 'active' : '' ?>"
              href="<?= site_url('about') ?>">About</a></li>
          <li class="nav-item"><a class="nav-link <?= ($route === 'contact') ? 'active' : '' ?>"
              href="<?= site_url('contact') ?>">Contact</a></li>
        </ul>
        <?php if (function_exists('is_logged_in') && is_logged_in()):
          $__name = session()->get('name') ?: 'U';
          $__parts = explode(' ', trim($__name));
          $__initials = strtoupper(mb_substr($__parts[0], 0, 1) . (isset($__parts[1]) ? mb_substr($__parts[1], 0, 1) : ''));
          $__colors = ['#5b7cfa','#e74c3c','#2ecc71','#e67e22','#9b59b6','#1abc9c','#f39c12','#3498db','#e91e63','#00bcd4'];
          $__color = $__colors[abs(crc32(session()->get('email') ?: '')) % count($__colors)];
          $__notifModel = new \App\Models\NotificationModel();
          $__unreadCount = $__notifModel->countUnread((int) session()->get('user_id'));
        ?>
          <!-- Notification Bell -->
          <a href="<?= site_url('dashboard') ?>" class="position-relative ms-3 me-1" style="color:#4f5b6a; font-size:1.3rem; text-decoration:none;" title="Notifications">
            <i class="bi bi-bell"></i>
            <span id="headerNotifCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.65rem; <?= $__unreadCount < 1 ? 'display:none;' : '' ?>">
              <?= $__unreadCount ?>
            </span>
          </a>
          <div class="dropdown ms-2">
            <button class="btn dropdown-toggle user-avatar-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span class="user-avatar-circle" style="background:<?= $__color ?>"><?= esc($__initials) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" style="border-radius:12px; box-shadow: 0 10px 30px rgba(0,0,0,.12); border:0; padding:.5rem;">
              <li class="px-3 py-2">
                <div style="font-weight:700; font-size:.92rem;"><?= esc(session()->get('name') ?: 'User') ?></div>
                <div style="font-size:.8rem; color:#888;"><?= esc(session()->get('email') ?: '') ?></div>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= site_url('dashboard') ?>" style="border-radius:8px; padding:.6rem 1rem;"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= site_url('profile') ?>" style="border-radius:8px; padding:.6rem 1rem;"><i class="bi bi-person-gear me-2"></i>My Profile</a></li>
              <li><a class="dropdown-item" href="<?= site_url('dashboard') ?>" style="border-radius:8px; padding:.6rem 1rem;"><i class="bi bi-credit-card me-2"></i>My Plans</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>" style="border-radius:8px; padding:.6rem 1rem;"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= site_url('login') ?>" class="btn btn-signin ms-3">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
          </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <?php
  $globalSuccess = session()->getFlashdata('success');
  $globalError = session()->getFlashdata('error');
  $globalErrors = session()->getFlashdata('errors') ?? [];
  $showGlobalFlash = !str_starts_with($route, 'itr-wizard')
    && !in_array($route, ['dashboard', 'profile', 'notifications', 'settings', 'support'], true);
  ?>
  <?php if ($showGlobalFlash && ($globalSuccess || $globalError || $globalErrors !== [])): ?>
    <div class="container pt-3">
      <?php if ($globalSuccess): ?>
        <div class="alert alert-success shadow-sm mb-3"><?= esc($globalSuccess) ?></div>
      <?php endif; ?>
      <?php if ($globalError): ?>
        <div class="alert alert-danger shadow-sm mb-3"><?= esc($globalError) ?></div>
      <?php endif; ?>
      <?php if ($globalErrors !== []): ?>
        <div class="alert alert-danger shadow-sm mb-3">
          <ul class="mb-0 ps-3">
            <?php foreach ($globalErrors as $item): ?>
              <li><?= esc($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <style>
    .btn-signin {
      background: linear-gradient(135deg, #5b7cfa, #2aa0ff);
      color: #fff !important;
      font-weight: 600;
      padding: 0.65rem 1.4rem;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(42,160,255,.24);
      border: 0;
      transition: all .18s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      white-space: nowrap;
    }
    .user-avatar-btn {
      background: transparent !important;
      border: 0 !important;
      box-shadow: none !important;
      padding: .3rem .5rem;
      display: inline-flex;
      align-items: center;
    }
    .user-avatar-btn::after {
      margin-left: .4rem;
      color: #555;
    }

    .user-avatar-circle {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      color: #fff;
      font-weight: 700;
      font-size: .82rem;
      letter-spacing: .5px;
      flex-shrink: 0;
    }

    .btn-signin:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 24px rgba(42,160,255,.28);
      color: #fff !important;
    }
  </style>

  <!-- MOBILE OFFCANVAS (same colorful icons as desktop) -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title fw-bold" id="mobileMenuLabel">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <a href="<?= site_url('home') ?>" class="oc-link">
        <span class="oc-badge bg-gradient-blue"><i class="bi bi-house-door-fill"></i></span><span>Home</span>
      </a>

      <div class="section-title mt-3">Business Creation</div>
      <a class="oc-link" href="<?= site_url('services/private-limited-company') ?>"><span
          class="oc-badge bg-gradient-purple"><i class="bi bi-building-lock"></i></span><span>Private Limited
          Company</span></a>
      <a class="oc-link" href="<?= site_url('services/limited-liability-partnership') ?>"><span
          class="oc-badge bg-gradient-blue"><i class="bi bi-people-fill"></i></span><span>Limited Liability
          Partnership</span></a>
      <a class="oc-link" href="<?= site_url('services/one-person-company') ?>"><span
          class="oc-badge bg-gradient-green"><i class="bi bi-person-circle"></i></span><span>One Person
          Company</span></a>
      <a class="oc-link" href="<?= site_url('services/sole-proprietorship') ?>"><span
          class="oc-badge bg-gradient-orange"><i class="bi bi-briefcase-fill"></i></span><span>Sole
          Proprietorship</span></a>
      <a class="oc-link" href="<?= site_url('services/partnership-firm') ?>"><span class="oc-badge bg-gradient-teal"><i
            class="bi bi-people"></i></span><span>Partnership Firm</span></a>
      <a class="oc-link" href="<?= site_url('services/any-other-firm-registration') ?>"><span
          class="oc-badge bg-gradient-red"><i class="bi bi-plus-circle-fill"></i></span><span>Any Other Firm
          Registration</span></a>

      <div class="section-title mt-3">Tax Filing</div>
      <div class="section-muted">GST &amp; Other Indirect Taxes</div>
      <a class="oc-link" href="<?= site_url('tax/gst-registration') ?>"><span class="oc-badge bg-gradient-purple"><i
            class="bi bi-person-badge-fill"></i></span><span>GST Registration</span></a>
      <a class="oc-link" href="<?= site_url('tax/gst-filing') ?>"><span class="oc-badge bg-gradient-green"><i
            class="bi bi-cloud-arrow-up-fill"></i></span><span>GST Filing</span></a>
      <a class="oc-link" href="<?= site_url('tax/gstr-9') ?>"><span class="oc-badge bg-gradient-orange"><i
            class="bi bi-calendar2-check-fill"></i></span><span>GST Annual Return (GSTR 9)</span></a>
      <a class="oc-link" href="<?= site_url('tax/gstr-9c-audit') ?>"><span class="oc-badge bg-gradient-pink"><i
            class="bi bi-clipboard2-data-fill"></i></span><span>GST Audit (GSTR 9C)</span></a>
      <a class="oc-link" href="<?= site_url('tax/gst-notices') ?>"><span class="oc-badge bg-gradient-red"><i
            class="bi bi-bell-fill"></i></span><span>GST Notices Handling</span></a>

      <div class="section-muted">Income Tax</div>
      <a class="oc-link" href="<?= site_url('tax/it-salaried') ?>"><span class="oc-badge bg-gradient-teal"><i
            class="bi bi-person-workspace"></i></span><span>Salaried</span></a>
      <a class="oc-link" href="<?= site_url('tax/it-business-profession') ?>"><span class="oc-badge bg-gradient-blue"><i
            class="bi bi-briefcase-fill"></i></span><span>Business / Profession</span></a>
      <a class="oc-link" href="<?= site_url('tax/it-notices-assessments') ?>"><span class="oc-badge bg-gradient-red"><i
            class="bi bi-envelope-exclamation-fill"></i></span><span>Income Tax Notices &amp; Assessments</span></a>
      <a class="oc-link" href="<?= site_url('tax/it-audit') ?>"><span class="oc-badge bg-gradient-purple"><i
            class="bi bi-file-earmark-bar-graph-fill"></i></span><span>Income Tax Audit</span></a>

      <div class="section-title mt-3">More</div>
      <a class="oc-link" href="<?= site_url('about') ?>"><span class="oc-badge bg-gradient-green"><i
            class="bi bi-info-circle-fill"></i></span><span>About</span></a>
      <a class="oc-link" href="<?= site_url('contact') ?>"><span class="oc-badge bg-gradient-orange"><i
            class="bi bi-chat-right-dots-fill"></i></span><span>Contact</span></a>

      <div class="section-title mt-4 pt-3 border-top">
        <?php if (function_exists('is_logged_in') && is_logged_in()):
          $__mname = session()->get('name') ?: 'U';
          $__mparts = explode(' ', trim($__mname));
          $__minitials = strtoupper(mb_substr($__mparts[0], 0, 1) . (isset($__mparts[1]) ? mb_substr($__mparts[1], 0, 1) : ''));
          $__mcolors = ['#5b7cfa','#e74c3c','#2ecc71','#e67e22','#9b59b6','#1abc9c','#f39c12','#3498db','#e91e63','#00bcd4'];
          $__mcolor = $__mcolors[abs(crc32(session()->get('email') ?: '')) % count($__mcolors)];
        ?>
          <div class="d-flex align-items-center mb-3">
            <span class="user-avatar-circle me-2" style="background:<?= $__mcolor ?>; width:38px; height:38px; font-size:.9rem;"><?= esc($__minitials) ?></span>
            <div>
              <div style="font-weight:600; font-size:.92rem;"><?= esc(session()->get('name') ?: 'User') ?></div>
              <div style="font-size:.78rem; color:#888;"><?= esc(session()->get('email') ?: '') ?></div>
            </div>
          </div>
          <a href="<?= site_url('dashboard') ?>" class="oc-link">
            <span class="oc-badge bg-gradient-blue"><i class="bi bi-speedometer2"></i></span><span>Dashboard</span>
          </a>
          <a href="<?= site_url('profile') ?>" class="oc-link">
            <span class="oc-badge bg-gradient-purple"><i class="bi bi-person-gear"></i></span><span>My Profile</span>
          </a>
          <a href="<?= site_url('dashboard') ?>" class="oc-link">
            <span class="oc-badge bg-gradient-green"><i class="bi bi-credit-card"></i></span><span>My Plans</span>
          </a>
          <a href="<?= site_url('logout') ?>" class="btn btn-outline-danger w-100 mt-2" style="border-radius:12px; font-weight:600;">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
          </a>
        <?php else: ?>
          <a href="<?= site_url('login') ?>" class="btn btn-signin w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle + Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Desktop hover for mega menus; mobile uses offcanvas.
    (function () {
      const lg = window.matchMedia('(min-width: 992px)');
      const HIDE_DELAY = 140;

      document.querySelectorAll('.mega-parent').forEach(function (p) {
        const toggle = p.querySelector('[data-bs-toggle="dropdown"]');
        const menu = p.querySelector('.dropdown-menu');
        if (!toggle || !menu) return;

        const dd = bootstrap.Dropdown.getOrCreateInstance(toggle, { autoClose: true });
        let hideTimer = null;

        const clearHideTimer = function () {
          if (hideTimer !== null) {
            clearTimeout(hideTimer);
            hideTimer = null;
          }
        };

        const showMenu = function () {
          clearHideTimer();
          dd.show();
        };

        const hideMenu = function () {
          clearHideTimer();
          hideTimer = window.setTimeout(function () {
            dd.hide();
          }, HIDE_DELAY);
        };

        const bindHover = function () {
          if (p.__megaHoverBound) return;
          p.addEventListener('mouseenter', showMenu);
          p.addEventListener('mouseleave', hideMenu);
          menu.addEventListener('mouseenter', showMenu);
          menu.addEventListener('mouseleave', hideMenu);
          p.__megaHoverBound = true;
        };

        const unbindHover = function () {
          if (!p.__megaHoverBound) return;
          p.removeEventListener('mouseenter', showMenu);
          p.removeEventListener('mouseleave', hideMenu);
          menu.removeEventListener('mouseenter', showMenu);
          menu.removeEventListener('mouseleave', hideMenu);
          p.__megaHoverBound = false;
          clearHideTimer();
          dd.hide();
        };

        const handle = function () {
          if (lg.matches) bindHover();
          else unbindHover();
        };

        handle();
        lg.addEventListener('change', handle);
      });
    })();

    // Always-visible nav: add shadow after scroll + adjust body padding to nav height
    (function () {
      const nav = document.querySelector('.nav-elevate');
      const setPad = () => {
        const h = nav.offsetHeight || 76;
        document.body.style.paddingTop = h + 'px';
      };
      requestAnimationFrame(() => nav.classList.add('nav-ready'));
      const SCROLLED = 16;
      window.addEventListener('scroll', () => {
        if (window.scrollY > SCROLLED) nav.classList.add('nav-scrolled');
        else nav.classList.remove('nav-scrolled');
      }, { passive: true });
      window.addEventListener('load', setPad);
      window.addEventListener('resize', setPad);
      setPad();
    })();
  </script>