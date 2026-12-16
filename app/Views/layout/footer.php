<!-- ========== FOOTER (Mobile-first, 4 columns) ========== -->
<style>
  /* =========== FOOTER (MOBILE FIRST) =========== */
  .site-footer {
    color: #e8eef7;
    background:
      radial-gradient(1200px 500px at 110% -10%, rgba(124, 58, 237, .16), transparent 60%),
      radial-gradient(1200px 520px at -10% 110%, rgba(37, 117, 252, .16), transparent 60%),
      linear-gradient(180deg, #0b1220 0%, #0f172a 100%);
    padding: 2rem 0;
  }

  .footer-brand {
    font-family: var(--font-display);
    font-weight: 800;
    letter-spacing: .3px;
    color: #fff
  }

  .footer-logo {
    width: auto;
    max-width: 180px;
    height: 52px;
    object-fit: contain;
    display: block;
  }

  .footer-card {
    background: rgba(255, 255, 255, .04);
    border: 1px solid rgba(255, 255, 255, .08);
    border-radius: var(--radius-md);
    padding: 1rem;
    box-shadow: 0 10px 30px rgba(2, 6, 23, .24)
  }

  .footer-title {
    font-family: var(--font-display);
    font-weight: 700;
    color: #fff;
    margin-bottom: .6rem;
    font-size: 1rem
  }

  .ico-badge {
    width: 26px;
    height: 26px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 14px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .25);
    flex: 0 0 26px
  }

  .g-purple {
    background: linear-gradient(135deg, #8e2de2, #4a00e0)
  }

  .g-blue {
    background: linear-gradient(135deg, #2193b0, #6dd5ed)
  }

  .g-green {
    background: linear-gradient(135deg, #56ab2f, #a8e063)
  }

  .g-orange {
    background: linear-gradient(135deg, #f7971e, #ffd200);
    color: #1f1f1f
  }

  .g-pink {
    background: linear-gradient(135deg, #ff6a88, #ff99ac)
  }

  .g-teal {
    background: linear-gradient(135deg, #11998e, #38ef7d)
  }

  .g-red {
    background: linear-gradient(135deg, #f85032, #e73827)
  }

  .footer-link,
  .footer-link:visited {
    color: #b9c7da;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: .6rem;
    padding: .34rem 0;
    transition: color .18s ease, transform .18s ease
  }

  .footer-link:hover {
    color: #73b0ff;
    transform: translateX(2px)
  }

  .social a {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, .15);
    transition: transform .18s ease, filter .18s ease
  }

  .social a:hover {
    transform: translateY(-2px);
    filter: brightness(1.05)
  }

  .social a.tw {
    background: linear-gradient(135deg, #1DA1F2, #1877ff)
  }

  .social a.li {
    background: linear-gradient(135deg, #0A66C2, #3b82f6)
  }

  .social a.yt {
    background: linear-gradient(135deg, #FF0000, #ff4d4d)
  }

  .social a.wa {
    background: linear-gradient(135deg, #25D366, #22c55e)
  }

  .social a.ig {
    background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045)
  }

  .newsletter .form-control {
    background: rgba(255, 255, 255, .06);
    border: 1px solid rgba(255, 255, 255, .14);
    color: #e8eef7;
    height: 40px
  }

  .newsletter .form-control::placeholder {
    color: #aab8cb
  }

  .newsletter .btn-sub {
    height: 40px;
    padding: 0 .7rem;
    font-size: .86rem;
    line-height: 40px;
    background: linear-gradient(135deg, #5b7cfa, #2aa0ff);
    border: 0;
    color: #fff;
    font-weight: 800;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(42, 160, 255, .18)
  }

  .newsletter .form-row {
    display: flex;
    flex-direction: column;
    gap: .6rem
  }

  @media(min-width:576px) {
    .newsletter .form-row {
      flex-direction: row;
      align-items: center
    }
  }

  .footer-hr {
    border: 0;
    height: 1px;
    margin: 1.5rem 0;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .16), transparent)
  }

  .copyright {
    color: #aab8cb;
    font-weight: 600
  }

  .developer-credit {
    color: #aab8cb;
    font-weight: 600
  }

  .developer-credit a {
    color: inherit;
    text-decoration: none
  }

  .developer-credit a:hover {
    color: #e8eef7
  }

  .mini-links {
    color: #aab8cb;
    font-weight: 600
  }

  .mini-links a {
    color: inherit;
    text-decoration: none
  }

  .mini-links a:hover {
    color: #e8eef7
  }

  .mini-sep {
    opacity: .6;
    padding: 0 .6rem
  }

  /* Spacing tweak so four cards breathe nicely on lg+ */
  @media(min-width:992px) {
    .site-footer {
      padding-top: 3rem
    }
  }

  /* =========== CUSTOM FLOATING CHATBOT =========== */
  .chatbot-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 999999;
    font-family: inherit;
  }

  .chat-bubble {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    cursor: pointer;
    position: relative;
    transition: all 0.3s ease;
    border: 0;
    outline: none;
  }

  .chat-bubble::before {
    content: '';
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    border-radius: 50%;
    border: 2px solid #10b981;
    animation: chatPulse 2s infinite;
    opacity: 0;
  }

  @keyframes chatPulse {
    0% { transform: scale(0.95); opacity: 0.8; }
    50% { transform: scale(1.1); opacity: 0; }
    100% { transform: scale(0.95); opacity: 0; }
  }

  .chat-bubble:hover {
    transform: scale(1.05) translateY(-2px);
    box-shadow: 0 12px 30px rgba(16, 185, 129, 0.4);
  }

  .chat-bubble i {
    font-size: 28px;
    transition: transform 0.3s ease;
  }

  .chat-bubble.open i {
    transform: rotate(90deg);
  }

  .chat-bubble.open i::before {
    content: "\F659";
  }

  /* Chat window styling */
  .chat-window {
    position: absolute;
    bottom: 76px;
    right: 0;
    width: 360px;
    height: 480px;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 15px 45px rgba(15, 23, 42, 0.18);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    opacity: 0;
    transform: translateY(20px) scale(0.95);
    pointer-events: none;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    border: 1px solid rgba(15, 23, 42, 0.08);
  }

  .chat-window.open {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: auto;
  }

  .chat-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #fff;
  }

  .chat-header-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .chat-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  .chat-avatar img {
    max-width: 24px;
    height: auto;
  }

  .chat-header-text h5 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 700;
  }

  .chat-header-text span {
    font-size: 0.72rem;
    color: #10b981;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
  }

  .chat-header-text span::before {
    content: '';
    display: inline-block;
    width: 6px;
    height: 6px;
    background: #10b981;
    border-radius: 50%;
  }

  .chat-close-btn {
    background: transparent;
    border: 0;
    color: rgba(255, 255, 255, 0.7);
    font-size: 20px;
    cursor: pointer;
    transition: color 0.2s ease;
  }

  .chat-close-btn:hover {
    color: #fff;
  }

  /* Chat body / messages list */
  .chat-body {
    flex: 1;
    padding: 1.25rem;
    overflow-y: auto;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    scroll-behavior: smooth;
  }

  .chat-msg {
    display: flex;
    flex-direction: column;
    max-width: 80%;
  }

  .chat-msg.bot {
    align-self: flex-start;
  }

  .chat-msg.user {
    align-self: flex-end;
  }

  .msg-bubble {
    padding: 0.75rem 1rem;
    border-radius: 16px;
    font-size: 0.88rem;
    line-height: 1.4;
    font-weight: 500;
  }

  .chat-msg.bot .msg-bubble {
    background: #ffffff;
    color: #0f172a;
    border-bottom-left-radius: 4px;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.03);
    border: 1px solid rgba(15, 23, 42, 0.05);
  }

  .chat-msg.user .msg-bubble {
    background: #10b981;
    color: #ffffff;
    border-bottom-right-radius: 4px;
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.15);
  }

  .msg-time {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 0.25rem;
    align-self: flex-start;
  }

  .chat-msg.user .msg-time {
    align-self: flex-end;
  }

  /* Chatbot Quick Options */
  .chat-options-container {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-top: 0.5rem;
  }

  .chat-opt-btn {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 12px;
    padding: 0.65rem 1rem;
    color: #334155;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    text-align: left;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.02);
  }

  .chat-opt-btn:hover {
    background: #f1f5f9;
    border-color: rgba(16, 185, 129, 0.3);
    color: #059669;
    transform: translateX(3px);
  }

  /* Chatbot Action Card inside bot response */
  .chat-action-card {
    background: #ffffff;
    border: 1px solid rgba(16, 185, 129, 0.2);
    border-radius: 12px;
    padding: 0.75rem;
    margin-top: 0.5rem;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.03);
  }

  .chat-action-card p {
    margin: 0 0 0.5rem;
    font-size: 0.82rem;
    font-weight: 600;
    color: #64748b;
  }

  .chat-action-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    width: 100%;
    background: #10b981;
    color: #ffffff !important;
    font-size: 0.82rem;
    font-weight: 700;
    padding: 0.5rem;
    border-radius: 8px;
    text-decoration: none !important;
    text-align: center;
    transition: background 0.2s ease;
  }

  .chat-action-link:hover {
    background: #059669;
  }

  /* Chat input footer */
  .chat-footer {
    padding: 0.75rem 1rem;
    background: #ffffff;
    border-top: 1px solid rgba(15, 23, 42, 0.08);
  }

  .chat-input-form {
    display: flex;
    gap: 0.5rem;
    align-items: center;
  }

  .chat-input {
    flex: 1;
    border: 1px solid rgba(15, 23, 42, 0.12);
    border-radius: 12px;
    padding: 0.55rem 0.85rem;
    font-size: 0.88rem;
    outline: none;
    transition: border-color 0.2s ease;
    height: 38px;
  }

  .chat-input:focus {
    border-color: #10b981;
  }

  .chat-send-btn {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: #10b981;
    color: #fff;
    border: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease;
  }

  .chat-send-btn:hover {
    background: #059669;
  }

  .chat-send-btn i {
    font-size: 16px;
  }
</style>

<footer class="site-footer">
  <div class="container">
    <div class="row g-3 g-lg-4 align-items-stretch">
      <!-- 1) Brand & blurb -->
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="footer-card h-100">
          <a class="d-inline-flex align-items-center mb-2 text-decoration-none" href="<?= base_url() ?>">
            <img src="<?= base_url('assets/images/mainlogo.png') ?>" alt="1 TaxCares" class="footer-logo" loading="lazy">
          </a>
          <p class="mb-3" style="color:#c5d3e6;max-width:46ch;">
            Seamless GST &amp; Income Tax compliance with CA-reviewed workflows, secure data, and on-time filings.
          </p>
          <div class="social d-flex gap-2">
            <a class="tw" href="#" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
            <a class="li" href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
            <a class="yt" href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            <a class="wa" href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            <a class="ig" href="https://www.instagram.com/1taxcares.in/" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          </div>
        </div>
      </div>

      <!-- 2) Quick Links -->
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="footer-card h-100">
          <div class="footer-title">Quick Links</div>
          <nav class="d-grid">
            <a class="footer-link" href="<?= site_url('home') ?>">
              <span class="ico-badge g-blue"><i class="bi bi-house-door"></i></span>Home
            </a>
            <a class="footer-link" href="<?= site_url('about') ?>">
              <span class="ico-badge g-green"><i class="bi bi-info-circle"></i></span>About
            </a>
            <a class="footer-link" href="<?= site_url('contact') ?>">
              <span class="ico-badge g-orange"><i class="bi bi-chat-right-dots"></i></span>Contact
            </a>
          </nav>
        </div>
      </div>

      <!-- 3) Services -->
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="footer-card h-100">
          <div class="footer-title">Services</div>
          <nav class="d-grid">
            <a class="footer-link" href="<?= site_url('services/private-limited-company') ?>">
              <span class="ico-badge g-purple"><i class="bi bi-building-lock"></i></span>Private Ltd Company
            </a>
            <a class="footer-link" href="<?= site_url('services/limited-liability-partnership') ?>">
              <span class="ico-badge g-blue"><i class="bi bi-people-fill"></i></span>LLP
            </a>
            <a class="footer-link" href="<?= site_url('services/one-person-company') ?>">
              <span class="ico-badge g-green"><i class="bi bi-person-circle"></i></span>One Person Company
            </a>
            <a class="footer-link" href="<?= site_url('services/sole-proprietorship') ?>">
              <span class="ico-badge g-orange"><i class="bi bi-briefcase-fill"></i></span>Sole Proprietorship
            </a>
            <a class="footer-link" href="<?= site_url('services/partnership-firm') ?>">
              <span class="ico-badge g-teal"><i class="bi bi-people"></i></span>Partnership Firm
            </a>
          </nav>
        </div>
      </div>

      <!-- 4) Tax Filing -->
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="footer-card h-100">
          <div class="footer-title">Tax Filing</div>
          <nav class="d-grid">
            <span class="small text-uppercase" style="letter-spacing:.6px;color:#8fa3bd;">GST &amp; Other Indirect
              Taxes</span>
            <a class="footer-link" href="<?= site_url('tax/gst-registration') ?>">
              <span class="ico-badge g-purple"><i class="bi bi-person-badge-fill"></i></span>GST Registration
            </a>
            <a class="footer-link" href="<?= site_url('tax/gst-filing') ?>">
              <span class="ico-badge g-green"><i class="bi bi-cloud-arrow-up-fill"></i></span>GST Filing
            </a>
            <a class="footer-link" href="<?= site_url('tax/gstr-9') ?>">
              <span class="ico-badge g-orange"><i class="bi bi-calendar2-check-fill"></i></span>GSTR-9 (Annual)
            </a>
            <a class="footer-link" href="<?= site_url('tax/gstr-9c-audit') ?>">
              <span class="ico-badge g-pink"><i class="bi bi-clipboard2-data-fill"></i></span>GSTR-9C Audit
            </a>
            <a class="footer-link" href="<?= site_url('tax/gst-notices') ?>">
              <span class="ico-badge g-red"><i class="bi bi-bell-fill"></i></span>GST Notices
            </a>

            <span class="small text-uppercase mt-2" style="letter-spacing:.6px;color:#8fa3bd;">Income Tax</span>
            <a class="footer-link" href="<?= site_url('tax/it-salaried') ?>">
              <span class="ico-badge g-teal"><i class="bi bi-person-workspace"></i></span>Salaried
            </a>
            <a class="footer-link" href="<?= site_url('tax/it-business-profession') ?>">
              <span class="ico-badge g-blue"><i class="bi bi-briefcase"></i></span>Business / Profession
            </a>
            <a class="footer-link" href="<?= site_url('tax/it-notices-assessments') ?>">
              <span class="ico-badge g-red"><i class="bi bi-envelope-exclamation"></i></span>Notices &amp; Assessments
            </a>
            <a class="footer-link" href="<?= site_url('tax/it-audit') ?>">
              <span class="ico-badge g-purple"><i class="bi bi-file-earmark-bar-graph"></i></span>Tax Audit
            </a>
          </nav>
        </div>
      </div>

      <!-- Newsletter (full-width, stays below columns) -->
      <div class="col-12">
        <div class="footer-card newsletter mt-1">
          <div class="row g-2 g-md-3 align-items-center">
            <div class="col-12 col-md-6">
              <h6 class="mb-0" style="font-weight:800;color:#fff;">Get compliance tips in your inbox</h6>
              <p class="mb-0 mt-1" style="color:#c5d3e6;">Monthly newsletter. No spam. Unsubscribe anytime.</p>
            </div>
            <div class="col-12 col-md-6">
              <form class="form-row" method="post" action="<?= site_url('newsletter/subscribe') ?>">
                <input type="hidden" name="source_page" value="layout/footer">
                <input type="hidden" name="source_form" value="footer-newsletter">
                <input type="hidden" name="source_route" value="<?= current_url() ?>">
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                <button class="btn-sub" type="submit"><i class="bi bi-send"></i></button>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>

    <hr class="footer-hr">

    <!-- Copyright row -->
    <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between py-3">
      <div class="copyright">
        &copy; <?= date('Y') ?> 1TaxCAres. All rights reserved.
      </div>
      <div class="developer-credit mt-2 mt-lg-0">
        Developed by
        <a href="https://www.vandiit.me" target="_blank" rel="noopener noreferrer">Vandit Katbamna</a>
      </div>
      <div class="mini-links mt-2 mt-lg-0">
        <a href="<?= site_url('terms') ?>">Terms &amp; Conditions</a>
        <span class="mini-sep">|</span>
        <a href="<?= site_url('privacy') ?>">Privacy Policy</a>
      </div>
    </div>
  </div>
</footer>
<!-- ========== /FOOTER ========== -->
<script>
// Make wizard back buttons use history.back() so browser back and form back stay in sync
document.addEventListener('click', function(e) {
    var link = e.target.closest('a[href*="itr-wizard"]');
    if (!link) return;
    var text = link.textContent.trim().toLowerCase();
    if (text.indexOf('back') === -1) return;
    // Only override if we have history to go back to within the wizard
    if (document.referrer && document.referrer.indexOf('itr-wizard') !== -1) {
        e.preventDefault();
        history.back();
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script>
// Initialize Flatpickr calendar on all .date-dmy inputs with DD/MM/YYYY format
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.date-dmy').forEach(function(el) {
        flatpickr(el, {
            dateFormat: 'd/m/Y',
            allowInput: true,
            disableMobile: true
        });
    });

    // Also init on dynamically added rows (for repeatable sections)
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(m) {
            m.addedNodes.forEach(function(node) {
                if (node.nodeType !== 1) return;
                var fields = node.querySelectorAll ? node.querySelectorAll('.date-dmy:not(.flatpickr-input)') : [];
                fields.forEach(function(el) {
                    flatpickr(el, {
                        dateFormat: 'd/m/Y',
                        allowInput: true,
                        disableMobile: true
                    });
                });
            });
        });
    });
    observer.observe(document.body, { childList: true, subtree: true });
});
</script>
<!-- ===== FLOATING CUSTOMER CHATBOT ===== -->
<div class="chatbot-container">
  <!-- Chat window -->
  <div class="chat-window" id="chatbot-window">
    <div class="chat-header">
      <div class="chat-header-info">
        <div class="chat-avatar">
          <i class="bi bi-robot" style="font-size: 20px;"></i>
        </div>
        <div class="chat-header-text">
          <h5 style="color:white">1Taxcares Assistant</h5>
          <span>Online</span>
        </div>
      </div>
      <button class="chat-close-btn" id="chatbot-close"><i class="bi bi-x"></i></button>
    </div>
    
    <div class="chat-body" id="chatbot-body">
      <!-- Welcome message -->
      <div class="chat-msg bot">
        <div class="msg-bubble">
          Hi! Welcome to 1TaxCAres. How can we help you today?
          <div class="chat-options-container">
            <button class="chat-opt-btn" data-action="call"><i class="bi bi-telephone"></i> Call Support</button>
            <button class="chat-opt-btn" data-action="wa"><i class="bi bi-whatsapp"></i> WhatsApp Help</button>
            <button class="chat-opt-btn" data-action="email"><i class="bi bi-envelope"></i> Email Query</button>
            <button class="chat-opt-btn" data-action="itr"><i class="bi bi-file-earmark-text"></i> File ITR</button>
            <button class="chat-opt-btn" data-action="gst"><i class="bi bi-receipt-cutoff"></i> GST Return</button>
            <button class="chat-opt-btn" data-action="faq"><i class="bi bi-question-circle"></i> View FAQs</button>
          </div>
        </div>
        <span class="msg-time" id="chat-start-time"></span>
      </div>
    </div>
    
    <div class="chat-footer">
      <form class="chat-input-form" id="chatbot-input-form">
        <input type="text" class="chat-input" id="chatbot-text-input" placeholder="Type a message..." required autocomplete="off">
        <button type="submit" class="chat-send-btn"><i class="bi bi-send-fill"></i></button>
      </form>
    </div>
  </div>

  <!-- Chat bubble toggle button -->
  <button class="chat-bubble" id="chatbot-toggle" aria-label="Toggle chat">
    <i class="bi bi-chat-dots-fill"></i>
  </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotBody = document.getElementById('chatbot-body');
    const chatbotInputForm = document.getElementById('chatbot-input-form');
    const chatbotTextInput = document.getElementById('chatbot-text-input');
    const chatStartTime = document.getElementById('chat-start-time');

    if (!chatbotToggle || !chatbotWindow || !chatbotBody) return;

    // Set initial timestamp
    const now = new Date();
    if (chatStartTime) {
        chatStartTime.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Toggle Chat Window
    chatbotToggle.addEventListener('click', function() {
        chatbotWindow.classList.toggle('open');
        chatbotToggle.classList.toggle('open');
        if (chatbotWindow.classList.contains('open')) {
            scrollToBottom();
            chatbotTextInput.focus();
        }
    });

    chatbotClose.addEventListener('click', function() {
        chatbotWindow.classList.remove('open');
        chatbotToggle.classList.remove('open');
    });

    // Helper to scroll chatbot body
    function scrollToBottom() {
        chatbotBody.scrollTop = chatbotBody.scrollHeight;
    }

    // Bot messages responder
    function addMessage(text, sender = 'bot', customHtml = '') {
        const msgDiv = document.createElement('div');
        msgDiv.className = 'chat-msg ' + sender;
        
        const bubbleDiv = document.createElement('div');
        bubbleDiv.className = 'msg-bubble';
        bubbleDiv.innerHTML = text;
        
        if (customHtml) {
            bubbleDiv.innerHTML += customHtml;
        }

        const timeSpan = document.createElement('span');
        timeSpan.className = 'msg-time';
        timeSpan.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        msgDiv.appendChild(bubbleDiv);
        msgDiv.appendChild(timeSpan);
        chatbotBody.appendChild(msgDiv);
        scrollToBottom();
    }

    // Handle Quick Action clicks
    chatbotBody.addEventListener('click', function(e) {
        const btn = e.target.closest('.chat-opt-btn');
        if (!btn) return;

        const action = btn.dataset.action;
        const text = btn.textContent.trim();
        
        // Print user choice
        addMessage(text, 'user');

        // Bot responds after 600ms
        setTimeout(function() {
            switch(action) {
                case 'call':
                    addMessage(
                        "You can call our support team anytime between 10 AM to 7 PM (Mon-Sat) at:<br><strong>+91 91041 31818</strong>", 
                        'bot',
                        `<div class="chat-action-card">
                           <p>Tap to call right now:</p>
                           <a href="tel:+919104131818" class="chat-action-link"><i class="bi bi-telephone-outbound-fill"></i> Call Helpline</a>
                         </div>`
                    );
                    break;
                case 'wa':
                    addMessage(
                        "Connect with our specialist on WhatsApp for quick, direct compliance help:", 
                        'bot',
                        `<div class="chat-action-card">
                           <p>Redirect to WhatsApp:</p>
                           <a href="https://wa.me/919104131818" target="_blank" class="chat-action-link"><i class="bi bi-whatsapp"></i> Chat on WhatsApp</a>
                         </div>`
                    );
                    break;
                case 'email':
                    addMessage(
                        "You can write to us for advisory or document queries at:<br><strong>icaretaxadvisory@gmail.com</strong>",
                        'bot',
                        `<div class="chat-action-card">
                           <p>Tap to open email client:</p>
                           <a href="mailto:icaretaxadvisory@gmail.com" class="chat-action-link"><i class="bi bi-envelope-paper-fill"></i> Send Email</a>
                         </div>`
                    );
                    break;
                case 'itr':
                    addMessage(
                        "Launch our automated ITR filing wizard to calculate tax liability, compare old vs new regimes, and submit your details in minutes.",
                        'bot',
                        `<div class="chat-action-card">
                           <p>Start filing today (FY 2025-26):</p>
                           <a href="<?= site_url('itr-wizard') ?>" class="chat-action-link"><i class="bi bi-rocket-takeoff-fill"></i> File ITR Now</a>
                         </div>`
                    );
                    break;
                case 'gst':
                    addMessage(
                        "Our automated GST Return filing engine is coming soon! Meanwhile, we are manually filing GST returns for clients on a priority basis.",
                        'bot',
                        `<div class="chat-action-card">
                           <p>Ask for manual GST filing support:</p>
                           <a href="https://wa.me/919104131818?text=I%20want%20to%20file%20my%20GST%20return" target="_blank" class="chat-action-link"><i class="bi bi-whatsapp"></i> GST Manual Help</a>
                         </div>`
                    );
                    break;
                case 'faq':
                    addMessage(
                        "Here are some quick answers to common queries:<br><br>" +
                        "<strong>1. What documents are needed for ITR?</strong> Form 16, Form 26AS, AIS/TIS, and bank statements.<br><br>" +
                        "<strong>2. Can I change tax regime?</strong> Yes, you can choose between Old and New regimes inside the wizard.<br><br>" +
                        "<strong>3. When is the deadline?</strong> The standard due date for ITR filing is 31st August 2026.",
                        'bot',
                        `<div class="chat-options-container mt-2">
                           <button class="chat-opt-btn" data-action="wa"><i class="bi bi-whatsapp"></i> Ask other question on WhatsApp</button>
                         </div>`
                    );
                    break;
            }
        }, 600);
    });

    // Handle Text Input Submission
    chatbotInputForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const query = chatbotTextInput.value.trim();
        if (!query) return;

        // Print user query
        addMessage(query, 'user');
        chatbotTextInput.value = '';

        // Bot responds with fallback help
        setTimeout(function() {
            addMessage(
                "Thanks for reaching out! To assist you faster and route you to the right CA, please choose one of our quick options or chat directly with us on WhatsApp.",
                'bot',
                `<div class="chat-options-container mt-2">
                   <button class="chat-opt-btn" data-action="wa"><i class="bi bi-whatsapp"></i> Chat on WhatsApp</button>
                   <button class="chat-opt-btn" data-action="call"><i class="bi bi-telephone"></i> Call Support</button>
                 </div>`
            );
        }, 600);
    });
});
</script>
</body>
</html>