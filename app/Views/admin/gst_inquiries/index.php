<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">GST Registration Inquiries</h1>
    <p class="text-muted-ui mb-0">Manage and track premium 24-hour and normal GST registration inquiries.</p>
  </div>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get" action="<?= site_url('admin/gst-registration-inquiries') ?>">
    <div class="col-md-3">
      <label class="form-label fw-semibold">Filter by Status</label>
      <select name="status" class="form-select">
        <option value="">All Statuses</option>
        <?php foreach (['new', 'reviewed', 'contacted', 'closed'] as $option): ?>
          <option value="<?= esc($option) ?>" <?= ($status === $option) ? 'selected' : '' ?>>
            <?= esc(ucfirst($option)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label fw-semibold">Search Query</label>
      <input type="text" name="q" value="<?= esc($q ?? '') ?>" class="form-control" placeholder="Search firm, name, email, phone...">
    </div>
    <div class="col-md-5 d-flex gap-2">
      <button class="btn btn-primary px-4" type="submit">Search</button>
      <a class="btn btn-outline-secondary" href="<?= site_url('admin/gst-registration-inquiries') ?>">Reset</a>
    </div>
  </form>
</section>

<section class="admin-table-card">
  <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
    <h2 class="h6 fw-bold mb-0">GST Registration Submissions</h2>
    <span class="badge bg-secondary"><?= count($inquiries) ?> inquiries on this page</span>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th style="width: 80px;">ID</th>
          <th>Firm Details</th>
          <th>PAN & Business</th>
          <th>State</th>
          <th>Status</th>
          <th>Submitted Date</th>
          <th class="text-end" style="width: 150px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($inquiries)): ?>
          <tr>
            <td colspan="7" class="text-center py-4 text-secondary">No GST inquiries found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($inquiries as $inquiry): ?>
            <tr>
              <td><span class="fw-bold">#<?= esc($inquiry['id']) ?></span></td>
              <td>
                <div class="fw-semibold text-dark"><?= esc($inquiry['firm_name']) ?></div>
                <div class="small text-muted"><?= esc($inquiry['email']) ?></div>
                <div class="small text-muted"><?= esc($inquiry['mobile']) ?></div>
              </td>
              <td>
                <div class="small fw-semibold text-slate">PAN: <?= esc($inquiry['pan_number']) ?></div>
                <div class="small text-muted truncate-text" style="max-width: 250px;" title="<?= esc($inquiry['nature_of_business']) ?>">
                  <?= esc($inquiry['nature_of_business']) ?>
                </div>
              </td>
              <td><span class="small text-dark"><?= esc($inquiry['state']) ?></span></td>
              <td>
                <?php
                $statusColors = [
                  'new' => 'bg-danger-subtle text-danger',
                  'reviewed' => 'bg-info-subtle text-info',
                  'contacted' => 'bg-warning-subtle text-warning',
                  'closed' => 'bg-success-subtle text-success',
                ];
                $color = $statusColors[$inquiry['status']] ?? 'bg-secondary';
                ?>
                <span class="badge <?= $color ?> px-2.5 py-1.5 rounded-pill text-uppercase" style="font-size: 0.75rem;">
                  <?= esc($inquiry['status']) ?>
                </span>
              </td>
              <td><span class="small text-muted"><?= date('d M Y, h:i A', strtotime($inquiry['created_at'])) ?></span></td>
              <td class="text-end">
                <div class="d-flex gap-1 justify-content-end">
                  <a href="<?= site_url('admin/gst-registration-inquiries/' . $inquiry['id']) ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye"></i> View
                  </a>
                  <form method="post" action="<?= site_url('admin/gst-registration-inquiries/' . $inquiry['id'] . '/delete') ?>" onsubmit="return confirm('Are you sure you want to delete this GST inquiry?');" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if (!empty($pager)): ?>
    <div class="p-3 border-top d-flex justify-content-center">
      <?= $pager->links('gst_inquiries') ?>
    </div>
  <?php endif; ?>
</section>
