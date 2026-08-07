    <!-- Background + Stepper -->
    <?php echo view('layout/itr_forms_bg'); ?>
    <?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

    <?php $savedJson = json_encode($saved ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

    <section class="container itr-wizard-shell">
        <div class="wizard-container">
            <?php echo view('layout/itr_page_intro', [
                'icon' => 'bi-truck-front-fill',
                'title' => 'Presumptive Income',
                'subtitle' => 'Capture 44AD, 44ADA, or 44AE business details with improved grouping while preserving the same regime-specific validations.',
            ]); ?>

            <?php echo view('layout/itr_error_summary'); ?>

            <form method="post" action="<?php echo site_url('itr-wizard/presumptive-income/submit'); ?>"
                id="presumptiveForm">
                <?= csrf_field() ?>

                <div id="presumptiveList">
                    <!-- ===== Presumptive #1 ===== -->
                    <div class="biz-card" data-idx="1">
                        <div class="card-header-flex">
                            <span class="form-badge">
                                <i class="bi bi-briefcase"></i> <span class="badge-text">Presumptive Business #1</span>
                            </span>
                            <div class="card-actions">
                                <button type="button" class="btn btn-danger btn-sm delete-item d-none">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>

                        <!-- Section 1: Nature of Business -->
                        <div class="section-head">
                            <span class="sec-num">1</span>
                            <h6 class="section-title">Nature of Business</h6>
                        </div>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="business_nature_1">Nature of Business</label>
                                <div class="input-icon">
                                    <i class="bi bi-ui-checks-grid"></i>
                                    <select name="business_nature[1]" id="business_nature_1"
                                        class="form-select business_nature">
                                        <option value="" selected>Please Select</option>
                                        <optgroup label="Section 44AE">
                                            <option value="9999">Goods Carriage (Section 44AE)</option>
                                        </optgroup>
                                        <optgroup label="Section 44ADA">
                                            <option value="16001">Legal profession</option>
                                            <option value="16002">Accounting, book-keeping & auditing profession
                                            </option>
                                            <option value="16003">Tax consultancy</option>
                                            <option value="16004">Architectural profession</option>
                                            <option value="16005">Engineering & technical consultancy</option>
                                            <option value="16007">Fashion designing</option>
                                            <option value="16008">Interior decoration</option>
                                            <option value="14001">Software development</option>
                                            <option value="14002">Other software consultancy</option>
                                            <option value="14003">Data processing</option>
                                            <option value="14005">Other IT enabled services</option>
                                            <option value="18001">General hospitals</option>
                                            <option value="18004">Diagnostic centers</option>
                                            <option value="18010">Medical clinics</option>
                                            <option value="18017">Medical education</option>
                                        </optgroup>
                                        <optgroup label="Section 44AD">
                                            <option value="01001">Growing & manufacturing of tea</option>
                                            <option value="01010">Agricultural & animal husbandry services</option>
                                            <option value="01013">Growing of timber, plantation, operation of tree
                                                nurseries & conserving of forest</option>
                                            <option value="01014">Gathering of tendu leaves</option>
                                            <option value="02006">Other Fish farming activity n.e.c</option>
                                            <option value="03006">Mining of uranium & thorium ores</option>
                                            <option value="03009">Mining of gemstones</option>
                                            <option value="03015">Mining & production of salt</option>
                                            <option value="03016">Other mining & quarrying n.e.c</option>
                                            <option value="04006">Manufacture of sugar</option>
                                            <option value="04007">Manufacture of cocoa, chocolates & sugar confectionery
                                            </option>
                                            <option value="04008">Flour milling</option>
                                            <option value="04009">Rice milling</option>
                                            <option value="04020">Manufacture of mineral water</option>
                                            <option value="04021">Manufacture of soft drinks</option>
                                            <option value="04022">Manufacture of other non-alcoholic beverages</option>
                                            <option value="04023">Manufacture of tobacco products</option>
                                            <option value="04031">Manufacture of footwear</option>
                                            <option value="04033">Manufacture of paper & paper products</option>
                                            <option value="04082">Manufacture of optical instruments</option>
                                            <option value="04083">Manufacture of watches & clocks</option>
                                            <option value="04084">Manufacture of motor vehicles</option>
                                            <option value="04093">Manufacture of jewellery</option>
                                            <option value="04094">Manufacture of sports goods</option>
                                            <option value="04095">Manufacture of musical instruments</option>
                                            <option value="04096">Manufacture of games & toys</option>
                                            <option value="04097">Other manufacturing n.e.c.</option>
                                            <option value="05004">Other essential commodity service n.e.c</option>
                                            <option value="06008">Construction & maintenance of power transmission &
                                                telecommunication lines</option>
                                            <option value="06010">Other construction activity n.e.c.</option>
                                            <option value="07005">Other real estate/renting services n.e.c</option>
                                            <option value="08006">Renting of office machinery & equipment</option>
                                            <option value="08009">Renting of other machinery n.e.c.</option>
                                            <option value="09002">Repair & maintenance of motor vehicles</option>
                                            <option value="09020">Wholesale of waste, scrap & materials for re-cycling
                                            </option>
                                            <option value="09026">Retail sale of hardware, paint & glass</option>
                                            <option value="09027">Wholesale of other products n.e.c</option>
                                            <option value="09028">Retail sale of other products n.e.c</option>
                                            <option value="10001">Hotels – Star rated</option>
                                            <option value="10002">Hotels – Non-star rated</option>
                                            <option value="10007">Restaurants – with bars</option>
                                            <option value="10008">Restaurants – without bars</option>
                                            <option value="10012">Other hospitality services n.e.c.</option>
                                            <option value="11001">Travel agencies & tour operators</option>
                                            <option value="11005">Transport by urban/sub-urban railways</option>
                                            <option value="11015">Other Transport & Logistics services n.e.c</option>
                                            <option value="12001">Post & courier activities</option>
                                            <option value="12002">Basic telecom services</option>
                                            <option value="12003">Value added telecom services</option>
                                            <option value="13001">Commercial banks, saving banks & discount houses
                                            </option>
                                            <option value="13009">Chit fund</option>
                                            <option value="13015">Stock brokers, sub-brokers & related activities
                                            </option>
                                            <option value="13016">Financial advisers, mortgage advisers & brokers
                                            </option>
                                            <option value="14010">Other computation related services n.e.c.</option>
                                            <option value="17006">Coaching centres & tuitions</option>
                                            <option value="17007">Other education services n.e.c.</option>
                                            <option value="19007">Political organisations</option>
                                            <option value="20002">Film distribution</option>
                                            <option value="20017">Museum activities</option>
                                            <option value="20023">Other sporting activities n.e.c.</option>
                                            <option value="20024">Other recreational activities n.e.c.</option>
                                            <option value="21001">Hair dressing & other beauty treatment</option>
                                            <option value="21002">Funeral & related activities</option>
                                            <option value="21003">Marriage bureaus</option>
                                            <option value="21007">Private households as employers of domestic staff
                                            </option>
                                            <option value="21008">Other services n.e.c.</option>
                                            <option value="22001">Extra territorial organisations & bodies (IMF, World
                                                Bank, European Commission etc.)</option>
                                            <option value="21006">Astrological & spiritualists activities</option>
                                            <option value="16019">Other professional services n.e.c.</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>

                            <!-- Name beside dropdown for ADA/AD -->
                            <div class="col-md-6 d-none adaNameCol" id="ada_name_col_1">
                                <label class="form-label fw-semibold">Name of the Business</label>
                                <div class="input-icon">
                                    <i class="bi bi-building"></i>
                                    <input type="text" name="shared_business_name[1]" class="form-control"
                                        placeholder="e.g., Mehta & Co. / Mehta Enterprises">
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: 44AE Vehicles (conditional) -->
                        <div class="section-head mt-2 d-none vehicleHead" id="vehicleHead_1">
                            <span class="sec-num">2</span>
                            <h6 class="section-title">44AE – Goods Carriage Details</h6>
                        </div>
                        <div class="mt-2 d-none vehicleWrapper" id="vehicleWrapper_1">
                            <div class="vehicle-block">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Registration No. of Goods Carriage</label>
                                        <div class="input-icon">
                                            <i class="bi bi-truck-front"></i>
                                            <input type="text" name="vehicle_reg_no[1][]" class="form-control"
                                                placeholder="e.g., MH04AE1234">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Whether Owned/Leased/Hired</label>
                                        <div class="input-icon">
                                            <i class="bi bi-diagram-3"></i>
                                            <select name="vehicle_mode[1][]" class="form-select">
                                                <option value="">Select</option>
                                                <option value="Owned">Owned</option>
                                                <option value="Leased">Leased</option>
                                                <option value="Hired">Hired</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Ton Capacity of Goods Carriage (in
                                            MT)</label>
                                        <div class="input-icon">
                                            <i class="bi bi-speedometer2"></i>
                                            <input type="number" step="0.01" name="vehicle_capacity[1][]"
                                                class="form-control" placeholder="e.g., 15">
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Period of Holding (Months)</label>
                                        <div class="input-icon">
                                            <i class="bi bi-calendar3"></i>
                                            <input type="number" name="vehicle_period[1][]" class="form-control"
                                                placeholder="e.g., 12">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Monthly Income per Vehicle</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="number" name="vehicle_income[1][]" class="form-control"
                                                placeholder="e.g., 7500">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: 44ADA (conditional) -->
                        <div class="section-head mt-2 d-none adaHead" id="adaHead_1">
                            <span class="sec-num">2</span>
                            <h6 class="section-title">44ADA – Professional Presumptive</h6>
                        </div>
                        <div class="mt-2 d-none adaWrapper" id="adaWrapper_1">
                            <div class="ada-block">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Gross turnover (Bank)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="ada_turnover_bank[1]" class="form-control"
                                                placeholder="e.g., 1200000">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Gross turnover (Cash)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="ada_turnover_cash[1]" class="form-control"
                                                placeholder="e.g., 300000">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Net Profit</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="ada_total_presumptive[1]" class="form-control"
                                                placeholder="e.g., 720000">
                                            <span class="input-group-text ada-profit-percent">0%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: 44AD (conditional) -->
                        <div class="section-head mt-2 d-none adHead" id="adHead_1">
                            <span class="sec-num">2</span>
                            <h6 class="section-title">44AD – Business Presumptive</h6>
                        </div>
                        <div class="mt-2 d-none adWrapper" id="adWrapper_1">
                            <div class="ada-block">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Gross turnover (Bank)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="ad_turnover_bank[1]" class="form-control"
                                                placeholder="e.g., 1200000">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Net Profit (Bank)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="ad_income_bank[1]" class="form-control"
                                                placeholder="e.g., 600000">
                                            <span class="input-group-text ad-bank-profit-percent">0%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Gross turnover (Cash)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="ad_turnover_cash[1]" class="form-control"
                                                placeholder="e.g., 300000">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Net Profit (Cash)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="ad_income_cash[1]" class="form-control"
                                                placeholder="e.g., 150000">
                                            <span class="input-group-text ad-cash-profit-percent">0%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- /biz-card -->
                </div><!-- /#presumptiveList -->

                <!-- Add More Presumptive Income -->
                <div class="text-end mb-2">
                    <button type="button" id="addPresumptiveBtn" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Add More Presumptive Income
                    </button>
                </div>

                <!-- FINANCIAL PARTICULARS (as on 31st March) -->
                <div class="mt-3" id="financialParticularsGlobal">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <h5 class="fw-bold mb-0">FINANCIAL PARTICULARS <small class="text-muted">(as on 31st
                                March)</small></h5>
                    </div>

                    <input type="hidden" name="fin_has_particulars_global" value="1">

                    <div class="mt-2" id="financialWrapGlobal">
                        <div class="card mb-3 border-0">
                            <div class="card-header bg-light fw-semibold">Total Assets</div>
                            <div class="card-body border rounded-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Balance with Banks <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="fin_bank_balance" class="form-control"
                                                placeholder="e.g., 250000">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Cash Balance <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="fin_cash_balance" class="form-control"
                                                placeholder="e.g., 50000">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Sundry Debtors <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="fin_sundry_debtors" class="form-control"
                                                placeholder="e.g., 175000">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0">
                            <div class="card-header bg-light fw-semibold">Total Capital and Liabilities</div>
                            <div class="card-body border rounded-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Sundry Creditors <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" name="fin_sundry_creditors" class="form-control"
                                                placeholder="e.g., 90000">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- /financialWrapGlobal -->
                </div>

                <!-- GST Turnover -->
                <div class="mt-4" id="gstTurnoverSection">
                    <div class="section-head">
                        <span class="sec-num">F</span>
                        <h6 class="section-title">Turnover / Gross Receipt reported for GST</h6>
                    </div>
                    <div class="card border-0">
                        <div class="card-body border rounded-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">GSTIN</label>
                                    <div class="input-icon">
                                        <i class="bi bi-upc-scan"></i>
                                        <input type="text" name="gstin" class="form-control"
                                            placeholder="e.g., 22AAAAA0000A1Z5">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Turnover / Gross receipt as per the GST return
                                        filed</label>
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="text" name="gst_turnover" class="form-control"
                                            placeholder="e.g., 2500000">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-4">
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
                    Need help with your presumptive income details? Our CA can assist you end-to-end.
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-success">Request a Call</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Template for new cards -->
    <template id="presumptiveItemTemplate">
        <div class="biz-card" data-idx="__INDEX__">
            <div class="card-header-flex">
                <span class="form-badge">
                    <i class="bi bi-briefcase"></i> <span class="badge-text">Presumptive Business #__INDEX__</span>
                </span>
                <div class="card-actions">
                    <button type="button" class="btn btn-danger btn-sm delete-item">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
            </div>

            <!-- Section 1 -->
            <div class="section-head">
                <span class="sec-num">1</span>
                <h6 class="section-title">Nature of Business</h6>
            </div>
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="business_nature___INDEX__">Nature of Business</label>
                    <div class="input-icon">
                        <i class="bi bi-ui-checks-grid"></i>
                        <select name="business_nature[__INDEX__]" id="business_nature___INDEX__"
                            class="form-select business_nature"></select>
                    </div>
                </div>
                <div class="col-md-6 d-none adaNameCol" id="ada_name_col___INDEX__">
                    <label class="form-label fw-semibold">Name of the Business</label>
                    <div class="input-icon">
                        <i class="bi bi-building"></i>
                        <input type="text" name="shared_business_name[__INDEX__]" class="form-control"
                            placeholder="e.g., Mehta & Co. / Mehta Enterprises">
                    </div>
                </div>
            </div>

            <!-- 44AE -->
            <div class="section-head mt-2 d-none vehicleHead" id="vehicleHead___INDEX__">
                <span class="sec-num">2</span>
                <h6 class="section-title">44AE – Goods Carriage Details</h6>
            </div>
            <div class="mt-2 d-none vehicleWrapper" id="vehicleWrapper___INDEX__">
                <div class="vehicle-block">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Registration No. of Goods Carriage</label>
                            <div class="input-icon">
                                <i class="bi bi-truck-front"></i>
                                <input type="text" name="vehicle_reg_no[__INDEX__][]" class="form-control"
                                    placeholder="e.g., MH04AE1234">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Whether Owned/Leased/Hired</label>
                            <div class="input-icon">
                                <i class="bi bi-diagram-3"></i>
                                <select name="vehicle_mode[__INDEX__][]" class="form-select">
                                    <option value="">Select</option>
                                    <option value="Owned">Owned</option>
                                    <option value="Leased">Leased</option>
                                    <option value="Hired">Hired</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ton Capacity of Goods Carriage (in MT)</label>
                            <div class="input-icon">
                                <i class="bi bi-speedometer2"></i>
                                <input type="number" step="0.01" name="vehicle_capacity[__INDEX__][]"
                                    class="form-control" placeholder="e.g., 15">
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Period of Holding (Months)</label>
                            <div class="input-icon">
                                <i class="bi bi-calendar3"></i>
                                <input type="number" name="vehicle_period[__INDEX__][]" class="form-control"
                                    placeholder="e.g., 12">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Monthly Income per Vehicle</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" name="vehicle_income[__INDEX__][]" class="form-control"
                                    placeholder="e.g., 7500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 44ADA -->
            <div class="section-head mt-2 d-none adaHead" id="adaHead___INDEX__">
                <span class="sec-num">2</span>
                <h6 class="section-title">44ADA – Professional Presumptive</h6>
            </div>
            <div class="mt-2 d-none adaWrapper" id="adaWrapper___INDEX__">
                <div class="ada-block">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Gross turnover (Bank)</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ada_turnover_bank[__INDEX__]" class="form-control"
                                    placeholder="e.g., 1200000">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Gross turnover (Cash)</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ada_turnover_cash[__INDEX__]" class="form-control"
                                    placeholder="e.g., 300000">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Net Profit</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ada_total_presumptive[__INDEX__]" class="form-control"
                                    placeholder="e.g., 720000">
                                <span class="input-group-text ada-profit-percent">0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 44AD -->
            <div class="section-head mt-2 d-none adHead" id="adHead___INDEX__">
                <span class="sec-num">2</span>
                <h6 class="section-title">44AD – Business Presumptive</h6>
            </div>
            <div class="mt-2 d-none adWrapper" id="adWrapper___INDEX__">
                <div class="ada-block">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gross turnover (Bank)</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ad_turnover_bank[__INDEX__]" class="form-control"
                                    placeholder="e.g., 1200000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Net Profit (Bank)</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ad_income_bank[__INDEX__]" class="form-control"
                                    placeholder="e.g., 600000">
                                <span class="input-group-text ad-bank-profit-percent">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gross turnover (Cash)</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ad_turnover_cash[__INDEX__]" class="form-control"
                                    placeholder="e.g., 300000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Net Profit (Cash)</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" name="ad_income_cash[__INDEX__]" class="form-control"
                                    placeholder="e.g., 150000">
                                <span class="input-group-text ad-cash-profit-percent">0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- JS -->
    <script>
        (function () {
            var listEl = document.getElementById('presumptiveList');
            var addBtn = document.getElementById('addPresumptiveBtn');
            var tpl = document.getElementById('presumptiveItemTemplate');
            var savedData = <?= $savedJson ?: '{}' ?> || {};
            var nextIdx = 2;

            // Code sets to toggle sections
            var ADA_CODES = new Set(['16001', '16002', '16003', '16004', '16005', '16007', '16008', '14001', '14002', '14003', '14005', '18001', '18004', '18010', '18017']);
            var AD_CODES = new Set(['01001', '01010', '01013', '01014', '02006', '03006', '03009', '03015', '03016', '04006', '04007', '04008', '04009', '04020', '04021', '04022', '04023', '04031', '04033', '04082', '04083', '04084', '04093', '04094', '04095', '04096', '04097', '05004', '06008', '06010', '07005', '08006', '08009', '09002', '09020', '09026', '09027', '09028', '10001', '10002', '10007', '10008', '10012', '11001', '11005', '11015', '12001', '12002', '12003', '13001', '13009', '13015', '13016', '14010', '17006', '17007', '19007', '20002', '20017', '20023', '20024', '21001', '21002', '21003', '21007', '21008', '22001', '21006', '16019']);

            // Copy options from first select
            var baseSelect = document.getElementById('business_nature_1');
            var optionsHTML = baseSelect ? baseSelect.innerHTML : '';

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function getIndexedKeys() {
                var fields = [
                    'business_nature', 'shared_business_name', 'vehicle_reg_no', 'vehicle_mode',
                    'vehicle_capacity', 'vehicle_period', 'vehicle_income', 'ada_turnover_bank',
                    'ada_turnover_cash', 'ada_total_presumptive', 'ad_turnover_bank',
                    'ad_income_bank', 'ad_turnover_cash', 'ad_income_cash'
                ];
                var keys = new Set();
                fields.forEach(function (field) {
                    var group = savedData[field];
                    if (group && typeof group === 'object') {
                        Object.keys(group).forEach(function (key) { keys.add(key); });
                    }
                });
                return Array.from(keys).sort(function (left, right) {
                    return Number(left) - Number(right);
                });
            }

            function getIndexedValue(field, idx) {
                var group = savedData[field];
                if (!group || typeof group !== 'object') {
                    return '';
                }
                return group[idx] ?? '';
            }

            function getIndexedList(field, idx) {
                var value = getIndexedValue(field, idx);
                return Array.isArray(value) ? value : [];
            }

            function setFieldValue(scope, name, value) {
                var field = scope.querySelector('[name="' + name + '"]');
                if (field) {
                    field.value = value ?? '';
                }
            }

            function parseAmount(value) {
                if (value === null || value === undefined) {
                    return 0;
                }

                var normalized = String(value).replace(/[^0-9.-]/g, '');
                var amount = parseFloat(normalized);
                return Number.isFinite(amount) ? amount : 0;
            }

            function updateAdaProfitPercentage(card) {
                if (!card) {
                    return;
                }

                var bankField = card.querySelector('input[name^="ada_turnover_bank["]');
                var cashField = card.querySelector('input[name^="ada_turnover_cash["]');
                var profitField = card.querySelector('input[name^="ada_total_presumptive["]');
                var postfix = card.querySelector('.ada-profit-percent');

                if (!bankField || !cashField || !profitField || !postfix) {
                    return;
                }

                var turnover = parseAmount(bankField.value) + parseAmount(cashField.value);
                var profit = parseAmount(profitField.value);

                if (turnover <= 0 || profit <= 0) {
                    postfix.textContent = '0%';
                    return;
                }

                var percentage = (profit / turnover) * 100;
                var rounded = Math.round(percentage * 100) / 100;
                postfix.textContent = rounded % 1 === 0 ? rounded.toFixed(0) + '%' : rounded.toFixed(2) + '%';
            }

            function updatePercentagePostfix(turnoverField, profitField, postfix) {
                if (!turnoverField || !profitField || !postfix) {
                    return;
                }

                var turnover = parseAmount(turnoverField.value);
                var profit = parseAmount(profitField.value);

                if (turnover <= 0 || profit <= 0) {
                    postfix.textContent = '0%';
                    return;
                }

                var percentage = (profit / turnover) * 100;
                var rounded = Math.round(percentage * 100) / 100;
                postfix.textContent = rounded % 1 === 0 ? rounded.toFixed(0) + '%' : rounded.toFixed(2) + '%';
            }

            function updateAdProfitPercentages(card) {
                if (!card) {
                    return;
                }

                updatePercentagePostfix(
                    card.querySelector('input[name^="ad_turnover_bank["]'),
                    card.querySelector('input[name^="ad_income_bank["]'),
                    card.querySelector('.ad-bank-profit-percent')
                );

                updatePercentagePostfix(
                    card.querySelector('input[name^="ad_turnover_cash["]'),
                    card.querySelector('input[name^="ad_income_cash["]'),
                    card.querySelector('.ad-cash-profit-percent')
                );
            }

            function buildCard(idx) {
                var html = tpl.innerHTML.replace(/__INDEX__/g, String(idx));
                var temp = document.createElement('div');
                temp.innerHTML = html.trim();
                var card = temp.firstElementChild;
                var sel = card.querySelector('.business_nature');
                if (sel && optionsHTML) {
                    sel.innerHTML = optionsHTML;
                }
                return card;
            }

            function buildVehicleBlock(idx, position, values) {
                var selectedMode = String(values.mode ?? '');
                var selectOptions = [
                    '<option value="">Select</option>',
                    '<option value="Owned"' + (selectedMode === 'Owned' ? ' selected' : '') + '>Owned</option>',
                    '<option value="Leased"' + (selectedMode === 'Leased' ? ' selected' : '') + '>Leased</option>',
                    '<option value="Hired"' + (selectedMode === 'Hired' ? ' selected' : '') + '>Hired</option>'
                ].join('');

                return [
                    '<div class="vehicle-block">',
                    '    <div class="row g-3">',
                    '        <div class="col-md-4">',
                    '            <label class="form-label fw-semibold">Registration No. of Goods Carriage</label>',
                    '            <div class="input-icon">',
                    '                <i class="bi bi-truck-front"></i>',
                    '                <input type="text" name="vehicle_reg_no[' + idx + '][]" class="form-control" placeholder="e.g., MH04AE1234" value="' + escapeHtml(values.regNo) + '">',
                    '            </div>',
                    '        </div>',
                    '        <div class="col-md-4">',
                    '            <label class="form-label fw-semibold">Whether Owned/Leased/Hired</label>',
                    '            <div class="input-icon">',
                    '                <i class="bi bi-diagram-3"></i>',
                    '                <select name="vehicle_mode[' + idx + '][]" class="form-select">' + selectOptions + '</select>',
                    '            </div>',
                    '        </div>',
                    '        <div class="col-md-4">',
                    '            <label class="form-label fw-semibold">Ton Capacity of Goods Carriage (in MT)</label>',
                    '            <div class="input-icon">',
                    '                <i class="bi bi-speedometer2"></i>',
                    '                <input type="number" step="0.01" name="vehicle_capacity[' + idx + '][]" class="form-control" placeholder="e.g., 15" value="' + escapeHtml(values.capacity) + '">',
                    '            </div>',
                    '        </div>',
                    '    </div>',
                    '    <div class="row g-3 mt-1">',
                    '        <div class="col-md-6">',
                    '            <label class="form-label fw-semibold">Period of Holding (Months)</label>',
                    '            <div class="input-icon">',
                    '                <i class="bi bi-calendar3"></i>',
                    '                <input type="number" name="vehicle_period[' + idx + '][]" class="form-control" placeholder="e.g., 12" value="' + escapeHtml(values.period) + '">',
                    '            </div>',
                    '        </div>',
                    '        <div class="col-md-6">',
                    '            <label class="form-label fw-semibold">Monthly Income per Vehicle</label>',
                    '            <div class="input-group">',
                    '                <span class="input-group-text">&#8377;</span>',
                    '                <input type="number" name="vehicle_income[' + idx + '][]" class="form-control" placeholder="e.g., 7500" value="' + escapeHtml(values.income) + '">',
                    '            </div>',
                    '        </div>',
                    '    </div>',
                    '</div>'
                ].join('');
            }

            function hydrateVehicles(card, idx) {
                var wrapper = card.querySelector('.vehicleWrapper');
                if (!wrapper) {
                    return;
                }

                var regNos = getIndexedList('vehicle_reg_no', idx);
                var modes = getIndexedList('vehicle_mode', idx);
                var capacities = getIndexedList('vehicle_capacity', idx);
                var periods = getIndexedList('vehicle_period', idx);
                var incomes = getIndexedList('vehicle_income', idx);
                var count = Math.max(1, regNos.length, modes.length, capacities.length, periods.length, incomes.length);
                var html = '';

                for (var position = 0; position < count; position++) {
                    html += buildVehicleBlock(idx, position, {
                        regNo: regNos[position] ?? '',
                        mode: modes[position] ?? '',
                        capacity: capacities[position] ?? '',
                        period: periods[position] ?? '',
                        income: incomes[position] ?? ''
                    });
                }

                wrapper.innerHTML = html;
            }

            function hydrateCard(card, idx) {
                setFieldValue(card, 'shared_business_name[' + idx + ']', getIndexedValue('shared_business_name', idx));
                setFieldValue(card, 'ada_turnover_bank[' + idx + ']', getIndexedValue('ada_turnover_bank', idx));
                setFieldValue(card, 'ada_turnover_cash[' + idx + ']', getIndexedValue('ada_turnover_cash', idx));
                setFieldValue(card, 'ada_total_presumptive[' + idx + ']', getIndexedValue('ada_total_presumptive', idx));
                setFieldValue(card, 'ad_turnover_bank[' + idx + ']', getIndexedValue('ad_turnover_bank', idx));
                setFieldValue(card, 'ad_income_bank[' + idx + ']', getIndexedValue('ad_income_bank', idx));
                setFieldValue(card, 'ad_turnover_cash[' + idx + ']', getIndexedValue('ad_turnover_cash', idx));
                setFieldValue(card, 'ad_income_cash[' + idx + ']', getIndexedValue('ad_income_cash', idx));

                var nature = getIndexedValue('business_nature', idx);
                var natureField = card.querySelector('[name="business_nature[' + idx + ']"]');
                if (natureField) {
                    natureField.value = nature;
                }

                toggleSectionsFor(card);
                hydrateVehicles(card, idx);
                updateAdaProfitPercentage(card);
                updateAdProfitPercentages(card);
            }

            function hydrateFinancialFields() {
                var hasFinancials = String(savedData.fin_has_particulars_global ?? '0') === '1';
                var finNo = document.getElementById('fin_no_global');
                var finYes = document.getElementById('fin_yes_global');

                if (finNo) {
                    finNo.checked = !hasFinancials;
                }
                if (finYes) {
                    finYes.checked = hasFinancials;
                }

                setFieldValue(document, 'fin_bank_balance', savedData.fin_bank_balance ?? '');
                setFieldValue(document, 'fin_cash_balance', savedData.fin_cash_balance ?? '');
                setFieldValue(document, 'fin_sundry_debtors', savedData.fin_sundry_debtors ?? '');
                setFieldValue(document, 'fin_sundry_creditors', savedData.fin_sundry_creditors ?? '');
                setFieldValue(document, 'gstin', savedData.gstin ?? '');
                setFieldValue(document, 'gst_turnover', savedData.gst_turnover ?? '');
            }

            function hydrateSavedCards() {
                var keys = getIndexedKeys();
                if (!keys.length) {
                    var firstCard = listEl.querySelector('.biz-card');
                    if (firstCard) {
                        bindCard(firstCard);
                    }
                    nextIdx = listEl.querySelectorAll('.biz-card').length + 1;
                    return;
                }

                listEl.innerHTML = '';
                keys.forEach(function (idx) {
                    var card = buildCard(idx);
                    hydrateCard(card, idx);
                    listEl.appendChild(card);
                    bindCard(card);
                });
                nextIdx = Math.max.apply(null, keys.map(function (key) { return Number(key) || 0; })) + 1;
                renumberCards();
                showHideDeletes();
            }

            function toggleSectionsFor(card) {
                var dd = card.querySelector('.business_nature');
                var val = dd ? dd.value : '';
                var vHead = card.querySelector('.vehicleHead');
                var vWrap = card.querySelector('.vehicleWrapper');
                var adaHead = card.querySelector('.adaHead');
                var adaWrap = card.querySelector('.adaWrapper');
                var adHead = card.querySelector('.adHead');
                var adWrap = card.querySelector('.adWrapper');
                var nameCol = card.querySelector('.adaNameCol');

                var isAE = (val === '9999');
                var isADA = ADA_CODES.has(val);
                var isAD = AD_CODES.has(val);

                if (vHead) vHead.classList.toggle('d-none', !isAE);
                if (vWrap) vWrap.classList.toggle('d-none', !isAE);

                if (adaHead) adaHead.classList.toggle('d-none', !isADA);
                if (adaWrap) adaWrap.classList.toggle('d-none', !isADA);

                if (adHead) adHead.classList.toggle('d-none', !isAD);
                if (adWrap) adWrap.classList.toggle('d-none', !isAD);

                if (nameCol) nameCol.classList.toggle('d-none', !(isADA || isAD));
            }

            function bindCard(card) {
                var dd = card.querySelector('.business_nature');
                if (dd) {
                    dd.addEventListener('change', function () {
                        toggleSectionsFor(card);
                        updateAdaProfitPercentage(card);
                        updateAdProfitPercentages(card);
                    });
                }

                ['ada_turnover_bank', 'ada_turnover_cash', 'ada_total_presumptive'].forEach(function (prefix) {
                    var field = card.querySelector('input[name^="' + prefix + '["]');
                    if (field) {
                        field.addEventListener('input', function () {
                            updateAdaProfitPercentage(card);
                        });
                    }
                });

                ['ad_turnover_bank', 'ad_income_bank', 'ad_turnover_cash', 'ad_income_cash'].forEach(function (prefix) {
                    var field = card.querySelector('input[name^="' + prefix + '["]');
                    if (field) {
                        field.addEventListener('input', function () {
                            updateAdProfitPercentages(card);
                        });
                    }
                });

                toggleSectionsFor(card);
                updateAdaProfitPercentage(card);
                updateAdProfitPercentages(card);

                // Delete (show only when >1)
                var del = card.querySelector('.delete-item');
                if (del) {
                    del.addEventListener('click', function () {
                        var cards = listEl.querySelectorAll('.biz-card');
                        if (cards.length > 1) {
                            card.remove();
                            renumberCards();
                            showHideDeletes();
                        }
                    });
                }
            }

            function renumberCards() {
                var cards = listEl.querySelectorAll('.biz-card');
                cards.forEach(function (c, i) {
                    c.dataset.idx = (i + 1);
                    var btxt = c.querySelector('.badge-text');
                    if (btxt) { btxt.textContent = 'Presumptive Business #' + (i + 1); }
                });
            }

            function showHideDeletes() {
                var cards = listEl.querySelectorAll('.biz-card');
                var many = cards.length > 1;
                cards.forEach(function (c) {
                    var d = c.querySelector('.delete-item');
                    if (d) { d.classList.toggle('d-none', !many); }
                });
            }

            function addNewCard() {
                var html = tpl.innerHTML.replace(/__INDEX__/g, String(nextIdx));
                var temp = document.createElement('div'); temp.innerHTML = html.trim();
                var card = temp.firstElementChild;

                // Inject options
                var sel = card.querySelector('.business_nature');
                if (sel && optionsHTML) sel.innerHTML = optionsHTML;
                if (sel) sel.id = 'business_nature_' + nextIdx;
                var lab = card.querySelector('label[for="business_nature___INDEX__"]');
                if (lab) lab.setAttribute('for', 'business_nature_' + nextIdx);

                listEl.appendChild(card);
                bindCard(card);
                renumberCards();
                showHideDeletes();
                nextIdx++;
            }

            hydrateSavedCards();
            hydrateFinancialFields();
            showHideDeletes();

            // Add button
            addBtn && addBtn.addEventListener('click', addNewCard);
        })();
    </script>