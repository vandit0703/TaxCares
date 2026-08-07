<!-- Loading AOS (Animate On Scroll) Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

<!-- Custom Premium UI/UX Styling -->
<style>
  :root {
    --brand-primary: #0D80CE;
    --brand-secondary: #2563EB;
    --brand-accent: #00C2FF;
    --brand-success: #10B981;
    --glass-bg: rgba(255, 255, 255, 0.45);
    --glass-border: rgba(255, 255, 255, 0.4);
    --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.08);
  }

  /* Smooth scroll */
  html {
    scroll-behavior: smooth;
  }

  body {
    overflow-x: hidden;
    color: #1e293b;
    background-color: #f8fafc;
  }

  /* Animated Blobs Background */
  .blob-bg-container {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    overflow: hidden;
    z-index: 0;
    pointer-events: none;
  }
  .bg-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.15;
    animation: moveBlob 20s infinite alternate;
  }
  .blob-1 {
    width: 400px;
    height: 400px;
    background: var(--brand-accent);
    top: 10%;
    right: 5%;
    animation-delay: 0s;
  }
  .blob-2 {
    width: 500px;
    height: 500px;
    background: var(--brand-secondary);
    bottom: 20%;
    left: -10%;
    animation-delay: 5s;
  }

  @keyframes moveBlob {
    0% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(50px, -60px) scale(1.1); }
    100% { transform: translate(-30px, 40px) scale(0.9); }
  }

  /* Glassmorphism utility card */
  .glass-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.8);
    box-shadow: 0 10px 40px 0 rgba(13, 128, 206, 0.04);
    border-radius: 24px;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  }
  
  /* Feature Card Premium Look */
  .feature-item-card {
    border-top: 4px solid var(--brand-primary);
  }

  /* Premium Buttons */
  .btn-gradient-primary {
    background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-secondary) 100%);
    color: white !important;
    border: none;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
  }
  .btn-gradient-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.45);
    filter: brightness(1.05);
  }

  /* Floating Elements in Hero */
  .hero-illustration-container {
    position: relative;
    height: 400px;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .floating-center-card {
    background: white;
    width: 260px;
    border-radius: 24px;
    padding: 24px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.8);
    z-index: 5;
    animation: floatHero 6s ease-in-out infinite;
  }
  .floating-doc {
    position: absolute;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.9);
    border-radius: 12px;
    padding: 10px 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    font-size: 0.85rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
  }
  .doc-gst { top: 10%; right: 10%; animation: floatDoc1 5s ease-in-out infinite alternate; }
  .doc-pan { bottom: 10%; left: 5%; animation: floatDoc2 6s ease-in-out infinite alternate; }
  .doc-aadhaar { top: 45%; left: 0%; animation: floatDoc3 4.5s ease-in-out infinite alternate; }
  .doc-approval { bottom: 25%; right: 5%; animation: floatDoc4 5.5s ease-in-out infinite alternate; }

  @keyframes floatHero {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-12px); }
    100% { transform: translateY(0px); }
  }
  @keyframes floatDoc1 { 0% { transform: translateY(0px) rotate(1deg); } 100% { transform: translateY(-8px) rotate(-1deg); } }
  @keyframes floatDoc2 { 0% { transform: translateY(0px) rotate(-2deg); } 100% { transform: translateY(-12px) rotate(2deg); } }
  @keyframes floatDoc3 { 0% { transform: translateY(0px); } 100% { transform: translateY(-6px); } }
  @keyframes floatDoc4 { 0% { transform: translateY(0px) rotate(-1deg); } 100% { transform: translateY(-10px) rotate(1deg); } }

  /* Premium Comparison Table Styling */
  .comp-table-card {
    background: white;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.03);
    overflow: hidden;
  }
  .comp-table-premium th {
    background: #f8fafc;
    font-weight: 800;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.8px;
    border-bottom: 2px solid #e2e8f0;
    padding: 20px;
  }
  .comp-table-premium td {
    padding: 16px 24px;
    border-bottom: 1px solid #f1f5f9;
  }
  .comp-table-premium tr:hover td {
    background-color: #f8fafc;
  }
  
  /* Highlight Column overlay */
  .col-highlight {
    background-color: rgba(37, 99, 235, 0.03) !important;
    border-left: 2px solid rgba(37, 99, 235, 0.1) !important;
    border-right: 2px solid rgba(37, 99, 235, 0.1) !important;
  }
  .col-highlight-header {
    background: linear-gradient(180deg, rgba(37, 99, 235, 0.08) 0%, rgba(37, 99, 235, 0.04) 100%) !important;
    color: var(--brand-secondary) !important;
    border-left: 2px solid rgba(37, 99, 235, 0.1) !important;
    border-right: 2px solid rgba(37, 99, 235, 0.1) !important;
  }

  /* Pricing styling details */
  .price-card {
    background: white;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
  }
  .price-card.recommended {
    border: 2px solid var(--brand-secondary);
    transform: scale(1.02);
  }
  .price-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(37, 117, 252, 0.08) !important;
  }
  .pricing-checklist li {
    font-size: 0.9rem;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  /* Clean Flex-based Timeline */
  .timeline-list {
    position: relative;
    padding-left: 30px;
    border-left: 3px solid #e2e8f0;
  }
  .timeline-item {
    position: relative;
    padding-bottom: 30px;
  }
  .timeline-item:last-child {
    padding-bottom: 0;
  }
  .timeline-icon-box {
    position: absolute;
    left: -47px;
    top: 2px;
    width: 32px;
    height: 32px;
    background: white;
    border: 3px solid var(--brand-secondary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 5;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2);
  }
  
  /* Modern Upload Document Cards styling */
  .doc-upload-card {
    background: #f8fafc;
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    padding: 20px;
    transition: all 0.3s ease;
    cursor: pointer;
    text-align: center;
  }
  .doc-upload-card:hover {
    border-color: var(--brand-primary);
    background: #f0f7ff;
    transform: translateY(-2px);
  }
  .doc-upload-card input[type="file"] {
    display: none;
  }

  /* Sticky Footer Mob CTA */
  .sticky-mob-cta {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
  }
</style>

<div class="position-relative">
  <!-- Interactive Background Blobs -->
  <div class="blob-bg-container">
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
  </div>

  <!-- Hero Section -->
  <section class="gst-hero-section position-relative overflow-hidden">
    <div class="container relative" style="z-index: 2;">
      <div class="row align-items-center min-vh-100 py-5">
        <div class="col-12 col-lg-6 text-center text-lg-start" data-aos="fade-right">
          <div class="d-inline-flex align-items-center gap-2 bg-white px-3 py-2 rounded-pill shadow-sm border border-light-subtle mb-4">
            <span class="text-warning"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
            <span class="small fw-extrabold text-slate">500+ Businesses Registered</span>
          </div>
          <h1 class="fw-extrabold text-slate font-display mb-3" style="font-size: 3.5rem; line-height: 1.1; letter-spacing: -1.5px;">
            Get Your <span class="text-transparent bg-clip-text" style="background: linear-gradient(135deg, #0d80ce 0%, #2563eb 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">GST Registration</span> <br>in Just 24 Hours*
          </h1>
          <p class="text-muted fs-5 mb-4" style="line-height: 1.6;">
            Start your business legally with quick and hassle-free GST Registration through 1TaxCares. 100% online setup with complete expert assistance.
          </p>
          <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
            <a href="#gst-form-section" class="btn btn-gradient-primary btn-lg px-4 py-3 fw-bold">
              GET GST NOW <i class="bi bi-arrow-right-short ms-1"></i>
            </a>
            <a href="#plans-section" class="btn btn-outline-secondary btn-lg px-4 py-3 fw-bold bg-white" style="border-radius: 12px;">
              Compare Plans
            </a>
          </div>
        </div>

        <div class="col-12 col-lg-6 mt-5 mt-lg-0" data-aos="zoom-in" data-aos-delay="200">
          <div class="hero-illustration-container">
            <!-- Center Card -->
            <div class="floating-center-card text-center">
              <div class="bg-primary text-white rounded-4 p-3 d-inline-flex mb-3">
                <i class="bi bi-shield-check fs-2"></i>
              </div>
              <h5 class="fw-bold mb-1">1TaxCares Verified</h5>
              <p class="text-muted small mb-0">Government Approved GST Certificate Delivery</p>
            </div>
            <!-- Floating Document Mockups -->
            <div class="floating-doc doc-gst">
              <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i> GST Registration Cert
            </div>
            <div class="floating-doc doc-pan">
              <i class="bi bi-card-heading text-primary fs-5"></i> PAN Card (Form 49A)
            </div>
            <div class="floating-doc doc-aadhaar">
              <i class="bi bi-person-bounding-box text-success fs-5"></i> Aadhaar verified
            </div>
            <div class="floating-doc doc-approval">
              <i class="bi bi-patch-check-fill text-info fs-5"></i> 24h Approval
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Complete Assistance Feature Grid Section -->
  <section class="py-5 bg-white position-relative" style="z-index: 2;">
    <div class="container py-4">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-primary fw-bold text-uppercase tracking-wider" style="font-size: 0.85rem;">Premium Services</span>
        <h2 class="fw-extrabold text-slate font-display mt-2">Complete Assistance at Every Step</h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">Get a comprehensive set of legal setup assets to set your enterprise on a sound path.</p>
      </div>

      <div class="row g-4">
        <?php
        $features = [
          ['title' => 'Expert Assistance', 'desc' => 'Handled by expert CAs to ensure compliance.', 'icon' => 'bi-people-fill', 'color' => '#0D80CE', 'border' => '#0D80CE'],
          ['title' => 'Error Free Documentation', 'desc' => 'Strict verification checks before application submission.', 'icon' => 'bi-file-earmark-check-fill', 'color' => '#10B981', 'border' => '#10B981'],
          ['title' => 'Fast Processing', 'desc' => 'Aadhaar-linked fast-track processing within 24-48 hours.', 'icon' => 'bi-lightning-charge-fill', 'color' => '#F59E0B', 'border' => '#F59E0B'],
          ['title' => 'Transparent Pricing', 'desc' => 'Zero hidden charges. Complete quote upfront.', 'icon' => 'bi-tags-fill', 'color' => '#EF4444', 'border' => '#EF4444'],
          ['title' => 'PAN India Service', 'desc' => 'Assisting clients in all Indian states and UTs.', 'icon' => 'bi-globe2', 'color' => '#06B6D4', 'border' => '#06B6D4'],
          ['title' => 'Dedicated GST Expert', 'desc' => 'Get a dedicated professional for continuous guidance.', 'icon' => 'bi-headset', 'color' => '#8B5CF6', 'border' => '#8B5CF6']
        ];
        foreach ($features as $index => $item):
        ?>
          <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
            <div class="glass-card p-4 h-100 feature-item-card" style="border-top-color: <?= $item['border'] ?> !important;">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="icon-wrapper rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; min-width: 48px; font-size: 1.4rem; background: <?= $item['color'] ?>15; color: <?= $item['color'] ?>; margin-bottom: 0;">
                  <i class="<?= $item['icon'] ?>"></i>
                </div>
                <h5 class="fw-bold text-slate mb-0"><?= $item['title'] ?></h5>
              </div>
              <p class="text-muted small mb-0" style="line-height: 1.5;"><?= $item['desc'] ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Premium Comparison Table Section -->
  <section class="py-5 bg-light position-relative" style="z-index: 2;">
    <div class="container py-4">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-primary fw-bold text-uppercase tracking-wider" style="font-size: 0.85rem;">Schemes Comparison</span>
        <h2 class="fw-extrabold text-slate font-display mt-2">Fast Track GST vs Normal GST</h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">Compare our fast-track route with the regular physical verification registration route.</p>
      </div>

      <div class="comp-table-card overflow-hidden" data-aos="fade-up">
        <div class="table-responsive">
          <table class="table mb-0 comp-table-premium">
            <thead>
              <tr class="align-middle">
                <th class="p-4 border-bottom text-muted" style="width: 30%;">Particulars</th>
                <th class="p-4 text-center col-highlight-header" style="width: 35%;">
                  <span class="d-block fw-extrabold">Fast Track GST (REG-14A)</span>
                  <span class="badge bg-primary text-white mt-1" style="font-size: 0.7rem; font-weight: bold;">RECOMMENDED</span>
                </th>
                <th class="p-4 text-slate text-center border-bottom" style="width: 35%;">Normal GST (REG-01)</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $compData = [
                ['Particulars' => 'Purpose', 'Fast' => 'Quick GST registration through Aadhaar-based verification and simplified process', 'Normal' => 'Regular GST registration process'],
                ['Particulars' => 'Output Tax Liability Limits', 'Fast' => '₹2.5 lakh monthly B2B output tax liability limit', 'Normal' => 'No such Limits'],
                ['Particulars' => 'Application Form', 'Fast' => 'GST REG-14A', 'Normal' => 'GST REG-01'],
                ['Particulars' => 'Processing Time', 'Fast' => 'Usually much faster (often within 1–3 working days if no verification is triggered)', 'Normal' => 'Generally 7–30 days depending on verification and officer queries'],
                ['Particulars' => 'Physical Verification', 'Fast' => 'Normally not required unless risk parameters are triggered', 'Normal' => 'May be required in selected cases'],
                ['Particulars' => 'Aadhaar Authentication', 'Fast' => 'Mandatory for fast-track route', 'Normal' => 'Optional in some cases, but affects the verification process'],
                ['Particulars' => 'Officer Scrutiny', 'Fast' => 'Minimal if the application passes system validation', 'Normal' => 'More detailed scrutiny is possible'],
                ['Particulars' => 'Documents Required', 'Fast' => 'Simplified document set', 'Normal' => 'Standard document requirements'],
                ['Particulars' => 'GSTIN Issued', 'Fast' => 'Regular GSTIN', 'Normal' => 'Regular GSTIN'],
                ['Particulars' => 'Return Filing', 'Fast' => 'Same as normal registration', 'Normal' => 'Same'],
                ['Particulars' => 'Input Tax Credit (ITC)', 'Fast' => 'Same eligibility as normal registration', 'Normal' => 'Same'],
                ['Particulars' => 'E-Way Bill', 'Fast' => 'Same rules', 'Normal' => 'Same'],
                ['Particulars' => 'E-Invoicing', 'Fast' => 'Same rules', 'Normal' => 'Same'],
                ['Particulars' => 'Tax Rates', 'Fast' => 'Same', 'Normal' => 'Same'],
                ['Particulars' => 'Compliance After Registration', 'Fast' => 'Identical', 'Normal' => 'Identical'],
                ['Particulars' => 'Cancellation, Amendment, Revocation', 'Fast' => 'Same provisions', 'Normal' => 'Same provisions'],
              ];
              foreach ($compData as $row):
                $isFastTrackFaster = ($row['Particulars'] === 'Processing Time');
              ?>
                <tr class="align-middle">
                  <td class="fw-bold text-slate p-3" style="font-size: 0.92rem;"><?= $row['Particulars'] ?></td>
                  <td class="p-3 col-highlight text-center fw-semibold text-primary" style="font-size: 0.92rem; <?= $isFastTrackFaster ? 'font-size: 0.95rem; font-weight: 800;' : '' ?>">
                    <?= $row['Fast'] ?>
                  </td>
                  <td class="p-3 text-muted text-center" style="font-size: 0.9rem;"><?= $row['Normal'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- Pricing Plans Section -->
  <section class="py-5 bg-white position-relative" id="plans-section" style="z-index: 2;">
    <div class="container py-4">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-primary fw-bold text-uppercase tracking-wider" style="font-size: 0.85rem;">Pricing plans</span>
        <h2 class="fw-extrabold text-slate font-display mt-2">Simple, Affordable Pricing</h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">Choose a pricing package that best satisfies your timeline and business structure.</p>
      </div>

      <div class="row g-4 justify-content-center align-items-stretch">
        <!-- Card 1 -->
        <div class="col-12 col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="price-card bg-light p-4 p-lg-5 text-center h-100 shadow-sm d-flex flex-column">
            <h4 class="fw-bold text-slate mb-1">14A GST Registration</h4>
            <span class="badge bg-secondary-subtle text-secondary mx-auto mb-3">Fast Track Processing</span>
            <div class="my-4">
              <span class="display-6 fw-extrabold text-primary">₹1499</span>
              <span class="text-muted small"> + Taxes</span>
            </div>
            <ul class="list-unstyled text-start my-4 flex-grow-1 pricing-checklist">
              <li><i class="bi bi-check-circle-fill text-success"></i> Fast Track GST (REG-14A)</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Aadhaar Based Verification</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Faster Processing</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Error-free Documentation</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> GST Certificate</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> GSTIN subject to Govt approval</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Transparent Pricing</li>
            </ul>
            <a href="#gst-form-section" class="btn btn-outline-primary btn-lg w-100 py-3 fw-bold" style="border-radius: 12px; font-size: 0.95rem;">GET STARTED</a>
          </div>
        </div>

        <!-- Card 2 (Recommended) -->
        <div class="col-12 col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="price-card recommended bg-white p-4 p-lg-5 text-center h-100 shadow-lg d-flex flex-column position-relative">
            <span class="badge bg-primary text-white position-absolute top-0 start-50 translate-middle px-3 py-2 fw-bold text-uppercase" style="border-radius: 8px; font-size: 0.75rem; letter-spacing: 1px;">POPULAR</span>
            <h4 class="fw-bold text-slate mb-1 mt-2">Normal GST Registration</h4>
            <span class="badge bg-primary-subtle text-primary mx-auto mb-3">Standard Filing</span>
            <div class="my-4">
              <span class="display-6 fw-extrabold text-primary">₹2499</span>
              <span class="text-muted small"> + Taxes</span>
            </div>
            <ul class="list-unstyled text-start my-4 flex-grow-1 pricing-checklist">
              <li><i class="bi bi-check-circle-fill text-success"></i> Normal GST Registration</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Timeline around 15 days</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Error-free Documentation</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> GST Registration Certificate</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> GSTIN subject to Govt approval</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Transparent Pricing</li>
            </ul>
            <a href="#gst-form-section" class="btn btn-primary btn-lg w-100 py-3 fw-bold btn-gradient-primary" style="border-radius: 12px; font-size: 0.95rem;">GET STARTED</a>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-12 col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="price-card bg-light p-4 p-lg-5 text-center h-100 shadow-sm d-flex flex-column">
            <h4 class="fw-bold text-slate mb-1">GST with Virtual Address</h4>
            <span class="badge bg-secondary-subtle text-secondary mx-auto mb-3">Flexible Workspace</span>
            <div class="my-4">
              <span class="display-6 fw-extrabold text-primary">₹1499</span>
              <span class="text-muted small"> + Virtual Rent</span>
            </div>
            <ul class="list-unstyled text-start my-4 flex-grow-1 pricing-checklist">
              <li><i class="bi bi-check-circle-fill text-success"></i> Virtual Office in 25+ States</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Rent Agreement & NOC</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Utility Bill proof</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Address Support</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> GST Registration included</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Error-free Documentation</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> GST Certificate delivery</li>
              <li><i class="bi bi-check-circle-fill text-success"></i> Transparent Pricing</li>
            </ul>
            <a href="#gst-form-section" class="btn btn-outline-primary btn-lg w-100 py-3 fw-bold" style="border-radius: 12px; font-size: 0.95rem;">GET STARTED</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Process Timeline Section -->
  <section class="py-5 bg-light position-relative" style="z-index: 2;">
    <div class="container py-4" style="max-width: 700px;">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-primary fw-bold text-uppercase tracking-wider" style="font-size: 0.85rem;">Workflow</span>
        <h2 class="fw-extrabold text-slate font-display mt-2">Our Process Timeline</h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">5 simple steps to get your GST certificate delivered completely online.</p>
      </div>

      <div class="timeline-list">
        <!-- Step 1 -->
        <div class="timeline-item" data-aos="fade-up">
          <div class="timeline-icon-box">
            <i class="bi bi-journal-text text-primary" style="font-size: 0.9rem;"></i>
          </div>
          <div class="ps-3">
            <h5 class="fw-bold text-slate mb-1">Step 1: Submit Details</h5>
            <p class="text-muted small mb-0">Fill our online inquiry form with basic business details.</p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="timeline-item" data-aos="fade-up">
          <div class="timeline-icon-box">
            <i class="bi bi-shield-check text-primary" style="font-size: 0.9rem;"></i>
          </div>
          <div class="ps-3">
            <h5 class="fw-bold text-slate mb-1">Step 2: Document Review</h5>
            <p class="text-muted small mb-0">Our GST experts inspect all your files for zero-rejection submit readiness.</p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="timeline-item" data-aos="fade-up">
          <div class="timeline-icon-box">
            <i class="bi bi-cloud-arrow-up text-primary" style="font-size: 0.9rem;"></i>
          </div>
          <div class="ps-3">
            <h5 class="fw-bold text-slate mb-1">Step 3: GST Application</h5>
            <p class="text-muted small mb-0">We generate the REG-14A or REG-01 application forms on the government portal.</p>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="timeline-item" data-aos="fade-up">
          <div class="timeline-icon-box">
            <i class="bi bi-hourglass-split text-primary" style="font-size: 0.9rem;"></i>
          </div>
          <div class="ps-3">
            <h5 class="fw-bold text-slate mb-1">Step 4: GST Approval</h5>
            <p class="text-muted small mb-0">We handle queries with portal officers to ensure fast approval.</p>
          </div>
        </div>

        <!-- Step 5 -->
        <div class="timeline-item" data-aos="fade-up">
          <div class="timeline-icon-box">
            <i class="bi bi-check2-circle text-primary" style="font-size: 0.9rem;"></i>
          </div>
          <div class="ps-3">
            <h5 class="fw-bold text-slate mb-1">Step 5: Certificate Delivered</h5>
            <p class="text-muted small mb-0">Your formal GSTIN registration certificate is generated and sent via email.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Statistics Banner -->
  <section class="py-5 bg-white position-relative border-bottom border-light-subtle" style="z-index: 2;">
    <div class="container py-3">
      <div class="row g-4 text-center">
        <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
          <h2 class="display-5 fw-extrabold text-primary mb-1">500+</h2>
          <p class="text-muted small mb-0">GST Registrations</p>
        </div>
        <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
          <h2 class="display-5 fw-extrabold text-primary mb-1">99%</h2>
          <p class="text-muted small mb-0">Approval Success</p>
        </div>
        <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
          <h2 class="display-5 fw-extrabold text-primary mb-1">24 Hours*</h2>
          <p class="text-muted small mb-0">Fast Processing</p>
        </div>
        <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="400">
          <h2 class="display-5 fw-extrabold text-primary mb-1">Expert</h2>
          <p class="text-muted small mb-0">CA & Practitioner Support</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Slider Section -->
  <section class="py-5 bg-light position-relative" style="z-index: 2;">
    <div class="container py-4">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-primary fw-bold text-uppercase tracking-wider" style="font-size: 0.85rem;">Reviews</span>
        <h2 class="fw-extrabold text-slate font-display mt-2">What Our Customers Say</h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">Read ratings from business owners who setup their GST status through our portal.</p>
      </div>

      <div class="row g-4 justify-content-center">
        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up">
          <div class="glass-card p-4 bg-white shadow-sm h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="text-warning mb-3"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p class="text-slate small mb-3">"Got my GSTIN registration certificate in less than 24 hours*. The fast track REG-14A route was fully guided by the CA team. Outstanding experience!"</p>
            </div>
            <div class="d-flex align-items-center gap-3 border-top pt-3">
              <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">AR</div>
              <div>
                <h6 class="fw-bold mb-0">Amit Roy</h6>
                <span class="text-muted small">Roy Enterprises</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="glass-card p-4 bg-white shadow-sm h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="text-warning mb-3"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p class="text-slate small mb-3">"We required virtual office support in 4 different states for multiple GST registrations. 1TaxCares delivered utility proof, rent agreements, and NOCs very quickly. Highly recommended."</p>
            </div>
            <div class="d-flex align-items-center gap-3 border-top pt-3">
              <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">MS</div>
              <div>
                <h6 class="fw-bold mb-0">Meera Sharma</h6>
                <span class="text-muted small">TechLogix Solution</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Accordion FAQ Section -->
  <section class="py-5 bg-white position-relative" style="z-index: 2;">
    <div class="container py-4" style="max-width: 800px;">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-primary fw-bold text-uppercase tracking-wider" style="font-size: 0.85rem;">FAQs</span>
        <h2 class="fw-extrabold text-slate font-display mt-2">Frequently Asked Questions</h2>
        <p class="text-muted">Quick answers to common queries regarding GST Registration in India.</p>
      </div>

      <div class="accordion accordion-flush" id="faqAccordion" data-aos="fade-up">
        <div class="accordion-item border-bottom py-2">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed fw-bold text-slate bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
              What documents are required for GST Registration?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted small">
              For proprietorships: PAN card, Aadhaar card, photo of the owner, and proof of business address (like electricity bill/rent agreement). Partnerships/LLPs require partnership deeds, authorization letters, and partner identities.
            </div>
          </div>
        </div>

        <div class="accordion-item border-bottom py-2">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed fw-bold text-slate bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
              Is physical presence required for verification?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted small">
              No. Our team handles the entire application submission online. Physical verification of place of business is rare and only triggered in case of discrepancies or if Aadhaar authentication is skipped.
            </div>
          </div>
        </div>

        <div class="accordion-item border-bottom py-2">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed fw-bold text-slate bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
              How does the Fast Track 24-Hour option work?
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted small">
              By using Aadhaar OTP authentication, we submit the application instantly. The system automates verification checks, bypassing normal manual queues and issuing GSTIN within 24-48 working hours.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Inquiry Split Form Section -->
  <section class="py-5 bg-light position-relative" id="gst-form-section" style="z-index: 2;">
    <div class="container py-4">
      <div class="row justify-content-center">
        <div class="col-12 col-xl-11" data-aos="fade-up">
          <div class="glass-card overflow-hidden">
            <div class="row g-0">
              <!-- Left side Graphic / Benefits -->
              <div class="col-12 col-lg-5 p-4 p-md-5 text-white d-flex flex-column justify-content-between position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-secondary) 100%);">
                <div class="position-absolute w-100 h-100 top-0 start-0" style="background: radial-gradient(circle at 10% 20%, rgba(255, 255, 255, 0.08) 0%, transparent 80%); pointer-events: none;"></div>
                
                <div class="relative" style="z-index: 2;">
                  <h3 class="fw-extrabold mb-3">GET GST NOW</h3>
                  <p class="opacity-75 small mb-4">Complete our encrypted, secure registration application form and let our experts handle the rest.</p>
                  
                  <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;"><i class="bi bi-shield-check"></i></span>
                    <span class="small fw-semibold">100% Encrypted Data Connection</span>
                  </div>
                  <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;"><i class="bi bi-file-earmark-lock"></i></span>
                    <span class="small fw-semibold">Secure Attachment Vault</span>
                  </div>
                  <div class="d-flex align-items-center gap-3">
                    <span class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;"><i class="bi bi-clock-history"></i></span>
                    <span class="small fw-semibold">SLA Backed 24h Review Callback</span>
                  </div>
                </div>

                <div class="mt-5 relative text-center pt-4" style="z-index: 2; border-top: 1px solid rgba(255,255,255,0.15);">
                  <span class="d-block small opacity-75">Need assistance right now?</span>
                  <a href="https://wa.me/919104131818" class="text-white fw-bold d-inline-flex align-items-center gap-2 mt-2 text-decoration-none">
                    <i class="bi bi-whatsapp text-success fs-5"></i> Chat with a GST Specialist
                  </a>
                </div>
              </div>

              <!-- Right side Form fields -->
              <div class="col-12 col-lg-7 p-4 p-md-5 bg-white">
                <?php if (session()->getFlashdata('errors')): ?>
                  <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0">
                      <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                  <div class="alert alert-danger rounded-3 mb-4">
                    <?= esc(session()->getFlashdata('error')) ?>
                  </div>
                <?php endif; ?>

                <form id="gstInquiryForm" action="<?= site_url('tax/gst-registrationv/submit') ?>" method="POST" enctype="multipart/form-data">
                  <?= csrf_field() ?>

                  <div class="row g-3">
                    <div class="col-12 col-md-6 animated-input-group">
                      <label>Firm Name *</label>
                      <input type="text" name="firm_name" value="<?= old('firm_name') ?>" class="form-control" placeholder="Enter Business / Trade Name" required>
                    </div>

                    <div class="col-12 col-md-6 animated-input-group">
                      <label>PAN Number *</label>
                      <input type="text" name="pan_number" value="<?= old('pan_number') ?>" class="form-control" placeholder="10 Digit PAN (e.g. ABCDE1234F)" maxlength="10" required>
                    </div>

                    <div class="col-12 animated-input-group">
                      <label>Firm Address *</label>
                      <textarea name="address" class="form-control" rows="2" placeholder="Full Principal Place of Business Address" required><?= old('address') ?></textarea>
                    </div>

                    <div class="col-12 col-md-6 animated-input-group">
                      <label>State *</label>
                      <select name="state" class="form-select" required>
                        <option value="">Select State/UT</option>
                        <?php
                        $states = [
                          'Andaman and Nicobar Islands', 'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar',
                          'Chandigarh', 'Chhattisgarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Goa',
                          'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jammu and Kashmir', 'Jharkhand', 'Karnataka',
                          'Kerala', 'Ladakh', 'Lakshadweep', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya',
                          'Mizoram', 'Nagaland', 'Odisha', 'Puducherry', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu',
                          'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal'
                        ];
                        foreach ($states as $s) {
                          $sel = (old('state') === $s) ? 'selected' : '';
                          echo '<option value="' . esc($s) . '" ' . $sel . '>' . esc($s) . '</option>';
                        }
                        ?>
                      </select>
                    </div>

                    <div class="col-12 col-md-6 animated-input-group">
                      <label>Nature of Business *</label>
                      <input type="text" name="nature_of_business" value="<?= old('nature_of_business') ?>" class="form-control" placeholder="e.g. Retail, Consulting, Trading, IT" required>
                    </div>

                    <div class="col-12 col-md-6 animated-input-group">
                      <label>Mobile Number *</label>
                      <input type="tel" name="mobile" value="<?= old('mobile') ?>" class="form-control" placeholder="Enter Mobile Number" required>
                    </div>

                    <div class="col-12 col-md-6 animated-input-group">
                      <label>Email Address *</label>
                      <input type="email" name="email" value="<?= old('email') ?>" class="form-control" placeholder="Enter Email Address" required>
                    </div>

                    <!-- Upload Cards Grid -->
                    <div class="col-12">
                      <div class="border-top pt-3 mt-2">
                        <span class="d-block fw-bold text-slate mb-1">Upload Documents (Optional)</span>
                        <p class="text-muted small mb-4">Provide documents directly to accelerate CA processing. Supported formats: PDF, JPG, PNG.</p>
                      </div>
                      
                      <div class="row g-3">
                        <div class="col-12 col-md-6">
                          <div class="doc-upload-card" onclick="document.getElementById('file_pan_card').click();">
                            <i class="bi bi-file-earmark-text text-primary fs-3"></i>
                            <span class="d-block small fw-bold text-slate mt-2" id="lbl_pan_card">PAN Card</span>
                            <span class="badge bg-secondary-subtle text-secondary mt-2 py-1.5 px-2.5">Upload</span>
                            <input type="file" name="pan_card" id="file_pan_card" onchange="updateUploadLabel(this, 'lbl_pan_card', 'PAN Card');">
                          </div>
                        </div>

                        <div class="col-12 col-md-6">
                          <div class="doc-upload-card" onclick="document.getElementById('file_aadhaar_card').click();">
                            <i class="bi bi-card-text text-primary fs-3"></i>
                            <span class="d-block small fw-bold text-slate mt-2" id="lbl_aadhaar_card">Aadhaar Card</span>
                            <span class="badge bg-secondary-subtle text-secondary mt-2 py-1.5 px-2.5">Upload</span>
                            <input type="file" name="aadhaar_card" id="file_aadhaar_card" onchange="updateUploadLabel(this, 'lbl_aadhaar_card', 'Aadhaar Card');">
                          </div>
                        </div>

                        <div class="col-12 col-md-6">
                          <div class="doc-upload-card" onclick="document.getElementById('file_passport_photo').click();">
                            <i class="bi bi-person-square text-primary fs-3"></i>
                            <span class="d-block small fw-bold text-slate mt-2" id="lbl_passport_photo">Passport Photo</span>
                            <span class="badge bg-secondary-subtle text-secondary mt-2 py-1.5 px-2.5">Upload</span>
                            <input type="file" name="passport_photo" id="file_passport_photo" onchange="updateUploadLabel(this, 'lbl_passport_photo', 'Passport Photo');">
                          </div>
                        </div>

                        <div class="col-12 col-md-6">
                          <div class="doc-upload-card" onclick="document.getElementById('file_rent_agreement').click();">
                            <i class="bi bi-file-earmark-check text-primary fs-3"></i>
                            <span class="d-block small fw-bold text-slate mt-2" id="lbl_rent_agreement">Rent Agreement</span>
                            <span class="badge bg-secondary-subtle text-secondary mt-2 py-1.5 px-2.5">Upload</span>
                            <input type="file" name="rent_agreement" id="file_rent_agreement" onchange="updateUploadLabel(this, 'lbl_rent_agreement', 'Rent Agreement');">
                          </div>
                        </div>

                        <div class="col-12">
                          <div class="doc-upload-card" onclick="document.getElementById('file_business_proof').click();">
                            <i class="bi bi-house-door text-primary fs-3"></i>
                            <span class="d-block small fw-bold text-slate mt-2" id="lbl_business_proof">Utility Bill / Property Tax</span>
                            <span class="badge bg-secondary-subtle text-secondary mt-2 py-1.5 px-2.5">Upload Utility Bill / Property Tax</span>
                            <input type="file" name="business_proof" id="file_business_proof" onchange="updateUploadLabel(this, 'lbl_business_proof', 'Utility Bill / Property Tax');">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="mt-4 text-center text-lg-start">
                    <button type="submit" class="btn btn-gradient-primary btn-lg w-100 py-3 fw-bold">
                      Submit GST Inquiry <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Bottom Large CTA Banner -->
  <section class="py-5 bg-white position-relative" style="z-index: 2;">
    <div class="container py-4">
      <div class="glass-card p-5 text-center text-white relative overflow-hidden" style="background: linear-gradient(135deg, var(--brand-secondary) 0%, #0d9488 100%);">
        <div class="position-absolute w-100 h-100 top-0 start-0" style="background: radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 70%); pointer-events: none;"></div>
        <div class="relative" style="z-index: 3;" data-aos="zoom-in">
          <h2 class="display-6 fw-extrabold mb-3">Ready to Get GST Registration?</h2>
          <p class="opacity-90 max-width-600 mx-auto mb-4">Start your business legality path setup within 24 hours* with complete assisted CA services.</p>
          <a href="#gst-form-section" class="btn btn-light btn-lg px-5 py-3 fw-bold text-primary" style="border-radius: 12px; font-size: 1.1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            GET GST NOW
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Sticky CTA Button on Desktop & Mobile -->
  <div class="sticky-mob-cta d-none d-sm-block">
    <a href="#gst-form-section" class="btn btn-gradient-primary rounded-pill px-4 py-3 fw-bold shadow-lg d-inline-flex align-items-center gap-2">
      <i class="bi bi-rocket-takeoff-fill"></i> GET GST NOW
    </a>
  </div>
</div>

<!-- JS Initialization -->
<script>
  // Initialize AOS scroll animation library
  document.addEventListener("DOMContentLoaded", function() {
    AOS.init({
      duration: 1000,
      once: true,
      easing: 'ease-out-cubic'
    });

    // Handle AJAX Form Submission
    const form = document.getElementById("gstInquiryForm");
    if (form) {
      form.addEventListener("submit", function(e) {
        e.preventDefault();

        const submitBtn = form.querySelector("button[type='submit']");
        const originalHtml = submitBtn.innerHTML;

        // Set Loading State
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Submitting...`;

        const formData = new FormData(form);

        fetch(form.action, {
          method: "POST",
          body: formData,
          headers: {
            "X-Requested-With": "XMLHttpRequest"
          }
        })
        .then(response => response.json())
        .then(data => {
          // Restore Button
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalHtml;

          if (data.status === "success") {
            // Trigger celebratory confetti (firecrackers animation)
            confetti({
              particleCount: 150,
              spread: 80,
              origin: { y: 0.6 }
            });

            Swal.fire({
              title: 'Thank you.',
              text: data.message,
              icon: 'success',
              confirmButtonColor: '#2563eb'
            }).then(() => {
              window.location.reload();
            });
          } else {
            // Process validation or upload errors list
            let errorMsg = data.message || "An unexpected error occurred.";
            if (data.errors) {
              const errList = Object.values(data.errors);
              errorMsg = `<ul class="text-start mb-0" style="list-style-type: disc;">${errList.map(e => `<li>${e}</li>`).join('')}</ul>`;
            }
            
            Swal.fire({
              title: 'Validation Error',
              html: errorMsg,
              icon: 'error',
              confirmButtonColor: '#2563eb'
            });
          }
        })
        .catch(error => {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalHtml;
          Swal.fire({
            title: 'Connection Error',
            text: 'Could not connect to the server. Please check your internet connection.',
            icon: 'error',
            confirmButtonColor: '#2563eb'
          });
        });
      });
    }
  });

  // Dynamic Label Updates on document selection
  function updateUploadLabel(inputEl, labelId, defaultLabel) {
    const lbl = document.getElementById(labelId);
    const parentCard = inputEl.parentElement;
    const badge = parentCard.querySelector('.badge');
    
    if (inputEl.files && inputEl.files.length > 0) {
      const fileName = inputEl.files[0].name;
      lbl.innerHTML = `<span class="text-success"><i class="bi bi-check2-circle-fill"></i> ${fileName.substring(0, 15)}...</span>`;
      parentCard.style.borderColor = "#10b981";
      parentCard.style.background = "#f0fdf4";
      if(badge) {
        badge.className = "badge bg-success text-white mt-2 py-1.5 px-2.5";
        badge.innerHTML = "Selected";
      }
    } else {
      lbl.innerHTML = defaultLabel;
      parentCard.style.borderColor = "#cbd5e1";
      parentCard.style.background = "#f8fafc";
      if(badge) {
        badge.className = "badge bg-secondary-subtle text-secondary mt-2 py-1.5 px-2.5";
        badge.innerHTML = "Upload";
      }
    }
  }
</script>
