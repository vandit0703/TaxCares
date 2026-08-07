<?php

namespace App\Filters;

use App\Models\AdminSessionModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
	public function before(RequestInterface $request, $arguments = null)
	{
		$session = session();

		if (! $session->get('admin_logged_in')) {
			session()->set('admin_redirect_url', current_url());

			return redirect()->to(site_url('admin/login'))
				->with('error', 'Please sign in to access the admin panel.');
		}

		if ($session->get('admin_status') !== 'active') {
			$session->remove([
				'admin_logged_in',
				'admin_user_id',
				'admin_email',
				'admin_name',
				'admin_roles',
				'admin_permissions',
				'admin_status',
				'admin_session_token',
			]);

			return redirect()->to(site_url('admin/login'))
				->with('error', 'Your admin account is not active.');
		}

		$token = (string) $session->get('admin_session_token');
		if ($token === '') {
			$session->destroy();

			return redirect()->to(site_url('admin/login'))
				->with('error', 'Your admin session has expired.');
		}

		$sessionModel = new AdminSessionModel();
		$dbSession = $sessionModel->findActiveByToken($token);

		if ($dbSession === null || (int) $dbSession['admin_user_id'] !== (int) $session->get('admin_user_id')) {
			$session->destroy();

			return redirect()->to(site_url('admin/login'))
				->with('error', 'Your admin session is no longer valid.');
		}

		$sessionModel->touchSession((int) $dbSession['id']);
	}

	public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
	{
	}
}
