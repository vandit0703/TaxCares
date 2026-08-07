<?php
$errors = session()->getFlashdata('errors');
$errorMessage = session()->getFlashdata('error');

if (empty($errors) && empty($errorMessage)) {
    return;
}

$errorList = [];
$errorMap = [];

if (is_array($errors)) {
    foreach ($errors as $field => $message) {
        if ($message === null || $message === '') {
            continue;
        }

        $errorList[] = (string) $message;
        if (! is_int($field)) {
            $errorMap[(string) $field] = (string) $message;
        }
    }
}

if ($errorMessage) {
    $errorList[] = (string) $errorMessage;
}
?>
<div
  class="itr-error-summary alert alert-danger alert-dismissible fade show"
  role="alert"
  aria-live="assertive"
  data-itr-error-summary
  data-error-map="<?= esc(json_encode($errorMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), 'attr') ?>"
>
  <div class="itr-error-summary-title">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span>Please fix the highlighted fields to continue.</span>
  </div>
  <?php if ($errorList !== []): ?>
    <ul>
      <?php foreach ($errorList as $message): ?>
        <li><?= esc($message) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>