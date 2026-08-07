<?php
$filing = $filing ?? [];
$downloadComputationUrl = site_url('itr-wizard/summary/download-computation')
  . '?filing_id=' . rawurlencode((string) ($filing['id'] ?? ''))
  . '&v=' . rawurlencode((string) time());
?>
<?php echo view('layout/itr_forms_bg'); ?>

<section class="container itr-wizard-shell">
  <div class="wizard-container">
    <?php if ($msg = session()->getFlashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= esc($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($msg = session()->getFlashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="itr-summary-success-screen">
      <div class="itr-summary-celebration" aria-hidden="true">
        <span class="itr-cracker itr-cracker--a"></span>
        <span class="itr-cracker itr-cracker--b"></span>
        <span class="itr-cracker itr-cracker--c"></span>
        <span class="itr-cracker itr-cracker--d"></span>
        <span class="itr-cracker itr-cracker--e"></span>
        <span class="itr-cracker itr-cracker--f"></span>
      </div>
      <div class="itr-summary-success-card">
        <div class="itr-success-icon-wrap">
          <i class="bi bi-check-circle-fill text-success itr-success-icon"></i>
        </div>
        <h1 class="itr-summary-success-title">Congratulations! Your ITR Submitted Successfully.</h1>
        <p class="itr-summary-success-copy">One of our TAX EXPERT will call you soon to verify your details. Even if you've missed providing some information, we'll guide you through the process and use available Income Tax data to complete your return wherever possible.</p>
        <p class="itr-summary-success-copy mt-3"><strong>Expected filing time:</strong> Within 48 hours.</p>
        <div class="itr-summary-success-actions">
          <a href="<?= $downloadComputationUrl ?>" class="btn btn-outline-primary fw-bold px-4">
            <i class="bi bi-download me-1"></i>Download Computation
          </a>
          <a href="<?= site_url('tax/itr-filings/' . (int) ($filing['id'] ?? 0) . '/invoice') ?>" class="btn btn-outline-success fw-bold px-4" target="_blank">
            <i class="bi bi-receipt me-1"></i>View Invoice / Receipt
          </a>
          <a href="<?= site_url('dashboard') ?>" class="btn btn-primary fw-bold px-4">Go to Dashboard</a>
        </div>
      </div>
    </div>
  </div>
</section>