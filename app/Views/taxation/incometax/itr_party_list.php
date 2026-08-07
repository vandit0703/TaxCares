<?php
$errors = session()->getFlashdata('errors') ?? [];
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');
$hasParties = ! empty($parties);
$activePartyId = (int) ($activePartyId ?? 0);
$editParty = $editParty ?? null;
$isEditMode = is_array($editParty) && $editParty !== [];
$showModal = $isEditMode || $errors !== [];
$formatDob = static function (?string $value): string {
    if ($value === null || $value === '') {
        return '';
    }

    $timestamp = strtotime($value);
    return $timestamp ? date('d/m/Y', $timestamp) : '';
};
$avatarColors = [
    ['#2563eb', '#dbeafe'], ['#7c3aed', '#ede9fe'], ['#0ea5a4', '#ccfbf1'],
    ['#ea580c', '#ffedd5'], ['#be185d', '#fce7f3'], ['#15803d', '#dcfce7'],
];
$editPartyJson = $isEditMode ? json_encode([
    'id' => (int) ($editParty['id'] ?? 0),
    'party_name' => (string) ($editParty['party_name'] ?? ''),
    'pan' => (string) ($editParty['pan'] ?? ''),
    'dob' => $formatDob($editParty['dob'] ?? null),
    'email' => (string) ($editParty['email'] ?? ''),
    'phone' => (string) ($editParty['phone'] ?? ''),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : 'null';
?>

<style>
.pl-shell { padding: 1.4rem; }
.pl-shell { padding-top: 0; }

.pl-hero {
  border-radius: 22px;
  padding: 1.6rem 1.8rem;
  background: linear-gradient(135deg, #0ea5a4 0%, #2563eb 55%, #7c3aed 100%);
  color: #fff;
  position: relative;
  overflow: hidden;
  margin-bottom: 1.4rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
}

.pl-hero::before {
  content: "";
  position: absolute;
  width: 260px;
  height: 260px;
  border-radius: 999px;
  background: rgba(255,255,255,.09);
  top: -110px;
  right: -60px;
}

.pl-hero::after {
  content: "";
  position: absolute;
  width: 140px;
  height: 140px;
  border-radius: 999px;
  background: rgba(255,255,255,.07);
  left: 40%;
  bottom: -60px;
}

.pl-hero-text h2 {
  margin: 0;
  font-size: clamp(1.25rem, 2.4vw, 1.7rem);
  font-weight: 900;
  color: #fff;
  letter-spacing: .2px;
}

.pl-hero-text p {
  margin: .35rem 0 0;
  font-size: .92rem;
  color: rgba(255,255,255,.88);
}

.pl-hero-stat {
  display: flex;
  align-items: center;
  gap: .55rem;
  background: rgba(255,255,255,.15);
  border: 1px solid rgba(255,255,255,.25);
  border-radius: 14px;
  padding: .55rem 1rem;
  z-index: 1;
}

.pl-hero-stat .stat-num {
  font-size: 1.7rem;
  font-weight: 900;
  line-height: 1;
}

.pl-hero-stat .stat-lbl {
  font-size: .75rem;
  opacity: .85;
  line-height: 1.3;
  text-transform: uppercase;
  letter-spacing: .4px;
}

.pl-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: .75rem;
  flex-wrap: wrap;
  margin-bottom: 1rem;
}

.pl-search-wrap {
  position: relative;
  flex: 1;
  min-width: 200px;
  max-width: 340px;
}

.pl-search-wrap i {
  position: absolute;
  left: .75rem;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  font-size: .9rem;
  pointer-events: none;
}

.pl-search {
  width: 100%;
  padding: .55rem .75rem .55rem 2.2rem;
  border: 1px solid rgba(2,6,23,.12);
  border-radius: 12px;
  font-size: .88rem;
  background: #fff;
  transition: border-color .15s, box-shadow .15s;
}

.pl-search:focus {
  outline: 0;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.btn-add-party {
  border: 0;
  border-radius: 12px;
  padding: .55rem 1.1rem;
  font-size: .88rem;
  font-weight: 700;
  color: #fff;
  background: linear-gradient(135deg, #22c55e, #16a34a);
  box-shadow: 0 6px 16px rgba(34,197,94,.28);
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  white-space: nowrap;
  transition: filter .15s, transform .12s;
}

.btn-add-party:hover { filter: brightness(1.07); transform: translateY(-1px); }

.pl-list-head {
  display: grid;
  grid-template-columns: minmax(230px, 1.2fr) minmax(220px, 1fr) minmax(250px, 1.05fr) minmax(220px, .9fr);
  gap: 1rem;
  padding: 0 1rem .45rem;
  margin-bottom: .2rem;
  color: #64748b;
  font-size: .72rem;
  font-weight: 800;
  letter-spacing: .45px;
  text-transform: uppercase;
}

.pl-cards {
  display: flex;
  flex-direction: column;
  gap: .8rem;
}

.pl-card {
  background: #fff;
  border: 1px solid rgba(2,6,23,.07);
  border-radius: 18px;
  box-shadow: 0 6px 24px rgba(2,6,23,.05);
  padding: 1rem 1.1rem;
  display: grid;
  grid-template-columns: minmax(230px, 1.2fr) minmax(220px, 1fr) minmax(250px, 1.05fr) minmax(220px, .9fr);
  gap: 1rem;
  align-items: center;
  transition: box-shadow .2s, transform .2s;
  position: relative;
  overflow: hidden;
}

.pl-card:hover {
  box-shadow: 0 12px 30px rgba(2,6,23,.08);
  transform: translateY(-1px);
}

.pl-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: var(--accent, #2563eb);
  border-radius: 18px 18px 0 0;
}

.pl-card-top {
  display: flex;
  align-items: center;
  gap: .85rem;
  min-width: 0;
}

.pl-avatar {
  width: 46px;
  height: 46px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  font-weight: 900;
  letter-spacing: -.5px;
  flex-shrink: 0;
  background: var(--av-bg, #dbeafe);
  color: var(--av-fg, #2563eb);
}

.pl-card-name-wrap {
  display: flex;
  flex-direction: column;
  gap: .25rem;
  min-width: 0;
}

.pl-card-name {
  font-size: .97rem;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.25;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.pl-card-period {
  display: flex;
  align-items: center;
  gap: .35rem;
  flex-wrap: wrap;
}

.pl-period-fy,
.pl-period-rp {
  font-size: .72rem;
  font-weight: 600;
  padding: .1rem .45rem;
  border-radius: 99px;
  line-height: 1.5;
}

.pl-period-fy {
  background: #eff6ff;
  color: #2563eb;
  border: 1px solid #bfdbfe;
}

.pl-period-rp {
  background: #f0fdf4;
  color: #15803d;
  border: 1px solid #bbf7d0;
}

.pl-card-meta {
  display: flex;
  flex-direction: column;
  gap: .38rem;
  min-width: 0;
}

.pl-meta-row {
  display: flex;
  align-items: center;
  gap: .5rem;
  font-size: .82rem;
  color: #475569;
  min-width: 0;
}

.pl-meta-row i {
  font-size: .8rem;
  color: #94a3b8;
  width: 14px;
  flex-shrink: 0;
}

.pl-pan-badge {
  font-family: Consolas, Monaco, monospace;
  font-size: .79rem;
  background: rgba(37,99,235,.09);
  color: #1d4ed8;
  padding: .14rem .45rem;
  border-radius: 7px;
  font-weight: 700;
  letter-spacing: .3px;
}

.pl-type-badge {
  display: inline-flex;
  align-items: center;
  padding: .18rem .52rem;
  border-radius: 999px;
  background: rgba(14,165,164,.12);
  border: 1px solid rgba(14,165,164,.22);
  color: #0f766e;
  font-size: .76rem;
  font-weight: 800;
  letter-spacing: .2px;
}

.pl-auth-status {
  display: flex;
  flex-direction: column;
  gap: .35rem;
  padding: .75rem .8rem;
  border-radius: 12px;
  background: #f8fafc;
  border: 1px solid rgba(2,6,23,.06);
}

.pl-auth-pill {
  display: inline-flex;
  align-items: center;
  gap: .38rem;
  width: fit-content;
  padding: .2rem .55rem;
  border-radius: 999px;
  font-size: .74rem;
  font-weight: 800;
  letter-spacing: .2px;
}

.pl-auth-pill.ok {
  color: #166534;
  background: rgba(34,197,94,.12);
  border: 1px solid rgba(34,197,94,.18);
}

.pl-auth-pill.warn {
  color: #b45309;
  background: rgba(245,158,11,.14);
  border: 1px solid rgba(245,158,11,.2);
}

.pl-auth-copy {
  font-size: .78rem;
  color: #64748b;
  line-height: 1.45;
}

.pl-card-footer {
  display: grid;
  gap: .5rem;
  width: 100%;
  margin-top: auto;
}

.pl-card-actions-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: .5rem;
  width: 100%;
}

.pl-card-actions-grid form {
  margin: 0;
}

.btn-select-party {
  border: 0;
  border-radius: 10px;
  width: 100%;
  min-height: 40px;
  padding: .55rem .8rem;
  font-size: .82rem;
  font-weight: 700;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .35rem;
  transition: filter .15s, transform .12s;
  text-decoration: none;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  box-shadow: 0 8px 18px rgba(37,99,235,.22);
}

.btn-edit-party,
.btn-delete-party {
  border: 0;
  border-radius: 8px;
  width: 100%;
  min-height: 36px;
  padding: .45rem .7rem;
  font-size: .78rem;
  font-weight: 700;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .35rem;
  transition: filter .15s, transform .12s;
  text-decoration: none;
}

.btn-edit-party {
  background: linear-gradient(135deg, #64748b, #475569);
  box-shadow: 0 8px 18px rgba(100,116,139,.18);
}

.btn-delete-party {
  background: linear-gradient(135deg, #ef4444, #dc2626);
  box-shadow: 0 8px 18px rgba(239,68,68,.18);
}

.btn-select-party:hover,
.btn-edit-party:hover,
.btn-delete-party:hover {
  filter: brightness(1.06);
  transform: translateY(-1px);
}

.pl-empty {
  grid-column: 1 / -1;
  text-align: center;
  padding: 3.5rem 1rem;
  background: linear-gradient(180deg, rgba(14,165,164,.04), rgba(124,58,237,.03));
  border: 2px dashed rgba(14,165,164,.28);
  border-radius: 18px;
}

.pl-empty-icon {
  font-size: 3rem;
  color: #0ea5a4;
  margin-bottom: .6rem;
}

.pl-empty h4 {
  margin: 0 0 .3rem;
  font-size: 1.05rem;
  font-weight: 800;
  color: #0f172a;
}

.pl-empty p {
  font-size: .9rem;
  color: #64748b;
  max-width: 320px;
  margin: 0 auto .9rem;
}

.pl-alert-success,
.pl-alert-error {
  border-radius: 12px;
  padding: .7rem .9rem;
  font-size: .86rem;
  font-weight: 700;
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  gap: .5rem;
}

.pl-alert-success {
  border: 1px solid rgba(34,197,94,.25);
  background: rgba(34,197,94,.1);
  color: #166534;
}

.pl-alert-error {
  border: 1px solid rgba(239,68,68,.25);
  background: rgba(239,68,68,.08);
  color: #b91c1c;
}

.pl-modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(2,6,23,.48);
  z-index: 1050;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(4px);
}

.pl-modal-overlay.open { display: flex; }

.pl-modal {
  background: #fff;
  border-radius: 22px;
  width: min(540px, 95vw);
  box-shadow: 0 32px 80px rgba(2,6,23,.2);
  overflow: hidden;
}

.pl-modal-head {
  padding: 1.1rem 1.3rem;
  border-bottom: 1px solid rgba(2,6,23,.07);
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: linear-gradient(135deg, #f8faff, #f0f4ff);
}

.pl-modal-head h3 {
  margin: 0;
  font-size: 1rem;
  font-weight: 800;
  color: #0f172a;
  display: flex;
  align-items: center;
  gap: .45rem;
}

.pl-modal-head h3 i { color: #2563eb; }

.pl-modal-close {
  background: rgba(2,6,23,.06);
  border: none;
  font-size: 1.1rem;
  color: #64748b;
  cursor: pointer;
  line-height: 1;
  padding: .3rem .45rem;
  border-radius: 8px;
}

.pl-modal-body { padding: 1.3rem 1.3rem 0; }

.pl-form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: .9rem;
}

.pl-field {
  display: flex;
  flex-direction: column;
  gap: .3rem;
}

.pl-field.full { grid-column: 1 / -1; }

.pl-field label {
  font-size: .73rem;
  font-weight: 700;
  color: #334155;
  text-transform: uppercase;
  letter-spacing: .4px;
}

.pl-field input {
  border: 1.5px solid rgba(2,6,23,.12);
  border-radius: 11px;
  padding: .65rem .8rem;
  font-size: .9rem;
  background: #f8fafc;
  transition: border-color .15s, box-shadow .15s, background .15s;
}

.pl-field input:focus {
  outline: 0;
  border-color: #2563eb;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(37,99,235,.11);
}

.pl-modal-foot {
  padding: 1rem 1.3rem 1.3rem;
  display: flex;
  justify-content: flex-end;
  gap: .6rem;
}

.btn-modal-cancel {
  border: 1px solid rgba(2,6,23,.12);
  border-radius: 10px;
  padding: .58rem 1rem;
  font-size: .87rem;
  font-weight: 700;
  color: #475569;
  background: #f8fafc;
  cursor: pointer;
}

.btn-modal-save {
  border: 0;
  border-radius: 10px;
  padding: .58rem 1.2rem;
  font-size: .87rem;
  font-weight: 700;
  color: #fff;
  background: linear-gradient(135deg, #22c55e, #16a34a);
  box-shadow: 0 6px 16px rgba(34,197,94,.28);
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: .4rem;
}

.pl-no-match {
  text-align: center;
  padding: 2rem;
  color: #94a3b8;
  font-size: .9rem;
  font-weight: 600;
  background: #fff;
  border: 1px solid rgba(2,6,23,.07);
  border-radius: 18px;
}

@media (max-width: 1100px) {
  .pl-list-head {
    display: none;
  }

  .pl-card {
    grid-template-columns: minmax(0, 1fr) minmax(240px, .95fr);
  }

  .pl-auth-status {
    grid-column: 1 / -1;
  }
}

@media (max-width: 768px) {
  .pl-form-grid {
    grid-template-columns: 1fr;
  }

  .pl-card {
    grid-template-columns: 1fr;
  }

  .pl-card-top,
  .pl-card-meta,
  .pl-card-footer {
    width: 100%;
  }

  .pl-card-footer {
    justify-self: stretch;
  }

  .pl-card-actions-grid {
    grid-template-columns: 1fr;
  }

  .btn-select-party,
  .btn-edit-party,
  .btn-delete-party,
  .btn-download-pdf,
  .btn-party-docs {
    width: 100%;
  }
}

.btn-download-pdf {
  border: 0;
  border-radius: 8px;
  width: 100%;
  min-height: 36px;
  padding: .45rem .7rem;
  font-size: .78rem;
  font-weight: 700;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .35rem;
  transition: filter .15s, transform .12s;
  text-decoration: none;
  background: linear-gradient(135deg, #10b981, #059669);
  box-shadow: 0 8px 18px rgba(16,185,129,.22);
}

.btn-download-pdf:hover {
  filter: brightness(1.08);
}

.btn-download-pdf:active {
  transform: scale(.97);
}

.btn-party-docs {
  border: 0;
  border-radius: 8px;
  width: 100%;
  min-height: 36px;
  padding: .45rem .7rem;
  font-size: .78rem;
  font-weight: 700;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .35rem;
  transition: filter .15s, transform .12s;
  text-decoration: none;
  background: linear-gradient(135deg, #8b5cf6, #7c3aed);
  box-shadow: 0 8px 18px rgba(139, 92, 246, 0.25);
}

.btn-party-docs:hover {
  filter: brightness(1.08);
}

.btn-party-docs:active {
  transform: scale(.97);
}
</style>

<div class="pl-shell">
  <div class="pl-hero">
    <div class="pl-hero-text">
      <h2>ITR Party Master</h2>
      <p>Manage your taxpayer parties for ITR filing. Select a party to open the return wizard and keep each draft under the right profile.</p>
    </div>
    <div class="pl-hero-stat">
      <div class="stat-num"><?= count($parties ?? []) ?></div>
      <div class="stat-lbl">Parties<br>Saved</div>
    </div>
  </div>

  <?php if ($success): ?>
    <div class="pl-alert-success">
      <i class="bi bi-check-circle-fill"></i><?= esc($success) ?>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="pl-alert-error">
      <i class="bi bi-exclamation-triangle-fill"></i><?= esc($error) ?>
    </div>
  <?php endif; ?>

  <?php if ($errors !== []): ?>
    <div class="pl-alert-error">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <div>
        <?php foreach ($errors as $item): ?>
          <div><?= esc($item) ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="pl-toolbar">
    <div class="pl-search-wrap">
      <i class="bi bi-search"></i>
      <input type="text" id="partySearch" class="pl-search" placeholder="Search party name, PAN, email or phone...">
    </div>
    <button class="btn-add-party" id="openAddPartyBtn" type="button">
      <i class="bi bi-plus-lg"></i><?= $isEditMode ? 'Edit Party' : 'Add Party' ?>
    </button>
  </div>

  <?php if ($hasParties): ?>
    <div class="pl-list-head" aria-hidden="true">
      <div>Taxpayer</div>
      <div>Contact</div>
      <div>Filing Status</div>
      <div>Actions</div>
    </div>
  <?php endif; ?>

  <div class="pl-cards" id="partyCards">
    <?php if (! $hasParties): ?>
      <div class="pl-empty">
        <div class="pl-empty-icon"><i class="bi bi-people"></i></div>
        <h4>No ITR parties yet</h4>
        <p>Click "Add Party" to create your first taxpayer profile and start the right ITR filing flow.</p>
        <button class="btn-add-party" id="emptyAddBtn" type="button" style="margin: 0 auto;">
          <i class="bi bi-plus-lg"></i>Add First Party
        </button>
      </div>
    <?php else: ?>
      <?php foreach ($parties as $i => $party): ?>
        <?php
        $c = $avatarColors[$i % count($avatarColors)];
        $words = array_filter(explode(' ', trim((string) ($party['party_name'] ?? ''))));
        $initials = strtoupper(implode('', array_map(static fn ($word) => $word[0], array_slice(array_values($words), 0, 2))));
        $isActive = (int) ($party['id'] ?? 0) === $activePartyId;
        $draftCount = (int) ($party['draft_count'] ?? 0);
        $submittedCount = (int) ($party['submitted_count'] ?? 0);
        $statusClass = $isActive ? 'ok' : ($draftCount > 0 ? 'warn' : 'ok');
        $statusLabel = $isActive ? 'Selected party' : ($draftCount > 0 ? 'Drafts available' : 'Ready to file');
        $statusCopy = $isActive
            ? 'This taxpayer is active for the current ITR wizard session.'
            : ($draftCount > 0
                ? $draftCount . ' draft filing(s) can be resumed for this taxpayer.'
                : 'No active drafts yet. Select this party to start a new filing.');
        $updatedAt = ! empty($party['latest_updated_at']) ? date('d M Y, h:i A', strtotime((string) $party['latest_updated_at'])) : 'No recent activity';
        ?>
        <div class="pl-card"
             style="--accent:<?= $c[0] ?>;"
             data-name="<?= esc(strtolower((string) ($party['party_name'] ?? ''))) ?>"
             data-pan="<?= esc(strtolower((string) ($party['pan'] ?? ''))) ?>"
             data-email="<?= esc(strtolower((string) ($party['email'] ?? ''))) ?>"
             data-phone="<?= esc(strtolower((string) ($party['phone'] ?? ''))) ?>">
          <div class="pl-card-top">
            <div class="pl-avatar" style="--av-bg:<?= $c[1] ?>;--av-fg:<?= $c[0] ?>">
              <?= esc($initials !== '' ? $initials : 'TP') ?>
            </div>
            <div class="pl-card-name-wrap">
              <div class="pl-card-name"><?= esc((string) ($party['party_name'] ?? 'Taxpayer')) ?></div>
              <div class="pl-card-period">
                <span class="pl-period-fy">ITR</span>
                <span class="pl-period-rp"><?= esc(ucfirst((string) ($party['latest_status'] ?? 'ready'))) ?></span>
              </div>
            </div>
          </div>

          <div class="pl-card-meta">
            <div class="pl-meta-row">
              <i class="bi bi-upc-scan"></i>
              <span class="pl-pan-badge"><?= esc((string) ($party['pan'] ?? 'PAN pending')) ?></span>
            </div>
            <div class="pl-meta-row">
              <i class="bi bi-envelope"></i>
              <span><?= esc((string) (($party['email'] ?? '') !== '' ? $party['email'] : 'No email saved')) ?></span>
            </div>
            <div class="pl-meta-row">
              <i class="bi bi-telephone"></i>
              <span><?= esc((string) (($party['phone'] ?? '') !== '' ? $party['phone'] : 'No phone saved')) ?></span>
            </div>
            <div class="pl-meta-row">
              <i class="bi bi-file-earmark-bar-graph"></i>
              <span class="pl-type-badge"><?= esc((string) $draftCount) ?> draft</span>
              <span class="pl-type-badge"><?= esc((string) $submittedCount) ?> submitted</span>
            </div>
          </div>

          <div class="pl-auth-status">
            <span class="pl-auth-pill <?= esc($statusClass) ?>">
              <i class="bi <?= $isActive ? 'bi-check-circle-fill' : ($draftCount > 0 ? 'bi-clock-history' : 'bi-person-check-fill') ?>"></i>
              <?= esc($statusLabel) ?>
            </span>
            <div class="pl-auth-copy"><?= esc($statusCopy) ?></div>
            <div class="pl-auth-copy">Last activity: <?= esc($updatedAt) ?></div>
          </div>

          <div class="pl-card-footer">
            <a href="<?= site_url('tax/itr-parties/select/' . (int) $party['id']) ?>" class="btn-select-party">
              <i class="bi bi-arrow-right-circle"></i>
              <?= $isActive ? 'Continue Filing' : 'Select Party' ?>
            </a>
            
            <a href="<?= site_url('tax/itr-parties/' . (int) $party['id'] . '/documents') ?>" class="btn-party-docs">
              <i class="bi bi-folder-fill"></i> Manage Documents
            </a>
            
            <?php if (!empty($party['submitted_filing_id'])): ?>
              <div class="pl-card-actions-grid">
                <a href="<?= site_url('itr-wizard/summary/download-computation?filing_id=' . (int) $party['submitted_filing_id']) ?>" class="btn-download-pdf" target="_blank">
                  <i class="bi bi-download"></i> Computation
                </a>
                <a href="<?= site_url('tax/itr-filings/' . (int) $party['submitted_filing_id'] . '/invoice') ?>" class="btn-download-pdf" style="background: linear-gradient(135deg, #0284c7, #0369a1); box-shadow: 0 8px 18px rgba(2,132,199,.22);" target="_blank">
                  <i class="bi bi-receipt"></i> Invoice
                </a>
              </div>
            <?php endif; ?>

            <div class="pl-card-actions-grid">
              <button
                type="button"
                class="btn-edit-party js-edit-party"
                data-id="<?= esc((string) ($party['id'] ?? '')) ?>"
                data-name="<?= esc((string) ($party['party_name'] ?? '')) ?>"
                data-pan="<?= esc((string) ($party['pan'] ?? '')) ?>"
                data-dob="<?= esc($formatDob($party['dob'] ?? null)) ?>"
                data-email="<?= esc((string) ($party['email'] ?? '')) ?>"
                data-phone="<?= esc((string) ($party['phone'] ?? '')) ?>">
                <i class="bi bi-pencil-square"></i>
                Edit
              </button>
              <form method="post" action="<?= site_url('tax/itr-parties/delete/' . (int) $party['id']) ?>" onsubmit="return confirm('Delete this ITR party? This works only when no filing is linked to it.');">
                <?= csrf_field() ?>
                <button type="submit" class="btn-delete-party">
                  <i class="bi bi-trash3"></i>
                  Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <div class="pl-no-match" id="partyNoMatch" hidden>No matching parties found.</div>
    <?php endif; ?>
  </div>
</div>

<div class="pl-modal-overlay<?= $showModal ? ' open' : '' ?>" id="partyModalOverlay">
  <div class="pl-modal" role="dialog" aria-modal="true" aria-labelledby="partyModalTitle">
    <div class="pl-modal-head">
      <h3 id="partyModalTitle"><i class="bi <?= $isEditMode ? 'bi-pencil-square' : 'bi-person-plus-fill' ?>"></i><?= $isEditMode ? 'Edit ITR Party' : 'Add New ITR Party' ?></h3>
      <button class="pl-modal-close" id="closePartyModalBtn" aria-label="Close" type="button">&times;</button>
    </div>

    <form method="post" action="<?= $isEditMode ? site_url('tax/itr-parties/update/' . (int) ($editParty['id'] ?? 0)) : site_url('tax/itr-parties/save') ?>" id="partyModalForm">
      <?= csrf_field() ?>
      <div class="pl-modal-body">
        <div class="pl-form-grid">
          <div class="pl-field full">
            <label for="party_name">Party Name</label>
            <input type="text" id="party_name" name="party_name" value="<?= esc(old('party_name', (string) ($editParty['party_name'] ?? ''))) ?>" placeholder="Enter taxpayer full name" required>
          </div>
          <div class="pl-field">
            <label for="pan">PAN</label>
            <input type="text" id="pan" name="pan" value="<?= esc(old('pan', (string) ($editParty['pan'] ?? ''))) ?>" placeholder="ABCDE1234F" maxlength="10" required>
          </div>
          <div class="pl-field">
            <label for="dob">Date Of Birth</label>
            <input type="text" id="dob" name="dob" value="<?= esc(old('dob', $formatDob($editParty['dob'] ?? null))) ?>" placeholder="DD/MM/YYYY">
          </div>
          <div class="pl-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email', (string) ($editParty['email'] ?? ''))) ?>" placeholder="name@example.com">
          </div>
          <div class="pl-field">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= esc(old('phone', (string) ($editParty['phone'] ?? ''))) ?>" placeholder="10-digit mobile number" maxlength="10">
          </div>
        </div>
      </div>
      <div class="pl-modal-foot">
        <button type="button" class="btn-modal-cancel" id="closePartyModalBtn2">Cancel</button>
        <button type="submit" class="btn-modal-save" id="savePartyBtn">
          <i class="bi <?= $isEditMode ? 'bi-check2-circle' : 'bi-plus-circle' ?>"></i>
          <?= $isEditMode ? 'Update Party' : 'Save Party' ?>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
(() => {
  const overlay = document.getElementById('partyModalOverlay');
  const openBtn = document.getElementById('openAddPartyBtn');
  const emptyBtn = document.getElementById('emptyAddBtn');
  const closeBtn = document.getElementById('closePartyModalBtn');
  const closeBtn2 = document.getElementById('closePartyModalBtn2');
  const form = document.getElementById('partyModalForm');
  const title = document.getElementById('partyModalTitle');
  const saveBtn = document.getElementById('savePartyBtn');
  const search = document.getElementById('partySearch');
  const cards = Array.from(document.querySelectorAll('#partyCards .pl-card'));
  const noMatch = document.getElementById('partyNoMatch');
  const editButtons = Array.from(document.querySelectorAll('.js-edit-party'));
  const initialEditParty = <?= $editPartyJson ?>;

  if (!overlay || !form || !title || !saveBtn) {
    return;
  }

  const fieldPartyName = form.querySelector('[name="party_name"]');
  const fieldPan = form.querySelector('[name="pan"]');
  const fieldDob = form.querySelector('[name="dob"]');
  const fieldEmail = form.querySelector('[name="email"]');
  const fieldPhone = form.querySelector('[name="phone"]');

  function openModal() {
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    if (window.location.search.includes('edit=')) {
      window.location.href = '<?= site_url('tax/itr-parties') ?>';
    }
  }

  function setAddMode() {
    form.action = '<?= site_url('tax/itr-parties/save') ?>';
    title.innerHTML = '<i class="bi bi-person-plus-fill"></i>Add New ITR Party';
    saveBtn.innerHTML = '<i class="bi bi-plus-circle"></i>Save Party';
    fieldPartyName.value = '';
    fieldPan.value = '';
    fieldDob.value = '';
    fieldEmail.value = '';
    fieldPhone.value = '';
  }

  function setEditMode(data) {
    form.action = '<?= site_url('tax/itr-parties/update') ?>/' + data.id;
    title.innerHTML = '<i class="bi bi-pencil-square"></i>Edit ITR Party';
    saveBtn.innerHTML = '<i class="bi bi-check2-circle"></i>Update Party';
    fieldPartyName.value = data.party_name || '';
    fieldPan.value = data.pan || '';
    fieldDob.value = data.dob || '';
    fieldEmail.value = data.email || '';
    fieldPhone.value = data.phone || '';
  }

  openBtn?.addEventListener('click', () => {
    setAddMode();
    openModal();
  });

  emptyBtn?.addEventListener('click', () => {
    setAddMode();
    openModal();
  });

  editButtons.forEach((button) => {
    button.addEventListener('click', () => {
      setEditMode({
        id: button.dataset.id || '',
        party_name: button.dataset.name || '',
        pan: button.dataset.pan || '',
        dob: button.dataset.dob || '',
        email: button.dataset.email || '',
        phone: button.dataset.phone || '',
      });
      openModal();
    });
  });

  closeBtn?.addEventListener('click', closeModal);
  closeBtn2?.addEventListener('click', closeModal);
  overlay.addEventListener('click', (event) => {
    if (event.target === overlay) {
      closeModal();
    }
  });

  if (initialEditParty) {
    setEditMode(initialEditParty);
    openModal();
  }

  search?.addEventListener('input', () => {
    const query = search.value.trim().toLowerCase();
    let visibleCount = 0;

    cards.forEach((card) => {
      const haystack = [card.dataset.name, card.dataset.pan, card.dataset.email, card.dataset.phone].join(' ');
      const match = haystack.includes(query);
      card.hidden = !match;
      if (match) {
        visibleCount += 1;
      }
    });

    if (noMatch) {
      noMatch.hidden = visibleCount !== 0 || query === '';
    }
  });
})();
</script>
