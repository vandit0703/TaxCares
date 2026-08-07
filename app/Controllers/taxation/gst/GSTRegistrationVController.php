<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstRegistrationInquiryModel;
use App\Models\WebsiteInquiryModel;

class GSTRegistrationVController extends BaseController
{
    protected GstRegistrationInquiryModel $gstInquiryModel;
    protected WebsiteInquiryModel $websiteInquiryModel;

    public function __construct()
    {
        $this->gstInquiryModel = new GstRegistrationInquiryModel();
        $this->websiteInquiryModel = new WebsiteInquiryModel();
    }

    public function index()
    {
        return view('layout/header', ['title' => 'GST Registration'])
            . view('taxation/gst/gst_registration_v')
            . view('layout/footer');
    }

    public function submit()
    {
        // 1. Validation Rules
        $rules = [
            'firm_name'          => 'required|min_length[3]',
            'address'            => 'required',
            'state'              => 'required',
            'pan_number'         => 'required|min_length[10]|max_length[10]',
            'mobile'             => 'required|min_length[10]|max_length[15]',
            'email'              => 'required|valid_email',
            'nature_of_business' => 'required',
        ];

        if ($this->request->isAJAX()) {
            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Please fill all required fields correctly.',
                    'errors' => $this->validator->getErrors()
                ]);
            }
        } else {
            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }

        // 2. Process File Uploads (Optional)
        $filesToUpload = ['pan_card', 'aadhaar_card', 'passport_photo', 'rent_agreement', 'business_proof'];
        $uploadedData = [];
        $errors = [];

        $targetDir = WRITEPATH . 'uploads/gst-registration';
        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Could not prepare the upload directory.']);
            }
            return redirect()->back()->withInput()->with('error', 'Could not prepare the upload directory.');
        }

        foreach ($filesToUpload as $fieldName) {
            $file = $this->request->getFile($fieldName);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Validate extension
                $ext = strtolower($file->getClientExtension());
                if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
                    $errors[] = "Invalid file type for " . ucwords(str_replace('_', ' ', $fieldName)) . ". Supported: PDF, JPG, PNG.";
                    continue;
                }
                // Validate size (max 5MB)
                if ($file->getSizeByUnit('mb') > 5) {
                    $errors[] = ucwords(str_replace('_', ' ', $fieldName)) . " exceeds maximum file size limit (5MB).";
                    continue;
                }

                $storedName = $file->getRandomName();
                $file->move($targetDir, $storedName);

                $uploadedData[$fieldName] = $storedName;
            } else {
                $uploadedData[$fieldName] = null;
            }
        }

        if ($errors !== []) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => implode("\n", $errors)]);
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // 3. Save GST inquiry details
        $gstData = [
            'firm_name'          => trim((string) $this->request->getPost('firm_name')),
            'address'            => trim((string) $this->request->getPost('address')),
            'state'              => trim((string) $this->request->getPost('state')),
            'pan_number'         => strtoupper(trim((string) $this->request->getPost('pan_number'))),
            'mobile'             => trim((string) $this->request->getPost('mobile')),
            'email'              => strtolower(trim((string) $this->request->getPost('email'))),
            'nature_of_business' => trim((string) $this->request->getPost('nature_of_business')),
            'pan_card'           => $uploadedData['pan_card'],
            'aadhaar_card'       => $uploadedData['aadhaar_card'],
            'passport_photo'     => $uploadedData['passport_photo'],
            'rent_agreement'     => $uploadedData['rent_agreement'],
            'business_proof'     => $uploadedData['business_proof'],
            'status'             => 'new',
        ];

        $gstInquiryId = $this->gstInquiryModel->createInquiry($gstData);

        // 4. Save entry in standard website_inquiries table (Double Entry Integration)
        $attachmentsList = [];
        foreach ($uploadedData as $key => $val) {
            if ($val !== null) {
                $attachmentsList[] = ucwords(str_replace('_', ' ', $key)) . ": " . $val;
            }
        }
        $attachmentsString = $attachmentsList !== [] ? "\nUploaded Files:\n" . implode("\n", $attachmentsList) : "";

        $websiteInquiryData = [
            'full_name'        => $gstData['firm_name'] . ' (Contact: ' . $gstData['mobile'] . ')',
            'email'            => $gstData['email'],
            'mobile'           => $gstData['mobile'],
            'company_name'     => $gstData['firm_name'],
            'state'            => $gstData['state'],
            'service_interest' => 'GST Registration',
            'message'          => "PAN Number: " . $gstData['pan_number'] . "\n"
                                . "Address: " . $gstData['address'] . "\n"
                                . "Nature of Business: " . $gstData['nature_of_business'] . $attachmentsString,
            'source_page'      => 'tax/gst-registrationv',
            'source_form'      => 'gst-registration-v-form',
            'source_route'     => current_url(),
            'status'           => 'new',
            'ip_address'       => $this->request->getIPAddress(),
            'user_agent'       => substr((string) $this->request->getUserAgent(), 0, 255),
        ];

        $this->websiteInquiryModel->createInquiry($websiteInquiryData);

        // 5. Send Notification Email to Admin
        $this->sendAdminEmail($gstData);

        // 6. Redirect or Return AJAX Success
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Thank you. Our GST Expert will contact you shortly.'
            ]);
        }

        return redirect()->to(site_url('tax/gst-registrationv'))->with('sweet_success', 'Thank you. Our GST Expert will contact you shortly.');
    }

    private function sendAdminEmail(array $data): void
    {
        try {
            $recipient = env('INQUIRY_NOTIFICATION_TO', env('SMTP_FROM', 'icaretaxadvisory@gmail.com'));
            if ($recipient === '') {
                return;
            }

            $emailService = \Config\Services::email();
            $emailService->setFrom(
                env('SMTP_FROM', env('SMTP_USER', 'noreply@1taxcares.com')),
                env('SMTP_FROM_NAME', '1 TaxCares')
            );
            $emailService->setTo($recipient);
            $emailService->setSubject('New GST Registration Inquiry');
            $emailService->setMailType('html');

            $attachmentsHtml = 'None';
            $attachmentsList = [];
            foreach (['pan_card', 'aadhaar_card', 'passport_photo', 'rent_agreement', 'business_proof'] as $field) {
                if ($data[$field] !== null) {
                    $attachmentsList[] = '<li>' . ucwords(str_replace('_', ' ', $field)) . ': ' . esc($data[$field]) . '</li>';
                }
            }
            if ($attachmentsList !== []) {
                $attachmentsHtml = '<ul>' . implode('', $attachmentsList) . '</ul>';
            }

            $message = '<div style="font-family:Segoe UI,Arial,sans-serif;max-width:620px;line-height:1.6;color:#333;">'
                . '<h2 style="margin-bottom:8px;color:#1e3a8a;border-bottom:2px solid #3b82f6;padding-bottom:8px;">New GST Registration Inquiry</h2>'
                . '<p>A new GST Registration inquiry has been received on the website.</p>'
                . '<table style="width:100%;border-collapse:collapse;margin-top:15px;">'
                . $this->buildEmailRow('Firm Name', $data['firm_name'])
                . $this->buildEmailRow('Address', $data['address'])
                . $this->buildEmailRow('State', $data['state'])
                . $this->buildEmailRow('PAN Number', $data['pan_number'])
                . $this->buildEmailRow('Mobile', $data['mobile'])
                . $this->buildEmailRow('Email', $data['email'])
                . $this->buildEmailRow('Nature of Business', $data['nature_of_business'])
                . $this->buildEmailRow('Attachments', $attachmentsHtml)
                . '</table></div>';

            $emailService->setMessage($message);
            $emailService->send();
        } catch (\Throwable $exception) {
            log_message('error', 'GST Inquiry admin email notification failed: ' . $exception->getMessage());
        }
    }

    private function buildEmailRow(string $label, string $value): string
    {
        return '<tr>'
            . '<th style="text-align:left;padding:10px;border:1px solid #e5e7eb;background:#f8fafc;width:180px">' . esc($label) . '</th>'
            . '<td style="padding:10px;border:1px solid #e5e7eb">' . $value . '</td>'
            . '</tr>';
    }
}
