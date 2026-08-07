<?php
/**
 * Reusable ITR Stepper (outside the form)
 * Expected variables:
 *   $steps         : array of steps in order.
 *   $current_step  : string step key (one of the $steps[*]['key'])
 */

if (! isset($steps) || ! is_array($steps) || empty($steps)) {
    $steps = [
        ['key' => 'income', 'label' => 'Income Source'],
        ['key' => 'personal', 'label' => 'Personal Details'],
        ['key' => 'income_details', 'label' => 'Income Details'],
        ['key' => 'summary', 'label' => 'Summary & Submit'],
    ];
}

$indexMap = [];
foreach ($steps as $i => $s) {
    if (! is_array($s) || ! isset($s['key'])) {
        continue;
    }

    $indexMap[(string) $s['key']] = $i;
}

$currentIndex = (isset($current_step) && isset($indexMap[$current_step])) ? $indexMap[$current_step] : 0;
$total = count($steps);
$progress = $total > 1 ? (int) round(($currentIndex) / ($total - 1) * 100) : 0;
$currentLabel = (string) (($steps[$currentIndex]['label'] ?? ('Step ' . ($currentIndex + 1))));
$hasStepErrors = session()->getFlashdata('errors') || session()->getFlashdata('error');
?>
<div class="itr-stepper-wrap" data-itr-stepper>
  <div class="itr-stepper-shell">
    <div class="itr-stepper-head">
      <div class="itr-stepper-summary">
        <div class="itr-stepper-kicker">Income Tax Return workflow</div>
        <div class="itr-stepper-current-row">
          <div class="itr-stepper-current"><?= esc($currentLabel) ?></div>
          <div class="itr-stepper-current-meta">Step <?= ($currentIndex + 1) ?> of <?= $total ?></div>
        </div>
      </div>
      <div class="itr-stepper-stats">
        <span class="itr-stepper-status-chip<?= $hasStepErrors ? ' has-error' : '' ?>">
          <i class="bi <?= $hasStepErrors ? 'bi-exclamation-triangle-fill' : 'bi-check2-circle' ?>"></i>
          <?= $hasStepErrors ? 'Needs review' : (($currentIndex === $total - 1) ? 'Ready to review' : 'In progress') ?>
        </span>
        <span class="itr-stepper-percent"><?= $progress ?>%</span>
      </div>
    </div>

    <div class="itr-stepper-progress" role="group" aria-label="Filing progress">
      <div class="itr-stepper-progress-track">
        <div class="itr-stepper-progress-bar" role="progressbar" style="width: <?= $progress ?>%;" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100">
          <span class="visually-hidden"><?= $progress ?>% Complete</span>
        </div>
      </div>
      <div class="itr-stepper-progress-meta">
        <span><?= $currentIndex ?> completed</span>
        <span><?= $total - $currentIndex - 1 ?> remaining</span>
      </div>
    </div>

    <!-- <div class="itr-stepper-rail" role="navigation" aria-label="Filing progress steps">
      <div class="itr-stepper-list" role="list">
    <?php foreach ($steps as $i => $s): ?>
      <?php
        if ($i < $currentIndex) {
            $state = 'completed';
            $stateLabel = 'Completed';
            $iconClass = 'bi-check2';
        } elseif ($i === $currentIndex && $hasStepErrors) {
            $state = 'error';
            $stateLabel = 'Fix errors';
            $iconClass = 'bi-exclamation';
        } elseif ($i === $currentIndex) {
            $state = 'current';
            $stateLabel = 'Current';
            $iconClass = (string) ($i + 1);
        } elseif ($i === $currentIndex + 1) {
            $state = 'upcoming';
            $stateLabel = 'Upcoming';
            $iconClass = (string) ($i + 1);
        } else {
            $state = 'pending';
            $stateLabel = 'Pending';
            $iconClass = (string) ($i + 1);
        }
        $label = (is_array($s) && isset($s['label'])) ? $s['label'] : ('Step ' . ($i + 1));
        $ariaCurrent = ($i === $currentIndex) ? ' aria-current="step"' : '';
        $isIcon = str_starts_with($iconClass, 'bi-');
      ?>


        <?php
        $routeMap = [
          'income'      => site_url('itr-wizard'),
          'basic'       => site_url('itr-wizard/basic'),
          'address'     => site_url('itr-wizard/address'),
          'salary'      => site_url('itr-wizard/salary'),
          'house'       => site_url('itr-wizard/house-property'),
          'presumptive' => site_url('itr-wizard/presumptive-income'),
          'other'       => site_url('itr-wizard/other-income'),
          'deduction'   => site_url('itr-wizard/deduction'),
          'bank'        => site_url('itr-wizard/bank-details'),
          'prepaid'     => site_url('itr-wizard/prepaid-taxes'),
          'extra'       => site_url('itr-wizard/extra-details'),
          'computation' => site_url('itr-wizard/computation'),
          'summary'     => site_url('itr-wizard/summary'),
        ];

        $stepUrl = $routeMap[$s['key']] ?? '#';
        ?>

      <div class="itr-step-chip <?= $state ?>" role="listitem" title="Step <?= ($i + 1) ?>: <?= esc($label) ?> (<?= esc($stateLabel) ?>)"<?= $ariaCurrent ?><?= $i === $currentIndex ? ' data-itr-current-step' : '' ?>>
        <span class="itr-step-chip-badge" aria-hidden="true">
          <?php if ($isIcon): ?>
            <i class="bi <?= esc($iconClass) ?>"></i>
          <?php else: ?>
            <?= esc($iconClass) ?>
          <?php endif; ?>
        </span>
        <div class="itr-step-chip-copy">
          <span class="itr-step-chip-label"><?= esc($label) ?></span>
          <span class="itr-step-chip-state">
            <?= esc($stateLabel) ?>
          </span>
        </div>
      </div>
      <?php endforeach; ?>
      </div>
    </div> -->

    <div class="itr-stepper-rail" role="navigation" aria-label="Filing progress steps">
      <div class="itr-stepper-list" role="list">
        <?php foreach ($steps as $i => $s): ?>
          <?php
          if ($i < $currentIndex) {
            $state = 'completed';
            $stateLabel = 'Completed';
            $iconClass = 'bi-check2';
          } elseif ($i === $currentIndex && $hasStepErrors) {
            $state = 'error';
            $stateLabel = 'Fix errors';
            $iconClass = 'bi-exclamation';
          } elseif ($i === $currentIndex) {
            $state = 'current';
            $stateLabel = 'Current';
            $iconClass = (string) ($i + 1);
          } elseif ($i === $currentIndex + 1) {
            $state = 'upcoming';
            $stateLabel = 'Upcoming';
            $iconClass = (string) ($i + 1);
          } else {
            $state = 'pending';
            $stateLabel = 'Pending';
            $iconClass = (string) ($i + 1);
          }

          $label = (is_array($s) && isset($s['label']))
            ? $s['label']
            : ('Step ' . ($i + 1));

          $ariaCurrent = ($i === $currentIndex)
            ? ' aria-current="step"'
            : '';

          $isIcon = str_starts_with($iconClass, 'bi-');

          $routeMap = [
            'income'      => site_url('itr-wizard'),
            'basic'       => site_url('itr-wizard/basic'),
            'address'     => site_url('itr-wizard/address'),
            'salary'      => site_url('itr-wizard/salary'),
            'house'       => site_url('itr-wizard/house-property'),
            'presumptive' => site_url('itr-wizard/presumptive-income'),
            'other'       => site_url('itr-wizard/other-income'),
            'deduction'   => site_url('itr-wizard/deduction'),
            'bank'        => site_url('itr-wizard/bank-details'),
            'prepaid'     => site_url('itr-wizard/prepaid-taxes'),
            'extra'       => site_url('itr-wizard/extra-details'),
            'computation' => site_url('itr-wizard/computation'),
            'summary'     => site_url('itr-wizard/summary'),
          ];

          $stepUrl = $routeMap[$s['key']] ?? '#';

          $isCompleted = !empty($completedSteps[$s['key']]);
          ?>

          

     
            <?php if ($isCompleted): ?>
            <a href="<?= $stepUrl ?>"
              class="itr-step-chip <?= $state ?>"
              role="listitem"
              title="Step <?= ($i + 1) ?>: <?= esc($label) ?> (<?= esc($stateLabel) ?>)"
              style="text-decoration:none;">
            <?php else: ?>
              <div class="itr-step-chip <?= $state ?>"
                role="listitem"
                title="Step <?= ($i + 1) ?>: <?= esc($label) ?> (<?= esc($stateLabel) ?>)"
                <?= $ariaCurrent ?>
                <?= $i === $currentIndex ? ' data-itr-current-step' : '' ?>>
              <?php endif; ?>

              <span class="itr-step-chip-badge" aria-hidden="true">
                <?php if ($isIcon): ?>
                  <i class="bi <?= esc($iconClass) ?>"></i>
                <?php else: ?>
                  <?= esc($iconClass) ?>
                <?php endif; ?>
              </span>

              <div class="itr-step-chip-copy">
                <span class="itr-step-chip-label">
                  <?= esc($label) ?>
                </span>

                <span class="itr-step-chip-state">
                  <?= esc($stateLabel) ?>
                </span>
              </div>

             <?php if ($isCompleted): ?>
    </a>
<?php else: ?>
    </div>
<?php endif; ?>

    <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php if ($successMsg = session()->getFlashdata('success')): ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index:1080;">
  <div class="toast show align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><?= esc($successMsg) ?></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
<!-- <script>setTimeout(function(){var t=document.querySelector('.toast.show');if(t){var b=new bootstrap.Toast(t,{delay:3000});b.hide();}},3000);</script> -->
 <script>
    setTimeout(function() {
      var t = document.querySelector('.toast.show');
      if (t) {
        var b = new bootstrap.Toast(t, {
          delay: 3000
        });
        b.hide();
      }
    }, 3000);
  </script>
  <?php endif; ?>