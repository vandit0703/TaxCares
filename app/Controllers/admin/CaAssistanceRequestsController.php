<?php

namespace App\Controllers\admin;

use App\Models\CaAssistanceRequestModel;
use App\Services\AdminActivityLogger;

class CaAssistanceRequestsController extends AdminBaseController
{
    private CaAssistanceRequestModel $requests;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->requests = new CaAssistanceRequestModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('ca_assistance.view')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getGet('status'));
        $serviceKey = trim((string) $this->request->getGet('service'));
        $query = trim((string) $this->request->getGet('q'));
        $builder = $this->requests->orderBy('created_at', 'DESC');

        if (in_array($status, ['new', 'contacted', 'scheduled', 'closed'], true)) {
            $builder->where('status', $status);
        }
        if (array_key_exists($serviceKey, CaAssistanceRequestModel::SERVICES)) {
            $builder->where('service_key', $serviceKey);
        }
        if ($query !== '') {
            $builder->groupStart()
                ->like('customer_name', $query)
                ->orLike('mobile', $query)
                ->orLike('description', $query)
                ->groupEnd();
        }

        $requests = $builder->paginate($this->perPage(), 'ca_assistance');

        return $this->render('admin/ca_assistance_requests/index', [
            'pageTitle' => 'CA Assistance Requests',
            'breadcrumb' => [['label' => 'CA Assistance Requests', 'url' => '']],
            'requests' => $requests,
            'pager' => $this->requests->pager,
            'filters' => ['status' => $status, 'service' => $serviceKey, 'q' => $query],
            'services' => CaAssistanceRequestModel::SERVICES,
            'statuses' => ['new', 'contacted', 'scheduled', 'closed'],
        ]);
    }

    public function update(int $id)
    {
        if ($redirect = $this->authorize('ca_assistance.manage')) {
            return $redirect;
        }

        $request = $this->requests->find($id);
        if (! is_array($request)) {
            return redirect()->to(site_url('admin/ca-assistance-requests'))->with('error', 'CA assistance request not found.');
        }

        $status = trim((string) $this->request->getPost('status'));
        $notes = trim((string) $this->request->getPost('admin_notes'));
        if (! in_array($status, ['new', 'contacted', 'scheduled', 'closed'], true) || mb_strlen($notes) > 2500) {
            return redirect()->to(site_url('admin/ca-assistance-requests'))->with('error', 'Invalid status or follow-up notes are too long.');
        }

        $this->requests->update($id, [
            'status' => $status,
            'admin_notes' => $notes !== '' ? $notes : null,
        ]);
        $this->activityLogger->log(
            'update',
            'ca_assistance',
            'Updated CA assistance request #' . $id . ' status to ' . $status,
            'ca_assistance_request',
            $id
        );

        return redirect()->to(site_url('admin/ca-assistance-requests'))->with('success', 'CA assistance request updated.');
    }
}