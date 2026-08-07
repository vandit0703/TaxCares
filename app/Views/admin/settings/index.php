<section class="admin-section-head">
  <div><h1 class="h4 mb-1">Settings</h1><p class="text-muted-ui mb-0">Operational defaults and security thresholds for the admin experience.</p></div>
</section>

<section class="admin-form-card">
  <form method="post" action="<?= site_url('admin/settings') ?>" class="d-grid gap-4">
    <?= csrf_field() ?>
    <?php foreach ($settings as $group => $rows): ?>
      <div class="surface-card p-3">
        <h2 class="h5 text-capitalize mb-3"><?= esc($group) ?></h2>
        <div class="admin-form-grid">
          <?php foreach ($rows as $row): ?>
            <div>
              <label class="form-label"><?= esc(str_replace('_', ' ', ucfirst($row['setting_key']))) ?></label>
              <?php if ($row['setting_type'] === 'number'): ?>
                <input class="form-control" type="number" name="settings[<?= esc((string) $row['id']) ?>]" value="<?= esc($row['setting_value']) ?>">
              <?php elseif ($row['setting_type'] === 'email'): ?>
                <input class="form-control" type="email" name="settings[<?= esc((string) $row['id']) ?>]" value="<?= esc($row['setting_value']) ?>">
              <?php else: ?>
                <input class="form-control" type="text" name="settings[<?= esc((string) $row['id']) ?>]" value="<?= esc($row['setting_value']) ?>">
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
    <div class="d-flex justify-content-end"><button class="btn btn-brand" type="submit">Save Settings</button></div>
  </form>
</section>