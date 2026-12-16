<?php
$errors    = session()->getFlashdata('errors') ?? [];
$success   = session()->getFlashdata('success');
$error     = session()->getFlashdata('error');
$hasParties = ! empty($parties);

$periodStart = new DateTimeImmutable('2017-07-01');
$periodToday = new DateTimeImmutable('today');
$filingStartDay = 8;
$periodEnd = $periodToday->modify('first day of last month');
if ((int) $periodToday->format('d') >= $filingStartDay) {
    $periodEnd = $periodToday->modify('first day of this month');
}

$returnPeriodOptions = [];
for ($periodCursor = $periodStart; $periodCursor <= $periodEnd; $periodCursor = $periodCursor->modify('+1 month')) {
    $returnPeriodOptions[] = [
        'value' => $periodCursor->format('mY'),
        'label' => strtoupper($periodCursor->format('m/Y')),
    ];
}
$defaultReturnPeriod = $returnPeriodOptions !== [] ? end($returnPeriodOptions)['value'] : '';
$returnPeriodOptionsJson = json_encode($returnPeriodOptions, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

$activeSessions = 0;
$expiredSessions = 0;
$loginRequiredCount = 0;

foreach ($parties as $partyMetric) {

    $isAuthenticatedMetric =
        ! empty($partyMetric['is_authenticated']);

    $authExpiryMetric =
        isset($partyMetric['auth_expiry'])
        && is_numeric($partyMetric['auth_expiry'])
            ? (int) $partyMetric['auth_expiry']
            : null;

    $isExpiredMetric =
        $authExpiryMetric !== null
        && $authExpiryMetric <= time();

    if ($isAuthenticatedMetric) {

        $activeSessions++;

    } elseif ($isExpiredMetric) {

        $expiredSessions++;

    } else {

        $loginRequiredCount++;
    }
}

// Avatar colour palette (cycles by index)
$avatarColors = [
    ['#2563eb', '#dbeafe'], ['#7c3aed', '#ede9fe'], ['#0ea5a4', '#ccfbf1'],
    ['#ea580c', '#ffedd5'], ['#be185d', '#fce7f3'], ['#15803d', '#dcfce7'],
];
?>

<style>
/* ─── Shell ─────────────────────────────────────────────── */
.pl-shell { padding: 1.4rem; }
.pl-shell { padding-top: 0; }
/* ─── Hero ───────────────────────────────────────────────── */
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
  width: 260px; height: 260px;
  border-radius: 999px;
  background: rgba(255,255,255,.09);
  top: -110px; right: -60px;
}

.pl-hero::after {
  content: "";
  position: absolute;
  width: 140px; height: 140px;
  border-radius: 999px;
  background: rgba(255,255,255,.07);
  left: 40%; bottom: -60px;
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

/* ─── Toolbar ────────────────────────────────────────────── */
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

.pl-hero-metrics {
  display: flex;
  flex-wrap: wrap;
  gap: .7rem;
  position: relative;
  z-index: 1;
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

.pl-toolbar-copy {
  font-size: .82rem;
  color: #64748b;
  margin-top: .25rem;
}

.pl-empty-actions {
  display: flex;
  justify-content: center;
  gap: .65rem;
  flex-wrap: wrap;
}

.pl-empty-note {
  margin-top: .75rem;
  font-size: .8rem;
  color: #516276;
}

.pl-search:focus {
  outline: 0;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.pl-auth-copy {
  margin-top: .5rem;
  color: #64748b;
  font-size: .8rem;
  line-height: 1.55;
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

.pl-step-grid-note {
  margin-top: 1rem;
  border-radius: 16px;
  padding: .9rem 1rem;
  border: 1px solid rgba(15,23,42,.08);
  background: #f8fafc;
}

.pl-step-grid-note strong {
  display: block;
  font-size: .82rem;
  color: #0f172a;
  margin-bottom: .3rem;
}

.pl-step-grid-note p {
  margin: 0;
  font-size: .81rem;
  color: #64748b;
  line-height: 1.55;
}

.btn-add-party:hover { filter: brightness(1.07); transform: translateY(-1px); }
.btn-add-party:active { transform: translateY(0); }

/* ─── Party list ─────────────────────────────────────────── */
.pl-list-shell {
  display: flex;
  flex-direction: column;
  gap: .9rem;
}

.pl-list-head {
  display: grid;
  grid-template-columns: minmax(0, 2.2fr) minmax(0, 1.6fr) minmax(240px, 1.35fr) auto;
  gap: 1rem;
  align-items: center;
  padding: 0 1.15rem;
  font-size: .72rem;
  font-weight: 800;
  letter-spacing: .14em;
  text-transform: uppercase;
  color: #64748b;
}

.pl-cards {
  display: flex;
  flex-direction: column;
  gap: .9rem;
}

.pl-card {
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(248,250,252,.96));
  border: 1px solid rgba(148,163,184,.18);
  border-radius: 24px;
  box-shadow: 0 18px 45px rgba(15,23,42,.08);
  transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}

.pl-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 24px 56px rgba(15,23,42,.11);
  border-color: rgba(37,99,235,.24);
}

.pl-card::before {
  content: "";
  position: absolute;
  inset: 0 auto 0 0;
  width: 5px;
  background: linear-gradient(180deg, var(--accent, #2563eb), rgba(148,163,184,.45));
}

.pl-card-main {
  display: grid;
  grid-template-columns: minmax(0, 2.2fr) minmax(0, 1.6fr) minmax(240px, 1.35fr) auto;
  gap: 1rem;
  align-items: center;
  padding: 1.15rem 1.2rem 1.15rem 1.45rem;
}

.pl-card-top {
  display: flex;
  align-items: center;
  gap: 1rem;
  min-width: 0;
}

.pl-avatar {
  width: 58px;
  height: 58px;
  border-radius: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.18rem;
  font-weight: 900;
  letter-spacing: -.04em;
  flex-shrink: 0;
  box-shadow: inset 0 1px 0 rgba(255,255,255,.45), 0 12px 24px rgba(37,99,235,.12);
  background: var(--av-bg, #dbeafe);
  color: var(--av-fg, #2563eb);
}

.pl-card-name-wrap {
  display: flex;
  flex-direction: column;
  gap: .42rem;
  min-width: 0;
}

.pl-card-name {
  font-size: 1.08rem;
  font-weight: 900;
  color: #0f172a;
  line-height: 1.2;
}

.pl-card-period {
  display: flex;
  align-items: center;
  gap: .45rem;
  flex-wrap: wrap;
}

.pl-period-fy,
.pl-period-rp {
  display: inline-flex;
  align-items: center;
  min-height: 28px;
  padding: 0 .68rem;
  border-radius: 999px;
  font-size: .75rem;
  font-weight: 800;
  line-height: 1;
}

.pl-period-fy {
  background: linear-gradient(135deg, #eef4ff, #dbeafe);
  color: #1d4ed8;
  border: 1px solid #bfd7ff;
}

.pl-period-rp {
  background: linear-gradient(135deg, #ecfdf5, #d1fae5);
  color: #047857;
  border: 1px solid #a7f3d0;
}

.pl-card-subtitle {
  display: flex;
  flex-wrap: wrap;
  gap: .5rem;
  align-items: center;
  font-size: .8rem;
  color: #64748b;
}

.pl-gstin-badge {
  display: inline-flex;
  align-items: center;
  min-height: 30px;
  max-width: 100%;
  padding: 0 .7rem;
  border-radius: 999px;
  font-family: Consolas, Monaco, monospace;
  font-size: .79rem;
  background: rgba(37,99,235,.08);
  color: #1d4ed8;
  border: 1px solid rgba(37,99,235,.12);
  font-weight: 700;
  letter-spacing: .03em;
}

.pl-card-meta {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .7rem .9rem;
}

.pl-meta-row {
  display: flex;
  align-items: flex-start;
  gap: .6rem;
  font-size: .84rem;
  color: #334155;
  min-width: 0;
}

.pl-meta-row i {
  margin-top: .12rem;
  font-size: .88rem;
  color: #94a3b8;
  width: 16px;
  flex-shrink: 0;
}

.pl-meta-stack {
  display: flex;
  flex-direction: column;
  gap: .12rem;
  min-width: 0;
}

.pl-meta-label {
  font-size: .68rem;
  font-weight: 800;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: #94a3b8;
}

.pl-meta-value {
  font-weight: 700;
  color: #0f172a;
  word-break: break-word;
}

.pl-type-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 28px;
  width: fit-content;
  padding: 0 .72rem;
  border-radius: 999px;
  background: rgba(14,165,164,.12);
  border: 1px solid rgba(14,165,164,.22);
  color: #0f766e;
  font-size: .76rem;
  font-weight: 800;
  letter-spacing: .02em;
}

.pl-card-status {
  display: flex;
  flex-direction: column;
  gap: .55rem;
  min-width: 0;
}

.pl-card-footer {
  display: flex;
  justify-content: flex-end;
}

.btn-select-party {
  min-width: 150px;
  border: 0;
  border-radius: 14px;
  padding: .78rem 1rem;
  font-size: .82rem;
  font-weight: 800;
  color: #fff;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .35rem;
  transition: filter .15s;
  text-decoration: none;
}

.btn-select-party:hover { filter: brightness(1.1); }

.btn-reauth-party {
  min-width: 150px;
  border: 0;
  border-radius: 14px;
  padding: .78rem 1rem;
  font-size: .82rem;
  font-weight: 800;
  color: #fff;
  background: linear-gradient(135deg, #ef4444, #dc2626);
  box-shadow: 0 8px 18px rgba(239,68,68,.24);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .35rem;
  transition: filter .15s, transform .12s, box-shadow .15s;
}

.btn-reauth-party:hover {
  filter: brightness(1.04);
  transform: translateY(-1px);
  box-shadow: 0 12px 24px rgba(239,68,68,.28);
}

.btn-reauth-party.warn {
  color: #fff;
  background: linear-gradient(135deg, #f59e0b, #d97706);
  box-shadow: 0 8px 18px rgba(245,158,11,.24);
}

.btn-reauth-party.warn:hover {
  box-shadow: 0 12px 24px rgba(245,158,11,.28);
}

/* ─── Empty state ────────────────────────────────────────── */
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
  max-width: 300px;
  margin: 0 auto .9rem;
}

/* ─── Alert ──────────────────────────────────────────────── */
.pl-alert-success {
  border: 1px solid rgba(34,197,94,.25);
  background: rgba(34,197,94,.1);
  color: #166534;
  border-radius: 12px;
  padding: .7rem .9rem;
  font-size: .86rem;
  font-weight: 700;
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  gap: .5rem;
}

.pl-alert-error {
  border: 1px solid rgba(239,68,68,.25);
  background: rgba(239,68,68,.08);
  color: #b91c1c;
  border-radius: 12px;
  padding: .7rem .9rem;
  font-size: .86rem;
  font-weight: 700;
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  gap: .5rem;
}

.pl-auth-status {
  display: flex;
  align-items: flex-start;
}

.pl-auth-pill {
  display: inline-flex;
  align-items: center;
  gap: .38rem;
  width: fit-content;
  min-height: 31px;
  padding: 0 .7rem;
  border-radius: 999px;
  font-size: .75rem;
  font-weight: 800;
  letter-spacing: .04em;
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

.pl-auth-pill.bad {
  color: #b91c1c;
  background: rgba(239,68,68,.1);
  border: 1px solid rgba(239,68,68,.18);
}

.pl-auth-copy {
  font-size: .8rem;
  color: #64748b;
  line-height: 1.55;
}

.pl-no-match {
  text-align: center;
  padding: 1.2rem;
  border-radius: 18px;
  border: 1px dashed rgba(148,163,184,.35);
  background: rgba(248,250,252,.92);
  color: #64748b;
  font-weight: 700;
}

/* ─── Modal ──────────────────────────────────────────────── */
.pl-modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  padding: 12px;
  background: rgba(2,6,23,.48);
  z-index: 1050;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(4px);
  overflow-y: auto;
}

.pl-modal-overlay.open { display: flex; }

.pl-modal {
  background: #fff;
  border-radius: 22px;
  width: min(540px, 95vw);
  max-height: calc(100vh - 24px);
  box-shadow: 0 32px 80px rgba(2,6,23,.2);
  animation: plSlideIn .22s cubic-bezier(.34,1.4,.64,1);
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.pl-modal > div[id^="otpStep"] {
  display: flex;
  flex-direction: column;
  min-height: 0;
}

@keyframes plSlideIn {
  from { transform: translateY(-28px) scale(.97); opacity: 0; }
  to   { transform: translateY(0) scale(1);       opacity: 1; }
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
  transition: background .15s, color .15s;
}

.pl-modal-close:hover { background: rgba(220,38,38,.1); color: #dc2626; }

.pl-modal-body {
  padding: 1.3rem 1.3rem 0;
  overflow-y: auto;
  min-height: 0;
}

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

.pl-field input,
.pl-field select {
  border: 1.5px solid rgba(2,6,23,.12);
  border-radius: 11px;
  padding: .65rem .8rem;
  font-size: .9rem;
  background: #f8fafc;
  transition: border-color .15s, box-shadow .15s, background .15s;
}

.pl-field input:focus,
.pl-field select:focus {
  outline: 0;
  border-color: #2563eb;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(37,99,235,.11);
}

.pl-field-error {
  color: #dc2626;
  font-size: .74rem;
  font-weight: 600;
}

.pl-modal-foot {
  padding: 1rem 1.3rem 1.3rem;
  display: flex;
  justify-content: flex-end;
  gap: .6rem;
  flex-shrink: 0;
  background: #fff;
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
  transition: background .15s;
}

.btn-modal-cancel:hover { background: #f1f5f9; }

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
  transition: filter .15s;
}

.btn-modal-save:hover { filter: brightness(1.07); }

.pl-no-match {
  grid-column: 1 / -1;
  text-align: center;
  padding: 2rem;
  color: #94a3b8;
  font-size: .9rem;
  font-weight: 600;
}
</style>

<div class="pl-shell">

  <!-- Hero -->
  <div class="pl-hero">
    <div class="pl-hero-text">
      <h2>GST Party Master</h2>
      <p>Manage authenticated GST registrations, monitor login readiness, and open the correct filing workspace without exposing API or payload details to end users.</p>
    </div>
    <div class="pl-hero-metrics">
      <div class="pl-hero-stat">
        <div class="stat-num"><?= count($parties) ?></div>
        <div class="stat-lbl">Parties<br>Saved</div>
      </div>
      <div class="pl-hero-stat">
        <div class="stat-num"><?= $activeSessions ?></div>
        <div class="stat-lbl">Active<br>Logins</div>
      </div>
      <div class="pl-hero-stat">
        <div class="stat-num"><?= $expiredSessions + $loginRequiredCount ?></div>
        <div class="stat-lbl">Need<br>Attention</div>
      </div>
    </div>
  </div>

  <!-- Success alert -->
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

  <!-- Toolbar -->
  <div class="pl-toolbar">
    <div>
      <div class="pl-search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="partySearch" class="pl-search" placeholder="Search party name or GSTIN…">
      </div>
      <!-- <div class="pl-toolbar-copy">Filter across GSTIN, business name, and workspace readiness.</div> -->
    </div>
    <button class="btn-add-party" id="openAddPartyBtn">
      <i class="bi bi-plus-lg"></i>Add Party
    </button>
  </div>

  <!-- Party list -->
  <div class="pl-list-shell">
    <?php if ($hasParties): ?>
      <!-- <div class="pl-list-head" aria-hidden="true">
        <span>Party</span>
        <span>Profile</span>
        <span>Status</span>
        <span>Action</span>
      </div> -->
    <?php endif; ?>

    <div class="pl-cards" id="partyCards">
      <?php if (! $hasParties): ?>
      <div class="pl-empty">
        <div class="pl-empty-icon"><i class="bi bi-people"></i></div>
        <h4>No GST workspaces yet</h4>
        <p>Add a GST registration to start OTP authentication, unlock return types, and manage GSTR-1 and GSTR-2B workspaces from one place.</p>
        <div class="pl-empty-actions">
          <button class="btn-add-party" id="emptyAddBtn" style="margin: 0 auto;">
            <i class="bi bi-plus-lg"></i>Add First Party
          </button>
        </div>
        <div class="pl-empty-note">Trade name and state code are validated from GSTIN before OTP is requested.</div>
      </div>
    <?php else: ?>
      <?php foreach ($parties as $i => $party):
        $c        = $avatarColors[$i % count($avatarColors)];
        $words    = array_filter(explode(' ', trim((string) $party['party_name'])));
        $initials = strtoupper(implode('', array_map(fn($w) => $w[0], array_slice(array_values($words), 0, 2))));
        $gstType  = 'Regular';
        $isAuthenticated =
            ! empty($party['is_authenticated']);

        $authExpiry =
            isset($party['auth_expiry'])
            && is_numeric($party['auth_expiry'])
                ? (int) $party['auth_expiry']
                : null;

        $isExpired =
            $authExpiry !== null
            && $authExpiry <= time();
             
        $returnPeriod = (string) ($party['return_period'] ?? '');
        $formattedReturnPeriod = preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/', $returnPeriod, $matches) ? $matches[1] . '/' . $matches[2] : '';
        $financialYear = '';
        if ($formattedReturnPeriod !== '') {
            $rpMonth = (int) $matches[1];
            $rpYear  = (int) $matches[2];
            if ($rpMonth >= 4) {
                $financialYear = 'FY ' . $rpYear . '-' . substr((string)($rpYear + 1), 2);
            } else {
                $financialYear = 'FY ' . ($rpYear - 1) . '-' . substr((string)$rpYear, 2);
            }
        }
        if ($isAuthenticated) {

            $authClass = 'ok';
            $authIcon = 'bi-shield-check';
            $authLabel = 'Login active';

            $authCopy =
                'Return access is enabled'
                . ($formattedReturnPeriod !== ''
                    ? ' for ' . $formattedReturnPeriod
                    : '')
                . ($authExpiry !== null
                    ? ' until ' . date('d M Y, h:i A', $authExpiry)
                    : '.');

            $primaryActionClass = 'btn-select-party';
            $primaryActionIcon = 'bi-arrow-right-circle';
            $primaryActionLabel = 'File Return';
            $primaryActionType = 'link';

        } elseif ($isExpired) {

            $authClass = 'bad';
            $authIcon = 'bi-shield-x';
            $authLabel = 'Login expired';

            $authCopy =
                'Your GST login session ended'
                . ($formattedReturnPeriod !== ''
                    ? ' for ' . $formattedReturnPeriod
                    : '')
                . '. Re-authenticate to continue filing.';

            $primaryActionClass = 'btn-reauth-party';
            $primaryActionIcon = 'bi-arrow-clockwise';
            $primaryActionLabel = 'Re-login';
            $primaryActionType = 'reauth';

        } else {

            $authClass = 'warn';
            $authIcon = 'bi-shield-exclamation';
            $authLabel = 'Login required';

            $authCopy =
                'This party needs GST OTP verification before returns can be opened.';

            $primaryActionClass = 'btn-reauth-party warn';
            $primaryActionIcon = 'bi-shield-lock';
            $primaryActionLabel = 'Login';
            $primaryActionType = 'reauth';
        }
      ?>
        <div class="pl-card"
             style="--accent:<?= $c[0] ?>;"
             data-name="<?= esc(strtolower((string) $party['party_name'])) ?>"
             data-gstin="<?= esc(strtolower((string) $party['party_gstin'])) ?>"
             data-party-id="<?= esc((string) ($party['id'] ?? '')) ?>"
             data-username="<?= esc((string) ($party['username'] ?? $party['party_name'] ?? '')) ?>"
             data-state-code="<?= esc((string) ($party['state_code'] ?? '')) ?>"
             data-return-period="<?= esc((string) ($party['return_period'] ?? '')) ?>">
          <div class="pl-card-main">
            <div class="pl-card-top">
              <div class="pl-avatar" style="--av-bg:<?= $c[1] ?>;--av-fg:<?= $c[0] ?>">
                <?= esc($initials) ?>
              </div>
              <div class="pl-card-name-wrap">
                <div class="pl-card-name"><?= esc($party['party_name']) ?></div>
                <?php if ($financialYear !== '' || $formattedReturnPeriod !== ''): ?>
                <div class="pl-card-period">
                  <?php if ($financialYear !== ''): ?><span class="pl-period-fy"><?= esc($financialYear) ?></span><?php endif; ?>
                  <?php if ($formattedReturnPeriod !== ''): ?><span class="pl-period-rp"><?= esc($formattedReturnPeriod) ?></span><?php endif; ?>
                </div>
                <?php endif; ?>
                <div class="pl-card-subtitle">
                  <span class="pl-gstin-badge"><?= esc($party['party_gstin']) ?></span>
                  <?php if (! empty($party['state_code'])): ?>
                    <span>State Code <?= esc($party['state_code']) ?></span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <div class="pl-card-meta">
              <div class="pl-meta-row">
                <i class="bi bi-patch-check"></i>
                <div class="pl-meta-stack">
                  <span class="pl-meta-label">GST Type</span>
                  <span class="pl-type-badge"><?= esc($gstType) ?></span>
                </div>
              </div>
              <?php if (! empty($party['contact_name'])): ?>
              <div class="pl-meta-row">
                <i class="bi bi-person"></i>
                <div class="pl-meta-stack">
                  <span class="pl-meta-label">Contact</span>
                  <span class="pl-meta-value"><?= esc($party['contact_name']) ?></span>
                </div>
              </div>
              <?php endif; ?>
              <?php if (! empty($party['phone'])): ?>
              <div class="pl-meta-row">
                <i class="bi bi-telephone"></i>
                <div class="pl-meta-stack">
                  <span class="pl-meta-label">Phone</span>
                  <span class="pl-meta-value"><?= esc($party['phone']) ?></span>
                </div>
              </div>
              <?php endif; ?>
              <?php if (! empty($party['state_code'])): ?>
              <div class="pl-meta-row">
                <i class="bi bi-geo-alt"></i>
                <div class="pl-meta-stack">
                  <span class="pl-meta-label">Jurisdiction</span>
                  <span class="pl-meta-value">State Code <?= esc($party['state_code']) ?></span>
                </div>
              </div>
              <?php endif; ?>
            </div>

            <div class="pl-card-status">
              <div class="pl-auth-status">
                <div class="pl-auth-pill <?= esc($authClass) ?>">
                  <i class="bi <?= esc($authIcon) ?>"></i>
                  <?= esc($authLabel) ?>
                </div>
              </div>
              <div class="pl-auth-copy"><?= esc($authCopy) ?></div>
            </div>

            <div class="pl-card-footer">
              <?php if ($primaryActionType === 'link'): ?>
                <a href="<?= site_url('tax/gst-ledger-balance/' . esc($party['id'])) ?>" class="<?= esc($primaryActionClass) ?>">
                  <i class="bi <?= esc($primaryActionIcon) ?>"></i> <?= esc($primaryActionLabel) ?>
                </a>

                 <!-- <a href="<?= site_url('tax/gst-return-before/' . esc($party['id'])) ?>" class="<?= esc($primaryActionClass) ?>">
                  <i class="bi <?= esc($primaryActionIcon) ?>"></i> <?= esc($primaryActionLabel) ?>
                </a> -->

              <?php else: ?>
                <button type="button" class="<?= esc($primaryActionClass) ?> js-reauth-party">
                  <i class="bi <?= esc($primaryActionIcon) ?>"></i><?= esc($primaryActionLabel) ?>
                </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <div class="pl-no-match" id="noMatch" style="display:none;">No parties match your search.</div>
      <?php endif; ?>
    </div>
  </div>

</div>

<!-- Add Party Modal -->
<div class="pl-modal-overlay" id="addPartyOverlay">
  <div class="pl-modal" role="dialog" aria-modal="true" aria-labelledby="plModalTitle">
    <div class="pl-modal-head">
      <h3 id="plModalTitle"><i class="bi bi-person-plus-fill"></i>Add New Party</h3>
      <button class="pl-modal-close" id="closeAddPartyBtn" aria-label="Close">&times;</button>
    </div>

    <div id="otpStep1">
      <div class="pl-modal-body">
        <div class="pl-flow-badge" id="step1Badge">Step 1 of 2</div>
        <div class="pl-flow-title" id="step1Title">Enter GSTIN details</div>
        <div class="pl-flow-copy" id="step1Copy">Use GSTIN number, username, state code, and return period to request OTP. After that only the OTP screen will remain.</div>
        <div class="pl-otp-sent-info" id="reauthSummary" style="display:none; margin-top: 1rem;">
          <i class="bi bi-arrow-repeat"></i>
          <div>
            <strong id="reauthGstinDisplay"></strong>
            <div class="pl-otp-muted">Your saved GST username and state code will be reused for re-authentication.</div>
          </div>
        </div>
        <div class="pl-form-grid pl-otp-grid">
          <div class="pl-field full" id="gstinFieldWrap">
            <label for="party_gstin">GSTIN Number *</label>
            <input id="party_gstin" type="text" maxlength="15" placeholder="15-character GSTIN" required>
          </div>
          <div class="pl-field full" id="usernameFieldWrap">
            <label for="party_username">Username *</label>
            <input id="party_username" type="text" maxlength="80" placeholder="GST portal username" required>
          </div>
          <div class="pl-field full" id="partyNameFieldWrap">
            <label for="party_name_display">Trade Name</label>
            <input id="party_name_display" type="text" placeholder="Auto-fetched trade name from GSTIN" disabled readonly>
          </div>
          <div class="pl-field" id="stateCodeFieldWrap">
            <label for="party_state_code">State Code *</label>
            <input id="party_state_code" type="text" maxlength="2" placeholder="27" required disabled readonly>
          </div>
          <div class="pl-field full" id="returnPeriodFieldWrap">
            <input id="party_return_period" type="hidden" value="<?= esc($defaultReturnPeriod) ?>" required>
            <div class="pl-period-picker" aria-label="Return period picker">
              <div class="pl-period-col">
                <label for="period_financial_year">Financial Year <span>*</span></label>
                <select id="period_financial_year" required></select>
              </div>
              <div class="pl-period-col">
                <label for="period_quarter">Quarter <span>*</span></label>
                <select id="period_quarter" required></select>
              </div>
              <div class="pl-period-col">
                <label for="period_month">Period <span>*</span></label>
                <select id="period_month" required></select>
              </div>
            </div>
          </div>
        </div>
        <div class="pl-step-tip" id="step1Tip"><i class="bi bi-info-circle"></i>State code is auto-filled from the first 2 digits of the GSTIN number. Return periods are listed from 07/2017 onward, and the current month appears only from the 8th of that month. The API receives the selected value in MMYYYY format.</div>
        <div class="pl-step-grid-note">
          <strong>What happens next</strong>
          <p>We validate the GSTIN, request an OTP from the existing GST integration, and create the party workspace only after OTP verification succeeds. Raw API payloads are never shown in this screen.</p>
        </div>
        <div id="step1Error" class="pl-otp-error" style="display:none;"></div>
      </div>
      <div class="pl-modal-foot">
        <button type="button" class="btn-modal-cancel" id="closeAddPartyBtn2">Cancel</button>
        <button type="button" class="btn-modal-otp" id="btnGetOtp">
          <i class="bi bi-send"></i>Get OTP
        </button>
      </div>
    </div>

    <div id="otpStep2" style="display:none;">
      <div class="pl-modal-body">
        <div class="pl-flow-badge pl-flow-badge-verify">Step 2 of 2</div>
        <div class="pl-flow-title">Verify OTP</div>
        <div class="pl-flow-copy">Enter the 6-digit OTP. After successful verification the party will be added automatically.</div>
        <div class="pl-otp-sent-info">
          <i class="bi bi-shield-lock-fill"></i>
          <div>
            <strong id="otpGstinDisplay"></strong>
            <div class="pl-otp-muted">OTP sent to registered mobile/email</div>
          </div>
        </div>
        <div class="pl-otp-input-wrap">
          <label for="otpBox0">Enter 6-digit OTP</label>
          <div class="pl-otp-boxes">
            <input type="text" maxlength="1" class="pl-otp-box" id="otpBox0" data-idx="0" inputmode="numeric" autocomplete="one-time-code">
            <input type="text" maxlength="1" class="pl-otp-box" data-idx="1" inputmode="numeric">
            <input type="text" maxlength="1" class="pl-otp-box" data-idx="2" inputmode="numeric">
            <input type="text" maxlength="1" class="pl-otp-box" data-idx="3" inputmode="numeric">
            <input type="text" maxlength="1" class="pl-otp-box" data-idx="4" inputmode="numeric">
            <input type="text" maxlength="1" class="pl-otp-box" data-idx="5" inputmode="numeric">
          </div>
        </div>
        <div id="step2Error" class="pl-otp-error" style="display:none;"></div>
      </div>
      <div class="pl-modal-foot pl-modal-foot-between">
        <button type="button" class="btn-modal-back" id="btnBackStep1">
          <i class="bi bi-arrow-left"></i>Back
        </button>
        <button type="button" class="btn-modal-verify" id="btnVerifyOtp">
          <i class="bi bi-check-circle"></i>Verify OTP
        </button>
      </div>
    </div>

    <div id="otpStep3" style="display:none;">
      <div class="pl-modal-body pl-success-body">
        <div class="pl-success-ring">
          <i class="bi bi-check-lg"></i>
        </div>
        <div class="pl-flow-title">Party Added</div>
        <div class="pl-flow-copy" id="successPartyName"></div>
      </div>
      <div class="pl-modal-foot pl-modal-foot-center">
        <button type="button" class="btn-modal-otp" id="btnDone">
          <i class="bi bi-check2"></i>Done
        </button>
      </div>
    </div>
  </div>
</div>

<style>
.pl-otp-grid {
  margin-top: 1rem;
}

.pl-period-picker {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1rem;
  padding: 1rem;
  border: 1px solid rgba(15,23,42,.08);
  border-radius: 18px;
  background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
}

.pl-period-col {
  display: flex;
  flex-direction: column;
  gap: .4rem;
}

.pl-period-col label {
  display: flex;
  align-items: center;
  gap: .18rem;
  margin: 0;
  font-size: .78rem;
  font-weight: 800;
  color: #111827;
}

.pl-period-col label span {
  color: #dc2626;
}

.pl-period-col select {
  width: 100%;
  height: 56px;
  padding: .85rem 2.6rem .85rem 1rem;
  border: 1.5px solid rgba(15,23,42,.14);
  border-radius: 0;
  background: #fff;
  color: #334155;
  font-size: .88rem;
  font-weight: 500;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 20 20'%3E%3Cpath fill='%2364748b' d='M5.5 7.5L10 12l4.5-4.5' stroke='%2364748b' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right .9rem center;
}

.pl-period-col select:focus {
  outline: 0;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37,99,235,.12);
}

.pl-flow-badge {
  display: inline-flex;
  align-items: center;
  padding: .28rem .62rem;
  border-radius: 999px;
  background: rgba(37,99,235,.1);
  color: #1d4ed8;
  font-size: .74rem;
  font-weight: 800;
  letter-spacing: .35px;
  text-transform: uppercase;
}

.pl-flow-badge-verify {
  background: rgba(14,165,164,.12);
  color: #0f766e;
}

.pl-flow-title {
  margin-top: .8rem;
  font-size: 1.22rem;
  font-weight: 900;
  color: #0f172a;
}

.pl-flow-copy {
  margin-top: .35rem;
  color: #64748b;
  font-size: .88rem;
  line-height: 1.6;
}

.pl-step-tip {
  margin-top: 1rem;
  display: flex;
  align-items: flex-start;
  gap: .5rem;
  padding: .8rem .9rem;
  border-radius: 14px;
  background: linear-gradient(135deg, rgba(37,99,235,.06), rgba(124,58,237,.05));
  color: #475569;
  font-size: .82rem;
}

.pl-step-tip i {
  color: #2563eb;
  margin-top: .05rem;
}

.pl-otp-error {
  margin-top: .9rem;
  padding: .7rem .85rem;
  border-radius: 12px;
  background: rgba(220,38,38,.08);
  border: 1px solid rgba(220,38,38,.16);
  color: #b91c1c;
  font-size: .82rem;
  font-weight: 700;
}

.pl-otp-sent-info {
  display: flex;
  align-items: center;
  gap: .8rem;
  padding: 1rem;
  border-radius: 18px;
  background: linear-gradient(135deg, rgba(14,165,164,.08), rgba(37,99,235,.05));
  border: 1px solid rgba(14,165,164,.18);
}

.pl-otp-sent-info i {
  font-size: 1.65rem;
  color: #0f766e;
}

.pl-otp-sent-info strong {
  display: block;
  color: #0f172a;
  font-size: .96rem;
}

.pl-otp-muted {
  color: #64748b;
  font-size: .82rem;
  margin-top: .12rem;
}

.pl-otp-input-wrap {
  margin-top: 1.2rem;
}

.pl-otp-input-wrap label {
  display: block;
  font-size: .73rem;
  font-weight: 700;
  color: #334155;
  text-transform: uppercase;
  letter-spacing: .4px;
  margin-bottom: .55rem;
}

.pl-otp-boxes {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: .55rem;
}

.pl-otp-box {
  height: 58px;
  border: 2px solid rgba(2,6,23,.1);
  border-radius: 14px;
  text-align: center;
  font-size: 1.45rem;
  font-weight: 900;
  color: #0f172a;
  background: #f8fafc;
  transition: border-color .15s, box-shadow .15s, transform .15s;
}

.pl-otp-box:focus {
  outline: 0;
  border-color: #2563eb;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(37,99,235,.12);
  transform: translateY(-1px);
}

.btn-modal-otp,
.btn-modal-verify {
  border: 0;
  border-radius: 10px;
  padding: .6rem 1.25rem;
  font-size: .87rem;
  font-weight: 700;
  color: #fff;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  transition: filter .15s, transform .12s;
}

.btn-modal-otp {
  background: linear-gradient(135deg, #2563eb, #7c3aed);
  box-shadow: 0 6px 16px rgba(37,99,235,.28);
}

.btn-modal-verify {
  background: linear-gradient(135deg, #22c55e, #16a34a);
  box-shadow: 0 6px 16px rgba(34,197,94,.28);
}

.btn-modal-otp:hover,
.btn-modal-verify:hover {
  filter: brightness(1.06);
  transform: translateY(-1px);
}

.btn-modal-otp:disabled,
.btn-modal-verify:disabled {
  opacity: .62;
  cursor: not-allowed;
  transform: none;
  filter: none;
}

.btn-modal-back {
  border: 1px solid rgba(2,6,23,.12);
  border-radius: 10px;
  padding: .6rem 1rem;
  font-size: .87rem;
  font-weight: 700;
  color: #475569;
  background: #f8fafc;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: .35rem;
}

.btn-modal-back:hover {
  background: #f1f5f9;
}

.pl-modal-foot-between {
  justify-content: space-between;
}

.pl-modal-foot-center {
  justify-content: center;
}

.pl-success-body {
  text-align: center;
  padding: 2.2rem 1.3rem 1.2rem;
}

.pl-success-ring {
  width: 74px;
  height: 74px;
  margin: 0 auto .9rem;
  border-radius: 999px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #22c55e, #16a34a);
  color: #fff;
  font-size: 2rem;
  box-shadow: 0 14px 34px rgba(34,197,94,.26);
}

.pl-debug-otp {
  margin-top: .85rem;
  padding: .6rem .75rem;
  border-radius: 10px;
  background: rgba(245,158,11,.12);
  border: 1px solid rgba(245,158,11,.22);
  color: #92400e;
  font-size: .78rem;
  font-weight: 700;
  text-align: center;
}

@media (max-width: 960px) {
  .pl-list-head {
    display: none;
  }

  .pl-card-main {
    grid-template-columns: 1fr;
    gap: .95rem;
  }

  .pl-card-footer {
    justify-content: flex-start;
  }
}

@media (max-width: 560px) {
  .pl-list-head {
    display: none;
  }

  .pl-card-main {
    grid-template-columns: 1fr;
    gap: .95rem;
    padding: 1rem;
  }

  .pl-card {
    border-radius: 20px;
  }

  .pl-card-top {
    align-items: flex-start;
  }

  .pl-avatar {
    width: 50px;
    height: 50px;
    border-radius: 16px;
  }

  .pl-card-name {
    font-size: .98rem;
  }

  .pl-card-meta {
    grid-template-columns: 1fr;
  }

  .pl-card-footer,
  .btn-select-party,
  .btn-reauth-party {
    width: 100%;
  }

  .pl-period-picker {
    grid-template-columns: 1fr;
    gap: .8rem;
  }

  .pl-otp-boxes {
    gap: .38rem;
  }

  .pl-otp-box {
    height: 52px;
    font-size: 1.2rem;
  }
}
</style>

<script>
(function () {
  const overlay = document.getElementById('addPartyOverlay');
  const openBtn = document.getElementById('openAddPartyBtn');
  const emptyBtn = document.getElementById('emptyAddBtn');
  const close1 = document.getElementById('closeAddPartyBtn');
  const close2 = document.getElementById('closeAddPartyBtn2');

  const step1 = document.getElementById('otpStep1');
  const step2 = document.getElementById('otpStep2');
  const step3 = document.getElementById('otpStep3');
  const err1 = document.getElementById('step1Error');
  const err2 = document.getElementById('step2Error');
  const modalTitle = document.getElementById('plModalTitle');
  const step1Badge = document.getElementById('step1Badge');
  const step1Title = document.getElementById('step1Title');
  const step1Copy = document.getElementById('step1Copy');
  const step1Tip = document.getElementById('step1Tip');
  const reauthSummary = document.getElementById('reauthSummary');
  const reauthGstinDisplay = document.getElementById('reauthGstinDisplay');
  const gstinFieldWrap = document.getElementById('gstinFieldWrap');
  const usernameFieldWrap = document.getElementById('usernameFieldWrap');
  const partyNameFieldWrap = document.getElementById('partyNameFieldWrap');
  const stateCodeFieldWrap = document.getElementById('stateCodeFieldWrap');
  const returnPeriodFieldWrap = document.getElementById('returnPeriodFieldWrap');

  const gstinInput = document.getElementById('party_gstin');
  const usernameInput = document.getElementById('party_username');
  const partyNameInput = document.getElementById('party_name_display');
  const stateCodeInput = document.getElementById('party_state_code');
  const returnPeriodInput = document.getElementById('party_return_period');
  const financialYearInput = document.getElementById('period_financial_year');
  const quarterInput = document.getElementById('period_quarter');
  const monthInput = document.getElementById('period_month');
  const otpGstinDisplay = document.getElementById('otpGstinDisplay');
  const otpStatusCopy = step2 ? step2.querySelector('.pl-otp-muted') : null;
  const successPartyName = document.getElementById('successPartyName');
  const otpBoxes = Array.from(document.querySelectorAll('.pl-otp-box'));

  const btnGetOtp = document.getElementById('btnGetOtp');
  const btnVerifyOtp = document.getElementById('btnVerifyOtp');
  const btnBack = document.getElementById('btnBackStep1');
  const btnDone = document.getElementById('btnDone');
  const defaultReturnPeriod = '<?= esc($defaultReturnPeriod) ?>';
  const returnPeriodOptions = <?= $returnPeriodOptionsJson ?: '[]' ?>;
  const monthNames = {
    '01': 'January', '02': 'February', '03': 'March', '04': 'April',
    '05': 'May', '06': 'June', '07': 'July', '08': 'August',
    '09': 'September', '10': 'October', '11': 'November', '12': 'December'
  };
  const quarterLabels = {
    Q1: 'Quarter 1 (Apr - Jun)',
    Q2: 'Quarter 2 (Jul - Sep)',
    Q3: 'Quarter 3 (Oct - Dec)',
    Q4: 'Quarter 4 (Jan - Mar)'
  };
  let lastPartyNameLookupGstin = '';
  let pendingPartyNameLookupGstin = '';
  let reauthPartyId = '';
  let modalMode = 'add';

  const csrfName = '<?= csrf_token() ?>';
  let csrfHash = '<?= csrf_hash() ?>';

  function updateCsrf(data) {
    if (data && data.csrfHash) {
      csrfHash = data.csrfHash;
    }
  }

  function showError(node, message) {
    node.textContent = message;
    node.style.display = '';
  }

  function clearError(node) {
    node.style.display = 'none';
    node.textContent = '';
  }

  function clearPartyName() {
    partyNameInput.value = '';
    lastPartyNameLookupGstin = '';
    pendingPartyNameLookupGstin = '';
  }

  function fetchPartyNameByGstin(normalizedGstin) {
    console.log("GSTIN Party Search API call started for:", normalizedGstin);
    return fetch('<?= site_url('tax/gst-parties/search-gstin') ?>?gstin=' + encodeURIComponent(normalizedGstin), {
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(async function (response) {
      const text = await response.text();
      console.log(`GSTIN Party Search Response status: ${response.status} ${response.statusText}`);
      try {
        const data = JSON.parse(text);
        console.log("GSTIN Party Search Parsed data:", data);
        return data;
      } catch (e) {
        console.error("Failed to parse GSTIN Party Search response as JSON:", e);
        console.error("Raw response body:", text);
        return { ok: false, message: "Invalid server response format (expected JSON)." };
      }
    }).catch(function (err) {
      console.error("GSTIN Party Search network error:", err);
      return { ok: false, message: "Network connection error while fetching GST details." };
    });
  }

  function applyPartyNameLookup(showLookupErrors) {
    if (modalMode !== 'add') {
      return Promise.resolve();
    }

    const normalizedGstin = gstinInput.value.trim().toUpperCase();
    if (! /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/.test(normalizedGstin)) {
      clearPartyName();
      return Promise.resolve();
    }

    if (lastPartyNameLookupGstin === normalizedGstin || pendingPartyNameLookupGstin === normalizedGstin) {
      return Promise.resolve();
    }

    pendingPartyNameLookupGstin = normalizedGstin;
    partyNameInput.value = 'Fetching...';

    return fetchPartyNameByGstin(normalizedGstin)
      .then(function (data) {
        pendingPartyNameLookupGstin = '';
        if (gstinInput.value.trim().toUpperCase() !== normalizedGstin) {
          return;
        }

        if (! data.ok) {
          clearPartyName();
          partyNameInput.removeAttribute('disabled');
          partyNameInput.removeAttribute('readonly');
          partyNameInput.placeholder = 'Enter trade name manually';
          showError(err1, (data.message || 'Unable to fetch trade name from GSTIN.') + ' You can enter the trade name manually.');
          return;
        }

        const resolvedName = (data.trade_name || '').trim();
        if (! resolvedName) {
          clearPartyName();
          partyNameInput.removeAttribute('disabled');
          partyNameInput.removeAttribute('readonly');
          partyNameInput.placeholder = 'Enter trade name manually';
          showError(err1, 'GST details were found but no trade name was returned. You can enter the trade name manually.');
          return;
        }

        lastPartyNameLookupGstin = normalizedGstin;
        partyNameInput.value = resolvedName;
      })
      .catch(function (err) {
        clearPartyName();
        partyNameInput.removeAttribute('disabled');
        partyNameInput.removeAttribute('readonly');
        partyNameInput.placeholder = 'Enter trade name manually';
        showError(err1, (err.message || 'Unable to fetch trade name from GSTIN.') + ' You can enter the trade name manually.');
      });
  }

  function getFinancialYearLabel(month, year) {
    const yyyy = parseInt(year, 10);
    if (parseInt(month, 10) >= 4) {
      return String(yyyy) + '-' + String(yyyy + 1).slice(-2);
    }
    return String(yyyy - 1) + '-' + String(yyyy).slice(-2);
  }

  function getQuarterKey(month) {
    const mm = parseInt(month, 10);
    if (mm >= 4 && mm <= 6) return 'Q1';
    if (mm >= 7 && mm <= 9) return 'Q2';
    if (mm >= 10 && mm <= 12) return 'Q3';
    return 'Q4';
  }

  function parseReturnPeriod(value) {
    const match = String(value || '').match(/^(0[1-9]|1[0-2])(\d{4})$/);
    if (!match) {
      return null;
    }
    const month = match[1];
    const year = match[2];
    return {
      value: match[0],
      month: month,
      year: year,
      monthName: monthNames[month] || month,
      financialYear: getFinancialYearLabel(month, year),
      quarter: getQuarterKey(month),
    };
  }

  const parsedPeriods = returnPeriodOptions
    .map(function (item) {
      const parsed = parseReturnPeriod(item.value);
      if (!parsed) {
        return null;
      }
      parsed.label = item.label;
      return parsed;
    })
    .filter(Boolean);

  function fillSelect(select, items, selectedValue, placeholder) {
    const previous = selectedValue || '';
    select.innerHTML = '';
    if (placeholder) {
      const emptyOpt = document.createElement('option');
      emptyOpt.value = '';
      emptyOpt.textContent = placeholder;
      select.appendChild(emptyOpt);
    }
    items.forEach(function (item) {
      const opt = document.createElement('option');
      opt.value = item.value;
      opt.textContent = item.label;
      if (item.value === previous) {
        opt.selected = true;
      }
      select.appendChild(opt);
    });
    if (select.value === '' && items.length && ! placeholder) {
      select.value = items[0].value;
    }
    if (select.value === '' && items.length && placeholder) {
      select.value = previous && items.some(function (item) { return item.value === previous; }) ? previous : '';
    }
  }

  function getFinancialYearOptions() {
    const seen = new Set();
    return parsedPeriods.slice().reverse().filter(function (period) {
      if (seen.has(period.financialYear)) {
        return false;
      }
      seen.add(period.financialYear);
      return true;
    }).map(function (period) {
      return { value: period.financialYear, label: period.financialYear };
    });
  }

  function getQuarterOptions(financialYear) {
    const seen = new Set();
    return parsedPeriods.filter(function (period) {
      return period.financialYear === financialYear;
    }).filter(function (period) {
      if (seen.has(period.quarter)) {
        return false;
      }
      seen.add(period.quarter);
      return true;
    }).map(function (period) {
      return { value: period.quarter, label: quarterLabels[period.quarter] || period.quarter };
    });
  }

  function getMonthOptions(financialYear, quarter) {
    return parsedPeriods.filter(function (period) {
      return period.financialYear === financialYear && period.quarter === quarter;
    }).map(function (period) {
      return { value: period.value, label: period.monthName };
    });
  }

  function syncReturnPeriodPicker(targetValue) {
    const fallback = parseReturnPeriod(targetValue) || parseReturnPeriod(defaultReturnPeriod) || parsedPeriods[parsedPeriods.length - 1] || null;
    const fyOptions = getFinancialYearOptions();
    fillSelect(financialYearInput, fyOptions, fallback ? fallback.financialYear : '', 'Select financial year');

    const fyValue = financialYearInput.value || (fyOptions[0] ? fyOptions[0].value : '');
    const quarterOptions = getQuarterOptions(fyValue);
    fillSelect(quarterInput, quarterOptions, fallback && fallback.financialYear === fyValue ? fallback.quarter : '', 'Select quarter');

    const quarterValue = quarterInput.value || (quarterOptions[0] ? quarterOptions[0].value : '');
    const monthOptions = getMonthOptions(fyValue, quarterValue);
    fillSelect(monthInput, monthOptions, fallback && fallback.financialYear === fyValue && fallback.quarter === quarterValue ? fallback.value : '', 'Select period');

    const resolvedValue = monthInput.value || (monthOptions[monthOptions.length - 1] ? monthOptions[monthOptions.length - 1].value : '');
    returnPeriodInput.value = resolvedValue;
  }

  function getSelectedReturnPeriodLabel() {
    const fyLabel = financialYearInput.options[financialYearInput.selectedIndex]
      ? financialYearInput.options[financialYearInput.selectedIndex].text
      : '';
    const monthLabel = monthInput.options[monthInput.selectedIndex]
      ? monthInput.options[monthInput.selectedIndex].text
      : '';
    return [monthLabel, fyLabel].filter(Boolean).join(' ');
  }

  function getOtpValue() {
    return otpBoxes.map(function (box) { return box.value; }).join('');
  }

  function resetOtpBoxes() {
    otpBoxes.forEach(function (box) { box.value = ''; });
  }

  function setStep(step) {
    step1.style.display = step === 1 ? '' : 'none';
    step2.style.display = step === 2 ? '' : 'none';
    step3.style.display = step === 3 ? '' : 'none';
  }

  function resetModal() {
    setStep(1);
    clearError(err1);
    clearError(err2);
    reauthPartyId = '';
    modalMode = 'add';
    gstinInput.value = '';
    usernameInput.value = '';
    partyNameInput.value = '';
    stateCodeInput.value = '';
    syncReturnPeriodPicker(defaultReturnPeriod);
    otpGstinDisplay.textContent = '';
    successPartyName.textContent = '';
    resetOtpBoxes();
    btnGetOtp.disabled = false;
    btnVerifyOtp.disabled = false;
    btnGetOtp.innerHTML = '<i class="bi bi-send"></i>Get OTP';
    btnVerifyOtp.innerHTML = '<i class="bi bi-check-circle"></i>Verify OTP';
    modalTitle.innerHTML = '<i class="bi bi-person-plus-fill"></i>Add New Party';
    step1Badge.textContent = 'Step 1 of 2';
    step1Title.textContent = 'Enter GSTIN details';
    step1Copy.textContent = 'Use GSTIN number, username, state code, and return period to request OTP. After that only the OTP screen will remain.';
    step1Copy.style.display = '';
    step1Tip.innerHTML = '<i class="bi bi-info-circle"></i>State code is auto-filled from the first 2 digits of the GSTIN number. Return periods are listed from 07/2017 onward, and the current month appears only from the 8th of that month. The API receives the selected value in MMYYYY format.';
    reauthSummary.style.display = 'none';
    reauthGstinDisplay.textContent = '';
    gstinFieldWrap.style.display = '';
    usernameFieldWrap.style.display = '';
    partyNameFieldWrap.style.display = '';
    stateCodeFieldWrap.style.display = '';
    returnPeriodFieldWrap.style.display = '';
    gstinInput.readOnly = false;
    usernameInput.readOnly = false;
    partyNameInput.setAttribute('disabled', 'disabled');
    partyNameInput.setAttribute('readonly', 'readonly');
    partyNameInput.placeholder = 'Auto-fetched trade name from GSTIN';
    clearPartyName();
  }

  function openModal(prefill) {
    resetModal();
    if (prefill) {
      modalMode = 'reauth';
      reauthPartyId = prefill.partyId || '';
      gstinInput.value = prefill.gstin || '';
      usernameInput.value = prefill.username || '';
      partyNameInput.value = prefill.partyName || '';
      stateCodeInput.value = prefill.stateCode || '';
      syncReturnPeriodPicker(prefill.returnPeriod || defaultReturnPeriod);
      modalTitle.innerHTML = '<i class="bi bi-arrow-clockwise"></i>Re-login Party';
      step1Title.textContent = 'Select return period';
      step1Copy.style.display = 'none';
      step1Tip.innerHTML = '<i class="bi bi-info-circle"></i>Select the return period, request OTP, then enter the OTP to refresh the GST session for this party.';
      reauthSummary.style.display = '';
      reauthGstinDisplay.textContent = (prefill.gstin || '') + (prefill.username ? ' - ' + prefill.username : '');
      gstinFieldWrap.style.display = 'none';
      usernameFieldWrap.style.display = 'none';
      partyNameFieldWrap.style.display = 'none';
      stateCodeFieldWrap.style.display = 'none';
      gstinInput.readOnly = true;
      usernameInput.readOnly = true;
    }
    overlay.classList.add('open');
  }

  financialYearInput.addEventListener('change', function () {
    const quarterOptions = getQuarterOptions(financialYearInput.value);
    fillSelect(quarterInput, quarterOptions, '', 'Select quarter');
    const quarterValue = quarterInput.value || (quarterOptions[0] ? quarterOptions[0].value : '');
    const monthOptions = getMonthOptions(financialYearInput.value, quarterValue);
    fillSelect(monthInput, monthOptions, monthOptions[monthOptions.length - 1] ? monthOptions[monthOptions.length - 1].value : '', 'Select period');
    returnPeriodInput.value = monthInput.value;
  });

  quarterInput.addEventListener('change', function () {
    const monthOptions = getMonthOptions(financialYearInput.value, quarterInput.value);
    fillSelect(monthInput, monthOptions, monthOptions[monthOptions.length - 1] ? monthOptions[monthOptions.length - 1].value : '', 'Select period');
    returnPeriodInput.value = monthInput.value;
  });

  monthInput.addEventListener('change', function () {
    returnPeriodInput.value = monthInput.value;
  });

  function closeModal() {
    overlay.classList.remove('open');
  }

  openBtn.addEventListener('click', function () {
    openModal();
  });
  if (emptyBtn) {
    emptyBtn.addEventListener('click', function () {
      openModal();
    });
  }
  close1.addEventListener('click', closeModal);
  close2.addEventListener('click', closeModal);
  overlay.addEventListener('click', function (event) {
    if (event.target === overlay) {
      closeModal();
    }
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeModal();
    }
  });

  gstinInput.addEventListener('input', function () {
    this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 15);
    const gstinState = this.value.slice(0, 2).replace(/[^0-9]/g, '');
    if (gstinState.length === 2) {
      stateCodeInput.value = gstinState;
    }
    if (lastPartyNameLookupGstin !== this.value) {
      partyNameInput.value = '';
    }
    if (this.value.length === 15) {
      clearError(err1);
      applyPartyNameLookup(false);
    }
  });

  gstinInput.addEventListener('blur', function () {
    clearError(err1);
    applyPartyNameLookup(false);
  });

  stateCodeInput.addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2);
  });

  otpBoxes.forEach(function (box, index) {
    box.addEventListener('input', function () {
      this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);
      if (this.value && index < otpBoxes.length - 1) {
        otpBoxes[index + 1].focus();
      }
    });

    box.addEventListener('keydown', function (event) {
      if (event.key === 'Backspace' && ! this.value && index > 0) {
        otpBoxes[index - 1].focus();
      }
    });

    box.addEventListener('paste', function (event) {
      event.preventDefault();
      const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
      pasted.split('').forEach(function (digit, pastedIndex) {
        if (otpBoxes[pastedIndex]) {
          otpBoxes[pastedIndex].value = digit;
        }
      });
      const focusIndex = Math.min(Math.max(pasted.length - 1, 0), otpBoxes.length - 1);
      otpBoxes[focusIndex].focus();
    });
  });

  btnGetOtp.addEventListener('click', function () {
    clearError(err1);

    const gstin = gstinInput.value.trim();
    const username = usernameInput.value.trim();
    const tradeName = partyNameInput.value.trim();
    const stateCode = stateCodeInput.value.trim();
    const returnPeriod = returnPeriodInput.value.trim();
    const returnPeriodDisplay = getSelectedReturnPeriodLabel();

    if (gstin.length !== 15) {
      showError(err1, 'Enter a valid 15-character GSTIN number.');
      return;
    }

    if (username.length < 3) {
      showError(err1, 'Enter a valid username.');
      return;
    }

    if (modalMode === 'add' && tradeName.length < 2) {
      applyPartyNameLookup(true).then(function () {
        if (partyNameInput.value.trim().length < 2) {
          showError(err1, 'Trade name must be auto-fetched from GSTIN before requesting OTP.');
        }
      });
      return;
    }

    if (! /^\d{2}$/.test(stateCode)) {
      showError(err1, 'Enter a valid 2-digit state code.');
      return;
    }

    if (stateCode !== gstin.slice(0, 2)) {
      showError(err1, 'State code must match the first 2 digits of the GSTIN number.');
      return;
    }

    if (! /^(0[1-9]|1[0-2])[0-9]{4}$/.test(returnPeriod)) {
      showError(err1, 'Select a valid return period.');
      return;
    }

    btnGetOtp.disabled = true;
    btnGetOtp.innerHTML = '<i class="bi bi-hourglass-split"></i>Sending...';

    const payload = new URLSearchParams();
    payload.set('party_gstin', gstin);
    payload.set('username', username);
    payload.set('party_name', tradeName);
    payload.set('state_code', stateCode);
    payload.set('return_period', returnPeriod);
    payload.set('reauth_party_id', reauthPartyId);
    payload.set(csrfName, csrfHash);

    fetch('<?= site_url('tax/gst-parties/send-otp') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: payload.toString()
    })
      .then(function (response) { return response.json(); })
      .then(function (data) {
        updateCsrf(data);
        btnGetOtp.disabled = false;
        btnGetOtp.innerHTML = '<i class="bi bi-send"></i>Get OTP';

        if (! data.ok) {
          showError(err1, data.error || 'Unable to send OTP.');
          return;
        }

        if (data.trade_name) {
          partyNameInput.value = data.trade_name;
        }

        if (data.already_authenticated) {
          successPartyName.textContent = 'Authentication already active for ' + ((data.party && data.party.party_gstin) ? data.party.party_gstin : gstin) + ' - ' + ((data.party && data.party.party_name) ? data.party.party_name : partyNameInput.value);
          setStep(3);
          if (data.warning) {
            showError(err2, data.warning);
          } else {
            clearError(err2);
          }
          return;
        }

        otpGstinDisplay.textContent = gstin + ' - ' + returnPeriodDisplay;
        if (otpStatusCopy) {
          otpStatusCopy.textContent = data.provisional
            ? 'If you received the OTP, enter it below to continue verification.'
            : 'OTP sent to registered mobile/email';
        }
        setStep(2);
        if (data.warning) {
          showError(err2, data.warning);
        } else {
          clearError(err2);
        }
        otpBoxes[0].focus();
      })
      .catch(function () {
        btnGetOtp.disabled = false;
        btnGetOtp.innerHTML = '<i class="bi bi-send"></i>Get OTP';
        showError(err1, 'Network error while sending OTP.');
      });
  });

  btnBack.addEventListener('click', function () {
    clearError(err2);
    setStep(1);
  });

  btnVerifyOtp.addEventListener('click', function () {
    clearError(err2);

    const otp = getOtpValue();
    if (otp.length !== 6) {
      showError(err2, 'Enter the complete 6-digit OTP.');
      return;
    }

    btnVerifyOtp.disabled = true;
    btnVerifyOtp.innerHTML = '<i class="bi bi-hourglass-split"></i>Verifying...';

    const payload = new URLSearchParams();
    payload.set('otp', otp);
    payload.set(csrfName, csrfHash);

    fetch('<?= site_url('tax/gst-parties/verify-otp') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: payload.toString()
    })
      .then(function (response) { return response.json(); })
      .then(function (data) {
        updateCsrf(data);
        btnVerifyOtp.disabled = false;
        btnVerifyOtp.innerHTML = '<i class="bi bi-check-circle"></i>Verify OTP';

        if (! data.ok) {
          showError(err2, data.error || 'OTP verification failed.');
          return;
        }

        if (data.is_reauth) {
          window.location.href = '<?= site_url('tax/gst-ledger-balance/') ?>' + data.party.id;
          return;
        }

        successPartyName.textContent =
          'Party added for ' +
          data.party.party_gstin +
          ' - ' +
          data.party.party_name;

        setStep(3);
      })
      .catch(function () {
        btnVerifyOtp.disabled = false;
        btnVerifyOtp.innerHTML = '<i class="bi bi-check-circle"></i>Verify OTP';
        showError(err2, 'Network error while verifying OTP.');
      });
  });

  btnDone.addEventListener('click', function () {
    window.location.reload();
  });

  const searchInput = document.getElementById('partySearch');
  const noMatch = document.getElementById('noMatch');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      const query = this.value.toLowerCase().trim();
      const cards = document.querySelectorAll('#partyCards .pl-card');
      let visible = 0;

      cards.forEach(function (card) {
        const hit = ! query || card.dataset.name.includes(query) || card.dataset.gstin.includes(query);
        card.style.display = hit ? '' : 'none';
        if (hit) {
          visible++;
        }
      });

      if (noMatch) {
        noMatch.style.display = cards.length > 0 && visible === 0 ? '' : 'none';
      }
    });
  }

  document.querySelectorAll('.js-reauth-party').forEach(function (button) {
    button.addEventListener('click', function () {
      const card = button.closest('.pl-card');
      if (! card) {
        return;
      }

      openModal({
        partyId: card.dataset.partyId || '',
        gstin: (card.dataset.gstin || '').toUpperCase(),
        username: card.dataset.username || '',
        stateCode: card.dataset.stateCode || '',
        returnPeriod: card.dataset.returnPeriod || defaultReturnPeriod
      });
    });
  });

  syncReturnPeriodPicker(defaultReturnPeriod);
})();
</script>










