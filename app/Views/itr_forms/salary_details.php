    <!-- Background + Stepper -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <section class="container itr-wizard-shell">
        <div class="wizard-container">
            <?php echo view('layout/itr_page_intro', [
                'icon' => 'bi-cash-coin',
                'title' => 'Salary Details',
                'subtitle' => 'Add salary income, deductions under section 16, and employer or TDS information in a clearer, grouped layout.',
            ]); ?>

            <?php echo view('layout/itr_error_summary'); ?>

            <?php $salaryCount = max(1, count($saved['salary_income'] ?? [null])); ?>
            <form method="post" action="<?php echo site_url('itr-wizard/salary/submit'); ?>" id="salaryForm">
                <?= csrf_field() ?>
                <div id="salaryWrapper">

                    <?php for ($i = 0; $i < $salaryCount; $i++): ?>
                    <div class="salary-card" data-idx="<?= $i + 1 ?>">
                        <div class="card-header-flex mb-2">
                            <span class="form-badge">
                                <i class="bi bi-wallet2"></i> <span class="badge-text">Salary Income #<?= $i + 1 ?></span>
                            </span>
                            <div class="card-actions">
                                <button type="button" class="btn btn-sm btn-info toggle-breakup" aria-expanded="true">
                                    <i class="bi bi-layout-split me-1"></i> Salary Breakup
                                </button>
                                <button type="button" class="btn btn-danger btn-sm remove-salary <?= $salaryCount <= 1 ? 'd-none' : '' ?>" aria-label="Delete this salary entry">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>

                        <!-- Section A: Salary / Breakup -->
                        <div class="section-head mt-2">
                            <span class="sec-num">1</span>
                            <h6 class="section-title">Salary / Pension</h6>
                        </div>

                        <div class="row g-3 salary-breakup">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Salary / Pension Income (Annual)</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="text" class="form-control" name="salary_income[]"
                                        placeholder="" value="<?= htmlspecialchars($saved['salary_income'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-4 toggle-field">
                                <label class="form-label fw-semibold">Value of Perquisites</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="text" class="form-control" name="perquisites[]"
                                        placeholder="" value="<?= htmlspecialchars($saved['perquisites'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-4 toggle-field">
                                <label class="form-label fw-semibold">Profit in Lieu of Salary</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="text" class="form-control" name="profit_salary[]"
                                        placeholder="" value="<?= htmlspecialchars($saved['profit_salary'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Section B: Deductions u/s 16 -->
                        <div class="section-head mt-3">
                            <span class="sec-num">2</span>
                            <h6 class="section-title">Less: Deductions u/s 16</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Standard Deduction</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <!-- non-interactive; still readonly so value will submit if you set it later -->
<input type="text" class="form-control readonly-like"
       name="standard_deduction[]"
       placeholder="75000"
       value="<?= htmlspecialchars($saved['standard_deduction'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>"
       readonly tabindex="-1" aria-readonly="true">

                                </div>
                            </div>
                        </div>

                        <!-- Income chargeable -->
                        <div class="mt-3 d-flex justify-content-between align-items-center rupee-line">
                            <span>Income chargeable under the head ‘Salaries’</span>
                            <span class="salary-total">&#8377;0</span>

                        </div>

                        <!-- Section C: Employer + TDS -->
                        <div class="section-head mt-3">
                            <span class="sec-num">3</span>
                            <h6 class="section-title">Employer Details &amp; TDS Deducted</h6>
                        </div>

                        <div class="row g-3">
                            <!-- Equal widths on all screens -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Company / Employer Name</label>
                                <div class="input-icon">
                                    <i class="bi bi-building"></i>
                                    <input type="text" class="form-control" name="employer_name[]"
                                        placeholder="e.g., ABC Pvt Ltd" value="<?= htmlspecialchars($saved['employer_name'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">TDS Deducted by Employer</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="text" class="form-control" name="tds[]" placeholder="" value="<?= htmlspecialchars($saved['tds'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">TAN of Employer</label>
                                <div class="input-icon">
                                    <i class="bi bi-upc-scan"></i>
                                    <input type="text" class="form-control" name="tan[]" placeholder="e.g., DELA12345B" value="<?= htmlspecialchars($saved['tan'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </div>
                    </div><!-- /salary-card -->
                    <?php endfor; ?>

                </div><!-- /#salaryWrapper -->

                <!-- Add More Salary -->
                <div class="text-end mb-3">
                    <button type="button" class="btn btn-success" id="addSalary">
                        <i class="bi bi-plus-circle"></i> Add More Salary Income
                    </button>
                </div>

                <!-- Actions -->
                <div class="mt-4 itr-actions">
                    <!-- Mobile: stacked (Next → Assisted by CA → Back) -->
                    <div class="d-grid gap-2 d-md-none">
                        <button type="submit" class="btn btn-primary btn-lg-bold w-100">
                            Next <i class="bi bi-arrow-right"></i>
                        </button>
                        <button type="button" class="btn btn-warning btn-lg-bold w-100" data-bs-toggle="modal"
                            data-bs-target="#assistModal">
                            <i class="bi bi-headset"></i> Assisted by CA
                        </button>
                        <a href="<?= $back_url ?>"
                            class="btn btn-secondary btn-lg-bold w-100">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>

                    <!-- Desktop: spaced row -->
                    <div class="d-none d-md-flex justify-content-between align-items-center">
                        <a href="<?= $back_url ?>" class="btn btn-secondary btn-lg-bold">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning btn-lg-bold" data-bs-toggle="modal"
                                data-bs-target="#assistModal">
                                <i class="bi bi-headset"></i> Assisted by CA
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg-bold">
                                Next <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Assisted Modal -->
    <div class="modal fade" id="assistModal" tabindex="-1" aria-labelledby="assistModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="assistModalLabel">Assisted by CA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Need help filling your details? Our CA can assist you end-to-end.
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-success">Request a Call</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        function attachEvents(block) {
            const toggleBtn = block.querySelector('.toggle-breakup');
            const toggleFields = block.querySelectorAll('.toggle-field');

            // Visible by default; toggle hide/show
            toggleBtn.addEventListener('click', function () {
                const willHide = !toggleFields[0].classList.contains('d-none');
                toggleFields.forEach(f => f.classList.toggle('d-none', willHide));
                this.setAttribute('aria-expanded', !willHide);
                this.innerHTML = '<i class="bi bi-layout-split me-1"></i> Salary Breakup';
            });

            const del = block.querySelector('.remove-salary');
            del.addEventListener('click', function () {
                block.remove();0.
                renumberCards();
                showHideDelete();
            });
        }

        function renumberCards() {
            const cards = document.querySelectorAll('#salaryWrapper .salary-card');
            cards.forEach((c, i) => {
                c.dataset.idx = i + 1;
                const badgeTxt = c.querySelector('.badge-text');
                if (badgeTxt) { badgeTxt.textContent = 'Salary Income #' + (i + 1); }
            });
        }

        function showHideDelete() {
            const cards = document.querySelectorAll('#salaryWrapper .salary-card');
            const many = cards.length > 1;
            cards.forEach(c => {
                const delBtn = c.querySelector('.remove-salary');
                if (delBtn) { delBtn.classList.toggle('d-none', !many); }
            });
        }

        document.getElementById('addSalary').addEventListener('click', function () {
            const wrapper = document.getElementById('salaryWrapper');
            const first = wrapper.querySelector('.salary-card');
            const clone = first.cloneNode(true);

            // reset inputs
            clone.querySelectorAll('input').forEach(i => i.value = '');

            // breakup fields visible by default
            clone.querySelectorAll('.toggle-field').forEach(f => f.classList.remove('d-none'));
            const tBtn = clone.querySelector('.toggle-breakup');
            if (tBtn) { tBtn.innerHTML = '<i class="bi bi-layout-split me-1"></i> Salary Breakup'; }

            wrapper.appendChild(clone);
            attachEvents(clone);
            bindSalaryCalculation(clone);
            renumberCards();
            showHideDelete();
        });

        // Attach events to all existing salary cards
        document.querySelectorAll('#salaryWrapper .salary-card').forEach(function(card) {
            attachEvents(card);
        });
        renumberCards();
        showHideDelete();

        
    const STANDARD_DEDUCTION_LIMIT = 75000;

    function numOnly(el) {
        el.value = el.value.replace(/[^0-9]/g, '');
        return el.value === '' ? 0 : parseInt(el.value, 10);
    }

    function bindSalaryCalculation(card) {
        const salary  = card.querySelector('input[name="salary_income[]"]');
        const perq    = card.querySelector('input[name="perquisites[]"]');
        const profit  = card.querySelector('input[name="profit_salary[]"]');
        const stdDed  = card.querySelector('input[name="standard_deduction[]"]');
        const output  = card.querySelector('.salary-total');

        if (!salary || !perq || !profit || !stdDed || !output) return;

        function recalc() {
            const s  = numOnly(salary);
            const p  = numOnly(perq);
            const pr = numOnly(profit);

            const total = s + p + pr;

            let deduction = STANDARD_DEDUCTION_LIMIT;
            let finalIncome = 0;

            if (total >= STANDARD_DEDUCTION_LIMIT) {
                finalIncome = total - STANDARD_DEDUCTION_LIMIT;
            } else {
                deduction = total;
                finalIncome = 0;
            }

            stdDed.value = deduction;
            output.innerHTML = '&#8377;' + finalIncome.toLocaleString('en-IN');
        }

        salary.addEventListener('input', recalc);
        perq.addEventListener('input', recalc);
        profit.addEventListener('input', recalc);

        // 🔥 Initial calculation
        recalc();
    }

    // Bind for existing salary cards
    document.querySelectorAll('.salary-card').forEach(card => {
        bindSalaryCalculation(card);
    });

    </script>