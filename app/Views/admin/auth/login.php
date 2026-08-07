<form method="post" action="<?= site_url('admin/login') ?>" class="d-grid gap-3">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label">Admin Email</label>
    <input class="form-control" type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="you@example.com" required>
  </div>
  <div class="form-group">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" placeholder="Enter your password" required>
  </div>
  <button class="btn-auth" type="submit"><i class="bi bi-shield-lock"></i>Sign In</button>
  <div class="d-flex justify-content-between small">
    <span class="text-muted-ui">Protected by rate limiting and session tracking</span>
    <a class="auth-footer-link" href="<?= site_url('admin/forgot-password') ?>">Forgot password?</a>
  </div>
</form>