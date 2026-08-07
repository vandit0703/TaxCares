    <!-- Background + Stepper -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <section class="container itr-wizard-shell">
        <div class="wizard-container">
            <?php echo view('layout/itr_page_intro', [
                'icon' => 'bi-wallet2',
                'title' => 'Deduction',
                'subtitle' => 'Enter eligible deduction amounts. Totals are still computed from the same existing rules.',
            ]); ?>

            <?php echo view('layout/itr_error_summary'); ?>

            <!-- Note -->
            <div class="alert alert-info shadow-sm note-center" role="alert">
                <span class="note-strong">Note:</span> In case of <span class="fw-bold">New Tax Regime</span>,
                only deduction <span class="fw-bold">u/s 80CCD(2)</span> is allowed.
            </div>

            <form method="post" action="<?php echo site_url('itr-wizard/deduction/submit'); ?>" id="deductionForm">
                <?= csrf_field() ?>

                <div class="ded-card">
                    <div class="section-head">
                        <span class="sec-num">1</span>
                        <h6 class="section-title">NPS (Employer) & Other Deductions</h6>
                    </div>

                    <div class="row g-3">
                        <!-- 80CCD(2) -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">80CCD(2) - Deposited by Employer</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ded_80ccd2_employer" class="form-control" placeholder=""
                                    value="<?php echo isset($saved['ded_80ccd2_employer']) ? html_escape($saved['ded_80ccd2_employer']) : ''; ?>">
                            </div>
                        </div>

                        <!-- 80JJAA -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">80JJAA</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ded_80jjaa" class="form-control" placeholder=""
                                    value="<?php echo isset($saved['ded_80jjaa']) ? html_escape($saved['ded_80jjaa']) : ''; ?>">
                            </div>
                        </div>

                        <!-- Total (READ-ONLY + no cursor/selection) -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Total Deduction</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ded_total" class="form-control readonly-like" placeholder=""
                                    value="<?php echo isset($saved['ded_total']) ? html_escape($saved['ded_total']) : ''; ?>"
                                    readonly tabindex="-1" aria-readonly="true">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-3 itr-actions">
                    <!-- Mobile: stacked (Next → Assisted → Back) -->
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
                        <a href="<?= $back_url ?>"
                            class="btn btn-secondary btn-lg-bold">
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
                    Need help with your deductions? Our CA can assist you end-to-end.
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
        function onlyNumber(el) {
            el.value = el.value.replace(/[^0-9]/g, '');
            return el.value === '' ? 0 : parseInt(el.value, 10);
        }

        const ded80ccd2 = document.querySelector('input[name="ded_80ccd2_employer"]');
        const ded80jjaa = document.querySelector('input[name="ded_80jjaa"]');
        const dedTotal = document.querySelector('input[name="ded_total"]');

        function calculateDeduction() {
            const val1 = ded80ccd2 ? onlyNumber(ded80ccd2) : 0;
            const val2 = ded80jjaa ? onlyNumber(ded80jjaa) : 0;

            const total = val1 + val2;
            dedTotal.value = total;
        }

        if (ded80ccd2 && ded80jjaa) {
            ded80ccd2.addEventListener('input', calculateDeduction);
            ded80jjaa.addEventListener('input', calculateDeduction);

            // initial calculation (for session-filled values)
            calculateDeduction();
        }
    </script>