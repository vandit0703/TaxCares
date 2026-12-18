<?php
$returnTypesUrl = (string) ($returnTypesUrl ?? '');
?>
<?= view('taxation/gst/partials/return_nav_card_styles') ?>
<style>
  .gst-return-types-bottom {
    display: flex;
    justify-content: flex-end;
    width: 100%;
    margin-top: 1.25rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(15, 23, 42, 0.08);
  }

  .gst-return-types-bottom .gr-back {
    margin-bottom: 0;
  }

  @media (max-width: 576px) {
    .gst-return-types-bottom {
      margin-top: 1rem;
    }
  }
</style>

<div class="gst-return-types-bottom">
  <a href="<?= esc($returnTypesUrl, 'attr') ?>" class="gr-back">
    <i class="bi bi-arrow-left-circle" aria-hidden="true"></i>
    <span>Back to Return Types</span>
  </a>
</div>
