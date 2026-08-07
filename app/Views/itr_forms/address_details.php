  <!-- Module-wide background -->
  <?php echo view('layout/itr_forms_bg'); ?>

  <!-- Global stepper -->
  <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

  <section class="container itr-wizard-shell">
    <div class="wizard-container">
      <?php echo view('layout/itr_page_intro', [
        'icon' => 'bi-geo-alt-fill',
        'title' => 'Address Details',
        'subtitle' => 'Provide your current communication address.',
      ]); ?>

      <?php echo view('layout/itr_error_summary'); ?>

      <form id="addressForm" method="post" action="<?php echo site_url('itr-wizard/address/submit'); ?>">
        <?= csrf_field() ?>
        <div class="row g-3">

          <!-- Pincode -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Pincode <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-123"></i>
              <input type="tel" name="pincode" class="form-control" placeholder="Enter 6-digit pincode (e.g., 560001)" maxlength="6" pattern="[1-9][0-9]{5}" aria-required="true"
                value="<?php echo isset($post['pincode']) ? html_escape($post['pincode']) : ''; ?>">
            </div>
          </div>

          <!-- Country (disabled UI for INDIA + hidden actual post) -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Country <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-globe-asia-australia"></i>
              <input type="text" class="form-control" value="INDIA" placeholder="INDIA" disabled>
              <input type="hidden" name="country" value="INDIA">
            </div>
          </div>

          <!-- State (A→Z list) -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">State <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-map"></i>
              <select name="state" class="form-select" aria-required="true">
                <option value="">Select State/UT</option>
                <?php
                $states = [
                  'Andaman and Nicobar Islands',
                  'Andhra Pradesh',
                  'Arunachal Pradesh',
                  'Assam',
                  'Bihar',
                  'Chandigarh',
                  'Chhattisgarh',
                  'Dadra and Nagar Haveli and Daman and Diu',
                  'Delhi',
                  'Goa',
                  'Gujarat',
                  'Haryana',
                  'Himachal Pradesh',
                  'Jammu and Kashmir',
                  'Jharkhand',
                  'Karnataka',
                  'Kerala',
                  'Ladakh',
                  'Lakshadweep',
                  'Madhya Pradesh',
                  'Maharashtra',
                  'Manipur',
                  'Meghalaya',
                  'Mizoram',
                  'Nagaland',
                  'Odisha',
                  'Puducherry',
                  'Punjab',
                  'Rajasthan',
                  'Sikkim',
                  'Tamil Nadu',
                  'Telangana',
                  'Tripura',
                  'Uttar Pradesh',
                  'Uttarakhand',
                  'West Bengal'
                ];
                $selState = isset($post['state']) ? $post['state'] : '';
                foreach ($states as $s) {
                  $sel = ($selState === $s) ? 'selected' : '';
                  echo '<option value="' . html_escape($s) . '" ' . $sel . '>' . html_escape($s) . '</option>';
                }
                ?>
              </select>
            </div>
          </div>

          <!-- City -->
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-buildings"></i>
              <input type="text" name="city" class="form-control" placeholder="Enter city/town (e.g., Bengaluru)" aria-required="true"
                value="<?php echo isset($post['city']) ? html_escape($post['city']) : ''; ?>">
            </div>
          </div>

          <!-- Flat/Floor/Building/Society -->
          <div class="col-12 col-md-8">
            <label class="form-label fw-semibold">Flat/Floor/Building/Society <span class="text-danger">*</span></label>
            <div class="input-icon">
              <i class="bi bi-house-door"></i>
              <input type="text" name="flat" class="form-control" placeholder="e.g., Flat 302, 3rd Floor, Green Heights" aria-required="true"
                value="<?php echo isset($post['flat']) ? html_escape($post['flat']) : ''; ?>">
            </div>
          </div>

          <!-- Area/Locality/Village -->
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Area/Locality/Village</label>
            <div class="input-icon">
              <i class="bi bi-geo"></i>
              <input type="text" name="area" class="form-control" placeholder="e.g., HSR Layout / Sector 2"
                value="<?php echo isset($post['area']) ? html_escape($post['area']) : ''; ?>">
            </div>
          </div>

          <!-- Landmark (optional) -->
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Landmark/Nearby</label>
            <div class="input-icon">
              <i class="bi bi-signpost-2"></i>
              <input type="text" name="landmark" class="form-control"
                placeholder="e.g., Near City Mall / Opp. Metro Station"
                value="<?php echo isset($post['landmark']) ? html_escape($post['landmark']) : ''; ?>">
            </div>
          </div>

          <!-- Employer Category -->
          <!-- <div class="col-12 col-md-6">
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
          </div> -->

        </div>

        <!-- Actions -->
        <div class="mt-4 itr-actions">
          <!-- Mobile: stacked (Next → Assisted by CA → Back) -->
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

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const pin = document.querySelector('input[name="pincode"]');
      const stateEl = document.querySelector('select[name="state"]');
      const cityEl = document.querySelector('input[name="city"]');
      if (!pin || !stateEl || !cityEl) return;

      let debounce;
      pin.addEventListener('input', function() {
        clearTimeout(debounce);
        const v = this.value.trim();
        if (v.length !== 6 || !/^[1-9][0-9]{5}$/.test(v)) return;
        debounce = setTimeout(() => fetchPincode(v), 300);
      });

      function fetchPincode(code) {
        pin.classList.remove('is-invalid','is-valid');
        fetch('https://api.postalpincode.in/pincode/' + encodeURIComponent(code))
          .then(r => r.json())
          .then(data => {
            if (!data[0] || data[0].Status !== 'Success' || !data[0].PostOffice || !data[0].PostOffice.length) {
              pin.classList.add('is-invalid');
              return;
            }
            const po = data[0].PostOffice[0];
            if (po.State) {
              for (let opt of stateEl.options) {
                if (opt.value.toLowerCase() === po.State.toLowerCase()) {
                  stateEl.value = opt.value; break;
                }
              }
            }
            if (po.District) cityEl.value = po.District;
            pin.classList.add('is-valid');
          })
          .catch(() => { /* network error — user can fill manually */ });
      }
    });
  </script>