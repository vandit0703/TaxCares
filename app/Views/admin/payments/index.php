<section class="admin-section-head">
  <div><h1 class="h4 mb-1">Payments & Earnings</h1><p class="text-muted-ui mb-0">Track total revenue and inspect captured Razorpay transactions.</p></div>
</section>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="admin-card" style="background: linear-gradient(135deg, #4f46e5, #4338ca); color: #ffffff; border: 0; box-shadow: 0 10px 25px rgba(79, 70, 229, 0.25);">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85; font-weight: 600; margin-bottom: 6px;">Total Revenue</div>
          <h2 class="h1 mb-0 fw-extrabold" style="letter-spacing: -1px; font-weight: 800;">₹<?= number_format($totalEarnings, 2) ?></h2>
        </div>
        <div style="font-size: 2.2rem; opacity: 0.8;"><i class="bi bi-wallet2"></i></div>
      </div>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="admin-card" style="background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; margin-bottom: 6px;">Successful Transactions</div>
          <h2 class="h1 mb-0 fw-extrabold" style="color: #0f172a; letter-spacing: -1px; font-weight: 800;"><?= esc($totalCount) ?></h2>
        </div>
        <div style="font-size: 2.2rem; color: #10b981; opacity: 0.95;"><i class="bi bi-shield-check"></i></div>
      </div>
    </div>
  </div>
</div>

<section class="admin-table-card">
  <div class="table-responsive">
    <table class="table align-middle table-hover">
      <thead>
        <tr>
          <th>Transaction Date</th>
          <th>Customer</th>
          <th>Filing Details</th>
          <th>Reference IDs</th>
          <th>Amount</th>
          <th>Status</th>
          <th class="text-end">Invoice</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($payments)): ?>
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">No transactions found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($payments as $payment): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark" style="font-size: 0.85rem; font-weight: 600;"><?= date('d M Y', strtotime($payment['created_at'])) ?></div>
                <div class="text-muted-ui small"><?= date('h:i A', strtotime($payment['created_at'])) ?></div>
              </td>
              <td>
                <div class="fw-bold" style="font-size: 0.85rem; color: #1e293b; font-weight: 700;"><?= esc($payment['user_name'] ?? 'User') ?></div>
                <div class="small text-muted-ui" style="font-size: 0.78rem;"><?= esc($payment['user_email'] ?? '-') ?></div>
              </td>
              <td>
                <div style="font-size: 0.85rem; font-weight: 600; color: #334155;">Filing #<?= esc((string)$payment['filing_id']) ?></div>
                <div class="small text-muted-ui" style="font-size: 0.78rem;">
                  AY: <?= esc($payment['assessment_year'] ?? '-') ?> (FY: <?= esc($payment['financial_year'] ?? '-') ?>)
                </div>
              </td>
              <td>
                <div class="small text-secondary" style="font-size: 0.78rem;">
                  <span style="font-weight: 500;">Pay ID:</span> <code class="bg-light px-1 py-0.5 rounded" style="font-size: 0.75rem; word-break: break-all; color: #475569;"><?= esc($payment['razorpay_payment_id'] ?? '-') ?></code>
                </div>
                <div class="small text-secondary mt-1" style="font-size: 0.78rem;">
                  <span style="font-weight: 500;">Order:</span> <code class="bg-light px-1 py-0.5 rounded" style="font-size: 0.75rem; word-break: break-all; color: #475569;"><?= esc($payment['razorpay_order_id'] ?? '-') ?></code>
                </div>
              </td>
              <td>
                <span class="fw-bold text-dark" style="font-size: 0.9rem; font-weight: 700;">₹<?= number_format((float)(($payment['amount_paise'] ?? 0) / 100), 2) ?></span>
              </td>
              <td>
                <span class="badge-soft <?= $payment['payment_status'] === 'captured' ? 'success' : 'warning' ?>">
                  <?= esc(ucfirst($payment['payment_status'] ?? 'pending')) ?>
                </span>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-info" href="<?= site_url('admin/itr-filings/' . (int)$payment['filing_id'] . '/invoice') ?>" target="_blank" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                  <i class="bi bi-receipt"></i> View Receipt
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php if (isset($pager)): ?>
  <div class="mt-3">
    <?= $pager->links() ?>
  </div>
<?php endif; ?>
