<?php

namespace App\Controllers\admin;

use App\Models\NewsletterSubscriberModel;
use App\Models\WebsiteInquiryModel;
use App\Services\AdminActivityLogger;

class InquiriesController extends AdminBaseController
{
    protected WebsiteInquiryModel $inquiryModel;
    protected NewsletterSubscriberModel $subscriberModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->inquiryModel = new WebsiteInquiryModel();
        $this->subscriberModel = new NewsletterSubscriberModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('inquiries.view')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getGet('status'));

        $this->inquiryModel
             ->select('website_inquiries.*, assigned.name as assigned_name, updater.name as updater_name')
             ->join('admin_users as assigned', 'assigned.id = website_inquiries.assigned_to', 'left')
             ->join('admin_users as updater', 'updater.id = website_inquiries.last_updated_by', 'left')
             ->orderBy('website_inquiries.created_at', 'DESC');

        if ($status !== '') {
            $this->inquiryModel->where('website_inquiries.status', $status);
        }

        $inquiries = $this->inquiryModel->paginate($this->perPage(), 'inquiries');

        $adminUserModel = new \App\Models\AdminUserModel();
        $adminUsers = $adminUserModel->where('status', 'active')->findAll();

        return $this->render('admin/inquiries/index', [
            'pageTitle'   => 'Inquiries',
            'breadcrumb'  => [['label' => 'Inquiries', 'url' => '']],
            'status'      => $status,
            'inquiries'   => $inquiries,
            'pager'       => $this->inquiryModel->pager,
            'adminUsers'  => $adminUsers,
            'subscribers' => $this->subscriberModel->orderBy('created_at', 'DESC')->findAll(100),
        ]);
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getPost('status'));
        $notes  = trim((string) $this->request->getPost('admin_notes'));

        if (!in_array($status, ['new', 'reviewed', 'contacted', 'closed'], true)) {
            return redirect()->to(site_url('admin/inquiries'))->with('error', 'Invalid inquiry status.');
        }

        $updated = $this->inquiryModel->markStatus($id, $status, $notes !== '' ? $notes : null);
        if (!$updated) {
            return redirect()->to(site_url('admin/inquiries'))->with('error', 'Could not update inquiry status.');
        }

        return redirect()->to(site_url('admin/inquiries'))->with('success', 'Inquiry status updated.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $redirect;
        }

        $inquiry = $this->inquiryModel->find($id);
        if ($inquiry === null) {
            return redirect()->to(site_url('admin/inquiries'))->with('error', 'Inquiry not found.');
        }

        $this->inquiryModel->delete($id);

        $this->activityLogger->log(
            'delete',
            'inquiries',
            'Deleted inquiry from ' . $inquiry['full_name'] . ' (' . $inquiry['email'] . ').',
            'inquiry',
            $id,
            [
                'full_name' => $inquiry['full_name'],
                'email' => $inquiry['email'],
                'mobile' => $inquiry['mobile'] ?? '',
                'service_interest' => $inquiry['service_interest'] ?? '',
                'company_name' => $inquiry['company_name'] ?? '',
                'message' => $inquiry['message'] ?? ''
            ]
        );

        return redirect()->to(site_url('admin/inquiries'))->with('success', 'Inquiry deleted successfully.');
    }

    public function bulkDelete()
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $redirect;
        }

        $ids = (array) $this->request->getPost('ids');
        if ($ids === []) {
            return redirect()->to(site_url('admin/inquiries'))->with('error', 'No inquiries selected.');
        }

        $deletedDetails = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            $inquiry = $this->inquiryModel->find($id);
            if ($inquiry === null) {
                continue;
            }

            $this->inquiryModel->delete($id);
            $deletedDetails[] = $inquiry['full_name'] . ' (' . $inquiry['email'] . ')';
        }

        if ($deletedDetails !== []) {
            $this->activityLogger->log(
                'bulk_delete',
                'inquiries',
                'Bulk deleted ' . count($deletedDetails) . ' inquiries.',
                'inquiry',
                null,
                ['deleted_inquiries' => $deletedDetails]
            );
        }

        return redirect()->to(site_url('admin/inquiries'))->with('success', 'Selected inquiries deleted successfully.');
    }

    public function update(int $id)
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $redirect;
        }

        $inquiry = $this->inquiryModel->find($id);
        if ($inquiry === null) {
            return redirect()->to(site_url('admin/inquiries'))->with('error', 'Inquiry not found.');
        }

        $status = trim((string) $this->request->getPost('status'));
        $callbackAnswer = trim((string) $this->request->getPost('callback_answer'));
        $callbackAnswered = $callbackAnswer !== '' ? 1 : 0;
        $assignedTo = $this->request->getPost('assigned_to');
        $notes = trim((string) $this->request->getPost('admin_notes'));
        $itrUser = trim((string) $this->request->getPost('itr_username'));
        $itrPass = trim((string) $this->request->getPost('itr_password'));

        if (!in_array($status, ['new', 'reviewed', 'contacted', 'callback', 'closed'], true)) {
            return redirect()->to(site_url('admin/inquiries'))->with('error', 'Invalid inquiry status.');
        }

        helper('admin_auth');
        $currentAdminId = current_admin_id();

        $updateData = [
            'status'            => $status,
            'callback_answered' => $callbackAnswered,
            'callback_answer'   => $callbackAnswer !== '' ? $callbackAnswer : null,
            'assigned_to'       => ($assignedTo !== '' && (int) $assignedTo > 0) ? (int) $assignedTo : null,
            'admin_notes'       => $notes !== '' ? $notes : null,
            'itr_username'      => $itrUser !== '' ? $itrUser : null,
            'itr_password'      => $itrPass !== '' ? $itrPass : null,
            'last_updated_by'   => $currentAdminId,
        ];

        if (in_array($status, ['reviewed', 'contacted', 'callback', 'closed'], true)) {
            $updateData['reviewed_at'] = date('Y-m-d H:i:s');
        }

        $this->inquiryModel->update($id, $updateData);

        return redirect()->to(site_url('admin/inquiries'))->with('success', 'Inquiry updated successfully.');
    }

    public function export()
    {
        if ($redirect = $this->authorize('inquiries.view')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getGet('status'));

        $this->inquiryModel
             ->select('website_inquiries.*, assigned.name as assigned_name, updater.name as updater_name')
             ->join('admin_users as assigned', 'assigned.id = website_inquiries.assigned_to', 'left')
             ->join('admin_users as updater', 'updater.id = website_inquiries.last_updated_by', 'left')
             ->orderBy('website_inquiries.created_at', 'DESC');

        if ($status !== '') {
            $this->inquiryModel->where('website_inquiries.status', $status);
        }

        $inquiries = $this->inquiryModel->findAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $headers = [
            'ID', 'Created At', 'Full Name', 'Email', 'Mobile', 
            'Company Name', 'State', 'Service Interest', 'Preferred Time', 
            'Message', 'Status', 'Callback Answered', 'Callback Answer', 'Assigned To', 'Last Updated By', 
            'ITR Username', 'ITR Password', 'Admin Notes'
        ];

        foreach ($headers as $colIdx => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue($colLetter . '1', $header);
            $sheet->getStyle($colLetter . '1')->getFont()->setBold(true);
        }

        // Rows
        $row = 2;
        foreach ($inquiries as $inq) {
            $sheet->setCellValue('A' . $row, $inq['id']);
            $sheet->setCellValue('B' . $row, $inq['created_at']);
            $sheet->setCellValue('C' . $row, $inq['full_name']);
            $sheet->setCellValue('D' . $row, $inq['email']);
            $sheet->setCellValue('E' . $row, $inq['mobile'] ?? '');
            $sheet->setCellValue('F' . $row, $inq['company_name'] ?? '');
            $sheet->setCellValue('G' . $row, $inq['state'] ?? '');
            $sheet->setCellValue('H' . $row, $inq['service_interest'] ?? '');
            $sheet->setCellValue('I' . $row, $inq['preferred_time'] ?? '');
            $sheet->setCellValue('J' . $row, $inq['message'] ?? '');
            $sheet->setCellValue('K' . $row, ucfirst((string) $inq['status']));
            $sheet->setCellValue('L' . $row, $inq['callback_answered'] ? 'Yes' : 'No');
            $sheet->setCellValue('M' . $row, $inq['callback_answer'] ?? '');
            $sheet->setCellValue('N' . $row, $inq['assigned_name'] ?? '');
            $sheet->setCellValue('O' . $row, $inq['updater_name'] ?? '');
            $sheet->setCellValue('P' . $row, $inq['itr_username'] ?? '');
            $sheet->setCellValue('Q' . $row, $inq['itr_password'] ?? '');
            $sheet->setCellValue('R' . $row, $inq['admin_notes'] ?? '');
            $row++;
        }

        // Auto-size columns
        foreach (range(1, count($headers)) as $colIdx) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $filename = 'Inquiries_Export_' . date('Y-m-d_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function inlineUpdate(int $id)
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(403);
        }

        $inquiry = $this->inquiryModel->find($id);
        if ($inquiry === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Inquiry not found'
            ])->setStatusCode(404);
        }

        $field = trim((string) $this->request->getPost('field'));
        $value = $this->request->getPost('value');

        if (!in_array($field, ['status', 'assigned_to', 'itr_username', 'itr_password'], true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid field'
            ])->setStatusCode(400);
        }

        helper('admin_auth');
        $currentAdminId = current_admin_id();

        $updateData = [
            'last_updated_by' => $currentAdminId,
        ];

        if ($field === 'status') {
            $status = trim((string) $value);
            if (!in_array($status, ['new', 'reviewed', 'contacted', 'callback', 'closed'], true)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid status value'
                ])->setStatusCode(400);
            }
            $updateData['status'] = $status;
            if (in_array($status, ['reviewed', 'contacted', 'callback', 'closed'], true)) {
                $updateData['reviewed_at'] = date('Y-m-d H:i:s');
            }
        } elseif ($field === 'assigned_to') {
            $assignedTo = $value;
            $updateData['assigned_to'] = ($assignedTo !== '' && (int) $assignedTo > 0) ? (int) $assignedTo : null;
        } elseif ($field === 'itr_username') {
            $updateData['itr_username'] = trim((string) $value) !== '' ? trim((string) $value) : null;
        } elseif ($field === 'itr_password') {
            $updateData['itr_password'] = trim((string) $value) !== '' ? trim((string) $value) : null;
        }

        if ($this->inquiryModel->update($id, $updateData)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Inquiry updated successfully',
                'csrf_hash' => csrf_hash()
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update database'
        ])->setStatusCode(500);
    }

    public function sendEmail(int $id)
    {
        if ($redirect = $this->authorize('inquiries.view')) {
            return $redirect;
        }

        $inquiry = $this->inquiryModel->find($id);
        if ($inquiry === null) {
            return redirect()->to(site_url('admin/inquiries'))->with('error', 'Inquiry not found.');
        }

        $subject = trim((string) $this->request->getPost('subject'));
        $message = trim((string) $this->request->getPost('message'));

        if ($subject === '' || $message === '') {
            return redirect()->back()
                             ->with('error', 'Subject and message are required fields.');
        }

        try {
            $emailService = \Config\Services::email();

            // Set From and To
            $emailService->setFrom(
                env('SMTP_FROM', env('SMTP_USER', 'noreply@1taxcares.com')),
                env('SMTP_FROM_NAME', '1 TaxCares')
            );
            $emailService->setTo($inquiry['email']);
            $emailService->setSubject($subject);
            $emailService->setMailType('html');

            // Set message
            $emailService->setMessage(nl2br(esc($message)));

            // Handle optional attachment
            $attachment = $this->request->getFile('attachment');
            $hasAttachment = false;
            $attachmentName = '';
            if ($attachment && $attachment->isValid() && !$attachment->hasMoved()) {
                $emailService->attach(
                    $attachment->getTempName(),
                    'attachment',
                    $attachment->getClientName(),
                    $attachment->getClientMimeType()
                );
                $hasAttachment = true;
                $attachmentName = $attachment->getClientName();
            }

            if ($emailService->send()) {
                // Log activity
                $this->activityLogger->log(
                    'send_email',
                    'inquiries',
                    'Sent email directly to inquiry lead ' . $inquiry['email'] . ' with subject "' . $subject . '"' . ($hasAttachment ? ' and attachment "' . $attachmentName . '"' : '') . '.',
                    'inquiry',
                    $id,
                    [
                        'recipient' => $inquiry['email'],
                        'subject' => $subject,
                        'has_attachment' => $hasAttachment,
                        'attachment_name' => $attachmentName
                    ]
                );

                return redirect()->back()
                                 ->with('success', 'Email sent successfully to ' . $inquiry['email'] . '!');
            }

            // If send fails, get debugger info
            $debugger = $emailService->printDebugger(['headers', 'subject', 'body']);
            log_message('error', 'Direct Email Sending Failed for ' . $inquiry['email'] . ': ' . $debugger);
            return redirect()->back()
                             ->with('error', 'Failed to send email. Please check server email configurations.');

        } catch (\Exception $e) {
            log_message('error', 'Direct Email Exception for ' . $inquiry['email'] . ': ' . $e->getMessage());
            return redirect()->back()
                             ->with('error', 'An error occurred while sending email: ' . $e->getMessage());
        }
    }

    public function saveRow(int $id)
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(403);
        }

        $inquiry = $this->inquiryModel->find($id);
        if ($inquiry === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Inquiry not found'
            ])->setStatusCode(404);
        }

        $status = trim((string) $this->request->getPost('status'));
        $assignedTo = $this->request->getPost('assigned_to');
        $itrUser = trim((string) $this->request->getPost('itr_username'));
        $itrPass = trim((string) $this->request->getPost('itr_password'));

        if ($status !== '' && !in_array($status, ['new', 'reviewed', 'contacted', 'callback', 'closed'], true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid status value'
            ])->setStatusCode(400);
        }

        helper('admin_auth');
        $currentAdminId = current_admin_id();

        $updateData = [
            'last_updated_by' => $currentAdminId,
            'itr_username' => $itrUser !== '' ? $itrUser : null,
            'itr_password' => $itrPass !== '' ? $itrPass : null,
        ];

        if ($status !== '') {
            $updateData['status'] = $status;
            if (in_array($status, ['reviewed', 'contacted', 'callback', 'closed'], true)) {
                $updateData['reviewed_at'] = date('Y-m-d H:i:s');
            }
        }

        $updateData['assigned_to'] = ($assignedTo !== '' && (int) $assignedTo > 0) ? (int) $assignedTo : null;

        if ($this->inquiryModel->update($id, $updateData)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Inquiry saved successfully',
                'csrf_hash' => csrf_hash()
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update database'
        ])->setStatusCode(500);
    }
}