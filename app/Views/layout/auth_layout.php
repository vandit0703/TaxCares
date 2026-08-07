<!DOCTYPE html>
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

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title . ' | ' : '' ?>Tax Cares</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/site-theme.css') ?>" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html,
    body {
      height: 100%;
      width: 100%;
      overflow-x: hidden;
    }

    body {
      background:
        radial-gradient(1100px 520px at 100% -8%, rgba(106, 17, 203, .18), transparent 60%),
        radial-gradient(1000px 520px at -8% 110%, rgba(37, 117, 252, .15), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: var(--font-body);
    }

    /* ===== SPLIT SCREEN LAYOUT ===== */
    .auth-container {
      width: 100%;
      max-width: 1200px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
      min-height: 100vh;
      padding: 2rem;
    }

    @media (max-width: 991px) {
      .auth-container {
        grid-template-columns: 1fr;
        gap: 2rem;
        min-height: auto;
        padding: 2rem 1rem;
      }

      .auth-visual {
        display: none !important;
      }
    }

    /* ===== LEFT: FORM CARD ===== */
    .auth-form-wrapper {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .auth-card {
      background: #ffffff;
      border-radius: 18px;
      padding: 2.5rem;
      box-shadow: 0 20px 60px rgba(2, 6, 23, .15);
      width: 100%;
      max-width: 420px;
      border: 1px solid rgba(0, 0, 0, .05);
    }

    @media (max-width: 576px) {
      .auth-card {
        padding: 1.5rem;
        max-width: 100%;
      }
    }

    .auth-logo {
      display: flex;
      justify-content: center;
      margin-bottom: 1.5rem;
    }

    .auth-logo img {
      height: 40px;
      width: auto;
    }

    .auth-title {
      color: var(--ink);
      font-family: var(--font-display);
      font-weight: 800;
      font-size: 1.85rem;
      letter-spacing: -.5px;
      margin-bottom: .5rem;
      text-align: center;
    }

    .auth-subtitle {
      color: var(--ink-soft);
      font-weight: 500;
      font-size: 1rem;
      text-align: center;
      margin-bottom: 2rem;
    }

    /* ===== FORM ELEMENTS ===== */
    .form-group {
      margin-bottom: 1.25rem;
    }

    .form-label {
      display: block;
      color: var(--ink);
      font-weight: 600;
      font-size: 0.95rem;
      margin-bottom: 0.5rem;
    }

    .form-control {
      height: 48px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--border-strong);
      padding: 0.75rem 1rem;
      font-size: 1rem;
      color: var(--ink);
      background: #ffffff;
      transition: all .18s ease;
    }

    .form-control:focus {
      border-color: var(--brand-blue-start);
      box-shadow: 0 0 0 0.2rem rgba(91, 124, 250, .15);
      background: #ffffff;
      color: var(--ink);
    }

    .form-control::placeholder {
      color: #9ca3af;
    }

    .form-checkbox {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      margin-bottom: 1.5rem;
    }

    .form-check-input {
      width: 18px;
      height: 18px;
      border-radius: 6px;
      border: 1px solid rgba(0, 0, 0, .15);
      cursor: pointer;
      transition: all .18s ease;
    }

    .form-check-input:checked {
      background-color: #5b7cfa;
      border-color: #5b7cfa;
      box-shadow: 0 0 0 0.2rem rgba(91, 124, 250, .15);
    }

    .form-check-label {
      color: #485a71;
      font-weight: 500;
      cursor: pointer;
      margin: 0;
    }

    /* ===== BUTTONS ===== */
    .btn-auth {
      width: 100%;
      height: 48px;
      border-radius: var(--radius-sm);
      border: 0;
      background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end));
      color: #fff;
      font-weight: 600;
      font-size: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
      box-shadow: 0 12px 24px rgba(42, 160, 255, .20);
      transition: all .18s ease;
      text-decoration: none;
    }

    .btn-auth:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(42, 160, 255, .24);
      color: #fff;
    }

    .btn-auth:active {
      transform: translateY(0);
    }

    /* ===== DIVIDER ===== */
    .auth-divider {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin: 1.5rem 0;
    }

    .auth-divider::before,
    .auth-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(0, 0, 0, .10);
    }

    .auth-divider-text {
      color: #9ca3af;
      font-weight: 500;
      font-size: 0.9rem;
    }

    /* ===== FOOTER LINK ===== */
    .auth-footer {
      text-align: center;
      margin-top: 1.5rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(0, 0, 0, .06);
    }

    .auth-footer-text {
      color: #485a71;
      font-weight: 500;
    }

    .auth-footer-link {
      color: #5b7cfa;
      text-decoration: none;
      font-weight: 600;
      transition: color .18s ease;
    }

    .auth-footer-link:hover {
      color: #2aa0ff;
    }

    /* ===== RIGHT: VISUAL ===== */
    .auth-visual {
      position: relative;
      min-height: 500px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .visual-card {
      position: relative;
      width: 100%;
      max-width: 380px;
      background: rgba(255, 255, 255, .95);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(15, 23, 42, .10);
      border-radius: 20px;
      box-shadow: 0 26px 70px rgba(2, 6, 23, .12);
      padding: 2rem;
      z-index: 2;
    }

    .visual-ring {
      position: absolute;
      right: -28px;
      top: -28px;
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: conic-gradient(from 0deg, #6a11cb, #2575fc, #38ef7d, #ffd200, #6a11cb);
      filter: blur(6px);
      opacity: .35;
      animation: spin 10s linear infinite;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg)
      }
    }

    .visual-content {
      position: relative;
      z-index: 3;
    }

    .visual-icon {
      width: 58px;
      height: 58px;
      border-radius: 16px;
      background: linear-gradient(135deg, #5b7cfa, #2aa0ff);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 28px;
      margin-bottom: 1rem;
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35);
    }

    .visual-title {
      color: #172234;
      font-weight: 900;
      font-size: 1.4rem;
      margin-bottom: 0.5rem;
    }

    .visual-text {
      color: #485a71;
      font-weight: 500;
      font-size: 0.95rem;
      line-height: 1.6;
    }

    .visual-features {
      margin-top: 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 0.8rem;
    }

    .visual-feature {
      display: flex;
      align-items: flex-start;
      gap: 0.8rem;
    }

    .visual-feature-icon {
      width: 24px;
      height: 24px;
      border-radius: 8px;
      background: rgba(91, 124, 250, .15);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #5b7cfa;
      font-size: 14px;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .visual-feature-text {
      color: #485a71;
      font-weight: 500;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <div class="auth-container">
    <!-- LEFT: FORM SECTION -->
    <div class="auth-form-wrapper">
      <div class="auth-card">
        <div class="auth-logo">
          <img src="<?= base_url('assets/images/mainlogo.png') ?>" alt="Tax Cares" loading="lazy">
        </div>

        <h1 class="auth-title"><?= isset($title) ? $title : 'Welcome' ?></h1>
        <p class="auth-subtitle"><?= isset($subtitle) ? $subtitle : '' ?></p>

        <!-- CONTENT FROM CONTROLLER VIEW -->
        <?php echo view($view, get_defined_vars()); ?>
      </div>
    </div>

    <!-- RIGHT: VISUAL SECTION -->
    <div class="auth-visual">
      <div class="visual-card">
        <div class="visual-ring"></div>
        <div class="visual-content">
          <div class="visual-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h3 class="visual-title">Secure & Easy</h3>
          <p class="visual-text">Your trusted partner for hassle-free tax filing and business compliance.</p>

          <div class="visual-features">
            <div class="visual-feature">
              <div class="visual-feature-icon">
                <i class="bi bi-check-lg"></i>
              </div>
              <span class="visual-feature-text">100% Secure & Encrypted</span>
            </div>
            <div class="visual-feature">
              <div class="visual-feature-icon">
                <i class="bi bi-check-lg"></i>
              </div>
              <span class="visual-feature-text">Expert Tax Professionals</span>
            </div>
            <div class="visual-feature">
              <div class="visual-feature-icon">
                <i class="bi bi-check-lg"></i>
              </div>
              <span class="visual-feature-text">24/7 Support Available</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
