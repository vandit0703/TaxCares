  <!-- Background only (module-wide) -->
  <?php echo view('layout/itr_forms_bg'); ?>

  <section class="container itr-wizard-shell">
    <?php echo view('layout/itr_page_intro', [
      'icon' => 'bi-file-earmark-ruled',
      'title' => 'Income Tax Return (ITR) eFiling Platform',
      'subtitle' => 'Start with your income profile. The filing flow, validations, and downstream calculations remain unchanged while the entry experience becomes clearer and easier to scan.',
      'chips' => ['Guided flow', 'Mobile friendly', 'Business logic preserved'],
    ]); ?>
    <?php $saved = $saved ?? []; ?>
    <!-- One form for all questions -->
    <form class="itr-form" id="incomeSourceForm" novalidate method="post"
      action="<?php echo site_url('itr-wizard/submit'); ?>">
      <?= csrf_field() ?>
      <h2 class="text-center mb-3 fw-bold">Select Source of Income</h2>

      <?php echo view('layout/itr_error_summary'); ?>

      <!-- Q1 -->
      <div class="itr-question row align-items-center">
        <div class="col-md-9">
          <div class="itr-label">
            <span class="icon-pill pill-salary"><i class="bi bi-briefcase-fill"></i></span>
            <span>Q1. Income from Salary/Pension?</span>
          </div>
          <div class="small text-muted subtext" id="q1_desc">Select if you receive salary or pension income</div>
        </div>
        <div class="col-md-3 text-md-end mt-2 mt-md-0">
          <div class="d-flex gap-2 justify-content-md-end" role="radiogroup" aria-labelledby="q1_label" aria-describedby="q1_desc">
            <!-- YES (left) -->
            <input type="radio" class="btn-check" name="q1" id="q1_yes" value="yes" autocomplete="off" <?= (isset($saved['q1']) && $saved['q1'] === 'yes') ? 'checked' : '' ?>>
            <label class="btn btn-outline-success btn-choice" for="q1_yes">
              <i class="bi bi-check-circle-fill me-1"></i>Yes
            </label>
            <!-- NO (right) -->
            <input type="radio" class="btn-check" name="q1" id="q1_no" value="no" autocomplete="off" <?= (isset($saved['q1']) && $saved['q1'] === 'no') ? 'checked' : (empty($saved['q1']) ? 'checked' : '') ?>>
            <label class="btn btn-outline-danger btn-choice" for="q1_no">
              <i class="bi bi-x-circle-fill me-1"></i>No
            </label>
          </div>
        </div>
      </div>

      <!-- Q2 -->
      <div class="itr-question row align-items-center">
        <div class="col-md-9">
          <div class="itr-label">
            <span class="icon-pill pill-house"><i class="bi bi-house-fill"></i></span>
            <span>Q2. Income from House Property?</span>
          </div>
          <div class="small text-muted subtext" id="q2_desc">Select if you have rental income or own property</div>
        </div>
        <div class="col-md-3 text-md-end mt-2 mt-md-0">
          <div class="d-flex gap-2 justify-content-md-end" role="radiogroup" aria-describedby="q2_desc">
            <!-- YES (left) -->
            <input type="radio" class="btn-check" name="q2" id="q2_yes" value="yes" <?= (isset($saved['q2']) && $saved['q2'] === 'yes') ? 'checked' : '' ?>>
            <label class="btn btn-outline-success btn-choice" for="q2_yes">
              <i class="bi bi-check-circle-fill me-1"></i>Yes
            </label>
            <!-- NO (right) -->
            <input type="radio" class="btn-check" name="q2" id="q2_no" value="no" <?= (isset($saved['q2']) && $saved['q2'] === 'no') ? 'checked' : (empty($saved['q2']) ? 'checked' : '') ?>>
            <label class="btn btn-outline-danger btn-choice" for="q2_no">
              <i class="bi bi-x-circle-fill me-1"></i>No
            </label>
          </div>
        </div>
      </div>

      <!-- Q3 -->
      <div class="itr-question row align-items-center">
        <div class="col-md-9">
          <div class="itr-label">
            <span class="icon-pill pill-biz"><i class="bi bi-person-workspace"></i></span>
            <span>Q3. Income from Business/Profession?</span>
          </div>
          <div class="small text-muted subtext" id="q3_desc">Select if you have business or professional income</div>
        </div>
        <div class="col-md-3 text-md-end mt-2 mt-md-0">
          <div class="d-flex gap-2 justify-content-md-end" role="radiogroup" aria-describedby="q3_desc">
            <!-- YES (left) -->
            <input type="radio" class="btn-check" name="q3" id="q3_yes" value="yes" <?= (isset($saved['q3']) && $saved['q3'] === 'yes') ? 'checked' : '' ?>>
            <label class="btn btn-outline-success btn-choice" for="q3_yes">
              <i class="bi bi-check-circle-fill me-1"></i>Yes
            </label>
            <!-- NO (right) -->
            <input type="radio" class="btn-check" name="q3" id="q3_no" value="no" <?= (isset($saved['q3']) && $saved['q3'] === 'no') ? 'checked' : (empty($saved['q3']) ? 'checked' : '') ?>>
            <label class="btn btn-outline-danger btn-choice" for="q3_no">
              <i class="bi bi-x-circle-fill me-1"></i>No
            </label>
          </div>
        </div>
      </div>

      <!-- Q4 -->
      <div class="itr-question row align-items-center">
        <div class="col-md-9">
          <div class="itr-label">
            <span class="icon-pill pill-gains"><i class="bi bi-graph-up-arrow"></i></span>
            <span>Q4. Income from Capital Gains?</span>
            <button type="button" class="btn btn-sm ms-2 btn-assist-badge" data-bs-toggle="modal" data-bs-target="#assistModal" style="background: #ffc107; color: #000; border: 2px solid #f0b400; border-radius: 12px; font-weight: 700; font-size: 0.78rem; padding: 4px 12px; display: inline-flex; align-items: center; gap: 6px; vertical-align: middle; box-shadow: 0 4px 12px rgba(255,193,7,0.15); transition: all 0.2s ease;">
              <i class="bi bi-headset" style="font-size: 0.9rem; -webkit-text-stroke: 0.5px;"></i> Assisted by CA
            </button>
          </div>
          <div class="small text-muted subtext" id="q4_desc">Select if you have capital gains from investments</div>
        </div>
        <div class="col-md-3 text-md-end mt-2 mt-md-0">
          <div class="d-flex gap-2 justify-content-md-end" role="radiogroup" aria-describedby="q4_desc">
            <!-- YES (left) -->
            <input type="radio" class="btn-check" name="q4" id="q4_yes" value="yes" <?= (isset($saved['q4']) && $saved['q4'] === 'yes') ? 'checked' : '' ?>>
            <label class="btn btn-outline-success btn-choice" for="q4_yes">
              <i class="bi bi-check-circle-fill me-1"></i>Yes
            </label>
            <!-- NO (right) -->
            <input type="radio" class="btn-check" name="q4" id="q4_no" value="no" <?= (isset($saved['q4']) && $saved['q4'] === 'no') ? 'checked' : (empty($saved['q4']) ? 'checked' : '') ?>>
            <label class="btn btn-outline-danger btn-choice" for="q4_no">
              <i class="bi bi-x-circle-fill me-1"></i>No
            </label>
          </div>
        </div>
      </div>

      <!-- Q5 -->
      <div class="itr-question row align-items-center">
        <div class="col-md-9">
          <div class="itr-label">
            <span class="icon-pill pill-other"><i class="bi bi-cash-coin"></i></span>
            <span>Q5. Income from Other Sources?</span>
          </div>
          <div class="small text-muted subtext" id="q5_desc">Select if you have other income sources</div>
        </div>
        <div class="col-md-3 text-md-end mt-2 mt-md-0">
          <div class="d-flex gap-2 justify-content-md-end" role="radiogroup" aria-describedby="q5_desc">
            <!-- YES (left) -->
            <input type="radio" class="btn-check" name="q5" id="q5_yes" value="yes" <?= (isset($saved['q5']) && $saved['q5'] === 'yes') ? 'checked' : '' ?>>
            <label class="btn btn-outline-success btn-choice" for="q5_yes">
              <i class="bi bi-check-circle-fill me-1"></i>Yes
            </label>
            <!-- NO (right) -->
            <input type="radio" class="btn-check" name="q5" id="q5_no" value="no" <?= (isset($saved['q5']) && $saved['q5'] === 'no') ? 'checked' : (empty($saved['q5']) ? 'checked' : '') ?>>
            <label class="btn btn-outline-danger btn-choice" for="q5_no">
              <i class="bi bi-x-circle-fill me-1"></i>No
            </label>
          </div>
        </div>
      </div>

      <!-- CTA with extra space on desktop -->
      <div class="text-center mt-4 mt-md-5 itr-actions">
        <button type="submit" class="btn btn-primary px-4 fw-bold" id="incomeNextBtn" disabled>Let's Go</button>
      </div>
    </form>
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
          <a href="#" class="btn btn-success" onclick="requestCallback(this); return false;">Request a Call</a>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Move modal to body to prevent stacking context/backdrop issues
      const modal = document.getElementById('assistModal');
      if (modal) {
        document.body.appendChild(modal);
      }

      const form = document.getElementById('incomeSourceForm');
      const nextBtn = document.getElementById('incomeNextBtn');
      const allRadios = form.querySelectorAll('input[type="radio"]');

      function updateNextState() {
        // Enable button only when at least one question has 'Yes' selected
        const hasAnyYes = form.querySelector('input[type="radio"][value="yes"]:checked') !== null;
        nextBtn.disabled = !hasAnyYes;
      }

      allRadios.forEach(input => {
        input.addEventListener('change', updateNextState);
      });

      updateNextState();
    });

    function requestCallback(btn) {
      if (btn.classList.contains('disabled')) return;
      btn.classList.add('disabled');
      btn.innerText = 'Submitting...';

      const form = document.getElementById('incomeSourceForm');
      const csrfTokenInput = form.querySelector('input[type="hidden"]');
      const csrfName = csrfTokenInput.name;
      const csrfHash = csrfTokenInput.value;

      const formData = new FormData();
      formData.append(csrfName, csrfHash);

      fetch('<?= site_url("itr-wizard/request-callback") ?>', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        btn.classList.remove('disabled');
        btn.innerText = 'Request a Call';
        
        if (data.status === 'success') {
          alert(data.message);
        } else {
          alert('Error requesting callback: ' + (data.message || 'Please try again.'));
        }
        document.querySelector('#assistModal .btn-close').click();
      })
      .catch(error => {
        console.error('Error:', error);
        btn.classList.remove('disabled');
        btn.innerText = 'Request a Call';
        alert('Error requesting callback. Please try again.');
        document.querySelector('#assistModal .btn-close').click();
      });
    }
  </script>