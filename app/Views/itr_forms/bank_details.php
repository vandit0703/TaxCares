    <!-- Background + Stepper -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <?php
        $saved = is_array($saved ?? null) ? $saved : [];
        $normalizeBankField = static function ($value): array {
            if (is_array($value)) {
                return array_values($value);
            }

            if ($value === null || $value === '') {
                return [];
            }

            return [(string) $value];
        };
        $saved['bank_ifsc'] = $normalizeBankField($saved['bank_ifsc'] ?? []);
        $saved['bank_name'] = $normalizeBankField($saved['bank_name'] ?? []);
        $saved['bank_account'] = $normalizeBankField($saved['bank_account'] ?? []);
        $saved['bank_type'] = $normalizeBankField($saved['bank_type'] ?? []);
        $bankCount = max(
            1,
            count($saved['bank_ifsc'] ?? []),
            count($saved['bank_name'] ?? []),
            count($saved['bank_account'] ?? []),
            count($saved['bank_type'] ?? [])
        );
    ?>

        <section class="container itr-wizard-shell">
        <div class="wizard-container">
                        <?php echo view('layout/itr_page_intro', [
                                'icon' => 'bi-bank2',
                                'title' => 'Bank Details',
                                'subtitle' => 'Add refund bank accounts and Aadhaar details with a clearer repeatable bank-entry layout.',
                        ]); ?>

                        <?php echo view('layout/itr_error_summary'); ?>

            <form method="post" action="<?php echo site_url('itr-wizard/bank-details/submit'); ?>" id="bankDetailsForm">
                <?= csrf_field() ?>

                <!-- SECTION 1: Bank Details — To Receive Income Tax Refund -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="section-head">
                            <span class="sec-num">1</span>
                            <h6 class="section-title">Bank Details — To Receive Income Tax Refund</h6>
                        </div>

                        <!-- Repeatable list -->
                        <div id="bankList">

                            <?php for ($i = 0; $i < $bankCount; $i++): ?>
                            <div class="bank-item bank-card p-3 mb-3" data-idx="<?= $i + 1 ?>">
                                <div class="bank-hd">
                                    <span class="form-badge"><i class="bi bi-wallet2"></i> <span class="badge-text">Bank
                                            #<?= $i + 1 ?></span></span>
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-danger btn-sm deleteBankBtn <?= $bankCount <= 1 ? 'd-none' : '' ?>">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">IFSC Code of the Bank</label>
                                        <div class="input-icon">
                                            <i class="bi bi-upc-scan"></i>
                                            <input type="text" name="bank_ifsc[]" class="form-control"
                                                placeholder="e.g., HDFC0001234"
                                                value="<?= esc($saved['bank_ifsc'][$i] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Name of the Bank</label>
                                        <div class="input-icon">
                                            <i class="bi bi-bank"></i>
                                            <input type="text" name="bank_name[]" class="form-control"
                                                placeholder="e.g., HDFC Bank"
                                                value="<?= esc($saved['bank_name'][$i] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Account Number</label>
                                        <div class="input-icon">
                                            <i class="bi bi-credit-card-2-front"></i>
                                            <input type="text" name="bank_account[]" class="form-control"
                                                placeholder="e.g., 123456789012"
                                                value="<?= esc($saved['bank_account'][$i] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Account Type</label>
                                        <div class="input-icon">
                                            <i class="bi bi-ui-checks-grid"></i>
                                            <select name="bank_type[]" class="form-select">
                                                <option value="" <?= empty($saved['bank_type'][$i]) ? 'selected' : '' ?>>Please Select</option>
                                                <option <?= ($saved['bank_type'][$i] ?? '') === 'Savings Account' ? 'selected' : '' ?>>Savings Account</option>
                                                <option <?= ($saved['bank_type'][$i] ?? '') === 'Current Account' ? 'selected' : '' ?>>Current Account</option>
                                                <option <?= ($saved['bank_type'][$i] ?? '') === 'Cash credit Account' ? 'selected' : '' ?>>Cash credit Account</option>
                                                <option <?= ($saved['bank_type'][$i] ?? '') === 'Over-draft Account' ? 'selected' : '' ?>>Over-draft Account</option>
                                                <option <?= ($saved['bank_type'][$i] ?? '') === 'Non-Resident Account' ? 'selected' : '' ?>>Non-Resident Account</option>
                                                <option <?= ($saved['bank_type'][$i] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>
                            <!-- /bank item -->

                        </div>

                        <!-- Add More Bank -->
                        <div class="text-end mt-2">
                            <button type="button" class="btn btn-success" id="addBankBtn">
                                <i class="bi bi-plus-circle"></i> Add More Bank
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: Aadhaar Details -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="section-head">
                            <span class="sec-num">2</span>
                            <h6 class="section-title">Aadhaar Details</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Aadhaar Card Number</label>
                                <div class="input-icon">
                                    <i class="bi bi-credit-card"></i>
                                    <input type="text" name="aadhaar_number" class="form-control"
                                        placeholder="e.g., 1234 5678 9012"
                                        value="<?= esc($saved['aadhaar_number'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-4 itr-actions">
                    <!-- Mobile stacked -->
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
                    Need help with bank or Aadhaar details? Our CA can assist you end-to-end.
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-success">Request a Call</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden template for new bank item -->
    <template id="bankItemTemplate">
        <div class="bank-item bank-card p-3 mb-3" data-idx="__INDEX__">
            <div class="bank-hd">
                <span class="form-badge"><i class="bi bi-wallet2"></i> <span class="badge-text">Bank
                        #__INDEX__</span></span>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-danger btn-sm deleteBankBtn">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">IFSC Code of the Bank</label>
                    <div class="input-icon">
                        <i class="bi bi-upc-scan"></i>
                        <input type="text" name="bank_ifsc[]" class="form-control" placeholder="e.g., HDFC0001234">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Name of the Bank</label>
                    <div class="input-icon">
                        <i class="bi bi-bank"></i>
                        <input type="text" name="bank_name[]" class="form-control" placeholder="e.g., HDFC Bank">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Account Number</label>
                    <div class="input-icon">
                        <i class="bi bi-credit-card-2-front"></i>
                        <input type="text" name="bank_account[]" class="form-control" placeholder="e.g., 123456789012">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Account Type</label>
                    <div class="input-icon">
                        <i class="bi bi-ui-checks-grid"></i>
                        <select name="bank_type[]" class="form-select">
                            <option value="">Please Select</option>
                            <option>Savings Account</option>
                            <option>Current Account</option>
                            <option>Cash credit Account</option>
                            <option>Over-draft Account</option>
                            <option>Non-Resident Account</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- JS -->
    <script>
        (function () {
            var listEl = document.getElementById('bankList');
            var addBtn = document.getElementById('addBankBtn');
            var tpl = document.getElementById('bankItemTemplate');
            var nextIdx = listEl.querySelectorAll('.bank-item').length + 1;

            function renumberBanks() {
                var cards = listEl.querySelectorAll('.bank-item');
                cards.forEach(function (c, i) {
                    c.dataset.idx = (i + 1);
                    var btxt = c.querySelector('.badge-text');
                    if (btxt) { btxt.textContent = 'Bank #' + (i + 1); }
                });
            }
            function showHideDeletes() {
                var cards = listEl.querySelectorAll('.bank-item');
                var many = cards.length > 1;
                cards.forEach(function (c) {
                    var d = c.querySelector('.deleteBankBtn');
                    if (d) { d.classList.toggle('d-none', !many); }
                });
            }
            function bindItem(itemEl) {
                var delBtn = itemEl.querySelector('.deleteBankBtn');
                if (delBtn) {
                    delBtn.addEventListener('click', function () {
                        var items = listEl.querySelectorAll('.bank-item');
                        if (items.length > 1) {
                            itemEl.remove();
                            renumberBanks();
                            showHideDeletes();
                        } else {
                            // keep at least one block; just clear fields
                            itemEl.querySelectorAll('input,select,textarea').forEach(function (el) { el.value = ''; });
                        }
                    });
                }
            }

            // initial item
            listEl.querySelectorAll('.bank-item').forEach(bindItem);
            showHideDeletes();

            // Add more
            addBtn && addBtn.addEventListener('click', function () {
                var temp = document.createElement('div'); temp.innerHTML = tpl.innerHTML.replace(/__INDEX__/g, String(nextIdx)).trim();
                var newItem = temp.firstElementChild;
                listEl.appendChild(newItem);
                bindItem(newItem);
                renumberBanks();
                showHideDeletes();
                nextIdx++;
            });
        })();
    </script>