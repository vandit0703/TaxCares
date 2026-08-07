<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\UserDocumentModel;

class DocumentsController extends BaseController
{
    private UserModel $userModel;
    private UserDocumentModel $documentModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->documentModel = new UserDocumentModel();
        helper(['auth', 'form']);
    }

    public function index()
    {
        $userId = current_user_id();
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to(site_url('logout'));
        }

        $documents = $this->documentModel->getDocumentsForUser($userId);
        $currentCount = count($documents);
        $limit = (int) ($user['document_limit'] ?? 2);

        $data = [
            'title'        => 'Document Management',
            'pageTitle'    => 'Document Management',
            'contentView'  => 'home/documents',
            'breadcrumb'   => [['label' => 'Documents', 'url' => '']],
            'documents'    => $documents,
            'currentCount' => $currentCount,
            'limit'        => $limit,
            'user'         => current_user(),
            'userRecord'   => $user,
        ];

        return view('layout/panel', $data);
    }

    public function upload()
    {
        $userId = current_user_id();
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to(site_url('logout'));
        }

        $limit = (int) ($user['document_limit'] ?? 2);
        $currentCount = $this->documentModel->getUserDocumentsCount($userId);

        if ($currentCount >= $limit) {
            return redirect()->to(site_url('documents'))
                             ->with('error', 'You have reached your upload limit of ' . $limit . ' document(s). Please contact support/admin to increase your limit.');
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
            return redirect()->to(site_url('documents'))
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('document');
        if ($file->isValid() && !$file->hasMoved()) {
            $targetDir = WRITEPATH . 'uploads/documents';
            if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
                return redirect()->to(site_url('documents'))
                                 ->with('error', 'Failed to prepare storage directory.');
            }

            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);

            $this->documentModel->insert([
                'user_id'   => $userId,
                'file_name' => $file->getClientName(),
                'file_path' => 'uploads/documents/' . $newName,
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientMimeType(),
            ]);

            return redirect()->to(site_url('documents'))
                             ->with('success', 'Document uploaded successfully!');
        }

        return redirect()->to(site_url('documents'))
                         ->with('error', 'Failed to upload document. Please try again.');
    }

    public function download(int $id)
    {
        $userId = current_user_id();
        $doc = $this->documentModel->where('id', $id)
                                  ->where('user_id', $userId)
                                  ->first();

        if (!$doc) {
            return redirect()->to(site_url('documents'))
                             ->with('error', 'Document not found or unauthorized.');
        }

        $filePath = WRITEPATH . $doc['file_path'];
        if (!file_exists($filePath)) {
            return redirect()->to(site_url('documents'))
                             ->with('error', 'The file does not exist on the server.');
        }

        return $this->response->download($filePath, null)->setFileName($doc['file_name']);
    }

    public function delete(int $id)
    {
        $userId = current_user_id();
        $success = $this->documentModel->deleteDocument($id, $userId);

        if ($success) {
            return redirect()->to(site_url('documents'))
                             ->with('success', 'Document deleted successfully.');
        }

        return redirect()->to(site_url('documents'))
                         ->with('error', 'Failed to delete document or unauthorized.');
    }
}
