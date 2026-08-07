<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">GST Registration Inquiry Detail</h1>
    <p class="text-muted-ui mb-0">Detailed view and actions for inquiry #<?= esc($inquiry['id']) ?></p>
  </div>
</section>

<div class="row g-4">
  <!-- Left Column: Details -->
  <div class="col-12 col-lg-8">
    <section class="admin-card mb-4">
      <div class="border-bottom pb-3 mb-4 d-flex justify-content-between align-items-center">
        <h4 class="h5 fw-bold text-slate mb-0">Business Information</h4>
        <span class="badge bg-primary px-3 py-2 rounded-pill text-uppercase">ID #<?= esc($inquiry['id']) ?></span>
      </div>
      
      <div class="row g-3">
        <div class="col-md-6">
          <label class="text-muted small d-block">Firm Name</label>
          <span class="fw-semibold text-dark fs-5"><?= esc($inquiry['firm_name']) ?></span>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block">PAN Number</label>
          <span class="fw-bold text-primary font-monospace"><?= esc($inquiry['pan_number']) ?></span>
        </div>
        <div class="col-12">
          <label class="text-muted small d-block">Address</label>
          <span class="text-slate"><?= nl2br(esc($inquiry['address'])) ?></span>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block">State</label>
          <span class="text-slate"><?= esc($inquiry['state']) ?></span>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block">Nature of Business</label>
          <span class="text-slate"><?= esc($inquiry['nature_of_business']) ?></span>
        </div>
      </div>
    </section>

    <section class="admin-card mb-4">
      <div class="border-bottom pb-3 mb-4">
        <h4 class="h5 fw-bold text-slate mb-0">Contact Information</h4>
      </div>
      
      <div class="row g-3">
        <div class="col-md-6">
          <label class="text-muted small d-block">Mobile Number</label>
          <span class="fw-semibold text-dark"><?= esc($inquiry['mobile']) ?></span>
          <div class="mt-2">
            <a href="https://wa.me/91<?= esc($inquiry['mobile']) ?>" target="_blank" class="btn btn-sm btn-success">
              <i class="bi bi-whatsapp"></i> Chat on WhatsApp
            </a>
          </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block">Email Address</label>
          <span class="fw-semibold text-dark"><?= esc($inquiry['email']) ?></span>
          <div class="mt-2">
            <a href="mailto:<?= esc($inquiry['email']) ?>" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-envelope"></i> Send Email
            </a>
          </div>
        </div>
      </div>
    </section>

    <section class="admin-card">
      <div class="border-bottom pb-3 mb-4">
        <h4 class="h5 fw-bold text-slate mb-0">Uploaded Documents</h4>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Document Type</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $docs = [
              'pan_card' => 'PAN Card',
              'aadhaar_card' => 'Aadhaar Card',
              'passport_photo' => 'Passport Photo',
              'rent_agreement' => 'Rent Agreement',
              'business_proof' => 'Business Proof (Utility/Tax)'
            ];
            foreach ($docs as $key => $label):
            ?>
              <tr>
                <td class="fw-medium text-slate"><?= esc($label) ?></td>
                <td>
                  <?php if ($inquiry[$key] !== null): ?>
                    <span class="badge bg-success-subtle text-success">Uploaded</span>
                  <?php else: ?>
                    <span class="badge bg-light text-muted">Not Provided</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <?php if ($inquiry[$key] !== null): ?>
                    <a href="<?= site_url('admin/gst-registration-inquiries/download/' . $inquiry['id'] . '/' . $key) ?>" class="btn btn-sm btn-primary">
                      <i class="bi bi-download"></i> Download
                    </a>
                  <?php else: ?>
                    <button class="btn btn-sm btn-light" disabled>N/A</button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- Right Column: Status Controls & Metadata -->
  <div class="col-12 col-lg-4">
    <section class="admin-card mb-4">
      <div class="border-bottom pb-3 mb-4">
        <h4 class="h5 fw-bold text-slate mb-0">Status Actions</h4>
      </div>

      <form method="post" action="<?= site_url('admin/gst-registration-inquiries/' . $inquiry['id'] . '/status') ?>" class="mb-4">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label fw-semibold">Inquiry Status</label>
          <select name="status" class="form-select mb-3">
            <?php foreach (['new', 'reviewed', 'contacted', 'closed'] as $opt): ?>
              <option value="<?= esc($opt) ?>" <?= ($inquiry['status'] === $opt) ? 'selected' : '' ?>>
                <?= esc(ucfirst($opt)) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2.5">Update Status</button>
      </form>
    </section>

    <section class="admin-card">
      <div class="border-bottom pb-3 mb-4">
        <h4 class="h5 fw-bold text-slate mb-0">Inquiry Meta</h4>
      </div>
      
      <div class="mb-3">
        <label class="text-muted small d-block">Submitted Time</label>
        <span class="text-dark fw-medium"><?= date('d M Y, h:i A', strtotime($inquiry['created_at'])) ?></span>
      </div>
      <div class="mb-3">
        <label class="text-muted small d-block">Last Updated</label>
        <span class="text-dark fw-medium"><?= date('d M Y, h:i A', strtotime($inquiry['updated_at'])) ?></span>
      </div>
      
      <div class="border-top pt-3 mt-4">
        <form method="post" action="<?= site_url('admin/gst-registration-inquiries/' . $inquiry['id'] . '/delete') ?>" onsubmit="return confirm('Are you sure you want to delete this GST inquiry? This will also delete any uploaded document files!');">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger w-100 py-2.5">
            <i class="bi bi-trash"></i> Delete Inquiry
          </button>
        </form>
      </div>
    </section>
  </div>
</div>
