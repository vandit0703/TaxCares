<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title><?= esc($title ?? $pageTitle ?? 'Admin Panel') ?> | 1 TaxCares</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
	<link rel="apple-touch-icon" href="<?= base_url('assets/images/favicon-icon.png?v=20260418b') ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
	<link href="<?= base_url('assets/css/site-theme.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/css/admin-panel.css') ?>" rel="stylesheet">
</head>
<body class="admin-body">
<?php
helper('admin_auth');
$route = trim(service('uri')->getPath(), '/');
$adminName = $adminUser['name'] ?? 'Admin User';
$adminEmail = $adminUser['email'] ?? '';
$roles = $adminUser['roles'] ?? [];
$initials = strtoupper(substr($adminName, 0, 1) . (str_contains($adminName, ' ') ? substr((string) preg_replace('/^.*\s+/', '', $adminName), 0, 1) : ''));
$navItems = [
		['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => site_url('admin/dashboard'), 'match' => 'admin/dashboard', 'can' => admin_can('dashboard.view')],
		['label' => 'Search', 'icon' => 'bi-search', 'url' => site_url('admin/search'), 'match' => 'admin/search', 'can' => admin_can('dashboard.view')],
		['label' => 'Admin Users', 'icon' => 'bi-shield-lock', 'url' => site_url('admin/admin-users'), 'match' => 'admin/admin-users', 'can' => admin_can('admin_users.view')],
		['label' => 'Roles & Permissions', 'icon' => 'bi-diagram-3', 'url' => site_url('admin/roles'), 'match' => 'admin/roles', 'can' => admin_can('roles.view')],
		['label' => 'Customers', 'icon' => 'bi-people', 'url' => site_url('admin/users'), 'match' => 'admin/users', 'can' => admin_can('users.view')],
		['label' => 'Inquiries', 'icon' => 'bi-chat-left-dots', 'url' => site_url('admin/inquiries'), 'match' => 'admin/inquiries', 'can' => admin_can('inquiries.view')],
		['label' => 'CA Assistance Requests', 'icon' => 'bi-person-workspace', 'url' => site_url('admin/ca-assistance-requests'), 'match' => 'admin/ca-assistance-requests', 'can' => admin_can('ca_assistance.view')],
		['label' => 'GST Registration', 'icon' => 'bi-file-earmark-person', 'url' => site_url('admin/gst-registration-inquiries'), 'match' => 'admin/gst-registration-inquiries', 'can' => admin_can('inquiries.view')],
		['label' => 'Subscribers', 'icon' => 'bi-envelope-paper', 'url' => site_url('admin/subscribers'), 'match' => 'admin/subscribers', 'can' => admin_can('subscribers.view')],
		['label' => 'Notifications', 'icon' => 'bi-bell', 'url' => site_url('admin/notifications'), 'match' => 'admin/notifications', 'can' => admin_can('notifications.view')],
		['label' => 'ITR Filings', 'icon' => 'bi-file-earmark-text', 'url' => site_url('admin/itr-filings'), 'match' => 'admin/itr-filings', 'can' => admin_can('itr.view')],
		['label' => 'GST Parties', 'icon' => 'bi-building', 'url' => site_url('admin/gst-parties'), 'match' => 'admin/gst-parties', 'can' => admin_can('gst.view')],
		['label' => 'GST Filings', 'icon' => 'bi-receipt-cutoff', 'url' => site_url('admin/gst-filings'), 'match' => 'admin/gst-filings', 'can' => admin_can('gst.view')],
		['label' => 'Payments & Earnings', 'icon' => 'bi-cash-coin', 'url' => site_url('admin/payments'), 'match' => 'admin/payments', 'can' => admin_can('itr.view')],
		['label' => 'Coupons & Discounts', 'icon' => 'bi-ticket-perforated', 'url' => site_url('admin/coupons'), 'match' => 'admin/coupons', 'can' => admin_can('coupons.view')],
		['label' => 'Activity Logs', 'icon' => 'bi-clock-history', 'url' => site_url('admin/activity-logs'), 'match' => 'admin/activity-logs', 'can' => admin_can('activity_logs.view')],
		// ['label' => 'Settings', 'icon' => 'bi-sliders2', 'url' => site_url('admin/settings'), 'match' => 'admin/settings', 'can' => admin_can('settings.view')],
];
?>
<div class="admin-shell" id="adminShell">
	<aside class="admin-sidebar" id="adminSidebar">
		<a class="admin-brand" href="<?= site_url('admin/dashboard') ?>">
			<img src="<?= base_url('assets/images/mainlogo.png') ?>" alt="1 TaxCares">
			<span>Admin Panel</span>
		</a>
		<nav class="admin-nav">
			<p class="admin-nav-label">Operations</p>
			<?php foreach ($navItems as $item): ?>
				<?php if (! $item['can']) continue; ?>
				<a class="admin-nav-link <?= str_starts_with($route, $item['match']) ? 'active' : '' ?>" href="<?= $item['url'] ?>">
					<i class="bi <?= esc($item['icon']) ?>"></i>
					<span><?= esc($item['label']) ?></span>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="admin-sidebar-footer">
			<div class="admin-avatar"><?= esc($initials) ?></div>
			<div>
				<div class="fw-semibold text-white"><?= esc($adminName) ?></div>
				<div class="small text-white-50"><?= esc(implode(', ', $roles)) ?></div>
			</div>
		</div>
	</aside>

	<div class="admin-main">
		<header class="admin-topbar">
			<div class="d-flex align-items-center gap-3">
				<button class="btn btn-outline-light admin-sidebar-toggle" type="button" id="sidebarToggle">
					<i class="bi bi-list"></i>
				</button>
				<div>
					<div class="admin-topbar-title"><?= esc($pageTitle ?? 'Admin Panel') ?></div>
					<?php if (! empty($breadcrumb)): ?>
						<nav class="admin-breadcrumb">
							<a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
							<?php foreach ($breadcrumb as $crumb): ?>
								<span>/</span>
								<?php if (! empty($crumb['url'])): ?>
									<a href="<?= site_url($crumb['url']) ?>"><?= esc($crumb['label']) ?></a>
								<?php else: ?>
									<span><?= esc($crumb['label']) ?></span>
								<?php endif; ?>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
				</div>
			</div>
			<div class="admin-topbar-actions">
				<form class="admin-search" method="get" action="<?= site_url('admin/search') ?>">
					<i class="bi bi-search"></i>
					<input type="search" name="q" value="<?= esc($query ?? '') ?>" placeholder="Search users, inquiries, filings">
				</form>
				<div class="dropdown">
					<button class="btn admin-icon-button" data-bs-toggle="dropdown" type="button">
						<i class="bi bi-bell"></i>
						<?php if (! empty($adminAlerts)): ?><span class="admin-dot"></span><?php endif; ?>
					</button>
					<div class="dropdown-menu dropdown-menu-end admin-dropdown admin-dropdown-wide">
						<div class="admin-dropdown-header">Quick Alerts</div>
						<?php foreach (($adminAlerts ?? []) as $alert): ?>
							<a class="admin-alert-link" href="<?= esc($alert['url']) ?>">
								<span><?= esc($alert['label']) ?></span>
								<span class="badge text-bg-primary rounded-pill"><?= esc((string) $alert['count']) ?></span>
							</a>
						<?php endforeach; ?>
						<div class="admin-dropdown-header border-top mt-2 pt-2">Recent Activity</div>
						<?php foreach (($recentAdminActivities ?? []) as $activity): ?>
							<div class="admin-activity-item">
								<div class="fw-semibold"><?= esc($activity['description']) ?></div>
								<div class="small text-muted-ui"><?= esc($activity['created_at'] ?? '') ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="dropdown">
					<button class="btn admin-profile-button" data-bs-toggle="dropdown" type="button">
						<span class="admin-avatar small"><?= esc($initials) ?></span>
						<span class="d-none d-lg-inline text-start">
							<span class="d-block fw-semibold text-white"><?= esc($adminName) ?></span>
							<span class="small text-white-50"><?= esc($adminEmail) ?></span>
						</span>
					</button>
					<div class="dropdown-menu dropdown-menu-end admin-dropdown">
						<div class="admin-dropdown-header">Signed in as <?= esc($adminEmail) ?></div>
						<!-- <a class="dropdown-item" href="<?= site_url('admin/settings') ?>"><i class="bi bi-sliders2 me-2"></i>Settings</a> -->
						<!-- <a class="dropdown-item" href="<?= site_url('admin/activity-logs') ?>"><i class="bi bi-clock-history me-2"></i>Activity Logs</a> -->
						<div class="dropdown-divider"></div>
						<a class="dropdown-item text-danger" href="<?= site_url('admin/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
					</div>
				</div>
			</div>
		</header>

		<main class="admin-content">
			<?= view('admin/partials/flash') ?>
			<?= view($contentView) ?>
		</main>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	const shell = document.getElementById('adminShell');
	const toggle = document.getElementById('sidebarToggle');
	if (toggle) {
		toggle.addEventListener('click', () => shell.classList.toggle('sidebar-open'));
	}

	// Intercept data-confirm with SweetAlert2
	document.querySelectorAll('[data-confirm]').forEach((element) => {
		element.addEventListener('click', (event) => {
			event.preventDefault(); // Stop default action immediately
			const message = element.getAttribute('data-confirm');
			
			Swal.fire({
				title: 'Are you sure?',
				text: message,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Yes, proceed!',
				cancelButtonText: 'Cancel'
			}).then((result) => {
				if (result.isConfirmed) {
					if (element.tagName === 'BUTTON' && element.type === 'submit') {
						element.closest('form').submit();
					} else if (element.tagName === 'A') {
						window.location.href = element.href;
					}
				}
			});
		});
	});

	// Checkbox selection utility for bulk operations
	const selectAllCheckbox = document.querySelector('.select-all-checkbox');
	const rowCheckboxes = document.querySelectorAll('.row-checkbox');
	const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
	const selectedCountSpan = document.getElementById('selectedCount');
	const bulkDeleteForm = document.getElementById('bulkDeleteForm');

	if (selectAllCheckbox && rowCheckboxes.length > 0) {
		selectAllCheckbox.addEventListener('change', () => {
			rowCheckboxes.forEach((checkbox) => {
				checkbox.checked = selectAllCheckbox.checked;
			});
			updateBulkDeleteButton();
		});

		rowCheckboxes.forEach((checkbox) => {
			checkbox.addEventListener('change', () => {
				// Update select all state
				selectAllCheckbox.checked = Array.from(rowCheckboxes).every(cb => cb.checked);
				updateBulkDeleteButton();
			});
		});
	}

	function updateBulkDeleteButton() {
		if (!bulkDeleteBtn) return;
		const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
		if (checkedCount > 0) {
			bulkDeleteBtn.classList.remove('d-none');
			if (selectedCountSpan) {
				selectedCountSpan.textContent = checkedCount;
			}
		} else {
			bulkDeleteBtn.classList.add('d-none');
		}
	}

	window.triggerBulkDelete = function() {
		if (!bulkDeleteForm || !bulkDeleteBtn) return;
		const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
		
		Swal.fire({
			title: 'Are you sure?',
			text: `You are about to delete ${checkedCount} selected records permanently! This action cannot be undone.`,
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#d33',
			cancelButtonColor: '#3085d6',
			confirmButtonText: 'Yes, delete all!',
			cancelButtonText: 'Cancel'
		}).then((result) => {
			if (result.isConfirmed) {
				bulkDeleteForm.submit();
			}
		});
	};
</script>
</body>
</html>
