<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">Coupons & Discounts</h1>
    <p class="text-muted-ui mb-0">Manage discount coupon codes, percentages, type (ITR / GSTR), and active status.</p>
  </div>
  <?php if (admin_can('coupons.manage')): ?>
    <a class="btn btn-brand" href="<?= site_url('admin/coupons/create') ?>"><i class="bi bi-plus-circle"></i>Create Coupon</a>
  <?php endif; ?>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-4">
      <label class="form-label">Search</label>
      <input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Coupon code or description">
    </div>
    <div class="col-md-3">
      <label class="form-label">Type</label>
      <select class="form-select" name="type">
        <option value="">All Types</option>
        <option value="itr" <?= $filters['type'] === 'itr' ? 'selected' : '' ?>>ITR</option>
        <option value="gstr" <?= $filters['type'] === 'gstr' ? 'selected' : '' ?>>GSTR</option>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select class="form-select" name="status">
        <option value="">All Statuses</option>
        <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-brand w-100" type="submit">Filter</button>
      <a class="btn btn-outline-primary" href="<?= site_url('admin/coupons?export=csv&' . http_build_query($filters)) ?>" title="Export CSV"><i class="bi bi-download"></i></a>
    </div>
  </form>
</section>

<section class="admin-table-card">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Coupon Code</th>
          <th>Discount</th>
          <th>Type</th>
          <th>Status</th>
          <th>Description</th>
          <th>Created At</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($coupons === []): ?>
          <tr>
            <td colspan="7">
              <div class="admin-empty-state">
                <i class="bi bi-ticket-perforated fs-1 text-muted"></i>
                <p class="mt-2 mb-0 text-muted-ui">No coupons found.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
        <?php foreach ($coupons as $row): ?>
          <tr>
            <td>
              <span class="badge text-bg-light border px-2 py-1 fs-6 font-monospace fw-bold text-dark">
                <?= esc($row['coupon_code']) ?>
              </span>
            </td>
            <td>
              <span class="fw-bold text-success fs-6">
                <?= esc(number_format((float) $row['discount_percentage'], 2)) ?>% OFF
              </span>
            </td>
            <td>
              <span class="badge-soft <?= $row['coupon_type'] === 'itr' ? 'info' : 'primary' ?>">
                <?= esc(strtoupper($row['coupon_type'])) ?>
              </span>
            </td>
            <td>
              <span class="badge-soft <?= $row['status'] === 'active' ? 'success' : 'warning' ?>">
                <?= esc(ucfirst($row['status'])) ?>
              </span>
            </td>
            <td class="text-wrap max-w-300">
              <span class="small text-muted-ui">
                <?= esc($row['description'] ?: 'No description.') ?>
              </span>
            </td>
            <td>
              <span class="small text-muted-ui">
                <?= esc($row['created_at'] ?? '-') ?>
              </span>
            </td>
            <td class="text-end">
              <?php if (admin_can('coupons.manage')): ?>
                <div class="d-inline-flex gap-2">
                  <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/coupons/' . $row['id'] . '/edit') ?>">Edit</a>
                  <form method="post" action="<?= site_url('admin/coupons/' . $row['id'] . '/status') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="<?= $row['status'] === 'active' ? 'inactive' : 'active' ?>">
                    <button class="btn btn-sm btn-outline-secondary" data-confirm="Change status for coupon <?= esc($row['coupon_code']) ?>?" type="submit">
                      <?= $row['status'] === 'active' ? 'Deactivate' : 'Activate' ?>
                    </button>
                  </form>
                  <form method="post" action="<?= site_url('admin/coupons/' . $row['id'] . '/delete') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" data-confirm="Delete coupon <?= esc($row['coupon_code']) ?> permanently?" type="submit">
                      Delete
                    </button>
                  </form>
                </div>
              <?php else: ?>
                <span class="small text-muted">-</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php if (isset($pager)): ?>
  <div class="mt-3"><?= $pager->links() ?></div>
<?php endif; ?>
