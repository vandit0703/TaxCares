<?php

namespace App\Controllers\admin;

use App\Models\AdminUserModel;
use App\Models\GstFilingModel;
use App\Models\GstPartyModel;
use App\Models\ItrFilingModel;
use App\Models\NewsletterSubscriberModel;
use App\Models\NotificationModel;
use App\Models\UserModel;
use App\Models\WebsiteInquiryModel;
use Config\Database;

class DashboardController extends AdminBaseController
{
	public function index()
	{
		if ($redirect = $this->authorize('dashboard.view')) {
			return $redirect;
		}

		$db = Database::connect();
		$userModel = new UserModel();
		$adminUserModel = new AdminUserModel();
		$itrModel = new ItrFilingModel();
		$gstPartyModel = new GstPartyModel();
		$gstFilingModel = new GstFilingModel();
		$inquiryModel = new WebsiteInquiryModel();
		$subscriberModel = new NewsletterSubscriberModel();
		$notificationModel = new NotificationModel();

		$stats = [
			'admins' => $adminUserModel->countAllResults(),
			'customers' => $userModel->countAllResults(),
			'itr_filings' => $itrModel->countAllResults(),
			'gst_parties' => $gstPartyModel->countAllResults(),
			'gst_filings' => $gstFilingModel->countAllResults(),
			'inquiries' => $inquiryModel->countAllResults(),
			'subscribers' => $subscriberModel->countAllResults(),
			'notifications' => $notificationModel->countAllResults(),
		];

		$recentItr = $db->table('itr_filings')
			->select('itr_filings.*, users.email, users.name')
			->join('users', 'users.id = itr_filings.user_id', 'left')
			->orderBy('itr_filings.updated_at', 'DESC')
			->limit(5)
			->get()
			->getResultArray();

		$recentGst = $db->table('gst_filings')
			->select('gst_filings.*, users.email, gst_parties.party_name')
			->join('users', 'users.id = gst_filings.user_id', 'left')
			->join('gst_parties', 'gst_parties.id = gst_filings.party_id', 'left')
			->orderBy('gst_filings.updated_at', 'DESC')
			->limit(5)
			->get()
			->getResultArray();

		$recentInquiries = $inquiryModel->orderBy('created_at', 'DESC')->findAll(5);
		$chart = [
			'labels' => [],
			'users' => [],
			'itr' => [],
			'inquiries' => [],
		];

		for ($offset = 5; $offset >= 0; $offset--) {
			$month = date('Y-m', strtotime('-' . $offset . ' months'));
			$chart['labels'][] = date('M Y', strtotime($month . '-01'));
			$chart['users'][] = (int) $db->table('users')->where('DATE_FORMAT(created_at, "%Y-%m") =', $month, false)->countAllResults();
			$chart['itr'][] = (int) $db->table('itr_filings')->where('DATE_FORMAT(created_at, "%Y-%m") =', $month, false)->countAllResults();
			$chart['inquiries'][] = (int) $db->table('website_inquiries')->where('DATE_FORMAT(created_at, "%Y-%m") =', $month, false)->countAllResults();
		}

		return $this->render('admin/dashboard/index', [
			'pageTitle' => 'Dashboard',
			'stats' => $stats,
			'chart' => $chart,
			'recentItr' => $recentItr,
			'recentGst' => $recentGst,
			'recentInquiries' => $recentInquiries,
			'systemHealth' => [
				'database' => 'Connected',
				'pending_inquiries' => $inquiryModel->where('status', 'new')->countAllResults(),
				'draft_itr' => $itrModel->where('status', 'draft')->countAllResults(),
				'draft_gst' => $gstFilingModel->where('status', 'draft')->countAllResults(),
			],
		]);
	}
}
