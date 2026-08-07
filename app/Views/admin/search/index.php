<section class="admin-card">
  <div class="admin-section-head">
    <div>
      <h1 class="h4 mb-1">Global Search</h1>
      <p class="text-muted-ui mb-0">Search across admin accounts, customers, inquiries, and ITR filings.</p>
    </div>
    <form class="admin-search bg-light border w-auto" method="get" action="<?= site_url('admin/search') ?>">
      <i class="bi bi-search text-secondary"></i>
      <input class="text-dark" type="search" name="q" value="<?= esc($query) ?>" placeholder="Try an email, name, FY, or service">
    </form>
  </div>

  <?php foreach ($results as $label => $rows): ?>
    <div class="mb-4">
      <h2 class="h5 text-capitalize mb-3"><?= esc(preg_replace('/([A-Z])/', ' $1', $label)) ?></h2>
      <?php if ($rows === []): ?>
        <div class="admin-empty-state py-3">
          <i class="bi bi-search"></i>
          <p class="mb-0 mt-2 text-muted-ui">No matches in this section.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead><tr><?php foreach (array_keys($rows[0]) as $key): ?><th><?= esc($key) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
              <?php foreach ($rows as $row): ?>
                <tr><?php foreach ($row as $value): ?><td><?= esc(is_scalar($value) ? (string) $value : json_encode($value)) ?></td><?php endforeach; ?></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</section>