<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Developer Login | 1TaxCares</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-icon.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: radial-gradient(circle at 10% 20%, rgba(20, 20, 35, 1) 0%, rgba(10, 10, 15, 1) 100%);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      width: 400px;
      height: 400px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
      top: -10%;
      left: -10%;
      z-index: 0;
    }

    body::after {
      content: "";
      position: absolute;
      width: 450px;
      height: 450px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
      bottom: -15%;
      right: -10%;
      z-index: 0;
    }

    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
      padding: 15px;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 24px;
      padding: 2.5rem;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .brand-title {
      font-size: 1.5rem;
      font-weight: 800;
      color: #fff;
      letter-spacing: -0.5px;
      margin-bottom: 0.25rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .brand-title span {
      background: linear-gradient(135deg, #6366f1, #10b981);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .brand-subtitle {
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.5);
      margin-bottom: 2rem;
    }

    .form-label {
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.82rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .form-control {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      color: #fff;
      padding: 0.75rem 1rem;
      font-size: 0.9rem;
      transition: all 0.2s ease;
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.08);
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
      color: #fff;
    }

    .btn-login {
      background: linear-gradient(135deg, #6366f1, #4f46e5);
      border: 0;
      border-radius: 12px;
      color: #fff;
      font-weight: 700;
      padding: 0.75rem;
      font-size: 0.92rem;
      transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
      width: 100%;
    }

    .btn-login:hover {
      filter: brightness(1.1);
      transform: translateY(-1px);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .alert {
      border-radius: 12px;
      font-size: 0.85rem;
      padding: 0.75rem 1rem;
      border: 1px solid transparent;
    }

    .alert-danger {
      background: rgba(239, 68, 68, 0.1);
      border-color: rgba(239, 68, 68, 0.2);
      color: #f87171;
    }

    .alert-success {
      background: rgba(16, 185, 129, 0.1);
      border-color: rgba(16, 185, 129, 0.2);
      color: #34d399;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-card">
    <div class="brand-title">
      <i class="bi bi-cpu text-indigo"></i>
      <span>DevOps Terminal</span>
    </div>
    <div class="brand-subtitle">Authorized developer credentials required.</div>

    <?php if ($msg = session()->getFlashdata('error')): ?>
      <div class="alert alert-danger mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc($msg) ?>
      </div>
    <?php endif; ?>

    <?php if ($msg = session()->getFlashdata('success')): ?>
      <div class="alert alert-success mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= esc($msg) ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('developer/login/submit') ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="username" class="form-label">Developer Username</label>
        <input type="text" class="form-control" id="username" name="username" required placeholder="developer" autocomplete="off">
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Terminal Password</label>
        <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-login">
        <i class="bi bi-unlock-fill me-1"></i>Authenticate Console
      </button>
    </form>
  </div>
</div>

</body>
</html>
