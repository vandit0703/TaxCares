<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;
use App\Libraries\TaxCalculator;
use App\Models\PaymentModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use Throwable;

class SummaryController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        if (!$filing) {
            return redirect()->to('itr-wizard');
        }

        $model   = $this->itrModel();
        $allData = $model->getAllStepData((int) $filing['id']);
        $completedSteps = $model->getCompletedSteps((int) $filing['id']);

        // Guard: redirect to the first incomplete step instead of showing summary
        $firstIncomplete = $this->getFirstIncompleteItrStepUrl($completedSteps);
        if ($firstIncomplete !== null) {
            return redirect()->to($firstIncomplete)
                ->with('error', 'Please complete all required steps before viewing the summary.');
        }

        // Run tax computation for summary display
        $calculator = new TaxCalculator();
        $tax = $calculator->compute($allData);

        // Payment / pricing data for the summary view
        helper('pricing');
        $incomeSource    = $allData['income_source'] ?? [];
        $baseAmountPaise = itr_calculate_amount_paise($incomeSource);
        $amountPaise     = $baseAmountPaise;

        $appliedCoupon = null;
        $couponCode = session()->get('itr_coupon_' . $filing['id']);
        if (! empty($couponCode)) {
            $couponModel = new \App\Models\CouponModel();
            $coupon = $couponModel->where('coupon_code', $couponCode)->where('status', 'active')->where('coupon_type', 'itr')->first();
            if ($coupon !== null) {
                $discountPct = (float) $coupon['discount_percentage'];
                $amountPaise = itr_calculate_discounted_paise($baseAmountPaise, $discountPct);
                $discountPaise = max(0, $baseAmountPaise - $amountPaise);
                $appliedCoupon = [
                    'coupon_code'             => $coupon['coupon_code'],
                    'discount_percentage'     => $discountPct,
                    'base_amount_paise'       => $baseAmountPaise,
                    'base_amount_display'     => itr_amount_display($baseAmountPaise),
                    'discount_amount_paise'   => $discountPaise,
                    'discount_amount_display' => itr_amount_display($discountPaise),
                    'final_amount_paise'      => $amountPaise,
                    'final_amount_display'    => itr_amount_display($amountPaise),
                ];
            } else {
                session()->remove('itr_coupon_' . $filing['id']);
            }
        }

        $paymentModel = new PaymentModel();

        $data['steps']          = $this->buildItrSteps();
        $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step']   = 'summary';
        $data['filing']         = $filing;
        $data['allData']        = $allData;
        $data['completedSteps'] = $completedSteps;
        $data['tax']            = $tax;
        $data['back_url']       = $this->getPreviousStepUrl('summary');

        // Pricing injected for display (never trusted for the actual charge)
        $data['payment_amount_paise']   = $amountPaise;
        $data['payment_amount_display'] = itr_amount_display($amountPaise);
        $data['payment_plan_label']     = itr_plan_label($incomeSource);
        $data['payment_done']           = $paymentModel->hasSuccessfulPayment((int) $filing['id']);
        $data['applied_coupon']         = $appliedCoupon;

        $data['pageTitle']   = 'Filing Summary';
        $data['contentView'] = 'itr_forms/summary';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Summary', 'url' => '']];

        return view('layout/panel', $data);
    }

    /** Mark filing as submitted */
    public function submit()
    {
        $filingId = $this->getFilingId();
        if ($filingId) {
            // PAYMENT GATE — reject direct submissions without a captured payment.
            // PaymentController::verifyPayment() is the only authorised path that
            // reaches submitFiling(); this guard prevents any direct-form bypass.
            $paymentModel = new PaymentModel();
            if (! $paymentModel->hasSuccessfulPayment($filingId)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setStatusCode(402)->setJSON([
                        'success'          => false,
                        'payment_required' => true,
                        'message'          => 'Payment is required before submitting your ITR. Please complete the payment.',
                    ]);
                }

                return redirect()->to('itr-wizard/summary')
                    ->with('error', 'Payment is required before submitting your ITR.');
            }

            $model          = $this->itrModel();
            $completedSteps = $model->getCompletedSteps($filingId);

            // Guard: reject submission if any required step is incomplete
            $firstIncomplete = $this->getFirstIncompleteItrStepUrl($completedSteps);
            if ($firstIncomplete !== null) {
                if ($this->request->isAJAX()) {
                    return $this->response->setStatusCode(422)->setJSON([
                        'success'  => false,
                        'redirect' => $firstIncomplete,
                        'message'  => 'Please complete all required steps before submitting.',
                    ]);
                }
                return redirect()->to($firstIncomplete)
                    ->with('error', 'Please complete all required steps before submitting.');
            }

            // Recompute and persist final computation before submit
            $allData = $model->getAllStepData($filingId);
            $calculator = new TaxCalculator();
            $taxResult = $calculator->compute($allData);
            $model->saveStepData($filingId, 'computation', ['computed' => $taxResult]);

            $model->submitFiling($filingId);
            session()->set('itr_last_submitted_filing_id', $filingId);
        }

        $successUrl = site_url('itr-wizard/summary/success');

        // Return JSON for AJAX requests
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'redirect' => $successUrl,
            ]);
        }

        return redirect()->to($successUrl)
            ->with('success', 'Your ITR has been submitted successfully! Our team will review and process it.');
    }

    public function success()
    {
        $session = session();
        $userId = (int) $session->get('user_id');
        $filingId = (int) ($session->get('itr_last_submitted_filing_id') ?: $session->get('itr_filing_id'));

        if (!$userId || !$filingId) {
            return redirect()->to('itr-wizard/summary');
        }

        $model = $this->itrModel();
        $filing = $model->getFilingForUser($filingId, $userId);

        if (!$filing || ($filing['status'] ?? '') !== 'submitted') {
            return redirect()->to('itr-wizard/summary');
        }

        $data['pageTitle'] = 'ITR Submitted Successfully';
        $data['contentView'] = 'itr_forms/summary_success';
        $data['breadcrumb'] = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Submitted', 'url' => '']];
        $data['filing'] = $filing;

        return view('layout/panel', $data);
    }

    /** Download computation as PDF file */
    public function downloadComputation(int $filingId = 0)
    {
        $session = session();
        $userId = (int) $session->get('user_id');
        $requestedFilingId = $filingId > 0 ? $filingId : (int) ($this->request->getGet('filing_id') ?: 0);
        $sessionFilingId = (int) ($session->get('itr_last_submitted_filing_id') ?: $session->get('itr_filing_id'));
        $filingId = $requestedFilingId > 0 ? $requestedFilingId : $sessionFilingId;

        helper('admin_auth');
        $isAdmin = current_admin() !== null && admin_can('itr.view');

        if (!$isAdmin && !$userId) {
            return redirect()->to('itr-wizard/summary');
        }

        if (!$filingId) {
            return redirect()->to('itr-wizard/summary');
        }

        $model = $this->itrModel();
        
        if ($isAdmin) {
            $filing = $model->find($filingId);
        } else {
            $filing = $model->getFilingForUser($filingId, $userId);
        }

        if (!$filing) {
            if ($isAdmin) {
                return redirect()->to(site_url('admin/itr-filings'))->with('error', 'Filing record not found.');
            }
            return redirect()->to('itr-wizard/summary');
        }

        $session->set('itr_last_submitted_filing_id', (int) $filing['id']);

        try {
            $allData = $model->getAllStepData((int) $filing['id']);
            $tax = $this->resolveComputedTaxData($allData);

            $basic = is_array($allData['basic'] ?? null) ? $allData['basic'] : [];
            $financial = is_array($allData['financial'] ?? null) ? $allData['financial'] : [];
            $customerName = trim(implode(' ', array_filter([
                trim((string) ($basic['first_name'] ?? '')),
                trim((string) ($basic['middle_name'] ?? '')),
                trim((string) ($basic['last_name'] ?? '')),
            ], static fn ($value): bool => $value !== '')));

            $data = [
                'filing' => $filing,
                'allData' => $allData,
                'tax' => $tax,
                'user_name' => $customerName,
                'pan' => (string) ($financial['pan'] ?? ''),
                'isDownload' => true,
            ];

            $safeName = strtolower(trim((string) ($customerName !== '' ? $customerName : 'Taxpayer')));
            $safeName = preg_replace('/[^a-z0-9]+/', '_', $safeName) ?: 'taxpayer';
            $safeName = trim($safeName, '_') ?: 'taxpayer';

            return $this->buildPdfFileDownload(
                $safeName,
                $this->buildPlainTextPdfBinary($filing, $allData, $tax, $customerName)
            );
        } catch (Throwable $exception) {
            log_message(
                'error',
                'Unable to generate computation download for filing {filingId}: {type}: {message}',
                [
                    'filingId' => (string) $filingId,
                    'type' => $exception::class,
                    'message' => $exception->getMessage(),
                ]
            );

            return redirect()->to('itr-wizard/summary/success')
                ->with('error', 'Unable to generate the computation PDF right now. Please try again shortly.');
        }
    }

    private function buildPdfResponse(string $safeName, string $viewName, array $data)
    {
        $html = view($viewName, $data);

        $tempDir = $this->resolvePdfTempDirectory();

        try {
            $dompdf = $this->renderPdfDocument($html, [
                'defaultFont' => 'Helvetica',
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => false,
                'isFontSubsettingEnabled' => false,
                'chroot' => FCPATH,
                'tempDir' => $tempDir,
            ]);
        } catch (Throwable $primaryException) {
            log_message(
                'error',
                'Primary PDF render failed for {viewName}. Retrying with minimal Dompdf options. Error: {type}: {message}',
                [
                    'viewName' => $viewName,
                    'type' => $primaryException::class,
                    'message' => $primaryException->getMessage(),
                ]
            );

            $dompdf = $this->renderPdfDocument($html, [
                'defaultFont' => 'Helvetica',
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => false,
                'tempDir' => $tempDir,
            ]);
        }

        return $this->buildPdfFileDownload($safeName, $dompdf->output());
    }

    private function renderPdfDocument(string $html, array $optionMap): Dompdf
    {
        $options = new Options();

        foreach ($optionMap as $option => $value) {
            $options->set($option, $value);
        }

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();

        return $dompdf;
    }

    private function buildPdfFileDownload(string $safeName, string $pdfBinary)
    {
        $fileName = 'ITR_Computation_' . $safeName . '_' . date('Ymd') . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', '0')
            ->setBody($pdfBinary);
    }

    private function buildPlainTextPdfBinary(array $filing, array $allData, array $tax, string $customerName): string
    {
        helper('computation');

        $basic = is_array($allData['basic'] ?? null) ? $allData['basic'] : [];
        $financial = is_array($allData['financial'] ?? null) ? $allData['financial'] : [];
        $address = is_array($allData['address'] ?? null) ? $allData['address'] : [];
        $salary = is_array($allData['salary'] ?? null) ? $allData['salary'] : [];
        $presumptive = is_array($allData['presumptive'] ?? null) ? $allData['presumptive'] : [];

        $name = trim($customerName) !== ''
            ? trim($customerName)
            : trim(implode(' ', array_filter([
                trim((string) ($basic['first_name'] ?? '')),
                trim((string) ($basic['middle_name'] ?? '')),
                trim((string) ($basic['last_name'] ?? '')),
            ], static fn ($value): bool => $value !== '')));
        $name = $name !== '' ? $name : 'Taxpayer';

        $detailData = $this->buildDetailedComputationViewData($filing, $allData, $tax);
        $headerData = is_array($detailData['headerData'] ?? null) ? $detailData['headerData'] : [];
        $salaryData = is_array($detailData['salaryData'] ?? null) ? $detailData['salaryData'] : [];
        $housePropertyData = is_array($detailData['housePropertyData'] ?? null) ? $detailData['housePropertyData'] : [];
        $businessData = is_array($detailData['businessData'] ?? null) ? $detailData['businessData'] : [];
        $otherIncomeData = is_array($detailData['otherIncomeData'] ?? null) ? $detailData['otherIncomeData'] : [];
        $deductionData = is_array($detailData['deductionData'] ?? null) ? $detailData['deductionData'] : [];
        $totalIncomeData = is_array($detailData['totalIncomeData'] ?? null) ? $detailData['totalIncomeData'] : [];
        $taxData = is_array($detailData['taxData'] ?? null) ? $detailData['taxData'] : [];
        $taxesPaidData = is_array($detailData['taxesPaidData'] ?? null) ? $detailData['taxesPaidData'] : [];
        $finalTaxData = is_array($detailData['finalTaxData'] ?? null) ? $detailData['finalTaxData'] : [];
        $tdsDetailRows = is_array($detailData['tdsDetailRows'] ?? null) ? $detailData['tdsDetailRows'] : [];
        $bankDetailRows = is_array($detailData['bankDetailRows'] ?? null) ? $detailData['bankDetailRows'] : [];
        $advanceTaxRows = is_array($detailData['advanceTaxRows'] ?? null) ? $detailData['advanceTaxRows'] : [];

        $pan = (string) ($headerData['pan'] ?? ($financial['pan'] ?? '-'));
        $assessmentYear = (string) ($headerData['assessment_year'] ?? ($filing['assessment_year'] ?? '-'));
        $dateOfBirth = (string) ($headerData['date_of_birth'] ?? ($financial['dob_dmy'] ?? ($financial['dob_iso'] ?? '-')));
        $status = (string) ($headerData['status'] ?? 'Individual');
        $filingStatus = (string) ($headerData['filing_status'] ?? ucfirst((string) ($filing['status'] ?? 'draft')));
        $aadhaar = (string) ($headerData['aadhaar'] ?? '');
        $addressText = (string) ($headerData['address'] ?? trim(implode(', ', array_filter([
            $address['flat'] ?? '',
            $address['area'] ?? '',
            $address['landmark'] ?? '',
            $address['city'] ?? '',
            $address['state'] ?? '',
            $address['pincode'] ?? '',
            $address['country'] ?? '',
        ], static fn ($value) => $value !== null && $value !== ''))));

        $yearEnded = '-';
        if (preg_match('/^(\d{4})-(\d{4})$/', (string) $assessmentYear, $matches)) {
            $yearEnded = '31.3.' . $matches[2];
        }

        $fatherName = trim((string) ($basic['father_name'] ?? '-')) ?: '-';
        $mobile = trim((string) ($basic['mobile'] ?? '-')) ?: '-';
        $email = trim((string) ($basic['email'] ?? '-')) ?: '-';
        $Financial_Year = trim((string) ($basic['financial_year'] ?? '-')) ?: '-';

        $residentialStatus = 'Resident';

        $businessNature = $presumptive['business_nature'] ?? [];
        if (is_array($businessNature)) {
            $businessNature = implode(', ', array_filter(array_map('strval', $businessNature), static fn ($value) => trim($value) !== ''));
        }
        $businessNature = trim((string) $businessNature) ?: 'NA';

        $sharedBusinessName = $presumptive['shared_business_name'] ?? [];
        if (is_array($sharedBusinessName)) {
            $sharedBusinessName = implode(', ', array_filter(array_map('strval', $sharedBusinessName), static fn ($value) => trim($value) !== ''));
        }
        $sharedBusinessName = trim((string) $sharedBusinessName) ?: 'NA';

        $employerNames = $salary['employer_name'] ?? [];
        if (! is_array($employerNames)) {
            $employerNames = [$employerNames];
        }
        $employerTans = $salary['tan'] ?? [];
        if (! is_array($employerTans)) {
            $employerTans = [$employerTans];
        }
        $employerName = trim((string) ($employerNames[0] ?? '')) ?: '-';
        $employerTan = trim((string) ($employerTans[0] ?? '')) ?: '-';

        $bankRow = $bankDetailRows[0] ?? [];
        $bankName = trim((string) ($bankRow['bank_name'] ?? '-')) ?: '-';
        $bankAccount = trim((string) ($bankRow['account_number'] ?? '-')) ?: '-';
        $bankIfsc = trim((string) ($bankRow['ifsc'] ?? '-')) ?: '-';
        $bankType = trim((string) ($bankRow['account_type'] ?? '-')) ?: '-';
        $bankSummary = trim($bankName . ', A/C No: ' . $bankAccount . ', Type: ' . $bankType . ', IFSC: ' . $bankIfsc, ' ,');
        $bankSummary = $bankSummary !== '' ? $bankSummary : '-';

        $fmtPlain = static fn($value): string => number_format((int) round((float) ($value ?? 0)));
        $summaryTopLine = 'NAME OF ASSESSEE : ' . $name . '    Financial Year :-  ' . $Financial_Year . '    PAN : ' . $pan;

        $deductionLines = is_array($deductionData['line_items'] ?? null) ? $deductionData['line_items'] : [];
        $contactLine = $mobile;
        if ($email !== '-') {
            $contactLine .= ' | Email: ' . $email;
        }

        $assesseeRows = [
            ['Name of Assessee', $name, 'PAN', $pan],
            ["Father's Name", $fatherName, 'Date of Birth', $dateOfBirth],
            ['Assessment Year', $assessmentYear, 'Status', $status],
            ['Residential Status', $residentialStatus, 'Filing Status', $filingStatus],
            ['Nature of Business', $businessNature, 'Aadhaar No.', $aadhaar !== '' ? $aadhaar : '-'],

            // Full width rows
            ['Primary Bank', $bankSummary],
            ['Contact Details', $contactLine],
            ['Address', $addressText !== '' ? $addressText : '-'],
        ];

        $deductionDisplayRows = [];
        foreach ($deductionLines as $line) {
            $amount = (float) ($line['amount'] ?? 0);
            if ($amount === 0.0) {
                continue;
            }
            $deductionDisplayRows[] = [
                trim((string) ($line['label'] ?? '')) !== '' ? trim((string) ($line['label'] ?? '')) : 'Other deduction',
                '',
                $fmtPlain($amount),
            ];
        }
        if ($deductionDisplayRows === []) {
            $deductionDisplayRows[] = ['No deduction claimed under Chapter VI-A', '', '-'];
        }

        $otherDetail = is_array($tax['other_detail'] ?? null) ? $tax['other_detail'] : [];
        $deductionDetail = is_array($tax['deduction_detail'] ?? null) ? $tax['deduction_detail'] : [];
        $taxesPaid = is_array($tax['taxes_paid_detail'] ?? null) ? $tax['taxes_paid_detail'] : [];
        $netPayable = (float) ($tax['net_payable'] ?? 0);

        $exemptTypeMap = [
            'AGRI' => 'Agriculture Income',
            '10(10BC)' => 'Compensation for Disaster',
            '10(10D)' => 'Life Insurance Policy Proceeds',
            '10(11)' => 'Statutory Provident Fund',
            '10(12)' => 'Recognised Provident Fund',
            '10(12C)' => 'Agniveer Corpus Fund Payment',
            '10(13)' => 'Approved Superannuation Fund',
            '10(16)' => 'Education Scholarships',
            '10(17)' => 'MP/MLA/MLC Allowance',
            '10(17A)' => 'Government Award',
            '10(18)' => 'Param Vir Chakra Pension',
            'DMDP' => 'Defense Medical Disability Pension',
            '10(19)' => 'Armed Forces Family Pension',
            '10(26)' => 'Section 10(26) Income',
            '10(26AAA)' => 'Section 10(26AAA) Income',
            'OTH' => 'Other',
        ];
        $exemptType = (string) ($otherDetail['exempt_type'] ?? '');
        $exemptTypeLabel = $exemptTypeMap[$exemptType] ?? ($exemptType !== '' ? $exemptType : 'Not Reported');

        $presumptiveEntries = [];
        $natures = $presumptive['business_nature'] ?? [];
        if (is_array($natures)) {
            foreach ($natures as $index => $nature) {
                $nature = (string) $nature;
                $section = '44AD';
                $label = $nature;
                if ($nature === '9999') {
                    $section = '44AE';
                    $label = 'Goods Carriage';
                } elseif (in_array($nature, ['16001', '16002', '16003', '16004', '16005', '16007', '16008', '14001', '14002', '14003', '14005', '18001', '18004', '18010', '18017'], true)) {
                    $section = '44ADA';
                }

                if ($section === '44ADA') {
                    $turnover = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ada_turnover_bank'][$index] ?? 0))
                        + (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ada_turnover_cash'][$index] ?? 0));
                    $profit = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ada_total_presumptive'][$index] ?? 0));
                } elseif ($section === '44AE') {
                    $turnover = 0.0;
                    $profit = 0.0;
                } else {
                    $turnover = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_turnover_bank'][$index] ?? 0))
                        + (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_turnover_cash'][$index] ?? 0));
                    $profit = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_income_bank'][$index] ?? 0))
                        + (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_income_cash'][$index] ?? 0));
                }

                $presumptiveEntries[] = [$section . ' - ' . $label, $fmtPlain($turnover), $fmtPlain($profit)];
            }
        }
        if ($presumptiveEntries === []) {
            $presumptiveEntries[] = ['No presumptive business details available.', '', ''];
        }
        $presumptiveEntries[] = ['Total Presumptive Income', '', $fmtPlain($tax['presumptive_net'] ?? 0)];

        $tdsSummaryRows = [];
        if ($tdsDetailRows === []) {
            $tdsSummaryRows[] = ['TDS / TCS as per available data', '0'];
        } else {
            foreach ($tdsDetailRows as $row) {
                $tdsSummaryRows[] = [trim((string) ($row['section'] ?? 'TDS')) !== '' ? (string) ($row['section'] ?? 'TDS') : 'TDS', $fmtPlain($row['amount'] ?? 0)];
            }
        }

        $advanceRows = [];
        $advanceTotal = 0;
        if ($advanceTaxRows === []) {
            $advanceRows[] = ['1', '-', '-', '-', '-', '0'];
        } else {
            foreach ($advanceTaxRows as $index => $row) {
                $amount = (float) ($row['amount'] ?? 0);
                $advanceTotal += $amount;
                $advanceRows[] = [
                    (string) ($index + 1),
                    (string) ($row['nature'] ?? '-'),
                    (string) ($row['bsr_code'] ?? '-'),
                    (string) ($row['date'] ?? '-'),
                    (string) ($row['challan_no'] ?? '-'),
                    $fmtPlain($amount),
                ];
            }
            $advanceRows[] = ['', '', '', '', 'Total', $fmtPlain($advanceTotal)];
        }

        $bankRows = [];
        if ($bankDetailRows === []) {
            $bankRows[] = ['1', '-', '-', '-', '-', '-', 'No', 'No'];
        } else {
            foreach ($bankDetailRows as $index => $row) {
                $bankRows[] = [
                    (string) ($index + 1),
                    (string) ($row['bank_name'] ?? '-'),
                    $addressText !== '' ? $addressText : '-',
                    (string) ($row['account_number'] ?? '-'),
                    (string) ($row['ifsc'] ?? '-'),
                    (string) ($row['account_type'] ?? '-'),
                    'No',
                    'No',
                ];
            }
        }

        $tdsRows = [];
        $claimedTotal = 0;
        if ($tdsDetailRows === []) {
            $tdsRows[] = ['1', '-', '-', '0', '0', '0'];
        } else {
            foreach ($tdsDetailRows as $index => $row) {
                $amount = (float) ($row['amount'] ?? 0);
                $claimedTotal += $amount;
                $tdsRows[] = [
                    (string) ($index + 1),
                    (string) ($row['deductor'] ?? '-'),
                    (string) ($row['reference'] ?? '-'),
                    $fmtPlain($amount),
                    $fmtPlain($amount),
                    $fmtPlain($amount),
                ];
            }
            $tdsRows[] = ['', 'Total', '', $fmtPlain($claimedTotal), $fmtPlain($claimedTotal), $fmtPlain($claimedTotal)];
        }

        $headWiseRows = [];
        if (($salaryData['net'] ?? 0) > 0) {
            $headWiseRows[] = ['Salary', '192', $fmtPlain($salaryData['gross'] ?? 0), $fmtPlain($salaryData['net'] ?? 0), $employerName, $fmtPlain($taxesPaidData['tds'] ?? 0)];
        }
        if (($housePropertyData['net'] ?? 0) !== 0.0) {
            $headWiseRows[] = ['House Property', '-', $fmtPlain($housePropertyData['annual_value'] ?? 0), $fmtPlain($housePropertyData['net'] ?? 0), 'House Property', '0'];
        }
        if (($businessData['profit'] ?? 0) > 0) {
            $headWiseRows[] = ['Business / Profession', '44AD', $fmtPlain($businessData['turnover'] ?? 0), $fmtPlain($businessData['profit'] ?? 0), $sharedBusinessName !== 'NA' ? $sharedBusinessName : $businessNature, $fmtPlain($taxesPaidData['tds'] ?? 0)];
        }
        if (($otherIncomeData['net'] ?? 0) > 0) {
            $headWiseRows[] = ['Other Sources', '-', $fmtPlain($otherIncomeData['net'] ?? 0), $fmtPlain($otherIncomeData['net'] ?? 0), 'Interest / Other Sources', '0'];
        }
        $headWiseRows[] = ['Total', '', $fmtPlain($totalIncomeData['gross_total_income'] ?? 0), $fmtPlain($totalIncomeData['gross_total_income'] ?? 0), '', $fmtPlain($taxesPaidData['tds'] ?? 0)];

        $liabilityRows = [
            ['1.', 'Partner / Member capital', '0'],
            ['2.', 'Secured loans', '0'],
            ['3.', 'Unsecured loans', '0'],
            ['4.', 'Advances', '0'],
            ['5.', 'Sundry creditors', $fmtPlain($presumptive['fin_sundry_creditors'] ?? 0)],
            ['6.', 'Other liabilities', '0'],
            ['', 'Total', $fmtPlain($presumptive['fin_sundry_creditors'] ?? 0)],
        ];

        $assetRows = [
            ['1.', 'Fixed assets', '0'],
            ['2.', 'Inventories', '0'],
            ['3.', 'Sundry debtors', $fmtPlain($presumptive['fin_sundry_debtors'] ?? 0)],
            ['4.', 'Balance with banks', $fmtPlain($presumptive['fin_bank_balance'] ?? 0)],
            ['5.', 'Cash in hand', $fmtPlain($presumptive['fin_cash_balance'] ?? 0)],
            ['6.', 'Loans and advances', '0'],
            ['7.', 'Other assets', '0'],
            ['', 'Total', $fmtPlain(($presumptive['fin_sundry_debtors'] ?? 0) + ($presumptive['fin_bank_balance'] ?? 0) + ($presumptive['fin_cash_balance'] ?? 0))],
        ];

        $pageOne = '';
        $pageTwo = '';
        $pageThree = '';
        $pageFour = '';

        $pageOne .= $this->pdfText(94, 46, 'Statement of Computation of Total Income and Tax Liability', 16, 'F2');
        $pageOne .= $this->pdfText(95, 64, 'Prepared under section 115BAC (New Tax Regime) on the basis of data furnished in the ITR workflow', 9.5, 'F1');
        $pageOne .= $this->pdfSectionHeader(40, 90, 515, $summaryTopLine);
        $pageOne .= $this->renderPdfInfoBox(40, 114, 515, 176, $assesseeRows);
        $pageOne .= $this->renderPdfSectionTable(40, 310, 515, 'Income From Salary', 'Chapter IV-A', array_filter([$employerName !== '-' ? 'Employer: ' . $employerName : '', $employerTan !== '-' ? 'Employer TAN: ' . $employerTan : '']), [['Salary / Pension', '', $fmtPlain($salaryData['gross'] ?? 0)], ['Less: Standard deduction u/s 16(ia)', '', $fmtPlain($salaryData['standard_deduction'] ?? 0)], ['Income chargeable under the head Salaries', '', $fmtPlain($salaryData['net'] ?? 0)]]);
        $pageOne .= $this->renderPdfSectionTable(40, 456, 515, 'Income From House Property', 'Chapter IV-C', array_filter([$addressText !== '' ? 'Property details as captured in filing workflow: ' . $addressText : '']), [['Rent receivable / annual letting value', '', $fmtPlain($housePropertyData['rent'] ?? 0)], ['Annual value u/s 23', '', $fmtPlain($housePropertyData['annual_value'] ?? 0)], ['Less: Deduction u/s 24(a)', '', $fmtPlain($housePropertyData['deduction'] ?? 0)], ['Income chargeable under the head House Property', '', $fmtPlain($housePropertyData['net'] ?? 0)]]);
        $pageOne .= $this->renderPdfSectionTable(40, 622, 515, 'Profits and Gains of Business or Profession', 'Chapter IV-D', array_filter([$sharedBusinessName !== 'NA' ? 'Business name: ' . $sharedBusinessName : '', $businessNature !== 'NA' ? 'Business nature: ' . $businessNature : '']), [['Gross receipts / turnover', '', $fmtPlain($businessData['turnover'] ?? 0)], ['Presumptive rate', '', trim((string) ($businessData['percentage'] ?? '')) !== '' ? trim((string) ($businessData['percentage'] ?? '')) : 'NA'], ['Declared presumptive profit', '', $fmtPlain($businessData['profit'] ?? 0)]]);

        $pageTwo .= $this->pdfPageHeader($summaryTopLine);

        // $pageTwo .= $this->renderPdfSectionTable(40, 52, 515, 'Income From Other Sources', 'Chapter IV-F', [], [['Interest from savings bank account', '', $fmtPlain($otherIncomeData['interest_savings'] ?? 0)], ['Interest on fixed deposits', '', $fmtPlain($otherIncomeData['interest_fd'] ?? 0)], ['Interest on income tax refund', '', $fmtPlain($otherIncomeData['interest_refund'] ?? 0)], ['Dividend income', '', $fmtPlain($otherIncomeData['dividend'] ?? 0)], ['Family pension', '', $fmtPlain($otherIncomeData['family_pension'] ?? 0)], ['Other income', '', $fmtPlain($otherIncomeData['other'] ?? 0)], ['Income chargeable under the head Other Sources', '', $fmtPlain($otherIncomeData['net'] ?? 0)]]);
$otherSourceRows = [];

if (($otherIncomeData['interest_savings'] ?? 0) > 0) {
    $otherSourceRows[] = [
        'Interest from savings bank account',
        '',
        $fmtPlain($otherIncomeData['interest_savings'])
    ];
}

if (($otherIncomeData['interest_fd'] ?? 0) > 0) {
    $otherSourceRows[] = [
        'Interest on fixed deposits',
        '',
        $fmtPlain($otherIncomeData['interest_fd'])
    ];
}

if (($otherIncomeData['interest_refund'] ?? 0) > 0) {
    $otherSourceRows[] = [
        'Interest on income tax refund',
        '',
        $fmtPlain($otherIncomeData['interest_refund'])
    ];
}

if (($otherIncomeData['dividend'] ?? 0) > 0) {
    $otherSourceRows[] = [
        'Dividend income',
        '',
        $fmtPlain($otherIncomeData['dividend'])
    ];
}

if (($otherIncomeData['family_pension'] ?? 0) > 0) {
    $otherSourceRows[] = [
        'Family pension',
        '',
        $fmtPlain($otherIncomeData['family_pension'])
    ];
}

if (($otherIncomeData['other'] ?? 0) > 0) {
    $otherSourceRows[] = [
        'Other income',
        '',
        $fmtPlain($otherIncomeData['other'])
    ];
}

if (($otherIncomeData['net'] ?? 0) > 0) {
    $otherSourceRows[] = [
        'Income chargeable under the head Other Sources',
        '',
        $fmtPlain($otherIncomeData['net'])
    ];
}

if (!empty($otherSourceRows)) {
    $pageTwo .= $this->renderPdfSectionTable(
        40,
        52,
        515,
        'Income From Other Sources',
        'Chapter IV-F',
        [],
        $otherSourceRows
    );
}
        

        $pageTwo .= $this->renderPdfSectionTable(40, 250, 515, 'Deductions Under Chapter VI-A', 'Eligible deductions claimed', [], array_merge($deductionDisplayRows, [['Total Deductions', '', $fmtPlain($deductionData['total'] ?? 0)]]));
        $pageTwo .= $this->renderPdfSectionTable(40, 392, 515, 'Tax Computation and Settlement', 'Summary of total income, tax liability and taxes paid', [], [['Gross Total Income', '', $fmtPlain($totalIncomeData['gross_total_income'] ?? 0)], ['Less: Deductions under Chapter VI-A', '', $fmtPlain($deductionData['total'] ?? 0)], ['Total Income (rounded)', '', $fmtPlain($totalIncomeData['rounded_total_income'] ?? 0)], ['Tax as per slab / applicable rate', '', $fmtPlain($taxData['tax_as_per_slab'] ?? 0)], ['Less: Rebate u/s 87A', '', $fmtPlain($taxData['rebate_87a'] ?? 0)], ['Tax after rebate', '', $fmtPlain($taxData['tax_after_rebate'] ?? 0)], ['Surcharge', '', $fmtPlain($taxData['surcharge'] ?? 0)], ['Health and Education Cess @ 4%', '', $fmtPlain($taxData['cess'] ?? 0)], ['Total Tax Liability', '', $fmtPlain($taxData['total_tax'] ?? 0)], ['TDS / TCS credit', '', $fmtPlain($taxesPaidData['tds'] ?? 0)], ['Advance tax', '', $fmtPlain($taxesPaidData['advance_tax'] ?? 0)], ['Self-assessment tax', '', $fmtPlain($taxesPaidData['self_assessment_tax'] ?? 0)], ['Tax on updated return u/s 140B', '', $fmtPlain($taxesPaidData['updated_return_tax'] ?? 0)], ['Net ' . ((float) ($finalTaxData['balance'] ?? 0) < 0 ? 'Refund Due' : 'Tax Payable'), '', $fmtPlain(abs((float) ($finalTaxData['balance'] ?? 0)))]]);
        $pageTwo .= $this->pdfText(40, 772, 'Figures are rounded to the nearest rupee. Total income is shown after the configured rounding rules.', 9, 'F1');
        $pageTwo .= $this->pdfText(40, 788, 'The underlying tax calculation logic remains unchanged.', 9, 'F1');

        $pageThree .= $this->pdfPageHeader($summaryTopLine);
        $pageThree .= $this->pdfSectionHeader(40, 52, 515, 'Annexure A - Taxes Paid and Banking Particulars');
        $pageThree .= $this->renderPdfTable(40, 84, 515, 'TDS / TCS Summary', ['Nature of Credit', 'Amount (Rs.)'], $tdsSummaryRows, [385, 130], ['left', 'right'], 9, 17);
        $pageThree .= $this->renderPdfTable(40, 162, 515, 'Prepaid Taxes (Advance Tax and Self-Assessment Tax)', ['Sr. No.', 'Nature', 'BSR Code', 'Date', 'Challan No.', 'Amount (Rs.)'], $advanceRows, [40, 105, 80, 85, 85, 120], ['left', 'left', 'left', 'left', 'left', 'right'], 8, 16);
        $pageThree .= $this->renderPdfTable(40, 332, 515, 'Bank Account Details', ['S. No.', 'Bank', 'Address', 'Account No.', 'IFSC Code', 'Type', 'Prevalidated', 'Nominate for Refund'], $bankRows, [34, 70, 120, 75, 62, 38, 56, 60], ['left', 'left', 'left', 'left', 'left', 'left', 'left', 'left'], 7.5, 16);
        $pageThree .= $this->renderPdfTable(40, 518, 515, 'Details of TDS on Salary / Other Income', ['S. No.', 'Name of Deductor', 'TAN / Reference', 'Amount Paid / Credited', 'Total Tax Deducted', 'Amount Claimed'], $tdsRows, [34, 126, 105, 83, 83, 84], ['left', 'left', 'left', 'right', 'right', 'right'], 7.5, 16);

        $pageFour .= $this->pdfPageHeader($summaryTopLine);
        $pageFour .= $this->pdfSectionHeader(40, 52, 515, 'Annexure B - Head Wise Summary and Financial Particulars');
        $pageFour .= $this->renderPdfTable(40, 84, 515, 'Head Wise Summary on Income and TDS Thereon', ['Head', 'Section', 'Amount as per Source / 26AS', 'Amount as per Computation', 'Location of Income for Comparison', 'TDS'], $headWiseRows, [68, 48, 90, 90, 145, 74], ['left', 'left', 'right', 'right', 'left', 'right'], 7.8, 16);
        $pageFour .= $this->pdfText(40, 280, 'Financial particulars are presented from the presumptive business details captured in the return.', 9, 'F1');
        $pageFour .= $this->renderPdfTable(40, 300, 245, 'Statement of Liabilities', ['S. No.', 'Liabilities', 'Amount (Rs.)'], $liabilityRows, [40, 135, 70], ['left', 'left', 'right'], 8.3, 16);
        $pageFour .= $this->renderPdfTable(310, 300, 245, 'Statement of Assets', ['S. No.', 'Assets', 'Amount (Rs.)'], $assetRows, [40, 135, 70], ['left', 'left', 'right'], 8.3, 16);
        $pageFour .= $this->pdfLine(355, 706, 535, 706);
        $pageFour .= $this->pdfText(398, 700, 'Authorised Signatory', 10, 'F2');
        $pageFour .= $this->pdfText(385, 724, strtoupper($name), 10, 'F1');
        $pageFour .= $this->pdfText(420, 740, 'Date: ' . date('d.m.Y'), 9, 'F1');
        $pageFour .= $this->pdfText(40, 788, 'This is a system-generated computation statement intended for review and filing support.', 9, 'F1');
        $pageFour .= $this->pdfText(40, 804, 'Final processing remains subject to the Income Tax Department records and validation.', 9, 'F1');

        return $this->buildManualPdfDocument([$pageOne, $pageTwo, $pageThree, $pageFour]);
    }

    private function buildManualPdfDocument(array $pages): string
    {
        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Count ' . count($pages) . ' /Kids [';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        $nextObject = 5;
        $pageRefs = [];

        foreach ($pages as $pageContent) {
            $pageObject = $nextObject++;
            $contentObject = $nextObject++;
            $pageRefs[] = $pageObject . ' 0 R';
            $objects[$pageObject] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ' . $contentObject . ' 0 R >>';
            $objects[$contentObject] = '<< /Length ' . strlen($pageContent) . " >>\nstream\n" . $pageContent . "\nendstream";
        }

        $objects[2] .= implode(' ', $pageRefs) . '] >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $number => $object) {
            $offsets[$number] = strlen($pdf);
            $pdf .= $number . " 0 obj\n" . $object . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= 'xref' . "\n";
        $pdf .= '0 ' . (max(array_keys($objects)) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($index = 1; $index <= max(array_keys($objects)); $index++) {
            $pdf .= sprintf('%010d 00000 n ', $offsets[$index] ?? 0) . "\n";
        }

        $pdf .= 'trailer << /Size ' . (max(array_keys($objects)) + 1) . ' /Root 1 0 R >>' . "\n";
        $pdf .= 'startxref' . "\n" . $xrefOffset . "\n%%EOF";

        return $pdf;
    }

    // private function renderPdfInfoBox(float $x, float $y, float $width, float $height, array $rows): string
    // {
    //     $commands = $this->pdfStrokeRect($x, $y, $width, $height);
    //     $rowHeight = $height / max(count($rows), 1);

    //     foreach ($rows as $index => $row) {
    //         $rowY = $y + ($index * $rowHeight);
    //         $commands .= $this->pdfStrokeRect($x, $rowY, $width / 2, $rowHeight);
    //         $commands .= $this->pdfStrokeRect($x + ($width / 2), $rowY, $width / 2, $rowHeight);
    //         $commands .= $this->pdfText($x + 10, $rowY + 14, (string) ($row[0] ?? ''), 9, 'F2');
    //         $commands .= $this->pdfText($x + 120, $rowY + 14, (string) ($row[1] ?? ''), 9, 'F1');
    //         $commands .= $this->pdfText($x + 270, $rowY + 14, (string) ($row[2] ?? ''), 9, 'F2');
    //         $commands .= $this->pdfText($x + 390, $rowY + 14, (string) ($row[3] ?? ''), 9, 'F1');
    //     }

    //     return $commands;
    // }

    private function getDynamicFontSize(string $text, float $width, float $baseSize): float
    {
        $clean = preg_replace('/\s+/', ' ', trim($text)) ?? '';
        $len = strlen($clean);
        if ($len === 0) return $baseSize;

        $estimatedWidth = $len * $baseSize * 0.52;
        if ($estimatedWidth <= $width - 10) {
            return $baseSize;
        }

        $scaledSize = ($width - 10) / ($len * 0.52);
        return max(6.5, min($baseSize, $scaledSize));
    }

    private function renderPdfInfoBox(
        float $x,
        float $y,
        float $width,
        float $height,
        array $rows
    ): string {
        $commands = $this->pdfStrokeRect($x, $y, $width, $height);
        $rowHeight = $height / max(count($rows), 1);

        foreach ($rows as $index => $row) {
            $rowY = $y + ($index * $rowHeight);
            
            $hasSecondColumn = isset($row[2]) && $row[2] !== '';
            
            if ($hasSecondColumn) {
                $commands .= $this->pdfStrokeRect($x, $rowY, $width / 2, $rowHeight);
                $commands .= $this->pdfStrokeRect($x + ($width / 2), $rowY, $width / 2, $rowHeight);
            } else {
                $commands .= $this->pdfStrokeRect($x, $rowY, $width, $rowHeight);
            }

            // Fit and draw first column label (max width ~ 110)
            $label1 = $this->fitPdfCellText((string)$row[0], 110, 9);
            $commands .= $this->pdfText($x + 10, $rowY + 14, $label1, 9, 'F2');

            // Fit and draw first column value
            $valueWidth1 = $hasSecondColumn ? (($width / 2) - 130) : ($width - 130);
            $val1Str = (string)$row[1];
            
            if (!$hasSecondColumn && strlen($val1Str) > 75) {
                // Wrap text into 2 lines for single-column long values (Address, Bank, etc.)
                $lines = explode("\n", wordwrap($val1Str, 70, "\n", true));
                foreach ($lines as $lineIndex => $lineText) {
                    if ($lineIndex >= 2) break;
                    $lineY = $rowY + 9 + ($lineIndex * 10);
                    $fontSize = $this->getDynamicFontSize($lineText, $valueWidth1, 8.5);
                    $commands .= $this->pdfText($x + 120, $lineY, $lineText, $fontSize, 'F1');
                }
            } else {
                $fontSize = $this->getDynamicFontSize($val1Str, $valueWidth1, 9);
                if ($fontSize < 8.0) {
                    $commands .= $this->pdfText($x + 120, $rowY + 14, $val1Str, $fontSize, 'F1');
                } else {
                    $value1 = $this->fitPdfCellText($val1Str, $valueWidth1, 9);
                    $commands .= $this->pdfText($x + 120, $rowY + 14, $value1, 9, 'F1');
                }
            }

            if ($hasSecondColumn) {
                // Fit and draw second column label (max width ~ 110)
                $label2 = $this->fitPdfCellText((string)$row[2], 110, 9);
                $commands .= $this->pdfText($x + 270, $rowY + 14, $label2, 9, 'F2');

                // Fit and draw second column value (max width ~ 127.5)
                $valueWidth2 = ($width / 2) - 130;
                $val2Str = (string)($row[3] ?? '');
                $fontSize2 = $this->getDynamicFontSize($val2Str, $valueWidth2, 9);
                if ($fontSize2 < 8.0) {
                    $commands .= $this->pdfText($x + 390, $rowY + 14, $val2Str, $fontSize2, 'F1');
                } else {
                    $value2 = $this->fitPdfCellText($val2Str, $valueWidth2, 9);
                    $commands .= $this->pdfText($x + 390, $rowY + 14, $value2, 9, 'F1');
                }
            }
        }

        return $commands;
    }

    private function renderPdfTable(
        float $x,
        float $y,
        float $width,
        string $title,
        array $headers,
        array $rows,
        array $widths,
        array $alignments,
        float $fontSize,
        float $rowHeight
    ): string {
        $commands = $this->pdfSectionHeader($x, $y, $width, $title);
        $headerY = $y + 22;
        $currentX = $x;

        foreach ($headers as $index => $header) {
            $cellWidth = (float) ($widths[$index] ?? 0);
            $commands .= $this->pdfFillRectRgb($currentX, $headerY, $cellWidth, $rowHeight, 0.88, 0.91, 1.0);
            $commands .= $this->pdfStrokeRect($currentX, $headerY, $cellWidth, $rowHeight);
            $commands .= $this->pdfText($currentX + 6, $headerY + 12, $this->fitPdfCellText((string) $header, $cellWidth, $fontSize), $fontSize, 'F2');
            $currentX += $cellWidth;
        }

        $rowY = $headerY + $rowHeight;
        foreach ($rows as $row) {
            $commands .= $this->pdfCellRow($x, $rowY, $widths, $row, $alignments, $fontSize, $rowHeight);
            $rowY += $rowHeight;
        }

        return $commands;
    }

    private function pdfSectionHeader(float $x, float $y, float $width, string $title): string
    {
        return $this->pdfFillRectRgb($x, $y, $width, 22, 0.15, 0.39, 0.92)
            . $this->pdfStrokeRect($x, $y, $width, 22)
            . "1 g\n"
            . $this->pdfText($x + 8, $y + 14, $title, 10, 'F2')
            . "0 g\n";
    }

    private function renderPdfSectionTable(
        float $x,
        float $y,
        float $width,
        string $title,
        string $reference,
        array $notes,
        array $rows
    ): string {
        $commands = $this->pdfSectionHeader($x, $y, $width, $title);
        $cursorY = $y + 22;

        // if ($reference !== '') {
        //     $commands .= $this->pdfText($x + 8, $cursorY + 12, $reference, 9, 'F1');
        //     $cursorY += 16;
        // }


        if ($reference !== '') {

    $commands .= $this->pdfStrokeRect(
        $x,
        $cursorY,
        $width,
        18
    );

    $commands .= $this->pdfText(
        $x + 8,
        $cursorY + 12,
        $reference,
        9,
        'F2'
    );

    $cursorY += 18;
}

        // foreach ($notes as $note) {
        //     $commands .= $this->pdfText($x + 8, $cursorY + 12, (string) $note, 8.5, 'F1');
        //     $cursorY += 14;
        // }

        foreach ($notes as $note) {
            $lines = explode("\n", wordwrap((string) $note, 95, "\n", true));
            foreach ($lines as $line) {
                $commands .= $this->pdfStrokeRect($x, $cursorY, $width, 18);
                $commands .= $this->pdfText($x + 8, $cursorY + 12, $line, 8.5, 'F1');
                $cursorY += 18;
            }
        }



        return $commands . $this->renderPdfTable(
            $x,
            $cursorY,
            $width,
            '',
            ['Particulars', 'Reference', 'Amount (Rs.)'],
            $rows,
            [293, 92, 130],
            ['left', 'left', 'right'],
            8.5,
            16
        );
    }

    private function pdfPageHeader(string $text): string
    {
        return $this->pdfText(40, 28, $text, 9, 'F1')
            . $this->pdfLine(40, 34, 555, 34);
    }

    private function pdfCellRow(float $x, float $y, array $widths, array $values, array $alignments, float $fontSize, float $rowHeight): string
    {
        $commands = '';
        $currentX = $x;

        foreach ($widths as $index => $cellWidth) {
            $text = (string) ($values[$index] ?? '');
            $alignment = $alignments[$index] ?? 'left';
            $commands .= $this->pdfStrokeRect($currentX, $y, (float) $cellWidth, $rowHeight);
            $commands .= $this->pdfTableText($currentX, $y, (float) $cellWidth, $rowHeight, $text, $alignment, $fontSize);
            $currentX += (float) $cellWidth;
        }

        return $commands;
    }

    private function pdfTableText(float $x, float $y, float $width, float $rowHeight, string $text, string $alignment, float $fontSize): string
    {
        $cellFont = $this->getDynamicFontSize($text, $width, $fontSize);

        if ($cellFont >= $fontSize - 1.5) {
            $fitted = preg_replace('/\s+/', ' ', trim($text)) ?? '';
            $activeFont = $cellFont;
        } else {
            $fitted = $this->fitPdfCellText($text, $width, $fontSize);
            $activeFont = $fontSize;
        }

        $textWidth = $this->estimatePdfTextWidth($fitted, $activeFont);
        $textX = $x + 6;

        if ($alignment === 'right') {
            $textX = max($x + 6, $x + $width - $textWidth - 6);
        }

        return $this->pdfText($textX, $y + (($rowHeight - $activeFont) / 2) + 9, $fitted, $activeFont, 'F1');
    }

    private function fitPdfCellText(string $text, float $width, float $fontSize): string
    {
        $clean = preg_replace('/\s+/', ' ', trim($text)) ?? '';
        $maxChars = max(1, (int) floor(($width - 10) / max($fontSize * 0.55, 1)));

        if (strlen($clean) <= $maxChars) {
            return $clean;
        }

        return rtrim(substr($clean, 0, max(1, $maxChars - 3))) . '...';
    }

    private function estimatePdfTextWidth(string $text, float $fontSize): float
    {
        return strlen($text) * $fontSize * 0.52;
    }

    private function pdfText(float $x, float $yTop, string $text, float $size, string $font): string
    {
        return 'BT /' . $font . ' ' . $this->formatPdfNumber($size)
            . ' Tf 1 0 0 1 ' . $this->formatPdfNumber($x)
            . ' ' . $this->formatPdfNumber(842 - $yTop)
            . ' Tm (' . $this->escapePdfText($text) . ") Tj ET\n";
    }

    private function pdfStrokeRect(float $x, float $yTop, float $width, float $height): string
    {
        return $this->formatPdfNumber($x) . ' '
            . $this->formatPdfNumber(842 - $yTop - $height) . ' '
            . $this->formatPdfNumber($width) . ' '
            . $this->formatPdfNumber($height) . " re S\n";
    }

    private function pdfFillRect(float $x, float $yTop, float $width, float $height, float $gray): string
    {
        return $this->formatPdfNumber($gray) . ' g '
            . $this->formatPdfNumber($x) . ' '
            . $this->formatPdfNumber(842 - $yTop - $height) . ' '
            . $this->formatPdfNumber($width) . ' '
            . $this->formatPdfNumber($height) . " re f 0 g\n";
    }

    private function pdfFillRectRgb(float $x, float $yTop, float $width, float $height, float $r, float $g, float $b): string
    {
        return $this->formatPdfNumber($r) . ' '
            . $this->formatPdfNumber($g) . ' '
            . $this->formatPdfNumber($b) . " rg "
            . $this->formatPdfNumber($x) . ' '
            . $this->formatPdfNumber(842 - $yTop - $height) . ' '
            . $this->formatPdfNumber($width) . ' '
            . $this->formatPdfNumber($height) . " re f 0 g\n";
    }

    private function pdfLine(float $x1, float $y1Top, float $x2, float $y2Top): string
    {
        return $this->formatPdfNumber($x1) . ' ' . $this->formatPdfNumber(842 - $y1Top)
            . ' m ' . $this->formatPdfNumber($x2) . ' ' . $this->formatPdfNumber(842 - $y2Top) . " l S\n";
    }

    private function formatPdfNumber(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }

    private function escapePdfText(string $value): string
    {
        return str_replace(
            ['\\', '(', ')', "\r", "\n"],
            ['\\\\', '\\(', '\\)', '', ' '],
            $value
        );
    }

    private function resolveComputedTaxData(array $allData): array
    {
        $savedComputation = $allData['computation']['computed'] ?? null;
        if (is_array($savedComputation)) {
            return $savedComputation;
        }

        $calculator = new TaxCalculator();

        return $calculator->compute($allData);
    }

    private function resolvePdfTempDirectory(): string
    {
        $preferredPaths = [
            WRITEPATH . 'cache' . DIRECTORY_SEPARATOR . 'dompdf',
            WRITEPATH . 'dompdf' . DIRECTORY_SEPARATOR . 'tmp',
            WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'dompdf',
        ];

        foreach ($preferredPaths as $directory) {
            if ($this->ensureWritableDirectory($directory)) {
                return $directory;
            }
        }

        throw new \RuntimeException('Unable to prepare a writable temp directory for PDF generation.');
    }

    private function resolveWritableDirectory(string $preferredPath, string $fallbackPath): string
    {
        foreach ([$preferredPath, $fallbackPath] as $directory) {
            if ($this->ensureWritableDirectory($directory)) {
                return $directory;
            }
        }

        throw new \RuntimeException('Unable to prepare a writable directory for PDF generation.');
    }

    private function ensureWritableDirectory(string $directory): bool
    {
        if (is_dir($directory)) {
            return is_writable($directory);
        }

        if (! @mkdir($directory, 0775, true) && ! is_dir($directory)) {
            return false;
        }

        return is_writable($directory);
    }
}