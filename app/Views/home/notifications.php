<div class="dashboard-grid">
  <section class="dashboard-section-card">
    <div class="dashboard-section-head">
      <div>
        <h1 class="dashboard-section-title">Notifications</h1>
        <p class="dashboard-section-copy">System alerts, filing updates, and reminders tied to your user account.</p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="dashboard-status-pill <?= ($unreadCount ?? 0) > 0 ? 'dashboard-status-pill--primary' : 'dashboard-status-pill--muted' ?>">
          <i class="bi bi-dot"></i>
          <?= esc((string) ($unreadCount ?? 0)) ?> unread
        </span>
        <?php if (($unreadCount ?? 0) > 0): ?>
          <form method="post" action="<?= site_url('dashboard/notifications/mark-all-read') ?>" data-ajax-form data-mark-all-notifications data-success-message="All notifications marked as read.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-primary btn-sm">Mark all read</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
    <div class="dashboard-section-body">
      <?php if (empty($notifications)): ?>
        <div class="dashboard-empty">
          <div class="dashboard-empty-icon"><i class="bi bi-bell-slash"></i></div>
          <div class="fw-semibold">No notifications yet</div>
          <div class="mt-1">When filings change state or support sends an update, it will appear here.</div>
        </div>
      <?php else: ?>
        <div class="dashboard-list-simple">
          <?php foreach ($notifications as $notification): ?>
            <article class="dashboard-list-card <?= empty($notification['is_read']) ? 'is-unread' : '' ?>" data-notification-item>
              <span class="dashboard-list-dot <?= esc((string) ($notification['type'] ?? 'info')) ?>" <?= empty($notification['is_read']) ? 'data-panel-unread-marker' : '' ?>></span>
              <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                  <div>
                    <div class="dashboard-list-title"><?= esc((string) ($notification['title'] ?? 'Notification')) ?></div>
                    <div class="dashboard-list-copy"><?= esc((string) ($notification['message'] ?? '')) ?></div>
                  </div>
                  <span class="dashboard-status-pill <?= empty($notification['is_read']) ? 'dashboard-status-pill--primary' : 'dashboard-status-pill--muted' ?>">
                    <i class="bi bi-dot"></i>
                    <?= empty($notification['is_read']) ? 'Unread' : 'Read' ?>
                  </span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 mt-2">
                  <span class="dashboard-list-time mb-0"><?= esc(date('d M Y, h:i A', strtotime((string) ($notification['created_at'] ?? 'now')))) ?></span>
                  <?php if (! empty($notification['link'])): ?>
                    <a href="<?= esc($notification['link']) ?>" class="dashboard-section-action">Open linked item</a>
                  <?php endif; ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>