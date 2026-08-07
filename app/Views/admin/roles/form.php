<section class="admin-form-card">
  <div class="admin-section-head">
    <div><h1 class="h4 mb-1"><?= $role ? 'Edit Role' : 'Create Role' ?></h1><p class="text-muted-ui mb-0">Define the role identity and grant module permissions.</p></div>
    <a class="btn btn-outline-primary" href="<?= site_url('admin/roles') ?>">Back</a>
  </div>

  <form method="post" action="<?= $role ? site_url('admin/roles/' . $role['id']) : site_url('admin/roles') ?>" class="admin-form-grid">
    <?= csrf_field() ?>
    <div><label class="form-label">Role Name</label><input class="form-control" type="text" name="name" value="<?= esc(old('name', $role['name'] ?? '')) ?>" required></div>
    <div><label class="form-label">Slug</label><input class="form-control" type="text" name="slug" value="<?= esc(old('slug', $role['slug'] ?? '')) ?>" required></div>
    <div class="full"><label class="form-label">Description</label><textarea class="form-control" rows="3" name="description"><?= esc(old('description', $role['description'] ?? '')) ?></textarea></div>
    <div class="full">
      <label class="form-label">Permissions</label>
      <?php foreach ($permissions as $module => $items): ?>
        <div class="surface-card p-3 mb-3">
          <h2 class="h6 text-capitalize mb-3"><?= esc(str_replace('_', ' ', $module)) ?></h2>
          <div class="row g-3">
            <?php foreach ($items as $permission): ?>
              <div class="col-md-6 col-xl-4">
                <label class="d-flex gap-2 align-items-start">
                  <input class="form-check-input mt-1" type="checkbox" name="permission_ids[]" value="<?= esc((string) $permission['id']) ?>" <?= in_array((int) $permission['id'], $selectedPermissions, true) ? 'checked' : '' ?>>
                  <span><span class="fw-semibold d-block"><?= esc($permission['name']) ?></span><span class="small text-muted-ui"><?= esc($permission['slug']) ?></span></span>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="full d-flex justify-content-end"><button class="btn btn-brand" type="submit">Save Role</button></div>
  </form>
</section>