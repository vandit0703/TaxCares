<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class IncomeSourceController extends BaseController
{
    /** Step 1: show the Income Source form */
    public function index()
    {
        // Ensure a draft filing exists for this user
        $filing = $this->ensureItrFiling();
$data['completedSteps'] = $this->getCompletedSteps();
        // Load saved income source data from DB for sticky values
        $data['saved'] = [];
        if ($filing) {
            $saved = $this->itrModel()->getStepData((int) $filing['id'], 'income_source');
            if ($saved) {
                $data['saved'] = $saved;
            }
        }

        $data['pageTitle']   = 'Income Source';
        $data['contentView'] = 'itr_forms/income_source';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Income Source', 'url' => '']];

        return view('layout/panel', $data);
    }

    /** Handle submit */
    public function submit()
    {
        $rules = [
            'q1' => 'required|in_list[yes,no]',
            'q2' => 'required|in_list[yes,no]',
            'q3' => 'required|in_list[yes,no]',
            'q4' => 'required|in_list[yes,no]',
            'q5' => 'required|in_list[yes,no]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $session = session();
        $payload = [
            'q1' => $this->request->getPost('q1') ?? 'no',
            'q2' => $this->request->getPost('q2') ?? 'no',
            'q3' => $this->request->getPost('q3') ?? 'no',
            'q4' => $this->request->getPost('q4') ?? 'no',
            'q5' => $this->request->getPost('q5') ?? 'no',
        ];

        // Keep in session for routing and stepper
        $session->set('itr_income_source', $payload);

        // Ensure filing exists (in case session was fresh and index wasn't visited)
        $this->ensureItrFiling();

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'income_source', $payload);
            $model->updateCurrentStep($filingId, 'income');

            // Re-set session in case ensureItrFiling() restored old values from DB
            $session->set('itr_income_source', $payload);
        }

        // return redirect()->to('itr-wizard/financial')->with('success', 'Income source saved.');
                return redirect()->to('itr-wizard/basic')->with('success', 'Income source saved.');
    }

    public function requestCallback()
    {
        $userId = current_user_id();
        if ($userId === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User not logged in.']);
        }

        // Get party details if available in session
        $partyId = session()->get('itr_party_id');
        $party = null;
        if ($partyId) {
            $party = $this->itrPartyModel()->find($partyId);
        }

        // If no active party, get current user details
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        $fullName = $party['party_name'] ?? $user['name'] ?? 'User';
        $email = $party['email'] ?? $user['email'] ?? '';
        $mobile = $party['phone'] ?? $user['phone'] ?? '';

        $inquiryModel = new \App\Models\WebsiteInquiryModel();
        $inquiryModel->createInquiry([
            'user_id'          => $userId,
            'full_name'        => $fullName,
            'email'            => $email,
            'mobile'           => $mobile,
            'service_interest' => 'ITR Assisted by CA Callback',
            'message'          => 'User requested CA callback assistance on the ITR Capital Gains wizard screen.',
            'source_page'      => 'ITR Wizard - Capital Gains',
            'source_form'      => 'itr-assist-ca-modal',
            'source_route'     => current_url(),
            'status'           => 'new',
            'ip_address'       => $this->request->getIPAddress(),
            'user_agent'       => substr((string) $this->request->getUserAgent(), 0, 255),
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Our TAX EXPERT will call you shortly on your registered number!']);
    }
}
