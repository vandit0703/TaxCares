<form method="POST" action="<?= site_url('login') ?>">
  <div class="form-group">
    <label class="form-label">Email Address</label>
    <input type="email" class="form-control" name="email" placeholder="Enter your email">
  </div>

  <div class="form-group">
    <label class="form-label">Password</label>
    <input type="password" class="form-control" name="password" placeholder="Enter your password">
  </div>

  <div class="form-checkbox">
    <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
    <label class="form-check-label" for="rememberMe">Remember me</label>
  </div>

  <button type="submit" class="btn-auth">
    <i class="bi bi-box-arrow-in-right"></i>Sign In
  </button>
</form>

<div class="auth-footer">
  <p class="auth-footer-text">
    Don't have an account? 
    <a href="<?= site_url('register') ?>" class="auth-footer-link">Sign Up</a>
  </p>
</div>
