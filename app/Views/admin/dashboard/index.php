<section class="admin-kpi-grid mb-4">
  <article class="admin-stat-card">
    <div class="admin-stat-label">Admin Accounts</div>
    <div class="admin-stat-value"><?= esc((string) $stats['admins']) ?></div>
    <div class="text-muted-ui small">Dedicated admin identities with separate sessions.</div>
  </article>
  <article class="admin-stat-card">
    <div class="admin-stat-label">Customers</div>
    <div class="admin-stat-value"><?= esc((string) $stats['customers']) ?></div>
    <div class="text-muted-ui small">Registered users in the primary customer table.</div>
  </article>
  <article class="admin-stat-card">
    <div class="admin-stat-label">ITR Filings</div>
    <div class="admin-stat-value"><?= esc((string) $stats['itr_filings']) ?></div>
    <div class="text-muted-ui small">Draft, submitted, and completed filings.</div>
  </article>
  <article class="admin-stat-card">
    <div class="admin-stat-label">Open Inquiries</div>
    <div class="admin-stat-value"><?= esc((string) $systemHealth['pending_inquiries']) ?></div>
    <div class="text-muted-ui small">New leads waiting for review.</div>
  </article>
</section>

<section class="row g-4 mb-4">
  <div class="col-12 col-xl-8">
    <div class="admin-chart-card h-100">
      <div class="admin-section-head">
        <div>
          <h2 class="h5 mb-1">Monthly Growth</h2>
          <p class="text-muted-ui mb-0">Users, ITR filings, and inquiries over the last six months.</p>
        </div>
        <div class="d-flex gap-2 small text-muted-ui">
          <span><i class="bi bi-square-fill text-primary"></i> Users</span>
          <span><i class="bi bi-square-fill text-success"></i> ITR</span>
          <span><i class="bi bi-square-fill text-warning"></i> Inquiries</span>
        </div>
      </div>
      <canvas id="dashboardTrendChart" height="120"></canvas>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="admin-card h-100">
      <h2 class="h5 mb-3">System Health</h2>
      <div class="d-grid gap-3">
        <div class="d-flex justify-content-between align-items-center"><span>Database</span><span class="badge-soft success"><?= esc($systemHealth['database']) ?></span></div>
        <div class="d-flex justify-content-between align-items-center"><span>Draft ITR Filings</span><strong><?= esc((string) $systemHealth['draft_itr']) ?></strong></div>
        <div class="d-flex justify-content-between align-items-center"><span>Draft GST Filings</span><strong><?= esc((string) $systemHealth['draft_gst']) ?></strong></div>
        <div class="d-flex justify-content-between align-items-center"><span>Subscribers</span><strong><?= esc((string) $stats['subscribers']) ?></strong></div>
        <div class="d-flex justify-content-between align-items-center"><span>Notifications Sent</span><strong><?= esc((string) $stats['notifications']) ?></strong></div>
      </div>
    </div>
  </div>
</section>

<section class="row g-4">
  <div class="col-12 col-lg-6">
    <div class="admin-table-card">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <div>
          <h2 class="h5 mb-1">Recent ITR Filings</h2>
          <p class="text-muted-ui small mb-0">Latest customer submissions and drafts.</p>
        </div>
        <a class="btn btn-brand btn-sm" href="<?= site_url('admin/itr-filings') ?>">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Customer</th><th>Year</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($recentItr as $row): ?>
              <tr>
                <td><div class="fw-semibold"><?= esc($row['name'] ?? 'User') ?></div><div class="small text-muted-ui"><?= esc($row['email'] ?? '') ?></div></td>
                <td><?= esc($row['financial_year'] ?? '-') ?></td>
                <td><span class="badge-soft <?= $row['status'] === 'completed' ? 'success' : ($row['status'] === 'submitted' ? 'info' : 'warning') ?>"><?= esc(ucfirst($row['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-6">
    <div class="admin-table-card mb-4">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <div>
          <h2 class="h5 mb-1">Recent GST Filings</h2>
          <p class="text-muted-ui small mb-0">Active GST parties and return periods.</p>
        </div>
        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/gst-filings') ?>">Open Module</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Party</th><th>Period</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($recentGst as $row): ?>
              <tr>
                <td><div class="fw-semibold"><?= esc($row['party_name'] ?? '-') ?></div><div class="small text-muted-ui"><?= esc($row['email'] ?? '') ?></div></td>
                <td><?= esc($row['filing_period'] ?? '-') ?></td>
                <td><span class="badge-soft <?= $row['status'] === 'filed' ? 'success' : ($row['status'] === 'submitted' ? 'info' : 'warning') ?>"><?= esc(ucfirst($row['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="admin-table-card">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <div>
          <h2 class="h5 mb-1">Recent Inquiries</h2>
          <p class="text-muted-ui small mb-0">New business leads entering the platform.</p>
        </div>
        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/inquiries') ?>">Manage</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Lead</th><th>Service</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($recentInquiries as $row): ?>
              <tr>
                <td><div class="fw-semibold"><?= esc($row['full_name']) ?></div><div class="small text-muted-ui"><?= esc($row['email']) ?></div></td>
                <td><?= esc($row['service_interest'] ?? '-') ?></td>
                <td><span class="badge-soft <?= $row['status'] === 'closed' ? 'success' : ($row['status'] === 'new' ? 'warning' : 'info') ?>"><?= esc(ucfirst($row['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  new Chart(document.getElementById('dashboardTrendChart'), {
    type: 'line',
    data: {
      labels: <?= json_encode($chart['labels']) ?>,
      datasets: [
        { label: 'Users', data: <?= json_encode($chart['users']) ?>, borderColor: '#5b7cfa', backgroundColor: 'rgba(91,124,250,.15)', tension: .35, fill: true },
        { label: 'ITR Filings', data: <?= json_encode($chart['itr']) ?>, borderColor: '#11998e', backgroundColor: 'rgba(17,153,142,.12)', tension: .35, fill: true },
        { label: 'Inquiries', data: <?= json_encode($chart['inquiries']) ?>, borderColor: '#f7971e', backgroundColor: 'rgba(247,151,30,.12)', tension: .35, fill: true }
      ]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
  });
</script>