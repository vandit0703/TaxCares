<form method="post" action="<?= site_url('admin/forgot-password') ?>" class="d-grid gap-3">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label">Admin Email</label>
    <input class="form-control" type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="you@example.com" required>
  </div>
  <button class="btn-auth" type="submit"><i class="bi bi-envelope-paper"></i>Send Reset Link</button>
  <a class="auth-footer-link text-center" href="<?= site_url('admin/login') ?>">Back to admin login</a>
</form>