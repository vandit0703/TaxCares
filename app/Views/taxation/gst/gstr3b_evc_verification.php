<?php
$party = is_array($party ?? null) ? $party : [];
$officialSummary = is_array($officialSummary ?? null) ? $officialSummary : [];
$otpRequestedAt = trim((string) ($otpRequestedAt ?? ''));
$errorMessage = (string) (session()->getFlashdata('error') ?? '');
$successMessage = (string) (session()->getFlashdata('success') ?? '');
?>

<style>
  .g3b-evc-shell { max-width:860px; margin:0 auto; padding:1rem; }
  .g3b-evc-panel { padding:1.15rem; background:#fff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 12px 30px rgba(15,23,42,.07); }
  .g3b-evc-title { margin:0; color:#17325c; font-size:1.05rem; font-weight:800; }
  .g3b-evc-copy { margin:.4rem 0 0; color:#64748b; font-size:.84rem; line-height:1.55; }
  .g3b-evc-context { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.65rem; margin:1rem 0; }
  .g3b-evc-context div { padding:.7rem; border:1px solid #e2e8f0; border-radius:8px; overflow-wrap:anywhere; }
  .g3b-evc-context small { display:block; color:#64748b; font-size:.65rem; font-weight:800; text-transform:uppercase; }
  .g3b-evc-context strong { font-size:.82rem; }
  .g3b-evc-actions { display:flex; flex-wrap:wrap; gap:.65rem; align-items:center; margin-top:1rem; }
  @media(max-width:600px) { .g3b-evc-shell { padding:.35rem; } .g3b-evc-context { grid-template-columns:1fr; } }
</style>

<div class="g3b-evc-shell">
  <section class="g3b-evc-panel">
    <h2 class="g3b-evc-title">GSTR-3B EVC Verification</h2>
    <p class="g3b-evc-copy">The current official RETSUM was confirmed before this step. EVC requests and final filing occur only after you explicitly choose the corresponding action.</p>

    <?php if ($errorMessage !== ''): ?><div class="alert alert-danger mt-3"><?= esc($errorMessage) ?></div><?php endif; ?>
    <?php if ($successMessage !== ''): ?><div class="alert alert-success mt-3"><?= esc($successMessage) ?></div><?php endif; ?>

    <div class="g3b-evc-context">
      <div><small>GSTIN</small><strong><?= esc((string) ($gstin ?? '-')) ?></strong></div>
      <div><small>Taxpayer</small><strong><?= esc((string) ($party['party_name'] ?? $party['contact_name'] ?? 'Taxpayer')) ?></strong></div>
      <div><small>Return Period</small><strong><?= esc((string) ($returnPeriod ?? '-')) ?></strong></div>
      <div><small>Official RETSUM fetched</small><strong><?= esc((string) ($officialSummary['fetched_at'] ?? '-')) ?></strong></div>
      <div><small>Summary confirmation</small><strong><?= esc((string) ($officialSummary['confirmed_at'] ?? '-')) ?></strong></div>
      <div><small>EVC OTP</small><strong><?= $otpRequestedAt !== '' ? 'Requested ' . esc($otpRequestedAt) : 'Not requested' ?></strong></div>
    </div>

    <?php if ($otpRequestedAt === ''): ?>
      <form method="post" action="<?= esc((string) ($requestEvcUrl ?? ''), 'attr') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="gst-btn"><i class="bi bi-shield-lock"></i> Request EVC OTP</button>
      </form>
    <?php else: ?>
      <form method="post" action="<?= esc((string) ($fileUrl ?? ''), 'attr') ?>" class="mt-3">
        <?= csrf_field() ?>
        <label for="gstr3b-evc-otp" class="form-label fw-bold">EVC OTP</label>
        <input id="gstr3b-evc-otp" name="evc_otp" type="text" inputmode="numeric" autocomplete="one-time-code" class="form-control" required>
        <button type="submit" class="gst-btn mt-3"><i class="bi bi-file-earmark-check"></i> File GSTR-3B</button>
      </form>
      <form method="post" action="<?= esc((string) ($requestEvcUrl ?? ''), 'attr') ?>" class="mt-2">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-link px-0">Request a new EVC OTP</button>
      </form>
    <?php endif; ?>

    <div class="g3b-evc-actions">
      <a class="gst-btn" href="<?= site_url('tax/gst-return/' . esc((string) ($party['id'] ?? '')) . '/gstr3b/payment/summary') ?>"><i class="bi bi-table"></i> Return to Official Summary</a>
      <a class="gst-btn" href="<?= site_url('tax/gst-return/' . esc((string) ($party['id'] ?? '')) . '/gstr3b/payment') ?>"><i class="bi bi-credit-card"></i> Return to Payment</a>
    </div>
  </section>
</div>