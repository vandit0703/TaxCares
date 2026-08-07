<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Developer Settings | 1TaxCares</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-icon.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: radial-gradient(circle at 10% 20%, rgba(20, 20, 35, 1) 0%, rgba(10, 10, 15, 1) 100%);
      font-family: 'Inter', sans-serif;
      color: rgba(255, 255, 255, 0.9);
      min-height: 100vh;
      position: relative;
    }

    .dev-wrapper {
      max-width: 960px;
      margin: 0 auto;
      padding: 3rem 1.5rem;
    }

    .dev-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2.5rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      padding-bottom: 1.5rem;
    }

    .dev-title h1 {
      font-size: 1.75rem;
      font-weight: 800;
      color: #fff;
      margin-bottom: 0.25rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .dev-title h1 span {
      background: linear-gradient(135deg, #6366f1, #10b981);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .dev-title p {
      font-size: 0.88rem;
      color: rgba(255, 255, 255, 0.5);
      margin-bottom: 0;
    }

    .btn-logout {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.2);
      border-radius: 10px;
      color: #f87171;
      font-size: 0.85rem;
      font-weight: 600;
      padding: 0.5rem 1rem;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .btn-logout:hover {
      background: rgba(239, 68, 68, 0.2);
      color: #f87171;
    }

    .dev-card {
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 20px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .dev-card-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .dev-card-title i {
      color: #6366f1;
    }

    .form-label {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 10px;
      color: #fff;
      padding: 0.7rem 1rem;
      font-size: 0.88rem;
      font-family: 'JetBrains Mono', monospace;
      transition: all 0.2s ease;
    }

    .form-select option {
      background: #141423;
      color: #fff;
    }

    .form-control:focus, .form-select:focus {
      background: rgba(255, 255, 255, 0.06);
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
      color: #fff;
    }

    .btn-save {
      background: linear-gradient(135deg, #10b981, #059669);
      border: 0;
      border-radius: 12px;
      color: #fff;
      font-weight: 700;
      padding: 0.8rem 2rem;
      font-size: 0.92rem;
      transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .btn-save:hover {
      filter: brightness(1.1);
      transform: translateY(-1px);
    }

    .btn-save:active {
      transform: translateY(0);
    }

    .alert {
      border-radius: 12px;
      font-size: 0.88rem;
      padding: 0.75rem 1.25rem;
      border: 1px solid transparent;
      margin-bottom: 2rem;
    }

    .alert-success {
      background: rgba(16, 185, 129, 0.1);
      border-color: rgba(16, 185, 129, 0.2);
      color: #34d399;
    }

    .status-indicator {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .status-indicator.testing {
      background: rgba(245, 158, 11, 0.1);
      border: 1px solid rgba(245, 158, 11, 0.2);
      color: #fbbf24;
    }

    .status-indicator.production {
      background: rgba(16, 185, 129, 0.1);
      border: 1px solid rgba(16, 185, 129, 0.2);
      color: #34d399;
    }
  </style>
</head>
<body>

<div class="dev-wrapper">
  <header class="dev-header">
    <div class="dev-title">
      <h1>
        <i class="bi bi-sliders text-primary"></i>
        <span>Developer Settings Console</span>
      </h1>
      <p>Configure internal API environment keys and service parameters dynamically.</p>
    </div>
    <a href="<?= site_url('developer/logout') ?>" class="btn-logout">
      <i class="bi bi-box-arrow-right me-1"></i>Logout Console
    </a>
  </header>

  <?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i><?= esc($msg) ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= site_url('developer/settings/save') ?>">
    <?= csrf_field() ?>
    
    <!-- Razorpay Config Card -->
    <div class="dev-card">
      <div class="dev-card-title d-flex justify-content-between align-items-center">
        <span><i class="bi bi-credit-card"></i> Razorpay Payment Configuration</span>
        <span class="status-indicator <?= esc($razorpay_env) ?>">
          <i class="bi bi-circle-fill" style="font-size: 6px;"></i><?= esc($razorpay_env) ?> mode
        </span>
      </div>

      <div class="row g-3">
        <div class="col-md-6 mb-3">
          <label for="razorpay_env" class="form-label">Payment Gateway Mode</label>
          <select name="razorpay_env" id="razorpay_env" class="form-select">
            <option value="testing" <?= $razorpay_env === 'testing' ? 'selected' : '' ?>>Testing Mode</option>
            <option value="production" <?= $razorpay_env === 'production' ? 'selected' : '' ?>>Production (Live) Mode</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label for="razorpay_webhook_secret" class="form-label">Webhook Secret (Optional)</label>
          <input type="text" class="form-control" id="razorpay_webhook_secret" name="razorpay_webhook_secret" value="<?= esc($razorpay_webhook_secret) ?>" placeholder="whsec_...">
        </div>

        <div class="col-12"><hr class="border-secondary opacity-25"></div>

        <div class="col-md-6 mb-3">
          <label for="razorpay_test_key_id" class="form-label">Test Key ID</label>
          <input type="text" class="form-control" id="razorpay_test_key_id" name="razorpay_test_key_id" value="<?= esc($razorpay_test_key_id) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="razorpay_test_key_secret" class="form-label">Test Key Secret</label>
          <input type="text" class="form-control" id="razorpay_test_key_secret" name="razorpay_test_key_secret" value="<?= esc($razorpay_test_key_secret) ?>" required>
        </div>

        <div class="col-12"><hr class="border-secondary opacity-25"></div>

        <div class="col-md-6 mb-3">
          <label for="razorpay_live_key_id" class="form-label">Live Key ID</label>
          <input type="text" class="form-control" id="razorpay_live_key_id" name="razorpay_live_key_id" value="<?= esc($razorpay_live_key_id) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="razorpay_live_key_secret" class="form-label">Live Key Secret</label>
          <input type="text" class="form-control" id="razorpay_live_key_secret" name="razorpay_live_key_secret" value="<?= esc($razorpay_live_key_secret) ?>" required>
        </div>
      </div>
    </div>

    <!-- ITR Pricing Card -->
    <div class="dev-card">
      <div class="dev-card-title"><i class="bi bi-cash-coin"></i> Income Tax Filing Price Manager</div>
      <div class="row g-3">
        <div class="col-md-6 mb-3">
          <label for="itr_standard_plan_price" class="form-label">Standard Filing Plan (INR)</label>
          <div class="input-group">
            <span class="input-group-text bg-dark border-secondary text-white-50">₹</span>
            <input type="number" class="form-control" id="itr_standard_plan_price" name="itr_standard_plan_price" value="<?= esc($itr_standard_plan_price) ?>" required min="0">
          </div>
          <div class="form-text text-white-50" style="font-size: 0.75rem;">Standard client filings (e.g. Salaried/Other sources).</div>
        </div>
        <div class="col-md-6 mb-3">
          <label for="itr_business_plan_price" class="form-label">Business / Profession Plan (INR)</label>
          <div class="input-group">
            <span class="input-group-text bg-dark border-secondary text-white-50">₹</span>
            <input type="number" class="form-control" id="itr_business_plan_price" name="itr_business_plan_price" value="<?= esc($itr_business_plan_price) ?>" required min="0">
          </div>
          <div class="form-text text-white-50" style="font-size: 0.75rem;">Client filings with business income (presumptive/audit).</div>
        </div>
      </div>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-save">
        <i class="bi bi-save2 me-1"></i>Commit Changes
      </button>
    </div>
  </form>
</div>

</body>
</html>
