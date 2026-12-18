<?php
$__route = trim(service('uri')->getPath(), '/');
$__basePrefix = trim(parse_url(base_url(), PHP_URL_PATH) ?? '', '/');
if ($__basePrefix !== '' && str_starts_with($__route, $__basePrefix)) {
  $__route = trim(substr($__route, strlen($__basePrefix)), '/');
}

$__isItrWizardRoute = str_starts_with($__route, 'itr-wizard');
$__isGstRoute = str_starts_with($__route, 'gst/') || str_starts_with($__route, 'tax/gst-') || $__route === 'tax/gstr-9' || $__route === 'tax/gstr-9c-audit';
$__isGstr1ModuleRoute = preg_match('#^tax/gst-return/[^/]+/gstr1(?:-form)?(?:/.*)?$#', $__route) === 1
    || (str_starts_with($__route, 'gst/') && ! str_starts_with($__route, 'gst/gstr1a'));
$__isGstr2bModuleRoute = preg_match('#^tax/gst-return/[^/]+/gstr2b(?:/.*)?$#', $__route) === 1;
$__isGstr3bModuleRoute = preg_match('#^tax/gst-return/[^/]+/gstr3b(?:/.*)?$#', $__route) === 1;
$__showGstBackToReturnTypes = $__isGstr1ModuleRoute || $__isGstr2bModuleRoute || $__isGstr3bModuleRoute;
$__gstReturnPartyId = (int) (session()->get('gst_active_party_id') ?: 0);
if (preg_match('#^tax/gst-return/([^/]+)/#', $__route, $__match) === 1) {
  $__gstReturnPartyId = (int) $__match[1];
}
$__gstReturnTypesUrl = $__gstReturnPartyId > 0
  ? site_url('tax/gst-return/' . $__gstReturnPartyId)
  : '';
?>
<!doctype html>
<html lang="en">
<head>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-6P6DLK47GH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-6P6DLK47GH');
  </script>
  <meta charset="utf-8">
  <title><?= isset($pageTitle) ? esc($pageTitle) . ' | ' : '' ?>1TaxCares Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/itr-wizard.css?v=' . (@filemtime(FCPATH . 'assets/css/itr-wizard.css') ?: '20260509')) ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/site-theme.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/panel.css?v=' . (@filemtime(FCPATH . 'assets/css/panel.css') ?: '20260509')) ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/dashboard.css') ?>" rel="stylesheet">
  <?php if ($__isGstRoute): ?>
  <link href="<?= base_url('assets/css/gst-module.css?v=' . (@filemtime(FCPATH . 'assets/css/gst-module.css') ?: '20260511')) ?>" rel="stylesheet">
  <?php endif; ?>
</head>
<body class="panel-body<?= $__isItrWizardRoute ? ' panel-body--itr' : '' ?>">
<?php
helper('auth');

$panelViewData = get_defined_vars();

$__name = (string) (session()->get('name') ?: 'User');
$__email = (string) (session()->get('email') ?: '');
$__userId = (int) (session()->get('user_id') ?: 0);
$__parts = preg_split('/\s+/', trim($__name)) ?: ['U'];
$__initials = strtoupper(
    mb_substr((string) ($__parts[0] ?? 'U'), 0, 1)
    . mb_substr((string) ($__parts[count($__parts) - 1] ?? ''), 0, count($__parts) > 1 ? 1 : 0)
);
$__initials = $__initials !== '' ? $__initials : 'U';
$__colors = ['#5b7cfa', '#e74c3c', '#2ecc71', '#e67e22', '#9b59b6', '#1abc9c', '#f39c12', '#3498db', '#e91e63', '#00bcd4'];
$__color = $__colors[abs(crc32($__email !== '' ? $__email : $__name)) % count($__colors)];

$__unreadCount = 0;
$__notificationPreview = [];
$__activeGstPartyId = (int) (session()->get('gst_active_party_id') ?: 0);
if ($__userId > 0) {
  try {
    $__notifModel = new \App\Models\NotificationModel();
    $__unreadCount = $__notifModel->countUnread($__userId);
    $__notificationPreview = $__notifModel->getUnreadForUser($__userId, 5);
    if ($__notificationPreview === []) {
      $__notificationPreview = $__notifModel->getAllForUser($__userId, 5);
    }
  } catch (\Throwable $exception) {
    log_message('warning', 'Panel notifications unavailable: {message}', ['message' => $exception->getMessage()]);
  }
}

$__navGroups = [
    'Workspace' => [
        [
      'label' => 'Dashboard',
            'meta' => 'Overview, stats, activity',
            'icon' => 'bi-speedometer2',
            'url' => site_url('dashboard'),
            'active' => $__route === 'dashboard',
        ],
        [
            'label' => 'GST Filing',
            'meta' => 'GST parties, returns, invoices',
            'icon' => 'bi-receipt-cutoff',
            'url' => site_url('tax/gst-parties'),
            'active' => str_starts_with($__route, 'gst/') || str_starts_with($__route, 'tax/gst-') || $__route === 'tax/gstr-9' || $__route === 'tax/gstr-9c-audit',
        ],
    [
      'label' => 'ITR Filing',
      'meta' => 'Parties, drafts, return filing',
      'icon' => 'bi-file-earmark-text',
      'url' => site_url('tax/itr-parties'),
      'active' => str_starts_with($__route, 'itr-wizard') || str_starts_with($__route, 'tax/itr-parties'),
    ],
    // [
    //   'label' => 'Documents',
    //   'meta' => 'Upload and manage files',
    //   'icon' => 'bi-folder2-open',
    //   'url' => site_url('documents'),
    //   'active' => str_starts_with($__route, 'documents'),
    // ],
    ],
    'Account' => [
        [
            'label' => 'Notifications',
            'meta' => 'Unread updates and reminders',
            'icon' => 'bi-bell',
            'url' => site_url('notifications'),
            'active' => $__route === 'notifications',
            'badge' => $__unreadCount,
        ],
        [
            'label' => 'My Profile',
            'meta' => 'PAN, phone, personal details',
            'icon' => 'bi-person-gear',
            'url' => site_url('profile'),
            'active' => str_starts_with($__route, 'profile'),
        ],
        [
            'label' => 'Settings',
            'meta' => 'Preferences and controls',
            'icon' => 'bi-sliders2',
            'url' => site_url('settings'),
            'active' => $__route === 'settings',
        ],
        [
            'label' => 'Support',
            'meta' => 'Contact and help resources',
            'icon' => 'bi-life-preserver',
            'url' => site_url('support'),
            'active' => $__route === 'support',
        ],
    ],
];

$__searchItems = [
    ['label' => 'Dashboard', 'meta' => 'Overview, stats, activity', 'icon' => 'bi-speedometer2', 'url' => site_url('dashboard'), 'search' => 'dashboard overview stats activity summary'],
    ['label' => 'GST Filing', 'meta' => 'Open GST parties and return workspace', 'icon' => 'bi-receipt-cutoff', 'url' => site_url('tax/gst-parties'), 'search' => 'gst filing parties returns invoices gstr'],
    ['label' => 'ITR Filing', 'meta' => 'Open ITR parties and filing drafts', 'icon' => 'bi-file-earmark-text', 'url' => site_url('tax/itr-parties'), 'search' => 'itr income tax filing wizard draft return party taxpayer'],
    ['label' => 'Documents', 'meta' => 'Upload and manage files', 'icon' => 'bi-folder2-open', 'url' => site_url('documents'), 'search' => 'documents files uploads verification tax financials docs'],
    ['label' => 'My Profile', 'meta' => 'Name, PAN, phone, verification', 'icon' => 'bi-person-gear', 'url' => site_url('profile'), 'search' => 'profile kyc pan phone account user'],
    ['label' => 'Settings', 'meta' => 'Preferences and upcoming controls', 'icon' => 'bi-sliders2', 'url' => site_url('settings'), 'search' => 'settings preferences theme notifications'],
    ['label' => 'Support', 'meta' => 'Email, WhatsApp, FAQ', 'icon' => 'bi-life-preserver', 'url' => site_url('support'), 'search' => 'support help faq whatsapp email assistance'],
    ['label' => 'Logout', 'meta' => 'Exit your account', 'icon' => 'bi-box-arrow-right', 'url' => site_url('logout'), 'search' => 'logout sign out exit'],
];

$__flashBlocks = [];
foreach ([
    'success' => ['tone' => 'success', 'icon' => 'bi-check-circle-fill'],
    'error' => ['tone' => 'error', 'icon' => 'bi-exclamation-octagon-fill'],
    'message' => ['tone' => 'info', 'icon' => 'bi-info-circle-fill'],
] as $__key => $__config) {
    $__message = session()->getFlashdata($__key);
    if ($__message) {
        $__flashBlocks[] = [
            'message' => $__message,
            'tone' => $__config['tone'],
            'icon' => $__config['icon'],
        ];
    }
}
?>

<div class="panel-shell" id="panelShell" data-panel-shell>
  <aside class="panel-sidebar" id="panelSidebar" aria-label="Primary navigation">
    <a class="sidebar-brand" href="<?= site_url('dashboard') ?>">
      <img src="<?= base_url('assets/images/mainlogo.png') ?>" alt="1TaxCares" loading="lazy">
      <span class="sidebar-brand-copy">
        <span class="sidebar-brand-title">Client Workspace</span>
        <span class="sidebar-brand-meta">Tax operations and compliance</span>
      </span>
    </a>

    <div class="sidebar-scroll">
      <?php foreach ($__navGroups as $__groupLabel => $__items): ?>
        <div class="sidebar-label"><?= esc($__groupLabel) ?></div>
        <?php foreach ($__items as $__item): ?>
          <a href="<?= esc($__item['url']) ?>" class="sidebar-link <?= ! empty($__item['active']) ? 'active' : '' ?>">
            <span class="sidebar-link-icon"><i class="bi <?= esc($__item['icon']) ?>"></i></span>
            <span class="sidebar-link-body">
              <span class="sidebar-link-label"><?= esc($__item['label']) ?></span>
              <span class="sidebar-link-meta"><?= esc($__item['meta']) ?></span>
            </span>
            <?php if (! empty($__item['badge'])): ?>
              <span class="nav-badge" id="sidebarNotifCount" data-unread-count><?= esc((string) $__item['badge']) ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <span class="sidebar-user-avatar" style="background: <?= esc($__color) ?>;">
          <?= esc($__initials) ?>
        </span>
        <div class="sidebar-user-copy">
          <div class="sidebar-user-name"><?= esc($__name) ?></div>
          <div class="sidebar-user-email"><?= esc($__email) ?></div>
        </div>
      </div>
      <div class="sidebar-footer-actions">
        <a href="<?= site_url('profile') ?>" class="sidebar-footer-link"><i class="bi bi-person"></i><span>Profile</span></a>
        <a href="<?= site_url('logout') ?>" class="sidebar-footer-link logout-link"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
      </div>
    </div>
  </aside>

  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <div class="panel-main">
    <header class="panel-topbar<?= $__isItrWizardRoute ? ' panel-topbar--compact' : '' ?>">
      <div class="topbar-left">
        <button type="button" class="panel-toggle d-lg-none" data-panel-mobile-toggle aria-label="Toggle navigation">
          <i class="bi bi-list"></i>
        </button>
        <button type="button" class="panel-toggle d-none d-lg-inline-flex" data-panel-collapse aria-label="Collapse sidebar">
          <i class="bi bi-layout-sidebar-inset"></i>
        </button>
        <!-- <div>
          <div class="topbar-title"><?= esc($pageTitle ?? 'Dashboard') ?></div>
          <?php if (! empty($breadcrumb)): ?>
            <div class="topbar-breadcrumb">
              <a href="<?= site_url('dashboard') ?>">Workspace</a>
              <?php foreach ($breadcrumb as $crumb): ?>
                <span class="mx-1">/</span>
                <?php if (! empty($crumb['url'])): ?>
                  <a href="<?= site_url($crumb['url']) ?>"><?= esc($crumb['label']) ?></a>
                <?php else: ?>
                  <span><?= esc($crumb['label']) ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="topbar-subtitle">Monitor filings, account readiness, and service updates from one place.</div>
          <?php endif; ?>
        </div> -->
      </div>

      <div class="topbar-right">
        <?php if ($__isGstRoute && $__activeGstPartyId > 0): ?>
          <a href="<?= site_url('tax/gst-parties/logout-portal') ?>" class="panel-logout-shortcut" aria-label="Logout from GST portal">
            <i class="bi bi-box-arrow-right"></i>
            <span>GST Portal Logout</span>
          </a>
        <?php endif; ?>

        <!-- <button type="button" class="panel-search-trigger" data-open-command>
          <span class="panel-search-trigger-label">
            <i class="bi bi-search"></i>
            <span>Search workspace</span>
          </span>
          <kbd>Ctrl K</kbd>
        </button>

        <div class="dropdown">
          <button class="panel-icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <span class="tb-bell-count" <?= $__unreadCount > 0 ? '' : 'hidden' ?> data-unread-count><?= esc((string) $__unreadCount) ?></span>
          </button>
          <div class="dropdown-menu dropdown-menu-end panel-dropdown">
            <div class="panel-dropdown-header">
              <div>
                <div class="panel-dropdown-title">Notifications</div>
                <div class="panel-dropdown-meta">Recent alerts and filing reminders</div>
              </div>
              <div class="d-flex align-items-center gap-2">
                <?php if ($__unreadCount > 0): ?>
                  <form method="post" action="<?= site_url('dashboard/notifications/mark-all-read') ?>" data-ajax-form data-mark-all-notifications data-success-message="All notifications marked as read.">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Mark all read</button>
                  </form>
                <?php endif; ?>
                <a href="<?= site_url('notifications') ?>" class="panel-dropdown-link">View all</a>
              </div>
            </div>

            <?php if (empty($__notificationPreview)): ?>
              <div class="panel-dropdown-empty">
                <div class="dashboard-empty-icon"><i class="bi bi-bell-slash"></i></div>
                <div>No notifications right now.</div>
              </div>
            <?php else: ?>
              <div class="panel-notification-list mt-3">
                <?php foreach ($__notificationPreview as $__notification): ?>
                  <a href="<?= esc($__notification['link'] ?: site_url('notifications')) ?>" class="panel-notification-item <?= empty($__notification['is_read']) ? 'is-unread' : '' ?>" data-notification-item>
                    <span class="panel-notification-dot <?= esc((string) ($__notification['type'] ?? 'info')) ?>" <?= empty($__notification['is_read']) ? 'data-panel-unread-marker' : '' ?>></span>
                    <span class="d-block min-w-0">
                      <span class="panel-notification-title"><?= esc((string) ($__notification['title'] ?? 'Notification')) ?></span>
                      <span class="panel-notification-message"><?= esc((string) ($__notification['message'] ?? '')) ?></span>
                      <span class="panel-notification-time"><?= esc(date('d M Y, h:i A', strtotime((string) ($__notification['created_at'] ?? 'now')))) ?></span>
                    </span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div> -->

        <div class="dropdown">
          <button class="panel-user-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="tb-avatar" style="background: <?= esc($__color) ?>;"><?= esc($__initials) ?></span>
            <span class="panel-user-copy">
              <span class="panel-user-name"><?= esc($__name) ?></span>
              <span class="panel-user-email"><?= esc($__email) ?></span>
            </span>
            <i class="bi bi-chevron-down text-white-50"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end panel-dropdown">
            <div class="panel-dropdown-header">
              <div>
                <div class="panel-dropdown-title"><?= esc($__name) ?></div>
                <div class="panel-dropdown-meta"><?= esc($__email) ?></div>
              </div>
            </div>
            <div class="panel-notification-list mt-3">
              <a class="panel-notification-item" href="<?= site_url('dashboard') ?>">
                <span class="panel-notification-dot info"></span>
                <span>
                  <span class="panel-notification-title">Dashboard</span>
                  <span class="panel-notification-message">Open your main workspace overview.</span>
                </span>
              </a>
              <a class="panel-notification-item" href="<?= site_url('profile') ?>">
                <span class="panel-notification-dot success"></span>
                <span>
                  <span class="panel-notification-title">My Profile</span>
                  <span class="panel-notification-message">Update PAN, phone, and personal details.</span>
                </span>
              </a>
              <a class="panel-notification-item" href="<?= site_url('settings') ?>">
                <span class="panel-notification-dot warning"></span>
                <span>
                  <span class="panel-notification-title">Settings</span>
                  <span class="panel-notification-message">Review your account preferences and controls.</span>
                </span>
              </a>
              <a class="panel-notification-item" href="<?= site_url('logout') ?>">
                <span class="panel-notification-dot danger"></span>
                <span>
                  <span class="panel-notification-title">Logout</span>
                  <span class="panel-notification-message">Securely end your current session.</span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="panel-page">
      <div class="panel-page-inner">
        <?php if (! empty($__flashBlocks)): ?>
          <div class="panel-flash-list">
            <?php foreach ($__flashBlocks as $__flash): ?>
              <div class="panel-flash panel-flash--<?= esc($__flash['tone']) ?>">
                <i class="bi <?= esc($__flash['icon']) ?>"></i>
                <div><?= esc((string) $__flash['message']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?= isset($contentView) ? view($contentView, $panelViewData) : '' ?>
        <?php if ($__showGstBackToReturnTypes && $__gstReturnTypesUrl !== ''): ?>
          <?= view('taxation/gst/partials/back_to_return_types', ['returnTypesUrl' => $__gstReturnTypesUrl]) ?>
        <?php endif; ?>
      </div>
    </main>
  </div>
</div>

<div class="panel-command" id="panelCommandPalette" aria-hidden="true">
  <div class="panel-command-dialog" role="dialog" aria-modal="true" aria-label="Workspace search">
    <div class="panel-command-head">
      <i class="bi bi-search"></i>
      <input id="panelCommandInput" class="panel-command-input" type="search" placeholder="Search pages, modules, and actions">
      <span class="panel-command-shortcut">Esc</span>
    </div>
    <div class="panel-command-list">
      <?php foreach ($__searchItems as $__item): ?>
        <a href="<?= esc($__item['url']) ?>" class="panel-command-item" data-command-item data-search="<?= esc($__item['search']) ?>">
          <span class="panel-command-icon"><i class="bi <?= esc($__item['icon']) ?>"></i></span>
          <span class="panel-command-copy">
            <span class="panel-command-title"><?= esc($__item['label']) ?></span>
            <span class="panel-command-meta"><?= esc($__item['meta']) ?></span>
          </span>
          <i class="bi bi-arrow-up-right text-secondary"></i>
        </a>
      <?php endforeach; ?>
      <div class="panel-command-empty" id="panelCommandEmpty" hidden>No matching workspace items found.</div>
    </div>
  </div>
</div>

<div class="panel-toast-container" id="panelToastContainer">
  <?php foreach ($__flashBlocks as $__flash): ?>
    <div class="toast panel-toast panel-toast--<?= esc($__flash['tone']) ?>" role="status" aria-live="polite" aria-atomic="true" data-autoshow="true">
      <div class="toast-body">
        <div class="panel-toast-message"><?= esc((string) $__flash['message']) ?></div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="<?= base_url('assets/js/panel.js') ?>"></script>
<?php if ($__isGstRoute): ?>
  <script src="<?= base_url('assets/js/gst-data-grid.js?v=' . (@filemtime(FCPATH . 'assets/js/gst-data-grid.js') ?: '20260511')) ?>"></script>
<?php endif; ?>
<?php if (str_starts_with($__route, 'itr-wizard')): ?>
  <script src="<?= base_url('assets/js/itr-wizard.js?v=' . (@filemtime(FCPATH . 'assets/js/itr-wizard.js') ?: '20260509')) ?>"></script>
<?php endif; ?>
</body>
</html>