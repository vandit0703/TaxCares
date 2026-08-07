    <!-- Module-wide background and global stepper -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <section class="container itr-wizard-shell">
        <div class="wizard-container">
            <?php echo view('layout/itr_page_intro', [
                'icon' => 'bi-house-door-fill',
                'title' => 'House Property',
                'subtitle' => 'Add each property, tenant details, and rent received. Standard deduction remains auto-calculated from the same underlying logic.',
            ]); ?>

            <?php echo view('layout/itr_error_summary'); ?>

            <form method="post" action="<?php echo site_url('itr-wizard/house-property/submit'); ?>" id="houseForm">
                <?= csrf_field() ?>

                <?php $propCount = max(1, count($saved['hp_type'] ?? [null])); ?>
                <div id="propertyWrapper">
                    <?php for ($i = 0; $i < $propCount; $i++): ?>
                    <div class="property-card" data-idx="<?= $i + 1 ?>">
                        <div class="card-header-flex">
                            <span class="form-badge">
                                <i class="bi bi-building"></i> <span class="badge-text">Property #<?= $i + 1 ?></span>
                            </span>
                            <div class="card-actions">
                                <button type="button" class="btn btn-danger btn-sm remove-property <?= $propCount <= 1 ? 'd-none' : '' ?>">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>

                        <!-- Section 1: Type of Property -->
                        <div class="section-head">
                            <span class="sec-num">1</span>
                            <h6 class="section-title">Type of Property</h6>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Type of Property</label>
                                <div class="input-icon">
                                    <i class="bi bi-ui-checks-grid"></i>
                                    <select name="hp_type[]" class="form-select">
                                        <option value="">Select Type</option>
                                        <option value="Let Out" <?= ($saved['hp_type'][$i] ?? '') === 'Let Out' ? 'selected' : '' ?>>Let Out</option>
                                        <option value="Deemed Let Out" <?= ($saved['hp_type'][$i] ?? '') === 'Deemed Let Out' ? 'selected' : '' ?>>Deemed Let Out</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Address Details -->
                        <div class="section-head mt-2">
                            <span class="sec-num">2</span>
                            <h6 class="section-title">Address Details</h6>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Pincode</label>
                                <div class="input-icon">
                                    <i class="bi bi-geo-alt"></i>
                                    <input type="text" class="form-control" name="hp_pincode[]"
                                        placeholder="e.g., 560001" value="<?= htmlspecialchars($saved['hp_pincode'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Address</label>
                                <div class="input-icon">
                                    <i class="bi bi-pin-map"></i>
                                    <input type="text" class="form-control" name="hp_address[]"
                                        placeholder="Flat / Street / Area / City / State" value="<?= htmlspecialchars($saved['hp_address'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Tenant Details -->
                        <div class="section-head mt-2">
                            <span class="sec-num">3</span>
                            <h6 class="section-title">Tenant Details</h6>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Name of Tenant</label>
                                <div class="input-icon">
                                    <i class="bi bi-person"></i>
                                    <input type="text" class="form-control" name="tenant_name[]"
                                        placeholder="e.g., Rohan Mehta" value="<?= htmlspecialchars($saved['tenant_name'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">PAN of Tenant (Optional)</label>
                                <div class="input-icon">
                                    <i class="bi bi-upc"></i>
                                    <input type="text" class="form-control" name="tenant_pan[]"
                                        placeholder="e.g., ABCDE1234F" value="<?= htmlspecialchars($saved['tenant_pan'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Rent Received</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="text" class="form-control hp-rent" name="rent_received[]"
                                        placeholder="" value="<?= htmlspecialchars($saved['rent_received'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Calculations (read-only) -->
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Standard Deduction (30% of rent received)</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="text" class="form-control hp-std-deduction readonly-like"
                                        name="std_deduction[]" readonly tabindex="-1"
                                        aria-readonly="true" value="<?= htmlspecialchars($saved['std_deduction'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Total Income of house property</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="text" class="form-control hp-total-income readonly-like"
                                        name="hp_total_income[]" readonly tabindex="-1"
                                        aria-readonly="true" value="<?= htmlspecialchars($saved['hp_total_income'][$i] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </div>
                    </div><!-- /property-card -->
                    <?php endfor; ?>
                </div><!-- /#propertyWrapper -->

                <!-- Add More Property -->
                <div class="text-end mb-3">
                    <button type="button" class="btn btn-success" id="addProperty">
                        <i class="bi bi-plus-circle"></i> Add More Property
                    </button>
                </div>

                <!-- Actions -->
                <div class="mt-4 itr-actions">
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
                    Need help with your house property details? Our CA can assist you end-to-end.
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-success">Request a Call</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS (live calc + add/delete blocks + numbering) -->
    <script>
        function parseAmt(v) {
            v = ('' + (v || '')).replace(/,/g, '').trim();
            var n = parseFloat(v);
            return isNaN(n) ? 0 : n;
        }
        function fmtINR(n) {
            try { return (n || 0).toLocaleString('en-IN'); } catch (e) { return (n || 0); }
        }

        // Per-card calculation
        function calcCard(card) {
    const rentInput = card.querySelector('.hp-rent');
    const sdInput   = card.querySelector('.hp-std-deduction');
    const tiInput   = card.querySelector('.hp-total-income');

    if (!rentInput || !sdInput || !tiInput) return;

    // numeric only
    rentInput.value = rentInput.value.replace(/[^0-9]/g, '');
    const rent = rentInput.value === '' ? 0 : parseInt(rentInput.value, 10);

    const standardDeduction = Math.round(rent * 0.30);
    const totalIncome = rent - standardDeduction;

    sdInput.value = standardDeduction;
    tiInput.value = totalIncome;
}


        function attachCardEvents(card) {
            // delete
            const del = card.querySelector('.remove-property');
            if (del) {
                del.addEventListener('click', function () {
                    card.remove();
                    renumberCards();
                    showHideDelete();
                });
            }
            // rent change -> recalc
            const rent = card.querySelector('.hp-rent');
            if (rent) {
                ['input', 'change', 'blur'].forEach(ev => rent.addEventListener(ev, function () { calcCard(card); }));
            }
            // init
            calcCard(card);
        }

        function renumberCards() {
            const cards = document.querySelectorAll('#propertyWrapper .property-card');
            cards.forEach((c, i) => {
                c.dataset.idx = i + 1;
                const badgeTxt = c.querySelector('.badge-text');
                if (badgeTxt) { badgeTxt.textContent = 'Property #' + (i + 1); }
            });
        }

        function showHideDelete() {
            const cards = document.querySelectorAll('#propertyWrapper .property-card');
            const many = cards.length > 1;
            cards.forEach(c => {
                const delBtn = c.querySelector('.remove-property');
                if (delBtn) { delBtn.classList.toggle('d-none', !many); }
            });
        }

        // Add More Property
        document.getElementById('addProperty').addEventListener('click', function () {
            const wrapper = document.getElementById('propertyWrapper');
            const first = wrapper.querySelector('.property-card');
            const clone = first.cloneNode(true);

            // reset inputs
            clone.querySelectorAll('input,select,textarea').forEach(el => {
                if (el.type !== 'hidden') { el.value = ''; }
            });

            wrapper.appendChild(clone);
            attachCardEvents(clone);
            renumberCards();
            showHideDelete();
        });

        // init all existing cards
        document.querySelectorAll('#propertyWrapper .property-card').forEach(function(card) {
            attachCardEvents(card);
        });
        renumberCards();
        showHideDelete();
    </script>