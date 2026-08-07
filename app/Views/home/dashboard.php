<?php
$dashboardStats = $dashboardStats ?? [];
$dashboardModules = $dashboardModules ?? [];
$dashboardActions = $dashboardActions ?? [];
$dashboardActivity = $dashboardActivity ?? [];
$dashboardAlerts = $dashboardAlerts ?? [];
$dashboardNotifications = $dashboardNotifications ?? [];
$profileSummary = $profileSummary ?? ['completed' => 0, 'total' => 4, 'percentage' => 0, 'missing' => []];
$itrStats = $itrStats ?? ['total' => 0, 'draft' => 0, 'submitted' => 0, 'completed' => 0];
$userName = $user['name'] ?? $userRecord['name'] ?? 'User';

$bucketize = static function (float $value): string {
    if ($value >= 100) {
        return 'progress-step-100';
    }
    if ($value >= 75) {
        return 'progress-step-75';
    }
    if ($value >= 50) {
        return 'progress-step-50';
    }
    if ($value >= 25) {
        return 'progress-step-25';
    }

    return 'progress-step-0';
};

$statusToneMap = [
    'primary' => 'dashboard-status-pill--primary',
    'success' => 'dashboard-status-pill--success',
    'warning' => 'dashboard-status-pill--warning',
    'secondary' => 'dashboard-status-pill--secondary',
    'info' => 'dashboard-status-pill--primary',
    'muted' => 'dashboard-status-pill--muted',
];

$profileProgressClass = $bucketize((float) ($profileSummary['percentage'] ?? 0));
$filingTotal = max((int) ($itrStats['total'] ?? 0), 1);
$pipelineRows = [
    [
        'label' => 'Draft',
        'count' => (int) ($itrStats['draft'] ?? 0),
        'tone' => 'draft',
        'class' => $bucketize(((int) ($itrStats['draft'] ?? 0) / $filingTotal) * 100),
    ],
    [
        'label' => 'Submitted',
        'count' => (int) ($itrStats['submitted'] ?? 0),
        'tone' => 'submitted',
        'class' => $bucketize(((int) ($itrStats['submitted'] ?? 0) / $filingTotal) * 100),
    ],
    [
        'label' => 'Completed',
        'count' => (int) ($itrStats['completed'] ?? 0),
        'tone' => 'completed',
        'class' => $bucketize(((int) ($itrStats['completed'] ?? 0) / $filingTotal) * 100),
    ],
];

$operationsTable = [
  [
        'module' => 'GST Compliance',
        'summary' => ($gstPartyCount ?? 0) > 0 ? (($gstPartyCount ?? 0) . ' GST account(s) connected') : 'No GST accounts configured',
        'status' => ($gstPartyCount ?? 0) > 0 ? 'Active' : 'Setup needed',
        'tone' => ($gstPartyCount ?? 0) > 0 ? 'success' : 'secondary',
        'destination' => site_url('tax/gst-parties'),
        'destinationLabel' => 'Manage GST parties',
  ],
  [
    'module' => 'Income Tax',
    'summary' => ($itrStats['draft'] ?? 0) > 0 ? ($itrStats['draft'] . ' draft filing(s) ready to continue') : 'No open drafts yet',
    'status' => ($itrStats['draft'] ?? 0) > 0 ? 'In progress' : 'Ready',
    'tone' => ($itrStats['draft'] ?? 0) > 0 ? 'warning' : 'primary',
    'destination' => site_url('tax/itr-parties'),
    'destinationLabel' => 'Open ITR parties',
    ],
    [
        'module' => 'Profile & KYC',
        'summary' => ($profileSummary['percentage'] ?? 0) === 100 ? 'All core account fields are complete' : implode(', ', $profileSummary['missing'] ?? []),
        'status' => ($profileSummary['percentage'] ?? 0) === 100 ? 'Complete' : 'Action required',
        'tone' => ($profileSummary['percentage'] ?? 0) === 100 ? 'success' : 'warning',
        'destination' => site_url('profile'),
        'destinationLabel' => 'Review profile',
    ],
    [
        'module' => 'Notifications',
        'summary' => ($unreadCount ?? 0) > 0 ? (($unreadCount ?? 0) . ' unread update(s) waiting') : 'Inbox is clear',
        'status' => ($unreadCount ?? 0) > 0 ? 'Attention' : 'Clear',
        'tone' => ($unreadCount ?? 0) > 0 ? 'primary' : 'muted',
        'destination' => site_url('notifications'),
        'destinationLabel' => 'Open inbox',
    ],
];
?>

<div class="dashboard-grid">
  <section class="dashboard-hero">
    <div class="dashboard-hero-inner">
      <div>
        <span class="dashboard-overline"><i class="bi bi-stars"></i> Client operations workspace</span>
        <h1 class="dashboard-title">Welcome back, <?= esc($userName) ?>.</h1>
        <!-- <p class="dashboard-subtitle">
          Your dashboard now centralizes filing momentum, GST readiness, profile completion, and service alerts so you can move across the existing tax workflows without hunting through separate pages.
        </p> -->
        <div class="dashboard-hero-actions">
          <a href="<?= site_url('tax/gst-parties') ?>" class="btn btn-light">
            <i class="bi bi-receipt-cutoff"></i>
            <?= ($gstPartyCount ?? 0) > 0 ? 'Open GST workspace' : 'Set up GST filing' ?>
          </a>
          <a href="<?= site_url('tax/itr-parties') ?>" class="btn btn-outline-light">
            <i class="bi bi-file-earmark-arrow-up"></i>
            <?= ($itrStats['draft'] ?? 0) > 0 ? 'Open ITR parties' : 'Add ITR party' ?>
          </a>
        </div>
      </div>

      <aside class="dashboard-hero-panel">
        <div class="dashboard-panel-label">Account readiness</div>
        <div class="dashboard-progress-row">
          <div class="dashboard-progress-ring <?= esc($profileProgressClass) ?>">
            <span><?= esc((string) ($profileSummary['percentage'] ?? 0)) ?>%</span>
          </div>
          <div class="dashboard-progress-copy">
            <h3><?= esc((string) ($profileSummary['completed'] ?? 0)) ?> of <?= esc((string) ($profileSummary['total'] ?? 0)) ?> core fields complete</h3>
            <p>
              <?= ($profileSummary['percentage'] ?? 0) === 100
                  ? 'Your profile is ready for filings, verification, and support handoffs.'
                  : 'Complete the missing details below to avoid delays during filing and review.' ?>
            </p>
          </div>
        </div>

        <div class="dashboard-chip-list">
          <?php if (! empty($profileSummary['missing'])): ?>
            <?php foreach ($profileSummary['missing'] as $missingField): ?>
              <span class="dashboard-chip"><?= esc($missingField) ?></span>
            <?php endforeach; ?>
          <?php else: ?>
            <span class="dashboard-chip">Profile complete</span>
            <span class="dashboard-chip">Ready for submissions</span>
            <span class="dashboard-chip">Support-ready account</span>
          <?php endif; ?>
        </div>
      </aside>
    </div>
  </section>

  <section class="dashboard-section-card">
    <div class="dashboard-section-head">
      <div>
        <h2 class="dashboard-section-title">Performance snapshot</h2>
        <!-- <p class="dashboard-section-copy">Real-time metrics sourced from your current ITR filings, GST records, and notifications.</p> -->
      </div>
    </div>
    <div class="dashboard-section-body">
      <div class="dashboard-stat-grid">
        <?php foreach ($dashboardStats as $stat): ?>
          <article class="dashboard-stat-card" data-tone="<?= esc((string) ($stat['tone'] ?? 'primary')) ?>">
            <div class="dashboard-stat-top">
              <div class="dashboard-stat-label"><?= esc((string) ($stat['label'] ?? 'Metric')) ?></div>
              <span class="dashboard-stat-icon"><i class="bi <?= esc((string) ($stat['icon'] ?? 'bi-graph-up')) ?>"></i></span>
            </div>
            <div class="dashboard-stat-value"><?= esc((string) ($stat['value'] ?? 0)) ?></div>
            <div class="dashboard-stat-meta"><?= esc((string) ($stat['meta'] ?? '')) ?></div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php if (! empty($dashboardAlerts)): ?>
    <section class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h2 class="dashboard-section-title">Priority actions</h2>
          <p class="dashboard-section-copy">Issues and opportunities detected from the current user account state.</p>
        </div>
      </div>
      <div class="dashboard-section-body">
        <div class="dashboard-alert-stack">
          <?php foreach ($dashboardAlerts as $alert): ?>
            <article class="dashboard-alert" data-tone="<?= esc((string) ($alert['tone'] ?? 'primary')) ?>">
              <div class="dashboard-alert-copy">
                <div class="dashboard-alert-title">
                  <i class="bi bi-lightning-charge-fill"></i>
                  <span><?= esc((string) ($alert['title'] ?? 'Action needed')) ?></span>
                </div>
                <div class="dashboard-alert-message"><?= esc((string) ($alert['message'] ?? '')) ?></div>
              </div>
              <a href="<?= esc((string) ($alert['url'] ?? site_url('dashboard'))) ?>" class="btn btn-outline-dark btn-sm">
                <?= esc((string) ($alert['cta'] ?? 'Open')) ?>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="dashboard-layout-split">
    <div class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h2 class="dashboard-section-title">Workspaces</h2>
          <p class="dashboard-section-copy">Existing modules reorganized as clearer operating areas with direct entry points.</p>
        </div>
      </div>
      <div class="dashboard-section-body">
        <div class="dashboard-module-grid">
          <?php foreach ($dashboardModules as $module): ?>
            <article class="dashboard-module-card dashboard-module-card--<?= esc((string) ($module['gradient'] ?? 'blue')) ?>">
              <span class="dashboard-module-icon"><i class="bi <?= esc((string) ($module['icon'] ?? 'bi-grid')) ?>"></i></span>
              <h3 class="dashboard-module-title"><?= esc((string) ($module['title'] ?? 'Module')) ?></h3>
              <p class="dashboard-module-copy"><?= esc((string) ($module['description'] ?? '')) ?></p>
              <div class="dashboard-module-footer">
                <div class="dashboard-module-meta"><?= esc((string) ($module['secondary'] ?? '')) ?></div>
                <a href="<?= esc((string) ($module['url'] ?? site_url('dashboard'))) ?>" class="dashboard-module-link">
                  <?= esc((string) ($module['primaryCta'] ?? 'Open')) ?>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="dashboard-stack">
      <section class="dashboard-section-card">
        <div class="dashboard-section-head">
          <div>
            <h2 class="dashboard-section-title">Quick actions</h2>
            <p class="dashboard-section-copy">Fast paths into the most relevant next steps for this account.</p>
          </div>
        </div>
        <div class="dashboard-section-body">
          <div class="dashboard-action-grid">
            <?php foreach ($dashboardActions as $action): ?>
              <a href="<?= esc((string) ($action['url'] ?? site_url('dashboard'))) ?>" class="dashboard-action-card" data-tone="<?= esc((string) ($action['tone'] ?? 'primary')) ?>">
                <span class="dashboard-action-icon"><i class="bi <?= esc((string) ($action['icon'] ?? 'bi-arrow-right')) ?>"></i></span>
                <span>
                  <span class="dashboard-action-title"><?= esc((string) ($action['label'] ?? 'Open')) ?></span>
                  <span class="dashboard-action-copy"><?= esc((string) ($action['description'] ?? '')) ?></span>
                  <span class="dashboard-action-link">Open action</span>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="dashboard-section-card">
        <div class="dashboard-section-head">
          <div>
            <h2 class="dashboard-section-title">Unread inbox</h2>
            <p class="dashboard-section-copy">Latest unread notifications surfaced directly in the dashboard.</p>
          </div>
          <a href="<?= site_url('notifications') ?>" class="dashboard-section-action">Open notifications</a>
        </div>
        <div class="dashboard-section-body">
          <?php if (empty($dashboardNotifications)): ?>
            <div class="dashboard-empty">
              <div class="dashboard-empty-icon"><i class="bi bi-bell-slash"></i></div>
              <div class="fw-semibold">No unread updates</div>
              <div class="mt-1">Your inbox is clear. New reminders and filing alerts will appear here.</div>
            </div>
          <?php else: ?>
            <div class="dashboard-list-simple">
              <?php foreach ($dashboardNotifications as $notification): ?>
                <a href="<?= esc((string) (($notification['link'] ?? '') ?: site_url('notifications'))) ?>" class="dashboard-list-card text-decoration-none">
                  <span class="dashboard-list-dot <?= esc((string) ($notification['type'] ?? 'info')) ?>"></span>
                  <span>
                    <span class="dashboard-list-title"><?= esc((string) ($notification['title'] ?? 'Notification')) ?></span>
                    <span class="dashboard-list-copy"><?= esc((string) ($notification['message'] ?? '')) ?></span>
                    <span class="dashboard-list-time"><?= esc(date('d M Y, h:i A', strtotime((string) ($notification['created_at'] ?? 'now')))) ?></span>
                  </span>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </section>

  <section class="dashboard-insight-grid">
    <div class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h2 class="dashboard-section-title">ITR pipeline analytics</h2>
          <p class="dashboard-section-copy">Chart-style breakdown of current filing status across your ITR records.</p>
        </div>
      </div>
      <div class="dashboard-section-body">
        <div class="dashboard-pipeline">
          <?php foreach ($pipelineRows as $row): ?>
            <div class="dashboard-pipeline-row" data-tone="<?= esc($row['tone']) ?>">
              <div class="dashboard-pipeline-label"><?= esc($row['label']) ?></div>
              <div class="dashboard-pipeline-bar">
                <div class="dashboard-pipeline-fill <?= esc($row['class']) ?>"></div>
              </div>
              <div class="dashboard-pipeline-value"><?= esc((string) $row['count']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h2 class="dashboard-section-title">Operations summary</h2>
          <p class="dashboard-section-copy">Responsive summary table linking each active user area to the next action.</p>
        </div>
      </div>
      <div class="dashboard-section-body">
        <table class="dashboard-data-table">
          <thead>
            <tr>
              <th>Module</th>
              <th>Status</th>
              <th>Summary</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($operationsTable as $row): ?>
              <tr>
                <td data-label="Module"><strong><?= esc($row['module']) ?></strong></td>
                <td data-label="Status">
                  <span class="dashboard-status-pill <?= esc($statusToneMap[$row['tone']] ?? $statusToneMap['muted']) ?>">
                    <i class="bi bi-dot"></i>
                    <?= esc($row['status']) ?>
                  </span>
                </td>
                <td data-label="Summary"><?= esc($row['summary']) ?></td>
                <td data-label="Action"><a href="<?= esc($row['destination']) ?>"><?= esc($row['destinationLabel']) ?></a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="dashboard-section-card">
    <div class="dashboard-section-head">
      <div>
        <h2 class="dashboard-section-title">Recent activity</h2>
        <p class="dashboard-section-copy">Combined timeline from filing saves, notifications, and GST account changes.</p>
      </div>
    </div>
    <div class="dashboard-section-body">
      <?php if (empty($dashboardActivity)): ?>
        <div class="dashboard-empty">
          <div class="dashboard-empty-icon"><i class="bi bi-clock-history"></i></div>
          <div class="fw-semibold">No recent activity yet</div>
          <div class="mt-1">Start an ITR or GST workflow and the latest steps will be surfaced here.</div>
        </div>
      <?php else: ?>
        <div class="dashboard-timeline">
          <?php foreach ($dashboardActivity as $activity): ?>
            <article class="dashboard-timeline-item">
              <span class="dashboard-timeline-icon" style="background: <?= esc((string) ($activity['color'] ?? '#5b7cfa')) ?>;">
                <i class="bi <?= esc((string) ($activity['icon'] ?? 'bi-clock-history')) ?>"></i>
              </span>
              <div class="dashboard-timeline-card">
                <div class="dashboard-timeline-title"><?= esc((string) ($activity['text'] ?? 'Activity recorded')) ?></div>
                <?php if (! empty($activity['subtext'])): ?>
                  <div class="dashboard-timeline-subtext"><?= esc((string) $activity['subtext']) ?></div>
                <?php endif; ?>
                <?php if (! empty($activity['time'])): ?>
                  <span class="dashboard-timeline-time"><?= esc(date('d M Y, h:i A', strtotime((string) $activity['time']))) ?></span>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>