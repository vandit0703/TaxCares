<section class="admin-section-head">
  <div><h1 class="h4 mb-1">Notifications</h1><p class="text-muted-ui mb-0">Review sent notifications and broadcast new messages to customers.</p></div>
  <?php if (admin_can('notifications.manage')): ?><a class="btn btn-brand" href="<?= site_url('admin/notifications/create') ?>"><i class="bi bi-send"></i>Create Notification</a><?php endif; ?>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-5"><label class="form-label">Search</label><input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Title, message, email"></div>
    <div class="col-md-3"><label class="form-label">Type</label><select class="form-select" name="type"><option value="">All</option><?php foreach (['info', 'success', 'warning', 'danger'] as $option): ?><option value="<?= esc($option) ?>" <?= $filters['type'] === $option ? 'selected' : '' ?>><?= esc(ucfirst($option)) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/notifications') ?>">Reset</a></div>
  </form>
</section>

<section class="admin-table-card">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Notification</th><th>Recipient</th><th>Type</th><th>Read State</th><th>Created</th></tr></thead>
      <tbody>
        <?php foreach ($notifications as $notification): ?>
          <tr>
            <td><div class="fw-semibold"><?= esc($notification['title']) ?></div><div class="small text-muted-ui"><?= esc($notification['message']) ?></div></td>
            <td><div><?= esc($notification['name'] ?? 'User') ?></div><div class="small text-muted-ui"><?= esc($notification['email'] ?? '-') ?></div></td>
            <td><span class="badge-soft <?= esc($notification['type']) ?>"><?= esc(ucfirst($notification['type'])) ?></span></td>
            <td><?= ! empty($notification['is_read']) ? 'Read' : 'Unread' ?></td>
            <td><?= esc($notification['created_at'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php if (isset($pager)): ?><div class="mt-3"><?= $pager->links() ?></div><?php endif; ?>