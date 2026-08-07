    <!-- Background + Stepper (unchanged includes) -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <?php $savedJson = json_encode($saved ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

    <section class="container itr-wizard-shell">
        <div class="wizard-container">
            <?php echo view('layout/itr_page_intro', [
                'icon' => 'bi-file-earmark-text',
                'title' => 'Extra Details',
                'subtitle' => 'Review filing and disclosure details, brought-forward losses, and unlisted shares with better tab clarity.',
                'chips' => ['Filing & disclosure', 'Loss carry forward', 'Unlisted shares'],
            ]); ?>

            <?php echo view('layout/itr_error_summary'); ?>

            <form method="post" action="<?php echo site_url('itr-wizard/extra-details/submit'); ?>"
                id="extraDetailsForm">
                <?= csrf_field() ?>

                <!-- Tabs (custom pills; panel IDs unchanged) -->
                <div class="nav-custom-pills" id="extraTabs" role="tablist">
                    <button type="button" role="tab" class="nav-link active fw-semibold" data-target="#filingTab"
                        aria-controls="filingTab" aria-selected="true">
                        <i class="bi bi-file-earmark-text"></i> Filing & Disclosure
                    </button>
                    <button type="button" role="tab" class="nav-link fw-semibold" data-target="#bflTab" aria-controls="bflTab"
                        aria-selected="false">
                        <i class="bi bi-arrow-counterclockwise"></i> Brought Forward Losses
                    </button>
                    <button type="button" role="tab" class="nav-link fw-semibold" data-target="#unlistedTab"
                        aria-controls="unlistedTab" aria-selected="false">
                        <i class="bi bi-graph-up-arrow"></i> Unlisted Shares
                    </button>
                </div>

                <div class="tab-content" id="extraTabsContent">
                    <!-- ================= TAB 1: Filing & Disclosure ================= -->
                    <div class="tab-pane show" id="filingTab" role="tabpanel" aria-labelledby="filing-tab">
                        <div class="card border-0 mb-4">
                            <div class="card-body p-0">
                                <div class="section-head">
                                    <div class="sec-num">1</div>
                                    <div class="sec-icon" aria-hidden="true"><i class="bi bi-ui-checks-grid"></i></div>
                                    <h3 class="section-title">Return Filing Details</h3>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Return Filing Type</label>
                                        <div class="input-icon">
                                            <i class="bi bi-ui-checks-grid"></i>
                                            <select name="return_filing_type" class="form-select">
                                                <option value="">Please Select</option>
                                                <option>Original</option>
                                                <option>Revised</option>
                                                <option>Updated u/s 139(8A)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Seventh Proviso to 139(1) -->
                        <div class="card border-0 mb-4">
                            <div class="card-body p-0">
                                <div class="section-head">
                                    <div class="sec-num">2</div>
                                    <div class="sec-icon" aria-hidden="true"><i class="bi bi-shield-check"></i></div>
                                    <h3 class="section-title">Seventh Proviso to Section 139(1)</h3>
                                </div>

                                <div class="row align-items-center g-3">
                                    <div class="col-md-7">
                                        <div class="text-muted">Are you filing under Seventh Proviso to Section 139(1)?
                                        </div>
                                    </div>
                                    <div class="col-md-5 text-md-end">
                                        <div class="d-flex gap-2 justify-content-md-end">
                                            <!-- No first (default) -->
                                            <input type="radio" class="btn-check" name="sp139_has" id="sp139_no"
                                                value="0" checked>
                                            <label class="btn btn-outline-danger btn-choice" for="sp139_no">
                                                <i class="bi bi-x-circle-fill me-1"></i>No
                                            </label>

                                            <input type="radio" class="btn-check" name="sp139_has" id="sp139_yes"
                                                value="1">
                                            <label class="btn btn-outline-success btn-choice" for="sp139_yes">
                                                <i class="bi bi-check-circle-fill me-1"></i>Yes
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 d-none" id="sp139Fields">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Business Turnover</label>
                                            <div class="input-group">
                                                <span class="input-group-text">&#8377;</span>
                                                <input type="text" name="sp139_turnover" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">TDS/TCS Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-text">&#8377;</span>
                                                <input type="text" name="sp139_tdstcs" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Savings Account Deposits</label>
                                            <div class="input-group">
                                                <span class="input-group-text">&#8377;</span>
                                                <input type="text" name="sp139_savings" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Residence & Foreign assets -->
                        <div class="card border-0 mb-2">
                            <div class="card-body p-0">
                                <div class="section-head">
                                    <div class="sec-num">3</div>
                                    <div class="sec-icon" aria-hidden="true"><i class="bi bi-globe2"></i></div>
                                    <h3 class="section-title">Residence & Foreign Disclosures</h3>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Residential Status</label>
                                        <div class="input-icon">
                                            <i class="bi bi-person-badge"></i>
                                            <select name="residential_status" class="form-select">
                                                <option value="">Please Select</option>
                                                <option>Resident</option><!-- capitalization corrected -->
                                                <option>Non Resident India (NRI)</option>
                                                <option>Resident System: but not ordinary Resident</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-none">
                                        <label class="form-label fw-semibold">Duration of Stay in India (days)</label>
                                        <div class="input-icon">
                                            <i class="bi bi-calendar3"></i>
                                            <input type="text" name="stay_days" class="form-control"
                                                placeholder="e.g., 182">
                                        </div>
                                    </div>
                                </div>

                                <div class="row align-items-center g-3 mt-1">
                                    <div class="col-md-7">
                                        <div class="text-muted">Do you have any assets, signing authority, or income
                                            from sources outside India?</div>
                                    </div>
                                    <div class="col-md-5 text-md-end">
                                        <div class="d-flex gap-2 justify-content-md-end">
                                            <input type="radio" class="btn-check" name="foreign_has" id="foreign_no"
                                                value="0" checked>
                                            <label class="btn btn-outline-danger btn-choice" for="foreign_no">
                                                <i class="bi bi-x-circle-fill me-1"></i>No
                                            </label>

                                            <input type="radio" class="btn-check" name="foreign_has" id="foreign_yes"
                                                value="1">
                                            <label class="btn btn-outline-success btn-choice" for="foreign_yes">
                                                <i class="bi bi-check-circle-fill me-1"></i>Yes
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 d-none" id="foreignWrap">
                                    <div class="alert alert-warning d-flex align-items-center justify-content-between">
                                        <div><i class="bi bi-exclamation-triangle-fill me-2"></i>Foreign asset/income
                                            reporting is complex. Consider getting help.</div>
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#foreignModal">
                                            <i class="bi bi-headset"></i> Assisted by CA
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- /tab 1 -->

                    <!-- ================= TAB 2: Brought Forward Losses ================= -->
                    <div class="tab-pane" id="bflTab" role="tabpanel" aria-labelledby="bfl-tab">
                        <div class="section-head">
                            <div class="sec-num">1</div>
                            <div class="sec-icon" aria-hidden="true"><i class="bi bi-arrow-counterclockwise"></i></div>
                            <h3 class="section-title">Brought Forward Losses</h3>
                        </div>

                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="text-muted">Have you incurred losses in previous years?</div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="bfl_has" id="bfl_no" value="0" checked>
                                    <label class="btn btn-outline-danger btn-choice" for="bfl_no">
                                        <i class="bi bi-x-circle-fill me-1"></i>No
                                    </label>

                                    <input type="radio" class="btn-check" name="bfl_has" id="bfl_yes" value="1">
                                    <label class="btn btn-outline-success btn-choice" for="bfl_yes">
                                        <i class="bi bi-check-circle-fill me-1"></i>Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="bflWrap">
                            <!-- Repeatable list -->
                            <div id="lossList" class="vstack gap-3"></div>

                            <!-- Add button BELOW list, right-aligned -->
                            <div class="d-flex justify-content-end mt-2">
                                <button type="button" class="btn btn-success btn-sm" id="addLossBtn">
                                    <i class="bi bi-plus-circle me-1"></i>Add Loss
                                </button>
                            </div>
                        </div>
                    </div><!-- /tab 2 -->

                    <!-- ================= TAB 3: Unlisted Shares ================= -->
                    <div class="tab-pane" id="unlistedTab" role="tabpanel" aria-labelledby="unlisted-tab">
                        <div class="section-head">
                            <div class="sec-num">1</div>
                            <div class="sec-icon" aria-hidden="true"><i class="bi bi-graph-up-arrow"></i></div>
                            <h3 class="section-title">Unlisted Shares</h3>
                        </div>

                        <div class="row align-items-center g-2">
                            <div class="col-md-7">
                                <div class="text-muted">Do you own shares in unlisted companies?</div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <input type="radio" class="btn-check" name="unlisted_has" id="unlisted_no" value="0"
                                        checked>
                                    <label class="btn btn-outline-danger btn-choice" for="unlisted_no">
                                        <i class="bi bi-x-circle-fill me-1"></i>No
                                    </label>

                                    <input type="radio" class="btn-check" name="unlisted_has" id="unlisted_yes"
                                        value="1">
                                    <label class="btn btn-outline-success btn-choice" for="unlisted_yes">
                                        <i class="bi bi-check-circle-fill me-1"></i>Yes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-none" id="unlistedWrap">
                            <!-- Repeatable list -->
                            <div id="unlistedList" class="vstack gap-3"></div>

                            <!-- Add button BELOW list, right-aligned -->
                            <div class="d-flex justify-content-end mt-2">
                                <button type="button" class="btn btn-success btn-sm" id="addUnlistedBtn">
                                    <i class="bi bi-plus-circle me-1"></i>Add Unlisted Shares
                                </button>
                            </div>
                        </div>
                    </div><!-- /tab 3 -->
                </div><!-- /.tab-content -->

                <!-- Actions -->
                <div class="mt-4">
                    <!-- Mobile stacked -->
                    <div class="d-grid gap-2 d-md-none form-footer-mobile">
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
                    <div class="d-none d-md-flex form-footer-desktop">
                        <a href="<?= $back_url ?>"
                            class="btn btn-secondary btn-lg-bold">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <div class="right-actions">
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

    <!-- Assisted Modal (generic) -->
    <div class="modal fade" id="assistModal" tabindex="-1" aria-labelledby="assistModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="assistModalLabel">Assisted by CA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Need help completing Extra Details? Our CA can assist you end-to-end.
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-success"><i class="bi bi-telephone"></i> Request a Call</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Foreign Assets Modal -->
    <div class="modal fade" id="foreignModal" tabindex="-1" aria-labelledby="foreignModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="foreignModalLabel"><i class="bi bi-globe2 me-2"></i>Foreign Assets / Income</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Reporting of foreign assets/income can be intricate and penalties apply for errors. We recommend
                    proceeding with expert assistance.
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left"></i> Back to Form
                    </a>
                    <a href="#" class="btn btn-success">
                        <i class="bi bi-headset"></i> Assisted by CA
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Templates with badge icons (auto-renumber targets kept inside [data-badge-text]) -->
    <template id="lossItemTemplate">
        <div class="repeat-card border rounded p-3" data-badge-prefix="Losses">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="form-badge">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span data-badge-text>Losses #1</span>
                </span>
                <button type="button" class="btn btn-danger btn-sm" data-action="delete-card">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filing Date</label>
                    <div class="input-icon">
                        <i class="bi bi-calendar3"></i>
                        <input type="text" name="bfl_filing_date[]" class="form-control date-dmy" placeholder="DD/MM/YYYY" maxlength="10">
                    </div>
                    <div class="form-text">Format: DD/MM/YYYY</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">House/Property Loss</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="bfl_house_loss[]" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Short-Term Capital Loss</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="bfl_stcl[]" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Long-Term Capital Loss</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="bfl_ltcl[]" class="form-control">
                    </div>
                </div>
            </div>
        </div>
    </template>

    <template id="unlistedItemTemplate">
        <div class="repeat-card border rounded p-3" data-badge-prefix="Unlisted Share">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="form-badge">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span data-badge-text>Unlisted Share #1</span>
                </span>
                <button type="button" class="btn btn-danger btn-sm" data-action="delete-card">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Company Name</label>
                    <div class="input-icon">
                        <i class="bi bi-buildings"></i>
                        <input type="text" name="ul_company_name[]" class="form-control"
                            placeholder="e.g., ABC Pvt Ltd">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">PAN of Company (optional)</label>
                    <div class="input-icon">
                        <i class="bi bi-credit-card-2-front"></i>
                        <input type="text" name="ul_company_pan[]" class="form-control" placeholder="e.g., AAAAA1234A">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Company Type</label>
                    <div class="input-icon">
                        <i class="bi bi-diagram-3"></i>
                        <select name="ul_company_type[]" class="form-select">
                            <option value="">Please Select</option>
                            <option>Domestic</option>
                            <option>Foreign</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Opening Balance - Number of Shares</label>
                    <div class="input-icon">
                        <i class="bi bi-hash"></i>
                        <input type="text" name="ul_open_num[]" class="form-control" placeholder="e.g., 1000">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Opening Balance - Cost of Acquisition</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="ul_open_cost[]" class="form-control">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Shares Acquired - Number of Shares</label>
                    <div class="input-icon">
                        <i class="bi bi-hash"></i>
                        <input type="text" name="ul_acq_num[]" class="form-control" placeholder="e.g., 200">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Shares Acquired - Purchase Date</label>
                    <div class="input-icon">
                        <i class="bi bi-calendar3"></i>
                        <input type="text" name="ul_acq_date[]" class="form-control date-dmy" placeholder="DD/MM/YYYY" maxlength="10">
                    </div>
                    <div class="form-text">Format: DD/MM/YYYY</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Shares Acquired - Face Value</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="ul_acq_face[]" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Shares Acquired - Purchase Price</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="ul_acq_price[]" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Shares Acquired - Issue Price</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="ul_acq_issue[]" class="form-control">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Shares Transferred - Number of Shares</label>
                    <div class="input-icon">
                        <i class="bi bi-hash"></i>
                        <input type="text" name="ul_trf_num[]" class="form-control" placeholder="e.g., 50">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Shares Transferred - Sale Consideration</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="ul_trf_sales[]" class="form-control">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Closing Balance - Number of Shares</label>
                    <div class="input-icon">
                        <i class="bi bi-hash"></i>
                        <input type="text" name="ul_close_num[]" class="form-control" placeholder="e.g., 1150">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Closing Balance - Cost of Acquisition</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input type="text" name="ul_close_cost[]" class="form-control">
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- JS -->
    <script>
        const savedData = <?= $savedJson ?: '{}' ?> || {};

        // Yes/No → show/hide wrapper
        function bindYesNo(yesId, noId, wrapId) {
            const yes = document.getElementById(yesId), no = document.getElementById(noId), wrap = document.getElementById(wrapId);
            function apply() { wrap && wrap.classList.toggle('d-none', !(yes && yes.checked)); }
            yes && yes.addEventListener('change', apply);
            no && no.addEventListener('change', apply);
            apply();
        }

        // Repeaters
        function renumberCards(container) {
            container.querySelectorAll('.repeat-card').forEach((card, i) => {
                const b = card.querySelector('[data-badge-text]');
                const prefix = card.getAttribute('data-badge-prefix') || '';
                if (b) b.textContent = prefix ? `${prefix} #${i + 1}` : String(i + 1);
            });
        }
        function showHideDeletes(container) {
            const cards = container.querySelectorAll('.repeat-card');
            const show = cards.length > 1;
            cards.forEach(card => {
                const btn = card.querySelector('[data-action="delete-card"]');
                btn && btn.classList.toggle('d-none', !show);
            });
        }
        function makeRepeater(templateId, containerId) {
            const t = document.getElementById(templateId), c = document.getElementById(containerId);
            if (!t || !c) return;
            function addCard(values = {}) {
                const temp = document.createElement('div');
                temp.innerHTML = t.innerHTML.trim();
                const card = temp.firstElementChild;
                Object.entries(values).forEach(([name, value]) => {
                    const field = card.querySelector('[name="' + name + '"]');
                    if (!field) {
                        return;
                    }
                    if (field.tagName === 'SELECT') {
                        field.value = value ?? '';
                    } else {
                        field.value = value ?? '';
                    }
                });
                c.appendChild(card);
                renumberCards(c); showHideDeletes(c);
                return card;
            }
            c.addEventListener('click', e => {
                const del = e.target.closest('[data-action="delete-card"]');
                if (del) { const card = del.closest('.repeat-card'); card && card.remove(); renumberCards(c); showHideDeletes(c); }
            });
            return { addCard };
        }

        function setFieldValue(name, value) {
            const field = document.querySelector('[name="' + name + '"]');
            if (!field) {
                return;
            }
            field.value = value ?? '';
        }

        function setRadioValue(name, value, fallback = '0') {
            const normalized = String(value ?? fallback);
            const target = document.querySelector('input[name="' + name + '"][value="' + normalized + '"]');
            if (target) {
                target.checked = true;
            }
        }

        function getArrayField(name) {
            return Array.isArray(savedData[name]) ? savedData[name] : [];
        }

        function hydrateBaseFields() {
            setFieldValue('return_filing_type', savedData.return_filing_type ?? '');
            setFieldValue('sp139_turnover', savedData.sp139_turnover ?? '');
            setFieldValue('sp139_tdstcs', savedData.sp139_tdstcs ?? '');
            setFieldValue('sp139_savings', savedData.sp139_savings ?? '');
            setFieldValue('residential_status', savedData.residential_status ?? '');
            setFieldValue('stay_days', savedData.stay_days ?? '');

            setRadioValue('sp139_has', savedData.sp139_has, '0');
            setRadioValue('foreign_has', savedData.foreign_has, '0');
            setRadioValue('bfl_has', savedData.bfl_has, '0');
            setRadioValue('unlisted_has', savedData.unlisted_has, '0');
        }

        function hydrateLossRows(lossRep) {
            const filingDates = getArrayField('bfl_filing_date');
            const houseLosses = getArrayField('bfl_house_loss');
            const stcls = getArrayField('bfl_stcl');
            const ltcls = getArrayField('bfl_ltcl');
            const rowCount = Math.max(filingDates.length, houseLosses.length, stcls.length, ltcls.length);
            if (String(savedData.bfl_has ?? '0') !== '1' && rowCount === 0) {
                return;
            }

            const count = Math.max(1, rowCount);
            for (let i = 0; i < count; i++) {
                lossRep && lossRep.addCard({
                    'bfl_filing_date[]': filingDates[i] ?? '',
                    'bfl_house_loss[]': houseLosses[i] ?? '',
                    'bfl_stcl[]': stcls[i] ?? '',
                    'bfl_ltcl[]': ltcls[i] ?? ''
                });
            }
        }

        function hydrateUnlistedRows(unlistRep) {
            const fields = [
                'ul_company_name', 'ul_company_pan', 'ul_company_type', 'ul_open_num', 'ul_open_cost',
                'ul_acq_num', 'ul_acq_date', 'ul_acq_face', 'ul_acq_price', 'ul_acq_issue',
                'ul_trf_num', 'ul_trf_sales', 'ul_close_num', 'ul_close_cost'
            ];
            const rowCount = fields.reduce((maxCount, field) => Math.max(maxCount, getArrayField(field).length), 0);
            if (String(savedData.unlisted_has ?? '0') !== '1' && rowCount === 0) {
                return;
            }

            const count = Math.max(1, rowCount);
            for (let i = 0; i < count; i++) {
                unlistRep && unlistRep.addCard({
                    'ul_company_name[]': getArrayField('ul_company_name')[i] ?? '',
                    'ul_company_pan[]': getArrayField('ul_company_pan')[i] ?? '',
                    'ul_company_type[]': getArrayField('ul_company_type')[i] ?? '',
                    'ul_open_num[]': getArrayField('ul_open_num')[i] ?? '',
                    'ul_open_cost[]': getArrayField('ul_open_cost')[i] ?? '',
                    'ul_acq_num[]': getArrayField('ul_acq_num')[i] ?? '',
                    'ul_acq_date[]': getArrayField('ul_acq_date')[i] ?? '',
                    'ul_acq_face[]': getArrayField('ul_acq_face')[i] ?? '',
                    'ul_acq_price[]': getArrayField('ul_acq_price')[i] ?? '',
                    'ul_acq_issue[]': getArrayField('ul_acq_issue')[i] ?? '',
                    'ul_trf_num[]': getArrayField('ul_trf_num')[i] ?? '',
                    'ul_trf_sales[]': getArrayField('ul_trf_sales')[i] ?? '',
                    'ul_close_num[]': getArrayField('ul_close_num')[i] ?? '',
                    'ul_close_cost[]': getArrayField('ul_close_cost')[i] ?? ''
                });
            }
        }

        // Tabs (custom pills)
        (function () {
            const tabs = document.querySelectorAll('#extraTabs .nav-link');
            const panes = document.querySelectorAll('.tab-pane');
            function activate(targetSel) {
                panes.forEach(p => p.classList.remove('show'));
                tabs.forEach(t => t.classList.remove('active'));
                const pane = document.querySelector(targetSel);
                const btn = [...tabs].find(b => b.getAttribute('data-target') === targetSel);
                pane && pane.classList.add('show');
                btn && btn.classList.add('active');
            }
            tabs.forEach(btn => {
                btn.addEventListener('click', () => activate(btn.getAttribute('data-target')));
            });
            activate('#filingTab');
        })();

        // Page wiring
        document.addEventListener('DOMContentLoaded', function () {
            hydrateBaseFields();

            // 7th proviso section
            bindYesNo('sp139_yes', 'sp139_no', 'sp139Fields');

            // Foreign assets hint
            bindYesNo('foreign_yes', 'foreign_no', 'foreignWrap');

            // Losses repeater
            const lossRep = makeRepeater('lossItemTemplate', 'lossList');
            document.getElementById('bfl_yes')?.addEventListener('change', function () {
                const wrap = document.getElementById('bflWrap');
                wrap && wrap.classList.remove('d-none');
                if (!document.querySelector('#lossList .repeat-card')) { lossRep && lossRep.addCard(); }
            });
            document.getElementById('bfl_no')?.addEventListener('change', function () {
                document.getElementById('bflWrap')?.classList.add('d-none');
            });
            document.getElementById('addLossBtn')?.addEventListener('click', function () {
                lossRep && lossRep.addCard();
            });

            hydrateLossRows(lossRep);
            document.getElementById('bflWrap')?.classList.toggle('d-none', !(document.getElementById('bfl_yes')?.checked));

            // Unlisted repeater
            const unlistRep = makeRepeater('unlistedItemTemplate', 'unlistedList');
            document.getElementById('unlisted_yes')?.addEventListener('change', function () {
                const wrap = document.getElementById('unlistedWrap');
                wrap && wrap.classList.remove('d-none');
                if (!document.querySelector('#unlistedList .repeat-card')) { unlistRep && unlistRep.addCard(); }
            });
            document.getElementById('unlisted_no')?.addEventListener('change', function () {
                document.getElementById('unlistedWrap')?.classList.add('d-none');
            });
            document.getElementById('addUnlistedBtn')?.addEventListener('click', function () {
                unlistRep && unlistRep.addCard();
            });

            hydrateUnlistedRows(unlistRep);
            document.getElementById('unlistedWrap')?.classList.toggle('d-none', !(document.getElementById('unlisted_yes')?.checked));
        });
    </script>