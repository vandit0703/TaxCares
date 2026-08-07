<?php
$amount = (float)(($payment['amount_paise'] ?? 0) / 100);
$invoiceNo = $payment['receipt_id'] ?? ('INV-' . str_pad($payment['id'], 6, '0', STR_PAD_LEFT));
$paymentDate = date('d F Y, h:i A', strtotime($payment['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Receipt - <?= esc($invoiceNo) ?></title>
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      color: #1e293b;
      background-color: #f8fafc;
      line-height: 1.5;
      padding: 40px 20px;
    }
    .invoice-wrapper {
      max-width: 800px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      border: 1px solid #e2e8f0;
      overflow: hidden;
    }
    .actions-bar {
      max-width: 800px;
      margin: 0 auto 20px auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.15s ease;
      border: 0;
    }
    .btn-outline {
      background: #ffffff;
      color: #475569;
      border: 1px solid #cbd5e1;
    }
    .btn-outline:hover {
      background: #f1f5f9;
      color: #1e293b;
    }
    .btn-brand {
      background: #4f46e5;
      color: #ffffff;
    }
    .btn-brand:hover {
      background: #4338ca;
    }
    
    /* Invoice Layout Styles */
    .invoice-header {
      padding: 40px;
      border-bottom: 2px dashed #f1f5f9;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }
    .brand-section h1 {
      font-size: 1.5rem;
      font-weight: 800;
      color: #4f46e5;
      letter-spacing: -0.5px;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 6px;
    }
    .brand-section p {
      font-size: 0.812rem;
      color: #64748b;
    }
    .invoice-title {
      text-align: right;
    }
    .invoice-title h2 {
      font-size: 1.35rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 6px;
    }
    .status-badge {
      display: inline-block;
      background: #dcfce7;
      color: #15803d;
      font-size: 0.75rem;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 9999px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .invoice-body {
      padding: 40px;
    }
    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      margin-bottom: 40px;
    }
    .info-block h3 {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #64748b;
      margin-bottom: 12px;
      font-weight: 700;
    }
    .info-block p {
      font-size: 0.875rem;
      color: #1e293b;
      margin-bottom: 4px;
    }
    .info-block strong {
      font-weight: 600;
      color: #0f172a;
    }
    
    .details-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 40px;
    }
    .details-table th {
      background: #f8fafc;
      text-align: left;
      font-size: 0.75rem;
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: 0.5px;
      color: #64748b;
      padding: 12px 16px;
      border-bottom: 1px solid #e2e8f0;
    }
    .details-table td {
      padding: 16px;
      font-size: 0.875rem;
      border-bottom: 1px solid #f1f5f9;
      color: #334155;
    }
    .details-table .qty, .details-table .amount {
      text-align: right;
    }
    
    .invoice-summary {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 40px;
    }
    .summary-card {
      width: 320px;
    }
    .summary-row {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      font-size: 0.875rem;
      color: #475569;
    }
    .summary-row.total {
      border-top: 2px solid #e2e8f0;
      padding-top: 12px;
      font-weight: 700;
      font-size: 1.125rem;
      color: #0f172a;
    }
    
    .transaction-panel {
      background: #f8fafc;
      border-radius: 12px;
      padding: 24px;
      border: 1px solid #e2e8f0;
    }
    .transaction-panel h3 {
      font-size: 0.812rem;
      text-transform: uppercase;
      color: #475569;
      margin-bottom: 16px;
      font-weight: 700;
      letter-spacing: 0.5px;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .transaction-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px 30px;
    }
    .tx-item label {
      display: block;
      font-size: 0.75rem;
      color: #64748b;
      margin-bottom: 2px;
    }
    .tx-item value {
      font-size: 0.812rem;
      font-family: monospace;
      color: #0f172a;
      word-break: break-all;
      font-weight: 600;
    }
    
    .invoice-footer {
      padding: 30px 40px;
      border-top: 1px solid #f1f5f9;
      text-align: center;
      color: #94a3b8;
      font-size: 0.75rem;
    }
    .invoice-footer p {
      margin-bottom: 4px;
    }
    
    /* Print media optimization */
    @media print {
      body {
        background: #ffffff;
        padding: 0;
      }
      .actions-bar {
        display: none !important;
      }
      .invoice-wrapper {
        box-shadow: none;
        border: 0;
        max-width: 100%;
      }
      .invoice-header, .invoice-body, .invoice-footer {
        padding: 20px 0;
      }
      .transaction-panel {
        border: 1px solid #cbd5e1;
      }
    }
  </style>
</head>
<body>

  <!-- Actions Bar (Hidden on print) -->
  <div class="actions-bar">
    <a href="<?= esc($backUrl) ?>" class="btn btn-outline">
      <i class="bi bi-arrow-left"></i> Back
    </a>
    <button type="button" class="btn btn-brand" onclick="window.print()">
      <i class="bi bi-printer"></i> Print / Download PDF
    </button>
  </div>

  <!-- Printable Invoice Card -->
  <div class="invoice-wrapper">
    <header class="invoice-header">
      <div class="brand-section">
        <h1><i class="bi bi-shield-check"></i> 1 TaxCares</h1>
        <p>Icare Advisory Services Private Limited</p>
        <p>Email: support@1taxcares.com | Web: 1taxcares.in</p>
      </div>
      <div class="invoice-title">
        <h2>Payment Receipt</h2>
        <p class="status-badge">Successful</p>
      </div>
    </header>
    
    <main class="invoice-body">
      <!-- Billing Info -->
      <section class="info-grid">
        <div class="info-block">
          <h3>Billed To</h3>
          <p><strong><?= esc($user['name'] ?? 'Taxpayer') ?></strong></p>
          <p>Email: <?= esc($user['email']) ?></p>
          <p>Phone: <?= esc($user['phone'] ?? '-') ?></p>
          <?php if (!empty($user['pan'])): ?>
            <p>PAN: <span style="text-transform: uppercase; font-family: monospace; font-weight: 600;"><?= esc($user['pan']) ?></span></p>
          <?php endif; ?>
        </div>
        <div class="info-block" style="text-align: right;">
          <h3>Receipt Information</h3>
          <p>Receipt ID: <strong><?= esc($invoiceNo) ?></strong></p>
          <p>Date: <?= esc($paymentDate) ?></p>
          <p>Linked ITR Filing ID: <strong>#<?= esc((string)$filing['id']) ?></strong></p>
        </div>
      </section>
      
      <!-- Items table -->
      <table class="details-table">
        <thead>
          <tr>
            <th>Description</th>
            <th class="qty">Filing Period</th>
            <th class="amount">Price</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <strong>Income Tax Return Filing</strong>
              <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">Professional preparation & submission assistant</div>
            </td>
            <td class="qty">
              AY: <?= esc($filing['assessment_year'] ?? '-') ?><br>
              <span class="small text-muted-ui" style="font-size: 0.75rem;">(FY: <?= esc($filing['financial_year'] ?? '-') ?>)</span>
            </td>
            <td class="amount">₹<?= number_format($amount, 2) ?></td>
          </tr>
        </tbody>
      </table>
      
      <!-- Total Summary -->
      <section class="invoice-summary">
        <div class="summary-card">
          <div class="summary-row">
            <span>Subtotal</span>
            <span>₹<?= number_format($amount, 2) ?></span>
          </div>
          <div class="summary-row">
            <span>GST (Included)</span>
            <span>₹0.00</span>
          </div>
          <div class="summary-row total">
            <span>Total Paid</span>
            <span>₹<?= number_format($amount, 2) ?></span>
          </div>
        </div>
      </section>
      
      <!-- Transaction details -->
      <section class="transaction-panel">
        <h3><i class="bi bi-credit-card-2-front"></i> Transaction Details</h3>
        <div class="transaction-grid">
          <div class="tx-item">
            <label>Razorpay Payment ID</label>
            <value><?= esc($payment['razorpay_payment_id'] ?? '-') ?></value>
          </div>
          <div class="tx-item">
            <label>Razorpay Order ID</label>
            <value><?= esc($payment['razorpay_order_id'] ?? '-') ?></value>
          </div>
          <div class="tx-item">
            <label>Currency</label>
            <value><?= esc(strtoupper($payment['currency'] ?? 'INR')) ?></value>
          </div>
          <div class="tx-item">
            <label>Status</label>
            <value style="color: #15803d; text-transform: uppercase; font-weight: 700;">Captured</value>
          </div>
        </div>
      </section>
    </main>
    
    <footer class="invoice-footer">
      <p>This is a computer-generated invoice and does not require a physical signature.</p>
      <p>Thank you for choosing 1 TaxCares for your tax filing compliance.</p>
    </footer>
  </div>

</body>
</html>
