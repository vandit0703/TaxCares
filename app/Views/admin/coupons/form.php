<section class="admin-form-card">
  <div class="admin-section-head mb-4">
    <div>
      <h1 class="h4 mb-1"><?= $coupon ? 'Edit Coupon' : 'Create Coupon' ?></h1>
      <p class="text-muted-ui mb-0">Configure discount code, percentage, applicability type, and status.</p>
    </div>
    <a class="btn btn-outline-primary" href="<?= site_url('admin/coupons') ?>">Back to Coupons</a>
  </div>

  <form method="post" action="<?= $coupon ? site_url('admin/coupons/' . $coupon['id']) : site_url('admin/coupons') ?>" class="admin-form-grid">
    <?= csrf_field() ?>

    <div>
      <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
      <input class="form-control text-uppercase font-monospace fw-bold" type="text" name="coupon_code" value="<?= esc(old('coupon_code', $coupon['coupon_code'] ?? '')) ?>" placeholder="e.g. SAVE20, TAXOFF10" required maxlength="50">
      <div class="form-text">Unique code that users will enter (auto-converted to uppercase).</div>
    </div>

    <div>
      <label class="form-label">Discount Percentage (%) <span class="text-danger">*</span></label>
      <div class="input-group">
        <input class="form-control" type="number" step="0.01" min="0.01" max="100" name="discount_percentage" value="<?= esc(old('discount_percentage', $coupon['discount_percentage'] ?? '')) ?>" placeholder="e.g. 20.00" required>
        <span class="input-group-text">%</span>
      </div>
      <div class="form-text">Enter percentage value between 0.01 and 100.00.</div>
    </div>

    <div>
      <label class="form-label">Coupon Type <span class="text-danger">*</span></label>
      <select class="form-select" name="coupon_type" required>
        <option value="itr" <?= old('coupon_type', $coupon['coupon_type'] ?? 'itr') === 'itr' ? 'selected' : '' ?>>ITR (Income Tax Return)</option>
        <option value="gstr" <?= old('coupon_type', $coupon['coupon_type'] ?? 'itr') === 'gstr' ? 'selected' : '' ?>>GSTR (GST Return)</option>
      </select>
      <div class="form-text">Select which service flow this coupon applies to.</div>
    </div>

    <div>
      <label class="form-label">Status <span class="text-danger">*</span></label>
      <select class="form-select" name="status" required>
        <option value="active" <?= old('status', $coupon['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= old('status', $coupon['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
      <div class="form-text">Only active coupons can be redeemed.</div>
    </div>

    <div class="full">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" rows="3" placeholder="Enter coupon description, conditions, or internal notes..."><?= esc(old('description', $coupon['description'] ?? '')) ?></textarea>
    </div>

    <div class="full d-flex gap-2 justify-content-end mt-3">
      <a class="btn btn-outline-secondary" href="<?= site_url('admin/coupons') ?>">Cancel</a>
      <button class="btn btn-brand" type="submit"><?= $coupon ? 'Update Coupon' : 'Save Coupon' ?></button>
    </div>
  </form>
</section>
