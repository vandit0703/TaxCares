<form method="post" action="<?= site_url('admin/reset-password/' . $token) ?>" class="d-grid gap-3">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label">New Password</label>
    <input class="form-control" type="password" name="password" placeholder="Minimum 10 characters" required>
  </div>
  <div class="form-group">
    <label class="form-label">Confirm Password</label>
    <input class="form-control" type="password" name="password_confirmation" placeholder="Repeat password" required>
  </div>
  <button class="btn-auth" type="submit"><i class="bi bi-key"></i>Reset Password</button>
</form>