<!-- REGISTRATION STEP 2: OTP VERIFICATION -->
<?php if (!empty($error)): ?>
  <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .9rem;">
    <?= esc($error) ?>
  </div>
<?php endif; ?>
<?php if (!empty($success)): ?>
  <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .9rem;">
    <?= esc($success) ?>
  </div>
<?php endif; ?>
<?php if (!empty($warning)): ?>
  <div style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .9rem;">
    <?= esc($warning) ?>
  </div>
<?php endif; ?>

<div style="text-align: center; margin-bottom: 1.5rem;">
  <p style="color: #485a71; font-weight: 500;">
    We've sent a 6-digit code to<br>
    <strong style="color: #172234;"><?= $email ?? 'your email' ?></strong>
  </p>
</div>

<form method="POST" action="<?= site_url('auth/register/verify-otp') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="email" value="<?= $email ?? '' ?>">
  
  <div class="form-group">
    <label class="form-label">Enter OTP Code</label>
    <input type="text" class="form-control" name="otp" placeholder="000000" style="text-align: center; letter-spacing: 0.5rem; font-size: 1.5rem; font-weight: 600;" maxlength="6">
  </div>

  <button type="submit" class="btn-auth">
    <i class="bi bi-check-lg"></i>Verify OTP
  </button>
</form>

<div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(0,0,0,.06);">
  <p style="color: #485a71; font-weight: 500; margin-bottom: 0.8rem;">
    Didn't receive code?
  </p>
  <form method="POST" action="<?= site_url('auth/register/resend-otp') ?>" style="display: inline;">
    <?= csrf_field() ?>
    <input type="hidden" name="email" value="<?= $email ?? '' ?>">
    <button type="submit" class="auth-footer-link" style="background: none; border: none; cursor: pointer; font-size: 0.9rem;">
      Resend OTP
    </button>
  </form>
</div>

<div class="auth-footer">
  <p class="auth-footer-text">
    <a href="<?= site_url('register') ?>" style="color: #9ca3af; text-decoration: none;">← Change Email</a>
  </p>
</div>
