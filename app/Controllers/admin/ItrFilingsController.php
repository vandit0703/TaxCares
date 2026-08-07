<?php

namespace App\Controllers\admin;

use App\Models\ItrFilingModel;
use App\Services\AdminActivityLogger;
use Config\Database;

class ItrFilingsController extends AdminBaseController
{
    private ItrFilingModel $itrFilingModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->itrFilingModel = new ItrFilingModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('itr.view')) {
            return $redirect;
        }

        $db = Database::connect();
        $query = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));

        $builder = $this->itrFilingModel
            ->select('itr_filings.*, users.email, users.name')
            ->join('users', 'users.id = itr_filings.user_id', 'left')
            ->orderBy('itr_filings.updated_at', 'DESC');
        if ($query !== '') {
            $builder->groupStart()
                ->like('users.email', $query)
                ->orLike('itr_filings.financial_year', $query)
                ->groupEnd();
        }
        if ($status !== '') {
            $builder->where('itr_filings.status', $status);
        }

        $filings = $builder->paginate($this->perPage());
        if ($this->request->getGet('export') === 'csv') {
            return $this->csvResponse('itr-filings.csv', array_map(static function (array $row): array {
                return [
                    'id' => $row['id'],
                    'email' => $row['email'] ?? '',
                    'financial_year' => $row['financial_year'] ?? '',
                    'assessment_year' => $row['assessment_year'] ?? '',
                    'status' => $row['status'],
                    'updated_at' => $row['updated_at'] ?? '',
                ];
            }, $builder->findAll()));
        }

        return $this->render('admin/itr_filings/index', [
            'pageTitle' => 'ITR Filings',
            'breadcrumb' => [['label' => 'ITR Filings', 'url' => '']],
            'filings' => $filings,
            'pager' => $this->itrFilingModel->pager,
            'filters' => ['q' => $query, 'status' => $status],
        ]);
    }

    public function show(int $id)
    {
        if ($redirect = $this->authorize('itr.view')) {
            return $redirect;
        }

        $db = Database::connect();
        $filing = $db->table('itr_filings')
            ->select('itr_filings.*, users.email, users.name')
            ->join('users', 'users.id = itr_filings.user_id', 'left')
            ->where('itr_filings.id', $id)
            ->get()
            ->getRowArray();

        if ($filing === null) {
            return redirect()->to(site_url('admin/itr-filings'))->with('error', 'ITR filing not found.');
        }

        return $this->render('admin/itr_filings/show', [
            'pageTitle' => 'ITR Filing #' . $id,
            'breadcrumb' => [['label' => 'ITR Filings', 'url' => 'admin/itr-filings'], ['label' => '#' . $id, 'url' => '']],
            'filing' => $filing,
            'stepData' => $this->itrFilingModel->getAllStepData($id),
        ]);
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('itr.manage')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getPost('status'));
        if (! in_array($status, ['draft', 'submitted', 'completed'], true)) {
            return redirect()->back()->with('error', 'Invalid filing status.');
        }

        $this->itrFilingModel->update($id, ['status' => $status]);
        $this->activityLogger->log('status_change', 'itr', 'Updated ITR filing #' . $id . ' to ' . $status . '.', 'itr_filing', $id);

        return redirect()->to(site_url('admin/itr-filings/' . $id))->with('success', 'ITR filing status updated.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('itr.manage')) {
            return $redirect;
        }

        $filing = $this->itrFilingModel->find($id);
        if ($filing === null) {
            return redirect()->to(site_url('admin/itr-filings'))->with('error', 'ITR filing not found.');
        }

        // Get user details for logging
        $db = \Config\Database::connect();
        $user = $db->table('users')->where('id', $filing['user_id'])->get()->getRowArray();
        $userEmail = $user ? $user['email'] : 'Unknown User';

        $db->transStart();
        // Delete payment records referencing this filing
        $db->table('itr_payments')->where('filing_id', $id)->delete();
        // Delete filing data rows
        $db->table('itr_filing_data')->where('filing_id', $id)->delete();
        // Delete the filing itself
        $this->itrFilingModel->delete($id);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/itr-filings'))->with('error', 'Failed to delete ITR filing due to a database error.');
        }

        $this->activityLogger->log(
            'delete',
            'itr',
            'Deleted ITR filing #' . $id . ' (FY: ' . ($filing['financial_year'] ?? '-') . ') for customer ' . $userEmail . '.',
            'itr_filing',
            $id,
            [
                'filing_id' => $id,
                'user_id' => $filing['user_id'],
                'user_email' => $userEmail,
                'financial_year' => $filing['financial_year'] ?? '',
                'assessment_year' => $filing['assessment_year'] ?? '',
                'status' => $filing['status']
            ]
        );

        return redirect()->to(site_url('admin/itr-filings'))->with('success', 'ITR filing and associated payments deleted successfully.');
    }

    public function bulkDelete()
    {
        if ($redirect = $this->authorize('itr.manage')) {
            return $redirect;
        }

        $ids = (array) $this->request->getPost('ids');
        if ($ids === []) {
            return redirect()->to(site_url('admin/itr-filings'))->with('error', 'No ITR filings selected.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $deletedLogs = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            $filing = $this->itrFilingModel->find($id);
            if ($filing === null) {
                continue;
            }

            // Get user email
            $user = $db->table('users')->where('id', $filing['user_id'])->get()->getRowArray();
            $userEmail = $user ? $user['email'] : 'Unknown User';

            // Delete payments
            $db->table('itr_payments')->where('filing_id', $id)->delete();
            // Delete filing data rows
            $db->table('itr_filing_data')->where('filing_id', $id)->delete();
            // Delete the filing itself
            $this->itrFilingModel->delete($id);

            $deletedLogs[] = "ITR filing #{$id} (FY: " . ($filing['financial_year'] ?? '-') . ") for customer " . $userEmail;
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/itr-filings'))->with('error', 'Failed to delete selected ITR filings due to a database error.');
        }

        if ($deletedLogs !== []) {
            $this->activityLogger->log(
                'bulk_delete',
                'itr',
                'Bulk deleted ' . count($deletedLogs) . ' ITR filings.',
                'itr_filing',
                null,
                ['deleted_filings' => $deletedLogs]
            );
        }

        return redirect()->to(site_url('admin/itr-filings'))->with('success', 'Selected ITR filings and associated payments deleted successfully.');
    }

    public function invoice(int $filingId)
    {
        if ($redirect = $this->authorize('itr.view')) {
            return $redirect;
        }

        $db = Database::connect();
        $filing = $db->table('itr_filings')
            ->select('itr_filings.*, users.email, users.name, users.phone, users.pan')
            ->join('users', 'users.id = itr_filings.user_id', 'left')
            ->where('itr_filings.id', $filingId)
            ->get()
            ->getRowArray();

        if ($filing === null) {
            return redirect()->to(site_url('admin/itr-filings'))->with('error', 'ITR filing not found.');
        }

        // Get successful payment
        $payment = $db->table('itr_payments')
            ->where('filing_id', $filingId)
            ->where('payment_status', 'captured')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getRowArray();

        if ($payment === null) {
            return redirect()->to(site_url('admin/itr-filings'))->with('error', 'No successful payment record found for this filing.');
        }

        // We can pass user info using the user table columns fetched inside the filing query
        $user = [
            'id' => $filing['user_id'],
            'name' => $filing['name'],
            'email' => $filing['email'],
            'phone' => $filing['phone'],
            'pan' => $filing['pan'],
        ];

        return view('itr_forms/invoice', [
            'pageTitle' => 'Invoice #' . ($payment['receipt_id'] ?? $payment['id']),
            'filing' => $filing,
            'payment' => $payment,
            'user' => $user,
            'backUrl' => site_url('admin/itr-filings/' . $filingId)
        ]);
    }
}