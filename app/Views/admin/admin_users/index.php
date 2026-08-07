<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">Admin Users</h1>
    <p class="text-muted-ui mb-0">Dedicated internal accounts with isolated admin sessions and role assignments.</p>
  </div>
  <?php if (admin_can('admin_users.manage')): ?><a class="btn btn-brand" href="<?= site_url('admin/admin-users/create') ?>"><i class="bi bi-plus-circle"></i>Create Admin User</a><?php endif; ?>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-5"><label class="form-label">Search</label><input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Name or email"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">All</option><option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-primary" href="<?= site_url('admin/admin-users?export=csv') ?>">Export CSV</a></div>
  </form>
</section>

<section class="admin-table-card">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Name</th><th>Roles</th><th>Status</th><th>Last Login</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php if ($admins === []): ?>
          <tr><td colspan="5"><div class="admin-empty-state"><i class="bi bi-shield-lock"></i><p class="mt-2 mb-0 text-muted-ui">No admin users found.</p></div></td></tr>
        <?php endif; ?>
        <?php foreach ($admins as $row): ?>
          <tr>
            <td><div class="fw-semibold"><?= esc($row['name']) ?></div><div class="small text-muted-ui"><?= esc($row['email']) ?></div></td>
            <td><?= esc($row['role_names'] ?? 'Unassigned') ?></td>
            <td><span class="badge-soft <?= $row['status'] === 'active' ? 'success' : 'warning' ?>"><?= esc(ucfirst($row['status'])) ?></span></td>
            <td><?= esc($row['last_login_at'] ?? 'Never') ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/admin-users/' . $row['id'] . '/edit') ?>">Edit</a>
                <form method="post" action="<?= site_url('admin/admin-users/' . $row['id'] . '/status') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="status" value="<?= $row['status'] === 'active' ? 'inactive' : 'active' ?>">
                  <button class="btn btn-sm btn-outline-secondary" data-confirm="Change this admin user status?" type="submit"><?= $row['status'] === 'active' ? 'Deactivate' : 'Activate' ?></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php if (isset($pager)): ?><div class="mt-3"><?= $pager->links() ?></div><?php endif; ?>