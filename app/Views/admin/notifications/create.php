<section class="admin-form-card">
  <div class="admin-section-head">
    <div><h1 class="h4 mb-1">Create Notification</h1><p class="text-muted-ui mb-0">Send a targeted or broadcast message to customers.</p></div>
    <a class="btn btn-outline-primary" href="<?= site_url('admin/notifications') ?>">Back</a>
  </div>

  <form method="post" action="<?= site_url('admin/notifications') ?>" class="admin-form-grid">
    <?= csrf_field() ?>
    <div><label class="form-label">Type</label><select class="form-select" name="type"><option value="info">Info</option><option value="success">Success</option><option value="warning">Warning</option><option value="danger">Danger</option></select></div>
    <div><label class="form-label">Target</label><select class="form-select" name="target"><option value="all">All Customers</option><?php foreach ($users as $user): ?><option value="<?= esc((string) $user['id']) ?>"><?= esc(($user['name'] ?: 'User') . ' • ' . $user['email']) ?></option><?php endforeach; ?></select></div>
    <div class="full"><label class="form-label">Title</label><input class="form-control" type="text" name="title" required></div>
    <div class="full"><label class="form-label">Message</label><textarea class="form-control" rows="4" name="message" required></textarea></div>
    <div class="full"><label class="form-label">Optional Link</label><input class="form-control" type="url" name="link" placeholder="https://..."></div>
    <div class="full d-flex justify-content-end"><button class="btn btn-brand" type="submit">Send Notification</button></div>
  </form>
</section>