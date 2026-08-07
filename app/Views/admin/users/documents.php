<?php
$formatSize = static function (int $bytes): string {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    return number_format($bytes / 1024, 2) . ' KB';
};
?>

<section class="admin-section-head">
  <div>
    <h1 class="h4 mb-1">Customer Documents</h1>
    <p class="text-muted-ui mb-0">View uploaded documents and manage upload limits for <strong><?= esc($user['name'] ?? 'Unnamed User') ?></strong>.</p>
  </div>
  <a class="btn btn-outline-secondary" href="<?= site_url('admin/users') ?>">
    <i class="bi bi-arrow-left me-1"></i> Back to Customers
  </a>
</section>

<!-- Customer Info & Document Limit -->
<div class="row g-4 mb-4">
  <!-- Info Card -->
  <div class="col-md-5">
    <div class="admin-card h-100">
      <h2 class="h5 mb-3 text-dark fw-bold">Customer Details</h2>
      <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0 text-dark">
          <tbody>
            <tr>
              <th class="ps-0 text-muted-ui" style="width: 100px;">Name</th>
              <td><strong><?= esc($user['name'] ?? 'Unnamed User') ?></strong></td>
            </tr>
            <tr>
              <th class="ps-0 text-muted-ui">Email</th>
              <td><a href="mailto:<?= esc($user['email']) ?>" class="text-brand text-break"><?= esc($user['email']) ?></a></td>
            </tr>
            <tr>
              <th class="ps-0 text-muted-ui">Phone</th>
              <td><?= esc($user['phone'] ?? '-') ?></td>
            </tr>
            <tr>
              <th class="ps-0 text-muted-ui">PAN</th>
              <td><span class="text-uppercase font-monospace"><?= esc($user['pan'] ?? '-') ?></span></td>
            </tr>
            <tr>
              <th class="ps-0 text-muted-ui">Status</th>
              <td>
                <span class="badge-soft <?= (int) $user['is_verified'] === 1 ? 'success' : 'warning' ?>">
                  <?= (int) $user['is_verified'] === 1 ? 'Verified' : 'Pending' ?>
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Limit Card -->
  <div class="col-md-3">
    <div class="admin-card h-100">
      <h2 class="h5 mb-3 text-dark fw-bold">Configuration</h2>
      <p class="small text-muted-ui">Configure customer upload limits.</p>
      
      <form action="<?= site_url('admin/users/' . $user['id'] . '/documents/update-limit') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-3">
          <label for="documentLimitInput" class="form-label fw-semibold">Allowed Limit</label>
          <div class="input-group">
            <input type="number" id="documentLimitInput" name="document_limit" class="form-control" value="<?= esc((string) ($user['document_limit'] ?? 2)) ?>" min="0" required>
            <span class="input-group-text bg-light text-muted-ui">Files</span>
          </div>
        </div>

        <button type="submit" class="btn btn-brand w-100">
          <i class="bi bi-save me-1"></i> Save Limit
        </button>
      </form>
    </div>
  </div>

  <!-- Admin Upload Card -->
  <div class="col-md-4">
    <div class="admin-card h-100">
      <h2 class="h5 mb-3 text-dark fw-bold">Upload Document</h2>
      <p class="small text-muted-ui">Directly upload a document for this customer.</p>
      
      <form action="<?= site_url('admin/users/' . $user['id'] . '/documents/upload') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="mb-2">
          <label for="adminDocumentFile" class="form-label fw-semibold mb-1">Select File</label>
          <input type="file" id="adminDocumentFile" name="document" class="form-control form-control-sm" required>
        </div>

        <div class="mb-3">
          <label for="itrPartySelect" class="form-label fw-semibold mb-1">Link to ITR Party</label>
          <select id="itrPartySelect" name="itr_party_id" class="form-select form-select-sm">
            <option value="0">General / None</option>
            <?php foreach (($itrParties ?? []) as $party): ?>
              <option value="<?= esc((string) $party['id']) ?>"><?= esc($party['party_name']) ?> (PAN: <?= esc($party['pan']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-brand btn-sm w-100">
          <i class="bi bi-upload me-1"></i> Upload File
        </button>
      </form>
    </div>
  </div>
</div>

<!-- Uploaded Documents Table -->
<section class="admin-table-card">
  <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
    <h3 class="h6 mb-0 text-dark fw-bold">Uploaded Documents (<?= count($documents) ?> file(s))</h3>
    <span class="badge text-bg-light border px-2 py-1"><?= count($documents) ?> / <?= esc((string) ($user['document_limit'] ?? 2)) ?> limit</span>
  </div>
  
  <?php if (empty($documents)): ?>
    <div class="text-center py-5">
      <div class="fs-1 text-muted-ui mb-2"><i class="bi bi-folder-x"></i></div>
      <h5 class="fw-semibold text-dark">No documents uploaded</h5>
      <p class="small text-muted-ui">This customer hasn't uploaded any documents yet.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr class="table-light">
            <th class="ps-3">File Name</th>
            <th>Size</th>
            <th>Type</th>
            <th>Linked Party</th>
            <th>Upload Date</th>
            <th class="text-end pe-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($documents as $doc): ?>
            <?php
              $fileIcon = 'bi-file-earmark';
              if (str_contains($doc['file_type'], 'pdf')) {
                  $fileIcon = 'bi-file-earmark-pdf text-danger';
              } elseif (str_contains($doc['file_type'], 'image')) {
                  $fileIcon = 'bi-file-earmark-image text-success';
              } elseif (str_contains($doc['file_type'], 'word') || str_contains($doc['file_type'], 'officedocument.word')) {
                  $fileIcon = 'bi-file-earmark-word text-primary';
              } elseif (str_contains($doc['file_type'], 'sheet') || str_contains($doc['file_type'], 'excel')) {
                  $fileIcon = 'bi-file-earmark-excel text-success';
              } elseif (str_contains($doc['file_type'], 'zip') || str_contains($doc['file_type'], 'compressed')) {
                  $fileIcon = 'bi-file-earmark-zip text-warning';
              }
            ?>
            <tr>
              <td class="ps-3">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi <?= esc($fileIcon) ?> fs-5"></i>
                  <span class="fw-semibold text-dark"><?= esc($doc['file_name']) ?></span>
                </div>
              </td>
              <td><?= esc($formatSize((int) $doc['file_size'])) ?></td>
              <td><span class="small text-muted-ui font-monospace"><?= esc($doc['file_type']) ?></span></td>
              <td>
                <?php if (!empty($doc['party_name'])): ?>
                  <span class="badge bg-secondary"><?= esc($doc['party_name']) ?></span>
                  <div class="small text-muted-ui font-monospace text-uppercase" style="font-size:0.75rem;"><?= esc($doc['pan']) ?></div>
                <?php else: ?>
                  <span class="text-muted-ui">-</span>
                <?php endif; ?>
              </td>
              <td><?= esc(date('d M Y, h:i A', strtotime((string) $doc['created_at']))) ?></td>
              <td class="text-end pe-3">
                <div class="d-inline-flex gap-1">
                  <a href="<?= site_url('admin/users/' . $user['id'] . '/documents/' . $doc['id'] . '/download') ?>" class="btn btn-sm btn-outline-primary" title="Download">
                    <i class="bi bi-download"></i>
                  </a>
                  <form action="<?= site_url('admin/users/' . $user['id'] . '/documents/' . $doc['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this document?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<!-- Direct Communication Tools -->
<div class="row g-4 mt-1 mb-4">
  <!-- Email Composer Card -->
  <div class="col-md-6" id="emailComposer">
    <div class="admin-card h-100">
      <div class="d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-envelope-paper-fill fs-4 text-brand"></i>
        <h2 class="h5 mb-0 text-dark fw-bold">Direct Email Composer</h2>
      </div>
      <p class="small text-muted-ui">Send an email directly to this customer's registered email address (<strong><?= esc($user['email']) ?></strong>).</p>
      
      <form id="directEmailForm" action="<?= site_url('admin/users/' . $user['id'] . '/send-email') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="mb-3">
          <label for="emailSubject" class="form-label fw-semibold">Subject</label>
          <input type="text" id="emailSubject" name="subject" class="form-control" placeholder="e.g. Action Required: Document Verification" required>
        </div>

        <div class="mb-3">
          <label for="emailMessage" class="form-label fw-semibold">Message Body</label>
          <textarea id="emailMessage" name="message" class="form-control" rows="5" placeholder="Dear Customer, ..." required></textarea>
        </div>

        <div class="mb-3">
          <label for="emailAttachment" class="form-label fw-semibold">Attachment <span class="text-muted-ui font-monospace" style="font-size: 0.75rem;">(Optional - Max 10MB)</span></label>
          <input type="file" id="emailAttachment" name="attachment" class="form-control">
        </div>

        <button type="submit" class="btn btn-brand w-100">
          <i class="bi bi-send-fill me-1"></i> Send Email
        </button>
      </form>
    </div>
  </div>

  <!-- WhatsApp Redirect Card -->
  <div class="col-md-6">
    <div class="admin-card h-100 d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex align-items-center gap-2 mb-3">
          <i class="bi bi-whatsapp fs-4 text-success"></i>
          <h2 class="h5 mb-0 text-dark fw-bold">WhatsApp Direct Redirect</h2>
        </div>
        <p class="small text-muted-ui">Compose a message and click "Send via WhatsApp". You will be redirected to WhatsApp with the customer's phone number (<strong><?= esc($user['phone'] ?? 'No phone number') ?></strong>) and the prefilled message.</p>
        
        <?php if (!empty($user['phone'])): ?>
          <?php
            $whatsappPhone = preg_replace('/[^0-9]/', '', $user['phone']);
            if (strlen($whatsappPhone) === 10) {
                $whatsappPhone = '91' . $whatsappPhone;
            }
          ?>
          <div class="mb-3">
            <label for="whatsappMessage" class="form-label fw-semibold">WhatsApp Message</label>
            <textarea id="whatsappMessage" class="form-control" rows="5" placeholder="Hello, this is 1 TaxCares. Regarding your ITR filing..."></textarea>
          </div>
        <?php else: ?>
          <div class="alert alert-warning py-2 mb-0">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> This customer does not have a registered phone number.
          </div>
        <?php endif; ?>
      </div>

      <?php if (!empty($user['phone'])): ?>
        <div class="mt-3">
          <button type="button" id="btnSendWhatsapp" class="btn btn-success w-100 text-white fw-bold">
            <i class="bi bi-whatsapp me-1"></i> Send via WhatsApp
          </button>
        </div>

        <script>
          document.getElementById('btnSendWhatsapp').addEventListener('click', function() {
            const message = document.getElementById('whatsappMessage').value.trim();
            const phone = "<?= esc($whatsappPhone) ?>";
            if (!message) {
              alert('Please enter a message to send.');
              return;
            }
            const encodedMsg = encodeURIComponent(message);
            const waUrl = `https://wa.me/${phone}?text=${encodedMsg}`;
            window.open(waUrl, '_blank');
          });
        </script>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  window.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash === '#emailComposer') {
      const subjectInput = document.getElementById('emailSubject');
      if (subjectInput) {
        setTimeout(() => {
          subjectInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
          subjectInput.focus();
        }, 300);
      }
    }

    const directEmailForm = document.getElementById('directEmailForm');
    if (directEmailForm) {
      directEmailForm.addEventListener('submit', () => {
        const submitBtn = directEmailForm.querySelector('button[type="submit"]');
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending...';
        }
      });
    }
  });
</script>
