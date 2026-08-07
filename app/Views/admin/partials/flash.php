<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success border-0 shadow-sm mb-4"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger border-0 shadow-sm mb-4"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('warning')): ?>
  <div class="alert alert-warning border-0 shadow-sm mb-4"><?= esc(session()->getFlashdata('warning')) ?></div>
<?php endif; ?>