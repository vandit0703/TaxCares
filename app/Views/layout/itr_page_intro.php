<?php
$icon = (string) ($icon ?? 'bi-file-earmark-text');
$title = (string) ($title ?? 'ITR Filing');
$subtitle = (string) ($subtitle ?? '');
$chips = is_array($chips ?? null) ? $chips : [];
?>
<div class="itr-page-band">
  <div class="title-wrap mb-0">
    <span class="icon-pill"><i class="bi <?= esc($icon) ?>"></i></span>
    <h2 class="fw-bold m-0"><?= esc($title) ?></h2>
  </div>
  <?php if ($subtitle !== ''): ?>
    <p class="sublead-strong mb-0"><?= esc($subtitle) ?></p>
  <?php endif; ?>
  <?php if ($chips !== []): ?>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
      <?php foreach ($chips as $chip): ?>
        <span class="itr-meta-chip"><?= esc((string) $chip) ?></span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>