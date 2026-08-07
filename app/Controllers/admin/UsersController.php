<?php

namespace App\Controllers\admin;

use App\Models\RoleModel;
use App\Models\UserModel;
use App\Models\UserRoleModel;
use App\Models\UserDocumentModel;
use App\Services\AdminActivityLogger;

class UsersController extends AdminBaseController
{
    private UserModel $userModel;
    private RoleModel $roleModel;
    private UserRoleModel $userRoleModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->userRoleModel = new UserRoleModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $query = trim((string) $this->request->getGet('q'));
        $verified = trim((string) $this->request->getGet('verified'));
        $builder = $this->userModel
            ->select('users.*, (SELECT COUNT(*) FROM user_documents WHERE user_documents.user_id = users.id) AS doc_count, GROUP_CONCAT(DISTINCT roles.name ORDER BY roles.name SEPARATOR ", ") AS role_names')
            ->join('user_roles', 'user_roles.user_id = users.id', 'left')
            ->join('roles', 'roles.id = user_roles.role_id', 'left')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC');

        if ($query !== '') {
            $builder->groupStart()
                ->like('users.email', $query)
                ->orLike('users.name', $query)
                ->orLike('users.phone', $query)
                ->groupEnd();
        }
        if ($verified !== '') {
            $builder->where('users.is_verified', (int) $verified);
        }

        $users = $builder->paginate($this->perPage());
        if ($this->request->getGet('export') === 'csv') {
            return $this->csvResponse('customers.csv', array_map(static function (array $row): array {
                return [
                    'name' => $row['name'] ?? '',
                    'email' => $row['email'],
                    'phone' => $row['phone'] ?? '',
                    'pan' => $row['pan'] ?? '',
                    'verified' => (string) $row['is_verified'],
                    'roles' => $row['role_names'] ?? '',
                ];
            }, $builder->findAll()));
        }

        return $this->render('admin/users/index', [
            'pageTitle' => 'Customers',
            'breadcrumb' => [['label' => 'Customers', 'url' => '']],
            'users' => $users,
            'roles' => $this->roleModel->orderBy('name', 'ASC')->findAll(),
            'pager' => $this->userModel->pager,
            'filters' => ['q' => $query, 'verified' => $verified],
            'assignedRoles' => $this->mapUserRoles($users),
        ]);
    }

    public function updateRoles(int $id)
    {
        if ($redirect = $this->authorize('users.manage_roles')) {
            return $redirect;
        }

        $user = $this->userModel->find($id);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
        }

        $roleIds = array_map('intval', (array) $this->request->getPost('role_ids'));
        $this->userRoleModel->where('user_id', $id)->delete();
        foreach ($roleIds as $roleId) {
            $this->userRoleModel->insert(['user_id' => $id, 'role_id' => $roleId, 'assigned_by' => current_admin_id()]);
        }

        $this->activityLogger->log('update_roles', 'users', 'Updated customer roles for ' . $user['email'] . '.', 'user', $id, ['roles' => $roleIds]);

        return redirect()->to(site_url('admin/users'))->with('success', 'Customer roles updated.');
    }

    private function mapUserRoles(array $users): array
    {
        $map = [];
        $userIds = array_column($users, 'id');
        if ($userIds === []) {
            return $map;
        }

        foreach ($this->userRoleModel->whereIn('user_id', $userIds)->findAll() as $row) {
            $map[(int) $row['user_id']][] = (int) $row['role_id'];
        }

        return $map;
    }

    public function documents(int $userId)
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
        }

        $documentModel = new UserDocumentModel();
        $documents = $documentModel->select('user_documents.*, itr_parties.party_name, itr_parties.pan')
                                   ->join('itr_parties', 'itr_parties.id = user_documents.itr_party_id', 'left')
                                   ->where('user_documents.user_id', $userId)
                                   ->orderBy('user_documents.created_at', 'DESC')
                                   ->findAll();

        $db = \Config\Database::connect();
        $itrParties = $db->table('itr_parties')
                         ->where('user_id', $userId)
                         ->where('is_active', 1)
                         ->get()
                         ->getResultArray();

        return $this->render('admin/users/documents', [
            'pageTitle'  => 'Manage Documents - ' . ($user['name'] ?? $user['email']),
            'breadcrumb' => [
                ['label' => 'Customers', 'url' => 'admin/users'],
                ['label' => 'Documents', 'url' => ''],
            ],
            'user'       => $user,
            'documents'  => $documents,
            'itrParties' => $itrParties,
        ]);
    }

    public function uploadDocument(int $userId)
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
        }

        $validationRules = [
            'document' => [
                'rules' => 'uploaded[document]|max_size[document,10240]|ext_in[document,pdf,doc,docx,xls,xlsx,png,jpg,jpeg,zip]',
                'errors' => [
                    'uploaded' => 'Please select a file to upload.',
                    'max_size' => 'The file size cannot exceed 10MB.',
                    'ext_in'   => 'Only PDF, Word, Excel, PNG, JPEG, and ZIP files are allowed.',
                ]
            ]
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->to(site_url("admin/users/{$userId}/documents"))
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('document');
        if ($file->isValid() && !$file->hasMoved()) {
            $targetDir = WRITEPATH . 'uploads/documents';
            if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
                return redirect()->to(site_url("admin/users/{$userId}/documents"))
                                 ->with('error', 'Failed to prepare storage directory.');
            }

            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);

            $itrPartyId = $this->request->getPost('itr_party_id');
            $itrPartyIdVal = ($itrPartyId !== '' && $itrPartyId !== '0') ? (int) $itrPartyId : null;

            $documentModel = new UserDocumentModel();
            $documentModel->insert([
                'user_id'      => $userId,
                'itr_party_id' => $itrPartyIdVal,
                'file_name'    => $file->getClientName(),
                'file_path'    => 'uploads/documents/' . $newName,
                'file_size'    => $file->getSize(),
                'file_type'    => $file->getClientMimeType(),
            ]);

            // Log upload event
            $partyName = '';
            if ($itrPartyIdVal) {
                $db = \Config\Database::connect();
                $party = $db->table('itr_parties')->where('id', $itrPartyIdVal)->get()->getRowArray();
                if ($party) {
                    $partyName = ' for ' . $party['party_name'] . ' (PAN: ' . $party['pan'] . ')';
                }
            }

            $this->activityLogger->log(
                'upload_document',
                'users',
                'Uploaded document "' . $file->getClientName() . '"' . $partyName . ' for customer ' . $user['email'] . '.',
                'user',
                $userId,
                [
                    'file_name' => $file->getClientName(),
                    'user_id' => $userId,
                    'itr_party_id' => $itrPartyIdVal
                ]
            );

            return redirect()->to(site_url("admin/users/{$userId}/documents"))
                             ->with('success', 'Document uploaded successfully!');
        }

        return redirect()->to(site_url("admin/users/{$userId}/documents"))
                         ->with('error', 'Failed to upload document.');
    }

    public function updateLimit(int $userId)
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
        }

        $limit = (int) $this->request->getPost('document_limit');
        if ($limit < 0) {
            return redirect()->to(site_url('admin/users/' . $userId . '/documents'))
                             ->with('error', 'Document limit must be 0 or greater.');
        }

        $this->userModel->update($userId, ['document_limit' => $limit]);

        $this->activityLogger->log(
            'update_document_limit',
            'users',
            'Updated document upload limit for ' . $user['email'] . ' to ' . $limit . '.',
            'user',
            $userId,
            ['old_limit' => $user['document_limit'], 'new_limit' => $limit]
        );

        return redirect()->to(site_url('admin/users/' . $userId . '/documents'))
                         ->with('success', 'Document upload limit updated successfully.');
    }

    public function deleteDocument(int $userId, int $docId)
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
        }

        $documentModel = new UserDocumentModel();
        $doc = $documentModel->where('id', $docId)->where('user_id', $userId)->first();
        if ($doc === null) {
            return redirect()->to(site_url('admin/users/' . $userId . '/documents'))
                             ->with('error', 'Document not found.');
        }

        $fileName = $doc['file_name'];
        $success = $documentModel->deleteDocument($docId, $userId);

        if ($success) {
            $this->activityLogger->log(
                'delete_user_document',
                'users',
                'Deleted user document "' . $fileName . '" for customer ' . $user['email'] . '.',
                'user',
                $userId,
                ['document_id' => $docId, 'file_name' => $fileName]
            );

            return redirect()->to(site_url('admin/users/' . $userId . '/documents'))
                             ->with('success', 'Document deleted successfully.');
        }

        return redirect()->to(site_url('admin/users/' . $userId . '/documents'))
                         ->with('error', 'Failed to delete document.');
    }

    public function downloadDocument(int $userId, int $docId)
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
        }

        $documentModel = new UserDocumentModel();
        $doc = $documentModel->where('id', $docId)->where('user_id', $userId)->first();
        if ($doc === null) {
            return redirect()->to(site_url('admin/users/' . $userId . '/documents'))
                             ->with('error', 'Document not found.');
        }

        $filePath = WRITEPATH . $doc['file_path'];
        if (!file_exists($filePath)) {
            return redirect()->to(site_url('admin/users/' . $userId . '/documents'))
                             ->with('error', 'The file does not exist on the server.');
        }

        return $this->response->download($filePath, null)->setFileName($doc['file_name']);
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $user = $this->userModel->find($id);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
        }

        // We will execute the cascade deletion inside a database transaction
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Delete associated payment_logs and ITR payments
        $db->table('itr_payments')->where('user_id', $id)->delete();

        // 2. Delete itr_filing_data and ITR filings
        $db->table('itr_filings')->where('user_id', $id)->delete();

        // 3. Delete ITR parties
        $db->table('itr_parties')->where('user_id', $id)->delete();

        // 4. Delete GST filings (which cascades to gst_filing_tables)
        $db->table('gst_filings')->where('user_id', $id)->delete();

        // 5. Delete GST parties (which cascades to gst_party_auth)
        $db->table('gst_parties')->where('user_id', $id)->delete();

        // 6. Delete user_documents files from disk and then DB entries
        $documentModel = new UserDocumentModel();
        $docs = $documentModel->where('user_id', $id)->findAll();
        $deletedDocsCount = 0;
        foreach ($docs as $doc) {
            $filePath = WRITEPATH . $doc['file_path'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
            $deletedDocsCount++;
        }
        $db->table('user_documents')->where('user_id', $id)->delete();

        // 7. Delete user_roles
        $db->table('user_roles')->where('user_id', $id)->delete();

        // 8. Delete website_inquiries
        $db->table('website_inquiries')->where('user_id', $id)->delete();

        // 9. Delete notifications
        $db->table('notifications')->where('user_id', $id)->delete();

        // 10. Delete the user
        $db->table('users')->where('id', $id)->delete();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Failed to delete customer account due to a database error.');
        }

        // Log the action
        $this->activityLogger->log(
            'delete',
            'users',
            'Deleted customer account: ' . $user['email'] . ' (ID: ' . $id . ').',
            'user',
            $id,
            [
                'name' => $user['name'] ?? '',
                'email' => $user['email'],
                'phone' => $user['phone'] ?? '',
                'pan' => $user['pan'] ?? '',
                'deleted_documents_count' => $deletedDocsCount
            ]
        );

        return redirect()->to(site_url('admin/users'))->with('success', 'Customer account and all associated filings/documents deleted successfully.');
    }

    public function bulkDelete()
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $ids = (array) $this->request->getPost('ids');
        if ($ids === []) {
            return redirect()->to(site_url('admin/users'))->with('error', 'No customer records selected.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $deletedEmails = [];
        $totalDeletedDocs = 0;

        foreach ($ids as $id) {
            $id = (int) $id;
            $user = $this->userModel->find($id);
            if ($user === null) {
                continue;
            }

            // 1. Delete associated payment_logs and ITR payments
            $db->table('itr_payments')->where('user_id', $id)->delete();

            // 2. Delete ITR filings and data
            $db->table('itr_filings')->where('user_id', $id)->delete();

            // 3. Delete ITR parties
            $db->table('itr_parties')->where('user_id', $id)->delete();

            // 4. Delete GST filings
            $db->table('gst_filings')->where('user_id', $id)->delete();

            // 5. Delete GST parties
            $db->table('gst_parties')->where('user_id', $id)->delete();

            // 6. Delete user_documents files from disk and then DB entries
            $documentModel = new UserDocumentModel();
            $docs = $documentModel->where('user_id', $id)->findAll();
            foreach ($docs as $doc) {
                $filePath = WRITEPATH . $doc['file_path'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
                $totalDeletedDocs++;
            }
            $db->table('user_documents')->where('user_id', $id)->delete();

            // 7. Delete user_roles
            $db->table('user_roles')->where('user_id', $id)->delete();

            // 8. Delete website_inquiries
            $db->table('website_inquiries')->where('user_id', $id)->delete();

            // 9. Delete notifications
            $db->table('notifications')->where('user_id', $id)->delete();

            // 10. Delete the user
            $db->table('users')->where('id', $id)->delete();

            $deletedEmails[] = $user['email'] . ' (ID: ' . $id . ')';
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Failed to delete selected customer accounts due to a database error.');
        }

        if ($deletedEmails !== []) {
            // Log the bulk delete action
            $this->activityLogger->log(
                'bulk_delete',
                'users',
                'Bulk deleted ' . count($deletedEmails) . ' customer accounts.',
                'user',
                null,
                [
                    'deleted_accounts' => $deletedEmails,
                    'total_deleted_documents' => $totalDeletedDocs
                ]
            );
        }

        return redirect()->to(site_url('admin/users'))->with('success', 'Selected customer accounts and all associated data deleted successfully.');
    }

    public function sendEmail(int $userId)
    {
        if ($redirect = $this->authorize('users.view')) {
            return $redirect;
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Customer not found.');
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
            $emailService->setTo($user['email']);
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
                    'users',
                    'Sent email directly to customer ' . $user['email'] . ' with subject "' . $subject . '"' . ($hasAttachment ? ' and attachment "' . $attachmentName . '"' : '') . '.',
                    'user',
                    $userId,
                    [
                        'recipient' => $user['email'],
                        'subject' => $subject,
                        'has_attachment' => $hasAttachment,
                        'attachment_name' => $attachmentName
                    ]
                );

                return redirect()->back()
                                 ->with('success', 'Email sent successfully to ' . $user['email'] . '!');
            }

            // If send fails, get debugger info
            $debugger = $emailService->printDebugger(['headers', 'subject', 'body']);
            log_message('error', 'Direct Email Sending Failed for ' . $user['email'] . ': ' . $debugger);
            return redirect()->back()
                             ->with('error', 'Failed to send email. Please check server email configurations.');

        } catch (\Exception $e) {
            log_message('error', 'Direct Email Exception for ' . $user['email'] . ': ' . $e->getMessage());
            return redirect()->back()
                             ->with('error', 'An error occurred while sending email: ' . $e->getMessage());
        }
    }
}