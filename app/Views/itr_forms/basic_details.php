  <!-- Module-wide background -->
  <?php echo view('layout/itr_forms_bg'); ?>

  <!-- Global stepper -->
  <?php echo view('layout/itr_stepper', ['steps'=>$steps, 'current_step'=>$current_step]); ?>

  <section class="container itr-wizard-shell">
    <div class="wizard-container">
      <?php echo view('layout/itr_page_intro', [
        'icon' => 'bi-person-vcard-fill',
        'title' => 'Basic Details',
        'subtitle' => 'Enter your personal details exactly as on your PAN.',
      ]); ?>

      <?php echo view('layout/itr_error_summary'); ?>

      <form id="basicForm" method="post" action="<?php echo site_url('itr-wizard/basic/submit'); ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <!-- First Name -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-person"></i>
              <input type="text" name="first_name" class="form-control" aria-required="true"
                     placeholder="e.g., Rahul"
                     value="<?php echo isset($post['first_name']) ? html_escape($post['first_name']) : ''; ?>">
            </div>
          </div>

          <!-- Middle Name -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Middle Name</label>
            <div class="input-icon">
              <i class="bi bi-person-lines-fill"></i>
              <input type="text" name="middle_name" class="form-control"
                     placeholder="e.g., Kumar"
                     value="<?php echo isset($post['middle_name']) ? html_escape($post['middle_name']) : ''; ?>">
            </div>
          </div>

          <!-- Last Name -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-person-badge"></i>
              <input type="text" name="last_name" class="form-control" aria-required="true"
                     placeholder="e.g., Sharma"
                     value="<?php echo isset($post['last_name']) ? html_escape($post['last_name']) : ''; ?>">
            </div>
          </div>

          <!-- Father's Name -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Father's Name <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-people"></i>
              <input type="text" name="father_name" class="form-control" aria-required="true"
                     placeholder="e.g., Ramesh Chandra Sharma"
                     value="<?php echo isset($post['father_name']) ? html_escape($post['father_name']) : ''; ?>">
            </div>
          </div>

          <!-- Mobile -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-phone"></i>
              <input type="tel" name="mobile" class="form-control" aria-required="true"
                     placeholder="10-digit mobile" maxlength="10" pattern="[6-9][0-9]{9}"
                     value="<?php echo isset($post['mobile']) ? html_escape($post['mobile']) : ''; ?>">
            </div>
          </div>

          <!-- Email -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Email ID <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-envelope"></i>
              <input type="email" name="email" class="form-control" aria-required="true"
                     placeholder="e.g., rahul@example.com"
                     value="<?php echo isset($post['email']) ? html_escape($post['email']) : ''; ?>">
            </div>
          </div>


          <div class="col-12 col-md-6">
            <fieldset>
              <label class="form-label fw-semibold d-block mb-2">Gender <span class="text-danger">*</span></label>
            <?php $gender = isset($post['gender']) ? $post['gender'] : 'male'; ?>
            <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-required="true">

              <input type="radio" class="btn-check" name="gender" id="gender_m" value="male"
                     <?php echo ($gender === 'male') ? 'checked' : ''; ?>>
              <label class="btn btn-outline-primary" for="gender_m">
                <i class="bi bi-gender-male me-1"></i> Male
              </label>


              <input type="radio" class="btn-check" name="gender" id="gender_f" value="female"
                     <?php echo ($gender === 'female') ? 'checked' : ''; ?>>
              <label class="btn btn-outline-primary" for="gender_f">
                <i class="bi bi-gender-female me-1"></i> Female
              </label>
            </div>
            </fieldset>
          </div>


          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Employer Category</label>
            <div class="input-icon">
              <i class="bi bi-briefcase"></i>
              <select name="employer_category" class="form-select">
                <option value="">Select Employer Category</option>
                <?php
                $cats = ['Central Government', 'State Government', 'Public Sector Unit', 'Pensioners', 'Private/Others'];
                $selCat = isset($post['employer_category']) ? $post['employer_category'] : '';
                foreach ($cats as $c) {
                  $sel = ($selCat === $c) ? 'selected' : '';
                  echo '<option value="' . html_escape($c) . '" ' . $sel . '>' . html_escape($c) . '</option>';
                }
                ?>
              </select>
            </div>
          </div>

          <?php
          $selectedFinancialYear = old('financial_year') ?: (!empty($post['financial_year']) ? $post['financial_year'] : $default_financial_year);
          ?>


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


          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">PAN Number <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-card-text"></i>
              <input type="text" name="pan" class="form-control text-uppercase" placeholder="ABCDE1234F" aria-required="true"
                value="<?php echo old('pan', !empty($post['pan']) ? $post['pan'] : ''); ?>">
            </div>
          </div>


          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-cake2"></i>
              <input type="text" name="dob" class="form-control date-dmy" placeholder="DD/MM/YYYY" maxlength="10" aria-required="true"
                value="<?php echo old('dob', !empty($post['dob']) ? $post['dob'] : ''); ?>">
            </div>
            <div class="form-text">Format: DD/MM/YYYY</div>
          </div>


          <div class="col-12">
            <div class="alert alert-info mt-2 mb-0 text-center">
              <span class="note-strong">Note:</span>
              Please enter the above-mentioned details as mentioned on your <strong>PAN Card</strong>.
            </div>
          </div>
        </div>


        <div class="mt-4 itr-actions">

          <div class="d-grid gap-2 d-md-none">
            <button type="submit" class="btn btn-primary btn-lg-bold w-100" id="nextBtn">
              Next <i class="bi bi-arrow-right"></i>
            </button>
            <button type="button" class="btn btn-warning btn-lg-bold w-100"
                    data-bs-toggle="modal" data-bs-target="#assistModal" title="Get expert help">
              <i class="bi bi-headset"></i> Assisted by CA
            </button>
            <a href="<?= $back_url ?>" class="btn btn-secondary btn-lg-bold w-100">
              <i class="bi bi-arrow-left"></i> Back
            </a>
          </div>


          <div class="d-none d-md-flex justify-content-between align-items-center">
            <a href="<?= $back_url ?>" class="btn btn-secondary btn-lg-bold">
              <i class="bi bi-arrow-left"></i> Back
            </a>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-warning btn-lg-bold"
                      data-bs-toggle="modal" data-bs-target="#assistModal" title="Get expert help">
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