<section class="admin-section-head">
  <div><h1 class="h4 mb-1">Roles & Permissions</h1><p class="text-muted-ui mb-0">Dynamic RBAC for the admin system with module-level permission mapping.</p></div>
  <?php if (admin_can('roles.manage')): ?><a class="btn btn-brand" href="<?= site_url('admin/roles/create') ?>"><i class="bi bi-plus-circle"></i>Create Role</a><?php endif; ?>
</section>

<section class="row g-4">
  <?php foreach ($roles as $role): ?>
    <div class="col-12 col-md-6 col-xl-4">
      <article class="admin-card h-100">
        <div class="d-flex justify-content-between gap-3 align-items-start mb-3">
          <div>
            <h2 class="h5 mb-1"><?= esc($role['name']) ?></h2>
            <div class="small text-muted-ui"><?= esc($role['slug']) ?></div>
          </div>
          <span class="badge-soft info"><?= esc((string) $role['permission_count']) ?> permissions</span>
        </div>
        <p class="text-muted-ui"><?= esc($role['description'] ?? 'No description.') ?></p>
        <div class="d-flex justify-content-between small text-muted-ui mb-3"><span><?= esc((string) $role['assignment_count']) ?> admins assigned</span><span>ID #<?= esc((string) $role['id']) ?></span></div>
        <div class="d-flex gap-2">
          <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/roles/' . $role['id'] . '/edit') ?>">Edit</a>
          <?php if ($role['slug'] !== 'super_admin'): ?>
            <form method="post" action="<?= site_url('admin/roles/' . $role['id'] . '/delete') ?>">
              <?= csrf_field() ?>
              <button class="btn btn-outline-danger btn-sm" data-confirm="Delete this role?" type="submit">Delete</button>
            </form>
          <?php endif; ?>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
</section>