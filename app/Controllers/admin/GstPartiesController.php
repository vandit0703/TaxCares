<?php

namespace App\Controllers\admin;

use App\Models\GstPartyModel;
use App\Services\AdminActivityLogger;

class GstPartiesController extends AdminBaseController
{
    private GstPartyModel $gstPartyModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->gstPartyModel = new GstPartyModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('gst.view')) {
            return $redirect;
        }

        $query = trim((string) $this->request->getGet('q'));
        $active = trim((string) $this->request->getGet('active'));
        $builder = $this->gstPartyModel
            ->select('gst_parties.*, users.email')
            ->join('users', 'users.id = gst_parties.user_id', 'left')
            ->orderBy('gst_parties.updated_at', 'DESC');

        if ($query !== '') {
            $builder->groupStart()
                ->like('gst_parties.party_name', $query)
                ->orLike('gst_parties.party_gstin', $query)
                ->orLike('users.email', $query)
                ->groupEnd();
        }
        if ($active !== '') {
            $builder->where('gst_parties.is_active', (int) $active);
        }

        $parties = $builder->paginate($this->perPage());
        if ($this->request->getGet('export') === 'csv') {
            return $this->csvResponse('gst-parties.csv', array_map(static function (array $row): array {
                return [
                    'party_name' => $row['party_name'],
                    'party_gstin' => $row['party_gstin'],
                    'email' => $row['email'] ?? '',
                    'state_code' => $row['state_code'],
                    'is_active' => (string) $row['is_active'],
                ];
            }, $builder->findAll()));
        }

        return $this->render('admin/gst_parties/index', [
            'pageTitle' => 'GST Parties',
            'breadcrumb' => [['label' => 'GST Parties', 'url' => '']],
            'parties' => $parties,
            'pager' => $this->gstPartyModel->pager,
            'filters' => ['q' => $query, 'active' => $active],
        ]);
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('gst.manage')) {
            return $redirect;
        }

        $status = (int) $this->request->getPost('is_active');
        $this->gstPartyModel->update($id, ['is_active' => $status ? 1 : 0]);
        $this->activityLogger->log('status_change', 'gst', 'Updated GST party #' . $id . ' active status.', 'gst_party', $id, ['is_active' => $status]);

        return redirect()->to(site_url('admin/gst-parties'))->with('success', 'GST party updated successfully.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('gst.manage')) {
            return $redirect;
        }

        $party = $this->gstPartyModel->find($id);
        if ($party === null) {
            return redirect()->to(site_url('admin/gst-parties'))->with('error', 'GST party not found.');
        }

        // Get user details for logging
        $db = \Config\Database::connect();
        $user = $db->table('users')->where('id', $party['user_id'])->get()->getRowArray();
        $userEmail = $user ? $user['email'] : 'Unknown User';

        // Delete the party. Note that foreign key cascades automatically delete associated gst_party_auth, gst_filings, and gst_filing_tables records.
        $this->gstPartyModel->delete($id);

        $this->activityLogger->log(
            'delete',
            'gst',
            'Deleted GST party: ' . $party['party_name'] . ' (GSTIN: ' . $party['party_gstin'] . ') for customer ' . $userEmail . '.',
            'gst_party',
            $id,
            [
                'party_id' => $id,
                'party_name' => $party['party_name'],
                'party_gstin' => $party['party_gstin'],
                'user_id' => $party['user_id'],
                'user_email' => $userEmail
            ]
        );

        return redirect()->to(site_url('admin/gst-parties'))->with('success', 'GST party and all associated filings deleted successfully.');
    }

    public function bulkDelete()
    {
        if ($redirect = $this->authorize('gst.manage')) {
            return $redirect;
        }

        $ids = (array) $this->request->getPost('ids');
        if ($ids === []) {
            return redirect()->to(site_url('admin/gst-parties'))->with('error', 'No GST parties selected.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $deletedParties = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            $party = $this->gstPartyModel->find($id);
            if ($party === null) {
                continue;
            }

            // Get user email
            $user = $db->table('users')->where('id', $party['user_id'])->get()->getRowArray();
            $userEmail = $user ? $user['email'] : 'Unknown User';

            // Delete the party. Foreign key cascades delete associated gst_party_auth, gst_filings, and gst_filing_tables records.
            $this->gstPartyModel->delete($id);

            $deletedParties[] = "{$party['party_name']} (GSTIN: {$party['party_gstin']}) for customer {$userEmail}";
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/gst-parties'))->with('error', 'Failed to delete selected GST parties due to a database error.');
        }

        if ($deletedParties !== []) {
            $this->activityLogger->log(
                'bulk_delete',
                'gst',
                'Bulk deleted ' . count($deletedParties) . ' GST parties.',
                'gst_party',
                null,
                ['deleted_parties' => $deletedParties]
            );
        }

        return redirect()->to(site_url('admin/gst-parties'))->with('success', 'Selected GST parties and associated returns deleted successfully.');
    }
}