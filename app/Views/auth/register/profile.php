<!-- REGISTRATION STEP 3: PROFILE COMPLETION -->
<?php if (!empty($error)): ?>
  <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .9rem;">
    <?= esc($error) ?>
  </div>
<?php endif; ?>

<?php $errors = $errors ?? []; ?>

<form method="POST" action="<?= site_url('auth/register/store') ?>" id="profileForm" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="email" value="<?= $email ?? '' ?>">
  
  <div class="form-group">
    <label class="form-label">Full Name <span style="color:#dc3545">*</span></label>
    <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" name="name" 
           value="<?= esc($old['name'] ?? '') ?>" placeholder="Enter your full name" required>
    <?php if (isset($errors['name'])): ?>
      <div class="invalid-feedback" style="display:block"><?= esc($errors['name']) ?></div>
    <?php endif; ?>
  </div>

  <div class="form-group">
    <label class="form-label">Phone Number <span style="color:#dc3545">*</span></label>
    <input type="tel" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" name="phone" 
           value="<?= esc($old['phone'] ?? '') ?>" placeholder="Enter your 10-digit phone number" 
           maxlength="10" pattern="[0-9]{10}" required>
    <?php if (isset($errors['phone'])): ?>
      <div class="invalid-feedback" style="display:block"><?= esc($errors['phone']) ?></div>
    <?php endif; ?>
  </div>

  <div class="form-group">
    <label class="form-label">PAN Number</label>
    <input type="text" class="form-control <?= isset($errors['pan']) ? 'is-invalid' : '' ?>" name="pan" 
           value="<?= esc($old['pan'] ?? '') ?>" placeholder="Enter your PAN (optional)" 
           maxlength="10" style="text-transform:uppercase">
    <?php if (isset($errors['pan'])): ?>
      <div class="invalid-feedback" style="display:block"><?= esc($errors['pan']) ?></div>
    <?php endif; ?>
  </div>

  <button type="submit" class="btn-auth">
    <i class="bi bi-check-circle-fill"></i>Complete Registration
  </button>
</form>

<div class="auth-footer">
  <p class="auth-footer-text">
    <a href="<?= site_url('register') ?>" style="color: #9ca3af; text-decoration: none;">← Back to Start</a>
  </p>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
  var name = this.querySelector('[name="name"]').value.trim();
  var phone = this.querySelector('[name="phone"]').value.trim();
  var pan = this.querySelector('[name="pan"]').value.trim().toUpperCase();
  var errors = [];

  this.querySelectorAll('.is-invalid').forEach(function(el) { el.classList.remove('is-invalid'); });
  this.querySelectorAll('.js-error').forEach(function(el) { el.remove(); });

  if (!name || name.length < 2) {
    showFieldError(this, 'name', 'Please enter your full name (at least 2 characters).');
    errors.push('name');
  }

  if (!phone || !/^[6-9]\d{9}$/.test(phone)) {
    showFieldError(this, 'phone', 'Please enter a valid 10-digit Indian phone number.');
    errors.push('phone');
  }

  if (pan && !/^[A-Z]{5}[0-9]{4}[A-Z]$/.test(pan)) {
    showFieldError(this, 'pan', 'PAN must be in format: ABCDE1234F');
    errors.push('pan');
  }

  if (errors.length) e.preventDefault();
});

function showFieldError(form, fieldName, msg) {
  var input = form.querySelector('[name="' + fieldName + '"]');
  input.classList.add('is-invalid');
  var div = document.createElement('div');
  div.className = 'invalid-feedback js-error';
  div.style.display = 'block';
  div.textContent = msg;
  input.parentNode.appendChild(div);
}

document.querySelector('[name="pan"]').addEventListener('input', function() {
  this.value = this.value.toUpperCase();
});

document.querySelector('[name="phone"]').addEventListener('input', function() {
  this.value = this.value.replace(/\D/g, '').slice(0, 10);
});
</script>
