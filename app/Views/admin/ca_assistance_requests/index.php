<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">CA Assistance Requests</h1>
    <p class="text-muted-ui mb-0">Review practice-area requests and record follow-up progress.</p>
  </div>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get" action="<?= site_url('admin/ca-assistance-requests') ?>">
    <div class="col-md-3">
      <label class="form-label fw-semibold" for="caRequestStatus">Status</label>
      <select class="form-select" id="caRequestStatus" name="status">
        <option value="">All statuses</option>
        <?php foreach ($statuses as $status): ?>
          <option value="<?= esc($status, 'attr') ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= esc(ucfirst($status)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label fw-semibold" for="caRequestService">Practice area</label>
      <select class="form-select" id="caRequestService" name="service">
        <option value="">All practice areas</option>
        <?php foreach ($services as $key => $label): ?>
          <option value="<?= esc($key, 'attr') ?>" <?= ($filters['service'] ?? '') === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label fw-semibold" for="caRequestQuery">Search</label>
      <input class="form-control" id="caRequestQuery" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Name, mobile, description">
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-brand" type="submit">Apply</button>
      <a class="btn btn-outline-secondary" href="<?= site_url('admin/ca-assistance-requests') ?>">Reset</a>
    </div>
  </form>
</section>

<section class="admin-table-card">
  <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
    <h2 class="h6 fw-bold mb-0">Submitted requests</h2>
    <span class="badge bg-secondary"><?= count($requests) ?> on this page</span>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>Customer</th>
          <th>Practice area</th>
          <th>Requirement</th>
          <th>Meeting preference</th>
          <th>Follow-up</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($requests === []): ?>
          <tr><td colspan="5" class="text-center py-4 text-secondary">No CA assistance requests found.</td></tr>
        <?php else: ?>
          <?php foreach ($requests as $request): ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= esc($request['customer_name']) ?></div>
                <a href="tel:<?= esc($request['mobile'], 'attr') ?>"><?= esc($request['mobile']) ?></a>
                <div class="small text-muted-ui">#<?= esc((string) $request['id']) ?> · <?= esc(date('d M Y, h:i A', strtotime((string) $request['created_at']))) ?></div>
              </td>
              <td><?= esc($services[$request['service_key']] ?? $request['service_key']) ?></td>
              <td style="min-width:220px; white-space:normal;"><?= nl2br(esc($request['description'])) ?></td>
              <td style="min-width:190px; white-space:normal;">
                <div><?= esc($request['preferred_time']) ?></div>
                <div class="small text-muted-ui"><?= esc($request['availability']) ?></div>
              </td>
              <td style="min-width:260px;">
                <?php if (admin_can('ca_assistance.manage')): ?>
                  <form method="post" action="<?= site_url('admin/ca-assistance-requests/' . (int) $request['id'] . '/update') ?>">
                    <?= csrf_field() ?>
                    <label class="visually-hidden" for="ca-status-<?= (int) $request['id'] ?>">Status</label>
                    <select class="form-select form-select-sm mb-2" id="ca-status-<?= (int) $request['id'] ?>" name="status">
                      <?php foreach ($statuses as $status): ?>
                        <option value="<?= esc($status, 'attr') ?>" <?= $request['status'] === $status ? 'selected' : '' ?>><?= esc(ucfirst($status)) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <label class="visually-hidden" for="ca-notes-<?= (int) $request['id'] ?>">Follow-up notes</label>
                    <textarea class="form-control form-control-sm mb-2" id="ca-notes-<?= (int) $request['id'] ?>" name="admin_notes" rows="2" maxlength="2500" placeholder="Follow-up notes"><?= esc($request['admin_notes'] ?? '') ?></textarea>
                    <button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-check2"></i> Save</button>
                  </form>
                <?php else: ?>
                  <span class="badge text-bg-secondary"><?= esc(ucfirst($request['status'])) ?></span>
                  <?php if (! empty($request['admin_notes'])): ?><div class="small mt-1"><?= esc($request['admin_notes']) ?></div><?php endif; ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if (isset($pager)): ?><div class="p-3 border-top d-flex justify-content-center"><?= $pager->links('ca_assistance') ?></div><?php endif; ?>
</section>