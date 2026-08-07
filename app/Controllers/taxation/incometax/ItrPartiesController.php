<?php

namespace App\Controllers\taxation\incometax;

use App\Controllers\BaseController;
use App\Models\ItrFilingModel;
use App\Models\UserDocumentModel;
use App\Models\UserModel;

class ItrPartiesController extends BaseController
{
    public function index()
    {
        helper('auth');

        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $filingModel = new ItrFilingModel();
        $activePartyId = $this->getItrPartyId();
        $editPartyId = (int) ($this->request->getGet('edit') ?: 0);
        $editParty = $editPartyId > 0 ? $partyModel->getPartyForUser($editPartyId, $userId) : null;

        $parties = [];
        foreach ($partyModel->getPartiesForUser($userId) as $party) {
            $filings = $filingModel->getPartyFilings($userId, (int) $party['id']);
            $latestFiling = $filings[0] ?? null;
            $draftCount = count(array_filter($filings, static fn (array $filing): bool => ($filing['status'] ?? 'draft') === 'draft'));
            
            $submittedFilings = array_filter($filings, static fn (array $filing): bool => in_array(($filing['status'] ?? ''), ['submitted', 'completed'], true));
            $submittedCount = count($submittedFilings);
            $submittedFiling = reset($submittedFilings) ?: null;

            $party['draft_count'] = $draftCount;
            $party['submitted_count'] = $submittedCount;
            $party['latest_status'] = $latestFiling['status'] ?? 'ready';
            $party['submitted_filing_id'] = $submittedFiling['id'] ?? null;
            $party['latest_updated_at'] = $latestFiling['updated_at'] ?? $party['updated_at'] ?? $party['created_at'] ?? null;
            $parties[] = $party;
        }

        $data = [
            'pageTitle' => 'ITR Parties',
            'contentView' => 'taxation/incometax/itr_party_list',
            'breadcrumb' => [['label' => 'ITR Filing', 'url' => 'tax/itr-parties'], ['label' => 'Parties', 'url' => '']],
            'parties' => $parties,
            'activePartyId' => $activePartyId,
            'editParty' => $editParty,
        ];

        return view('layout/panel', $data);
    }

    public function save()
    {
        helper('auth');

        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $payload = $this->validatePartyForm();
        if ($payload === null) {
            return redirect()->to(site_url('tax/itr-parties'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $pan = $payload['pan'];

        if ($partyModel->findByPan($userId, $pan) !== null) {
            return redirect()->to(site_url('tax/itr-parties'))->withInput()->with('error', 'This PAN is already added as an ITR party.');
        }

        $partyModel->insert($payload + [
            'user_id' => $userId,
            'is_active' => 1,
        ]);

        return redirect()->to(site_url('tax/itr-parties'))->with('success', 'ITR party added successfully.');
    }

    public function update(int $partyId)
    {
        helper('auth');

        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'The selected ITR party was not found.');
        }

        $payload = $this->validatePartyForm();
        if ($payload === null) {
            return redirect()->to(site_url('tax/itr-parties?edit=' . $partyId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $duplicate = $partyModel->findByPan($userId, $payload['pan']);
        if ($duplicate !== null && (int) ($duplicate['id'] ?? 0) !== $partyId) {
            return redirect()->to(site_url('tax/itr-parties?edit=' . $partyId))->withInput()->with('error', 'This PAN is already added as an ITR party.');
        }

        $partyModel->update($partyId, $payload);

        return redirect()->to(site_url('tax/itr-parties'))->with('success', 'ITR party updated successfully.');
    }

    public function delete(int $partyId)
    {
        helper('auth');

        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'The selected ITR party was not found.');
        }

        $filingModel = new ItrFilingModel();
        $filings = $filingModel->getPartyFilings($userId, $partyId);
        if ($filings !== []) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'This party already has linked ITR filings, so it cannot be deleted.');
        }

        $partyModel->update($partyId, ['is_active' => 0]);

        if ($this->getItrPartyId() === $partyId) {
            $replacement = $partyModel->getPartiesForUser($userId)[0] ?? null;
            if ($replacement !== null) {
                session()->set('itr_party_id', (int) $replacement['id']);
            } else {
                session()->remove('itr_party_id');
            }
            $this->resetItrWizardContext();
        }

        return redirect()->to(site_url('tax/itr-parties'))->with('success', 'ITR party deleted successfully.');
    }

    public function select(int $partyId)
    {
        helper('auth');

        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $party = $this->itrPartyModel()->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'The selected ITR party was not found.');
        }

        session()->set('itr_party_id', (int) $party['id']);
        $this->resetItrWizardContext();
        $this->ensureItrFiling();

        return redirect()->to(site_url('itr-wizard'))->with('success', 'ITR party selected successfully.');
    }

    private function validatePartyForm(): ?array
    {
        $rules = [
            'party_name' => 'required|min_length[2]|max_length[255]',
            'pan' => 'required|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]',
            'dob' => 'permit_empty|regex_match[/^\d{2}\/\d{2}\/\d{4}$/]',
            'email' => 'permit_empty|valid_email|max_length[255]',
            'phone' => 'permit_empty|regex_match[/^[6-9][0-9]{9}$/]',
        ];
        $messages = [
            'pan' => ['regex_match' => 'PAN must be in format ABCDE1234F.'],
            'dob' => ['regex_match' => 'Date of birth must be in DD/MM/YYYY format.'],
            'phone' => ['regex_match' => 'Phone must be a valid 10-digit Indian mobile number.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return null;
        }

        $dob = trim((string) $this->request->getPost('dob'));
        $dobIso = null;
        if ($dob !== '') {
            [$day, $month, $year] = explode('/', $dob);
            if (! checkdate((int) $month, (int) $day, (int) $year)) {
                $this->validator->setError('dob', 'Please enter a valid date of birth.');
                return null;
            }
            $dobIso = sprintf('%04d-%02d-%02d', (int) $year, (int) $month, (int) $day);
        }

        return [
            'party_name' => trim((string) $this->request->getPost('party_name')),
            'pan' => strtoupper(trim((string) $this->request->getPost('pan'))),
            'dob' => $dobIso,
            'email' => trim((string) $this->request->getPost('email')) ?: null,
            'phone' => trim((string) $this->request->getPost('phone')) ?: null,
        ];
    }

    private function requireAuthenticatedUserId(): ?int
    {
        $userId = current_user_id();

        return $userId !== null ? (int) $userId : null;
    }

    public function documents(int $partyId)
    {
        helper('auth');
        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'The selected ITR party was not found.');
        }

        $documentModel = new UserDocumentModel();
        $documents = $documentModel->where('user_id', $userId)
                                   ->where('itr_party_id', $partyId)
                                   ->orderBy('created_at', 'DESC')
                                   ->findAll();

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        $limit = (int) ($user['document_limit'] ?? 2);
        $totalUserDocsCount = $documentModel->getUserDocumentsCount($userId);

        $data = [
            'pageTitle' => esc($party['party_name']) . ' - Documents',
            'contentView' => 'taxation/incometax/party_documents',
            'breadcrumb' => [
                ['label' => 'ITR Filing', 'url' => 'tax/itr-parties'],
                ['label' => 'Parties', 'url' => 'tax/itr-parties'],
                ['label' => esc($party['party_name']), 'url' => ''],
                ['label' => 'Documents', 'url' => '']
            ],
            'party' => $party,
            'documents' => $documents,
            'limit' => $limit,
            'totalUserDocsCount' => $totalUserDocsCount,
        ];

        return view('layout/panel', $data);
    }

    public function uploadDocument(int $partyId)
    {
        helper('auth');
        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'The selected ITR party was not found.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        $limit = (int) ($user['document_limit'] ?? 2);

        $documentModel = new UserDocumentModel();
        $totalUserDocsCount = $documentModel->getUserDocumentsCount($userId);

        if ($totalUserDocsCount >= $limit) {
            return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                             ->with('error', 'You have reached your total upload limit of ' . $limit . ' document(s). Please contact support/admin to increase your limit.');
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
            return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('document');
        if ($file->isValid() && !$file->hasMoved()) {
            $targetDir = WRITEPATH . 'uploads/documents';
            if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
                return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                                 ->with('error', 'Failed to prepare storage directory.');
            }

            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);

            $documentModel->insert([
                'user_id'      => $userId,
                'itr_party_id' => $partyId,
                'file_name'    => $file->getClientName(),
                'file_path'    => 'uploads/documents/' . $newName,
                'file_size'    => $file->getSize(),
                'file_type'    => $file->getClientMimeType(),
            ]);

            return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                             ->with('success', 'Document uploaded successfully for this party!');
        }

        return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                         ->with('error', 'Failed to upload document. Please try again.');
    }

    public function deleteDocument(int $partyId, int $docId)
    {
        helper('auth');
        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'The selected ITR party was not found.');
        }

        $documentModel = new UserDocumentModel();
        $success = $documentModel->deleteDocument($docId, $userId);

        if ($success) {
            return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                             ->with('success', 'Document deleted successfully.');
        }

        return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                         ->with('error', 'Failed to delete document or unauthorized.');
    }

    public function downloadDocument(int $partyId, int $docId)
    {
        helper('auth');
        $userId = $this->requireAuthenticatedUserId();
        if ($userId === null) {
            return require_login();
        }

        $partyModel = $this->itrPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return redirect()->to(site_url('tax/itr-parties'))->with('error', 'The selected ITR party was not found.');
        }

        $documentModel = new UserDocumentModel();
        $doc = $documentModel->where('id', $docId)
                             ->where('user_id', $userId)
                             ->where('itr_party_id', $partyId)
                             ->first();

        if (!$doc) {
            return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                             ->with('error', 'Document not found or unauthorized.');
        }

        $filePath = WRITEPATH . $doc['file_path'];
        if (!file_exists($filePath)) {
            return redirect()->to(site_url("tax/itr-parties/{$partyId}/documents"))
                             ->with('error', 'The file does not exist on the server.');
        }

        return $this->response->download($filePath, null)->setFileName($doc['file_name']);
    }
}
