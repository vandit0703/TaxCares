    <!-- Background + Stepper -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <?php
        $saved = is_array($saved ?? null) ? $saved : [];
        $interestsHas = (string) ($saved['interests_has'] ?? '0');
        $dividendHas = (string) ($saved['dividend_has'] ?? '0');
        $otherHas = (string) ($saved['other_has'] ?? '0');
        $familyHas = (string) ($saved['family_has'] ?? '0');
        $exemptHas = (string) ($saved['exempt_has'] ?? '0');
    ?>

    <section class="container itr-wizard-shell">
        <div class="wizard-container">
            <?php echo view('layout/itr_page_intro', [
                'icon' => 'bi-cash-coin',
                'title' => 'Other Source of Income',
                'subtitle' => 'Capture interest, dividends, family pension, and other or exempt incomes with clearer conditional sections.',
            ]); ?>

            <?php echo view('layout/itr_error_summary'); ?>

            <form method="post" action="<?php echo site_url('itr-wizard/other-income/submit'); ?>" id="otherIncomeForm">
                <?= csrf_field() ?>

                <!-- 1) Interest Income -->
                <div class="oi-card">
                    <div class="card-header">
                        <div class="section-head">
                            <span class="sec-num">1</span>
                            <h6 class="section-title"><i class="bi bi-piggy-bank"></i> Earning Income from Interests
                            </h6>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="question-line"><i class="bi bi-question-circle qi"></i>Are you earning
                                    income from interests?</div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="interests_has" id="interests_no"
                                        value="0" <?= $interestsHas !== '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-danger btn-choice" for="interests_no">
                                        <i class="bi bi-x-circle-fill"></i> No
                                    </label>

                                    <input type="radio" class="btn-check" name="interests_has" id="interests_yes"
                                        value="1" <?= $interestsHas === '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-success btn-choice" for="interests_yes">
                                        <i class="bi bi-check-circle-fill"></i> Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="interestsFields">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Savings Bank Interest</label>
                                    <div class="input-icon">
                                        <i class="bi bi-bank2"></i>
                                        <input type="text" name="interests_savings" class="form-control"
                                            placeholder="e.g., 12000"
                                            value="<?= esc($saved['interests_savings'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Income Tax Refund Interest</label>
                                    <div class="input-icon">
                                        <i class="bi bi-receipt"></i>
                                        <input type="text" name="interests_refund" class="form-control"
                                            placeholder="e.g., 1500"
                                            value="<?= esc($saved['interests_refund'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Fixed Deposit Interest</label>
                                    <div class="input-icon">
                                        <i class="bi bi-safe2"></i>
                                        <input type="text" name="interests_fd" class="form-control"
                                            placeholder="e.g., 40000"
                                            value="<?= esc($saved['interests_fd'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2) Dividend Income -->
                <div class="oi-card">
                    <div class="card-header">
                        <div class="section-head">
                            <span class="sec-num">2</span>
                            <h6 class="section-title"><i class="bi bi-graph-up-arrow"></i> Dividend Income</h6>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="question-line"><i class="bi bi-question-circle qi"></i>Do you have Dividend
                                    Income?</div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="dividend_has" id="dividend_no" value="0"
                                        <?= $dividendHas !== '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-danger btn-choice" for="dividend_no">
                                        <i class="bi bi-x-circle-fill"></i> No
                                    </label>

                                    <input type="radio" class="btn-check" name="dividend_has" id="dividend_yes"
                                        value="1" <?= $dividendHas === '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-success btn-choice" for="dividend_yes">
                                        <i class="bi bi-check-circle-fill"></i> Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="dividendFields">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light fw-semibold">
                                    Please provide Quarterly breakup of Dividend Income
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Up to 15-Jun</label>
                                            <div class="input-icon">
                                                <i class="bi bi-calendar-event"></i>
                                                <input type="text" name="div_q1_upto_15jun" class="form-control"
                                                    placeholder="e.g., 5000"
                                                    value="<?= esc($saved['div_q1_upto_15jun'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">From 16-Jun to 15-Sep</label>
                                            <div class="input-icon">
                                                <i class="bi bi-calendar-event"></i>
                                                <input type="text" name="div_q2_16jun_15sep" class="form-control"
                                                    placeholder="e.g., 7000"
                                                    value="<?= esc($saved['div_q2_16jun_15sep'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">From 16-Sep to 15-Dec</label>
                                            <div class="input-icon">
                                                <i class="bi bi-calendar-event"></i>
                                                <input type="text" name="div_q3_16sep_15dec" class="form-control"
                                                    placeholder="e.g., 6500"
                                                    value="<?= esc($saved['div_q3_16sep_15dec'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">From 16-Dec to 15-Mar</label>
                                            <div class="input-icon">
                                                <i class="bi bi-calendar-event"></i>
                                                <input type="text" name="div_q4_16dec_15mar" class="form-control"
                                                    placeholder="e.g., 8000"
                                                    value="<?= esc($saved['div_q4_16dec_15mar'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">From 16-Mar to 31-Mar</label>
                                            <div class="input-icon">
                                                <i class="bi bi-calendar-event"></i>
                                                <input type="text" name="div_q5_16mar_31mar" class="form-control"
                                                    placeholder="e.g., 2000"
                                                    value="<?= esc($saved['div_q5_16mar_31mar'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3) Other Income -->
                <div class="oi-card">
                    <div class="card-header">
                        <div class="section-head">
                            <span class="sec-num">3</span>
                            <h6 class="section-title"><i class="bi bi-cash-stack"></i> Other Income</h6>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="question-line"><i class="bi bi-question-circle qi"></i>Any Other Income?
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="other_has" id="other_no" value="0"
                                        <?= $otherHas !== '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-danger btn-choice" for="other_no">
                                        <i class="bi bi-x-circle-fill"></i> No
                                    </label>

                                    <input type="radio" class="btn-check" name="other_has" id="other_yes" value="1" <?= $otherHas === '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-success btn-choice" for="other_yes">
                                        <i class="bi bi-check-circle-fill"></i> Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="otherFields">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Other Income Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="other_amount" class="form-control"
                                            placeholder="e.g., 10000"
                                            value="<?= esc($saved['other_amount'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4) Family Pension -->
                <div class="oi-card">
                    <div class="card-header">
                        <div class="section-head">
                            <span class="sec-num">4</span>
                            <h6 class="section-title"><i class="bi bi-heart-pulse-fill"></i> Family Pension Income</h6>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="question-line"><i class="bi bi-question-circle qi"></i>Do you have any
                                    family pension income?</div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="family_has" id="family_no" value="0"
                                        <?= $familyHas !== '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-danger btn-choice" for="family_no">
                                        <i class="bi bi-x-circle-fill"></i> No
                                    </label>

                                    <input type="radio" class="btn-check" name="family_has" id="family_yes" value="1" <?= $familyHas === '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-success btn-choice" for="family_yes">
                                        <i class="bi bi-check-circle-fill"></i> Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="familyFields">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Family Pension Received</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="family_pension_received" class="form-control"
                                            placeholder="e.g., 180000"
                                            value="<?= esc($saved['family_pension_received'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Deduction u/s 57(iia)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="family_deduction_57iia" class="form-control"
                                            placeholder="e.g., 15000"
                                            value="<?= esc($saved['family_deduction_57iia'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Net Family Pension</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="family_net_pension" class="form-control"
                                            placeholder="e.g., 165000"
                                            value="<?= esc($saved['family_net_pension'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5) Exempt Income -->
                <div class="oi-card">
                    <div class="card-header">
                        <div class="section-head">
                            <span class="sec-num">5</span>
                            <h6 class="section-title"><i class="bi bi-shield-check"></i> Exempt Income: For Reporting
                                Purpose</h6>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="question-line"><i class="bi bi-question-circle qi"></i>Do you have any other
                                    exempt income?</div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="exempt_has" id="exempt_no" value="0"
                                        <?= $exemptHas !== '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-danger btn-choice" for="exempt_no">
                                        <i class="bi bi-x-circle-fill"></i> No
                                    </label>

                                    <input type="radio" class="btn-check" name="exempt_has" id="exempt_yes" value="1" <?= $exemptHas === '1' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-success btn-choice" for="exempt_yes">
                                        <i class="bi bi-check-circle-fill"></i> Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="exemptFields">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Exempt Income Type</label>
                                    <div class="input-icon">
                                        <i class="bi bi-list-check"></i>
                                        <select name="exempt_type" class="form-select">
                                            <option value="" <?= empty($saved['exempt_type']) ? 'selected' : '' ?>>Please Select</option>
                                            <option value="AGRI" <?= ($saved['exempt_type'] ?? '') === 'AGRI' ? 'selected' : '' ?>>Agriculture Income</option>
                                            <option value="10(10BC)" <?= ($saved['exempt_type'] ?? '') === '10(10BC)' ? 'selected' : '' ?>>Compensation from Central/State Govt. for Disaster
                                            </option>
                                            <option value="10(10D)" <?= ($saved['exempt_type'] ?? '') === '10(10D)' ? 'selected' : '' ?>>Life Insurance Policy Proceeds</option>
                                            <option value="10(11)" <?= ($saved['exempt_type'] ?? '') === '10(11)' ? 'selected' : '' ?>>Statutory Provident Fund</option>
                                            <option value="10(12)" <?= ($saved['exempt_type'] ?? '') === '10(12)' ? 'selected' : '' ?>>Recognised Provident Fund</option>
                                            <option value="10(12C)" <?= ($saved['exempt_type'] ?? '') === '10(12C)' ? 'selected' : '' ?>>Agniveer Corpus Fund Payment</option>
                                            <option value="10(13)" <?= ($saved['exempt_type'] ?? '') === '10(13)' ? 'selected' : '' ?>>Approved Superannuation Fund</option>
                                            <option value="10(16)" <?= ($saved['exempt_type'] ?? '') === '10(16)' ? 'selected' : '' ?>>Education Scholarships</option>
                                            <option value="10(17)" <?= ($saved['exempt_type'] ?? '') === '10(17)' ? 'selected' : '' ?>>MP/MLA/MLC Allowance</option>
                                            <option value="10(17A)" <?= ($saved['exempt_type'] ?? '') === '10(17A)' ? 'selected' : '' ?>>Government Award</option>
                                            <option value="10(18)" <?= ($saved['exempt_type'] ?? '') === '10(18)' ? 'selected' : '' ?>>Param Vir Chakra Pension</option>
                                            <option value="DMDP" <?= ($saved['exempt_type'] ?? '') === 'DMDP' ? 'selected' : '' ?>>Defense Medical Disability Pension</option>
                                            <option value="10(19)" <?= ($saved['exempt_type'] ?? '') === '10(19)' ? 'selected' : '' ?>>Armed Forces Family Pension (Death in Duty)</option>
                                            <option value="10(26)" <?= ($saved['exempt_type'] ?? '') === '10(26)' ? 'selected' : '' ?>>Section 10(26) Income</option>
                                            <option value="10(26AAA)" <?= ($saved['exempt_type'] ?? '') === '10(26AAA)' ? 'selected' : '' ?>>Section 10(26AAA) Income</option>
                                            <option value="OTH" <?= ($saved['exempt_type'] ?? '') === 'OTH' ? 'selected' : '' ?>>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="exempt_amount" class="form-control"
                                            placeholder="e.g., 30000"
                                            value="<?= esc($saved['exempt_amount'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-4">
                    <!-- Mobile: Next → Assisted → Back -->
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
                    Need help with Other Income details? Our CA can assist you end-to-end.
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
        (function () {
            function bindYesNo(yesId, noId, wrapId) {
                var yes = document.getElementById(yesId);
                var no = document.getElementById(noId);
                var wrap = document.getElementById(wrapId);
                function apply() {
                    var show = document.getElementById(yesId)?.checked === true;
                    if (wrap) wrap.classList.toggle('d-none', !show);
                }
                yes && yes.addEventListener('change', apply);
                no && no.addEventListener('change', apply);
                apply(); // initialize (defaults are "No" = hidden)
            }

            bindYesNo('interests_yes', 'interests_no', 'interestsFields');
            bindYesNo('dividend_yes', 'dividend_no', 'dividendFields');
            bindYesNo('other_yes', 'other_no', 'otherFields');
            bindYesNo('family_yes', 'family_no', 'familyFields');
            bindYesNo('exempt_yes', 'exempt_no', 'exemptFields');
        })();
    </script>