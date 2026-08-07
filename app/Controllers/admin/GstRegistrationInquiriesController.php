<?php

namespace App\Controllers\admin;

use App\Models\GstRegistrationInquiryModel;
use App\Services\AdminActivityLogger;

class GstRegistrationInquiriesController extends AdminBaseController
{
    protected GstRegistrationInquiryModel $gstInquiryModel;
    protected AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->gstInquiryModel = new GstRegistrationInquiryModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('inquiries.view')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getGet('status'));
        $query = trim((string) $this->request->getGet('q'));

        $this->gstInquiryModel->orderBy('created_at', 'DESC');

        if ($status !== '') {
            $this->gstInquiryModel->where('status', $status);
        }

        if ($query !== '') {
            $this->gstInquiryModel->groupStart()
                ->like('firm_name', $query)
                ->orLike('email', $query)
                ->orLike('mobile', $query)
                ->orLike('pan_number', $query)
                ->orLike('state', $query)
                ->groupEnd();
        }

        $inquiries = $this->gstInquiryModel->paginate($this->perPage(), 'gst_inquiries');

        return $this->render('admin/gst_inquiries/index', [
            'pageTitle'  => 'GST Registration Inquiries',
            'breadcrumb' => [['label' => 'GST Registration Inquiries', 'url' => '']],
            'inquiries'  => $inquiries,
            'pager'      => $this->gstInquiryModel->pager,
            'status'     => $status,
            'q'          => $query,
        ]);
    }

    public function show(int $id)
    {
        if ($redirect = $this->authorize('inquiries.view')) {
            return $redirect;
        }

        $inquiry = $this->gstInquiryModel->find($id);

        if ($inquiry === null) {
            return redirect()->to(site_url('admin/gst-registration-inquiries'))->with('error', 'Inquiry not found.');
        }

        return $this->render('admin/gst_inquiries/show', [
            'pageTitle'  => 'GST Registration Inquiry #' . $id,
            'breadcrumb' => [
                ['label' => 'GST Registration Inquiries', 'url' => 'admin/gst-registration-inquiries'],
                ['label' => '#' . $id, 'url' => ''],
            ],
            'inquiry'    => $inquiry,
        ]);
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getPost('status'));

        if (!in_array($status, ['new', 'reviewed', 'contacted', 'closed'], true)) {
            return redirect()->to(site_url('admin/gst-registration-inquiries/' . $id))->with('error', 'Invalid status.');
        }

        $updated = $this->gstInquiryModel->markStatus($id, $status);
        if (!$updated) {
            return redirect()->to(site_url('admin/gst-registration-inquiries/' . $id))->with('error', 'Could not update status.');
        }

        $this->activityLogger->log(
            'update',
            'gst_registration_inquiries',
            'Updated GST registration inquiry #' . $id . ' status to ' . $status,
            'gst_inquiry',
            $id
        );

        return redirect()->to(site_url('admin/gst-registration-inquiries/' . $id))->with('success', 'Status updated.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('inquiries.manage')) {
            return $redirect;
        }

        $inquiry = $this->gstInquiryModel->find($id);
        if ($inquiry === null) {
            return redirect()->to(site_url('admin/gst-registration-inquiries'))->with('error', 'Inquiry not found.');
        }

        // Clean up files on deletion
        $fields = ['pan_card', 'aadhaar_card', 'passport_photo', 'rent_agreement', 'business_proof'];
        $targetDir = WRITEPATH . 'uploads/gst-registration/';
        foreach ($fields as $field) {
            if ($inquiry[$field] !== null && is_file($targetDir . $inquiry[$field])) {
                @unlink($targetDir . $inquiry[$field]);
            }
        }

        $this->gstInquiryModel->delete($id);

        $this->activityLogger->log(
            'delete',
            'gst_registration_inquiries',
            'Deleted GST registration inquiry from ' . $inquiry['firm_name'] . ' (' . $inquiry['email'] . ').',
            'gst_inquiry',
            $id
        );

        return redirect()->to(site_url('admin/gst-registration-inquiries'))->with('success', 'Inquiry deleted successfully.');
    }

    public function downloadFile(int $id, string $field)
    {
        if ($redirect = $this->authorize('inquiries.view')) {
            return $redirect;
        }

        $allowedFields = ['pan_card', 'aadhaar_card', 'passport_photo', 'rent_agreement', 'business_proof'];
        if (!in_array($field, $allowedFields, true)) {
            return redirect()->back()->with('error', 'Unauthorized file access request.');
        }

        $inquiry = $this->gstInquiryModel->find($id);
        if ($inquiry === null || $inquiry[$field] === null) {
            return redirect()->back()->with('error', 'File not found.');
        }

        $filePath = WRITEPATH . 'uploads/gst-registration/' . $inquiry[$field];
        if (!is_file($filePath)) {
            return redirect()->back()->with('error', 'File does not exist on server.');
        }

        // Generate clean original filename download format
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $downloadName = str_replace(' ', '_', $inquiry['firm_name']) . '_' . $field . '.' . $extension;

        return $this->response->download($filePath, null)->setFileName($downloadName);
    }
}
