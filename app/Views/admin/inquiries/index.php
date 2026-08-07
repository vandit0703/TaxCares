<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">Inquiry Inbox</h1>
    <p class="text-muted-ui mb-0">Track and respond to website lead inquiries and callback requests.</p>
  </div>
</section>

<section class="admin-card mb-4">
  <form class="row g-3 align-items-end" method="get" action="<?= site_url('admin/inquiries') ?>">
    <div class="col-md-4">
      <label class="form-label fw-semibold">Filter by Status</label>
      <select name="status" class="form-select">
        <option value="">All Statuses</option>
        <?php foreach (['new', 'reviewed', 'contacted', 'callback', 'closed'] as $option): ?>
          <option value="<?= esc($option) ?>" <?= ($status === $option) ? 'selected' : '' ?>>
            <?= esc($option === 'callback' ? 'Call Back' : ucfirst($option)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-8 d-flex justify-content-between align-items-end flex-wrap gap-2">
      <div class="d-flex gap-2">
        <button class="btn btn-brand btn-primary" type="submit">Filter</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/inquiries') ?>">Reset</a>
      </div>
      <div>
        <a class="btn btn-success" href="<?= site_url('admin/inquiries/export' . ($status !== '' ? '?status=' . esc($status) : '')) ?>">
          <i class="bi bi-file-earmark-excel me-1"></i> Export to Excel
        </a>
      </div>
    </div>
  </form>
</section>

<form id="bulkDeleteForm" method="post" action="<?= site_url('admin/inquiries/bulk-delete') ?>">
  <?= csrf_field() ?>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <button type="button" id="bulkDeleteBtn" class="btn btn-danger btn-sm d-none" onclick="triggerBulkDelete()">
        <i class="bi bi-trash"></i> Delete Selected (<span id="selectedCount">0</span>)
      </button>
    </div>
  </div>

  <section class="admin-table-card">
    <div class="p-3 border-bottom">
      <h2 class="h6 fw-bold mb-0">Lead Inquiries & Callback Requests</h2>
    </div>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th style="width: 40px;"><input type="checkbox" class="select-all-checkbox form-check-input"></th>
            <th style="width: 250px; min-width: 250px;">Lead Details</th>
            <th style="width: 220px; min-width: 220px;">Service Interest & Notes</th>
            <th style="width: 170px; min-width: 170px;">ITR Credentials</th>
            <th style="width: 130px; min-width: 130px;">Status</th>
            <th style="width: 150px; min-width: 150px;">Assigned To</th>
            <th style="width: 100px; min-width: 100px;">Created At</th>
            <th style="width: 100px; min-width: 100px;">Email</th>
            <th style="width: 100px; min-width: 100px;">WhatsApp</th>
            <th class="text-end" style="width: 130px; min-width: 130px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($inquiries)): ?>
            <tr>
              <td colspan="10" class="text-center py-4 text-secondary">No inquiries found.</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($inquiries as $inquiry): ?>
            <tr>
              <td><input type="checkbox" name="ids[]" value="<?= $inquiry['id'] ?>" class="row-checkbox form-check-input"></td>
              <td>
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="fw-semibold text-dark"><?= esc($inquiry['full_name']) ?></span>
                </div>
                <div class="small text-muted-ui mb-1"><?= esc($inquiry['email']) ?></div>
                <div class="small text-muted-ui mb-2"><?= esc($inquiry['mobile'] ?? '-') ?></div>

                <?php if (!empty($inquiry['message'])): ?>
                  <?php $hasLongMessage = mb_strlen($inquiry['message']) > 120 || substr_count($inquiry['message'], "\n") >= 3; ?>
                  <div class="small mt-2 p-2 bg-light rounded text-body-secondary" style="max-width:320px; font-size:0.75rem; border-left: 3px solid #ffc107;">
                    <div class="inquiry-message-text <?= $hasLongMessage ? 'truncate-message' : '' ?>" style="white-space: pre-wrap; transition: max-height 0.25s ease;"><?= esc($inquiry['message']) ?></div>
                    <?php if ($hasLongMessage): ?>
                      <a href="#" class="read-more-link d-inline-block mt-1 fw-bold text-decoration-none" onclick="toggleReadMore(this); return false;" style="font-size:0.7rem; color:#2563eb;">Read More</a>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-semibold text-primary mb-1"><?= esc($inquiry['service_interest'] ?? '-') ?></div>
                <?php if (!empty($inquiry['company_name'])): ?>
                  <div class="small text-muted-ui">Entity: <?= esc($inquiry['company_name']) ?></div>
                <?php endif; ?>
                <?php if (!empty($inquiry['state'])): ?>
                  <div class="small text-muted-ui">State: <?= esc($inquiry['state']) ?></div>
                <?php endif; ?>

                <?php if ($inquiry['status'] === 'callback'): ?>
                  <div class="mt-1">
                    <?php if ($inquiry['callback_answered']): ?>
                      <span class="badge bg-success text-white" style="font-size:0.7rem;"><i class="bi bi-telephone-inbound-fill me-1"></i>Answered</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark" style="font-size:0.7rem;"><i class="bi bi-telephone-outbound me-1"></i>Pending</span>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>

                <?php if (!empty($inquiry['callback_answer'])): ?>
                  <div class="small p-2 bg-light border rounded text-secondary mt-2" style="font-size:0.72rem; max-width: 100%; max-height: 80px; overflow-y: auto; white-space: pre-wrap; border-left: 3px solid #198754 !important;"><strong>Callback:</strong> <?= esc($inquiry['callback_answer']) ?></div>
                <?php endif; ?>
                <?php if (!empty($inquiry['admin_notes'])): ?>
                  <div class="small p-2 bg-light border rounded text-secondary mt-2" style="font-size:0.72rem; max-width: 100%; max-height: 80px; overflow-y: auto; white-space: pre-wrap;"><strong>Admin Notes:</strong> <?= esc($inquiry['admin_notes']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div class="mb-1">
                  <input type="text" class="form-control form-control-sm js-row-itr-username"
                    data-id="<?= $inquiry['id'] ?>"
                    value="<?= esc($inquiry['itr_username'] ?? '') ?>"
                    placeholder="Username..."
                    style="min-width: 120px; font-family: monospace; font-size: 0.8rem;"
                    title="ITR Username">
                </div>
                <div>
                  <input type="text" class="form-control form-control-sm js-row-itr-password"
                    data-id="<?= $inquiry['id'] ?>"
                    value="<?= esc($inquiry['itr_password'] ?? '') ?>"
                    placeholder="Password..."
                    style="min-width: 120px; font-family: monospace; font-size: 0.8rem;"
                    title="ITR Password">
                </div>

                <button type="button" class="btn btn-sm btn-success text-white mt-3 me-1 js-save-row-btn" data-id="<?= $inquiry['id'] ?>" title="Save this row">
                  <i class="bi bi-check-circle"></i> Save
                </button>
              </td>
              <td>
                <select class="form-select form-select-sm js-row-status"
                  data-id="<?= $inquiry['id'] ?>"
                  style="min-width: 110px; font-size: 0.8rem; font-weight: 500;">
                  <?php foreach (['new', 'reviewed', 'contacted', 'callback', 'closed'] as $opt): ?>
                    <option value="<?= esc($opt) ?>" <?= ($inquiry['status'] === $opt) ? 'selected' : '' ?>>
                      <?= esc($opt === 'callback' ? 'Call Back' : ucfirst($opt)) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td>
                <select class="form-select form-select-sm js-row-assigned-to"
                  data-id="<?= $inquiry['id'] ?>"
                  style="min-width: 130px; font-size: 0.8rem;">
                  <option value="">-- Unassigned --</option>
                  <?php if (!empty($adminUsers)): ?>
                    <?php foreach ($adminUsers as $admin): ?>
                      <option value="<?= esc($admin['id']) ?>" <?= ($inquiry['assigned_to'] == $admin['id']) ? 'selected' : '' ?>>
                        <?= esc($admin['name']) ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </td>
              <td>
                <div class="small text-dark fw-bold"><?= esc(date('d M', strtotime($inquiry['created_at']))) ?></div>
                <?php if (!empty($inquiry['updater_name'])): ?>
                  <div class="small text-muted-ui" style="font-size:0.7rem;">By: <?= esc($inquiry['updater_name']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-primary js-email-btn" data-id="<?= $inquiry['id'] ?>" data-email="<?= esc($inquiry['email']) ?>">
                  <i class="bi bi-envelope-paper"></i> Send
                </button>
              </td>
              <td>
                <?php if (!empty($inquiry['mobile']) && $inquiry['mobile'] !== '-'): ?>
                  <button type="button" class="btn btn-sm btn-outline-success js-whatsapp-btn" data-id="<?= $inquiry['id'] ?>" data-phone="<?= esc($inquiry['mobile']) ?>">
                    <i class="bi bi-whatsapp"></i> Chat
                  </button>
                <?php else: ?>
                  <span class="text-muted-ui small">-</span>
                <?php endif; ?>
              </td>
              <td class="text-end">

                <button type="button" class="btn btn-sm btn-outline-primary me-1"
                  onclick='openEditModal(<?= json_encode([
                                            'id' => $inquiry['id'],
                                            'full_name' => $inquiry['full_name'],
                                            'email' => $inquiry['email'],
                                            'mobile' => $inquiry['mobile'] ?? '',
                                            'status' => $inquiry['status'],
                                            'callback_answered' => $inquiry['callback_answered'],
                                            'callback_answer' => $inquiry['callback_answer'] ?? '',
                                            'assigned_to' => $inquiry['assigned_to'] ?? '',
                                            'itr_username' => $inquiry['itr_username'] ?? '',
                                            'itr_password' => $inquiry['itr_password'] ?? '',
                                            'admin_notes' => $inquiry['admin_notes'] ?? ''
                                          ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  <i class="bi bi-pencil-square"></i> Edit
                </button>
                <form method="post" action="<?= site_url('admin/inquiries/' . $inquiry['id'] . '/delete') ?>" class="d-inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Delete inquiry from <?= esc($inquiry['full_name']) ?> permanently?">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</form>

<?php if (isset($pager)): ?>
  <div class="mt-3 mb-5">
    <?= $pager->links('inquiries') ?>
  </div>
<?php endif; ?>

<section class="admin-table-card">
  <div class="p-3 border-bottom">
    <h2 class="h6 fw-bold mb-0">Newsletter Subscribers</h2>
  </div>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Subscriber Email</th>
          <th>Status</th>
          <th>Source Form</th>
          <th>Subscribed At</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($subscribers === []): ?>
          <tr>
            <td colspan="4" class="text-center py-4 text-secondary">No subscribers found.</td>
          </tr>
        <?php endif; ?>
        <?php foreach ($subscribers as $subscriber): ?>
          <tr>
            <td>
              <div class="fw-semibold text-dark"><?= esc($subscriber['email']) ?></div>
              <?php if (!empty($subscriber['full_name'])): ?>
                <div class="small text-muted-ui"><?= esc($subscriber['full_name']) ?></div>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge bg-success text-white"><?= esc(ucfirst($subscriber['status'])) ?></span>
            </td>
            <td>
              <div class="small text-dark"><?= esc($subscriber['source_page'] ?? '-') ?></div>
              <div class="small text-muted-ui"><?= esc($subscriber['source_form'] ?? '-') ?></div>
            </td>
            <td class="small text-dark">
              <?= esc(date('d M Y, h:i A', strtotime($subscriber['subscribed_at'] ?? $subscriber['created_at']))) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Edit Inquiry Modal -->
<div class="modal fade" id="editInquiryModal" tabindex="-1" aria-labelledby="editInquiryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold text-dark" id="editInquiryModalLabel">Update Inquiry & Assignment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editInquiryForm" method="post" action="">
        <?= csrf_field() ?>
        <div class="modal-body pt-3">

          <div class="mb-3 bg-light p-3 rounded" style="font-size: 0.85rem;">
            <div class="fw-bold text-secondary mb-1">Lead: <span id="modalLeadName" class="text-dark"></span></div>
            <div class="mb-1">Email: <span id="modalLeadEmail" class="text-dark"></span></div>
            <div>Phone: <span id="modalLeadPhone" class="text-dark"></span></div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Status</label>
              <select name="status" id="modalStatus" class="form-select">
                <option value="new">New</option>
                <option value="callback">Call Back</option>
                <option value="reviewed">Reviewed</option>
                <option value="contacted">Contacted</option>
                <option value="closed">Closed</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Assign To</label>
              <select name="assigned_to" id="modalAssignedTo" class="form-select">
                <option value="">-- Unassigned --</option>
                <?php if (!empty($adminUsers)): ?>
                  <?php foreach ($adminUsers as $admin): ?>
                    <option value="<?= esc($admin['id']) ?>"><?= esc($admin['name']) ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
          </div>

          <div class="mb-3" id="callbackAnswerSection">
            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Callback Answer / Notes</label>
            <textarea name="callback_answer" id="modalCallbackAnswer" class="form-control" rows="2" placeholder="What was discussed during the callback..."></textarea>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">ITR Username</label>
              <input type="text" name="itr_username" id="modalItrUsername" class="form-control" placeholder="ITR login id...">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">ITR Password</label>
              <div class="input-group">
                <input type="password" name="itr_password" id="modalItrPassword" class="form-control" placeholder="ITR login pass...">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility()"><i class="bi bi-eye" id="togglePassIcon"></i></button>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Admin Notes</label>
            <textarea name="admin_notes" id="modalAdminNotes" class="form-control" rows="3" placeholder="Enter follow-up notes..."></textarea>
          </div>

        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary px-4">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  .truncate-message {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-height: 4.5em;
  }

  .badge {
    padding: 0.35em 0.65em;
    font-size: 0.75em;
    font-weight: 600;
    border-radius: 0.25rem;
  }

  .inline-edit-input,
  .inline-edit-select {
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, background-color 0.3s ease;
  }

  .inline-edit-success {
    border-color: #198754 !important;
    background-color: #d1e7dd !important;
    box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25) !important;
  }

  .inline-edit-error {
    border-color: #dc3545 !important;
    background-color: #f8d7da !important;
    box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25) !important;
  }
</style>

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
  let editModalObj = null;
  let csrfTokenName = '<?= csrf_token() ?>';
  let csrfHash = '<?= csrf_hash() ?>';

  function getCsrfHash() {
    const input = document.querySelector('input[name="' + csrfTokenName + '"]');
    return input ? input.value : csrfHash;
  }

  function openEditModal(inq) {
    if (!editModalObj) {
      editModalObj = new bootstrap.Modal(document.getElementById('editInquiryModal'));
    }

    document.getElementById('modalLeadName').textContent = inq.full_name;
    document.getElementById('modalLeadEmail').textContent = inq.email;
    document.getElementById('modalLeadPhone').textContent = inq.mobile || '-';

    document.getElementById('modalStatus').value = inq.status;
    document.getElementById('modalCallbackAnswer').value = inq.callback_answer || '';
    document.getElementById('modalAssignedTo').value = inq.assigned_to || '';
    document.getElementById('modalItrUsername').value = inq.itr_username || '';
    document.getElementById('modalItrPassword').value = inq.itr_password || '';
    document.getElementById('modalAdminNotes').value = inq.admin_notes || '';

    const form = document.getElementById('editInquiryForm');
    form.action = '<?= site_url('admin/inquiries/') ?>' + inq.id + '/update';

    // Reset password visibility
    const passInput = document.getElementById('modalItrPassword');
    passInput.type = 'password';
    document.getElementById('togglePassIcon').className = 'bi bi-eye';

    editModalObj.show();
  }

  function togglePasswordVisibility() {
    const passInput = document.getElementById('modalItrPassword');
    const icon = document.getElementById('togglePassIcon');
    if (passInput.type === 'password') {
      passInput.type = 'text';
      icon.className = 'bi bi-eye-slash';
    } else {
      passInput.type = 'password';
      icon.className = 'bi bi-eye';
    }
  }

  function toggleReadMore(link) {
    const textDiv = link.previousElementSibling;
    if (textDiv.classList.contains('truncate-message')) {
      textDiv.classList.remove('truncate-message');
      textDiv.style.maxHeight = 'none';
      link.innerText = 'Read Less';
    } else {
      textDiv.classList.add('truncate-message');
      textDiv.style.maxHeight = '4.5em';
      link.innerText = 'Read More';
    }
  }

  function showInlineFeedback(element, success) {
    const tempClass = success ? 'inline-edit-success' : 'inline-edit-error';
    element.classList.add(tempClass);
    setTimeout(() => {
      element.classList.remove(tempClass);
    }, 1500);
  }

  function handleInlineUpdate(element) {
    const id = element.getAttribute('data-id');
    const field = element.getAttribute('data-field');
    const value = element.value;

    const currentHash = getCsrfHash();
    const formData = new FormData();
    formData.append(csrfTokenName, currentHash);
    formData.append('field', field);
    formData.append('value', value);

    fetch('<?= site_url('admin/inquiries/') ?>' + id + '/inline-update', {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': currentHash
        }
      })
      .then(response => {
        if (!response.ok) {
          throw new Error('Network response was not ok');
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          // Update CSRF token for subsequent requests
          csrfHash = data.csrf_hash;
          document.querySelectorAll('input[name="' + csrfTokenName + '"]').forEach(input => {
            input.value = csrfHash;
          });
          showInlineFeedback(element, true);
        } else {
          showInlineFeedback(element, false);
          Swal.fire({
            title: 'Error',
            text: data.message || 'Could not save changes.',
            icon: 'error',
            timer: 2000,
            showConfirmButton: false
          });
        }
      })
      .catch(error => {
        console.error('Error updating inquiry:', error);
        showInlineFeedback(element, false);
        Swal.fire({
          title: 'Error',
          text: 'A network error occurred. Please try again.',
          icon: 'error',
          timer: 2000,
          showConfirmButton: false
        });
      });
  }

  document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.querySelector('.select-all-checkbox');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const bulkBtn = document.getElementById('bulkDeleteBtn');
    const countSpan = document.getElementById('selectedCount');

    if (selectAll) {
      selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBulkButton();
      });
    }

    checkboxes.forEach(cb => {
      cb.addEventListener('change', updateBulkButton);
    });

    function updateBulkButton() {
      const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
      if (checkedCount > 0) {
        bulkBtn.classList.remove('d-none');
        countSpan.textContent = checkedCount;
      } else {
        bulkBtn.classList.add('d-none');
      }
    }

    // Bind save row button handler
    document.querySelectorAll('.js-save-row-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const itrUsername = document.querySelector(`.js-row-itr-username[data-id="${id}"]`).value;
        const itrPassword = document.querySelector(`.js-row-itr-password[data-id="${id}"]`).value;
        const status = document.querySelector(`.js-row-status[data-id="${id}"]`).value;
        const assignedTo = document.querySelector(`.js-row-assigned-to[data-id="${id}"]`).value;

        const currentHash = getCsrfHash();
        const formData = new FormData();
        formData.append(csrfTokenName, currentHash);
        formData.append('status', status);
        formData.append('assigned_to', assignedTo);
        formData.append('itr_username', itrUsername);
        formData.append('itr_password', itrPassword);

        // Disable button and show spinner
        const originalHtml = this.innerHTML;
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

        fetch('<?= site_url('admin/inquiries/') ?>' + id + '/save-row', {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': currentHash
            }
          })
          .then(response => {
            if (!response.ok) {
              throw new Error('Network response was not ok');
            }
            return response.json();
          })
          .then(data => {
            // Re-enable button
            this.disabled = false;
            this.innerHTML = originalHtml;

            if (data.success) {
              csrfHash = data.csrf_hash;
              document.querySelectorAll('input[name="' + csrfTokenName + '"]').forEach(input => {
                input.value = csrfHash;
              });

              Swal.fire({
                title: 'Saved!',
                text: 'Inquiry details saved successfully.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
              }).then(() => {
                location.reload(); // Refresh the page
              });
            } else {
              Swal.fire({
                title: 'Error',
                text: data.message || 'Could not save changes.',
                icon: 'error',
                timer: 2000,
                showConfirmButton: false
              });
            }
          })
          .catch(error => {
            this.disabled = false;
            this.innerHTML = originalHtml;
            console.error('Error saving inquiry:', error);
            Swal.fire({
              title: 'Error',
              text: 'A network error occurred. Please try again.',
              icon: 'error',
              timer: 2000,
              showConfirmButton: false
            });
          });
      });
    });

    // Email Modal Setup
    const emailModal = new bootstrap.Modal(document.getElementById('emailModal'));
    const emailForm = document.getElementById('emailForm');
    const emailTargetSpan = document.getElementById('emailTargetSpan');

    document.querySelectorAll('.js-email-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        const email = btn.getAttribute('data-email');
        emailForm.action = `<?= site_url('admin/inquiries') ?>/${id}/send-email`;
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

  function triggerBulkDelete() {
    const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
    if (checkedCount === 0) return;
    if (confirm(`Delete ${checkedCount} selected inquiries permanently?`)) {
      document.getElementById('bulkDeleteForm').submit();
    }
  }
</script>