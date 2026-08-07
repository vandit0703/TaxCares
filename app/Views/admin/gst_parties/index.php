<section class="admin-section-head">
  <div><h1 class="h4 mb-1">GST Parties</h1><p class="text-muted-ui mb-0">View GST business entities linked to customer accounts.</p></div>
  <a class="btn btn-outline-primary" href="<?= site_url('admin/gst-parties?export=csv') ?>">Export CSV</a>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-5"><label class="form-label">Search</label><input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Party, GSTIN, email"></div>
    <div class="col-md-3"><label class="form-label">Active</label><select class="form-select" name="active"><option value="">All</option><option value="1" <?= $filters['active'] === '1' ? 'selected' : '' ?>>Active</option><option value="0" <?= $filters['active'] === '0' ? 'selected' : '' ?>>Inactive</option></select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/gst-parties') ?>">Reset</a></div>
  </form>
</section>

<form id="bulkDeleteForm" method="post" action="<?= site_url('admin/gst-parties/bulk-delete') ?>">
  <?= csrf_field() ?>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <button type="button" id="bulkDeleteBtn" class="btn btn-danger btn-sm d-none" onclick="triggerBulkDelete()">
        <i class="bi bi-trash"></i> Delete Selected (<span id="selectedCount">0</span>)
      </button>
    </div>
  </div>

  <section class="admin-table-card">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th style="width: 40px;"><input type="checkbox" class="select-all-checkbox form-check-input"></th><th>Party</th><th>GSTIN</th><th>Customer</th><th>State</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
          <?php foreach ($parties as $party): ?>
            <tr>
              <td><input type="checkbox" name="ids[]" value="<?= $party['id'] ?>" class="row-checkbox form-check-input"></td>
              <td><div class="fw-semibold"><?= esc($party['party_name']) ?></div><div class="small text-muted-ui"><?= esc($party['contact_name'] ?? '') ?></div></td>
              <td><?= esc($party['party_gstin']) ?></td>
              <td><?= esc($party['email'] ?? '-') ?></td>
              <td><?= esc($party['state_code']) ?></td>
              <td><span class="badge-soft <?= (int) $party['is_active'] === 1 ? 'success' : 'warning' ?>"><?= (int) $party['is_active'] === 1 ? 'Active' : 'Inactive' ?></span></td>
              <td class="text-end">
                <div class="d-inline-flex gap-2 justify-content-end">
                  <form method="post" action="<?= site_url('admin/gst-parties/' . $party['id'] . '/status') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="is_active" value="<?= (int) $party['is_active'] === 1 ? '0' : '1' ?>">
                    <button class="btn btn-sm btn-outline-primary" type="submit"><?= (int) $party['is_active'] === 1 ? 'Deactivate' : 'Activate' ?></button>
                  </form>
                  <form method="post" action="<?= site_url('admin/gst-parties/' . $party['id'] . '/delete') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" data-confirm="Delete GST party <?= esc($party['party_name']) ?> permanently? This will also delete all associated filings!" type="submit">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</form>
<?php if (isset($pager)): ?><div class="mt-3"><?= $pager->links() ?></div><?php endif; ?>