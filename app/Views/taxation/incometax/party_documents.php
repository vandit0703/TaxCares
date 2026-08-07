<?php
$formatSize = static function (int $bytes): string {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    return number_format($bytes / 1024, 2) . ' KB';
};

$pct = (int) floor(($totalUserDocsCount / max($limit, 1)) * 100);
$pct = min($pct, 100);
?>

<div class="mb-3 d-flex justify-content-between align-items-center">
  <a href="<?= site_url('tax/itr-parties') ?>" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Back to Parties
  </a>
</div>

<div class="dashboard-grid">
  <section class="dashboard-layout-split">
    <!-- Left Column: Upload Box -->
    <div class="dashboard-section-card">
      <div class="dashboard-section-head">
        <div>
          <h1 class="dashboard-section-title">Upload Documents</h1>
          <p class="dashboard-section-copy">Upload documents specifically for <strong><?= esc($party['party_name']) ?></strong> (PAN: <?= esc($party['pan']) ?>).</p>
        </div>
      </div>
      <div class="dashboard-section-body">
        
        <!-- Limit Indicator -->
        <div class="mb-4 p-3 rounded-4 border border-info-subtle bg-info-subtle bg-opacity-10">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold text-dark">Total Upload Limit Status</span>
            <span class="badge text-bg-brand rounded-pill px-3 py-1"><?= esc((string) $totalUserDocsCount) ?> / <?= esc((string) $limit) ?> Files</span>
          </div>
          <div class="progress mb-2" style="height: 8px;">
            <div class="progress-bar bg-brand" role="progressbar" style="width: <?= esc((string) $pct) ?>%" aria-valuenow="<?= esc((string) $pct) ?>" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <div class="small text-muted-ui">
            <?php if ($totalUserDocsCount >= $limit): ?>
              <span class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle-fill me-1"></i> You have reached your total upload limit. Contact support to increase it.</span>
            <?php else: ?>
              <span>You can upload <?= esc((string) ($limit - $totalUserDocsCount)) ?> more document(s) overall.</span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Upload Form -->
        <?php if ($totalUserDocsCount < $limit): ?>
          <form action="<?= site_url("tax/itr-parties/{$party['id']}/documents/upload") ?>" method="post" enctype="multipart/form-data" class="row g-3">
            <?= csrf_field() ?>

            <div class="col-12">
              <label for="documentFile" class="form-label fw-semibold">Choose File</label>
              <div class="border border-dashed border-secondary rounded-4 p-4 text-center bg-light bg-opacity-50 hover-shadow transition-all">
                <i class="bi bi-cloud-arrow-up-fill text-muted-ui fs-1 mb-2 d-block"></i>
                <input id="documentFile" type="file" name="document" class="form-control" required>
                <div class="form-text mt-2 text-muted-ui">Supported formats: PDF, Word, Excel, PNG, JPG, ZIP (Max 10MB)</div>
              </div>
            </div>

            <?php if (session()->getFlashdata('errors')): ?>
              <div class="col-12">
                <div class="panel-flash panel-flash--error mb-0">
                  <i class="bi bi-exclamation-octagon-fill"></i>
                  <div>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                      <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <div class="col-12 pt-2">
              <button type="submit" class="btn btn-brand w-100">
                <i class="bi bi-upload me-1"></i>
                Upload File
              </button>
            </div>
          </form>
        <?php else: ?>
          <div class="text-center py-4 border border-dashed rounded-4">
            <i class="bi bi-lock-fill text-muted-ui fs-2 mb-2 d-block"></i>
            <h5 class="fw-semibold text-dark">Upload Locked</h5>
            <p class="small text-muted-ui px-4">Your document upload limit has been reached. Please contact our support team to request a limit increase.</p>
          </div>
        <?php endif; ?>

      </div>
    </div>

    <!-- Right Column: Document List -->
    <div class="dashboard-stack">
      <section class="dashboard-section-card">
        <div class="dashboard-section-head">
          <div>
            <h2 class="dashboard-section-title">Documents for <?= esc($party['party_name']) ?></h2>
            <p class="dashboard-section-copy">Files specifically uploaded for this taxpayer profile.</p>
          </div>
        </div>
        <div class="dashboard-section-body p-0">
          <?php if (empty($documents)): ?>
            <div class="text-center py-5">
              <div class="fs-1 text-muted-ui mb-2"><i class="bi bi-folder2-open"></i></div>
              <h5 class="fw-semibold text-dark">No documents uploaded</h5>
              <p class="small text-muted-ui">Files you upload for this party will appear here.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr class="table-light">
                    <th class="ps-3 border-0">File Info</th>
                    <th class="border-0">Size</th>
                    <th class="text-end pe-3 border-0">Actions</th>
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
                          <i class="bi <?= esc($fileIcon) ?> fs-4"></i>
                          <div>
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 200px;" title="<?= esc($doc['file_name']) ?>">
                              <?= esc($doc['file_name']) ?>
                            </div>
                            <div class="small text-muted-ui">
                              Uploaded: <?= esc(date('d M Y, h:i A', strtotime((string) $doc['created_at']))) ?>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span class="small text-dark fw-medium"><?= esc($formatSize((int) $doc['file_size'])) ?></span>
                      </td>
                      <td class="text-end pe-3">
                        <div class="d-inline-flex gap-1">
                          <a href="<?= site_url("tax/itr-parties/{$party['id']}/documents/{$doc['id']}/download") ?>" class="btn btn-sm btn-outline-primary" title="Download">
                            <i class="bi bi-download"></i>
                          </a>
                          <form action="<?= site_url("tax/itr-parties/{$party['id']}/documents/{$doc['id']}/delete") ?>" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this document?');">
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
        </div>
      </section>
    </div>
  </section>
</div>

<style>
.border-dashed {
  border-style: dashed !important;
}
.hover-shadow:hover {
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.transition-all {
  transition: all 0.25s ease-in-out;
}
</style>
