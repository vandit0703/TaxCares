<form method="POST" action="<?= site_url('register') ?>">
  <div class="form-group">
    <label class="form-label">Full Name</label>
    <input type="text" class="form-control" name="name" placeholder="Enter your full name">
  </div>

  <div class="form-group">
    <label class="form-label">Email Address</label>
    <input type="email" class="form-control" name="email" placeholder="Enter your email">
  </div>

  <div class="form-group">
    <label class="form-label">Phone Number</label>
    <input type="tel" class="form-control" name="phone" placeholder="Enter your phone number">
  </div>

  <div class="form-group">
    <label class="form-label">Password</label>
    <input type="password" class="form-control" name="password" placeholder="Create a password">
  </div>

  <div class="form-group">
    <label class="form-label">Confirm Password</label>
    <input type="password" class="form-control" name="password_confirm" placeholder="Confirm password">
  </div>

  <button type="submit" class="btn-auth">
    <i class="bi bi-person-plus-fill"></i>Create Account
  </button>
</form>

<div class="auth-footer">
  <p class="auth-footer-text">
    Already have an account? 
    <a href="<?= site_url('login') ?>" class="auth-footer-link">Sign In</a>
  </p>
</div>
