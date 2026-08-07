<?php
$t = $tax ?? [];
?>
<style>
    .icon-pill { background: linear-gradient(135deg, #0d6efd, #66a3ff); }
    .declaration-card .form-check-input {
        width: 1.25em;
        height: 1.25em;
        margin-top: .2rem;
        accent-color: #0d6efd;
        border: 2px solid #0d6efd;
    }
    .declaration-card .form-check-input:focus {
        box-shadow: 0 0 0 .25rem rgba(13,110,253,.25);
        border-color: #0d6efd;
    }
    .declaration-card .form-check-label {
        font-weight: 500;
        line-height: 1.5;
    }
</style>

<?php echo view('layout/itr_forms_bg'); ?>
<?php echo view('layout/itr_stepper', ['steps' => $steps, 'current_step' => $current_step]); ?>

<section class="container">
    <div class="wizard-container" style="max-width: 980px;">
        <div class="title-wrap mb-3">
            <span class="icon-pill"><i class="bi bi-calculator fs-5"></i></span>
            <h2 class="fw-bold m-0">Computation</h2>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= view('computation/detailed_computation', [
            'allData' => $allData ?? [],
            'tax' => $t,
            'filing' => $filing ?? [],
            'user_name' => $user_name ?? '',
            'pan' => $pan ?? '',
            'headerData' => $headerData ?? [],
            'salaryData' => $salaryData ?? [],
            'housePropertyData' => $housePropertyData ?? [],
            'businessData' => $businessData ?? [],
            'otherIncomeData' => $otherIncomeData ?? [],
            'deductionData' => $deductionData ?? [],
            'totalIncomeData' => $totalIncomeData ?? [],
            'taxData' => $taxData ?? [],
            'taxesPaidData' => $taxesPaidData ?? [],
            'finalTaxData' => $finalTaxData ?? [],
            'tdsDetailRows' => $tdsDetailRows ?? [],
            'bankDetailRows' => $bankDetailRows ?? [],
            'advanceTaxRows' => $advanceTaxRows ?? [],
            'isDownload' => false,
        ]) ?>

        <form method="post" action="<?php echo site_url('itr-wizard/computation/submit'); ?>" id="computationForm">
            <?= csrf_field() ?>
            <div class="card shadow-sm declaration-card mb-3">
                <div class="card-header bg-white">
                    <div class="section-head">
                        <span class="sec-num">3</span>
                        <h6 class="section-title">Declaration</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-check d-flex">
                        <input class="form-check-input me-2" type="checkbox" value="1" id="decl_check"
                            name="declaration_agree" aria-describedby="decl_help">
                        <label class="form-check-label" for="decl_check">
                            I, <?= esc($user_name ?: 'Taxpayer') ?> declare that to the best of my knowledge and belief, the information given in the return is correct and complete and is in accordance with the provisions of the Income-tax Act, 1961. I further declare that I am making this return in my capacity as Individual and I am also competent to make this return and verify it. I am holding permanent account number <?= esc($pan ?? 'N/A') ?>.
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <div class="d-grid gap-2 d-md-none">
                    <button type="submit" class="btn btn-primary btn-lg-bold w-100" id="nextBtnMobile" disabled>
                        Next <i class="bi bi-arrow-right"></i>
                    </button>
                    <button type="button" class="btn btn-warning btn-lg-bold w-100" data-bs-toggle="modal" data-bs-target="#assistModal">
                        <i class="bi bi-headset"></i> Assisted by CA
                    </button>
                    <a href="<?= $back_url ?>" class="btn btn-secondary btn-lg-bold w-100">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>

                <div class="d-none d-md-flex justify-content-between align-items-center">
                    <a href="<?= $back_url ?>" class="btn btn-secondary btn-lg-bold">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-warning btn-lg-bold" data-bs-toggle="modal" data-bs-target="#assistModal">
                            <i class="bi bi-headset"></i> Assisted by CA
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg-bold" id="nextBtnDesktop" disabled>
                            Next <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <script>
            document.getElementById('decl_check').addEventListener('change', function() {
                document.getElementById('nextBtnMobile').disabled = !this.checked;
                document.getElementById('nextBtnDesktop').disabled = !this.checked;
            });
        </script>
    </div>
</section>

<div class="modal fade" id="assistModal" tabindex="-1" aria-labelledby="assistModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assistModalLabel">Assisted by CA</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Need help with your computation or declaration? Our CA can assist you end-to-end.
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-success">Request a Call</a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>