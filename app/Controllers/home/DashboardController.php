<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;
use App\Models\GstFilingModel;
use App\Models\GstPartyModel;
use App\Models\ItrFilingModel;
use App\Models\NotificationModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        helper('auth');

        $userId = current_user_id();
        $userModel = new UserModel();
        $itrFilingModel = new ItrFilingModel();
        $gstPartyModel = new GstPartyModel();
        $gstFilingModel = new GstFilingModel();
        $notificationModel = new NotificationModel();

        // Full user record from DB (includes phone, pan)
        $userRecord = $userModel->find($userId);
        $profileSummary = $this->buildProfileSummary($userRecord);
        $itrStats = $itrFilingModel->getFilingStats($userId);
        $gstPartyCount = $gstPartyModel->where('user_id', $userId)->where('is_active', 1)->countAllResults();
        $gstDraftCount = $gstFilingModel->where('user_id', $userId)->where('status', 'draft')->countAllResults();
        $unreadCount = $notificationModel->countUnread($userId);
        $latestItrFiling = $itrFilingModel->where('user_id', $userId)->orderBy('updated_at', 'DESC')->first();

        $dashboardStats = [
            [
                'label' => 'ITR Filings',
                'value' => $itrStats['total'] ?? 0,
                'meta' => ($itrStats['submitted'] ?? 0) . ' submitted',
                'icon' => 'bi-file-earmark-text',
                'tone' => 'primary',
            ],
            [
                'label' => 'Draft Work',
                'value' => ($itrStats['draft'] ?? 0) + $gstDraftCount,
                'meta' => ($itrStats['draft'] ?? 0) . ' ITR, ' . $gstDraftCount . ' GST',
                'icon' => 'bi-hourglass-split',
                'tone' => 'warning',
            ],
            [
                'label' => 'GST Accounts',
                'value' => $gstPartyCount,
                'meta' => $gstPartyCount > 0 ? 'Ready for filing' : 'Add a GST party',
                'icon' => 'bi-receipt-cutoff',
                'tone' => 'success',
            ],
            [
                'label' => 'Unread Alerts',
                'value' => $unreadCount,
                'meta' => $unreadCount > 0 ? 'Needs attention' : 'Inbox is clear',
                'icon' => 'bi-bell',
                'tone' => 'info',
            ],
        ];

        $dashboardModules = [
            [
                'title' => 'GST Compliance',
                'description' => 'Manage GST parties, authenticate GSTIN access, and prepare return tables with existing filing flows.',
                'url' => site_url('tax/gst-parties'),
                'icon' => 'bi-building-check',
                'gradient' => 'teal',
                'primaryCta' => $gstPartyCount > 0 ? 'Open GST Workspace' : 'Add GST Party',
                'secondary' => $gstPartyCount > 0 ? $gstPartyCount . ' active GST account(s)' : 'No GST accounts configured',
            ],
            [
                'title' => 'Income Tax Return',
                'description' => 'Manage taxpayer parties, resume the right draft, and continue submission from the guided wizard.',
                'url' => site_url('tax/itr-parties'),
                'icon' => 'bi-file-earmark-bar-graph',
                'gradient' => 'purple',
                'primaryCta' => ($itrStats['draft'] ?? 0) > 0 ? 'Open ITR Parties' : 'Add ITR Party',
                'secondary' => $latestItrFiling !== null ? ucfirst((string) ($latestItrFiling['status'] ?? 'draft')) . ' status' : 'No filings started',
            ],
            [
                'title' => 'Profile & KYC',
                'description' => 'Keep PAN, phone, and personal details complete so submissions and support handoffs move without delay.',
                'url' => site_url('profile'),
                'icon' => 'bi-person-badge',
                'gradient' => 'blue',
                'primaryCta' => $profileSummary['percentage'] < 100 ? 'Complete Profile' : 'Review Profile',
                'secondary' => $profileSummary['percentage'] . '% complete',
            ],
        ];

        $dashboardActions = $this->buildQuickActions($profileSummary, $itrStats, $gstPartyCount, $unreadCount);
        $dashboardActivity = $this->buildActivityFeed($userId, $itrFilingModel, $notificationModel, $gstPartyModel);
        $dashboardAlerts = $this->buildAlerts($profileSummary, $itrStats, $gstPartyCount, $unreadCount);

        $data = [
            'title'         => 'Dashboard',
            'pageTitle'     => 'Dashboard',
            'contentView'   => 'home/dashboard',
            'breadcrumb'    => [],
            'user'          => current_user(),
            'userRecord'    => $userRecord,
            'itrStats' => $itrStats,
            'gstPartyCount' => $gstPartyCount,
            'gstDraftCount' => $gstDraftCount,
            'unreadCount' => $unreadCount,
            'dashboardStats' => $dashboardStats,
            'dashboardModules' => $dashboardModules,
            'dashboardActions' => $dashboardActions,
            'dashboardActivity' => $dashboardActivity,
            'dashboardAlerts' => $dashboardAlerts,
            'dashboardNotifications' => $notificationModel->getUnreadForUser($userId, 5),
            'profileSummary' => $profileSummary,
            'latestItrFiling' => $latestItrFiling,
        ];

        return view('layout/panel', $data);
    }

    private function buildProfileSummary(?array $userRecord): array
    {
        $checks = [
            'Full name' => ! empty($userRecord['name']),
            'Email address' => ! empty($userRecord['email']),
            'Phone number' => ! empty($userRecord['phone']),
            'PAN number' => ! empty($userRecord['pan']),
        ];

        $completed = count(array_filter($checks));
        $total = count($checks);
        $percentage = (int) floor(($completed / max($total, 1)) * 100);

        return [
            'completed' => $completed,
            'total' => $total,
            'percentage' => $percentage,
            'missing' => array_keys(array_filter($checks, static fn ($isComplete) => ! $isComplete)),
        ];
    }

    private function buildQuickActions(array $profileSummary, array $itrStats, int $gstPartyCount, int $unreadCount): array
    {
        return [
            [
                'label' => $gstPartyCount > 0 ? 'Manage GST parties' : 'Add GST workspace',
                'description' => 'Review connected GSTINs and prepare a return from the tax panel.',
                'url' => site_url('tax/gst-parties'),
                'icon' => 'bi-diagram-3',
                'tone' => 'success',
            ],
            [
                'label' => ($itrStats['draft'] ?? 0) > 0 ? 'Open ITR parties' : 'Add ITR party',
                'description' => 'Select the taxpayer profile, then continue the guided filing wizard from the correct draft.',
                'url' => site_url('tax/itr-parties'),
                'icon' => 'bi-arrow-up-right-circle',
                'tone' => 'primary',
            ],
            [
                'label' => $profileSummary['percentage'] < 100 ? 'Complete profile' : 'Review account details',
                'description' => 'Keep your profile ready for filings, verification, and support.',
                'url' => site_url('profile'),
                'icon' => 'bi-person-lines-fill',
                'tone' => 'secondary',
            ],
            [
                'label' => $unreadCount > 0 ? 'Review notifications' : 'Open support centre',
                'description' => $unreadCount > 0 ? 'Clear unread updates and filing reminders.' : 'Need help? Contact support or review FAQs.',
                'url' => site_url($unreadCount > 0 ? 'notifications' : 'support'),
                'icon' => $unreadCount > 0 ? 'bi-bell-fill' : 'bi-life-preserver',
                'tone' => 'warning',
            ],
        ];
    }

    private function buildAlerts(array $profileSummary, array $itrStats, int $gstPartyCount, int $unreadCount): array
    {
        $alerts = [];

        if ($profileSummary['percentage'] < 100) {
            $alerts[] = [
                'tone' => 'warning',
                'title' => 'Complete your profile',
                'message' => 'Missing: ' . implode(', ', $profileSummary['missing']) . '.',
                'url' => site_url('profile'),
                'cta' => 'Update now',
            ];
        }

        if (($itrStats['draft'] ?? 0) > 0) {
            $alerts[] = [
                'tone' => 'primary',
                'title' => 'Draft filing in progress',
                'message' => 'You have ' . $itrStats['draft'] . ' ITR draft(s) ready to continue.',
                'url' => site_url('tax/itr-parties'),
                'cta' => 'Open parties',
            ];
        }

        if ($gstPartyCount === 0) {
            $alerts[] = [
                'tone' => 'success',
                'title' => 'Set up GST access',
                'message' => 'Add your first GST party to unlock return preparation and summaries.',
                'url' => site_url('tax/gst-parties'),
                'cta' => 'Add GST party',
            ];
        }

        if ($unreadCount > 0) {
            $alerts[] = [
                'tone' => 'info',
                'title' => 'Unread notifications',
                'message' => 'You have ' . $unreadCount . ' unread update(s) waiting in your inbox.',
                'url' => site_url('notifications'),
                'cta' => 'Open inbox',
            ];
        }

        return $alerts;
    }

    private function buildActivityFeed(
        int $userId,
        ItrFilingModel $itrFilingModel,
        NotificationModel $notificationModel,
        GstPartyModel $gstPartyModel
    ): array {
        $activity = $itrFilingModel->getRecentActivity($userId, 5);

        foreach ($notificationModel->getAllForUser($userId, 4) as $notification) {
            $activity[] = [
                'icon' => 'bi-bell',
                'color' => '#5b7cfa',
                'text' => $notification['title'] ?: 'Notification received',
                'subtext' => $notification['message'] ?? '',
                'time' => $notification['created_at'] ?? null,
                'url' => ! empty($notification['link']) ? $notification['link'] : site_url('notifications'),
            ];
        }

        $recentParties = $gstPartyModel
            ->where('user_id', $userId)
            ->where('is_active', 1)
            ->orderBy('updated_at', 'DESC')
            ->findAll(3);

        foreach ($recentParties as $party) {
            $activity[] = [
                'icon' => 'bi-building-check',
                'color' => '#11998e',
                'text' => 'Updated GST party ' . ($party['party_name'] ?? $party['party_gstin'] ?? 'account'),
                'subtext' => ! empty($party['party_gstin']) ? 'GSTIN ' . $party['party_gstin'] : '',
                'time' => $party['updated_at'] ?? $party['created_at'] ?? null,
                'url' => site_url('tax/gst-parties'),
            ];
        }

        usort($activity, static function (array $left, array $right): int {
            return strtotime((string) ($right['time'] ?? '')) <=> strtotime((string) ($left['time'] ?? ''));
        });

        return array_slice($activity, 0, 8);
    }

    /**
     * AJAX: Mark a single notification as read.
     */
    public function markNotificationRead()
    {
        helper('auth');

        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Bad request']);
        }

        $id     = (int) $this->request->getPost('id');
        $userId = current_user_id();

        if (! $id || ! $userId) {
            return $this->response->setJSON(['success' => false]);
        }

        $model   = new NotificationModel();
        $result  = $model->markAsRead($id, $userId);
        $unread  = $model->countUnread($userId);

        return $this->response->setJSON([
            'success'     => $result,
            'unreadCount' => $unread,
        ]);
    }

    /**
     * AJAX: Mark all notifications as read.
     */
    public function markAllNotificationsRead()
    {
        helper('auth');

        $userId = current_user_id();
        if (! $userId) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false]);
            }

            return redirect()->back()->with('error', 'Please sign in again to continue.');
        }

        $model  = new NotificationModel();
        $result = $model->markAllRead($userId);

        if (! $this->request->isAJAX()) {
            return redirect()->back()->with($result ? 'success' : 'error', $result ? 'All notifications marked as read.' : 'Unable to update notifications.');
        }

        return $this->response->setJSON([
            'success'     => $result,
            'unreadCount' => 0,
        ]);
    }
}
