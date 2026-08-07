<?php
$profileFields = [
    'Full name' => ! empty($userRecord['name']),
    'Email address' => ! empty($userRecord['email']),
    'Phone number' => ! empty($userRecord['phone']),
    'PAN number' => ! empty($userRecord['pan']),
];
$profileCompletion = (int) floor((count(array_filter($profileFields)) / max(count($profileFields), 1)) * 100);
?>

<div class="dashboard-grid">
  <section class="dashboard-layout-split">
    <div class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h1 class="dashboard-section-title">My profile</h1>
          <p class="dashboard-section-copy">Keep your account details current so filings, verification, and support remain frictionless.</p>
        </div>
        <span class="dashboard-status-pill <?= $profileCompletion === 100 ? 'dashboard-status-pill--success' : 'dashboard-status-pill--warning' ?>">
          <i class="bi bi-dot"></i>
          <?= esc((string) $profileCompletion) ?>% complete
        </span>
      </div>
      <div class="dashboard-section-body">
        <form action="<?= site_url('profile/update') ?>" method="post" class="row g-3">
          <?= csrf_field() ?>

          <div class="col-12">
            <label for="profileName" class="form-label fw-semibold">Full name</label>
            <input id="profileName" type="text" name="name" class="form-control" value="<?= esc(old('name', $userRecord['name'] ?? '')) ?>" placeholder="Enter your full name" required>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control" value="<?= esc($userRecord['email'] ?? '') ?>" disabled>
            <div class="form-text">Email is fixed because it is used as the account identifier.</div>
          </div>

          <div class="col-md-6">
            <label for="profilePhone" class="form-label fw-semibold">Phone number</label>
            <input id="profilePhone" type="text" name="phone" class="form-control" value="<?= esc(old('phone', $userRecord['phone'] ?? '')) ?>" maxlength="10" placeholder="10-digit mobile number">
          </div>

          <div class="col-12">
            <label for="profilePan" class="form-label fw-semibold">PAN number</label>
            <input id="profilePan" type="text" name="pan" class="form-control text-uppercase" value="<?= esc(old('pan', $userRecord['pan'] ?? '')) ?>" maxlength="10" placeholder="AAAAA0000A">
            <div class="form-text">Use the standard PAN format: 5 letters, 4 digits, 1 letter.</div>
          </div>

          <?php if (session()->getFlashdata('errors')): ?>
            <div class="col-12">
              <div class="panel-flash panel-flash--error mb-0">
                <i class="bi bi-exclamation-octagon-fill"></i>
                <div>
                  <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <div class="col-12 d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn btn-brand">
              <i class="bi bi-check-lg"></i>
              Save changes
            </button>
            <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Back to dashboard</a>
          </div>
        </form>
      </div>
    </div>

    <div class="dashboard-stack">
      <section class="dashboard-section-card">
        <div class="dashboard-section-head">
          <div>
            <h2 class="dashboard-section-title">Account readiness</h2>
            <p class="dashboard-section-copy">Fields that affect filing quality and verification workflows.</p>
          </div>
        </div>
        <div class="dashboard-section-body">
          <div class="dashboard-list-simple">
            <?php foreach ($profileFields as $label => $isComplete): ?>
              <div class="dashboard-list-card">
                <span class="dashboard-list-dot <?= $isComplete ? 'success' : 'warning' ?>"></span>
                <div>
                  <div class="dashboard-list-title"><?= esc($label) ?></div>
                  <div class="dashboard-list-copy"><?= $isComplete ? 'Provided and ready for use.' : 'Still missing from your account.' ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="dashboard-section-card">
        <div class="dashboard-section-head">
          <div>
            <h2 class="dashboard-section-title">Account details</h2>
            <p class="dashboard-section-copy">Reference information from the current user record.</p>
          </div>
        </div>
        <div class="dashboard-section-body">
          <div class="dashboard-list-simple">
            <div class="dashboard-list-card">
              <span class="dashboard-list-dot info"></span>
              <div>
                <div class="dashboard-list-title">Created</div>
                <div class="dashboard-list-copy"><?= isset($userRecord['created_at']) ? esc(date('d M Y', strtotime((string) $userRecord['created_at']))) : 'Not available' ?></div>
              </div>
            </div>
            <div class="dashboard-list-card">
              <span class="dashboard-list-dot <?= ! empty($userRecord['is_verified']) ? 'success' : 'warning' ?>"></span>
              <div>
                <div class="dashboard-list-title">Verification status</div>
                <div class="dashboard-list-copy"><?= ! empty($userRecord['is_verified']) ? 'Verified account' : 'Pending verification' ?></div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </section>
</div>