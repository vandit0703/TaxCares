<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">Customers</h1>
    <p class="text-muted-ui mb-0">Review registered users and assign business roles for downstream workflows.</p>
  </div>
  <a class="btn btn-outline-primary" href="<?= site_url('admin/users?export=csv') ?>">Export CSV</a>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get">
    <div class="col-md-5"><label class="form-label">Search</label><input class="form-control" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Name, email, phone"></div>
    <div class="col-md-3"><label class="form-label">Verified</label><select class="form-select" name="verified">
        <option value="">All</option>
        <option value="1" <?= $filters['verified'] === '1' ? 'selected' : '' ?>>Verified</option>
        <option value="0" <?= $filters['verified'] === '0' ? 'selected' : '' ?>>Unverified</option>
      </select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit">Apply</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/users') ?>">Reset</a></div>
  </form>
</section>

<form id="bulkDeleteForm" method="post" action="<?= site_url('admin/users/bulk-delete') ?>">
  <?= csrf_field() ?>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <button type="button" id="bulkDeleteBtn" class="btn btn-danger btn-sm d-none" onclick="triggerBulkDelete()">
        <i class="bi bi-trash"></i> Delete Selected (<span id="selectedCount">0</span>)
      </button>
    </div>
  </div>

  <section class="admin-table-card">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th style="width: 40px;"><input type="checkbox" class="select-all-checkbox form-check-input"></th>
            <th>Customer</th>
            <th>Contact</th>
            <th>Verification</th>
            <th>Roles</th>
            <th>Documents</th>
            <th>Email</th>
            <th>WhatsApp</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><input type="checkbox" name="ids[]" value="<?= $user['id'] ?>" class="row-checkbox form-check-input"></td>
              <td>
                <div class="fw-semibold"><?= esc($user['name'] ?? 'Unnamed User') ?></div>
                <div class="small text-muted-ui">PAN: <?= esc($user['pan'] ?? '-') ?></div>
              </td>
              <td>
                <div class="fw-semibold text-truncate" style="max-width: 180px;" title="<?= esc($user['email']) ?>"><?= esc($user['email']) ?></div>
                <div class="small text-muted-ui"><?= esc($user['phone'] ?? '-') ?></div>
              </td>
              <td><span class="badge-soft <?= (int) $user['is_verified'] === 1 ? 'success' : 'warning' ?>"><?= (int) $user['is_verified'] === 1 ? 'Verified' : 'Pending' ?></span></td>
              <td><?= esc($user['role_names'] ?? 'None') ?></td>
              <td>
                <span class="badge text-bg-light border px-2 py-1"><?= (int) ($user['doc_count'] ?? 0) ?> / <?= (int) ($user['document_limit'] ?? 2) ?></span>
                <a href="<?= site_url('admin/users/' . $user['id'] . '/documents') ?>" class="btn btn-sm btn-link text-brand p-0 ms-2 fw-semibold">Manage</a>
              </td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-primary js-email-btn" data-id="<?= $user['id'] ?>" data-email="<?= esc($user['email']) ?>">
                  <i class="bi bi-envelope-paper"></i> Send
                </button>
              </td>
              <td>
                <?php if (!empty($user['phone']) && $user['phone'] !== '-'): ?>
                  <button type="button" class="btn btn-sm btn-outline-success js-whatsapp-btn" data-id="<?= $user['id'] ?>" data-phone="<?= esc($user['phone']) ?>">
                    <i class="bi bi-whatsapp"></i> Chat
                  </button>
                <?php else: ?>
                  <span class="text-muted-ui small">-</span>
                <?php endif; ?>
              </td>
              <!-- <td style="min-width:240px;">
                <form method="post" action="<?= site_url('admin/users/' . $user['id'] . '/roles') ?>" class="d-flex gap-2">
                  <?= csrf_field() ?>
                  <select class="form-select form-select-sm" multiple name="role_ids[]">
                    <?php foreach ($roles as $role): ?>
                      <option value="<?= esc((string) $role['id']) ?>" <?= in_array((int) $role['id'], $assignedRoles[$user['id']] ?? [], true) ? 'selected' : '' ?>><?= esc($role['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
                </form>
              </td> -->
              <td class="text-end">
                <form method="post" action="<?= site_url('admin/users/' . $user['id'] . '/delete') ?>" class="d-inline">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" data-confirm="Delete customer account for <?= esc($user['email']) ?> permanently? This will also delete all of their filings and uploaded documents!" type="submit">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</form>
<?php if (isset($pager)): ?><div class="mt-3"><?= $pager->links() ?></div><?php endif; ?>

<!-- Send Email Modal -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="emailForm" action="" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="emailModalLabel">Send Email to <span id="emailTargetSpan" class="fw-bold"></span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="modalEmailSubject" class="form-label fw-semibold">Subject</label>
            <input type="text" id="modalEmailSubject" name="subject" class="form-control" placeholder="Subject" required>
          </div>
          <div class="mb-3">
            <label for="modalEmailMessage" class="form-label fw-semibold">Message Body</label>
            <textarea id="modalEmailMessage" name="message" class="form-control" rows="5" placeholder="Dear Customer, ..." required></textarea>
          </div>
          <div class="mb-3">
            <label for="modalEmailAttachment" class="form-label fw-semibold">Attachment <span class="text-muted-ui" style="font-size: 0.75rem;">(Optional - Max 10MB)</span></label>
            <input type="file" id="modalEmailAttachment" name="attachment" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-brand">
            <i class="bi bi-send-fill me-1"></i> Send Email
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Send WhatsApp Modal -->
<div class="modal fade" id="whatsappModal" tabindex="-1" aria-labelledby="whatsappModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="whatsappModalLabel">Send WhatsApp to <span id="whatsappTargetSpan" class="fw-bold"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="modalWhatsappMessage" class="form-label fw-semibold">WhatsApp Message</label>
          <textarea id="modalWhatsappMessage" class="form-control" rows="5" placeholder="Hello, this is 1 TaxCares..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="modalBtnSendWhatsapp" class="btn btn-success text-white fw-bold">
          <i class="bi bi-whatsapp me-1"></i> Open Chat
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Email Modal Setup
    const emailModal = new bootstrap.Modal(document.getElementById('emailModal'));
    const emailForm = document.getElementById('emailForm');
    const emailTargetSpan = document.getElementById('emailTargetSpan');
    
    document.querySelectorAll('.js-email-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        const email = btn.getAttribute('data-email');
        emailForm.action = `<?= site_url('admin/users') ?>/${id}/send-email`;
        emailTargetSpan.textContent = email;
        document.getElementById('modalEmailSubject').value = '';
        document.getElementById('modalEmailMessage').value = '';
        document.getElementById('modalEmailAttachment').value = '';
        
        // Reset submit button state
        const submitBtn = emailForm.querySelector('button[type="submit"]');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Send Email';
        }
        
        emailModal.show();
      });
    });

    emailForm.addEventListener('submit', () => {
      const submitBtn = emailForm.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending...';
      }
    });

    // WhatsApp Modal Setup
    const whatsappModal = new bootstrap.Modal(document.getElementById('whatsappModal'));
    const whatsappTargetSpan = document.getElementById('whatsappTargetSpan');
    const modalWhatsappMessage = document.getElementById('modalWhatsappMessage');
    const modalBtnSendWhatsapp = document.getElementById('modalBtnSendWhatsapp');
    let targetPhone = '';

    document.querySelectorAll('.js-whatsapp-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const phone = btn.getAttribute('data-phone');
        if (!phone || phone === '-') {
          alert('This customer does not have a phone number.');
          return;
        }
        targetPhone = phone.replace(/[^0-9]/g, '');
        if (targetPhone.length === 10) {
          targetPhone = '91' + targetPhone;
        }
        whatsappTargetSpan.textContent = phone;
        modalWhatsappMessage.value = 'Hello, this is 1 TaxCares.';
        whatsappModal.show();
      });
    });

    modalBtnSendWhatsapp.addEventListener('click', () => {
      const msg = modalWhatsappMessage.value.trim();
      if (!msg) {
        alert('Please enter a message.');
        return;
      }
      const waUrl = `https://wa.me/${targetPhone}?text=${encodeURIComponent(msg)}`;
      window.open(waUrl, '_blank');
      whatsappModal.hide();
    });
  });
</script>