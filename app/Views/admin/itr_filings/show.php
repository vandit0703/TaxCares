<section class="admin-section-head">
  <div><h1 class="h4 mb-1">ITR Filing #<?= esc((string) $filing['id']) ?></h1><p class="text-muted-ui mb-0"><?= esc($filing['name'] ?? 'User') ?> • <?= esc($filing['email'] ?? '-') ?></p></div>
  <div class="d-flex gap-2">
    <?php if (in_array($filing['status'], ['submitted', 'completed'], true)): ?>
      <a class="btn btn-outline-success" href="<?= site_url('admin/itr-filings/' . (int) $filing['id'] . '/pdf') ?>" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> Download Computation PDF
      </a>
      <a class="btn btn-outline-info" href="<?= site_url('admin/itr-filings/' . (int) $filing['id'] . '/invoice') ?>" target="_blank">
        <i class="bi bi-receipt"></i> View Payment Invoice
      </a>
    <?php endif; ?>
    <a class="btn btn-outline-primary" href="<?= site_url('admin/itr-filings') ?>">Back</a>
  </div>
</section>

<section class="admin-card mb-4">
  <div class="row g-3 align-items-end">
    <div class="col-md-3"><div class="admin-stat-label">Financial Year</div><div class="fw-semibold"><?= esc($filing['financial_year'] ?? '-') ?></div></div>
    <div class="col-md-3"><div class="admin-stat-label">Assessment Year</div><div class="fw-semibold"><?= esc($filing['assessment_year'] ?? '-') ?></div></div>
    <div class="col-md-3"><div class="admin-stat-label">Current Step</div><div class="fw-semibold"><?= esc($filing['current_step'] ?? '-') ?></div></div>
    <div class="col-md-3">
      <form method="post" action="<?= site_url('admin/itr-filings/' . $filing['id'] . '/status') ?>" class="d-flex gap-2">
        <?= csrf_field() ?>
        <select class="form-select form-select-sm" name="status"><?php foreach (['draft', 'submitted', 'completed'] as $option): ?><option value="<?= esc($option) ?>" <?= $filing['status'] === $option ? 'selected' : '' ?>><?= esc(ucfirst($option)) ?></option><?php endforeach; ?></select>
        <button class="btn btn-sm btn-brand" type="submit">Update</button>
      </form>
    </div>
  </div>
</section>

<section class="admin-card">
  <h2 class="h5 mb-3">ITR Filing Data Details</h2>
  
  <?php
  if (!function_exists('renderBeautifulPayload')) {
      function renderBeautifulPayload($data) {
          if (!is_array($data)) {
              $displayValue = $data === true ? 'Yes' : ($data === false ? 'No' : (string)$data);
              return esc($displayValue === '' ? '-' : $displayValue);
          }
          
          $isSequential = array_values($data) === $data;
          
          if ($isSequential) {
              if (empty($data)) {
                  return '<span class="text-muted small italic">Empty list</span>';
              }
              $html = '<div class="d-flex flex-column gap-3 w-100">';
              foreach ($data as $index => $item) {
                  $html .= '<div class="p-3 bg-light rounded border border-light-subtle shadow-sm">';
                  $html .= '<div class="small fw-bold text-secondary border-bottom pb-2 mb-3"><i class="bi bi-tag-fill me-1"></i>Entry #' . ($index + 1) . '</div>';
                  $html .= renderBeautifulPayload($item);
                  $html .= '</div>';
              }
              $html .= '</div>';
              return $html;
          } else {
              if (empty($data)) {
                  return '<span class="text-muted small italic">Empty details</span>';
              }
              $html = '<div class="table-responsive"><table class="table table-hover table-bordered align-middle mb-0" style="font-size:0.85rem;"><tbody>';
              foreach ($data as $key => $value) {
                  $label = ucwords(str_replace('_', ' ', $key));
                  $html .= '<tr>';
                  $html .= '<td class="fw-semibold text-secondary-emphasis bg-light-subtle" style="width:30%; min-width:140px; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.5px;">' . esc($label) . '</td>';
                  $html .= '<td>';
                  if (is_array($value)) {
                      $html .= renderBeautifulPayload($value);
                  } else {
                      $displayValue = $value === true ? 'Yes' : ($value === false ? 'No' : (string)$value);
                      if ($displayValue === '') $displayValue = '-';
                      $html .= '<span class="text-dark fw-medium" style="word-break: break-all;">' . esc($displayValue) . '</span>';
                  }
                  $html .= '</td>';
                  $html .= '</tr>';
              }
              $html .= '</tbody></table></div>';
              return $html;
          }
      }
  }
  ?>

  <div class="accordion border-0 shadow-sm rounded-3" id="itrPayloadAccordion">
    <?php $index = 0; foreach ($stepData as $stepKey => $payload): $index++; ?>
      <?php 
      $stepTitle = ucwords(str_replace('_', ' ', $stepKey));
      ?>
      <div class="accordion-item border border-light-subtle rounded-3 overflow-hidden mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button bg-light-subtle text-dark fw-bold py-3 <?= $index > 1 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#step<?= $index ?>">
            <i class="bi bi-folder-fill text-primary me-2"></i><?= esc($stepTitle) ?>
          </button>
        </h2>
        <div id="step<?= $index ?>" class="accordion-collapse collapse <?= $index === 1 ? 'show' : '' ?>" data-bs-parent="#itrPayloadAccordion">
          <div class="accordion-body bg-white p-4">
            <?= renderBeautifulPayload($payload) ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>