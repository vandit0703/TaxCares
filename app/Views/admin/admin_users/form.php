<section class="admin-form-card">
  <div class="admin-section-head">
    <div>
      <h1 class="h4 mb-1"><?= $adminUser ? 'Edit Admin User' : 'Create Admin User' ?></h1>
      <p class="text-muted-ui mb-0">Assign secure access, status, and role memberships.</p>
    </div>
    <a class="btn btn-outline-primary" href="<?= site_url('admin/admin-users') ?>">Back</a>
  </div>

  <form method="post" action="<?= $adminUser ? site_url('admin/admin-users/' . $adminUser['id']) : site_url('admin/admin-users') ?>" class="admin-form-grid">
    <?= csrf_field() ?>
    <div><label class="form-label">Full Name</label><input class="form-control" type="text" name="name" value="<?= esc(old('name', $adminUser['name'] ?? '')) ?>" required></div>
    <div><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= esc(old('email', $adminUser['email'] ?? '')) ?>" required></div>
    <div><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= old('status', $adminUser['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= old('status', $adminUser['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
    <div><label class="form-label"><?= $adminUser ? 'New Password (optional)' : 'Password' ?></label><input class="form-control" type="password" name="password" <?= $adminUser ? '' : 'required' ?>></div>
    <div class="full">
      <label class="form-label">Roles</label>
      <div class="row g-3">
        <?php foreach ($roles as $role): ?>
          <div class="col-md-4">
            <label class="surface-card p-3 d-flex gap-2 align-items-start w-100">
              <input class="form-check-input mt-1" type="checkbox" name="role_ids[]" value="<?= esc((string) $role['id']) ?>" <?= in_array((int) $role['id'], $selectedRoles, true) ? 'checked' : '' ?>>
              <span><span class="fw-semibold d-block"><?= esc($role['name']) ?></span><span class="small text-muted-ui"><?= esc($role['description'] ?? '') ?></span></span>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="full d-flex gap-2 justify-content-end"><button class="btn btn-outline-primary" type="reset">Reset</button><button class="btn btn-brand" type="submit">Save Admin User</button></div>
  </form>
</section>