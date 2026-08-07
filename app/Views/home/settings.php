<?php
$accountName = $userRecord['name'] ?? $user['name'] ?? 'User';
$accountEmail = $userRecord['email'] ?? $user['email'] ?? 'Not available';
$profileReady = ! empty($userRecord['phone']) && ! empty($userRecord['pan']);
?>

<div class="dashboard-grid">
  <section class="dashboard-section-card">
    <div class="dashboard-section-head">
      <div>
        <h1 class="dashboard-section-title">Settings</h1>
        <p class="dashboard-section-copy">Current account controls, notification posture, and direct links to the areas that are already supported in this project.</p>
      </div>
      <span class="dashboard-status-pill <?= $profileReady ? 'dashboard-status-pill--success' : 'dashboard-status-pill--warning' ?>">
        <i class="bi bi-dot"></i>
        <?= $profileReady ? 'Profile ready' : 'Complete profile' ?>
      </span>
    </div>
    <div class="dashboard-section-body">
      <div class="dashboard-action-grid">
        <a href="<?= site_url('profile') ?>" class="dashboard-action-card" data-tone="secondary">
          <span class="dashboard-action-icon"><i class="bi bi-person-gear"></i></span>
          <span>
            <span class="dashboard-action-title">Account identity</span>
            <span class="dashboard-action-copy">Review <?= esc($accountName) ?>, PAN, phone, and the account email <?= esc($accountEmail) ?>.</span>
            <span class="dashboard-action-link">Open profile</span>
          </span>
        </a>

        <a href="<?= site_url('notifications') ?>" class="dashboard-action-card" data-tone="primary">
          <span class="dashboard-action-icon"><i class="bi bi-bell"></i></span>
          <span>
            <span class="dashboard-action-title">Notification centre</span>
            <span class="dashboard-action-copy">You currently have <?= esc((string) ($unreadCount ?? 0)) ?> unread account update(s) and reminders.</span>
            <span class="dashboard-action-link">Review notifications</span>
          </span>
        </a>

        <a href="<?= site_url('support') ?>" class="dashboard-action-card" data-tone="warning">
          <span class="dashboard-action-icon"><i class="bi bi-life-preserver"></i></span>
          <span>
            <span class="dashboard-action-title">Support channels</span>
            <span class="dashboard-action-copy">Reach the team through the existing email, WhatsApp, and FAQ support surfaces.</span>
            <span class="dashboard-action-link">Open support</span>
          </span>
        </a>

        <a href="<?= site_url('dashboard') ?>" class="dashboard-action-card" data-tone="success">
          <span class="dashboard-action-icon"><i class="bi bi-speedometer2"></i></span>
          <span>
            <span class="dashboard-action-title">Workspace overview</span>
            <span class="dashboard-action-copy">Return to the dashboard for filing analytics, quick actions, and recent activity.</span>
            <span class="dashboard-action-link">Go to dashboard</span>
          </span>
        </a>
      </div>
    </div>
  </section>

  <section class="dashboard-insight-grid">
    <div class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h2 class="dashboard-section-title">Current safeguards</h2>
          <p class="dashboard-section-copy">Capabilities already enforced by the current application architecture.</p>
        </div>
      </div>
      <div class="dashboard-section-body">
        <div class="dashboard-list-simple">
          <div class="dashboard-list-card">
            <span class="dashboard-list-dot success"></span>
            <div>
              <div class="dashboard-list-title">Authenticated route protection</div>
              <div class="dashboard-list-copy">Dashboard, profile, GST, ITR, notifications, settings, and support routes are guarded by the auth filter.</div>
            </div>
          </div>
          <div class="dashboard-list-card">
            <span class="dashboard-list-dot info"></span>
            <div>
              <div class="dashboard-list-title">Server-side profile validation</div>
              <div class="dashboard-list-copy">Name, phone, and PAN are validated before profile updates are accepted.</div>
            </div>
          </div>
          <div class="dashboard-list-card">
            <span class="dashboard-list-dot warning"></span>
            <div>
              <div class="dashboard-list-title">Notification ownership checks</div>
              <div class="dashboard-list-copy">Read actions are scoped to the signed-in user through ownership-aware model queries.</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h2 class="dashboard-section-title">Recommended next steps</h2>
          <p class="dashboard-section-copy">The highest-value actions available from the current product surface.</p>
        </div>
      </div>
      <div class="dashboard-section-body">
        <div class="dashboard-list-simple">
          <div class="dashboard-list-card">
            <span class="dashboard-list-dot <?= $profileReady ? 'success' : 'warning' ?>"></span>
            <div>
              <div class="dashboard-list-title">Complete profile for filing readiness</div>
              <div class="dashboard-list-copy"><?= $profileReady ? 'Your profile is already ready for filing workflows.' : 'Add both PAN and phone number to avoid downstream friction.' ?></div>
            </div>
          </div>
          <div class="dashboard-list-card">
            <span class="dashboard-list-dot info"></span>
            <div>
              <div class="dashboard-list-title">Stay on top of reminders</div>
              <div class="dashboard-list-copy">Use the notifications centre as the single source of truth for workflow updates.</div>
            </div>
          </div>
          <div class="dashboard-list-card">
            <span class="dashboard-list-dot success"></span>
            <div>
              <div class="dashboard-list-title">Use the dashboard as your operating home</div>
              <div class="dashboard-list-copy">The redesigned workspace consolidates metrics, activity, and quick actions for all existing user modules.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>