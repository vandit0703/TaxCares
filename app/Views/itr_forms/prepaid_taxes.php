    <!-- Background + Stepper -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <?php $savedJson = json_encode($saved ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

    <section class="container itr-wizard-shell">
        <div class="wizard-container">
            <?php echo view('layout/itr_page_intro', [
                'icon' => 'bi-cash-coin',
                'title' => 'Prepaid Taxes',
                'subtitle' => 'Review advance tax, self-assessment tax, and TDS sections with clearer conditional disclosures.',
            ]); ?>

            <?php echo view('layout/itr_error_summary'); ?>

            <form method="post" action="<?php echo site_url('itr-wizard/prepaid-taxes/submit'); ?>"
                id="prepaidTaxesForm">
                <?= csrf_field() ?>

                <!-- ===== SECTION 1 ===== -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <div class="section-head">
                            <span class="sec-num">1</span>
                            <h6 class="section-title">Advance Tax and Self Assessment Tax Payment</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="q-text">
                                    Add details of any tax paid directly to the government via Challan 280
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <!-- No (default) -->
                                    <input type="radio" class="btn-check" name="sec1_has" id="sec1_no" value="0"
                                        checked>
                                    <label class="btn btn-outline-danger btn-choice" for="sec1_no">
                                        <i class="bi bi-x-circle-fill me-1"></i>No
                                    </label>

                                    <input type="radio" class="btn-check" name="sec1_has" id="sec1_yes" value="1">
                                    <label class="btn btn-outline-success btn-choice" for="sec1_yes">
                                        <i class="bi bi-check-circle-fill me-1"></i>Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="sec1Fields">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">BSR Code</label>
                                    <div class="input-icon">
                                        <i class="bi bi-hash"></i>
                                        <input type="text" name="sec1_bsr" class="form-control"
                                            placeholder="e.g., 1234567">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Date of Challan</label>
                                    <div class="input-icon">
                                        <i class="bi bi-calendar2"></i>
                                        <input type="text" name="sec1_date" class="form-control date-dmy"
                                            placeholder="DD/MM/YYYY" maxlength="10">
                                    </div>
                                    <div class="form-text">Format: DD/MM/YYYY</div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Challan No.</label>
                                    <div class="input-icon">
                                        <i class="bi bi-receipt"></i>
                                        <input type="text" name="sec1_challan_no" class="form-control"
                                            placeholder="e.g., 00001">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tax Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec1_tax_amt" class="form-control"
                                            placeholder="e.g., 25000">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== SECTION 2 ===== -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <div class="section-head">
                            <span class="sec-num">2</span>
                            <h6 class="section-title">Details of payments of tax on updated return u/s 140B</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="q-text">When tax paid for ITR U, details of tax paid will be added here.
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="sec2_has" id="sec2_no" value="0"
                                        checked>
                                    <label class="btn btn-outline-danger btn-choice" for="sec2_no">
                                        <i class="bi bi-x-circle-fill me-1"></i>No
                                    </label>

                                    <input type="radio" class="btn-check" name="sec2_has" id="sec2_yes" value="1">
                                    <label class="btn btn-outline-success btn-choice" for="sec2_yes">
                                        <i class="bi bi-check-circle-fill me-1"></i>Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="sec2Fields">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">BSR Code</label>
                                    <div class="input-icon">
                                        <i class="bi bi-hash"></i>
                                        <input type="text" name="sec2_bsr" class="form-control"
                                            placeholder="e.g., 1234567">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Date of Challan</label>
                                    <div class="input-icon">
                                        <i class="bi bi-calendar2"></i>
                                        <input type="text" name="sec2_date" class="form-control date-dmy"
                                            placeholder="DD/MM/YYYY" maxlength="10">
                                    </div>
                                    <div class="form-text">Format: DD/MM/YYYY</div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Challan No.</label>
                                    <div class="input-icon">
                                        <i class="bi bi-receipt"></i>
                                        <input type="text" name="sec2_challan_no" class="form-control"
                                            placeholder="e.g., 00001">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tax Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec2_tax_amt" class="form-control"
                                            placeholder="e.g., 25000">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== SECTION 3 ===== -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <div class="section-head">
                            <span class="sec-num">3</span>
                            <h6 class="section-title">Details of TDS Paid on Other Than Salary</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="q-text">
                                    If you've had TDS deducted on any source of income except salary (interest, rent,
                                    etc.), enter details here. Refer to your TDS certificate or 26AS.
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="sec3_has" id="sec3_no" value="0"
                                        checked>
                                    <label class="btn btn-outline-danger btn-choice" for="sec3_no">
                                        <i class="bi bi-x-circle-fill me-1"></i>No
                                    </label>

                                    <input type="radio" class="btn-check" name="sec3_has" id="sec3_yes" value="1">
                                    <label class="btn btn-outline-success btn-choice" for="sec3_yes">
                                        <i class="bi bi-check-circle-fill me-1"></i>Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="sec3Fields">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Name of Deductor</label>
                                    <div class="input-icon">
                                        <i class="bi bi-person-badge"></i>
                                        <input type="text" name="sec3_name" class="form-control"
                                            placeholder="e.g., ABC Ltd.">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">TAN of Deductor</label>
                                    <div class="input-icon">
                                        <i class="bi bi-upc"></i>
                                        <input type="text" name="sec3_tan" class="form-control"
                                            placeholder="e.g., DELA12345B">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Amount on which TDS Deducted</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec3_amt_on_which_tds" class="form-control"
                                            placeholder="e.g., 100000">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total TDS Deducted</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec3_tds_total" class="form-control"
                                            placeholder="e.g., 10000">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Head of Income</label>
                                    <div class="input-icon">
                                        <i class="bi bi-ui-checks-grid"></i>
                                        <select name="sec3_head" class="form-select">
                                            <option value="">Please Select</option>
                                            <option>Income from Business and Profession</option>
                                            <option>Income from House Property</option>
                                            <option>Income from Other Sources</option>
                                            <option>Exempt Income</option>
                                            <option>Not Applicable(only for TDS u/s 194N)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== SECTION 4 ===== -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <div class="section-head">
                            <span class="sec-num">4</span>
                            <h6 class="section-title">Details of TDS Paid on Rental Income</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="q-text">
                                    If you received rent &gt; ₹50,000 per month, enter TDS on rent deducted by tenant
                                    u/s 194IB. Also in 26AS.
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="sec4_has" id="sec4_no" value="0"
                                        checked>
                                    <label class="btn btn-outline-danger btn-choice" for="sec4_no">
                                        <i class="bi bi-x-circle-fill me-1"></i>No
                                    </label>

                                    <input type="radio" class="btn-check" name="sec4_has" id="sec4_yes" value="1">
                                    <label class="btn btn-outline-success btn-choice" for="sec4_yes">
                                        <i class="bi bi-check-circle-fill me-1"></i>Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="sec4Fields">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Name of Deductor</label>
                                    <div class="input-icon">
                                        <i class="bi bi-person-badge"></i>
                                        <input type="text" name="sec4_name" class="form-control"
                                            placeholder="e.g., Tenant Name">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">PAN of Deductor</label>
                                    <div class="input-icon">
                                        <i class="bi bi-upc-scan"></i>
                                        <input type="text" name="sec4_pan" class="form-control"
                                            placeholder="e.g., AAAAA1234A">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Amount on which TDS Deducted</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec4_amt_on_which_tds" class="form-control"
                                            placeholder="e.g., 600000">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total TDS Deducted</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec4_tds_total" class="form-control"
                                            placeholder="e.g., 60000">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Head of Income</label>
                                    <div class="input-icon">
                                        <i class="bi bi-ui-checks-grid"></i>
                                        <select name="sec4_head" class="form-select">
                                            <option value="">Please Select</option>
                                            <option>Income from House Property</option>
                                            <option>Income from Business and Profession</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== SECTION 5 ===== -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <div class="section-head">
                            <span class="sec-num">5</span>
                            <h6 class="section-title">Details of Tax Collected at Source</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="q-text">
                                    If seller collected TCS from you on specified goods, enter here. Also visible in
                                    Form 26AS.
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="sec5_has" id="sec5_no" value="0"
                                        checked>
                                    <label class="btn btn-outline-danger btn-choice" for="sec5_no">
                                        <i class="bi bi-x-circle-fill me-1"></i>No
                                    </label>

                                    <input type="radio" class="btn-check" name="sec5_has" id="sec5_yes" value="1">
                                    <label class="btn btn-outline-success btn-choice" for="sec5_yes">
                                        <i class="bi bi-check-circle-fill me-1"></i>Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="sec5Fields">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Name of Collector</label>
                                    <div class="input-icon">
                                        <i class="bi bi-person-badge"></i>
                                        <input type="text" name="sec5_name" class="form-control"
                                            placeholder="e.g., ABC Stores">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">TAN of Collector</label>
                                    <div class="input-icon">
                                        <i class="bi bi-upc"></i>
                                        <input type="text" name="sec5_tan" class="form-control"
                                            placeholder="e.g., DELA12345B">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Amount on which TCS Collected</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec5_amt_on_which_tcs" class="form-control"
                                            placeholder="e.g., 100000">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total TCS Collected</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="sec5_tcs_total" class="form-control"
                                            placeholder="e.g., 10000">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-4">
                    <!-- Mobile: stacked -->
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

                    <!-- Desktop row -->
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
                    Need help with prepaid tax details? Our CA can assist you end-to-end.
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
            var savedData = <?= $savedJson ?: '{}' ?> || {};

            function setFieldValue(name, value) {
                var field = document.querySelector('[name="' + name + '"]');
                if (field) {
                    field.value = value ?? '';
                }
            }

            function setRadioValue(name, value, fallback) {
                var normalized = String(value ?? fallback);
                var field = document.querySelector('input[name="' + name + '"][value="' + normalized + '"]');
                if (field) {
                    field.checked = true;
                }
            }

            function hydrateSavedState() {
                setRadioValue('sec1_has', savedData.sec1_has, '0');
                setRadioValue('sec2_has', savedData.sec2_has, '0');
                setRadioValue('sec3_has', savedData.sec3_has, '0');
                setRadioValue('sec4_has', savedData.sec4_has, '0');
                setRadioValue('sec5_has', savedData.sec5_has, '0');

                [
                    'sec1_bsr', 'sec1_date', 'sec1_challan_no', 'sec1_tax_amt',
                    'sec2_bsr', 'sec2_date', 'sec2_challan_no', 'sec2_tax_amt',
                    'sec3_name', 'sec3_tan', 'sec3_amt_on_which_tds', 'sec3_tds_total', 'sec3_head',
                    'sec4_name', 'sec4_pan', 'sec4_amt_on_which_tds', 'sec4_tds_total', 'sec4_head',
                    'sec5_name', 'sec5_tan', 'sec5_amt_on_which_tcs', 'sec5_tcs_total'
                ].forEach(function (fieldName) {
                    setFieldValue(fieldName, savedData[fieldName] ?? '');
                });
            }

            hydrateSavedState();

            // Bind Yes/No -> show/hide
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
                apply();
            }
            bindYesNo('sec1_yes', 'sec1_no', 'sec1Fields');
            bindYesNo('sec2_yes', 'sec2_no', 'sec2Fields');
            bindYesNo('sec3_yes', 'sec3_no', 'sec3Fields');
            bindYesNo('sec4_yes', 'sec4_no', 'sec4Fields');
            bindYesNo('sec5_yes', 'sec5_no', 'sec5Fields');
        })();
    </script>