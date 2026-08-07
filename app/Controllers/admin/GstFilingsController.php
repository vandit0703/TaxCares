<?php

namespace App\Controllers\admin;

use App\Models\GstFilingModel;
use App\Services\AdminActivityLogger;

class GstFilingsController extends AdminBaseController
{
    private GstFilingModel $gstFilingModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->gstFilingModel = new GstFilingModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('gst.view')) {
            return $redirect;
        }

        $query = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $builder = $this->gstFilingModel
            ->select('gst_filings.*, users.email, gst_parties.party_name')
            ->join('users', 'users.id = gst_filings.user_id', 'left')
            ->join('gst_parties', 'gst_parties.id = gst_filings.party_id', 'left')
            ->orderBy('gst_filings.updated_at', 'DESC');

        if ($query !== '') {
            $builder->groupStart()
                ->like('gst_filings.gstin', $query)
                ->orLike('gst_filings.filing_period', $query)
                ->orLike('users.email', $query)
                ->orLike('gst_parties.party_name', $query)
                ->groupEnd();
        }
        if ($status !== '') {
            $builder->where('gst_filings.status', $status);
        }

        $filings = $builder->paginate($this->perPage());
        if ($this->request->getGet('export') === 'csv') {
            return $this->csvResponse('gst-filings.csv', array_map(static function (array $row): array {
                return [
                    'party_name' => $row['party_name'] ?? '',
                    'email' => $row['email'] ?? '',
                    'return_type' => $row['return_type'],
                    'gstin' => $row['gstin'],
                    'filing_period' => $row['filing_period'],
                    'status' => $row['status'],
                ];
            }, $builder->findAll()));
        }

        return $this->render('admin/gst_filings/index', [
            'pageTitle' => 'GST Filings',
            'breadcrumb' => [['label' => 'GST Filings', 'url' => '']],
            'filings' => $filings,
            'pager' => $this->gstFilingModel->pager,
            'filters' => ['q' => $query, 'status' => $status],
        ]);
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('gst.manage')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getPost('status'));
        if (! in_array($status, ['draft', 'submitted', 'filed'], true)) {
            return redirect()->back()->with('error', 'Invalid GST filing status.');
        }

        $this->gstFilingModel->update($id, ['status' => $status]);
        $this->activityLogger->log('status_change', 'gst', 'Updated GST filing #' . $id . ' to ' . $status . '.', 'gst_filing', $id);

        return redirect()->to(site_url('admin/gst-filings'))->with('success', 'GST filing status updated.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('gst.manage')) {
            return $redirect;
        }

        $filing = $this->gstFilingModel->find($id);
        if ($filing === null) {
            return redirect()->to(site_url('admin/gst-filings'))->with('error', 'GST filing not found.');
        }

        // Get user details for logging
        $db = \Config\Database::connect();
        $user = $db->table('users')->where('id', $filing['user_id'])->get()->getRowArray();
        $userEmail = $user ? $user['email'] : 'Unknown User';

        // Delete the filing. Note that foreign key cascades automatically delete associated gst_filing_tables records.
        $this->gstFilingModel->delete($id);

        $this->activityLogger->log(
            'delete',
            'gst',
            'Deleted GST filing #' . $id . ' (' . $filing['return_type'] . ', Period: ' . $filing['filing_period'] . ') for customer ' . $userEmail . '.',
            'gst_filing',
            $id,
            [
                'filing_id' => $id,
                'user_id' => $filing['user_id'],
                'user_email' => $userEmail,
                'return_type' => $filing['return_type'],
                'gstin' => $filing['gstin'],
                'filing_period' => $filing['filing_period'],
                'status' => $filing['status']
            ]
        );

        return redirect()->to(site_url('admin/gst-filings'))->with('success', 'GST filing and associated table data deleted successfully.');
    }

    public function bulkDelete()
    {
        if ($redirect = $this->authorize('gst.manage')) {
            return $redirect;
        }

        $ids = (array) $this->request->getPost('ids');
        if ($ids === []) {
            return redirect()->to(site_url('admin/gst-filings'))->with('error', 'No GST filings selected.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $deletedFilings = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            $filing = $this->gstFilingModel->find($id);
            if ($filing === null) {
                continue;
            }

            // Get user email
            $user = $db->table('users')->where('id', $filing['user_id'])->get()->getRowArray();
            $userEmail = $user ? $user['email'] : 'Unknown User';

            // Delete the filing. Foreign key cascades delete associated gst_filing_tables records.
            $this->gstFilingModel->delete($id);

            $deletedFilings[] = "GST filing #{$id} ({$filing['return_type']}, Period: {$filing['filing_period']}) for customer {$userEmail}";
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/gst-filings'))->with('error', 'Failed to delete selected GST filings due to a database error.');
        }

        if ($deletedFilings !== []) {
            $this->activityLogger->log(
                'bulk_delete',
                'gst',
                'Bulk deleted ' . count($deletedFilings) . ' GST filings.',
                'gst_filing',
                null,
                ['deleted_filings' => $deletedFilings]
            );
        }

        return redirect()->to(site_url('admin/gst-filings'))->with('success', 'Selected GST filings and associated table records deleted successfully.');
    }
}