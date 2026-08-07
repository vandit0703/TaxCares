  <!-- Module-wide background -->
  <?php echo view('layout/itr_forms_bg'); ?>

  <!-- Global stepper (outside the form) -->
  <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

  <section class="container itr-wizard-shell">
    <div class="wizard-container">
      <?php echo view('layout/itr_page_intro', [
        'icon' => 'bi-wallet2',
        'title' => 'Financial Details',
        'subtitle' => 'Provide your basic financial identifiers to continue.',
      ]); ?>

      <?php echo view('layout/itr_error_summary'); ?>

      <?php
        $selectedFinancialYear = old('financial_year') ?: (!empty($post['financial_year']) ? $post['financial_year'] : $default_financial_year);
      ?>

      <form id="financialForm" method="post" action="<?php echo site_url('itr-wizard/financial/submit'); ?>">
        <?= csrf_field() ?>
        <div class="row g-3">

          <!-- Financial Year -->
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Financial Year <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-calendar3"></i>
              <select name="financial_year" class="form-select" aria-required="true">
                <option value="">Select Financial Year</option>
                <?php foreach ($financial_year_options as $financialYear): ?>
                  <option value="<?= esc($financialYear) ?>" <?= $selectedFinancialYear === $financialYear ? 'selected' : '' ?>><?= esc($financialYear) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <!-- PAN -->
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">PAN Number <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-card-text"></i>
              <input type="text" name="pan" class="form-control text-uppercase" placeholder="ABCDE1234F" aria-required="true"
                value="<?php echo old('pan', !empty($post['pan']) ? $post['pan'] : ''); ?>">
            </div>
          </div>

          <!-- DOB -->
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-cake2"></i>
              <input type="text" name="dob" class="form-control date-dmy" placeholder="DD/MM/YYYY" maxlength="10" aria-required="true"
                value="<?php echo old('dob', !empty($post['dob']) ? $post['dob'] : ''); ?>">
            </div>
            <div class="form-text">Format: DD/MM/YYYY</div>
          </div>
        </div>

        <!-- Actions -->
        <div class="mt-4 itr-actions">
          <!-- Mobile: stacked buttons (Next → Assisted by CA → Back) -->
          <div class="d-grid gap-2 d-md-none">
            <button type="submit" class="btn btn-primary btn-lg-bold w-100" id="nextBtn">
              Next <i class="bi bi-arrow-right"></i>
            </button>
            <button type="button" class="btn btn-warning btn-lg-bold w-100" data-bs-toggle="modal"
              data-bs-target="#assistModal" title="Get expert help">
              <i class="bi bi-headset"></i> Assisted by CA
            </button>
            <a href="<?= $back_url ?>" class="btn btn-secondary btn-lg-bold w-100">
              <i class="bi bi-arrow-left"></i> Back
            </a>
          </div>

          <!-- Desktop/Tablet: spaced row -->
          <div class="d-none d-md-flex justify-content-between align-items-center">
            <a href="<?= $back_url ?>" class="btn btn-secondary btn-lg-bold">
              <i class="bi bi-arrow-left"></i> Back
            </a>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-warning btn-lg-bold" data-bs-toggle="modal"
                data-bs-target="#assistModal" title="Get expert help">
                <i class="bi bi-headset"></i> Assisted by CA
              </button>
              <button type="submit" class="btn btn-primary btn-lg-bold" id="nextBtn">
                Next <i class="bi bi-arrow-right"></i>
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>

  <!-- Assisted by CA modal -->
  <div class="modal fade" id="assistModal" tabindex="-1" aria-labelledby="assistModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="assistModalLabel">Assisted by CA</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Need help filling your details? Our CA can assist you end-to-end.
          <div class="mt-2 small text-muted">You can proceed now and request assistance later if needed.</div>
        </div>
        <div class="modal-footer">
          <a href="#" class="btn btn-success">Request a Call</a>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>