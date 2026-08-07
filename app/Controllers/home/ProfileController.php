<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        helper('auth');

        $userId    = current_user_id();
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        $data = [
            'title' => 'My Profile',
            'pageTitle'   => 'My Profile',
            'contentView' => 'home/profile',
            'breadcrumb'  => [['label' => 'Profile', 'url' => '']],
            'user'  => current_user(),
            'userRecord' => $user,
        ];

        return view('layout/panel', $data);
    }

    public function update()
    {
        helper('auth');

        $userId    = current_user_id();
        $userModel = new UserModel();

        $rules = [
            'name'  => 'required|min_length[2]|max_length[255]',
            'phone' => 'permit_empty|regex_match[/^[0-9]{10}$/]',
            'pan'   => 'permit_empty|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]',
        ];

        $messages = [
            'name'  => ['required' => 'Name is required.', 'min_length' => 'Name must be at least 2 characters.'],
            'phone' => ['regex_match' => 'Phone must be exactly 10 digits.'],
            'pan'   => ['regex_match' => 'PAN must be in format AAAAA0000A (5 letters, 4 digits, 1 letter).'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name'  => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone') ?: null,
            'pan'   => $this->request->getPost('pan') ? strtoupper($this->request->getPost('pan')) : null,
        ];

        $userModel->update($userId, $updateData);

        // Update session name if changed
        session()->set('name', $updateData['name']);

        return redirect()->to(site_url('profile'))
                         ->with('success', 'Profile updated successfully.');
    }
}
