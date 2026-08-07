<section class="admin-section-head">
  <div><h1 class="h4 mb-1">GST Filings</h1><p class="text-muted-ui mb-0">Track return cycles, filing periods, and operational status.</p></div>
  <a class="btn btn-outline-primary" href="<?= site_url('admin/gst-filings?export=csv') ?>">Export CSV</a>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-5"><label class="form-label">Search</label><input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="GSTIN, period, party, email"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">All</option><?php foreach (['draft', 'submitted', 'filed'] as $option): ?><option value="<?= esc($option) ?>" <?= $filters['status'] === $option ? 'selected' : '' ?>><?= esc(ucfirst($option)) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/gst-filings') ?>">Reset</a></div>
  </form>
</section>

<form id="bulkDeleteForm" method="post" action="<?= site_url('admin/gst-filings/bulk-delete') ?>">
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
        <thead><tr><th style="width: 40px;"><input type="checkbox" class="select-all-checkbox form-check-input"></th><th>Party</th><th>Return Type</th><th>GSTIN</th><th>Period</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
          <?php foreach ($filings as $filing): ?>
            <tr>
              <td><input type="checkbox" name="ids[]" value="<?= $filing['id'] ?>" class="row-checkbox form-check-input"></td>
              <td><div class="fw-semibold"><?= esc($filing['party_name'] ?? '-') ?></div><div class="small text-muted-ui"><?= esc($filing['email'] ?? '-') ?></div></td>
              <td><?= esc($filing['return_type']) ?></td>
              <td><?= esc($filing['gstin']) ?></td>
              <td><?= esc($filing['filing_period']) ?></td>
              <td><span class="badge-soft <?= $filing['status'] === 'filed' ? 'success' : ($filing['status'] === 'submitted' ? 'info' : 'warning') ?>"><?= esc(ucfirst($filing['status'])) ?></span></td>
              <td class="text-end">
                <div class="d-inline-flex gap-2 align-items-center justify-content-end">
                  <form method="post" action="<?= site_url('admin/gst-filings/' . $filing['id'] . '/status') ?>" class="d-inline-flex gap-2 mb-0">
                    <?= csrf_field() ?>
                    <select class="form-select form-select-sm" name="status"><?php foreach (['draft', 'submitted', 'filed'] as $option): ?><option value="<?= esc($option) ?>" <?= $filing['status'] === $option ? 'selected' : '' ?>><?= esc(ucfirst($option)) ?></option><?php endforeach; ?></select>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
                  </form>
                  <form method="post" action="<?= site_url('admin/gst-filings/' . $filing['id'] . '/delete') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Delete GST filing #<?= esc($filing['id']) ?> permanently? This will also delete all associated table records!" type="submit">Delete</button>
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