<section class="admin-section-head">
  <div><h1 class="h4 mb-1">Newsletter Subscribers</h1><p class="text-muted-ui mb-0">Search, export, and manage current subscription status.</p></div>
  <a class="btn btn-outline-primary" href="<?= site_url('admin/subscribers?export=csv') ?>">Export CSV</a>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-5"><label class="form-label">Search</label><input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Name or email"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">All</option><option value="subscribed" <?= $filters['status'] === 'subscribed' ? 'selected' : '' ?>>Subscribed</option><option value="unsubscribed" <?= $filters['status'] === 'unsubscribed' ? 'selected' : '' ?>>Unsubscribed</option></select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/subscribers') ?>">Reset</a></div>
  </form>
</section>

<section class="admin-table-card">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Subscriber</th><th>Source</th><th>Status</th><th>Subscribed</th><th class="text-end">Action</th></tr></thead>
      <tbody>
        <?php foreach ($subscribers as $subscriber): ?>
          <tr>
            <td><div class="fw-semibold"><?= esc($subscriber['email']) ?></div><div class="small text-muted-ui"><?= esc($subscriber['full_name'] ?? '') ?></div></td>
            <td><div><?= esc($subscriber['source_page'] ?? '-') ?></div><div class="small text-muted-ui"><?= esc($subscriber['source_form'] ?? '-') ?></div></td>
            <td><span class="badge-soft <?= $subscriber['status'] === 'subscribed' ? 'success' : 'warning' ?>"><?= esc(ucfirst($subscriber['status'])) ?></span></td>
            <td><?= esc($subscriber['subscribed_at'] ?? $subscriber['created_at'] ?? '-') ?></td>
            <td class="text-end">
              <form method="post" action="<?= site_url('admin/subscribers/' . $subscriber['id'] . '/status') ?>" class="d-inline-flex gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="<?= $subscriber['status'] === 'subscribed' ? 'unsubscribed' : 'subscribed' ?>">
                <button class="btn btn-sm btn-outline-primary" type="submit"><?= $subscriber['status'] === 'subscribed' ? 'Unsubscribe' : 'Reactivate' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php if (isset($pager)): ?><div class="mt-3"><?= $pager->links() ?></div><?php endif; ?>