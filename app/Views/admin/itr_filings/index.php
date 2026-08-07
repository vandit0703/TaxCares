<section class="admin-section-head">
  <div><h1 class="h4 mb-1">ITR Filings</h1><p class="text-muted-ui mb-0">Inspect filing progress, customer identity, and lifecycle status.</p></div>
  <a class="btn btn-outline-primary" href="<?= site_url('admin/itr-filings?export=csv') ?>">Export CSV</a>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-5"><label class="form-label">Search</label><input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Customer email or FY"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">All</option><?php foreach (['draft', 'submitted', 'completed'] as $option): ?><option value="<?= esc($option) ?>" <?= $filters['status'] === $option ? 'selected' : '' ?>><?= esc(ucfirst($option)) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/itr-filings') ?>">Reset</a></div>
  </form>
</section>

<form id="bulkDeleteForm" method="post" action="<?= site_url('admin/itr-filings/bulk-delete') ?>">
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
        <thead><tr><th style="width: 40px;"><input type="checkbox" class="select-all-checkbox form-check-input"></th><th>Customer</th><th>Financial Year</th><th>Assessment Year</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
          <?php foreach ($filings as $filing): ?>
            <tr>
              <td><input type="checkbox" name="ids[]" value="<?= $filing['id'] ?>" class="row-checkbox form-check-input"></td>
              <td><div class="fw-semibold"><?= esc($filing['name'] ?? 'User') ?></div><div class="small text-muted-ui"><?= esc($filing['email'] ?? '-') ?></div></td>
              <td><?= esc($filing['financial_year'] ?? '-') ?></td>
              <td><?= esc($filing['assessment_year'] ?? '-') ?></td>
              <td><span class="badge-soft <?= $filing['status'] === 'completed' ? 'success' : ($filing['status'] === 'submitted' ? 'info' : 'warning') ?>"><?= esc(ucfirst($filing['status'])) ?></span></td>
              <td class="text-end">
                <div class="d-flex gap-2 justify-content-end">
                  <?php if (in_array($filing['status'], ['submitted', 'completed'], true)): ?>
                    <a class="btn btn-sm btn-outline-success" href="<?= site_url('admin/itr-filings/' . (int) $filing['id'] . '/pdf') ?>" target="_blank" title="Download PDF">
                      <i class="bi bi-file-earmark-pdf"></i> PDF
                    </a>
                    <a class="btn btn-sm btn-outline-info" href="<?= site_url('admin/itr-filings/' . (int) $filing['id'] . '/invoice') ?>" target="_blank" title="View Invoice">
                      <i class="bi bi-receipt"></i> Invoice
                    </a>
                  <?php endif; ?>
                   <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/itr-filings/' . $filing['id']) ?>">Open</a>
                   <form method="post" action="<?= site_url('admin/itr-filings/' . $filing['id'] . '/delete') ?>" class="d-inline">
                     <?= csrf_field() ?>
                     <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Delete ITR filing #<?= esc($filing['id']) ?> permanently?">Delete</button>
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