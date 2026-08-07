<!-- REGISTRATION STEP 1: EMAIL INPUT -->
<?php if (session()->getFlashdata('error')): ?>
  <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .9rem;">
    <?= esc(session()->getFlashdata('error')) ?>
  </div>
<?php endif; ?>

<form method="POST" action="<?= site_url('auth/register/email') ?>" id="registerEmailForm">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label">Email Address</label>
    <input type="email" class="form-control" name="email" placeholder="Enter your email">
  </div>

  <button type="submit" class="btn-auth">
    <i class="bi bi-arrow-right"></i>Next
  </button>
</form>

<!-- Fullscreen Loader Overlay -->
<div id="otpLoader" style="display:none;">
  <style>
    #otpLoader.active {
      position: fixed; inset: 0; z-index: 99999;
      background: rgba(255,255,255,.95);
      backdrop-filter: blur(8px);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      opacity: 1; transition: opacity .3s ease;
    }

    .loader-wrap {
      position: relative;
      width: 100px; height: 100px;
      display: flex; align-items: center; justify-content: center;
    }

    .loader-spinner {
      position: absolute; inset: 0;
      border: 3px solid #e9ecef;
      border-top-color: #172234;
      border-radius: 50%;
      animation: loaderSpin 0.8s linear infinite;
    }
    @keyframes loaderSpin { to { transform: rotate(360deg); } }

    .loader-icon {
      font-size: 1.8rem;
      color: #172234;
    }

    .loader-text {
      margin-top: 1.2rem;
      color: #172234;
      font-weight: 600; font-size: .95rem;
      letter-spacing: .2px;
    }
    .loader-subtext {
      color: #6c757d; font-size: .82rem;
      margin-top: .25rem;
    }
  </style>

  <div class="loader-wrap">
    <div class="loader-spinner"></div>
    <i class="bi bi-envelope-paper loader-icon"></i>
  </div>
  <div class="loader-text">Sending OTP</div>
  <div class="loader-subtext">Please wait a moment&hellip;</div>
</div>

<script>
document.getElementById('registerEmailForm').addEventListener('submit', function(e) {
  var email = this.querySelector('input[name="email"]').value.trim();
  if (!email) return;
  var loader = document.getElementById('otpLoader');
  loader.style.display = '';
  loader.classList.add('active');
});
</script>
