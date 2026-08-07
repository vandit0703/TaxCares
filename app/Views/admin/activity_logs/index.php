<section class="admin-section-head">
  <div><h1 class="h4 mb-1">Activity Logs</h1><p class="text-muted-ui mb-0">Immutable-style operational trail for admin actions across modules.</p></div>
  <a class="btn btn-outline-primary" href="<?= site_url('admin/activity-logs?export=csv') ?>">Export CSV</a>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-4"><label class="form-label">Module</label><input class="form-control" type="text" name="module" value="<?= esc($filters['module']) ?>" placeholder="inquiries, auth, gst"></div>
    <div class="col-md-4"><label class="form-label">Action</label><input class="form-control" type="text" name="action" value="<?= esc($filters['action']) ?>" placeholder="create, update, login"></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/activity-logs') ?>">Reset</a></div>
  </form>
</section>

<section class="admin-table-card">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>When</th><th>Admin</th><th>Module</th><th>Action</th><th>Description</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?= esc($log['created_at'] ?? '-') ?></td>
            <td><?= esc($log['admin_name'] ?? 'System') ?></td>
            <td><?= esc($log['module']) ?></td>
            <td><span class="badge-soft info"><?= esc($log['action']) ?></span></td>
            <td><?= esc($log['description']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php if (isset($pager)): ?><div class="mt-3"><?= $pager->links() ?></div><?php endif; ?>